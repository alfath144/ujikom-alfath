// BMW M Series Headlights - Enhanced 3D Interactive Animation
// Three.js + Particle System + Light Trails

class BMWHeadlights3D {
  constructor() {
    this.page = document.body.dataset.page;
    this.layoutSide = (this.page === 'login' || this.page === 'auth') ? 'left' : 'right';
    this.currentTab = 'login'; // Track active tab for unified auth page
    this.scene = null;
    this.camera = null;
    this.renderer = null;
    this.headlightLeft = null;
    this.headlightRight = null;
    this.particles = [];
    this.lightTrails = [];
    this.mouseX = 0;
    this.mouseY = 0;
    this.targetRotationX = 0;
    this.targetRotationY = 0;
    this.currentRotationX = 0;
    this.currentRotationY = 0;
    
    // Check if Three.js is available
    if (typeof THREE !== 'undefined') {
      this.init3D();
    } else {
      console.warn('Three.js not loaded, falling back to 2D mode');
      this.initFallback();
    }
  }

  init3D() {
    console.log('🚗 BMW M Series Headlights 3D initializing...');
    this.create3DScene();
    this.createHeadlights();
    this.createReflectiveFloor();
    this.createAmbientParticles();
    this.createLightBeams();
    this.attachInteractions();
    this.startRenderLoop();
    this.trackMouse();
    this.createEnergyParticles();
  }

  create3DScene() {
    // Create container
    const container = document.createElement('div');
    container.className = `bmw-3d-container ${this.layoutSide}`;
    container.id = 'bmw-3d-container';
    document.body.appendChild(container);

    // Scene
    this.scene = new THREE.Scene();
    this.scene.fog = new THREE.FogExp2(0x000000, 0.002);

    // Camera
    this.camera = new THREE.PerspectiveCamera(
      45,
      container.clientWidth / container.clientHeight,
      0.1,
      1000
    );
    this.camera.position.set(0, 1.5, 8);
    this.camera.lookAt(0, 0, 0);

    // Renderer
    this.renderer = new THREE.WebGLRenderer({ 
      alpha: true, 
      antialias: true,
      powerPreference: 'high-performance'
    });
    this.renderer.setSize(container.clientWidth, container.clientHeight);
    this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    this.renderer.shadowMap.enabled = true;
    this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
    this.renderer.toneMappingExposure = 1.2;
    container.appendChild(this.renderer.domElement);

    // Ambient light
    const ambientLight = new THREE.AmbientLight(0x222244, 0.3);
    this.scene.add(ambientLight);

    // Key light (soft cyan)
    const keyLight = new THREE.DirectionalLight(0x64b4ff, 0.5);
    keyLight.position.set(5, 5, 5);
    this.scene.add(keyLight);

    // Fill light (warm)
    const fillLight = new THREE.DirectionalLight(0xffffff, 0.2);
    fillLight.position.set(-5, 3, -5);
    this.scene.add(fillLight);

    // Rim light (blue)
    const rimLight = new THREE.DirectionalLight(0x0088ff, 0.8);
    rimLight.position.set(0, 2, -5);
    this.scene.add(rimLight);

    // Handle resize
    window.addEventListener('resize', () => this.onWindowResize());
  }

  createHeadlights() {
    // BMW M Series Headlight Group
    const headlightGroup = new THREE.Group();
    
    // Left headlight
    this.headlightLeft = this.createSingleHeadlight(-1.2, 0, 0);
    headlightGroup.add(this.headlightLeft);
    
    // Right headlight
    this.headlightRight = this.createSingleHeadlight(1.2, 0, 0);
    headlightGroup.add(this.headlightRight);
    
    // Grille (subtle)
    const grilleGeometry = new THREE.BoxGeometry(2, 0.8, 0.1);
    const grilleMaterial = new THREE.MeshStandardMaterial({
      color: 0x000000,
      metalness: 0.9,
      roughness: 0.1,
      emissive: 0x001122,
      emissiveIntensity: 0.2
    });
    const grille = new THREE.Mesh(grilleGeometry, grilleMaterial);
    grille.position.y = -0.3;
    headlightGroup.add(grille);
    
    this.headlightGroup = headlightGroup;
    this.scene.add(headlightGroup);
  }

  createSingleHeadlight(x, y, z) {
    const group = new THREE.Group();
    group.position.set(x, y, z);
    
    // Headlight housing (dark chrome)
    const housingGeometry = new THREE.CylinderGeometry(0.4, 0.45, 0.3, 32);
    const housingMaterial = new THREE.MeshStandardMaterial({
      color: 0x1a1a1a,
      metalness: 0.95,
      roughness: 0.05
    });
    const housing = new THREE.Mesh(housingGeometry, housingMaterial);
    housing.rotation.z = Math.PI / 2;
    housing.castShadow = true;
    group.add(housing);
    
    // Angel Eye Ring (iconic BMW)
    const angelEyeGeometry = new THREE.TorusGeometry(0.35, 0.03, 16, 100);
    const angelEyeMaterial = new THREE.MeshStandardMaterial({
      color: 0x64b4ff,
      emissive: 0x64b4ff,
      emissiveIntensity: 2,
      metalness: 0.5,
      roughness: 0.2
    });
    const angelEye = new THREE.Mesh(angelEyeGeometry, angelEyeMaterial);
    angelEye.rotation.y = Math.PI / 2;
    group.add(angelEye);
    
    // Inner glow (xenon beam)
    const glowGeometry = new THREE.CircleGeometry(0.25, 32);
    const glowMaterial = new THREE.MeshBasicMaterial({
      color: 0xffffff,
      transparent: true,
      opacity: 0.8,
      side: THREE.DoubleSide
    });
    const glow = new THREE.Mesh(glowGeometry, glowMaterial);
    glow.position.z = 0.01;
    group.add(glow);
    
    // Spotlight (actual light source)
    const spotlight = new THREE.SpotLight(0x64b4ff, 2, 20, Math.PI / 6, 0.5, 2);
    spotlight.position.set(0, 0, 0.5);
    spotlight.target.position.set(0, 0, 10);
    spotlight.castShadow = true;
    spotlight.shadow.mapSize.width = 1024;
    spotlight.shadow.mapSize.height = 1024;
    group.add(spotlight);
    group.add(spotlight.target);
    
    // Store references
    group.userData.angelEye = angelEye;
    group.userData.glow = glow;
    group.userData.spotlight = spotlight;
    
    return group;
  }

  createReflectiveFloor() {
    const floorGeometry = new THREE.PlaneGeometry(50, 50);
    const floorMaterial = new THREE.MeshStandardMaterial({
      color: 0x050505,
      metalness: 0.9,
      roughness: 0.1,
      envMapIntensity: 0.5
    });
    const floor = new THREE.Mesh(floorGeometry, floorMaterial);
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = -1.5;
    floor.receiveShadow = true;
    this.scene.add(floor);
    
    // Reflection ripple on interaction
    this.floor = floor;
  }

  createAmbientParticles() {
    const particleCount = 100;
    const geometry = new THREE.BufferGeometry();
    const positions = new Float32Array(particleCount * 3);
    const velocities = [];
    
    for (let i = 0; i < particleCount; i++) {
      positions[i * 3] = (Math.random() - 0.5) * 20;
      positions[i * 3 + 1] = Math.random() * 10 - 2;
      positions[i * 3 + 2] = (Math.random() - 0.5) * 20;
      
      velocities.push({
        x: (Math.random() - 0.5) * 0.02,
        y: Math.random() * 0.01,
        z: (Math.random() - 0.5) * 0.02
      });
    }
    
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    
    const material = new THREE.PointsMaterial({
      color: 0x64b4ff,
      size: 0.05,
      transparent: true,
      opacity: 0.6,
      blending: THREE.AdditiveBlending,
      depthWrite: false
    });
    
    const particles = new THREE.Points(geometry, material);
    this.scene.add(particles);
    
    this.ambientParticles = particles;
    this.ambientParticlesVelocities = velocities;
  }

  createLightBeams() {
    // Volumetric light beams from headlights
    const beamGeometry = new THREE.ConeGeometry(0.1, 10, 32, 1, true);
    const beamMaterial = new THREE.MeshBasicMaterial({
      color: 0x64b4ff,
      transparent: true,
      opacity: 0.1,
      side: THREE.DoubleSide,
      blending: THREE.AdditiveBlending,
      depthWrite: false
    });
    
    const leftBeam = new THREE.Mesh(beamGeometry, beamMaterial);
    leftBeam.position.set(-1.2, 0, 2);
    leftBeam.rotation.x = Math.PI / 2;
    this.scene.add(leftBeam);
    
    const rightBeam = new THREE.Mesh(beamGeometry, beamMaterial);
    rightBeam.position.set(1.2, 0, 2);
    rightBeam.rotation.x = Math.PI / 2;
    this.scene.add(rightBeam);
    
    this.lightBeams = { left: leftBeam, right: rightBeam };
  }

  createEnergyParticles() {
    // Particle system that flows toward buttons
    this.energyParticles = [];
    
    // Create particles pool
    for (let i = 0; i < 50; i++) {
      const geometry = new THREE.SphereGeometry(0.03, 8, 8);
      const material = new THREE.MeshBasicMaterial({
        color: 0x64b4ff,
        transparent: true,
        opacity: 0.8,
        blending: THREE.AdditiveBlending
      });
      const particle = new THREE.Mesh(geometry, material);
      particle.userData.velocity = new THREE.Vector3();
      particle.userData.life = Math.random();
      particle.visible = false;
      this.scene.add(particle);
      this.energyParticles.push(particle);
    }
  }

  trackMouse() {
    let targetX = 0, targetY = 0;
    let velocity = 0;
    let lastMoveTime = Date.now();
    
    document.addEventListener('mousemove', (e) => {
      const now = Date.now();
      const deltaTime = now - lastMoveTime;
      
      this.mouseX = (e.clientX / window.innerWidth - 0.5) * 2;
      this.mouseY = (e.clientY / window.innerHeight - 0.5) * 2;
      
      // Calculate velocity
      const newTargetX = this.mouseX * 0.3;
      const newTargetY = this.mouseY * 0.2;
      velocity = Math.sqrt(
        Math.pow(newTargetX - targetX, 2) + 
        Math.pow(newTargetY - targetY, 2)
      ) / (deltaTime || 1);
      
      targetX = newTargetX;
      targetY = newTargetY;
      
      this.targetRotationY = targetX;
      this.targetRotationX = -targetY;
      
      lastMoveTime = now;
    });
    
    // Cursor leaves - blink and reset
    document.addEventListener('mouseleave', () => {
      this.blinkHeadlights();
      this.targetRotationX = 0;
      this.targetRotationY = 0;
    });
  }

  attachInteractions() {
    // Password toggle interactions
    const passwordToggles = document.querySelectorAll('[id^="togglePassword"]');
    passwordToggles.forEach(toggle => {
      const passwordId = toggle.id.replace('toggle', '').toLowerCase();
      const passwordInput = document.getElementById(passwordId) || 
                           document.getElementById('password_register') ||
                           document.getElementById('password_confirmation');
      
      if (passwordInput) {
        toggle.addEventListener('click', () => {
          if (passwordInput.type === 'password') {
            // Showing password - headlights peek
            this.peekAtPassword();
          } else {
            // Hiding password - headlights look away and blink
            this.lookAwayAndBlink();
          }
        });
      }
    });
    
    // Button hover - pulse headlights
    const buttons = document.querySelectorAll('.btn-submit, .tab-btn');
    buttons.forEach(btn => {
      btn.addEventListener('mouseenter', () => this.pulseHeadlights());
    });
    
    // Tab switching - sweep animation
    const tabBtns = document.querySelectorAll('.tab-btn');
    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const targetTab = btn.dataset.tab;
        if (targetTab && targetTab !== this.currentTab) {
          this.sweepTransition(this.currentTab, targetTab);
          this.currentTab = targetTab;
        }
      });
    });
    
    // Form inputs - engage attention
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
    inputs.forEach(input => {
      input.addEventListener('focus', () => this.engageAttention());
      input.addEventListener('blur', () => this.relaxAttention());
    });
  }

  peekAtPassword() {
    console.log('👀 Peeking at password...');
    const duration = 600;
    const startRotation = this.headlightGroup.rotation.y;
    const targetRotation = startRotation + (this.layoutSide === 'left' ? 0.3 : -0.3);
    const startTime = Date.now();
    
    const animate = () => {
      const elapsed = Date.now() - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = this.easeInOutCubic(progress);
      
      this.headlightGroup.rotation.y = startRotation + (targetRotation - startRotation) * eased;
      
      // Brighten headlights
      this.headlightLeft.userData.glow.material.opacity = 0.8 + 0.2 * eased;
      this.headlightRight.userData.glow.material.opacity = 0.8 + 0.2 * eased;
      
      if (progress < 1) {
        requestAnimationFrame(animate);
      }
    };
    
    animate();
  }

  lookAwayAndBlink() {
    console.log('🙈 Looking away...');
    // Look away
    const duration = 400;
    const startRotation = this.headlightGroup.rotation.y;
    const targetRotation = this.layoutSide === 'left' ? -0.2 : 0.2;
    const startTime = Date.now();
    
    const animate = () => {
      const elapsed = Date.now() - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = this.easeInOutCubic(progress);
      
      this.headlightGroup.rotation.y = startRotation + (targetRotation - startRotation) * eased;
      
      if (progress < 1) {
        requestAnimationFrame(animate);
      } else {
        // Double blink
        setTimeout(() => this.blinkHeadlights(), 100);
        setTimeout(() => this.blinkHeadlights(), 300);
        
        // Return to neutral
        setTimeout(() => {
          this.resetHeadlightRotation();
        }, 600);
      }
    };
    
    animate();
  }

  blinkHeadlights() {
    const duration = 150;
    [this.headlightLeft, this.headlightRight].forEach(headlight => {
      const glow = headlight.userData.glow;
      const originalOpacity = glow.material.opacity;
      
      glow.material.opacity = 0.1;
      setTimeout(() => {
        glow.material.opacity = originalOpacity;
      }, duration);
    });
  }

  pulseHeadlights() {
    const duration = 600;
    const startTime = Date.now();
    
    const animate = () => {
      const elapsed = Date.now() - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const intensity = Math.sin(progress * Math.PI);
      
      [this.headlightLeft, this.headlightRight].forEach(headlight => {
        headlight.userData.angelEye.material.emissiveIntensity = 2 + intensity * 2;
        headlight.userData.glow.material.opacity = 0.8 + intensity * 0.2;
      });
      
      if (progress < 1) {
        requestAnimationFrame(animate);
      } else {
        // Reset
        [this.headlightLeft, this.headlightRight].forEach(headlight => {
          headlight.userData.angelEye.material.emissiveIntensity = 2;
          headlight.userData.glow.material.opacity = 0.8;
        });
      }
    };
    
    animate();
  }

  sweepTransition(fromTab, toTab) {
    console.log(`🌀 Sweeping from ${fromTab} to ${toTab}...`);
    
    // Create light trail effect
    this.createLightTrail(fromTab === 'login' ? -1 : 1);
    
    // Smooth camera movement
    const duration = 1200;
    const startX = this.camera.position.x;
    const targetX = toTab === 'login' ? -1 : 1;
    const startTime = Date.now();
    
    // Screen shake
    this.screenShake(duration);
    
    const animate = () => {
      const elapsed = Date.now() - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = this.easeInOutCubic(progress);
      
      this.camera.position.x = startX + (targetX - startX) * eased;
      
      // Rotate headlights during sweep
      this.headlightGroup.rotation.y = Math.sin(progress * Math.PI) * 0.5;
      
      if (progress < 1) {
        requestAnimationFrame(animate);
      } else {
        this.headlightGroup.rotation.y = 0;
      }
    };
    
    animate();
  }

  createLightTrail(direction) {
    // Create glowing trail particles
    const trailCount = 30;
    const startX = this.camera.position.x;
    const endX = startX + direction * 5;
    
    for (let i = 0; i < trailCount; i++) {
      const geometry = new THREE.SphereGeometry(0.05 + Math.random() * 0.1, 8, 8);
      const material = new THREE.MeshBasicMaterial({
        color: 0x64b4ff,
        transparent: true,
        opacity: 0.8,
        blending: THREE.AdditiveBlending
      });
      const trail = new THREE.Mesh(geometry, material);
      
      trail.position.set(
        startX + (endX - startX) * (i / trailCount),
        Math.random() * 2 - 1,
        Math.random() * 2
      );
      
      this.scene.add(trail);
      
      // Fade out and remove
      const fadeStart = Date.now();
      const fadeDuration = 1000;
      
      const fade = () => {
        const elapsed = Date.now() - fadeStart;
        const progress = Math.min(elapsed / fadeDuration, 1);
        trail.material.opacity = 0.8 * (1 - progress);
        
        if (progress < 1) {
          requestAnimationFrame(fade);
        } else {
          this.scene.remove(trail);
          geometry.dispose();
          material.dispose();
        }
      };
      
      setTimeout(fade, i * 30);
    }
  }

  screenShake(duration) {
    const startTime = Date.now();
    const originalY = this.camera.position.y;
    const intensity = 0.05;
    
    const shake = () => {
      const elapsed = Date.now() - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const amplitude = intensity * (1 - progress);
      
      this.camera.position.y = originalY + (Math.random() - 0.5) * amplitude;
      
      if (progress < 1) {
        requestAnimationFrame(shake);
      } else {
        this.camera.position.y = originalY;
      }
    };
    
    shake();
  }

  engageAttention() {
    // Headlights move forward slightly
    const duration = 300;
    const startZ = this.headlightGroup.position.z;
    const targetZ = startZ + 0.5;
    const startTime = Date.now();
    
    const animate = () => {
      const elapsed = Date.now() - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = this.easeInOutCubic(progress);
      
      this.headlightGroup.position.z = startZ + (targetZ - startZ) * eased;
      
      // Brighten
      [this.headlightLeft, this.headlightRight].forEach(headlight => {
        headlight.userData.spotlight.intensity = 2 + eased * 1;
      });
      
      if (progress < 1) {
        requestAnimationFrame(animate);
      }
    };
    
    animate();
  }

  relaxAttention() {
    // Return to neutral
    this.resetHeadlightRotation();
  }

  resetHeadlightRotation() {
    const duration = 500;
    const startZ = this.headlightGroup.position.z;
    const startY = this.headlightGroup.rotation.y;
    const startTime = Date.now();
    
    const animate = () => {
      const elapsed = Date.now() - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = this.easeInOutCubic(progress);
      
      this.headlightGroup.position.z = startZ * (1 - eased);
      this.headlightGroup.rotation.y = startY * (1 - eased);
      
      // Dim spotlight
      [this.headlightLeft, this.headlightRight].forEach(headlight => {
        headlight.userData.spotlight.intensity = 3 - eased * 1;
      });
      
      if (progress < 1) {
        requestAnimationFrame(animate);
      }
    };
    
    animate();
  }

  startRenderLoop() {
    const animate = () => {
      requestAnimationFrame(animate);
      
      // Smooth cursor tracking
      this.currentRotationX += (this.targetRotationX - this.currentRotationX) * 0.05;
      this.currentRotationY += (this.targetRotationY - this.currentRotationY) * 0.05;
      
      if (this.headlightGroup) {
        this.headlightGroup.rotation.x = this.currentRotationX * 0.2;
        this.headlightGroup.rotation.y += this.currentRotationY * 0.01;
      }
      
      // Animate ambient particles
      if (this.ambientParticles) {
        const positions = this.ambientParticles.geometry.attributes.position.array;
        for (let i = 0; i < positions.length; i += 3) {
          const velocity = this.ambientParticlesVelocities[i / 3];
          positions[i] += velocity.x;
          positions[i + 1] += velocity.y;
          positions[i + 2] += velocity.z;
          
          // Wrap around
          if (positions[i + 1] > 8) positions[i + 1] = -2;
        }
        this.ambientParticles.geometry.attributes.position.needsUpdate = true;
      }
      
      // Update energy particles toward buttons
      this.updateEnergyParticles();
      
      // Idle glow pulse
      const time = Date.now() * 0.001;
      [this.headlightLeft, this.headlightRight].forEach(headlight => {
        headlight.userData.angelEye.material.emissiveIntensity = 2 + Math.sin(time * 2) * 0.3;
      });
      
      this.renderer.render(this.scene, this.camera);
    };
    
    animate();
  }

  updateEnergyParticles() {
    // Find button positions
    const buttons = document.querySelectorAll('.btn-submit, .tab-btn');
    if (!buttons.length) return;
    
    this.energyParticles.forEach((particle, index) => {
      if (!particle.visible && Math.random() < 0.02) {
        // Spawn new particle
        particle.visible = true;
        particle.position.set(
          (Math.random() - 0.5) * 5,
          Math.random() * 3,
          Math.random() * 5
        );
        particle.userData.life = 1;
      }
      
      if (particle.visible) {
        // Move toward random button
        const targetButton = buttons[Math.floor(Math.random() * buttons.length)];
        const rect = targetButton.getBoundingClientRect();
        const targetX = (rect.left / window.innerWidth - 0.5) * 10;
        const targetY = -(rect.top / window.innerHeight - 0.5) * 10;
        
        particle.position.x += (targetX - particle.position.x) * 0.02;
        particle.position.y += (targetY - particle.position.y) * 0.02;
        
        // Fade out
        particle.userData.life -= 0.01;
        particle.material.opacity = particle.userData.life * 0.8;
        
        if (particle.userData.life <= 0) {
          particle.visible = false;
        }
      }
    });
  }

  onWindowResize() {
    const container = document.getElementById('bmw-3d-container');
    if (!container) return;
    
    this.camera.aspect = container.clientWidth / container.clientHeight;
    this.camera.updateProjectionMatrix();
    this.renderer.setSize(container.clientWidth, container.clientHeight);
  }

  easeInOutCubic(t) {
    return t < 0.5
      ? 4 * t * t * t
      : 1 - Math.pow(-2 * t + 2, 3) / 2;
  }

  initFallback() {
    console.log('💡 Using 2D fallback mode');
    // Load the original 2D implementation
    import('./bmw-headlights.js').then(module => {
      new module.default();
    }).catch(() => {
      console.warn('Fallback failed, headlights disabled');
    });
  }
}

// Auto-initialize when DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    window.bmwHeadlights3D = new BMWHeadlights3D();
  });
} else {
  window.bmwHeadlights3D = new BMWHeadlights3D();
}

export default BMWHeadlights3D;
