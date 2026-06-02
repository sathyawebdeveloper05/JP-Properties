<?php
require_once 'config.php';
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die('Database connection failed.');
}

// Fetch only non‑sold plots
$plots = $pdo->query("SELECT * FROM plots WHERE status != 'Sold' ORDER BY created_at DESC")->fetchAll();
// Fetch all gallery images
$gallery = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>JP PROPERTIES</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="css/style.css" />
</head>

<body>

  <!-- ===== PARTICLES BACKGROUND ===== -->
  <div id="particles-bg"></div>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar" id="navbar">
  <div class="nav-container">
    <div class="nav-logo">
    <a href="#hero" class="logo-link">
        <span class="logo-text">JPProperties</span>
    </a>
</div>
    <ul class="nav-links" id="navLinks">
      <li><a href="#hero">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#plots">Plots</a></li>
      <li><a href="#location">Location</a></li>
      <li><a href="#amenities">Amenities</a></li>
      <li><a href="#gallery">Gallery</a></li>
      <li><a href="#contact" class="nav-cta">Book Visit</a></li>
    </ul>
    <div class="hamburger" id="hamburger">
      <span></span><span></span><span></span>
    </div>
  </div>
</nav>
  <!-- ===== HERO SECTION ===== -->
  <section class="hero" id="hero">
    <div class="hero-slides">
      <div class="slide active" style="background-image:url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1920&q=80')"></div>
      <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1920&q=80')"></div>
      <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1920&q=80')"></div>
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <p class="hero-tagline reveal-fade">DTCP &amp; RERA Approved · Prime Locations</p>
      <h1 class="hero-heading reveal-fade delay-1">
        Invest In Premium Plots<br />For A <span class="gold-text">Luxurious</span> Future
      </h1>
      <p class="hero-sub reveal-fade delay-2">DTCP &amp; RERA Approved Premium Plots In Prime Locations.<br />Your Land. Your Legacy. Your Wealth.</p>
      <div class="hero-btns reveal-fade delay-3">
        <a href="#contact" class="btn-gold">
          <i class="fa-solid fa-calendar-check"></i> Book Site Visit
        </a>
        <a href="assets/brochure.pdf" class="btn-outline" download>
          <i class="fa-solid fa-file-arrow-down"></i> Download Brochure
        </a>
      </div>
      <div class="hero-stats reveal-fade delay-4">
        <div class="stat"><span class="stat-num">500+</span><span class="stat-label">Plots Sold</span></div>
        <div class="stat-div"></div>
        <div class="stat"><span class="stat-num">15+</span><span class="stat-label">Years Experience</span></div>
        <div class="stat-div"></div>
        <div class="stat"><span class="stat-num">₹2Cr+</span><span class="stat-label">Avg Appreciation</span></div>
      </div>
    </div>
    <div class="scroll-indicator">
      <div class="scroll-dot"></div>
    </div>
  </section>

  <!-- ===== TRUST BADGES ===== (unchanged from original) -->
  <section class="trust-section">
    <div class="container">
      <div class="trust-grid">
        <div class="trust-card reveal-up">
          <div class="trust-icon"><i class="fa-solid fa-certificate"></i></div>
          <h3>DTCP Approved</h3>
          <p>Directorate of Town &amp; Country Planning certified</p>
        </div>
        <div class="trust-card reveal-up delay-1">
          <div class="trust-icon"><i class="fa-solid fa-shield-halved"></i></div>
          <h3>RERA Approved</h3>
          <p>Registered &amp; compliant under RERA regulations</p>
        </div>
        <div class="trust-card reveal-up delay-2">
          <div class="trust-icon"><i class="fa-solid fa-building-columns"></i></div>
          <h3>Bank Loan Available</h3>
          <p>All leading banks offer home loans on these plots</p>
        </div>
        <div class="trust-card reveal-up delay-3">
          <div class="trust-icon"><i class="fa-solid fa-location-dot"></i></div>
          <h3>Prime Location</h3>
          <p>Strategically placed for maximum value &amp; growth</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== ABOUT SECTION ===== (unchanged from original) -->
  <section class="about-section" id="about">
    <div class="marble-bg"></div>
    <div class="container about-grid">
      <div class="about-image-wrap reveal-fade">
        <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80" alt="Luxury Plot" class="about-img" />
        <div class="about-badge">
          <span class="badge-num">15+</span>
          <span class="badge-txt">Years of<br />Excellence</span>
        </div>
      </div>
      <div class="about-content reveal-up">
        <p class="section-label">About AurumEstate</p>
        <h2 class="section-heading">Land That Grows <span class="gold-text">Wealth</span> With You</h2>
        <p class="about-para">At AurumEstate, we believe that land is the most timeless investment. Our premium plots are hand-selected in high-growth corridors, offering unparalleled appreciation potential and a lifestyle your family deserves.</p>
        <div class="about-features">
          <div class="feat-item"><i class="fa-solid fa-chart-line"></i>
            <div><strong>High Appreciation Value</strong>
              <p>Our plots average 40–60% ROI within 5 years</p>
            </div>
          </div>
          <div class="feat-item"><i class="fa-solid fa-road"></i>
            <div><strong>Excellent Connectivity</strong>
              <p>NH, IT corridors &amp; airports within 20 minutes</p>
            </div>
          </div>
          <div class="feat-item"><i class="fa-solid fa-lock"></i>
            <div><strong>100% Secure Investment</strong>
              <p>Clear title, RERA &amp; DTCP documentation</p>
            </div>
          </div>
          <div class="feat-item"><i class="fa-solid fa-seedling"></i>
            <div><strong>Future Growth Assured</strong>
              <p>Smart city &amp; infrastructure projects nearby</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== PREMIUM PLOTS SECTION – DYNAMIC ===== -->
  <section class="plots-section" id="plots">
    <div class="container">
      <div class="section-header reveal-up">
        <p class="section-label">Premium Inventory</p>
        <h2 class="section-heading">Exclusive <span class="gold-text">Plot</span> Collections</h2>
        <p class="section-sub">Each plot is a curated masterpiece — secure yours before it's gone.</p>
      </div>
      <div class="plots-grid">
        <?php foreach ($plots as $plot): ?>
        <div class="plot-card reveal-up">
          <div class="plot-badge"><?php echo htmlspecialchars($plot['badge'] ?? 'Available'); ?></div>
          <div class="plot-img-wrap">
            <img src="uploads/plots/<?php echo htmlspecialchars($plot['main_image'] ?: 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($plot['title']); ?>" />
          </div>
          <div class="plot-info">
            <div class="plot-location"><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($plot['location']); ?></div>
            <h3><?php echo htmlspecialchars($plot['title']); ?></h3>
            <div class="plot-meta">
              <span class="plot-size"><i class="fa-solid fa-expand"></i> <?php echo htmlspecialchars($plot['size']); ?></span>
              <span class="plot-price"><?php echo htmlspecialchars($plot['price']); ?></span>
            </div>
            <div class="plot-tags">
              <span><?php echo htmlspecialchars($plot['facing']); ?> Facing</span>
              <span><?php echo htmlspecialchars($plot['approval']); ?></span>
            </div>
            <a href="#contact" class="btn-gold-sm enquire-now" data-plot-id="<?php echo $plot['id']; ?>" data-plot-title="<?php echo htmlspecialchars($plot['title']); ?>">Enquire Now</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== LOCATION ADVANTAGES ===== (unchanged) -->
  <section class="location-section" id="location">
    <div class="container">
      <div class="section-header reveal-up">
        <p class="section-label">Connectivity &amp; Proximity</p>
        <h2 class="section-heading">Prime <span class="gold-text">Location</span> Advantages</h2>
        <p class="section-sub">Nestled in a growth zone with world-class infrastructure surrounding you.</p>
      </div>
      <div class="location-timeline">
        <div class="timeline-item left reveal-fade">
          <div class="timeline-icon"><i class="fa-solid fa-graduation-cap"></i></div>
          <div class="timeline-card">
            <h4>Top Schools &amp; Colleges</h4>
            <p>CBSE, ICSE &amp; prestigious engineering colleges within 5 km</p>
            <span class="timeline-dist">5 km</span>
          </div>
        </div>
        <div class="timeline-item right reveal-fade delay-1">
          <div class="timeline-icon"><i class="fa-solid fa-hospital"></i></div>
          <div class="timeline-card">
            <h4>Multi-Specialty Hospitals</h4>
            <p>Top-rated healthcare facilities accessible in minutes</p>
            <span class="timeline-dist">3 km</span>
          </div>
        </div>
        <div class="timeline-item left reveal-fade delay-2">
          <div class="timeline-icon"><i class="fa-solid fa-road"></i></div>
          <div class="timeline-card">
            <h4>National Highway Access</h4>
            <p>Direct connectivity to NH-544 &amp; state highways</p>
            <span class="timeline-dist">2 km</span>
          </div>
        </div>
        <div class="timeline-item right reveal-fade delay-3">
          <div class="timeline-icon"><i class="fa-solid fa-plane"></i></div>
          <div class="timeline-card">
            <h4>Coimbatore Airport</h4>
            <p>International airport with expanding global routes</p>
            <span class="timeline-dist">18 km</span>
          </div>
        </div>
        <div class="timeline-item left reveal-fade delay-4">
          <div class="timeline-icon"><i class="fa-solid fa-shopping-cart"></i></div>
          <div class="timeline-card">
            <h4>Shopping &amp; Entertainment</h4>
            <p>Malls, cinemas, restaurants &amp; retail hubs nearby</p>
            <span class="timeline-dist">4 km</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== AMENITIES ===== (unchanged) -->
  <section class="amenities-section" id="amenities">
    <div class="container">
      <div class="section-header reveal-up">
        <p class="section-label">World-Class Features</p>
        <h2 class="section-heading">Premium <span class="gold-text">Amenities</span></h2>
        <p class="section-sub">Everything you expect from a luxury gated community — and more.</p>
      </div>
      <div class="amenities-grid">
        <div class="amenity-card reveal-up"><div class="amenity-icon"><i class="fa-solid fa-road"></i></div><h4>Blacktop Roads</h4><p>Wide, well-paved internal roads for smooth access</p></div>
        <div class="amenity-card reveal-up delay-1"><div class="amenity-icon"><i class="fa-solid fa-camera"></i></div><h4>24/7 CCTV</h4><p>Comprehensive surveillance for complete security</p></div>
        <div class="amenity-card reveal-up delay-2"><div class="amenity-icon"><i class="fa-solid fa-door-open"></i></div><h4>Gated Community</h4><p>Secured entrance with guard &amp; access control</p></div>
        <div class="amenity-card reveal-up delay-3"><div class="amenity-icon"><i class="fa-solid fa-droplet"></i></div><h4>Water Facility</h4><p>Underground &amp; overhead tank with 24hr supply</p></div>
        <div class="amenity-card reveal-up delay-4"><div class="amenity-icon"><i class="fa-solid fa-lightbulb"></i></div><h4>Street Lighting</h4><p>Solar-powered LED street lights throughout</p></div>
        <div class="amenity-card reveal-up delay-5"><div class="amenity-icon"><i class="fa-solid fa-tree"></i></div><h4>Green Parks</h4><p>Landscaped parks &amp; tree-lined avenues</p></div>
        <div class="amenity-card reveal-up delay-6"><div class="amenity-icon"><i class="fa-solid fa-bolt"></i></div><h4>Power Backup</h4><p>Underground electrical lines with DG backup</p></div>
        <div class="amenity-card reveal-up delay-7"><div class="amenity-icon"><i class="fa-solid fa-wifi"></i></div><h4>Fiber Internet</h4><p>High-speed broadband infrastructure laid</p></div>
      </div>
    </div>
  </section>

  <!-- ===== TESTIMONIALS ===== (unchanged – still static, can be made dynamic later) -->
  <section class="testimonials-section" id="testimonials">
    <div class="container">
      <div class="section-header reveal-up">
        <p class="section-label">Client Stories</p>
        <h2 class="section-heading">What Our <span class="gold-text">Investors</span> Say</h2>
      </div>
      <div class="testimonial-slider">
        <div class="testimonial-track" id="testimonialTrack">
          <div class="testimonial-card"><div class="test-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div><p class="test-quote">"AurumEstate helped me invest in a plot that appreciated by 65% in just 4 years. The documentation was crystal clear and the team was incredibly professional."</p><div class="test-author"><img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&q=80" alt="Rajesh Kumar" /><div><strong>Rajesh Kumar</strong><span>IT Professional, Coimbatore</span></div></div></div>
          <div class="testimonial-card"><div class="test-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div><p class="test-quote">"Bought two plots from AurumEstate last year. The gated community facilities are outstanding and my family feels completely safe. Best investment decision of my life."</p><div class="test-author"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=80&q=80" alt="Priya Suresh" /><div><strong>Priya Suresh</strong><span>Entrepreneur, Tirupur</span></div></div></div>
          <div class="testimonial-card"><div class="test-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div><p class="test-quote">"The RERA &amp; DTCP approval gave me complete confidence. AurumEstate's team guided me through every step. Exceptional transparency and after-sales support."</p><div class="test-author"><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&q=80" alt="Arjun Menon" /><div><strong>Arjun Menon</strong><span>Doctor, Erode</span></div></div></div>
          <div class="testimonial-card"><div class="test-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div><p class="test-quote">"I was skeptical at first, but the site visit changed everything. The infrastructure quality is world-class. My plot's value has gone up by 40% already!"</p><div class="test-author"><img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=80&q=80" alt="Meena Lakshmi" /><div><strong>Meena Lakshmi</strong><span>Bank Manager, Salem</span></div></div></div>
        </div>
        <div class="slider-controls"><button class="slider-btn" id="prevBtn"><i class="fa-solid fa-chevron-left"></i></button><div class="slider-dots" id="sliderDots"></div><button class="slider-btn" id="nextBtn"><i class="fa-solid fa-chevron-right"></i></button></div>
      </div>
    </div>
  </section>

  <!-- ===== GALLERY SECTION – DYNAMIC ===== -->
  <section class="gallery-section" id="gallery">
    <div class="container">
      <div class="section-header reveal-up">
        <p class="section-label">Visual Tour</p>
        <h2 class="section-heading">Our <span class="gold-text">Gallery</span></h2>
        <p class="section-sub">Drone shots, master plan layouts &amp; night renders of our properties.</p>
      </div>
      <div class="gallery-grid reveal-up">
        <?php foreach ($gallery as $idx => $img): ?>
        <div class="gallery-item <?php echo $idx === 0 ? 'large' : ''; ?>">
          <img src="uploads/gallery/<?php echo htmlspecialchars($img['image']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>" />
          <div class="gallery-overlay"><span><?php echo htmlspecialchars($img['title']); ?></span></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== BOOK SITE VISIT FORM (with hidden plot_id) ===== -->
  <section class="contact-section" id="contact">
    <div class="container contact-grid">
      <div class="contact-info reveal-fade">
        <p class="section-label">Reach Us</p>
        <h2 class="section-heading">Book Your <span class="gold-text">Site Visit</span></h2>
        <p class="contact-sub">Experience the luxury firsthand. Our team will guide you through every detail.</p>
        <div class="contact-details">
          <div class="contact-item"><i class="fa-solid fa-phone"></i><div><strong>Call Us</strong><span>+91 96267 17272</span></div></div>
          <div class="contact-item"><i class="fa-brands fa-whatsapp"></i><div><strong>WhatsApp</strong><span>+91 96267 17272</span></div></div>
          <div class="contact-item"><i class="fa-solid fa-envelope"></i><div><strong>Email</strong><span>jpproperties@gmail.com</span></div></div>
          <div class="contact-item"><i class="fa-solid fa-location-dot"></i><div><strong>Office</strong><span>Opposite to Ramanath Hotel,Near New Bus Stand,Thanjavur-5</span></div></div>
        </div>
        <div class="social-links">
          <a href="#" class="social-btn"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" class="social-btn whatsapp-btn"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
      <div class="contact-form-wrap reveal-up">
        <form class="contact-form" id="visitForm" action="php/submit_form.php" method="POST">
          <input type="hidden" name="plot_id" id="plot_id_hidden" value="">
          <div class="form-group"><label for="name">Full Name *</label><input type="text" id="name" name="name" placeholder="Enter your full name" required /></div>
          <div class="form-group"><label for="phone">Phone Number *</label><input type="tel" id="phone" name="phone" placeholder="+91 XXXXX XXXXX" required /></div>
          <div class="form-group"><label for="email">Email Address</label><input type="email" id="email" name="email" placeholder="your@email.com" /></div>
          <div class="form-group"><label for="budget">Budget Range *</label><select id="budget" name="budget" required><option value="">Select Budget Range</option><option value="20-40L">₹20 – 40 Lakhs</option><option value="40-60L">₹40 – 60 Lakhs</option><option value="60-80L">₹60 – 80 Lakhs</option><option value="80L+">₹80 Lakhs &amp; Above</option></select></div>
          <div class="form-group"><label for="plot_interest">Plot Interest</label><select id="plot_interest" name="plot_interest"><option value="">Select Plot Type</option><option value="residential">Residential Plot</option><option value="commercial">Commercial Plot</option><option value="villa">Villa Plot</option><option value="farmhouse">Farmhouse Plot</option></select></div>
          <div class="form-group"><label for="message">Message</label><textarea id="message" name="message" rows="3" placeholder="Any specific requirements or questions..."></textarea></div>
          <button type="submit" class="btn-gold full-width" id="submitBtn"><i class="fa-solid fa-calendar-check"></i> Book My Site Visit</button>
          <div id="formMsg" class="form-msg"></div>
        </form>
      </div>
    </div>
  </section>

  <!-- ===== MAP ===== (unchanged) -->
  <div class="map-container">
   <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d125327.71085437082!2d79.1196289773586!3d10.786999001688845!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba86beb0df3b0f5%3A0x7e3b8f8e6b3f5c0!2sThanjavur%2C%20Tamil%20Nadu!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
  width="100%" 
  height="400" 
  style="border:0;" 
  allowfullscreen="" 
  loading="lazy" 
  referrerpolicy="no-referrer-when-downgrade">
</iframe>
  </div>

  <!-- ===== FOOTER ===== (unchanged) -->
  <footer class="footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <div class="nav-logo footer-logo"><span class="logo-aurum">JP </span><span class="logo-estate">PROPERTIES</span></div>
        <p>Premium DTCP &amp; RERA approved plots in high-growth locations across Tamil Nadu. Your trust is our legacy.</p>
        <div class="social-links"><a href="#" class="social-btn"><i class="fa-brands fa-instagram"></i></a><a href="#" class="social-btn"><i class="fa-brands fa-facebook-f"></i></a><a href="#" class="social-btn"><i class="fa-brands fa-youtube"></i></a></div>
      </div>
      <div class="footer-links"><h4>Quick Links</h4><ul><li><a href="#hero">Home</a></li><li><a href="#about">About Us</a></li><li><a href="#plots">Our Plots</a></li><li><a href="#location">Location</a></li><li><a href="#amenities">Amenities</a></li><li><a href="#gallery">Gallery</a></li></ul></div>
      <div class="footer-links"><h4>Properties</h4><ul><li><a href="#">Aishwaryam City</a></li><li><a href="#">Smart City</a></li><li><a href="#">Kings City </a></li><li><a href="#">Pasumai City</a></li><li><a href="#">DTCP Approved Plots</a></li><li><a href="#">RERA Approved Plots</a></li></ul></div>
      <div class="footer-contact"><h4>Contact Us</h4><p><i class="fa-solid fa-phone"></i> +91 96267 17272</p><p><i class="fa-brands fa-whatsapp"></i> +91 96267 17272</p><p><i class="fa-solid fa-envelope"></i> jpproperties@gmail.com</p><p><i class="fa-solid fa-location-dot"></i> Opposite to Ramanath Hotel,<br />Near New Bus Stand,<br />Thanjavur-5 – 613005</p></div>
      <div class="footer-links"><div class="footer-admin"><a href="admin/login.php" class="admin-link"><i class="fa-solid fa-lock"></i> Admin Login</a></div></div>
    </div>
    <div class="footer-bottom"><p>&copy; 2026 JP PROPERTIES. All Rights Reserved. | DTCP Approved</p></div>
  </footer>

  <!-- ===== WHATSAPP FLOAT ===== -->
  <a href="https://wa.me/+91 96267 17272" class="whatsapp-float" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>

  <!-- ===== BACK TO TOP ===== -->
  <button class="back-to-top" id="backToTop"><i class="fa-solid fa-chevron-up"></i></button>

  <script src="js/main.js"></script>
  <script>
    // Set plot_id when "Enquire Now" is clicked
    document.querySelectorAll('.enquire-now').forEach(btn => {
      btn.addEventListener('click', function(e) {
        const plotId = this.getAttribute('data-plot-id');
        const plotTitle = this.getAttribute('data-plot-title');
        document.getElementById('plot_id_hidden').value = plotId;
        const msgField = document.querySelector('#visitForm textarea[name="message"]');
        if(msgField && !msgField.value.trim()) {
          msgField.value = `I am interested in ${plotTitle} (Plot ID: ${plotId}). Please contact me.`;
        }
      });
    });
  </script>
</body>
</html>