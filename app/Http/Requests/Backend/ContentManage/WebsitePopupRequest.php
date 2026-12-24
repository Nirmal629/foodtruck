<?php

namespace App\Http\Requests\Backend\ContentManage;

use App\Http\Requests\BaseRequest;

class WebsitePopupRequest extends BaseRequest
{
  public function rules(): array
  {
    $isUpdate = (bool) $this->route('id');

    return [
      'title'            => ['required', 'string', 'min:2', 'max:160'],
      'device_type'      => ['required', 'in:web,app'],
      'duration_seconds' => ['nullable', 'integer', 'min:5', 'max:300'],
      'status'           => ['required', 'in:0,1'],
      'image'            => [$isUpdate ? 'nullable' : 'required', 'file', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
    ];
  }

  public function messages(): array
  {
    return [
      'title.required'           => __('validation.required', ['attribute' => 'Popup Title']),
      'title.min'                => __('validation.minlength', ['attribute' => 'Popup Title', 'min' => '2']),
      'title.max'                => __('validation.max', ['attribute' => 'Popup Title', 'max' => '160']),
      'device_type.required'     => __('validation.required', ['attribute' => 'Target Screen']),
      'device_type.in'           => 'Target Screen must be Web or App.',
      'duration_seconds.integer' => 'Display duration must be a valid number of seconds.',
      'duration_seconds.min'     => 'Display duration must be at least 5 seconds.',
      'duration_seconds.max'     => 'Display duration may not exceed 300 seconds.',
      'status.required'          => __('validation.required', ['attribute' => 'Status']),
      'status.in'                => 'The selected Status is invalid.',
      'image.required'           => 'Please upload a Popup Banner Image.',
      'image.image'              => __('validation.image', ['attribute' => 'Popup Banner Image']),
      'image.mimes'              => 'Only JPEG, PNG, JPG, GIF, and WebP images are allowed.',
      'image.max'                => __('validation.max', ['attribute' => 'Popup Banner Image', 'max' => '2MB']),
    ];
  }
}
