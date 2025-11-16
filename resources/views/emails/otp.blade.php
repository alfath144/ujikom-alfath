<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>OTP Verification - SMKN 4 Gallery</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            margin: 0;
            padding: 40px 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Container */
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(6, 182, 212, 0.1);
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            padding: 48px 40px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.05) 100%);
        }
        .header-content {
            position: relative;
            z-index: 1;
        }
        .logo {
            width: 56px;
            height: 56px;
            margin: 0 auto 16px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        .logo svg {
            width: 32px;
            height: 32px;
            fill: white;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 8px 0 0 0;
            font-size: 14px;
            opacity: 0.85;
            font-weight: 400;
            letter-spacing: 0.3px;
        }
        
        /* Content */
        .content {
            padding: 48px 40px;
        }
        .greeting {
            font-size: 22px;
            color: #0f172a;
            margin-bottom: 12px;
            font-weight: 600;
            letter-spacing: -0.3px;
        }
        .greeting strong {
            color: #06b6d4;
        }
        .description {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 32px;
            font-size: 15px;
            font-weight: 400;
        }
        
        /* OTP Box */
        .otp-box {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid #06b6d4;
            border-radius: 12px;
            padding: 40px 32px;
            text-align: center;
            margin: 32px 0;
            position: relative;
        }
        .otp-label {
            font-size: 12px;
            color: #0891b2;
            margin-bottom: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
        .otp-code-wrapper {
            background: #ffffff;
            border-radius: 10px;
            padding: 24px 20px;
            margin: 20px 0;
            border: 1px solid #bae6fd;
            overflow: hidden;
            cursor: text;
        }
        .otp-code {
            font-size: 40px;
            font-weight: 700;
            color: #0891b2;
            letter-spacing: 8px;
            margin: 0;
            padding: 8px 0;
            font-family: 'SF Mono', 'Courier New', Consolas, monospace;
            user-select: all;
            -webkit-user-select: all;
            -moz-user-select: all;
            -ms-user-select: all;
            white-space: nowrap;
            display: inline-block;
        }
        .tap-instruction {
            font-size: 12px;
            color: #64748b;
            margin-top: 12px;
            font-weight: 500;
        }
        
        
        /* Info Box */
        .info-box {
            background-color: #f0f9ff;
            border-left: 3px solid #06b6d4;
            padding: 16px 20px;
            margin: 24px 0;
            border-radius: 6px;
        }
        .info-text {
            color: #0c4a6e;
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
            font-weight: 500;
        }
        .info-text strong {
            font-weight: 700;
        }
        
        /* Warning Box */
        .warning {
            background-color: #f8fafc;
            border-left: 3px solid #64748b;
            padding: 16px 20px;
            margin: 24px 0;
            border-radius: 6px;
        }
        .warning-text {
            color: #334155;
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
            font-weight: 500;
        }
        .warning-text strong {
            font-weight: 700;
        }
        
        /* Footer */
        .footer {
            background: #0f172a;
            padding: 40px 40px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }
        .footer-brand {
            font-size: 16px;
            font-weight: 700;
            color: #06b6d4;
            margin-bottom: 12px;
            letter-spacing: -0.3px;
        }
        .footer p {
            margin: 8px 0;
            line-height: 1.6;
            color: #64748b;
        }
        .footer a {
            color: #06b6d4;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .footer a:hover {
            color: #22d3ee;
        }
        .footer-links {
            margin: 24px 0;
        }
        .footer-links a {
            margin: 0 16px;
            font-size: 12px;
        }
        
        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            .email-wrapper {
                background-color: #0f172a;
                border-color: rgba(6, 182, 212, 0.2);
            }
            .greeting {
                color: #f1f5f9;
            }
            .greeting strong {
                color: #22d3ee;
            }
            .description {
                color: #94a3b8;
            }
            .otp-box {
                background: linear-gradient(135deg, #164e63 0%, #155e75 100%);
                border-color: #0891b2;
            }
            .otp-code-wrapper {
                background: #0f172a;
                border-color: #0e7490;
            }
            .otp-code {
                color: #22d3ee;
            }
            .info-box {
                background-color: #164e63;
                border-color: #22d3ee;
            }
            .info-text {
                color: #bae6fd;
            }
            .warning {
                background-color: #1e293b;
                border-color: #475569;
            }
            .warning-text {
                color: #cbd5e1;
            }
        }
        
        /* Responsive */
        @media only screen and (max-width: 600px) {
            body {
                padding: 20px 0;
            }
            .email-wrapper {
                margin: 0 16px;
                border-radius: 12px;
            }
            .header {
                padding: 36px 24px;
            }
            .logo {
                width: 48px;
                height: 48px;
            }
            .logo svg {
                width: 28px;
                height: 28px;
            }
            .header h1 {
                font-size: 24px;
            }
            .header p {
                font-size: 13px;
            }
            .content {
                padding: 32px 24px;
            }
            .greeting {
                font-size: 20px;
            }
            .description {
                font-size: 14px;
            }
            .otp-box {
                padding: 32px 24px;
            }
            .otp-code {
                font-size: 32px;
                letter-spacing: 6px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="header">
            <div class="header-content">
                <div class="logo">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                        <rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                        <rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                        <rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </div>
                <h1>SMKN 4 Gallery</h1>
                <p>Email Verification</p>
            </div>
        </div>
        
        <div class="content">
            <p class="greeting">Hello, <strong>{{ $userName }}</strong>!</p>
            
            <p class="description">Thank you for registering at SMKN 4 Gallery. To complete your registration and activate your account, please use the One-Time Password (OTP) below:</p>
            
            <div class="otp-box">
                <div class="otp-label">Verification Code</div>
                <div class="otp-code-wrapper">
                    <div class="otp-code" id="otpCode">{{ $otpCode }}</div>
                </div>
                <p class="tap-instruction">Tap the code above to select and copy</p>
            </div>
            
            <div class="info-box">
                <p class="info-text">
                    <strong>Expires at {{ $expiresAt->format('H:i:s, d M Y') }}</strong><br>
                    This verification code is valid for 10 minutes from the time it was sent.
                </p>
            </div>
            
            <div class="warning">
                <p class="warning-text">
                    <strong>Security Notice</strong><br>
                    Never share this code with anyone. Our team will never ask for your OTP code. If you didn't request this code, please ignore this email.
                </p>
            </div>
            
            <p style="color: #6b7280; font-size: 14px; margin-top: 30px;">
                If you have any questions, please contact our support team.
            </p>
        </div>
        
        <div class="footer">
            <div class="footer-brand">SMKN 4 Gallery</div>
            <p>Your trusted digital photo gallery platform</p>
            <div class="footer-links">
                <a href="http://127.0.0.1:8000/">Home</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Contact Support</a>
            </div>
            <p style="margin-top: 20px; font-size: 12px; color: #9ca3af;">
                © 2025 SMKN 4 Gallery. All rights reserved.
            </p>
        </div>
    </div>
    
</body>
</html>
