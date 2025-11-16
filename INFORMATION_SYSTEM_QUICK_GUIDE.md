# 📖 Information System - Quick User Guide

## 🚀 Quick Setup (First Time)

### Prerequisites
1. ✅ XAMPP MySQL is running
2. ✅ Database `smkn-4-gallery` exists
3. ✅ At least one admin user exists

### Run Setup
```bash
# Option 1: Use the setup script (Windows)
setup-information-system.bat

# Option 2: Manual setup
php artisan migrate
php artisan db:seed --class=InformationSeeder
```

---

## 👨‍💼 Admin Guide

### Access Admin Panel
1. Login as Admin or Superadmin
2. Click **"Manage Information"** in the sidebar
3. Or navigate to: `http://localhost/information_admin`

### Add New Information
1. Click **"Add New Information"** button (top right)
2. Fill in the form:
   - **Category**: Select from 6 categories
   - **Title**: Enter a descriptive title
   - **Content**: Write your content (HTML supported)
   - **Image**: Optional, upload JPG/PNG/GIF (max 10MB)
3. Click **"Save Information"**

### Edit Information
1. Find the information card you want to edit
2. Click **"Edit"** button
3. Update the fields
4. Click **"Update Information"**

### Delete Information
1. Find the information card you want to delete
2. Click **"Delete"** button
3. Confirm deletion in the popup

### View Full Content
1. Click **"View"** button on any card
2. See complete information in a modal

### Tips for Admins
- ✅ Use HTML for rich formatting: `<strong>`, `<ul>`, `<br>`, etc.
- ✅ Keep titles concise (under 100 characters)
- ✅ Use high-quality images (1200x630px recommended)
- ✅ Update the "Announcements" category regularly
- ✅ Review content before publishing

---

## 👤 User Guide

### Access Information
1. Login as a regular user
2. Click **"Information"** in the sidebar
3. Or navigate to: `http://localhost/information_user`

### Browse Information
1. Use the tabs at the top to switch between categories:
   - 🏫 School Profile
   - 🎓 Majors
   - ⚽ Extracurricular
   - 🏆 Achievements
   - 📍 Location & Contact
   - 📢 Announcements
2. Read the information displayed
3. View images if available

---

## 🌐 Public Access (No Login)

### Access Public Page
- Navigate to: `http://localhost/information_public`
- Or click **"INFORMASI"** in the home page navbar

### Features
- ✅ View all school information
- ✅ No login required
- ✅ Beautiful, professional design
- ✅ Mobile-friendly
- ✅ Easy navigation

---

## 📋 Category Guide

### 🏫 School Profile (Blue)
**What to include:**
- School history and background
- Vision and mission
- Principal's message
- School facilities
- Accreditation information

### 🎓 Majors (Green)
**What to include:**
- Study programs offered
- Program descriptions
- Learning outcomes
- Career prospects
- Required skills

### ⚽ Extracurricular (Cyan)
**What to include:**
- Available clubs and activities
- Meeting schedules
- Activity descriptions
- Achievements and events
- How to join

### 🏆 Achievements (Yellow)
**What to include:**
- Competition results
- Awards and recognition
- Student/school accomplishments
- National/international achievements
- Year and details

### 📍 Location & Contact (Red)
**What to include:**
- School address
- Phone numbers
- Email addresses
- Social media links
- Office hours
- How to get there (directions)

### 📢 Announcements (Gray)
**What to include:**
- Upcoming events
- Registration periods
- Important deadlines
- School news
- Policy updates
- Emergency notices

---

## 🎨 Content Formatting Tips

### Basic HTML Formatting
```html
<!-- Bold text -->
<strong>Important text</strong>

<!-- Line break -->
Text line 1<br>Text line 2

<!-- Lists -->
<ul>
  <li>Item 1</li>
  <li>Item 2</li>
</ul>

<!-- Links -->
<a href="https://example.com">Visit website</a>

<!-- Emphasis -->
<em>Emphasized text</em>
```

### Best Practices
1. **Keep it concise**: Write clear, easy-to-read content
2. **Use headings**: Break content into sections
3. **Add lists**: Make information scannable
4. **Include images**: Visual content is more engaging
5. **Update regularly**: Keep information current
6. **Check spelling**: Review before saving
7. **Be consistent**: Use similar formatting across entries

---

## 📱 Mobile Access

All pages are fully responsive:
- ✅ Automatic layout adjustment
- ✅ Touch-friendly buttons
- ✅ Readable text size
- ✅ Optimized images
- ✅ Easy navigation

---

## 🔒 Security & Permissions

### Admin & Superadmin
- ✅ Full access: Create, Read, Update, Delete
- ✅ Upload images
- ✅ Edit all content
- ✅ Delete any information

### User (Logged in)
- ✅ Read-only access
- ❌ Cannot edit or delete
- ✅ View all information

### Guest (Not logged in)
- ✅ Read-only access to public page
- ❌ Cannot access admin panel
- ✅ View all information

---

## ❓ FAQ

### Q: Can I add videos?
**A:** Currently, only images are supported. You can add video links in the content using HTML.

### Q: How many entries can I add per category?
**A:** Unlimited. Add as many as needed.

### Q: Can I change the category after creating?
**A:** Yes, edit the information and change the category.

### Q: What image formats are supported?
**A:** JPG, JPEG, PNG, GIF (max 10MB)

### Q: Can I use HTML in content?
**A:** Yes, HTML is fully supported for rich formatting.

### Q: Are changes visible immediately?
**A:** Yes, all changes are instantly visible across all roles.

### Q: Can I restore deleted information?
**A:** No, deletion is permanent. Be careful when deleting.

### Q: How do I add a new category?
**A:** Categories are fixed. Contact the developer to add new categories.

---

## 🆘 Troubleshooting

### Problem: Can't access admin panel
**Solution:**
- Check if you're logged in as Admin/Superadmin
- Verify your account role in the database
- Clear browser cache and cookies

### Problem: Images not uploading
**Solution:**
- Check file size (max 10MB)
- Use supported formats (JPG, PNG, GIF)
- Check server upload limits in php.ini
- Run `php artisan storage:link`

### Problem: Content not updating
**Solution:**
- Refresh the page (Ctrl+F5)
- Clear browser cache
- Check if you're saving the form correctly

### Problem: 404 Error on routes
**Solution:**
- Run `php artisan route:clear`
- Check .htaccess file exists
- Verify mod_rewrite is enabled

---

## 📞 Need Help?

1. **Check Documentation**: `INFORMATION_SYSTEM_IMPLEMENTATION.md`
2. **Review Code**: All files are well-commented
3. **Test with Dummy Data**: Use the seeder for examples
4. **Check Database**: Verify data is being saved

---

## ✅ Checklist for Admins

### Before Publishing Information
- [ ] Content is accurate and up-to-date
- [ ] Spelling and grammar checked
- [ ] Images are appropriate and high-quality
- [ ] HTML formatting is correct
- [ ] Category is appropriate
- [ ] Title is descriptive and concise
- [ ] Content is complete

### Regular Maintenance
- [ ] Update announcements weekly
- [ ] Review and update achievements monthly
- [ ] Check contact information quarterly
- [ ] Update major information annually
- [ ] Remove outdated announcements

---

**Last Updated**: November 8, 2025  
**Version**: 1.0  
**Status**: Ready for Production ✅
