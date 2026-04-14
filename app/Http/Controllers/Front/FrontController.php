<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Hero;

class FrontController extends Controller
{
    public function index()
    {
        $hero = Hero::first();

        return view('front.page.index', compact('hero'));
    }

    public function about()
    {
        return view('front.page.about');
    }

    public function resume()
    {
        return view('front.page.resume');
    }

    public function contact()
    {
        return view('front.page.contact');
    }

    public function services()
    {
        return view('front.page.services');
    }

    public function starterPage()
    {
        return view('front.page.starter-page');
    }

    public function portfolio()
    {
        return view('front.page.portfolio');
    }
}