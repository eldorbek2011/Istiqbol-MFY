// Page Loader
window.addEventListener('load', function() {
    const loader = document.getElementById('pageLoader');
    setTimeout(function() {
        loader.classList.add('hidden');
        setTimeout(function() {
            loader.style.display = 'none';
        }, 500);
    }, 800);
});

// Yangiliklar Modal
// newsData is now defined in the welcome.blade.php template

function openNewsModal(newsId) {
    const modal = document.getElementById('newsModal');
    const modalBody = document.getElementById('modalBody');
    const news = newsData[newsId];
    
    if (!news) {
        console.error('News not found:', newsId);
        return;
    }
    
    modalBody.innerHTML = `
        <img src="${news.image}" alt="${news.title}" style="width: 100%; border-radius: 8px; margin-bottom: 20px;">
        <span style="color: #6b7280; font-size: 14px;"><i class="far fa-calendar"></i> ${news.date}</span>
        <h2 style="margin: 15px 0 20px; color: #1f2937; font-size: 28px;">${news.title}</h2>
        <div style="color: #4b5563; line-height: 1.8; font-size: 16px;">
            ${news.content}
        </div>
    `;
    
    modal.classList.add('active');
}

function closeNewsModal() {
    const modal = document.getElementById('newsModal');
    modal.classList.remove('active');
}

// Lightbox
let currentLightboxImage = 0;
let galleryImages = [];

// Initialize gallery from DOM
function initGallery() {
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryImages = [];
    
    galleryItems.forEach((item, index) => {
        const imageUrl = item.getAttribute('data-image');
        if (imageUrl) {
            galleryImages.push(imageUrl);
        }
        
        // Add click event
        item.addEventListener('click', function() {
            openLightbox(parseInt(item.getAttribute('data-index')));
        });
    });
}

function openLightbox(imageIndex) {
    currentLightboxImage = imageIndex;
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    
    if (galleryImages.length > 0) {
        lightboxImg.src = galleryImages[imageIndex];
    }
    lightbox.classList.add('active');
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.remove('active');
}

function changeLightboxImage(direction) {
    currentLightboxImage += direction;
    
    const totalImages = galleryImages.length;
    
    if (currentLightboxImage >= totalImages) {
        currentLightboxImage = 0;
    }
    if (currentLightboxImage < 0) {
        currentLightboxImage = totalImages - 1;
    }
    
    const lightboxImg = document.getElementById('lightboxImg');
    if (galleryImages.length > 0) {
        lightboxImg.src = galleryImages[currentLightboxImage];
    }
}

// Lightbox va Modal yopish (tashqi bosish)
window.onclick = function(event) {
    const lightbox = document.getElementById('lightbox');
    const modal = document.getElementById('newsModal');
    
    if (event.target === lightbox) {
        closeLightbox();
    }
    if (event.target === modal) {
        closeNewsModal();
    }
}

// Lightbox klaviatura navigatsiyasi
document.addEventListener('keydown', function(event) {
    const lightbox = document.getElementById('lightbox');
    
    if (lightbox.classList.contains('active')) {
        if (event.key === 'ArrowLeft') {
            changeLightboxImage(-1);
        } else if (event.key === 'ArrowRight') {
            changeLightboxImage(1);
        } else if (event.key === 'Escape') {
            closeLightbox();
        }
    }
});

// Kontakt Forma
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalButtonText = submitButton.textContent;
    
    // Disable button and show loading
    submitButton.disabled = true;
    submitButton.textContent = 'Yuborilmoqda...';
    
    fetch('/contact', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Rahmat! Sizning xabaringiz qabul qilindi. Tez orada siz bilan bog\'lanamiz.');
            this.reset();
        } else {
            alert('Xatolik yuz berdi. Iltimos qaytadan urinib ko\'ring.');
        }
    })
    .catch(error => {
        console.error('Xatolik:', error);
        alert('Xatolik yuz berdi. Iltimos qaytadan urinib ko\'ring.');
    })
    .finally(() => {
        // Re-enable button
        submitButton.disabled = false;
        submitButton.textContent = originalButtonText;
    });
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Til Almashtirish (Language Switcher) - Laravel Version
// Use AJAX to switch languages on the server side

document.querySelectorAll('.lang-option').forEach((option) => {
    option.addEventListener('click', function(e) {
        e.preventDefault();
        const lang = this.getAttribute('data-lang');
        
        // Redirect to the language switch route
        window.location.href = `/lang/${lang}`;
    });
});

// Load saved language
window.addEventListener('load', function() {
    const savedLang = localStorage.getItem('mahallaLang');
    if (savedLang && translations[savedLang]) {
        switchLanguage(savedLang);
    }
});

// Scroll animatsiyasi
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Animatsiya uchun elementlarni tanlash
document.addEventListener('DOMContentLoaded', function() {
    const animatedElements = document.querySelectorAll('.news-card, .announcement-item, .info-card, .gallery-item');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
    
    // Initialize gallery
    initGallery();
});