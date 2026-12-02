<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'elektronik' => 'Elektronik',
            'fashion' => 'Fashion',
            'aksesoris' => 'Aksesoris',
        ];
        $products = [
            ['elektronik', 'Headphone Nirkabel Studio', 'Headphone over-ear dengan koneksi Bluetooth dan bantalan lembut.', 299000, 24, 'headphone', 124, '2026-11-08'],
            ['fashion', 'Sneakers Kanvas', 'Sepatu kasual bernuansa taupe dengan sol karet.', 350000, 18, 'sneakers', 86, '2026-11-12'],
            ['aksesoris', 'Jam Tangan Minimal', 'Jam tangan analog dengan tali cokelat dan dial sederhana.', 450000, 8, 'watch', 48, '2026-11-20'],
            ['aksesoris', 'Tas Selempang Urban', 'Tas kanvas warna sage dengan tali yang dapat disesuaikan.', 149000, 15, 'crossbody', 72, '2026-11-14'],
            ['elektronik', 'Speaker Mini', 'Speaker Bluetooth ringkas untuk ruang kerja atau perjalanan.', 229000, 20, 'speaker', 64, '2026-11-18'],
            ['fashion', 'Topi Kanvas', 'Topi kasual biru tua dengan pengatur ukuran di bagian belakang.', 89000, 7, 'cap', 29, '2026-11-25'],
            ['elektronik', 'Keyboard Mekanik Compact', 'Keyboard mekanik ringkas dengan tombol berwarna krem dan abu-abu.', 519000, 12, 'keyboard', 53, '2026-11-28'],
            ['aksesoris', 'Ransel Harian', 'Ransel kanvas warna camel dengan saku depan dan ruang untuk perlengkapan harian.', 249000, 20, 'backpack', 37, '2026-11-30'],
            ['fashion', 'Kaos Katun Garis', 'Kaos katun warna gading dengan garis tipis warna sage.', 119000, 30, 'shirt', 25, '2026-11-22'],
        ];

        $categoryTable = $this->db->table('categories');
        $productTable = $this->db->table('products');
        $ids = [];

        $this->db->transException(true)->transStart();
        foreach ($categories as $slug => $name) {
            $category = $categoryTable->where('slug', $slug)->get()->getRowArray();
            if ($category !== null) {
                $ids[$slug] = (int) $category['id'];
                continue;
            }

            $categoryTable->insert(['name' => $name, 'slug' => $slug]);
            $ids[$slug] = (int) $this->db->insertID();
        }

        foreach ($products as [$slug, $name, $description, $price, $stock, $image, $sales, $date]) {
            $categoryId = $ids[$slug];
            if ($productTable->where(['category_id' => $categoryId, 'name' => $name])->countAllResults() > 0) {
                continue;
            }

            $productTable->insert([
                'category_id' => $categoryId,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'image' => 'demo-' . $image . '.webp',
                'sales_count' => $sales,
                'created_at' => $date . ' 09:00:00',
            ]);
        }
        $this->db->transComplete();
    }
}
