<?php if(get_static_option('site_loader_animation')): ?>
    <div class="fixed inset-0 bg-white z-50 flex items-center justify-center" id="preloader">
        <div class="text-center">
            <div class="inline-block animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-primary-600"></div>
            <p class="mt-4 text-gray-600 font-medium"><?php echo e(get_static_option('site_title')); ?></p>
        </div>
    </div>
    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if(preloader) {
                preloader.style.transition = 'opacity 0.5s ease-out';
                preloader.style.opacity = '0';
                setTimeout(function() {
                    preloader.style.display = 'none';
                }, 500);
            }
        });
    </script>
<?php endif; ?>



<?php /**PATH C:\laragon\www\services\@core\resources\views/frontend/partials/preloader-modern.blade.php ENDPATH**/ ?>