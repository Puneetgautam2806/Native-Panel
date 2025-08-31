# React Native Integration Guide for Matrimonial App

This guide provides complete React Native integration for your Laravel-based matrimonial app with authentication, OTP verification, and secure token management.

## 📋 Prerequisites

1. **React Native CLI** installed
2. **@react-native-async-storage/async-storage** for secure token storage
3. **@react-navigation/native** for navigation (optional)

## 📦 Required Dependencies

```bash
npm install @react-native-async-storage/async-storage

# Optional: For navigation
npm install @react-navigation/native @react-navigation/stack
npm install react-native-screens react-native-safe-area-context
```

## 🔧 Setup Instructions

### 1. Update Backend URL

In `ApiService.js`, update the `baseURL` to point to your Laravel backend:

```javascript
// For local development with XAMPP
this.baseURL = 'http://YOUR_COMPUTER_IP/matrimonial_app/public/api';

// For emulator
this.baseURL = 'http://10.0.2.2/matrimonial_app/public/api'; // Android Emulator
this.baseURL = 'http://localhost/matrimonial_app/public/api'; // iOS Simulator

// For production
this.baseURL = 'https://yourdomain.com/api';
```

### 2. Navigation Setup (Optional)

Create a navigation structure in your React Native app:

```javascript
// App.js
import React from 'react';
import { NavigationContainer } from '@react-navigation/native';
import { createStackNavigator } from '@react-navigation/stack';
import {
  RegisterScreen,
  LoginScreen,
  OTPVerificationScreen,
  DashboardScreen,
} from './components/AuthScreens';

const Stack = createStackNavigator();

export default function App() {
  return (
    <NavigationContainer>
      <Stack.Navigator initialRouteName="Login">
        <Stack.Screen name="Login" component={LoginScreen} />
        <Stack.Screen name="Register" component={RegisterScreen} />
        <Stack.Screen name="OTPVerification" component={OTPVerificationScreen} />
        <Stack.Screen name="Dashboard" component={DashboardScreen} />
      </Stack.Navigator>
    </NavigationContainer>
  );
}
```

## 🔒 Security Best Practices

### 1. Token Storage
- ✅ **Use AsyncStorage**: Tokens are stored securely using AsyncStorage
- ✅ **Automatic Token Handling**: ApiService automatically adds Bearer tokens to requests
- ✅ **Token Cleanup**: Tokens are properly cleared on logout/session expiry

### 2. Network Security
```javascript
// Use HTTPS in production
const baseURL = 'https://yourdomain.com/api';

// Add request timeout
const config = {
  ...options,
  timeout: 10000, // 10 seconds
};
```

### 3. Error Handling
```javascript
// Automatic session handling
if (response.status === 401) {
  await this.logout(); // Clear tokens
  throw new Error('Session expired. Please login again.');
}
```

### 4. Sensitive Data Protection
- Never log sensitive data in production
- Use environment variables for API URLs
- Implement certificate pinning for production apps

## 📱 Authentication Flow

### Registration Flow
1. User fills registration form with matrimonial details
2. App sends data to `/api/auth/register`
3. Laravel creates profile and sends OTP
4. User redirected to OTP verification screen
5. Upon OTP verification, user gets access token and navigates to dashboard

### Login Flow
1. User enters email/password
2. App sends credentials to `/api/auth/login`
3. If phone not verified, user redirected to OTP screen
4. If verified, user gets access token and navigates to dashboard

### OTP Verification Flow
1. User enters 6-digit OTP
2. App sends OTP to `/api/auth/verify-otp`
3. Upon successful verification, user gets access token
4. User redirected to dashboard

## 🔐 Token Management

### Automatic Token Handling
```javascript
// Token is automatically added to all authenticated requests
const response = await ApiService.getProfile();
```

### Manual Token Management
```javascript
// Check if user is authenticated
const isAuth = await ApiService.isAuthenticated();

// Get stored profile
const profile = await ApiService.getStoredProfile();

// Logout (clears tokens)
await ApiService.logout();
```

## 🚀 API Endpoints

### Public Endpoints (No Authentication)
- `POST /api/auth/register` - User registration
- `POST /api/auth/login` - User login
- `POST /api/auth/send-otp` - Send OTP
- `POST /api/auth/verify-otp` - Verify OTP
- `GET /api/auth/test` - Test API connection

### Protected Endpoints (Requires Authentication)
- `GET /api/profile` - Get user profile
- `POST /api/auth/logout` - Logout user

## 📋 Registration Fields

### Required Fields
- `name` - Full name
- `email` - Email address (unique)
- `mobile` - Phone number (unique)
- `password` - Password (min 6 characters)
- `password_confirmation` - Password confirmation

### Optional Matrimonial Fields
- `first_name` - First name
- `last_name` - Last name
- `date_of_birth` - Date of birth (YYYY-MM-DD)
- `gender` - Gender (male/female/other)
- `religion` - Religion
- `caste` - Caste
- `mother_tongue` - Mother tongue
- `country` - Country
- `state` - State
- `city` - City

## 🛠️ Testing the Integration

### 1. Test API Connection
```javascript
// Test if your Laravel backend is accessible
const testResult = await ApiService.testConnection();
console.log(testResult);
```

### 2. Test Registration
```javascript
const userData = {
  name: 'John Doe',
  email: 'john@example.com',
  mobile: '+1234567890',
  password: 'password123',
  password_confirmation: 'password123',
  city: 'New York'
};

const result = await ApiService.register(userData);
```

## 🐛 Troubleshooting

### Common Issues

1. **Network Request Failed**
   - Check if Laravel server is running
   - Verify the correct IP address/URL
   - Ensure CORS is configured in Laravel

2. **401 Unauthorized**
   - Check if token is properly stored
   - Verify Laravel Sanctum configuration

3. **422 Validation Error**
   - Check required fields are provided
   - Verify field formats (email, date, etc.)

### Laravel CORS Configuration

Add to `config/cors.php`:
```php
'paths' => ['api/*'],
'allowed_methods' => ['*'],
'allowed_origins' => ['*'], // Configure specific domains in production
'allowed_origins_patterns' => [],
'allowed_headers' => ['*'],
'exposed_headers' => [],
'max_age' => 0,
'supports_credentials' => false,
```

## 🌍 Production Deployment

### Laravel Backend
1. Configure proper environment variables
2. Set up HTTPS/SSL certificates
3. Configure rate limiting
4. Set up proper error logging

### React Native App
1. Use environment-specific API URLs
2. Enable code obfuscation
3. Implement certificate pinning
4. Add proper error boundaries

## 💡 Advanced Features

### SMS Integration
Update `OtpService.php` to integrate with your preferred SMS provider:
- Twilio
- AWS SNS
- Firebase SMS
- MSG91
- TextLocal

### Push Notifications
Consider adding push notifications for:
- OTP codes
- Profile matches
- Messages
- Profile views

This completes the React Native integration setup for your matrimonial app!
