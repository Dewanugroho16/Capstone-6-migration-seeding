<?php

if (!function_exists('hitung_ppn')) {
    function hitung_ppn($total)
    {
        return $total * 0.11;
    }
}

if (!function_exists('hitung_admin')) {
    function hitung_admin($total)
    {
        if ($total <= 20000000) {
            return $total * 0.006;
        } elseif ($total <= 40000000) {
            return $total * 0.008;
        } else {
            return $total * 0.01;
        }
    }
}

if (!function_exists('hitung_diskon_voucher')) {
    function hitung_diskon_voucher($total, $voucher)
    {
        switch (strtoupper($voucher)) {
            case 'FLASH10':
                return $total * 0.10;

            case 'FLASH15':
                return $total * 0.15;

            case 'MEMBER20':
                return $total * 0.20;

            default:
                return 0;
        }
    }
}