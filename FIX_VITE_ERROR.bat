@echo off
echo ========================================
echo   Fixing Vite Manifest Error
echo ========================================
echo.

echo [STEP 1] Checking Node.js...
where node >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Node.js not found!
    echo Please install Node.js from: https://nodejs.org/
    pause
    exit /b 1
)
echo [OK] Node.js found
echo.

echo [STEP 2] Checking npm...
where npm >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] npm not found!
    pause
    exit /b 1
)
echo [OK] npm found
echo.

echo [STEP 3] Installing dependencies (if needed)...
if not exist "node_modules\react" (
    echo Installing React and dependencies...
    call npm install
    if %ERRORLEVEL% NEQ 0 (
        echo [ERROR] npm install failed!
        pause
        exit /b 1
    )
) else (
    echo [SKIP] Dependencies already installed
)
echo.

echo [STEP 4] Cleaning old build...
if exist "public\build" (
    echo Removing old build folder...
    rmdir /s /q "public\build"
)
echo.

echo [STEP 5] Building Vite assets...
echo This may take 30-60 seconds...
echo.
call npm run build
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERROR] Build failed!
    echo.
    echo Common causes:
    echo - Missing dependencies (run: npm install)
    echo - Syntax error in code
    echo - Out of memory
    echo.
    pause
    exit /b 1
)

echo.
echo ========================================
echo   BUILD SUCCESSFUL!
echo ========================================
echo.
echo Files created:
if exist "public\build\manifest.json" (
    echo [OK] public\build\manifest.json
) else (
    echo [ERROR] manifest.json not created!
)

if exist "public\build\assets" (
    echo [OK] public\build\assets\
    dir /b "public\build\assets\*.js" 2>nul | find /c /v "" > nul
    if %ERRORLEVEL% EQU 0 (
        echo [OK] JavaScript files found
    )
) else (
    echo [ERROR] assets folder not created!
)

echo.
echo Next steps:
echo 1. Refresh browser with Ctrl+F5
echo 2. Check if Porsche appears
echo 3. If still gray box, check model file with CHECK_MODEL.bat
echo.
pause
