// User Types
export interface User {
  id: number;
  name: string;
  email: string;
  role: 'student' | 'teacher' | 'admin' | 'superadmin';
  tenant_id?: number;
  profile_picture?: string;
  phone_number?: string;
  address?: string;
  gender?: 'male' | 'female' | 'other';
  email_verified_at?: string;
  created_at: string;
  updated_at: string;
}

// Authentication Types
export interface LoginCredentials {
  email: string;
  password: string;
}

export interface RegisterData {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
  role: 'student' | 'teacher' | 'admin';
}

export interface AuthResponse {
  user: User;
  token: string;
  token_type: string;
  expires_in: number;
}

// Course Types
export interface Course {
  id: number;
  name: string;
  description?: string;
  class_id: number;
  teacher_id: number;
  tenant_id: number;
  created_at: string;
  updated_at: string;
  schoolClass?: SchoolClass;
  teacher?: User;
  assignments?: Assignment[];
}

// Class Types
export interface SchoolClass {
  id: number;
  name: string;
  description?: string;
  teacher_id: number;
  tenant_id: number;
  created_at: string;
  updated_at: string;
  teacher?: User;
  students?: User[];
  courses?: Course[];
}

// Assignment Types
export interface Assignment {
  id: number;
  title: string;
  description?: string;
  course_id: number;
  due_date: string;
  file_path?: string;
  tenant_id: number;
  created_at: string;
  updated_at: string;
  course?: Course;
  submissions?: AssignmentSubmission[];
}

export interface AssignmentSubmission {
  id: number;
  assignment_id: number;
  student_id: number;
  file_path?: string;
  submitted_at?: string;
  grade?: number;
  feedback?: string;
  status: 'draft' | 'submitted' | 'graded';
  created_at: string;
  updated_at: string;
  assignment?: Assignment;
  student?: User;
}

// Exam Types
export interface Exam {
  id: number;
  title: string;
  description?: string;
  course_id: number;
  exam_date: string;
  duration: number; // in minutes
  total_marks: number;
  tenant_id: number;
  created_at: string;
  updated_at: string;
  course?: Course;
  results?: ExamResult[];
}

export interface ExamResult {
  id: number;
  exam_id: number;
  student_id: number;
  marks_obtained?: number;
  grade?: string;
  remarks?: string;
  created_at: string;
  updated_at: string;
  exam?: Exam;
  student?: User;
}

// Payment Types
export interface Invoice {
  id: number;
  student_id: number;
  amount: number;
  description: string;
  status: 'pending' | 'paid' | 'overdue';
  due_date?: string;
  tenant_id: number;
  created_at: string;
  updated_at: string;
  student?: User;
  payments?: Payment[];
}

export interface Payment {
  id: number;
  invoice_id: number;
  amount: number;
  payment_method: 'card' | 'bank_transfer' | 'cash';
  transaction_id: string;
  status: 'pending' | 'completed' | 'failed';
  created_at: string;
  updated_at: string;
  invoice?: Invoice;
}

// Library Types
export interface LibraryResource {
  id: number;
  title: string;
  description?: string;
  file_path: string;
  type: string;
  category: string;
  uploaded_by: number;
  borrowed_by?: number;
  borrowed_at?: string;
  due_date?: string;
  status: 'available' | 'borrowed';
  tenant_id: number;
  created_at: string;
  updated_at: string;
  uploader?: User;
}

// Notification Types
export interface Notification {
  id: number;
  user_id: number;
  title: string;
  message: string;
  type: string;
  read: boolean;
  created_at: string;
  updated_at: string;
  user?: User;
}

// Achievement Types
export interface Achievement {
  id: number;
  student_id: number;
  title: string;
  description: string;
  type: string;
  earned_at: string;
  created_at: string;
  updated_at: string;
  student?: User;
}

// API Response Types
export interface ApiResponse<T> {
  success: boolean;
  data?: T;
  message?: string;
  errors?: Record<string, string[]>;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}

// Navigation Types
export type RootStackParamList = {
  Auth: undefined;
  StudentTabs: undefined;
  TeacherTabs: undefined;
  AdminTabs: undefined;
  Login: undefined;
  Register: undefined;
  ForgotPassword: undefined;
  AssignmentDetail: { assignment: Assignment };
  CourseDetail: { course: Course };
};

export type StudentTabParamList = {
  Dashboard: undefined;
  Assignments: undefined;
  Courses: undefined;
  Grades: undefined;
  Library: undefined;
  Fees: undefined;
  Settings: undefined;
};

export type TeacherTabParamList = {
  Dashboard: undefined;
  Classes: undefined;
  Assignments: undefined;
  Exams: undefined;
  Resources: undefined;
  Settings: undefined;
};

export type AdminTabParamList = {
  Dashboard: undefined;
  Users: undefined;
  Classes: undefined;
  Courses: undefined;
  Analytics: undefined;
  Settings: undefined;
};

// Form Types
export interface LoginForm {
  email: string;
  password: string;
  remember?: boolean;
}

export interface RegisterForm {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
  role: 'student' | 'teacher' | 'admin';
}

export interface ProfileUpdateForm {
  name: string;
  email: string;
  phone_number?: string;
  address?: string;
  gender?: 'male' | 'female' | 'other';
}

export interface PasswordUpdateForm {
  current_password: string;
  password: string;
  password_confirmation: string;
}

// App State Types
export interface AppState {
  isLoading: boolean;
  isAuthenticated: boolean;
  user: User | null;
  error: string | null;
}

// API Configuration
export interface ApiConfig {
  baseURL: string;
  timeout: number;
  headers: Record<string, string>;
}