import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  ScrollView,
  StyleSheet,
  TouchableOpacity,
  ActivityIndicator,
  Alert,
  Dimensions,
} from 'react-native';
import { useNavigation, useFocusEffect } from '@react-navigation/native';
import { SafeAreaView } from 'react-native-safe-area-context';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { apiService } from '../../services/api';
import { User } from '../../types';

interface DashboardData {
  totalStudents: number;
  totalTeachers: number;
  totalAdmins: number;
  totalClasses: number;
  totalCourses: number;
  teachersWithCourses: number;
  studentsWithCourses: number;
  classesWithStudents: number;
  coursesWithStudents: number;
  recentAssignments: any[];
  recentExams: any[];
  pendingAssignments: number;
  overdueAssignments: number;
  totalRevenue: number;
  pendingPayments: number;
  topPerformingStudents: any[];
}

const { width } = Dimensions.get('window');

const AdminDashboardScreen: React.FC = () => {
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
      const response = await apiService.getAdminDashboard();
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

  const handleUsersPress = () => {
    // Navigate to users management
    navigation.navigate('Users' as any);
  };

  const handleClassesPress = () => {
    // Navigate to classes management
    navigation.navigate('Classes' as any);
  };

  const handleCoursesPress = () => {
    // Navigate to courses management
    navigation.navigate('Courses' as any);
  };

  const handleAnalyticsPress = () => {
    // Navigate to analytics
    navigation.navigate('Analytics' as any);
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
          <Text style={styles.userName}>{user?.name || 'Administrator'}</Text>
          <Text style={styles.subtitle}>School Administration Dashboard</Text>
        </View>

        {/* Quick Stats Grid */}
        <View style={styles.statsGrid}>
          <View style={styles.statCard}>
            <Text style={styles.statNumber}>{dashboardData?.totalStudents || 0}</Text>
            <Text style={styles.statLabel}>Students</Text>
            <Text style={styles.statSubtext}>
              {dashboardData?.studentsWithCourses || 0} enrolled
            </Text>
          </View>
          <View style={styles.statCard}>
            <Text style={styles.statNumber}>{dashboardData?.totalTeachers || 0}</Text>
            <Text style={styles.statLabel}>Teachers</Text>
            <Text style={styles.statSubtext}>
              {dashboardData?.teachersWithCourses || 0} active
            </Text>
          </View>
          <View style={styles.statCard}>
            <Text style={styles.statNumber}>{dashboardData?.totalClasses || 0}</Text>
            <Text style={styles.statLabel}>Classes</Text>
            <Text style={styles.statSubtext}>
              {dashboardData?.classesWithStudents || 0} with students
            </Text>
          </View>
          <View style={styles.statCard}>
            <Text style={styles.statNumber}>{dashboardData?.totalCourses || 0}</Text>
            <Text style={styles.statLabel}>Courses</Text>
            <Text style={styles.statSubtext}>
              {dashboardData?.coursesWithStudents || 0} with enrollment
            </Text>
          </View>
        </View>

        {/* Management Actions */}
        <View style={styles.actionsContainer}>
          <TouchableOpacity style={styles.actionCard} onPress={handleUsersPress}>
            <Text style={styles.actionIcon}>👥</Text>
            <Text style={styles.actionTitle}>User Management</Text>
            <Text style={styles.actionDescription}>Manage students, teachers, and admins</Text>
          </TouchableOpacity>

          <TouchableOpacity style={styles.actionCard} onPress={handleClassesPress}>
            <Text style={styles.actionIcon}>🏫</Text>
            <Text style={styles.actionTitle}>Class Management</Text>
            <Text style={styles.actionDescription}>Create and manage school classes</Text>
          </TouchableOpacity>

          <TouchableOpacity style={styles.actionCard} onPress={handleCoursesPress}>
            <Text style={styles.actionIcon}>📚</Text>
            <Text style={styles.actionTitle}>Course Management</Text>
            <Text style={styles.actionDescription}>Manage courses and assignments</Text>
          </TouchableOpacity>

          <TouchableOpacity style={styles.actionCard} onPress={handleAnalyticsPress}>
            <Text style={styles.actionIcon}>📊</Text>
            <Text style={styles.actionTitle}>Analytics</Text>
            <Text style={styles.actionDescription}>View school performance data</Text>
          </TouchableOpacity>
        </View>

        {/* Recent Activity */}
        <View style={styles.section}>
          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>Recent Activity</Text>
          </View>

          <View style={styles.activityContainer}>
            <View style={styles.activityItem}>
              <Text style={styles.activityIcon}>📝</Text>
              <View style={styles.activityContent}>
                <Text style={styles.activityTitle}>
                  {dashboardData?.recentAssignments?.length || 0} assignments created
                </Text>
                <Text style={styles.activityTime}>This week</Text>
              </View>
            </View>

            <View style={styles.activityItem}>
              <Text style={styles.activityIcon}>📋</Text>
              <View style={styles.activityContent}>
                <Text style={styles.activityTitle}>
                  {dashboardData?.recentExams?.length || 0} exams scheduled
                </Text>
                <Text style={styles.activityTime}>This week</Text>
              </View>
            </View>

            <View style={styles.activityItem}>
              <Text style={styles.activityIcon}>⏰</Text>
              <View style={styles.activityContent}>
                <Text style={styles.activityTitle}>
                  {dashboardData?.pendingAssignments || 0} pending assignments
                </Text>
                <Text style={styles.activityTime}>Due soon</Text>
              </View>
            </View>
          </View>
        </View>

        {/* Financial Overview */}
        <View style={styles.section}>
          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>Financial Overview</Text>
          </View>

          <View style={styles.financialGrid}>
            <View style={styles.financialCard}>
              <Text style={styles.financialAmount}>
                ${dashboardData?.totalRevenue?.toFixed(2) || '0.00'}
              </Text>
              <Text style={styles.financialLabel}>Total Revenue</Text>
            </View>

            <View style={styles.financialCard}>
              <Text style={styles.financialAmount}>
                ${dashboardData?.pendingPayments?.toFixed(2) || '0.00'}
              </Text>
              <Text style={styles.financialLabel}>Pending Payments</Text>
            </View>
          </View>
        </View>

        {/* Top Performers */}
        {dashboardData?.topPerformingStudents && dashboardData.topPerformingStudents.length > 0 && (
          <View style={styles.section}>
            <View style={styles.sectionHeader}>
              <Text style={styles.sectionTitle}>Top Performing Students</Text>
            </View>

            {dashboardData.topPerformingStudents.slice(0, 5).map((student, index) => (
              <View key={student.student?.id || index} style={styles.performerCard}>
                <View style={styles.performerRank}>
                  <Text style={styles.rankText}>{index + 1}</Text>
                </View>
                <View style={styles.performerInfo}>
                  <Text style={styles.performerName}>
                    {student.student?.name || 'Student'}
                  </Text>
                  <Text style={styles.performerGrade}>
                    {student.avg_grade ? `${student.avg_grade.toFixed(1)}%` : 'N/A'}
                  </Text>
                </View>
              </View>
            ))}
          </View>
        )}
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
  subtitle: {
    fontSize: 14,
    color: '#666',
    marginTop: 4,
  },
  statsGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    padding: 10,
    gap: 10,
  },
  statCard: {
    width: (width - 40) / 2,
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
    fontSize: 28,
    fontWeight: 'bold',
    color: '#3498db',
  },
  statLabel: {
    fontSize: 14,
    color: '#333',
    marginTop: 4,
    fontWeight: '600',
  },
  statSubtext: {
    fontSize: 12,
    color: '#666',
    marginTop: 2,
    textAlign: 'center',
  },
  actionsContainer: {
    padding: 20,
    gap: 15,
  },
  actionCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 15,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  actionIcon: {
    fontSize: 24,
    marginBottom: 8,
  },
  actionTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: '#333',
    marginBottom: 4,
  },
  actionDescription: {
    fontSize: 14,
    color: '#666',
    lineHeight: 20,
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
  activityContainer: {
    gap: 10,
  },
  activityItem: {
    flexDirection: 'row',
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
  activityIcon: {
    fontSize: 20,
    marginRight: 15,
  },
  activityContent: {
    flex: 1,
  },
  activityTitle: {
    fontSize: 14,
    fontWeight: '600',
    color: '#333',
    marginBottom: 2,
  },
  activityTime: {
    fontSize: 12,
    color: '#666',
  },
  financialGrid: {
    flexDirection: 'row',
    gap: 15,
  },
  financialCard: {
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
  financialAmount: {
    fontSize: 20,
    fontWeight: 'bold',
    color: '#27ae60',
  },
  financialLabel: {
    fontSize: 12,
    color: '#666',
    marginTop: 4,
  },
  performerCard: {
    flexDirection: 'row',
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 15,
    marginBottom: 8,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  performerRank: {
    width: 30,
    height: 30,
    borderRadius: 15,
    backgroundColor: '#3498db',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 15,
  },
  rankText: {
    color: '#fff',
    fontSize: 14,
    fontWeight: 'bold',
  },
  performerInfo: {
    flex: 1,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  performerName: {
    fontSize: 16,
    fontWeight: '600',
    color: '#333',
  },
  performerGrade: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#27ae60',
  },
});

export default AdminDashboardScreen;