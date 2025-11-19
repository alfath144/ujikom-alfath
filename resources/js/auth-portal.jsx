import React, { useState, useEffect } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import PasswordHintPanel from './components/PasswordHintPanel.jsx';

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

// Aerodynamic Flow Component - Interactive & Reactive Wave Style
const AerodynamicFlow = ({ direction, mode, focusedField, validationState, loginAttempts }) => {
    const [mousePos, setMousePos] = useState({ x: 0, y: 0 });
    const [smoothMousePos, setSmoothMousePos] = useState({ x: 0, y: 0 });
    const [isMouseInWindow, setIsMouseInWindow] = useState(true);
    const [idleBreath, setIdleBreath] = useState(0);

    // Smooth cursor tracking with lerp
    useEffect(() => {
        const handleMouseMove = (e) => {
            setMousePos({ x: e.clientX, y: e.clientY });
            setIsMouseInWindow(true);
        };

        const handleMouseLeave = () => {
            setIsMouseInWindow(false);
        };

        window.addEventListener('mousemove', handleMouseMove);
        window.addEventListener('mouseleave', handleMouseLeave);

        return () => {
            window.removeEventListener('mousemove', handleMouseMove);
            window.removeEventListener('mouseleave', handleMouseLeave);
        };
    }, []);

    // Lerp animation for smooth cursor following - FASTER & MORE RESPONSIVE
    useEffect(() => {
        const lerpFactor = 0.18; // Increased from 0.08 for faster response
        const interval = setInterval(() => {
            setSmoothMousePos(prev => ({
                x: prev.x + (mousePos.x - prev.x) * lerpFactor,
                y: prev.y + (mousePos.y - prev.y) * lerpFactor,
            }));
        }, 16); // ~60fps

        return () => clearInterval(interval);
    }, [mousePos]);

    // Idle breathing effect
    useEffect(() => {
        const breathInterval = setInterval(() => {
            setIdleBreath(prev => (prev + 0.02) % (Math.PI * 2));
        }, 50);

        return () => clearInterval(breathInterval);
    }, []);

    // More flow lines for richer effect
    const flowLines = [
        { delay: 0, duration: 4, amplitude: 25, frequency: 3, baseY: -30 },
        { delay: 0.3, duration: 4.2, amplitude: 30, frequency: 3.5, baseY: -15 },
        { delay: 0.6, duration: 4.4, amplitude: 20, frequency: 2.8, baseY: 0 },
        { delay: 0.9, duration: 4.1, amplitude: 28, frequency: 3.2, baseY: 15 },
        { delay: 1.2, duration: 4.3, amplitude: 22, frequency: 3.8, baseY: 30 },
        { delay: 1.5, duration: 4.5, amplitude: 32, frequency: 3.3, baseY: -20 },
        { delay: 1.8, duration: 4.2, amplitude: 26, frequency: 3.6, baseY: 10 },
        { delay: 2.1, duration: 4.4, amplitude: 24, frequency: 2.9, baseY: 20 },
    ];

    const isLeftToRight = direction === 'left-to-right';

    // Calculate intensity based on state - REDUCED for subtlety
    const getIntensity = () => {
        if (validationState === 'error') return 1.15; // Reduced from 1.5
        if (validationState === 'success') return 1.1; // Reduced from 1.3
        if (focusedField) return 1.05; // Reduced from 1.2
        return 1.0;
    };

    // Calculate color based on state - INCREASED INTENSITY
    const getColorStops = () => {
        if (validationState === 'error') {
            return {
                start: 'rgba(239, 68, 68, 0)',
                mid1: 'rgba(239, 68, 68, 0.55)', // Increased
                mid2: 'rgba(251, 146, 60, 0.65)', // Increased
                end: 'rgba(251, 146, 60, 0)'
            };
        }
        if (validationState === 'success') {
            return {
                start: 'rgba(34, 197, 94, 0)',
                mid1: 'rgba(34, 197, 94, 0.55)', // Increased
                mid2: 'rgba(6, 182, 212, 0.65)', // Increased
                end: 'rgba(6, 182, 212, 0)'
            };
        }
        return {
            start: 'rgba(6, 182, 212, 0)',
            mid1: 'rgba(6, 182, 212, 0.55)', // Increased
            mid2: 'rgba(59, 130, 246, 0.65)', // Increased
            end: 'rgba(147, 51, 234, 0)'
        };
    };

    const colorStops = getColorStops();
    const intensity = getIntensity();

    return (
        <div className="absolute inset-0 pointer-events-none overflow-hidden" style={{ zIndex: 1 }}>
            <svg className="absolute inset-0 w-full h-full" style={{ filter: 'blur(0.5px)', zIndex: 1 }}>
                <defs>
                    <linearGradient id={`flowGradient-${direction}`} x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stopColor={colorStops.start} />
                        <stop offset="20%" stopColor={colorStops.mid1} />
                        <stop offset="50%" stopColor={colorStops.mid2} />
                        <stop offset="80%" stopColor={colorStops.mid1} />
                        <stop offset="100%" stopColor={colorStops.end} />
                    </linearGradient>
                </defs>

                {flowLines.map((line, index) => {
                    // Full screen wave from left to right (or vice versa)
                    const startX = isLeftToRight ? -200 : window.innerWidth + 200;
                    const endX = isLeftToRight ? window.innerWidth + 200 : -200;
                    
                    // Vertical offset for each line to create surrounding effect around text area
                    const verticalOffset = line.baseY;
                    const centerY = window.innerHeight / 2 + verticalOffset;
                    
                    // Calculate cursor influence - REDUCED for subtlety
                    const cursorInfluence = isMouseInWindow ? 0.08 : 0; // Reduced from 0.15
                    const breathInfluence = Math.sin(idleBreath + index * 0.5) * 2; // Reduced from 3
                    
                    // Create smooth sine wave path across full screen
                    const segments = 40;
                    let pathD = `M ${startX} ${centerY}`;
                    
                    for (let i = 1; i <= segments; i++) {
                        const x = startX + ((endX - startX) / segments) * i;
                        const progress = i / segments;
                        
                        // Distance from cursor to this point
                        const distToCursor = Math.sqrt(
                            Math.pow(x - smoothMousePos.x, 2) + 
                            Math.pow(centerY - smoothMousePos.y, 2)
                        );
                        const cursorEffect = Math.max(0, 1 - distToCursor / 300) * cursorInfluence;
                        
                        // Bend toward cursor - REDUCED for subtlety
                        const bendY = (smoothMousePos.y - centerY) * cursorEffect * 30; // Reduced from 50
                        
                        // Validation state effects - MORE SUBTLE
                        let stateEffect = 0;
                        if (validationState === 'error') {
                            // Gentle oscillation for errors (reduced intensity)
                            stateEffect = Math.sin(progress * Math.PI * 6 + Date.now() / 300) * 3; // Reduced from 8 freq & 5 amplitude
                        } else if (validationState === 'success') {
                            // Smooth pulse for success
                            stateEffect = Math.sin(progress * Math.PI * 2 + Date.now() / 500) * 5; // Reduced from 8
                        }
                        
                        // Smooth sine wave with all effects
                        const baseWave = Math.sin(progress * Math.PI * line.frequency) * line.amplitude;
                        const y = centerY + baseWave + bendY + breathInfluence + stateEffect;
                        
                        if (i === 1) {
                            pathD += ` L ${x} ${y}`;
                        } else {
                            // Use quadratic curves for smooth waves
                            const prevX = startX + ((endX - startX) / segments) * (i - 1);
                            const prevProgress = (i - 1) / segments;
                            const prevDistToCursor = Math.sqrt(
                                Math.pow(prevX - smoothMousePos.x, 2) + 
                                Math.pow(centerY - smoothMousePos.y, 2)
                            );
                            const prevCursorEffect = Math.max(0, 1 - prevDistToCursor / 300) * cursorInfluence;
                            const prevBendY = (smoothMousePos.y - centerY) * prevCursorEffect * 30; // Matched with above
                            
                            let prevStateEffect = 0;
                            if (validationState === 'error') {
                                prevStateEffect = Math.sin(prevProgress * Math.PI * 6 + Date.now() / 300) * 3; // Matched with above
                            } else if (validationState === 'success') {
                                prevStateEffect = Math.sin(prevProgress * Math.PI * 2 + Date.now() / 500) * 5; // Matched with above
                            }
                            
                            const prevBaseWave = Math.sin(prevProgress * Math.PI * line.frequency) * line.amplitude;
                            const prevY = centerY + prevBaseWave + prevBendY + breathInfluence + prevStateEffect;
                            const cpX = (prevX + x) / 2;
                            const cpY = (prevY + y) / 2;
                            pathD += ` Q ${cpX} ${cpY}, ${x} ${y}`;
                        }
                    }

                    // Opacity based on focus and validation - INCREASED VISIBILITY
                    let baseOpacity = 0.7; // Increased
                    if (focusedField) baseOpacity = 0.8; // Increased
                    if (validationState === 'error') baseOpacity = 0.85; // Increased
                    if (validationState === 'success') baseOpacity = 0.8; // Increased
                    if (!isMouseInWindow) baseOpacity = 0.5; // Increased

                    return (
                        <motion.path
                            key={`flow-${direction}-${index}`}
                            d={pathD}
                            stroke={`url(#flowGradient-${direction})`}
                            strokeWidth={2 * intensity}
                            fill="none"
                            strokeLinecap="round"
                            initial={{ 
                                pathLength: 0,
                                opacity: 0,
                            }}
                            animate={{
                                pathLength: [0, 1, 1, 0], // Simplified - no flickering
                                opacity: [0, baseOpacity, baseOpacity, 0],
                            }}
                            transition={{
                                duration: line.duration,
                                delay: line.delay,
                                ease: [0.45, 0.05, 0.55, 0.95], // Smooth easing always
                                times: [0, 0.3, 0.7, 1],
                                repeat: Infinity,
                                repeatDelay: 0.3,
                            }}
                            style={{
                                filter: `drop-shadow(0 0 ${8 * intensity}px ${
                                    validationState === 'error' 
                                        ? 'rgba(239, 68, 68, 0.4)' 
                                        : validationState === 'success'
                                        ? 'rgba(34, 197, 94, 0.4)'
                                        : 'rgba(6, 182, 212, 0.35)'
                                })`,
                            }}
                        />
                    );
                })}
            </svg>

            {/* Enhanced Particle effects with cursor tracking - REDUCED */}
            {flowLines.slice(0, 3).map((line, index) => { // Reduced from 4 to 3 particles
                const verticalOffset = line.baseY;
                const breathOffset = Math.sin(idleBreath + index * 0.7) * 3; // Reduced from 5
                
                return (
                    <motion.div
                        key={`particle-${direction}-${index}`}
                        className="absolute w-1.5 h-1.5 rounded-full"
                        style={{
                            top: `${50 + (verticalOffset / window.innerHeight * 100)}%`,
                            left: isLeftToRight ? '-10px' : 'calc(100% + 10px)',
                            zIndex: 1,
                            backgroundColor: validationState === 'error' 
                                ? '#ef4444' 
                                : validationState === 'success'
                                ? '#22c55e'
                                : '#06b6d4',
                            boxShadow: validationState === 'error'
                                ? '0 0 10px rgba(239, 68, 68, 0.75), 0 0 20px rgba(239, 68, 68, 0.4)'
                                : validationState === 'success'
                                ? '0 0 10px rgba(34, 197, 94, 0.75), 0 0 20px rgba(34, 197, 94, 0.4)'
                                : '0 0 10px rgba(6, 182, 212, 0.75), 0 0 20px rgba(6, 182, 212, 0.4)',
                        }}
                        initial={{ 
                            x: 0,
                            opacity: 0,
                            scale: 0,
                        }}
                        animate={{
                            x: isLeftToRight ? window.innerWidth + 20 : -(window.innerWidth + 20),
                            y: [
                                breathOffset, 
                                Math.sin(Math.PI * 0.5) * line.amplitude + breathOffset, 
                                breathOffset, 
                                -Math.sin(Math.PI * 0.5) * line.amplitude + breathOffset, 
                                breathOffset
                            ],
                            opacity: focusedField ? [0, 0.85, 0.85, 0] : [0, 0.65, 0.65, 0], // Increased opacity
                            scale: [0, 1.3, 1.3, 0], // Slightly larger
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
    
    // Mobile detection
    const [isMobile, setIsMobile] = useState(window.innerWidth < 768);
    
    // Form interaction states for aerodynamic flow
    const [focusedField, setFocusedField] = useState(null);
    const [validationState, setValidationState] = useState(null); // 'error', 'success', null
    const [loginAttemptCount, setLoginAttemptCount] = useState(0);
    
    // Login/Register error states
    const [loginError, setLoginError] = useState('');
    const [registerError, setRegisterError] = useState('');
    const [isSubmitting, setIsSubmitting] = useState(false);
    
    // OTP states
    const [otpEmail, setOtpEmail] = useState('');
    const [otpCode, setOtpCode] = useState(['', '', '', '', '', '']);
    const [otpError, setOtpError] = useState('');
    const [isOtpMode, setIsOtpMode] = useState(false);
    const [isFullWhite, setIsFullWhite] = useState(false); // For full white transition
    const [otpMethod, setOtpMethod] = useState(null); // 'email' or 'sms'
    const [phoneNumber, setPhoneNumber] = useState('');
    const [showPhoneInput, setShowPhoneInput] = useState(false);
    
    // Password hint panel states
    const [showPasswordHint, setShowPasswordHint] = useState(false);
    const [passwordValue, setPasswordValue] = useState('');
    const [confirmPasswordValue, setConfirmPasswordValue] = useState('');
    const [isPasswordValid, setIsPasswordValid] = useState(false);
    
    // Listen to window resize for mobile detection
    useEffect(() => {
        const handleResize = () => {
            setIsMobile(window.innerWidth < 768);
        };
        window.addEventListener('resize', handleResize);
        return () => window.removeEventListener('resize', handleResize);
    }, []);
    
    // Check password validity (min 80% = 3 required + 1 optional)
    const checkPasswordValidity = (value) => {
        const validation = {
            length: value.length >= 8,
            upper: /[A-Z]/.test(value),
            lower: /[a-z]/.test(value),
            number: /\d/.test(value),
            symbol: /[!@#$%^&*(),.?":{}|<>]/.test(value),
        };
        
        const requiredCount = [validation.length, validation.upper, validation.lower].filter(Boolean).length;
        const optionalCount = [validation.number, validation.symbol].filter(Boolean).length;
        
        return requiredCount === 3 && optionalCount >= 1;
    };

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
        // Reset password hint panel
        setShowPasswordHint(false);
        setPasswordValue('');
        setConfirmPasswordValue('');
        setIsPasswordValid(false);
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

    // Handle OTP Input Change
    const handleOtpChange = (index, value) => {
        if (value.length > 1) value = value[0]; // Only allow 1 digit
        
        const newOtp = [...otpCode];
        newOtp[index] = value;
        setOtpCode(newOtp);
        
        // Auto-focus next input
        if (value && index < 5) {
            document.getElementById(`otp-${index + 1}`)?.focus();
        }
    };

    // Handle OTP Submit
    const handleOtpSubmit = async (e) => {
        e.preventDefault();
        setIsSubmitting(true);
        setOtpError('');
        
        const otpString = otpCode.join('');
        
        if (otpString.length !== 6) {
            setOtpError('Please enter all 6 digits');
            setIsSubmitting(false);
            return;
        }
        
        try {
            const response = await fetch('/verify-otp', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    email: otpEmail,
                    otp: otpString
                })
            });

            const data = await response.json();

            if (response.ok) {
                // OTP verified successfully
                setValidationState('success');
                
                // Smooth transition back to login
                setIsTransitioning(true);
                
                setTimeout(() => {
                    setIsFullWhite(true);
                }, 300);
                
                setTimeout(() => {
                    setIsOtpMode(false);
                    setMode('login');
                    setOtpCode(['', '', '', '', '', '']);
                }, 1000);
                
                setTimeout(() => {
                    setIsFullWhite(false);
                    setIsTransitioning(false);
                }, 1500);
            } else {
                setValidationState('error');
                setOtpError(data.message || 'Invalid OTP code');
            }
        } catch (error) {
            setValidationState('error');
            setOtpError('An error occurred. Please try again.');
        } finally {
            setIsSubmitting(false);
        }
    };

    // Handle Login Submit
    const handleLoginSubmit = async (e) => {
        e.preventDefault();
        setIsSubmitting(true);
        setLoginError('');
        setValidationState(null);

        const formData = new FormData(e.target);
        
        try {
            const response = await fetch('/login', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Accept': 'application/json',
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                // Login berhasil
                setValidationState('success');
                window.location.href = data.redirect || '/';
            } else {
                // Login gagal
                setValidationState('error');
                setLoginError(data.message || 'Invalid email/username or password');
                setLoginAttemptCount(prev => prev + 1);
            }
        } catch (error) {
            setValidationState('error');
            setLoginError('An error occurred. Please try again.');
        } finally {
            setIsSubmitting(false);
        }
    };

    // Handle Register Submit
    const handleRegisterSubmit = async (e) => {
        e.preventDefault();
        setIsSubmitting(true);
        setRegisterError('');
        setValidationState(null);

        const formData = new FormData(e.target);
        
        try {
            const response = await fetch('/register', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Accept': 'application/json',
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                // Register berhasil
                setValidationState('success');
                
                // Check if need to redirect to OTP
                if (data.redirect_to_otp) {
                    setOtpEmail(data.email);
                    console.log('OTP for testing:', data.otp_for_testing); // For testing
                    
                    // Smooth transition like login/register tab switch
                    setIsTransitioning(true);
                    
                    setTimeout(() => {
                        setIsFullWhite(true);
                    }, 300);
                    
                    setTimeout(() => {
                        setIsOtpMode(true);
                        setRegisterError('');
                    }, 1000);
                    
                    setTimeout(() => {
                        setIsFullWhite(false);
                        setIsTransitioning(false);
                    }, 1500);
                } else {
                    // Pindah ke login tab
                    setTimeout(() => {
                        setMode('login');
                        setRegisterError('');
                    }, 1000);
                }
            } else {
                // Register gagal
                setValidationState('error');
                setRegisterError(data.message || 'Registration failed. Please try again.');
            }
        } catch (error) {
            setValidationState('error');
            setRegisterError('An error occurred. Please try again.');
        } finally {
            setIsSubmitting(false);
        }
    };

    // Mobile Version - Simple stacked layout (only for login/register, not OTP)
    if (isMobile && !isOtpMode) {
        return (
            <div className="relative w-full h-screen bg-black overflow-hidden">
                {/* Big white circle header */}
                <motion.div
                    className="absolute -top-40 w-[170%] aspect-square rounded-full bg-gradient-to-br from-white to-gray-100 shadow-[0_20px_80px_rgba(0,0,0,0.4)] flex items-center justify-center"
                    animate={{
                        x: mode === 'login' ? '-24%' : '24%',
                        scale: isTransitioning ? 2.1 : 1,
                    }}
                    transition={{ duration: isTransitioning ? 0.6 : 0.5, ease: porscheEasing }}
                    style={{ zIndex: 10 }}
                >
                    <div className="relative text-center px-8 max-w-xs w-full">
                        <motion.h1
                            className="text-2xl sm:text-3xl font-bold text-gray-900 mb-2 tracking-tight"
                            animate={typingComplete ? { scale: [1, 1.04, 1] } : {}}
                            transition={{ duration: 2, repeat: Infinity, ease: 'easeInOut' }}
                        >
                            <TypingText
                                text={mode === 'login' ? 'Hello, Welcome!' : 'Welcome Back!'}
                                onComplete={() => setTypingComplete(true)}
                            />
                        </motion.h1>
                        <p className="text-gray-600 text-xs mb-3">
                            {mode === 'login' ? "Don't have an account?" : 'Already have an account?'}
                        </p>
                        <button
                            type="button"
                            onClick={switchMode}
                            disabled={isTransitioning}
                            className="px-6 py-2 border-2 border-gray-900 text-gray-900 rounded-xl text-xs font-semibold bg-white/90 hover:bg-gray-900 hover:text-white transition-all duration-300 disabled:opacity-60 disabled:cursor-not-allowed shadow-md"
                        >
                            {mode === 'login' ? 'Register' : 'Login'}
                        </button>
                    </div>
                </motion.div>

                {/* Scrollable form area */}
                <div className="relative z-20 w-full h-full overflow-y-auto pt-[55vh] pb-6 px-4">
                    <div className="max-w-sm mx-auto">
                        {/* Tab switcher */}
                        <div className="flex gap-2 mb-4 bg-white/10 p-1 rounded-xl backdrop-blur-sm">
                            <button
                                type="button"
                                onClick={() => setMode('login')}
                                className={`flex-1 py-2.5 rounded-lg text-sm font-semibold transition-all ${
                                    mode === 'login'
                                        ? 'bg-cyan-500 text-white shadow-lg'
                                        : 'text-gray-300 hover:text-white'
                                }`}
                            >
                                Login
                            </button>
                            <button
                                type="button"
                                onClick={() => setMode('register')}
                                className={`flex-1 py-2.5 rounded-lg text-sm font-semibold transition-all ${
                                    mode === 'register'
                                        ? 'bg-cyan-500 text-white shadow-lg'
                                        : 'text-gray-300 hover:text-white'
                                }`}
                            >
                                Register
                            </button>
                        </div>

                        {/* Form card */}
                        <div className="bg-white/6 backdrop-blur-xl rounded-2xl p-4 shadow-2xl border border-white/15">
                            <AnimatePresence mode="wait">
                                {mode === 'login' ? (
                                    <motion.form
                                        key="login-mobile"
                                        onSubmit={handleLoginSubmit}
                                        className="space-y-3"
                                        initial={{ opacity: 0, x: -20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        exit={{ opacity: 0, x: 20 }}
                                    >
                                        <h2 className="text-lg font-bold text-white mb-3">Login</h2>

                                        {loginError && (
                                            <div className="bg-red-500/20 border border-red-500/50 text-red-200 px-3 py-2 rounded-lg text-xs mb-1">
                                                {loginError}
                                            </div>
                                        )}

                                        <div>
                                            <label className="block text-cyan-400 text-[10px] font-semibold mb-1.5 uppercase">Username or Email</label>
                                            <input
                                                type="text"
                                                name="login"
                                                required
                                                className="w-full bg-white/5 border border-white/20 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/50"
                                                placeholder="Enter username or email"
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-cyan-400 text-[10px] font-semibold mb-1.5 uppercase">Password</label>
                                            <div className="relative">
                                                <input
                                                    type={showLoginPassword ? 'text' : 'password'}
                                                    name="password"
                                                    required
                                                    className="w-full bg-white/5 border border-white/20 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/50"
                                                    placeholder="Enter password"
                                                />
                                                <button
                                                    type="button"
                                                    onClick={() => setShowLoginPassword(!showLoginPassword)}
                                                    className="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white text-sm"
                                                >
                                                    {showLoginPassword ? '👁️' : '👁️‍🗨️'}
                                                </button>
                                            </div>
                                        </div>

                                        <div className="text-right">
                                            <a href="/forgot-password" className="text-cyan-400 text-xs hover:underline">Forgot Password?</a>
                                        </div>

                                        <button
                                            type="submit"
                                            disabled={isSubmitting}
                                            className="w-full bg-gradient-to-r from-cyan-500 to-blue-500 text-white text-sm font-bold py-3 rounded-lg hover:shadow-lg hover:shadow-cyan-500/50 transition-all disabled:opacity-50"
                                        >
                                            {isSubmitting ? 'Logging in...' : 'Login'}
                                        </button>

                                        <div className="text-center text-gray-400 text-[10px] mt-3">
                                            or login with
                                        </div>
                                        <div className="flex gap-2 justify-center">
                                            <button type="button" className="w-9 h-9 text-sm bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition">G</button>
                                            <button type="button" className="w-9 h-9 text-sm bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition">f</button>
                                            <button type="button" className="w-9 h-9 text-sm bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition">⚫</button>
                                        </div>
                                    </motion.form>
                                ) : (
                                    <motion.form
                                        key="register-mobile"
                                        onSubmit={handleRegisterSubmit}
                                        className="space-y-3"
                                        initial={{ opacity: 0, x: 20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        exit={{ opacity: 0, x: -20 }}
                                    >
                                        <h2 className="text-lg font-bold text-white mb-3">Create Account</h2>

                                        {registerError && (
                                            <div className="bg-red-500/20 border border-red-500/50 text-red-200 px-3 py-2 rounded-lg text-xs mb-1">
                                                {registerError}
                                            </div>
                                        )}

                                        <div>
                                            <label className="block text-cyan-400 text-[10px] font-semibold mb-1.5 uppercase">Name</label>
                                            <input
                                                type="text"
                                                name="name"
                                                required
                                                className="w-full bg-white/5 border border-white/20 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/50"
                                                placeholder="Enter name"
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-cyan-400 text-[10px] font-semibold mb-1.5 uppercase">Username</label>
                                            <input
                                                type="text"
                                                name="username"
                                                required
                                                className="w-full bg-white/5 border border-white/20 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/50"
                                                placeholder="Choose username"
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-cyan-400 text-[10px] font-semibold mb-1.5 uppercase">Email</label>
                                            <input
                                                type="email"
                                                name="email"
                                                required
                                                className="w-full bg-white/5 border border-white/20 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/50"
                                                placeholder="Enter email"
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-cyan-400 text-[10px] font-semibold mb-1.5 uppercase">Password</label>
                                            <input
                                                type={showRegisterPassword ? 'text' : 'password'}
                                                name="password"
                                                required
                                                className="w-full bg-white/5 border border-white/20 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/50"
                                                placeholder="Create password"
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-cyan-400 text-[10px] font-semibold mb-1.5 uppercase">Confirm Password</label>
                                            <input
                                                type={showConfirmPassword ? 'text' : 'password'}
                                                name="password_confirmation"
                                                required
                                                className="w-full bg-white/5 border border-white/20 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/50"
                                                placeholder="Confirm password"
                                            />
                                        </div>

                                        <button
                                            type="submit"
                                            disabled={isSubmitting}
                                            className="w-full bg-gradient-to-r from-cyan-500 to-blue-500 text-white text-sm font-bold py-3 rounded-lg hover:shadow-lg hover:shadow-cyan-500/50 transition-all disabled:opacity-50"
                                        >
                                            {isSubmitting ? 'Creating...' : 'Create Account'}
                                        </button>
                                    </motion.form>
                                )}
                            </AnimatePresence>
                        </div>

                        <p className="text-center text-gray-500 text-[10px] mt-4">
                            © 2024 SMKN 4 Gallery
                        </p>
                    </div>
                </div>
            </div>
        );
    }

    // Desktop Version - Keep Original Complex Design
    return (
        <div className="relative w-full h-screen overflow-hidden bg-black pt-20">
            {/* Aerodynamic Flow Animation */}
            <AerodynamicFlow 
                direction={flowDirection} 
                mode={mode} 
                focusedField={focusedField}
                validationState={validationState}
                loginAttempts={loginAttemptCount}
            />
            
            {/* Bokeh Particles Background */}
            <div className="absolute inset-0 overflow-hidden pointer-events-none" style={{ zIndex: 2 }}>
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

            {/* Perfect Half-Moon Circle - Semicircle Shape that EXPANDS - Responsive */}
            <motion.div
                className={`absolute md:top-0 top-0 md:h-full h-1/2 flex items-center justify-center ${isTransitioning ? 'z-[100]' : 'z-40'}`}
                style={{
                    width: isTransitioning ? '100vw' : window.innerWidth < 768 ? '100vw' : '50vw',
                }}
                animate={{
                    left: window.innerWidth < 768 
                        ? '0%'
                        : (isTransitioning 
                            ? '0%' 
                            : (mode === 'login' ? '0%' : '50%')),
                    width: isTransitioning ? '100vw' : (window.innerWidth < 768 ? '100vw' : '50vw'),
                }}
                transition={{ 
                    duration: isTransitioning ? 0.5 : 0.6, 
                    ease: porscheEasing,
                    delay: isTransitioning ? 0 : 0.5
                }}
            >
                <motion.div
                    className="relative w-full h-full bg-gradient-to-br from-white to-gray-50 shadow-[0_20px_80px_rgba(0,0,0,0.15)] flex items-center justify-center overflow-hidden"
                    animate={{
                        borderRadius: window.innerWidth < 768 
                            ? '0% 0% 2rem 2rem'  // Mobile: rounded bottom
                            : (isTransitioning 
                                ? '0%'  // Full rectangle when transitioning
                                : (mode === 'login' 
                                    ? '0% 100% 100% 0%'  // Left semicircle
                                    : '100% 0% 0% 100%'  // Right semicircle
                                )
                            )
                    }}
                    transition={{ 
                        duration: isTransitioning ? 0.5 : 0.6, 
                        ease: porscheEasing,
                        delay: isTransitioning ? 0 : 0.5
                    }}
                >
                    {/* Gradient overlay for depth */}
                    <div className="absolute inset-0 bg-gradient-to-br from-gray-100/30 to-transparent pointer-events-none" />
                    
                    {/* Circle Content */}
                    <div className="relative text-center px-4 sm:px-8 md:px-16 max-w-md w-full">
                        <AnimatePresence mode="wait">
                            <motion.div
                                key={mode}
                                initial={{ opacity: 0, x: mode === 'login' ? 800 : -800 }}
                                animate={{ opacity: 1, x: 0 }}
                                exit={{ opacity: 0, x: mode === 'login' ? -800 : 800 }}
                                transition={{ duration: 0.6, ease: porscheEasing }}
                                className="relative"
                            >
                                <motion.h1 
                                    className="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-3 tracking-tight relative whitespace-normal sm:whitespace-nowrap"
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
                                    className="text-gray-700 text-base mb-10 relative"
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
                                        className="px-8 sm:px-12 md:px-14 py-3 sm:py-3.5 border-2 border-gray-900 text-gray-900 rounded-xl font-semibold text-sm sm:text-base hover:bg-gray-900 hover:text-white transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-xl transform hover:scale-105 relative"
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

            {/* Form Container - FULLY TRANSPARENT, positioned on opposite side - Responsive */}
            <motion.div 
                className="absolute md:top-0 top-1/2 md:h-full h-1/2 flex items-center justify-center overflow-y-auto md:overflow-visible"
                style={{
                    width: window.innerWidth < 768 ? '100vw' : '50vw',
                    zIndex: 30,
                }}
                animate={{
                    left: window.innerWidth < 768 ? '0%' : (mode === 'login' ? '50%' : '0%'),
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
                            className="w-full max-w-md px-4 sm:px-6 md:px-8"
                        >
                            {/* Login Form - Transparent card */}
                            <div className={`relative rounded-2xl sm:rounded-[2rem] p-6 sm:p-8 md:p-12 border transition-all duration-500 ${
                                isTransitioning
                                    ? 'bg-black/90 border-gray-800'
                                    : 'bg-black/40 border-white/10'
                            }`}>
                                <h2 className={`text-2xl sm:text-3xl md:text-4xl font-bold mb-6 sm:mb-8 tracking-tight transition-colors duration-500 ${
                                    isTransitioning ? 'text-gray-900' : 'text-white'
                                }`}>
                                    Login
                                </h2>
                                
                                {/* Error Message */}
                                {loginError && (
                                    <motion.div
                                        initial={{ opacity: 0, y: -10 }}
                                        animate={{ opacity: 1, y: 0 }}
                                        className="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-sm"
                                    >
                                        {loginError}
                                    </motion.div>
                                )}
                                
                                <form onSubmit={handleLoginSubmit} className="space-y-5">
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
                                                onFocus={() => setFocusedField('login')}
                                                onBlur={(e) => {
                                                    setFocusedField(null);
                                                    // Simple validation check
                                                    if (e.target.value.length > 0) {
                                                        const isValid = e.target.value.length >= 3;
                                                        setValidationState(isValid ? 'success' : 'error');
                                                        setTimeout(() => setValidationState(null), 1500);
                                                    }
                                                }}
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
                                                onFocus={() => setFocusedField('password')}
                                                onBlur={(e) => {
                                                    setFocusedField(null);
                                                    // Simple validation check
                                                    if (e.target.value.length > 0) {
                                                        const isValid = e.target.value.length >= 6;
                                                        setValidationState(isValid ? 'success' : 'error');
                                                        setTimeout(() => setValidationState(null), 1500);
                                                    }
                                                }}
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
                                        disabled={isSubmitting}
                                        className={`w-full py-3.5 rounded-xl font-bold shadow-lg mt-2 relative overflow-hidden group transition-all duration-300 hover:scale-[0.98] active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed ${
                                            isTransitioning
                                                ? 'bg-gray-900 border-2 border-gray-700 text-white hover:bg-gray-800 hover:shadow-[0_0_20px_rgba(0,0,0,0.3)]'
                                                : 'bg-transparent border-2 border-cyan-400 text-cyan-400 hover:shadow-[0_0_30px_rgba(6,182,212,0.5)]'
                                        }`}
                                    >
                                        <span className={`absolute inset-0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out ${
                                            isTransitioning ? 'bg-gray-700' : 'bg-cyan-400'
                                        }`}></span>
                                        <span className={`relative z-10 transition-colors duration-300 flex items-center justify-center gap-2 ${
                                            isTransitioning ? 'group-hover:text-white' : 'group-hover:text-black'
                                        }`}>
                                            {isSubmitting ? (
                                                <>
                                                    <svg className="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    Loading...
                                                </>
                                            ) : 'Login'}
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
                            initial={{ opacity: 0, x: mode === 'register' ? 800 : -800 }}
                            animate={{ 
                                opacity: isTransitioning ? 0 : 1,
                                x: isTransitioning ? -100 : (showPasswordHint ? 220 : 0),
                                scale: isTransitioning ? 0.9 : 1,
                                filter: isTransitioning ? 'blur(10px)' : 'blur(0px)',
                                rotateY: isTransitioning ? -15 : 0
                            }}
                            exit={{ opacity: 0, x: mode === 'register' ? -800 : 800, scale: 0.9, filter: 'blur(10px)' }}
                            transition={{ duration: 0.6, ease: [0.77, 0, 0.175, 1] }}
                            className="w-full max-w-md px-4 sm:px-6 md:px-8 relative"
                        >
                            {/* Password Hint Panel */}
                            <PasswordHintPanel 
                                isVisible={showPasswordHint && !isTransitioning} 
                                passwordValue={passwordValue}
                            />
                            
                            {/* Register Form - Transparent card */}
                            <div className={`relative backdrop-blur-lg rounded-2xl sm:rounded-[2rem] p-6 sm:p-8 md:p-12 border transition-all duration-500 ${
                                isTransitioning
                                    ? 'bg-black/90 border-gray-800'
                                    : 'bg-black/40 border-white/10'
                            }`}>
                                <motion.h2 
                                    animate={{
                                        opacity: isTransitioning ? 0 : 1,
                                        y: isTransitioning ? -20 : 0,
                                        filter: isTransitioning ? 'blur(5px)' : 'blur(0px)'
                                    }}
                                    transition={{ duration: 0.3, ease: porscheEasing }}
                                    className={`text-2xl sm:text-3xl md:text-4xl font-bold mb-6 sm:mb-8 tracking-tight transition-colors duration-500 ${
                                        isTransitioning ? 'text-gray-900' : 'text-white'
                                    }`}
                                >
                                    Registration
                                </motion.h2>
                                
                                {/* Error Message */}
                                {registerError && (
                                    <motion.div
                                        initial={{ opacity: 0, y: -10 }}
                                        animate={{ opacity: 1, y: 0 }}
                                        className="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-sm"
                                    >
                                        {registerError}
                                    </motion.div>
                                )}
                                
                                <motion.form 
                                    onSubmit={handleRegisterSubmit} 
                                    className="space-y-5"
                                    animate={{
                                        opacity: isTransitioning ? 0 : 1,
                                        y: isTransitioning ? 20 : 0,
                                        filter: isTransitioning ? 'blur(8px)' : 'blur(0px)'
                                    }}
                                    transition={{ duration: 0.4, delay: 0.1, ease: porscheEasing }}
                                >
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
                                                onFocus={() => setFocusedField('name')}
                                                onBlur={(e) => {
                                                    setFocusedField(null);
                                                    if (e.target.value.length > 0) {
                                                        const isValid = e.target.value.length >= 2;
                                                        setValidationState(isValid ? 'success' : 'error');
                                                        setTimeout(() => setValidationState(null), 1500);
                                                    }
                                                }}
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
                                                onFocus={() => setFocusedField('username')}
                                                onBlur={(e) => {
                                                    setFocusedField(null);
                                                    if (e.target.value.length > 0) {
                                                        const isValid = e.target.value.length >= 3;
                                                        setValidationState(isValid ? 'success' : 'error');
                                                        setTimeout(() => setValidationState(null), 1500);
                                                    }
                                                }}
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
                                                onFocus={() => setFocusedField('email')}
                                                onBlur={(e) => {
                                                    setFocusedField(null);
                                                    if (e.target.value.length > 0) {
                                                        const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e.target.value);
                                                        setValidationState(isValid ? 'success' : 'error');
                                                        setTimeout(() => setValidationState(null), 1500);
                                                    }
                                                }}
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
                                                value={passwordValue}
                                                onChange={(e) => {
                                                    const newValue = e.target.value;
                                                    setPasswordValue(newValue);
                                                    setIsPasswordValid(checkPasswordValidity(newValue));
                                                }}
                                                onFocus={() => {
                                                    setFocusedField('register-password');
                                                    setShowPasswordHint(true);
                                                }}
                                                onBlur={(e) => {
                                                    setFocusedField(null);
                                                    // Check if confirm password is also not focused
                                                    setTimeout(() => {
                                                        if (document.activeElement?.name !== 'password_confirmation') {
                                                            setShowPasswordHint(false);
                                                        }
                                                    }, 100);
                                                    
                                                    if (e.target.value.length > 0) {
                                                        const isValid = e.target.value.length >= 6;
                                                        setValidationState(isValid ? 'success' : 'error');
                                                        setTimeout(() => setValidationState(null), 1500);
                                                    }
                                                }}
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
                                                value={confirmPasswordValue}
                                                onChange={(e) => setConfirmPasswordValue(e.target.value)}
                                                onFocus={() => {
                                                    setFocusedField('confirm-password');
                                                    setShowPasswordHint(true);
                                                }}
                                                onBlur={(e) => {
                                                    setFocusedField(null);
                                                    // Check if password field is also not focused
                                                    setTimeout(() => {
                                                        if (document.activeElement?.name !== 'password') {
                                                            setShowPasswordHint(false);
                                                        }
                                                    }, 100);
                                                    
                                                    if (e.target.value.length > 0) {
                                                        const isValid = e.target.value.length >= 6;
                                                        setValidationState(isValid ? 'success' : 'error');
                                                        setTimeout(() => setValidationState(null), 1500);
                                                    }
                                                }}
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
                                        disabled={!captchaVerified || !isPasswordValid || isSubmitting}
                                        className={`w-full py-3.5 rounded-xl font-bold shadow-lg mt-2 relative overflow-hidden group transition-all duration-300 hover:scale-[0.98] active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 ${
                                            isTransitioning
                                                ? 'bg-gray-900 border-2 border-gray-700 text-white hover:bg-gray-800 hover:shadow-[0_0_20px_rgba(0,0,0,0.3)]'
                                                : 'bg-transparent border-2 border-cyan-400 text-cyan-400 hover:shadow-[0_0_30px_rgba(6,182,212,0.5)]'
                                        }`}
                                    >
                                        <span className={`absolute inset-0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out ${
                                            isTransitioning ? 'bg-gray-700' : 'bg-cyan-400'
                                        }`}></span>
                                        <span className={`relative z-10 transition-colors duration-300 flex items-center justify-center gap-2 ${
                                            isTransitioning ? 'group-hover:text-white' : 'group-hover:text-black'
                                        }`}>
                                            {isSubmitting ? (
                                                <>
                                                    <svg className="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    Loading...
                                                </>
                                            ) : !isPasswordValid ? 'Complete Password Requirements' : !captchaVerified ? 'Complete Captcha First' : 'Register'}
                                        </span>
                                    </button>
                                </motion.form>

                                {/* Social Register */}
                                <motion.div 
                                    className="mt-8"
                                    animate={{
                                        opacity: isTransitioning ? 0 : 1,
                                        y: isTransitioning ? 30 : 0,
                                        filter: isTransitioning ? 'blur(10px)' : 'blur(0px)'
                                    }}
                                    transition={{ duration: 0.35, delay: 0.15, ease: porscheEasing }}
                                >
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
                                </motion.div>
                            </div>
                        </motion.div>
                    )}
                </AnimatePresence>
            </motion.div>

            {/* Full White Overlay for OTP Transition */}
            <motion.div
                className="absolute inset-0 bg-white pointer-events-none"
                initial={{ scale: 0, borderRadius: '50%' }}
                animate={{
                    scale: isFullWhite ? 3 : 0,
                    borderRadius: isFullWhite ? '0%' : '50%',
                }}
                transition={{ 
                    duration: 1,
                    ease: porscheEasing,
                    delay: 0
                }}
                style={{
                    transformOrigin: isOtpMode ? 'center center' : (mode === 'register' ? 'right center' : 'left center'),
                    zIndex: isFullWhite ? 200 : -1,
                }}
            />

            {/* OTP Verification Screen */}
            {isOtpMode && (
                <motion.div
                    className="absolute inset-0 bg-white flex items-center justify-center"
                    style={{ zIndex: 150 }}
                    initial={{ opacity: 0 }}
                    animate={{ opacity: 1 }}
                    exit={{ opacity: 0 }}
                    transition={{ duration: 0.5 }}
                >
                    <div className="max-w-md w-full px-4 sm:px-6 md:px-8">
                        <motion.div
                            initial={{ y: 80, opacity: 0, scale: 0.9, filter: 'blur(20px)' }}
                            animate={{ y: 0, opacity: 1, scale: 1, filter: 'blur(0px)' }}
                            transition={{ delay: 0.2, duration: 0.8, ease: porscheEasing }}
                        >
                            {/* Method Selection or OTP Input */}
                            {!otpMethod ? (
                                <>
                                    <h2 className="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-3 text-center">
                                        Choose Verification Method
                                    </h2>
                                    <p className="text-gray-600 text-center mb-8">
                                        How would you like to receive your OTP?
                                    </p>

                                    <div className="space-y-4">
                                        {/* Email Option */}
                                        <button
                                            type="button"
                                            onClick={() => setOtpMethod('email')}
                                            className="w-full p-6 rounded-xl border-2 border-gray-300 hover:border-cyan-500 hover:bg-cyan-50 transition-all duration-300 group"
                                        >
                                            <div className="flex items-center gap-4">
                                                <div className="w-12 h-12 rounded-full bg-cyan-100 group-hover:bg-cyan-500 flex items-center justify-center transition-colors">
                                                    <svg className="w-6 h-6 text-cyan-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                                <div className="text-left">
                                                    <h3 className="font-bold text-gray-900 text-lg">Email</h3>
                                                    <p className="text-sm text-gray-600">{otpEmail}</p>
                                                </div>
                                            </div>
                                        </button>

                                        {/* SMS Option */}
                                        <button
                                            type="button"
                                            onClick={() => {
                                                setOtpMethod('sms');
                                                setShowPhoneInput(true);
                                            }}
                                            className="w-full p-6 rounded-xl border-2 border-gray-300 hover:border-cyan-500 hover:bg-cyan-50 transition-all duration-300 group"
                                        >
                                            <div className="flex items-center gap-4">
                                                <div className="w-12 h-12 rounded-full bg-cyan-100 group-hover:bg-cyan-500 flex items-center justify-center transition-colors">
                                                    <svg className="w-6 h-6 text-cyan-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                                <div className="text-left">
                                                    <h3 className="font-bold text-gray-900 text-lg">SMS</h3>
                                                    <p className="text-sm text-gray-600">Send to your phone number</p>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                </>
                            ) : showPhoneInput ? (
                                <>
                                    <h2 className="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-3 text-center">
                                        Enter Phone Number
                                    </h2>
                                    <p className="text-gray-600 text-center mb-8">
                                        We'll send the OTP to this number
                                    </p>

                                    {/* Error Message */}
                                    {otpError && (
                                        <motion.div
                                            initial={{ opacity: 0, y: -10 }}
                                            animate={{ opacity: 1, y: 0 }}
                                            className="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-600 text-sm text-center"
                                        >
                                            {otpError}
                                        </motion.div>
                                    )}

                                    <form onSubmit={async (e) => {
                                        e.preventDefault();
                                        setIsSubmitting(true);
                                        setOtpError('');

                                        try {
                                            const response = await fetch('/update-phone-resend-otp', {
                                                method: 'POST',
                                                headers: {
                                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                                                    'Accept': 'application/json',
                                                    'Content-Type': 'application/json',
                                                },
                                                body: JSON.stringify({
                                                    email: otpEmail,
                                                    phone: phoneNumber
                                                })
                                            });

                                            const data = await response.json();

                                            if (response.ok) {
                                                console.log('OTP for testing:', data.otp_for_testing);
                                                setShowPhoneInput(false);
                                            } else {
                                                setOtpError(data.message || 'Failed to send OTP');
                                            }
                                        } catch (error) {
                                            setOtpError('An error occurred. Please try again.');
                                        } finally {
                                            setIsSubmitting(false);
                                        }
                                    }} className="space-y-6">
                                        <input
                                            type="tel"
                                            value={phoneNumber}
                                            onChange={(e) => setPhoneNumber(e.target.value)}
                                            placeholder="+62 812 3456 7890"
                                            className="w-full px-4 py-3.5 rounded-xl border-2 border-gray-300 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 transition-all"
                                            required
                                        />
                                        <button
                                            type="submit"
                                            disabled={isSubmitting}
                                            className="w-full py-3.5 rounded-xl font-bold shadow-lg relative overflow-hidden group transition-all duration-300 hover:scale-[0.98] active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed bg-gray-900 text-white hover:bg-gray-800"
                                        >
                                            {isSubmitting ? 'Sending...' : 'Send OTP'}
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => {
                                                setShowPhoneInput(false);
                                                setOtpMethod(null);
                                            }}
                                            className="w-full text-sm text-gray-600 hover:text-gray-900"
                                        >
                                            ← Back to method selection
                                        </button>
                                    </form>
                                </>
                            ) : (
                                <>
                                    <h2 className="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-3 text-center">
                                        Enter OTP Code
                                    </h2>
                                    <p className="text-gray-600 text-center mb-8">
                                        We've sent a 6-digit code to<br />
                                        <span className="font-semibold text-gray-900">
                                            {otpMethod === 'email' ? otpEmail : phoneNumber}
                                        </span>
                                    </p>

                                    {/* Error Message */}
                                    {otpError && (
                                        <motion.div
                                            initial={{ opacity: 0, y: -10 }}
                                            animate={{ opacity: 1, y: 0 }}
                                            className="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-600 text-sm text-center"
                                        >
                                            {otpError}
                                        </motion.div>
                                    )}

                                    <form onSubmit={handleOtpSubmit} className="space-y-6">
                                {/* OTP Input Boxes */}
                                <div className="flex gap-3 justify-center">
                                    {otpCode.map((digit, index) => (
                                        <input
                                            key={index}
                                            id={`otp-${index}`}
                                            type="text"
                                            maxLength="1"
                                            value={digit}
                                            onChange={(e) => handleOtpChange(index, e.target.value)}
                                            onKeyDown={(e) => {
                                                if (e.key === 'Backspace' && !digit && index > 0) {
                                                    document.getElementById(`otp-${index - 1}`)?.focus();
                                                }
                                            }}
                                            className="w-14 h-14 text-center text-2xl font-bold border-2 border-gray-300 rounded-xl focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 transition-all"
                                            style={{ 
                                                caretColor: 'transparent',
                                                color: '#000000 !important',
                                                backgroundColor: '#ffffff !important'
                                            }}
                                        />
                                    ))}
                                </div>

                                {/* Submit Button */}
                                <button
                                    type="submit"
                                    disabled={isSubmitting || otpCode.join('').length !== 6}
                                    className="w-full py-3.5 rounded-xl font-bold shadow-lg relative overflow-hidden group transition-all duration-300 hover:scale-[0.98] active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed bg-gray-900 text-white hover:bg-gray-800"
                                >
                                    <span className="relative z-10 flex items-center justify-center gap-2">
                                        {isSubmitting ? (
                                            <>
                                                <svg className="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                Verifying...
                                            </>
                                        ) : 'Verify OTP'}
                                    </span>
                                </button>

                                {/* Resend OTP */}
                                <p className="text-center text-sm text-gray-600">
                                    Didn't receive the code?{' '}
                                    <button
                                        type="button"
                                        className="text-cyan-600 font-semibold hover:text-cyan-700 transition-colors"
                                    >
                                        Resend OTP
                                    </button>
                                </p>
                            </form>
                                </>
                            )}
                        </motion.div>
                    </div>
                </motion.div>
            )}
        </div>
    );
}
