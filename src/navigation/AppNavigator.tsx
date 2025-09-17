import React from 'react';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { RootStackParamList } from '../types';

// Import screens
import LoginScreen from '../screens/auth/LoginScreen';
import StudentTabNavigator from './StudentTabNavigator';
import TeacherTabNavigator from './TeacherTabNavigator';
import AdminTabNavigator from './AdminTabNavigator';

// Create navigators
const Stack = createNativeStackNavigator<RootStackParamList>();

const AppNavigator: React.FC = () => {
  return (
    <NavigationContainer>
      <Stack.Navigator
        initialRouteName="Login"
        screenOptions={{
          headerStyle: {
            backgroundColor: '#3498db',
          },
          headerTintColor: '#fff',
          headerTitleStyle: {
            fontWeight: 'bold',
          },
        }}
      >
        <Stack.Screen
          name="Login"
          component={LoginScreen}
          options={{
            title: 'Login',
            headerShown: false, // We'll handle header in the screen
          }}
        />
        {/* Add other auth screens here */}
        <Stack.Screen
          name="Register"
          component={LoginScreen} // Placeholder - will create RegisterScreen later
          options={{
            title: 'Register',
            headerShown: false,
          }}
        />
        <Stack.Screen
          name="ForgotPassword"
          component={LoginScreen} // Placeholder - will create ForgotPasswordScreen later
          options={{
            title: 'Forgot Password',
            headerShown: false,
          }}
        />
        {/* Add role-based tab navigators here */}
        <Stack.Screen
          name="StudentTabs"
          component={StudentTabNavigator}
          options={{
            headerShown: false,
          }}
        />
        <Stack.Screen
          name="TeacherTabs"
          component={TeacherTabNavigator}
          options={{
            headerShown: false,
          }}
        />
        <Stack.Screen
          name="AdminTabs"
          component={AdminTabNavigator}
          options={{
            headerShown: false,
          }}
        />
        {/* Detail screens */}
        <Stack.Screen
          name="AssignmentDetail"
          component={LoginScreen} // Placeholder - will create AssignmentDetailScreen later
          options={{
            title: 'Assignment Details',
          }}
        />
        <Stack.Screen
          name="CourseDetail"
          component={LoginScreen} // Placeholder - will create CourseDetailScreen later
          options={{
            title: 'Course Details',
          }}
        />
      </Stack.Navigator>
    </NavigationContainer>
  );
};

export default AppNavigator;