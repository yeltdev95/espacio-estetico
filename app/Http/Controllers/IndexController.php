<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        return view('template');
    }
    public function masoterapistView()
    {
        return view('templates.masoterapist');
    }
    public function contactView()
    {
        return view('templates.contact');
    }
    public function clearView()
    {
        return view('templates.clear-face');
    }
}
