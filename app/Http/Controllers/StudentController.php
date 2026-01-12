<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {

        return 'Halaman Student';
    }
    public function swow($nama)
    {
        return 'nama saya ' . $nama ;
    }
}