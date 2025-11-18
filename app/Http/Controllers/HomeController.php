<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Statistic;
use App\Models\MahallaChairman;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Get current language from session or default to 'uz'
        $lang = session('lang', 'uz');

        $news = News::latest()->take(6)->get();
        $announcements = Announcement::latest()->take(4)->get();
        $galleries = Gallery::latest()->take(6)->get();
        $statistics = Statistic::first();
        $chairman = MahallaChairman::first();

        return view('welcome', compact('news', 'announcements', 'galleries', 'statistics', 'chairman', 'lang'));
    }

    public function switchLanguage($lang)
    {
        // Validate language
        if (in_array($lang, ['uz', 'ru', 'en'])) {
            session(['lang' => $lang]);
        }

        return redirect()->back();
    }
}
