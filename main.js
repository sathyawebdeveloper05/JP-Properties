/* ============================================================
   AURUM ESTATE – MAIN JAVASCRIPT
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  /* ---- NAVBAR SCROLL EFFECT ---- */
  const navbar = document.getElementById('navbar');
  const backToTop = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 80) {
      navbar.classList.add('scrolled');
      backToTop.classList.add('visible');
    } else {
      navbar.classList.remove('scrolled');
      backToTop.classList.remove('visible');
    }
  }, { passive: true });

  /* ---- BACK TO TOP ---- */
  backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---- MOBILE HAMBURGER ---- */
  const hamburger = document.getElementById('hamburger');
  const navLinks  = document.getElementById('navLinks');
  hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navLinks.classList.toggle('open');
  });
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      hamburger.classList.remove('active');
      navLinks.classList.remove('open');
    });
  });

  /* ---- HERO SLIDESHOW ---- */
  const slides = document.querySelectorAll('.slide');
  let current = 0;
  const nextSlide = () => {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
  };
  setInterval(nextSlide, 5000);

  /* ---- SCROLL REVEAL ---- */
  const revealEls = document.querySelectorAll('.reveal-fade, .reveal-up');
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });
  revealEls.forEach(el => revealObserver.observe(el));

  /* ---- TESTIMONIAL SLIDER ---- */
  const track      = document.getElementById('testimonialTrack');
  const dotsWrap   = document.getElementById('sliderDots');
  const prevBtn    = document.getElementById('prevBtn');
  const nextBtn    = document.getElementById('nextBtn');
  const cards      = track ? track.querySelectorAll('.testimonial-card') : [];
  let   slideIndex = 0;
  let   autoTimer;

  const buildDots = () => {
    if (!dotsWrap) return;
    dotsWrap.innerHTML = '';
    cards.forEach((_, i) => {
      const d = document.createElement('div');
      d.className = 'dot' + (i === 0 ? ' active' : '');
      d.addEventListener('click', () => goTo(i));
      dotsWrap.appendChild(d);
    });
  };

  const updateDots = () => {
    dotsWrap?.querySelectorAll('.dot').forEach((d, i) => {
      d.classList.toggle('active', i === slideIndex);
    });
  };

  const goTo = (i) => {
    slideIndex = (i + cards.length) % cards.length;
    if (track) track.style.transform = `translateX(-${slideIndex * 100}%)`;
    updateDots();
    resetAuto();
  };

  const resetAuto = () => {
    clearInterval(autoTimer);
    autoTimer = setInterval(() => goTo(slideIndex + 1), 5000);
  };

  prevBtn?.addEventListener('click', () => goTo(slideIndex - 1));
  nextBtn?.addEventListener('click', () => goTo(slideIndex + 1));

  if (cards.length) { buildDots(); resetAuto(); }

  /* ---- TOUCH SWIPE (TESTIMONIALS) ---- */
  let touchStartX = 0;
  track?.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
  track?.addEventListener('touchend',   e => {
    const diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) goTo(diff > 0 ? slideIndex + 1 : slideIndex - 1);
  });

  /* ---- FLOATING PARTICLES ---- */
  const particlesBg = document.getElementById('particles-bg');
  if (particlesBg) {
    for (let i = 0; i < 18; i++) {
      const dot = document.createElement('div');
      const size = Math.random() * 4 + 2;
      Object.assign(dot.style, {
        position:  'absolute',
        width:     size + 'px',
        height:    size + 'px',
        borderRadius: '50%',
        background: `rgba(212,175,55,${Math.random() * 0.35 + 0.05})`,
        left:      Math.random() * 100 + '%',
        top:       Math.random() * 100 + '%',
        animation: `floatParticle ${8 + Math.random() * 10}s ease-in-out infinite`,
        animationDelay: (Math.random() * 8) + 's',
      });
      particlesBg.appendChild(dot);
    }
    if (!document.getElementById('particleStyles')) {
      const st = document.createElement('style');
      st.id = 'particleStyles';
      st.textContent = `
        @keyframes floatParticle {
          0%,100% { transform: translateY(0) translateX(0); opacity: 0.4; }
          25%  { transform: translateY(-30px) translateX(15px); opacity: 1; }
          50%  { transform: translateY(-60px) translateX(-10px); opacity: 0.6; }
          75%  { transform: translateY(-30px) translateX(20px); opacity: 1; }
        }
      `;
      document.head.appendChild(st);
    }
  }

  /* ---- SMOOTH ACTIVE NAV LINK ---- */
  const sections    = document.querySelectorAll('section[id]');
  const navAnchors  = document.querySelectorAll('.nav-links a[href^="#"]');
  const activateNav = () => {
    let current = '';
    sections.forEach(sec => {
      if (window.scrollY >= sec.offsetTop - 120) current = sec.id;
    });
    navAnchors.forEach(a => {
      a.style.color = a.getAttribute('href') === '#' + current ? 'var(--gold)' : '';
    });
  };
  window.addEventListener('scroll', activateNav, { passive: true });

  /* ---- CONTACT FORM SUBMISSION ---- */
const form = document.getElementById('visitForm');
const formMsg = document.getElementById('formMsg');
const submitBtn = document.getElementById('submitBtn');

if (form) {

  form.addEventListener('submit', async (e) => {

    e.preventDefault();

    formMsg.style.display = 'none';

    submitBtn.disabled = true;
    submitBtn.innerHTML =
      '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';

    try {

      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form)
      });

      // GET RAW RESPONSE FIRST
      const text = await response.text();

      let data;

      try {
        data = JSON.parse(text);
      } catch (jsonError) {

        console.error('INVALID JSON RESPONSE:', text);

        throw new Error('Server returned invalid response');
      }

      // SUCCESS
      if (data.success) {

        formMsg.className = 'form-msg success';
        formMsg.style.display = 'block';

        formMsg.innerHTML =
          '✓ Site visit booked successfully!';

        form.reset();

      } else {

        throw new Error(data.message || 'Submission failed');
      }

    } catch (err) {

      console.error(err);

      formMsg.className = 'form-msg error';
      formMsg.style.display = 'block';

      formMsg.innerHTML =
        '✗ ' + err.message;

    } finally {

      submitBtn.disabled = false;

      submitBtn.innerHTML =
        '<i class="fa-solid fa-calendar-check"></i> Book My Site Visit';
    }

  });

}


  /* ---- GALLERY LIGHTBOX ---- */
  const galleryItems = document.querySelectorAll('.gallery-item img');
  galleryItems.forEach(img => {
    img.style.cursor = 'zoom-in';
    img.addEventListener('click', () => {
      const overlay = document.createElement('div');
      Object.assign(overlay.style, {
        position: 'fixed', inset: '0', zIndex: '9999',
        background: 'rgba(0,0,0,0.95)',
        display: 'flex', alignItems: 'center', justifyContent: 'center',
        cursor: 'zoom-out', animation: 'fadeInLB 0.3s ease',
      });
      const bigImg = document.createElement('img');
      bigImg.src = img.src;
      Object.assign(bigImg.style, {
        maxWidth: '90vw', maxHeight: '90vh', borderRadius: '8px',
        border: '1px solid rgba(212,175,55,0.3)',
        boxShadow: '0 0 60px rgba(212,175,55,0.2)',
      });
      overlay.appendChild(bigImg);
      document.body.appendChild(overlay);
      overlay.addEventListener('click', () => overlay.remove());
    });
  });
  if (!document.getElementById('lbStyles')) {
    const st = document.createElement('style');
    st.id = 'lbStyles';
    st.textContent = `@keyframes fadeInLB { from{opacity:0} to{opacity:1} }`;
    document.head.appendChild(st);
  }

  /**
 * AurumEstate – Premium Dashboard Scripts
 * Chart.js integration + interactive enhancements
 */

document.addEventListener('DOMContentLoaded', () => {
    // Initialize lead status chart (bar chart with luxury styling)
    const ctx = document.getElementById('leadStatusChart')?.getContext('2d');
    if (ctx && window.leadStatsData) {
        const data = window.leadStatsData;
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['New', 'Contacted', 'Visited', 'Converted', 'Dead'],
                datasets: [{
                    label: 'Leads',
                    data: [data.new, data.contacted, data.visited, data.converted, data.dead],
                    backgroundColor: [
                        'rgba(0, 102, 204, 0.7)',
                        'rgba(212, 175, 55, 0.7)',
                        'rgba(124, 58, 237, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(239, 68, 68, 0.6)'
                    ],
                    borderColor: '#D4AF37',
                    borderWidth: 1,
                    borderRadius: 8,
                    barPercentage: 0.65,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { labels: { color: '#ddd', font: { family: 'Inter' } } },
                    tooltip: { backgroundColor: '#111', titleColor: '#D4AF37', bodyColor: '#ccc' }
                },
                scales: {
                    y: { grid: { color: 'rgba(212,175,55,0.1)' }, ticks: { color: '#bbb' } },
                    x: { ticks: { color: '#D4AF37', font: { weight: '500' } }, grid: { display: false } }
                }
            }
        });
    }

    // Add soft glow animation to stat cards on load
    const cards = document.querySelectorAll('.stat-card');
    cards.forEach((card, idx) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(12px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s cubic-bezier(0.2, 0.9, 0.4, 1.1)';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, idx * 70);
    });

    // shimmer effect already in CSS — add hover gold reflection
    const tableRows = document.querySelectorAll('.lead-row');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', (e) => {
            row.style.transition = 'background 0.2s';
            row.style.background = 'rgba(212, 175, 55, 0.05)';
        });
        row.addEventListener('mouseleave', () => {
            row.style.background = '';
        });
    });

    // optional: mobile menu smooth
    const logoutBtn = document.querySelector('.logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            if (!confirm('Exit executive dashboard?')) e.preventDefault();
        });
    }

    // subtle floating effect for gold icons
    const goldIcons = document.querySelectorAll('.gold, .stat-icon i, .gold-text');
    goldIcons.forEach(icon => {
        icon.style.transition = 'text-shadow 0.2s';
        icon.addEventListener('mouseenter', () => {
            icon.style.textShadow = '0 0 8px rgba(212,175,55,0.8)';
        });
        icon.addEventListener('mouseleave', () => {
            icon.style.textShadow = 'none';
        });
    });

    // live search hint: optional if you need keyboard
    console.log('✨ AurumEstate dashboard ready — gold standard active');
});
});
