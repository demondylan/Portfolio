
# Dylan Gigante | Software Engineering Portfolio

A professional software engineering portfolio showcasing my experience in full-stack development, real-time multiplayer systems, business applications, API integrations, and software automation.

## About Me

I am a full-stack software engineer and App Academy graduate based in Metro Detroit, Michigan, with freelance and independent software development experience.

My development interests include:

- Full-stack web application development
- Real-time and event-driven systems
- Business process automation
- REST API design and integration
- Relational database architecture
- Multiplayer game development
- Software debugging and technical problem-solving

I am currently open to software engineering opportunities, including on-site, hybrid, and remote positions.

## Featured Projects

### Metro Snow & Lawn — Field Service Management

A custom business application designed to support commercial snow removal and property maintenance operations.

**Key features:**
- Centralized dispatch and route management
- GPS crew tracking and Google Maps integration
- Employee clock-in and clock-out workflows
- Operational performance dashboards
- Client, contract, site, and equipment management

### Trust No One

An independent, browser-based multiplayer social strategy game designed for 4–12 players.

**Key features:**
- Real-time multiplayer communication
- Server-managed game state and player sessions
- Challenge-based gameplay
- Negotiation, alliances, and elimination voting
- AI-controlled practice opponents

**Technologies:** React, TypeScript, Node.js, Express, Socket.IO, Zustand

**Status:** Active development

### StayScape — Vacation Rental Marketplace

Originally developed as an Airbnb-inspired App Academy project and independently expanded into a full-stack vacation rental marketplace.

**Key features:**
- Interactive property discovery and geographic browsing
- Advanced search and filtering
- Reservation and availability management
- Booking conflict validation
- Host management dashboard
- User authentication and property management
- Guest reviews and photo galleries
- Saved favorites and search preferences

**Technologies:** React, Redux, Node.js, Express, Sequelize, SQLite, Leaflet

**Status:** Local testing and deployment preparation

[View source code](https://github.com/demondylan/AirBnB)

## Additional Projects

| Project | Description |
|---|---|
| Spelling Quest | Educational application with speech synthesis, mastery-based learning, timed challenges, and personalized vocabulary |
| OpenTable | Restaurant discovery application featuring geocoding and Haversine distance calculations |
| Spotify | Music discovery, artist uploads, and audio playback |
| Orbitz | Multiplayer RPG server featuring progression systems, PvP, custom content, and a player-driven economy |
| Game Servers & Automation | Independent development of private servers, custom bots, and automation tools |

## Portfolio Features

- Responsive desktop, tablet, and mobile layouts
- Dedicated featured project showcases
- Expandable engineering case studies
- Interactive screenshot gallery
- Fullscreen image viewing and zoom controls
- Categorized technical skills
- Professional experience and education
- Downloadable PDF résumé
- Printer-friendly résumé webpage
- Validated contact form
- SMTP-based email delivery
- Keyboard navigation and accessibility features
- Social sharing metadata

## Technology Stack

### Portfolio Application

- PHP
- JavaScript
- HTML5
- CSS3
- PHPMailer
- Git and GitHub
- Render deployment

### Broader Engineering Toolkit

| Category | Technologies |
|---|---|
| Languages | JavaScript, TypeScript, Python, Java, PHP, SQL |
| Frontend | React, Redux, Zustand, Vite, HTML5, CSS3 |
| Backend | Node.js, Express, REST APIs, Socket.IO |
| Databases | MySQL, SQLite, Sequelize |
| Integrations | Google Maps API, Square API, Web Speech API |
| Development Tools | Git, GitHub, Linux, WSL, VS Code |

## Application Architecture

```mermaid
flowchart TD
    A[Web Browser] --> B[PHP Portfolio Application]
    B --> C[Project Showcase]
    B --> D[Resume]
    B --> E[Contact Form]
    C --> F[Interactive Screenshot Gallery]
    D --> G[Downloadable PDF]
    E --> H[Server-side Validation]
    H --> I[CSRF and Spam Protection]
    I --> J[PHPMailer]
    J --> K[SMTP Email Service]
```

## Project Structure

Key application files:

```text
portfolio/
├── index.php
├── styles.css
├── resume.php
├── Dylan-Gigante-Resume.pdf
├── PHPMailer/
└── README.md
```

## Local Development

### Prerequisites

- PHP 8.0 or newer
- Git
- PHPMailer
- SMTP credentials for contact form delivery

### Installation

Clone the repository and navigate to its directory.

Start the PHP development server:

```bash
php -S localhost:8080
```

Open the application in your browser:

```text
http://localhost:8080
```

The portfolio and résumé can be viewed without SMTP credentials. Email delivery requires additional configuration.

## Environment Variables

The contact form uses environment variables to avoid storing sensitive credentials directly in the source code.

| Variable | Description |
|---|---|
| SMTP_HOST | SMTP server hostname |
| SMTP_PORT | SMTP server port |
| SMTP_USERNAME | SMTP authentication username |
| SMTP_PASSWORD | SMTP authentication password |
| SMTP_SECURE | SMTP encryption configuration |
| SMTP_FROM | Verified sender email address |
| CONTACT_EMAIL | Contact form recipient |
| SES_CONFIGURATION_SET | Optional Amazon SES configuration set |

Example configuration:

```env
SMTP_HOST=smtp.example.com
SMTP_PORT=587
SMTP_USERNAME=your_username
SMTP_PASSWORD=your_password
SMTP_SECURE=tls
SMTP_FROM=sender@example.com
CONTACT_EMAIL=recipient@example.com
```

Never commit real credentials or secrets to version control.

## Security

The portfolio incorporates several security controls:

- CSRF token generation and validation
- Server-side form validation
- Email address validation
- HTML output escaping
- Input length restrictions
- Honeypot spam protection
- Session-based submission throttling
- Environment-based credential management
- Email header injection prevention
- Secure handling of contact form errors

These controls provide a foundation for secure form handling. Additional production monitoring and persistent rate limiting can further improve protection.

## Deployment

The portfolio is designed for deployment on Render.

General deployment workflow:

1. Push application changes to GitHub.
2. Connect the repository to the hosting service.
3. Configure the PHP runtime or container.
4. Configure required environment variables.
5. Deploy the application.
6. Verify HTTPS, navigation, contact form delivery, and responsive behavior.

## Development Philosophy

My approach to software engineering emphasizes:

- Solving practical problems through software
- Building maintainable applications
- Understanding system architecture
- Creating intuitive user experiences
- Debugging and iterative improvement
- Continuous technical learning

## Professional Links

- [GitHub](https://github.com/demondylan)
- [LinkedIn](https://www.linkedin.com/in/dylan-gigante/)
- [Wellfound](https://wellfound.com/u/dylan-gigante)
- [Email](mailto:gigantedylan001@yahoo.com)

## Author

**Dylan Gigante**

Full-Stack Software Engineer  
App Academy Graduate  
Metro Detroit, Michigan

Open to software engineering and technology opportunities.

---

Designed and developed by Dylan Gigante.
