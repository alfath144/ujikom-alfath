@echo off
echo ========================================
echo   Building Porsche 3D UI Assets
echo ========================================
echo.

REM Check if Node.js is installed
where node >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Node.js not found!
    echo.
    echo Please install Node.js from: https://nodejs.org/
    echo After installation, restart this script.
    pause
    exit /b 1
)

echo [OK] Node.js found: 
node --version
echo.

REM Check if npm is available
where npm >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] npm not found!
    echo Node.js is installed but npm is missing.
    pause
    exit /b 1
)

echo [OK] npm found:
npm --version
echo.

REM Install dependencies if node_modules doesn't exist or is incomplete
if not exist "node_modules\react" (
    echo [STEP 1/2] Installing dependencies...
    echo This may take a few minutes...
    echo.
    call npm install react react-dom @vitejs/plugin-react three @react-three/fiber @react-three/drei framer-motion
    if %ERRORLEVEL% NEQ 0 (
        echo.
        echo [ERROR] npm install failed!
        pause
        exit /b 1
    )
    echo.
    echo [OK] Dependencies installed successfully!
    echo.
) else (
    echo [SKIP] Dependencies already installed.
    echo.
)

REM Build assets
echo [STEP 2/2] Building Vite assets...
echo.
call npm run build
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERROR] Build failed!
    echo Check the error messages above.
    pause
    exit /b 1
)

echo.
echo ========================================
echo   BUILD SUCCESSFUL!
echo ========================================
echo.
echo Next steps:
echo 1. Refresh your browser (Ctrl+F5)
echo 2. Check browser console (F12) for any errors
echo 3. You should see the 3D Porsche on the left side
echo.
echo If Porsche doesn't appear:
echo - Check public/assets/models/porsche_911_gt3rs.glb exists
echo - Open browser DevTools (F12) and check Console tab
echo - Look for any red error messages
echo.
pause
