import axios, { AxiosInstance, AxiosResponse } from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { ApiConfig, ApiResponse, User, LoginCredentials, RegisterData } from '../types';

class ApiService {
  private api: AxiosInstance;
  private baseURL: string;

  constructor() {
    this.baseURL = __DEV__
      ? 'http://localhost:8000/api' // Development URL
      : 'https://your-production-domain.com/api'; // Production URL

    this.api = axios.create({
      baseURL: this.baseURL,
      timeout: 10000,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
    });

    this.setupInterceptors();
  }

  private async setupInterceptors() {
    // Request interceptor to add auth token
    this.api.interceptors.request.use(
      async (config) => {
        const token = await AsyncStorage.getItem('auth_token');
        if (token) {
          config.headers.Authorization = `Bearer ${token}`;
        }

        // Add tenant header if available
        const tenantId = await AsyncStorage.getItem('tenant_id');
        if (tenantId) {
          config.headers['X-Tenant-ID'] = tenantId;
        }

        return config;
      },
      (error) => Promise.reject(error)
    );

    // Response interceptor to handle token refresh and errors
    this.api.interceptors.response.use(
      (response) => response,
      async (error) => {
        if (error.response?.status === 401) {
          // Token expired, clear storage and redirect to login
          await AsyncStorage.multiRemove(['auth_token', 'user', 'tenant_id']);
          // You might want to emit an event or use a navigation ref here
        }
        return Promise.reject(error);
      }
    );
  }

  // Authentication methods
  async login(credentials: LoginCredentials): Promise<ApiResponse<{ user: User; token: string }>> {
    const response = await this.api.post('/login', credentials);
    return response.data;
  }

  async register(data: RegisterData): Promise<ApiResponse<{ user: User; token: string }>> {
    const response = await this.api.post('/register', data);
    return response.data;
  }

  async logout(): Promise<ApiResponse<void>> {
    const response = await this.api.post('/logout');
    return response.data;
  }

  async refreshToken(): Promise<ApiResponse<{ token: string }>> {
    const response = await this.api.post('/refresh');
    return response.data;
  }

  async forgotPassword(email: string): Promise<ApiResponse<void>> {
    const response = await this.api.post('/forgot-password', { email });
    return response.data;
  }

  async resetPassword(data: {
    email: string;
    token: string;
    password: string;
    password_confirmation: string;
  }): Promise<ApiResponse<void>> {
    const response = await this.api.post('/reset-password', data);
    return response.data;
  }

  // User profile methods
  async getProfile(): Promise<ApiResponse<User>> {
    const response = await this.api.get('/user');
    return response.data;
  }

  async updateProfile(data: Partial<User>): Promise<ApiResponse<User>> {
    const response = await this.api.put('/user', data);
    return response.data;
  }

  async updatePassword(data: {
    current_password: string;
    password: string;
    password_confirmation: string;
  }): Promise<ApiResponse<void>> {
    const response = await this.api.put('/user/password', data);
    return response.data;
  }

  async uploadProfilePicture(imageUri: string): Promise<ApiResponse<{ profile_picture: string }>> {
    const formData = new FormData();
    // You'll need to handle file upload properly here
    // This is a placeholder for the actual implementation
    const response = await this.api.post('/user/profile-picture', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  }

  // Dashboard methods
  async getStudentDashboard(): Promise<ApiResponse<any>> {
    const response = await this.api.get('/student/dashboard');
    return response.data;
  }



  // Student methods
  async getStudentAssignments(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/student/assignments');
    return response.data;
  }

  async submitAssignment(assignmentId: number, formData: FormData): Promise<ApiResponse<any>> {
    const response = await this.api.post(`/student/assignments/${assignmentId}/submit`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  }

  async getStudentCourses(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/student/courses');
    return response.data;
  }

  async getStudentGrades(): Promise<ApiResponse<any>> {
    const response = await this.api.get('/student/grades');
    return response.data;
  }

  async getStudentFees(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/student/fees');
    return response.data;
  }

  async payInvoice(invoiceId: number, data: {
    amount: number;
    payment_method: string;
  }): Promise<ApiResponse<any>> {
    const response = await this.api.post(`/student/fees/${invoiceId}/pay`, data);
    return response.data;
  }



  // Library methods
  async getLibraryResources(params?: { category?: string }): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/student/library', { params });
    return response.data;
  }

  async borrowResource(resourceId: number): Promise<ApiResponse<any>> {
    const response = await this.api.post(`/student/library/${resourceId}/borrow`);
    return response.data;
  }

  // Notification methods
  async getNotifications(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/notifications');
    return response.data;
  }

  async markNotificationAsRead(notificationId: number): Promise<ApiResponse<void>> {
    const response = await this.api.post(`/notifications/${notificationId}/read`);
    return response.data;
  }

  async markAllNotificationsAsRead(): Promise<ApiResponse<void>> {
    const response = await this.api.post('/notifications/mark-all-read');
    return response.data;
  }

  // Search methods
  async search(query: string, type?: string): Promise<ApiResponse<any>> {
    const response = await this.api.get('/search', {
      params: { q: query, type }
    });
    return response.data;
  }

  // Teacher methods
  async getTeacherDashboard(): Promise<ApiResponse<any>> {
    const response = await this.api.get('/teacher/dashboard');
    return response.data;
  }

  async getTeacherAssignments(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/teacher/assignments');
    return response.data;
  }

  async createAssignment(data: any): Promise<ApiResponse<any>> {
    const response = await this.api.post('/teacher/assignments', data);
    return response.data;
  }

  async updateAssignment(assignmentId: number, data: any): Promise<ApiResponse<any>> {
    const response = await this.api.put(`/teacher/assignments/${assignmentId}`, data);
    return response.data;
  }

  async deleteAssignment(assignmentId: number): Promise<ApiResponse<void>> {
    const response = await this.api.delete(`/teacher/assignments/${assignmentId}`);
    return response.data;
  }

  async getAssignmentSubmissions(assignmentId: number): Promise<ApiResponse<any[]>> {
    const response = await this.api.get(`/teacher/assignments/${assignmentId}/submissions`);
    return response.data;
  }

  async gradeSubmission(assignmentId: number, submissionId: number, data: {
    grade: number;
    feedback?: string;
  }): Promise<ApiResponse<any>> {
    const response = await this.api.post(
      `/teacher/assignments/${assignmentId}/submissions/${submissionId}/grade`,
      data
    );
    return response.data;
  }

  async getTeacherCourses(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/teacher/courses');
    return response.data;
  }

  async getTeacherClasses(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/teacher/classes');
    return response.data;
  }

  async getClassDetails(classId: number): Promise<ApiResponse<any>> {
    const response = await this.api.get(`/teacher/classes/${classId}`);
    return response.data;
  }

  async getTeacherExams(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/teacher/exams');
    return response.data;
  }

  async createExam(data: any): Promise<ApiResponse<any>> {
    const response = await this.api.post('/teacher/exams', data);
    return response.data;
  }

  async updateExam(examId: number, data: any): Promise<ApiResponse<any>> {
    const response = await this.api.put(`/teacher/exams/${examId}`, data);
    return response.data;
  }

  async deleteExam(examId: number): Promise<ApiResponse<void>> {
    const response = await this.api.delete(`/teacher/exams/${examId}`);
    return response.data;
  }

  async getExamResults(examId: number): Promise<ApiResponse<any[]>> {
    const response = await this.api.get(`/teacher/exams/${examId}/results`);
    return response.data;
  }

  async getTeacherResources(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/teacher/resources');
    return response.data;
  }

  async createResource(data: any): Promise<ApiResponse<any>> {
    const response = await this.api.post('/teacher/resources', data);
    return response.data;
  }

  async updateResource(resourceId: number, data: any): Promise<ApiResponse<any>> {
    const response = await this.api.put(`/teacher/resources/${resourceId}`, data);
    return response.data;
  }

  async deleteResource(resourceId: number): Promise<ApiResponse<void>> {
    const response = await this.api.delete(`/teacher/resources/${resourceId}`);
    return response.data;
  }

  // Utility methods
  async uploadFile(fileUri: string, type: 'assignment' | 'resource' | 'profile'): Promise<ApiResponse<{ file_path: string }>> {
    const formData = new FormData();
    // Handle file upload - this would need proper file handling
    const response = await this.api.post(`/upload/${type}`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  }

  // Admin methods
  async getAdminDashboard(): Promise<ApiResponse<any>> {
    const response = await this.api.get('/admin/dashboard');
    return response.data;
  }

  async getUsers(params?: { role?: string; search?: string }): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/admin/users', { params });
    return response.data;
  }

  async createUser(data: any): Promise<ApiResponse<any>> {
    const response = await this.api.post('/admin/users', data);
    return response.data;
  }

  async updateUser(userId: number, data: any): Promise<ApiResponse<any>> {
    const response = await this.api.put(`/admin/users/${userId}`, data);
    return response.data;
  }

  async deleteUser(userId: number): Promise<ApiResponse<void>> {
    const response = await this.api.delete(`/admin/users/${userId}`);
    return response.data;
  }

  async getClasses(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/admin/classes');
    return response.data;
  }

  async createClass(data: any): Promise<ApiResponse<any>> {
    const response = await this.api.post('/admin/classes', data);
    return response.data;
  }

  async updateClass(classId: number, data: any): Promise<ApiResponse<any>> {
    const response = await this.api.put(`/admin/classes/${classId}`, data);
    return response.data;
  }

  async deleteClass(classId: number): Promise<ApiResponse<void>> {
    const response = await this.api.delete(`/admin/classes/${classId}`);
    return response.data;
  }

  async getCourses(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/admin/courses');
    return response.data;
  }

  async createCourse(data: any): Promise<ApiResponse<any>> {
    const response = await this.api.post('/admin/courses', data);
    return response.data;
  }

  async updateCourse(courseId: number, data: any): Promise<ApiResponse<any>> {
    const response = await this.api.put(`/admin/courses/${courseId}`, data);
    return response.data;
  }

  async deleteCourse(courseId: number): Promise<ApiResponse<void>> {
    const response = await this.api.delete(`/admin/courses/${courseId}`);
    return response.data;
  }

  async getAnalytics(): Promise<ApiResponse<any>> {
    const response = await this.api.get('/admin/analytics');
    return response.data;
  }

  // Tenant methods (for multi-tenant setup)
  async getTenants(): Promise<ApiResponse<any[]>> {
    const response = await this.api.get('/tenants');
    return response.data;
  }

  async switchTenant(tenantId: number): Promise<ApiResponse<any>> {
    const response = await this.api.post('/switch-tenant', { tenant_id: tenantId });
    return response.data;
  }
}

export const apiService = new ApiService();
export default apiService;