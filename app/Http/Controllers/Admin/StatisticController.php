<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function index()
    {
        $statistic = Statistic::first() ?? new Statistic();
        return view('admin.statistics.index', compact('statistic'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'population' => 'required|integer|min:0',
            'households' => 'required|integer|min:0',
            'area' => 'required|numeric|min:0',
        ]);

        $statistic = Statistic::first();
        
        if ($statistic) {
            $statistic->update($validated);
        } else {
            Statistic::create($validated);
        }

        return redirect()->route('admin.statistics.index')->with('success', 'Statistika muvaffaqiyatli yangilandi!');
    }
}
