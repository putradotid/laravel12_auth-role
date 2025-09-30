<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function cekUser()
    {
        // jumlah user
        $user = User::count();

        $widget = [
            'user' => $user,
        ];

        return view('home', compact('widget'));
    }
}
