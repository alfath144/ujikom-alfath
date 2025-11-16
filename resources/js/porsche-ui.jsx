import React, { useEffect, useMemo, useRef, useState, Component } from 'react';
import { createRoot } from 'react-dom/client';
import { Canvas, useFrame, useThree } from '@react-three/fiber';
import { OrbitControls, Environment, useGLTF, Sparkles, Stars } from '@react-three/drei';
import * as THREE from 'three';
import { motion, AnimatePresence } from 'framer-motion';

// Error Boundary
class ErrorBoundary extends Component {
  constructor(props) {
    super(props);
    this.state = { hasError: false };
  }
  static getDerivedStateFromError(error) {
    return { hasError: true };
  }
  componentDidCatch(error, errorInfo) {
    console.error('Porsche UI Error:', error, errorInfo);
  }
  render() {
    if (this.state.hasError) {
      return <div style={{ position: 'fixed', top: '50%', left: '50%', transform: 'translate(-50%, -50%)', color: '#fff', textAlign: 'center', zIndex: 9999 }}>
        <p>⚠️ 3D Scene Error</p>
        <small>Check console for details</small>
      </div>;
    }
    return this.props.children;
  }
}

// ----- Config -----
const MODEL_URL = (typeof window !== 'undefined' && window.PORSCHE_MODEL_URL) ? window.PORSCHE_MODEL_URL : '/assets/models/porsche_911_gt3rs.glb'; // Set window.PORSCHE_MODEL_URL to override
const IS_MOBILE = () => window.matchMedia('(max-width: 768px)').matches;

function Headlight({ position=[1,0.7,1.5], color='#6cf', intensity=2, targetRef, blink }) {
  const light = useRef();
  useFrame(({ pointer, camera, clock }) => {
    if (!light.current) return;
    const t = clock.getElapsedTime();
    // subtle breathing for cinematic feel
    let base = intensity + Math.sin(t*1.2)*0.15;
    if (blink.current > 0) {
      const b = Math.max(0, Math.sin((1-blink.current)*Math.PI*4));
      base *= 0.5 + 0.5*(1-b);
      blink.current -= 0.04;
    }
    light.current.intensity = base;
    if (targetRef?.current) {
      light.current.target.position.lerp(targetRef.current.position, 0.1);
      light.current.target.updateMatrixWorld();
    }
  });
  return (
    <spotLight
      ref={light}
      position={position}
      angle={0.5}
      penumbra={0.6}
      distance={20}
      color={color}
      castShadow
    />
  );
}

function ExhaustSmoke() {
  const group = useRef();
  const count = 20;
  const particles = useMemo(() => new Array(count).fill(0).map(() => ({
    pos: new THREE.Vector3((Math.random()-0.5)*0.2, 0, (Math.random()-0.5)*0.2),
    speed: 0.01 + Math.random()*0.02,
    scale: 0.1 + Math.random()*0.2
  })), []);
  useFrame(() => {
    if (!group.current) return;
    group.current.children.forEach((m, i) => {
      m.position.y += particles[i].speed;
      m.material.opacity -= 0.004;
      if (m.material.opacity <= 0) {
        m.position.set((Math.random()-0.5)*0.2, 0, (Math.random()-0.5)*0.2);
        m.material.opacity = 0.25;
      }
    });
  });
  return (
    <group ref={group} position={[ -0.7, 0.25, -1.6 ]}>
      {particles.map((p, i) => (
        <mesh key={i} position={p.pos}>
          <sphereGeometry args={[p.scale, 8, 8]} />
          <meshBasicMaterial color={'#aaa'} transparent opacity={0.25} />
        </mesh>
      ))}
    </group>
  );
}

function ReflectionFloor() {
  return (
    <mesh rotation={[-Math.PI/2,0,0]} position={[0,-0.01,0]} receiveShadow>
      <planeGeometry args={[30, 30]} />
      <meshStandardMaterial color={'#0a0a0a'} metalness={0.8} roughness={0.2} envMapIntensity={1.2} />
    </mesh>
  );
}

function PorscheModel({ targetRef, layoutSide, launchState, intent }) {
  const model = useRef();
  const blink = useRef(0);
  const [modelLoaded, setModelLoaded] = useState(false);
  const [modelScene, setModelScene] = useState(null);
  
  useEffect(() => {
    const onBlink = () => { blink.current = 1; };
    window.addEventListener('porsche-blink', onBlink);
    return () => window.removeEventListener('porsche-blink', onBlink);
  }, []);
  
  // Try to load model
  useEffect(() => {
    console.log('🚗 Attempting to load Porsche model...');
    console.log('📍 Model URL:', MODEL_URL);
    
    try {
      const gltf = useGLTF(MODEL_URL);
      if (gltf && gltf.scene) {
        console.log('✅ Model loaded successfully!');
        gltf.scene.traverse((o) => {
          if (o.isMesh) {
            o.castShadow = true;
            o.receiveShadow = true;
          }
        });
        setModelScene(gltf.scene);
        setModelLoaded(true);
      }
    } catch (error) {
      console.warn('⚠️ Model load failed, using fallback box');
      console.error(error);
      setModelLoaded(false);
    }
  }, []);
  // animate sprint when launchState.active
  useFrame((state, delta) => {
    const dir = layoutSide === 'left' ? 1 : -1;
    if (launchState.active) {
      launchState.t += delta;
      const p = Math.min(launchState.t/1.2, 1);
      const ease = p < 0.5 ? 4*p*p*p : 1 - Math.pow(-2*p + 2, 3)/2;
      model.current.position.x = dir * THREE.MathUtils.lerp(0, 8, ease);
      model.current.rotation.y = THREE.MathUtils.lerp(model.current.rotation.y, dir>0?Math.PI/6:-Math.PI/6, 0.1);
      if (p >= 1) {
        // return from the other side
        model.current.position.x = -dir*8;
        launchState.active = false;
        launchState.returning = true;
        launchState.t = 0;
      }
    } else if (launchState.returning) {
      launchState.t += delta;
      const p = Math.min(launchState.t/0.8, 1);
      model.current.position.x = THREE.MathUtils.lerp(model.current.position.x, 0, 0.08);
      model.current.rotation.y = THREE.MathUtils.lerp(model.current.rotation.y, Math.PI/9, 0.12);
      if (p >= 1 && Math.abs(model.current.position.x) < 0.05) {
        launchState.returning = false;
        launchState.t = 0;
      }
    } else {
      // idle subtle wiggle
      model.current.rotation.y = THREE.MathUtils.lerp(model.current.rotation.y, Math.PI/9 + Math.sin(state.clock.elapsedTime*0.5)*0.02, 0.05);
    }
    // intent-based micro aim: peek/lookaway/focus
    if (targetRef.current) {
      const offset = new THREE.Vector3(
        intent.peek*0.2 - intent.lookaway*0.2,
        intent.focus*0.05,
        0
      );
      targetRef.current.position.lerp(offset.setX(offset.x*(layoutSide==='left'?1:-1)), 0.15);
    }
  });
  return (
    <group ref={model} position={[0, 0.2, 0]} rotation={[0, -Math.PI/6, 0]} scale={[0.3, 0.3, 0.3]}>
      {/* Always show fallback box first, then model if loaded */}
      {!modelLoaded || !modelScene ? (
        <>
          <mesh castShadow receiveShadow>
            <boxGeometry args={[2, 0.8, 4]} />
            <meshStandardMaterial 
              color={'#e0e0e0'} 
              metalness={0.8} 
              roughness={0.2}
              emissive={'#00c8ff'}
              emissiveIntensity={0.1}
            />
          </mesh>
          {/* Add wheels to fallback */}
          <mesh position={[0.6, -0.3, 1]} castShadow>
            <cylinderGeometry args={[0.3, 0.3, 0.2, 16]} />
            <meshStandardMaterial color={'#333'} />
          </mesh>
          <mesh position={[-0.6, -0.3, 1]} castShadow>
            <cylinderGeometry args={[0.3, 0.3, 0.2, 16]} />
            <meshStandardMaterial color={'#333'} />
          </mesh>
          <mesh position={[0.6, -0.3, -1]} castShadow>
            <cylinderGeometry args={[0.3, 0.3, 0.2, 16]} />
            <meshStandardMaterial color={'#333'} />
          </mesh>
          <mesh position={[-0.6, -0.3, -1]} castShadow>
            <cylinderGeometry args={[0.3, 0.3, 0.2, 16]} />
            <meshStandardMaterial color={'#333'} />
          </mesh>
        </>
      ) : (
        <primitive object={modelScene} />
      )}
      <Headlight position={[0.8, 0.6, 1.2]} targetRef={targetRef} blink={blink} />
      <Headlight position={[-0.8, 0.6, 1.2]} targetRef={targetRef} color={'#f80'} blink={blink} />
      <ExhaustSmoke />
    </group>
  );
}

const CursorTarget = React.forwardRef((props, ref) => {
  useFrame(({ pointer }) => {
    if (ref.current) {
      ref.current.position.lerp(new THREE.Vector3(pointer.x*2, 0.3 + pointer.y*0.2, 0.5), 0.1);
    }
  });
  return <mesh ref={ref} visible={false}><sphereGeometry args={[0.01]} /><meshBasicMaterial /></mesh>;
});

function Scene({ layoutSide }) {
  const targetRef = useRef();
  const [launch, setLaunch] = useState(false);
  const launchState = useRef({ active: false, returning: false, t: 0 }).current;
  const intent = useRef({ peek: 0, lookaway: 0, focus: 0 }).current;
  
  useEffect(() => {
    console.log('🎬 Scene mounted! Layout side:', layoutSide);
    const handleLaunch = () => {
      setLaunch(true);
      launchState.active = true;
      launchState.returning = false;
      launchState.t = 0;
      setTimeout(() => setLaunch(false), 1200);
    };
    window.addEventListener('porsche-launch', handleLaunch);
    const onPeek = () => { intent.peek = 1; setTimeout(()=>intent.peek=0, 400); };
    const onLookaway = () => { intent.lookaway = 1; setTimeout(()=>intent.lookaway=0, 400); };
    const onFocus = () => { intent.focus = 1; setTimeout(()=>intent.focus=0, 300); };
    window.addEventListener('porsche-peek', onPeek);
    window.addEventListener('porsche-lookaway', onLookaway);
    window.addEventListener('porsche-focus', onFocus);
    return () => {
      window.removeEventListener('porsche-launch', handleLaunch);
      window.removeEventListener('porsche-peek', onPeek);
      window.removeEventListener('porsche-lookaway', onLookaway);
      window.removeEventListener('porsche-focus', onFocus);
    };
  }, []);
  // camera shake during launch
  const CameraShake = () => {
    const { camera, clock } = useThree();
    useFrame(() => {
      if (launch) {
        const t = clock.getElapsedTime()*60;
        camera.position.x += (Math.sin(t*0.7))*0.01;
        camera.position.y += (Math.cos(t*0.8))*0.008;
      }
    });
    return null;
  };
  return (
    <div className={`porsche-canvas ${layoutSide==='left' ? 'left' : 'right'}`}>
      <Canvas shadows camera={{ position: [layoutSide==='left' ? 3 : -3, 1, 5], fov: 60 }} dpr={[1, 1.75]}>
        <ambientLight intensity={0.7} />
        <directionalLight position={[2,3,1]} intensity={1.0} castShadow />
        <Environment preset="city" />
        <PorscheModel targetRef={targetRef} layoutSide={layoutSide} launchState={launchState} intent={intent} />
        <ReflectionFloor />
        <Sparkles count={30} speed={0.2} opacity={0.3} scale={[8,2,2]} position={[0,0.2,0]} color={layoutSide==='left' ? '#0ff' : '#fa0'} />
        <Stars radius={80} depth={30} count={800} factor={2} saturation={0} fade speed={0.5} />
        <CursorTarget ref={targetRef} />
        <OrbitControls enableZoom={false} enablePan={false} maxPolarAngle={Math.PI/2.4} minPolarAngle={Math.PI/3} />
        <CameraShake />
      </Canvas>
      <AnimatePresence>
        {launch && (
          <motion.div className="motion-blur"
            initial={{ opacity: 0 }}
            animate={{ opacity: 0.9 }}
            exit={{ opacity: 0 }}
            transition={{ duration: 0.3 }}
          />
        )}
      </AnimatePresence>
    </div>
  );
}

function SparksGuide({ selector }) {
  // Lightweight 2D guide sparks that flow toward a button
  useEffect(() => {
    const btn = document.querySelector(selector);
    if (!btn) return;
    const canvas = document.createElement('canvas');
    canvas.className = 'porsche-sparks';
    document.body.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    let raf;
    const res = () => { canvas.width = window.innerWidth; canvas.height = window.innerHeight; };
    res();
    window.addEventListener('resize', res);
    const P = new Array(60).fill(0).map(() => ({ x: Math.random()*canvas.width, y: Math.random()*canvas.height, vx: 0, vy: 0 }));
    const step = () => {
      ctx.clearRect(0,0,canvas.width,canvas.height);
      const rect = btn.getBoundingClientRect();
      const tx = rect.left + rect.width/2;
      const ty = rect.top + rect.height/2;
      P.forEach(p => {
        const dx = tx - p.x; const dy = ty - p.y; const d = Math.hypot(dx,dy)+1e-3;
        p.vx += (dx/d) * 0.4; p.vy += (dy/d) * 0.4;
        p.vx *= 0.92; p.vy *= 0.92; p.x += p.vx; p.y += p.vy;
        ctx.beginPath(); ctx.arc(p.x, p.y, 1.2, 0, Math.PI*2);
        ctx.fillStyle = 'rgba(0,200,255,0.6)'; ctx.fill();
      });
      raf = requestAnimationFrame(step);
    };
    raf = requestAnimationFrame(step);
    return () => { cancelAnimationFrame(raf); window.removeEventListener('resize', res); canvas.remove(); };
  }, [selector]);
  return null;
}

function attachInteractions(page) {
  // Headlight peek on password toggle
  const passwordInput = document.getElementById('password');
  const toggleBtn = document.getElementById('togglePassword');
  if (toggleBtn && passwordInput) {
    toggleBtn.addEventListener('click', (e) => {
      e.preventDefault();
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      const evt = new CustomEvent(type === 'text' ? 'porsche-peek' : 'porsche-lookaway');
      window.dispatchEvent(evt);
    });
  }
  // Field focus tracking: dispatch pointer moves based on caret location lightly handled by cursor pointer already
  const inputs = document.querySelectorAll('input');
  inputs.forEach(inp => {
    inp.addEventListener('focus', () => {
      // small nudge effect
      window.dispatchEvent(new CustomEvent('porsche-focus'));
    });
  });
  // Hover blink on switch link
  const switchSelector = page === 'login' ? 'a[href*="register"]' : 'a[href*="login"]';
  const switchLink = document.querySelector(switchSelector);
  if (switchLink) {
    switchLink.addEventListener('mouseenter', () => window.dispatchEvent(new CustomEvent('porsche-blink')));
    switchLink.addEventListener('click', (e) => {
      e.preventDefault();
      window.dispatchEvent(new CustomEvent('porsche-launch'));
      setTimeout(() => { window.location.href = switchLink.getAttribute('href'); }, 1200);
    });
  }
}

function Mount() {
  const page = document.body.dataset.page; // 'login' | 'register'
  const layoutSide = page === 'login' ? 'left' : 'right';
  useEffect(() => {
    attachInteractions(page);
  }, [page]);

  return (
    <ErrorBoundary>
      <Scene layoutSide={layoutSide} />
      <SparksGuide selector={page === 'login' ? 'a[href*="register"]' : 'a[href*="login"]'} />
    </ErrorBoundary>
  );
}

function bootstrap() {
  console.log('🚀 Porsche UI Bootstrap starting...');
  console.log('📍 Page:', document.body.dataset.page);
  
  // Create mount if not present
  let mount = document.getElementById('porsche-scene-root');
  if (!mount) {
    console.warn('⚠️ Mount point not found, creating...');
    mount = document.createElement('div');
    mount.id = 'porsche-scene-root';
    document.body.appendChild(mount);
  } else {
    console.log('✅ Mount point found:', mount);
  }
  
  try {
    const root = createRoot(mount);
    root.render(<Mount />);
    console.log('✅ React mounted successfully!');
  } catch (error) {
    console.error('❌ Failed to mount React:', error);
  }
}

// Auto-bootstrap when included
if (typeof window !== 'undefined') {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootstrap);
  } else {
    bootstrap();
  }
}

// Preload model for performance
try {
  useGLTF.preload(MODEL_URL);
  console.log('📦 Model preload started');
} catch (e) {
  console.warn('⚠️ Model preload failed:', e);
}
