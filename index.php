<?php
declare(strict_types=1);
// HTTPS is terminated at the trusted hosting proxy on Render.
$secureCookie = envv('RENDER') === 'true' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params(['httponly' => true, 'secure' => $secureCookie, 'samesite' => 'Lax', 'path' => '/']);
session_start();
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
use PHPMailer\PHPMailer\PHPMailer;
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function envv(string $key, string $default = ''): string
{
    $v = getenv($key);
    return $v !== false ? $v : ($_ENV[$key] ?? $default);
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$success = !empty($_SESSION['sent']);
unset($_SESSION['sent']);
$error = '';
$form = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $success = false;
    foreach ($form as $key => $value) {
        $form[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    }
    $token = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    if (!hash_equals($_SESSION['csrf'], $token) || !empty($_POST['website'])) {
        $error = 'Please refresh the page and try again.';
    } elseif (in_array('', $form, true) || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please complete every field and enter a valid email address.';
    } elseif (strlen($form['name']) > 120 || strlen($form['email']) > 254 || strlen($form['subject']) > 180 || strlen($form['message']) > 5000 || preg_match('/[\r\n]/', $form['subject'] . $form['name'])) {
        $error = 'Please check the length and format of your message.';
    } elseif (time() - (int) ($_SESSION['last_mail'] ?? 0) < 30) {
        $error = 'Please wait briefly before sending another message.';
    } else {
        $_SESSION['last_mail'] = time();
        try {
            foreach (['Exception', 'PHPMailer', 'SMTP'] as $class) {
                $path = __DIR__ . '/PHPMailer/src/' . $class . '.php';
                if (!is_file($path)) {
                    throw new RuntimeException('PHPMailer missing');
                }
                require_once $path;
            }
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = envv('SMTP_HOST');
            $mail->SMTPAuth = true;
            $mail->Username = envv('SMTP_USERNAME');
            $mail->Password = envv('SMTP_PASSWORD');
            $mail->SMTPSecure = envv('SMTP_SECURE', 'tls');
            $mail->Port = (int) envv('SMTP_PORT', '587');
            $mail->Timeout = 15;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom(envv('SMTP_FROM', $mail->Username), 'Dylan Gigante Portfolio');
            $mail->addAddress(envv('CONTACT_EMAIL', 'gigantedylan001@gmail.com'));
            $mail->addReplyTo($form['email'], $form['name']);
            if (envv('SES_CONFIGURATION_SET') !== '') {
                $mail->addCustomHeader('X-SES-CONFIGURATION-SET', envv('SES_CONFIGURATION_SET'));
            }
            $mail->isHTML(false);
            $mail->Subject = '[Portfolio] ' . $form['subject'];
            $mail->Body = "Name: {$form['name']}\nEmail: {$form['email']}\n\n{$form['message']}";
            $mail->send();
            $_SESSION['sent'] = true;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: index.php#contact', true, 303);
            exit;
        } catch (Throwable $ex) {
            error_log('Portfolio contact delivery failed: ' . get_class($ex));
            $error = 'Your message could not be sent. Please contact me directly by email.';
        }
    }
}
$projects = [
    ['01', 'Trust No One', 'Independent project · Live public beta', 'Real-time multiplayer social strategy game', 'Designed, developed and deployed a browser-based multiplayer game for 4–12 players. Compete across 30 challenges, negotiate alliances and vote to eliminate rivals. The live game supports desktop and mobile play without a download.', 'React · TypeScript · Node.js · Express · Socket.IO · MySQL · Cloudflare', ['Authoritative multiplayer game engine with synchronized state, timed phases, reconnect handling and AI practice opponents', 'Account authentication, email verification, progression, virtual economy, seasonal rewards and collectible cosmetics', 'Lobby and in-game voice chat, adaptive audio, cinematic announcements and a dedicated administration interface'], 'assets/project-images/trust-no-one.png', 'https://trustnoone.live/', '', 'game'],
    ['02', 'Metro Snow & Lawn — Field Service Management & Dispatch', 'Independent business software', 'Centralized dispatch and field operations', 'Custom field service management application designed for commercial snow removal and property maintenance workflows.', 'Google Maps API · GPS tracking · Business applications', ['Dispatch board with route scheduling, crew assignments and stop management', 'Live crew location tracking and Google Maps integration', 'Employee clock-in/out and operational performance dashboards', 'Client, site, contract, equipment and resource management interfaces'], 'assets/project-images/metro-snow.png', '', '', 'snow'],
    ['03', 'Spelling Quest', 'Independent project · Educational technology', 'Interactive spelling and personalized learning platform', 'Developed to help elementary school students practice weekly spelling assignments through auditory prompts, guided correction and competitive challenges.', 'React · JavaScript · Web Speech API · LocalStorage', ['Personalized weekly word lists, custom vocabulary and adjustable speech synthesis', 'Three-stage mastery system: copy the correct spelling, then recall it twice from memory', 'Randomized word ordering, contextual examples and targeted review of missed words', 'Timed Spelling Showdown mode with accuracy and correct words-per-minute scoring', 'Persistent personal bests and a family leaderboard using browser storage'], 'assets/project-images/spelling-quest.png', '', '', 'learn'],
    ['04', 'OpenTable-inspired application', 'App Academy project', 'Location-aware restaurant discovery', 'Restaurant search and review application with geographic discovery.', 'Geocoding · Search · Full-stack development', ['Converts restaurant addresses into coordinates', 'Searches by name, ZIP code, city and cuisine', 'Calculates and sorts distances using the Haversine formula'], 'assets/project-images/opentable.png', 'https://dilys-open-table-clone.onrender.com', 'https://github.com/demondylan/OpenTable', 'map'],
    ['05', 'Spotify-inspired application', 'App Academy project', 'Music discovery and playback', 'Music application supporting song and album discovery, uploads and playback.', 'React · Audio integration', ['Search by artist, song or album', 'Music uploads for verified artists', 'Integrated React H5 Audio Player'], 'assets/project-images/spotify.png', 'https://spotify-clone-n2tb.onrender.com/', 'https://github.com/Celvenia/SpotifyClone', 'audio'],
    ['06', 'StayScape — Vacation Rental Marketplace', 'App Academy project · Independently expanded · Testing', 'Full-stack vacation rental discovery and reservation platform', 'Originally developed as an Airbnb-inspired application and expanded into a branded marketplace with guest discovery, reservation workflows and host management tools. Modernized with a responsive interface and a relational database-backed REST API.', 'React · Redux · Node.js · Express · Sequelize · SQLite · Leaflet', ['Interactive property discovery with destination, nightly price and rating filters, sorting and map-based browsing', 'Reservation workflows with date validation, availability checks and overlapping booking prevention', 'Host Command Center with listing management, reservation calendars and estimated booking value', 'Account authentication, property creation and editing, guest reviews and photo galleries', 'Saved favorites, search preferences, recently viewed listings and responsive mobile layouts'], 'assets/project-images/stayscape.png', '', 'https://github.com/demondylan/AirBnB', 'home'],
    ['07', 'Orbitz — Multiplayer RPG Server', 'Independent game server project · 2020', 'Economy-driven multiplayer role-playing game', 'Developed and released a RuneScape-inspired private server using a 317 server base with Old School RuneScape game data, combining progression, combat and an integrated player economy.', 'Game server development · Multiplayer systems · Virtual economy', ['Regular, Ironman and Ultimate Ironman progression modes', 'Dedicated instant-PvP zone with item spawning, combat presets and gold earnings transferable into the main economy', 'Grand Exchange marketplace, Theatre of Blood raids and custom home area', 'Skill progression systems including Construction and Hunter, plus custom equipment variants', 'Community-driven content updates and player feedback'], 'assets/project-images/orbitz.png', '', '', 'game'],
    ['08', 'Game Servers & Automation', 'Freelance / independent experience · Concept illustration', 'Custom server and bot development', 'Private game servers, custom bots and automation projects, including stock market tools. The dashboard image is a concept illustration, not a deployed product screenshot.', 'Server development · Automation · APIs', [], 'assets/project-images/automation.jpg', '', '', 'code'],
];
$order = ['01', '02', '06', '03', '04', '05', '07', '08'];
usort($projects, static fn($a, $b) => array_search($a[0], $order, true) <=> array_search($b[0], $order, true));
$trustNoOneInvites = [
    'https://trustnoone.live/?invite=4c6777c2d0d6b5efae656dd360de2d2a8382062e96264f6eeefc6dfe414ad219',
    'https://trustnoone.live/?invite=36751cec94acc9b0f842117e5519ea75e650ed6f8db70234f4c4b3dd32f09fd2',
    'https://trustnoone.live/?invite=a10e2fa3f47736ca1de966be47d7ddbae4e9cd30d6a0305e92a83ad17639a2a9',
    'https://trustnoone.live/?invite=9eb073e85bbc89af0d434af4cb53e8eae0521b37a243fdd346d73b3c94912891',
    'https://trustnoone.live/?invite=3571750482e43f7118da1d45f3ba9cafe2ac0ababe7f1ae59493fb8d5bc11a4e',
    'https://trustnoone.live/?invite=f0452654f764b9552bd7930ceb4eb4563df05d82e306b07598729b5da338a6e1',
    'https://trustnoone.live/?invite=8fe2f317bee86cf362a42eeec1dcdb08c5e85faff0a7487f885e01d3219567b8',
    'https://trustnoone.live/?invite=36868111cbeda8c2bbe7bc387321fea582c9dfea4959beb16c6d01546317f856',
    'https://trustnoone.live/?invite=6b4ebfa600c4036ba1ea6e566e4bce9c1556e81e18585710cb00bae6d1488449',
    'https://trustnoone.live/?invite=17657f0c6227e2335d90865820b24662c4ec1de95b30d2ea95508503ebfd6eb6',
    'https://trustnoone.live/?invite=6491a72d8d5e225c1be8e8d51889cac08aabac6ce773556865e741868615c3b4',
    'https://trustnoone.live/?invite=4ff354205ad9525c530c432c43187cad89a61d54c104c00d8ed6f0b057a071a2',
    'https://trustnoone.live/?invite=a9b56e619b2c19a43822ba2d1665008ab7f74e67dd59218d8002c31a7ce2be42',
    'https://trustnoone.live/?invite=326a45958c2257a112942cb999e30bfe29152a8f605d968b5baff3d2d14e222d',
    'https://trustnoone.live/?invite=eba21f22b2c03b5754cd88aff445dc99fdc986c737a82e8530e2543dce9f40eb',
    'https://trustnoone.live/?invite=2721a3a53e20a98d58d14a459d95a423a232c3695c99424878e60beec2986aba',
    'https://trustnoone.live/?invite=3cb1cd9138efde0aab2ba53290c44d9100fe8a6cdfd734d47f0908d4c5a63cc5',
    'https://trustnoone.live/?invite=1cf26547d7ecdeae08254afb38af85e6377ceaec6918fa33af422e57f05fe654',
    'https://trustnoone.live/?invite=f6740bfc0c9d012c1b1e0ff203114967c95afd7188a21b9168b8851af9c63510',
    'https://trustnoone.live/?invite=2a6e9072cb190756690c49e4f8b580f91fd83bd7fe41a2a1d055e2cb65e7073e',
    'https://trustnoone.live/?invite=354c6098ea089d567aeac19e508f4395fba23b029c852c6b97befadd34d587aa',
    'https://trustnoone.live/?invite=36176b27efab25b2d989695c6fd837084e5495ecf174cf8008b3b608856eb07f',
    'https://trustnoone.live/?invite=39427fd1fdd24f1f6f0177d8c4bddc265fe8fc18563e572a1684a9068cb3ee3c',
    'https://trustnoone.live/?invite=c032d263c4b9f655c08a68a80e4c4e9f638f20aab03e90c03b84dea20381d4e0',
    'https://trustnoone.live/?invite=9ff0ab83806f536303a83ec5207dffd356952eb44d617032e22179a3fd47400e',
];
$caseStudies = [
    '02' => ['Coordinate field operations across multiple crews and job sites.', 'Bring scheduling, crew assignments, site records and GPS-based tracking into one dispatch interface.', 'Google Maps integration, location data and operational workflows.'],
    '01' => ['Keep a 4–12 player strategy match consistent as players act concurrently, disconnect and rejoin.', 'Use a server-authoritative game engine, Socket.IO event delivery, phase deadlines and validated actions. Persist accounts, progression and the virtual economy in MySQL; deploy the browser client and dedicated Node.js server through Cloudflare Tunnel.', 'Real-time synchronization, session recovery, transactional reward handling, role-based administration, live service deployment and responsive UX.'],
    '06' => ['Support both travelers discovering stays and hosts managing listings.', 'Connect a React interface to an Express REST API and relational data models, with date-based reservation checks.', 'Authorization, booking conflicts, transactions and geographic discovery. Local validation and deployment in progress.'],
];
$skills = ['Frontend' => ['JavaScript', 'TypeScript', 'React', 'Redux', 'HTML5', 'CSS3', 'Vite'], 'Backend' => ['Node.js', 'Express', 'Python', 'Java', 'PHP', 'REST APIs', 'Socket.IO'], 'Data & integration' => ['SQL', 'MySQL', 'Sequelize', 'Database design', 'Google Maps API', 'Square API'], 'Engineering tools' => ['Git', 'GitHub', 'Linux / WSL', 'Debugging', 'Technical troubleshooting']];
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Dylan Gigante — full-stack software engineer, App Academy graduate and freelance developer in Metro Detroit. Explore selected projects and technical experience.">
    <meta name="theme-color" content="#0c1322">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Dylan Gigante | Full-Stack Software Engineer">
    <meta property="og:description" content="Selected engineering projects in business operations, real-time multiplayer systems and full-stack web applications.">
    <meta name="twitter:card" content="summary">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23122130'/%3E%3Ctext x='32' y='41' text-anchor='middle' font-family='sans-serif' font-size='25' font-weight='bold' fill='%2379e3cf'%3EDG%3C/text%3E%3C/svg%3E">
    <title>Dylan Gigante | Full-Stack Software Engineer</title>
    <link rel="stylesheet" href="styles.css?v=mobile-2">
    <style>
        /* Trust No One showcase only; retain the portfolio's existing stylesheet. */
        #projects .featured-projects { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        #project-01.tno-feature { grid-column: 1 / -1; display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); align-items: start; border-color: rgba(121,227,207,.32); overflow: hidden; }
        #project-01 > .visual { min-width: 0; height: auto; min-height: 0; align-self: stretch; aspect-ratio: auto; padding: 0; background: #0b111b; display: flex; align-items: center; justify-content: center; }
        #project-01 .gallery-trigger { display: block; position: relative; width: 100%; height: auto; aspect-ratio: auto; }
        #project-01 .gallery-trigger img { display: block; position: static; width: 100%; height: auto; aspect-ratio: auto; max-height: none; object-fit: contain; }
        #project-01 > .project-body { min-width: 0; padding: clamp(18px, 3vw, 32px); }
        #project-01 h3 { font-size: clamp(1.8rem, 3.1vw, 2.7rem); line-height: 1.1; }
        #project-01 .tno-live-dot { display: inline-block; width: 9px; height: 9px; background: #79e3cf; border-radius: 50%; box-shadow: 0 0 12px #79e3cf60; margin: 0 .55em .05em 0; }
        #project-01 .tno-facts { width: 100%; box-sizing: border-box; display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 8px; margin: 16px 0; }
        #project-01 .tno-facts div { min-width: 0; padding: 11px 10px; border: 1px solid #344258; background: #101b2c; border-radius: 9px; }
        #project-01 .tno-facts dt { font-size: .72rem; color: #a8b6c8; }
        #project-01 .tno-facts dd { font-size: clamp(.85rem,1.8vw,1.02rem); margin: 4px 0 0; color: #edf4fc; font-weight: 700; line-height: 1.3; overflow-wrap: anywhere; }
        #project-01 .tno-actions { display: flex; align-items: stretch; flex-wrap: wrap; gap: 10px; margin: 18px 0 0; }
        #project-01 .tno-actions .button { min-height: 44px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; }
        #project-01 .tno-play { background: #79e3cf; color: #0b1820; font-weight: 750; }
        #project-01 .tno-play:hover { background: #b0f7e8; color: #0b1820; }
        #project-01 .tno-play-note { margin: 8px 0 18px; font-size: .8rem; color: #a8b6c8; }
        #project-01 .tno-beta-panel { grid-column: 1 / -1; margin: 0 clamp(12px, 2.4vw, 26px) clamp(12px, 2.4vw, 26px); padding: clamp(15px, 2.6vw, 26px); border: 1px solid #3b5963; border-radius: 12px; background: linear-gradient(120deg, #11252b, #111c2c 70%); color: #e8f0fa; scroll-margin-top: 100px; }
        #project-01 .tno-beta-intro { display: grid; grid-template-columns: minmax(0,1fr) minmax(160px, .43fr); gap: 20px; align-items: center; }
        #project-01 .tno-beta-label { color: #91ddd1; font-size: .7rem; font-weight: 750; letter-spacing: .07em; margin: 0 0 7px; }
        #project-01 .tno-beta-intro h4 { font-size: clamp(1.2rem, 2vw, 1.65rem); color: #f2f7ff; margin: 0 0 8px; }
        #project-01 .tno-beta-intro p:not(.tno-beta-label) { color: #b6c5d5; line-height: 1.55; margin: 0; font-size: .91rem; }
        #project-01 .tno-beta-reward { display: grid; gap: 4px; padding: 14px; background: #17261f; border: 1px solid #6f6550; border-radius: 10px; }
        #project-01 .tno-beta-reward span { color: #d3d2c2; font-size: .75rem; }
        #project-01 .tno-beta-reward strong { color: #f0cf89; font-size: clamp(1.55rem,3vw,2rem); line-height: 1.15; font-variant-numeric: tabular-nums; }
        #project-01 .tno-beta-reward small { font-size: .85rem; color: #e3c88e; }
        #project-01 .tno-invites { margin: 17px 0 0; padding: 0; background: #0d1725; border: 1px solid #344258; border-radius: 9px; }
        #project-01 .tno-invites summary { display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 12px 14px; font-weight: 700; color: #edf4fc; list-style: none; }
        #project-01 .tno-invites summary::-webkit-details-marker { display: none; }
        #project-01 .tno-invites summary::after { content: "+"; color: #79e3cf; font-size: 1.25rem; font-weight: 500; margin-left: 4px; }
        #project-01 .tno-invites[open] summary::after { content: "−"; }
        #project-01 .tno-invite-count { margin-left: auto; font-size: .75rem; font-weight: 500; color: #a8b6c8; white-space: nowrap; }
        #project-01 .tno-invite-note { margin: 0 14px 12px; font-size: .8rem; color: #a8b6c8; line-height: 1.5; }
        #project-01 .tno-invite-grid { display: grid; grid-template-columns: repeat(5,minmax(0,1fr)); padding: 0 14px 14px; gap: 8px; }
        #project-01 .tno-invite { border: 1px solid #3b5766; background: #172638; color: #c2f4e7; min-height: 44px; display: flex; align-items: center; justify-content: space-between; gap: 6px; padding: 8px 10px; border-radius: 7px; font-size: .82rem; font-weight: 650; text-decoration: none; white-space: nowrap; }
        #project-01 .tno-invite:hover { border-color: #79e3cf; background: #1a3740; color: #f3fffc; }
        #project-01 :is(a,summary):focus-visible { outline: 2px solid #79e3cf; outline-offset: 3px; }
        @media(max-width: 900px) {
            #project-01.tno-feature { grid-template-columns: minmax(0,1fr); }
            #project-01 .tno-invite-grid { grid-template-columns: repeat(3,minmax(0,1fr)); }
        }
        @media(max-width: 640px) {
            #projects .featured-projects { grid-template-columns: minmax(0,1fr); }
            #project-01 .tno-beta-intro { grid-template-columns: minmax(0,1fr); gap: 12px; }
            #project-01 .tno-invite-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
            #project-01 .tno-actions .button { flex: 1 1 120px; }
            #project-01 .tno-facts div { padding: 9px 7px; }
        }
    </style>
</head>

<body><a class="skip" href="#main">Skip to content</a>
    <header class="header">
        <nav class="wrap nav" aria-label="Main navigation"><a class="brand" href="#about"><span
                    class="monogram">DG</span><span>Dylan Gigante<small>SOFTWARE ENGINEER</small></span></a>
            <div class="nav-links"><a href="#projects">Projects</a><a href="#experience">Experience</a><a
                    href="#skills">Skills</a><a href="#contact">Contact</a></div><a class="button small outline"
                href="resume.php" target="_blank"
                rel="noopener noreferrer">Résumé ↗</a>
        </nav>
    </header>
    <main id="main" class="wrap">
        <section id="about" class="hero">
            <div>
                <p class="eyebrow availability"><span></span> OPEN TO SOFTWARE & TECHNOLOGY ROLES</p>
                <h1>Dylan Gigante.<br><em>Full-stack software engineer.</em></h1>
                <p class="intro">I build software for real business workflows, multiplayer experiences and data-driven web applications. App Academy graduate with freelance and independent development experience.</p>
                <p class="muted">Metro Detroit, Michigan · Open to on-site, hybrid and remote opportunities</p>
                <div class="hero-stack" aria-label="Core technologies"><span>React</span><span>TypeScript</span><span>Node.js</span><span>SQL</span><span>Python</span></div>
                <div class="actions"><a class="button primary" href="#projects">Explore my work ↓</a><a class="button outline" href="https://trustnoone.live/" target="_blank" rel="noopener noreferrer">Play Trust No One ↗</a><a class="button outline" href="resume.php" target="_blank" rel="noopener noreferrer">View résumé ↗</a></div>
                <div class="social"><a href="https://github.com/demondylan" target="_blank"
                        rel="noopener noreferrer">GitHub ↗</a><a href="https://www.linkedin.com/in/dylan-gigante/"
                        target="_blank" rel="noopener noreferrer">LinkedIn ↗</a><a
                        href="https://wellfound.com/u/dylan-gigante" target="_blank" rel="noopener noreferrer">Wellfound
                        ↗</a></div>
            </div>
            <aside class="focus-panel" aria-label="Engineering focus">
                <p class="eyebrow">ENGINEERING FOCUS</p>
                <h2>From idea to implementation.</h2>
                <div class="focus-item"><span>01</span><div><h3>Business applications</h3><p>Dispatch, workflow management and API integration.</p></div></div>
                <div class="focus-item"><span>02</span><div><h3>Real-time systems</h3><p>Multiplayer state, event-driven communication and interactive experiences.</p></div></div>
                <div class="focus-item"><span>03</span><div><h3>Full-stack development</h3><p>Responsive interfaces, REST APIs and relational databases.</p></div></div>
            </aside>
        </section>
        <section class="proof" aria-label="Professional highlights">
            <div><strong>Full-stack</strong><span>Frontend + backend</span></div>
            <div><strong><?= count($projects) ?> showcases</strong><span>Selected project areas</span></div>
            <div><strong>App Academy</strong><span>Software engineering training</span></div>
            <div><strong>Freelance</strong><span>Practical development experience</span></div>
        </section>
        <section id="projects" class="section">
            <div class="section-head">
                <div>
                    <p class="eyebrow">01 / SELECTED WORK</p>
                    <h2>Featured engineering projects.</h2>
                </div>
                <p>Production software, real-time systems and full-stack applications. Explore the live game and selected engineering case studies.</p>
            </div>
            <div class="projects featured-projects">
                <?php foreach ($projects as $i => $p): ?>
                    <?php if ($i === 3): ?>
                        </div><div class="more-heading"><p class="eyebrow">MORE SELECTED WORK</p><h2>Additional projects</h2></div><div class="projects additional-projects">
                    <?php endif; ?>
                    <article class="project <?= $i < 3 ? 'featured' : '' ?><?= $p[0] === '01' ? ' tno-feature' : '' ?>" id="project-<?= e($p[0]) ?>">
                        <div class="visual <?= e($p[10]) ?>"><?php if ($p[7]): ?>
                                <a class="gallery-trigger" href="<?= e($p[7]) ?>" target="_blank" rel="noopener noreferrer" data-title="<?= e($p[1]) ?>" aria-label="Enlarge image of <?= e($p[1]) ?>">
                                    <img src="<?= e($p[7]) ?>" alt="<?= $p[0] === '08' ? 'Concept illustration of ' : 'Screenshot of ' ?><?= e($p[1]) ?>" loading="lazy">
                                    <span class="gallery-hint" aria-hidden="true">⤢ <?= $p[0] === '08' ? 'View concept' : 'View screenshot' ?></span>
                                </a>
                            <?php else: ?>
                                <div class="graphic" aria-hidden="true"><span><?= e($p[0]) ?> / PROJECT</span><b><?= e($p[1]) ?></b>
                                    <div class="graphic-lines"><i></i><i></i><i></i></div><small>SOFTWARE / DEVELOPMENT</small>
                                </div><?php endif; ?>
                        </div>
                        <div class="project-body">
                            <p class="tag"><?php if ($p[0] === '01'): ?><span class="tno-live-dot" aria-hidden="true"></span><?php endif; ?><?= e($p[2]) ?></p>
                            <h3><?= e($p[1]) ?></h3>
                            <p class="subtitle"><?= e($p[3]) ?></p>
                            <?php if ($p[0] === '01'): ?>
                                <dl class="tno-facts" aria-label="Game details">
                                    <div><dt>Players</dt><dd>4–12</dd></div>
                                    <div><dt>Challenges</dt><dd>30</dd></div>
                                    <div><dt>Platform</dt><dd>Web · Mobile</dd></div>
                                </dl>
                            <?php endif; ?>
                            <p><?= e($p[4]) ?></p><?php if ($p[6]): ?>
                                <ul><?php foreach ($p[6] as $bullet): ?>
                                        <li><?= e($bullet) ?></li><?php endforeach; ?>
                                </ul><?php endif; ?>
                            <?php if ($p[0] === '01'): ?>
                                <div class="tno-actions">
                                    <a class="button primary tno-play" href="<?= e($p[8]) ?>" target="_blank" rel="noopener noreferrer">Play now <span aria-hidden="true">↗</span></a>
                                    <a class="button outline tno-beta-jump" href="#tno-beta">Beta access <span aria-hidden="true">↓</span></a>
                                </div>
                                <p class="tno-play-note">Free browser play · No download · Guest play available</p>
                            <?php endif; ?>
                            <?php if (isset($caseStudies[$p[0]])): ?>
                                <details class="case-study"><summary>Engineering case study</summary><dl><?php foreach (['Problem', 'Approach', 'Technical focus'] as $j => $label): ?><dt><?= e($label) ?></dt><dd><?= e($caseStudies[$p[0]][$j]) ?></dd><?php endforeach; ?></dl></details>
                            <?php endif; ?>
                            <div class="stack" aria-label="Technologies"><?php foreach (explode(' · ', $p[5]) as $tech): ?><span><?= e($tech) ?></span><?php endforeach; ?></div><?php if ($p[0] === '01'): ?>
                                <?php /* Live game actions are displayed above the engineering case study. */ ?>
                            <?php elseif ($p[8] || $p[9]): ?>
                                <div class="project-links"><?php if ($p[8]): ?><a class="button primary small"
                                            href="<?= e($p[8]) ?>" target="_blank" rel="noopener noreferrer">Live demo
                                            ↗</a><?php endif; ?><?php if ($p[9]): ?><a class="button outline small"
                                            href="<?= e($p[9]) ?>" target="_blank" rel="noopener noreferrer">Source code
                                            ↗</a><?php endif; ?></div><?php else: ?>
                                <p class="project-note">Project overview · Public demo not available</p><?php endif; ?>
                        </div>
                        <?php if ($p[0] === '01'): ?>
                            <section class="tno-beta-panel" id="tno-beta" aria-labelledby="tno-beta-title">
                                <div class="tno-beta-intro">
                                    <div>
                                        <p class="tno-beta-label">PUBLIC BETA · INVITATION REWARDS</p>
                                        <h4 id="tno-beta-title">Become a beta tester.</h4>
                                        <p>Register using one of the invitations below to receive the beta reward. Play with friends, explore the game and share feedback as development continues.</p>
                                    </div>
                                    <div class="tno-beta-reward" aria-label="20,000 Trust Coins bonus">
                                        <span>Beta registration bonus</span>
                                        <strong>20,000 <small>TC</small></strong>
                                        <span>Trust Coins · In-game currency</span>
                                    </div>
                                </div>
                                <details class="tno-invites">
                                    <summary><span>View beta invitations</span><span class="tno-invite-count"><?= count($trustNoOneInvites) ?> links</span></summary>
                                    <p class="tno-invite-note">Each invitation is single-use and subject to availability. If a link has already been redeemed, try another. Rewards are granted after successful registration.</p>
                                    <div class="tno-invite-grid">
                                        <?php foreach ($trustNoOneInvites as $inviteIndex => $inviteUrl): ?>
                                            <a class="tno-invite" href="<?= e($inviteUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Open beta invitation <?= $inviteIndex + 1 ?> in a new tab">Invite <?= sprintf('%02d', $inviteIndex + 1) ?> <span aria-hidden="true">↗</span></a>
                                        <?php endforeach; ?>
                                    </div>
                                </details>
                            </section>
                        <?php endif; ?>
                    </article><?php endforeach; ?>
            </div>
        </section>
        <section id="experience" class="section">
            <div class="section-head">
                <div>
                    <p class="eyebrow">02 / EXPERIENCE</p>
                    <h2>Experience & education.</h2>
                </div>
                <p>Independent ownership, practical problem-solving and formal software engineering training.</p>
            </div>
            <div class="experience-grid">
                <article class="panel">
                    <p class="tag">PROFESSIONAL EXPERIENCE</p>
                    <h3>Freelance Full-Stack Software Engineer</h3>
                    <p class="muted">Self-employed</p>
                    <ul>
                        <li>Developed custom websites, bots, private servers and database-driven applications for
                            project-specific requirements.</li>
                        <li>Integrated Google Maps and Square APIs into custom software.</li>
                        <li>Designed, implemented, debugged and maintained software across varied freelance projects.
                        </li>
                    </ul>
                </article>
                <article class="panel">
                    <p class="tag">EDUCATION</p>
                    <h3>App Academy</h3>
                    <p class="muted">Software engineering program · Graduate</p>
                    <p>Hands-on training in full-stack development, algorithms, data structures, databases and
                        application development.</p>
                    <hr>
                    <h3>Cisco networking training</h3>
                    <p>Networking fundamentals, configuration and technical troubleshooting.</p>
                </article>
            </div>
        </section>
        <section id="skills" class="section">
            <div class="section-head">
                <div>
                    <p class="eyebrow">03 / TECHNICAL TOOLKIT</p>
                    <h2>Technologies I work with.</h2>
                </div>
            </div>
            <div class="skills-grid"><?php foreach ($skills as $category => $items): ?>
                    <article class="panel">
                        <h3><?= e($category) ?></h3>
                        <div class="chips"><?php foreach ($items as $item): ?><span><?= e($item) ?></span><?php endforeach; ?>
                        </div>
                    </article><?php endforeach; ?>
            </div>
        </section>
        <section id="contact" class="section contact">
            <div>
                <p class="eyebrow">04 / CONTACT</p>
                <h2>Let's build something.</h2>
                <p>I’m open to full-stack, frontend, backend and software engineering opportunities, as well as application support and QA roles. I’d welcome a conversation about your team.</p><a class="email" href="mailto:gigantedylan001@yahoo.com">gigantedylan001@yahoo.com</a>
                <div class="actions"><a class="button outline" href="https://www.linkedin.com/in/dylan-gigante/"
                        target="_blank" rel="noopener noreferrer">LinkedIn ↗</a><a class="button outline"
                        href="resume.php"
                        target="_blank" rel="noopener noreferrer">View résumé ↗</a></div>
            </div>
            <form method="post" action="index.php#contact" class="panel form">
                <h3>Send me a message</h3><?php if ($success): ?>
                    <p role="status" class="success">Your message was sent successfully.</p><?php elseif ($error): ?>
                    <p role="alert" class="error"><?= e($error) ?></p><?php endif; ?><input type="hidden" name="csrf"
                    value="<?= e($_SESSION['csrf']) ?>">
                <div hidden><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label>Name<input name="name" autocomplete="name" maxlength="120" required
                        value="<?= e($form['name']) ?>"></label><label>Email<input type="email" name="email"
                        autocomplete="email" maxlength="254" required
                        value="<?= e($form['email']) ?>"></label><label>Subject<input name="subject" maxlength="180"
                        required value="<?= e($form['subject']) ?>"></label><label>Message<textarea name="message"
                        rows="5" maxlength="5000" required><?= e($form['message']) ?></textarea></label><button
                    class="button primary" type="submit">Send message →</button>
            </form>
        </section>
    </main>
    <footer class="wrap footer"><span>© <?= date('Y') ?> Dylan Gigante</span><a href="#about">Back to top ↑</a></footer>
    <dialog id="project-gallery" class="gallery-dialog" aria-labelledby="gallery-title">
        <div class="gallery-toolbar">
            <div><h2 id="gallery-title">Project screenshot</h2><p id="gallery-count" aria-live="polite"></p></div>
            <div class="gallery-controls">
                <button type="button" id="gallery-minus" aria-label="Zoom out">−</button>
                <button type="button" id="gallery-reset" aria-label="Reset zoom">100%</button>
                <button type="button" id="gallery-plus" aria-label="Zoom in">+</button>
                <button type="button" id="gallery-full" aria-label="Toggle fullscreen">⤢</button>
                <button type="button" id="gallery-close" aria-label="Close screenshot" autofocus>×</button>
            </div>
        </div>
        <div id="gallery-stage" class="gallery-stage" tabindex="0" aria-label="Screenshot viewer; scroll to pan when zoomed">
            <img id="gallery-image" alt="">
        </div>
        <div class="gallery-footer">
            <button type="button" id="gallery-prev" aria-label="Previous screenshot">← Previous</button>
            <a id="gallery-original" href="#" target="_blank" rel="noopener noreferrer">Open original ↗</a>
            <button type="button" id="gallery-next" aria-label="Next screenshot">Next →</button>
        </div>
    </dialog>
    <script>
    (() => {
        const invites = document.querySelector('#tno-beta .tno-invites');
        document.querySelector('.tno-beta-jump')?.addEventListener('click', () => {
            if (invites) invites.open = true;
        });
        const dialog = document.getElementById('project-gallery');
        if (!dialog || typeof dialog.showModal !== 'function') return;
        const items = Array.from(document.querySelectorAll('.gallery-trigger'));
        if (!items.length) return;
        const get = id => document.getElementById('gallery-' + id);
        const image = get('image'), stage = get('stage');
        let index = 0, zoom = 1, opener = null, fitWidth = 0;
        function resize() {
            if (!image.naturalWidth || !stage.clientWidth) return;
            fitWidth = Math.min(image.naturalWidth, stage.clientWidth - 24, (stage.clientHeight - 24) * image.naturalWidth / image.naturalHeight);
            image.style.width = Math.max(1, fitWidth * zoom) + 'px';
            get('reset').textContent = Math.round(zoom * 100) + '%';
            get('minus').disabled = zoom <= 1;
            get('plus').disabled = zoom >= 4;
        }
        function setZoom(value) {
            zoom = Math.max(1, Math.min(4, value));
            resize();
            if (zoom === 1) { stage.scrollTop = 0; stage.scrollLeft = 0; }
        }
        function show(i) {
            index = (i + items.length) % items.length;
            const item = items[index];
            zoom = 1;
            image.style.width = '';
            image.alt = 'Project image: ' + item.dataset.title;
            get('title').textContent = item.dataset.title;
            get('count').textContent = (index + 1) + ' / ' + items.length + ' project images';
            get('original').href = item.href;
            image.src = item.href;
            stage.scrollTop = 0; stage.scrollLeft = 0;
            get('reset').textContent = '100%';
            get('minus').disabled = true; get('plus').disabled = false;
            resize();
        }
        image.addEventListener('load', resize);
        items.forEach((item, i) => item.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            opener = item;
            dialog.showModal();
            document.body.classList.add('gallery-open');
            show(i);
        }));
        get('prev').disabled = get('next').disabled = items.length < 2;
        get('prev').onclick = () => show(index - 1);
        get('next').onclick = () => show(index + 1);
        get('minus').onclick = () => setZoom(zoom - .25);
        get('plus').onclick = () => setZoom(zoom + .25);
        get('reset').onclick = () => setZoom(1);
        get('close').onclick = () => dialog.close();
        get('full').hidden = !dialog.requestFullscreen || !document.fullscreenEnabled;
        get('full').onclick = async () => {
            try {
                if (document.fullscreenElement) await document.exitFullscreen();
                else await dialog.requestFullscreen();
            } catch (_) { /* The near-fullscreen dialog remains available. */ }
        };
        dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
        dialog.addEventListener('close', () => {
            if (document.fullscreenElement === dialog) document.exitFullscreen().catch(() => {});
            document.body.classList.remove('gallery-open');
            if (opener) opener.focus({preventScroll: true});
        });
        dialog.addEventListener('keydown', event => {
            if (event.target === stage && zoom > 1 && ['ArrowLeft','ArrowRight','ArrowUp','ArrowDown'].includes(event.key)) return;
            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault(); show(index + (event.key === 'ArrowLeft' ? -1 : 1));
            } else if (event.key === '+' || event.key === '=') { event.preventDefault(); setZoom(zoom + .25); }
            else if (event.key === '-') { event.preventDefault(); setZoom(zoom - .25); }
        });
        window.addEventListener('resize', () => { if (dialog.open) resize(); });
        document.addEventListener('fullscreenchange', () => { if (dialog.open) resize(); });
        let touchStart = null;
        stage.addEventListener('touchstart', event => { touchStart = zoom === 1 && event.touches.length === 1 ? [event.touches[0].clientX, event.touches[0].clientY] : null; }, {passive:true});
        stage.addEventListener('touchend', event => {
            if (!touchStart || zoom !== 1) return;
            const dx = event.changedTouches[0].clientX - touchStart[0], dy = event.changedTouches[0].clientY - touchStart[1];
            touchStart = null;
            if (Math.abs(dx) > 60 && Math.abs(dx) > Math.abs(dy)*1.5) show(index + (dx < 0 ? 1 : -1));
        }, {passive:true});
    })();
    </script>
</body>

</html>