@echo off
echo ========================================
echo   Checking Porsche GLB Model
echo ========================================
echo.

set MODEL_PATH=public\assets\models\porsche_911_gt3rs.glb

if exist "%MODEL_PATH%" (
    echo [OK] Model file found!
    echo Location: %MODEL_PATH%
    echo.
    for %%A in ("%MODEL_PATH%") do (
        echo File size: %%~zA bytes
        echo Modified: %%~tA
    )
    echo.
    echo The model should load correctly.
    echo If you still see gray box, check browser console (F12).
) else (
    echo [ERROR] Model file NOT found!
    echo.
    echo Expected location: %MODEL_PATH%
    echo.
    echo SOLUTION:
    echo 1. Download Porsche 911 GT3 RS GLB model from Sketchfab
    echo 2. Save it as: porsche_911_gt3rs.glb
    echo 3. Place it in: public\assets\models\
    echo.
    echo Or the gray fallback box will be used instead.
)

echo.
echo ========================================
pause
