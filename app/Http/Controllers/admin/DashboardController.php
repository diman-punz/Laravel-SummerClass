<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
Use App\Models\User;

class DashboardController extends Controller
{
     public function index()
    {
        $totalUsers = User::where('role','user')->count();
        $totalAdmins = User::where('role','admin')->count();

        $statistics = [
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
        ];
        return view('admin.dashboard.index',compact('statistics'));
    }
}
