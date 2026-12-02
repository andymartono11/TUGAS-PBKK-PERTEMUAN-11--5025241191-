<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug', 'description'];

    protected $validationRules = [
        'id' => 'permit_empty|is_natural_no_zero',
        'name' => 'required|min_length[3]|max_length[100]',
        'slug' => 'required|max_length[120]|is_unique[categories.slug,id,{id}]',
        'description' => 'permit_empty|string',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Nama kategori wajib diisi.',
            'min_length' => 'Nama kategori minimal 3 karakter.',
            'max_length' => 'Nama kategori maksimal 100 karakter.',
        ],
        'slug' => [
            'required' => 'Nama kategori harus mengandung huruf atau angka.',
            'is_unique' => 'Nama kategori tersebut sudah digunakan.',
        ],
    ];

    public function saveCategory(array $data, ?int $id = null): bool
    {
        $data['slug'] = mb_url_title($data['name'], '-', true);

        if ($id === null) {
            return $this->insert($data) !== false;
        }

        // ID dipakai oleh validasi slug agar kategori dapat mempertahankan namanya.
        $data['id'] = $id;
        return $this->update($id, $data);
    }

    public function withActiveProductCounts(): array
    {
        return $this->select('categories.id, categories.name, categories.slug, COUNT(products.id) AS product_count')
            ->join('products', "products.category_id = categories.id AND products.status = 'active'", 'left')
            ->groupBy(['categories.id', 'categories.name', 'categories.slug'])
            ->orderBy('categories.id', 'ASC')
            ->findAll();
    }

    public function hasProducts(int $id): bool
    {
        return (new ProductModel())->where('category_id', $id)->countAllResults() > 0;
    }
}
