<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicController extends Controller
{
    public function studyPrograms(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $degree = (string) $request->query('degree', '');

        $programs = StudyProgram::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('code', 'like', $like)
                        ->orWhere('excerpt', 'like', $like);
                });
            })
            ->when(in_array($degree, ['D3', 'D4', 'S1', 'S2'], true), fn ($q) => $q->where('degree', $degree))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('pages.study-programs.index', compact('programs', 'search', 'degree'));
    }

    public function showStudyProgram(string $slug): View
    {
        $program = StudyProgram::query()->where('slug', $slug)->firstOrFail();

        $others = StudyProgram::query()
            ->whereKeyNot($program->id)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('pages.study-programs.show', compact('program', 'others'));
    }

    public function facilities(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('location', 'like', $like);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('pages.facilities.index', compact('facilities', 'search'));
    }
}
