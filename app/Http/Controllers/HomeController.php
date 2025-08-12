<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string'
        ]);

        // Di sini Anda bisa menyimpan ke database atau kirim email
        // Untuk contoh sederhana, kita hanya redirect dengan pesan sukses
        
        return redirect()->route('contact')->with('success', 'Pesan Anda telah terkirim!');
    }
}