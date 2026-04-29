# User Account System Implementation

## ✅ Registration & Onboarding
- **Simplified Signup**: Removed the "Account Type" selection.
- **Auto-Role**: All new users are automatically assigned the **Tenant** (User) role.
- **Redirects**: New users are immediately redirected to their **Profile Dashboard** instead of the home page.

## 🔐 Login & Security
- **Dynamic Routing**: 
  - **Admins & Managers** -> Redirected to **Admin Dashboard**.
  - **Regular Users** -> Redirected to **Personal Profile**.
- **Protection**: All user routes are protected by `auth` middleware.

## 👤 User Profile Features
- **Profile Dashboard**: Displays personal info and linked properties.
- **Edit Profile**: Users can now update their Name and Phone Number. (Email is read-only for security).
- **Invoice Download**: Generates a printable account summary including lease details.

## 🛡️ Role-Based UI
- **Clean Interface**: Regular users do not see Admin/Manager links.
- **Navigation**: The "Get Started" / "Login" buttons automatically switch to "My Profile" / "Logout" when authenticated.

## 📂 Files Created/Modified
- `RegisterController.php`: Forced role assignment and redirect.
- `LoginController.php`: Added role-based redirect logic.
- `UserController.php`: Added profile, edit, update, and summary logic.
- `register.blade.php`: Cleaned up form.
- `profile.blade.php`: Added Edit button.
- `edit.blade.php`: New view for editing details.
- `web.php`: Added Profile Edit/Update routes.
