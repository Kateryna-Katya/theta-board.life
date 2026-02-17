document.addEventListener('DOMContentLoaded', () => {
    
    /* --- 1. Плавный скролл (Lenis) --- */
    const lenis = new Lenis();
    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    /* --- 2. Инициализация AOS (Анимации при скролле) --- */
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100,
        easing: 'ease-in-out-cubic'
    });
    lenis.on('scroll', AOS.refresh);

    /* --- 3. Мобильное меню (Burger) --- */
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobile-menu');
    const navLinks = document.querySelectorAll('.mobile-nav a');

    if (burger) {
        burger.addEventListener('click', () => {
            burger.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            // Блокировка скролла при открытом меню
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        });
    }

    // Закрытие меню при клике на ссылку
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            burger.classList.remove('active');
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
        });
    });

    /* --- 4. Header эффект при скролле --- */
    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('header--scrolled');
        } else {
            header.classList.remove('header--scrolled');
        }
    });

    /* --- 5. FAQ Аккордеон --- */
    document.querySelectorAll('.faq-item__trigger').forEach(trigger => {
        trigger.addEventListener('click', () => {
            const parent = trigger.parentNode;
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== parent) item.classList.remove('active');
            });
            parent.classList.toggle('active');
            setTimeout(() => { AOS.refresh(); }, 400);
        });
    });

    /* --- 6. Логика формы контактов --- */
    let captchaAnswer;
    const captchaLabel = document.getElementById('captcha-label');
    const captchaInput = document.getElementById('captcha-input');
    const phoneInput = document.getElementById('phone');
    const contactForm = document.getElementById('ai-form');
    const formStatus = document.getElementById('form-status');

    function generateCaptcha() {
        if (!captchaLabel) return;
        const num1 = Math.floor(Math.random() * 10) + 1;
        const num2 = Math.floor(Math.random() * 10) + 1;
        captchaAnswer = num1 + num2;
        captchaLabel.innerText = `Решите пример: ${num1} + ${num2} =`;
    }

    if (phoneInput) {
        phoneInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^0-9+]/g, '');
        });
    }

    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const userAnswer = parseInt(captchaInput.value);
            
            if (userAnswer !== captchaAnswer) {
                alert('Ошибка в примере! Попробуйте еще раз.');
                generateCaptcha();
                captchaInput.value = '';
                return;
            }

            const btn = contactForm.querySelector('button');
            btn.innerText = "Система обрабатывает...";
            btn.disabled = true;

            // Имитация AJAX
            setTimeout(() => {
                formStatus.classList.add('show');
                contactForm.reset();
                generateCaptcha();
            }, 1500);
        });
    }

    generateCaptcha();

    /* --- 7. Cookie Popup --- */
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieAccept = document.getElementById('cookie-accept');

    // Проверка, принимал ли пользователь куки ранее
    if (!localStorage.getItem('cookies-accepted')) {
        setTimeout(() => {
            cookiePopup.classList.add('show');
        }, 2000);
    }

    if (cookieAccept) {
        cookieAccept.addEventListener('click', () => {
            localStorage.setItem('cookies-accepted', 'true');
            cookiePopup.classList.remove('show');
        });
    }
});