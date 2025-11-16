import React, { useState, useEffect } from 'react';
import { motion, AnimatePresence } from 'framer-motion';

// Typing Effect Component - Simple & Stable
const TypingText = ({ text, onComplete }) => {
    const [displayText, setDisplayText] = useState('');
    const [showCursor, setShowCursor] = useState(true);
    const [isComplete, setIsComplete] = useState(false);

    useEffect(() => {
        setDisplayText('');
        setIsComplete(false);
        let currentIndex = 0;
        
        const typingInterval = setInterval(() => {
            if (currentIndex < text.length) {
                setDisplayText(text.substring(0, currentIndex + 1));
                currentIndex++;
            } else {
                clearInterval(typingInterval);
                // Extended timing for form to stay black until circle releases
        setTimeout(() => {
                    setIsComplete(true);
                    if (onComplete) onComplete();
                }, 300);
            }
        }, 100); // 100ms per character

        return () => clearInterval(typingInterval);
    }, [text]);

    useEffect(() => {
        const cursorInterval = setInterval(() => {
            setShowCursor(prev => !prev);
        }, 530);

        return () => clearInterval(cursorInterval);
    }, []);

    return (
        <span className="inline-flex items-center">
            <span>{displayText}</span>
            {!isComplete && (
                <span 
                    className="inline-block w-0.5 h-8 bg-gray-900 ml-1"
                    style={{ opacity: showCursor ? 1 : 0, transition: 'opacity 0.1s' }}
                />
            )}
        </span>
    );
};

// Aerodynamic Flow Component - Wave Style (Full Screen)
const AerodynamicFlow = ({ direction, mode }) => {
    // More flow lines for richer effect
    const flowLines = [
        { delay: 0, duration: 4, amplitude: 25, frequency: 3 },
        { delay: 0.3, duration: 4.2, amplitude: 30, frequency: 3.5 },
        { delay: 0.6, duration: 4.4, amplitude: 20, frequency: 2.8 },
        { delay: 0.9, duration: 4.1, amplitude: 28, frequency: 3.2 },
        { delay: 1.2, duration: 4.3, amplitude: 22, frequency: 3.8 },
        { delay: 1.5, duration: 4.5, amplitude: 32, frequency: 3.3 },
        { delay: 1.8, duration: 4.2, amplitude: 26, frequency: 3.6 },
        { delay: 2.1, duration: 4.4, amplitude: 24, frequency: 2.9 },
    ];

    const isLeftToRight = direction === 'left-to-right';

    return (
        <div className="absolute inset-0 pointer-events-none overflow-hidden z-15">
            <svg className="absolute inset-0 w-full h-full" style={{ filter: 'blur(0.5px)' }}>
                <defs>
                    <linearGradient id={`flowGradient-${direction}`} x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stopColor="rgba(6, 182, 212, 0)" />
                        <stop offset="20%" stopColor="rgba(6, 182, 212, 0.5)" />
                        <stop offset="50%" stopColor="rgba(59, 130, 246, 0.7)" />
                        <stop offset="80%" stopColor="rgba(147, 51, 234, 0.5)" />
                        <stop offset="100%" stopColor="rgba(147, 51, 234, 0)" />
                    </linearGradient>
                </defs>

                {flowLines.map((line, index) => {
                    // Full screen wave from left to right (or vice versa)
                    const startX = isLeftToRight ? -200 : window.innerWidth + 200;
                    const endX = isLeftToRight ? window.innerWidth + 200 : -200;
                    
                    // Vertical offset for each line to create surrounding effect around text area
                    const verticalOffset = (index - flowLines.length / 2) * 10;
                    const centerY = window.innerHeight / 2 + verticalOffset;
                    
                    // Create smooth sine wave path across full screen
                    const segments = 40; // More segments for smoother waves
                    let pathD = `M ${startX} ${centerY}`;
                    
                    for (let i = 1; i <= segments; i++) {
                        const x = startX + ((endX - startX) / segments) * i;
                        const progress = i / segments;
                        // Smooth sine wave
                        const y = centerY + Math.sin(progress * Math.PI * line.frequency) * line.amplitude;
                        
                        if (i === 1) {
                            pathD += ` L ${x} ${y}`;
                        } else {
                            // Use quadratic curves for smooth waves
                            const prevX = startX + ((endX - startX) / segments) * (i - 1);
                            const prevProgress = (i - 1) / segments;
                            const prevY = centerY + Math.sin(prevProgress * Math.PI * line.frequency) * line.amplitude;
                            const cpX = (prevX + x) / 2;
                            const cpY = (prevY + y) / 2;
                            pathD += ` Q ${cpX} ${cpY}, ${x} ${y}`;
                        }
                    }

                    return (
                        <motion.path
                            key={`flow-${direction}-${index}`}
                            d={pathD}
                            stroke={`url(#flowGradient-${direction})`}
                            strokeWidth="2"
                            fill="none"
                            strokeLinecap="round"
                            initial={{ 
                                pathLength: 0,
                                opacity: 0,
                            }}
                            animate={{
                                pathLength: [0, 1, 1, 0],
                                opacity: [0, 0.7, 0.7, 0],
                            }}
                            transition={{
                                duration: line.duration,
                                delay: line.delay,
                                ease: [0.45, 0.05, 0.55, 0.95], // Smooth easing for waves
                                times: [0, 0.3, 0.7, 1],
                                repeat: Infinity,
                                repeatDelay: 0.3,
                            }}
                            style={{
                                filter: 'drop-shadow(0 0 8px rgba(6, 182, 212, 0.3))',
                            }}
                        />
                    );
                })}
            </svg>

            {/* Particle effects along the waves */}
            {flowLines.slice(0, 3).map((line, index) => {
                const verticalOffset = (index - 1) * 15;
                return (
                    <motion.div
                        key={`particle-${direction}-${index}`}
                        className="absolute w-1.5 h-1.5 rounded-full bg-cyan-400"
                        style={{
                            top: `${50 + (verticalOffset / window.innerHeight * 100)}%`,
                            left: isLeftToRight ? '-10px' : 'calc(100% + 10px)',
                            boxShadow: '0 0 12px rgba(6, 182, 212, 0.9), 0 0 24px rgba(6, 182, 212, 0.5)',
                        }}
                        initial={{ 
                            x: 0,
                            opacity: 0,
                            scale: 0,
                        }}
                        animate={{
                            x: isLeftToRight ? window.innerWidth + 20 : -(window.innerWidth + 20),
                            y: [0, Math.sin(Math.PI * 0.5) * line.amplitude, 0, -Math.sin(Math.PI * 0.5) * line.amplitude, 0],
                            opacity: [0, 1, 1, 0],
                            scale: [0, 1.5, 1.5, 0],
                        }}
                        transition={{
                            duration: line.duration,
                            delay: line.delay + 0.2,
                            ease: [0.45, 0.05, 0.55, 0.95],
                            repeat: Infinity,
                            repeatDelay: 0.3,
                        }}
                    />
                );
            })}
        </div>
    );
};

// Button Glow Effect Component
const ButtonGlowEffect = ({ isActive, direction }) => {
    return (
        <motion.div
            className="absolute inset-0 rounded-xl pointer-events-none"
            initial={{ opacity: 0 }}
            animate={isActive ? {
                opacity: [0, 0.6, 0],
                boxShadow: [
                    '0 0 0px rgba(6, 182, 212, 0)',
                    '0 0 30px rgba(6, 182, 212, 0.6), 0 0 60px rgba(59, 130, 246, 0.4)',
                    '0 0 0px rgba(6, 182, 212, 0)',
                ],
            } : {
                opacity: 0,
            }}
            transition={{
                duration: 1.5,
                delay: 0.3,
                ease: [0.65, 0, 0.35, 1],
            }}
        />
    );
};

export default function AuthPortal() {
    const [mode, setMode] = useState('login'); // 'login' or 'register'
    const [isTransitioning, setIsTransitioning] = useState(false);
    const [showFlow, setShowFlow] = useState(true);
    const [flowDirection, setFlowDirection] = useState('left-to-right');
    const [typingComplete, setTypingComplete] = useState(false);
    const [showLoginPassword, setShowLoginPassword] = useState(false);
    const [showRegisterPassword, setShowRegisterPassword] = useState(false);
    const [showConfirmPassword, setShowConfirmPassword] = useState(false);
    const [captchaVerified, setCaptchaVerified] = useState(false);
    const [sliderPosition, setSliderPosition] = useState(0);
    const [isDragging, setIsDragging] = useState(false);
    const [targetPosition, setTargetPosition] = useState(65); // Random target
    const [attempts, setAttempts] = useState(0);
    const [completionCount, setCompletionCount] = useState(0); // Track successful completions
    const containerRef = React.useRef(null);
    const [containerWidth, setContainerWidth] = React.useState(400); // Default value
    const buttonWidth = 64; // w-16 = 64px
    const [isMoonHovered, setIsMoonHovered] = useState(false); // Moon hover state

    // Calculate container width once on mount and mode change
    useEffect(() => {
        if (containerRef.current) {
            const width = containerRef.current.offsetWidth;
            setContainerWidth(width);
            console.log(`📏 Container width set to: ${width}px`);
        }
    }, [mode]); // Recalculate on mode change

    // Generate random target position on mount and mode change
    useEffect(() => {
        // Generate random position between 55-90%
        const randomPos = Math.floor(Math.random() * 35) + 55;
        setTargetPosition(randomPos);
    }, []);

    // Update flow direction based on mode
    useEffect(() => {
        if (mode === 'login') {
            setFlowDirection('left-to-right');
        } else {
            setFlowDirection('right-to-left');
        }
        // Reset typing animation and captcha when mode changes
        setTypingComplete(false);
        setCaptchaVerified(false);
        setSliderPosition(0);
        setAttempts(0);
        setCompletionCount(0); // Reset completion count
        // Generate new random target (55-90%)
        const randomPos = Math.floor(Math.random() * 35) + 55;
        setTargetPosition(randomPos);
    }, [mode]);

    const switchMode = () => {
        if (isTransitioning) return;
        setIsTransitioning(true);
        
        // Wait for full transition to complete
        // Extended timing for form to stay black until circle releases
        setTimeout(() => {
            setMode(mode === 'login' ? 'register' : 'login');
            // Extended timing for form to stay black until circle releases
        setTimeout(() => {
                setIsTransitioning(false);
            }, 700);
        }, 500);
    };

    const porscheEasing = [0.77, 0, 0.175, 1];

    return (
        <div className="relative w-full h-screen overflow-hidden bg-black">
            {/* Aerodynamic Flow Animation */}
            <AerodynamicFlow direction={flowDirection} mode={mode} />
            
            {/* Bokeh Particles Background */}
            <div className="absolute inset-0 overflow-hidden pointer-events-none">
                {[...Array(25)].map((_, i) => (
                    <motion.div
                        key={i}
                        className="absolute rounded-full"
                        style={{
                            width: Math.random() * 8 + 3 + 'px',
                            height: Math.random() * 8 + 3 + 'px',
                            top: Math.random() * 100 + '%',
                            left: Math.random() * 100 + '%',
                            background: `radial-gradient(circle, rgba(255,255,255,${ Math.random() * 0.3 + 0.1}) 0%, transparent 70%)`,
                        }}
                        animate={{
                            x: mode === 'login' ? [0, -40, 0] : [0, 40, 0],
                            y: [0, -30, 0],
                            scale: [1, 1.2, 1],
                            opacity: [0.15, 0.25, 0.15],
                        }}
                        transition={{
                            duration: Math.random() * 4 + 5,
                            repeat: Infinity,
                            ease: "easeInOut",
                            delay: Math.random() * 2,
                        }}
                    />
                ))}
            </div>

            {/* Perfect Half-Moon Circle - Semicircle Shape that EXPANDS */}
            <motion.div
                className="absolute top-0 h-full flex items-center justify-center z-10"
                style={{
                    width: isTransitioning ? '100vw' : '50vw',
                }}
                animate={{
                    left: isTransitioning 
                        ? '0%' 
                        : (mode === 'login' ? '0%' : '50%'),
                    width: isTransitioning ? '100vw' : '50vw',
                }}
                transition={{ 
                    duration: isTransitioning ? 0.5 : 0.6, 
                    ease: porscheEasing,
                    delay: isTransitioning ? 0 : 0.5
                }}
                onMouseEnter={() => !isTransitioning && setIsMoonHovered(true)}
                onMouseLeave={() => setIsMoonHovered(false)}
            >
                <motion.div
                    className="relative w-full h-full bg-gradient-to-br from-white to-gray-50 shadow-[0_20px_80px_rgba(0,0,0,0.15)] flex items-center justify-center overflow-hidden"
                    animate={{
                        borderRadius: isTransitioning 
                            ? '0%'  // Full rectangle when transitioning
                            : (mode === 'login' 
                                ? '0% 100% 100% 0%'  // Left semicircle
                                : '100% 0% 0% 100%'  // Right semicircle
                            )
                    }}
                    transition={{ 
                        duration: isTransitioning ? 0.5 : 0.6, 
                        ease: porscheEasing,
                        delay: isTransitioning ? 0 : 0.5
                    }}
                >
                    {/* Moon Texture Overlay - Subtle Craters */}
                    <motion.div 
                        className="absolute inset-0 pointer-events-none"
                        style={{
                            background: `
                                radial-gradient(circle at 30% 30%, rgba(200, 200, 200, 0.15) 0%, transparent 8%),
                                radial-gradient(circle at 70% 25%, rgba(180, 180, 180, 0.12) 0%, transparent 6%),
                                radial-gradient(circle at 45% 60%, rgba(190, 190, 190, 0.1) 0%, transparent 10%),
                                radial-gradient(circle at 65% 70%, rgba(185, 185, 185, 0.13) 0%, transparent 7%),
                                radial-gradient(circle at 25% 75%, rgba(195, 195, 195, 0.11) 0%, transparent 9%),
                                radial-gradient(circle at 80% 50%, rgba(175, 175, 175, 0.14) 0%, transparent 5%),
                                radial-gradient(circle at 50% 35%, rgba(188, 188, 188, 0.09) 0%, transparent 12%),
                                radial-gradient(circle at 35% 85%, rgba(192, 192, 192, 0.1) 0%, transparent 8%),
                                radial-gradient(ellipse at 50% 50%, rgba(240, 240, 245, 0.3) 0%, rgba(255, 255, 255, 0) 70%)
                            `,
                            mixBlendMode: 'multiply',
                            opacity: isMoonHovered ? 0.8 : 0.3,
                            transition: 'opacity 0.8s ease-in-out',
                        }}
                        animate={{
                            borderRadius: isTransitioning 
                                ? '0%'
                                : (mode === 'login' 
                                    ? '0% 100% 100% 0%'
                                    : '100% 0% 0% 100%'
                                )
                        }}
                        transition={{ 
                            duration: isTransitioning ? 0.5 : 0.6, 
                            ease: porscheEasing,
                            delay: isTransitioning ? 0 : 0.5
                        }}
                    />

                    {/* Moonlight Glow Effect - Shines toward the form */}
                    <AnimatePresence>
                        {isMoonHovered && !isTransitioning && (
                            <>
                                {/* Main Moonlight Beam */}
                                <motion.div
                                    initial={{ opacity: 0, scale: 0.8 }}
                                    animate={{ 
                                        opacity: [0, 0.6, 0.5, 0.6],
                                        scale: [0.8, 1.1, 1, 1.1],
                                    }}
                                    exit={{ opacity: 0, scale: 0.8 }}
                                    transition={{ 
                                        duration: 0.8,
                                        ease: "easeInOut",
                                        opacity: {
                                            duration: 0.8,
                                            repeat: Infinity,
                                            repeatType: "reverse"
                                        },
                                        scale: {
                                            duration: 2,
                                            repeat: Infinity,
                                            repeatType: "reverse"
                                        }
                                    }}
                                    className="absolute pointer-events-none z-50"
                                    style={{
                                        top: '50%',
                                        right: mode === 'login' ? '-10%' : 'auto',
                                        left: mode === 'login' ? 'auto' : '-10%',
                                        transform: 'translateY(-50%)',
                                        width: '120%',
                                        height: '80%',
                                        background: mode === 'login' 
                                            ? `radial-gradient(ellipse 100% 80% at 0% 50%, 
                                                rgba(120, 190, 255, 0.4) 0%, 
                                                rgba(100, 180, 255, 0.3) 20%,
                                                rgba(80, 170, 255, 0.2) 40%,
                                                rgba(60, 160, 255, 0.1) 60%,
                                                transparent 100%)`
                                            : `radial-gradient(ellipse 100% 80% at 100% 50%, 
                                                rgba(120, 190, 255, 0.4) 0%, 
                                                rgba(100, 180, 255, 0.3) 20%,
                                                rgba(80, 170, 255, 0.2) 40%,
                                                rgba(60, 160, 255, 0.1) 60%,
                                                transparent 100%)`,
                                        filter: 'blur(40px)',
                                        mixBlendMode: 'screen',
                                    }}
                                />

                                {/* Secondary Glow Layer - Softer */}
                                <motion.div
                                    initial={{ opacity: 0 }}
                                    animate={{ 
                                        opacity: [0, 0.4, 0.3, 0.4],
                                    }}
                                    exit={{ opacity: 0 }}
                                    transition={{ 
                                        duration: 1.2,
                                        repeat: Infinity,
                                        repeatType: "reverse",
                                        ease: "easeInOut"
                                    }}
                                    className="absolute pointer-events-none z-50"
                                    style={{
                                        top: '50%',
                                        right: mode === 'login' ? '-5%' : 'auto',
                                        left: mode === 'login' ? 'auto' : '-5%',
                                        transform: 'translateY(-50%)',
                                        width: '100%',
                                        height: '60%',
                                        background: mode === 'login' 
                                            ? `radial-gradient(ellipse 90% 70% at 0% 50%, 
                                                rgba(150, 210, 255, 0.3) 0%, 
                                                rgba(130, 200, 255, 0.2) 30%,
                                                transparent 70%)`
                                            : `radial-gradient(ellipse 90% 70% at 100% 50%, 
                                                rgba(150, 210, 255, 0.3) 0%, 
                                                rgba(130, 200, 255, 0.2) 30%,
                                                transparent 70%)`,
                                        filter: 'blur(60px)',
                                        mixBlendMode: 'screen',
                                    }}
                                />

                                {/* Spotlight Effect - Sharp Light */}
                                <motion.div
                                    initial={{ opacity: 0 }}
                                    animate={{ 
                                        opacity: [0, 0.5, 0.4, 0.5],
                                        scale: [1, 1.05, 1, 1.05],
                                    }}
                                    exit={{ opacity: 0 }}
                                    transition={{ 
                                        duration: 1.5,
                                        repeat: Infinity,
                                        repeatType: "reverse",
                                        ease: "easeInOut"
                                    }}
                                    className="absolute pointer-events-none z-50"
                                    style={{
                                        top: '50%',
                                        right: mode === 'login' ? '0%' : 'auto',
                                        left: mode === 'login' ? 'auto' : '0%',
                                        transform: 'translateY(-50%)',
                                        width: '80%',
                                        height: '50%',
                                        background: mode === 'login' 
                                            ? `linear-gradient(to right, 
                                                rgba(180, 220, 255, 0.35) 0%, 
                                                rgba(140, 200, 255, 0.25) 25%,
                                                rgba(100, 180, 255, 0.15) 50%,
                                                transparent 100%)`
                                            : `linear-gradient(to left, 
                                                rgba(180, 220, 255, 0.35) 0%, 
                                                rgba(140, 200, 255, 0.25) 25%,
                                                rgba(100, 180, 255, 0.15) 50%,
                                                transparent 100%)`,
                                        filter: 'blur(30px)',
                                        mixBlendMode: 'screen',
                                    }}
                                />

                                {/* Orbiting Light Particles */}
                                {[...Array(8)].map((_, i) => {
                                    const angle = (i / 8) * 360;
                                    return (
                                        <motion.div
                                            key={`orbit-${i}`}
                                            initial={{ opacity: 0 }}
                                            animate={{ 
                                                opacity: [0, 0.8, 0],
                                                rotate: [angle, angle + 360],
                                            }}
                                            exit={{ opacity: 0 }}
                                            transition={{ 
                                                opacity: {
                                                    duration: 2,
                                                    repeat: Infinity,
                                                    delay: i * 0.2,
                                                },
                                                rotate: {
                                                    duration: 8,
                                                    repeat: Infinity,
                                                    ease: "linear",
                                                    delay: i * 0.1,
                                                }
                                            }}
                                            className="absolute pointer-events-none z-40"
                                            style={{
                                                top: '50%',
                                                left: '50%',
                                                width: '4px',
                                                height: '4px',
                                                marginLeft: '-2px',
                                                marginTop: '-2px',
                                            }}
                                        >
                                            <div 
                                                className="absolute rounded-full"
                                                style={{
                                                    width: '6px',
                                                    height: '6px',
                                                    background: 'rgba(120, 190, 255, 0.9)',
                                                    boxShadow: '0 0 12px rgba(120, 190, 255, 0.8), 0 0 24px rgba(100, 180, 255, 0.6)',
                                                    transform: mode === 'login' 
                                                        ? 'translateX(45vw) translateY(0)' 
                                                        : 'translateX(-45vw) translateY(0)',
                                                }}
                                            />
                                        </motion.div>
                                    );
                                })}

                                {/* Shimmering Edge Effect */}
                                <motion.div
                                    initial={{ opacity: 0 }}
                                    animate={{ 
                                        opacity: [0, 0.6, 0.4, 0.6],
                                    }}
                                    exit={{ opacity: 0 }}
                                    transition={{ 
                                        duration: 1.8,
                                        repeat: Infinity,
                                        repeatType: "reverse",
                                        ease: "easeInOut"
                                    }}
                                    className="absolute inset-0 pointer-events-none z-30"
                                    style={{
                                        background: mode === 'login'
                                            ? `radial-gradient(ellipse at 100% 50%, 
                                                rgba(120, 190, 255, 0.25) 0%, 
                                                transparent 50%)`
                                            : `radial-gradient(ellipse at 0% 50%, 
                                                rgba(120, 190, 255, 0.25) 0%, 
                                                transparent 50%)`,
                                        filter: 'blur(20px)',
                                        borderRadius: isTransitioning 
                                            ? '0%'
                                            : (mode === 'login' 
                                                ? '0% 100% 100% 0%'
                                                : '100% 0% 0% 100%'
                                            ),
                                    }}
                                />

                                {/* Atmospheric Glow Around Moon */}
                                <motion.div
                                    initial={{ opacity: 0, scale: 0.9 }}
                                    animate={{ 
                                        opacity: [0, 0.3, 0.2, 0.3],
                                        scale: [0.9, 1.05, 1, 1.05],
                                    }}
                                    exit={{ opacity: 0, scale: 0.9 }}
                                    transition={{ 
                                        duration: 2.5,
                                        repeat: Infinity,
                                        repeatType: "reverse",
                                        ease: "easeInOut"
                                    }}
                                    className="absolute inset-0 pointer-events-none z-20"
                                    style={{
                                        background: `radial-gradient(ellipse at center, 
                                            rgba(180, 220, 255, 0.15) 0%, 
                                            rgba(140, 200, 255, 0.1) 30%,
                                            transparent 70%)`,
                                        filter: 'blur(50px)',
                                        borderRadius: isTransitioning 
                                            ? '0%'
                                            : (mode === 'login' 
                                                ? '0% 100% 100% 0%'
                                                : '100% 0% 0% 100%'
                                            ),
                                    }}
                                />
                            </>
                        )}
                    </AnimatePresence>

                    {/* Gradient overlay for depth */}
                    <div className="absolute inset-0 bg-gradient-to-br from-gray-100/30 to-transparent pointer-events-none" />
                    
                    {/* Circle Content */}
                    <div className="relative z-30 text-center px-16 max-w-md">
                        <AnimatePresence mode="wait">
                            <motion.div
                                key={mode}
                                initial={{ opacity: 0, x: mode === 'login' ? 800 : -800 }}
                                animate={{ opacity: 1, x: 0 }}
                                exit={{ opacity: 0, x: mode === 'login' ? -800 : 800 }}
                                transition={{ duration: 0.6, ease: porscheEasing }}
                                className="relative z-30"
                            >
                                <motion.h1 
                                    className="text-5xl font-bold text-gray-900 mb-3 tracking-tight relative z-30 whitespace-nowrap"
                                    animate={typingComplete ? {
                                        scale: [1, 1.05, 1],
                                        textShadow: [
                                            '0 0 0px rgba(0, 0, 0, 0)',
                                            '0 0 20px rgba(6, 182, 212, 0.6), 0 0 40px rgba(59, 130, 246, 0.3)',
                                            '0 0 0px rgba(0, 0, 0, 0)',
                                        ],
                                    } : {}}
                                    transition={{
                                        duration: 2,
                                        repeat: Infinity,
                                        ease: "easeInOut"
                                    }}
                                >
                                    <TypingText 
                                        text={mode === 'login' ? 'Hello, Welcome!' : 'Welcome Back!'} 
                                        onComplete={() => setTypingComplete(true)}
                                    />
                                </motion.h1>
                                <motion.p 
                                    className="text-gray-700 text-base mb-10 relative z-30"
                                    animate={typingComplete ? {
                                        y: [0, -5, 0],
                                        opacity: [0.7, 1, 0.7],
                                    } : {}}
                                    transition={{
                                        duration: 2.5,
                                        repeat: Infinity,
                                        ease: "easeInOut",
                                        delay: 0.3
                                    }}
                                >
                                    {mode === 'login' ? "Don't have an account?" : 'Already have an account?'}
                                </motion.p>
                                
                                <div className="relative">
                                    <motion.button
                                        onClick={switchMode}
                                        disabled={isTransitioning}
                                        className="px-14 py-3.5 border-2 border-gray-900 text-gray-900 rounded-xl font-semibold text-base hover:bg-gray-900 hover:text-white transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-xl transform hover:scale-105 relative"
                                        animate={typingComplete ? {
                                            boxShadow: [
                                                '0 4px 6px rgba(0, 0, 0, 0.1)',
                                                '0 0 20px rgba(6, 182, 212, 0.6), 0 0 40px rgba(59, 130, 246, 0.4)',
                                                '0 4px 6px rgba(0, 0, 0, 0.1)',
                                            ],
                                            scale: [1, 1.05, 1],
                                        } : {}}
                                        transition={{
                                            duration: 2,
                                            repeat: Infinity,
                                            ease: "easeInOut"
                                        }}
                                    >
                                        {mode === 'login' ? 'Register' : 'Login'}
                                    </motion.button>
                                </div>
                            </motion.div>
                        </AnimatePresence>
                    </div>
                </motion.div>
            </motion.div>

            {/* Form Container - FULLY TRANSPARENT, positioned on opposite side */}
            <motion.div 
                className="absolute top-0 h-full flex items-center justify-center z-30"
                style={{
                    width: '50vw',
                }}
                animate={{
                    left: mode === 'login' ? '50%' : '0%',
                }}
                transition={{ duration: 1, ease: porscheEasing }}
            >
                <AnimatePresence mode="wait">
                    {mode === 'login' ? (
                        <motion.div
                            key="login-form"
                            initial={{ opacity: 0, x: 800 }}
                            animate={{ opacity: 1, x: 0 }}
                            exit={{ opacity: 0, x: -800 }}
                            transition={{ duration: 0.6, ease: porscheEasing }}
                            className="w-full max-w-md px-8"
                        >
                            {/* Login Form - Transparent card */}
                            <div className={`bg-transparent backdrop-blur-xl rounded-[2rem] p-12 border transition-all duration-500 ${
                                isTransitioning
                                    ? 'bg-black/90 border-gray-800'
                                    : 'border-white/10'
                            }`}>
                                <h2 className={`text-4xl font-bold mb-8 tracking-tight transition-colors duration-500 ${
                                    isTransitioning ? 'text-gray-900' : 'text-white'
                                }`}>
                                    Login
                                </h2>
                                
                                <form method="POST" action="/login" className="space-y-5">
                                    <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content} />
                                    
                                    {/* Username or Email */}
                                    <div>
                                        <label className={`block text-xs font-medium mb-2 uppercase tracking-wider transition-colors duration-500 ${
                                            isTransitioning ? 'text-gray-700' : 'text-cyan-400/80'
                                        }`}>
                                            Username or Email
                                        </label>
                                        <div className="relative group">
                                            <input
                                                type="text"
                                                name="login"
                                                required
                                                autoComplete="off"
                                                className={`w-full px-4 py-3.5 pr-12 rounded-xl focus:outline-none border-2 transition-all duration-300 [&:-webkit-autofill]:!bg-transparent [&:-webkit-autofill]:shadow-[inset_0_0_0_1000px_transparent] ${
                                                    isTransitioning
                                                        ? 'bg-white/95 text-gray-900 placeholder-gray-500 border-gray-300 hover:border-gray-400 focus:border-gray-600 focus:shadow-[0_0_10px_rgba(0,0,0,0.1)]'
                                                        : 'bg-transparent text-white placeholder-white/40 border-white/20 hover:border-cyan-400/50 focus:border-cyan-400 focus:shadow-[0_0_20px_rgba(6,182,212,0.3)]'
                                                }`}
                                                placeholder="Enter username or email"
                                                style={{ backgroundColor: isTransitioning ? 'rgba(255,255,255,0.95) !important' : 'transparent !important' }}
                                            />
                                            <svg className={`absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 transition-colors ${
                                                isTransitioning ? 'text-gray-500 group-hover:text-gray-600' : 'text-white/60 group-hover:text-white'
                                            }`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                    </div>

                                    {/* Password */}
                                    <div>
                                        <label className={`block text-xs font-medium mb-2 uppercase tracking-wider transition-colors duration-500 ${
                                            isTransitioning ? 'text-gray-700' : 'text-cyan-400/80'
                                        }`}>
                                            Password
                                        </label>
                                        <div className="relative group">
                                            <input
                                                type={showLoginPassword ? "text" : "password"}
                                                name="password"
                                                required
                                                autoComplete="off"
                                                className={`w-full px-4 py-3.5 pr-12 rounded-xl focus:outline-none border-2 transition-all duration-300 [&:-webkit-autofill]:!bg-transparent [&:-webkit-autofill]:shadow-[inset_0_0_0_1000px_transparent] ${
                                                    isTransitioning
                                                        ? 'bg-white/95 text-gray-900 placeholder-gray-500 border-gray-300 hover:border-gray-400 focus:border-gray-600 focus:shadow-[0_0_10px_rgba(0,0,0,0.1)]'
                                                        : 'bg-transparent text-white placeholder-white/40 border-white/20 hover:border-cyan-400/50 focus:border-cyan-400 focus:shadow-[0_0_20px_rgba(6,182,212,0.3)]'
                                                }`}
                                                placeholder="Enter password"
                                                style={{ backgroundColor: isTransitioning ? 'rgba(255,255,255,0.95) !important' : 'transparent !important' }}
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setShowLoginPassword(!showLoginPassword)}
                                                className={`absolute right-4 top-1/2 transform -translate-y-1/2 transition-colors focus:outline-none ${
                                                    isTransitioning ? 'text-gray-500 hover:text-gray-600' : 'text-white/60 hover:text-cyan-400'
                                                }`}
                                            >
                                                {showLoginPassword ? (
                                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                                    </svg>
                                                ) : (
                                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                )}
                                            </button>
                                        </div>
                                    </div>

                                    {/* Forgot Password */}
                                    <div className="text-right">
                                        <a href="/forgot-password" className="text-sm text-cyan-400/70 hover:text-cyan-400 transition-colors font-medium">
                                            Forgot Password?
                                        </a>
                                    </div>

                                    {/* Submit Button */}
                                    <button
                                        type="submit"
                                        className={`w-full py-3.5 rounded-xl font-bold shadow-lg mt-2 relative overflow-hidden group transition-all duration-300 hover:scale-[0.98] active:scale-95 ${
                                            isTransitioning
                                                ? 'bg-gray-900 border-2 border-gray-700 text-white hover:bg-gray-800 hover:shadow-[0_0_20px_rgba(0,0,0,0.3)]'
                                                : 'bg-transparent border-2 border-cyan-400 text-cyan-400 hover:shadow-[0_0_30px_rgba(6,182,212,0.5)]'
                                        }`}
                                    >
                                        <span className={`absolute inset-0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out ${
                                            isTransitioning ? 'bg-gray-700' : 'bg-cyan-400'
                                        }`}></span>
                                        <span className={`relative z-10 transition-colors duration-300 ${
                                            isTransitioning ? 'group-hover:text-white' : 'group-hover:text-black'
                                        }`}>
                                            Login
                                        </span>
                                    </button>
                                </form>

                                {/* Social Login */}
                                <div className="mt-8">
                                    <p className={`text-center text-xs mb-4 uppercase tracking-wide transition-colors duration-500 ${
                                        isTransitioning ? 'text-gray-600' : 'text-cyan-400/50'
                                    }`}>
                                        or login with social platforms
                                    </p>
                                    <div className="flex justify-center gap-3">
                                        <motion.button
                                            className={`w-12 h-12 rounded-xl shadow-md flex items-center justify-center text-lg font-bold border-2 transition-all duration-300 ${
                                                isTransitioning
                                                    ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 hover:border-gray-400'
                                                    : 'bg-transparent text-cyan-400 border-cyan-400/30 hover:border-cyan-400'
                                            }`}
                                            whileHover={isTransitioning ? { scale: 1.1, backgroundColor: '#f3f4f6' } : { scale: 1.1, boxShadow: "0 0 20px rgba(6, 182, 212, 0.4)" }}
                                            whileTap={{ scale: 0.95 }}
                                        >
                                            G
                                        </motion.button>
                                        <motion.button
                                            className={`w-12 h-12 rounded-xl shadow-md flex items-center justify-center text-lg font-bold border-2 transition-all duration-300 ${
                                                isTransitioning
                                                    ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 hover:border-gray-400'
                                                    : 'bg-transparent text-cyan-400 border-cyan-400/30 hover:border-cyan-400'
                                            }`}
                                            whileHover={isTransitioning ? { scale: 1.1, backgroundColor: '#f3f4f6' } : { scale: 1.1, boxShadow: "0 0 20px rgba(6, 182, 212, 0.4)" }}
                                            whileTap={{ scale: 0.95 }}
                                        >
                                            f
                                        </motion.button>
                                        <motion.button
                                            className={`w-12 h-12 rounded-xl shadow-md flex items-center justify-center text-lg font-bold border-2 transition-all duration-300 ${
                                                isTransitioning
                                                    ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 hover:border-gray-400'
                                                    : 'bg-transparent text-cyan-400 border-cyan-400/30 hover:border-cyan-400'
                                            }`}
                                            whileHover={isTransitioning ? { scale: 1.1, backgroundColor: '#f3f4f6' } : { scale: 1.1, boxShadow: "0 0 20px rgba(6, 182, 212, 0.4)" }}
                                            whileTap={{ scale: 0.95 }}
                                        >
                                            ⚫
                                        </motion.button>
                                        <motion.button
                                            className={`w-12 h-12 rounded-xl shadow-md flex items-center justify-center text-lg font-bold border-2 transition-all duration-300 ${
                                                isTransitioning
                                                    ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 hover:border-gray-400'
                                                    : 'bg-transparent text-cyan-400 border-cyan-400/30 hover:border-cyan-400'
                                            }`}
                                            whileHover={isTransitioning ? { scale: 1.1, backgroundColor: '#f3f4f6' } : { scale: 1.1, boxShadow: "0 0 20px rgba(6, 182, 212, 0.4)" }}
                                            whileTap={{ scale: 0.95 }}
                                        >
                                            in
                                        </motion.button>
                                    </div>
                                </div>
                            </div>
                        </motion.div>
                    ) : (
                        <motion.div
                            key="register-form"
                            initial={{ opacity: 0, x: -800 }}
                            animate={{ opacity: 1, x: 0 }}
                            exit={{ opacity: 0, x: 800 }}
                            transition={{ duration: 0.6, ease: porscheEasing }}
                            className="w-full max-w-md px-8"
                        >
                            {/* Register Form - Transparent card */}
                            <div className={`bg-transparent backdrop-blur-xl rounded-[2rem] p-12 border transition-all duration-500 ${
                                isTransitioning
                                    ? 'bg-black/90 border-gray-800'
                                    : 'border-white/10'
                            }`}>
                                <h2 className={`text-4xl font-bold mb-8 tracking-tight transition-colors duration-500 ${
                                    isTransitioning ? 'text-gray-900' : 'text-white'
                                }`}>
                                    Registration
                                </h2>
                                
                                <form method="POST" action="/register" className="space-y-5">
                                    <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content} />
                                    
                                    {/* Name */}
                                    <div>
                                        <label className={`block text-xs font-medium mb-2 uppercase tracking-wider transition-colors duration-500 ${
                                            isTransitioning ? 'text-gray-700' : 'text-cyan-400/80'
                                        }`}>
                                            Name
                                        </label>
                                        <div className="relative group">
                                            <input
                                                type="text"
                                                name="name"
                                                required
                                                autoComplete="off"
                                                className={`w-full px-4 py-3.5 pr-12 rounded-xl focus:outline-none border-2 transition-all duration-300 [&:-webkit-autofill]:!bg-transparent [&:-webkit-autofill]:shadow-[inset_0_0_0_1000px_transparent] ${
                                                    isTransitioning
                                                        ? 'bg-white/95 text-gray-900 placeholder-gray-500 border-gray-300 hover:border-gray-400 focus:border-gray-600 focus:shadow-[0_0_10px_rgba(0,0,0,0.1)]'
                                                        : 'bg-transparent text-white placeholder-white/40 border-white/20 hover:border-cyan-400/50 focus:border-cyan-400 focus:shadow-[0_0_20px_rgba(6,182,212,0.3)]'
                                                }`}
                                                placeholder="Enter your name"
                                                style={{ backgroundColor: isTransitioning ? 'rgba(255,255,255,0.95) !important' : 'transparent !important' }}
                                            />
                                            <svg className={`absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 transition-colors ${
                                                isTransitioning ? 'text-gray-500 group-hover:text-gray-600' : 'text-white/60 group-hover:text-white'
                                            }`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                    </div>

                                    {/* Username */}
                                    <div>
                                        <label className={`block text-xs font-medium mb-2 uppercase tracking-wider transition-colors duration-500 ${
                                            isTransitioning ? 'text-gray-700' : 'text-cyan-400/80'
                                        }`}>
                                            Username
                                        </label>
                                        <div className="relative group">
                                            <input
                                                type="text"
                                                name="username"
                                                required
                                                autoComplete="off"
                                                className={`w-full px-4 py-3.5 pr-12 rounded-xl focus:outline-none border-2 transition-all duration-300 [&:-webkit-autofill]:!bg-transparent [&:-webkit-autofill]:shadow-[inset_0_0_0_1000px_transparent] ${
                                                    isTransitioning
                                                        ? 'bg-white/95 text-gray-900 placeholder-gray-500 border-gray-300 hover:border-gray-400 focus:border-gray-600 focus:shadow-[0_0_10px_rgba(0,0,0,0.1)]'
                                                        : 'bg-transparent text-white placeholder-white/40 border-white/20 hover:border-cyan-400/50 focus:border-cyan-400 focus:shadow-[0_0_20px_rgba(6,182,212,0.3)]'
                                                }`}
                                                placeholder="Enter username"
                                                style={{ backgroundColor: isTransitioning ? 'rgba(255,255,255,0.95) !important' : 'transparent !important' }}
                                            />
                                            <svg className={`absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 transition-colors ${
                                                isTransitioning ? 'text-gray-500 group-hover:text-gray-600' : 'text-white/60 group-hover:text-white'
                                            }`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                    </div>

                                    {/* Email */}
                                    <div>
                                        <label className={`block text-xs font-medium mb-2 uppercase tracking-wider transition-colors duration-500 ${
                                            isTransitioning ? 'text-gray-700' : 'text-cyan-400/80'
                                        }`}>
                                            Email
                                        </label>
                                        <div className="relative group">
                                            <input
                                                type="email"
                                                name="email"
                                                required
                                                autoComplete="off"
                                                className={`w-full px-4 py-3.5 pr-12 rounded-xl focus:outline-none border-2 transition-all duration-300 [&:-webkit-autofill]:!bg-transparent [&:-webkit-autofill]:shadow-[inset_0_0_0_1000px_transparent] ${
                                                    isTransitioning
                                                        ? 'bg-white/95 text-gray-900 placeholder-gray-500 border-gray-300 hover:border-gray-400 focus:border-gray-600 focus:shadow-[0_0_10px_rgba(0,0,0,0.1)]'
                                                        : 'bg-transparent text-white placeholder-white/40 border-white/20 hover:border-cyan-400/50 focus:border-cyan-400 focus:shadow-[0_0_20px_rgba(6,182,212,0.3)]'
                                                }`}
                                                placeholder="Enter email"
                                                style={{ backgroundColor: isTransitioning ? 'rgba(255,255,255,0.95) !important' : 'transparent !important' }}
                                            />
                                            <svg className={`absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 transition-colors ${
                                                isTransitioning ? 'text-gray-500 group-hover:text-gray-600' : 'text-white/60 group-hover:text-white'
                                            }`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    </div>

                                    {/* Password */}
                                    <div>
                                        <label className={`block text-xs font-medium mb-2 uppercase tracking-wider transition-colors duration-500 ${
                                            isTransitioning ? 'text-gray-700' : 'text-cyan-400/80'
                                        }`}>
                                            Password
                                        </label>
                                        <div className="relative group">
                                            <input
                                                type={showRegisterPassword ? "text" : "password"}
                                                name="password"
                                                required
                                                autoComplete="off"
                                                className={`w-full px-4 py-3.5 pr-12 rounded-xl focus:outline-none border-2 transition-all duration-300 [&:-webkit-autofill]:!bg-transparent [&:-webkit-autofill]:shadow-[inset_0_0_0_1000px_transparent] ${
                                                    isTransitioning
                                                        ? 'bg-white/95 text-gray-900 placeholder-gray-500 border-gray-300 hover:border-gray-400 focus:border-gray-600 focus:shadow-[0_0_10px_rgba(0,0,0,0.1)]'
                                                        : 'bg-transparent text-white placeholder-white/40 border-white/20 hover:border-cyan-400/50 focus:border-cyan-400 focus:shadow-[0_0_20px_rgba(6,182,212,0.3)]'
                                                }`}
                                                placeholder="Enter password"
                                                style={{ backgroundColor: isTransitioning ? 'rgba(255,255,255,0.95) !important' : 'transparent !important' }}
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setShowRegisterPassword(!showRegisterPassword)}
                                                className={`absolute right-4 top-1/2 transform -translate-y-1/2 transition-colors focus:outline-none ${
                                                    isTransitioning ? 'text-gray-500 hover:text-gray-600' : 'text-white/60 hover:text-cyan-400'
                                                }`}
                                            >
                                                {showRegisterPassword ? (
                                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                                    </svg>
                                                ) : (
                                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                )}
                                            </button>
                                        </div>
                                    </div>

                                    {/* Confirm Password */}
                                    <div>
                                        <label className={`block text-xs font-medium mb-2 uppercase tracking-wider transition-colors duration-500 ${
                                            isTransitioning ? 'text-gray-700' : 'text-cyan-400/80'
                                        }`}>
                                            Confirm Password
                                        </label>
                                        <div className="relative group">
                                            <input
                                                type={showConfirmPassword ? "text" : "password"}
                                                name="password_confirmation"
                                                required
                                                autoComplete="off"
                                                className={`w-full px-4 py-3.5 pr-12 rounded-xl focus:outline-none border-2 transition-all duration-300 [&:-webkit-autofill]:!bg-transparent [&:-webkit-autofill]:shadow-[inset_0_0_0_1000px_transparent] ${
                                                    isTransitioning
                                                        ? 'bg-white/95 text-gray-900 placeholder-gray-500 border-gray-300 hover:border-gray-400 focus:border-gray-600 focus:shadow-[0_0_10px_rgba(0,0,0,0.1)]'
                                                        : 'bg-transparent text-white placeholder-white/40 border-white/20 hover:border-cyan-400/50 focus:border-cyan-400 focus:shadow-[0_0_20px_rgba(6,182,212,0.3)]'
                                                }`}
                                                placeholder="Confirm your password"
                                                style={{ backgroundColor: isTransitioning ? 'rgba(255,255,255,0.95) !important' : 'transparent !important' }}
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setShowConfirmPassword(!showConfirmPassword)}
                                                className={`absolute right-4 top-1/2 transform -translate-y-1/2 transition-colors focus:outline-none ${
                                                    isTransitioning ? 'text-gray-500 hover:text-gray-600' : 'text-white/60 hover:text-cyan-400'
                                                }`}
                                            >
                                                {showConfirmPassword ? (
                                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                                    </svg>
                                                ) : (
                                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                )}
                                            </button>
                                        </div>
                                    </div>

                                    {/* Captcha Slider - Racing Theme */}
                                    <div>
                                        <label className="block text-xs font-medium text-cyan-400/80 mb-2 uppercase tracking-wider">
                                            🏁 Race to Finish {completionCount > 0 && `(${completionCount}/2 laps)`} {attempts > 0 && attempts <= 5 && `(${attempts}/5 attempts)`}
                                        </label>

                                        {/* Container + Progress Dots Side by Side */}
                                        <div className="flex items-center gap-3">
                                            {/* Captcha Container */}
                                            <div ref={containerRef} className="relative w-full h-16 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 rounded-xl border-2 border-white/20 overflow-hidden select-none touch-manipulation">
                                                {/* Road Lines */}
                                                <div className="absolute inset-0 flex items-center justify-center pointer-events-none">
                                                    <div className="w-full h-0.5 bg-gradient-to-r from-transparent via-white/30 to-transparent" />
                                                </div>

                                                {/* Background Text */}
                                                <div className="absolute inset-0 flex items-center justify-center pointer-events-none z-10">
                                                    <span className={`text-sm font-medium transition-all duration-300 ${
                                                        captchaVerified ? 'text-cyan-400' : attempts >= 5 ? 'text-red-400' : 'text-white/40'
                                                    }`}>
                                                        {captchaVerified ? '🏆 Championship Complete!' : attempts >= 5 ? '💥 Race Over!' : completionCount === 0 ? 'Complete Lap 1 →' : 'Complete Lap 2 →'}
                                                    </span>
                                                </div>

                                                {/* Finish Line - Checkered Flag Pattern */}
                                                {!captchaVerified && attempts < 5 && (
                                                    <motion.div
                                                        className="absolute top-0 h-full w-12 pointer-events-none z-0"
                                                        style={{
                                                            left: `calc(${targetPosition}% - 24px)`,
                                                        }}
                                                        animate={{
                                                            opacity: [0.6, 1, 0.6],
                                                        }}
                                                        transition={{ duration: 1.5, repeat: Infinity }}
                                                    >
                                                        {/* Checkered Pattern */}
                                                        <div className="w-full h-full grid grid-cols-4 grid-rows-4">
                                                            <div className="bg-white"></div>
                                                            <div className="bg-black"></div>
                                                            <div className="bg-white"></div>
                                                            <div className="bg-black"></div>
                                                            <div className="bg-black"></div>
                                                            <div className="bg-white"></div>
                                                            <div className="bg-black"></div>
                                                            <div className="bg-white"></div>
                                                            <div className="bg-white"></div>
                                                            <div className="bg-black"></div>
                                                            <div className="bg-white"></div>
                                                            <div className="bg-black"></div>
                                                            <div className="bg-black"></div>
                                                            <div className="bg-white"></div>
                                                            <div className="bg-black"></div>
                                                            <div className="bg-white"></div>
                                                        </div>
                                                        {/* Finish Line Glow */}
                                                        <div className="absolute inset-0 bg-cyan-400/20 blur-sm"></div>
                                                    </motion.div>
                                                )}

                                                {/* Progress Fill */}
                                                <div
                                                    className="absolute left-0 top-0 h-full bg-gradient-to-r from-cyan-400/20 to-transparent transition-all"
                                                    style={{
                                                        width: `${sliderPosition}%`,
                                                        transition: isDragging ? 'none' : 'width 0.3s ease-out'
                                                    }}
                                                />

                                                {/* Car Button */}
                                                <motion.div
                                                    drag={attempts < 5 && !captchaVerified ? "x" : false}
                                                    dragConstraints={{ left: 0, right: containerWidth - buttonWidth }}
                                                    dragElastic={0.1}
                                                    dragMomentum={false}
                                                    onDrag={(e, info) => {
                                                        if (attempts >= 5) return;

                                                        const maxDrag = containerWidth - buttonWidth;
                                                        const currentX = Math.max(0, Math.min(info.offset.x, maxDrag));
                                                        const percentage = (currentX / maxDrag) * 100;

                                                        console.log(`📏 Container: ${containerWidth}px, Max Drag: ${maxDrag}px`);
                                                        console.log(`🎯 Current X: ${currentX}px, Percentage: ${percentage.toFixed(1)}%`);
                                                        console.log(`📊 Target: ${targetPosition.toFixed(1)}%, Zone: ${targetPosition - 25}-${targetPosition + 25}%`);
                                                        setSliderPosition(percentage);
                                                    }}
                                                    onDragStart={() => setIsDragging(true)}
                                                    onDragEnd={(e, info) => {
                                                        setIsDragging(false);
                                                        if (attempts >= 5) return;

                                                        const maxDrag = containerWidth - buttonWidth;
                                                        const currentX = Math.max(0, Math.min(info.offset.x, maxDrag));
                                                        const percentage = (currentX / maxDrag) * 100;

                                                        // Calculate finish line boundaries (25% = 75px zone untuk sangat mudah)
                                                        const finishLineStart = targetPosition - 25;
                                                        const finishLineEnd = targetPosition + 25;

                                                        console.log(`🎯 Target: ${targetPosition.toFixed(1)}%`);
                                                        console.log(`🚗 Car: ${percentage.toFixed(1)}%`);
                                                        console.log(`📏 Zone: ${finishLineStart.toFixed(1)}% - ${finishLineEnd.toFixed(1)}%`);
                                                        console.log(`✅ In Zone? ${percentage >= finishLineStart && percentage <= finishLineEnd}`);
                                                        console.log(`📊 Distance: ${Math.abs(percentage - targetPosition).toFixed(1)}%`);
                                                        console.log(`🔥 Will Verify: ${percentage >= finishLineStart && percentage <= finishLineEnd}`);

                                                        // Additional debug for troubleshooting
                                                        console.log(`🔍 Debug Details:`);
                                                        console.log(`   - Container Width: ${containerWidth}px`);
                                                        console.log(`   - Button Width: ${buttonWidth}px`);
                                                        console.log(`   - Max Drag: ${containerWidth - buttonWidth}px`);
                                                        console.log(`   - Current X: ${currentX}px`);
                                                        console.log(`   - Raw Percentage: ${(currentX / (containerWidth - buttonWidth)) * 100}%`);
                                                        console.log(`   - Target Position: ${targetPosition}%`);
                                                        console.log(`   - Finish Line Start: ${finishLineStart}% (${finishLineStart.toFixed(2)})`);
                                                        console.log(`   - Finish Line End: ${finishLineEnd}% (${finishLineEnd.toFixed(2)})`);

                                                        // Check if car is within finish line zone
                                                        if (percentage >= finishLineStart && percentage <= finishLineEnd) {
                                                            console.log('🏆 LAP COMPLETED!');
                                                            const newCompletionCount = completionCount + 1;
                                                            setCompletionCount(newCompletionCount);

                                                            if (newCompletionCount >= 2) {
                                                                console.log('🏁 CHAMPIONSHIP COMPLETE - 2 LAPS FINISHED!');
                                                                setCaptchaVerified(true);
                                                                setSliderPosition(targetPosition);
                                                            } else {
                                                                console.log(`🎯 Lap ${newCompletionCount}/2 completed! Go for lap ${newCompletionCount + 1}`);
                                                                setSliderPosition(0);
                                                                // Generate new target for next lap
                                                                const randomPos = Math.floor(Math.random() * 35) + 55;
                                                                setTargetPosition(randomPos);
                                                            }
                                                        } else {
                                                            console.log('💥 MISSED - Car not in finish zone');
                                                            console.log(`💥 Reason: Car at ${percentage.toFixed(1)}%, Target at ${targetPosition.toFixed(1)}%, Zone ${finishLineStart.toFixed(1)}-${finishLineEnd.toFixed(1)}`);
                                                            // Missed finish line
                                                            setSliderPosition(0);
                                                            setAttempts(prev => prev + 1);
                                                            if (attempts < 4) {
                                                                const randomPos = Math.floor(Math.random() * 35) + 55;
                                                                setTargetPosition(randomPos);
                                                            }
                                                        }
                                                    }}
                                                    animate={!isDragging && sliderPosition === 0 ? { x: 0 } : captchaVerified ? { x: `${(targetPosition / 100) * (containerWidth - buttonWidth)}px` } : {}}
                                                    transition={{ type: "spring", stiffness: 300, damping: 30 }}
                                                    className={`absolute left-0 top-1/2 -translate-y-1/2 w-16 h-12 flex items-center justify-center transition-all duration-200 touch-manipulation ${
                                                        attempts >= 5
                                                            ? 'cursor-not-allowed'
                                                            : captchaVerified
                                                                ? 'cursor-default'
                                                                : 'cursor-grab active:cursor-grabbing'
                                                    }`}
                                                    style={{ touchAction: 'pan-y' }}
                                                >
                                                    {/* Race Car SVG */}
                                                    {captchaVerified ? (
                                                        <div className="text-5xl">🏆</div>
                                                    ) : attempts >= 5 ? (
                                                        <div className="text-5xl">💥</div>
                                                    ) : (
                                                        <svg className="w-16 h-12" viewBox="0 0 64 48" fill="none">
                                                            {/* Car Body */}
                                                            <path d="M8 28 L18 20 L30 18 L42 20 L50 28 L8 28 Z" fill="#06B6D4" stroke="#0891b2" strokeWidth="2"/>
                                                            <path d="M20 28 L20 24 L38 24 L38 28" fill="#0e7490"/>
                                                            {/* Windows */}
                                                            <path d="M22 24 L24 21 L34 21 L36 24" fill="#1e293b" stroke="#0891b2" strokeWidth="1"/>
                                                            {/* Wheels */}
                                                            <circle cx="18" cy="28" r="5" fill="#1e293b" stroke="#64748b" strokeWidth="2"/>
                                                            <circle cx="18" cy="28" r="3" fill="#475569"/>
                                                            <circle cx="42" cy="28" r="5" fill="#1e293b" stroke="#64748b" strokeWidth="2"/>
                                                            <circle cx="42" cy="28" r="3" fill="#475569"/>
                                                            {/* Details */}
                                                            <path d="M46 24 L52 24" stroke="#06B6D4" strokeWidth="2" strokeLinecap="round"/>
                                                            <circle cx="48" cy="22" r="1.5" fill="#fbbf24"/>
                                                        </svg>
                                                    )}
                                                </motion.div>
                                            </div>

                                            {/* Progress Dots - Outside Container */}
                                            <div className="flex flex-col gap-1 justify-center">
                                                {[1, 2].map((lap) => (
                                                    <div
                                                        key={lap}
                                                        className={`w-3 h-3 rounded-full transition-all duration-300 ${
                                                            lap <= completionCount
                                                                ? 'bg-cyan-400 shadow-[0_0_10px_rgba(6,182,212,0.6)]'
                                                                : 'bg-white/20'
                                                        }`}
                                                    />
                                                ))}
                                            </div>
                                        </div>
                                        {attempts > 0 && attempts < 5 && !captchaVerified && (
                                            <p className="text-xs text-red-400 mt-2">
                                                {completionCount === 0 ? '🚫 Missed lap 1! Try again.' : '🚫 Missed lap 2! One more to go.'}
                                            </p>
                                        )}
                                    </div>

                                    {/* Submit Button */}
                                    <button
                                        type="submit"
                                        disabled={!captchaVerified}
                                        className={`w-full py-3.5 rounded-xl font-bold shadow-lg mt-2 relative overflow-hidden group transition-all duration-300 hover:scale-[0.98] active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 ${
                                            isTransitioning
                                                ? 'bg-gray-900 border-2 border-gray-700 text-white hover:bg-gray-800 hover:shadow-[0_0_20px_rgba(0,0,0,0.3)]'
                                                : 'bg-transparent border-2 border-cyan-400 text-cyan-400 hover:shadow-[0_0_30px_rgba(6,182,212,0.5)]'
                                        }`}
                                    >
                                        <span className={`absolute inset-0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out ${
                                            isTransitioning ? 'bg-gray-700' : 'bg-cyan-400'
                                        }`}></span>
                                        <span className={`relative z-10 transition-colors duration-300 ${
                                            isTransitioning ? 'group-hover:text-white' : 'group-hover:text-black'
                                        }`}>
                                            {captchaVerified ? 'Register' : 'Complete Captcha First'}
                                        </span>
                                    </button>
                                </form>

                                {/* Social Register */}
                                <div className="mt-8">
                                    <p className={`text-center text-xs mb-4 uppercase tracking-wide transition-colors duration-500 ${
                                        isTransitioning ? 'text-gray-600' : 'text-cyan-400/50'
                                    }`}>
                                        or register with social platforms
                                    </p>
                                    <div className="flex justify-center gap-3">
                                        <motion.button
                                            className={`w-12 h-12 rounded-xl shadow-md flex items-center justify-center text-lg font-bold border-2 transition-all duration-300 ${
                                                isTransitioning
                                                    ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 hover:border-gray-400'
                                                    : 'bg-transparent text-cyan-400 border-cyan-400/30 hover:border-cyan-400'
                                            }`}
                                            whileHover={isTransitioning ? { scale: 1.1, backgroundColor: '#f3f4f6' } : { scale: 1.1, boxShadow: "0 0 20px rgba(6, 182, 212, 0.4)" }}
                                            whileTap={{ scale: 0.95 }}
                                        >
                                            G
                                        </motion.button>
                                        <motion.button
                                            className={`w-12 h-12 rounded-xl shadow-md flex items-center justify-center text-lg font-bold border-2 transition-all duration-300 ${
                                                isTransitioning
                                                    ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 hover:border-gray-400'
                                                    : 'bg-transparent text-cyan-400 border-cyan-400/30 hover:border-cyan-400'
                                            }`}
                                            whileHover={isTransitioning ? { scale: 1.1, backgroundColor: '#f3f4f6' } : { scale: 1.1, boxShadow: "0 0 20px rgba(6, 182, 212, 0.4)" }}
                                            whileTap={{ scale: 0.95 }}
                                        >
                                            f
                                        </motion.button>
                                        <motion.button
                                            className={`w-12 h-12 rounded-xl shadow-md flex items-center justify-center text-lg font-bold border-2 transition-all duration-300 ${
                                                isTransitioning
                                                    ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 hover:border-gray-400'
                                                    : 'bg-transparent text-cyan-400 border-cyan-400/30 hover:border-cyan-400'
                                            }`}
                                            whileHover={isTransitioning ? { scale: 1.1, backgroundColor: '#f3f4f6' } : { scale: 1.1, boxShadow: "0 0 20px rgba(6, 182, 212, 0.4)" }}
                                            whileTap={{ scale: 0.95 }}
                                        >
                                            ⚫
                                        </motion.button>
                                        <motion.button
                                            className={`w-12 h-12 rounded-xl shadow-md flex items-center justify-center text-lg font-bold border-2 transition-all duration-300 ${
                                                isTransitioning
                                                    ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 hover:border-gray-400'
                                                    : 'bg-transparent text-cyan-400 border-cyan-400/30 hover:border-cyan-400'
                                            }`}
                                            whileHover={isTransitioning ? { scale: 1.1, backgroundColor: '#f3f4f6' } : { scale: 1.1, boxShadow: "0 0 20px rgba(6, 182, 212, 0.4)" }}
                                            whileTap={{ scale: 0.95 }}
                                        >
                                            in
                                        </motion.button>
                                    </div>
                                </div>
                            </div>
                        </motion.div>
                    )}
                </AnimatePresence>
            </motion.div>
        </div>
    );
}
