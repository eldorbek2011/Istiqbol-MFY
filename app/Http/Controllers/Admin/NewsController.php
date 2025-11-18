<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'body_uz' => 'required|string',
            'body_ru' => 'required|string',
            'body_en' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('news'), $filename);
            $validated['image'] = 'news/' . $filename;
        }

        News::create($validated);

        return redirect()->route('admin.news.index')->with('success', 'Yangilik muvaffaqiyatli qo\'shildi!');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    // Public detail page
    public function show(News $news)
    {
        $lang = session('lang', 'uz');
        return view('news.show', compact('news', 'lang'));
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'body_uz' => 'required|string',
            'body_ru' => 'required|string',
            'body_en' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($news->image && file_exists(public_path($news->image))) {
                unlink(public_path($news->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('news'), $filename);
            $validated['image'] = 'news/' . $filename;
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Yangilik muvaffaqiyatli yangilandi!');
    }

    public function destroy(News $news)
    {
        if ($news->image && file_exists(public_path($news->image))) {
            unlink(public_path($news->image));
        }
        
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Yangilik muvaffaqiyatli o\'chirildi!');
    }
}
