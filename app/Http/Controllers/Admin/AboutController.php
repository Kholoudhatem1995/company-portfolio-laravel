<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function edit()
    {
        // نضمن وجود سجل واحد
        $about = About::first();
        if (!$about) {
            $about = About::create([
                'title' => 'من نحن',
                'content' => 'اكتبي نبذة عن الشركة هنا...',
            ]);
        }

        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $about = About::first();
        if (!$about) {
            $about = About::create($data);
        } else {
            $about->update($data);
        }

        return redirect()->route('admin.about.edit')->with('success', 'تم تحديث صفحة من نحن بنجاح ✅');
    }
}