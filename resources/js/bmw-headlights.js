// BMW M Series Headlights - Interactive 3D Animation
// Lightweight, cinematic, focused on iconic BMW headlights

class BMWHeadlights {
  constructor() {
    this.page = document.body.dataset.page;
    // Support both old separate pages and new unified auth page
    this.layoutSide = (this.page === 'login' || this.page === 'auth') ? 'left' : 'right';
    this.mouseX = 0;
    this.mouseY = 0;
    this.init();
  }

  init() {
    console.log('💡 BMW M Headlights initializing...');
    this.createHeadlightsElement();
    this.createParticles();
    this.createSparks();
    this.attachInteractions();
    this.startIdleAnimation();
    this.trackMouse();
  }

  createHeadlightsElement() {
    const container = document.createElement('div');
    container.className = `bmw-headlights-container ${this.layoutSide}`;
    
    // BMW M4 Photo with glowing overlays
    container.innerHTML = `
      <div class="bmw-headlights" id="bmw-headlights">
        <!-- BMW M4 Photo -->
        <img src="/images/bmw-m4-front.png" 
             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
             alt="BMW M4 Headlights" 
             class="bmw-photo">
        
        <!-- Fallback: CSS Headlights -->
        <div class="bmw-fallback" style="display:none;">
          <div class="headlight-group left-headlight">
            <div class="angel-eye"></div>
            <div class="main-beam"></div>
            <div class="led-strip"></div>
          </div>
          <div class="headlight-group right-headlight">
            <div class="angel-eye"></div>
            <div class="main-beam"></div>
            <div class="led-strip"></div>
          </div>
          <div class="kidney-grille">
            <div class="grille-left"></div>
            <div class="grille-right"></div>
          </div>
        </div>
        
        <!-- Glowing overlays on photo -->
        <div class="glow-overlay left-glow"></div>
        <div class="glow-overlay right-glow"></div>
        
        <!-- Light cones -->
        <div class="light-cone left-cone"></div>
        <div class="light-cone right-cone"></div>
      </div>
      
      <div class="reflection-floor"></div>
      <canvas class="light-rays-canvas" id="light-rays"></canvas>
    `;
    
    document.body.appendChild(container);
    this.headlights = document.getElementById('bmw-headlights');
    this.initLightRays();
    console.log('✅ BMW M4 Photo Headlights created');
  }

  initLightRays() {
    const canvas = document.getElementById('light-rays');
    if (!canvas) return;
    
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    const ctx = canvas.getContext('2d');
    
    const rays = [];
    for (let i = 0; i < 20; i++) {
      rays.push({
        x: this.layoutSide === 'left' ? 100 : window.innerWidth - 100,
        y: window.innerHeight / 2 + (Math.random() - 0.5) * 100,
        length: 200 + Math.random() * 300,
        angle: (Math.random() - 0.5) * 0.3,
        opacity: 0.1 + Math.random() * 0.2,
        speed: 0.5 + Math.random() * 1
      });
    }
    
    const animate = () => {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      
      rays.forEach(ray => {
        ray.length += ray.speed;
        if (ray.length > 500) ray.length = 100;
        
        const endX = ray.x + Math.cos(ray.angle) * ray.length;
        const endY = ray.y + Math.sin(ray.angle) * ray.length;
        
        const gradient = ctx.createLinearGradient(ray.x, ray.y, endX, endY);
        gradient.addColorStop(0, `rgba(100, 180, 255, ${ray.opacity})`);
        gradient.addColorStop(1, 'rgba(100, 180, 255, 0)');
        
        ctx.strokeStyle = gradient;
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(ray.x, ray.y);
        ctx.lineTo(endX, endY);
        ctx.stroke();
      });
      
      requestAnimationFrame(animate);
    };
    animate();
  }

  createParticles() {
    const particles = document.createElement('div');
    particles.className = 'ambient-particles';
    for (let i = 0; i < 40; i++) {
      const particle = document.createElement('div');
      particle.className = 'particle';
      particle.style.left = `${Math.random() * 100}%`;
      particle.style.animationDelay = `${Math.random() * 5}s`;
      particle.style.animationDuration = `${4 + Math.random() * 4}s`;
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
    for (let i = 0; i < 60; i++) {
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
          
          spark.vx += (dx / dist) * 0.4;
          spark.vy += (dy / dist) * 0.4;
          spark.vx *= 0.94;
          spark.vy *= 0.94;
          spark.x += spark.vx;
          spark.y += spark.vy;

          ctx.beginPath();
          ctx.arc(spark.x, spark.y, spark.size, 0, Math.PI * 2);
          ctx.fillStyle = 'rgba(100,180,255,0.7)';
          ctx.fill();
        });
      }
      requestAnimationFrame(animate);
    };
    animate();
  }

  trackMouse() {
    let targetX = 0, targetY = 0;
    let currentX = 0, currentY = 0;
    let leftEyeX = 0, leftEyeY = 0;
    let rightEyeX = 0, rightEyeY = 0;
    let isTracking = true;
    let lastMoveTime = Date.now();
    let velocity = 0;
    
    document.addEventListener('mousemove', (e) => {
      const now = Date.now();
      const deltaTime = now - lastMoveTime;
      
      this.mouseX = (e.clientX / window.innerWidth - 0.5) * 2;
      this.mouseY = (e.clientY / window.innerHeight - 0.5) * 2;
      
      // Calculate velocity for reactive lag
      const newTargetX = this.mouseX * 8;
      const newTargetY = this.mouseY * 4;
      velocity = Math.sqrt(
        Math.pow(newTargetX - targetX, 2) + 
        Math.pow(newTargetY - targetY, 2)
      ) / (deltaTime || 1);
      
      targetX = newTargetX;
      targetY = newTargetY;
      isTracking = true;
      lastMoveTime = now;
    });
    
    // Cursor leaves window - blink and return to neutral
    document.addEventListener('mouseleave', () => {
      isTracking = false;
      this.blinkOnce();
      targetX = 0;
      targetY = 0;
    });
    
    // Enhanced smooth lerp tracking with individual eye movement
    const animate = () => {
      if (isTracking || Math.abs(currentX - targetX) > 0.1 || Math.abs(currentY - targetY) > 0.1) {
        // Adaptive lerp based on velocity - faster cursor = more lag
        const lerpFactor = velocity > 5 ? 0.04 : 0.08;
        currentX += (targetX - currentX) * lerpFactor;
        currentY += (targetY - currentY) * lerpFactor;
        
        // Apply rotation with enhanced body tilt
        const rotateX = currentY * 0.8;
        const rotateY = currentX * 0.9;
        const tiltZ = currentX * 0.4; // Enhanced yaw
        const scaleEffect = 1 + Math.abs(currentX) * 0.01; // Subtle scale
        
        this.headlights.style.transform = `
          rotateX(${rotateX}deg) 
          rotateY(${rotateY}deg) 
          rotateZ(${tiltZ}deg)
          scale(${scaleEffect})
        `;
        
        // Individual headlight "eye" movement with parallax
        const leftGlow = document.querySelector('.left-glow');
        const rightGlow = document.querySelector('.right-glow');
        
        if (leftGlow && rightGlow) {
          // Left eye tracks with slight inward angle
          leftEyeX += (currentX * 0.6 - 1 - leftEyeX) * 0.1;
          leftEyeY += (currentY * 0.6 - leftEyeY) * 0.1;
          
          // Right eye tracks with slight inward angle
          rightEyeX += (currentX * 0.6 + 1 - rightEyeX) * 0.1;
          rightEyeY += (currentY * 0.6 - rightEyeY) * 0.1;
          
          leftGlow.style.transform = `translate(${leftEyeX}px, ${leftEyeY}px) scale(${1 + velocity * 0.02})`;
          rightGlow.style.transform = `translate(${rightEyeX}px, ${rightEyeY}px) scale(${1 + velocity * 0.02})`;
          
          // Brightness reacts to velocity
          const brightness = Math.min(1.5, 1 + velocity * 0.05);
          leftGlow.style.filter = `blur(8px) brightness(${brightness})`;
          rightGlow.style.filter = `blur(8px) brightness(${brightness})`;
        }
        
        // Update light cones to follow eyes
        const leftCone = document.querySelector('.left-cone');
        const rightCone = document.querySelector('.right-cone');
        if (leftCone && rightCone) {
          leftCone.style.transform = `translateY(-25%) rotate(${-8 + currentX * 0.3}deg)`;
          rightCone.style.transform = `translateY(-25%) rotate(${8 + currentX * 0.3}deg)`;
        }
      }
      requestAnimationFrame(animate);
    };
    animate();
  }
  
  blinkOnce() {
    const glows = document.querySelectorAll('.glow-overlay');
    glows.forEach(glow => {
      glow.style.opacity = '0';
    });
    setTimeout(() => {
      glows.forEach(glow => glow.style.opacity = '');
    }, 150);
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
      switchLink.addEventListener('mouseenter', () => this.headlightPulse());
      switchLink.addEventListener('click', (e) => {
        e.preventDefault();
        this.sweepAnimation(switchLink.getAttribute('href'));
      });
    }

    // Enhanced input interactions
    document.querySelectorAll('input').forEach(input => {
      // Focus - engage attention
      input.addEventListener('focus', () => {
        this.engageAttention();
        this.blinkOnce();
      });
      
      // Blur - validate
      input.addEventListener('blur', () => {
        this.validateInput(input);
      });
      
      // Field switching
      input.addEventListener('focus', (e) => {
        if (document.activeElement !== e.target) {
          this.blinkOnce();
        }
      });
    });
    
    // Form submission
    const form = document.querySelector('form');
    if (form) {
      // On unified auth page, DO NOT hijack form submission so backend can handle login/register
      if (this.page !== 'auth') {
        form.addEventListener('submit', (e) => {
          e.preventDefault();
          this.handleFormSubmit(form);
        });
      }
    }
    
    // Button hover tracking
    const buttons = document.querySelectorAll('button, a.btn-outline-custom, .btn-login');
    buttons.forEach(button => {
      button.addEventListener('mouseenter', (e) => {
        this.trackButton(e.target);
      });
      button.addEventListener('mousemove', (e) => {
        this.trackButton(e.target);
      });
      button.addEventListener('mouseleave', () => {
        this.stopTrackingButton();
      });
    });
  }
  
  trackButton(button) {
    const rect = button.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;
    
    // Calculate angle to button
    const viewportCenterX = window.innerWidth / 2;
    const viewportCenterY = window.innerHeight / 2;
    
    const deltaX = centerX - viewportCenterX;
    const deltaY = centerY - viewportCenterY;
    
    // Subtle tilt towards button
    const tiltX = (deltaY / window.innerHeight) * 8;
    const tiltY = (deltaX / window.innerWidth) * 10;
    
    this.headlights.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
    this.headlights.style.transform = `rotateX(${tiltX}deg) rotateY(${tiltY}deg)`;
    
    // Eyes look at button
    const leftGlow = document.querySelector('.left-glow');
    const rightGlow = document.querySelector('.right-glow');
    if (leftGlow && rightGlow) {
      leftGlow.style.transform = `translate(${deltaX * 0.03}px, ${deltaY * 0.03}px)`;
      rightGlow.style.transform = `translate(${deltaX * 0.03}px, ${deltaY * 0.03}px)`;
    }
  }
  
  stopTrackingButton() {
    this.headlights.style.transform = '';
    const leftGlow = document.querySelector('.left-glow');
    const rightGlow = document.querySelector('.right-glow');
    if (leftGlow && rightGlow) {
      leftGlow.style.transform = '';
      rightGlow.style.transform = '';
    }
  }
  
  engageAttention() {
    // Enhanced: Brighten + forward tilt + heartbeat pulse
    console.log('👀 Engaging attention');
    const glows = document.querySelectorAll('.glow-overlay');
    const cones = document.querySelectorAll('.light-cone');
    
    // Brighter glow with pulsing
    glows.forEach(glow => {
      glow.style.filter = 'blur(10px) brightness(1.5)';
      glow.style.boxShadow = '0 0 40px rgba(100,180,255,0.8)';
    });
    
    // Light cones intensify
    cones.forEach(cone => {
      cone.style.opacity = '1';
      cone.style.filter = 'blur(12px) brightness(1.3)';
    });
    
    // Forward lean
    this.headlights.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
    this.headlights.style.transform += ' translateZ(8px) rotateX(-2deg)';
    
    // Floor ripple
    const floor = document.querySelector('.reflection-floor');
    if (floor) floor.classList.add('ripple');
    
    // Return to normal
    setTimeout(() => {
      glows.forEach(glow => {
        glow.style.filter = '';
        glow.style.boxShadow = '';
      });
      cones.forEach(cone => {
        cone.style.opacity = '';
        cone.style.filter = '';
      });
      this.headlights.style.transform = this.headlights.style.transform
        .replace(' translateZ(8px)', '')
        .replace(' rotateX(-2deg)', '');
      if (floor) floor.classList.remove('ripple');
    }, 400);
  }
  
  validateInput(input) {
    const value = input.value.trim();
    const type = input.type;
    
    if (!value) {
      this.blinkOnce();
      return;
    }
    
    // Email/Username validation
    if (type === 'email' || input.name === 'email' || input.name === 'username') {
      const isValid = type === 'email' ? this.isValidEmail(value) : value.length >= 3;
      if (isValid) {
        this.nodApproval();
      } else {
        this.showConfusion();
      }
    }
    
    // Password validation
    if (type === 'password') {
      if (value.length >= 6) {
        this.subtlePulse();
      } else {
        this.disappointedShake();
      }
    }
  }
  
  isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }
  
  nodApproval() {
    // Enhanced: Downward nod + double blink + green shimmer + smile effect
    console.log('👍 Nod approval');
    const glows = document.querySelectorAll('.glow-overlay');
    const cones = document.querySelectorAll('.light-cone');
    
    // Smooth downward nod
    this.headlights.style.transition = 'all 0.25s cubic-bezier(0.4, 0, 0.2, 1)';
    this.headlights.style.transform += ' rotateX(10deg) translateY(3px)';
    
    // Green approval glow
    glows.forEach(glow => {
      glow.style.background = 'radial-gradient(circle, rgba(100,255,180,0.8) 0%, rgba(100,255,180,0.4) 40%, transparent 70%)';
      glow.style.filter = 'blur(12px) brightness(1.6)';
    });
    
    // Light cones smile (widen and brighten)
    cones.forEach(cone => {
      cone.style.transform += ' scaleX(1.2)';
      cone.style.filter = 'blur(12px) brightness(1.4)';
    });
    
    setTimeout(() => {
      this.headlights.style.transform = this.headlights.style.transform
        .replace(' rotateX(10deg)', '')
        .replace(' translateY(3px)', '');
    }, 250);
    
    // Double blink (happy)
    setTimeout(() => this.blinkOnce(), 150);
    setTimeout(() => this.blinkOnce(), 350);
    
    // Shimmer wave across headlights
    setTimeout(() => {
      glows.forEach((glow, index) => {
        setTimeout(() => {
          glow.style.animation = 'shimmer 0.5s ease-out';
        }, index * 100);
      });
    }, 200);
    
    // Cleanup
    setTimeout(() => {
      glows.forEach(glow => {
        glow.style.background = '';
        glow.style.filter = '';
        glow.style.animation = '';
      });
      cones.forEach(cone => {
        cone.style.transform = cone.style.transform.replace(' scaleX(1.2)', '');
        cone.style.filter = '';
      });
    }, 800);
  }
  
  showConfusion() {
    // Enhanced: Flicker + squint + left-right shake + orange warning glow + question tilt
    console.log('❓ Show confusion');
    const glows = document.querySelectorAll('.glow-overlay');
    const cones = document.querySelectorAll('.light-cone');
    
    // Rapid flicker (confused blinking)
    let flickerCount = 0;
    const flickerInterval = setInterval(() => {
      glows.forEach(glow => {
        glow.style.opacity = flickerCount % 2 === 0 ? '0.2' : '0.9';
        glow.style.filter = `blur(${flickerCount % 2 === 0 ? 15 : 8}px)`;
      });
      flickerCount++;
      if (flickerCount >= 8) {
        clearInterval(flickerInterval);
        glows.forEach(glow => {
          glow.style.opacity = '';
          glow.style.filter = '';
        });
      }
    }, 70);
    
    // Confused head tilt left-right shake
    setTimeout(() => {
      let shakeCount = 0;
      const shakeInterval = setInterval(() => {
        const angle = shakeCount % 2 === 0 ? 3 : -3;
        const tilt = shakeCount % 2 === 0 ? 2 : -2;
        this.headlights.style.transition = 'all 0.1s ease-out';
        this.headlights.style.transform += ` rotateY(${angle}deg) rotateZ(${tilt}deg)`;
        
        setTimeout(() => {
          this.headlights.style.transform = this.headlights.style.transform
            .replace(` rotateY(${angle}deg)`, '')
            .replace(` rotateZ(${tilt}deg)`, '');
        }, 100);
        shakeCount++;
        if (shakeCount >= 4) clearInterval(shakeInterval);
      }, 150);
    }, 400);
    
    // Squint eyes (narrow the glow)
    setTimeout(() => {
      glows.forEach(glow => {
        glow.style.transform += ' scaleY(0.5)';
      });
      setTimeout(() => {
        glows.forEach(glow => {
          glow.style.transform = glow.style.transform.replace(' scaleY(0.5)', '');
        });
      }, 600);
    }, 200);
    
    // Orange warning glow (concern)
    setTimeout(() => {
      glows.forEach(glow => {
        glow.style.background = 'radial-gradient(circle, rgba(255,140,0,0.8) 0%, rgba(255,140,0,0.4) 40%, transparent 70%)';
        glow.style.boxShadow = '0 0 30px rgba(255,140,0,0.6)';
      });
      cones.forEach(cone => {
        cone.style.opacity = '0.7';
      });
      
      setTimeout(() => {
        glows.forEach(glow => {
          glow.style.background = '';
          glow.style.boxShadow = '';
        });
        cones.forEach(cone => {
          cone.style.opacity = '';
        });
      }, 1000);
    }, 600);
  }
  
  disappointedShake() {
    // Enhanced: Sad droop + slow shake + dim + sigh effect
    console.log('😔 Disappointed shake');
    const glows = document.querySelectorAll('.glow-overlay');
    const cones = document.querySelectorAll('.light-cone');
    
    // Droop down (sad)
    this.headlights.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.6, 1)';
    this.headlights.style.transform += ' rotateX(5deg) translateY(5px) scale(0.98)';
    
    // Slow disappointed shake
    setTimeout(() => {
      let shakeCount = 0;
      const shakeInterval = setInterval(() => {
        const angle = shakeCount % 2 === 0 ? 4 : -4;
        this.headlights.style.transition = 'all 0.2s ease-out';
        this.headlights.style.transform += ` rotateY(${angle}deg)`;
        setTimeout(() => {
          this.headlights.style.transform = this.headlights.style.transform.replace(` rotateY(${angle}deg)`, '');
        }, 200);
        shakeCount++;
        if (shakeCount >= 3) {
          clearInterval(shakeInterval);
          // Return to neutral
          setTimeout(() => {
            this.headlights.style.transform = this.headlights.style.transform
              .replace(' rotateX(5deg)', '')
              .replace(' translateY(5px)', '')
              .replace(' scale(0.98)', '');
          }, 300);
        }
      }, 250);
    }, 300);
    
    // Dim with sad blue tint
    glows.forEach(glow => {
      glow.style.opacity = '0.25';
      glow.style.filter = 'blur(12px) saturate(0.5)';
      glow.style.background = 'radial-gradient(circle, rgba(100,140,255,0.5) 0%, rgba(100,140,255,0.2) 40%, transparent 70%)';
    });
    
    // Light cones fade
    cones.forEach(cone => {
      cone.style.opacity = '0.3';
    });
    
    // Slow recovery (sigh effect)
    setTimeout(() => {
      glows.forEach(glow => {
        glow.style.transition = 'all 0.8s ease-out';
        glow.style.opacity = '';
        glow.style.filter = '';
        glow.style.background = '';
      });
      cones.forEach(cone => {
        cone.style.transition = 'all 0.8s ease-out';
        cone.style.opacity = '';
      });
    }, 1200);
    
    // Cleanup transitions
    setTimeout(() => {
      glows.forEach(glow => glow.style.transition = '');
      cones.forEach(cone => cone.style.transition = '');
    }, 2000);
  }
  
  handleFormSubmit(form) {
    // Simulate validation
    const inputs = form.querySelectorAll('input[required]');
    let isValid = true;
    inputs.forEach(input => {
      if (!input.value.trim()) isValid = false;
    });
    
    if (isValid) {
      this.loginSuccess();
    } else {
      this.loginError();
    }
  }
  
  loginSuccess() {
    console.log('✅ Login success!');
    const glows = document.querySelectorAll('.glow-overlay');
    
    // Bright white flare
    glows.forEach(glow => {
      glow.style.background = 'radial-gradient(circle, rgba(255,255,255,1) 0%, rgba(255,255,255,0.6) 40%, transparent 70%)';
      glow.style.filter = 'blur(15px) brightness(2)';
      glow.classList.add('pulse');
    });
    
    // Forward motion
    this.headlights.style.transform += ' translateZ(10px)';
    
    // Floor ripple
    const floor = document.querySelector('.reflection-floor');
    if (floor) floor.classList.add('ripple');
    
    // Proceed to page transition
    setTimeout(() => {
      // Navigate or sweep animation
    }, 500);
  }
  
  loginError() {
    // Enhanced: Red flash + angry reverse + intense shake + smoke
    console.log('❌ Login error!');
    const glows = document.querySelectorAll('.glow-overlay');
    const cones = document.querySelectorAll('.light-cone');
    
    // Intense red flash (angry)
    glows.forEach(glow => {
      glow.style.background = 'radial-gradient(circle, rgba(255,30,30,1) 0%, rgba(255,30,30,0.6) 40%, transparent 70%)';
      glow.style.filter = 'blur(15px) brightness(2)';
      glow.style.boxShadow = '0 0 50px rgba(255,30,30,0.9)';
    });
    
    // Red warning cones
    cones.forEach(cone => {
      cone.style.background = 'radial-gradient(ellipse at top, rgba(255,30,30,0.4) 0%, rgba(255,30,30,0.2) 30%, transparent 60%)';
    });
    
    // Reverse motion (annoyed/rejection)
    this.headlights.style.transition = 'all 0.2s cubic-bezier(0.6, 0, 0.8, 1)';
    this.headlights.style.transform += ' translateZ(-15px) rotateX(3deg)';
    
    // Angry shake
    setTimeout(() => {
      let shakeCount = 0;
      const shakeInterval = setInterval(() => {
        const x = (Math.random() - 0.5) * 6;
        const y = (Math.random() - 0.5) * 4;
        this.headlights.style.transform += ` translate(${x}px, ${y}px)`;
        setTimeout(() => {
          this.headlights.style.transform = this.headlights.style.transform
            .replace(` translate(${x}px, ${y}px)`, '');
        }, 50);
        shakeCount++;
        if (shakeCount >= 6) clearInterval(shakeInterval);
      }, 60);
    }, 200);
    
    // Floor shake
    document.body.classList.add('shake');
    setTimeout(() => document.body.classList.remove('shake'), 400);
    
    // Recovery
    setTimeout(() => {
      glows.forEach(glow => {
        glow.style.transition = 'all 0.5s ease-out';
        glow.style.background = '';
        glow.style.filter = '';
        glow.style.boxShadow = '';
      });
      cones.forEach(cone => {
        cone.style.background = '';
      });
      this.headlights.style.transform = this.headlights.style.transform
        .replace(' translateZ(-15px)', '')
        .replace(' rotateX(3deg)', '');
    }, 600);
    
    // Cleanup
    setTimeout(() => {
      glows.forEach(glow => glow.style.transition = '');
    }, 1100);
  }
  
  subtlePulse() {
    // Password correct - subtle approval pulse
    console.log('✨ Subtle pulse');
    const glows = document.querySelectorAll('.glow-overlay');
    
    glows.forEach(glow => {
      glow.style.transition = 'all 0.3s ease-out';
      glow.style.filter = 'blur(10px) brightness(1.3)';
      glow.style.transform += ' scale(1.1)';
    });
    
    setTimeout(() => {
      glows.forEach(glow => {
        glow.style.filter = '';
        glow.style.transform = glow.style.transform.replace(' scale(1.1)', '');
      });
    }, 300);
    
    setTimeout(() => {
      glows.forEach(glow => glow.style.transition = '');
    }, 600);
  }

  startIdleAnimation() {
    // Enhanced: Breathing + heartbeat glow + subtle float
    let time = 0;
    const glows = document.querySelectorAll('.glow-overlay');
    
    setInterval(() => {
      if (!this.headlights.classList.contains('sweeping')) {
        time += 0.03;
        
        // Subtle floating motion
        const float = Math.sin(time * 0.8) * 2;
        const sway = Math.cos(time * 0.5) * 1;
        
        // Breathing scale (like chest movement)
        const breathe = 0.98 + Math.sin(time * 0.4) * 0.02;
        
        // Apply transforms (non-intrusive)
        const currentTransform = this.headlights.style.transform || '';
        const baseTransform = currentTransform.split('/*idle*/')[0];
        this.headlights.style.transform = `${baseTransform} /*idle*/ translateY(${float}px) translateX(${sway}px) scale(${breathe})`;
      }
    }, 50);
    
    // Heartbeat glow pulse (every 4 seconds)
    setInterval(() => {
      if (!this.headlights.classList.contains('sweeping') && !document.querySelector('input:focus')) {
        // Double pulse (heartbeat pattern)
        this.heartbeatPulse(glows);
      }
    }, 4000);
  }
  
  heartbeatPulse(glows) {
    // Realistic heartbeat: quick pump, pause, quick pump
    const pulse = (intensity, duration) => {
      glows.forEach(glow => {
        glow.style.transition = `all ${duration}ms cubic-bezier(0.4, 0, 0.2, 1)`;
        glow.style.filter = `blur(${8 + intensity * 2}px) brightness(${1 + intensity * 0.2})`;
        glow.style.transform += ` scale(${1 + intensity * 0.05})`;
      });
      
      setTimeout(() => {
        glows.forEach(glow => {
          glow.style.filter = '';
          glow.style.transform = glow.style.transform.replace(/scale\([^)]+\)/, '');
        });
      }, duration);
    };
    
    // First beat
    pulse(0.3, 150);
    
    // Second beat (after short pause)
    setTimeout(() => {
      pulse(0.25, 150);
    }, 200);
    
    // Cleanup
    setTimeout(() => {
      glows.forEach(glow => glow.style.transition = '');
    }, 500);
  }

  headlightPeek() {
    console.log('👀 Headlights peeking...');
    this.headlights.classList.add('peeking');
    
    // Trigger pulse effect
    const glows = document.querySelectorAll('.glow-overlay');
    glows.forEach(glow => {
      glow.classList.add('pulse');
      setTimeout(() => glow.classList.remove('pulse'), 600);
    });
    
    // Trigger floor ripple
    const floor = document.querySelector('.reflection-floor');
    if (floor) {
      floor.classList.add('ripple');
      setTimeout(() => floor.classList.remove('ripple'), 1500);
    }
    
    setTimeout(() => {
      this.headlights.classList.remove('peeking');
    }, 500);
  }

  headlightLookAway() {
    console.log('🙈 Headlights looking away...');
    this.headlights.classList.add('looking-away');
    const angelEyes = document.querySelectorAll('.angel-eye');
    angelEyes.forEach(eye => {
      eye.style.opacity = '0.2';
    });
    setTimeout(() => {
      this.headlights.classList.remove('looking-away');
      angelEyes.forEach(eye => eye.style.opacity = '');
    }, 500);
  }

  headlightPulse() {
    console.log('💫 Headlights pulsing...');
    let count = 0;
    const interval = setInterval(() => {
      const angelEyes = document.querySelectorAll('.angel-eye');
      angelEyes.forEach(eye => {
        eye.style.transform = eye.style.transform === 'scale(1.2)' ? 'scale(1)' : 'scale(1.2)';
      });
      count++;
      if (count >= 4) {
        clearInterval(interval);
        angelEyes.forEach(eye => eye.style.transform = 'scale(1)');
      }
    }, 200);
  }

  subtleGlow() {
    const beams = document.querySelectorAll('.main-beam');
    beams.forEach(beam => {
      beam.style.filter = 'brightness(1.3)';
      setTimeout(() => beam.style.filter = '', 300);
    });
  }

  sweepAnimation(targetUrl) {
    console.log('🚀 Sweep animation starting...');
    
    // Blink twice before sweep
    const glows = document.querySelectorAll('.glow-overlay');
    let blinkCount = 0;
    const blinkInterval = setInterval(() => {
      glows.forEach(glow => {
        glow.style.opacity = glow.style.opacity === '0' ? '1' : '0';
      });
      blinkCount++;
      if (blinkCount >= 4) {
        clearInterval(blinkInterval);
        glows.forEach(glow => glow.style.opacity = '');
        this.performSweep(targetUrl);
      }
    }, 150);
  }

  performSweep(targetUrl) {
    this.headlights.classList.add('sweeping');
    
    // Intense pulse before sweep
    const glows = document.querySelectorAll('.glow-overlay');
    glows.forEach(glow => {
      glow.classList.add('pulse');
    });
    
    // Create engine glow effect
    this.createEngineGlow();
    
    // Create tire smoke particles
    this.createTireSmoke();
    
    // Create speed lines
    this.createSpeedLines();
    
    // Screen shake with intensity
    document.body.classList.add('shake-intense');
    setTimeout(() => document.body.classList.remove('shake-intense'), 600);

    // Dim ambient lights
    const container = document.querySelector('.bmw-headlights-container');
    if (container) {
      container.style.filter = 'brightness(0.3)';
      setTimeout(() => container.style.filter = '', 1500);
    }

    // Sweep overlay with motion blur
    const sweep = document.createElement('div');
    sweep.className = 'sweep-overlay-enhanced';
    document.body.appendChild(sweep);

    // Light trail with multiple layers
    const trail = document.createElement('div');
    trail.className = 'light-trail-sweep-enhanced';
    document.body.appendChild(trail);
    
    // Additional light streaks
    for (let i = 0; i < 5; i++) {
      const streak = document.createElement('div');
      streak.className = 'light-streak';
      streak.style.top = `${40 + i * 3}%`;
      streak.style.animationDelay = `${i * 0.05}s`;
      document.body.appendChild(streak);
      setTimeout(() => streak.remove(), 1500);
    }

    // Sweep across with acceleration
    const direction = this.layoutSide === 'left' ? 1 : -1;
    
    // Stage 1: Rev up (0-300ms)
    this.headlights.style.transition = 'all 0.3s cubic-bezier(0.6, 0, 0.8, 1)';
    this.headlights.style.transform = `translateX(${direction * -10}px) scale(1.05) rotateZ(${direction * -2}deg)`;
    this.headlights.style.filter = 'blur(0px) brightness(2)';
    
    // Stage 2: Launch (300-1500ms)
    setTimeout(() => {
      this.headlights.style.transition = 'all 1.2s cubic-bezier(0.16, 1, 0.3, 1)';
      this.headlights.style.transform = `translateX(${direction * 150}vw) scale(1.8) rotateZ(${direction * 3}deg)`;
      this.headlights.style.filter = 'blur(5px) brightness(2.5)';
    }, 300);

    // Fade form with blur
    const form = document.querySelector('.login-card, .register-card');
    if (form) {
      form.style.transition = 'all 0.8s ease-out';
      form.style.opacity = '0';
      form.style.filter = 'blur(10px)';
      form.style.transform = 'scale(0.9)';
    }
    
    // Add whoosh sound effect visual
    this.createWhooshEffect(direction);

    // Navigate with fade to black
    setTimeout(() => {
      document.body.style.transition = 'opacity 0.3s ease-out';
      document.body.style.opacity = '0';
    }, 1200);
    
    setTimeout(() => {
      window.location.href = targetUrl;
    }, 1500);
  }
  
  createEngineGlow() {
    const glow = document.createElement('div');
    glow.className = 'engine-glow-effect';
    const direction = this.layoutSide === 'left' ? 'left' : 'right';
    glow.style[direction] = '25%';
    document.body.appendChild(glow);
    setTimeout(() => glow.remove(), 1500);
  }
  
  createTireSmoke() {
    for (let i = 0; i < 15; i++) {
      const smoke = document.createElement('div');
      smoke.className = 'tire-smoke-particle';
      const direction = this.layoutSide === 'left' ? 'left' : 'right';
      smoke.style[direction] = `${20 + Math.random() * 10}%`;
      smoke.style.bottom = `${10 + Math.random() * 15}%`;
      smoke.style.animationDelay = `${i * 0.05}s`;
      document.body.appendChild(smoke);
      setTimeout(() => smoke.remove(), 2000);
    }
  }
  
  createSpeedLines() {
    const linesContainer = document.createElement('div');
    linesContainer.className = 'speed-lines-container';
    
    for (let i = 0; i < 30; i++) {
      const line = document.createElement('div');
      line.className = 'speed-line';
      line.style.top = `${Math.random() * 100}%`;
      line.style.animationDelay = `${i * 0.02}s`;
      line.style.animationDuration = `${0.5 + Math.random() * 0.3}s`;
      linesContainer.appendChild(line);
    }
    
    document.body.appendChild(linesContainer);
    setTimeout(() => linesContainer.remove(), 1500);
  }
  
  createWhooshEffect(direction) {
    const whoosh = document.createElement('div');
    whoosh.className = 'whoosh-effect';
    if (direction === -1) whoosh.classList.add('reverse');
    document.body.appendChild(whoosh);
    setTimeout(() => whoosh.remove(), 1500);
  }
}

// Auto-initialize
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => new BMWHeadlights());
} else {
  new BMWHeadlights();
}
