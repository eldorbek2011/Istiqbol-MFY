<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> - Bosh Sahifa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-loader{position:fixed;inset:0;background:#ffffff;display:flex;align-items:center;justify-content:center;z-index:9999;transition:opacity .35s ease;pointer-events:none}
        .page-loader.hidden{opacity:0;visibility:hidden;pointer-events:none}
        .loader-content{display:flex;flex-direction:column;align-items:center;gap:12px}
        .spinner{width:56px;height:56px;border:6px solid #e9ecef;border-top-color:#0d6efd;border-radius:50%;animation:spin 1s linear infinite;box-shadow:0 0 0 4px #f8f9fa inset,0 0 12px rgba(13,110,253,.25)}
        .loader-text{font-weight:600;letter-spacing:.3px;animation:pulse 1.2s ease-in-out infinite}
        .loader-subtitle{color:#6c757d;font-size:.9rem}
        @keyframes spin{to{transform:rotate(360deg)}}
        @keyframes pulse{0%,100%{opacity:.6}50%{opacity:1}}
    </style>
</head>

<body>
<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-content">
        <div class="spinner"></div>
        <h2 class="loader-text">Istiqbol Mahallasi</h2>
        <p class="loader-subtitle">Yuklanmoqda...</p>
    </div>
</div>

<!-- Header -->
<header class="header">
    <div class="container">
        <div class="header-content">
            <div class="header-left">
                <img src="{{ asset('assets/image.png') }}" alt="Mahalla Logo" class="rais-photo">
                <div class="mahalla-info">
                    <h1 class="mahalla-name">Istiqbol Mahallasi</h1>
                    <p class="mahalla-subtitle">Fuqarolar yig'ini</p>
                </div>
            </div>
            <nav class="nav">
                <a href="#news">{{ __('messages.nav_news') }}</a>
                <a href="#announcements">{{ __('messages.nav_announcements') }}</a>
                <a href="#about">{{ __('messages.nav_about') }}</a>
                <a href="#gallery">{{ __('messages.nav_gallery') }}</a>
                <a href="#contact">{{ __('messages.nav_contact') }}</a>
                <div class="btn-group language-selector">
                    <button type="button" class="btn btn-light dropdown-toggle lang-btn" data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <i class="fas fa-globe me-2"></i>
                        <span class="current-lang">
                            @if(app()->getLocale() == 'uz')
                                O'zbek
                            @elseif(app()->getLocale() == 'ru')
                                Русский
                            @else
                                English
                            @endif
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end lang-dropdown-menu">
                        <li>
                            <a class="dropdown-item lang-option {{ app()->getLocale() == 'uz' ? 'active' : '' }}" href="{{ route('lang.switch', 'uz') }}" data-lang="uz">
                                <span class="flag-icon">🇺🇿</span>
                                <span class="lang-name">O'zbek</span>
                                @if(app()->getLocale() == 'uz')
                                    <i class="fas fa-check ms-auto text-primary"></i>
                                @endif
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item lang-option {{ app()->getLocale() == 'ru' ? 'active' : '' }}" href="{{ route('lang.switch', 'ru') }}" data-lang="ru">
                                <span class="flag-icon">🇷🇺</span>
                                <span class="lang-name">Русский</span>
                                @if(app()->getLocale() == 'ru')
                                    <i class="fas fa-check ms-auto text-primary"></i>
                                @endif
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item lang-option {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}" data-lang="en">
                                <span class="flag-icon">En</span>
                                <span class="lang-name">English</span>
                                @if(app()->getLocale() == 'en')
                                    <i class="fas fa-check ms-auto text-primary"></i>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</header>

@yield('content')

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h4>{{ __('messages.hero_title') }}</h4>
                <p>Toshkent shahar, Yakkasaroy tumani</p>
                <p><i class="fas fa-phone"></i> +998 71 234 56 78</p>
            </div>
            <div class="footer-section">
                <h4>{{ __('messages.news_section_title') }}</h4>
                <ul>
                    <li><a href="#news">{{ __('messages.nav_news') }}</a></li>
                    <li><a href="#announcements">{{ __('messages.nav_announcements') }}</a></li>
                    <li><a href="#about">{{ __('messages.nav_about') }}</a></li>
                    <li><a href="#contact">{{ __('messages.nav_contact') }}</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Ijtimoiy Tarmoqlar</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-telegram"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Mahalla Web. Barcha huquqlar himoyalangan.</p>
            <p class="creator">Yaratuvchi: <strong>Eldorbek Baxronov</strong></p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.lang-option').forEach(function(option){
    option.addEventListener('click', function(e){
        e.preventDefault();
        window.location.href = this.getAttribute('href');
    });
});

// 5s loader then hide
(function(){
  var loader=document.getElementById('pageLoader');
  if(!loader) return;
  function hide(){loader.classList.add('hidden');}
  setTimeout(hide, 5000);
})();

</script>