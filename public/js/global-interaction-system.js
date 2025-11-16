/**
 * Global Interaction System
 * Unified handler for all interactions (like, bookmark, share, comment) across the application
 * Fixed version that addresses all interaction issues across pages and roles
 */

class GlobalInteractionSystem {
    constructor() {
        this.state = new Map();
        this.loading = new Set();
        this.broadcastChannel = null;
        this.initialized = false;
        this.init();
    }

    init() {
        if (this.initialized) return;
        
        console.log('GlobalInteractionSystem initializing...');
        
        // Load saved states from localStorage
        this.loadSavedStates();
        
        // Initialize broadcast channel for cross-page communication
        if (typeof BroadcastChannel !== 'undefined') {
            this.broadcastChannel = new BroadcastChannel('global-interactions');
            this.broadcastChannel.addEventListener('message', this.handleBroadcastMessage.bind(this));
        }
        
        // Initialize interaction buttons
        this.initializeInteractions();
        
        // Load initial states from server
        setTimeout(() => {
            this.loadInitialStates();
        }, 300);
        
        // Listen for page visibility changes to sync when tab becomes active
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.syncAllStates();
            }
        });
        
        this.initialized = true;
        console.log('GlobalInteractionSystem initialized');
    }
    
    // Load saved states from localStorage
    loadSavedStates() {
        try {
            const savedStates = localStorage.getItem('interaction_states');
            if (savedStates) {
                const parsed = JSON.parse(savedStates);
                Object.keys(parsed).forEach(key => {
                    this.state.set(key, parsed[key]);
                });
                console.log('Loaded saved states:', this.state.size);
            }
        } catch (error) {
            console.error('Error loading saved states:', error);
        }
    }
    
    // Save states to localStorage
    saveStates() {
        try {
            const stateObj = {};
            this.state.forEach((value, key) => {
                stateObj[key] = value;
            });
            localStorage.setItem('interaction_states', JSON.stringify(stateObj));
        } catch (error) {
            console.error('Error saving states:', error);
        }
    }
    
    // Get state key for a content item
    getStateKey(type, id) {
        return `${type}-${id}`;
    }
    
    // Get state for a content item
    getState(type, id) {
        const key = this.getStateKey(type, id);
        return this.state.get(key) || {
            liked: false,
            bookmarked: false,
            likes_count: 0,
            bookmarks_count: 0,
            shares_count: 0
        };
    }
    
    // Set state for a content item
    setState(type, id, updates) {
        const key = this.getStateKey(type, id);
        const currentState = this.getState(type, id);
        const newState = { ...currentState, ...updates };
        this.state.set(key, newState);
        this.saveStates();
        
        // Broadcast to other tabs/pages
        this.broadcastState(type, id, newState);
        
        return newState;
    }
    
    // Broadcast state to other tabs/pages
    broadcastState(type, id, state) {
        if (this.broadcastChannel) {
            this.broadcastChannel.postMessage({
                action: 'state_update',
                type: type,
                id: id,
                state: state
            });
        }
    }
    
    // Handle broadcast messages from other tabs/pages
    handleBroadcastMessage(event) {
        const { action, type, id, state } = event.data;
        
        if (action === 'state_update' && type && id && state) {
            console.log('Received broadcast state update:', { type, id, state });
            
            // Update local state
            const key = this.getStateKey(type, id);
            this.state.set(key, state);
            
            // Update UI
            this.updateUI(type, id, state);
        }
    }
    
    // Initialize interaction buttons
    initializeInteractions() {
        // Add click listeners to all interaction buttons
        document.querySelectorAll('.interaction-btn').forEach(button => {
            this.attachButtonListener(button);
        });
        
        // Watch for new buttons added dynamically
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (node.nodeType === 1) { // Element node
                        if (node.classList && node.classList.contains('interaction-btn')) {
                            this.attachButtonListener(node);
                        } else if (node.querySelector && node.querySelector('.interaction-btn')) {
                            node.querySelectorAll('.interaction-btn').forEach(btn => {
                                this.attachButtonListener(btn);
                            });
                        }
                    }
                });
            });
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
    
    // Attach click listener to a button
    attachButtonListener(button) {
        // Remove existing listeners to prevent duplicates
        button.removeEventListener('click', this.handleInteractionClick);
        
        // Add new listener
        button.addEventListener('click', this.handleInteractionClick.bind(this));
        
        // Initialize button state
        const type = button.dataset.type;
        const id = button.dataset.id;
        
        if (type && id) {
            // Merge initial state from data-* attributes to avoid flicker
            const current = this.getState(type, id);
            const dsLiked = button.dataset.liked;
            const dsBookmarked = button.dataset.bookmarked;
            const init = { ...current };
            if (typeof dsLiked !== 'undefined') {
                init.liked = dsLiked === '1' || dsLiked === 'true';
            }
            if (typeof dsBookmarked !== 'undefined') {
                init.bookmarked = dsBookmarked === '1' || dsBookmarked === 'true';
            }
            this.setState(type, id, init);
            this.updateButtonState(button, init);
        }
    }

    // Handle interaction button click
    handleInteractionClick(event) {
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

        // Handle comment differently
        if (action === 'comment') {
            this.handleComment(type, id);
            return;
        }

        // Process interaction
        this.processInteraction(action, type, id, button);
    }
    
    // Handle comment button click
    handleComment(type, id) {
        // Resolve original type if coming from unified 'content'
        let resolvedType = type;
        if (type === 'content') {
            const card = document.querySelector(`[data-type="${type}"][data-id="${id}"]`)?.closest('.feed-card');
            const originalType = card?.getAttribute('data-original-type');
            if (originalType === 'photo' || originalType === 'gallery') {
                resolvedType = originalType;
            } else {
                resolvedType = 'photo';
            }
        }

        // If we are on any FYP page, do NOT navigate. Emit event so the page can open its drawer.
        if (window.location.pathname.includes('/fyp')) {
            const ev = new CustomEvent('fyp-comments-open', {
                detail: { type: resolvedType, id: id },
                cancelable: false
            });
            window.dispatchEvent(ev);
            return;
        }

        // Default behavior (non-FYP): navigate to detail view page
        const url = (resolvedType === 'foto' || resolvedType === 'photo')
            ? `/view/foto/${id}`
            : `/view/gallery/${id}`;
        window.location.href = url;
    }
    
    // Process interaction (like, bookmark, share)
    async processInteraction(action, type, id, button) {
        const key = `${this.getStateKey(type, id)}-${action}`;
        
        // Prevent multiple simultaneous requests
        if (this.loading.has(key)) {
            console.log('Interaction already in progress for:', key);
            return;
        }
        
        this.loading.add(key);
        this.setButtonLoading(button, true);
        
        try {
            // Get current state
            const currentState = this.getState(type, id);
            
            // For like and bookmark, toggle the state
            // For share, always increment
            let optimisticState = { ...currentState };
            
            if (action === 'like') {
                const newLiked = !currentState.liked;
                optimisticState.liked = newLiked;
                optimisticState.likes_count = newLiked 
                    ? currentState.likes_count + 1 
                    : Math.max(0, currentState.likes_count - 1);
            } else if (action === 'bookmark') {
                const newBookmarked = !currentState.bookmarked;
                optimisticState.bookmarked = newBookmarked;
                optimisticState.bookmarks_count = newBookmarked 
                    ? currentState.bookmarks_count + 1 
                    : Math.max(0, currentState.bookmarks_count - 1);
            } else if (action === 'share') {
                optimisticState.shares_count = currentState.shares_count + 1;
            }
            
            // Update UI optimistically (persist full state)
            const optimisticMerged = this.setState(type, id, optimisticState);
            this.updateUI(type, id, optimisticMerged);
            
            // Make API call
            const response = await this.makeApiCall(action, type, id);
            
            if (response.success) {
                // Update with server response (only fields provided by API, keep others)
                const serverState = {};
                
                if (action === 'like') {
                    serverState.liked = response.liked;
                    serverState.likes_count = response.likes_count;
                } else if (action === 'bookmark') {
                    serverState.bookmarked = response.bookmarked;
                    serverState.bookmarks_count = response.bookmarks_count;
                } else if (action === 'share') {
                    serverState.shares_count = response.shares_count;
                }
                
                const merged = this.setState(type, id, serverState);
                this.updateUI(type, id, merged);
                
                console.log('Interaction successful:', action, 'for', type, id);
            } else {
                // Revert on error
                console.error('API returned error:', response.error);
                this.setState(type, id, currentState);
                this.updateUI(type, id, currentState);
                this.showError('Failed to update interaction: ' + (response.error || 'Unknown error'));
            }
        } catch (error) {
            console.error('API error:', error);
            // Revert on error
            const currentState = this.getState(type, id);
            this.setState(type, id, currentState);
            this.updateUI(type, id, currentState);
            this.showError('Network error. Please try again.');
        } finally {
            this.loading.delete(key);
            this.setButtonLoading(button, false);
        }
    }
    
    // Make API call for interaction
    async makeApiCall(action, type, id) {
        let endpoint;
        
        switch (action) {
            case 'like':
                endpoint = '/api/interaction/like';
                break;
            case 'bookmark':
                endpoint = '/api/interaction/bookmark';
                break;
            case 'share':
                endpoint = '/api/interaction/share';
                break;
            default:
                throw new Error(`Unknown action: ${action}`);
        }
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            throw new Error('CSRF token not found');
        }
        
        const response = await fetch(endpoint, {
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
                platform: action === 'share' ? 'general' : undefined
            })
        });
        
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            throw new Error(errorData.error || `HTTP ${response.status}: ${response.statusText}`);
        }
        
        return await response.json();
    }
    
    // Update UI for a content item
    updateUI(type, id, state) {
        // Update all buttons with this type and id
        document.querySelectorAll(`[data-type="${type}"][data-id="${id}"]`).forEach(button => {
            this.updateButtonState(button, state);
        });
    }
    
    // Update button state
    updateButtonState(button, state) {
        if (button.classList.contains('like-btn')) {
            this.updateLikeButton(button, state);
        } else if (button.classList.contains('bookmark-btn')) {
            this.updateBookmarkButton(button, state);
        } else if (button.classList.contains('share-btn')) {
            this.updateShareButton(button, state);
        }
    }
    
    // Update like button
    updateLikeButton(button, state) {
        const icon = button.querySelector('i:not(.loading)');
        const countSpan = button.querySelector('.count');
        
        if (state.liked) {
            button.classList.add('liked');
            if (icon) {
                icon.classList.remove('far');
                icon.classList.add('fas');
            }
        } else {
            button.classList.remove('liked');
            if (icon) {
                icon.classList.remove('fas');
                icon.classList.add('far');
            }
        }
        
        if (countSpan && state.likes_count !== undefined) {
            countSpan.textContent = state.likes_count;
        }
    }
    
    // Update bookmark button
    updateBookmarkButton(button, state) {
        const icon = button.querySelector('i:not(.loading)');
        const countSpan = button.querySelector('.count');
        
        if (state.bookmarked) {
            button.classList.add('bookmarked');
            if (icon) {
                icon.classList.remove('far');
                icon.classList.add('fas');
            }
        } else {
            button.classList.remove('bookmarked');
            if (icon) {
                icon.classList.remove('fas');
                icon.classList.add('far');
            }
        }
        
        // Only show bookmark count for content owners and admins
        if (countSpan && state.bookmarks_count !== undefined) {
            // Check if we should hide bookmark count based on user role
            const shouldHideCount = this.shouldHideBookmarkCount(button);
            
            if (shouldHideCount) {
                countSpan.style.display = 'none';
            } else {
                countSpan.style.display = '';
                countSpan.textContent = state.bookmarks_count;
            }
        }
    }
    
    // Check if bookmark count should be hidden
    shouldHideBookmarkCount(button) {
        // In FYP, always hide bookmark count
        if (window.location.pathname.includes('/fyp')) {
            return true;
        }
        
        // In View Content, hide for non-owners
        if (window.location.pathname.includes('/view/')) {
            // Check if user is owner or admin
            const isOwner = button.hasAttribute('data-is-owner') && button.getAttribute('data-is-owner') === '1';
            const isAdmin = button.hasAttribute('data-is-admin') && button.getAttribute('data-is-admin') === '1';
            
            return !(isOwner || isAdmin);
        }
        
        return false;
    }
    
    // Update share button
    updateShareButton(button, state) {
        const countSpan = button.querySelector('.count');
        
        if (countSpan && state.shares_count !== undefined) {
            countSpan.textContent = state.shares_count;
        }
    }
    
    // Set button loading state
    setButtonLoading(button, isLoading) {
        const loadingSpinner = button.querySelector('.loading');
        const icon = button.querySelector('i:not(.loading)');
        
        if (loadingSpinner) {
            loadingSpinner.style.display = isLoading ? 'inline-block' : 'none';
        }
        
        if (icon) {
            icon.style.display = isLoading ? 'none' : 'inline-block';
        }
        
        button.disabled = isLoading;
    }
    
    // Load initial states for visible content
    loadInitialStates() {
        const visibleButtons = document.querySelectorAll('.interaction-btn');
        const items = new Map();
        
        visibleButtons.forEach(button => {
            const type = button.dataset.type;
            const id = button.dataset.id;
            
            if (type && id) {
                const key = `${type}-${id}`;
                if (!items.has(key)) {
                    items.set(key, { type, id });
                }
            }
        });
        
        if (items.size > 0) {
            this.batchCheckInteractions(Array.from(items.values()));
        }
    }
    
    // Batch check interactions for multiple items
    async batchCheckInteractions(items) {
        if (items.length === 0) return;
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            
            if (!csrfToken) {
                throw new Error('CSRF token not found');
            }
            
            const response = await fetch('/api/interaction/check-batch', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ items })
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const result = await response.json();
            
            if (result.success && result.interactions) {
                result.interactions.forEach(interaction => {
                    const { type, id, liked, bookmarked, likes_count, bookmarks_count, shares_count } = interaction;
                    
                    const state = {
                        liked: liked || false,
                        bookmarked: bookmarked || false
                    };
                    
                    if (likes_count !== undefined) state.likes_count = likes_count;
                    if (bookmarks_count !== undefined) state.bookmarks_count = bookmarks_count;
                    if (shares_count !== undefined) state.shares_count = shares_count;
                    
                    this.setState(type, id, state);
                    this.updateUI(type, id, state);
                });
            }
        } catch (error) {
            console.error('Error checking batch interactions:', error);
        }
    }
    
    // Sync all states with server
    async syncAllStates() {
        const visibleButtons = document.querySelectorAll('.interaction-btn');
        const items = new Map();
        
        visibleButtons.forEach(button => {
            const type = button.dataset.type;
            const id = button.dataset.id;
            
            if (type && id) {
                const key = `${type}-${id}`;
                if (!items.has(key)) {
                    items.set(key, { type, id });
                }
            }
        });
        
        if (items.size > 0) {
            this.batchCheckInteractions(Array.from(items.values()));
        }
    }
    
    // Show error message
    showError(message) {
        console.error('Interaction error:', message);
        
        // Create a temporary error message element
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger position-fixed';
        errorDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 300px;';
        errorDiv.textContent = message;
        
        document.body.appendChild(errorDiv);
        
        // Remove after 5 seconds
        setTimeout(() => {
            if (errorDiv.parentNode) {
                errorDiv.parentNode.removeChild(errorDiv);
            }
        }, 5000);
    }
    
    // Public methods for external access
    getStateForUI(type, id) {
        return this.getState(type, id);
    }
    
    forceReloadStates() {
        return this.syncAllStates();
    }
}

// Initialize global system
window.GlobalInteractionSystem = new GlobalInteractionSystem();

// Legacy compatibility
window.InteractionStateManager = window.GlobalInteractionSystem;
window.InteractionManager = window.GlobalInteractionSystem;
window.UniversalInteractionSystem = window.GlobalInteractionSystem;
window.UnifiedInteractionSystem = window.GlobalInteractionSystem;

console.log('Global Interaction System loaded');