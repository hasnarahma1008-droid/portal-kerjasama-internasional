<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\ExchangeProgram;
use App\Models\Facility;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::map();

        $stats = [
            'active_agreements' => Agreement::query()->where('status', 'aktif')->count(),
            'partner_countries' => Agreement::query()->distinct('country')->count('country'),
            'open_programs' => ExchangeProgram::query()->whereIn('status', ['dibuka', 'segera'])->count(),
            'study_programs' => StudyProgram::query()->count(),
        ];

        $latestAgreements = Agreement::query()
            ->latest('start_date')
            ->limit(4)
            ->get();

        $featuredExchanges = ExchangeProgram::query()
            ->whereIn('status', ['dibuka', 'segera'])
            ->orderByRaw("CASE WHEN status = 'dibuka' THEN 0 ELSE 1 END")
            ->orderBy('deadline_date')
            ->limit(3)
            ->get();

        $latestNews = Post::query()
            ->published()
            ->category('berita')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $latestAnnouncements = Post::query()
            ->published()
            ->category('pengumuman')
            ->latest('published_at')
            ->limit(4)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(4)
            ->get();

        $facilities = Facility::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(3)
            ->get();

        return view('pages.home', compact(
            'settings',
            'stats',
            'latestAgreements',
            'featuredExchanges',
            'latestNews',
            'latestAnnouncements',
            'studyPrograms',
            'facilities',
        ));
    }

    public function profile(): View
    {
        $settings = SiteSetting::map();
        $missions = array_values(array_filter(array_map('trim', explode("\n", $settings['mission'] ?? ''))));

        $stats = [
            'total_agreements' => Agreement::query()->count(),
            'active_agreements' => Agreement::query()->where('status', 'aktif')->count(),
            'partner_countries' => Agreement::query()->distinct('country')->count('country'),
            'exchange_programs' => ExchangeProgram::query()->count(),
        ];

        return view('pages.profile', compact('settings', 'missions', 'stats'));
    }
}
