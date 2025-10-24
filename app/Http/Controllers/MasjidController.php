<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MasjidController extends Controller
{
    public function index()
    {
        return view('home'); // pastikan resources/views/home.blade.php ada
    }
}
