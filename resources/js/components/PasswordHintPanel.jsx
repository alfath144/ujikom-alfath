import React from 'react';
import { motion, AnimatePresence } from 'framer-motion';

const PasswordHintPanel = ({ isVisible, passwordValue }) => {
    // Password validation logic
    const validatePassword = (value) => ({
        length: value.length >= 8,
        upper: /[A-Z]/.test(value),
        lower: /[a-z]/.test(value),
        number: /\d/.test(value),
        symbol: /[!@#$%^&*(),.?":{}|<>]/.test(value),
    });

    const validation = validatePassword(passwordValue || '');
    const completedCount = Object.values(validation).filter(Boolean).length;
    const totalRequirements = Object.keys(validation).length;
    const strength = (completedCount / totalRequirements) * 100;

    // Required vs Optional
    const requiredCount = [validation.length, validation.upper, validation.lower].filter(Boolean).length;
    const optionalCount = [validation.number, validation.symbol].filter(Boolean).length;
    const canRegister = requiredCount === 3 && optionalCount >= 1; // Min 80%

    // Strength text and color based on percentage
    const getStrengthInfo = () => {
        if (strength < 60) return {
            text: 'Too Weak',
            textColor: 'text-red-400',
            barColor: 'bg-gradient-to-r from-red-500 to-red-600'
        };
        if (strength < 80) return {
            text: 'Fair',
            textColor: 'text-yellow-400',
            barColor: 'bg-gradient-to-r from-yellow-500 to-yellow-600'
        };
        if (strength < 100) return {
            text: 'Strong',
            textColor: 'text-green-400',
            barColor: 'bg-gradient-to-r from-green-500 to-green-600'
        };
        return {
            text: 'Perfect',
            textColor: 'text-cyan-400',
            barColor: 'bg-gradient-to-r from-cyan-400 to-cyan-500 shadow-[0_0_15px_rgba(34,211,238,0.5)]'
        };
    };

    const strengthInfo = getStrengthInfo();

    const requirements = [
        { key: 'length', label: 'At least 8 characters', valid: validation.length, required: true },
        { key: 'upper', label: 'One uppercase letter', valid: validation.upper, required: true },
        { key: 'lower', label: 'One lowercase letter', valid: validation.lower, required: true },
        { key: 'number', label: 'One number (optional)', valid: validation.number, required: false },
        { key: 'symbol', label: 'One special symbol (optional)', valid: validation.symbol, required: false },
    ];

    return (
        <AnimatePresence>
            {isVisible && (
                <motion.div
                    initial={{ x: -150, opacity: 0 }}
                    animate={{ x: 0, opacity: 1 }}
                    exit={{ x: -150, opacity: 0 }}
                    transition={{ duration: 0.6, ease: [0.77, 0, 0.175, 1] }}
                    className="absolute left-0 top-0 h-full flex items-center pointer-events-none"
                    style={{ marginLeft: '-400px', zIndex: 50 }}
                >
                    <div className="relative bg-black/40 backdrop-blur-[10px] rounded-2xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.3)] p-6 w-80 pointer-events-auto">
                        {/* Subtle inner glow */}
                        <div className="absolute inset-0 rounded-2xl bg-gradient-to-br from-cyan-500/10 to-blue-500/10 pointer-events-none" />
                        
                        <div className="relative z-10">
                            {/* Title */}
                            <div className="flex items-center gap-3 mb-4">
                                <motion.div
                                    animate={{ 
                                        scale: [1, 1.1, 1],
                                        rotate: [0, 5, -5, 0]
                                    }}
                                    transition={{ duration: 3, repeat: Infinity, ease: "easeInOut" }}
                                    className="flex-shrink-0"
                                >
                                    <svg className="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </motion.div>
                                <h3 className="text-lg font-bold text-white">Password Requirements</h3>
                            </div>

                            {/* Strength Meter */}
                            <div className="mb-5">
                                <div className="flex justify-between items-center mb-2">
                                    <span className="text-xs font-semibold text-white/70 uppercase tracking-wider">Strength</span>
                                    <motion.span
                                        animate={{ color: strengthInfo.textColor }}
                                        className={`text-xs font-bold ${strengthInfo.textColor}`}
                                    >
                                        {strengthInfo.text}
                                    </motion.span>
                                </div>
                                <div className="h-2 bg-white/10 rounded-full overflow-hidden backdrop-blur-sm">
                                    <motion.div
                                        className={`h-full ${strengthInfo.barColor} shadow-lg`}
                                        initial={{ width: 0 }}
                                        animate={{ width: `${strength}%` }}
                                        transition={{ duration: 0.5, ease: [0.77, 0, 0.175, 1] }}
                                    />
                                </div>
                            </div>

                            {/* Requirements Checklist */}
                            <div className="space-y-3">
                                {requirements.map((req, index) => (
                                    <motion.div
                                        key={req.key}
                                        initial={{ opacity: 0, x: -20 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        transition={{ delay: index * 0.1, duration: 0.4 }}
                                        className="flex items-center gap-3"
                                    >
                                        <motion.div
                                            animate={req.valid ? {
                                                scale: [1, 1.2, 1],
                                                rotate: [0, 360],
                                            } : {}}
                                            transition={{ duration: 0.5, ease: "backOut" }}
                                            className={`flex-shrink-0 w-5 h-5 rounded-full border-2 flex items-center justify-center ${
                                                req.valid
                                                    ? 'bg-gradient-to-br from-cyan-400 to-blue-500 border-cyan-400 shadow-[0_0_10px_rgba(6,182,212,0.5)]'
                                                    : 'bg-white/5 border-white/20'
                                            }`}
                                        >
                                            {req.valid && (
                                                <motion.svg
                                                    initial={{ scale: 0, opacity: 0 }}
                                                    animate={{ scale: 1, opacity: 1 }}
                                                    transition={{ duration: 0.3, ease: "backOut" }}
                                                    className="w-3 h-3 text-white"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                                                </motion.svg>
                                            )}
                                        </motion.div>
                                        <motion.span
                                            animate={req.valid ? {
                                                color: '#22d3ee',
                                                textShadow: '0 0 8px rgba(34, 211, 238, 0.4)',
                                            } : {
                                                color: 'rgba(255, 255, 255, 0.6)',
                                            }}
                                            transition={{ duration: 0.3 }}
                                            className={`text-sm font-medium ${
                                                req.required ? 'font-semibold' : 'font-normal'
                                            }`}
                                        >
                                            {req.label}
                                        </motion.span>
                                    </motion.div>
                                ))}
                            </div>

                            {/* Success Message */}
                            <AnimatePresence>
                                {canRegister && strength < 100 && (
                                    <motion.div
                                        initial={{ opacity: 0, y: 10 }}
                                        animate={{ opacity: 1, y: 0 }}
                                        exit={{ opacity: 0, y: -10 }}
                                        className="mt-4 p-3 bg-gradient-to-r from-green-500/20 to-cyan-500/20 border border-green-500/30 rounded-lg text-center"
                                    >
                                        <span className="text-sm font-bold text-green-400">✓ Ready to Register!</span>
                                    </motion.div>
                                )}
                                {strength === 100 && (
                                    <motion.div
                                        initial={{ opacity: 0, y: 10 }}
                                        animate={{ opacity: 1, y: 0 }}
                                        exit={{ opacity: 0, y: -10 }}
                                        className="mt-4 p-3 bg-gradient-to-r from-green-500/20 to-cyan-500/20 border border-cyan-500/40 rounded-lg text-center"
                                    >
                                        <span className="text-sm font-bold text-cyan-400">✨ Perfect Password!</span>
                                    </motion.div>
                                )}
                            </AnimatePresence>
                        </div>
                    </div>
                </motion.div>
            )}
        </AnimatePresence>
    );
};

export default PasswordHintPanel;
