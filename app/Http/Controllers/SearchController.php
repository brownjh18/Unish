<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\LibraryResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        $type = $request->get('type', 'all'); // all, users, courses, assignments, exams, resources
        $limit = $request->get('limit', 10);

        if (empty($query) || strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $user = auth()->user();
        $tenantId = $user->tenant_id;
        $results = [];

        // Search based on user role and type
        switch ($user->role) {
            case 'superadmin':
                $results = $this->searchAsSuperAdmin($query, $type, $limit);
                break;
            case 'admin':
                $results = $this->searchAsAdmin($query, $type, $limit, $tenantId);
                break;
            case 'teacher':
                $results = $this->searchAsTeacher($query, $type, $limit, $tenantId, $user->id);
                break;
            case 'student':
                $results = $this->searchAsStudent($query, $type, $limit, $tenantId, $user->id);
                break;
        }

        return response()->json(['results' => $results]);
    }

    private function searchAsSuperAdmin(string $query, string $type, int $limit, string $tenantId = null): array
    {
        $results = [];

        if ($type === 'all' || $type === 'users') {
            $users = User::where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })->take($limit)->get();

            $results['users'] = $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'type' => 'user',
                    'title' => $user->name,
                    'subtitle' => $user->email . ' (' . ucfirst($user->role) . ')',
                    'url' => '#',
                    'icon' => 'fas fa-user',
                    'color' => 'blue'
                ];
            });
        }

        if ($type === 'all' || $type === 'schools') {
            $tenants = \App\Models\Tenant::where(function($q) use ($query) {
                $q->where('data->school_name', 'like', "%{$query}%")
                  ->orWhere('data->school_address', 'like', "%{$query}%")
                  ->orWhere('data->school_phone', 'like', "%{$query}%")
                  ->orWhere('data->school_email', 'like', "%{$query}%");
            })->take($limit)->get();

            $results['schools'] = $tenants->map(function($tenant) {
                return [
                    'id' => $tenant->id,
                    'type' => 'school',
                    'title' => $tenant->data['school_name'] ?? 'N/A',
                    'subtitle' => $tenant->data['school_address'] ?? 'N/A',
                    'url' => route('superadmin.tenants.show', $tenant->id),
                    'icon' => 'fas fa-school',
                    'color' => 'green'
                ];
            });
        }

        if ($type === 'all' || $type === 'pages') {
            $pages = $this->getStaticPages($query);
            if (!empty($pages)) {
                $results['pages'] = $pages;
            }
        }

        return $results;
    }

    private function searchAsAdmin(string $query, string $type, int $limit, string $tenantId): array
    {
        $results = [];

        if ($type === 'all' || $type === 'users') {
            $users = User::where('tenant_id', $tenantId)
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%");
                })->take($limit)->get();

            $results['users'] = $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'type' => 'user',
                    'title' => $user->name,
                    'subtitle' => $user->email . ' (' . ucfirst($user->role) . ')',
                    'url' => route('admin.users.edit', $user),
                    'icon' => 'fas fa-user',
                    'color' => 'blue'
                ];
            });
        }

        if ($type === 'all' || $type === 'classes') {
            $classes = \App\Models\SchoolClass::where('tenant_id', $tenantId)
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })->with('teacher')->take($limit)->get();

            $results['classes'] = $classes->map(function($class) {
                return [
                    'id' => $class->id,
                    'type' => 'class',
                    'title' => $class->name,
                    'subtitle' => $class->teacher ? 'Teacher: ' . $class->teacher->name : 'No teacher assigned',
                    'url' => route('admin.classes.show', $class),
                    'icon' => 'fas fa-users',
                    'color' => 'purple'
                ];
            });
        }

        if ($type === 'all' || $type === 'courses') {
            $courses = Course::where('tenant_id', $tenantId)
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })->with('teacher')->take($limit)->get();

            $results['courses'] = $courses->map(function($course) {
                return [
                    'id' => $course->id,
                    'type' => 'course',
                    'title' => $course->name,
                    'subtitle' => $course->teacher ? 'Teacher: ' . $course->teacher->name : 'No teacher assigned',
                    'url' => route('admin.courses.edit', $course),
                    'icon' => 'fas fa-book',
                    'color' => 'green'
                ];
            });
        }

        if ($type === 'all' || $type === 'assignments') {
            $assignments = Assignment::whereHas('course', function($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            })->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })->with('course')->take($limit)->get();

            $results['assignments'] = $assignments->map(function($assignment) {
                return [
                    'id' => $assignment->id,
                    'type' => 'assignment',
                    'title' => $assignment->title,
                    'subtitle' => 'Course: ' . $assignment->course->name,
                    'url' => route('admin.courses.index'),
                    'icon' => 'fas fa-tasks',
                    'color' => 'orange'
                ];
            });
        }

        if ($type === 'all' || $type === 'exams') {
            $exams = Exam::whereHas('course', function($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            })->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })->with('course')->take($limit)->get();

            $results['exams'] = $exams->map(function($exam) {
                return [
                    'id' => $exam->id,
                    'type' => 'exam',
                    'title' => $exam->title,
                    'subtitle' => 'Course: ' . $exam->course->name,
                    'url' => route('admin.courses.index'),
                    'icon' => 'fas fa-file-alt',
                    'color' => 'purple'
                ];
            });
        }

        if ($type === 'all' || $type === 'resources') {
            $resources = LibraryResource::where('tenant_id', $tenantId)
                ->where(function($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })->take($limit)->get();

            $results['resources'] = $resources->map(function($resource) {
                return [
                    'id' => $resource->id,
                    'type' => 'resource',
                    'title' => $resource->title,
                    'subtitle' => 'Category: ' . ucfirst($resource->category),
                    'url' => route('admin.resources.show', $resource),
                    'icon' => 'fas fa-file',
                    'color' => 'blue'
                ];
            });
        }

        return $results;
    }

    private function searchAsTeacher(string $query, string $type, int $limit, string $tenantId, int $teacherId): array
    {
        $results = [];

        if ($type === 'all' || $type === 'courses') {
            $courses = Course::where('tenant_id', $tenantId)
                ->where('teacher_id', $teacherId)
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })->take($limit)->get();

            $results['courses'] = $courses->map(function($course) {
                return [
                    'id' => $course->id,
                    'type' => 'course',
                    'title' => $course->name,
                    'subtitle' => 'Your course',
                    'url' => '#',
                    'icon' => 'fas fa-book',
                    'color' => 'green'
                ];
            });
        }

        if ($type === 'all' || $type === 'assignments') {
            $assignments = Assignment::whereHas('course', function($q) use ($tenantId, $teacherId) {
                $q->where('tenant_id', $tenantId)
                  ->where('teacher_id', $teacherId);
            })->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })->with('course')->take($limit)->get();

            $results['assignments'] = $assignments->map(function($assignment) {
                return [
                    'id' => $assignment->id,
                    'type' => 'assignment',
                    'title' => $assignment->title,
                    'subtitle' => 'Course: ' . $assignment->course->name,
                    'url' => route('teacher.assignments.edit', $assignment),
                    'icon' => 'fas fa-tasks',
                    'color' => 'orange'
                ];
            });
        }

        if ($type === 'all' || $type === 'students') {
            $students = User::where('role', 'student')
                ->where('tenant_id', $tenantId)
                ->whereHas('classes', function($q) use ($teacherId) {
                    $q->where('teacher_id', $teacherId);
                })
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%");
                })->take($limit)->get();

            $results['students'] = $students->map(function($student) {
                return [
                    'id' => $student->id,
                    'type' => 'student',
                    'title' => $student->name,
                    'subtitle' => $student->email,
                    'url' => '#',
                    'icon' => 'fas fa-user-graduate',
                    'color' => 'purple'
                ];
            });
        }

        if ($type === 'all' || $type === 'classes') {
            $classes = \App\Models\SchoolClass::where('tenant_id', $tenantId)
                ->where('teacher_id', $teacherId)
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })->take($limit)->get();

            $results['classes'] = $classes->map(function($class) {
                return [
                    'id' => $class->id,
                    'type' => 'class',
                    'title' => $class->name,
                    'subtitle' => 'Your class',
                    'url' => route('teacher.classes.show', $class),
                    'icon' => 'fas fa-users',
                    'color' => 'purple'
                ];
            });
        }

        if ($type === 'all' || $type === 'pages') {
            $pages = $this->getStaticPages($query);
            if (!empty($pages)) {
                $results['pages'] = $pages;
            }
        }

        if ($type === 'all' || $type === 'exams') {
            $exams = Exam::whereHas('course', function($q) use ($tenantId, $teacherId) {
                $q->where('tenant_id', $tenantId)
                  ->where('teacher_id', $teacherId);
            })->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })->with('course')->take($limit)->get();

            $results['exams'] = $exams->map(function($exam) {
                return [
                    'id' => $exam->id,
                    'type' => 'exam',
                    'title' => $exam->title,
                    'subtitle' => 'Course: ' . $exam->course->name,
                    'url' => route('teacher.exams.edit', $exam),
                    'icon' => 'fas fa-file-alt',
                    'color' => 'purple'
                ];
            });
        }

        if ($type === 'all' || $type === 'resources') {
            $resources = LibraryResource::where('tenant_id', $tenantId)
                ->where('uploaded_by', $teacherId)
                ->where(function($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })->take($limit)->get();

            $results['resources'] = $resources->map(function($resource) {
                return [
                    'id' => $resource->id,
                    'type' => 'resource',
                    'title' => $resource->title,
                    'subtitle' => 'Category: ' . ucfirst($resource->category),
                    'url' => route('teacher.resources.show', $resource),
                    'icon' => 'fas fa-file',
                    'color' => 'blue'
                ];
            });
        }

        return $results;
    }

    private function searchAsStudent(string $query, string $type, int $limit, string $tenantId, int $studentId): array
    {
        $results = [];

        if ($type === 'all' || $type === 'courses') {
            $courses = Course::where('tenant_id', $tenantId)
                ->whereHas('class.students', function($q) use ($studentId) {
                    $q->where('users.id', $studentId);
                })
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })->with('teacher')->take($limit)->get();

            $results['courses'] = $courses->map(function($course) {
                return [
                    'id' => $course->id,
                    'type' => 'course',
                    'title' => $course->name,
                    'subtitle' => $course->teacher ? 'Teacher: ' . $course->teacher->name : 'No teacher',
                    'url' => route('student.courses.show', $course),
                    'icon' => 'fas fa-book',
                    'color' => 'green'
                ];
            });
        }

        if ($type === 'all' || $type === 'assignments') {
            $assignments = Assignment::whereHas('course.class.students', function($q) use ($studentId) {
                $q->where('users.id', $studentId);
            })->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })->with('course')->take($limit)->get();

            $results['assignments'] = $assignments->map(function($assignment) {
                return [
                    'id' => $assignment->id,
                    'type' => 'assignment',
                    'title' => $assignment->title,
                    'subtitle' => 'Course: ' . $assignment->course->name,
                    'url' => route('student.assignments.show', $assignment),
                    'icon' => 'fas fa-tasks',
                    'color' => 'orange'
                ];
            });
        }

        if ($type === 'all' || $type === 'exams') {
            $exams = Exam::whereHas('course.class.students', function($q) use ($studentId) {
                $q->where('users.id', $studentId);
            })->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })->with('course')->take($limit)->get();

            $results['exams'] = $exams->map(function($exam) {
                return [
                    'id' => $exam->id,
                    'type' => 'exam',
                    'title' => $exam->title,
                    'subtitle' => 'Course: ' . $exam->course->name,
                    'url' => route('student.exams.show', $exam),
                    'icon' => 'fas fa-file-alt',
                    'color' => 'purple'
                ];
            });
        }

        if ($type === 'all' || $type === 'resources') {
            $resources = LibraryResource::where('tenant_id', $tenantId)
                ->where(function($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })->take($limit)->get();

            $results['resources'] = $resources->map(function($resource) {
                return [
                    'id' => $resource->id,
                    'type' => 'resource',
                    'title' => $resource->title,
                    'subtitle' => 'Category: ' . ucfirst($resource->category),
                    'url' => route('student.library.show', $resource),
                    'icon' => 'fas fa-file',
                    'color' => 'blue'
                ];
            });
        }

        if ($type === 'all' || $type === 'pages') {
            $pages = $this->getStaticPages($query);
            if (!empty($pages)) {
                $results['pages'] = $pages;
            }
        }

        return $results;
    }

    public function results(Request $request)
    {
        $query = $request->get('q', '');
        $type = $request->get('type', 'all');
        $limit = $request->get('limit', 50); // Higher limit for full results page

        if (empty($query) || strlen($query) < 2) {
            return redirect()->back()->with('error', 'Please enter at least 2 characters to search.');
        }

        $user = auth()->user();
        $tenantId = $user->tenant_id;

        // Get comprehensive search results
        $results = [];

        // Search based on user role and type
        switch ($user->role) {
            case 'superadmin':
                $results = $this->searchAsSuperAdmin($query, $type, $limit);
                break;
            case 'admin':
                $results = $this->searchAsAdmin($query, $type, $limit, $tenantId);
                break;
            case 'teacher':
                $results = $this->searchAsTeacher($query, $type, $limit, $tenantId, $user->id);
                break;
            case 'student':
                $results = $this->searchAsStudent($query, $type, $limit, $tenantId, $user->id);
                break;
        }

        // Flatten results for easier display
        $flattenedResults = [];
        foreach ($results as $category => $items) {
            foreach ($items as $item) {
                $flattenedResults[] = array_merge($item, ['category' => $category]);
            }
        }

        // Sort by relevance (you could implement more sophisticated ranking here)
        usort($flattenedResults, function($a, $b) use ($query) {
            // Simple relevance scoring based on title match
            $aScore = stripos($a['title'], $query) === 0 ? 2 : 1;
            $bScore = stripos($b['title'], $query) === 0 ? 2 : 1;
            return $bScore <=> $aScore;
        });

        return view('search.results', compact('query', 'type', 'results', 'flattenedResults'));
    }

    private function getStaticPages(string $query): array
    {
        $pages = [
            [
                'id' => 'about',
                'type' => 'page',
                'title' => 'About Us',
                'subtitle' => 'Learn more about Unish platform',
                'url' => route('about'),
                'icon' => 'fas fa-info-circle',
                'color' => 'blue'
            ],
            [
                'id' => 'features',
                'type' => 'page',
                'title' => 'Features',
                'subtitle' => 'Explore platform capabilities',
                'url' => route('features'),
                'icon' => 'fas fa-star',
                'color' => 'yellow'
            ],
            [
                'id' => 'pricing',
                'type' => 'page',
                'title' => 'Pricing',
                'subtitle' => 'View pricing plans and packages',
                'url' => route('pricing'),
                'icon' => 'fas fa-dollar-sign',
                'color' => 'green'
            ],
            [
                'id' => 'contact',
                'type' => 'page',
                'title' => 'Contact Us',
                'subtitle' => 'Get in touch with our team',
                'url' => route('contact'),
                'icon' => 'fas fa-envelope',
                'color' => 'purple'
            ],
            [
                'id' => 'documentation',
                'type' => 'page',
                'title' => 'Documentation',
                'subtitle' => 'API and integration guides',
                'url' => route('documentation'),
                'icon' => 'fas fa-book',
                'color' => 'indigo'
            ],
            [
                'id' => 'api',
                'type' => 'page',
                'title' => 'API Reference',
                'subtitle' => 'Technical API documentation',
                'url' => route('api'),
                'icon' => 'fas fa-code',
                'color' => 'gray'
            ],
            [
                'id' => 'status',
                'type' => 'page',
                'title' => 'System Status',
                'subtitle' => 'Check platform availability',
                'url' => route('status'),
                'icon' => 'fas fa-server',
                'color' => 'teal'
            ],
            [
                'id' => 'help',
                'type' => 'page',
                'title' => 'Help Center',
                'subtitle' => 'Find answers and support',
                'url' => route('help.index'),
                'icon' => 'fas fa-question-circle',
                'color' => 'orange'
            ],
            [
                'id' => 'faq',
                'type' => 'page',
                'title' => 'FAQ',
                'subtitle' => 'Frequently asked questions',
                'url' => route('faq.index'),
                'icon' => 'fas fa-question',
                'color' => 'cyan'
            ],
            [
                'id' => 'support',
                'type' => 'page',
                'title' => 'Support',
                'subtitle' => 'Contact our support team',
                'url' => route('support.index'),
                'icon' => 'fas fa-life-ring',
                'color' => 'red'
            ]
        ];

        // Filter pages based on search query
        return array_filter($pages, function($page) use ($query) {
            return $query && (stripos($page['title'], $query) !== false ||
                   stripos($page['subtitle'], $query) !== false);
        });
    }

    public function globalSearch(Request $request)
    {
        $query = $request->get('q', '');
        $results = [];

        if (strlen($query) >= 2) {
            $user = auth()->user();
            $tenantId = $user->tenant_id;

            // Quick search across main entities based on user role
            switch ($user->role) {
                case 'superadmin':
                    $results = $this->globalSearchAsSuperAdmin($query);
                    break;
                case 'admin':
                    $results = $this->globalSearchAsAdmin($query, $tenantId);
                    break;
                case 'teacher':
                    $results = $this->globalSearchAsTeacher($query, $tenantId, $user->id);
                    break;
                case 'student':
                    $results = $this->globalSearchAsStudent($query, $tenantId, $user->id);
                    break;
            }
        }

        return response()->json($results);
    }

    private function globalSearchAsSuperAdmin(string $query): array
    {
        return [
            'schools' => \App\Models\Tenant::where('data->school_name', 'like', "%{$query}%")
                ->take(5)->get(['id', 'data']),
            'users' => User::where('name', 'like', "%{$query}%")
                ->take(5)->get(['id', 'name', 'role', 'email'])
        ];
    }

    private function globalSearchAsAdmin(string $query, string $tenantId): array
    {
        $results = [
            'courses' => Course::where('tenant_id', $tenantId)
                ->where('name', 'like', "%{$query}%")
                ->take(3)->get(['id', 'name']),
            'assignments' => Assignment::whereHas('course', function($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            })->where('title', 'like', "%{$query}%")
                ->take(3)->get(['id', 'title']),
            'exams' => Exam::whereHas('course', function($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            })->where('title', 'like', "%{$query}%")
                ->take(3)->get(['id', 'title']),
            'users' => User::where('tenant_id', $tenantId)
                ->where('name', 'like', "%{$query}%")
                ->take(3)->get(['id', 'name', 'role']),
            'classes' => \App\Models\SchoolClass::where('tenant_id', $tenantId)
                ->where('name', 'like', "%{$query}%")
                ->take(3)->get(['id', 'name'])
        ];

        // Add pages if they match
        $pages = $this->getStaticPages($query);
        if (!empty($pages)) {
            $results['pages'] = array_slice($pages, 0, 3);
        }

        return $results;
    }

    private function globalSearchAsTeacher(string $query, string $tenantId, int $teacherId): array
    {
        $results = [
            'courses' => Course::where('tenant_id', $tenantId)
                ->where('teacher_id', $teacherId)
                ->where('name', 'like', "%{$query}%")
                ->take(3)->get(['id', 'name']),
            'assignments' => Assignment::whereHas('course', function($q) use ($tenantId, $teacherId) {
                $q->where('tenant_id', $tenantId)
                  ->where('teacher_id', $teacherId);
            })->where('title', 'like', "%{$query}%")
                ->take(3)->get(['id', 'title']),
            'exams' => Exam::whereHas('course', function($q) use ($tenantId, $teacherId) {
                $q->where('tenant_id', $tenantId)
                  ->where('teacher_id', $teacherId);
            })->where('title', 'like', "%{$query}%")
                ->take(3)->get(['id', 'title']),
            'students' => User::where('role', 'student')
                ->where('tenant_id', $tenantId)
                ->whereHas('classes', function($q) use ($teacherId) {
                    $q->where('teacher_id', $teacherId);
                })
                ->where('name', 'like', "%{$query}%")
                ->take(3)->get(['id', 'name']),
            'classes' => \App\Models\SchoolClass::where('tenant_id', $tenantId)
                ->where('teacher_id', $teacherId)
                ->where('name', 'like', "%{$query}%")
                ->take(3)->get(['id', 'name'])
        ];

        // Add pages if they match
        $pages = $this->getStaticPages($query);
        if (!empty($pages)) {
            $results['pages'] = array_slice($pages, 0, 3);
        }

        return $results;
    }

    private function globalSearchAsStudent(string $query, string $tenantId, int $studentId): array
    {
        $results = [
            'courses' => Course::where('tenant_id', $tenantId)
                ->whereHas('class.students', function($q) use ($studentId) {
                    $q->where('users.id', $studentId);
                })
                ->where('name', 'like', "%{$query}%")
                ->take(3)->get(['id', 'name']),
            'assignments' => Assignment::whereHas('course.class.students', function($q) use ($studentId) {
                $q->where('users.id', $studentId);
            })->where('title', 'like', "%{$query}%")
                ->take(3)->get(['id', 'title']),
            'exams' => Exam::whereHas('course.class.students', function($q) use ($studentId) {
                $q->where('users.id', $studentId);
            })->where('title', 'like', "%{$query}%")
                ->take(3)->get(['id', 'title']),
            'resources' => LibraryResource::where('tenant_id', $tenantId)
                ->where('title', 'like', "%{$query}%")
                ->take(3)->get(['id', 'title'])
        ];

        // Add pages if they match
        $pages = $this->getStaticPages($query);
        if (!empty($pages)) {
            $results['pages'] = array_slice($pages, 0, 3);
        }

        return $results;
    }
}