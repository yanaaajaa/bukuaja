<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;

class BukuController extends Controller
{
    public function index(){
        //menentukan judul halaman
        $title = 'buku';
        //mengambil semua data buku dri database
        $buku = buku::all();
        //mengembalikan view 'buku.index' dengan membawa data title dan buku
        return view('buku.index', compact('title','buku'));
    }
    
    public function create(){
        //
    }

    public function store(Request $request){
        //
    }

    public function edit(buku $buku){
        //
    }

    public function update (Request $request, buku $buku){
        //
    }
    public function destroy (buku $buku){
        //
    }
}
