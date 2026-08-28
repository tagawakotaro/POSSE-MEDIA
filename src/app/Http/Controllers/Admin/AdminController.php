<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::where('is_admin', true)
            ->get();

        return view(
            'admin.index',
            compact('admins')
        );
    }
}