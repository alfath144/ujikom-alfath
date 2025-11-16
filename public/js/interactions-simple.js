/**
 * Simplified Interaction Handler
 * Works with the Global Interaction State Manager
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('Simplified interaction handler initializing...');
    initializeInteractions();
});

function initializeInteractions() {
    // Add click listeners to all interaction buttons
    document.querySelectorAll('.interaction-btn').forEach(button => {
        button.addEventListener('click', handleInteractionClick);
    });
    
    // Load initial states
    setTimeout(() => {
        if (window.InteractionStateManager) {
            window.InteractionStateManager.loadInitialStates();
        }
    }, 500);
}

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
            // For content type, determine if it's photo or gallery
            const card = button.closest('.feed-card');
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
    
    // Process interaction using state manager
    if (window.InteractionStateManager) {
        window.InteractionStateManager.processInteraction(action, type, id, button);
    } else {
        console.error('InteractionStateManager not available');
    }
}

console.log('Simplified interaction handler loaded');
