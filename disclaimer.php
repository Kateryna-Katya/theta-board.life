<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $domainTitle ?> — Sztuka tworzenia asystentów AI
    </title>
<link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3C!-- AI Core Symbol --%3E%3Ccircle cx='32' cy='32' r='12' fill='%23D9C5B2'/%3E%3C!-- Data Orbit Ring --%3E%3Cpath d='M32 6C17.64 6 6 17.64 6 32C6 46.36 17.64 58 32 58C46.36 58 58 46.36 58 32' stroke='%23D9C5B2' stroke-width='4' stroke-linecap='round' fill='none' stroke-dasharray='15 25'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <?= $domainTitle ?>
            </a>

            <nav class="nav" id="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Główna</a></li>
                    <li><a href="./#capabilities" class="nav__link">Możliwości</a></li>
                    <li><a href="./#process" class="nav__link">Proces</a></li>
                    <li><a href="./#blog" class="nav__link">Blog</a></li>
                    <li><a href="./#faq" class="nav__link">FAQ</a></li>
                </ul>
            </nav>

            <a href="./#contact" class="btn btn--outline header__btn">
                <span>Kontakt</span>
            </a>

            <button class="burger" id="burger" aria-label="Menu">
                <span></span>
            </button>
        </div>
    </header>
<main>
    <section class="pages">
        <div class="container">
            <h1 data-aos="fade-up">Zastrzeżenie (Disclaimer)</h1>

            <p data-aos="fade-up" data-aos-delay="100">
                <strong>Informacje ogólne:</strong> Wszystkie materiały, recenzje techniczne i dane 
                publikowane na platformie <strong><?= $domainTitle ?></strong> mają charakter wyłącznie 
                informacyjno-edukacyjny. Nie stanowią one i nie powinny być 
                traktowane jako profesjonalny audyt techniczny, porada prawna w zakresie ochrony danych, 
                oferta publiczna ani wezwanie do automatyzacji krytycznych procesów biznesowych bez uprzednich testów.
            </p>

            <p data-aos="fade-up" data-aos-delay="200">
                <strong>Brak gwarancji:</strong> Zespół <strong><?= $domainTitle ?></strong> nie udziela żadnych gwarancji 
                dotyczących bezbłędnego działania modeli neuronowych, kompletności ani aktualności prezentowanych na blogu 
                kodów i algorytmów. Wszelkie wzmianki o skuteczności asystentów AI, programach dochodu pasywnego poprzez boty czy dotychczasowych 
                wynikach wdrożeń nie gwarantują podobnych wskaźników w przyszłości. 
                Indywidualne rezultaty Państwa działalności zależą od wielu czynników, w tym warunków technicznych w Polsce i UE, i mogą istotnie 
                odbiegać od przedstawionych przypadków.
            </p>

            <p data-aos="fade-up" data-aos-delay="300">
                <strong>Ograniczenie odpowiedzialności:</strong> Administracja strony <strong><?= $fullDomain ?></strong>, 
                jej właściciele i podmioty powiązane nie ponoszą odpowiedzialności za 
                jakiekolwiek bezpośrednie lub pośrednie straty, awarie w działaniu API lub działania 
                podjęte przez Państwa na podstawie informacji z tego zasobu. Pełna 
                odpowiedzialność za korzystanie z zaproponowanych metodologii i możliwe konsekwencje 
                dla Państwa infrastruktury cyfrowej spoczywa wyłącznie na użytkowniku. Treści platformy <strong><?= $domainTitle ?></strong> są gromadzone ze 
                źródeł uznawanych za wiarygodne i aktualne w momencie publikacji.
            </p>

            <p data-aos="fade-up" data-aos-delay="400">
                <strong>Ostrzeżenie o ryzyku:</strong> Każda działalność związana z integracją 
                sztucznej inteligencji w logikę biznesową lub inwestycje w nowe projekty technologiczne wiąże się z 
                wysokim poziomem ryzyka. Przed podjęciem 
                jakichkolwiek ważnych decyzji strategicznych stanowczo zalecamy przeprowadzenie 
                własnego badania technicznego i skonsultowanie się z wykwalifikowanym 
                niezależnym specjalistą w dziedzinie cyberbezpieczeństwa.
            </p>

            <p data-aos="fade-up" data-aos-delay="500">
                <strong>Potwierdzenie użytkownika:</strong> Kontynuując korzystanie ze 
                strony <strong><?= $domainTitle ?></strong>, potwierdzają Państwo, że ukończyli 18 lat, 
                działają z własnej woli, w pełni rozumieją i akceptują wszystkie 
                wymienione ryzyka oraz warunki niniejszego zastrzeżenia.
            </p>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(217, 197, 178, 0.1);" data-aos="fade-in">
                <p style="font-size: 0.9rem; opacity: 0.5;">Ostatnia aktualizacja: Luty 2026</p>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__col">
                <a href="./#hero" class="logo footer__logo">
                    <span class="logo__dot"></span>
                    <?= $domainTitle ?>
                </a>
                <p class="footer__description">
                    Tworzymy rozwiązania, które zmieniają zasady gry. Od prostych interfejsów czatowych po złożone ekosystemy neuronowe.
                </p>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Nawigacja</h4>
                <ul class="footer__links">
                    <li><a href="./#hero">Główna</a></li>
                    <li><a href="./#capabilities">Możliwości</a></li>
                    <li><a href="./#process">Proces</a></li>
                    <li><a href="./#blog">Blog</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Dokumenty</h4>
                <ul class="footer__links">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Kontakt</h4>
                <ul class="footer__contacts">
                    <li>
                        <a href="tel:+48221074851">+48 22 107 48 51</a>
                    </li>
                    <li>
                        <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                    </li>
                    <li>
                        <span>ul. Marszałkowska 126, 00-008 Warszawa, Polska</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container footer__bottom">
            <p>&copy; 2026 <?= $domainTitle ?>. Platforma dostępna w Europie.</p>
        </div>
    </footer>
<div class="mobile-menu" id="mobile-menu">
    <nav class="mobile-nav">
        <ul>
            <li><a href="./#hero">Główna</a></li>
            <li><a href="./#capabilities">Możliwości</a></li>
            <li><a href="./#process">Proces</a></li>
            <li><a href="./#blog">Blog</a></li>
            <li><a href="./#faq">FAQ</a></li>
            <li><a href="./#contact" class="btn btn--beige">Kontakt</a></li>
        </ul>
    </nav>
</div>

<div id="cookie-popup" class="cookie-popup">
    <div class="cookie-popup__content">
        <p>Ta strona używa plików cookies w celu poprawy działania. Więcej szczegółów w naszej <a href="./cookies.php">Polityce Cookies</a>.</p>
        <button id="cookie-accept" class="btn btn--beige btn--sm">Akceptuj</button>
    </div>
</div>
<script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/studio-freight/lenis@1.0.19/bundled/lenis.min.js"></script>
    <script src="script.js"></script>
</body>

</html>