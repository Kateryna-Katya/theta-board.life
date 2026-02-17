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
            <h1 data-aos="fade-up">Polityka plików cookie</h1>

            <p data-aos="fade-up" data-aos-delay="100">
                Witamy na <strong><?= $domainTitle ?></strong>! Aby poprawić Twoje doświadczenia 
                podczas interakcji z naszą platformą projektowania asystentów AI, zapewnić jej poprawne działanie 
                oraz analizować aktywność użytkowników, używamy plików cookie i 
                podobnych technologii. Niniejsza polityka szczegółowo wyjaśnia, jakie 
                technologie stosujemy, w jakich celach oraz jak możesz nimi zarządzać.
            </p>

            <h2 data-aos="fade-up">Czym są pliki cookie?</h2>
            <p data-aos="fade-up">
                Plik cookie to niewielki fragment danych (plik tekstowy), 
                który witryna internetowa zapisuje na Twoim urządzeniu (komputerze, tablecie 
                lub smartfonie) podczas jej odwiedzania. Pozwala to platformie 
                <strong><?= $domainTitle ?></strong> "pamiętać" Twoje działania i preferencje 
                (np. język interfejsu, ustawienia regionalne dla Polski i inne parametry) 
                przez określony czas, dzięki czemu nie musisz wprowadzać ich 
                ponownie przy każdej wizycie.
            </p>

            <h2 data-aos="fade-up">Jakie rodzaje plików cookie wykorzystujemy?</h2>
            <p data-aos="fade-up">
                Pliki cookie używane w witrynie <strong><?= $fullDomain ?></strong> klasyfikujemy 
                według następujących kategorii:
            </p>
            <ul class="pages__list" data-aos="fade-up">
                <li>
                    <strong>Niezbędne pliki cookie:</strong> Pliki te są kluczowe 
                    dla funkcjonowania serwisu i bezpieczeństwa Twoich danych. Pozwalają one na 
                    poruszanie się po stronach <strong><?= $domainTitle ?></strong> i korzystanie z funkcji bloga.
                </li>
                <li>
                    <strong>Analityczne i wydajnościowe pliki cookie:</strong> 
                    Pliki te zbierają anonimowe informacje o tym, jak odwiedzający 
                    wchodzą w interakcję z treściami o technologiach AI, pomagając nam ulepszać materiały.
                </li>
                <li>
                    <strong>Funkcjonalne pliki cookie:</strong> Pliki te pozwalają 
                    witrynie zapamiętać Twoje wybory, aby zapewnić bardziej 
                    spersonalizowane doświadczenia w ramach nauki o architekturze botów.
                </li>
                <li>
                    <strong>Reklamowe (marketingowe) pliki cookie:</strong> Pliki te 
                    są używane do dostarczania ogłoszeń o nowych narzędziach AI dopasowanych do Twoich zainteresowań.
                </li>
            </ul>

            <h2 data-aos="fade-up">Dlaczego używamy plików cookie?</h2>
            <p data-aos="fade-up">Główne cele stosowania plików cookie w serwisie <strong><?= $domainTitle ?></strong>:</p>
            <ul class="pages__list" data-aos="fade-up">
                <li>Zapewnienie stabilnego i bezpiecznego działania infrastruktury serwisu.</li>
                <li>Analiza zachowań użytkowników w celu optymalizacji struktury materiałów szkoleniowych.</li>
                <li>Personalizacja treści dla wygody użytkowników w Polsce i krajach UE.</li>
                <li>Dostarczanie odpowiednich ofert marketingowych w branży automatyzacji.</li>
            </ul>

            <h2 data-aos="fade-up">Twój wybór i zarządzanie plikami cookie</h2>
            <p data-aos="fade-up">
                Masz pełną kontrolę nad plikami cookie. Możesz w dowolnym 
                momencie zmienić ustawienia w swojej przeglądarce. Pamiętaj jednak, 
                że wyłączenie niezbędnych plików cookie może prowadzić do 
                nieprawidłowego działania niektórych interaktywnych funkcji naszej witryny.
            </p>

            <h2 data-aos="fade-up">Pliki cookie stron trzecich</h2>
            <p data-aos="fade-up">
                Na niektórych stronach <strong><?= $domainTitle ?></strong> możemy korzystać z usług 
                zewnętrznych dostawców, np. Google Analytics do analityki lub bibliotek animacji (AOS, Lenis). 
                Zalecamy zapoznanie się z ich polityką prywatności.
            </p>

            <h2 data-aos="fade-up">Aktualizacje niniejszej polityki</h2>
            <p data-aos="fade-up">
                Możemy od czasu do czasu aktualizować niniejszą Politykę, aby odzwierciedlić zmiany w technologiach lub 
                przepisach UE. Dalsze korzystanie z naszej witryny oznacza akceptację zaktualizowanych warunków.
            </p>

            <h2 data-aos="fade-up">Informacje kontaktowe</h2>
            <p data-aos="fade-up">
                Jeśli masz jakiekolwiek pytania dotyczące naszej polityki 
                plików cookie w serwisie <strong><?= $domainTitle ?></strong>, prosimy o kontakt:
                <br><br>
                E-mail: <a href="mailto:support@<?= $fullDomain ?>" class="text-link">support@<?= $fullDomain ?></a><br>
                Telefon: <a href="tel:+48221074851" class="text-link">+48 22 107 48 51</a><br>
                Adres: ul. Marszałkowska 126, 00-008 Warszawa, Polska
            </p>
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