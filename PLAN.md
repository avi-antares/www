# Antares Tech Website – WordPress Migration Plan

## Executive Summary

This document outlines a plan to recreate [www.antares-tech.com](https://www.antares-tech.com) as a WordPress-based website for local development and deployment. The current site is already built on WordPress; this plan covers local setup, structure migration, content organization, and theme customization.

---

## 1. Current Site Analysis (Scraped Content)

### 1.1 Page Structure
| Page | URL | Purpose |
|------|-----|---------|
| Home | `/` | Hero, expertise, differentiators, crafts carousel, services, clients, CTA |
| About | `/about/` | Company intro, leadership (3 people), careers, culture, testimonials |
| Our Work | `/our-work/` | Portfolio with filters (All, Mobile, Web, WebRTC) – ~25 projects |
| Contact | (embedded/form) | Address, hours, contact form (Technology Consultation, General Query, Report an Issue) |

### 1.2 Key Content Sections

**Homepage:**
- Hero: "In The Heart Of Things"
- Expertise: Real-Time Communication, Gaming, Web and Mobile, Data Visualization
- Value prop: "What Makes us Different"
- Crafts carousel: 8 case studies (Ultra Low Latency, Analytics Platform, Live Presentation, etc.)
- Services: WebRTC, Web Application, Mobility Services
- Clients & Partners (logos)
- Get In Touch CTA

**About:**
- Leadership: Avinash Bhatia (CEO), Pradeepta Sharma (Co-Founder/CPO), Sanjit Das (Co-Founder)
- Careers: Culture of Involvement, Life Beyond Work, Small Is Beautiful, Continuous Learning
- Services grid: ETL & Reporting, Real-Time Interactive Apps, Test Prep, Geo-Location, Payment, Driving Score, etc.
- Employee testimonials: Charutha B, Priyanku Sarmah, Kuldeep Bisht, Sourabh Joshi
- Careers CTA → SmartRecruiters

**Our Work:**
- Tabbed/filterable: All, Mobile, Web, WebRTC
- Project cards: Stethoscope Integration, Telehealth, PTZ Camera, Ultra-Low Latency, Podcast, Virtual Classroom, Edtech, Event Streaming, WebRTC Starter Kit, VOIP, Tutela, Agritech Analytics, Data Visualisation, Payment Integration, LMIS-ICAI, Telematics, HealthTech, Self-Inspection, E-Commerce, Crowd Engagement, Mobile Diagnostic App, etc.

---

## 2. Local WordPress Setup

### 2.1 Recommended Tools
- **Local** (by WP Engine) or **XAMPP/MAMP** – local PHP + MySQL stack
- **WordPress** (latest)
- **PHP** 7.4+ / 8.x
- **MySQL** 5.7+ or MariaDB

### 2.2 Installation Steps
1. Install Local (or XAMPP/MAMP)
2. Create new site: `antares-tech-local`
3. Use WP Quick Install
4. Set URL: `http://antares-tech.local` (or `http://localhost/antares-tech`)

---

## 3. Theme Strategy

### Option A: Custom Child Theme
- Parent: A lightweight starter (e.g. Underscores, GeneratePress, Astra)
- Child theme: `antares-tech` – custom CSS, JS, templates

### Option B: Page Builder
- **Elementor** or **Gutenberg (FSE)** for page layouts
- Reusable blocks/patterns for consistent sections

### Option C: Headless / Hybrid
- Keep WordPress as CMS; use custom front-end (React/Next.js) – optional, more complex

**Recommendation:** Option A or B for faster parity with the current design.

---

## 4. Content Migration

### 4.1 Content Types to Create

| Type | Description |
|------|-------------|
| **Pages** | Home, About, Our Work, Contact |
| **Custom Post Type: Projects** | Portfolio items (Our Work) with meta: category (Mobile/Web/WebRTC), short description, full description |
| **Custom Post Type: Leadership** | Team members with title, bio, image |
| **Custom Post Type: Testimonials** | Employee quotes with name, role (optional) |
| **Custom Post Type: Services** | Service offerings (WebRTC, Web App, Mobility) |
| **Custom Post Type: Crafts/Case Studies** | Featured work carousel items |

### 4.2 Media Assets
- Download images from live site: hero images, leadership photos, project thumbnails, client logos
- Tools: HTTrack, wget, or browser dev tools
- Organize in `/wp-content/uploads/` by year/month

---

## 5. Site Structure (Menus)

**Primary Menu:**
- Home
- Our Work
- About
- Contact

**Footer:**
- Same as above + social links (LinkedIn, etc.)

---

## 6. Key Functionality

### 6.1 Homepage
- [ ] Hero section with "In The Heart Of Things"
- [ ] Expertise grid (4 items, links to Our Work)
- [ ] "What Makes us Different" CTA
- [ ] Crafts carousel/slider (8 items)
- [ ] Services section (3 items)
- [ ] Clients & Partners logo strip
- [ ] Get In Touch section

### 6.2 Our Work
- [ ] Filter tabs: All, Mobile, Web, WebRTC
- [ ] Project grid with cards
- [ ] Modal or expand for "View More" details

### 6.3 About
- [ ] Company intro
- [ ] Leadership grid (3 people)
- [ ] Careers culture cards (4)
- [ ] Services grid (12+ items)
- [ ] Testimonials slider
- [ ] "Why Join Us" CTA with SmartRecruiters link

### 6.4 Contact
- [ ] Address block
- [ ] Hours
- [ ] Contact form: Technology Consultation | General Query | Report an Issue
- [ ] Map (optional)

---

## 7. Plugins to Consider

| Plugin | Purpose |
|--------|---------|
| **Contact Form 7** or **WPForms** | Contact form with query type |
| **Advanced Custom Fields (ACF)** | Custom post meta, flexible content |
| **Custom Post Type UI** | Define Projects, Leadership, etc. (or code in theme) |
| **Yoast SEO** | SEO metadata |
| **WP Super Cache** or **W3 Total Cache** | Performance |
| **UpdraftPlus** | Backups |

---

## 8. Static HTML Recreation (Reference)

A static HTML/CSS recreation has been created in the project root (`index.html`, `about.html`, `our-work.html`, `styles.css`) as a design reference. Use it to:
- Match layout, typography, colors
- Extract structure for WordPress template parts
- Test responsiveness before implementing in WP

---

## 9. Implementation Phases

### Phase 1: Foundation (Week 1)
- Local WordPress setup
- Theme installation (child of starter theme)
- Create custom post types and taxonomies
- Basic page templates

### Phase 2: Content (Week 2)
- Migrate all text content
- Import media assets
- Create menus

### Phase 3: Styling & Interactivity (Week 3)
- Match design from static recreation
- Implement carousels, filters, modals
- Contact form integration

### Phase 4: Polish (Week 4)
- SEO, performance, accessibility
- Testing across devices
- Backup & deployment prep

---

## 10. Contact & Business Info (From Site)

**Address:**  
Terracode Systems Private Limited  
IS-304, Fourth Floor, Tower No. IS3, UTC Softech  
Plot No. 35, Block – B, Sector 132, Noida, India – 201305

**Hours:** Monday - Friday: 10 AM - 7 PM

**Contact Types:** Technology Consultation | General Query | Report an Issue

---

*Document created from scraped content at www.antares-tech.com. Last updated: March 2025.*
