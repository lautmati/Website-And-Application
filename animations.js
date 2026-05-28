// ============================================
// BDG Ultra 100 - Advanced Scroll Animations
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // ========== CONFIGURATION ==========
    const config = {
        revealOffset: 100,
        parallaxSpeed: 0.5,
        enableParallax: true,
        enableCounter: true,
        enableRipple: true
    };
    // 1. Scroll Reveal Animation
    const revealElements = document.querySelectorAll('[data-reveal]');
    
    const revealOnScroll = () => {
        revealElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementBottom = element.getBoundingClientRect().bottom;
            
            if (elementTop < window.innerHeight && elementBottom > 0) {
                element.classList.add('revealed');
            }
        });
    };
    
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Initial check
    
    // 2. Smooth Scroll for Anchor Links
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
    
    // 3. Number Counter Animation
    const animateCounter = (element) => {
        const target = parseInt(element.getAttribute('data-count'));
        let current = 0;
        const increment = target / 30;
        
        const counter = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(counter);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 30);
    };
    
    const counters = document.querySelectorAll('[data-count]');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                entry.target.classList.add('counted');
                animateCounter(entry.target);
            }
        });
    });
    
    counters.forEach(counter => counterObserver.observe(counter));
    
    // 4. Button Ripple Effect
    const addRippleEffect = (button) => {
        button.addEventListener('click', function(e) {
            // Only add ripple if the click was on the element itself
            if (this.tagName === 'BUTTON' || this.classList.contains('shiny-button') || this.classList.contains('accent-btn')) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');
                ripple.style.position = 'absolute';
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            }
        });
    };
    
    const buttons = document.querySelectorAll('button, [role="button"]');
    buttons.forEach(button => addRippleEffect(button));
    
    // 5. Navbar Scroll Effect
    let lastScrollTop = 0;
    const navbar = document.querySelector('nav');
    
    if (navbar) {
        window.addEventListener('scroll', () => {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > 100) {
                navbar.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.5)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.boxShadow = 'rgba(0, 0, 0, 0.1) 0 4px 6px -1px';
                navbar.style.backdropFilter = 'none';
            }
            
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        });
    }
    
    // 6. Card Hover Animation
    const cards = document.querySelectorAll('[data-card]');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.01)';
            this.style.boxShadow = '0 20px 40px rgba(220, 38, 38, 0.2)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '';
        });
    });
    
    // 7. Navbar Links Animation
    const navLinks = document.querySelectorAll('nav a:not([href*="dashboard"]):not([href*="login"]):not([href*="register"]):not([href*="logout"])');
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.color = '#ef4444'; // red-600
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.color = '';
        });
    });
    
    // 8. Fade In on Load
    const fadeInElements = document.querySelectorAll('[data-fade-in]');
    fadeInElements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.animation = `fadeIn 0.8s ease ${index * 0.1}s forwards`;
    });
    
    // 9. Icon Float Animation
    const floatingIcons = document.querySelectorAll('[data-float]');
    floatingIcons.forEach(icon => {
        icon.style.animation = 'float 3s ease-in-out infinite';
    });
    
    // 10. Progress Bar Animation
    const progressBars = document.querySelectorAll('[data-progress]');
    const progressObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progress = entry.target.getAttribute('data-progress');
                entry.target.style.width = progress + '%';
                entry.target.style.transition = 'width 1.5s ease';
            }
        });
    });
    
    progressBars.forEach(bar => progressObserver.observe(bar));
    
    // 11. Page Load Animation
    const pageLoadAnimation = () => {
        document.body.style.animation = 'pageLoad 0.5s ease-out';
    };
    pageLoadAnimation();
    
    // 12. Scroll to top button
    const scrollTopBtn = document.createElement('button');
    scrollTopBtn.innerHTML = '<i class="fas fa-chevron-up"></i>';
    scrollTopBtn.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #dc2626, #7f1d1d);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        z-index: 100;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        transition: all 0.3s ease;
        font-size: 20px;
        line-height: 50px;
        text-align: center;
    `;
    
    document.body.appendChild(scrollTopBtn);
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollTopBtn.style.display = 'block';
            scrollTopBtn.style.animation = 'slideInUp 0.3s ease';
        } else {
            scrollTopBtn.style.display = 'none';
        }
    });
    
    scrollTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    scrollTopBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
        this.style.boxShadow = '0 8px 20px rgba(220, 38, 38, 0.6)';
    });
    
    scrollTopBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
        this.style.boxShadow = '0 4px 12px rgba(220, 38, 38, 0.4)';
    });
});

// CSS Animations (inject into document)
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pageLoad {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }
    
    @keyframes glow {
        0%, 100% {
            box-shadow: 0 0 5px rgba(220, 38, 38, 0.3);
        }
        50% {
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.6);
        }
    }
    
    @keyframes shimmer {
        0% {
            background-position: -1000px 0;
        }
        100% {
            background-position: 1000px 0;
        }
    }
    
    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }
    
    .revealed {
        animation: fadeIn 0.8s ease forwards !important;
    }
    
    .ripple {
        position: absolute !important;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.7);
        transform: scale(0);
        animation: rippleAnimation 0.6s ease-out;
        pointer-events: none;
    }
    
    @keyframes rippleAnimation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    /* Smooth transitions for all interactive elements */
    button, a, input, textarea, select {
        transition: all 0.3s ease !important;
    }
    
    /* Card hover glow effect */
    [data-card]:hover {
        box-shadow: 0 0 20px rgba(220, 38, 38, 0.3) !important;
    }
    
    /* Smooth color transitions */
    .text-red-400, .text-red-500, .text-red-600 {
        transition: color 0.3s ease;
    }
    
    /* Loading skeleton animation */
    @keyframes skeleton-loading {
        0% {
            background-color: #1f2937;
        }
        50% {
            background-color: #374151;
        }
        100% {
            background-color: #1f2937;
        }
    }
    
    .skeleton {
        animation: skeleton-loading 1s linear infinite;
    }
    
    /* Input focus animation */
    input:focus, textarea:focus, select:focus {
        box-shadow: 0 0 15px rgba(220, 38, 38, 0.3) !important;
    }
    
    /* Link hover underline animation */
    a {
        position: relative;
    }
    
    a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #dc2626, #7f1d1d);
        transition: width 0.3s ease;
    }
    
    a:hover::after {
        width: 100%;
    }
`;
document.head.appendChild(style);
