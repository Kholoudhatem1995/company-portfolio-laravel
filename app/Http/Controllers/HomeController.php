<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\About;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::latest()->take(6)->get();
        $about = About::latest()->first();
        /*$latestNews = News::whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();
*/
        $latestNews = News::latest()->take(3)->get(); //كل الاخبار

        return view('pages.home', compact('services', 'about', 'latestNews'));
    }
}
