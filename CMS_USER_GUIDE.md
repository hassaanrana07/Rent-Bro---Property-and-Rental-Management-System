# Content Management System (CMS) - User Guide

## Overview

The PRMS CMS allows administrators to edit **every piece of content** on the website without touching code. This includes:

- ✅ All text content (headings, paragraphs, descriptions)
- ✅ All images (property photos, hero images, icons)
- ✅ All sections (hero, features, properties, testimonials, etc.)
- ✅ Site settings (company name, contact info, social links)
- ✅ Navigation menus
- ✅ Footer content

## Accessing the CMS

1. Log in to the admin panel at `/admin/login`
2. Navigate to **CMS Manager** in the sidebar
3. You'll see all editable sections organized by page

## CMS Structure

### Pages
The website is divided into pages:
- **Home** - Landing page with hero, features, properties
- **About** - About us page
- **Properties** - Property listings page
- **Contact** - Contact information and form

### Sections
Each page contains multiple sections (e.g., hero, features, testimonials)

### Blocks
Each section contains multiple content blocks (individual items like feature cards, property cards, etc.)

## How to Edit Content

### Step 1: Navigate to CMS Manager
Click on **CMS Manager** in the admin sidebar to see all content sections.

### Step 2: Select a Page
Sections are grouped by page. Find the page you want to edit.

### Step 3: Edit a Section
Click **Edit Content** next to any section to:
- Change the section title
- Modify the subtitle/description
- Show/hide the entire section
- Manage content blocks within the section

### Step 4: Edit Individual Blocks
Within a section, click **Edit** on any block to modify:
- **Title**: Main heading for the block
- **Subtitle**: Secondary text or icon name
- **Content**: Main description text
- **Image**: Full URL to an image
- **Link**: Optional URL for buttons/links
- **Visibility**: Show or hide this specific block

## Live Preview Feature

When editing a block, you'll see a **Live Preview** panel that shows:
- How your content will look on the website
- Real-time updates as you type
- Image previews
- Icon previews
- Visibility status

## Content Types

### 1. Text Content
- **Titles**: Main headings (supports HTML for styling)
- **Subtitles**: Secondary headings
- **Descriptions**: Paragraph text

**HTML Styling Example:**
```html
Find Your <span class="accent-text">Perfect Home</span>
```

### 2. Images
- Use full URLs (e.g., `https://images.unsplash.com/photo-...`)
- Recommended sources:
  - Unsplash: https://unsplash.com
  - Pexels: https://pexels.com
  - Your own hosted images

**Image URL Example:**
```
https://images.unsplash.com/photo-1560448204-e02f11c3d0e2
```

### 3. Icons
- Uses Lucide Icons library
- Browse icons: https://lucide.dev/icons/
- Enter icon name in the **Subtitle** field

**Icon Name Examples:**
- `shield-check` - Security icon
- `home` - House icon
- `users` - People icon
- `star` - Star icon

### 4. Links
- Internal links: `/properties`, `/about`, `/contact`
- External links: `https://example.com`
- Email links: `mailto:info@example.com`
- Phone links: `tel:+1234567890`

## Common Editing Tasks

### Change Hero Section Text
1. Go to **CMS Manager**
2. Find **Home Page** → **HERO** section
3. Click **Edit Content**
4. Update the title and subtitle
5. Click **Save Changes**

### Update Property Images
1. Go to **CMS Manager**
2. Find **Home Page** → **FEATURED PROPERTIES** section
3. Click **Edit Content**
4. Click **Edit** on the property block you want to change
5. Update the **Image URL** field
6. See the preview update in real-time
7. Click **Save Changes**

### Add/Edit Features
1. Go to **CMS Manager**
2. Find **Home Page** → **FEATURES** section
3. Click **Edit Content**
4. Click **Edit** on any feature block
5. Update:
   - **Title**: Feature name
   - **Subtitle**: Icon name (e.g., `shield-check`)
   - **Content**: Feature description
6. Click **Save Changes**

### Hide/Show Sections
1. Go to **CMS Manager**
2. Find the section you want to hide
3. Click **Edit Content**
4. Change **Visibility** to **Hidden**
5. Click **Save Changes**

The section will no longer appear on the website but can be re-enabled anytime.

### Update Site Settings
1. Click **Site Settings** in the CMS Manager
2. Edit:
   - Company name
   - Contact information
   - Social media links
   - Email addresses
   - Phone numbers
3. Click **Save Settings**

## Best Practices

### Images
- ✅ Use high-quality images (at least 1200px wide)
- ✅ Optimize images before uploading (compress to reduce file size)
- ✅ Use consistent aspect ratios
- ✅ Use HTTPS URLs only
- ❌ Don't use very large images (over 2MB)

### Text Content
- ✅ Keep titles concise and impactful
- ✅ Write clear, benefit-focused descriptions
- ✅ Use proper grammar and spelling
- ✅ Test how text looks on mobile devices
- ❌ Don't use all caps (except for short labels)

### Icons
- ✅ Use icons that match the content meaning
- ✅ Keep icon style consistent across the site
- ✅ Browse the icon library before choosing
- ❌ Don't mix different icon styles

### Links
- ✅ Test all links after updating
- ✅ Use descriptive link text
- ✅ Open external links in new tabs (handled automatically)
- ❌ Don't use broken or dead links

## Troubleshooting

### Image Not Showing
- Check if the URL is correct and accessible
- Ensure the URL starts with `https://`
- Try opening the URL in a new browser tab
- Make sure the image host allows hotlinking

### Icon Not Displaying
- Verify the icon name is correct (check https://lucide.dev/icons/)
- Icon names are case-sensitive
- Use hyphens, not spaces (e.g., `shield-check` not `shield check`)

### Changes Not Appearing
- Clear your browser cache (Ctrl+F5 or Cmd+Shift+R)
- Check if the section/block is set to **Visible**
- Verify you clicked **Save Changes**
- Check the live preview to confirm changes

### Preview Not Updating
- Refresh the page
- Check browser console for errors (F12)
- Ensure JavaScript is enabled

## Quick Reference

### CMS Hierarchy
```
Website
├── Pages (Home, About, Properties, Contact)
│   ├── Sections (Hero, Features, Properties, etc.)
│   │   ├── Section Settings (Title, Subtitle, Visibility)
│   │   └── Blocks (Individual content items)
│   │       ├── Title
│   │       ├── Subtitle/Icon
│   │       ├── Content
│   │       ├── Image
│   │       ├── Link
│   │       └── Visibility
└── Site Settings (Global settings)
```

### Keyboard Shortcuts
- **Ctrl+S** / **Cmd+S**: Save form (when in input field)
- **Esc**: Close modal/cancel edit
- **Tab**: Navigate between fields

## Support

For technical issues or questions:
- Contact the development team
- Check the admin dashboard for system notifications
- Review this documentation

## Updates & Maintenance

The CMS is regularly updated with new features. Check the admin dashboard for:
- New content types
- Enhanced editing capabilities
- Performance improvements
- Security updates

---

**Last Updated**: January 2026
**Version**: 1.0
**System**: PRMS (Property Rental Management System)
