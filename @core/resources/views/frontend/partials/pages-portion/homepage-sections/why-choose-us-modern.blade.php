{{-- Why Choose Us Section with Tailwind CSS --}}
<section class="py-16 md:py-20 lg:py-24 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Why Choose <span class="text-primary-600">Our Services?</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                We understand the unique needs of expats and property owners in Koh Samui. Our team of experienced professionals is committed to providing reliable, high-quality maintenance services.
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="flex items-start group">
                    <div class="flex-shrink-0">
                        <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center group-hover:bg-primary-600 transition-all duration-300 transform group-hover:scale-110">
                            <svg class="w-7 h-7 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Experienced Professionals</h3>
                        <p class="text-gray-600 leading-relaxed">Our team has years of experience serving the Koh Samui community. We understand the unique challenges of maintaining properties in tropical climates.</p>
                    </div>
                </div>
                
                <div class="flex items-start group">
                    <div class="flex-shrink-0">
                        <div class="w-14 h-14 bg-accent-100 rounded-xl flex items-center justify-center group-hover:bg-accent-600 transition-all duration-300 transform group-hover:scale-110">
                            <svg class="w-7 h-7 text-accent-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Reliable & Punctual</h3>
                        <p class="text-gray-600 leading-relaxed">We're committed to being on time and delivering quality work. Your time is valuable, and we respect that.</p>
                    </div>
                </div>
                
                <div class="flex items-start group">
                    <div class="flex-shrink-0">
                        <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center group-hover:bg-primary-600 transition-all duration-300 transform group-hover:scale-110">
                            <svg class="w-7 h-7 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Transparent Pricing</h3>
                        <p class="text-gray-600 leading-relaxed">No hidden fees, no surprises. We provide clear, upfront pricing so you know exactly what you're paying for.</p>
                    </div>
                </div>
                
                <div class="flex items-start group">
                    <div class="flex-shrink-0">
                        <div class="w-14 h-14 bg-accent-100 rounded-xl flex items-center justify-center group-hover:bg-accent-600 transition-all duration-300 transform group-hover:scale-110">
                            <svg class="w-7 h-7 text-accent-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">24/7 Support</h3>
                        <p class="text-gray-600 leading-relaxed">Emergency services available. We're here when you need us, whether it's a routine maintenance or an urgent repair.</p>
                    </div>
                </div>
            </div>
            
            <div class="relative">
                <div class="bg-white rounded-2xl shadow-2xl p-6 lg:p-8 border-4 border-primary-100">
                    <div class="aspect-w-16 aspect-h-12 bg-gradient-to-br from-primary-50 to-accent-50 rounded-xl overflow-hidden">
                        <img src="{{ asset('assets/frontend/img/static/logo-01.png') }}" 
                             alt="Koh Samui Maintenance Services" 
                             class="w-full h-full object-cover" 
                             loading="lazy"
                             width="600"
                             height="400">
                    </div>
                    <!-- Stats overlay -->
                    <div class="mt-6 grid grid-cols-3 gap-4 text-center">
                        <div>
                            <div class="text-2xl font-bold text-primary-600">500+</div>
                            <div class="text-sm text-gray-600">Happy Clients</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-primary-600">10+</div>
                            <div class="text-sm text-gray-600">Years Experience</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-primary-600">100%</div>
                            <div class="text-sm text-gray-600">Satisfaction</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

