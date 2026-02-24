@echo off
echo ========================================
echo Building Modern Website Assets (Debug Mode)
echo ========================================
echo.

cd @core

echo Checking Node.js and npm...
where node >nul 2>&1
if errorlevel 1 (
    echo ERROR: Node.js is not installed or not in PATH!
    echo Please install Node.js from https://nodejs.org/
    pause
    exit /b 1
)

where npm >nul 2>&1
if errorlevel 1 (
    echo ERROR: npm is not installed or not in PATH!
    pause
    exit /b 1
)

node --version
npm --version
echo.

echo Step 1: Installing dependencies...
call npm install
if errorlevel 1 (
    echo.
    echo ========================================
    echo ERROR: npm install failed!
    echo ========================================
    echo.
    echo Common issues:
    echo 1. Check your internet connection
    echo 2. Try: npm cache clean --force
    echo 3. Delete node_modules folder and try again
    echo.
    pause
    exit /b 1
)

echo.
echo Step 2: Building production assets...
echo This may take a few minutes...
call npm run production
if errorlevel 1 (
    echo.
    echo ========================================
    echo ERROR: Build failed!
    echo ========================================
    echo.
    echo Please check the error messages above.
    echo Common issues:
    echo 1. Missing dependencies - try: npm install
    echo 2. Syntax errors in CSS/JS files
    echo 3. Node.js version too old (need 14+)
    echo.
    echo Current Node.js version:
    node --version
    echo.
    pause
    exit /b 1
)

echo.
echo Step 3: Checking if files were created...
if exist "public\css\tailwind.css" (
    echo [OK] tailwind.css created
) else (
    echo [ERROR] tailwind.css NOT found!
)

if exist "public\js\lazy-load.js" (
    echo [OK] lazy-load.js created
) else (
    echo [WARNING] lazy-load.js NOT found
)

if exist "public\js\modern-enhancements.js" (
    echo [OK] modern-enhancements.js created
) else (
    echo [WARNING] modern-enhancements.js NOT found
)

echo.
echo Step 4: Clearing Laravel cache...
cd ..
if exist "artisan" (
    call php artisan cache:clear 2>nul
    call php artisan view:clear 2>nul
    call php artisan config:clear 2>nul
    echo Cache cleared
) else (
    echo [WARNING] artisan file not found, skipping cache clear
)

echo.
echo ========================================
echo Build Process Complete!
echo ========================================
echo.
echo If you see errors above, please fix them first.
echo Otherwise, refresh your browser to see changes.
echo.
pause



