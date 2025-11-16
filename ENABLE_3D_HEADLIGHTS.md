# 🚀 How to Enable 3D BMW Headlights

## ❌ CURRENT STATUS: 2D Mode Active

The 3D mode is currently **disabled** because Vite assets haven't been compiled yet.

---

## ✅ HOW TO ENABLE 3D MODE

### **Step 1: Enable PowerShell Scripts**

Open PowerShell **as Administrator** and run:

```powershell
Set-ExecutionPolicy RemoteSigned -Scope CurrentUser
```

**Why?** Windows blocks npm scripts by default for security.

---

### **Step 2: Build Vite Assets**

```bash
# Navigate to project
cd c:\xampp\htdocs\smkn-4-gallery

# Build assets (production)
npm run build

# OR for development with hot reload
npm run dev
```

**This will compile:**
- `resources/css/bmw-headlights-3d.css`
- `resources/js/bmw-headlights-3d.js`

**Expected output:**
```
✓ built in 3.45s
vite v5.x.x building for production...
✓ 1234 modules transformed.
public/build/manifest.json        x.xx kB
public/build/assets/app-xxxxx.css  xx.xx kB
public/build/assets/app-xxxxx.js   xxx.xx kB
✓ done
```

---

### **Step 3: Uncomment 3D Assets in Blade**

Open: `resources/views/auth/auth.blade.php`

**Change this:**
```blade
@vite(['resources/css/bmw-headlights.css'])

<!-- Three.js for 3D BMW Headlights (will be enabled after npm run build) -->
{{-- <script src="https://cdn.jsdelivr.net/npm/three@0.150.0/build/three.min.js"></script> --}}
```

**To this:**
```blade
@vite(['resources/css/bmw-headlights.css', 'resources/css/bmw-headlights-3d.css'])

<!-- Three.js for 3D BMW Headlights -->
<script src="https://cdn.jsdelivr.net/npm/three@0.150.0/build/three.min.js"></script>
```

**AND change this:**
```blade
<!-- BMW M Series 2D Headlights Animation (Original) -->
@vite(['resources/js/bmw-headlights.js'])

<!-- BMW M Series 3D Headlights Animation (will be enabled after npm run build) -->
{{-- @vite(['resources/js/bmw-headlights-3d.js']) --}}
```

**To this:**
```blade
<!-- BMW M Series 3D Headlights Animation -->
@vite(['resources/js/bmw-headlights-3d.js'])

<!-- BMW M Series 2D Headlights Animation (Fallback) -->
{{-- @vite(['resources/js/bmw-headlights.js']) --}}
```

---

### **Step 4: Test**

```bash
php artisan serve
```

Navigate to: `http://127.0.0.1:8000/login`

**Expected:**
- ✅ 3D BMW headlights render
- ✅ Particles floating in background
- ✅ Cursor tracking works
- ✅ Hover/focus interactions active
- ✅ Tab sweep with light trails

---

## 🐛 TROUBLESHOOTING

### **Issue 1: "npm: command not found"**

**Solution:** Install Node.js from https://nodejs.org/

```bash
node --version  # Should show v18+ or v20+
npm --version   # Should show v9+ or v10+
```

---

### **Issue 2: PowerShell Execution Policy Error**

**Error:**
```
npm : File C:\Program Files\nodejs\npm.ps1 cannot be loaded because 
running scripts is disabled on this system.
```

**Solution:**
```powershell
# Open PowerShell as Admin
Set-ExecutionPolicy RemoteSigned -Scope CurrentUser
```

---

### **Issue 3: "Module not found" after build**

**Solution:** Clear Vite cache and rebuild

```bash
# Delete cache
rm -rf node_modules/.vite
rm -rf public/build

# Rebuild
npm run build
```

---

### **Issue 4: 3D Scene Not Rendering**

**Check browser console:**
```javascript
// Should log
console.log(typeof THREE)  // "object"
console.log(window.bmwHeadlights3D)  // BMWHeadlights3D instance
```

**If `THREE` is undefined:**
- Check if Three.js CDN loaded (network tab)
- Check internet connection
- Try alternative CDN: `https://unpkg.com/three@0.150.0/build/three.min.js`

---

### **Issue 5: Low FPS / Laggy**

**Solution:** Reduce particle count

Edit `resources/js/bmw-headlights-3d.js`:

```javascript
// Line ~200 - createAmbientParticles()
const particleCount = 50  // default: 100

// Line ~250 - createEnergyParticles()
for (let i = 0; i < 25; i++)  // default: 50
```

Then rebuild:
```bash
npm run build
```

---

## 📋 QUICK CHECKLIST

Before enabling 3D mode, ensure:

- [ ] Node.js installed (`node --version`)
- [ ] npm working (`npm --version`)
- [ ] PowerShell scripts allowed (`Set-ExecutionPolicy`)
- [ ] `npm run build` executed successfully
- [ ] `public/build/manifest.json` exists
- [ ] Blade file uncommented (Three.js + 3D assets)
- [ ] Laravel server running (`php artisan serve`)
- [ ] Browser console clear (no errors)

---

## 🎯 ALTERNATIVE: Use Only 2D Mode

If you can't compile assets or prefer simpler mode:

**Keep current setup** (2D mode is already active)

**Features available in 2D:**
- ✅ BMW headlights (PNG with glows)
- ✅ Cursor tracking
- ✅ Form validation reactions
- ✅ Password peek/hide
- ✅ Button hover effects
- ✅ Idle animations
- ✅ All core functionality

**Not available in 2D:**
- ❌ 3D geometry models
- ❌ Particle systems
- ❌ Light trails on sweep
- ❌ Screen shake
- ❌ Reflective floor
- ❌ Volumetric beams

---

## 🔄 SWITCHING BETWEEN MODES

### **Enable 3D (after build):**
```blade
@vite(['resources/css/bmw-headlights-3d.css'])
@vite(['resources/js/bmw-headlights-3d.js'])
```

### **Fallback to 2D:**
```blade
@vite(['resources/css/bmw-headlights.css'])
@vite(['resources/js/bmw-headlights.js'])
```

Both modes work independently!

---

## 📞 SUPPORT

**Error persists?**

1. Check `public/build/manifest.json` - should list all assets
2. Run `php artisan optimize:clear`
3. Clear browser cache (Ctrl + Shift + Delete)
4. Restart Laravel server

**Still not working?**

Check these files exist:
```
✓ resources/css/bmw-headlights-3d.css
✓ resources/js/bmw-headlights-3d.js
✓ vite.config.js (includes both files)
✓ public/build/manifest.json (after build)
```

---

**Status:** 🔴 2D Mode Active (3D Disabled)  
**To Enable 3D:** Follow steps above  
**Estimated Time:** 2-5 minutes  
**Difficulty:** Easy
