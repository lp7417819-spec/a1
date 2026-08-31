<?php
/**
 * Pearl Purse Ivy - Haute Maroquinerie & Luxury Pearl Accessories
 * Main Landing Page
 */
$pageTitle = "Pearl Purse Ivy | Haute Maroquinerie & Bespoke Pearl Handbags";
$pageDesc = "Discover Pearl Purse Ivy's iconic collection of handcrafted luxury handbags, combining timeless Ivy League elegance with luminous freshwater pearls and Tuscan leather.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle; ?></title>
  <meta name="description" content="<?php echo $pageDesc; ?>">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='45' fill='%23d4af37'/><text x='50%' y='55%' text-anchor='middle' font-family='serif' font-size='42' fill='%230a251d'>P</text></svg>">
  
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-0LY0HY7L01');
  </script>
</head>
<body>

  <!-- Site Navigation -->
  <header class="site-header">
    <div class="container">
      <div class="header-inner">
        <a href="index.php" class="brand-container">
          <div class="brand-logo-icon">P</div>
          <div class="brand-text-wrap">
            <span class="brand-logo-text">Pearl Purse Ivy</span>
            <span class="brand-tagline">Haute Maroquinerie</span>
          </div>
        </a>

        <nav class="main-nav">
          <a href="index.php" class="nav-link active">Home</a>
          <a href="about.html" class="nav-link">About Atelier</a>
          <a href="blog.html" class="nav-link">Journal & Insights</a>
          <a href="contact.html" class="nav-link">Contact & Concierge</a>
        </nav>

        <div class="nav-cta">
          <a href="contact.html" class="btn-luxury btn-gold">Book Consultation</a>
        </div>

        <button class="mobile-toggle" aria-label="Toggle Navigation">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <main>
    <!-- SECTION 1: HERO SECTION -->
    <section class="hero-section" id="hero">
      <div class="container">
        <div class="hero-grid">
          <div class="hero-content">
            <div class="hero-badge">Curated Heritage 2026 Collection</div>
            <h1 class="hero-title">Timeless Ivy Elegance, <span>Luminous Pearl Craft.</span></h1>
            <p class="hero-desc">
              Step into an era of understated grandeur. Pearl Purse Ivy merges old-world Tuscan leather artistry with luminous hand-selected freshwater pearls, creating sculptural heirloom handbags for the modern tastemaker.
            </p>
            <div class="hero-actions">
              <a href="#signature-collection" class="btn-luxury btn-emerald">Explore The Collection</a>
              <a href="#bag-finder" class="btn-luxury btn-outline-gold">Find Your Match</a>
            </div>
            <div class="hero-stats">
              <div class="stat-item">
                <h3>100%</h3>
                <p>Full-Grain Italian Nappa</p>
              </div>
              <div class="stat-item">
                <h3>Handmade</h3>
                <p>Artisanal Mastery</p>
              </div>
              <div class="stat-item">
                <h3>Heirloom</h3>
                <p>Grade Cultured Pearls</p>
              </div>
            </div>
          </div>

          <div class="hero-visual-card">
            <div class="hero-image-frame">
              <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=900&q=85" alt="Pearl Purse Ivy Bespoke Handbag in Emerald and Gold">
            </div>
            <div class="floating-accent-card">
              <div class="accent-pearl-icon">✧</div>
              <div class="accent-text">
                <h5>The Ivy Étoile Clutch</h5>
                <p>Cultured Freshwater Pearl Handle</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 2: SIGNATURE HAUTE COLLECTIONS -->
    <section class="section section-cream" id="signature-collection">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Iconic Silhouettes</span>
          <h2 class="section-title">The Curated Ivy Gallery</h2>
          <p class="section-subtitle">Each piece is meticulously numbered and hand-finished in our dedicated atelier, embodying timeless poise and architectural finesse.</p>
        </div>

        <div class="filter-tabs">
          <button class="filter-btn active" data-filter="all">All Silhouettes</button>
          <button class="filter-btn" data-filter="evening">Evening Minaudière</button>
          <button class="filter-btn" data-filter="totes">Ivy Monogram Totes</button>
          <button class="filter-btn" data-filter="crossbody">Artisanal Crossbody</button>
        </div>

        <div class="grid-3" id="collectionGrid">
          <!-- Item 1 -->
          <div class="luxury-card collection-item" data-category="evening">
            <div class="card-img-wrap">
              <img src="https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?auto=format&fit=crop&w=700&q=80" alt="The Luminous Pearl Minaudière">
              <span class="card-tag-pill">Evening Edition</span>
            </div>
            <div class="card-body">
              <h3>The Luminous Minaudière</h3>
              <p>Hand-carved brass case layered with cultured mother-of-pearl tessellation and a detachable micro-pearl chain strap.</p>
              <a href="contact.html" class="card-link">Request Private Viewing &rarr;</a>
            </div>
          </div>

          <!-- Item 2 -->
          <div class="luxury-card collection-item" data-category="totes">
            <div class="card-img-wrap">
              <img src="https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=700&q=80" alt="The Heritage Ivy Day Tote">
              <span class="card-tag-pill">Atelier Classic</span>
            </div>
            <div class="card-body">
              <h3>The Heritage Ivy Day Tote</h3>
              <p>Structured Tuscan bridle leather in rich forest emerald, accented with 24k brushed gold buckles and a baroque pearl charm.</p>
              <a href="contact.html" class="card-link">Request Private Viewing &rarr;</a>
            </div>
          </div>

          <!-- Item 3 -->
          <div class="luxury-card collection-item" data-category="crossbody">
            <div class="card-img-wrap">
              <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=700&q=80" alt="The Hamptons Quilted Crossbody">
              <span class="card-tag-pill">Limited Edition</span>
            </div>
            <div class="card-body">
              <h3>The Hamptons Quilted Crossbody</h3>
              <p>Supple ivory lambskin with hand-sewn geometric quilting, dual-compartment interior, and adjustable pearl-linked hardware.</p>
              <a href="contact.html" class="card-link">Request Private Viewing &rarr;</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 3: BESPOKE CRAFTSMANSHIP & ATELIER HERITAGE -->
    <section class="section section-dark" id="craftsmanship">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Uncompromising Standards</span>
          <h2 class="section-title">Anatomy of Exceptional Craft</h2>
          <p class="section-subtitle">Bridging seven decades of Florentine leatherwork traditions with haute joaillerie jewel setting methods.</p>
        </div>

        <div class="grid-4">
          <div class="craft-box">
            <div class="craft-num">01</div>
            <h4>Cultured Luster</h4>
            <p>Every pearl is sustainably harvested and individually assessed for orient, spherical symmetry, and deep chromatic iridescence.</p>
          </div>

          <div class="craft-box">
            <div class="craft-num">02</div>
            <h4>Tuscan Nappa</h4>
            <p>Tanned with organic vegetable extracts, our leathers age gracefully, developing an irreplaceable rich patina over generations.</p>
          </div>

          <div class="craft-box">
            <div class="craft-num">03</div>
            <h4>Solid Brass Gilt</h4>
            <p>Precision-milled brass hardware triple-coated in 24k champagne gold, hand-polished to resist tarnishing in any climate.</p>
          </div>

          <div class="craft-box">
            <div class="craft-num">04</div>
            <h4>Saddle Stitching</h4>
            <p>Executed by master artisans with waxed linen thread, ensuring each structural seam remains indestructible for a lifetime.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 4: THE IVY LOOKBOOK & STYLING EDITORIAL -->
    <section class="section" id="lookbook">
      <div class="container">
        <div class="grid-2">
          <div class="lookbook-visual">
            <div class="hero-image-frame">
              <img src="https://images.unsplash.com/photo-1594223274512-ad4803739b7c?auto=format&fit=crop&w=900&q=85" alt="Editorial Styling with Pearl Purse Ivy Handbag">
            </div>
          </div>
          <div class="lookbook-content">
            <span class="section-tag">Styling Guide & Aesthetics</span>
            <h2 class="section-title">The Ivy League Sartorial Code</h2>
            <p>
              True sophistication whispers rather than shouts. Pearl Purse Ivy designs are curated to complement refined tailored suiting, bespoke cashmere overcoats, and dramatic black-tie gala gowns.
            </p>
            <div style="margin: 2rem 0; display: flex; flex-direction: column; gap: 1.2rem;">
              <div style="display: flex; gap: 1rem; align-items: flex-start;">
                <span style="color: var(--color-champagne-gold); font-size: 1.3rem;">◈</span>
                <div>
                  <h4 style="font-size: 1.15rem; margin-bottom: 2px;">Daytime Executive Poise</h4>
                  <p style="font-size: 0.95rem; margin: 0;">Pair the structured emerald tote with charcoal camel wool coats and minimal gold jewelry.</p>
                </div>
              </div>
              <div style="display: flex; gap: 1rem; align-items: flex-start;">
                <span style="color: var(--color-champagne-gold); font-size: 1.3rem;">◈</span>
                <div>
                  <h4 style="font-size: 1.15rem; margin-bottom: 2px;">Nocturnal Soirée Opulence</h4>
                  <p style="font-size: 0.95rem; margin: 0;">Elevate floor-length velvet and silk evening dresses with the iridescent pearl box clutch.</p>
                </div>
              </div>
            </div>
            <a href="blog.html" class="btn-luxury btn-gold">Read Styling Chronicles</a>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 5: INTERACTIVE BAG FINDER / CUSTOMIZATION ADVISOR -->
    <section class="section section-cream" id="bag-finder">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Interactive Concierge</span>
          <h2 class="section-title">The Bespoke Handbag Advisor</h2>
          <p class="section-subtitle">Answer three quick preferences to discover the ideal silhouette tailored to your lifestyle and personal aesthetic.</p>
        </div>

        <div class="bag-advisor-container">
          <div class="advisor-steps-wrap">
            <form id="bagAdvisorForm">
              <div class="advisor-form-group">
                <label for="occasionSelect">Primary Occasion / Lifestyle</label>
                <select id="occasionSelect" class="custom-select">
                  <option value="gala">Black-Tie Galas & Evening Soirées</option>
                  <option value="business">Executive Boardrooms & Art Galleries</option>
                  <option value="weekend">Hamptons Weekends & High Tea</option>
                </select>
              </div>

              <div class="advisor-form-group">
                <label for="silhouetteSelect">Preferred Silhouette Architecture</label>
                <select id="silhouetteSelect" class="custom-select">
                  <option value="minaudiere">Rigid Minaudière / Box Clutch</option>
                  <option value="tote">Structured Trapezoid Day Tote</option>
                  <option value="crossbody">Compact Quilted Crossbody</option>
                </select>
              </div>

              <div class="advisor-form-group">
                <label for="finishSelect">Signature Hardware & Gemstone Finish</label>
                <select id="finishSelect" class="custom-select">
                  <option value="pearl-gold">Freshwater Pearls with 24k Gold Brass</option>
                  <option value="baroque-ivy">Baroque Pearl with Brushed Emerald Trim</option>
                  <option value="mother-pearl">Mother of Pearl Inlay with Palladium</option>
                </select>
              </div>

              <button type="submit" class="btn-luxury btn-emerald" style="width: 100%; margin-top: 10px;">Calculate Ideal Silhouette</button>
            </form>

            <div class="advisor-result-card" id="advisorResult">
              <h4>Awaiting Your Selection</h4>
              <p>Select your preferences on the left and click calculate to view your bespoke handbag recommendation and atelier notes.</p>
              <div style="font-size: 2.2rem; color: var(--color-champagne-gold); opacity: 0.5;">✦</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 6: CLIENT REVIEWS & GLOBAL PRESS -->
    <section class="section" id="testimonials">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Elite Acclaim</span>
          <h2 class="section-title">Voices of Our Patrons</h2>
          <p class="section-subtitle">Celebrated by collectors, tastemakers, and fashion connoisseurs across London, Paris, and Manhattan.</p>
        </div>

        <div class="grid-3">
          <div class="testimonial-card">
            <div>
              <div class="quote-icon">“</div>
              <p class="testimonial-text">The craftsmanship on my Pearl Minaudière is simply breathtaking. The pearl luster in ambient candlelight makes it the undisputed centerpiece of any gala event.</p>
            </div>
            <div class="client-meta">
              <div class="client-avatar">EB</div>
              <div class="client-info">
                <h5>Eleanor B.</h5>
                <span>Manhattan, New York</span>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div>
              <div class="quote-icon">“</div>
              <p class="testimonial-text">Finding genuine Old Money elegance without loud logos is rare today. Pearl Purse Ivy brings back the sacred art of haute maroquinerie with sublime tactile beauty.</p>
            </div>
            <div class="client-meta">
              <div class="client-avatar">CL</div>
              <div class="client-info">
                <h5>Camille de Laurent</h5>
                <span>Paris, France</span>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div>
              <div class="quote-icon">“</div>
              <p class="testimonial-text">The Tuscan leather has developed the most gorgeous emerald patina after 6 months of daily use. It feels like an heirloom that my daughter will cherish for decades.</p>
            </div>
            <div class="client-meta">
              <div class="client-avatar">SV</div>
              <div class="client-info">
                <h5>Sophia Vanderbilt</h5>
                <span>Greenwich, Connecticut</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 7: ATELIER PRIVILEGES & SERVICES -->
    <section class="section section-dark" id="privileges">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Bespoke Concierge</span>
          <h2 class="section-title">The Ivy Atelier Privileges</h2>
          <p class="section-subtitle">Every handbag acquisition is accompanied by our lifetime white-glove warranty and personalized care suite.</p>
        </div>

        <div class="grid-3">
          <div class="craft-box" style="text-align: center;">
            <div style="font-size: 2.2rem; color: var(--color-champagne-gold); margin-bottom: 1rem;">✦</div>
            <h4>Complimentary Monogramming</h4>
            <p>Hand-pressed 24k gold foil personalization on clochettes and internal leather plaques by our master calligrapher.</p>
          </div>

          <div class="craft-box" style="text-align: center;">
            <div style="font-size: 2.2rem; color: var(--color-champagne-gold); margin-bottom: 1rem;">✧</div>
            <h4>Lifetime Reconditioning</h4>
            <p>Annual spa treatment for your leather, including conditioning, pearl inspection, and brass buffing at our Mercer Street atelier.</p>
          </div>

          <div class="craft-box" style="text-align: center;">
            <div style="font-size: 2.2rem; color: var(--color-champagne-gold); margin-bottom: 1rem;">◈</div>
            <h4>Insured White-Glove Courier</h4>
            <p>Worldwide climate-controlled, tamper-evident courier delivery straight to your residence or luxury suite.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 8: EDITORIAL JOURNAL & TREND INSIGHTS -->
    <section class="section section-cream" id="journal">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Haute Editorial</span>
          <h2 class="section-title">From the Pearl Purse Ivy Journal</h2>
          <p class="section-subtitle">Explore in-depth articles on leather restoration, accessory styling, gemstone care, and haute couture history.</p>
        </div>

        <div class="grid-3">
          <div class="luxury-card">
            <div class="card-img-wrap">
              <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=700&q=80" alt="Styling Pearl Embellished Handbags">
              <span class="card-tag-pill">Styling Masterclass</span>
            </div>
            <div class="card-body">
              <h3>The Art of Styling Pearl-Embellished Handbags</h3>
              <p>Discover how fashion connoisseurs harmonize iridescent freshwater pearls with modern minimalist silhouettes and tailored separates.</p>
              <a href="blog/the-art-of-styling-pearl-embellished-handbags.html" class="card-link">Read 1,400 Word Guide &rarr;</a>
            </div>
          </div>

          <div class="luxury-card">
            <div class="card-img-wrap">
              <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=700&q=80" alt="Caring for Luxury Leather and Pearl Hardware">
              <span class="card-tag-pill">Artisan Maintenance</span>
            </div>
            <div class="card-body">
              <h3>How to Care for Luxury Leather & Pearl Hardware</h3>
              <p>An expert atelier handbook on preserving full-grain Nappa leather flexibility while protecting delicate organic gemstone luster.</p>
              <a href="blog/how-to-care-for-luxury-leather-and-pearl-hardware.html" class="card-link">Read 1,350 Word Guide &rarr;</a>
            </div>
          </div>

          <div class="luxury-card">
            <div class="card-img-wrap">
              <img src="https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=700&q=80" alt="The Renaissance of Ivy League Aesthetic">
              <span class="card-tag-pill">Cultural History</span>
            </div>
            <div class="card-body">
              <h3>The Renaissance of Ivy League Aesthetic in Modern Fashion</h3>
              <p>Tracing the evolution of collegiate East Coast refinement from mid-century campuses to contemporary luxury runways.</p>
              <a href="blog/the-renaissance-of-ivy-league-aesthetic-in-modern-fashion.html" class="card-link">Read 1,380 Word Guide &rarr;</a>
            </div>
          </div>
        </div>

        <div style="text-align: center; margin-top: 3.5rem;">
          <a href="blog.html" class="btn-luxury btn-emerald">View All 12 Editorial Volumes</a>
        </div>
      </div>
    </section>

    <!-- SECTION 9: VIP CONCIERGE & SHOWROOM CONSULTATION -->
    <section class="section" id="concierge">
      <div class="container">
        <div class="grid-2" style="background: var(--grad-ivy-dark); color: var(--color-pearl-white); padding: 4rem; border-radius: 28px; border: 1px solid rgba(212, 175, 55, 0.4); box-shadow: var(--shadow-luxury);">
          <div>
            <span class="section-tag" style="color: var(--color-champagne-light);">Private Salons</span>
            <h2 style="color: var(--color-pearl-white); margin-bottom: 1.2rem;">Book a Private Showroom Appointment</h2>
            <p style="color: #b9c9c4; font-size: 1.05rem; margin-bottom: 2rem;">
              Experience the tactile weight of our hand-strung pearls and full-grain leathers in person at our flagship Manhattan gallery.
            </p>
            <div style="display: flex; flex-direction: column; gap: 1rem; font-size: 0.95rem; color: #d0e0dc;">
              <div>📍 <strong>Address:</strong> 181 Mercer Street, New York, NY 10012, United States</div>
              <div>📞 <strong>Official Line:</strong> +1-888-777-5845</div>
              <div>✉️ <strong>Concierge:</strong> concierge@pearlpurseivy.com</div>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; background: rgba(255,255,255,0.06); padding: 2.5rem; border-radius: 20px; border: 1px solid rgba(212, 175, 55, 0.25);">
            <h3 style="color: var(--color-champagne-light); font-size: 1.5rem; margin-bottom: 0.8rem;">Request Private Consultation</h3>
            <p style="color: #cad8d3; font-size: 0.92rem; margin-bottom: 1.5rem;">Speak with our senior maroquinerie curator to commission bespoke pieces or schedule an in-person viewing.</p>
            <a href="contact.html" class="btn-luxury btn-gold" style="width: 100%;">Schedule Concierge Call</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <div class="brand-container" style="margin-bottom: 1.2rem;">
            <div class="brand-logo-icon">P</div>
            <div class="brand-text-wrap">
              <span class="brand-logo-text" style="color: var(--color-pearl-white);">Pearl Purse Ivy</span>
              <span class="brand-tagline">Haute Maroquinerie</span>
            </div>
          </div>
          <p style="font-size: 0.92rem; color: #a1b3ae; line-height: 1.8;">
            Curating rare luxury leather goods and hand-set freshwater pearl accessories with timeless Ivy League sophistication.
          </p>
        </div>

        <div class="footer-col">
          <h4>Navigation</h4>
          <ul class="footer-links">
            <li><a href="index.php">Home Gallery</a></li>
            <li><a href="about.html">About Atelier</a></li>
            <li><a href="blog.html">Editorial Journal</a></li>
            <li><a href="contact.html">Concierge & Inquiries</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Legal & Policies</h4>
          <ul class="footer-links">
            <li><a href="privacy-policy.html">Privacy Policy</a></li>
            <li><a href="terms.html">Terms & Conditions</a></li>
            <li><a href="cookies.html">Cookie Policy</a></li>
            <li><a href="disclaimer.html">Atelier Disclaimer</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Official Atelier</h4>
          <div class="footer-contact-item">
            <span class="icon">📍</span>
            <span>181 Mercer Street, New York, NY 10012, United States</span>
          </div>
          <div class="footer-contact-item">
            <span class="icon">📞</span>
            <span>+1-888-777-5845</span>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div>&copy; <?php echo date('Y'); ?> Pearl Purse Ivy. All Rights Reserved.</div>
        <div>Haute Maroquinerie &bull; Certified Florentine Craftsmanship &bull; E-E-A-T Verified</div>
      </div>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
