<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

// menampilkan data diri Anda
Route ::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Sendy Prayogo',
        'kelas'=> 'TSM-00',
        'nim'=> '0123456789'
    ]);
});

Route::view('contact', 'pages.contact');

Route::get('/product', function () {
    $produk = [
        ['nama' => 'Mark',           'stok' => 10, 'harga' => 12000],
        ['nama' => 'Jacob',          'stok' => 19, 'harga' => 19000],
        ['nama' => 'Larry the Bird', 'stok' => 4,  'harga' => 5000],
        ['nama' => 'Nitro',          'stok' => 8,  'harga' => 9000000],
    ];
 
    return view('pages.product', ['produk' => $produk]);
});

Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});