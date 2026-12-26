<?php

namespace App\Http\Controllers;

use App\Models\ExchangeProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExchangeProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $direction = (string) $request->query('direction', '');
        $programType = (string) $request->query('program_type', '');
        $status = (string) $request->query('status', '');

        $programs = ExchangeProgram::query()
            ->with('agreement:id,title,slug,document_number')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('partner_university', 'like', $like)
                        ->orWhere('country', 'like', $like)
                        ->orWhere('excerpt', 'like', $like);
                });
            })
            ->when(in_array($direction, ['inbound', 'outbound'], true), fn ($q) => $q->where('direction', $direction))
            ->when(in_array($programType, ['student_exchange', 'faculty_exchange', 'short_course', 'joint_degree'], true), fn ($q) => $q->where('program_type', $programType))
            ->when(in_array($status, ['dibuka', 'segera', 'ditutup'], true), fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'dibuka' THEN 0 WHEN status = 'segera' THEN 1 ELSE 2 END")
            ->orderBy('deadline_date')
            ->paginate(9)
            ->withQueryString();

        return view('pages.exchanges.index', compact('programs', 'search', 'direction', 'programType', 'status'));
    }

    public function show(string $slug): View
    {
        $program = ExchangeProgram::query()
            ->with('agreement')
            ->where('slug', $slug)
            ->firstOrFail();

        $requirementsList = array_values(array_filter(array_map('trim', explode("\n", (string) $program->requirements))));

        $relatedPrograms = ExchangeProgram::query()
            ->whereKeyNot($program->id)
            ->orderByRaw("CASE WHEN status = 'dibuka' THEN 0 ELSE 1 END")
            ->limit(3)
            ->get();

        return view('pages.exchanges.show', compact('program', 'requirementsList', 'relatedPrograms'));
    }
}
