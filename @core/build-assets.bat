@echo off
echo ========================================
echo Building Modern Website Assets
echo ========================================
echo.

cd @core

echo Step 1: Installing dependencies...
call npm install
if errorlevel 1 (
    echo ERROR: npm install failed!
    pause
    exit /b 1
)

echo.
echo Step 2: Building production assets...
call npm run production
if errorlevel 1 (
    echo ERROR: Build failed!
    pause
    exit /b 1
)

echo.
echo Step 3: Clearing Laravel cache...
cd ..
call php artisan cache:clear
call php artisan view:clear
call php artisan config:clear

echo.
echo ========================================
echo Build Complete!
echo ========================================
echo.
echo Your modern website is ready!
echo Refresh your browser to see the changes.
echo.
pause



