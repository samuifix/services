@echo off
chcp 65001 >nul
echo ========================================
echo Building Assets - Simple Version
echo ========================================
echo.

cd /d "%~dp0"

echo Current directory: %CD%
echo.

echo Step 1: Installing npm packages...
call npm install
if errorlevel 1 (
    echo.
    echo ERROR in npm install!
    echo Please check the error messages above.
    pause
    exit /b 1
)

echo.
echo Step 2: Building assets (this may take 2-3 minutes)...
call npm run production
if errorlevel 1 (
    echo.
    echo ========================================
    echo BUILD FAILED!
    echo ========================================
    echo.
    echo Please check the error messages above.
    echo.
    echo Common fixes:
    echo 1. Make sure you have internet connection
    echo 2. Try: npm cache clean --force
    echo 3. Delete node_modules folder and try again
    echo.
    echo Press any key to see detailed error...
    pause >nul
    exit /b 1
)

echo.
echo Step 3: Verifying files...
if exist "public\css\tailwind.css" (
    echo [SUCCESS] tailwind.css created!
) else (
    echo [ERROR] tailwind.css NOT found!
    echo Build may have failed silently.
)

echo.
echo Step 4: Clearing cache...
cd ..
if exist "artisan" (
    php artisan cache:clear >nul 2>&1
    php artisan view:clear >nul 2>&1
    php artisan config:clear >nul 2>&1
    echo Cache cleared
)

echo.
echo ========================================
echo Done!
echo ========================================
echo.
echo If tailwind.css was created, refresh your browser.
echo If not, check the error messages above.
echo.
pause



