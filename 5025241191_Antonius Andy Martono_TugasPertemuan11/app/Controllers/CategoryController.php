<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class CategoryController extends BaseController
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index()
    {
        return view('admin/categories/index', [
            'title' => 'Kelola Kategori',
            'categories' => $this->model->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/categories/create', ['title' => 'Tambah Kategori']);
    }

    public function store()
    {
        return $this->persist();
    }

    public function edit(int $id)
    {
        $category = $this->model->find($id);
        if ($category === null) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan');
        }

        return view('admin/categories/edit', ['title' => 'Edit Kategori', 'category' => $category]);
    }

    public function update(int $id)
    {
        if ($this->model->find($id) === null) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan');
        }

        return $this->persist($id);
    }

    public function delete(int $id)
    {
        $redirect = redirect()->to('/admin/categories');
        if ($this->model->find($id) === null) {
            return $redirect->with('error', 'Kategori tidak ditemukan');
        }

        try {
            if (!$this->model->hasProducts($id) && $this->model->delete($id)) {
                return $redirect->with('success', 'Kategori berhasil dihapus');
            }
        } catch (DatabaseException $exception) {
            if (!$this->model->hasProducts($id)) {
                throw $exception;
            }
        }

        return $redirect->with('error', 'Kategori tidak bisa dihapus karena masih dipakai produk');
    }

    private function persist(?int $id = null)
    {
        $name = $this->request->getPost('name');
        $description = $this->request->getPost('description');
        $form = $id === null ? '/admin/categories/create' : '/admin/categories/edit/' . $id;
        $saved = $this->model->saveCategory([
            'name' => is_string($name) ? trim($name) : '',
            'description' => $description,
        ], $id);

        if (!$saved) {
            return redirect()->to($form)->withInput()->with('errors', $this->model->errors());
        }

        $message = $id === null ? 'Kategori berhasil ditambahkan' : 'Kategori berhasil diubah';
        return redirect()->to('/admin/categories')->with('success', $message);
    }
}
