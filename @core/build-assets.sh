#!/bin/bash

echo "========================================"
echo "Building Modern Website Assets"
echo "========================================"
echo ""

cd @core

echo "Step 1: Installing dependencies..."
npm install
if [ $? -ne 0 ]; then
    echo "ERROR: npm install failed!"
    exit 1
fi

echo ""
echo "Step 2: Building production assets..."
npm run production
if [ $? -ne 0 ]; then
    echo "ERROR: Build failed!"
    exit 1
fi

echo ""
echo "Step 3: Clearing Laravel cache..."
cd ..
php artisan cache:clear
php artisan view:clear
php artisan config:clear

echo ""
echo "========================================"
echo "Build Complete!"
echo "========================================"
echo ""
echo "Your modern website is ready!"
echo "Refresh your browser to see the changes."
echo ""



