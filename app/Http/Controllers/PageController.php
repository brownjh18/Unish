<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function features()
    {
        return view('pages.features');
    }

    public function pricing()
    {
        return view('pages.pricing');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function api()
    {
        return view('pages.api');
    }

    public function status()
    {
        return view('pages.status');
    }

    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function documentation()
    {
        return view('pages.documentation');
    }

    public function cookiePolicy()
    {
        return view('pages.cookie-policy');
    }
}
