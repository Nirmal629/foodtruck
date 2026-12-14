<?php

namespace App\Http\Requests\Backend\ProductManage;

use App\Http\Requests\BaseRequest;
use App\Models\ProductVariant;
use App\Models\ProductVariantImages;
use Illuminate\Validation\Rule;
use Vinkla\Hashids\Facades\Hashids;

class ProductRequest extends BaseRequest
{
  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    $id = $this->route('id') ? (int) $this->route('id') : null;
    $primaryVariantId = $id
      ? ProductVariant::where('product_id', $id)->orderBy('id', 'asc')->value('id')
      : null;

    $remainingExistingImages = 0;
    if ($primaryVariantId) {
      $removeIds = collect((array) $this->input('remove_image_ids', []))
        ->map(static fn($h) => Hashids::decode($h)[0] ?? null)
        ->filter()
        ->all();

      $remainingExistingImages = ProductVariantImages::where('product_variant_id', $primaryVariantId)
        ->when(!empty($removeIds), static fn($q) => $q->whereNotIn('id', $removeIds))
        ->count();
    }

    $requireImage = !$id || $remainingExistingImages === 0;

    $hasPlateOptions = $this->boolean('has_plate_options');

    return [
      'product_name' => [
        'required',
        'string',
        'min:2',
        'max:100',
        Rule::unique('products', 'name')->ignore($id)->whereNull('deleted_at'),
      ],
      'subtitle' => ['nullable', 'string', 'max:150'],
      'SKU' => [
        'required',
        'string',
        'max:100',
        Rule::unique('products', 'sku')->ignore($id),
        Rule::unique('product_variants', 'sku')->ignore($primaryVariantId),
      ],
      'has_plate_options'    => ['nullable', 'in:0,1'],
      'half_plate_price'     => [$hasPlateOptions ? 'required' : 'nullable', 'numeric', 'min:0', 'max:999999.99'],
      'full_plate_price'     => [$hasPlateOptions ? 'required' : 'nullable', 'numeric', 'min:0', 'max:999999.99'],
      'regular_price'        => [$hasPlateOptions ? 'nullable' : 'required', 'numeric', 'min:0', 'max:999999.99'],
      'sale_price'           => $hasPlateOptions ? ['nullable', 'numeric', 'min:0', 'max:999999.99'] : ['nullable', 'numeric', 'min:0', 'lte:regular_price'],
      'stock'                => ['required', 'integer', 'min:0', 'max:999999'],
      'max_selling_quantity' => ['nullable', 'integer', 'min:0', 'max:9999'],
      'is_popular'           => ['nullable', 'in:0,1'],
      'status'               => ['required', 'in:0,1'],
      'product_desc'         => ['nullable', 'string', 'max:1000'],
      'product_details'      => ['nullable', 'string', 'max:5000'],
      'product_images'       => [$requireImage ? 'required' : 'nullable', 'array', $requireImage ? 'min:1' : 'min:0', 'max:6'],
      'product_images.*'     => ['file', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:3072'],
      'default_image_index'  => ['nullable', 'integer', 'min:0', 'max:10'],
      'existing_default_image_id' => ['nullable', 'string'],
      'remove_image_ids'     => ['nullable', 'array'],
      'remove_image_ids.*'   => ['nullable', 'string'],
    ];
  }

  public function messages(): array
  {
    return [
      'product_name.required'  => __('validation.required', ['attribute' => 'Dish Name']),
      'product_name.min'       => __('validation.minlength', ['attribute' => 'Dish Name', 'min' => '2']),
      'product_name.max'       => __('validation.max', ['attribute' => 'Dish Name', 'max' => '100']),
      'product_name.unique'    => __('validation.unique', ['attribute' => 'Dish Name']),

      'SKU.required'           => __('validation.required', ['attribute' => 'SKU']),
      'SKU.unique'             => __('validation.unique', ['attribute' => 'SKU']),

      'regular_price.required'    => __('validation.required', ['attribute' => 'Price']),
      'regular_price.numeric'     => 'Please enter a valid Regular Price.',
      'regular_price.min'         => 'Regular Price must be 0 or greater.',

      'half_plate_price.required' => 'Please enter Half Plate Price.',
      'half_plate_price.numeric'  => 'Please enter a valid Half Plate Price.',
      'half_plate_price.min'      => 'Half Plate Price must be 0 or greater.',

      'full_plate_price.required' => 'Please enter Full Plate Price.',
      'full_plate_price.numeric'  => 'Please enter a valid Full Plate Price.',
      'full_plate_price.min'      => 'Full Plate Price must be 0 or greater.',

      'sale_price.numeric'     => 'Please enter a valid Sale Price.',
      'sale_price.min'         => 'Sale Price must be 0 or greater.',
      'sale_price.lte'         => 'Sale Price cannot exceed Regular Price.',

      'stock.required'         => __('validation.required', ['attribute' => 'Stock Quantity']),
      'stock.integer'          => 'Stock Quantity must be a whole number.',
      'stock.min'              => 'Stock Quantity must be 0 or greater.',

      'status.required'        => __('validation.required', ['attribute' => 'Status']),
      'status.in'              => __('validation.in', ['attribute' => 'Status']),

      'product_desc.max'       => __('validation.maxlength', ['attribute' => 'Short Description', 'max' => '1000']),

      'product_images.required' => 'Please upload at least one dish image.',
      'product_images.min'      => 'Please upload at least one dish image.',
      'product_images.max'      => 'You can upload up to 6 images at once.',
      'product_images.*.image'  => 'Each uploaded file must be a valid image.',
      'product_images.*.mimes'  => 'Only JPEG, PNG, JPG, GIF, and WebP images are allowed.',
      'product_images.*.max'    => 'Each dish image must not exceed 3MB.',
    ];
  }
}
