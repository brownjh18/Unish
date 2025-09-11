<?php

namespace App\Http\Controllers;

use App\Models\GradingScale;
use Illuminate\Http\Request;

class AdminGradingController extends Controller
{
    public function index()
    {
        $gradingScales = GradingScale::orderBy('min_percentage', 'desc')->get();

        return view('admin.grading.index', compact('gradingScales'));
    }

    public function create()
    {
        return view('admin.grading.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:10',
            'min_percentage' => 'required|numeric|min:0|max:100',
            'max_percentage' => 'required|numeric|min:0|max:100|gte:min_percentage',
            'description' => 'nullable|string|max:500',
            'is_default' => 'boolean',
        ]);

        // If this is set as default, remove default from others
        if ($request->boolean('is_default')) {
            GradingScale::where('is_default', true)->update(['is_default' => false]);
        }

        GradingScale::create($request->all());

        return redirect()->route('admin.grading.index')->with('success', 'Grading scale created successfully.');
    }

    public function show(GradingScale $gradingScale)
    {
        return view('admin.grading.show', compact('gradingScale'));
    }

    public function edit(GradingScale $gradingScale)
    {
        return view('admin.grading.edit', compact('gradingScale'));
    }

    public function update(Request $request, GradingScale $gradingScale)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:10',
            'min_percentage' => 'required|numeric|min:0|max:100',
            'max_percentage' => 'required|numeric|min:0|max:100|gte:min_percentage',
            'description' => 'nullable|string|max:500',
            'is_default' => 'boolean',
        ]);

        // If this is set as default, remove default from others
        if ($request->boolean('is_default')) {
            GradingScale::where('is_default', true)
                       ->where('id', '!=', $gradingScale->id)
                       ->update(['is_default' => false]);
        }

        $gradingScale->update($request->all());

        return redirect()->route('admin.grading.index')->with('success', 'Grading scale updated successfully.');
    }

    public function destroy(GradingScale $gradingScale)
    {
        // Prevent deletion if it's the default scale
        if ($gradingScale->is_default) {
            return redirect()->back()->with('error', 'Cannot delete the default grading scale.');
        }

        $gradingScale->delete();

        return redirect()->route('admin.grading.index')->with('success', 'Grading scale deleted successfully.');
    }

    public function setDefault(GradingScale $gradingScale)
    {
        // Remove default from all scales
        GradingScale::where('is_default', true)->update(['is_default' => false]);

        // Set this scale as default
        $gradingScale->update(['is_default' => true]);

        return redirect()->back()->with('success', 'Default grading scale updated successfully.');
    }

    public function createPreset(Request $request)
    {
        $preset = $request->get('preset', 'standard');

        $presets = [
            'standard' => [
                ['name' => 'A+', 'grade' => 'A+', 'min_percentage' => 95, 'max_percentage' => 100, 'description' => 'Excellent'],
                ['name' => 'A', 'grade' => 'A', 'min_percentage' => 90, 'max_percentage' => 94, 'description' => 'Excellent'],
                ['name' => 'A-', 'grade' => 'A-', 'min_percentage' => 85, 'max_percentage' => 89, 'description' => 'Very Good'],
                ['name' => 'B+', 'grade' => 'B+', 'min_percentage' => 80, 'max_percentage' => 84, 'description' => 'Good'],
                ['name' => 'B', 'grade' => 'B', 'min_percentage' => 75, 'max_percentage' => 79, 'description' => 'Good'],
                ['name' => 'B-', 'grade' => 'B-', 'min_percentage' => 70, 'max_percentage' => 74, 'description' => 'Satisfactory'],
                ['name' => 'C+', 'grade' => 'C+', 'min_percentage' => 65, 'max_percentage' => 69, 'description' => 'Satisfactory'],
                ['name' => 'C', 'grade' => 'C', 'min_percentage' => 60, 'max_percentage' => 64, 'description' => 'Pass'],
                ['name' => 'C-', 'grade' => 'C-', 'min_percentage' => 55, 'max_percentage' => 59, 'description' => 'Pass'],
                ['name' => 'D', 'grade' => 'D', 'min_percentage' => 50, 'max_percentage' => 54, 'description' => 'Marginal Pass'],
                ['name' => 'F', 'grade' => 'F', 'min_percentage' => 0, 'max_percentage' => 49, 'description' => 'Fail'],
            ],
            'simple' => [
                ['name' => 'A', 'grade' => 'A', 'min_percentage' => 80, 'max_percentage' => 100, 'description' => 'Excellent'],
                ['name' => 'B', 'grade' => 'B', 'min_percentage' => 70, 'max_percentage' => 79, 'description' => 'Good'],
                ['name' => 'C', 'grade' => 'C', 'min_percentage' => 60, 'max_percentage' => 69, 'description' => 'Satisfactory'],
                ['name' => 'D', 'grade' => 'D', 'min_percentage' => 50, 'max_percentage' => 59, 'description' => 'Pass'],
                ['name' => 'F', 'grade' => 'F', 'min_percentage' => 0, 'max_percentage' => 49, 'description' => 'Fail'],
            ],
            'gpa' => [
                ['name' => 'A', 'grade' => '4.0', 'min_percentage' => 90, 'max_percentage' => 100, 'description' => 'Excellent'],
                ['name' => 'A-', 'grade' => '3.7', 'min_percentage' => 85, 'max_percentage' => 89, 'description' => 'Excellent'],
                ['name' => 'B+', 'grade' => '3.3', 'min_percentage' => 80, 'max_percentage' => 84, 'description' => 'Good'],
                ['name' => 'B', 'grade' => '3.0', 'min_percentage' => 75, 'max_percentage' => 79, 'description' => 'Good'],
                ['name' => 'B-', 'grade' => '2.7', 'min_percentage' => 70, 'max_percentage' => 74, 'description' => 'Satisfactory'],
                ['name' => 'C+', 'grade' => '2.3', 'min_percentage' => 65, 'max_percentage' => 69, 'description' => 'Satisfactory'],
                ['name' => 'C', 'grade' => '2.0', 'min_percentage' => 60, 'max_percentage' => 64, 'description' => 'Pass'],
                ['name' => 'C-', 'grade' => '1.7', 'min_percentage' => 55, 'max_percentage' => 59, 'description' => 'Pass'],
                ['name' => 'D', 'grade' => '1.0', 'min_percentage' => 50, 'max_percentage' => 54, 'description' => 'Marginal Pass'],
                ['name' => 'F', 'grade' => '0.0', 'min_percentage' => 0, 'max_percentage' => 49, 'description' => 'Fail'],
            ],
        ];

        if (!isset($presets[$preset])) {
            return redirect()->back()->with('error', 'Invalid preset selected.');
        }

        // Clear existing scales
        GradingScale::truncate();

        // Create new scales from preset
        foreach ($presets[$preset] as $index => $scaleData) {
            GradingScale::create(array_merge($scaleData, [
                'is_default' => $index === 0, // First one is default
            ]));
        }

        return redirect()->route('admin.grading.index')->with('success', ucfirst($preset) . ' grading scale preset applied successfully.');
    }

    public function getGrade($percentage)
    {
        $scale = GradingScale::where('min_percentage', '<=', $percentage)
                           ->where('max_percentage', '>=', $percentage)
                           ->first();

        return $scale ? $scale->grade : 'N/A';
    }

    public function getGradeDescription($percentage)
    {
        $scale = GradingScale::where('min_percentage', '<=', $percentage)
                           ->where('max_percentage', '>=', $percentage)
                           ->first();

        return $scale ? $scale->description : 'Not graded';
    }
}
