@echo off
echo Building Tailwind CSS...
cd /d "%~dp0"

if not exist "node_modules" (
    echo Installing dependencies...
    call npm install
)

echo Building Tailwind CSS with CLI...
call npm run build:tailwind

if exist "public\css\tailwind.css" (
    echo.
    echo SUCCESS! Tailwind CSS built successfully.
    echo File location: public\css\tailwind.css
) else (
    echo.
    echo ERROR: Tailwind CSS build failed!
    echo Please check the error messages above.
)

pause


