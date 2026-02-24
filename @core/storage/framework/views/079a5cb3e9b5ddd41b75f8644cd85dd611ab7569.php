<?php $__env->startSection('page-meta-data'); ?>
    <title><?php echo e(__('User Login')); ?></title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('style'); ?>
<style>
    .login-page {
        min-height: calc(100vh - 180px);
        background: linear-gradient(160deg, #f8fafc 0%, #e0f2fe 50%, #f0f9ff 100%);
    }
    .login-card {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(0, 0, 0, 0.04);
    }
    .login-card:focus-within {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(30, 64, 175, 0.2);
    }
    .login-input {
        width: 100%;
        height: 48px;
        padding: 0 16px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #fff;
        font-size: 1rem;
        color: #1e293b;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .login-input::placeholder {
        color: #94a3b8;
    }
    .login-input:hover {
        border-color: #cbd5e1;
    }
    .login-input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .login-btn {
        width: 100%;
        height: 48px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.05s, box-shadow 0.2s;
        box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.35);
    }
    .login-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px 0 rgba(37, 99, 235, 0.4);
    }
    .login-btn:active:not(:disabled) {
        transform: translateY(0);
    }
    .login-btn:disabled {
        opacity: 0.8;
        cursor: not-allowed;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="login-page flex items-center justify-center py-12 md:py-16 px-4">
    <div class="w-full max-w-[420px]">
        <div class="login-card bg-white rounded-2xl p-8 md:p-10">
            
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">
                    <?php echo e(get_static_option('login_form_title') ?? __('Login to your account')); ?>

                </h1>
                <p class="text-slate-500 text-sm mt-1"><?php echo e(__('Partner & user login')); ?></p>
            </div>

            <?php if(Session::has('msg')): ?>
                <div class="mb-5 p-4 rounded-xl text-sm <?php echo e(Session::get('type') === 'error' ? 'bg-red-50 text-red-700 border border-red-100' : 'bg-emerald-50 text-emerald-700 border border-emerald-100'); ?>">
                    <?php echo e(Session::get('msg')); ?>

                </div>
            <?php endif; ?>
            <div class="error-message mb-5"></div>

            <form class="space-y-5" action="<?php echo e(route('user.login')); ?>" method="post" id="login-form">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-700 mb-1.5"><?php echo e(__('Username or Email')); ?></label>
                    <input
                        class="login-input"
                        type="text"
                        name="username"
                        id="username"
                        placeholder="<?php echo e(__('Enter username or email')); ?>"
                        required
                        autocomplete="username"
                    >
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5"><?php echo e(__('Password')); ?></label>
                    <input
                        class="login-input"
                        type="password"
                        name="password"
                        id="password"
                        placeholder="<?php echo e(__('Enter password')); ?>"
                        required
                        autocomplete="current-password"
                    >
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-offset-0" name="remember" id="remember" type="checkbox">
                        <span class="text-sm text-slate-600"><?php echo e(__('Remember me')); ?></span>
                    </label>
                    <a href="<?php echo e(route('user.forget.password')); ?>" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">
                        <?php echo e(__('Forgot Password')); ?>

                    </a>
                </div>
                <button id="signin_form" type="submit" class="login-btn">
                    <?php echo e(__('Login Now')); ?>

                </button>
                <p class="text-center text-sm text-slate-500 mt-5">
                    <?php echo e(__('Do not have Account?')); ?>

                    <a href="<?php echo e(route('user.register')); ?>" class="font-semibold text-blue-600 hover:underline ml-1"><?php echo e(__('Register')); ?></a>
                </p>
            </form>

            <?php if(preg_match('/(bytesed)/', url('/'))): ?>
            <div class="mt-8 pt-6 border-t border-slate-100">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3"><?php echo e(__('Demo login')); ?></p>
                <div class="space-y-2 text-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="autoLogin px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700 transition-colors" id="sellerLogin"><?php echo e(__('Seller')); ?></button>
                        <span class="text-slate-500" id="seller_username">test_seller</span>
                        <span class="text-slate-400">/</span>
                        <span id="seller_password">12345678</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="autoLogin px-4 py-2 rounded-lg bg-slate-600 text-white font-medium hover:bg-slate-700 transition-colors" id="buyerLogin"><?php echo e(__('Buyer')); ?></button>
                        <span class="text-slate-500" id="buyer_username">test_buyer</span>
                        <span class="text-slate-400">/</span>
                        <span id="buyer_password">12345678</span>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if(get_static_option('enable_google_login') || get_static_option('enable_facebook_login')): ?>
            <div class="mt-8 pt-6 border-t border-slate-100">
                <p class="text-center text-xs text-slate-500 mb-4"><?php echo e(__('or continue with')); ?></p>
                <div class="flex flex-col gap-3">
                    <?php if(get_static_option('enable_google_login')): ?>
                    <a href="<?php echo e(route('login.google.redirect')); ?>" class="flex items-center justify-center gap-2 h-12 px-4 rounded-xl border border-slate-200 bg-white text-slate-700 font-medium hover:bg-slate-50 transition-colors">
                        <img src="<?php echo e(asset('assets/frontend/img/static/google.png')); ?>" alt="" class="w-5 h-5">
                        <?php echo e(__('Sign in with Google')); ?>

                    </a>
                    <?php endif; ?>
                    <?php if(get_static_option('enable_facebook_login')): ?>
                    <a href="<?php echo e(route('login.facebook.redirect')); ?>" class="flex items-center justify-center gap-2 h-12 px-4 rounded-xl border border-slate-200 bg-white text-slate-700 font-medium hover:bg-slate-50 transition-colors">
                        <img src="<?php echo e(asset('assets/frontend/img/static/facebook.png')); ?>" alt="" class="w-5 h-5">
                        <?php echo e(__('Sign in with Facebook')); ?>

                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script src="<?php echo e(asset('assets/backend/js/sweetalert2.js')); ?>"></script>
    <script>
        (function() {
            function run() {
                if (typeof jQuery === 'undefined') {
                    setTimeout(run, 50);
                    return;
                }
                var $ = jQuery;

                $(document).on('click', '#buyerLogin', function() {
                    $('#username').val($('#buyer_username').text());
                    $('#password').val($('#buyer_password').text());
                    $('#signin_form').trigger('click');
                });

                $(document).on('click', '#sellerLogin', function() {
                    $('#username').val($('#seller_username').text());
                    $('#password').val($('#seller_password').text());
                    $('#signin_form').trigger('click');
                });

                $(document).on('submit', '#login-form', function(e) {
                    e.preventDefault();
                    var el = $('#signin_form');
                    var erContainer = $('.error-message');
                    erContainer.html('');
                    el.prop('disabled', true).text('<?php echo e(__("Please Wait..")); ?>');

                    $.ajax({
                        url: "<?php echo e(route('user.login')); ?>",
                        type: "POST",
                        data: {
                            username: $('#username').val(),
                            password: $('#password').val(),
                            remember: $('#remember').is(':checked') ? 1 : 0,
                            _token: "<?php echo e(csrf_token()); ?>"
                        },
                        success: function(data) {
                            if (data.status === 'seller-login') {
                                el.text('<?php echo e(__("Redirecting")); ?>..');
                                erContainer.html('<div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 text-sm">' + data.msg + '</div>');
                                var redirectPath = "<?php echo e(route('seller.dashboard')); ?>";
                                <?php if(!empty(request()->get('return'))): ?>
                                    redirectPath = "<?php echo e(url('/'.request()->get('return'))); ?>";
                                <?php endif; ?>
                                window.location = redirectPath;
                            } else if (data.status === 'buyer-login') {
                                el.text('<?php echo e(__("Redirecting")); ?>..');
                                erContainer.html('<div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 text-sm">' + data.msg + '</div>');
                                var redirectPath = "<?php echo e(route('buyer.dashboard')); ?>";
                                <?php if(!empty(request()->get('return'))): ?>
                                    redirectPath = "<?php echo e(url('/'.request()->get('return'))); ?>";
                                <?php endif; ?>
                                window.location = redirectPath;
                            } else if (data.status === 'account-delete') {
                                erContainer.html('<div class="p-4 rounded-xl bg-red-50 text-red-700 text-sm">' + data.msg + '</div>');
                                window.location = "<?php echo e(route('seller.logout')); ?>";
                            } else {
                                erContainer.html('<div class="p-4 rounded-xl bg-red-50 text-red-700 text-sm">' + (data.msg || '<?php echo e(__("Login failed")); ?>') + '</div>');
                                el.prop('disabled', false).text('<?php echo e(__("Login Now")); ?>');
                            }
                        },
                        error: function(xhr) {
                            var errors = xhr.responseJSON;
                            var html = '<div class="p-4 rounded-xl bg-red-50 text-red-700 text-sm"><ul class="list-disc list-inside">';
                            if (errors && errors.errors) {
                                $.each(errors.errors, function(i, val) {
                                    html += '<li>' + val + '</li>';
                                });
                            } else {
                                html += '<li>' + (errors && errors.message ? errors.message : '<?php echo e(__("Something went wrong")); ?>') + '</li>';
                            }
                            html += '</ul></div>';
                            erContainer.html(html);
                            el.prop('disabled', false).text('<?php echo e(__("Login Now")); ?>');
                        }
                    });
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', run);
            } else {
                run();
            }
        })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.frontend-master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\services\@core\resources\views/frontend/user/login.blade.php ENDPATH**/ ?>