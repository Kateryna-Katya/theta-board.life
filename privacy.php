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
            <h1 data-aos="fade-up">Polityka prywatności</h1>

            <p data-aos="fade-up" data-aos-delay="100">
                Polityka prywatności dotyczy danych osobowych przekazywanych przez klientów <strong><?= $domainTitle ?></strong>, zarówno w celu świadczenia usług projektowania rozwiązań AI i botów, jak i w ramach innych interakcji w formacie elektronicznym, a także podczas uczestnictwa klientów w programach eksperckich, świadczenia wsparcia technicznego i informacyjnego w obszarze automatyzacji.
            </p>

            <p data-aos="fade-up" data-aos-delay="150">
                <strong><?= $domainTitle ?></strong> zastrzega sobie prawo do wprowadzania zmian i uzupełnień w obowiązujących postanowieniach Polityki prywatności. Zmiany te będą miały priorytet nad obecnymi zapisami. Należy pamiętać, że nasze zasoby mogą zawierać linki do serwisów zewnętrznych (np. API sieci neuronowych), które posiadają własne regulacje. W takich przypadkach <strong><?= $domainTitle ?></strong> nie ponosi odpowiedzialności za treści oraz przestrzeganie prywatności przez firmy trzecie. Przekazując swoje dane, wyrażasz pełną zgodę na ich przetwarzanie w sposób przewidziany w niniejszej Polityce.
            </p>

            <h2 data-aos="fade-up">Zasady gromadzenia, przechowywania i usuwania danych osobowych</h2>
            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> gromadzi dane osobowe wyłącznie za zgodą użytkownika i jedynie w celu świadczenia wysokiej jakości usług: dostępu do platformy deweloperskiej, trenowania modeli AI, otrzymywania analityki dialogów oraz wdrażania innowacji. Aby zapobiec wyciekom danych, stosujemy kompleksowy zestaw środków bezpieczeństwa informacji, w tym nowoczesne protokoły szyfrowania i standardy UE.
            </p>

            <p data-aos="fade-up">
                Maksymalny okres przechowywania danych osobowych wynosi 75 lat od daty otrzymania informacji. W pozostałych przypadkach firma przechowuje dane klienta do czasu zakończenia swojej działalności lub do momentu oficjalnego wycofania zgody przez użytkownika.
            </p>

            <p data-aos="fade-up">
                Zniszczenie, anonimizacja lub blokowanie danych odbywa się w celu wykluczenia możliwości ich dalszego przetwarzania, jeżeli cel ich zebrania został osiągnięty lub na żądanie klienta.
            </p>

            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> zbiera dane w następujących kategoriach:
            </p>

            <h2 data-aos="fade-up">Informacje techniczne:</h2>
            <ul class="pages__list" data-aos="fade-up">
                <li>czas dostępu i adres IP;</li>
                <li>źródła wejść na zasób internetowy <strong><?= $fullDomain ?></strong>;</li>
                <li>strony internetowe odwiedzane przez użytkownika;</li>
                <li>odsłony bloków informacyjnych o technologiach;</li>
                <li>inne informacje techniczne przekazywane przez przeglądarkę;</li>
                <li>numer telefonu (w przypadku połączenia na numery kontaktowe podane w serwisie).</li>
            </ul>

            <p data-aos="fade-up">
                Podczas rejestracji lub wypełniania formularzy kontaktowych zbieramy informacje niezbędne do uwierzytelnienia i personalizacji usług AI:
            </p>
            <ul class="pages__list" data-aos="fade-up">
                <li>nazwa użytkownika;</li>
                <li>e-mail i numer telefonu do szybkiego kontaktu;</li>
            </ul>

            <h2 data-aos="fade-up">Informacje o działaniach użytkownika:</h2>
            <ul class="pages__list" data-aos="fade-up">
                <li>informacje o umowach na projektowanie botów między klientem a <strong><?= $domainTitle ?></strong>;</li>
                <li>dane o zapytaniach przesłanych za pośrednictwem formularzy na stronie;</li>
                <li>informacje o uzyskanych konsultacjach dotyczących wdrażania sieci neuronowych;</li>
                <li>dokonane płatności i inne informacje finansowe przewidziane przez prawo Polski i UE.</li>
            </ul>

            <h2 data-aos="fade-up">Cele przetwarzania danych osobowych klientów:</h2>
            <ul class="pages__list" data-aos="fade-up">
                <li>świadczenie usług tworzenia botów i dostępu do analityki AI;</li>
                <li>uwzględnianie preferencji przy projektowaniu nowych architektur sieci neuronowych;</li>
                <li>informowanie o aktualizacjach modeli i nowych materiałach na blogu;</li>
                <li>zapewnienie profesjonalnego wsparcia eksperckiego na wszystkich etapach.</li>
            </ul>

            <h2 data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> nie udostępnia danych klientów osobom trzecim, z wyjątkiem:
            </h2>
            <ul class="pages__list" data-aos="fade-up">
                <li>uzyskania wyraźnej zgody użytkownika na takie udostępnienie;</li>
                <li>żądania właściwych organów Rzeczypospolitej Polskiej zgodnie z przepisami prawa;</li>
                <li>przypadków strategicznego połączenia lub przejęcia platformy technologicznej.</li>
            </ul>

            <h2 data-aos="fade-up">Użycie plików cookie i markerów punktowych</h2>
            <p data-aos="fade-up">
                Pliki cookie pozwalają nam analizować ruch i zapisywać Twoje preferencje (np. ustawienia regionalne dla Polski), aby korzystanie z <strong><?= $fullDomain ?></strong> było jak najbardziej efektywne. Markery punktowe są używane do analizy statystycznej odwiedzin naszego bloga. W każdej chwili możesz wyłączyć pliki cookie w ustawieniach swojej przeglądarki.
            </p>

            <h2 data-aos="fade-up">Prawa użytkownika w odniesieniu do danych osobowych</h2>
            <p data-aos="fade-up">
                Jeśli chcesz edytować swoje dane lub całkowicie zaprzestać ich przetwarzania zgodnie z normami RODO, skontaktuj się z zespołem <strong><?= $domainTitle ?></strong> pod adresem: 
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