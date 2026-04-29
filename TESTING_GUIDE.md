# Quick Testing Guide - PRMS Fixes

## Start the Application

```bash
# Start the development server
php artisan serve

# In another terminal, if using Vite for assets
npm run dev
```

Visit: http://localhost:8000

---

## Test 1: Login/Signup Pages (No Navbar)

### User Login
1. Visit: http://localhost:8000/login
2. ✅ Verify: No navbar or footer visible
3. ✅ Verify: Clean, centered login form
4. ✅ Verify: "Forgot Password?" link is present

### User Registration
1. Visit: http://localhost:8000/register
2. ✅ Verify: No navbar or footer visible
3. ✅ Verify: Clean, centered registration form

### Admin Login
1. Visit: http://localhost:8000/admin/login
2. ✅ Verify: No navbar or footer visible
3. ✅ Verify: Clean, centered admin login form
4. ✅ Verify: "Forgot Password?" link is present

---

## Test 2: Admin Logout Redirection

1. Login to admin panel with credentials
2. Click the logout button (top right or sidebar)
3. ✅ Verify: Redirected to `/admin/login`
4. ✅ Verify: No navbar overlap
5. ✅ Verify: Clean login page layout

---

## Test 3: CMS Section Editor Responsiveness

### Desktop Test (1920px+)
1. Login as admin
2. Navigate to: Admin Panel → CMS Manager
3. Click "Edit" on any section (e.g., Hero Section)
4. ✅ Verify: 2-column layout (details left, blocks right)
5. ✅ Verify: All fields accessible
6. ✅ Verify: Table displays properly

### Tablet Test (768px)
1. Resize browser to 768px width
2. ✅ Verify: Layout still works
3. ✅ Verify: Content doesn't overflow

### Mobile Test (375px)
1. Resize browser to 375px width (or use DevTools mobile view)
2. ✅ Verify: Single column layout
3. ✅ Verify: All form fields accessible
4. ✅ Verify: Table scrolls horizontally if needed
5. ✅ Verify: "Add New Block" button works
6. ✅ Verify: Can save changes

---

## Test 4: Forgot Password (User)

### Setup Email Testing
Add to `.env`:
```env
MAIL_MAILER=log
```

### Test Flow
1. Visit: http://localhost:8000/login
2. Click "Forgot Password?"
3. ✅ Verify: Redirected to `/password/reset`
4. Enter a valid user email
5. Click "Send Reset Link"
6. ✅ Verify: Success message appears
7. Check `storage/logs/laravel.log` for email
8. Copy the reset URL from the log
9. Visit the reset URL
10. ✅ Verify: Password reset form appears
11. Enter new password (min 8 characters)
12. Confirm password
13. Click "Reset Password"
14. ✅ Verify: Redirected to login with success message
15. Login with new password
16. ✅ Verify: Login successful

---

## Test 5: Forgot Password (Admin)

### Test Flow
1. Visit: http://localhost:8000/admin/login
2. Click "Forgot Password?"
3. ✅ Verify: Redirected to `/admin/password/reset`
4. Enter a valid admin email
5. Click "Send Reset Link"
6. ✅ Verify: Success message appears
7. Check `storage/logs/laravel.log` for email
8. Copy the reset URL from the log
9. Visit the reset URL
10. ✅ Verify: Admin password reset form appears
11. Enter new password (min 8 characters)
12. Confirm password
13. Click "Reset Password"
14. ✅ Verify: Redirected to admin login with success message
15. Login with new password
16. ✅ Verify: Login successful

---

## Test 6: Responsive Testing Checklist

### Test All Pages at These Breakpoints:
- 📱 Mobile: 375px, 414px
- 📱 Tablet: 768px, 1024px
- 💻 Desktop: 1366px, 1920px

### Pages to Test:
- [ ] `/login`
- [ ] `/register`
- [ ] `/admin/login`
- [ ] `/admin/cms` (CMS Manager)
- [ ] `/admin/cms/section/{id}/edit` (CMS Editor)
- [ ] `/password/reset`
- [ ] `/admin/password/reset`

---

## Common Test Credentials

### Admin User
```
Email: admin@rentbro.com
Password: password
```

### Regular User
```
Email: user@rentbro.com
Password: password
```

*(Update these based on your seeded data)*

---

## Troubleshooting

### Issue: "Route not found" errors
```bash
php artisan route:clear
php artisan route:cache
```

### Issue: Views not updating
```bash
php artisan view:clear
```

### Issue: CSS changes not showing
```bash
# Hard refresh browser: Ctrl + F5
# Or clear browser cache
```

### Issue: Email not sending
```bash
# Check .env file
MAIL_MAILER=log

# Check logs
tail -f storage/logs/laravel.log
```

### Issue: Password reset link expired
- Links expire after 60 minutes
- Request a new reset link

---

## Success Criteria

All tests should pass with:
- ✅ No layout breaking
- ✅ No navbar overlap
- ✅ All forms functional
- ✅ Responsive on all screen sizes
- ✅ Password reset emails sent
- ✅ Password reset successful
- ✅ Clean, professional UI

---

## Next Steps After Testing

1. Configure production email settings (SMTP)
2. Test with real email addresses
3. Deploy to staging environment
4. Perform UAT (User Acceptance Testing)
5. Deploy to production

---

## Report Issues

If you find any issues during testing:

1. Note the exact steps to reproduce
2. Include browser and screen size
3. Check browser console for errors (F12)
4. Check Laravel logs: `storage/logs/laravel.log`
5. Document expected vs actual behavior
