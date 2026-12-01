<?php

namespace App\Http\Requests\Barang;

use App\Http\Requests\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateBarangRequest extends BaseApiRequest
{
    public function rules(): array
    {
        $barangId = $this->route('barang')?->id ?? $this->route('barang') ?? $this->route('id');

        return [
            'kode_sku' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('barang', 'kode_sku')->ignore($barangId),
            ],
            'barcode' => ['nullable', 'string', 'max:100'],
            'nama_barang' => ['sometimes', 'required', 'string', 'max:150'],
            'kategori_id' => ['sometimes', 'required', 'integer', 'exists:kategori,id'],
            'harga_beli' => ['sometimes', 'required', 'numeric', 'min:0'],
            'harga_jual' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'satuan' => ['sometimes', 'required', 'string', 'max:20'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'gambar_url' => ['nullable', 'string', 'url'],
            'is_hidden' => ['nullable', 'boolean'],
            'bundles' => ['nullable', 'array'],
            'bundles.*.qty' => ['required_with:bundles', 'integer', 'min:2', 'distinct'],
            'bundles.*.harga_bundle' => ['required_with:bundles', 'numeric', 'min:0'],
            'bundles.*.nama_bundle' => ['nullable', 'string', 'max:100'],
            'bundles.*.aktif' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_sku.unique' => 'Kode SKU sudah terdaftar.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah (ukuran file melebihi batas server).',
        ];
    }
}
