{{-- ใช้ footer-modern เสมอ เพื่อให้ทุกหน้าใช้ Tailwind และแสดงผลถูกต้อง (ไม่พึ่งธีมเก่า 01/02) --}}
@include('frontend.partials.pages-portion.footers.footer-modern')

<!-- Back to top button -->
<div class="fixed bottom-8 right-8 z-50">
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="bg-primary-600 text-white p-3 rounded-full shadow-lg hover:bg-primary-700 transition-colors duration-200 opacity-0 invisible transition-opacity duration-300" id="backToTop">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>
</div>

@if(moduleExists("LiveChat"))
    <x-livechat.widget-markup />
@endif

<!-- Essential JavaScript - Load jQuery FIRST (no defer) -->
<script src="{{ asset('assets/common/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/common/js/jquery-migrate-3.3.2.min.js') }}"></script>

<!-- jQuery Plugins - Load before main.js -->
<script src="{{ asset('assets/frontend/js/slick.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/{{current(explode('_',\App\Helpers\LanguageHelper::user_lang_slug()))}}.js"></script>

<!-- Then load other scripts -->
<script src="{{ asset('assets/frontend/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/wow.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.magnific-popup.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.nice-select.js') }}"></script>
<script src="{{ asset('assets/frontend/js/main.js') }}"></script>
<script src="{{ asset('assets/frontend/js/dynamic-script.js') }}"></script>

{{-- Modern enhancements: โหลดเฉพาะเมื่อ asset ชี้ไปที่ path ที่ server serve ได้ (DocumentRoot = services/ จึงไม่มี /js/ โดยตรง ปล่อยว่างไว้เพื่อไม่ให้เกิด ERR_CONNECTION_REFUSED / Unexpected token '<') --}}

<!-- Initialize after jQuery and plugins are loaded -->
<script>
    // Wait for jQuery and plugins
    (function() {
        function initAll() {
            if (typeof jQuery === 'undefined') {
                setTimeout(initAll, 100);
                return;
            }
            
            var $ = jQuery;
            
            // CSRF Token Setup
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                
                // Initialize Select2 if available
                if (typeof $.fn.select2 !== 'undefined') {
                    $('select').select2({
                        language: "{{current(explode('_',\App\Helpers\LanguageHelper::user_lang_slug()))}}"
                    });
                }
                
                // Initialize tooltips
                if (typeof $.fn.tooltip !== 'undefined') {
                    $('[data-toggle="tooltip"]').tooltip();
                }
            });
        }
        
        // Start initialization
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAll);
        } else {
            initAll();
        }
    })();
    
    // Back to top button visibility
    window.addEventListener('scroll', function() {
        const backToTop = document.getElementById('backToTop');
        if (backToTop) {
            if (window.pageYOffset > 300) {
                backToTop.classList.remove('opacity-0', 'invisible');
                backToTop.classList.add('opacity-100', 'visible');
            } else {
                backToTop.classList.add('opacity-0', 'invisible');
                backToTop.classList.remove('opacity-100', 'visible');
            }
        }
    });
    
    // Initialize WOW.js if available
    if (typeof WOW !== 'undefined') {
        new WOW().init();
    }
</script>

@include('frontend.pages.services.partials.service-search')
@include('frontend.partials.home-search')
@include('frontend.partials.inline-scripts')
@include('frontend.partials.gdpr-cookie')

@if(moduleExists("JobPost"))
    @include('jobpost::frontend.jobs.job-search')
@endif

@if(!empty( get_static_option('tawk_api_key')))
    {!! get_static_option('tawk_api_key') !!}
@endif

@if(!empty(get_static_option('site_google_captcha_v3_site_key')))
    <script src="https://www.google.com/recaptcha/api.js?render={{get_static_option('site_google_captcha_v3_site_key')}}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof grecaptcha !== 'undefined') {
                grecaptcha.ready(function () {
                    grecaptcha.execute("{{get_static_option('site_google_captcha_v3_site_key')}}", {action: 'homepage'}).then(function (token) {
                        if(document.getElementById('gcaptcha_token') != null){
                            document.getElementById('gcaptcha_token').value = token;
                        }
                    });
                });
            }
        });
    </script>
@endif

<script src="{{ asset('assets/common/js/toastr.min.js') }}"></script>
{!! Toastr::message() !!}

@if(request()->routeIs('frontend.order.payment.success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var myCalendar = createCalendar({
                options: {
                    class: 'my-class',
                    id: 'my-id'
                },
                data: {
                    title: "{{ optional($order_details->service)->title }}",
                    start: new Date('{{ Carbon\Carbon::parse(strtotime($order_details->date))->format('F d, Y H:i') }}'),
                    Minutes: 120,
                    end: new Date('{{ Carbon\Carbon::parse(strtotime($order_details->date))->format('F d, Y H:i') }}'),
                    address: "{{ optional($order_details->buyer)->address }}",
                    description: 'Order Successfully Created'
                }
            });
            if(document.querySelector('.new-cal')) {
                document.querySelector('.new-cal').appendChild(myCalendar);
            }
        });
    </script>
@endif

@if(moduleExists("LiveChat"))
    <x-livechat.widget-js />
@endif

@if(moduleExists("Subscription"))
    @include('frontend.partials.subscription-js')
@endif

@yield('scripts')
</body>
</html>

