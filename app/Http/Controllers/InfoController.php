<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function jurusan()
    {
        return view('info.jurusan');
    }

    public function biaya()
    {
        return view('info.biaya');
    }

    public function kontak()
    {
        return view('info.kontak');
    }
}