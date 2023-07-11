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
    ['01', 'Trust No One', 'Independent project · In development', 'Real-time multiplayer social strategy game', 'A browser-based game built around timed challenges, negotiation, alliances and elimination voting.', 'React · TypeScript · Node.js · Socket.IO', ['Real-time client/server state synchronization', 'AI-controlled practice opponents and multiplayer lobby systems', 'Gameplay, authentication and player experience architecture'], 'https://i.gyazo.com/c9f6faa11b857fd5474939d2e8a1af54.png', '', '', 'game'],
    ['02', 'Metro Snow & Lawn — Field Service Management & Dispatch', 'Independent business software', 'Centralized dispatch and field operations', 'Custom field service management application designed for commercial snow removal and property maintenance workflows.', 'Google Maps API · GPS tracking · Business applications', ['Dispatch board with route scheduling, crew assignments and stop management', 'Live crew location tracking and Google Maps integration', 'Employee clock-in/out and operational performance dashboards', 'Client, site, contract, equipment and resource management interfaces'], 'https://i.gyazo.com/70714febb97fca352b4c96afd527ff05.png', '', '', 'snow'],
    ['03', 'Spelling Quest', 'Independent project · Educational technology', 'Interactive spelling and personalized learning platform', 'Developed to help elementary school students practice weekly spelling assignments through auditory prompts, guided correction and competitive challenges.', 'React · JavaScript · Web Speech API · LocalStorage', ['Personalized weekly word lists, custom vocabulary and adjustable speech synthesis', 'Three-stage mastery system: copy the correct spelling, then recall it twice from memory', 'Randomized word ordering, contextual examples and targeted review of missed words', 'Timed Spelling Showdown mode with accuracy and correct words-per-minute scoring', 'Persistent personal bests and a family leaderboard using browser storage'], 'https://i.gyazo.com/3787b2cc7a121629260bfd77760dcdd0.png', '', '', 'learn'],
    ['04', 'OpenTable-inspired application', 'App Academy project', 'Location-aware restaurant discovery', 'Restaurant search and review application with geographic discovery.', 'Geocoding · Search · Full-stack development', ['Converts restaurant addresses into coordinates', 'Searches by name, ZIP code, city and cuisine', 'Calculates and sorts distances using the Haversine formula'], 'https://i.gyazo.com/7aa1063bff01a48a2ad9f257eceb4196.png', 'https://dilys-open-table-clone.onrender.com', 'https://github.com/demondylan/OpenTable', 'map'],
    ['05', 'Spotify-inspired application', 'App Academy project', 'Music discovery and playback', 'Music application supporting song and album discovery, uploads and playback.', 'React · Audio integration', ['Search by artist, song or album', 'Music uploads for verified artists', 'Integrated React H5 Audio Player'], 'https://i.gyazo.com/8b4bf2a9932d2d03b967aa0abf50a466.png', 'https://spotify-clone-n2tb.onrender.com/', 'https://github.com/Celvenia/SpotifyClone', 'audio'],
    ['06', 'StayScape — Vacation Rental Marketplace', 'App Academy project · Independently expanded · Testing', 'Full-stack vacation rental discovery and reservation platform', 'Originally developed as an Airbnb-inspired application and expanded into a branded marketplace with guest discovery, reservation workflows and host management tools. Modernized with a responsive interface and a relational database-backed REST API.', 'React · Redux · Node.js · Express · Sequelize · SQLite · Leaflet', ['Interactive property discovery with destination, nightly price and rating filters, sorting and map-based browsing', 'Reservation workflows with date validation, availability checks and overlapping booking prevention', 'Host Command Center with listing management, reservation calendars and estimated booking value', 'Account authentication, property creation and editing, guest reviews and photo galleries', 'Saved favorites, search preferences, recently viewed listings and responsive mobile layouts'], 'https://i.gyazo.com/1e3d32617ab838327b36804218777a2f.png', '', 'https://github.com/demondylan/AirBnB', 'home'],
    ['07', 'Orbitz — Multiplayer RPG Server', 'Independent game server project · 2020', 'Economy-driven multiplayer role-playing game', 'Developed and released a RuneScape-inspired private server using a 317 server base with Old School RuneScape game data, combining progression, combat and an integrated player economy.', 'Game server development · Multiplayer systems · Virtual economy', ['Regular, Ironman and Ultimate Ironman progression modes', 'Dedicated instant-PvP zone with item spawning, combat presets and gold earnings transferable into the main economy', 'Grand Exchange marketplace, Theatre of Blood raids and custom home area', 'Skill progression systems including Construction and Hunter, plus custom equipment variants', 'Community-driven content updates and player feedback'], 'https://i.gyazo.com/41b0e5fc63f6c1b61bec7aef41702aff.png', '', '', 'game'],
    ['08', 'Game Servers & Automation', 'Freelance / independent experience · Concept illustration', 'Custom server and bot development', 'Private game servers, custom bots and automation projects, including stock market tools. The dashboard image is a concept illustration, not a deployed product screenshot.', 'Server development · Automation · APIs', [], 'https://i.gyazo.com/a93ff1d8c869f5187618b4c33a933434.jpg', '', '', 'code'],
];
$order = ['02', '01', '06', '03', '04', '05', '07', '08'];
usort($projects, static fn($a, $b) => array_search($a[0], $order, true) <=> array_search($b[0], $order, true));
$caseStudies = [
    '02' => ['Coordinate field operations across multiple crews and job sites.', 'Bring scheduling, crew assignments, site records and GPS-based tracking into one dispatch interface.', 'Google Maps integration, location data and operational workflows.'],
    '01' => ['Keep a multiplayer strategy match consistent as players make decisions in real time.', 'Use Socket.IO for live updates and a server-driven game flow for challenges, negotiations and voting.', 'Client/server synchronization, phase transitions and session handling.'],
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
    <link rel="stylesheet" href="styles.css">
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
                <div class="actions"><a class="button primary" href="#projects">Explore my work ↓</a><a class="button outline" href="resume.php" target="_blank" rel="noopener noreferrer">View résumé ↗</a></div>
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
                <p>Three projects that demonstrate my approach to practical software engineering. Explore additional work below.</p>
            </div>
            <div class="projects featured-projects">
                <?php foreach ($projects as $i => $p): ?>
                    <?php if ($i === 3): ?>
                        </div><div class="more-heading"><p class="eyebrow">MORE SELECTED WORK</p><h2>Additional projects</h2></div><div class="projects additional-projects">
                    <?php endif; ?>
                    <article class="project <?= $i < 3 ? 'featured' : '' ?>" id="project-<?= e($p[0]) ?>">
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
                            <p class="tag"><?= e($p[2]) ?></p>
                            <h3><?= e($p[1]) ?></h3>
                            <p class="subtitle"><?= e($p[3]) ?></p>
                            <p><?= e($p[4]) ?></p><?php if ($p[6]): ?>
                                <ul><?php foreach ($p[6] as $bullet): ?>
                                        <li><?= e($bullet) ?></li><?php endforeach; ?>
                                </ul><?php endif; ?>
                            <?php if (isset($caseStudies[$p[0]])): ?>
                                <details class="case-study"><summary>Engineering case study</summary><dl><?php foreach (['Problem', 'Approach', 'Technical focus'] as $j => $label): ?><dt><?= e($label) ?></dt><dd><?= e($caseStudies[$p[0]][$j]) ?></dd><?php endforeach; ?></dl></details>
                            <?php endif; ?>
                            <div class="stack" aria-label="Technologies"><?php foreach (explode(' · ', $p[5]) as $tech): ?><span><?= e($tech) ?></span><?php endforeach; ?></div><?php if ($p[8] || $p[9]): ?>
                                <div class="project-links"><?php if ($p[8]): ?><a class="button primary small"
                                            href="<?= e($p[8]) ?>" target="_blank" rel="noopener noreferrer">Live demo
                                            ↗</a><?php endif; ?><?php if ($p[9]): ?><a class="button outline small"
                                            href="<?= e($p[9]) ?>" target="_blank" rel="noopener noreferrer">Source code
                                            ↗</a><?php endif; ?></div><?php else: ?>
                                <p class="project-note">Project overview · Public demo not available</p><?php endif; ?>
                        </div>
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