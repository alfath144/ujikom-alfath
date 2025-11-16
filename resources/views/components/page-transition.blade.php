<style>
    /* Page Transition */
    .page-transition {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #000000 0%, #0a0a0a 100%);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.6s ease, visibility 0.6s ease;
    }
    
    .page-transition.hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    
    .transition-logo {
        position: relative;
        text-align: center;
    }
    
    .transition-logo h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: #00bcd4;
        margin: 0;
        line-height: 1.1;
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
    }
    
    .transition-logo h1 .logo-line-2 {
        display: block;
        font-size: 2rem;
        margin-top: 0.2rem;
        letter-spacing: 0.3rem;
    }
    
    .transition-loader {
        width: 80px;
        height: 80px;
        margin: 30px auto 0;
        opacity: 0;
        animation: fadeIn 0.5s ease 0.3s forwards;
        position: relative;
    }
    
    .snake-loader {
        width: 100%;
        height: 100%;
        position: relative;
        animation: rotate 2s linear infinite;
    }
    
    .snake-loader svg {
        width: 100%;
        height: 100%;
        filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
    }
    
    .snake-loader circle {
        fill: none;
        stroke: white;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-dasharray: 200;
        stroke-dashoffset: 200;
        animation: snakeDash 2s ease-in-out infinite;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeIn {
        to {
            opacity: 1;
        }
    }
    
    @keyframes rotate {
        to {
            transform: rotate(360deg);
        }
    }
    
    @keyframes snakeDash {
        0% {
            stroke-dashoffset: 200;
        }
        50% {
            stroke-dashoffset: 0;
        }
        100% {
            stroke-dashoffset: -200;
        }
    }
    
    @media (max-width: 768px) {
        .transition-logo h1 {
            font-size: 2.5rem;
        }
        
        .transition-logo h1 .logo-line-2 {
            font-size: 1.5rem;
        }
        
        .transition-loader {
            width: 60px;
            height: 60px;
        }
    }
</style>

<!-- Page Transition Overlay -->
<div class="page-transition" id="pageTransition">
    <div class="transition-logo">
        <h1>
            SMKN 4
            <span class="logo-line-2">GALLERY</span>
        </h1>
        <div class="transition-loader">
            <div class="snake-loader">
                <svg viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<script>
// IMMEDIATELY check if we're on admin/user/dashboard pages and disable transition
(function() {
    const currentPath = window.location.pathname;
    const isAdminPage = currentPath.includes('/admin') || 
                        currentPath.includes('/user') || 
                        currentPath.includes('dashboard') || 
                        currentPath.includes('fotos') || 
                        currentPath.includes('galleries') || 
                        currentPath.includes('kategoris') ||
                        currentPath.includes('agenda_admin') ||
                        currentPath.includes('agenda_user');
    
    const transition = document.getElementById('pageTransition');
    const body = document.body;
    
    // If on admin/user pages, INSTANTLY remove transition
    if (isAdminPage) {
        if (transition) {
            transition.remove(); // Completely remove from DOM
        }
        body.classList.remove('loading');
        body.style.overflow = 'auto';
        body.style.pointerEvents = 'auto';
        return; // Stop all other transition logic
    }
})();

// Page Transition on Load (only for public pages)
window.addEventListener('load', () => {
    const currentPath = window.location.pathname;
    const isAdminPage = currentPath.includes('/admin') || 
                        currentPath.includes('/user') || 
                        currentPath.includes('dashboard') || 
                        currentPath.includes('fotos') || 
                        currentPath.includes('galleries') || 
                        currentPath.includes('kategoris') ||
                        currentPath.includes('agenda_admin') ||
                        currentPath.includes('agenda_user');
    
    if (isAdminPage) {
        return; // Don't run transition on admin pages
    }
    
    const transition = document.getElementById('pageTransition');
    const body = document.body;
    
    // Hide transition after delay
    setTimeout(() => {
        if (transition) {
            transition.classList.add('hidden');
        }
        body.classList.remove('loading');
    }, 1200);
});

// Add transition on navigation (only for public pages)
document.addEventListener('DOMContentLoaded', () => {
    const currentPath = window.location.pathname;
    const isAdminPage = currentPath.includes('/admin') || 
                        currentPath.includes('/user') || 
                        currentPath.includes('dashboard') || 
                        currentPath.includes('fotos') || 
                        currentPath.includes('galleries') || 
                        currentPath.includes('kategoris') ||
                        currentPath.includes('agenda_admin') ||
                        currentPath.includes('agenda_user');
    
    if (isAdminPage) {
        return; // Don't intercept links on admin pages
    }
    
    // Intercept clicks on internal links
    const links = document.querySelectorAll('a[href^="http://127.0.0.1:8000"], a[href^="http://10.113.252.49"], a[href^="/"]');
    
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            
            // Skip if opening in new tab or is a hash link
            if (link.target === '_blank' || href.startsWith('#')) {
                return;
            }
            
            // Skip navigation to admin/user areas (let them load normally)
            if (href.includes('/admin') || href.includes('/user') || href.includes('dashboard') || href.includes('fotos') || href.includes('galleries') || href.includes('kategoris') || href.includes('agenda_admin') || href.includes('agenda_user')) {
                return;
            }
            
            // Skip if it's a form submit button
            if (link.closest('form')) {
                return;
            }
            
            e.preventDefault();
            
            // Show transition
            const transition = document.getElementById('pageTransition');
            if (transition) {
                transition.classList.remove('hidden');
            }
            
            // Navigate after animation
            setTimeout(() => {
                window.location.href = href;
            }, 400);
        });
    });
});
</script>
