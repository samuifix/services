<?php if(Auth::guard('web')->check()): ?>
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-primary-600 transition-colors">
            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-gray-200">
                <?php if(!empty(Auth::guard('web')->user()->image)): ?>
                    <?php echo render_image_markup_by_attachment_id(Auth::guard('web')->user()->image, 'w-full h-full object-cover'); ?>

                <?php else: ?>
                    <img src="<?php echo e(asset('assets/frontend/img/static/user_profile.png')); ?>" alt="<?php echo e(Auth::guard('web')->user()->name); ?>" class="w-full h-full object-cover">
                <?php endif; ?>
            </div>
            <span class="hidden md:block font-medium"><?php echo e(Auth::guard('web')->user()->name); ?></span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
        
        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
            <div class="px-4 py-2 border-b border-gray-200">
                <p class="text-sm font-semibold text-gray-900"><?php echo e(Auth::guard('web')->user()->name); ?></p>
                <p class="text-xs text-gray-500"><?php echo e(Auth::guard('web')->user()->email); ?></p>
            </div>
            <div class="py-1">
                <?php if(Auth::guard('web')->user()->user_type==0): ?>
                    <a href="<?php echo e(route('seller.dashboard')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <?php echo e(__('Dashboard')); ?>

                        </div>
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('buyer.dashboard')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <?php echo e(__('Dashboard')); ?>

                        </div>
                    </a>
                <?php endif; ?>
                <a href="<?php echo e(route('seller.logout')); ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <?php echo e(__('Logout')); ?>

                    </div>
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-primary-600 transition-colors px-4 py-2 rounded-lg border border-gray-300 hover:border-primary-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span class="hidden md:block font-medium"><?php echo e(__('Account')); ?></span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
        
        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
            <div class="py-1">
                <a href="<?php echo e(route('user.register')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                        <?php echo e(__('Sign Up')); ?>

                    </div>
                </a>
                <a href="<?php echo e(route('user.login')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <?php echo e(__('Sign In')); ?>

                    </div>
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>



<?php /**PATH C:\laragon\www\services\@core\resources\views/components/frontend/user-menu-modern.blade.php ENDPATH**/ ?>