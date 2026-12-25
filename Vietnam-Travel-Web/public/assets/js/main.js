document.addEventListener('DOMContentLoaded', function() {
    // 1. Xử lý Mobile Menu
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navMenu = document.getElementById('navMenu');
    
    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            const icon = mobileMenuBtn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            }
        });
    }

    // Khởi tạo nhận diện giọng nói
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

if (SpeechRecognition) {
    const recognition = new SpeechRecognition();
    
    // BẮT BUỘC CÓ DÒNG NÀY ĐỂ NHẬN DIỆN TIẾNG VIỆT
    recognition.lang = 'vi-VN'; 
    recognition.continuous = false; // Nghe xong 1 câu tự dừng
    recognition.interimResults = false; // Chỉ lấy kết quả cuối cùng

    // Khi bắt đầu bấm mic
    function startVoiceSearch() {
        try {
            recognition.start();
            console.log("🎤 Đang lắng nghe...");
        } catch (e) {
            console.error("Mic đang chạy rồi!", e);
        }
    }

    // Khi nhận diện thành công
    recognition.onresult = function(event) {
        const transcript = event.results[0][0].transcript;
        console.log("Đã nghe được:", transcript);
        
        // Điền vào ô input tìm kiếm
        const searchInput = document.querySelector('input[name="keyword"]') || document.getElementById('search-input');
        if (searchInput) {
            // Xóa dấu chấm cuối câu nếu có
            searchInput.value = transcript.replace(/\.$/, '');
            
            // Tự động submit form tìm kiếm luôn
            searchInput.form ? searchInput.form.submit() : null;
        }
    };

    // Khi bị lỗi (không nghe thấy gì, ngắt mic...)
    recognition.onerror = function(event) {
        console.warn("Lỗi nhận diện giọng nói:", event.error);
        if (event.error === 'no-speech') {
            // Hiển thị modal thông báo chưa nhận được giọng nói
            showVoiceErrorModal("Chưa nhận được giọng nói. Bạn thử nói to rõ hơn nhé!");
        } else if (event.error === 'not-allowed') {
            showVoiceErrorModal("Bạn đã chặn quyền Micro trên trình duyệt!");
        }
    };
}
    // 2. Xử lý Dropdown trên menu mobile
    const navDropdowns = document.querySelectorAll('.nav-dropdown');
    navDropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('a');
        if (link) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        }
    });
    
    // 3. Xử lý Category Dropdown
    const dropdownBtn = document.querySelector('.category-dropdown-btn');
    const dropdownWrapper = document.querySelector('.dropdown-wrapper');
    
    if (dropdownBtn && dropdownWrapper) {
        const categoryText = dropdownBtn.querySelector('span').textContent.trim();
        if (categoryText !== 'Tất cả danh mục') {
            dropdownWrapper.classList.add('active');
        }
        
        dropdownBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownWrapper.classList.toggle('active');
        });
        
        document.addEventListener('click', function(e) {
            if (!dropdownWrapper.contains(e.target)) {
                dropdownWrapper.classList.remove('active');
            }
        });
    }
    
    // 4. Xử lý Preview Ảnh
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // 5. Cuộn xuống phần bình luận
    const scrollBtn = document.getElementById('scrollToComments');
    if (scrollBtn) {
        scrollBtn.addEventListener('click', () => {
            const commentsSection = document.getElementById('comments');
            if (commentsSection) {
                commentsSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }
    
    // 6. Copy Link
    const copyLinkBtn = document.querySelector('.copy-link');
    if (copyLinkBtn) {
        copyLinkBtn.addEventListener('click', function() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Đã sao chép!';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });
    }

    const revealSelectors = [
        '.home-hero .hero-content-modern',
        '.destination-grid-premium > *',
        '.vietnam-map-promotion .promo-wrapper',
        '.about-page-wrapper > section',
        '.about-page-wrapper .story-text',
        '.about-page-wrapper .values-cards-grid > *',
        '.community-wrapper .community-hero .container',
        '.community-feed > .glass-card',
        '.profile-page-wrapper .profile-top-bar',
        '.profile-page-wrapper .profile-main-grid > *',
        '.ai-results-page .ai-banner-box',
        '.ai-results-page .tour-card-ai',
        '.tour-list-page .tour-list-heading',
        '.tour-list-page .tour-filter',
        '.tour-list-page .tour-list-card',
        '.tour-list-page .tour-list-empty',
        '.tour-detail-container .tour-main-img',
        '.tour-detail-container .tour-card-box',
        '.checkout-container .checkout-box',
        '.success-container .booking-success-alert',
        '.success-container .success-box',
        '.bookings-page .bookings-heading',
        '.bookings-page .booking-card',
        '.bookings-page .recommend-panel',
        '.bookings-page .recommend-card',
        '.auth-page-enhanced .auth-info-side',
        '.auth-page-enhanced .auth-glass-card'
    ];
    const revealElements = document.querySelectorAll(revealSelectors.join(','));
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (revealElements.length && !reduceMotion && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('motion-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

        revealElements.forEach((element, index) => {
            element.classList.add('motion-reveal');
            element.style.setProperty('--motion-delay', `${(index % 7) * 55}ms`);
            revealObserver.observe(element);
        });
    }
});

// 7. Hiệu ứng đổi màu Navbar khi cuộn chuột
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
});