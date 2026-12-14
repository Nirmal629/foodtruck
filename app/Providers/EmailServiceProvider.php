<?php

namespace App\Providers;

use App\Models\MailSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class EmailServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    $this->app->singleton('EmailService', function () {
      return new class {
        private ?string $lastAppliedSignature = null;

        /**
         * Configure SMTP mailer from cached MailSetting with fast timeout.
         */
        private function applyMailerConfig(?MailSetting $mailSetting, ?int $overridePort = null, ?string $overrideEncryption = null): void
        {
          if (!$mailSetting) {
            return;
          }

          $port = $overridePort ?? (int) $mailSetting->mail_port;
          $rawEnc = strtolower(trim((string) ($overrideEncryption ?? $mailSetting->mail_encryption)));
          $encryption = in_array($rawEnc, ['ssl', 'tls'], true)
            ? $rawEnc
            : ($port === 465 ? 'ssl' : ($port === 587 ? 'tls' : null));
          $signature = md5(implode('|', [
            (string) $mailSetting->mail_mailer,
            (string) $mailSetting->mail_host,
            (string) $port,
            (string) $encryption,
            (string) $mailSetting->mail_username,
            (string) $mailSetting->mail_from_address,
            (string) $mailSetting->mail_from_name,
          ]));

          if ($this->lastAppliedSignature === $signature) {
            return;
          }

          $shouldPurge = $this->lastAppliedSignature !== null;

          config([
            'mail.default' => $mailSetting->mail_mailer ?: 'smtp',
            'mail.mailers.smtp' => [
              'transport'  => $mailSetting->mail_mailer ?: 'smtp',
              'host'       => $mailSetting->mail_host,
              'port'       => $port,
              'encryption' => $encryption,
              'username'   => $mailSetting->mail_username,
              'password'   => $mailSetting->mail_password,
              'timeout'    => 25,
            ],
            'mail.from' => [
              'address' => $mailSetting->mail_from_address,
              'name'    => $mailSetting->mail_from_name,
            ],
          ]);

          if ($shouldPurge) {
            Mail::purge($mailSetting->mail_mailer ?: 'smtp');
          }
          $this->lastAppliedSignature = $signature;
        }

        /**
         * Deliver pre-rendered HTML with fast 587/TLS fallback if port 465 is unreachable.
         */
        public function deliverRenderedHtml(
          string $email,
          string $subject,
          string $html,
          array $cc = [],
          array $bcc = [],
          ?MailSetting $mailSetting = null
        ): void {
          $sendOnce = static function () use ($email, $subject, $html, $cc, $bcc): void {
            Mail::send([], [], static function ($message) use ($email, $subject, $html, $cc, $bcc): void {
              $message->to($email)->subject($subject)->html($html);
              if (!empty($cc)) {
                $message->cc($cc);
              }
              if (!empty($bcc)) {
                $message->bcc($bcc);
              }
            });
          };

          $this->applyMailerConfig($mailSetting);

          try {
            $sendOnce();
          } catch (\Throwable $primaryEx) {
            $configuredPort = (int) ($mailSetting?->mail_port ?? 0);
            if ($mailSetting && $configuredPort === 465) {
              $this->lastAppliedSignature = null;
              $this->applyMailerConfig($mailSetting, 587, 'tls');
              Mail::purge('smtp');
              try {
                $sendOnce();
                return;
              } catch (\Throwable $fallbackEx) {
                throw new \Exception('Email sending failed: ' . $fallbackEx->getMessage());
              }
            }

            throw new \Exception('Email sending failed: ' . $primaryEx->getMessage());
          }
        }

        /**
         * Render template immediately and send fast (afterResponse in HTTP, direct in CLI/sync).
         */
        public function sendEmail(
          string $email,
          string $subject,
          string $view,
          array $data = [],
          array $cc = [],
          array $bcc = [],
          bool $async = true
        ): void {
          try {
            $html = view($view, $data)->render();
            $mailSetting = MailSetting::getCached();

            if ($async && !app()->runningInConsole()) {
              dispatch(static function () use ($email, $subject, $html, $cc, $bcc): void {
                try {
                  app('EmailService')->deliverRenderedHtml($email, $subject, $html, $cc, $bcc, MailSetting::getCached());
                } catch (\Throwable $e) {
                  Log::warning("Async email delivery failed for {$email}: " . $e->getMessage());
                }
              })->afterResponse();

              return;
            }

            $this->deliverRenderedHtml($email, $subject, $html, $cc, $bcc, $mailSetting);
          } catch (\Throwable $e) {
            throw new \Exception('Email sending failed: ' . $e->getMessage());
          }
        }
      };
    });
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    //
  }
}
