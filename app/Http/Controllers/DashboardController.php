<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function jurnal()
    {
        return view('dashboard.jurnal');
    }

    public function report()
    {
        return view('dashboard.report');
    }

    public function databaseUser()
    {
        return view('dashboard.database-user');
    }

    // Method untuk Update Data
    public function updateData()
    {
        return view('dashboard.update-data');
    }

    // Method untuk Reset Password (siap untuk dikembangkan nanti)
    public function resetPassword()
    {
        return view('dashboard.reset-password');
    }
}