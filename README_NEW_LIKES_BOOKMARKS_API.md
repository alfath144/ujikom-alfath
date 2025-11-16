# New Likes & Bookmarks System - API Documentation

## Overview

This document describes the new robust likes and bookmarks system that replaces the previous polymorphic implementation. The new system uses two explicit tables (`user_likes` and `user_bookmarks`) for better performance, cleaner queries, and easier maintenance.

## Database Schema

### 1. `user_likes` Table
Handles likes for both galleries and comments.

```sql
CREATE TABLE user_likes (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    target_type ENUM('gallery', 'comment') NOT NULL,
    target_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE INDEX user_likes_unique (user_id, target_type, target_id),
    INDEX (target_type, target_id),
    INDEX (user_id)
);
```

### 2. `user_bookmarks` Table  
Handles bookmarks for galleries only.

```sql
CREATE TABLE user_bookmarks (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    gallery_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (gallery_id) REFERENCES galleries(id) ON DELETE CASCADE,
    UNIQUE INDEX user_bookmarks_unique (user_id, gallery_id),
    INDEX (user_id),
    INDEX (gallery_id)
);
```

## API Endpoints

All endpoints require authentication via `web` middleware.

### 1. Toggle Like
**POST** `/api/like/toggle`

Toggle like status for galleries or comments.

**Request Body:**
```json
{
    "target_type": "gallery|comment", 
    "target_id": 123
}
```

**Response:**
```json
{
    "success": true,
    "action": "liked|unliked",
    "likes_count": 42,
    "target_type": "gallery",
    "target_id": 123
}
```

### 2. Toggle Bookmark
**POST** `/api/bookmark/toggle`

Toggle bookmark status for galleries only.

**Request Body:**
```json
{
    "gallery_id": 123
}
```

**Response:**
```json
{
    "success": true,
    "action": "bookmarked|unbookmarked", 
    "bookmarks_count": 15,
    "gallery_id": 123
}
```

### 3. Get Like/Bookmark Status
**GET** `/api/likes/status?targets[]=gallery:123&targets[]=comment:45`

Get current user's like/bookmark status for multiple targets.

**Query Parameters:**
- `targets[]`: Array of target identifiers in format `type:id`

**Response:**
```json
{
    "success": true,
    "status": {
        "gallery:123": {
            "liked": true,
            "bookmarked": false
        },
        "comment:45": {
            "liked": true
        }
    }
}
```

### 4. Get Gallery Counts
**GET** `/api/gallery/{id}/counts`

Get total counts for a specific gallery.

**Response:**
```json
{
    "success": true,
    "gallery_id": 123,
    "likes_count": 42,
    "bookmarks_count": 15,
    "comments_count": 8
}
```

## Frontend Integration

### JavaScript Functions

#### Gallery Likes
```javascript
function toggleGalleryLike(galleryId) {
    // Optimistic UI update + API call to /api/like/toggle
    // Handles rollback on failure
}
```

#### Gallery Bookmarks
```javascript  
function toggleGalleryBookmark(galleryId) {
    // Optimistic UI update + API call to /api/bookmark/toggle
    // Handles rollback on failure
}
```

#### Comment Likes
```javascript
function toggleCommentLike(commentId) {
    // Optimistic UI update + API call to /api/like/toggle
    // Reloads comments to sync all states
}
```

### HTML Structure Expected

#### Gallery Cards
```html
<!-- Like Button -->
<button class="gallery-like-btn" data-gallery-id="123" onclick="toggleGalleryLike(123)">
    <i class="far fa-heart"></i> <span>0</span>
</button>

<!-- Bookmark Button -->
<button class="gallery-bookmark-btn" data-gallery-id="123" onclick="toggleGalleryBookmark(123)">
    <i class="far fa-star"></i> <span>0</span>
</button>
```

#### Comment Cards
```html
<!-- Comment Like Button -->
<button class="comment-like-btn" onclick="toggleCommentLike(45)">
    <i class="far fa-heart"></i> 0
</button>
```

## Key Features

### 1. Optimistic UI Updates
- Immediate visual feedback before server response
- Automatic rollback on API failure
- Consistent state across all buttons for same target

### 2. Idempotency & Concurrency
- Unique database constraints prevent duplicates
- Database transactions ensure data consistency  
- Button disabling prevents rapid-fire requests

### 3. Authentication Integration
- Supports `user` and `petugas` authentication guards
- Guest users see login prompts
- All API calls include CSRF protection

### 4. Cross-Page Consistency
- Server responses update all matching buttons
- Real-time count synchronization
- Persistent state after page refresh

## Migration from Old System

### What Changed
- **Old:** Polymorphic `likes` and `bookmarks` tables
- **New:** Explicit `user_likes` and `user_bookmarks` tables

### Migration Strategy
1. **DO NOT** delete old tables automatically
2. New tables start empty (no automatic data migration)
3. Frontend updated to use new API endpoints
4. Old endpoints remain for backward compatibility
5. Optional: Create separate migration script for data transfer

### Comment Likes Integration
- Comment likes now use `user_likes` table with `target_type = 'comment'`
- Updated `CommentController` to use new system
- Comment fetching shows correct like counts and user status
- Frontend comment like buttons call new `/api/like/toggle` endpoint

## Error Handling

### API Errors
All endpoints return consistent error format:
```json
{
    "success": false,
    "message": "Error description",
    "errors": { /* validation errors if applicable */ }
}
```

### Frontend Error Handling
- Optimistic updates rollback on failure
- User-friendly error messages via alerts
- Console logging for debugging
- Button re-enabling after requests complete

## Testing Checklist

- [ ] User can like/unlike galleries (count updates correctly)
- [ ] User can bookmark/unbookmark galleries (count updates correctly) 
- [ ] User can like/unlike comments (count updates correctly)
- [ ] Unique constraints prevent duplicate likes/bookmarks
- [ ] Guest users see login prompts for interactions
- [ ] Optimistic UI updates work correctly
- [ ] API failures rollback UI changes properly
- [ ] Cross-page consistency maintained
- [ ] Page refresh preserves like/bookmark states
- [ ] Database constraints prevent duplicate entries
- [ ] All endpoints return proper JSON responses

## Performance Considerations

### Database Optimization
- Unique indexes prevent duplicate queries
- Composite indexes optimize lookup performance
- Foreign key constraints ensure data integrity
- Proper pagination for large result sets

### Frontend Optimization
- Debouncing prevents rapid-fire requests
- Batch API calls for initial page load status
- Efficient DOM queries using specific selectors
- Minimal DOM manipulation during updates

## Security Features

### Input Validation
- Server-side validation for all inputs
- CSRF token verification on all requests
- Authentication middleware protection
- SQL injection prevention via Eloquent ORM

### Authorization
- User can only toggle their own likes/bookmarks
- No ability to manipulate other users' interactions
- Proper user ID resolution across authentication guards
- Rate limiting can be added via middleware

---

**Implementation Status:** ✅ Complete
**Created:** November 13, 2025
**Last Updated:** November 13, 2025
