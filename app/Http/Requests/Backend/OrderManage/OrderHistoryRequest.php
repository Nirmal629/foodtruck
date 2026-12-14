<?php

namespace App\Http\Requests\Backend\OrderManage;

use App\Http\Requests\BaseRequest;

class OrderHistoryRequest extends BaseRequest
{
  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {


    return [
      'scheduled_date' => [
        'required',
        'date_format:d/m/Y',
      ],
      'scheduled_time' => [
        'required',
      ],
      'estimated_delivery_minutes' => [
        'nullable',
        'integer',
        'min:1',
        'max:10080',
      ],

    ];
  }

  /**
   * Custom validation messages.
   */
  public function messages(): array
  {
    return [
      'scheduled_date.required' => __('validation.required', ['attribute' => 'Scheduled Date']),

      'scheduled_time.required' => __('validation.required', ['attribute' => 'Scheduled Time']),
      'estimated_delivery_minutes.integer' => 'Estimated delivery time must be a valid number of minutes.',
      'estimated_delivery_minutes.min' => 'Estimated delivery time must be at least 1 minute.',
      'estimated_delivery_minutes.max' => 'Estimated delivery time cannot exceed 10080 minutes (7 days).',

    ];
  }
}
