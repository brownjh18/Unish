<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private string $password;

    private int $teacherSeq = 1;

    private int $studentSeq = 1;

    public function run(): void
    {
        $this->password = Hash::make('password');

        $this->command?->info('Removing demo users and demo tenant...');
        $this->removeDemoData();

        $this->command?->info('Seeding superadmin...');
        $this->call(SuperAdminSeeder::class);

        $schools = $this->schoolDefinitions();

        foreach ($schools as $index => $school) {
            $this->command?->info('Seeding school '.($index + 1).'/15: '.$school['name']);
            $this->seedSchool($school);
        }

        $this->command?->info('Seeding complete.');
    }

    private function removeDemoData(): void
    {
        $demoEmails = ['admin@unish.test', 'teacher@unish.test', 'student@unish.test'];
        $demoTenantIds = ['demo-school', 'school1'];

        $demoUserIds = User::withoutGlobalScopes()->whereIn('email', $demoEmails)->pluck('id');
        $demoTenantUserIds = User::withoutGlobalScopes()->whereIn('tenant_id', $demoTenantIds)->pluck('id');
        $userIds = $demoUserIds->merge($demoTenantUserIds)->unique()->values();

        DB::statement('PRAGMA foreign_keys = OFF');
        try {
            if ($userIds->isNotEmpty()) {
                DB::table('assignment_submissions')->whereIn('student_id', $userIds)->delete();
                DB::table('exam_results')->whereIn('student_id', $userIds)->delete();
                DB::table('attendances')->whereIn('student_id', $userIds)->orWhereIn('teacher_id', $userIds)->delete();
                DB::table('class_student')->whereIn('student_id', $userIds)->delete();
                DB::table('course_student')->whereIn('student_id', $userIds)->delete();
                DB::table('achievements')->whereIn('student_id', $userIds)->delete();
                DB::table('invoices')->whereIn('student_id', $userIds)->delete();
                DB::table('library_resources')->whereIn('uploaded_by', $userIds)->orWhereIn('borrowed_by', $userIds)->delete();
            }

            foreach ($demoTenantIds as $tenantId) {
                DB::table('assignment_submissions')->where('tenant_id', $tenantId)->delete();
                DB::table('exam_results')->where('tenant_id', $tenantId)->delete();
                DB::table('attendances')->where('tenant_id', $tenantId)->delete();
                DB::table('class_student')->whereIn('class_id', function ($q) use ($tenantId) {
                    $q->select('id')->from('school_classes')->where('tenant_id', $tenantId);
                })->delete();
                DB::table('course_student')->where('tenant_id', $tenantId)->delete();
                DB::table('assignments')->where('tenant_id', $tenantId)->delete();
                DB::table('exams')->where('tenant_id', $tenantId)->delete();
                DB::table('timetables')->where('tenant_id', $tenantId)->delete();
                DB::table('courses')->where('tenant_id', $tenantId)->delete();
                DB::table('school_classes')->where('tenant_id', $tenantId)->delete();
                DB::table('invoices')->where('tenant_id', $tenantId)->delete();
                DB::table('payments')->where('tenant_id', $tenantId)->delete();
                DB::table('library_resources')->where('tenant_id', $tenantId)->delete();
                DB::table('achievements')->where('tenant_id', $tenantId)->delete();
                DB::table('grading_scales')->where('tenant_id', $tenantId)->delete();
            }

            User::withoutGlobalScopes()->whereIn('email', $demoEmails)->delete();
            User::withoutGlobalScopes()->whereIn('tenant_id', $demoTenantIds)->delete();
            DB::table('domains')->whereIn('tenant_id', $demoTenantIds)->delete();
            DB::table('tenants')->whereIn('id', $demoTenantIds)->delete();
        } finally {
            DB::statement('PRAGMA foreign_keys = ON');
        }
    }

    private function seedSchool(array $school): void
    {
        $tenant = Tenant::updateOrCreate(
            ['id' => $school['id']],
            [
                'data' => [
                    'school_name' => $school['name'],
                    'status' => 'active',
                    'address' => $school['address'],
                    'phone' => $school['phone'],
                    'email' => 'info@'.$school['domain'],
                    'website' => 'https://'.$school['domain'],
                    'programs' => $school['programs'] ?? [],
                ],
                'school_level' => $school['level'],
                'school_category' => $school['category'] ?? null,
                'verification_status' => 'verified',
                'verified_at' => now(),
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]
        );

        app()->instance('currentTenantId', $tenant->id);

        // Keep the tenant's public domain in sync so availability checks are accurate.
        Domain::updateOrCreate(
            ['domain' => $school['domain']],
            ['tenant_id' => $tenant->id]
        );

        $classes = $this->seedClasses($tenant, $school);
        $teachers = $this->seedTeachers($tenant, $school, $classes);
        $this->seedStudents($tenant, $school, $classes);
        $this->seedCoursesAndAssessments($tenant, $school, $classes, $teachers);

        app()->forgetInstance('currentTenantId');
    }

    private function seedClasses(Tenant $tenant, array $school): array
    {
        $classNames = $this->classNames($school);
        $classes = [];

        foreach ($classNames as $name) {
            $classes[] = SchoolClass::withoutGlobalScopes()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $name],
                ['description' => $name.' at '.$school['name'], 'teacher_id' => null]
            );
        }

        return $classes;
    }

    private function seedTeachers(Tenant $tenant, array $school, array $classes): array
    {
        $teachers = [];
        $classCount = count($classes);

        for ($i = 1; $i <= 30; $i++) {
            $isAdmin = $i === 1;
            $isClassTeacher = $i <= $classCount;
            $name = $this->teacherName($school['slug'], $i, $isAdmin);
            $email = $this->teacherEmail($school['slug'], $i, $isAdmin);

            $teacher = User::withoutGlobalScopes()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => $this->password,
                    'role' => $isAdmin ? 'admin' : 'teacher',
                    'email_verified_at' => now(),
                    'tenant_id' => $tenant->id,
                ]
            );

            $teachers[] = $teacher;

            if ($isClassTeacher) {
                $class = $classes[$i - 1];
                $class->teacher_id = $teacher->id;
                $class->tenant_id = $tenant->id;
                $class->save();
            }
        }

        return $teachers;
    }

    private function seedStudents(Tenant $tenant, array $school, array $classes): void
    {
        foreach ($classes as $classIndex => $class) {
            for ($s = 1; $s <= 20; $s++) {
                $seq = ($classIndex * 20) + $s;
                $email = sprintf('%s.student%03d@%s', $school['slug'], $seq, $school['domain']);
                $name = $this->studentName($school['slug'], $seq);

                $student = User::withoutGlobalScopes()->updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => $this->password,
                        'role' => 'student',
                        'email_verified_at' => now(),
                        'tenant_id' => $tenant->id,
                    ]
                );

                DB::table('class_student')->updateOrInsert(
                    ['class_id' => $class->id, 'student_id' => $student->id],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }

    private function seedCoursesAndAssessments(Tenant $tenant, array $school, array $classes, array $teachers): void
    {
        $classCount = count($classes);

        foreach ($classes as $classIndex => $class) {
            $classStudentIds = DB::table('class_student')->where('class_id', $class->id)->pluck('student_id')->all();
            $courseDefs = $this->courseCatalog($school, $class->name, $classIndex);

            foreach ($courseDefs as $courseIndex => $def) {
                $teacher = $this->pickCourseTeacher($teachers, $classCount, $classIndex, $courseIndex);

                $course = Course::withoutGlobalScopes()->updateOrCreate(
                    ['tenant_id' => $tenant->id, 'class_id' => $class->id, 'name' => $def['name']],
                    [
                        'description' => $def['description'],
                        'teacher_id' => $teacher->id,
                        'is_compulsory' => $def['compulsory'],
                        'curriculum' => $def['curriculum'],
                    ]
                );

                DB::table('course_student')->where('course_id', $course->id)->delete();
                if (! $def['compulsory']) {
                    $enrolled = array_slice($classStudentIds, 0, $def['students']);
                    foreach ($enrolled as $studentId) {
                        DB::table('course_student')->updateOrInsert(
                            ['course_id' => $course->id, 'student_id' => $studentId],
                            ['tenant_id' => $tenant->id, 'created_at' => now(), 'updated_at' => now()]
                        );
                    }
                }

                $this->seedAssignmentsForCourse($tenant, $course, $class);
                $this->seedExamForCourse($tenant, $course);
            }
        }
    }

    private function seedAssignmentsForCourse(Tenant $tenant, Course $course, SchoolClass $class): void
    {
        $baseDate = now()->startOfWeek()->addWeeks(1);
        $items = [
            ['title' => 'Coursework 1: '.$course->name, 'type' => 'coursework', 'days' => 7],
            ['title' => 'Homework 1: '.$course->name, 'type' => 'homework', 'days' => 3],
            ['title' => 'Class Test: '.$course->name, 'type' => 'test', 'days' => 14],
            ['title' => 'Project Work: '.$course->name, 'type' => 'coursework', 'days' => 21],
        ];

        foreach ($items as $item) {
            Assignment::withoutGlobalScopes()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'course_id' => $course->id, 'title' => $item['title']],
                [
                    'description' => ucfirst($item['type']).' for '.$class->name.' in '.$course->name.' ('.$course->curriculum.' syllabus).',
                    'due_date' => $baseDate->copy()->addDays($item['days']),
                    'file_path' => null,
                ]
            );
        }
    }

    private function seedExamForCourse(Tenant $tenant, Course $course): void
    {
        Exam::withoutGlobalScopes()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'course_id' => $course->id, 'title' => 'End of Term Exam: '.$course->name],
            [
                'description' => 'Formal exam assessment for '.$course->name.' ('.$course->curriculum.' syllabus).',
                'exam_date' => now()->startOfMonth()->addMonth()->addDays(10),
                'duration' => 120,
                'total_marks' => 100,
                'status' => 'published',
            ]
        );
    }

    private function pickCourseTeacher(array $teachers, int $classCount, int $classIndex, int $courseIndex): User
    {
        $poolStart = $classCount; // after class teachers/admins at front; index 0 is admin, 1..classCount-1 class teachers
        $pool = array_slice($teachers, 1); // exclude school admin from teaching load? admin can teach; include
        $idx = ($classIndex * 7 + $courseIndex) % count($pool);

        return $pool[$idx];
    }

    private function teacherEmail(string $slug, int $i, bool $isAdmin): string
    {
        if ($isAdmin) {
            return 'admin@'.$slug.'.unish.test';
        }

        return sprintf('teacher%02d@%s.unish.test', $i - 1, $slug);
    }

    private function teacherName(string $slug, int $i, bool $isAdmin): string
    {
        $first = ['James', 'Mary', 'John', 'Grace', 'Peter', 'Sarah', 'David', 'Ruth', 'Michael', 'Esther', 'Daniel', 'Alice', 'Paul', 'Jane', 'Robert', 'Agnes', 'Samuel', 'Rose', 'Joseph', 'Lucy', 'Thomas', 'Martha', 'Charles', 'Dorah', 'Andrew', 'Florence', 'Mark', 'Catherine', 'Simon', 'Naomi'];
        $last = ['Okello', 'Namusoke', 'Kato', 'Achieng', 'Mwangi', 'Nabirye', 'Ouma', 'Wanjiku', 'Byaruhanga', 'Nansubuga', 'Tumwine', 'Auma', 'Mugisha', 'Namara', 'Otieno', 'Kagwa', 'Ssentongo', 'Namutebi', 'Kamau', 'Adongo', 'Lwanga', 'Akello', 'Njoroge', 'Babirye', 'Ssekandi', 'Mwesigwa', 'Nanyonga', 'Ochieng', 'Mutebi', 'Nakirya'];
        $idx = ($i - 1) % count($first);
        $lidx = (($i - 1) * 3 + strlen($slug)) % count($last);
        $name = $first[$idx].' '.$last[$lidx];

        return $isAdmin ? $name.' (School Admin)' : $name;
    }

    private function studentName(string $slug, int $seq): string
    {
        $first = ['Amina', 'Brian', 'Cynthia', 'Denis', 'Emily', 'Frank', 'Gloria', 'Henry', 'Irene', 'Joel', 'Kevin', 'Lilian', 'Moses', 'Nadia', 'Oscar', 'Patricia', 'Quinn', 'Rita', 'Steven', 'Tina', 'Umar', 'Violet', 'William', 'Xena', 'Yusuf', 'Zoe', 'Allan', 'Brenda', 'Caleb', 'Diana'];
        $last = ['Ssempa', 'Nankya', 'Kigozi', 'Ategeka', 'Nabukenya', 'Mugabi', 'Katushabe', 'Ssekiranda', 'Namugga', 'Opio', 'Waiswa', 'Asiimwe', 'Kato', 'Namirembe', 'Lubega', 'Nakirijja', 'Mayanja', 'Atuhaire', 'Ssemakula', 'Nakato'];
        $f = $first[($seq - 1) % count($first)];
        $l = $last[(($seq - 1) + strlen($slug)) % count($last)];

        return $f.' '.$l;
    }

    private function classNames(array $school): array
    {
        $level = $school['level'];
        $category = $school['category'] ?? null;

        if ($level === 'primary' && $category === 'local') {
            return ['P1', 'P2', 'P3', 'P4', 'P5', 'P6', 'P7'];
        }
        if ($level === 'primary') { // international
            return ['Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6'];
        }
        if ($level === 'secondary' && $category === 'o-level') {
            return ['S1', 'S2', 'S3', 'S4'];
        }
        if ($level === 'secondary' && $category === 'a-level') {
            return ['S5', 'S6'];
        }
        if ($level === 'secondary') { // both
            return ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'];
        }
        if ($level === 'tertiary') {
            $classes = [];
            foreach (($school['programs'] ?? ['General Program']) as $program) {
                foreach (['Year 1', 'Year 2', 'Year 3'] as $year) {
                    $classes[] = $year.' - '.$program;
                }
            }

            return $classes;
        }

        return ['Class A'];
    }

    private function schoolDefinitions(): array
    {
        return [
            ['id' => 'pri-greenhill', 'slug' => 'greenhill', 'name' => 'Greenhill Primary School', 'level' => 'primary', 'category' => 'local', 'domain' => 'greenhill.ac.ug', 'address' => 'Kampala, Uganda', 'phone' => '+256-700-100-001'],
            ['id' => 'pri-lakeside', 'slug' => 'lakeside', 'name' => 'Lakeside Primary Academy', 'level' => 'primary', 'category' => 'local', 'domain' => 'lakeside.ac.ug', 'address' => 'Entebbe, Uganda', 'phone' => '+256-700-100-002'],
            ['id' => 'pri-sunrise', 'slug' => 'sunrise', 'name' => 'Sunrise Primary School', 'level' => 'primary', 'category' => 'local', 'domain' => 'sunrise.ac.ug', 'address' => 'Jinja, Uganda', 'phone' => '+256-700-100-003'],
            ['id' => 'pri-hillside', 'slug' => 'hillside', 'name' => 'Hillside International Primary', 'level' => 'primary', 'category' => 'international', 'domain' => 'hillside.ac.ug', 'address' => 'Mbarara, Uganda', 'phone' => '+256-700-100-004'],
            ['id' => 'pri-riverbend', 'slug' => 'riverbend', 'name' => 'Riverbend International Primary', 'level' => 'primary', 'category' => 'international', 'domain' => 'riverbend.ac.ug', 'address' => 'Gulu, Uganda', 'phone' => '+256-700-100-005'],

            ['id' => 'sec-victory', 'slug' => 'victory', 'name' => 'Victory Secondary School', 'level' => 'secondary', 'category' => 'o-level', 'domain' => 'victory.ac.ug', 'address' => 'Kampala, Uganda', 'phone' => '+256-700-200-001'],
            ['id' => 'sec-starlight', 'slug' => 'starlight', 'name' => 'Starlight Secondary School', 'level' => 'secondary', 'category' => 'a-level', 'domain' => 'starlight.ac.ug', 'address' => 'Mukono, Uganda', 'phone' => '+256-700-200-002'],
            ['id' => 'sec-crestview', 'slug' => 'crestview', 'name' => 'Crestview International College', 'level' => 'secondary', 'category' => 'both', 'domain' => 'crestview.ac.ug', 'address' => 'Kampala, Uganda', 'phone' => '+256-700-200-003'],
            ['id' => 'sec-northern', 'slug' => 'northern', 'name' => 'Northern Lights Secondary School', 'level' => 'secondary', 'category' => 'o-level', 'domain' => 'northern.ac.ug', 'address' => 'Lira, Uganda', 'phone' => '+256-700-200-004'],
            ['id' => 'sec-highland', 'slug' => 'highland', 'name' => 'Highland Secondary Academy', 'level' => 'secondary', 'category' => 'both', 'domain' => 'highland.ac.ug', 'address' => 'Fort Portal, Uganda', 'phone' => '+256-700-200-005'],

            ['id' => 'ter-nile', 'slug' => 'nile', 'name' => 'Nile Institute of Technology', 'level' => 'tertiary', 'category' => 'tertiary', 'domain' => 'nile.ac.ug', 'address' => 'Kampala, Uganda', 'phone' => '+256-700-300-001', 'programs' => ['Bachelor of Computer Science', 'Bachelor of Information Technology']],
            ['id' => 'ter-summit', 'slug' => 'summit', 'name' => 'Summit Business University', 'level' => 'tertiary', 'category' => 'tertiary', 'domain' => 'summit.ac.ug', 'address' => 'Kampala, Uganda', 'phone' => '+256-700-300-002', 'programs' => ['Bachelor of Business Administration', 'Bachelor of Commerce']],
            ['id' => 'ter-royal', 'slug' => 'royal', 'name' => 'Royal College of Science', 'level' => 'tertiary', 'category' => 'tertiary', 'domain' => 'royal.ac.ug', 'address' => 'Entebbe, Uganda', 'phone' => '+256-700-300-003', 'programs' => ['Bachelor of Science in Engineering', 'Bachelor of Applied Sciences']],
            ['id' => 'ter-global', 'slug' => 'global', 'name' => 'Global International University', 'level' => 'tertiary', 'category' => 'tertiary', 'domain' => 'global.ac.ug', 'address' => 'Kampala, Uganda', 'phone' => '+256-700-300-004', 'programs' => ['Bachelor of International Relations', 'Bachelor of Public Health']],
            ['id' => 'ter-heritage', 'slug' => 'heritage', 'name' => 'Heritage College of Education', 'level' => 'tertiary', 'category' => 'tertiary', 'domain' => 'heritage.ac.ug', 'address' => 'Mbarara, Uganda', 'phone' => '+256-700-300-005', 'programs' => ['Bachelor of Education', 'Bachelor of Early Childhood Education']],
        ];
    }

    private function courseCatalog(array $school, string $className, int $classIndex): array
    {
        $level = $school['level'];
        $category = $school['category'] ?? null;

        if ($level === 'primary') {
            return $this->primaryCourses($category === 'international', $classIndex);
        }
        if ($level === 'secondary') {
            return $this->secondaryCourses($category ?? 'both', $className);
        }

        return $this->tertiaryCourses($className);
    }

    private function primaryCourses(bool $international, int $classIndex): array
    {
        $local = [
            [['name' => 'English', 'description' => 'Reading, writing and comprehension.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Numeracy and problem solving.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Literacy I', 'description' => 'Local language literacy.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Science', 'description' => 'Basic science and environment.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Social Studies', 'description' => 'Community and citizenship.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Religious Education', 'description' => 'Values and religious studies.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 12], ['name' => 'Physical Education', 'description' => 'Sports and physical fitness.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 10]],
            [['name' => 'English', 'description' => 'Grammar and composition.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Arithmetic and shapes.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Literacy II', 'description' => 'Reading and local language.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Integrated Science', 'description' => 'Plants, animals, materials.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Social Studies', 'description' => 'History and geography basics.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Creative Arts', 'description' => 'Art, music and craft.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 11], ['name' => 'Agriculture', 'description' => 'School garden basics.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 9]],
            [['name' => 'English', 'description' => 'Comprehension and writing.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Multiplication and fractions.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Science', 'description' => 'Life cycles and energy.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Social Studies', 'description' => 'Uganda and East Africa.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Kiswahili', 'description' => 'Basic Kiswahili communication.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Computer Studies', 'description' => 'Basic ICT skills.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 12], ['name' => 'Music', 'description' => 'Singing and rhythm.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 10]],
            [['name' => 'English', 'description' => 'Grammar and composition.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Decimals and geometry.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Science', 'description' => 'Human body and matter.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Social Studies', 'description' => 'Geography and civics.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Kiswahili', 'description' => 'Kiswahili grammar and reading.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Home Economics', 'description' => 'Nutrition and life skills.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 11], ['name' => 'Art and Technology', 'description' => 'Design and making.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 9]],
            [['name' => 'English', 'description' => 'Advanced comprehension.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Ratios, percentages, data.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Science', 'description' => 'Scientific investigation.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Social Studies', 'description' => 'Economics and governance.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Kiswahili', 'description' => 'Kiswahili composition.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'ICT', 'description' => 'Computer applications.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 12], ['name' => 'Performing Arts', 'description' => 'Drama and music.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 10]],
            [['name' => 'English', 'description' => 'Exam preparation and writing.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Problem solving and revision.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Science', 'description' => 'Integrated science revision.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Social Studies', 'description' => 'Mapwork and civics.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Kiswahili', 'description' => 'Kiswahili exam skills.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Agriculture', 'description' => 'Practical agriculture.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 11], ['name' => 'Library Skills', 'description' => 'Research and reading.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 9]],
            [['name' => 'English', 'description' => 'PLE preparation English.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'PLE preparation mathematics.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Science', 'description' => 'PLE preparation science.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Social Studies', 'description' => 'PLE preparation SST.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'Kiswahili', 'description' => 'Kiswahili language.', 'compulsory' => true, 'curriculum' => 'Local (NCDC)', 'students' => 20], ['name' => 'ICT', 'description' => 'Digital skills.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 12], ['name' => 'Art and Craft', 'description' => 'Creative practical work.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 10]],
        ];

        $intl = [
            [['name' => 'English Language', 'description' => 'Cambridge primary English.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Cambridge primary maths.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Science', 'description' => 'Cambridge primary science.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Global Perspectives', 'description' => 'Global awareness and skills.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'ICT', 'description' => 'Digital literacy.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'French', 'description' => 'Beginner French.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 12], ['name' => 'Art & Design', 'description' => 'Creative arts.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 10]],
            [['name' => 'English Language', 'description' => 'Reading and writing development.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Number and problem solving.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Science', 'description' => 'Inquiry-based science.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Global Perspectives', 'description' => 'Projects and collaboration.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'ICT', 'description' => 'Computing skills.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Music', 'description' => 'Music and performance.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 11], ['name' => 'Physical Education', 'description' => 'Fitness and teamwork.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 9]],
            [['name' => 'English Language', 'description' => 'Literacy and grammar.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Fractions and measurement.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Science', 'description' => 'Biology, chemistry, physics intro.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Global Perspectives', 'description' => 'Research and communication.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'ICT', 'description' => 'Coding basics.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'French', 'description' => 'Elementary French.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 10], ['name' => 'Drama', 'description' => 'Speech and drama.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 12]],
            [['name' => 'English Language', 'description' => 'Advanced literacy.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Algebra and geometry.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Science', 'description' => 'Scientific enquiry.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Global Perspectives', 'description' => 'Global challenges.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'ICT', 'description' => 'Digital projects.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Art & Design', 'description' => 'Visual design.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 11], ['name' => 'Kiswahili', 'description' => 'Local language option.', 'compulsory' => false, 'curriculum' => 'Local (NCDC)', 'students' => 9]],
            [['name' => 'English Language', 'description' => 'Cambridge checkpoint prep.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Checkpoint prep maths.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Science', 'description' => 'Checkpoint prep science.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Global Perspectives', 'description' => 'Research project.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'ICT', 'description' => 'Applied computing.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'French', 'description' => 'Intermediate French.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 10], ['name' => 'Music', 'description' => 'Music theory and practice.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 12]],
            [['name' => 'English Language', 'description' => 'Advanced English skills.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Mathematics', 'description' => 'Advanced primary maths.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Science', 'description' => 'Advanced primary science.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Global Perspectives', 'description' => 'Capstone project.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'ICT', 'description' => 'Robotics/coding.', 'compulsory' => true, 'curriculum' => 'International (Cambridge)', 'students' => 20], ['name' => 'Physical Education', 'description' => 'Sports and health.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 11], ['name' => 'Art & Design', 'description' => 'Portfolio art.', 'compulsory' => false, 'curriculum' => 'International (Cambridge)', 'students' => 9]],
        ];

        $set = $international ? $intl : $local;

        return $set[$classIndex % count($set)];
    }

    private function secondaryCourses(string $category, string $className): array
    {
        $isA = str_starts_with($className, 'S5') || str_starts_with($className, 'S6');
        $isO = ! $isA;
        $intl = ($category === 'both');

        if ($isO) {
            $courses = [
                ['name' => 'English Language', 'description' => 'O-Level English.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
                ['name' => 'Mathematics', 'description' => 'O-Level Mathematics.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
                ['name' => 'Biology', 'description' => 'O-Level Biology.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
                ['name' => 'Chemistry', 'description' => 'O-Level Chemistry.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
                ['name' => 'Physics', 'description' => 'O-Level Physics.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
                ['name' => 'History', 'description' => 'East African and world history.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
                ['name' => 'Geography', 'description' => 'Physical and human geography.', 'compulsory' => false, 'curriculum' => 'Local (UNE B)', 'students' => 12],
                ['name' => 'Computer Studies', 'description' => 'Practical ICT.', 'compulsory' => false, 'curriculum' => 'Local (UNE B)', 'students' => 10],
            ];
            if ($intl) {
                $courses[] = ['name' => 'Cambridge IGCSE English', 'description' => 'International English.', 'compulsory' => false, 'curriculum' => 'International (Cambridge IGCSE)', 'students' => 10];
            }

            return $courses;
        }

        $courses = [
            ['name' => 'General Paper', 'description' => 'A-Level communication and reasoning.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
            ['name' => 'Mathematics', 'description' => 'A-Level pure math.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
            ['name' => 'Physics', 'description' => 'A-Level Physics.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
            ['name' => 'Chemistry', 'description' => 'A-Level Chemistry.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
            ['name' => 'Biology', 'description' => 'A-Level Biology.', 'compulsory' => true, 'curriculum' => 'Local (UNE B)', 'students' => 20],
            ['name' => 'Economics', 'description' => 'A-Level economics.', 'compulsory' => false, 'curriculum' => 'Local (UNE B)', 'students' => 12],
            ['name' => 'Computer Science', 'description' => 'Programming and systems.', 'compulsory' => false, 'curriculum' => 'Local (UNE B)', 'students' => 10],
        ];
        if ($intl) {
            $courses[] = ['name' => 'Cambridge AS Mathematics', 'description' => 'International advanced math.', 'compulsory' => false, 'curriculum' => 'International (Cambridge A-Level)', 'students' => 10];
        }

        return $courses;
    }

    private function tertiaryCourses(string $className): array
    {
        $year = str_contains($className, 'Year 1') ? 1 : (str_contains($className, 'Year 2') ? 2 : 3);
        $catalog = [
            1 => [
                ['name' => 'Communication Skills', 'description' => 'Academic writing and presentation.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Introduction to ICT', 'description' => 'Digital and computing foundations.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Foundational Theory', 'description' => 'Core program foundations.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Research Basics', 'description' => 'Intro to research methods.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'International Professional Skills', 'description' => 'Global workplace skills.', 'compulsory' => true, 'curriculum' => 'International (Pearson BTEC)', 'students' => 20],
                ['name' => 'Entrepreneurship', 'description' => 'Innovation and startups.', 'compulsory' => false, 'curriculum' => 'Local (NCHE)', 'students' => 12],
                ['name' => 'Foreign Language', 'description' => 'Professional language option.', 'compulsory' => false, 'curriculum' => 'International (DELF)', 'students' => 8],
            ],
            2 => [
                ['name' => 'Applied Methods', 'description' => 'Applied program methods.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Data and Analysis', 'description' => 'Data analysis for decisions.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Project Planning', 'description' => 'Project management fundamentals.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Industry Practice', 'description' => 'Practical industry skills.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'International Standards', 'description' => 'Global industry standards.', 'compulsory' => true, 'curriculum' => 'International (Pearson BTEC)', 'students' => 20],
                ['name' => 'Leadership', 'description' => 'Leadership and teamwork.', 'compulsory' => false, 'curriculum' => 'Local (NCHE)', 'students' => 11],
                ['name' => 'Digital Innovation', 'description' => 'Emerging digital tools.', 'compulsory' => false, 'curriculum' => 'International (IBM Skills)', 'students' => 10],
            ],
            3 => [
                ['name' => 'Advanced Specialization', 'description' => 'Advanced program specialization.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Research Project', 'description' => 'Capstone research project.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Ethics and Governance', 'description' => 'Professional ethics.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'Strategic Practice', 'description' => 'Strategy and execution.', 'compulsory' => true, 'curriculum' => 'Local (NCHE)', 'students' => 20],
                ['name' => 'International Capstone', 'description' => 'Global case/capstone.', 'compulsory' => true, 'curriculum' => 'International (Pearson BTEC)', 'students' => 20],
                ['name' => 'Consultancy Skills', 'description' => 'Consulting and advisory.', 'compulsory' => false, 'curriculum' => 'Local (NCHE)', 'students' => 12],
                ['name' => 'Global Trends', 'description' => 'International industry trends.', 'compulsory' => false, 'curriculum' => 'International (UN SDG-aligned)', 'students' => 9],
            ],
        ];

        return $catalog[$year];
    }
}
