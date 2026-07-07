<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transaction';
    protected $primaryKey = 'id';

    protected $allowedFields = [
    'nama_produk',
    'harga',
    'qty',
    'subtotal',
    'ppn',
    'biaya_admin',
    'voucher_code',
    'diskon_voucher',
    'total_bayar'
];

    protected $returnType = 'array';
}