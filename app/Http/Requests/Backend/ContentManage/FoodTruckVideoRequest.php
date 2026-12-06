<?php

namespace App\Http\Requests\Backend\ContentManage;

use App\Http\Requests\BaseRequest;

class FoodTruckVideoRequest extends BaseRequest
{
  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    $id = $this->route('id');

    return [
      'title'       => ['required', 'string', 'min:2', 'max:150'],
      'badge'       => ['required', 'string', 'min:2', 'max:60'],
      'tag'         => ['required', 'string', 'min:2', 'max:80'],
      'description' => ['required', 'string', 'min:5', 'max:500'],
      'sort_order'  => ['nullable', 'integer', 'min:0', 'max:99999'],
      'status'      => ['required', 'in:0,1'],
      'video'       => [
        $id ? 'nullable' : 'required',
        'file',
        'mimetypes:video/mp4,video/webm,video/quicktime',
        'max:35840',
      ],
      'poster'      => [
        $id ? 'nullable' : 'required',
        'file',
        'image',
        'mimes:jpeg,png,jpg,gif,webp',
        'max:3072',
      ],
    ];
  }

  public function messages(): array
  {
    return [
      'title.required'       => __('validation.required', ['attribute' => 'Video Title']),
      'title.min'            => __('validation.minlength', ['attribute' => 'Video Title', 'min' => '2']),
      'title.max'            => __('validation.max', ['attribute' => 'Video Title', 'max' => '150']),

      'badge.required'       => __('validation.required', ['attribute' => 'Badge Label']),
      'badge.min'            => __('validation.minlength', ['attribute' => 'Badge Label', 'min' => '2']),
      'badge.max'            => __('validation.max', ['attribute' => 'Badge Label', 'max' => '60']),

      'tag.required'         => __('validation.required', ['attribute' => 'Category Tag']),
      'tag.min'              => __('validation.minlength', ['attribute' => 'Category Tag', 'min' => '2']),
      'tag.max'              => __('validation.max', ['attribute' => 'Category Tag', 'max' => '80']),

      'description.required' => __('validation.required', ['attribute' => 'Short Description']),
      'description.min'      => __('validation.minlength', ['attribute' => 'Short Description', 'min' => '5']),
      'description.max'      => __('validation.max', ['attribute' => 'Short Description', 'max' => '500']),

      'sort_order.integer'   => 'The Sort Order must be a whole number.',
      'sort_order.min'       => 'The Sort Order must be at least 0.',

      'status.required'      => __('validation.required', ['attribute' => 'Status']),
      'status.in'            => 'The selected Status is invalid.',

      'video.required'       => __('validation.required', ['attribute' => 'Video File']),
      'video.file'           => __('validation.file', ['attribute' => 'Video File']),
      'video.mimetypes'      => 'Only MP4, WebM, and MOV video files are allowed.',
      'video.max'            => 'Video file size may not exceed 35MB.',

      'poster.required'      => __('validation.required', ['attribute' => 'Poster Thumbnail']),
      'poster.file'          => __('validation.file', ['attribute' => 'Poster Thumbnail']),
      'poster.image'         => __('validation.image', ['attribute' => 'Poster Thumbnail']),
      'poster.mimes'         => 'Only JPEG, PNG, JPG, GIF, and WebP poster images are allowed.',
      'poster.max'           => __('validation.max', ['attribute' => 'Poster Thumbnail', 'max' => '3MB']),
    ];
  }
}
