<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class BarangApi extends Controller
{
    public function index()
    {
        $data = [
            'products' => [
                [
                    'id' => 1,
                    'title' => 'Laptop Asus',
                    'price' => 8500000,
                    'stock' => 5
                ],
                [
                    'id' => 2,
                    'title' => 'Mouse Logitech',
                    'price' => 150000,
                    'stock' => 20
                ],
                [
                    'id' => 3,
                    'title' => 'Keyboard Mechanical',
                    'price' => 450000,
                    'stock' => 10
                ]
            ]
        ];

        return view('barang_api/index', [
            'data' => $data['products']
        ]);
    }
}