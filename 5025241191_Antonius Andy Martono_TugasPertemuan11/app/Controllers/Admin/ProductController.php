<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\Exceptions\HTTPException;

class ProductController extends BaseController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/products/index', [
            'title' => 'Kelola Produk',
            'products' => $this->productModel->withCategory()->orderBy('products.id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/products/create', [
            'title' => 'Tambah Produk',
            'categories' => $this->categoryModel->findAll(),
        ]);
    }

    public function store()
    {
        return $this->persist();
    }

    public function edit(int $id)
    {
        $product = $this->productModel->find($id);
        if ($product === null) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan');
        }

        return view('admin/products/edit', [
            'title' => 'Edit Produk',
            'product' => $product,
            'categories' => $this->categoryModel->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $product = $this->productModel->find($id);
        if ($product === null) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan');
        }

        return $this->persist($product);
    }

    public function deactivate(int $id)
    {
        $redirect = redirect()->to('/admin/products');
        if ($this->productModel->find($id) === null) {
            return $redirect->with('error', 'Produk tidak ditemukan');
        }

        if (!$this->productModel->update($id, ['status' => 'inactive'])) {
            return $redirect->with('error', 'Produk gagal dinonaktifkan');
        }

        return $redirect->with('success', 'Produk dinonaktifkan');
    }

    private function persist(?array $product = null)
    {
        $form = $product === null ? '/admin/products/create' : '/admin/products/edit/' . $product['id'];
        $data = $this->request->getPost(['category_id', 'name', 'description', 'price', 'stock', 'status']);
        $data['name'] = is_string($data['name']) ? trim($data['name']) : '';
        if ($product === null) {
            $data['status'] = 'active';
        }

        $image = $this->request->getFile('image');
        $newImage = null;
        $imageDirectory = FCPATH . 'uploads/products/';

        if ($image !== null && $image->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules = ['image' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|max_size[image,2048]'];
            if (!$this->validateData([], $rules)) {
                return redirect()->to($form)->withInput()->with('errors', [
                    'image' => 'Gambar harus berupa JPEG, PNG, atau WebP dengan ukuran maksimal 2 MB.',
                ]);
            }

            $newImage = bin2hex(random_bytes(16)) . '.' . $image->guessExtension();
            try {
                $image->move($imageDirectory, $newImage);
            } catch (HTTPException $exception) {
                log_message('error', 'Unggah gambar produk gagal: {message}', ['message' => $exception->getMessage()]);
                return redirect()->to($form)->withInput()->with('errors', [
                    'image' => 'Gambar gagal disimpan. Coba unggah kembali.',
                ]);
            }

            $data['image'] = $newImage;
        }

        $saved = false;
        try {
            $saved = $product === null
                ? $this->productModel->insert($data) !== false
                : $this->productModel->update($product['id'], $data);
        } finally {
            if (!$saved && $newImage !== null) {
                unlink($imageDirectory . $newImage);
            }
        }

        if (!$saved) {
            return redirect()->to($form)->withInput()->with('errors', $this->productModel->errors());
        }

        if ($newImage !== null && !empty($product['image'])) {
            $oldImage = $imageDirectory . basename($product['image']);
            if (is_file($oldImage)) {
                unlink($oldImage);
            }
        }

        $message = $product === null ? 'Produk berhasil ditambahkan' : 'Produk berhasil diubah';
        return redirect()->to('/admin/products')->with('success', $message);
    }
}
