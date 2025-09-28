<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResumeController extends Controller
{
    public function home_function() {
        return view('home');
    }

    public function about_function() {
        return view('about');
    }

    public function resume_function() {
        return view('resume');
    }

    public function portfolio_function() { 
        return view('portfolio');
    }

    public function services_function() {
        return view('services');
    }

    public function contact_function() {
        return view('contact');
    }
}
