<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
       // $news = News::orderByDesc('published_at')->paginate(9);
        $news = News::latest()->paginate(9); //كل الاخبار

        return view('pages.news.index', compact('news'));
    }

    public function show(News $news)
    {
        return view('pages.news.show', compact('news'));
    }
}
