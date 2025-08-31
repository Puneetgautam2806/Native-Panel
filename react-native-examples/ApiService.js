// ApiService.js - React Native API Service for Matrimonial App
import AsyncStorage from '@react-native-async-storage/async-storage';

class ApiService {
  constructor() {
    // Replace with your Laravel backend URL
    // Your computer's IP address: 10.67.126.14
    this.baseURL = 'http://10.67.126.14/matrimonial_app/public/api';
    
    // Alternative URLs for different scenarios:
    // this.baseURL = 'http://localhost/matrimonial_app/public/api'; // Only works on same device
    // this.baseURL = 'http://localhost:8000/api'; // If using php artisan serve
    // this.baseURL = 'http://10.0.2.2/matrimonial_app/public/api'; // Android emulator
  }

  /**
   * Make HTTP request with automatic token handling
   */
  async makeRequest(endpoint, options = {}) {
    const url = `${this.baseURL}${endpoint}`;
    
    // Get stored token
    const token = await AsyncStorage.getItem('auth_token');
    
    const defaultHeaders = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    
    // Add authorization header if token exists
    if (token) {
      defaultHeaders.Authorization = `Bearer ${token}`;
    }
    
    const config = {
      method: 'GET',
      headers: defaultHeaders,
      ...options,
      headers: { ...defaultHeaders, ...options.headers },
    };

    try {
      const response = await fetch(url, config);
      const data = await response.json();
      
      // Handle unauthorized responses
      if (response.status === 401) {
        await this.logout();
        throw new Error('Session expired. Please login again.');
      }
      
      return {
        success: response.ok,
        status: response.status,
        data: data,
      };
    } catch (error) {
      console.error('API Request Error:', error);
      throw error;
    }
  }

  /**
   * User Registration
   */
  async register(userData) {
    try {
      const response = await this.makeRequest('/auth/register', {
        method: 'POST',
        body: JSON.stringify(userData),
      });
      
      return response.data;
    } catch (error) {
      console.error('Registration error:', error);
      throw error;
    }
  }

  /**
   * User Login
   */
  async login(email, password) {
    try {
      const response = await this.makeRequest('/auth/login', {
        method: 'POST',
        body: JSON.stringify({ email, password }),
      });
      
      const data = response.data;
      
      // Store token if login successful
      if (data.success && data.token) {
        await AsyncStorage.setItem('auth_token', data.token);
        await AsyncStorage.setItem('user_profile', JSON.stringify(data.profile));
      }
      
      return data;
    } catch (error) {
      console.error('Login error:', error);
      throw error;
    }
  }

  /**
   * Send OTP for phone verification
   */
  async sendOtp(profileId) {
    try {
      const response = await this.makeRequest('/auth/send-otp', {
        method: 'POST',
        body: JSON.stringify({ profile_id: profileId }),
      });
      
      return response.data;
    } catch (error) {
      console.error('Send OTP error:', error);
      throw error;
    }
  }

  /**
   * Verify OTP
   */
  async verifyOtp(profileId, otp) {
    try {
      const response = await this.makeRequest('/auth/verify-otp', {
        method: 'POST',
        body: JSON.stringify({ 
          profile_id: profileId, 
          otp: otp 
        }),
      });
      
      const data = response.data;
      
      // Store token if verification successful
      if (data.success && data.token) {
        await AsyncStorage.setItem('auth_token', data.token);
        await AsyncStorage.setItem('user_profile', JSON.stringify(data.profile));
      }
      
      return data;
    } catch (error) {
      console.error('OTP verification error:', error);
      throw error;
    }
  }

  /**
   * Get user profile
   */
  async getProfile() {
    try {
      const response = await this.makeRequest('/profile');
      return response.data;
    } catch (error) {
      console.error('Get profile error:', error);
      throw error;
    }
  }

  /**
   * Logout user
   */
  async logout() {
    try {
      // Call logout endpoint to revoke token on server
      await this.makeRequest('/auth/logout', { method: 'POST' });
    } catch (error) {
      console.error('Logout API error:', error);
    } finally {
      // Always clear local storage
      await AsyncStorage.multiRemove(['auth_token', 'user_profile']);
    }
  }

  /**
   * Check if user is authenticated
   */
  async isAuthenticated() {
    const token = await AsyncStorage.getItem('auth_token');
    return !!token;
  }

  /**
   * Get stored user profile
   */
  async getStoredProfile() {
    try {
      const profile = await AsyncStorage.getItem('user_profile');
      return profile ? JSON.parse(profile) : null;
    } catch (error) {
      console.error('Error getting stored profile:', error);
      return null;
    }
  }

  /**
   * Test API connection
   */
  async testConnection() {
    try {
      const response = await this.makeRequest('/auth/test');
      return response.data;
    } catch (error) {
      console.error('API test error:', error);
      throw error;
    }
  }
}

// Export singleton instance
export default new ApiService();
