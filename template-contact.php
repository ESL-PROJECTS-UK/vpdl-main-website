<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * Contact Page Template: VPDL
 *
 * @package VPDL_Theme
 */

get_header();
?>

  <!-- =========================================================
       CONTACT PAGE BODY CONTENT (ALIGNED WITH OFFICIAL VPDL PALETTE)
       ========================================================= -->
  <main class="contact-page-wrapper">

    <!-- Top Light Backdrop: Brand Gradient Tint + Architectural Grid -->
    <div class="contact-top-backdrop">
      <!-- Centered Glassmorphic Breadcrumb Trail -->
      <div class="breadcrumb-section">
        <div class="container breadcrumb-container">
          <nav class="breadcrumb-glass" aria-label="<?php esc_attr_e('Breadcrumb', 'vpdl-theme'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
              </svg>
              Home
            </a>
            <span class="separator" aria-hidden="true">/</span>
            <span class="current" aria-current="page">Contact Us</span>
          </nav>
        </div>
      </div>

      <!-- Centered Contact Hero Header -->
      <section class="contact-hero centered-hero">
        <div class="container hero-container" data-reveal>
          <div class="mono-tag">Client Direct Contact</div>
          <h1>CONNECT WITH <span class="highlight-brand">OUR DIRECTORS.</span></h1>
          <p>Whether you are initiating a planning submission, requiring structural engineering sign-off, exploring buy-to-let investments, or inquiring about our partner programme, our directors and consultants are available for confidential consultations.</p>
        </div>
      </section>
    </div>

    <!-- Contact Main Layout -->
    <section class="container contact-main-section">
      <div class="contact-layout" data-reveal>
        
        <!-- Direct Company Info Card (Schema.org Microdata) -->
        <aside class="contact-info-card" aria-label="<?php esc_attr_e('Company Contact Information', 'vpdl-theme'); ?>" itemscope itemtype="https://schema.org/ProfessionalService">
          <h3 itemprop="name">Volume Planning &amp; Developments Ltd</h3>
          <p class="practice-tagline">Chartered Planning, Structural Engineering, Architectural Design, Project Management &amp; High-Yield Property Investment.</p>
          
          <div class="contact-detail-row">
            <div class="icon-bubble bubble-red">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
            </div>
            <div>
              <strong>Head Office &amp; Inquiries</strong>
              <a href="tel:+443333445807" itemprop="telephone">+44 (0) 3333 44 5807</a>
            </div>
          </div>

          <div class="contact-detail-row">
            <div class="icon-bubble bubble-purple">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
            </div>
            <div>
              <strong>Executive Desk Email</strong>
              <a href="mailto:vpdl.uk@gmail.com" itemprop="email">vpdl.uk@gmail.com</a>
            </div>
          </div>

          <!-- UK Practice Location -->
          <div class="contact-detail-row" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
            <div class="icon-bubble bubble-blue">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
            </div>
            <div>
              <strong>London Practice Location</strong>
              <span class="address-text">
                <span itemprop="streetAddress">ESL Office 256B, 182-184 High Street North</span><br>
                <span itemprop="addressLocality">London</span>, <span itemprop="postalCode">E6 2JA</span><br>
                <span itemprop="addressCountry">United Kingdom</span>
              </span>
            </div>
          </div>

          <!-- Regional & International Hubs Row -->
          <div class="contact-detail-row">
            <div class="icon-bubble bubble-purple">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="2" y1="12" x2="22" y2="12"></line>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
              </svg>
            </div>
            <div>
              <strong>Regional Hubs &amp; International Desk</strong>
              <span class="hubs-text">
                &bull; <strong>UK Hubs:</strong> Newport &middot; Bristol &middot; Northern England<br>
                &bull; <strong>Overseas / MENA Contact:</strong> Dhaka, Bangladesh (Engr. Mir Salauddin)
              </span>
            </div>
          </div>

          <div class="contact-detail-row">
            <div class="icon-bubble bubble-blue">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
            </div>
            <div>
              <strong>Operating Hours</strong>
              <span>Mon &ndash; Fri &middot; 08:30 &ndash; 17:30 GMT</span>
            </div>
          </div>

          <!-- Trust & Credentials Bar -->
          <div class="trust-bar">
            <div><strong>Company No:</strong> 08456916 (England &amp; Wales)</div>
            <div><strong>Track Record:</strong> Active in market since 2013</div>
            <div><strong>Client Benefit:</strong> Free early consultations for property owners</div>
          </div>
        </aside>

        <!-- General Inquiry Form -->
        <div class="contact-form-box">
          <div class="form-header">
            <div>
              <h2>Send a Direct Message</h2>
              <p>Direct escalation to practice leadership and chartered consultants.</p>
            </div>
          </div>

          <form id="generalContactForm" method="POST" action="<?php echo esc_url(home_url('/contact')); ?>" autocomplete="on">
            <div class="hp-field-wrap" aria-hidden="true">
              <input type="text" name="website_hp" id="website_hp" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-grid">
              <div>
                <label class="form-label" for="contactName">Your Full Name <span class="required-star">*</span></label>
                <input class="form-control" type="text" id="contactName" name="contactName" required placeholder="e.g. David Morrison" autocomplete="name">
              </div>

              <div>
                <label class="form-label" for="contactEmail">Corporate or Personal Email <span class="required-star">*</span></label>
                <input class="form-control" type="email" id="contactEmail" name="contactEmail" required placeholder="david@example.com" autocomplete="email">
              </div>

              <div>
                <label class="form-label" for="contactPhone">Contact Telephone (Optional)</label>
                <input class="form-control" type="tel" id="contactPhone" name="contactPhone" placeholder="+44 7911 123456" autocomplete="tel">
              </div>

              <div>
                <label class="form-label" for="projectDiscipline">Primary Discipline / Subject</label>
                <select class="form-control" id="projectDiscipline" name="projectDiscipline">
                  <option value="General Consultation" selected>General Consultation (Free Early Advice)</option>
                  <option value="Planning Design (PDM)">Planning Design Management (PDM)</option>
                  <option value="Architectural Modeling">Architectural &amp; 3D Visual Modeling</option>
                  <option value="Structural Calculations (SDM)">Structural Calculations &amp; Civil Engineering (SDM)</option>
                  <option value="Development Consulting">Development Consulting &amp; Site Maximisation</option>
                  <option value="Project Management (PMC/IPM)">Project &amp; Property Management (PMC / IPM)</option>
                  <option value="Building Survey (BSM)">Building Surveying &amp; Party Wall Awards (BSM)</option>
                  <option value="Property Investment">Buy-to-Let Sourcing &amp; Yield Investments</option>
                  <option value="Partnership Programme">Partner Programme (Up to 50% Commission / Shares)</option>
                </select>
              </div>

              <div class="form-group-full">
                <label class="form-label" for="contactSubject">Subject Line <span class="required-star">*</span></label>
                <input class="form-control" type="text" id="contactSubject" name="contactSubject" required placeholder="e.g. Structural Calculations &amp; Planning Submission - Bentry Road Scheme">
              </div>

              <div class="form-group-full">
                <label class="form-label" for="contactMessage">Project Scope &amp; Site Details <span class="required-star">*</span></label>
                <textarea class="form-control" id="contactMessage" name="contactMessage" required placeholder="Please outline property postcode/location, project scope (e.g. house extension, commercial conversion, warehouse, new build), current RIBA stage, or key timelines..."></textarea>
              </div>

              <div class="form-group-full submit-wrap">
                <button type="submit" id="contactSubmitBtn" class="btn-brand-submit">
                  <span>Transmit Direct Inquiry</span>
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="7" y1="17" x2="17" y2="7"></line>
                    <polyline points="7 7 17 7 17 17"></polyline>
                  </svg>
                </button>
              </div>
            </div>
          </form>
        </div>

      </div>
    </section>

    <!-- Interactive Google Map Section -->
    <section class="container map-section" data-reveal>
      <div class="map-card-wrapper">
        <div class="map-floating-tag">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="var(--vpdl-red)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
          </svg>
          <div>
            <div class="map-tag-title">Practice Office &amp; Client Desk</div>
            <div class="map-tag-address">182-184 High Street North, London E6 2JA</div>
          </div>
        </div>

        <iframe 
          class="contact-google-map"
          title="<?php esc_attr_e('Volume Planning & Developments Ltd Practice Location', 'vpdl-theme'); ?>"
          src="https://maps.google.com/maps?q=182-184+High+Street+North,+East+Ham,+London+E6+2JA&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
          allowfullscreen="" 
          loading="lazy" 
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>

        <div class="map-footer-bar">
          <span class="map-footer-text">Serving London, Newport, Bristol, Northern England, and international development schemes.</span>
          <a href="https://www.google.com/maps/dir/?api=1&amp;destination=182-184+High+Street+North+London+E6+2JA" target="_blank" rel="noopener noreferrer" class="map-directions-link">
            Get Directions
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="7" y1="17" x2="17" y2="7"></line>
              <polyline points="7 7 17 7 17 17"></polyline>
            </svg>
          </a>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>