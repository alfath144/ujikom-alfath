# 🚀 Quick Start Guide - Porsche Cinematic UI

## Step-by-Step Setup (5 minutes)

### 1️⃣ Install Dependencies
Open terminal in project root and run:
```bash
npm install react react-dom @vitejs/plugin-react three @react-three/fiber @react-three/drei framer-motion
```

### 2️⃣ Get a Porsche Model (Choose One)

**Option A: Free from Sketchfab (Recommended)**
1. Go to https://sketchfab.com/search?q=porsche+911&type=models
2. Find a free model with "Download" button
3. Download as **GLB** format
4. Save to: `public/assets/models/porsche_911_gt3rs.glb`

**Option B: Test Without Model**
- Skip this step! Code includes a gray box fallback
- All interactions work without the actual car

**Option C: Use This Free Model**
- Download: https://sketchfab.com/3d-models/porsche-911-gt3-rs-free-download-[ID]
- (Search "porsche 911 free" on Sketchfab and pick any CC-BY licensed model)

### 3️⃣ Build Assets
```bash
npm run build
```

Or for development with hot reload:
```bash
npm run dev
```

### 4️⃣ Test It!
1. Visit your login page: `http://localhost/login` (or your Laravel route)
2. You should see:
   - 3D car on the LEFT side (or gray box if no model)
   - Blue glowing headlights
   - Sparkles and stars
   - Black glossy background

3. **Try interactions:**
   - Click the 👁️ button next to password → headlights turn
   - Hover "Register Now" → headlights blink
   - Click "Register Now" → car launches off-screen with motion blur!

---

## 🐛 Troubleshooting

**"npm: command not found"**
- Install Node.js from https://nodejs.org/
- Restart terminal after install

**Car doesn't appear**
- Check browser console (F12) for errors
- Verify model file exists at `public/assets/models/porsche_911_gt3rs.glb`
- Try the gray box fallback (should work without model)

**Build fails**
- Delete `node_modules` and run `npm install` again
- Check `vite.config.js` has `react()` plugin

**Page is slow**
- Use a smaller GLB model (<10 MB)
- Reduce particle counts in `resources/js/porsche-ui.jsx`

---

## 📋 What Was Changed

✅ **Added files:**
- `resources/js/porsche-ui.jsx` (React/Three.js scene)
- `public/assets/models/README.txt` (model instructions)
- `PORSCHE_IMPLEMENTATION.md` (full docs)
- `QUICK_START.md` (this file)

✅ **Modified files:**
- `resources/views/auth/login.blade.php` (added CSS + Vite include)
- `resources/views/auth/register.blade.php` (same)
- `vite.config.js` (added React plugin)

✅ **Your forms are unchanged!**
- All existing HTML/Bootstrap/Laravel logic intact
- Only added visual overlay layers

---

## 🎨 Customization

**Change headlight colors:**
Edit `resources/js/porsche-ui.jsx` line ~154:
```javascript
<Headlight color={'#6cf'} /> // Change to any hex color
```

**Change background:**
Edit `login.blade.php` and `register.blade.php` CSS:
```css
body {
  background: radial-gradient(...); /* Your gradient here */
}
```

**Adjust car position:**
Edit `porsche-ui.jsx` line ~145:
```javascript
<group position={[0, -0.5, 0]} rotation={[0, Math.PI/9, 0]}>
```

---

## 📖 Full Documentation
See `PORSCHE_IMPLEMENTATION.md` for complete details on:
- All interactive behaviors
- Animation timing
- Performance optimization
- Mobile responsiveness
- Troubleshooting guide

---

**That's it! Enjoy your cinematic Porsche login experience! 🏎️✨**
