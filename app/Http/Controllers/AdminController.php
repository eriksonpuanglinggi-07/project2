<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function produk()
    {
        $produk = [

            [
                'id' => 1,
                'nama' => 'Laptop Gaming',
                'harga' => 8500000
            ],

            [
                'id' => 2,
                'nama' => 'Mouse RGB',
                'harga' => 150000
            ],

            [
                'id' => 3,
                'nama' => 'Keyboard Mechanical',
                'harga' => 450000
            ],

        ];

        return view('admin.produk', compact('produk'));
    }

    public function tambah()
    {
        return view('admin.tambah');
    }

    public function edit($id)
    {
        $produk = [

            'id' => $id,
            'nama' => 'Laptop Gaming',
            'harga' => 8500000

        ];

        return view('admin.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        return redirect('/admin/produk');
    }
}