@extends('frontend.frontend-page-master')


@section('page-meta-data')
{!! render_site_title($page_post->meta_title ?? $page_post->title) !!}
<!-- Primary Meta Tags -->
<meta name="title" content="{{optional($page_post->meta_data)->meta_title}}">
<meta name="description" content="{{optional($page_post->meta_data)->meta_description}}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{URL::current()}}">
<meta property="og:title" content="{{optional($page_post->meta_data)->meta_title}}">
<meta property="og:description" content="{{optional($page_post->meta_data)->meta_description}}">
{!! render_og_meta_image_by_attachment_id(optional($page_post->meta_data)->facebook_meta_image) !!}

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{URL::current()}}">
<meta property="twitter:title" content="{{optional($page_post->meta_data)->meta_title}}">
<meta property="twitter:description" content="{{optional($page_post->meta_data)->meta_description}}">
{!! render_twitter_meta_image_by_attachment_id(optional($page_post->meta_data)->twitter_meta_image) !!}
@endsection

@section('page-title')
{{  optional(getPageDetailsFromSlug('service_list_page'))->title }}
@endsection 
@section('site-title')
{{  optional(getPageDetailsFromSlug('service_list_page'))->title }}
@endsection 
@section('content')

    <!-- Modern Service Listing -->
    <section class="py-12 md:py-16 lg:py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(!empty($all_services) && $all_services->count() > 0)
                <div class="mb-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                        {{ optional($page_post)->title ?? __('All Services') }}
                    </h1>
                    <p class="text-gray-600">
                        {{ __('Browse our comprehensive range of maintenance services') }}
                    </p>
                </div>
                
                <div class="service-grid">
                    @foreach($all_services as $service)
                        <div class="service-card group">
                            <a href="{{ route('service.list.details',$service->slug) }}" class="block relative overflow-hidden rounded-t-xl">
                                <div class="aspect-w-16 aspect-h-10 bg-gray-200">
                                    {!! render_image_markup_by_attachment_id($service->image, 'w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300') !!}
                                </div>
                                @if($service->featured == 1)
                                    <div class="absolute top-3 right-3 bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-xs font-semibold flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <span>{{ __('Featured') }}</span>
                                    </div>
                                @endif
                            </a>
                            
                            <div class="service-card-content">
                                <div class="flex items-center justify-between mb-3">
                                    <a href="{{ route('about.seller.profile',optional($service->seller)->username) }}" class="flex items-center space-x-2 hover:text-primary-600 transition-colors">
                                        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 flex-shrink-0">
                                            {!! render_image_markup_by_attachment_id(optional($service->seller)->image, 'w-full h-full object-cover') !!}
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">{{ optional($service->seller)->name }}</span>
                                    </a>
                                    
                                    @if($service->reviews->where('type', 1)->count() >= 1)
                                        <div class="flex items-center space-x-1">
                                            <div class="rating-stars">
                                                @php $avg_rating = round(optional($service->reviews->where('type', 1))->avg('rating'),1); @endphp
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-4 h-4 {{ $i <= $avg_rating ? 'filled text-yellow-400' : 'empty text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                    </svg>
                                                @endfor
                                            </div>
                                            <span class="text-sm text-gray-600">({{ optional($service->reviews->where('type', 1))->count() }})</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <h3 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors">
                                    <a href="{{ route('service.list.details',$service->slug) }}">{{ Str::limit($service->title, 60) }}</a>
                                </h3>
                                
                                <p class="text-gray-600 mb-4 line-clamp-2 text-sm">
                                    {{ Str::limit(strip_tags($service->description), 100) }}
                                </p>
                                
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div>
                                        <span class="text-xs text-gray-500">{{ __('Starting at') }}</span>
                                        <div class="text-lg font-bold text-primary-600">
                                            {{ amount_with_currency_symbol($service->price) }}
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-2">
                                        <a href="{{ route('service.list.book',$service->slug) }}" class="btn-primary text-sm px-4 py-2">
                                            {{ __('Book') }}
                                        </a>
                                        <a href="{{ route('service.list.details',$service->slug) }}" class="btn-outline text-sm px-4 py-2">
                                            {{ __('Details') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($all_services->hasPages())
                    <div class="mt-12 flex justify-center">
                        <div class="custom-pagination">
                            {!! $all_services->links() !!}
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">{{ __('No services found') }}</h3>
                    <p class="mt-2 text-gray-500">{{ __('Try adjusting your search criteria') }}</p>
                </div>
            @endif
        </div>
    </section>

@endsection
