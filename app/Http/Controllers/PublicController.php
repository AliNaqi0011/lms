<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function home()
    {
        $settings = DB::table('website_settings')->pluck('value', 'key');
        return view('public.home', compact('settings'));
    }

    public function about()
    {
        $settings = DB::table('website_settings')->pluck('value', 'key');
        return view('public.about', compact('settings'));
    }

    public function courses()
    {
        return view('public.courses');
    }

    public function contact()
    {
        $settings = DB::table('website_settings')->pluck('value', 'key');
        return view('public.contact', compact('settings'));
    }
}