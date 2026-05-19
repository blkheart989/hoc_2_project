<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'HOC Mining - Best Cloud Mining Platform India 2026')</title>
    <meta name="description" content="@yield('description', 'Earn daily profits up to 2.5% with HOC Mining. India\'s most trusted cloud mining platform.')">
    <meta name="keywords" content="@yield('keywords', 'HOC mining, cloud mining, crypto mining, earn daily, passive income')">
    <meta name="author" content="HOC Mining">
    <meta name="robots" content="index, follow">
    
    <meta property="og:title" content="@yield('og_title', 'HOC Mining Platform')">
    <meta property="og:description" content="@yield('og_description', 'Start your crypto mining journey with HOC')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="HOC Mining">
    
    <link rel="canonical" href="{{ url()->current() }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://code.jquery.com">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); font-family: 'Inter', sans-serif; min-height: 100vh; padding: 30px 20px; }
        .app-container { max-width: 450px; margin: 0 auto; background: #FFFFFF; border-radius: 36px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); overflow: hidden; }
        @media (min-width: 768px) { body { padding: 40px 30px; } .app-container { max-width: 700px; } }
        @media (min-width: 1024px) { body { padding: 50px 40px; } .app-container { max-width: 1000px; } }
        @media (min-width: 1280px) { body { padding: 60px; } .app-container { max-width: 1200px; } }
        .app-inner { padding: 24px 22px 30px 22px; }
        @media (min-width: 1024px) { .app-inner { padding: 30px 28px 35px 28px; } }
        .status-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 25px; }
        .time-badge, .user-id { background: #F2F4F8; padding: 6px 16px; border-radius: 40px; font-size: 0.85rem; font-weight: 600; }
        .user-id { background: #EFF2F9; color: #2266CC; cursor: pointer; }
        .wallet-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 35px; }
        .wallet-card { background: #FFF; border-radius: 24px; padding: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); cursor: pointer; transition: all 0.3s ease; }
        .wallet-card:hover { transform: translateY(-5px); }
        .wallet-card:first-child { border-top: 4px solid #FF914D; }
        .wallet-card:last-child { border-top: 4px solid #2CC1A0; }
        .wallet-label { font-size: 0.75rem; color: #6F7D95; margin-bottom: 10px; text-transform: uppercase; font-weight: 700; }
        .wallet-amount { font-size: 2rem; font-weight: 800; color: #1E293B; }
        .menu-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px 15px; margin: 35px 0; }
        .menu-item { text-align: center; cursor: pointer; padding: 12px 8px; transition: all 0.3s ease; border-radius: 20px; }
        .menu-item:hover { background: #F0F4FE; transform: translateY(-3px); }
        .menu-icon { font-size: 2rem; color: #3266E0; margin-bottom: 8px; }
        .menu-label { font-size: 0.75rem; font-weight: 600; color: #2C3E55; }
        .app-banner { background: linear-gradient(105deg, #F8FBFE 0%, #F0F5FD 100%); border-radius: 28px; padding: 15px 20px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px; cursor: pointer; }
        .app-banner:hover { transform: translateY(-3px); }
        .app-banner-left { display: flex; align-items: center; gap: 15px; }
        .app-icon { background: #FFFFFF; width: 55px; height: 55px; border-radius: 25px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: #1C6FB4; }
        .app-text { font-weight: 800; font-size: 1rem; color: #1F2F4A; }
        .app-sub { font-size: 0.7rem; color: #6C7E9E; }
        .download-icon { background: #E9F0FE; border-radius: 50px; padding: 10px 20px; font-size: 0.8rem; font-weight: 700; color: #2A62D4; }
        .bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 10px; border-radius: 50px; margin-top: 25px; }
        .nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.75rem; padding: 8px; border-radius: 40px; text-decoration: none; }
        .nav-item:hover { background: #EAF2FF; color: #2266CC; }
        .nav-item.active { color: #2266CC; background: #EAF2FF; }
        .nav-item i { display: block; font-size: 1.4rem; margin-bottom: 5px; }
        .footer-note { font-size: 0.6rem; text-align: center; color: #8C9BB0; margin-top: 20px; }
        .filter-chips { display: flex; gap: 12px; margin-bottom: 25px; flex-wrap: wrap; }
        .chip { padding: 10px 24px; border-radius: 40px; font-size: 0.8rem; font-weight: 600; cursor: pointer; }
        .chip.active { background: #2266CC; color: white; }
        .chip.inactive { background: #F2F5F9; color: #2C3E55; }
        .total-card { background: linear-gradient(135deg, #1A2D48 0%, #0F213B 100%); border-radius: 28px; padding: 20px 24px; margin-bottom: 28px; display: flex; justify-content: space-between; color: white; }
        .product-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .product-card { background: #FFFFFF; border-radius: 28px; padding: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); cursor: pointer; transition: all 0.3s ease; position: relative; border: 1px solid #f0f0f0; }
        .product-card:hover { transform: translateY(-5px); }
        .product-card.hot { background: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%); border: 2px solid #FF4444; }
        .hot-badge { position: absolute; top: -10px; right: 20px; background: #FF4444; color: white; padding: 5px 15px; border-radius: 50px; font-size: 0.75rem; font-weight: 800; }
        .product-title { font-weight: 800; font-size: 1.15rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; }
        .price { background: #E9F6EC; padding: 5px 14px; border-radius: 30px; font-size: 0.85rem; font-weight: 700; color: #2C6B2F; }
        .product-stats { margin: 15px 0; }
        .stat-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px dashed #F0F0F0; }
        .stat-row:last-child { border-bottom: none; }
        .stat-row span { font-size: 0.8rem; color: #6F7D95; }
        .stat-row strong { font-size: 0.85rem; color: #1E293B; }
        .text-success { color: #2CC1A0 !important; }
        .invest-btn { width: 100%; background: linear-gradient(135deg, #2266CC 0%, #1a52a3 100%); border: none; border-radius: 50px; padding: 12px; font-size: 0.9rem; font-weight: 700; color: white; cursor: pointer; margin-top: 10px; }
        .invest-btn:hover { transform: scale(1.02); }
        .earnings-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 15px; padding-top: 15px; border-top: 1px solid #EEF2F8; }
        .receive-btn { background: #2266CC; border: none; border-radius: 40px; padding: 8px 22px; color: white; cursor: pointer; }
        .time-row { display: flex; justify-content: flex-end; margin-bottom: 20px; }
        .no-more { text-align: center; font-size: 0.8rem; color: #9AABBF; margin: 30px 0; }
        .loading-spinner { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 60px; height: 60px; border: 5px solid #f3f3f3; border-top: 5px solid #2266CC; border-radius: 50%; animation: spin 1s linear infinite; z-index: 10000; }
        @keyframes spin { 0% { transform: translate(-50%, -50%) rotate(0deg); } 100% { transform: translate(-50%, -50%) rotate(360deg); } }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; }
        .toast-notification { position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); background: #28a745; color: white; padding: 14px 28px; border-radius: 50px; font-size: 0.9rem; z-index: 10001; display: none; }
        @media (max-width: 768px) { .product-list { grid-template-columns: 1fr; } }
        @media (min-width: 1280px) { .product-list { grid-template-columns: repeat(3, 1fr); } }
    </style>
    
    @stack('styles')
</head>
<body>

<div class="loading-spinner" id="loadingSpinner"></div>
<div class="overlay" id="overlay"></div>
<div class="toast-notification" id="toastMessage"></div>

<div class="app-container" id="appContainer">
    <div class="app-inner" id="mainContent">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
function loadPage(url, pushState) {
    if (pushState === undefined) pushState = true;
    $('#loadingSpinner').show();
    $('#overlay').show();
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'html',
        success: function(response) {
            var content = $(response).find('#mainContent').html();
            if (content) {
                $('#mainContent').html(content);
            } else {
                $('#mainContent').html(response);
            }
            if (pushState) {
                window.history.pushState({path: url}, '', url);
            }
            $('.nav-item').removeClass('active');
            if (url === '/' || url === '/dashboard') {
                $('.nav-item[data-page="dashboard"]').addClass('active');
            } else if (url === '/mining') {
                $('.nav-item[data-page="mining"]').addClass('active');
            } else if (url === '/wallet-history') {
                $('.nav-item[data-page="history"]').addClass('active');
            } else if (url === '/profile') {
                $('.nav-item[data-page="profile"]').addClass('active');
            }
            $('#loadingSpinner').hide();
            $('#overlay').hide();
        },
        error: function() {
            $('#loadingSpinner').hide();
            $('#overlay').hide();
            showToast('Error loading page', 'error');
        }
    });
}
function showToast(message, type) {
    if (type === undefined) type = 'success';
    var toast = $('#toastMessage');
    toast.text(message);
    toast.css('background', type === 'error' ? '#dc3545' : '#28a745');
    toast.fadeIn(300);
    setTimeout(function() { toast.fadeOut(300); }, 2500);
}
window.addEventListener('popstate', function(event) {
    loadPage(window.location.pathname, false);
});
$(document).ready(function() {
    var path = window.location.pathname;
    if (path === '/' || path === '/dashboard') {
        $('.nav-item[data-page="dashboard"]').addClass('active');
    } else if (path === '/mining') {
        $('.nav-item[data-page="mining"]').addClass('active');
    } else if (path === '/wallet-history') {
        $('.nav-item[data-page="history"]').addClass('active');
    } else if (path === '/profile') {
        $('.nav-item[data-page="profile"]').addClass('active');
    }
});
</script>
@stack('scripts')
</body>
</html>