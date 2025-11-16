# Global Interaction System - Documentation

## Overview
Sistem interaksi global yang konsisten di seluruh halaman dan role untuk aplikasi SMKN-4 Gallery. Sistem ini memastikan bahwa interaksi (like, bookmark, share) tetap sinkron di semua halaman dan untuk semua role (user, admin, super admin).

## Features

### 1. **Global State Management**
- Semua interaksi disimpan dalam global state menggunakan `window.InteractionManager`
- State disimpan di `localStorage` untuk persistensi antar sesi
- State otomatis sinkron antar halaman menggunakan custom events

### 2. **Cross-Page Consistency**
- Jika user like di FYP, status like otomatis aktif di View Content dan sebaliknya
- Jika user bookmark di FYP, status bookmark otomatis aktif di View Content dan sebaliknya
- Konsistensi berlaku untuk semua halaman: FYP, View Content, Photo Detail, Gallery Detail

### 3. **Cross-Role Consistency**
- Interaksi tetap sama untuk semua role: user, admin, super admin
- Backend menggunakan email untuk mencocokkan petugas dengan user
- Semua interaksi disimpan dengan user_id yang sama untuk email yang sama

### 4. **No Page Reload**
- Semua interaksi menggunakan AJAX (async/await)
- UI update secara real-time tanpa reload halaman
- Loading state ditampilkan saat request ke API

### 5. **Toggle Behavior**
- Like: toggle (like -> unlike -> like)
- Bookmark: toggle (bookmark -> unbookmark -> bookmark)
- Share: dapat dilakukan berkali-kali (tidak toggle)

### 6. **Batch Processing**
- Load initial states menggunakan batch API untuk performa
- Mengurangi jumlah request ke server
- Mendukung multiple content types (foto, gallery)

## API Endpoints

### 1. **Toggle Like**
```
POST /api/interaction/like
Content-Type: application/json

{
  "type": "foto|gallery|photo|content",
  "id": 123
}

Response:
{
  "success": true,
  "liked": true,
  "likes_count": 10
}
```

### 2. **Toggle Bookmark**
```
POST /api/interaction/bookmark
Content-Type: application/json

{
  "type": "foto|gallery|photo|content",
  "id": 123
}

Response:
{
  "success": true,
  "bookmarked": true,
  "bookmarks_count": 5
}
```

### 3. **Add Share**
```
POST /api/interaction/share
Content-Type: application/json

{
  "type": "foto|gallery|photo|content",
  "id": 123,
  "platform": "facebook|twitter|whatsapp|general"
}

Response:
{
  "success": true,
  "shared": true,
  "shares_count": 3
}
```

### 4. **Check Batch User Interactions**
```
POST /api/interaction/check-batch
Content-Type: application/json

{
  "items": [
    {"type": "foto", "id": 1},
    {"type": "foto", "id": 2},
    {"type": "gallery", "id": 3}
  ]
}

Response:
{
  "success": true,
  "interactions": [
    {"type": "foto", "id": 1, "liked": true, "bookmarked": false},
    {"type": "foto", "id": 2, "liked": false, "bookmarked": true},
    {"type": "gallery", "id": 3, "liked": false, "bookmarked": false}
  ]
}
```

### 5. **Get Interaction Counts**
```
GET /api/interaction/counts?type=foto&id=123

Response:
{
  "likes_count": 10,
  "shares_count": 3,
  "bookmarks_count": 5,
  "is_liked": true,
  "is_bookmarked": false
}
```

## Frontend Usage

### 1. **Include JavaScript File**
```html
<script src="{{ asset('js/interactions.js') }}"></script>
```

### 2. **Initialize Interaction System**
```javascript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize interaction system
    if (window.InteractionManager) {
        window.InteractionManager.init();
    }
    
    // Load initial states for all content
    setTimeout(() => {
        if (window.InteractionManager) {
            window.InteractionManager.loadInitialStates();
        }
    }, 1000);
});
```

### 3. **HTML Button Structure**
```html
<!-- Like Button -->
<button class="interaction-btn like-btn" data-type="foto" data-id="123">
    <i class="far fa-heart"></i>
    <span class="count">0</span>
</button>

<!-- Bookmark Button -->
<button class="interaction-btn bookmark-btn" data-type="foto" data-id="123">
    <i class="far fa-bookmark"></i>
    <span class="count">0</span>
</button>

<!-- Share Button -->
<button class="interaction-btn share-btn" data-type="foto" data-id="123">
    <i class="fas fa-share"></i>
    <span class="count">0</span>
</button>

<!-- Comment Button (redirects to content page) -->
<button class="interaction-btn comment-btn" data-type="foto" data-id="123">
    <i class="far fa-comment"></i>
    <span class="count">0</span>
</button>
```

### 4. **Debug Tools**
```javascript
// Check current state
window.debugInteractions.state()

// Get all interaction buttons
window.debugInteractions.buttons()

// Test click on a button
window.debugInteractions.testClick('.like-btn')

// Force sync all states
window.debugInteractions.sync()

// Force load initial states
window.debugInteractions.load()
```

## Backend Implementation

### 1. **InteractionController.php**
- Handles all interaction API endpoints
- Uses `getCurrentUser()` to get current user from petugas or web guard
- Uses `getModelForType()` to determine model class based on type
- Validates user authentication and authorization
- Returns consistent JSON responses

### 2. **User Identification**
- Petugas (admin/super admin) matched with User by email
- If no User found, creates temporary user object with offset ID
- Ensures all interactions use same user_id for same email

### 3. **Model Support**
- Foto model
- Gallery model
- Content model (for pending content)

## Testing

### 1. **Test Like/Unlike**
1. Login as user
2. Go to FYP page
3. Click like button on a photo
4. Verify button state changes (icon from far to fas)
5. Verify count increases
6. Go to View Content page
7. Verify same photo shows liked state
8. Click like button again to unlike
9. Verify button state changes back
10. Verify count decreases

### 2. **Test Bookmark/Unbookmark**
1. Login as user
2. Go to FYP page
3. Click bookmark button on a photo
4. Verify button state changes
5. Verify count increases
6. Go to View Content page
7. Verify same photo shows bookmarked state
8. Click bookmark button again to unbookmark
9. Verify button state changes back
10. Verify count decreases

### 3. **Test Share**
1. Login as user
2. Go to FYP page
3. Click share button on a photo
4. Verify count increases
5. Click share button again
6. Verify count increases again (share can be done multiple times)

### 4. **Test Cross-Role Consistency**
1. Login as admin@sekolah.com (super admin)
2. Like a photo in FYP
3. Logout
4. Login as regular user with same email (admin@sekolah.com)
5. Verify same photo shows liked state
6. Verify like count is consistent

### 5. **Test Cross-Page Consistency**
1. Login as user
2. Go to FYP page
3. Like a photo
4. Go to View Content page
5. Find same photo
6. Verify photo shows liked state
7. Go to Photo Detail page
8. Verify photo shows liked state
9. Unlike photo in Photo Detail page
10. Go back to FYP page
11. Verify photo shows unliked state

## Performance Optimizations

### 1. **Batch Loading**
- Load initial states for all visible content in one API call
- Reduce number of HTTP requests
- Improve page load time

### 2. **Local Storage Caching**
- Cache interaction states in localStorage
- Reduce API calls on page load
- Sync with server only when needed

### 3. **Optimistic UI Updates**
- Update UI immediately on click
- Make API call in background
- Revert UI if API call fails

### 4. **Debouncing**
- Prevent multiple clicks on same button
- Use loading state to disable button during API call

## Error Handling

### 1. **Network Errors**
- Display error message to user
- Revert UI to previous state
- Log error to console

### 2. **Authentication Errors**
- Redirect to login page
- Display appropriate message

### 3. **Validation Errors**
- Display error message to user
- Log error to console

### 4. **Server Errors**
- Display generic error message
- Log detailed error to console
- Revert UI to previous state

## Security

### 1. **CSRF Protection**
- All API calls include CSRF token
- Token validated on server side

### 2. **Authentication**
- All interactions require authentication
- Check user authentication in controller

### 3. **Authorization**
- Validate user has permission to interact with content
- Check content ownership if needed

### 4. **Input Validation**
- Validate all input parameters
- Sanitize user input
- Return appropriate error messages

## Maintenance

### 1. **Adding New Content Type**
1. Add new content type to validation rules
2. Update `getModelForType()` method
3. Add model relationships (likes, bookmarks, shares)
4. Test all interactions with new type

### 2. **Adding New Interaction Type**
1. Create new API endpoint
2. Add new method to InteractionController
3. Update frontend JavaScript
4. Add new button HTML structure
5. Test new interaction

### 3. **Debugging**
- Use browser console for JavaScript errors
- Check Laravel logs for backend errors
- Use debug tools (window.debugInteractions)
- Enable logging in InteractionController

## Troubleshooting

### Problem: Interactions not working
**Solution:**
1. Check if interactions.js is loaded
2. Check browser console for errors
3. Verify CSRF token exists
4. Check user authentication
5. Verify API endpoints are accessible

### Problem: States not syncing across pages
**Solution:**
1. Check localStorage for cached states
2. Verify custom events are dispatched
3. Check if InteractionManager.init() is called
4. Verify loadInitialStates() is called

### Problem: Like/bookmark counter not updating
**Solution:**
1. Check API response
2. Verify button HTML structure
3. Check if count span exists
4. Verify updateAllButtons() is called

### Problem: Cross-role interactions not working
**Solution:**
1. Check if user email matches petugas email
2. Verify getCurrentUser() returns correct user
3. Check database for user records
4. Verify interactions table has correct user_id

## Future Enhancements

### 1. **Real-time Updates**
- Use WebSockets for real-time interaction updates
- Broadcast interaction events to all connected users
- Update UI without page refresh

### 2. **Interaction Notifications**
- Notify user when someone likes their content
- Notify user when someone bookmarks their content
- Show notification count in navigation

### 3. **Interaction Analytics**
- Track interaction history
- Show trending content based on interactions
- Generate reports for admins

### 4. **Social Features**
- Show who liked/bookmarked content
- Allow users to follow each other
- Show activity feed of followed users

## Contact

For questions or issues, please contact the development team.

