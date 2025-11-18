@extends('layouts.siteLayout')
@section('content')
<!-- Hero Section -->
<section class="hero" style="background-image: url('assets/image.png'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 470px; background-attachment: fixed; width: 100%;">
    <div class="hero-overlay">
        <div class="container">
            <h2 class="hero-title">{{ __('messages.hero_title') }}</h2>
            <p class="hero-text">{{ __('messages.hero_text') }}</p>
        </div>
    </div>
</section>

<!-- Yangiliklar -->
<section id="news" class="news-section">
    <div class="container">
        <h2 class="section-title">{{ __('messages.news_section_title') }}</h2>
        <div class="news-grid">
            @forelse($news as $item)
            <div class="news-card">
                <div class="news-image">
                    @if($item->image)
                        <img src="{{ asset($item->image) }}" alt="{{ $item->{'name_' . ($lang ?? 'uz')} ?? $item->name_uz }}">
                    @else
                        <img src="assets/news1.jpg" alt="{{ $item->{'name_' . ($lang ?? 'uz')} ?? $item->name_uz }}">
                    @endif
                </div>
                <div class="news-content">
                    <span class="news-date"><i class="far fa-calendar"></i> {{ $item->created_at->format('d M, Y') }}</span>
                    <h3 class="news-title">{{ Str::limit($item->{'name_' . ($lang ?? 'uz')} ?? $item->name_uz, 60) }}</h3>
                    <p class="news-excerpt">{{ Str::limit(strip_tags($item->{'body_' . ($lang ?? 'uz')} ?? $item->body_uz), 120) }}</p>
                    <a class="btn btn-primary" href="{{ route('news.show', $item) }}">{{ __('messages.news_read_more') }}</a>
                </div>
            </div>
            @empty
            <div class="news-card">
                <div class="news-image">
                    <img src="assets/news1.jpg" alt="{{ $item->{'name_' . ($lang ?? 'uz')} ?? $item->name_uz }}">
                </div>
                <div class="news-content">
                    <span class="news-date"><i class="far fa-calendar"></i> 15 Noyabr, 2025</span>
                    <h3 class="news-title">Mahallada yangi bog'cha ochildi</h3>
                    <p class="news-excerpt">Istiqbol mahallasida zamonaviy jihozlar bilan ta'minlangan yangi bolalar
                        bog'chasi o'z eshiklarini ochdi. Bog'cha 150 ta bolani qabul qiladi.</p>
                    <button class="btn btn-primary" onclick="alert('{{ __('messages.news_no_data') }}')">{{ __('messages.news_read_more') }}</button>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- E'lonlar -->
<section id="announcements" class="announcements-section">
    <div class="container">
        <h2 class="section-title">{{ __('messages.announcements_section_title') }}</h2>
        <div class="announcements-list">
            @forelse($announcements as $item)
            <div class="announcement-item">
                <div class="announcement-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="announcement-content">
                    <span class="announcement-date">{{ $item->created_at->format('d M, Y') }}</span>
                    <h3 class="announcement-title">{{ $item->{'title_' . ($lang ?? 'uz')} ?? $item->title_uz }}</h3>
                    <p class="announcement-text">{{ Str::limit(strip_tags($item->{'body_' . ($lang ?? 'uz')} ?? $item->body_uz), 150) }}</p>
                </div>
            </div>
            @empty
            <div class="announcement-item">
                <div class="announcement-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="announcement-content">
                    <span class="announcement-date">16 Noyabr, 2025</span>
                    <h3 class="announcement-title">Aholi yig'ilishi</h3>
                    <p class="announcement-text">18-noyabr soat 16:00 da mahalla binosi oldida aholi yig'ilishi
                        bo'lib o'tadi. Barcha aholidan qatnashish so'raladi.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Mahalla Haqida -->
<section id="about" class="about-section">
    <div class="container">
        <h2 class="section-title">{{ __('messages.about_section_title') }}</h2>
        <div class="about-grid">
            <div class="about-info">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>{{ __('messages.about_founded_year') }}</h3>
                    <p>1998-yil</p>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>{{ __('messages.about_population') }}</h3>
                    <p>{{ $statistics ? number_format($statistics->population) : '4,580' }} kishi</p>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>{{ __('messages.about_households') }}</h3>
                    <p>{{ $statistics ? number_format($statistics->households) : '1,150' }} ta</p>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3>{{ __('messages.about_area') }}</h3>
                    <p>{{ $statistics ? $statistics->area : '2.5' }} km²</p>
                </div>
            </div>

            <div class="about-leader">
                <div class="leader-card">
                    @if($chairman)
                        <img src="{{ $chairman->image ? asset($chairman->image) : 'assets/rais-full.jpg' }}" alt="Mahalla Rais" class="leader-photo">
                        <h3>{{ __('messages.about_chairman') }}</h3>
                        <h4>{{ $chairman->{'name_' . ($lang ?? 'uz')} ?? $chairman->name_uz }}</h4>
                        <p class="leader-bio">
                            {{ $chairman->{'description_' . ($lang ?? 'uz')} ?? $chairman->description_uz ?? '2020-yildan beri Istiqbol mahallasi fuqarolar yig\'ini raisi lavozimida faoliyat yuritib kelmoqda. Mahalla rivojlanishiga katta hissa qo\'shmoqda. O\'z ishiga mas\'uliyat bilan yondashadi va aholi manfaatlarini doimo birinchi o\'ringa qo\'yadi.' }}
                        </p>
                        <div class="leader-contact">
                            <p><i class="fas fa-phone"></i> {{ __('messages.about_chairman_phone') }}: {{ $chairman->phone }}</p>
                            <p><i class="fas fa-clock"></i> {{ __('messages.about_chairman_reception') }}: {{ $chairman->reception_days }}</p>
                        </div>
                    @else
                        <img src="assets/rais-full.jpg" alt="Mahalla Rais" class="leader-photo">
                        <h3>{{ __('messages.about_chairman') }}</h3>
                        <h4>Abdullaev Jahongir Rustamovich</h4>
                        <p class="leader-bio">
                            2020-yildan beri Istiqbol mahallasi fuqarolar yig'ini raisi lavozimida faoliyat yuritib kelmoqda. Mahalla rivojlanishiga katta hissa qo'shmoqda. O'z ishiga mas'uliyat bilan yondashadi va aholi manfaatlarini doimo birinchi o'ringa qo'yadi.
                        </p>
                        <div class="leader-contact">
                            <p><i class="fas fa-phone"></i> {{ __('messages.about_chairman_phone') }}: +998 90 123 45 67</p>
                            <p><i class="fas fa-clock"></i> {{ __('messages.about_chairman_reception') }}: Du-Ju, 14:00-17:00</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Xarita -->
        <div class="map-container">
            <h3>{{ __('messages.about_address') }}</h3>
            <div class="map-wrapper">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d719.40572592822!2d68.66258103092338!3d40.64273800812767!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38adf16b0c2c7103%3A0xecbabf09fbef755c!2sISTIQBOL%20MFY!5e1!3m2!1suz!2s!4v1763314799670!5m2!1suz!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<!-- Galereya -->
<section id="gallery" class="gallery-section">
    <div class="container">
        <h2 class="section-title">{{ __('messages.gallery_section_title') }}</h2>
        <div class="gallery-grid">
            @forelse($galleries as $index => $gallery)
            <div class="gallery-item" data-index="{{ $index }}" data-image="{{ asset($gallery->image) }}">
                <img src="{{ asset($gallery->image) }}" alt="Galereya {{ $index + 1 }}">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            @empty
            <div class="gallery-item" data-index="0" data-image="assets/gallery1.jpg">
                <img src="assets/gallery1.jpg" alt="Galereya 1">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            <div class="gallery-item" data-index="1" data-image="assets/gallery2.jpg">
                <img src="assets/gallery2.jpg" alt="Galereya 2">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            <div class="gallery-item" data-index="2" data-image="assets/gallery3.jpg">
                <img src="assets/gallery3.jpg" alt="Galereya 3">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Bog'lanish -->
<section id="contact" class="contact-section">
    <div class="container">
        <h2 class="section-title">{{ __('messages.contact_section_title') }}</h2>
        <div class="contact-grid">
            <div class="contact-info">
                <h3>{{ __('messages.contact_info') }}</h3>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>{{ __('messages.contact_address') }}</h4>
                        <p>Sirdaryo Tumani Istiqbol MFY</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>{{ __('messages.contact_chairman_phone') }}</h4>
                        <p>+998 99 308 04 03</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>{{ __('messages.contact_email') }}</h4>
                        <p>istiqbolmahalla@gmail.com</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>{{ __('messages.contact_working_hours') }}</h4>
                        <p>Dushanba - Juma: 9:00 - 18:00</p>
                        <p>Shanba: 9:00 - 14:00</p>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrapper">
                <h3>{{ __('messages.contact_form_title') }}</h3>
                <form class="contact-form" id="contactForm">
                    @csrf
                    <div class="form-group">
                        <label for="name">{{ __('messages.contact_form_name') }}</label>
                        <input type="text" id="name" name="name" required placeholder="{{ __('messages.contact_form_name_placeholder') }}">
                    </div>
                    <div class="form-group">
                        <label for="phone">{{ __('messages.contact_form_phone') }}</label>
                        <input type="tel" id="phone" name="phone" required placeholder="{{ __('messages.contact_form_phone_placeholder') }}">
                    </div>
                    <div class="form-group">
                        <label for="message">{{ __('messages.contact_form_message') }}</label>
                        <textarea id="message" name="message" rows="5" required
                                  placeholder="{{ __('messages.contact_form_message_placeholder') }}"></textarea>
                    </div>
                    <button type="submit" class="btn btn-submit">{{ __('messages.contact_form_submit') }}</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox -->
<div id="lightbox" class="lightbox" aria-hidden="true">
    <button class="lightbox-btn lightbox-close" onclick="closeLightbox()" aria-label="Close">&times;</button>
    <img id="lightboxImg" src="" alt="" />
    <button class="lightbox-btn lightbox-prev" onclick="changeLightboxImage(-1)" aria-label="Previous">&#10094;</button>
    <button class="lightbox-btn lightbox-next" onclick="changeLightboxImage(1)" aria-label="Next">&#10095;</button>
    <div class="lightbox-backdrop" onclick="closeLightbox()"></div>
    <style>
    .lightbox{position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:1050}
    .lightbox.active{display:flex}
    .lightbox-backdrop{position:absolute;inset:0;background:rgba(0,0,0,.7)}
    .lightbox img{position:relative;max-width:90vw;max-height:80vh;border-radius:8px;box-shadow:0 10px 30px rgba(0,0,0,.35)}
    .lightbox-btn{position:absolute;background:rgba(255,255,255,.85);border:none;border-radius:50%;width:40px;height:40px;color:#111;display:flex;align-items:center;justify-content:center;cursor:pointer}
    .lightbox-close{top:20px;right:20px;font-size:24px}
    .lightbox-prev{left:30px}
    .lightbox-next{right:30px}
    </style>

    <script>
    let currentLightboxImage = 0;
    let galleryImages = [];
    function initGallery(){
        const items=document.querySelectorAll('.gallery-item');
        galleryImages=[];
        items.forEach((item)=>{
            const url=item.getAttribute('data-image');
            if(url) galleryImages.push(url);
            item.addEventListener('click',function(){
                const idx=parseInt(item.getAttribute('data-index'))||0;
                openLightbox(idx);
            });
        });
    }
    function openLightbox(idx){
        currentLightboxImage=idx;
        const lb=document.getElementById('lightbox');
        const img=document.getElementById('lightboxImg');
        img.src=galleryImages[idx];
        lb.classList.add('active');
    }
    function closeLightbox(){
        document.getElementById('lightbox').classList.remove('active');
    }
    function changeLightboxImage(dir){
        currentLightboxImage+=dir;
        const total=galleryImages.length;
        if(currentLightboxImage>=total) currentLightboxImage=0;
        if(currentLightboxImage<0) currentLightboxImage=total-1;
        const img=document.getElementById('lightboxImg');
        img.src=galleryImages[currentLightboxImage];
    }
    document.addEventListener('keydown',function(e){
        const lb=document.getElementById('lightbox');
        if(lb.classList.contains('active')){
            if(e.key==='ArrowLeft') changeLightboxImage(-1);
            else if(e.key==='ArrowRight') changeLightboxImage(1);
            else if(e.key==='Escape') closeLightbox();
        }
    });
    document.addEventListener('DOMContentLoaded',initGallery);
    </script>
</div>
@endsection
