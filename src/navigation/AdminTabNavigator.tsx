import React from 'react';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import { Text } from 'react-native';
import AdminDashboardScreen from '../screens/admin/AdminDashboardScreen';
import { AdminTabParamList } from '../types';

const Tab = createBottomTabNavigator<AdminTabParamList>();

const AdminTabNavigator: React.FC = () => {
  return (
    <Tab.Navigator
      screenOptions={{
        tabBarActiveTintColor: '#3498db',
        tabBarInactiveTintColor: '#666',
        tabBarStyle: {
          backgroundColor: '#fff',
          borderTopWidth: 1,
          borderTopColor: '#e1e8ed',
          paddingBottom: 5,
          paddingTop: 5,
          height: 60,
        },
        headerStyle: {
          backgroundColor: '#3498db',
        },
        headerTintColor: '#fff',
        headerTitleStyle: {
          fontWeight: 'bold',
        },
      }}
    >
      <Tab.Screen
        name="Dashboard"
        component={AdminDashboardScreen}
        options={{
          title: 'Admin Dashboard',
          tabBarLabel: 'Dashboard',
          tabBarIcon: ({ color, size }) => (
            <Text style={{ color, fontSize: size }}>📊</Text>
          ),
        }}
      />
      <Tab.Screen
        name="Users"
        component={AdminDashboardScreen} // Placeholder - will create UsersScreen
        options={{
          title: 'User Management',
          tabBarLabel: 'Users',
          tabBarIcon: ({ color, size }) => (
            <Text style={{ color, fontSize: size }}>👥</Text>
          ),
        }}
      />
      <Tab.Screen
        name="Classes"
        component={AdminDashboardScreen} // Placeholder - will create ClassesScreen
        options={{
          title: 'Class Management',
          tabBarLabel: 'Classes',
          tabBarIcon: ({ color, size }) => (
            <Text style={{ color, fontSize: size }}>🏫</Text>
          ),
        }}
      />
      <Tab.Screen
        name="Courses"
        component={AdminDashboardScreen} // Placeholder - will create CoursesScreen
        options={{
          title: 'Course Management',
          tabBarLabel: 'Courses',
          tabBarIcon: ({ color, size }) => (
            <Text style={{ color, fontSize: size }}>📚</Text>
          ),
        }}
      />
      <Tab.Screen
        name="Analytics"
        component={AdminDashboardScreen} // Placeholder - will create AnalyticsScreen
        options={{
          title: 'Analytics',
          tabBarLabel: 'Analytics',
          tabBarIcon: ({ color, size }) => (
            <Text style={{ color, fontSize: size }}>📈</Text>
          ),
        }}
      />
    </Tab.Navigator>
  );
};

export default AdminTabNavigator;