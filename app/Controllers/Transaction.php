<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class Transaction extends BaseController
{
    public function index()
    {
        return view('transaction/index');
    }

    public function checkout()
    {
        helper('transaction');

        $harga = $this->request->getPost('harga');
        $jumlah = $this->request->getPost('jumlah');
        $voucher = $this->request->getPost('voucher');

        $total = $harga * $jumlah;

        $diskon = hitung_diskon_voucher($total, $voucher);
        $ppn = hitung_ppn($total);
        $admin = hitung_admin($total);

        $grandTotal = $total - $diskon + $ppn + $admin;

        $model = new TransactionModel();

       $model->save([
    'nama_produk'    => 'Produk',
    'harga'          => $harga,
    'qty'            => $jumlah,
    'subtotal'       => $total,
    'ppn'            => $ppn,
    'biaya_admin'    => $admin,
    'voucher_code'   => $voucher,
    'diskon_voucher' => $diskon,
    'total_bayar'    => $grandTotal
]);

    return view('transaction/hasil', [
    'subtotal' => $total,
    'diskon' => $diskon,
    'ppn' => $ppn,
    'admin' => $admin,
    'grandTotal' => $grandTotal
]);
    }
}