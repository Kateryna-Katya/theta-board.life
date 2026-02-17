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
            <h1 data-aos="fade-up">Polityka prywatności i przetwarzania danych osobowych</h1>

            <h2 data-aos="fade-up">1. Postanowienia ogólne</h2>
            <p data-aos="fade-up" data-aos-delay="100">
                Niniejsza polityka przetwarzania danych osobowych (dalej — 
                „Polityka”) określa zasady i warunki przetwarzania danych 
                osobowych przez platformę <strong><?= $domainTitle ?></strong> (dalej — „Administrator”) oraz 
                ustanawia środki zapewniające bezpieczeństwo tych danych zgodnie z rozporządzeniem RODO (GDPR).
            </p>
            <p data-aos="fade-up" data-aos-delay="150">
                1.1. Kluczowym celem i warunkiem działalności Administratora 
                jest poszanowanie praw i wolności człowieka oraz obywatela podczas 
                przetwarzania jego danych osobowych, w tym ochrona prawa do 
                prywatności oraz tajemnicy osobistej i rodzinnej.
            </p>
            <p data-aos="fade-up" data-aos-delay="200">
                1.2. Niniejsza Polityka dotyczy wszystkich informacji, które 
                Administrator może uzyskać o odwiedzających (dalej — „Użytkownicy”) 
                witrynę internetową <strong><?= $fullDomain ?></strong>.
            </p>

            <h2 data-aos="fade-up">2. Podstawowe pojęcia użyte w Polityce</h2>
            <ul class="pages__list" data-aos="fade-up">
                <li>
                    <strong>Witryna</strong> — zbiór materiałów graficznych i 
                    informacyjnych oraz programów komputerowych, które 
                    zapewniają ich dostępność w sieci internet pod adresem 
                    <strong><?= $fullDomain ?></strong>.
                </li>
                <li><strong>Użytkownik</strong> — każda osoba odwiedzająca witrynę.</li>
                <li>
                    <strong>Dane osobowe</strong> — wszelkie informacje 
                    dotyczące bezpośrednio lub pośrednio zidentyfikowanego Użytkownika.
                </li>
                <li>
                    <strong>Przetwarzanie danych osobowych</strong> — każda operacja wykonywana na 
                    danych osobowych przy użyciu systemów zautomatyzowanych lub bez nich.
                </li>
            </ul>

            <h2 data-aos="fade-up">3. Dane, które przetwarzamy</h2>
            <p data-aos="fade-up">Administrator może przetwarzać następujące kategorie danych:</p>
            <ul class="pages__list" data-aos="fade-up">
                <li>
                    <strong>Dane podane przez Użytkownika:</strong>
                    <ul>
                        <li>Imię (pseudonim);</li>
                        <li>Adres e-mail (Email);</li>
                        <li>Numer telefonu (walidacja zgodnie ze standardami polskimi).</li>
                    </ul>
                </li>
                <li>
                    <strong>Dane zbierane automatycznie:</strong>
                    <ul>
                        <li>
                            Zbieranie zanonimizowanych danych o odwiedzających (m.in. plików „cookies”) 
                            za pomocą usług statystyk internetowych (Google Analytics itp.). 
                            Obejmuje to adres IP, typ przeglądarki i parametry urządzenia.
                        </li>
                    </ul>
                </li>
            </ul>

            <h2 data-aos="fade-up">4. Cele przetwarzania danych osobowych</h2>
            <ul class="pages__list" data-aos="fade-up">
                <li>
                    Identyfikacja Użytkownika w celu zapewnienia dostępu do narzędzi 
                    platformy do tworzenia asystentów AI.
                </li>
                <li>
                    Nawiązanie kontaktu zwrotnego, w tym przesyłanie powiadomień i 
                    konsultacji dotyczących technicznych kwestii automatyzacji.
                </li>
                <li>
                    Zawieranie i realizacja umów na dostarczanie rozwiązań AI na terenie UE.
                </li>
                <li>
                    Informowanie Użytkownika za pomocą newslettera e-mailowego. 
                    Można zrezygnować z subskrypcji, pisząc na adres 
                    <a href="mailto:hello@<?= $fullDomain ?>" class="text-link">hello@<?= $fullDomain ?></a> 
                    z tematem „Unsubscribe”.
                </li>
            </ul>

            <h2 data-aos="fade-up">5. Podstawy prawne przetwarzania</h2>
            <p data-aos="fade-up">
                Administrator przetwarza dane osobowe Użytkownika wyłącznie:
            </p>
            <ul class="pages__list" data-aos="fade-up">
                <li>
                    W przypadku dobrowolnej zgody wyrażonej 
                    poprzez wypełnienie formularzy na stronie <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    Jeśli przechowywanie plików „cookies” jest dozwolone w ustawieniach przeglądarki.
                </li>
            </ul>

            <h2 data-aos="fade-up">6. Zasady przechowywania i bezpieczeństwa</h2>
            <ul class="pages__list" data-aos="fade-up">
                <li>
                    Administrator stosuje środki prawne i techniczne zgodnie z normami RODO 
                    w celu ochrony danych przed nieuprawnionym dostępem.
                </li>
                <li>
                    Dane osobowe Użytkownika nigdy nie są przekazywane osobom trzecim bez 
                    uzasadnionych podstaw prawnych.
                </li>
                <li>
                    Użytkownik może w dowolnym momencie wycofać swoją zgodę, wysyłając 
                    zapytanie na adres e-mail: <strong>support@<?= $fullDomain ?></strong>.
                </li>
            </ul>

            <h2 data-aos="fade-up">7. Postanowienia końcowe</h2>
            <p data-aos="fade-up">
                Aktualna wersja Polityki <strong><?= $domainTitle ?></strong> jest zawsze dostępna 
                na tej stronie. Wszelkie pytania można kierować do Administratora:
                <br><br>
                Email: <a href="mailto:support@<?= $fullDomain ?>" class="text-link">support@<?= $fullDomain ?></a><br>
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
                    Projektujemy rozwiązania, które zmieniają zasady gry. Od prostych interfejsów czatowych po złożone ekosystemy neuronowe.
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
        <p>Ta strona używa plików cookies w celu poprawy działania. Więcej informacji znajdziesz w naszej <a href="./cookies.php">Polityce Cookies</a>.</p>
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