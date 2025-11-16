@echo off
echo Rebuilding Porsche UI...
echo.
cd /d "%~dp0"
call npm run build
echo Done! Refresh browser with Ctrl+F5
pause
