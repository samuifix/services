{{-- Testimonials Section with Tailwind CSS --}}
@php
    // Get recent reviews/testimonials
    $testimonials = \App\Review::with(['buyer', 'service'])
        ->where('type', 1)
        ->where('status', 1)
        ->whereNotNull('message')
        ->where('message', '!=', '')
        ->orderBy('created_at', 'desc')
        ->take(6)
        ->get();
    
    // Fallback testimonials if no reviews
    $fallback_testimonials = [
        [
            'name' => 'Sarah Johnson',
            'location' => 'Chaweng, Koh Samui',
            'rating' => 5,
            'message' => 'Excellent service! They maintained our villa perfectly while we were away. Highly professional and reliable.',
            'service' => 'Villa Maintenance'
        ],
        [
            'name' => 'Michael Chen',
            'location' => 'Lamai, Koh Samui',
            'rating' => 5,
            'message' => 'Quick response time and quality work. The team handled our electrical issues efficiently. Very satisfied!',
            'service' => 'Electrical Services'
        ],
        [
            'name' => 'Emma Williams',
            'location' => 'Bophut, Koh Samui',
            'rating' => 5,
            'message' => 'Professional cleaning service for our holiday rental. Always on time and thorough. Highly recommend!',
            'service' => 'Home Cleaning'
        ],
    ];
@endphp

<section class="py-16 md:py-20 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-title">
            <h2>What Our <span>Clients Say</span></h2>
            <p>Real feedback from property owners and expats in Koh Samui</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mt-12">
            @if($testimonials->count() > 0)
                @foreach($testimonials as $testimonial)
                    <div class="testimonial-card group hover:shadow-xl transition-shadow duration-300">
                        <div class="flex items-center mb-4">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= $testimonial->rating ? 'filled text-yellow-400' : 'empty text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <blockquote class="text-gray-700 mb-6 leading-relaxed">
                            "{{ Str::limit($testimonial->message, 150) }}"
                        </blockquote>
                        <div class="author">
                            <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-primary-600 font-semibold text-lg">
                                    {{ strtoupper(substr($testimonial->buyer->name ?? 'A', 0, 1)) }}
                                </span>
                            </div>
                            <div class="ml-3">
                                <div class="font-semibold text-gray-900">
                                    {{ $testimonial->buyer->name ?? 'Anonymous' }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $testimonial->service->title ?? 'Service Client' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach($fallback_testimonials as $testimonial)
                    <div class="testimonial-card group hover:shadow-xl transition-shadow duration-300">
                        <div class="flex items-center mb-4">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= $testimonial['rating'] ? 'filled text-yellow-400' : 'empty text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <blockquote class="text-gray-700 mb-6 leading-relaxed">
                            "{{ $testimonial['message'] }}"
                        </blockquote>
                        <div class="author">
                            <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-primary-600 font-semibold text-lg">
                                    {{ strtoupper(substr($testimonial['name'], 0, 1)) }}
                                </span>
                            </div>
                            <div class="ml-3">
                                <div class="font-semibold text-gray-900">{{ $testimonial['name'] }}</div>
                                <div class="text-sm text-gray-500">{{ $testimonial['location'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>



