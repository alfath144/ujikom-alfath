@echo off
echo ========================================
echo   Renaming Porsche Model File
echo ========================================
echo.

cd public\assets\models

if exist "porsche_911_gt3rs" (
    echo [FOUND] File: porsche_911_gt3rs
    echo [ACTION] Renaming to: porsche_911_gt3rs.glb
    ren "porsche_911_gt3rs" "porsche_911_gt3rs.glb"
    if %ERRORLEVEL% EQU 0 (
        echo [OK] File renamed successfully!
    ) else (
        echo [ERROR] Failed to rename file
    )
) else (
    echo [ERROR] File 'porsche_911_gt3rs' not found!
)

echo.
if exist "porsche_911_gt3rs.glb" (
    echo [OK] File now exists: porsche_911_gt3rs.glb
    for %%A in ("porsche_911_gt3rs.glb") do (
        echo Size: %%~zA bytes
    )
) else (
    echo [ERROR] File still not found after rename
)

echo.
echo ========================================
pause
