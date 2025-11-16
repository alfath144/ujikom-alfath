/**
 * Global Interaction State Manager
 * Handles cross-page, cross-role synchronization for all interactions
 */

class InteractionStateManager {
    constructor() {
        this.state = new Map();
        this.loading = new Set();
        this.broadcastChannel = null;
        this.init();
    }

    init() {
        // Load saved states
        this.loadSavedStates();
        
        // Initialize broadcast channel for cross-tab communication
        if (typeof BroadcastChannel !== 'undefined') {
            this.broadcastChannel = new BroadcastChannel('interaction-state');
            this.broadcastChannel.addEventListener('message', this.handleBroadcastMessage.bind(this));
        }
        
        // Listen for page visibility changes to sync states
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.syncAllStates();
            }
        });
        
        // Listen for focus events
        window.addEventListener('focus', () => {
            this.syncAllStates();
        });
        
        console.log('InteractionStateManager initialized');
    }

    loadSavedStates() {
        try {
            const saved = localStorage.getItem('interactionStates');
            if (saved) {
                const states = JSON.parse(saved);
                Object.entries(states).forEach(([key, value]) => {
                    this.state.set(key, value);
                });
                console.log('Loaded saved states:', Object.keys(states).length);
            }
        } catch (error) {
            console.error('Error loading saved states:', error);
        }
    }

    saveStates() {
        try {
            const states = Object.fromEntries(this.state);
            localStorage.setItem('interactionStates', JSON.stringify(states));
        } catch (error) {
            console.error('Error saving states:', error);
        }
    }

    getStateKey(type, id) {
        return `${type}-${id}`;
    }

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

    setState(type, id, updates) {
        const key = this.getStateKey(type, id);
        const currentState = this.getState(type, id);
        const newState = { ...currentState, ...updates };
        this.state.set(key, newState);
        this.saveStates();
        
        // Broadcast to other tabs
        this.broadcastState(type, id, newState);
        
        return newState;
    }

    broadcastState(type, id, state) {
        if (this.broadcastChannel) {
            this.broadcastChannel.postMessage({
                action: 'stateUpdate',
                type,
                id,
                state
            });
        }
    }

    handleBroadcastMessage(event) {
        const { action, type, id, state } = event.data;
        
        if (action === 'stateUpdate') {
            this.state.set(this.getStateKey(type, id), state);
            this.updateUI(type, id, state);
        }
    }

    updateUI(type, id, state) {
        // Update all buttons with this type and id
        document.querySelectorAll(`[data-type="${type}"][data-id="${id}"]`).forEach(button => {
            this.updateButton(button, state);
        });
    }

    updateButton(button, state) {
        const icon = button.querySelector('i');
        const countSpan = button.querySelector('.count');
        
        if (button.classList.contains('like-btn')) {
            if (state.liked) {
                button.classList.add('liked');
                icon?.classList.remove('far');
                icon?.classList.add('fas');
            } else {
                button.classList.remove('liked');
                icon?.classList.remove('fas');
                icon?.classList.add('far');
            }
            if (countSpan && state.likes_count !== undefined) {
                countSpan.textContent = state.likes_count;
            }
        }
        
        if (button.classList.contains('bookmark-btn')) {
            if (state.bookmarked) {
                button.classList.add('bookmarked');
                icon?.classList.remove('far');
                icon?.classList.add('fas');
            } else {
                button.classList.remove('bookmarked');
                icon?.classList.remove('fas');
                icon?.classList.add('far');
            }
            if (countSpan && state.bookmarks_count !== undefined) {
                countSpan.textContent = state.bookmarks_count;
            }
        }
        
        if (button.classList.contains('share-btn')) {
            if (countSpan && state.shares_count !== undefined) {
                countSpan.textContent = state.shares_count;
            }
        }
    }

    async processInteraction(action, type, id, button) {
        const key = this.getStateKey(type, id);
        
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
            const newState = !currentState[action === 'like' ? 'liked' : 'bookmarked'];
            
            // Update UI optimistically
            const optimisticState = { ...currentState };
            if (action === 'like') {
                optimisticState.liked = newState;
                optimisticState.likes_count = newState ? currentState.likes_count + 1 : Math.max(0, currentState.likes_count - 1);
            } else if (action === 'bookmark') {
                optimisticState.bookmarked = newState;
                optimisticState.bookmarks_count = newState ? currentState.bookmarks_count + 1 : Math.max(0, currentState.bookmarks_count - 1);
            }
            
            this.setState(type, id, optimisticState);
            this.updateUI(type, id, optimisticState);
            
            // Make API call
            const response = await this.makeApiCall(action, type, id);
            
            if (response.success) {
                // Update with server response
                const serverState = {
                    liked: response.liked,
                    bookmarked: response.bookmarked,
                    likes_count: response.likes_count,
                    bookmarks_count: response.bookmarks_count
                };
                
                this.setState(type, id, serverState);
                this.updateUI(type, id, serverState);
                
                console.log('Interaction successful:', action, 'for', type, id);
            } else {
                // Revert on error
                this.setState(type, id, currentState);
                this.updateUI(type, id, currentState);
                this.showError('Failed to update interaction');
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

    async makeApiCall(action, type, id) {
        const endpoint = `/api/interaction/${action}`;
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
                platform: 'general'
            })
        });
        
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            throw new Error(errorData.error || `HTTP ${response.status}`);
        }
        
        return response.json();
    }

    async loadInitialStates() {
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
        const promises = Array.from(contentItems).map(key => {
            const [type, id] = key.split('-');
            return this.loadInteractionState(type, id);
        });
        
        await Promise.allSettled(promises);
        console.log('All initial states loaded');
    }

    async loadInteractionState(type, id) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            console.warn('CSRF token not found, skipping state load');
            return;
        }
        
        try {
            const response = await fetch('/api/interaction/check', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ type, id })
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.error) {
                console.warn('API error for', type, id, ':', data.error);
                return;
            }
            
            // Update state with server data
            const serverState = {
                liked: data.liked,
                bookmarked: data.bookmarked,
                likes_count: data.likes_count,
                bookmarks_count: data.bookmarks_count
            };
            
            this.setState(type, id, serverState);
            this.updateUI(type, id, serverState);
            
        } catch (error) {
            console.error(`Error loading state for ${type}-${id}:`, error);
        }
    }

    async syncAllStates() {
        console.log('Syncing all states...');
        await this.loadInitialStates();
    }

    setButtonLoading(button, isLoading) {
        if (isLoading) {
            button.disabled = true;
            button.style.opacity = '0.6';
        } else {
            button.disabled = false;
            button.style.opacity = '1';
        }
    }

    showError(message) {
        console.error('Interaction error:', message);
        // You can add toast notification here
    }

    // Public methods for external use
    getStateForUI(type, id) {
        return this.getState(type, id);
    }

    forceReloadStates() {
        return this.syncAllStates();
    }
}

// Initialize global state manager
window.InteractionStateManager = new InteractionStateManager();

// Legacy compatibility
window.InteractionManager = window.InteractionStateManager;

console.log('Global Interaction State Manager loaded');
