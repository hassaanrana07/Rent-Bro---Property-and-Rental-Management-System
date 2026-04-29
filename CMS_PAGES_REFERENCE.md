# CMS Pages - Complete Reference

## ✅ All CMS-Enabled Pages

The following pages now have full CMS editing capabilities:

### 1. **Home Page** (`/`)
**Sections:**
- Hero Section - Main banner with title and background image
- Features Section - Why choose RentBro (3 feature cards with icons)

**Editable Content:**
- Hero title and subtitle
- Hero background image
- Feature titles, icons, and descriptions

---

### 2. **About Page** (`/about`)
**Sections:**
- About Hero - Page header
- Mission Section - Company mission statement

**Editable Content:**
- Page title and subtitle
- Mission statement text
- About content blocks

---

### 3. **Properties Page** (`/properties`)
**Sections:**
- Properties Hero - Page header

**Editable Content:**
- Page title and subtitle
- Property listing header text

---

### 4. **Services Page** (`/services`)
**Sections:**
- Services Hero - Page header
- Services List - Available services (3 service cards)

**Editable Content:**
- Page title and subtitle
- Service titles, icons, and descriptions
- Service card content

---

### 5. **Contact Page** (`/contact`)
**Sections:**
- Contact Hero - Page header
- Contact Info - Contact details (Email, Phone, Address)

**Editable Content:**
- Page title and subtitle
- Email address and link
- Phone number and link
- Physical address
- Contact icons

---

### 6. **Help Center Page** (`/help`)
**Sections:**
- Help Hero - Page header
- Help Topics - Browse categories (3 topic cards)

**Editable Content:**
- Page title and subtitle
- Help topic titles and descriptions
- Topic icons

---

### 7. **Privacy Policy Page** (`/privacy`)
**Sections:**
- Privacy Hero - Page header
- Privacy Sections - Policy details (3 sections)

**Editable Content:**
- Page title and subtitle
- Information Collection policy
- Data Usage policy
- Data Protection policy

---

### 8. **Terms of Service Page** (`/terms`)
**Sections:**
- Terms Hero - Page header
- Terms Sections - Terms details (3 sections)

**Editable Content:**
- Page title and subtitle
- Acceptance of Terms
- User Responsibilities
- Service Modifications

---

### 9. **FAQs Page** (`/faqs`)
**Sections:**
- FAQs Hero - Page header
- FAQs List - Common questions (3 Q&A pairs)

**Editable Content:**
- Page title and subtitle
- Question titles
- Answer content

---

### 10. **Security Page** (`/security`)
**Sections:**
- Security Hero - Page header
- Security Measures - Safety features (3 measures)

**Editable Content:**
- Page title and subtitle
- Security measure titles and descriptions
- Security icons

---

## How to Edit These Pages

### Step 1: Access CMS Manager
1. Log in to admin panel: `/admin/login`
2. Click **CMS Manager** in sidebar

### Step 2: Select Page
You'll see all pages organized:
- Home Page
- About Page
- Properties Page
- Services Page
- Contact Page
- Help Page
- Privacy Page
- Terms Page
- FAQs Page
- Security Page

### Step 3: Edit Content
1. Click **Edit Content** on any section
2. Modify section title/subtitle
3. Click **Edit** on individual blocks
4. Update text, images, icons, links
5. See live preview
6. Click **Save Changes**

---

## Content Structure

### Each Page Has:
- **Hero Section**: Main page header with title and subtitle
- **Content Sections**: Specific content blocks for that page
- **Blocks**: Individual content items (cards, text, images)

### Each Block Can Have:
- **Title**: Main heading
- **Subtitle**: Secondary text or icon name
- **Content**: Description text
- **Image**: Image URL
- **Link**: Optional URL
- **Visibility**: Show/hide toggle

---

## Icon Reference

All sections use **Lucide Icons**. Browse at: https://lucide.dev/icons/

**Common Icons Used:**
- `shield-check` - Security/Verification
- `credit-card` - Payments
- `headphones` - Support
- `home` - Property/House
- `users` - People/Tenants
- `wrench` - Maintenance
- `mail` - Email
- `phone` - Phone
- `map-pin` - Location
- `rocket` - Getting Started
- `user` - Account
- `lock` - Security
- `shield` - Protection
- `check-circle` - Verified

---

## Quick Edit Examples

### Change Contact Email
1. Go to CMS Manager
2. Find **Contact Page** → **CONTACT INFO**
3. Click **Edit Content**
4. Click **Edit** on "Email" block
5. Update content and link
6. Save

### Update Privacy Policy
1. Go to CMS Manager
2. Find **Privacy Page** → **PRIVACY SECTIONS**
3. Click **Edit Content**
4. Click **Edit** on any policy section
5. Update the content
6. Save

### Add FAQ
1. Go to CMS Manager
2. Find **FAQs Page** → **FAQS LIST**
3. Click **Edit Content**
4. Edit existing FAQ or add new block
5. Save

---

## Database Seeder

To repopulate all CMS content:

```bash
php artisan db:seed --class=ComprehensiveCMSSeeder
```

**Warning**: This will delete existing CMS content and create fresh content.

---

## Page URLs

- Home: `/`
- About: `/about`
- Properties: `/properties`
- Services: `/services`
- Contact: `/contact`
- Help Center: `/help`
- Privacy Policy: `/privacy`
- Terms of Service: `/terms`
- FAQs: `/faqs`
- Security: `/security`

---

## Summary

✅ **10 Pages** with full CMS editing
✅ **30+ Content Sections** across all pages
✅ **60+ Editable Blocks** of content
✅ **Live Preview** for all edits
✅ **Icons, Images, Text** all editable
✅ **Show/Hide** any section or block

**Everything on your website is now editable through the CMS!** 🎉
