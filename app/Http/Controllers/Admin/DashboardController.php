<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\News;
use App\Models\ContactMessage;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'news'     => News::count(),
            'messages' => ContactMessage::count(),
        ];

        $latestMessages = ContactMessage::latest()->take(5)->get();
        $latestNews = News::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestMessages', 'latestNews'));
    }
}
