import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  ScrollView,
  StyleSheet,
  TouchableOpacity,
  ActivityIndicator,
  Alert,
} from 'react-native';
import { useNavigation, useFocusEffect } from '@react-navigation/native';
import { SafeAreaView } from 'react-native-safe-area-context';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { apiService } from '../../services/api';
import { User, Assignment, Course, Exam } from '../../types';

interface DashboardData {
  classes: any[];
  courses: Course[];
  assignments: Assignment[];
  exams: Exam[];
  totalStudents: number;
  totalAssignments: number;
  totalExams: number;
  recentSubmissions: any[];
  pendingGrades: number;
  upcomingExams: Exam[];
  classPerformance: any[];
}

const TeacherDashboardScreen: React.FC = () => {
  const navigation = useNavigation();
  const [user, setUser] = useState<User | null>(null);
  const [dashboardData, setDashboardData] = useState<DashboardData | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  useFocusEffect(
    React.useCallback(() => {
      loadDashboardData();
    }, [])
  );

  const loadDashboardData = async () => {
    try {
      setIsLoading(true);

      // Get user data from storage
      const userData = await AsyncStorage.getItem('user');
      if (userData) {
        setUser(JSON.parse(userData));
      }

      // Fetch dashboard data
      const response = await apiService.getTeacherDashboard();
      if (response.success && response.data) {
        setDashboardData(response.data);
      }
    } catch (error: any) {
      console.error('Dashboard error:', error);
      Alert.alert('Error', 'Failed to load dashboard data');
    } finally {
      setIsLoading(false);
    }
  };

  const handleAssignmentPress = (assignment: Assignment) => {
    // Navigate to assignment details
    navigation.navigate('AssignmentDetail' as any, { assignment });
  };

  const handleExamPress = (exam: Exam) => {
    // Navigate to exam details
    navigation.navigate('ExamDetail' as any, { exam });
  };

  const handleClassPress = (classItem: any) => {
    // Navigate to class details
    navigation.navigate('ClassDetail' as any, { class: classItem });
  };

  if (isLoading) {
    return (
      <SafeAreaView style={styles.container}>
        <View style={styles.loadingContainer}>
          <ActivityIndicator size="large" color="#3498db" />
          <Text style={styles.loadingText}>Loading dashboard...</Text>
        </View>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.container}>
      <ScrollView style={styles.scrollView} showsVerticalScrollIndicator={false}>
        {/* Header */}
        <View style={styles.header}>
          <Text style={styles.welcomeText}>Welcome back,</Text>
          <Text style={styles.userName}>{user?.name || 'Teacher'}</Text>
        </View>

        {/* Stats Cards */}
        <View style={styles.statsContainer}>
          <View style={styles.statCard}>
            <Text style={styles.statNumber}>{dashboardData?.totalStudents || 0}</Text>
            <Text style={styles.statLabel}>Students</Text>
          </View>
          <View style={styles.statCard}>
            <Text style={styles.statNumber}>{dashboardData?.totalAssignments || 0}</Text>
            <Text style={styles.statLabel}>Assignments</Text>
          </View>
          <View style={styles.statCard}>
            <Text style={styles.statNumber}>{dashboardData?.totalExams || 0}</Text>
            <Text style={styles.statLabel}>Exams</Text>
          </View>
          <View style={styles.statCard}>
            <Text style={styles.statNumber}>{dashboardData?.pendingGrades || 0}</Text>
            <Text style={styles.statLabel}>Pending Grades</Text>
          </View>
        </View>

        {/* Quick Actions */}
        <View style={styles.actionsContainer}>
          <TouchableOpacity style={styles.actionButton}>
            <Text style={styles.actionButtonText}>+ New Assignment</Text>
          </TouchableOpacity>
          <TouchableOpacity style={styles.actionButton}>
            <Text style={styles.actionButtonText}>+ New Exam</Text>
          </TouchableOpacity>
          <TouchableOpacity style={styles.actionButton}>
            <Text style={styles.actionButtonText}>Upload Resource</Text>
          </TouchableOpacity>
        </View>

        {/* Recent Submissions */}
        <View style={styles.section}>
          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>Recent Submissions</Text>
            <TouchableOpacity>
              <Text style={styles.seeAllText}>See All</Text>
            </TouchableOpacity>
          </View>

          {dashboardData?.recentSubmissions && dashboardData.recentSubmissions.length > 0 ? (
            dashboardData.recentSubmissions.slice(0, 5).map((submission) => (
              <TouchableOpacity
                key={submission.id}
                style={styles.submissionCard}
                onPress={() => handleAssignmentPress(submission.assignment)}
              >
                <View style={styles.submissionHeader}>
                  <Text style={styles.submissionTitle}>
                    {submission.assignment?.title || 'Assignment'}
                  </Text>
                  <Text style={styles.submissionStatus}>
                    {submission.status === 'submitted' ? 'New' : submission.status}
                  </Text>
                </View>
                <Text style={styles.submissionStudent}>
                  {submission.student?.name || 'Student'}
                </Text>
                <Text style={styles.submissionCourse}>
                  {submission.assignment?.course?.name || 'Course'}
                </Text>
                <Text style={styles.submissionTime}>
                  Submitted: {new Date(submission.submitted_at).toLocaleDateString()}
                </Text>
              </TouchableOpacity>
            ))
          ) : (
            <View style={styles.emptyState}>
              <Text style={styles.emptyStateText}>No recent submissions</Text>
            </View>
          )}
        </View>

        {/* Upcoming Exams */}
        <View style={styles.section}>
          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>Upcoming Exams</Text>
            <TouchableOpacity>
              <Text style={styles.seeAllText}>See All</Text>
            </TouchableOpacity>
          </View>

          {dashboardData?.upcomingExams && dashboardData.upcomingExams.length > 0 ? (
            dashboardData.upcomingExams.slice(0, 3).map((exam) => (
              <TouchableOpacity
                key={exam.id}
                style={styles.examCard}
                onPress={() => handleExamPress(exam)}
              >
                <View style={styles.examHeader}>
                  <Text style={styles.examTitle}>{exam.title}</Text>
                  <Text style={styles.examDate}>
                    {new Date(exam.exam_date).toLocaleDateString()}
                  </Text>
                </View>
                <Text style={styles.examCourse}>
                  {exam.course?.name || 'Course'}
                </Text>
                <Text style={styles.examDetails}>
                  Duration: {exam.duration} min | Total Marks: {exam.total_marks}
                </Text>
              </TouchableOpacity>
            ))
          ) : (
            <View style={styles.emptyState}>
              <Text style={styles.emptyStateText}>No upcoming exams</Text>
            </View>
          )}
        </View>

        {/* Class Performance */}
        <View style={styles.section}>
          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>Class Performance</Text>
          </View>

          {dashboardData?.classPerformance && dashboardData.classPerformance.length > 0 ? (
            dashboardData.classPerformance.slice(0, 3).map((performance) => (
              <TouchableOpacity
                key={performance.class.id}
                style={styles.performanceCard}
                onPress={() => handleClassPress(performance.class)}
              >
                <View style={styles.performanceHeader}>
                  <Text style={styles.performanceTitle}>
                    {performance.class.name}
                  </Text>
                  <Text style={styles.performanceGrade}>
                    {performance.average_grade ? `${performance.average_grade.toFixed(1)}%` : 'N/A'}
                  </Text>
                </View>
                <Text style={styles.performanceStudents}>
                  {performance.student_count} students
                </Text>
              </TouchableOpacity>
            ))
          ) : (
            <View style={styles.emptyState}>
              <Text style={styles.emptyStateText}>No class data available</Text>
            </View>
          )}
        </View>
      </ScrollView>
    </SafeAreaView>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  scrollView: {
    flex: 1,
  },
  loadingContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
  loadingText: {
    marginTop: 10,
    fontSize: 16,
    color: '#666',
  },
  header: {
    padding: 20,
    backgroundColor: '#fff',
    borderBottomWidth: 1,
    borderBottomColor: '#e1e8ed',
  },
  welcomeText: {
    fontSize: 16,
    color: '#666',
  },
  userName: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#333',
    marginTop: 4,
  },
  statsContainer: {
    flexDirection: 'row',
    padding: 20,
    gap: 10,
  },
  statCard: {
    flex: 1,
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 15,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  statNumber: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#3498db',
  },
  statLabel: {
    fontSize: 12,
    color: '#666',
    marginTop: 4,
    textAlign: 'center',
  },
  actionsContainer: {
    flexDirection: 'row',
    paddingHorizontal: 20,
    paddingBottom: 20,
    gap: 10,
  },
  actionButton: {
    flex: 1,
    backgroundColor: '#3498db',
    borderRadius: 8,
    padding: 12,
    alignItems: 'center',
  },
  actionButtonText: {
    color: '#fff',
    fontSize: 12,
    fontWeight: '600',
  },
  section: {
    marginTop: 20,
    paddingHorizontal: 20,
  },
  sectionHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 15,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#333',
  },
  seeAllText: {
    fontSize: 14,
    color: '#3498db',
  },
  submissionCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 15,
    marginBottom: 10,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  submissionHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    marginBottom: 8,
  },
  submissionTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#333',
    flex: 1,
    marginRight: 10,
  },
  submissionStatus: {
    fontSize: 12,
    color: '#e74c3c',
    fontWeight: '500',
    backgroundColor: '#ffeaea',
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 4,
  },
  submissionStudent: {
    fontSize: 14,
    color: '#666',
    marginBottom: 4,
  },
  submissionCourse: {
    fontSize: 14,
    color: '#666',
    marginBottom: 4,
  },
  submissionTime: {
    fontSize: 12,
    color: '#999',
  },
  examCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 15,
    marginBottom: 10,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  examHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    marginBottom: 8,
  },
  examTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#333',
    flex: 1,
    marginRight: 10,
  },
  examDate: {
    fontSize: 12,
    color: '#f39c12',
    fontWeight: '500',
  },
  examCourse: {
    fontSize: 14,
    color: '#666',
    marginBottom: 4,
  },
  examDetails: {
    fontSize: 12,
    color: '#999',
  },
  performanceCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 15,
    marginBottom: 10,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  performanceHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  performanceTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#333',
    flex: 1,
  },
  performanceGrade: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#27ae60',
  },
  performanceStudents: {
    fontSize: 14,
    color: '#666',
  },
  emptyState: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 30,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  emptyStateText: {
    fontSize: 16,
    color: '#666',
    textAlign: 'center',
  },
});

export default TeacherDashboardScreen;