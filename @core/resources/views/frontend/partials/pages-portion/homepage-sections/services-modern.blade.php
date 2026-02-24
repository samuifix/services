{{-- Modern Services Section with Tailwind CSS --}}
<section class="py-16 md:py-20 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-title">
            <h2>Our <span>Services</span></h2>
            <p>Comprehensive maintenance solutions for your home or villa in Koh Samui</p>
        </div>
        
        @php
            // Get featured categories with services
            $categories = \App\Category::with(['services' => function($query) {
                $query->where('status', 1)->where('is_service_on', 1)
                    ->when(subscriptionModuleExistsAndEnable('Subscription'), function($q) {
                        $q->whereHas('seller_subscription');
                    });
            }])
            ->where('status', 1)
            ->whereHas('services', function($query) {
                $query->where('status', 1)->where('is_service_on', 1)
                    ->when(subscriptionModuleExistsAndEnable('Subscription'), function($q) {
                        $q->whereHas('seller_subscription');
                    });
            })
            ->take(6)
            ->get();
            
            // Fallback services if no categories
            $fallback_services = [
                ['title' => 'Home Cleaning', 'icon' => 'las la-broom', 'description' => 'Professional cleaning services for homes and villas', 'slug' => 'home-cleaning'],
                ['title' => 'Electrical Services', 'icon' => 'las la-bolt', 'description' => 'Expert electrical repairs and installations', 'slug' => 'electrical'],
                ['title' => 'Plumbing Services', 'icon' => 'las la-faucet', 'description' => 'Reliable plumbing solutions', 'slug' => 'plumbing'],
                ['title' => 'Painting & Renovation', 'icon' => 'las la-paint-roller', 'description' => 'Quality painting and renovation work', 'slug' => 'painting'],
                ['title' => 'Garden Maintenance', 'icon' => 'las la-seedling', 'description' => 'Professional garden and landscaping services', 'slug' => 'garden'],
                ['title' => 'Pool Maintenance', 'icon' => 'las la-swimming-pool', 'description' => 'Regular pool cleaning and maintenance', 'slug' => 'pool'],
            ];
        @endphp
        
        <div class="service-grid mt-12">
            @if($categories->count() > 0)
                @foreach($categories as $category)
                    <div class="service-card group cursor-pointer" onclick="window.location.href='{{ route('frontend.services.category', ['slug' => $category->slug]) }}'">
                        <div class="service-card-content">
                            <div class="w-16 h-16 bg-primary-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary-600 transition-all duration-300 transform group-hover:scale-110">
                                @if(!empty($category->icon))
                                    <i class="{{ $category->icon }} text-3xl text-primary-600 group-hover:text-white transition-colors"></i>
                                @else
                                    <svg class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                @endif
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors">
                                {{ $category->name }}
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-2">
                                {{ $category->description ?? Str::limit('Professional ' . strtolower($category->name) . ' services for your home or villa in Koh Samui', 100) }}
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">
                                    {{ $category->services->count() }} {{ $category->services->count() === 1 ? 'Service' : 'Services' }}
                                </span>
                                <a href="{{ route('frontend.services.category', ['slug' => $category->slug]) }}" class="text-primary-600 font-medium hover:text-primary-700 inline-flex items-center group-hover:translate-x-1 transition-transform">
                                    View All
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach($fallback_services as $service)
                    <div class="service-card group">
                        <div class="service-card-content">
                            <div class="w-16 h-16 bg-primary-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary-600 transition-all duration-300 transform group-hover:scale-110">
                                <i class="{{ $service['icon'] }} text-3xl text-primary-600 group-hover:text-white transition-colors"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors">
                                {{ $service['title'] }}
                            </h3>
                            <p class="text-gray-600 mb-4">{{ $service['description'] }}</p>
                            <a href="{{ route('frontend.home.search') }}?q={{ urlencode($service['title']) }}" class="text-primary-600 font-medium hover:text-primary-700 inline-flex items-center group-hover:translate-x-1 transition-transform">
                                Learn More
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
        
        <!-- View All Services Button -->
        <div class="text-center mt-12">
            <a href="{{ route('frontend.home.search') ?? route('service.list.category', ['slug' => 'all']) }}" class="btn-outline inline-flex items-center">
                View All Services
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

