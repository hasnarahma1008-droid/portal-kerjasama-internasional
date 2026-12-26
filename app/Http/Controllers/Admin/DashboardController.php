<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\ExchangeProgram;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'active_agreements' => Agreement::query()->where('status', 'aktif')->count(),
            'expiring_agreements' => Agreement::query()->where('status', 'akan_berakhir')->count(),
            'open_exchanges' => ExchangeProgram::query()->where('status', 'dibuka')->count(),
            'total_posts' => Post::query()->count(),
            'study_programs' => StudyProgram::query()->count(),
            'facilities' => Facility::query()->count(),
            'users' => User::query()->count(),
        ];

        $recentAgreements = Agreement::query()->latest()->limit(6)->get();
        $upcomingExchanges = ExchangeProgram::query()
            ->whereIn('status', ['dibuka', 'segera'])
            ->orderBy('deadline_date')
            ->limit(4)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAgreements', 'upcomingExchanges'));
    }
}
