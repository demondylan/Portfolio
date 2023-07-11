<?php
declare(strict_types=1);
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$skills = [
    'Languages' => 'JavaScript, TypeScript, Python, Java, PHP, SQL',
    'Frontend' => 'React, Redux, Zustand, HTML5, CSS3, Vite',
    'Backend' => 'Node.js, Express, REST APIs, Socket.IO, WebSockets',
    'Data & integrations' => 'MySQL, SQLite, Sequelize, Google Maps API, Square API, Web Speech API',
    'Tools & practices' => 'Git, GitHub, Linux, WSL, debugging, database design, authentication, technical troubleshooting',
];
$projects = [
    ['Metro Snow & Lawn', 'Field service management platform', 'Business software', [
        'Built dispatch workflows for route scheduling, crew assignments and stop management, integrating GPS tracking and Google Maps.',
        'Developed employee clock-in/out, operational dashboards and client, site, contract and equipment management interfaces.'
    ], 'Google Maps API · GPS tracking', []],
    ['Trust No One', 'Real-time multiplayer strategy game', 'Independent project · In development', [
        'Developing a browser-based game for 4–12 players using React, TypeScript, Node.js and Socket.IO.',
        'Implemented multiplayer lobbies, synchronized game state, challenge and voting mechanics, and AI-controlled practice opponents.'
    ], 'React · TypeScript · Node.js · Socket.IO · Zustand', []],
    ['StayScape', 'Vacation rental marketplace', 'App Academy project · Independently expanded; validation in progress', [
        'Expanded an Airbnb-inspired application with map-based discovery, search filters, guest reservations and host management.',
        'Developed REST API booking validation, overlapping reservation checks and owner-scoped workflows using relational data models.'
    ], 'React · Redux · Express · Sequelize · SQLite · Leaflet', ['Source code' => 'https://github.com/demondylan/AirBnB']],
    ['Spelling Quest', 'Educational web application', 'Independent project', [
        'Built speech-driven spelling practice with guided correction, randomized challenges, accuracy scoring and browser-based progress tracking.'
    ], 'React · JavaScript · Web Speech API', []],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Dylan Gigante — Full-stack software engineer. Professional résumé, freelance software development, selected projects and education.">
<meta name="theme-color" content="#0b1120">
<title>Dylan Gigante | Software Engineer Résumé</title>
<link rel="stylesheet" href="styles.css">
<style>
.resume-shell{max-width:1000px;margin:36px auto 64px;width:calc(100% - 40px)}
.resume-paper{background:#fff;color:#202b36;border:1px solid #d8e1e7;border-radius:14px;padding:clamp(24px,5vw,52px);box-shadow:0 20px 70px #0003;overflow-wrap:anywhere;color-scheme:light}
.resume-paper a{color:#075c64;text-decoration:underline;text-underline-offset:3px}
.resume-header{padding-bottom:18px;border-bottom:2px solid #17616a}
.resume-header h1{font-size:clamp(36px,5vw,52px);letter-spacing:-.045em;margin:0 0 5px;line-height:1.1;color:#152638}
.resume-role{font-size:22px;font-weight:700;color:#17616a;margin:0}
.resume-contact{display:flex;flex-wrap:wrap;gap:5px 14px;font-size:13px;margin-top:12px;color:#475569}
.resume-section{margin-top:20px;padding-top:16px;border-top:1px solid #d7e0e8}
.resume-header+.resume-section{border:0;padding-top:0}
.resume-section h2{font-size:14px;letter-spacing:.09em;text-transform:uppercase;color:#17616a;margin:0 0 10px}
.resume-section p,.resume-section li{font-size:15px;line-height:1.48;margin-top:0}
.resume-entry{margin-bottom:15px;break-inside:avoid}
.resume-entry:last-child{margin-bottom:0}
.resume-entry h3{font-size:18px;letter-spacing:-.015em;margin:0 0 4px;color:#152638}
.resume-meta{font-size:13px!important;color:#526374!important;margin:0 0 5px!important}
.resume-entry ul{padding-left:19px;margin:4px 0}
.resume-entry li+li{margin-top:3px}
.resume-skills{display:grid;gap:5px;margin:0}
.resume-skills div{display:block;font-size:14px;line-height:1.5}
.resume-skills dt,.resume-skills dd{display:inline;margin:0}.resume-skills dt{font-weight:700}.resume-skills dt::after{content:': '}
.resume-tech{font-size:12px!important;color:#526374!important;margin:3px 0!important}
.resume-links{display:flex;gap:14px;flex-wrap:wrap;font-size:13px}
.resume-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
.resume-actions{display:flex;gap:8px;flex-wrap:wrap}.resume-note{font-size:13px;color:var(--muted,#a9b8cc);margin-top:14px}
@media(max-width:600px){.resume-shell{width:calc(100% - 24px);margin:20px auto}.resume-paper{padding:22px;border-radius:10px}.resume-contact{flex-direction:column;gap:4px}.resume-role{font-size:19px}}
@page{size:letter;margin:.5in}
@media print{
html,body{background:white!important;color:#111!important;font:10pt/1.3 Arial,sans-serif!important;color-scheme:light!important}.resume-top,.resume-note,.skip{display:none!important}.resume-shell{width:100%;max-width:none;margin:0}.resume-paper{padding:0;border:0;border-radius:0;box-shadow:none;color:#111;overflow-wrap:normal}.resume-header{padding-bottom:7pt;border-color:#555}.resume-header h1{font-size:24pt;margin-bottom:3pt;color:#111}.resume-role{font-size:12pt;color:#111}.resume-contact{font-size:9pt;margin-top:4pt;gap:2pt 9pt;color:#111}.resume-section{margin-top:5pt;padding-top:4pt;border-color:#bbb}.resume-section h2{font-size:10pt;color:#111;margin-bottom:4pt;letter-spacing:.07em}.resume-section p,.resume-section li,.resume-skills div{font-size:9.5pt!important;line-height:1.2;color:#111!important}.resume-entry{margin-bottom:4pt}.resume-entry h3{font-size:10.5pt;color:#111;margin-bottom:2pt}.resume-meta,.resume-tech{font-size:8.5pt!important;color:#333!important;margin:1pt 0!important}.resume-entry ul{margin:2pt 0;padding-left:13pt}.resume-entry li+li{margin-top:1pt}.resume-skills{gap:1pt}.resume-links{font-size:8.5pt}.resume-paper a{color:#111!important;text-decoration:none}h2,h3{break-after:avoid}.resume-section p{margin-bottom:0}.resume-section .resume-meta{line-height:1.15}.resume-section .resume-links{display:none}}
</style>
</head>
<body>
<a class="skip" href="#resume-content">Skip to résumé</a>
<main class="resume-shell" id="resume-content">
    <nav class="resume-top" aria-label="Résumé actions">
        <a class="button outline" href="index.php">← Back to portfolio</a>
        <div class="resume-actions"><a class="button primary" href="Dylan-Gigante-Resume.pdf" download>Download PDF</a><button class="button outline" type="button" onclick="window.print()">Print / Save as PDF</button></div>
    </nav>
    <article class="resume-paper">
        <header class="resume-header">
            <h1>Dylan Gigante</h1>
            <p class="resume-role">Full-Stack Software Engineer</p>
            <div class="resume-contact">
                <span>Metro Detroit, Michigan</span>
                <a href="mailto:gigantedylan001@yahoo.com">gigantedylan001@yahoo.com</a>
                <a href="tel:+15862956887">(586) 295-6887</a>
                <a href="https://github.com/demondylan" target="_blank" rel="noopener noreferrer">github.com/demondylan</a>
                <a href="https://www.linkedin.com/in/dylan-gigante/" target="_blank" rel="noopener noreferrer">linkedin.com/in/dylan-gigante</a>
            </div>
        </header>
        <section class="resume-section">
            <h2>Professional Summary</h2>
            <p>Full-stack software engineer and App Academy graduate with freelance and independent experience building business applications, real-time multiplayer systems and database-backed web applications. Focused on React, TypeScript, Node.js, REST APIs and SQL.</p>
        </section>
        <section class="resume-section">
            <h2>Technical Skills</h2>
            <dl class="resume-skills">
                <?php foreach ($skills as $category => $items): ?>
                    <div><dt><?= h($category) ?></dt><dd><?= h($items) ?></dd></div>
                <?php endforeach; ?>
            </dl>
        </section>
        <section class="resume-section">
            <h2>Selected Engineering Projects</h2>
            <?php foreach ($projects as [$name, $subtitle, $type, $bullets, $stack, $links]): ?>
                <div class="resume-entry">
                    <h3><?= h($name) ?> — <?= h($subtitle) ?></h3>
                    <p class="resume-meta"><?= h($type) ?> · <?= h($stack) ?></p>
                    <ul><?php foreach ($bullets as $bullet): ?><li><?= h($bullet) ?></li><?php endforeach; ?></ul>
                    
                    <?php if ($links): ?><div class="resume-links"><?php foreach ($links as $label => $url): ?><a href="<?= h($url) ?>" target="_blank" rel="noopener noreferrer"><?= h($label) ?> ↗</a><?php endforeach; ?></div><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <p>Additional projects: OpenTable and Spotify-inspired apps, Orbitz RPG server, automation tools.</p>
        </section>
        <section class="resume-section">
            <h2>Professional Experience</h2>
            <div class="resume-entry">
                <h3>Freelance Full-Stack Software Engineer</h3>
                <p class="resume-meta">Self-employed · Freelance software development</p>
                <ul><li>Developed custom web applications, servers and automation tools; integrated Google Maps and Square APIs.</li></ul>
            </div>
            <div class="resume-entry">
                <h3>Design To Move — Crew Leader</h3>
                <p class="resume-meta">Fraser, Michigan · January 2014 – February 2023</p>
                <ul><li>Coordinated crews, resolved operational issues and handled billing, contracts and customer communication.</li></ul>
            </div>
        </section>
        <section class="resume-section">
            <h2>Education &amp; Training</h2>
            <div class="resume-entry"><h3>App Academy</h3><p class="resume-meta">Software engineering / Web development program · July 2022 – July 2023</p><p>Graduate — full-stack development, algorithms and databases.</p></div>
            <div class="resume-entry"><h3>Cisco Networking Training</h3><p class="resume-meta">Routing, switching and troubleshooting fundamentals.</p></div>
        </section>
    </article>
    <p class="resume-note">Use the downloadable PDF for job applications, or print this page to create a fresh copy.</p>
</main>
</body>
</html>
