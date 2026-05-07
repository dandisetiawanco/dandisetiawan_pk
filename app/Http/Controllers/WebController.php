<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function karyawanIndex()
    {
        return view('karyawan.index');
    }

    public function karyawanCreate()
    {
        return view('karyawan.create');
    }

    public function karyawanEdit($id)
    {
        return view('karyawan.edit', compact('id'));
    }

    public function laporan()
    {
        return view('laporan.index');
    }
}
