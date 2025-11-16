/**
 * 3D Curved Carousel Animation
 * For Newest Photos Section
 * Simulates depth and rotation along a semi-circular path
 */

(function() {
    'use strict';
    
    // Configuration
    const CONFIG = {
        autoPlayInterval: 2300,
        transitionDuration: 700,
        visibleCards: 5, // active + 2 left + 2 right
    };
    
    // State
    let currentIndex = 0;
    let totalCards = 0;
    let autoPlayTimer = null;
    let isTransitioning = false;
    
    // DOM Elements
    let carouselTrack = null;
    let carouselWrapper = null;
    let cards = [];
    let dots = [];
    let prevBtn = null;
    let nextBtn = null;
    
    /**
     * Initialize the carousel
     */
    function init() {
        // Get DOM elements
        carouselTrack = document.getElementById('carouselTrack');
        carouselWrapper = document.querySelector('.infinite-carousel-wrapper');
        
        if (!carouselTrack) {
            console.error('Carousel track not found');
            return;
        }
        
        cards = Array.from(carouselTrack.querySelectorAll('.carousel-photo-card'));
        totalCards = cards.length;
        
        if (totalCards === 0) {
            console.error('No carousel cards found');
            return;
        }
        
        // Get navigation elements
        prevBtn = document.getElementById('prevBtn');
        nextBtn = document.getElementById('nextBtn');
        dots = Array.from(document.querySelectorAll('.carousel-dot'));
        
        // Set up event listeners
        setupEventListeners();
        
        // Initial positioning
        updateCarousel(false);
        
        // Start autoplay
        startAutoPlay();
        
        console.log(`3D Carousel initialized with ${totalCards} cards`);
    }
    
    /**
     * Set up all event listeners
     */
    function setupEventListeners() {
        // Navigation buttons
        if (prevBtn) {
            prevBtn.addEventListener('click', () => navigate('prev'));
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', () => navigate('next'));
        }
        
        // Dots
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                if (!isTransitioning) {
                    currentIndex = index;
                    updateCarousel();
                    resetAutoPlay();
                }
            });
        });
        
        // Pause on hover - apply to wrapper for larger hover area
        if (carouselWrapper) {
            carouselWrapper.addEventListener('mouseenter', pauseAutoPlay);
            carouselWrapper.addEventListener('mouseleave', startAutoPlay);
        }
        
        // Also pause on card hover
        cards.forEach(card => {
            card.addEventListener('mouseenter', pauseAutoPlay);
            card.addEventListener('mouseleave', startAutoPlay);
        });
        
        // Keyboard navigation
        document.addEventListener('keydown', handleKeyboard);
        
        // Touch/swipe support
        setupTouchEvents();
    }
    
    /**
     * Navigate to next or previous slide
     */
    function navigate(direction) {
        if (isTransitioning) return;
        
        if (direction === 'next') {
            currentIndex = (currentIndex + 1) % totalCards;
        } else if (direction === 'prev') {
            currentIndex = (currentIndex - 1 + totalCards) % totalCards;
        }
        
        updateCarousel();
        resetAutoPlay();
    }
    
    /**
     * Update carousel positions and states
     */
    function updateCarousel(animate = true) {
        if (animate) {
            isTransitioning = true;
            setTimeout(() => {
                isTransitioning = false;
            }, CONFIG.transitionDuration);
        }
        
        cards.forEach((card, index) => {
            const position = getCardPosition(index);
            card.setAttribute('data-position', position);
            
            // Update z-index for proper stacking
            updateZIndex(card, position);
        });
        
        // Update dots
        updateDots();
    }
    
    /**
     * Calculate card position relative to current index
     */
    function getCardPosition(cardIndex) {
        const diff = cardIndex - currentIndex;
        const normalizedDiff = ((diff + totalCards) % totalCards);
        
        // Map positions
        if (normalizedDiff === 0) {
            return 'active';
        } else if (normalizedDiff === 1 || normalizedDiff === totalCards - 1) {
            return normalizedDiff === 1 ? 'right-1' : 'left-1';
        } else if (normalizedDiff === 2 || normalizedDiff === totalCards - 2) {
            return normalizedDiff === 2 ? 'right-2' : 'left-2';
        } else {
            return 'hidden';
        }
    }
    
    /**
     * Update z-index based on position
     */
    function updateZIndex(card, position) {
        const zIndexMap = {
            'active': 10,
            'left-1': 5,
            'right-1': 5,
            'left-2': 2,
            'right-2': 2,
            'hidden': 0
        };
        
        card.style.zIndex = zIndexMap[position] || 0;
    }
    
    /**
     * Update indicator dots
     */
    function updateDots() {
        dots.forEach((dot, index) => {
            if (index === currentIndex) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }
    
    /**
     * Keyboard navigation handler
     */
    function handleKeyboard(e) {
        if (e.key === 'ArrowLeft') {
            navigate('prev');
        } else if (e.key === 'ArrowRight') {
            navigate('next');
        }
    }
    
    /**
     * Touch/swipe support
     */
    function setupTouchEvents() {
        let touchStartX = 0;
        let touchEndX = 0;
        const minSwipeDistance = 50;
        
        if (carouselTrack) {
            carouselTrack.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            
            carouselTrack.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
            }, { passive: true });
        }
        
        function handleSwipe() {
            const swipeDistance = touchEndX - touchStartX;
            
            if (Math.abs(swipeDistance) > minSwipeDistance) {
                if (swipeDistance > 0) {
                    navigate('prev');
                } else {
                    navigate('next');
                }
            }
        }
    }
    
    /**
     * Auto-play functionality
     */
    function startAutoPlay() {
        if (autoPlayTimer) return;
        
        autoPlayTimer = setInterval(() => {
            navigate('next');
        }, CONFIG.autoPlayInterval);
    }
    
    function pauseAutoPlay() {
        if (autoPlayTimer) {
            clearInterval(autoPlayTimer);
            autoPlayTimer = null;
        }
    }
    
    function resetAutoPlay() {
        pauseAutoPlay();
        startAutoPlay();
    }
    
    /**
     * Public API
     */
    window.CarouselController = {
        goTo: function(index) {
            if (index >= 0 && index < totalCards && !isTransitioning) {
                currentIndex = index;
                updateCarousel();
                resetAutoPlay();
            }
        },
        next: function() {
            navigate('next');
        },
        prev: function() {
            navigate('prev');
        },
        pause: pauseAutoPlay,
        play: startAutoPlay,
        getCurrentIndex: function() {
            return currentIndex;
        }
    };
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
})();
