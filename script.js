document.addEventListener('DOMContentLoaded', () => {
    
    /* --- 1. Płynny scroll (Lenis) --- */
    const lenis = new Lenis();
    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    /* --- 2. Inicjalizacja AOS (Animacje przy przewijaniu) --- */
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100,
        easing: 'ease-in-out-cubic'
    });
    lenis.on('scroll', AOS.refresh);

    /* --- 3. Menu mobilne (Burger) --- */
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobile-menu');
    const navLinks = document.querySelectorAll('.mobile-nav a');

    if (burger) {
        burger.addEventListener('click', () => {
            burger.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            // Blokada scrolla przy otwartym menu
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        });
    }

    // Zamknięcie menu po kliknięciu w link
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            burger.classList.remove('active');
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
        });
    });

    /* --- 4. Efekt Header przy przewijaniu --- */
    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('header--scrolled');
        } else {
            header.classList.remove('header--scrolled');
        }
    });

    /* --- 5. FAQ Akordeon --- */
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

    /* --- 6. Logika formularza kontaktowego --- */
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
        // Перевод на польский: Rozwiąż działanie
        captchaLabel.innerText = `Rozwiąż działanie: ${num1} + ${num2} =`;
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
                // Сообщение об ошибке на польском
                alert('Błąd w obliczeniach! Spróbuj ponownie.');
                generateCaptcha();
                captchaInput.value = '';
                return;
            }

            const btn = contactForm.querySelector('button');
            const originalBtnText = btn.innerText;
            // Текст загрузки на польском
            btn.innerText = "System przetwarza...";
            btn.disabled = true;

            // Imitacja AJAX
            setTimeout(() => {
                formStatus.classList.add('show');
                contactForm.reset();
                generateCaptcha();
                btn.innerText = originalBtnText;
                btn.disabled = false;
            }, 1500);
        });
    }

    generateCaptcha();

    /* --- 7. Cookie Popup --- */
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieAccept = document.getElementById('cookie-accept');

    // Sprawdzenie, czy użytkownik zaakceptował cookies wcześniej
    if (!localStorage.getItem('cookies-accepted')) {
        setTimeout(() => {
            if (cookiePopup) cookiePopup.classList.add('show');
        }, 2000);
    }

    if (cookieAccept) {
        cookieAccept.addEventListener('click', () => {
            localStorage.setItem('cookies-accepted', 'true');
            cookiePopup.classList.remove('show');
        });
    }
});