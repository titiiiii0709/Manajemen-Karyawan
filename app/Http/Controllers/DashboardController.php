<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Employee::count();
        return view('dashboard', compact('total'));
    }
}
