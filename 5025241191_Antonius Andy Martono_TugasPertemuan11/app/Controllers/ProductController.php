<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    // Katalog: pencarian + filter kategori + urutan + pagination
    public function catalog()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $query = $this->request->getGet('q');
        $category = $this->request->getGet('category');
        $sort = $this->request->getGet('sort');
        $q = is_string($query) ? mb_substr(trim($query), 0, 100) : '';
        $categoryId = is_string($category) && ctype_digit($category) ? (int) $category : 0;
        if (!in_array($sort, ['newest', 'price_asc', 'price_desc'], true)) {
            $sort = 'newest';
        }

        $productModel
            ->activeWithCategory();

        if ($q !== '') {
            $productModel->like('products.name', $q);
        }
        if ($categoryId > 0) {
            $productModel->where('products.category_id', $categoryId);
        }

        if ($sort === 'price_asc') {
            $productModel->orderBy('products.price', 'ASC');
        } elseif ($sort === 'price_desc') {
            $productModel->orderBy('products.price', 'DESC');
        } else {
            $productModel->orderBy('products.created_at', 'DESC')->orderBy('products.id', 'DESC');
        }

        $products = $productModel->paginate(8);
        $pager    = $productModel->pager;

        $categories = $categoryModel->findAll();
        $activeCategoryName = '';
        foreach ($categories as $cat) {
            if ((int) $cat['id'] === $categoryId) {
                $activeCategoryName = $cat['name'];
                break;
            }
        }

        $data = [
            'title'              => 'Katalog Produk',
            'products'           => $products,
            'pager'              => $pager,
            'totalProducts'      => $pager->getTotal(),
            'categories'         => $categories,
            'q'                  => $q,
            'categoryId'         => $categoryId,
            'activeCategoryName' => $activeCategoryName,
            'sort'               => $sort,
        ];

        return view('frontend/catalog', $data);
    }

    // Detail satu produk + produk terkait
    public function detail($id)
    {
        $productModel = new ProductModel();

        $product = $productModel
            ->activeWithCategory()
            ->where('products.id', $id)
            ->first();

        if (!$product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan');
        }

        $relatedProducts = (new ProductModel())
            ->activeWithCategory()
            ->where('products.category_id', $product['category_id'])
            ->where('products.id !=', $product['id'])
            ->orderBy('products.id', 'DESC')
            ->limit(4)
            ->findAll();

        return view('frontend/product_detail', [
            'title'           => $product['name'],
            'product'         => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
