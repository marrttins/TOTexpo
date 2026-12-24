<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AwardCategory;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    public function index()
    {
        $awards = AwardCategory::orderBy('sort_order')->get();
        return view('admin.awards.index', compact('awards'));
    }

    public function create()
    {
        return view('admin.awards.form', ['award' => new AwardCategory()]);
    }

    public function store(Request $request)
    {
        AwardCategory::create($this->validated($request));
        return redirect()->route('admin.awards.index')->with('success', 'Award category added.');
    }

    public function edit(AwardCategory $award)
    {
        return view('admin.awards.form', compact('award'));
    }

    public function update(Request $request, AwardCategory $award)
    {
        $award->update($this->validated($request));
        return redirect()->route('admin.awards.index')->with('success', 'Award category updated.');
    }

    public function destroy(AwardCategory $award)
    {
        $award->delete();
        return redirect()->route('admin.awards.index')->with('success', 'Award category deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sector' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1500'],
            'past_winner' => ['nullable', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
