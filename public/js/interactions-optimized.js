/**
 * Optimized Interaction System for FYP
 * Handles like, bookmark, share, and comment interactions with proper loading states
 * and cross-page consistency without infinite loops
 */

// Global state management
window.interactionState = window.interactionState || new Map();
window.interactionLoading = window.interactionLoading || new Set();

// Configuration
const CONFIG = {
    API_BASE: '/api/interaction',
    DEBOUNCE_DELAY: 300,
    MAX_RETRIES: 3,
    RETRY_DELAY: 1000
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('Optimized interaction system initializing...');
    initializeInteractions();
});

// Initialize interactions
function initializeInteractions() {
    // Load saved states from localStorage
    loadSavedStates();
    
    // Add click listeners to all interaction buttons
    document.querySelectorAll('.interaction-btn').forEach(button => {
        button.addEventListener('click', handleInteractionClick);
    });
    
    // Load initial states from server (only once)
    loadInitialStates();
    
    // Listen for cross-page updates
    document.addEventListener('interactionUpdated', handleCrossPageUpdate);
    
    // Listen for cross-tab updates
    if (typeof BroadcastChannel !== 'undefined') {
        const channel = new BroadcastChannel('interaction-updates');
        channel.addEventListener('message', (event) => {
            const { type, id, action, response } = event.data;
            handleCrossPageUpdate({ detail: { type, id, action, response } });
        });
    }
}

// Load saved states from localStorage
function loadSavedStates() {
    try {
        const saved = localStorage.getItem('interactionStates');
        if (saved) {
            const states = JSON.parse(saved);
            Object.entries(states).forEach(([key, value]) => {
                window.interactionState.set(key, value);
            });
            console.log('Loaded saved states:', Object.keys(states).length);
        }
    } catch (error) {
        console.error('Error loading saved states:', error);
    }
}

// Save states to localStorage
function saveStates() {
    try {
        const states = Object.fromEntries(window.interactionState);
        localStorage.setItem('interactionStates', JSON.stringify(states));
    } catch (error) {
        console.error('Error saving states:', error);
    }
}

// Handle interaction clicks
function handleInteractionClick(event) {
    event.preventDefault();
    event.stopPropagation();
    
    const button = event.currentTarget;
    const type = button.dataset.type;
    const id = button.dataset.id;
    
    if (!type || !id) {
        console.error('Missing type or id:', { type, id });
        return;
    }
    
    // Determine action
    let action = null;
    if (button.classList.contains('like-btn')) action = 'like';
    else if (button.classList.contains('bookmark-btn')) action = 'bookmark';
    else if (button.classList.contains('share-btn')) action = 'share';
    else if (button.classList.contains('comment-btn')) action = 'comment';
    
    if (!action) {
        console.error('Unknown action for button:', button);
        return;
    }
    
    // Handle comment differently (navigate to view page)
    if (action === 'comment') {
        let url;
        if (type === 'content') {
            // For content type, we need to determine if it's photo or gallery
            const button = document.querySelector(`[data-type="${type}"][data-id="${id}"].comment-btn`);
            const card = button?.closest('.feed-card');
            const originalType = card?.getAttribute('data-original-type');
            
            if (originalType === 'photo') {
                url = `/view/foto/${id}`;
            } else if (originalType === 'gallery') {
                url = `/view/gallery/${id}`;
            } else {
                url = `/view/foto/${id}`; // Default fallback
            }
        } else {
            url = type === 'foto' || type === 'photo' ? `/view/foto/${id}` : `/view/gallery/${id}`;
        }
        window.location.href = url;
        return;
    }
    
    // Process interaction
    processInteraction(action, type, id, button);
}

// Process interaction with proper loading states
function processInteraction(action, type, id, button) {
    const key = `${type}-${id}`;
    
    // Prevent multiple simultaneous requests
    if (window.interactionLoading.has(key)) {
        console.log('Interaction already in progress for:', key);
        return;
    }
    
    // Add to loading set
    window.interactionLoading.add(key);
    
    // Show loading state on button
    setButtonLoading(button, true);
    
    // Get current state
    const currentState = getCurrentState(type, id, action);
    const newState = !currentState;
    
    // Update UI optimistically
    updateButtonState(button, action, newState);
    updateAllRelatedButtons(type, id, action, newState);
    
    // Make API call
    makeApiCall(action, type, id)
        .then(response => {
            if (response.success) {
                // Update with server response
                updateButtonState(button, action, response);
                updateAllRelatedButtons(type, id, action, response);
                
                // Save state
                saveInteractionState(type, id, action, response);
                
                // Dispatch cross-page update
                dispatchCrossPageUpdate(type, id, action, response);
                
                console.log('Interaction successful:', action, 'for', type, id);
            } else {
                // Revert on error
                revertButtonState(button, action, currentState);
                updateAllRelatedButtons(type, id, action, currentState);
                showError('Failed to update interaction');
            }
        })
        .catch(error => {
            console.error('API error:', error);
            // Revert on error
            revertButtonState(button, action, currentState);
            updateAllRelatedButtons(type, id, action, currentState);
            showError('Network error. Please try again.');
        })
        .finally(() => {
            // Remove from loading set and hide loading state
            window.interactionLoading.delete(key);
            setButtonLoading(button, false);
        });
}

// Get current state from saved data or button
function getCurrentState(type, id, action) {
    const key = `${type}-${id}`;
    const savedState = window.interactionState.get(key);
    
    if (savedState) {
        if (action === 'like') return savedState.liked || false;
        if (action === 'bookmark') return savedState.bookmarked || false;
    }
    
    // Fallback to button state
    const button = document.querySelector(`[data-type="${type}"][data-id="${id}"].${action}-btn`);
    if (button) {
        return button.classList.contains(action === 'like' ? 'liked' : 'bookmarked');
    }
    
    return false;
}

// Update button state
function updateButtonState(button, action, state) {
    const icon = button.querySelector('i');
    const countSpan = button.querySelector('.count');
    
    if (action === 'like') {
        if (state.liked || state === true) {
            button.classList.add('liked');
            icon?.classList.remove('far');
            icon?.classList.add('fas');
        } else {
            button.classList.remove('liked');
            icon?.classList.remove('fas');
            icon?.classList.add('far');
        }
        if (countSpan && typeof state === 'object' && state.likes_count !== undefined) {
            countSpan.textContent = state.likes_count;
        }
    } else if (action === 'bookmark') {
        if (state.bookmarked || state === true) {
            button.classList.add('bookmarked');
            icon?.classList.remove('far');
            icon?.classList.add('fas');
        } else {
            button.classList.remove('bookmarked');
            icon?.classList.remove('fas');
            icon?.classList.add('far');
        }
        if (countSpan && typeof state === 'object' && state.bookmarks_count !== undefined) {
            countSpan.textContent = state.bookmarks_count;
        }
    } else if (action === 'share') {
        button.classList.add('shared');
        if (countSpan && typeof state === 'object' && state.shares_count !== undefined) {
            countSpan.textContent = state.shares_count;
        }
    }
}

// Update all related buttons
function updateAllRelatedButtons(type, id, action, state) {
    document.querySelectorAll(`[data-type="${type}"][data-id="${id}"]`).forEach(button => {
        if (button.classList.contains(`${action}-btn`)) {
            updateButtonState(button, action, state);
        }
    });
}

// Revert button state
function revertButtonState(button, action, originalState) {
    const state = action === 'like' ? { liked: originalState } : { bookmarked: originalState };
    updateButtonState(button, action, state);
}

// Set button loading state
function setButtonLoading(button, isLoading) {
    if (isLoading) {
        button.disabled = true;
        button.style.opacity = '0.6';
    } else {
        button.disabled = false;
        button.style.opacity = '1';
    }
}

// Make API call
function makeApiCall(action, type, id) {
    const endpoint = `${CONFIG.API_BASE}/${action}`;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    if (!csrfToken) {
        return Promise.reject(new Error('CSRF token not found'));
    }
    
    return fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            type: type,
            id: parseInt(id),
            platform: 'general'
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(errorData => {
                throw new Error(errorData.error || `HTTP ${response.status}`);
            });
        }
        return response.json();
    });
}

// Save interaction state
function saveInteractionState(type, id, action, response) {
    const key = `${type}-${id}`;
    const currentState = window.interactionState.get(key) || {};
    
    if (action === 'like') {
        currentState.liked = response.liked;
        currentState.likes_count = response.likes_count;
    } else if (action === 'bookmark') {
        currentState.bookmarked = response.bookmarked;
        currentState.bookmarks_count = response.bookmarks_count;
    } else if (action === 'share') {
        currentState.shares_count = response.shares_count;
    }
    
    window.interactionState.set(key, currentState);
    saveStates();
}

// Load initial states from server
function loadInitialStates() {
    const contentItems = new Set();
    
    // Get all unique content items
    document.querySelectorAll('.interaction-btn').forEach(button => {
        const type = button.dataset.type;
        const id = button.dataset.id;
        if (type && id && (button.classList.contains('like-btn') || button.classList.contains('bookmark-btn'))) {
            contentItems.add(`${type}-${id}`);
        }
    });
    
    if (contentItems.size === 0) {
        console.log('No content items to load states for');
        return;
    }
    
    console.log('Loading initial states for', contentItems.size, 'items');
    
    // Load states for each item
    contentItems.forEach(key => {
        const [type, id] = key.split('-');
        loadInteractionState(type, id);
    });
}

// Load interaction state for a single item
function loadInteractionState(type, id) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    if (!csrfToken) {
        console.warn('CSRF token not found, skipping state load');
        return;
    }
    
    return fetch(`${CONFIG.API_BASE}/check`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ type, id })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.error) {
            console.warn('API error for', type, id, ':', data.error);
            return;
        }
        
        // Update global state
        const key = `${type}-${id}`;
        const currentState = window.interactionState.get(key) || {};
        currentState.liked = data.liked;
        currentState.bookmarked = data.bookmarked;
        currentState.likes_count = data.likes_count;
        currentState.bookmarks_count = data.bookmarks_count;
        window.interactionState.set(key, currentState);
        saveStates();
        
        // Update all buttons
        document.querySelectorAll(`[data-type="${type}"][data-id="${id}"]`).forEach(button => {
            if (button.classList.contains('like-btn')) {
                updateButtonState(button, 'like', { 
                    liked: data.liked, 
                    likes_count: data.likes_count 
                });
            } else if (button.classList.contains('bookmark-btn')) {
                updateButtonState(button, 'bookmark', { 
                    bookmarked: data.bookmarked, 
                    bookmarks_count: data.bookmarks_count 
                });
            }
        });
    })
    .catch(error => {
        console.error(`Error loading state for ${type}-${id}:`, error);
    });
}

// Handle cross-page updates
function handleCrossPageUpdate(event) {
    const { type, id, action, response } = event.detail;
    
    // Update all buttons with the same type and id
    document.querySelectorAll(`[data-type="${type}"][data-id="${id}"]`).forEach(button => {
        if (button.classList.contains(`${action}-btn`)) {
            updateButtonState(button, action, response);
        }
    });
    
    // Save state
    saveInteractionState(type, id, action, response);
}

// Dispatch cross-page update event
function dispatchCrossPageUpdate(type, id, action, response) {
    const event = new CustomEvent('interactionUpdated', {
        detail: { type, id, action, response }
    });
    document.dispatchEvent(event);
    
    // Also dispatch to other tabs/windows
    if (typeof BroadcastChannel !== 'undefined') {
        const channel = new BroadcastChannel('interaction-updates');
        channel.postMessage({ type, id, action, response });
    }
}

// Show error message
function showError(message) {
    console.error('Interaction error:', message);
    // You can add toast notification here
}

// Export for debugging
window.debugInteractions = {
    state: () => window.interactionState,
    loading: () => window.interactionLoading,
    buttons: () => document.querySelectorAll('.interaction-btn')
};

console.log('Optimized interaction system loaded successfully');
