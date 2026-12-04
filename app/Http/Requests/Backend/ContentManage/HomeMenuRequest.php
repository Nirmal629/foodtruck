<?php

namespace App\Http\Requests\Backend\ContentManage;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class HomeMenuRequest extends BaseRequest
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
      'name' => [
        'required',
        'string',
        'min:2',
        'max:150',
        Rule::unique('home_menus', 'name')
          ->ignore($id)
          ->whereNull('deleted_at'),
      ],
      'price'      => ['required', 'numeric', 'min:0', 'max:999999.99'],
      'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
      'status'     => ['required', 'in:0,1'],
      'image'      => [
        $id ? 'nullable' : 'required',
        'file',
        'image',
        'mimes:jpeg,png,jpg,gif,webp',
        'max:2048',
      ],
    ];
  }

  public function messages(): array
  {
    return [
      'name.required'       => __('validation.required', ['attribute' => 'Dish Name']),
      'name.min'            => __('validation.minlength', ['attribute' => 'Dish Name', 'min' => '2']),
      'name.max'            => __('validation.max', ['attribute' => 'Dish Name', 'max' => '150']),
      'name.unique'         => __('validation.unique', ['attribute' => 'Dish Name']),

      'price.required'      => __('validation.required', ['attribute' => 'Price']),
      'price.numeric'       => 'The Price must be a valid number.',
      'price.min'           => 'The Price must be at least 0.',
      'price.max'           => 'The Price may not exceed 999999.99.',

      'sort_order.integer'  => 'The Sort Order must be a whole number.',
      'sort_order.min'      => 'The Sort Order must be at least 0.',

      'status.required'     => __('validation.required', ['attribute' => 'Status']),
      'status.in'           => 'The selected Status is invalid.',

      'image.required'      => __('validation.required', ['attribute' => 'Dish Image']),
      'image.file'          => __('validation.file', ['attribute' => 'Dish Image']),
      'image.image'         => __('validation.image', ['attribute' => 'Dish Image']),
      'image.mimes'         => 'Only JPEG, PNG, JPG, GIF, and WebP images are allowed.',
      'image.max'           => __('validation.max', ['attribute' => 'Dish Image', 'max' => '2MB']),
    ];
  }
}
