/**
 * Global Interaction System - Unified for All Roles and Pages
 * Handles like, bookmark, share, and comment interactions across all pages and roles
 * Ensures consistency between FYP, View Content, and all other pages
 */

// Global interaction state management
window.InteractionManager = {
    state: new Map(),
    loading: new Set(),
    initialized: false,
    
    // Initialize the interaction system
    init() {
        if (this.initialized) return;
        
        console.log('Initializing Global Interaction System...');
        
        // Load saved interactions from localStorage
        this.loadSavedInteractions();
        
        // Add event listeners
        this.addEventListeners();
        
        // Load initial states for all visible content
        this.loadInitialStates();
        
        this.initialized = true;
        console.log('Global Interaction System initialized');
    },
    
    // Load saved interactions from localStorage
    loadSavedInteractions() {
        try {
            const saved = localStorage.getItem('globalInteractionStates');
            if (saved) {
                const states = JSON.parse(saved);
                Object.entries(states).forEach(([key, value]) => {
                    this.state.set(key, value);
                });
                console.log('Loaded saved interactions:', Object.keys(states).length, 'items');
            }
        } catch (error) {
            console.error('Error loading saved interactions:', error);
        }
    },
    
    // Save interactions to localStorage
    saveInteractions() {
        try {
            const states = Object.fromEntries(this.state);
            localStorage.setItem('globalInteractionStates', JSON.stringify(states));
            console.log('Saved interactions to localStorage');
        } catch (error) {
            console.error('Error saving interactions:', error);
        }
    },
    
    // Add event listeners
    addEventListeners() {
        // Listen for interaction button clicks
        document.addEventListener('click', (event) => {
            const button = event.target.closest('.interaction-btn');
            if (button) {
                event.preventDefault();
                event.stopPropagation();
                this.handleInteractionClick(button);
            }
        });
        
        // Listen for cross-page synchronization events
        document.addEventListener('interactionUpdated', (event) => {
            const { type, id, action, response } = event.detail;
            this.updateGlobalState(type, id, action, response);
            this.updateAllButtons(type, id, action, response);
        });
        
        // Listen for page visibility changes to re-sync states
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                setTimeout(() => this.syncAllStates(), 100);
            }
        });
        
        // Listen for window focus to re-sync states
        window.addEventListener('focus', () => {
            setTimeout(() => this.syncAllStates(), 100);
        });
    },
    
    // Handle interaction button clicks
    async handleInteractionClick(button) {
        const type = button.dataset.type;
        const id = button.dataset.id;
        
        if (!type || !id) {
            console.error('Missing type or id:', { type, id });
            return;
        }
        
        // Determine action based on button class
        let action = null;
        if (button.classList.contains('like-btn')) action = 'like';
        else if (button.classList.contains('bookmark-btn')) action = 'bookmark';
        else if (button.classList.contains('share-btn')) action = 'share';
        else if (button.classList.contains('comment-btn')) action = 'comment';
        
        if (!action) {
            console.error('Unknown button action:', button);
            return;
        }
        
        // Handle comment action (redirect to content page)
        if (action === 'comment') {
            const url = type === 'foto' ? `/view/foto/${id}` : `/view/gallery/${id}`;
            window.location.href = url;
            return;
        }
        
        // Prevent multiple clicks
        const loadingKey = `${type}-${id}-${action}`;
        if (this.loading.has(loadingKey)) {
            console.log('Interaction already in progress, ignoring click');
            return;
        }
        
        this.loading.add(loadingKey);
        
        try {
            // Get current state
            const currentState = this.getCurrentState(type, id, action);
            const newState = !currentState;
            
            // Update UI immediately for better UX
            this.updateButtonState(button, action, newState);
            this.updateAllButtons(type, id, action, { [action === 'like' ? 'liked' : 'bookmarked']: newState });
            
            // Make API call
            const response = await this.makeApiCall(action, type, id);
            
            if (response.success) {
                // Update with server response for accuracy
                this.updateGlobalState(type, id, action, response);
                this.updateAllButtons(type, id, action, response);
                
                // Dispatch event for cross-page synchronization
                this.dispatchUpdateEvent(type, id, action, response);
                
                console.log('Interaction successful:', action, 'for', type, id);
            } else {
                // Revert on error
                console.error('API error:', response.error);
                this.revertButtonState(button, action, currentState);
                this.updateAllButtons(type, id, action, { [action === 'like' ? 'liked' : 'bookmarked']: currentState });
            }
        } catch (error) {
            console.error('Interaction error:', error);
            // Revert on network error
            const currentState = this.getCurrentState(type, id, action);
            this.revertButtonState(button, action, currentState);
            this.updateAllButtons(type, id, action, { [action === 'like' ? 'liked' : 'bookmarked']: currentState });
        } finally {
            this.loading.delete(loadingKey);
        }
    },
    
    // Get current state from global state
    getCurrentState(type, id, action) {
        const key = `${type}-${id}`;
        const state = this.state.get(key) || {};
        
        if (action === 'like') {
            return state.liked || false;
        } else if (action === 'bookmark') {
            return state.bookmarked || false;
        }
        
        return false;
    },
    
    // Update global state
    updateGlobalState(type, id, action, response) {
        const key = `${type}-${id}`;
        const currentState = this.state.get(key) || {};
        
        if (action === 'like') {
            currentState.liked = response.liked;
            currentState.likes_count = response.likes_count;
        } else if (action === 'bookmark') {
            currentState.bookmarked = response.bookmarked;
            currentState.bookmarks_count = response.bookmarks_count;
        } else if (action === 'share') {
            currentState.shares_count = response.shares_count;
        }
        
        this.state.set(key, currentState);
        this.saveInteractions();
    },
    
    // Update button state
    updateButtonState(button, action, newState) {
        const icon = button.querySelector('i');
        const countSpan = button.querySelector('.count');
        
        if (action === 'like') {
            if (newState) {
                button.classList.add('liked');
                icon?.classList.remove('far');
                icon?.classList.add('fas');
            } else {
                button.classList.remove('liked');
                icon?.classList.remove('fas');
                icon?.classList.add('far');
            }
        } else if (action === 'bookmark') {
            if (newState) {
                button.classList.add('bookmarked');
                icon?.classList.remove('far');
                icon?.classList.add('fas');
            } else {
                button.classList.remove('bookmarked');
                icon?.classList.remove('fas');
                icon?.classList.add('far');
            }
        } else if (action === 'share') {
            button.classList.add('shared');
        }
    },
    
    // Update all buttons with same type and id
    updateAllButtons(type, id, action, response) {
        document.querySelectorAll(`[data-type="${type}"][data-id="${id}"]`).forEach(button => {
            if (action === 'like' && button.classList.contains('like-btn')) {
                this.updateButtonState(button, action, response.liked);
                const countSpan = button.querySelector('.count');
                if (countSpan && response.likes_count !== undefined) {
                    countSpan.textContent = response.likes_count;
                }
            } else if (action === 'bookmark' && button.classList.contains('bookmark-btn')) {
                this.updateButtonState(button, action, response.bookmarked);
                const countSpan = button.querySelector('.count');
                if (countSpan && response.bookmarks_count !== undefined) {
                    countSpan.textContent = response.bookmarks_count;
                }
            } else if (action === 'share' && button.classList.contains('share-btn')) {
                this.updateButtonState(button, action, true);
                const countSpan = button.querySelector('.count');
                if (countSpan && response.shares_count !== undefined) {
                    countSpan.textContent = response.shares_count;
                }
            }
        });
    },
    
    // Revert button state
    revertButtonState(button, action, originalState) {
        this.updateButtonState(button, action, originalState);
    },
    
    // Make API call
    async makeApiCall(action, type, id) {
        const endpoint = action === 'share' ? 'share' : 
                       action === 'like' ? 'like' : 
                       action === 'bookmark' ? 'bookmark' : null;
        
        if (!endpoint) {
            throw new Error('Invalid action');
        }
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            throw new Error('CSRF token not found. Please refresh the page.');
        }
        
        const response = await fetch(`/api/interaction/${endpoint}`, {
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
        });
        
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            throw new Error(errorData.error || `HTTP ${response.status}: ${response.statusText}`);
        }
        
        return await response.json();
    },
    
    // Dispatch update event for cross-page synchronization
    dispatchUpdateEvent(type, id, action, response) {
        const event = new CustomEvent('interactionUpdated', {
            detail: { type, id, action, response }
        });
        document.dispatchEvent(event);
    },
    
    // Load initial states for all visible content
    async loadInitialStates() {
        const contentItems = new Set();
        document.querySelectorAll('.interaction-btn').forEach(button => {
            const type = button.dataset.type;
            const id = button.dataset.id;
            if (type && id && (button.classList.contains('like-btn') || button.classList.contains('bookmark-btn'))) {
                contentItems.add(`${type}-${id}`);
            }
        });
        
        if (contentItems.size === 0) {
            this.syncAllStates();
            return;
        }
        
        console.log('Loading initial states for', contentItems.size, 'content items');
        
        try {
            // Load user interactions in batch
            const items = Array.from(contentItems).map(key => {
                const [type, id] = key.split('-');
                return { type, id: parseInt(id) };
            });
            
            const response = await this.loadBatchUserInteractions(items);
            if (response.success) {
                response.interactions.forEach(interaction => {
                    const key = `${interaction.type}-${interaction.id}`;
                    const currentState = this.state.get(key) || {};
                    currentState.liked = interaction.liked;
                    currentState.bookmarked = interaction.bookmarked;
                    this.state.set(key, currentState);
                });
                this.saveInteractions();
            }
        } catch (error) {
            console.error('Error loading initial states:', error);
        }
        
        // Apply saved states
        this.syncAllStates();
    },
    
    // Load batch user interactions
    async loadBatchUserInteractions(items) {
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
        
        return await response.json();
    },
    
    // Sync all states with saved data
    syncAllStates() {
        console.log('Syncing all states...');
        
        document.querySelectorAll('.interaction-btn').forEach(button => {
            const type = button.dataset.type;
            const id = button.dataset.id;
            
            if (type && id) {
                const key = `${type}-${id}`;
                const savedState = this.state.get(key);
                
                if (savedState) {
                    if (button.classList.contains('like-btn') && savedState.liked !== undefined) {
                        this.updateButtonState(button, 'like', savedState.liked);
                        const countSpan = button.querySelector('.count');
                        if (countSpan && savedState.likes_count !== undefined) {
                            countSpan.textContent = savedState.likes_count;
                        }
                    }
                    
                    if (button.classList.contains('bookmark-btn') && savedState.bookmarked !== undefined) {
                        this.updateButtonState(button, 'bookmark', savedState.bookmarked);
                        const countSpan = button.querySelector('.count');
                        if (countSpan && savedState.bookmarks_count !== undefined) {
                            countSpan.textContent = savedState.bookmarks_count;
                        }
                    }
                }
            }
        });
    }
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing interaction system...');
    window.InteractionManager.init();
});

// Also initialize when window is fully loaded
window.addEventListener('load', function() {
    console.log('Window loaded, re-initializing interaction system...');
    setTimeout(() => {
        window.InteractionManager.init();
    }, 500);
});

// Export for debugging
window.debugInteractions = {
    state: () => window.InteractionManager.state,
    buttons: () => document.querySelectorAll('.interaction-btn'),
    testClick: (selector) => {
        const button = document.querySelector(selector);
        if (button) {
            button.click();
        } else {
            console.error('Button not found:', selector);
        }
    },
    sync: () => window.InteractionManager.syncAllStates(),
    load: () => window.InteractionManager.loadInitialStates()
};

console.log('Global Interaction System loaded successfully');