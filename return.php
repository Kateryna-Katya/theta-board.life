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
            <h1 data-aos="fade-up">Polityka zwrotów</h1>
            
            <h2 data-aos="fade-up">Warunki dokonania zwrotu</h2>
            <p data-aos="fade-up" data-aos-delay="100">
                Możesz ubiegać się o pełny lub częściowy zwrot środków w 
                następujących sytuacjach:
            </p>
            <ul class="pages__list" data-aos="fade-up" data-aos-delay="150">
                <li>
                    <strong>Niezgodność funkcjonalności:</strong> Jeśli możliwości 
                    dostarczonej platformy AI lub narzędzi deweloperskich istotnie różnią się od opisu 
                    zamieszczonego w serwisie <strong><?= $domainTitle ?></strong> w momencie zakupu.
                </li>
                <li>
                    <strong>Usterki techniczne:</strong> W przypadku 
                    wystąpienia krytycznych błędów w infrastrukturze 
                    <strong><?= $fullDomain ?></strong>, które uniemożliwiają rozwój lub wdrażanie botów i nie zostały 
                    usunięte przez nasz zespół w rozsądnym terminie.
                </li>
                <li>
                    <strong>„Okres na ochłonięcie”:</strong> Jeśli 
                    zdecydujesz się zrezygnować z subskrypcji lub dostępu w ciągu 14 (czternastu) dni kalendarzowych 
                    od momentu płatności, pod warunkiem, że nie wykorzystałeś jeszcze znacznej części zasobów obliczeniowych lub materiałów.
                </li>
            </ul>

            <h2 data-aos="fade-up">Procedura zgłoszenia żądania zwrotu</h2>
            <p data-aos="fade-up">
                Aby zainicjować procedurę zwrotu na platformie <strong><?= $domainTitle ?></strong>, prosimy o wykonanie 
                następujących kroków:
            </p>
            <ol class="custom-list" data-aos="fade-up">
                <li>
                    Przygotuj zgłoszenie i wyślij je na nasz e-mail wsparcia: 
                    <a href="mailto:support@<?= $fullDomain ?>" class="text-link">support@<?= $fullDomain ?></a>.
                </li>
                <li>
                    W temacie wiadomości wpisz: „Refund Request / Wniosek o zwrot”.
                </li>
                <li>
                    Podaj swoje dane: imię, e-mail rejestracyjny oraz ID transakcji lub nazwę planu taryfowego.
                </li>
                <li>
                    Szczegółowo opisz techniczną lub inną przyczynę wniosku, odwołując się do naszych warunków.
                </li>
                <li>
                    Dział kontroli technicznej rozpatrzy Twój wniosek i skontaktuje się z Tobą w ciągu 3 dni roboczych.
                </li>
            </ol>

            <h2 data-aos="fade-up">Terminy i sposób zwrotu</h2>
            <p data-aos="fade-up">
                Po zatwierdzeniu wniosku, zwrot środków zostanie 
                dokonany w ciągu 7–14 dni roboczych. Środki są zwracane 
                tą samą metodą, którą dokonano płatności. Należy pamiętać, że faktyczny termin zaksięgowania 
                zależy od procedur Twojego banku lub systemu płatniczego w <strong>Polsce</strong> lub kraju Twojego pobytu w UE.
            </p>

            <h2 data-aos="fade-up">Wyjątki i ograniczenia</h2>
            <p data-aos="fade-up">Zwrot środków nie może zostać zrealizowany, jeśli:</p>
            <ul class="pages__list" data-aos="fade-up">
                <li>
                    Wniosek został złożony po upływie 14 dni kalendarzowych od momentu opłacenia usług.
                </li>
                <li>
                    Wykorzystano już ponad 50% limitów zapytań do API lub pobrano kody źródłowe gotowych asystentów AI.
                </li>
                <li>
                    Problemy z dostępem wynikają z problemów technicznych po stronie użytkownika (oprogramowanie, dostawca internetu lub ustawienia proxy).
                </li>
                <li>
                    Naruszone zostały zasady korzystania z platformy <strong><?= $domainTitle ?></strong> (User Agreement).
                </li>
            </ul>

            <h2 data-aos="fade-up">Zmiany w polityce</h2>
            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> zastrzega sobie prawo do aktualizacji niniejszej 
                Polityki. Aktualna wersja jest zawsze dostępna w stopce strony <strong><?= $fullDomain ?></strong>.
            </p>

            <h2 data-aos="fade-up">Kontakt z nami</h2>
            <p data-aos="fade-up">
                W przypadku pytań związanych z operacjami finansowymi i warunkami korzystania z modeli AI:
                <br><br>
                Email: <a href="mailto:support@<?= $fullDomain ?>" class="text-link">support@<?= $fullDomain ?></a><br>
                Telefon: <a href="tel:+48221074851" class="text-link">+48 22 107 48 51</a>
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