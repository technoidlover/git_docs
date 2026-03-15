<?php
/**
 * SEO Analytics Integration
 * Google Analytics, Search Console, and other tracking codes
 */

// Google Analytics 4 (GA4) tracking code
function renderGoogleAnalytics($trackingId = null) {
    if (!$trackingId) {
        return '<!-- Google Analytics tracking ID not configured -->';
    }
    
    return "
    <!-- Google tag (gtag.js) -->
    <script async src=\"https://www.googletagmanager.com/gtag/js?id={$trackingId}\"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{$trackingId}');
    </script>
    ";
}

// Google Search Console verification
function renderSearchConsoleVerification($verificationCode = null) {
    if (!$verificationCode) {
        return '<!-- Google Search Console verification not configured -->';
    }
    
    return "<meta name=\"google-site-verification\" content=\"{$verificationCode}\">";
}

// Bing Webmaster Tools verification
function renderBingVerification($verificationCode = null) {
    if (!$verificationCode) {
        return '<!-- Bing Webmaster verification not configured -->';
    }
    
    return "<meta name=\"msvalidate.01\" content=\"{$verificationCode}\">";
}

// Schema.org markup for educational content
function renderEducationalSchema($pageTitle, $pageDescription, $category = null) {
    return '
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LearningResource",
        "name": "' . htmlspecialchars($pageTitle) . '",
        "description": "' . htmlspecialchars($pageDescription) . '",
        "provider": {
            "@type": "Organization",
            "name": "GitLearn",
            "url": "' . getBaseUrl() . '"
        },
        "educationalLevel": "Beginner to Advanced",
        "teaches": "Git Version Control",
        "about": {
            "@type": "Thing",
            "name": "Git"
        },
        "isAccessibleForFree": true,
        "inLanguage": "en"' . 
        ($category ? ',
        "learningResourceType": "' . htmlspecialchars($category) . '"' : '') . '
    }
    </script>';
}

// Performance tracking
function renderPerformanceTracking() {
    return "
    <script>
    // Core Web Vitals tracking
    function sendToAnalytics(metric) {
        if (typeof gtag !== 'undefined') {
            gtag('event', metric.name, {
                custom_parameter_1: Math.round(metric.value),
                custom_parameter_2: metric.id,
            });
        }
    }
    
    // Load Web Vitals library
    (function() {
        var script = document.createElement('script');
        script.src = 'https://unpkg.com/web-vitals@2/dist/web-vitals.iife.js';
        script.onload = function() {
            webVitals.getCLS(sendToAnalytics);
            webVitals.getFID(sendToAnalytics);
            webVitals.getFCP(sendToAnalytics);
            webVitals.getLCP(sendToAnalytics);
            webVitals.getTTFB(sendToAnalytics);
        };
        document.head.appendChild(script);
    })();
    </script>
    ";
}

// Social media sharing optimization
function renderSocialSharing($title, $description, $image = null) {
    $baseUrl = getBaseUrl();
    $currentUrl = getCurrentUrl();
    $imageUrl = $image ? $baseUrl . $image : $baseUrl . '/images/gitlearn-og-image.jpg';
    
    return "
    <!-- Social Sharing Optimization -->
    <meta property=\"og:title\" content=\"" . htmlspecialchars($title) . "\">
    <meta property=\"og:description\" content=\"" . htmlspecialchars($description) . "\">
    <meta property=\"og:image\" content=\"{$imageUrl}\">
    <meta property=\"og:url\" content=\"{$currentUrl}\">
    <meta property=\"og:type\" content=\"article\">
    
    <meta name=\"twitter:card\" content=\"summary_large_image\">
    <meta name=\"twitter:title\" content=\"" . htmlspecialchars($title) . "\">
    <meta name=\"twitter:description\" content=\"" . htmlspecialchars($description) . "\">
    <meta name=\"twitter:image\" content=\"{$imageUrl}\">
    ";
}
?>
