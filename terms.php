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
            <h1 data-aos="fade-up">Warunki korzystania</h1>

            <p data-aos="fade-up" data-aos-delay="100">
                Witamy na platformie <strong><?= $domainTitle ?></strong>! Niniejsze Warunki korzystania 
                (dalej — „Warunki” lub „Umowa”) stanowią prawnie 
                wiążącą umowę pomiędzy Tobą (dalej — „Użytkownik”) a <strong><?= $domainTitle ?></strong> 
                (dalej — „Firma”, „my”, „nas”). Prosimy o uważne 
                zapoznanie się z nimi. Korzystając z naszej witryny oraz wszelkich powiązanych z nią 
                usług w zakresie nauki i projektowania rozwiązań AI, potwierdzasz pełną i bezwarunkową zgodę na 
                niniejsze Warunki. Jeśli nie zgadzasz się z nimi, powinieneś natychmiast 
                zaprzestać korzystania z serwisu.
            </p>

            <h2 data-aos="fade-up">1. Przedmiot Umowy</h2>
            <p data-aos="fade-up">
                Firma zapewnia Użytkownikowi dostęp do korzystania z witryny 
                <strong><?= $fullDomain ?></strong> oraz jej funkcjonalności, w tym między innymi: dostępu do 
                innowacyjnych materiałów dotyczących architektury sieci neuronowych, artykułów na blogu, konsultacji technicznych w zakresie wdrażania botów 
                oraz innych narzędzi automatyzacji (dalej — „Usługi”). Niniejsza Umowa reguluje wszystkie aspekty 
                interakcji Użytkownika z platformą.
            </p>

            <h2 data-aos="fade-up">2. Prawa i obowiązki Użytkownika</h2>
            <p data-aos="fade-up">
                Zobowiązujesz się korzystać z witryny wyłącznie w celach zgodnych z prawem oraz osobistych 
                niekomercyjnych. Podczas korzystania z platformy <strong><?= $domainTitle ?></strong> 
                <strong>zabrania się</strong>:
            </p>
            <ul class="pages__list" data-aos="fade-up">
                <li>
                    Publikowania, przesyłania lub rozpowszechniania jakichkolwiek informacji, 
                    które są niezgodne z prawem, naruszają prawa autorskie do kodu oprogramowania lub nawołują do nienawiści.
                </li>
                <li>
                    Podejmowania jakichkolwiek działań, które mogą zakłócić normalne 
                    funkcjonowanie witryny, jej bezpieczeństwo lub prowadzić do przeciążenia 
                    infrastruktury cyfrowej <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    Używania skryptów zewnętrznych do zautomatyzowanego zbierania danych 
                    z witryny bez naszej uprzedniej pisemnej zgody.
                </li>
                <li>
                    Podawania nieprawdziwych informacji podczas wypełniania formularzy kontaktowych lub zapytań o realizację projektów.
                </li>
            </ul>

            <h2 data-aos="fade-up">3. Własność intelektualna</h2>
            <p data-aos="fade-up">
                Wszystkie treści zamieszczone w witrynie <strong><?= $fullDomain ?></strong>, w tym teksty o technologiach AI, grafiki, 
                loga oraz kod oprogramowania (dalej — „Treści”), są przedmiotem własności intelektualnej 
                Firmy lub jej partnerów. Użytkownikowi udzielana jest ograniczona 
                licencja na dostęp do Treści w celach osobistych dla rozwoju zawodowego w branży automatyzacji. 
                Jakiekolwiek kopiowanie lub rozpowszechnianie algorytmów i tekstów bez uprzedniej 
                pisemnej zgody właściciela praw jest surowo zabronione.
            </p>

            <h2 data-aos="fade-up">4. Ograniczenie odpowiedzialności i brak gwarancji</h2>
            <p data-aos="fade-up">
                Usługi oraz wszystkie materiały w witrynie są dostarczane na zasadzie „tak, jak są” (as is). 
                Nie udzielamy żadnych gwarancji, że witryna będzie działać nieprzerwanie, 
                lub że dostarczone modele botów będą absolutnie dokładne w kontekście dynamicznie 
                zmieniającego się rynku technologii w Polsce i krajach UE.
            </p>
            <p data-aos="fade-up">
                Firma nie ponosi odpowiedzialności za jakiekolwiek bezpośrednie lub pośrednie 
                straty wynikające z korzystania 
                lub braku możliwości korzystania z narzędzi platformy <strong><?= $domainTitle ?></strong>. 
                Dotyczy to również treści bibliotek zewnętrznych i API, do których linki 
                mogą znajdować się w naszej witrynie.
            </p>

            <h2 data-aos="fade-up">5. Zmiany w Warunkach korzystania</h2>
            <p data-aos="fade-up">
                Zastrzegamy sobie prawo do zmiany niniejszych Warunków w dowolnym momencie. 
                Wszelkie zmiany wchodzą w życie z chwilą ich opublikowania. 
                Dalsze korzystanie z witryny <strong><?= $fullDomain ?></strong> po wprowadzeniu 
                zmian oznacza automatyczną akceptację nowej wersji Warunków.
            </p>

            <h2 data-aos="fade-up">6. Rozstrzyganie sporów</h2>
            <p data-aos="fade-up">
                Strony będą dążyć do rozstrzygania wszelkich sporów i nieporozumień na drodze konstruktywnych negocjacji. 
                W przypadku nieosiągnięcia porozumienia, spór podlega rozpatrzeniu zgodnie 
                z obowiązującymi przepisami prawa właściwego dla siedziby Firmy w <strong>Polsce</strong>.
            </p>

            <h2 data-aos="fade-up">7. Informacje kontaktowe</h2>
            <p data-aos="fade-up">
                W przypadku pytań dotyczących niniejszych Warunków, 
                prosimy o kontakt:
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