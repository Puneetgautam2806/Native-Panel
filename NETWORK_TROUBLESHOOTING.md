# 🔧 Network Request Error - Complete Fix Guide

## 🚨 Problem
Your React Native app running on a physical device via Expo Go is getting a "Network Request Failed" error when trying to connect to your Laravel backend.

## ✅ Solution

### Your Computer's IP Address: **10.67.126.14**

### Step 1: Update React Native App

In your React Native project, update the `ApiService.js` file:

```javascript
// Change the base URL from:
this.baseURL = 'http://localhost/matrimonial_app/public/api';

// To:
this.baseURL = 'http://10.67.126.14/matrimonial_app/public/api';
```

### Step 2: Test API Connection

1. **Test from your computer browser:**
   - Open: http://localhost/matrimonial_app/test-connection.html
   - This will test both local and network connections

2. **Test from your phone browser:**
   - Open: http://10.67.126.14/matrimonial_app/test-connection.html
   - If this works, your React Native app should work too

### Step 3: Verify Your Setup

#### ✅ What's Already Configured (No action needed):
- ✅ CORS is enabled in Laravel
- ✅ Windows Firewall allows Apache
- ✅ XAMPP is configured for external access
- ✅ Your Laravel backend is working

#### 🔧 What You Need to Do:

1. **Update React Native API URL**:
   ```javascript
   // In your ApiService.js
   this.baseURL = 'http://10.67.126.14/matrimonial_app/public/api';
   ```

2. **Ensure both devices are on the same WiFi network**:
   - Your computer and phone must be on the same network
   - Check your phone's WiFi connection

## 🧪 Testing

### Test Registration API:
```javascript
// From your React Native app or browser console:
fetch('http://10.67.126.14/matrimonial_app/public/api/auth/register', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    name: 'Test User',
    email: 'test@example.com',
    mobile: '+1234567890',
    password: 'password123',
    password_confirmation: 'password123'
  })
})
.then(response => response.json())
.then(data => console.log('Success:', data))
.catch(error => console.error('Error:', error));
```

### Test Connection API:
```javascript
fetch('http://10.67.126.14/matrimonial_app/public/api/auth/test')
.then(response => response.json())
.then(data => console.log('Connection test:', data))
.catch(error => console.error('Connection error:', error));
```

## 🔍 Troubleshooting

### If Still Getting Network Error:

#### 1. Check Network Connection
```bash
# On your computer, run:
ping 10.67.126.14
```

#### 2. Verify XAMPP is Running
- Make sure Apache is started in XAMPP Control Panel
- MySQL should also be running

#### 3. Test from Phone Browser
- Open: http://10.67.126.14/matrimonial_app/public/api/auth/test
- You should see: `{"success":true,"message":"API connection successful!"}`

#### 4. Check Windows Firewall
If connection fails, temporarily disable Windows Firewall:
1. Open Windows Security
2. Firewall & network protection
3. Turn off Windows Defender Firewall (temporarily)
4. Test connection
5. Turn firewall back on

#### 5. Alternative IP Detection
If 10.67.126.14 doesn't work, find your correct IP:
```bash
# Run in Command Prompt:
ipconfig | findstr IPv4
```

Look for your WiFi adapter's IPv4 address.

## 📋 Different Network Scenarios

### If Your IP Changes:
Your IP address (10.67.126.14) might change if you reconnect to WiFi. If it changes:

1. Run `ipconfig` to get new IP
2. Update the base URL in your React Native app
3. Test the connection again

### For Different Device Types:

#### Physical Android Device:
```javascript
this.baseURL = 'http://10.67.126.14/matrimonial_app/public/api';
```

#### Android Emulator:
```javascript
this.baseURL = 'http://10.0.2.2/matrimonial_app/public/api';
```

#### iOS Simulator:
```javascript
this.baseURL = 'http://localhost/matrimonial_app/public/api';
```

## 🚀 Quick Fix Summary

1. **Find your computer's IP**: `ipconfig` → Look for WiFi IPv4 address
2. **Update React Native**: Change base URL to use your IP instead of localhost
3. **Test connection**: Visit the test URL from your phone's browser
4. **Restart Expo**: After changing the URL, restart your Expo development server

## ⚡ One-Line Fix

In your React Native `ApiService.js`:
```javascript
this.baseURL = 'http://10.67.126.14/matrimonial_app/public/api';
```

That's it! Your network request error should be resolved.

---

**Note**: If your computer's IP address changes, you'll need to update this URL again. Consider using a fixed IP or local network hostname for production deployments.
