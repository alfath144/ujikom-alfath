/**
 * Universal Interaction System - Fixed Version
 * Handles interactions across all pages with consistent mapping
 */

class UniversalInteractionSystem {
    constructor() {
        this.state = new Map();
        this.loading = new Set();
        this.broadcastChannel = null;
        this.init();
    }

    init() {
        console.log('UniversalInteractionSystem initializing...');
        
        // Load saved states
        this.loadSavedStates();
        
        // Initialize broadcast channel
        if (typeof BroadcastChannel !== 'undefined') {
            this.broadcastChannel = new BroadcastChannel('universal-interactions');
            this.broadcastChannel.addEventListener('message', this.handleBroadcastMessage.bind(this));
        }
        
        // Initialize interactions
        this.initializeInteractions();
        
        // Load initial states
        setTimeout(() => {
            this.loadInitialStates();
        }, 500);
        
        // Listen for page visibility changes
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.syncAllStates();
            }
        });
        
        console.log('UniversalInteractionSystem initialized');
    }

    loadSavedStates() {
        try {
            const saved = localStorage.getItem('universalInteractionStates');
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
            localStorage.setItem('universalInteractionStates', JSON.stringify(states));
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

    initializeInteractions() {
        // Add click listeners to all interaction buttons
        document.querySelectorAll('.interaction-btn').forEach(button => {
            button.addEventListener('click', this.handleInteractionClick.bind(this));
        });
        
        // Watch for new buttons added dynamically
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (node.nodeType === 1) { // Element node
                        if (node.classList && node.classList.contains('interaction-btn')) {
                            node.addEventListener('click', this.handleInteractionClick.bind(this));
                        } else if (node.querySelector && node.querySelector('.interaction-btn')) {
                            node.querySelectorAll('.interaction-btn').forEach(btn => {
                                btn.addEventListener('click', this.handleInteractionClick.bind(this));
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

        if (action === 'comment') {
            this.handleComment(type, id);
            return;
        }

        // Process like/bookmark/share
        this.processInteraction(action, type, id, button);
    }

    // Inline comment panel
    handleComment(type, id) {
        const triggerBtn = document.querySelector(`.comment-btn[data-type="${type}"][data-id="${id}"]`);
        const card = triggerBtn ? triggerBtn.closest('.feed-card') : null;
        if (!card) return;

        let panel = card.querySelector('.inline-comments');
        if (panel) {
            panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
            if (panel.style.display !== 'none') {
                this.loadComments(panel, type, id);
            }
            return;
        }

        panel = document.createElement('div');
        panel.className = 'inline-comments';
        panel.style.cssText = 'margin-top:12px;border-top:1px solid #eee;padding-top:12px;';
        panel.innerHTML = `
            <div class="comments-list" style="max-height:260px;overflow:auto;margin-bottom:10px;"></div>
            <form class="comment-form d-flex gap-2">
                <input name="komentar" class="form-control form-control-sm" placeholder="Tulis komentar..." autocomplete="on" required />
                <button type="submit" class="btn btn-sm btn-primary">Kirim</button>
            </form>
        `;
        const info = card.querySelector('.feed-info') || card;
        info.appendChild(panel);

        const form = panel.querySelector('.comment-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const input = form.querySelector('input[name="komentar"]');
            const text = (input.value || '').trim();
            if (!text) return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            try {
                const res = await fetch('/api/comments/store', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        komentar: text,
                        post_id: parseInt(id),
                        post_type: (type === 'photo' || type === 'foto') ? 'foto' : 'gallery'
                    })
                });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                const data = await res.json();
                if (!data.success) throw new Error(data.message || 'Gagal menambah komentar');
                input.value = '';
                await this.loadComments(panel, type, id);
            } catch (err) {
                console.error('Post comment failed:', err);
                alert('Gagal mengirim komentar.');
            }
        });

        this.loadComments(panel, type, id);
    }

    async loadComments(panel, type, id) {
        try {
            const list = panel.querySelector('.comments-list');
            list.innerHTML = '<div class="text-muted small">Memuat komentar...</div>';
            const mappedType = (type === 'photo' || type === 'foto') ? 'foto' : 'gallery';
            const res = await fetch(`/api/comments/${mappedType}/${id}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Gagal memuat komentar');
            if (!Array.isArray(data.comments) || data.comments.length === 0) {
                list.innerHTML = '<div class="text-muted small">Belum ada komentar.</div>';
                return;
            }
            list.innerHTML = data.comments.map(c => `
                <div class="mb-2">
                    <div class="small"><strong>${this.escapeHtml(c.user?.name || 'User')}</strong> · <span class="text-muted">${this.escapeHtml(c.created_at || '')}</span></div>
                    <div class="small">${this.escapeHtml(c.komentar || '')}</div>
                </div>
            `).join('');
        } catch (err) {
            console.error('Load comments failed:', err);
            const list = panel.querySelector('.comments-list');
            if (list) list.innerHTML = '<div class="text-danger small">Gagal memuat komentar.</div>';
        }
    }

    escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;','\'':'&#39;'}[s]));
    }

    async makeApiCall(action, type, id) {
        const endpoint = `/api/interaction/${action}`;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            throw new Error('CSRF token not found');
        }
        
        console.log('Making API call:', { endpoint, type, id, action });
        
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
        
        console.log('API response status:', response.status);
        
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            console.error('API error response:', errorData);
            throw new Error(errorData.error || `HTTP ${response.status}: ${response.statusText}`);
        }
        
        const result = await response.json();
        console.log('API success response:', result);
        return result;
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
        
        console.log('Updating button:', { button, state });
        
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
        
        console.log('Button updated:', {
            liked: button.classList.contains('liked'),
            bookmarked: button.classList.contains('bookmarked'),
            likes_count: button.querySelector('.count')?.textContent,
            bookmarks_count: button.querySelector('.count')?.textContent
        });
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
            console.log('Loading interaction state for:', type, id);
            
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
            
            console.log('Loaded state data:', { type, id, data });
            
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
            
            console.log('Applied server state:', { type, id, serverState });
            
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
        
        // Show user-friendly error message
        if (typeof alert !== 'undefined') {
            alert('Error: ' + message);
        } else {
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
    }

    // Public methods
    getStateForUI(type, id) {
        return this.getState(type, id);
    }

    forceReloadStates() {
        return this.syncAllStates();
    }
}

// Initialize global system
window.UniversalInteractionSystem = new UniversalInteractionSystem();

// Legacy compatibility
window.InteractionStateManager = window.UniversalInteractionSystem;
window.InteractionManager = window.UniversalInteractionSystem;
window.UnifiedInteractionSystem = window.UniversalInteractionSystem;

console.log('Universal Interaction System loaded');