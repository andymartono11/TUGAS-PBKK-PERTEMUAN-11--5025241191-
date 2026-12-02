<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id', 'name', 'description', 'price', 'stock', 'image', 'status',
    ];

    protected $validationRules = [
        'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
        'name' => 'required|min_length[3]|max_length[150]',
        'description' => 'permit_empty|string',
        'price' => 'required|regex_match[/\A[0-9]{1,10}(\.[0-9]{1,2})?\z/]',
        'stock' => 'required|is_natural|less_than_equal_to[2147483647]',
        'status' => 'required|in_list[active,inactive]',
    ];

    protected $validationMessages = [
        'category_id' => [
            'required' => 'Pilih kategori produk.',
            'is_not_unique' => 'Kategori produk tidak ditemukan.',
        ],
        'name' => [
            'required' => 'Nama produk wajib diisi.',
            'min_length' => 'Nama produk minimal 3 karakter.',
            'max_length' => 'Nama produk maksimal 150 karakter.',
        ],
        'price' => [
            'required' => 'Harga wajib diisi.',
            'regex_match' => 'Masukkan harga dari 0 sampai 9999999999.99 dengan maksimal dua angka desimal.',
        ],
        'stock' => [
            'required' => 'Stok wajib diisi.',
            'is_natural' => 'Stok harus berupa bilangan bulat nol atau lebih.',
        ],
    ];

    public function withCategory(): self
    {
        return $this->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id');
    }

    public function activeWithCategory(): self
    {
        return $this->withCategory()->where('products.status', 'active');
    }
}
