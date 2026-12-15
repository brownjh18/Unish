<?php

namespace App\Http\Controllers;

use App\Models\GradingScale;
use Illuminate\Http\Request;

class AdminGradingController extends Controller
{
    public function index()
    {
        $this->authorize('admin-access');
        $gradingScales = GradingScale::orderBy('min_score', 'desc')->get();

        return view('admin.grading.index', compact('gradingScales'));
    }

    public function create()
    {
        $this->authorize('admin-access');

        return view('admin.grading.create');
    }

    public function store(Request $request)
    {
        $this->authorize('admin-access');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'scale_type' => 'required|in:percentage,letter,gpa',
            'grade' => 'required|string|max:10',
            'min_score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|gte:min_score',
            'description' => 'nullable|string|max:500',
            'is_default' => 'nullable|boolean',
        ]);
        $data['is_default'] = $request->boolean('is_default');
        if ($data['is_default']) {
            GradingScale::where('is_default', true)->update(['is_default' => false]);
        }
        GradingScale::create($data);

        return redirect()->route('admin.grading.index')->with('success', 'Grading scale created successfully.');
    }

    public function show(GradingScale $gradingScale)
    {
        $this->authorize('admin-access');

        return view('admin.grading.show', compact('gradingScale'));
    }

    public function edit(GradingScale $gradingScale)
    {
        $this->authorize('admin-access');

        return view('admin.grading.edit', compact('gradingScale'));
    }

    public function update(Request $request, GradingScale $gradingScale)
    {
        $this->authorize('admin-access');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'scale_type' => 'required|in:percentage,letter,gpa',
            'grade' => 'required|string|max:10',
            'min_score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|gte:min_score',
            'description' => 'nullable|string|max:500',
            'is_default' => 'nullable|boolean',
        ]);
        $data['is_default'] = $request->boolean('is_default');
        if ($data['is_default']) {
            GradingScale::where('is_default', true)->where('id', '!=', $gradingScale->id)->update(['is_default' => false]);
        }
        $gradingScale->update($data);

        return redirect()->route('admin.grading.index')->with('success', 'Grading scale updated successfully.');
    }

    public function destroy(GradingScale $gradingScale)
    {
        $this->authorize('admin-access');
        if ($gradingScale->is_default) {
            return redirect()->back()->with('error', 'Cannot delete the default grading scale.');
        }
        $gradingScale->delete();

        return redirect()->route('admin.grading.index')->with('success', 'Grading scale deleted successfully.');
    }
}
