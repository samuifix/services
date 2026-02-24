<?php
    // Get current page data
    $current_url = url()->current();
    $site_title = get_static_option('site_title') ?? 'Koh Samui Home Maintenance Services';
    $site_description = get_static_option('site_meta_description') ?? get_static_option('site_tag_line') ?? 'Professional home and villa maintenance services in Koh Samui';
    $site_image = !empty(get_static_option('site_meta_image')) ? asset(get_static_option('site_meta_image')) : asset('assets/frontend/img/static/logo-01.png');
    $site_name = get_static_option('site_title') ?? 'Koh Samui Services';
    
    // Page-specific data
    $page_title = $site_title;
    $page_description = $site_description;
    $page_image = $site_image;
    
    if (isset($page_post) && !empty($page_post) && is_object($page_post)) {
        if (isset($page_post->title) && !empty($page_post->title)) {
            $page_title = $page_post->title;
        }
        if (isset($page_post->meta_description) && !empty($page_post->meta_description)) {
            $page_description = Str::limit(strip_tags($page_post->meta_description), 160);
        } elseif (isset($page_post->meta_tags) && !empty($page_post->meta_tags)) {
            $page_description = Str::limit(strip_tags($page_post->meta_tags), 160);
        }
        if (isset($page_post->meta_image) && !empty($page_post->meta_image)) {
            $page_image = asset($page_post->meta_image);
        }
    }
    
    // Service-specific data (if on service page)
    $is_service_page = false;
    $service_name = null;
    $service_price = null;
    $service_rating = null;
    $service_review_count = 0;
    
    if (isset($service_details) && !empty($service_details) && is_object($service_details)) {
        $is_service_page = true;
        $service_name = isset($service_details->title) ? $service_details->title : null;
        $service_price = isset($service_details->price) ? $service_details->price : null;
        
        try {
            if (isset($service_details->reviews) && is_object($service_details->reviews)) {
                if (method_exists($service_details->reviews, 'count')) {
                    $service_review_count = $service_details->reviews->count();
                } elseif (is_countable($service_details->reviews)) {
                    $service_review_count = count($service_details->reviews);
                }
                
                if ($service_review_count > 0) {
                    if (method_exists($service_details->reviews, 'avg')) {
                        $service_rating = round($service_details->reviews->avg('rating'), 1);
                    } elseif (is_iterable($service_details->reviews)) {
                        $ratings = [];
                        foreach ($service_details->reviews as $review) {
                            if (isset($review->rating)) {
                                $ratings[] = $review->rating;
                            }
                        }
                        if (!empty($ratings)) {
                            $service_rating = round(array_sum($ratings) / count($ratings), 1);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
    }
    
    // Determine page type
    $page_type = 'website';
    if (request()->routeIs('frontend.blog.single')) {
        $page_type = 'article';
    } elseif ($is_service_page) {
        $page_type = 'product';
    } elseif (request()->routeIs('frontend.dynamic.page')) {
        $page_type = 'article';
    }
?>

<!-- Enhanced Meta Tags -->
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="googlebot" content="index, follow">
<meta name="author" content="<?php echo e($site_name); ?>">
<meta name="geo.region" content="TH-84">
<meta name="geo.placename" content="Koh Samui, Surat Thani">
<meta name="geo.position" content="9.5120;100.0130">
<meta name="ICBM" content="9.5120, 100.0130">

<!-- Enhanced Open Graph / Facebook -->
<meta property="og:type" content="<?php echo e($page_type); ?>">
<meta property="og:url" content="<?php echo e($current_url); ?>">
<meta property="og:title" content="<?php echo e($page_title); ?>">
<meta property="og:description" content="<?php echo e($page_description); ?>">
<meta property="og:image" content="<?php echo e($page_image); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?php echo e($page_title); ?>">
<meta property="og:site_name" content="<?php echo e($site_name); ?>">
<meta property="og:locale" content="<?php echo e(get_user_lang() === 'en' ? 'en_US' : 'th_TH'); ?>">
<?php if(get_user_lang() !== 'en'): ?>
<meta property="og:locale:alternate" content="en_US">
<?php endif; ?>

<!-- Enhanced Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="<?php echo e($current_url); ?>">
<meta name="twitter:title" content="<?php echo e($page_title); ?>">
<meta name="twitter:description" content="<?php echo e($page_description); ?>">
<meta name="twitter:image" content="<?php echo e($page_image); ?>">
<meta name="twitter:image:alt" content="<?php echo e($page_title); ?>">
<?php if(!empty(get_static_option('site_twitter_handle'))): ?>
<meta name="twitter:site" content="{{ get_static_option('site_twitter_handle') }}">
<?php endif; ?>

<!-- Enhanced Structured Data (JSON-LD) -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": <?php echo json_encode($site_name); ?>,
    "description": <?php echo json_encode($site_description); ?>,
    "url": "<?php echo e(url('/')); ?>",
    "logo": "<?php echo e($site_image); ?>",
    "image": "<?php echo e($site_image); ?>",
    "telephone": "<?php echo e(get_static_option('site_phone') ?? ''); ?>",
    "email": "<?php echo e(get_static_option('site_email') ?? ''); ?>",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo e(get_static_option('site_address') ?? 'Koh Samui'); ?>",
        "addressLocality": "Koh Samui",
        "addressRegion": "Surat Thani",
        "postalCode": "<?php echo e(get_static_option('site_postal_code') ?? ''); ?>",
        "addressCountry": "TH"
    },
    "geo": {
        "@type": "GeoCoordinates",
        "latitude": "9.5120",
        "longitude": "100.0130"
    },
    "areaServed": {
        "@type": "City",
        "name": "Koh Samui",
        "sameAs": "https://en.wikipedia.org/wiki/Ko_Samui"
    },
    "serviceType": [
        "Home Maintenance",
        "Villa Maintenance",
        "Property Maintenance",
        "Electrical Services",
        "Plumbing Services",
        "Cleaning Services",
        "Painting Services",
        "Garden Maintenance",
        "Pool Maintenance"
    ],
    "priceRange": "$$",
    "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday",
            "Saturday"
        ],
        "opens": "08:00",
        "closes": "18:00"
    },
    "sameAs": [
        <?php
            $socialLinks = [];
            if (!empty(get_static_option('site_facebook_url'))) {
                $socialLinks[] = get_static_option('site_facebook_url');
            }
            if (!empty(get_static_option('site_twitter_url'))) {
                $socialLinks[] = get_static_option('site_twitter_url');
            }
            if (!empty(get_static_option('site_instagram_url'))) {
                $socialLinks[] = get_static_option('site_instagram_url');
            }
            if (!empty(get_static_option('site_linkedin_url'))) {
                $socialLinks[] = get_static_option('site_linkedin_url');
            }
        ?>
        <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            "<?php echo e($link); ?>"<?php if(!$loop->last): ?>,<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ]
}
</script>

<?php if($is_service_page && $service_details && !empty($service_name)): ?>
<!-- Service Structured Data -->
<script type="application/ld+json">
<?php
    $serviceJson = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'serviceType' => $service_name,
        'provider' => [
            '@type' => 'LocalBusiness',
            'name' => $site_name,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Koh Samui',
                'addressRegion' => 'Surat Thani',
                'addressCountry' => 'TH'
            ]
        ],
        'areaServed' => [
            '@type' => 'City',
            'name' => 'Koh Samui'
        ]
    ];
    
    if ($service_price) {
        $serviceJson['offers'] = [
            '@type' => 'Offer',
            'price' => (string)$service_price,
            'priceCurrency' => 'THB'
        ];
    }
    
    if ($is_service_page && isset($service_details->description) && !empty($service_details->description)) {
        $serviceJson['description'] = Str::limit(strip_tags($service_details->description), 200);
    }
    
    if ($service_rating && $service_review_count > 0) {
        $serviceJson['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => (string)$service_rating,
            'reviewCount' => (string)$service_review_count,
            'bestRating' => '5',
            'worstRating' => '1'
        ];
    }
?>
<?php echo json_encode($serviceJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>

</script>
<?php endif; ?>

<?php if($is_service_page && $service_details && $service_review_count > 0 && isset($service_details->reviews)): ?>
<!-- Reviews Structured Data -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": <?php echo json_encode($service_name); ?>,
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?php echo e($service_rating); ?>",
        "reviewCount": "<?php echo e($service_review_count); ?>",
        "bestRating": "5",
        "worstRating": "1"
    },
    "review": [
        <?php
            $reviews = [];
            if (isset($service_details->reviews) && method_exists($service_details->reviews, 'take')) {
                try {
                    $reviews = $service_details->reviews->take(5);
                } catch (\Exception $e) {
                    $reviews = [];
                }
            }
        ?>
        <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        {
            "@type": "Review",
            "author": {
                "@type": "Person",
                "name": <?php echo json_encode(isset($review->buyer) && isset($review->buyer->name) ? $review->buyer->name : 'Anonymous'); ?>

            },
            "datePublished": "<?php echo e(isset($review->created_at) ? $review->created_at->format('Y-m-d') : date('Y-m-d')); ?>",
            "reviewBody": <?php echo json_encode(Str::limit(strip_tags(isset($review->message) ? $review->message : ''), 200)); ?>,
            "reviewRating": {
                "@type": "Rating",
                "ratingValue": "<?php echo e(isset($review->rating) ? $review->rating : 5); ?>",
                "bestRating": "5",
                "worstRating": "1"
            }
        }<?php if($index < count($reviews) - 1): ?>,<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ]
}
</script>
<?php endif; ?>

<!-- Breadcrumb Structured Data -->
<?php if(isset($breadcrumbs) && !empty($breadcrumbs)): ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $breadcrumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        {
            "@type": "ListItem",
            "position": <?php echo e($index + 1); ?>,
            "name": <?php echo json_encode($breadcrumb['name'] ?? ''); ?>,
            "item": <?php echo json_encode($breadcrumb['url'] ?? ''); ?>

        }<?php if(!$loop->last): ?>,<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ]
}
</script>
<?php endif; ?>

<!-- Website Structured Data -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": <?php echo json_encode($site_name); ?>,
    "url": "<?php echo e(url('/')); ?>",
    "potentialAction": {
        "@type": "SearchAction",
        "target": {
            "@type": "EntryPoint",
            "urlTemplate": "<?php echo e(url('/')); ?>/search?q={search_term_string}"
        },
        "query-input": "required name=search_term_string"
    }
}
</script>


<?php /**PATH C:\laragon\www\services\@core\resources\views/frontend/partials/seo-enhanced.blade.php ENDPATH**/ ?>