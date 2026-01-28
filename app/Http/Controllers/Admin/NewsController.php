<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderByDesc('published_at')->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'summary'      => 'nullable|string|max:500',
            'content'      => 'required|string',
            'published_at' => 'nullable|date',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug'] = Str::slug($data['title']);

        // ضمان slug فريد
        $original = $data['slug'];
        $i = 1;
        while (News::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $original . '-' . $i;
            $i++;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'تم إضافة الخبر بنجاح ✅');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'summary'      => 'nullable|string|max:500',
            'content'      => 'required|string',
            'published_at' => 'nullable|date',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // إذا تغيّر العنوان نحدّث slug
        if ($data['title'] !== $news->title) {
            $newSlug = Str::slug($data['title']);
            $original = $newSlug;
            $i = 1;

            while (News::where('slug', $newSlug)->where('id', '!=', $news->id)->exists()) {
                $newSlug = $original . '-' . $i;
                $i++;
            }
            $data['slug'] = $newSlug;
        }

        if ($request->hasFile('image')) {
            // حذف القديمة
            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'تم تحديث الخبر ✅');
    }

    public function destroy(News $news)
    {
        if ($news->image && Storage::disk('public')->exists($news->image)) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'تم حذف الخبر ✅');
    }
}