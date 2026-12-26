<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgreementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');
        $country = (string) $request->query('country', '');
        $scope = (string) $request->query('scope', '');

        $agreements = Agreement::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('partner_name', 'like', $like)
                        ->orWhere('document_number', 'like', $like)
                        ->orWhere('focus_area', 'like', $like);
                });
            })
            ->when(in_array($type, ['MoU', 'MoA', 'IA'], true), fn ($q) => $q->where('document_type', $type))
            ->when(in_array($status, ['aktif', 'akan_berakhir', 'berakhir'], true), fn ($q) => $q->where('status', $status))
            ->when(in_array($scope, ['nasional', 'internasional'], true), fn ($q) => $q->where('scope', $scope))
            ->when($country !== '', fn ($q) => $q->where('country', $country))
            ->latest('start_date')
            ->paginate(9)
            ->withQueryString();

        $countries = Agreement::query()->distinct()->orderBy('country')->pluck('country');

        $counts = [
            'aktif' => Agreement::query()->where('status', 'aktif')->count(),
            'akan_berakhir' => Agreement::query()->where('status', 'akan_berakhir')->count(),
            'berakhir' => Agreement::query()->where('status', 'berakhir')->count(),
        ];

        return view('pages.agreements.index', compact(
            'agreements',
            'countries',
            'counts',
            'search',
            'type',
            'status',
            'country',
            'scope',
        ));
    }

    public function show(string $slug): View
    {
        $agreement = Agreement::query()
            ->with(['exchangePrograms' => fn ($q) => $q->orderBy('deadline_date')])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedAgreements = Agreement::query()
            ->whereKeyNot($agreement->id)
            ->where(function ($q) use ($agreement) {
                $q->where('country', $agreement->country)
                    ->orWhere('document_type', $agreement->document_type);
            })
            ->latest('start_date')
            ->limit(3)
            ->get();

        return view('pages.agreements.show', compact('agreement', 'relatedAgreements'));
    }
}
