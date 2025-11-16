# 🚗 BMW M Series 3D Headlights - Quick Reference

## 🎯 ONE-PAGE CHEAT SHEET

### **🔧 Installation**
```bash
# 1. Build assets
npm run build  # or npm run dev

# 2. Three.js auto-loaded via CDN (no npm install needed)
```

### **📁 Core Files**
| File | Purpose | Lines |
|------|---------|-------|
| `bmw-headlights-3d.js` | Main 3D engine | ~800 |
| `bmw-headlights-3d.css` | Visual effects | ~600 |
| `bmw-headlights.js` | 2D fallback | ~1000 |
| `bmw-headlights.css` | Base styles | ~900 |

### **🎮 Key Methods**

```javascript
// Access global instance
window.bmwHeadlights3D

// Animations
.peekAtPassword()        // Headlights look at password field
.lookAwayAndBlink()      // Look away + double blink
.pulseHeadlights()       // Heartbeat pulse
.sweepTransition(from, to) // Tab switch with trail
.engageAttention()       // Lean forward
.blinkHeadlights()       // Quick blink

// Scene access
.scene                   // THREE.Scene
.camera                  // THREE.PerspectiveCamera
.renderer                // THREE.WebGLRenderer
.headlightLeft           // THREE.Group
.headlightRight          // THREE.Group
```

### **🎨 Visual Components**

**3D Elements:**
- ✅ BMW M4 headlights (CylinderGeometry + TorusGeometry)
- ✅ Angel Eye rings (iconic BMW glow)
- ✅ Xenon beam spotlights
- ✅ Reflective floor plane
- ✅ 100 ambient dust particles
- ✅ 50 energy particles (button guidance)
- ✅ Volumetric light beams

**CSS Effects:**
- ✅ Carbon fiber texture
- ✅ Light trails (30 particles per sweep)
- ✅ Screen shake animation
- ✅ Floor ripple
- ✅ Metallic reflection sweep

### **🎬 Interaction Triggers**

| User Action | Headlight Reaction | Duration |
|-------------|-------------------|----------|
| Move cursor | Track smoothly | Continuous |
| Show password | Peek at field | 600ms |
| Hide password | Look away + blink x2 | 700ms |
| Hover button | Pulse glow | 600ms |
| Focus input | Lean forward | 300ms |
| Switch tab | Sweep + shake | 1200ms |

### **⚙️ Performance**

```javascript
// Default settings
FPS: 60 (requestAnimationFrame)
Particles: 150 total
Shadows: 1024x1024 PCF soft
DPR: max 2.0 (Retina)

// Optimization flags
renderer.shadowMap.enabled = true
renderer.toneMapping = THREE.ACESFilmicToneMapping
camera.fov = 45
```

### **📱 Responsive**

```css
/* Desktop */
width: 50vw
height: 100vh
particles: 150

/* Mobile (≤768px) */
width: 100vw
height: 30vh
particles: 75 (50% reduction)
```

### **🎨 Color Palette**

```javascript
Primary:    0x64b4ff  // Cyan (BMW M blue)
Background: 0x000000  // Black
Housing:    0x1a1a1a  // Dark chrome
Floor:      0x050505  // Near-black metallic
Ambient:    0x222244  // Dark blue-tinted
```

### **🔄 Animation Easing**

```javascript
easeInOutCubic(t) {
  return t < 0.5 
    ? 4 * t * t * t 
    : 1 - Math.pow(-2 * t + 2, 3) / 2
}
```

### **💡 Light Setup**

```javascript
// 5 lights total
Ambient:     0.3 intensity (#222244)
Key:         0.5 intensity (#64b4ff) at (5,5,5)
Fill:        0.2 intensity (#ffffff) at (-5,3,-5)
Rim:         0.8 intensity (#0088ff) at (0,2,-5)
Spotlights:  2.0 intensity (#64b4ff) x2
```

### **🌀 Particle Systems**

**Ambient Dust:**
```javascript
Count: 100
Size: 0.05
Color: 0x64b4ff
Opacity: 0.6
Blending: Additive
Behavior: Random drift + wrap
```

**Energy Particles:**
```javascript
Count: 50 (pooled)
Target: DOM buttons
Movement: Lerp 2% per frame
Life: 100 frames
Spawn rate: 2% per frame
```

### **🎯 Key Features Checklist**

- [x] 3D headlight models
- [x] Real-time cursor tracking
- [x] Password peek/hide reactions
- [x] Button hover pulse
- [x] Tab sweep with light trails
- [x] Screen shake effect
- [x] Energy particle flow
- [x] Reflective floor
- [x] Dynamic shadows
- [x] Idle breathing animation
- [x] 2D fallback mode
- [x] Mobile responsive
- [x] Performance optimized

### **🐛 Debug Console**

```javascript
// Check initialization
console.log(window.bmwHeadlights3D)

// Scene stats
console.log(bmwHeadlights3D.scene.children.length)

// Particle count
console.log(bmwHeadlights3D.particles.length)
console.log(bmwHeadlights3D.energyParticles.length)

// Camera position
console.log(bmwHeadlights3D.camera.position)

// Trigger test animations
bmwHeadlights3D.peekAtPassword()
bmwHeadlights3D.pulseHeadlights()
bmwHeadlights3D.sweepTransition('login', 'register')
```

### **🔥 Quick Customization**

**Change headlight color to red:**
```javascript
const headlight = bmwHeadlights3D.headlightLeft
headlight.userData.angelEye.material.color.setHex(0xff0000)
headlight.userData.angelEye.material.emissive.setHex(0xff0000)
```

**Adjust particle count:**
```javascript
// In createAmbientParticles()
const particleCount = 200 // default: 100
```

**Speed up animations:**
```javascript
// In sweepTransition()
const duration = 800 // default: 1200
```

**Disable shadows (performance):**
```javascript
this.renderer.shadowMap.enabled = false
```

### **📊 File Size**

```
bmw-headlights-3d.js:    ~40KB (minified)
bmw-headlights-3d.css:   ~15KB (minified)
Three.js CDN:            ~600KB (cached)
Total first load:        ~655KB
Total subsequent:        ~55KB
```

### **🌐 Browser Support**

| Browser | Version | Status |
|---------|---------|--------|
| Chrome | 90+ | ✅ Full |
| Firefox | 88+ | ✅ Full |
| Safari | 14+ | ✅ Full |
| Edge | 90+ | ✅ Full |
| Mobile Safari | 14+ | ⚠️ Reduced FX |
| Mobile Chrome | 90+ | ⚠️ Reduced FX |

### **⚡ Performance Tips**

1. **Reduce particles on mobile:**
```javascript
const isMobile = window.innerWidth <= 768
const particleCount = isMobile ? 50 : 100
```

2. **Lower pixel ratio:**
```javascript
this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5))
```

3. **Disable fog:**
```javascript
this.scene.fog = null
```

4. **Simplify shadows:**
```javascript
spotlight.shadow.mapSize.width = 512
spotlight.shadow.mapSize.height = 512
```

### **🎭 CSS Animation Classes**

```css
.shake              /* Screen shake */
.light-trail        /* Sweep trail */
.energy-particle    /* Button guidance */
.floor-ripple       /* Floor reflection */
.glow-streak        /* Transition streak */
.ambient-dust       /* Floating dust */
```

### **🔧 Vite Config**

```javascript
// vite.config.js
input: [
  'resources/css/bmw-headlights-3d.css',
  'resources/js/bmw-headlights-3d.js'
]
```

### **📝 Auth Page Integration**

```html
<!-- Include Three.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/three@0.150.0/build/three.min.js"></script>

<!-- Vite assets -->
@vite([
  'resources/css/bmw-headlights-3d.css',
  'resources/js/bmw-headlights-3d.js'
])

<!-- Auto-initializes on DOMContentLoaded -->
```

### **🎯 Common Tasks**

**1. Add custom particle:**
```javascript
const geometry = new THREE.SphereGeometry(0.1, 16, 16)
const material = new THREE.MeshBasicMaterial({ color: 0xff0000 })
const particle = new THREE.Mesh(geometry, material)
particle.position.set(0, 1, 0)
bmwHeadlights3D.scene.add(particle)
```

**2. Change camera position:**
```javascript
bmwHeadlights3D.camera.position.set(0, 2, 10)
bmwHeadlights3D.camera.lookAt(0, 0, 0)
```

**3. Add light:**
```javascript
const light = new THREE.PointLight(0xffffff, 1, 10)
light.position.set(0, 5, 0)
bmwHeadlights3D.scene.add(light)
```

**4. Screenshot scene:**
```javascript
const canvas = bmwHeadlights3D.renderer.domElement
const dataURL = canvas.toDataURL('image/png')
console.log(dataURL) // Download or display
```

### **🚀 Production Checklist**

- [ ] `npm run build` executed
- [ ] Three.js CDN accessible
- [ ] Browser console clear (no errors)
- [ ] FPS > 30 on target devices
- [ ] Fallback to 2D works
- [ ] Mobile layout tested
- [ ] Interactions smooth
- [ ] No memory leaks

---

**Version:** 3.0  
**Last Updated:** 2025-01-09  
**License:** MIT  
**Author:** BMW M Headlights Enhancement Team
