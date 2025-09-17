<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Stancl\Tenancy\Database\Models\Tenant;
use Stancl\Tenancy\Database\Models\Domain;
use App\Models\SchoolClass;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\AssignmentSubmission;
use App\Models\ExamResult;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\LibraryResource;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting comprehensive database seeding...');

        // Create Super Admin
        $this->createSuperAdmin();

        // Create 9 schools with users (3 Primary, 3 Secondary, 3 Tertiary)
        $this->createSchoolsAndUsers();

        // Create sample notifications
        // $this->command->info('🔔 Creating sample notifications...');
        // $this->call(NotificationSeeder::class);

        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->info('🔑 Default password for all users: password');
        $this->command->info('');
        $this->command->info('👑 Super Admin:');
        $this->command->info('   Email: superadmin@unish.ac.ug');
        $this->command->info('');
        $this->command->info('🏫 Schools Created (9 total):');
        $this->command->info('   Primary (3): KPS, NPA, EPS');
        $this->command->info('   Secondary (3): KSS, NHS, ESS');
        $this->command->info('   Tertiary (3): MAK, KYU, NDU');
        $this->command->info('');
        $this->command->info('📧 Email Format:');
        $this->command->info('   Admins: [school-abbrev]@admin.unish.ac.ug');
        $this->command->info('   Teachers: [teacher-name]@teacher.[school-abbrev].unish.ac.ug');
        $this->command->info('   Students: [student-name]@student.[school-abbrev].unish.ac.ug');
        $this->command->info('');
        $this->command->info('👥 Users per school:');
        $this->command->info('   Primary: 1 Admin + 5 Teachers + 70 Pupils = 76 users');
        $this->command->info('   Secondary: 1 Admin + 5 Teachers + 60 Students = 66 users');
        $this->command->info('   Tertiary: 1 Admin + 5 Teachers + 200 Students = 206 users');
        $this->command->info('📊 Total users created: 1 Super Admin + (3×76 + 3×66 + 3×206) = 1 + 228 + 198 + 618 = 1045 users');
        $this->command->info('');
        $this->command->info('🌐 School Domains: [school-abbrev].unish.ac.ug');
    }


    private function createSuperAdmin()
    {
        $this->command->info('👑 Creating Super Admin...');

        User::firstOrCreate(
            ['email' => 'superadmin@unish.ac.ug'],
            [
                'name' => 'Unish Super Administrator',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'email_verified_at' => now(),
                'phone_number' => '+256700000000',
                'gender' => 'male',
                'address' => 'Kampala, Uganda',
                'timezone' => 'Africa/Kampala',
            ]
        );

        $this->command->info('✅ Super Admin created: superadmin@unish.ac.ug');
    }

    private function createSchoolsAndUsers()
    {
        $schools = [
            // Primary Schools (3)
            [
                'name' => 'Kampala Primary School',
                'abbrev' => 'KPS',
                'level' => 'primary',
                'city' => 'Kampala',
                'domain' => 'kps.unish.ac.ug',
            ],
            [
                'name' => 'Nakawa Primary Academy',
                'abbrev' => 'NPA',
                'level' => 'primary',
                'city' => 'Nakawa',
                'domain' => 'npa.unish.ac.ug',
            ],
            [
                'name' => 'Entebbe Primary School',
                'abbrev' => 'EPS',
                'level' => 'primary',
                'city' => 'Entebbe',
                'domain' => 'eps.unish.ac.ug',
            ],

            // Secondary Schools (3)
            [
                'name' => 'Kampala Secondary School',
                'abbrev' => 'KSS',
                'level' => 'secondary',
                'city' => 'Kampala',
                'domain' => 'kss.unish.ac.ug',
            ],
            [
                'name' => 'Nakawa High School',
                'abbrev' => 'NHS',
                'level' => 'secondary',
                'city' => 'Nakawa',
                'domain' => 'nhs.unish.ac.ug',
            ],
            [
                'name' => 'Entebbe Senior Secondary',
                'abbrev' => 'ESS',
                'level' => 'secondary',
                'city' => 'Entebbe',
                'domain' => 'ess.unish.ac.ug',
            ],

            // Tertiary Schools (3)
            [
                'name' => 'Makerere University',
                'abbrev' => 'MAK',
                'level' => 'tertiary',
                'city' => 'Kampala',
                'domain' => 'mak.unish.ac.ug',
            ],
            [
                'name' => 'Kyambogo University',
                'abbrev' => 'KYU',
                'level' => 'tertiary',
                'city' => 'Kyambogo',
                'domain' => 'kyu.unish.ac.ug',
            ],
            [
                'name' => 'Ndejje University',
                'abbrev' => 'NDU',
                'level' => 'tertiary',
                'city' => 'Ndejje',
                'domain' => 'ndu.unish.ac.ug',
            ],
        ];

        foreach ($schools as $index => $schoolData) {
            $this->command->info("🏫 Creating school: {$schoolData['name']} ({$schoolData['level']}) - {$schoolData['abbrev']}");

            $tenantId = 'school_' . strtolower($schoolData['abbrev']) . '_' . time() . '_' . rand(100, 999);

            // Create tenant
            $tenant = Tenant::create([
                'id' => $tenantId,
                'school_level' => $schoolData['level'],
                'data' => [
                    'school_name' => $schoolData['name'],
                    'school_abbrev' => $schoolData['abbrev'],
                    'school_address' => $schoolData['city'] . ', Uganda',
                    'school_phone' => '+256' . rand(700000000, 799999999),
                    'school_email' => strtolower($schoolData['abbrev']) . '@admin.unish.ac.ug',
                    'school_website' => 'https://' . $schoolData['domain'],
                    'created_at' => now(),
                    'subscription_status' => 'active',
                    'suspended' => false,
                ]
            ]);

            // Create domain (handle if it already exists)
            try {
                Domain::create([
                    'domain' => $schoolData['domain'],
                    'tenant_id' => $tenant->id,
                ]);
            } catch (\Exception $e) {
                $this->command->info("⚠️  Domain {$schoolData['domain']} already exists, skipping domain creation");
            }

            // Create users for this tenant
            $tenant->run(function () use ($schoolData, $tenantId, $tenant) {
                $this->createSchoolUsers($schoolData, $tenant->id, $tenant);
                $this->createSchoolData($schoolData, $tenant->id, $tenant);
            });

            $this->command->info("✅ School {$schoolData['name']} ({$schoolData['abbrev']}) created with all users and data");
        }
    }

    private function createSchoolUsers($schoolData, $tenantId, $tenant)
    {
        $schoolName = $schoolData['name'];
        $schoolAbbrev = strtolower($schoolData['abbrev']);

        // Create 1 Administrator per school
        $this->command->info("👨‍💼 Creating administrator for {$schoolName}...");
        $adminNames = [
            'KPS' => 'Dr. Sarah Nakato',
            'NPA' => 'Mr. David Okello',
            'EPS' => 'Mrs. Grace Auma',
            'KSS' => 'Dr. Michael Ssali',
            'NHS' => 'Ms. Patricia Namutebi',
            'ESS' => 'Mr. Robert Kagwa',
            'MAK' => 'Prof. James Mugisha',
            'KYU' => 'Dr. Mary Nankya',
            'NDU' => 'Prof. Peter Ochieng'
        ];

        $adminName = $adminNames[$schoolAbbrev] ?? 'Admin ' . $schoolData['abbrev'];
        $email = $schoolAbbrev . '@admin.unish.ac.ug';

        try {
            User::create([
                'name' => $adminName,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'phone_number' => '+256' . rand(700000000, 799999999),
                'gender' => rand(0, 1) ? 'male' : 'female',
                'address' => $schoolData['city'] . ', Uganda',
                'timezone' => 'Africa/Kampala',
                'tenant_id' => $tenantId,
            ]);
            $this->command->info("✅ Admin created: {$adminName} ({$email})");
        } catch (\Exception $e) {
            $this->command->info("⚠️  Admin already exists: {$email}");
        }

        // Create 5 Teachers per school
        $this->command->info("👨‍🏫 Creating 5 teachers for {$schoolName}...");
        $teacherNameSets = [
            'KPS' => ['Ms. Jennifer Nakato', 'Mr. Samuel Okello', 'Mrs. Rose Auma', 'Dr. Daniel Ssali', 'Mr. Joseph Namutebi'],
            'NPA' => ['Dr. Grace Kagwa', 'Prof. Peter Mugisha', 'Ms. Mary Nankya', 'Mr. Thomas Ochieng', 'Mrs. Catherine Lwanga'],
            'EPS' => ['Mr. Andrew Ssekitto', 'Dr. Hellen Nakato', 'Prof. Moses Okello', 'Ms. Sarah Auma', 'Mr. David Ssali'],
            'KSS' => ['Dr. Robert Anderson', 'Prof. Lisa Martinez', 'Mr. James Garcia', 'Mrs. Maria Rodriguez', 'Dr. William Lee'],
            'NHS' => ['Ms. Patricia Namutebi', 'Mr. Robert Kagwa', 'Dr. James Mugisha', 'Mrs. Mary Nankya', 'Prof. Peter Ochieng'],
            'ESS' => ['Dr. Catherine Lwanga', 'Mr. Andrew Ssekitto', 'Prof. Hellen Nakato', 'Ms. Moses Okello', 'Mrs. Sarah Auma'],
            'MAK' => ['Prof. David Ssali', 'Dr. Jennifer Namutebi', 'Mr. Robert Kagwa', 'Prof. James Mugisha', 'Dr. Mary Nankya'],
            'KYU' => ['Dr. Peter Ochieng', 'Prof. Catherine Lwanga', 'Ms. Andrew Ssekitto', 'Mr. Hellen Nakato', 'Dr. Moses Okello'],
            'NDU' => ['Prof. Sarah Auma', 'Dr. David Ssali', 'Mr. Jennifer Namutebi', 'Prof. Robert Kagwa', 'Dr. James Mugisha']
        ];

        $teacherNames = $teacherNameSets[$schoolAbbrev] ?? [
            'Dr. Robert Anderson', 'Prof. Lisa Martinez', 'Mr. James Garcia', 'Mrs. Maria Rodriguez', 'Dr. William Lee'
        ];

        for ($i = 1; $i <= 5; $i++) {
            $teacherName = $teacherNames[$i-1];
            $teacherSlug = strtolower(str_replace(['Dr. ', 'Prof. ', 'Mr. ', 'Mrs. ', 'Ms. '], '', $teacherName));
            $teacherSlug = str_replace(' ', '', $teacherSlug);
            $email = $teacherSlug . '@teacher.' . $schoolAbbrev . '.unish.ac.ug';

            try {
                User::create([
                    'name' => $teacherName,
                    'email' => $email,
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                    'email_verified_at' => now(),
                    'phone_number' => '+256' . rand(700000000, 799999999),
                    'gender' => rand(0, 1) ? 'male' : 'female',
                    'address' => $schoolData['city'] . ', Uganda',
                    'timezone' => 'Africa/Kampala',
                    'tenant_id' => $tenantId,
                ]);
                $this->command->info("✅ Teacher created: {$email}");
            } catch (\Exception $e) {
                $this->command->info("⚠️  Teacher already exists: {$email}");
            }
        }

        // Create students/pupils based on school level
        $numStudents = match($schoolData['level']) {
            'primary' => 70, // 7 classes × ~10 pupils
            'secondary' => 60, // 6 classes × ~10 students
            'tertiary' => 200, // More students for university
            default => 20
        };

        $studentLabel = $schoolData['level'] === 'primary' ? 'pupils' : 'students';
        $this->command->info("👨‍🎓 Creating {$numStudents} {$studentLabel} for {$schoolName}...");

        $firstNames = ['John', 'Sarah', 'Michael', 'Emily', 'David', 'Jessica', 'Christopher', 'Ashley', 'Matthew', 'Amanda',
                      'Daniel', 'Sophia', 'James', 'Olivia', 'Robert', 'Emma', 'William', 'Ava', 'Joseph', 'Isabella',
                      'Alexander', 'Charlotte', 'Benjamin', 'Amelia', 'Ethan', 'Harper', 'Mason', 'Evelyn', 'Logan', 'Abigail',
                      'Lucas', 'Elizabeth', 'Jackson', 'Sofia', 'Aiden', 'Grace', 'Oliver', 'Chloe', 'Elijah', 'Victoria',
                      'Carter', 'Lily', 'Henry', 'Hannah', 'Sebastian', 'Zoe', 'Jack', 'Natalie', 'Owen', 'Addison'];
        $lastNames = ['Nakato', 'Okello', 'Auma', 'Ssali', 'Namutebi', 'Kagwa', 'Mugisha', 'Nankya', 'Ochieng', 'Lwanga',
                     'Ssekitto', 'Nakato', 'Okello', 'Auma', 'Ssali', 'Namutebi', 'Kagwa', 'Mugisha', 'Nankya', 'Ochieng',
                     'Kato', 'Mukiibi', 'Tumushabe', 'Nabukeera', 'Muwanguzi', 'Nakato', 'Okello', 'Auma', 'Ssali', 'Namutebi'];

        for ($i = 1; $i <= $numStudents; $i++) {
            $firstName = $firstNames[($i-1) % 10];
            $lastName = $lastNames[($i-1) % 10];
            $studentName = $firstName . $lastName;
            $studentSlug = strtolower($studentName);
            $email = $studentSlug . '@student.' . $schoolAbbrev . '.unish.ac.ug';

            try {
                User::create([
                    'name' => $studentName,
                    'email' => $email,
                    'password' => Hash::make('password'),
                    'role' => 'student',
                    'email_verified_at' => now(),
                    'phone_number' => '+256' . rand(700000000, 799999999),
                    'gender' => rand(0, 1) ? 'male' : 'female',
                    'address' => $schoolData['city'] . ', Uganda',
                    'timezone' => 'Africa/Kampala',
                    'tenant_id' => $tenantId,
                ]);
                $this->command->info("✅ Student created: {$email}");
            } catch (\Exception $e) {
                $this->command->info("⚠️  Student already exists: {$email}");
            }
        }
    }

    private function createSchoolData($schoolData, $tenantId, $tenant)
    {
        $schoolName = $schoolData['name'];
        $schoolLevel = $schoolData['level'];

        // Get all users for this tenant
        $admins = User::where('role', 'admin')->where('tenant_id', $tenantId)->get();
        $teachers = User::where('role', 'teacher')->where('tenant_id', $tenantId)->get();
        $students = User::where('role', 'student')->where('tenant_id', $tenantId)->get();

        $this->command->info("📊 Creating school data: {$admins->count()} admins, {$teachers->count()} teachers, {$students->count()} students");

        // Check if tenant tables exist before creating tenant-specific data
        try {
            // Create departments for tertiary schools
            if ($schoolLevel === 'tertiary') {
                $departments = $this->createDepartments($schoolName, $tenantId);
                $programs = $this->createPrograms($departments, $tenantId);
            }

            // Create classes based on school level
            $classes = $this->createClasses($schoolLevel, $schoolName, $teachers, $tenantId);

            // Create courses for each class
            $courses = $this->createCourses($classes, $teachers, $tenantId, $schoolLevel, isset($programs) ? $programs : null);

            // Assign students to classes
            $this->assignStudentsToClasses($classes, $students, $tenantId, $schoolLevel);

            // For tertiary schools, enroll students in specific courses
            if ($schoolLevel === 'tertiary') {
                $this->enrollTertiaryStudentsInCourses($programs, $students, $tenantId);
            }

            // Create assignments and exams
            $this->createAssignmentsAndExams($courses, $students, $tenantId);

            // Create some sample invoices and payments
            $this->createInvoicesAndPayments($students, $tenantId);

            // Create libraries and library resources
            $libraries = $this->createLibraries($schoolLevel, $schoolName, $teachers, $tenantId);
            $this->createLibraryResources($libraries, $teachers, $tenantId);

            $this->command->info("✅ Complete school structure created for {$schoolName}");
        } catch (\Exception $e) {
            $this->command->info("⚠️  Tenant tables not available yet. Skipping tenant-specific data creation for {$schoolName}");
            $this->command->info("   Run 'php artisan tenants:migrate' to create tenant tables and then re-run the seeder.");
        }
    }

    private function createClasses($schoolLevel, $schoolName, $teachers, $tenantId)
    {
        $classes = [];

        if ($schoolLevel === 'primary') {
            $classNames = ['Primary 1', 'Primary 2', 'Primary 3', 'Primary 4', 'Primary 5', 'Primary 6', 'Primary 7'];
        } elseif ($schoolLevel === 'secondary') {
            $classNames = ['Senior 1', 'Senior 2', 'Senior 3', 'Senior 4', 'Senior 5', 'Senior 6'];
        } else { // tertiary
            $classNames = ['Year 1', 'Year 2', 'Year 3', 'Year 4'];
        }

        foreach ($classNames as $index => $className) {
            if ($teachers->count() > 0) {
                $teacher = $teachers->get($index % $teachers->count());
                $class = \App\Models\SchoolClass::create([
                    'name' => $className,
                    'description' => "{$className} class at {$schoolName}",
                    'teacher_id' => $teacher->id,
                    'tenant_id' => $tenantId,
                ]);
                $classes[] = $class;
            }
        }

        return $classes;
    }

    private function createCourses($classes, $teachers, $tenantId, $schoolLevel = 'secondary', $programs = null)
    {
        $courses = [];

        if ($schoolLevel === 'primary') {
            // Primary: 4 subjects per pupil, one teacher per subject per class
            $subjects = [
                'Mathematics', 'English Language', 'Science', 'Social Studies'
            ];

            foreach ($classes as $classIndex => $class) {
                foreach ($subjects as $subjectIndex => $subject) {
                    // Assign specific teacher for this subject in this class
                    $teacherIndex = ($classIndex * count($subjects) + $subjectIndex) % $teachers->count();
                    $teacher = $teachers->get($teacherIndex);

                    $courseData = [
                        'name' => $subject,
                        'description' => "{$subject} subject for {$class->name} pupils",
                        'class_id' => $class->id,
                        'teacher_id' => $teacher->id,
                        'tenant_id' => $tenantId,
                    ];

                    $course = Course::create($courseData);
                    $courses[] = $course;
                }
            }
        } elseif ($schoolLevel === 'secondary') {
            // Secondary: 10 subjects per student (7 compulsory + 3 elective), teachers per subject
            $compulsorySubjects = [
                'Mathematics', 'English Language', 'Physics', 'Chemistry', 'Biology',
                'History', 'Geography'
            ];
            $electiveSubjects = [
                'Computer Science', 'Art', 'Music', 'Physical Education', 'Literature',
                'Economics', 'Business Studies', 'Additional Mathematics', 'French', 'Literature in English'
            ];

            $allSubjects = array_merge($compulsorySubjects, $electiveSubjects);

            foreach ($classes as $classIndex => $class) {
                // Create courses for all subjects that students can take
                foreach ($allSubjects as $subjectIndex => $subject) {
                    $teacherIndex = $subjectIndex % $teachers->count();
                    $teacher = $teachers->get($teacherIndex);

                    $courseData = [
                        'name' => $subject,
                        'description' => "{$subject} subject for {$class->name} students",
                        'class_id' => $class->id,
                        'teacher_id' => $teacher->id,
                        'tenant_id' => $tenantId,
                    ];

                    $course = Course::create($courseData);
                    $courses[] = $course;
                }
            }
        } else { // tertiary
            // Tertiary: each program has minimum 30 courses
            if ($programs) {
                foreach ($programs as $program) {
                    $numCourses = rand(30, 50); // 30-50 courses per program

                    for ($i = 1; $i <= $numCourses; $i++) {
                        $teacher = $teachers->random();
                        $courseData = [
                            'name' => "Course {$i} - {$program->name}",
                            'description' => "Course unit {$i} for {$program->name} program",
                            'program_id' => $program->id,
                            'teacher_id' => $teacher->id,
                            'tenant_id' => $tenantId,
                        ];

                        $course = Course::create($courseData);
                        $courses[] = $course;
                    }
                }
            }
        }

        return $courses;
    }

    private function assignStudentsToClasses($classes, $students, $tenantId, $schoolLevel = 'secondary')
    {
        if (count($classes) === 0 || $students->count() === 0) {
            return; // Skip if no classes or students
        }

        // Shuffle students for random assignment
        $shuffledStudents = $students->shuffle();

        if ($schoolLevel === 'primary') {
            // Primary: ~10 pupils per class
            $studentsPerClass = 10;
        } elseif ($schoolLevel === 'secondary') {
            // Secondary: ~10 students per class
            $studentsPerClass = 10;
        } else { // tertiary
            // Tertiary: distribute across year levels
            $studentsPerClass = ceil($shuffledStudents->count() / count($classes));
        }

        $studentIndex = 0;
        foreach ($classes as $class) {
            $classStudents = $shuffledStudents->slice($studentIndex, $studentsPerClass);

            foreach ($classStudents as $student) {
                // Use the class_student pivot table
                \DB::table('class_student')->insert([
                    'class_id' => $class->id,
                    'student_id' => $student->id,
                    'tenant_id' => $tenantId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $studentIndex += $studentsPerClass;
        }
    }

    private function createAssignmentsAndExams($courses, $students, $tenantId)
    {
        foreach ($courses as $course) {
            // Create 1-2 assignments per course
            for ($i = 1; $i <= rand(1, 2); $i++) {
                $assignment = Assignment::create([
                    'title' => "Assignment {$i} - {$course->name}",
                    'description' => "Complete assignment {$i} for {$course->name} course",
                    'course_id' => $course->id,
                    'due_date' => now()->addDays(rand(1, 30)),
                    'tenant_id' => $tenantId,
                ]);

                // Create submissions for random students in this course's class
                $courseClassId = $course->school_class_id;
                $classStudents = collect();

                // Get students in this class
                $classStudentIds = \DB::table('class_student')
                    ->where('class_id', $courseClassId)
                    ->where('tenant_id', $tenantId)
                    ->pluck('student_id');

                if ($classStudentIds->count() > 0) {
                    $classStudents = $students->whereIn('id', $classStudentIds);
                }

                if ($classStudents->count() > 0) {
                    $numSubmissions = rand(3, min(8, $classStudents->count()));
                    $selectedStudents = $classStudents->random($numSubmissions);

                    foreach ($selectedStudents as $student) {
                        AssignmentSubmission::create([
                            'assignment_id' => $assignment->id,
                            'student_id' => $student->id,
                            'grade' => rand(0, 1) ? rand(60, 100) : null,
                            'feedback' => rand(0, 1) ? 'Good work!' : null,
                            'tenant_id' => $tenantId,
                        ]);
                    }
                }
            }

            // Create 1 exam per course
            $exam = Exam::create([
                'title' => "Exam - {$course->name}",
                'description' => "Final exam for {$course->name} course",
                'course_id' => $course->id,
                'exam_date' => now()->addDays(rand(1, 60)),
                'duration' => rand(60, 180), // 1-3 hours
                'total_marks' => rand(50, 100),
                'tenant_id' => $tenantId,
            ]);

            // Create exam results for random students in this course's class
            $courseClassId = $course->school_class_id;
            $classStudents = collect();

            // Get students in this class
            $classStudentIds = \DB::table('class_student')
                ->where('class_id', $courseClassId)
                ->where('tenant_id', $tenantId)
                ->pluck('student_id');

            if ($classStudentIds->count() > 0) {
                $classStudents = $students->whereIn('id', $classStudentIds);
            }

            if ($classStudents->count() > 0) {
                $numResults = rand(5, min(12, $classStudents->count()));
                $selectedStudents = $classStudents->random($numResults);

                foreach ($selectedStudents as $student) {
                    ExamResult::create([
                        'exam_id' => $exam->id,
                        'student_id' => $student->id,
                        'marks_obtained' => rand(30, $exam->total_marks),
                        'grade' => $this->calculateGrade(rand(30, $exam->total_marks), $exam->total_marks),
                        'remarks' => rand(0, 1) ? 'Well done!' : 'Needs improvement',
                        'tenant_id' => $tenantId,
                    ]);
                }
            }
        }
    }

    private function createInvoicesAndPayments($students, $tenantId)
    {
        // Create invoices for random students
        $selectedStudents = $students->random(min(10, $students->count()));

        foreach ($selectedStudents as $student) {
            $amount = rand(50000, 200000); // 50,000 - 200,000 UGX

            $invoice = Invoice::create([
                'student_id' => $student->id,
                'amount' => $amount,
                'description' => 'School fees for ' . now()->format('F Y'),
                'status' => rand(0, 1) ? 'paid' : 'pending',
                'due_date' => now()->addDays(rand(1, 30)),
                'tenant_id' => $tenantId,
            ]);

            // If invoice is paid, create payment record
            if ($invoice->status === 'paid') {
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $amount,
                    'transaction_id' => 'txn_' . rand(100000, 999999),
                    'payment_method' => collect(['card', 'bank_transfer', 'mobile_money'])->random(),
                    'status' => 'completed',
                    'tenant_id' => $tenantId,
                ]);
            }
        }
    }

    private function createDepartments($schoolName, $tenantId)
    {
        $departments = [];
        $departmentNames = [
            'Faculty of Science and Technology',
            'Faculty of Arts and Social Sciences',
            'Faculty of Business and Management',
            'Faculty of Education',
            'Faculty of Health Sciences',
            'Faculty of Engineering',
            'Faculty of Medicine',
            'Faculty of Law',
            'Faculty of Agriculture',
            'Faculty of Veterinary Medicine',
            'Faculty of Information Technology',
            'Faculty of Environmental Science',
            'Faculty of Social Work',
            'Faculty of Journalism and Communication',
            'Faculty of Tourism and Hospitality',
            'Faculty of Architecture and Design',
            'Faculty of Pharmacy',
            'Faculty of Dentistry',
            'Faculty of Nursing',
            'Faculty of Public Health',
            'Faculty of Economics',
            'Faculty of Political Science',
            'Faculty of Sociology',
            'Faculty of Psychology',
            'Faculty of History',
            'Faculty of Geography',
            'Faculty of Languages',
            'Faculty of Music and Performing Arts',
            'Faculty of Fine Arts',
            'Faculty of Physical Education',
            'Faculty of Mathematics',
            'Faculty of Physics',
            'Faculty of Chemistry',
            'Faculty of Biology',
            'Faculty of Geology',
            'Faculty of Statistics',
            'Faculty of Computer Science',
            'Faculty of Information Systems',
            'Faculty of Cybersecurity',
            'Faculty of Data Science',
            'Faculty of Artificial Intelligence',
            'Faculty of Biotechnology',
            'Faculty of Food Science',
            'Faculty of Nutrition',
            'Faculty of Sports Science',
            'Faculty of Criminology',
            'Faculty of International Relations',
            'Faculty of Development Studies',
            'Faculty of Gender Studies',
            'Faculty of Religious Studies'
        ];

        foreach ($departmentNames as $deptName) {
            $department = \App\Models\Department::create([
                'name' => $deptName,
                'description' => "{$deptName} at {$schoolName}",
                'head_of_department' => 'Dr. ' . collect(['John', 'Sarah', 'Michael', 'Emily', 'David', 'James', 'Mary', 'Robert', 'Linda', 'William'])->random() . ' ' . collect(['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'])->random(),
                'school_level' => 'tertiary',
                'tenant_id' => $tenantId,
            ]);
            $departments[] = $department;
        }

        return $departments;
    }

    private function createPrograms($departments, $tenantId)
    {
        $programs = [];
        $programTemplates = [
            // Science and Technology
            ['name' => 'Bachelor of Science in Computer Science', 'code' => 'BSC-CS', 'duration' => 3],
            ['name' => 'Bachelor of Science in Information Technology', 'code' => 'BSC-IT', 'duration' => 3],
            ['name' => 'Bachelor of Science in Software Engineering', 'code' => 'BSC-SE', 'duration' => 4],
            ['name' => 'Bachelor of Science in Data Science', 'code' => 'BSC-DS', 'duration' => 3],
            ['name' => 'Bachelor of Science in Cybersecurity', 'code' => 'BSC-CY', 'duration' => 3],
            ['name' => 'Bachelor of Engineering in Electrical', 'code' => 'BENG-EE', 'duration' => 4],
            ['name' => 'Bachelor of Engineering in Mechanical', 'code' => 'BENG-ME', 'duration' => 4],
            ['name' => 'Bachelor of Engineering in Civil', 'code' => 'BENG-CE', 'duration' => 4],
            ['name' => 'Bachelor of Science in Mathematics', 'code' => 'BSC-MATH', 'duration' => 3],
            ['name' => 'Bachelor of Science in Physics', 'code' => 'BSC-PHY', 'duration' => 3],

            // Arts and Social Sciences
            ['name' => 'Bachelor of Arts in English Literature', 'code' => 'BA-ENG', 'duration' => 3],
            ['name' => 'Bachelor of Arts in History', 'code' => 'BA-HIST', 'duration' => 3],
            ['name' => 'Bachelor of Arts in Sociology', 'code' => 'BA-SOC', 'duration' => 3],
            ['name' => 'Bachelor of Arts in Political Science', 'code' => 'BA-POL', 'duration' => 3],
            ['name' => 'Bachelor of Arts in Psychology', 'code' => 'BA-PSY', 'duration' => 3],
            ['name' => 'Bachelor of Arts in Economics', 'code' => 'BA-ECON', 'duration' => 3],
            ['name' => 'Bachelor of Arts in International Relations', 'code' => 'BA-IR', 'duration' => 3],
            ['name' => 'Bachelor of Arts in Journalism', 'code' => 'BA-JOUR', 'duration' => 3],
            ['name' => 'Bachelor of Arts in Communication', 'code' => 'BA-COMM', 'duration' => 3],
            ['name' => 'Bachelor of Arts in Development Studies', 'code' => 'BA-DEV', 'duration' => 3],

            // Business and Management
            ['name' => 'Bachelor of Business Administration', 'code' => 'BBA', 'duration' => 3],
            ['name' => 'Bachelor of Commerce', 'code' => 'BCOMM', 'duration' => 3],
            ['name' => 'Bachelor of Science in Finance', 'code' => 'BSC-FIN', 'duration' => 3],
            ['name' => 'Bachelor of Science in Accounting', 'code' => 'BSC-ACC', 'duration' => 3],
            ['name' => 'Bachelor of Science in Marketing', 'code' => 'BSC-MKT', 'duration' => 3],
            ['name' => 'Bachelor of Science in Human Resource Management', 'code' => 'BSC-HRM', 'duration' => 3],
            ['name' => 'Master of Business Administration', 'code' => 'MBA', 'duration' => 2],
            ['name' => 'Bachelor of Science in Entrepreneurship', 'code' => 'BSC-ENT', 'duration' => 3],
            ['name' => 'Bachelor of Science in Supply Chain Management', 'code' => 'BSC-SCM', 'duration' => 3],
            ['name' => 'Bachelor of Science in Business Information Systems', 'code' => 'BSC-BIS', 'duration' => 3],

            // Education
            ['name' => 'Bachelor of Education', 'code' => 'BED', 'duration' => 3],
            ['name' => 'Bachelor of Education in Primary', 'code' => 'BED-PRI', 'duration' => 3],
            ['name' => 'Bachelor of Education in Secondary', 'code' => 'BED-SEC', 'duration' => 3],
            ['name' => 'Bachelor of Education in Special Needs', 'code' => 'BED-SN', 'duration' => 3],
            ['name' => 'Bachelor of Education in Early Childhood', 'code' => 'BED-EC', 'duration' => 3],

            // Health Sciences
            ['name' => 'Bachelor of Science in Nursing', 'code' => 'BSC-NUR', 'duration' => 4],
            ['name' => 'Bachelor of Medicine and Bachelor of Surgery', 'code' => 'MBBS', 'duration' => 5],
            ['name' => 'Bachelor of Pharmacy', 'code' => 'BPHARM', 'duration' => 4],
            ['name' => 'Bachelor of Science in Public Health', 'code' => 'BSC-PH', 'duration' => 3],
            ['name' => 'Bachelor of Science in Nutrition', 'code' => 'BSC-NUT', 'duration' => 3],
            ['name' => 'Bachelor of Science in Biomedical Science', 'code' => 'BSC-BMS', 'duration' => 3],
            ['name' => 'Bachelor of Dental Surgery', 'code' => 'BDS', 'duration' => 5],
            ['name' => 'Bachelor of Science in Medical Laboratory Science', 'code' => 'BSC-MLS', 'duration' => 4],
            ['name' => 'Bachelor of Science in Physiotherapy', 'code' => 'BSC-PT', 'duration' => 4],
            ['name' => 'Bachelor of Science in Radiography', 'code' => 'BSC-RAD', 'duration' => 4],

            // Additional programs to reach 50
            ['name' => 'Bachelor of Laws', 'code' => 'LLB', 'duration' => 4],
            ['name' => 'Bachelor of Science in Agriculture', 'code' => 'BSC-AGR', 'duration' => 4],
            ['name' => 'Bachelor of Science in Environmental Science', 'code' => 'BSC-ENV', 'duration' => 3],
            ['name' => 'Bachelor of Architecture', 'code' => 'BARCH', 'duration' => 5],
            ['name' => 'Bachelor of Fine Arts', 'code' => 'BFA', 'duration' => 4],
            ['name' => 'Bachelor of Music', 'code' => 'BMUS', 'duration' => 4],
            ['name' => 'Bachelor of Science in Statistics', 'code' => 'BSC-STAT', 'duration' => 3],
            ['name' => 'Bachelor of Science in Chemistry', 'code' => 'BSC-CHEM', 'duration' => 3],
            ['name' => 'Bachelor of Science in Biology', 'code' => 'BSC-BIO', 'duration' => 3],
            ['name' => 'Bachelor of Science in Geology', 'code' => 'BSC-GEO', 'duration' => 3],
        ];

        // Create exactly 50 programs by distributing across departments
        $programsPerDepartment = ceil(50 / count($departments));
        $programIndex = 0;

        foreach ($departments as $department) {
            $numProgramsForDept = min($programsPerDepartment, 50 - $programIndex);
            if ($numProgramsForDept <= 0) break;

            for ($i = 0; $i < $numProgramsForDept; $i++) {
                if ($programIndex >= count($programTemplates)) break;

                $prog = $programTemplates[$programIndex];
                $program = \App\Models\Program::create([
                    'name' => $prog['name'],
                    'description' => "{$prog['name']} program at {$department->name}",
                    'code' => $prog['code'],
                    'department_id' => $department->id,
                    'duration_years' => $prog['duration'],
                    'duration_unit' => 'years',
                    'tuition_fee' => rand(2000000, 5000000), // 2M - 5M UGX
                    'tenant_id' => $tenantId,
                ]);
                $programs[] = $program;
                $programIndex++;
            }
        }

        return $programs;
    }

    private function createLibraries($schoolLevel, $schoolName, $teachers, $tenantId)
    {
        $libraries = [];

        // Create one library per school level
        $librarian = $teachers->random();
        $library = \App\Models\Library::create([
            'name' => "{$schoolName} Library",
            'description' => "Main library for {$schoolLevel} level education at {$schoolName}",
            'school_level' => $schoolLevel,
            'librarian' => $librarian->name,
            'total_books' => rand(1000, 5000),
            'available_books' => rand(800, 4500),
            'tenant_id' => $tenantId,
        ]);

        $libraries[] = $library;
        return $libraries;
    }

    private function createLibraryResources($libraries, $teachers, $tenantId)
    {
        if (empty($libraries)) {
            return;
        }

        $library = $libraries[0]; // Use the first library

        $resources = [
            ['title' => 'Mathematics Textbook', 'category' => 'Academic'],
            ['title' => 'English Literature Guide', 'category' => 'Academic'],
            ['title' => 'Science Lab Manual', 'category' => 'Academic'],
            ['title' => 'History Reference Book', 'category' => 'Academic'],
            ['title' => 'Geography Atlas', 'category' => 'Academic'],
            ['title' => 'Computer Science Guide', 'category' => 'Academic'],
            ['title' => 'Art Techniques Handbook', 'category' => 'Creative'],
            ['title' => 'Music Theory Basics', 'category' => 'Creative'],
            ['title' => 'Physical Education Manual', 'category' => 'Sports'],
            ['title' => 'Business Studies Guide', 'category' => 'Academic'],
            ['title' => 'Economics Principles', 'category' => 'Academic'],
            ['title' => 'Psychology Fundamentals', 'category' => 'Academic'],
        ];

        foreach ($resources as $resource) {
            $teacher = $teachers->random();
            \App\Models\LibraryResource::create([
                'title' => $resource['title'],
                'description' => "Educational resource: {$resource['title']}",
                'file_path' => 'library/' . strtolower(str_replace(' ', '_', $resource['title'])) . '.pdf',
                'type' => 'application/pdf',
                'category' => $resource['category'],
                'uploaded_by' => $teacher->id,
                'library_id' => $library->id,
                'tenant_id' => $tenantId,
            ]);
        }
    }

    private function enrollTertiaryStudentsInCourses($programs, $students, $tenantId)
    {
        $this->command->info("📚 Enrolling tertiary students in courses...");

        foreach ($students as $student) {
            // Each student takes 5 courses per semester
            $numCoursesToEnroll = 5;

            // Get all courses from all programs (since students can take courses from different programs)
            $allCourses = collect();
            foreach ($programs as $program) {
                $programCourses = \App\Models\Course::where('program_id', $program->id)
                    ->where('tenant_id', $tenantId)
                    ->get();
                $allCourses = $allCourses->merge($programCourses);
            }

            if ($allCourses->count() >= $numCoursesToEnroll) {
                $selectedCourses = $allCourses->random($numCoursesToEnroll);

                foreach ($selectedCourses as $course) {
                    // Check if already enrolled (avoid duplicates)
                    $existingEnrollment = \DB::table('course_student')
                        ->where('course_id', $course->id)
                        ->where('student_id', $student->id)
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$existingEnrollment) {
                        \DB::table('course_student')->insert([
                            'course_id' => $course->id,
                            'student_id' => $student->id,
                            'semester' => 'Semester 1',
                            'academic_year' => date('Y'),
                            'status' => 'enrolled',
                            'tenant_id' => $tenantId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }

        $this->command->info("✅ Tertiary students enrolled in courses");
    }

    private function calculateGrade($marks, $totalMarks)
    {
        $percentage = ($marks / $totalMarks) * 100;

        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        if ($percentage >= 30) return 'D';
        return 'F';
    }

}