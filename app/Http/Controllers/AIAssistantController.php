<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\LibraryResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AIAssistantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('ai-assistant.index');
    }

    public function ask(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000',
            'context' => 'nullable|string',
        ]);

        $question = $request->question;
        $context = $request->context;
        $user = Auth::user();

        // Get relevant study materials based on user's courses
        $relevantMaterials = $this->getRelevantMaterials($user, $question);

        // Generate AI response
        $response = $this->generateResponse($question, $context, $relevantMaterials);

        // Log the interaction (you could store this in a database)
        // For now, we'll just return the response

        return response()->json([
            'response' => $response,
            'materials_used' => $relevantMaterials->count(),
            'timestamp' => now()->toISOString(),
        ]);
    }

    public function suggestResources(Request $request)
    {
        $user = Auth::user();
        $topic = $request->get('topic', '');

        // Get user's courses
        $courses = $this->getUserCourses($user);

        // Find relevant resources
        $resources = LibraryResource::where(function ($query) use ($topic) {
            if ($topic) {
                $query->where('title', 'like', "%{$topic}%")
                    ->orWhere('description', 'like', "%{$topic}%");
            }
        })
            ->where(function ($query) use ($courses) {
                $query->whereIn('course_id', $courses->pluck('id'))
                    ->orWhere('is_public', true);
            })
            ->with('course')
            ->take(5)
            ->get();

        return response()->json([
            'resources' => $resources,
            'topic' => $topic,
        ]);
    }

    public function studyPlan(Request $request)
    {
        $user = Auth::user();
        $courses = $this->getUserCourses($user);

        // Generate a basic study plan
        $studyPlan = [];

        foreach ($courses as $course) {
            $assignments = Assignment::where('course_id', $course->id)
                ->where('due_date', '>', now())
                ->orderBy('due_date')
                ->take(3)
                ->get();

            $studyPlan[] = [
                'course' => $course->name,
                'upcoming_assignments' => $assignments,
                'study_hours' => rand(2, 4), // Placeholder
            ];
        }

        return response()->json([
            'study_plan' => $studyPlan,
            'generated_at' => now()->toISOString(),
        ]);
    }

    private function getRelevantMaterials($user, $question)
    {
        $courses = $this->getUserCourses($user);

        return LibraryResource::where(function ($query) use ($question) {
            $query->where('title', 'like', "%{$question}%")
                ->orWhere('description', 'like', "%{$question}%");
        })
            ->where(function ($query) use ($courses) {
                $query->whereIn('course_id', $courses->pluck('id'))
                    ->orWhere('is_public', true);
            })
            ->take(5)
            ->get();
    }

    private function getUserCourses($user)
    {
        if ($user->role === 'student') {
            // Get courses through class enrollment
            return Course::whereHas('schoolClass.students', function ($query) use ($user) {
                $query->where('student_id', $user->id);
            })->get();
        } elseif ($user->role === 'teacher') {
            // Get courses taught by the teacher
            return Course::where('teacher_id', $user->id)->get();
        }

        return collect();
    }

    private function generateResponse($question, $context, $materials)
    {
        // This is a basic implementation. In a real application, you would:
        // 1. Use an AI service like OpenAI, Anthropic, or Google AI
        // 2. Process the question and context
        // 3. Search through materials for relevant information
        // 4. Generate a contextual response

        $response = "I understand you're asking about: '{$question}'\n\n";

        if ($materials->count() > 0) {
            $response .= 'Based on the available study materials, I found '.$materials->count()." relevant resources:\n";
            foreach ($materials as $material) {
                $response .= "- {$material->title}\n";
            }
            $response .= "\n";
        }

        // Basic keyword-based responses
        $question = strtolower($question);

        if (str_contains($question, 'study') || str_contains($question, 'learn')) {
            $response .= "💡 Study Tip: Break down complex topics into smaller, manageable sections. Practice regularly and review your notes frequently.\n\n";
        }

        if (str_contains($question, 'exam') || str_contains($question, 'test')) {
            $response .= "📝 Exam Preparation: Start early, focus on understanding concepts rather than memorization, and practice with past papers when available.\n\n";
        }

        if (str_contains($question, 'assignment') || str_contains($question, 'homework')) {
            $response .= "📚 Assignment Help: Read the instructions carefully, plan your approach, and don't hesitate to ask your teacher for clarification.\n\n";
        }

        $response .= 'Would you like me to suggest specific study resources or help with a particular topic?';

        return $response;
    }
}
