// Porsche 2D Animation with 3D-like effects
// Lightweight alternative to Three.js for better performance

class PorscheUI {
  constructor() {
    this.page = document.body.dataset.page;
    this.layoutSide = this.page === 'login' ? 'left' : 'right';
    this.init();
  }

  init() {
    console.log('🚗 Initializing Porsche 2D UI...');
    this.createPorscheElement();
    this.createParticles();
    this.createSparks();
    this.attachInteractions();
    this.startIdleAnimation();
  }

  createPorscheElement() {
    const container = document.createElement('div');
    container.className = `porsche-container ${this.layoutSide}`;
    container.innerHTML = `
      <div class="porsche-car" id="porsche-car">
        <img src="/images/porsche-gt3rs-side.png" 
             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
             alt="Porsche 911 GT3 RS" 
             class="porsche-img">
        <svg class="porsche-svg-fallback" style="display:none;" width="400" height="150" viewBox="0 0 400 150" xmlns="http://www.w3.org/2000/svg">
          <!-- Car body -->
          <defs>
            <linearGradient id="carGradient" x1="0%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" style="stop-color:#e0e0e0;stop-opacity:1" />
              <stop offset="100%" style="stop-color:#a0a0a0;stop-opacity:1" />
            </linearGradient>
          </defs>
          <!-- Main body -->
          <path d="M 50 80 L 80 60 L 180 50 L 280 55 L 350 70 L 370 85 L 350 95 L 80 95 Z" 
                fill="url(#carGradient)" stroke="#666" stroke-width="2"/>
          <!-- Roof -->
          <path d="M 120 60 L 150 45 L 220 43 L 250 55 L 120 60" 
                fill="#c0c0c0" stroke="#666" stroke-width="1.5"/>
          <!-- Windows -->
          <path d="M 125 58 L 148 47 L 180 46 L 125 58" fill="#333" opacity="0.7"/>
          <path d="M 185 46 L 218 45 L 245 56 L 185 46" fill="#333" opacity="0.7"/>
          <!-- Wheels -->
          <circle cx="120" cy="95" r="18" fill="#222" stroke="#444" stroke-width="3"/>
          <circle cx="120" cy="95" r="10" fill="#666"/>
          <circle cx="310" cy="95" r="18" fill="#222" stroke="#444" stroke-width="3"/>
          <circle cx="310" cy="95" r="10" fill="#666"/>
          <!-- Spoiler -->
          <rect x="30" y="65" width="25" height="3" fill="#888"/>
          <rect x="30" y="50" width="30" height="4" fill="#666"/>
          <!-- Details -->
          <ellipse cx="360" cy="75" rx="8" ry="6" fill="#ff6400" opacity="0.8"/>
          <ellipse cx="360" cy="82" rx="8" ry="6" fill="#ff6400" opacity="0.8"/>
        </svg>
        <div class="headlight headlight-left"></div>
        <div class="headlight headlight-right"></div>
        <div class="exhaust-smoke"></div>
        <div class="tire-glow tire-front"></div>
        <div class="tire-glow tire-rear"></div>
      </div>
      <div class="reflection-floor"></div>
    `;
    document.body.appendChild(container);
    this.car = document.getElementById('porsche-car');
    console.log('✅ Porsche element created');
  }

  createParticles() {
    const particles = document.createElement('div');
    particles.className = 'ambient-particles';
    for (let i = 0; i < 30; i++) {
      const particle = document.createElement('div');
      particle.className = 'particle';
      particle.style.left = `${Math.random() * 100}%`;
      particle.style.animationDelay = `${Math.random() * 5}s`;
      particle.style.animationDuration = `${5 + Math.random() * 5}s`;
      particles.appendChild(particle);
    }
    document.body.appendChild(particles);
  }

  createSparks() {
    const sparksCanvas = document.createElement('canvas');
    sparksCanvas.className = 'sparks-canvas';
    sparksCanvas.width = window.innerWidth;
    sparksCanvas.height = window.innerHeight;
    document.body.appendChild(sparksCanvas);

    const ctx = sparksCanvas.getContext('2d');
    const targetSelector = this.page === 'login' ? 'a[href*="register"]' : 'a[href*="login"]';
    
    const sparks = [];
    for (let i = 0; i < 50; i++) {
      sparks.push({
        x: Math.random() * window.innerWidth,
        y: Math.random() * window.innerHeight,
        vx: 0,
        vy: 0,
        size: 1 + Math.random() * 2
      });
    }

    const animate = () => {
      ctx.clearRect(0, 0, sparksCanvas.width, sparksCanvas.height);
      const target = document.querySelector(targetSelector);
      if (target) {
        const rect = target.getBoundingClientRect();
        const tx = rect.left + rect.width / 2;
        const ty = rect.top + rect.height / 2;

        sparks.forEach(spark => {
          const dx = tx - spark.x;
          const dy = ty - spark.y;
          const dist = Math.sqrt(dx * dx + dy * dy) + 0.001;
          
          spark.vx += (dx / dist) * 0.3;
          spark.vy += (dy / dist) * 0.3;
          spark.vx *= 0.95;
          spark.vy *= 0.95;
          spark.x += spark.vx;
          spark.y += spark.vy;

          ctx.beginPath();
          ctx.arc(spark.x, spark.y, spark.size, 0, Math.PI * 2);
          ctx.fillStyle = this.page === 'login' ? 'rgba(0,200,255,0.6)' : 'rgba(255,100,0,0.6)';
          ctx.fill();
        });
      }
      requestAnimationFrame(animate);
    };
    animate();
  }

  attachInteractions() {
    // Password toggle
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    if (toggleBtn && passwordInput) {
      toggleBtn.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type');
        if (type === 'password') {
          this.headlightPeek();
        } else {
          this.headlightLookAway();
        }
      });
    }

    // Switch page link
    const switchSelector = this.page === 'login' ? 'a[href*="register"]' : 'a[href*="login"]';
    const switchLink = document.querySelector(switchSelector);
    if (switchLink) {
      switchLink.addEventListener('mouseenter', () => this.headlightBlink());
      switchLink.addEventListener('click', (e) => {
        e.preventDefault();
        this.sprintAnimation(switchLink.getAttribute('href'));
      });
    }

    // Input focus tracking
    document.querySelectorAll('input').forEach(input => {
      input.addEventListener('focus', () => this.subtleMove());
    });
  }

  startIdleAnimation() {
    setInterval(() => {
      if (!this.car.classList.contains('sprinting')) {
        this.car.style.transform = `translateY(${Math.sin(Date.now() / 1000) * 3}px)`;
      }
    }, 50);
  }

  headlightPeek() {
    const headlights = document.querySelectorAll('.headlight');
    headlights.forEach(h => {
      h.style.transform = 'translateX(10px) scale(1.2)';
      h.style.boxShadow = '0 0 30px rgba(0,200,255,0.8)';
      setTimeout(() => {
        h.style.transform = '';
        h.style.boxShadow = '';
      }, 400);
    });
  }

  headlightLookAway() {
    const headlights = document.querySelectorAll('.headlight');
    headlights.forEach(h => {
      h.style.transform = 'translateX(-10px) scale(0.8)';
      h.style.opacity = '0.3';
      setTimeout(() => {
        h.style.transform = '';
        h.style.opacity = '';
      }, 400);
    });
  }

  headlightBlink() {
    const headlights = document.querySelectorAll('.headlight');
    let count = 0;
    const blink = setInterval(() => {
      headlights.forEach(h => {
        h.style.opacity = h.style.opacity === '0' ? '1' : '0';
      });
      count++;
      if (count >= 4) {
        clearInterval(blink);
        headlights.forEach(h => h.style.opacity = '1');
      }
    }, 150);
  }

  subtleMove() {
    this.car.style.transform = 'translateX(5px) scale(1.02)';
    setTimeout(() => {
      this.car.style.transform = '';
    }, 300);
  }

  sprintAnimation(targetUrl) {
    console.log('🚀 Sprint animation starting...');
    this.car.classList.add('sprinting');
    
    // Screen shake
    document.body.classList.add('shake');
    setTimeout(() => document.body.classList.remove('shake'), 300);

    // Motion blur overlay
    const blur = document.createElement('div');
    blur.className = 'motion-blur-overlay';
    document.body.appendChild(blur);

    // Light trail
    const trail = document.createElement('div');
    trail.className = 'light-trail';
    this.car.parentElement.appendChild(trail);

    // Sprint off-screen
    const direction = this.layoutSide === 'left' ? 1 : -1;
    this.car.style.transform = `translateX(${direction * 150}vw) scale(1.2)`;
    this.car.style.filter = 'blur(3px)';

    // Fade out form
    const form = document.querySelector('.login-card, .register-card');
    if (form) form.style.opacity = '0';

    // Navigate after animation
    setTimeout(() => {
      window.location.href = targetUrl;
    }, 1200);
  }
}

// Auto-initialize
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => new PorscheUI());
} else {
  new PorscheUI();
}
