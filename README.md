# 🏡 AurumEstate – Luxury Real Estate Website

A complete, production-ready luxury real estate website built with
**HTML5 · CSS3 · Vanilla JS · PHP · MySQL**

---

## 📁 File Structure

```
luxury-realty/
├── index.html              ← Main website
├── css/
│   └── style.css           ← All styles (dark gold theme)
├── js/
│   └── main.js             ← Animations, slider, form, particles
├── php/
│   └── submit_form.php     ← Lead capture backend
├── sql/
│   └── schema.sql          ← Database schema + seed data
├── admin/
│   └── index.php           ← Admin panel (view/manage leads)
└── assets/
    └── brochure.pdf        ← Add your brochure PDF here
```

---

## ⚡ Quick Setup

### 1. Database
```sql
mysql -u root -p < sql/schema.sql
```

### 2. Configure PHP
Edit **php/submit_form.php** and **admin/index.php**:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'aurumEstate_db');
define('DB_USER', 'your_db_user');    ← change this
define('DB_PASS', 'your_db_password'); ← change this
define('NOTIFY_EMAIL', 'leads@yoursite.in'); ← change this
```

### 3. Admin Panel
Visit `/admin/index.php`  
Default password: `Admin@1234`  
⚠️ Change `ADMIN_PASS` in `admin/index.php` before deploying!

### 4. Web Server
Upload all files to your hosting (Apache/Nginx with PHP 7.4+).
Point domain root to the project folder.

### 5. Add Brochure
Place your brochure PDF at `assets/brochure.pdf`

---

## 🎨 Design System

| Token         | Value     |
|---------------|-----------|
| Background    | `#0B0B0B` |
| Cards         | `#151515` |
| Gold          | `#D4AF37` |
| Text          | `#FFFFFF` |
| Subtext       | `#A0A0A0` |
| Heading Font  | Cinzel    |
| Body Font     | Poppins   |

---

## ✨ Features

**Frontend**
- Hero with auto-cycling slideshow + Ken Burns effect
- Floating gold particle system (CSS + JS)
- Scroll-reveal animations (IntersectionObserver)
- Animated counter numbers
- Auto-playing testimonial slider with dots & swipe
- Gallery with lightbox
- Golden border glow animations
- Glassmorphism form card
- WhatsApp float button
- Back to top button
- Fully responsive (mobile + tablet + desktop)

**Backend**
- PHP form handler with validation & sanitization
- MySQL lead storage with status tracking
- Email notification on new lead
- Admin panel with filters, search, pagination
- Lead status management (New → Contacted → Visited → Converted)

---

## 📱 Responsive Breakpoints

| Breakpoint | Layout            |
|------------|-------------------|
| 1280px+    | Full desktop      |
| 1024px     | 2-col adjustments |
| 768px      | Mobile nav, 1-col |
| 480px      | Single col grid   |

---

## 🔐 Security Checklist

- [ ] Change DB credentials
- [ ] Change admin password
- [ ] Add `.htaccess` to protect `/admin/` with IP whitelist
- [ ] Enable HTTPS (SSL certificate)
- [ ] Add CSRF token to form
- [ ] Set up rate limiting on form endpoint
- [ ] Move DB config to `.env` or outside webroot

---

## 📞 Customization

Search and replace in all files:
- `AurumEstate` → your company name
- `+91 98765 43210` → your phone number
- `info@aurumEstate.in` → your email
- `Race Course Road, Coimbatore` → your address
- Update plot cards in `index.html` with real data
- Update Unsplash image URLs with your own property images

---

*Built with ♦ for Premium Real Estate Investors*
