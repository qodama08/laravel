<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function getProduk(){
        $data_toko = [
            'nama_toko' => 'Jaya',
            'alamat' => 'Indonesia',
            'type' => 'Elektronik',
        ];
        return view('pages.product',$data_toko);
    }

    public function tambahProduk(){
        return view('pages.addProduct');
    }
}
