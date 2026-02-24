@echo off
chcp 65001 >nul
echo ========================================
echo Building Tailwind CSS Only
echo ========================================
echo.
echo This will only build Tailwind CSS to get you started.
echo.

cd /d "%~dp0"

echo Step 1: Installing dependencies...
call npm install tailwindcss autoprefixer postcss --save-dev
if errorlevel 1 (
    echo ERROR: Failed to install Tailwind dependencies
    pause
    exit /b 1
)

echo.
echo Step 2: Building Tailwind CSS...
call npx tailwindcss -i ./resources/css/tailwind.css -o ./public/css/tailwind.css --minify
if errorlevel 1 (
    echo.
    echo ERROR: Tailwind build failed!
    echo.
    echo Trying alternative method...
    call npx postcss ./resources/css/tailwind.css -o ./public/css/tailwind.css --use tailwindcss --use autoprefixer
    if errorlevel 1 (
        echo.
        echo Both methods failed. Please check error messages above.
        pause
        exit /b 1
    )
)

echo.
echo Step 3: Verifying...
if exist "public\css\tailwind.css" (
    echo [SUCCESS] tailwind.css created!
    echo File size:
    dir "public\css\tailwind.css" | find "tailwind.css"
) else (
    echo [ERROR] tailwind.css NOT found!
    pause
    exit /b 1
)

echo.
echo Step 4: Clearing cache...
cd ..
if exist "artisan" (
    php artisan view:clear >nul 2>&1
    echo Cache cleared
)

echo.
echo ========================================
echo Done!
echo ========================================
echo.
echo Tailwind CSS has been built successfully!
echo Refresh your browser to see the changes.
echo.
pause



