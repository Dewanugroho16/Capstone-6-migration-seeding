<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Barang extends BaseController
{
   public function index()
{
    $model = new \App\Models\BarangModel();
    $data['barang'] = $model->findAll();
    return view('barang/index', $data);
}
}
