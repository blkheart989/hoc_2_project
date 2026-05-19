<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- SEO Meta Tags -->
    <title>@yield('title', 'HOC Mining - Best Cloud Mining Platform India 2026')</title>
    <meta name="description" content="@yield('description', 'Earn daily profits up to 2.5% with HOC Mining. India\'s most trusted cloud mining platform. Start mining HOC coins with just 5300 Rs. Instant withdrawals.')">
    <meta name="keywords" content="HOC mining, cloud mining, crypto mining, bitcoin mining, earn daily, passive income, MLM platform, HOC coin price">
    <meta name="author" content="HOC Mining">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="HOC Mining - Best Cloud Mining Platform">
    <meta property="og:description" content="Earn daily returns up to 2.5% with HOC Mining. Join 50,000+ happy investors.">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="HOC Mining">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="HOC Mining Platform">
    <meta name="twitter:description" content="Start your crypto mining journey today!">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Preconnect for faster loading -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://code.jquery.com">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #EFF3F8;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            padding: 20px;
        }

        /* Responsive Container */
        .app-container {
            max-width: 500px;
            margin: 0 auto;
            background: #FFFFFF;
            border-radius: 36px;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.12);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* For larger screens */
        @media (min-width: 768px) {
            .app-container {
                max-width: 700px;
            }
        }

        @media (min-width: 1024px) {
            .app-container {
                max-width: 900px;
            }
        }

        @media (min-width: 1280px) {
            .app-container {
                max-width: 1100px;
            }
        }

        .app-inner {
            padding: 20px 18px 28px 18px;
        }

        /* Responsive Grids */
        .wallet-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            gap: 18px 12px;
            margin: 28px 0;
        }

        /* Responsive Bottom Nav */
        .bottom-nav {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            background: #F8FAFE;
            padding: 12px;
            border-radius: 48px;
            margin-top: 20px;
            border: 1px solid #E9EDF2;
        }

        /* Product Grid for Desktop */
        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }

        .product-card {
            background: #fff;
            border-radius: 28px;
            padding: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Common Styles */
        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .time-badge, .user-id {
            background: #F2F4F8;
            padding: 5px 14px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .user-id {
            background: #EFF2F9;
            color: #2266CC;
            cursor: pointer;
        }

        .wallet-card {
            background: #FFF;
            border-radius: 24px;
            padding: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .wallet-card:hover {
            transform: translateY(-3px);
        }

        .wallet-card:first-child {
            border-top: 3px solid #FF914D;
        }

        .wallet-card:last-child {
            border-top: 3px solid #2CC1A0;
        }

        .wallet-label {
            font-size: 0.7rem;
            color: #6F7D95;
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .wallet-amount {
            font-size: 1.7rem;
            font-weight: 800;
            color: #1E293B;
        }

        .menu-item {
            text-align: center;
            cursor: pointer;
            padding: 8px 4px;
            transition: all 0.2s ease;
            border-radius: 16px;
        }

        .menu-item:hover {
            background: #F0F4FE;
            transform: translateY(-2px);
        }

        .menu-icon {
            font-size: 1.7rem;
            color: #3266E0;
            margin-bottom: 6px;
        }

        .menu-label {
            font-size: 0.7rem;
            font-weight: 600;
            color: #2C3E55;
        }

        .app-banner {
            background: linear-gradient(105deg, #F8FBFE 0%, #F0F5FD 100%);
            border-radius: 32px;
            padding: 12px 16px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            border: 1px solid #E2E9F2;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .app-banner:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .app-banner-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .app-icon {
            background: #FFFFFF;
            width: 46px;
            height: 46px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #1C6FB4;
        }

        .app-text {
            font-weight: 800;
            font-size: 0.9rem;
            color: #1F2F4A;
        }

        .app-sub {
            font-size: 0.65rem;
            color: #6C7E9E;
        }

        .download-icon {
            background: #E9F0FE;
            border-radius: 50px;
            padding: 8px 16px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #2A62D4;
            transition: all 0.3s ease;
        }

        .download-icon:hover {
            background: #2266CC;
            color: white;
        }

        .nav-item {
            text-align: center;
            cursor: pointer;
            flex: 1;
            color: #7E8EA8;
            font-size: 0.7rem;
            transition: all 0.2s ease;
            padding: 8px;
            border-radius: 30px;
            text-decoration: none;
            background: transparent;
            border: none;
        }

        .nav-item:hover {
            background: #EAF2FF;
            color: #2266CC;
        }

        .nav-item.active {
            color: #2266CC;
            background: #EAF2FF;
        }

        .nav-item i {
            display: block;
            font-size: 1.3rem;
            margin-bottom: 4px;
        }

        .nav-item span {
            font-size: 0.65rem;
            font-weight: 600;
        }

        .footer-note {
            font-size: 0.55rem;
            text-align: center;
            color: #8C9BB0;
            margin-top: 16px;
        }

        /* Loading Spinner */
        .loading-spinner {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #2266CC;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            z-index: 9999;
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9998;
        }

        .filter-chips {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .chip {
            padding: 8px 20px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .chip.active {
            background: #2266CC;
            color: white;
        }

        .chip.inactive {
            background: #F2F5F9;
            color: #2C3E55;
        }

        .chip:hover {
            transform: translateY(-2px);
        }

        .total-card {
            background: linear-gradient(135deg, #1A2D48 0%, #0F213B 100%);
            border-radius: 28px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            color: white;
        }

        .product-title {
            font-weight: 800;
            font-size: 1rem;
            color: #111F33;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .price {
            background: #E9F6EC;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #2C6B2F;
        }

        .earnings-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #EEF2F8;
        }

        .receive-btn {
            background: #2266CC;
            border: none;
            border-radius: 40px;
            padding: 6px 18px;
            font-size: 0.7rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .receive-btn:hover {
            background: #1a52a3;
            transform: scale(1.05);
        }

        /* Toast Notification */
        .toast-notification {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #333;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 0.9rem;
            z-index: 10000;
            display: none;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateX(-50%) translateY(100px);
                opacity: 0;
            }
            to {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
            }
        }

        .modal-content {
            border-radius: 28px;
        }
    </style>
    
    @stack('styles')
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "HOC Mining",
        "url": "{{ url('/') }}",
        "description": "Best cloud mining platform in India with daily returns",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "{{ url('/search?q={search_term_string}') }}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
</head>
<body>

<div class="loading-spinner" id="loadingSpinner"></div>
<div class="overlay" id="overlay"></div>
<div class="toast-notification" id="toastMessage"></div>

<div class="app-container" id="appContainer">
    <div class="app-inner" id="mainContent">
        <!-- Content loads here via AJAX -->
    </div>
</div>

<script>
    // Global AJAX function to load pages without reload
    function loadPage(url, pushState = true) {
        $('#loadingSpinner').show();
        $('#overlay').show();
        
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'html',
            success: function(response) {
                // Extract the main content
                var content = $(response).find('#mainContent').html();
                if (content) {
                    $('#mainContent').html(content);
                } else {
                    $('#mainContent').html(response);
                }
                
                if (pushState) {
                    window.history.pushState({path: url}, '', url);
                }
                
                // Update active nav item
                $('.nav-item').removeClass('active');
                if (url === '/' || url === '/dashboard') {
                    $('.nav-item[data-page="dashboard"]').addClass('active');
                } else if (url === '/mining') {
                    $('.nav-item[data-page="mining"]').addClass('active');
                }
                
                // Update page title
                document.title = $(response).filter('title').text() || 'HOC Mining';
                
                $('#loadingSpinner').hide();
                $('#overlay').hide();
                
                // Show toast
                showToast('Page loaded successfully!');
            },
            error: function() {
                $('#loadingSpinner').hide();
                $('#overlay').hide();
                showToast('Error loading page. Please try again.', 'error');
            }
        });
    }
    
    function showToast(message, type = 'success') {
        var toast = $('#toastMessage');
        toast.text(message);
        toast.css('background', type === 'error' ? '#dc3545' : '#28a745');
        toast.fadeIn(300);
        setTimeout(function() {
            toast.fadeOut(300);
        }, 2000);
    }
    
    // Handle browser back/forward buttons
    window.addEventListener('popstate', function(event) {
        loadPage(window.location.pathname, false);
    });
    
    // Initial page load
    $(document).ready(function() {
        loadPage(window.location.pathname, false);
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>