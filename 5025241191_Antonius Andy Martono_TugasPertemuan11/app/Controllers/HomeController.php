<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;

class HomeController extends BaseController
{
    public function index(): string
    {
        $categories = (new CategoryModel())->withActiveProductCounts();
        $latestProducts = (new ProductModel())->activeWithCategory()
            ->orderBy('products.created_at', 'DESC')
            ->orderBy('products.id', 'DESC')
            ->findAll(4);
        $bestSellers = (new ProductModel())->activeWithCategory()
            ->where('products.sales_count >', 0)
            ->orderBy('products.sales_count', 'DESC')
            ->orderBy('products.id', 'DESC')
            ->findAll(4);

        return view('frontend/home', [
            'title' => 'Belanja dalam satu tempat',
            'categories' => $categories,
            'latestProducts' => $latestProducts,
            'bestSellers' => $bestSellers,
            'highlight' => $bestSellers[0] ?? $latestProducts[0] ?? null,
        ]);
    }

    public function about(): string
    {
        return view('frontend/about', ['title' => 'Tentang ShopEase']);
    }

    public function contact(): string
    {
        return view('frontend/contact', ['title' => 'Kontak ShopEase']);
    }

    public function sendContact(): RedirectResponse
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'email'   => 'required|valid_email|max_length[100]',
            'message' => 'required|min_length[10]|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->route('contact')
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        return redirect()->route('contact')
            ->with('success', 'Pesan berhasil divalidasi untuk simulasi formulir kontak.');
    }
}
