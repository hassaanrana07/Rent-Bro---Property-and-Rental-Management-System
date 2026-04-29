# Admin Authentication Manual Test Guide

## Test Credentials
- **Email**: admin@rentbro.com
- **Password**: password

## Pre-Test Verification ✓

### 1. Database Setup
- ✓ Admins table exists and is properly migrated
- ✓ Admin model configured with proper authentication traits
- ✓ Default admin seeded successfully

### 2. Configuration
- ✓ Admin guard configured in `config/auth.php`
  - Driver: session
  - Provider: admins
- ✓ Admin provider configured
  - Driver: eloquent
  - Model: App\Models\Admin
- ✓ Password reset configuration for admins
  - Table: password_reset_pins

### 3. Routes
- ✓ Admin login routes configured with `guest:admin` middleware
- ✓ Admin protected routes use `auth:admin` middleware
- ✓ Admin logout route configured

### 4. Controllers
- ✓ LoginController uses `Auth::guard('admin')->attempt()`
- ✓ Logout uses `Auth::guard('admin')->logout()`
- ✓ Password reset controller configured for admins

### 5. Password Verification Test
```
✓ Admin found in database
  Name: Super Admin
  Email: admin@rentbro.com
  Password hash exists: YES
  Password 'password' verifies: YES ✓
```

## Manual Test Steps

### Test 1: Admin Login Page Access
1. Navigate to: http://127.0.0.1:8000/admin/login
2. **Expected**: Login form displays correctly
3. **Status**: ⏳ PENDING MANUAL TEST

### Test 2: Admin Login with Correct Credentials
1. Go to: http://127.0.0.1:8000/admin/login
2. Enter email: admin@rentbro.com
3. Enter password: password
4. Click "Login" button
5. **Expected**: Redirect to http://127.0.0.1:8000/admin/dashboard
6. **Status**: ⏳ PENDING MANUAL TEST

### Test 3: Admin Login with Incorrect Password
1. Go to: http://127.0.0.1:8000/admin/login
2. Enter email: admin@rentbro.com
3. Enter password: wrongpassword
4. Click "Login" button
5. **Expected**: Error message "The provided credentials do not match our records."
6. **Status**: ⏳ PENDING MANUAL TEST

### Test 4: Admin Dashboard Access (Authenticated)
1. After successful login
2. Navigate to: http://127.0.0.1:8000/admin/dashboard
3. **Expected**: Dashboard displays correctly
4. **Status**: ⏳ PENDING MANUAL TEST

### Test 5: Admin Dashboard Access (Unauthenticated)
1. Open incognito/private window
2. Navigate to: http://127.0.0.1:8000/admin/dashboard
3. **Expected**: Redirect to http://127.0.0.1:8000/admin/login
4. **Status**: ⏳ PENDING MANUAL TEST

### Test 6: Admin Logout
1. While logged in as admin
2. Click logout button or POST to: http://127.0.0.1:8000/admin/logout
3. **Expected**: Redirect to http://127.0.0.1:8000/admin/login
4. **Expected**: Cannot access admin dashboard without re-login
5. **Status**: ⏳ PENDING MANUAL TEST

### Test 7: Password Reset Request
1. Go to: http://127.0.0.1:8000/admin/password/reset
2. Enter email: admin@rentbro.com
3. Click submit
4. **Expected**: Redirect to PIN verification page
5. **Expected**: Message shows PIN is 12345 (testing mode)
6. **Status**: ⏳ PENDING MANUAL TEST

### Test 8: Password Reset - PIN Verification
1. After requesting password reset
2. Enter PIN: 12345
3. Click verify
4. **Expected**: Redirect to password reset form
5. **Status**: ⏳ PENDING MANUAL TEST

### Test 9: Password Reset - New Password
1. After PIN verification
2. Enter new password and confirmation
3. Click submit
4. **Expected**: Redirect to login with success message
5. **Expected**: Can login with new password
6. **Status**: ⏳ PENDING MANUAL TEST

## Configuration Summary

### Files Modified/Created:
1. ✓ `config/auth.php` - Admin guard and provider configured
2. ✓ `app/Models/Admin.php` - Admin model with proper authentication
3. ✓ `app/Http/Controllers/Admin/Auth/LoginController.php` - Uses admin guard
4. ✓ `app/Http/Controllers/Admin/Auth/ForgotPasswordController.php` - Password reset
5. ✓ `app/Http/Controllers/Auth/ForgotPasswordController.php` - User password reset
6. ✓ `database/seeders/AdminSeeder.php` - Auto-creates default admin
7. ✓ `routes/web.php` - Admin routes with proper middleware
8. ✓ `database/migrations/*_create_admins_table.php` - Admins table
9. ✓ `database/migrations/*_create_password_reset_pins_table.php` - Password reset

### Middleware Configuration:
- ✓ `auth:admin` - Protects admin routes
- ✓ `guest:admin` - Redirects authenticated admins
- ✓ Custom AdminMiddleware registered in bootstrap/app.php

## Server Status
- ✓ Development server running on http://127.0.0.1:8000
- ✓ Database migrated and seeded
- ✓ Cache cleared

## Next Steps
1. Manually test admin login at http://127.0.0.1:8000/admin/login
2. Verify all test cases above
3. Report any issues found

## Known Issues
- Browser automation unavailable due to environment configuration
- PHPUnit tests require SQLite driver (switched to MySQL but database creation needs manual setup)

## Recommendations
1. Test admin login manually using the browser
2. Test password reset flow
3. Verify session isolation between admin and user guards
4. Test "Remember Me" functionality
