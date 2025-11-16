@echo off
echo ========================================
echo   Starting Vite Dev Server (Hot Reload)
echo ========================================
echo.

REM Check if Node.js is installed
where node >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Node.js not found!
    echo Please install Node.js from: https://nodejs.org/
    pause
    exit /b 1
)

REM Check if dependencies are installed
if not exist "node_modules\react" (
    echo [WARNING] Dependencies not installed!
    echo Running BUILD_PORSCHE.bat first...
    echo.
    call BUILD_PORSCHE.bat
    if %ERRORLEVEL% NEQ 0 (
        exit /b 1
    )
)

echo Starting Vite development server...
echo.
echo IMPORTANT:
echo - Keep this window open while developing
echo - Changes to porsche-ui.jsx will auto-reload
echo - Press Ctrl+C to stop the server
echo.
echo Your app will be available at: http://127.0.0.1:8000/login
echo.

call npm run dev
