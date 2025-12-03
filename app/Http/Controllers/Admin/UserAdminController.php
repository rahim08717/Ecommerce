<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserAdminController extends Controller
{
    // 1. Show all Customers (Role 0)
    public function users()
    {
        $users = User::where('role_as', '0')->get();
        return view('admin.users.index', compact('users'));
    }

    // 2. Show all Admins (Role 1)
    public function admins()
    {
        $admins = User::where('role_as', '1')->get();
        return view('admin.users.admins', compact('admins')); // Create admins.blade.php
    }

    // 3. View User Details (Role Manage)
    public function view($id)
    {
        $user = User::find($id);
        return view('admin.users.view', compact('user'));
    }
}
