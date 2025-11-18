<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MahallaChairman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MahallaChairmanController extends Controller
{
    public function index()
    {
        $chairmen = MahallaChairman::latest()->paginate(10);
        return view('admin.mahalla-chairman.index', compact('chairmen'));
    }

    public function create()
    {
        return view('admin.mahalla-chairman.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_uz' => 'nullable|string',
            'description_ru' => 'nullable|string',
            'description_en' => 'nullable|string',
            'phone' => 'required|string|max:255',
            'reception_days' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('chairman'), $filename);
            $validated['image'] = 'chairman/' . $filename;
        }

        MahallaChairman::create($validated);

        return redirect()->route('admin.mahalla-chairman.index')->with('success', 'Maxalla raisi muvaffaqiyatli qo\'shildi!');
    }

    public function edit(MahallaChairman $mahallaChairman)
    {
        return view('admin.mahalla-chairman.edit', compact('mahallaChairman'));
    }

    public function update(Request $request, MahallaChairman $mahallaChairman)
    {
        $validated = $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_uz' => 'nullable|string',
            'description_ru' => 'nullable|string',
            'description_en' => 'nullable|string',
            'phone' => 'required|string|max:255',
            'reception_days' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($mahallaChairman->image && file_exists(public_path($mahallaChairman->image))) {
                @unlink(public_path($mahallaChairman->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('chairman'), $filename);
            $validated['image'] = 'chairman/' . $filename;
        }

        $mahallaChairman->update($validated);

        return redirect()->route('admin.mahalla-chairman.index')->with('success', 'Maxalla raisi muvaffaqiyatli yangilandi!');
    }

    public function destroy(MahallaChairman $mahallaChairman)
    {
        if ($mahallaChairman->image && file_exists(public_path($mahallaChairman->image))) {
            @unlink(public_path($mahallaChairman->image));
        }
        $mahallaChairman->delete();

        return redirect()->route('admin.mahalla-chairman.index')->with('success', 'Maxalla raisi muvaffaqiyatli o\'chirildi!');
    }
}
