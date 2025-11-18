<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'manajer') {
            return redirect()->route('manajer.dashboard');
        } else {
            return redirect()->route('karyawan.dashboard');
        }
    }

    public function admin()
    {
        return view('dashboard.admin');
    }

    public function manajer()
    {
        return view('dashboard.manajer');
    }

    public function karyawan()
    {
        return view('dashboard.karyawan');
    }
}
