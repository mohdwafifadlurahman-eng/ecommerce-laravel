<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;

class ListController extends Controller
{
    public function index()
    {
        $admins = Admin::all();
        $users = User::all();

        return view('welcome', compact('admins', 'users'));
    }

    public function adminDashboard()
    {
        return view('pages.admin.index');
    }

    public function userDashboard()
    {
        return view('pages.user.index');
    }
}