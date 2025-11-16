#!/usr/bin/env node

/**
 * Porsche UI Setup Validator
 * Run: node check-porsche-setup.js
 */

const fs = require('fs');
const path = require('path');

const checks = [
  {
    name: 'package.json has React',
    test: () => {
      const pkg = JSON.parse(fs.readFileSync('package.json', 'utf8'));
      return (pkg.dependencies?.react || pkg.devDependencies?.react) ? 'PASS' : 'FAIL: Run npm install react react-dom';
    }
  },
  {
    name: 'package.json has Three.js',
    test: () => {
      const pkg = JSON.parse(fs.readFileSync('package.json', 'utf8'));
      return (pkg.dependencies?.three || pkg.devDependencies?.three) ? 'PASS' : 'FAIL: Run npm install three';
    }
  },
  {
    name: 'package.json has React Three Fiber',
    test: () => {
      const pkg = JSON.parse(fs.readFileSync('package.json', 'utf8'));
      return (pkg.dependencies?.['@react-three/fiber'] || pkg.devDependencies?.['@react-three/fiber']) ? 'PASS' : 'FAIL: Run npm install @react-three/fiber';
    }
  },
  {
    name: 'package.json has Framer Motion',
    test: () => {
      const pkg = JSON.parse(fs.readFileSync('package.json', 'utf8'));
      return (pkg.dependencies?.['framer-motion'] || pkg.devDependencies?.['framer-motion']) ? 'PASS' : 'FAIL: Run npm install framer-motion';
    }
  },
  {
    name: 'vite.config.js has React plugin',
    test: () => {
      const config = fs.readFileSync('vite.config.js', 'utf8');
      return config.includes('react()') ? 'PASS' : 'FAIL: Add react() to vite.config.js plugins';
    }
  },
  {
    name: 'vite.config.js includes porsche-ui.jsx',
    test: () => {
      const config = fs.readFileSync('vite.config.js', 'utf8');
      return config.includes('porsche-ui.jsx') ? 'PASS' : 'FAIL: Add porsche-ui.jsx to Vite inputs';
    }
  },
  {
    name: 'resources/js/porsche-ui.jsx exists',
    test: () => {
      return fs.existsSync('resources/js/porsche-ui.jsx') ? 'PASS' : 'FAIL: File missing';
    }
  },
  {
    name: 'login.blade.php has data-page attribute',
    test: () => {
      const blade = fs.readFileSync('resources/views/auth/login.blade.php', 'utf8');
      return blade.includes('data-page="login"') ? 'PASS' : 'FAIL: Add data-page="login" to <body>';
    }
  },
  {
    name: 'register.blade.php has data-page attribute',
    test: () => {
      const blade = fs.readFileSync('resources/views/auth/register.blade.php', 'utf8');
      return blade.includes('data-page="register"') ? 'PASS' : 'FAIL: Add data-page="register" to <body>';
    }
  },
  {
    name: 'login.blade.php includes Vite porsche-ui.jsx',
    test: () => {
      const blade = fs.readFileSync('resources/views/auth/login.blade.php', 'utf8');
      return blade.includes('porsche-ui.jsx') ? 'PASS' : 'FAIL: Add @vite([\'resources/js/porsche-ui.jsx\'])';
    }
  },
  {
    name: 'Porsche model directory exists',
    test: () => {
      return fs.existsSync('public/assets/models') ? 'PASS' : 'WARN: Create public/assets/models/ directory';
    }
  },
  {
    name: 'Porsche GLB model exists',
    test: () => {
      return fs.existsSync('public/assets/models/porsche_911_gt3rs.glb') ? 'PASS' : 'WARN: Model missing (fallback will be used)';
    }
  }
];

console.log('\n🔍 Porsche UI Setup Validator\n');
console.log('═'.repeat(60));

let passed = 0;
let failed = 0;
let warned = 0;

checks.forEach(check => {
  try {
    const result = check.test();
    const icon = result === 'PASS' ? '✅' : result.startsWith('WARN') ? '⚠️' : '❌';
    console.log(`${icon} ${check.name}`);
    if (result !== 'PASS') {
      console.log(`   ${result}`);
      if (result.startsWith('WARN')) warned++;
      else failed++;
    } else {
      passed++;
    }
  } catch (err) {
    console.log(`❌ ${check.name}`);
    console.log(`   ERROR: ${err.message}`);
    failed++;
  }
});

console.log('═'.repeat(60));
console.log(`\n📊 Results: ${passed} passed, ${failed} failed, ${warned} warnings\n`);

if (failed === 0 && warned === 0) {
  console.log('🎉 All checks passed! Run "npm run build" to compile assets.\n');
} else if (failed === 0) {
  console.log('✅ Setup complete! Warnings are optional (model file).\n');
} else {
  console.log('⚠️  Please fix the failed checks above.\n');
  process.exit(1);
}
