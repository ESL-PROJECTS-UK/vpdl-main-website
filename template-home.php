<?php
/**
 * Template Name: Home
 * Template Post Type: page
 *
 * @package VPDL_Theme
 */

get_header();
?>

<main class="homepage-wrapper">
  <!-- =========================================================
       01. HERO SECTION
       ========================================================= -->
  <div class="hero-top-backdrop">
    <div class="blueprint-grid-overlay" aria-hidden="true"></div>

    <section class="hero" id="home">
      <div class="container">
        <div class="hero-grid" data-reveal>
          <div class="hero-copy-column">
            <div class="hero-kicker-pill">
              <span class="kicker-dot"></span>
              <span>Planning · Architecture · Structural Engineering · Management</span>
            </div>
            <h1 class="hero-title">BUILDING <span class="highlight-brand">BETTER PLACES</span> FROM THE START.</h1>
            <p class="hero-lead">From statutory town planning permissions and architectural BIM modeling to Eurocode structural calculations, site supervision, and property investments. VPDL delivers integrated multi-stage certainty across South Wales, Bristol, London, and Northern England.</p>
            
            <div class="hero-actions">
              <a class="btn-calc-fast hero-calc-btn" href="<?php echo esc_url(home_url('/quote-calculator')); ?>">
                <span>Calculate in 60s</span>
                <span class="calc-pill-time">Free</span>
                <i>↗</i>
              </a>
              <a class="btn-ghost-dark" href="#consultation">
                <span>Book Feasibility Consultation</span>
                <i>↓</i>
              </a>
            </div>
          </div>

          <div class="hero-card">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="Bentry Road Residential Development - Volume Planning & Developments Ltd" loading="eager">
            <div class="hero-tag-chip">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
              <div>
                <strong class="hero-chip-title">Single Accountable Practice</strong>
                <span class="hero-chip-sub">Integrated Team</span>
              </div>
            </div>
            <div class="hero-float-info">
              <div>
                <small class="hero-float-kicker">Featured Case Study</small>
                <strong class="hero-float-title">Bentry Road Extension</strong>
              </div>
              <a class="hero-float-link" href="<?php echo esc_url(home_url('/project-single?id=bentry-road')); ?>">View Scheme ↗</a>
            </div>
          </div>
        </div>

        <!-- Metric Ribbon -->
        <div class="metric-ribbon" data-reveal>
          <article class="metric-block">
            <div class="metric-value">2013</div>
            <div class="metric-label">In Practice Since</div>
          </article>
          <article class="metric-block">
            <div class="metric-value">25+</div>
            <div class="metric-label">Years Engineering Leadership</div>
          </article>
          <article class="metric-block">
            <div class="metric-value">100%</div>
            <div class="metric-label">Building Control Clearance</div>
          </article>
          <article class="metric-block">
            <div class="metric-value">50%</div>
            <div class="metric-label">Partner JV Commission Share</div>
          </article>
        </div>
      </div>
    </section>
  </div>

  <!-- =========================================================
       02. ABOUT PRACTICE
       ========================================================= -->
  <section class="about-zone" id="about">
    <div class="container">
      <div class="about-grid" data-reveal>
        <div class="about-visual-cluster">
          <div class="about-img-large">
            <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80" alt="VPDL Chartered Planning and Engineering Studio" loading="lazy">
          </div>
          <div class="about-img-small">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80" alt="Site Inspection and Engineering Verification" loading="lazy">
          </div>
        </div>
        <div class="about-copy">
          <div class="mono-tag mb-12">Practice Overview</div>
          <h2>FROM FIRST IDEA <span class="text-brand-red">TO FINAL HANDOVER.</span></h2>
          <p class="about-subtitle">Successful projects start with coordinated decisions before construction begins.</p>
          <p class="about-desc">Volume Planning and Developments Limited (VPDL) unites statutory town planning, architectural BIM design, Eurocode structural engineering, party wall surveying, and on-site project management. By keeping all key disciplines under one roof, we eliminate consultant miscommunication and prevent expensive variations on site.</p>

          <div class="value-cards">
            <div class="value-card">
              <span>01</span>
              <div>
                <strong class="value-card-title">Planning &amp; Feasibility First</strong>
                <small class="value-card-desc">De-risking property acquisitions with clear early planning feasibility reviews.</small>
              </div>
            </div>
            <div class="value-card">
              <span>02</span>
              <div>
                <strong class="value-card-title">In-House Structural &amp; BIM Rigour</strong>
                <small class="value-card-desc">Architectural volumes engineered directly alongside Eurocode 3 calculation packages.</small>
              </div>
            </div>
            <div class="value-card">
              <span>03</span>
              <div>
                <strong class="value-card-title">Coordinated Regional Delivery</strong>
                <small class="value-card-desc">Active UK project management across South Wales, Bristol, Northern England, and London.</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       03. CORE DISCIPLINES BENTO
       ========================================================= -->
  <section class="services-zone" id="services">
    <div class="container">
      <div class="services-bento" data-reveal>
        <div>
          <div class="mono-tag mono-tag-dark-glass mb-12">Core Disciplines</div>
          <h2 class="services-bento-title">COMPLETE PROJECT <span class="text-sky-accent">SOLUTIONS.</span></h2>
          <p class="services-bento-desc">From site feasibility and statutory planning permissions to structural engineering calculation packs, building surveying, contractor administration, and commercial property sourcing.</p>

          <div class="services-quadrant">
            <a href="<?php echo esc_url(home_url('/services#planning')); ?>" class="service-module">
              <strong>Town Planning &amp; Prior Approval</strong>
              <p>Planning appeals, Permitted Development Class MA, and statutory LPA approvals.</p>
            </a>
            <a href="<?php echo esc_url(home_url('/services#architecture')); ?>" class="service-module">
              <strong>Architectural &amp; 3D Modeling</strong>
              <p>Laser measured surveys, BIM modeling, photorealistic visuals, and working drawings.</p>
            </a>
            <a href="<?php echo esc_url(home_url('/services#structural')); ?>" class="service-module">
              <strong>Structural Calculations</strong>
              <p>Eurocode calculations for structural steel, concrete rafts, padstones, and timber.</p>
            </a>
            <a href="<?php echo esc_url(home_url('/services#surveys')); ?>" class="service-module">
              <strong>Party Wall &amp; Building Surveys</strong>
              <p>Party Wall etc. Act 1996 notices, schedules of condition, and formal legal awards.</p>
            </a>
            <a href="<?php echo esc_url(home_url('/services#management')); ?>" class="service-module">
              <strong>Project &amp; Site Management</strong>
              <p>JCT contract administration, tender package vetting, and site hold-point audits.</p>
            </a>
            <a href="<?php echo esc_url(home_url('/services#consulting')); ?>" class="service-module">
              <strong>Development Consulting &amp; JV</strong>
              <p>GDV residual models, strategic site disposal, and 50% joint-venture partnerships.</p>
            </a>
          </div>
        </div>
        <div class="services-image-frame">
          <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80" alt="Commercial property development by VPDL" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       04. ON-SITE OPERATIONS & VERIFICATION
       ========================================================= -->
  <section class="field-zone" id="on-site">
    <div class="container">
      <div class="section-head" data-reveal>
        <div>
          <div class="mono-tag">Site Operations &amp; Verification</div>
          <h2>ENGINEERING <span class="text-brand-red">ON THE GROUND.</span></h2>
        </div>
        <p>Precision design only succeeds with rigorous site compliance. We verify structural integrity, manage Building Control milestone sign-offs, and ensure trade works match approved calculations.</p>
      </div>

      <div class="field-equal-grid" data-reveal>
        <!-- 01. Structural Steel & Padstone Checks -->
        <article class="field-box">
          <div class="field-box-img">
            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80" alt="Steel beam installation and padstone bearing inspection" loading="lazy">
            <span class="field-box-badge">01 / Superstructure</span>
          </div>
          <div class="field-box-body">
            <div>
              <small class="field-box-kicker text-brand-red">Stage 4 · Structural Rigour</small>
              <h3 class="field-box-title">Steel Frame &amp; Bearing Inspections</h3>
              <p class="field-box-desc">Verification of universal beams (RSJs), moment connections, padstone bearings, and holding-down assemblies directly against Eurocode 3 calculation packages.</p>
            </div>
            <div class="field-card-action">Pre-Boarding Audit →</div>
          </div>
        </article>

        <!-- 02. Substructure & Geotechnical Verification -->
        <article class="field-box">
          <div class="field-box-img">
            <img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=900&q=80" alt="Substructure excavation and foundation ground bearing verification" loading="lazy">
            <span class="field-box-badge">02 / Substructure</span>
          </div>
          <div class="field-box-body">
            <div>
              <small class="field-box-kicker text-brand-red">Approved Document A</small>
              <h3 class="field-box-title">Ground Bearing &amp; Trench Sign-Off</h3>
              <p class="field-box-desc">Inspection of foundation trenches, strata competence, radon barriers, and sub-base compaction prior to concrete pours, preventing long-term differential settlement.</p>
            </div>
            <div class="field-card-action">Pre-Pour Sign-Off →</div>
          </div>
        </article>

        <!-- 03. Statutory Building Control Inspections -->
        <article class="field-box">
          <div class="field-box-img">
            <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=900&q=80" alt="Site engineer reviewing architectural specifications with site contractor" loading="lazy">
            <span class="field-box-badge">03 / Building Control</span>
          </div>
          <div class="field-box-body">
            <div>
              <small class="field-box-kicker text-brand-blue">Statutory Coordination</small>
              <h3 class="field-box-title">Building Control Liaison</h3>
              <p class="field-box-desc">Managing statutory inspection hold-points for drainage air tests, thermal envelope cavity insulation (Part L), and fire escape barriers (Part B) to secure completion certificates.</p>
            </div>
            <div class="field-card-action">Final Sign-Off →</div>
          </div>
        </article>
      </div>

      <!-- Technical On-Site Support Footer -->
      <div class="field-equal-footer mt-30" data-reveal>
        <div class="field-equal-footer-left">
          <span class="field-footer-idx">04</span>
          <div>
            <strong class="field-footer-title">Need Staged Site Inspection Support?</strong>
            <small class="field-footer-desc">Our chartered structural engineers and surveyors carry out scheduled audits across South Wales, Bristol, and Greater London to clear Building Control notices.</small>
          </div>
        </div>
        <a class="btn-brand-submit" href="<?php echo esc_url(home_url('/contact?subject=Site+Inspection+Booking')); ?>">
          <span>Request Site Engineer</span>
          <i>↗</i>
        </a>
      </div>
    </div>
  </section>

  <!-- =========================================================
       05. WHY CHOOSE VPDL
       ========================================================= -->
  <section class="why-zone">
    <div class="container">
      <div class="why-grid" data-reveal>
        <div class="why-image-card">
          <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1000&q=80" alt="VPDL Multidisciplinary Design Planning" loading="lazy">
        </div>
        <div class="why-copy">
          <div class="mono-tag mb-12">Why Choose VPDL</div>
          <h2>ONE PRACTICE.<br><span class="text-brand-red">ENGINEERED CERTAINTY.</span></h2>
          <p class="why-subtitle">Your project remains connected from early feasibility to practical handover.</p>

          <div class="value-cards">
            <div class="value-card">
              <span>01</span>
              <div>
                <h3 class="why-card-title">Free early project consultations</h3>
                <p class="why-card-desc">While competitors frequently charge up to £150 for an initial meeting, our directors offer preliminary feasibility advice free of charge.</p>
              </div>
            </div>
            <div class="value-card">
              <span>02</span>
              <div>
                <h3 class="why-card-title">In-house structural engineering rigour</h3>
                <p class="why-card-desc">Over 25 years of design experience across steel, concrete, timber, and foundation systems backing every architectural drawing.</p>
              </div>
            </div>
            <div class="value-card">
              <span>03</span>
              <div>
                <h3 class="why-card-title">Complete 360° project coordination</h3>
                <p class="why-card-desc">Seamless alignment between structural engineers, planning officers, main contractors, letting agents, and warranty insurers.</p>
              </div>
            </div>
            <div class="value-card">
              <span>04</span>
              <div>
                <h3 class="why-card-title">BIM &amp; enterprise cloud tracking</h3>
                <p class="why-card-desc">Modern Building Information Modeling, laser surveying, and transparent technical documentation across all project stages.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       06. STRUCTURED 5-STAGE PROCESS
       ========================================================= -->
  <section class="process-zone" id="process">
    <div class="container">
      <div class="process-header" data-reveal>
        <div class="mono-tag mb-12">Our Process</div>
        <h2 class="process-title">A CLEAR ROUTE TO COMPLETION.</h2>
        <p class="process-desc">Our structured workflow keeps decisions, statutory approvals, and on-site delivery moving forward without friction.</p>
      </div>

      <div class="process-timeline" data-reveal>
        <div class="process-step">
          <span class="process-step-idx">01</span>
          <h3>CONSULT</h3>
          <p>Free preliminary consultation to assess project aspirations, boundaries, and initial viability.</p>
        </div>
        <div class="process-step">
          <span class="process-step-idx">02</span>
          <h3>ASSESS</h3>
          <p>Review local planning policy, geotechnical soil constraints, and structural parameters.</p>
        </div>
        <div class="process-step">
          <span class="process-step-idx">03</span>
          <h3>PLAN &amp; DESIGN</h3>
          <p>Develop 3D visual concepts, floor plans, and statutory planning application submissions.</p>
        </div>
        <div class="process-step">
          <span class="process-step-idx">04</span>
          <h3>ENGINEER</h3>
          <p>Produce full Eurocode structural calculations, connection details, and Building Control packs.</p>
        </div>
        <div class="process-step">
          <span class="process-step-idx">05</span>
          <h3>DELIVER</h3>
          <p>Administer building contracts, inspect quality on site, and achieve certified practical completion.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       07. SECTORS OVERVIEW
       ========================================================= -->
  <section class="sectors-zone">
    <div class="container">
      <div class="sector-duo" data-reveal>
        <div class="sector-frame">
          <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="Residential sector development" loading="lazy">
          <div class="sector-frame-overlay">
            <span class="sector-kicker">01 / RESIDENTIAL &amp; BTL</span>
            <h3 class="sector-title">HOMES DESIGNED<br>AROUND REAL LIFE.</h3>
            <p class="sector-desc">House extensions, vertical additions, buy-to-let sourcing, HMO conversions, and new-build housing.</p>
          </div>
        </div>
        <div class="sector-frame">
          <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80" alt="Commercial and industrial property sector" loading="lazy">
          <div class="sector-frame-overlay">
            <span class="sector-kicker">02 / COMMERCIAL &amp; LOGISTICS</span>
            <h3 class="sector-title">SPACES BUILT<br>FOR BUSINESS.</h3>
            <p class="sector-desc">Commercial conversions, office fit-outs, industrial warehouses, and development site disposal agency.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       08. LEADERSHIP & TEAM
       ========================================================= -->
  <section class="team-zone">
    <div class="container">
      <div class="section-head" data-reveal>
        <div>
          <div class="mono-tag mb-12">Executive Directorate</div>
          <h2 class="team-section-title">EXPERIENCE BEHIND<br>EVERY DECISION.</h2>
        </div>
        <p class="team-section-desc">Decades of combined multidisciplinary leadership across structural engineering, human resources, and enterprise IT systems.</p>
      </div>

      <div class="team-grid" data-reveal>
        <div class="team-card">
          <div class="team-photo"><img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1000&q=86" alt="Engr. Mir Salauddin" loading="lazy"></div>
          <div class="team-meta">
            <span>01</span>
            <div>
              <h3 class="team-name">ENGR. MIR SALAUDDIN</h3>
              <p class="team-role">Founder &amp; Principal Consultant (25+ Yrs Exp)</p>
            </div>
          </div>
        </div>
        <div class="team-card">
          <div class="team-photo"><img src="https://images.unsplash.com/photo-1744301062835-b5b8fd23251b?auto=format&fit=crop&w=1000&q=86" alt="Kaniz Fatema" loading="lazy"></div>
          <div class="team-meta">
            <span>02</span>
            <div>
              <h3 class="team-name">KANIZ FATEMA</h3>
              <p class="team-role">Director (HR &amp; Operations Leadership)</p>
            </div>
          </div>
        </div>
        <div class="team-card">
          <div class="team-photo"><img src="https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&fit=crop&w=1000&q=86" alt="Nigran Islam Mizan" loading="lazy"></div>
          <div class="team-meta">
            <span>03</span>
            <div>
              <h3 class="team-name">NIGRAN ISLAM MIZAN</h3>
              <p class="team-role">Director &amp; IT Manager (Systems &amp; BIM Tech)</p>
            </div>
          </div>
        </div>
        <div class="team-card">
          <div class="team-photo"><img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=600&q=80" alt="Technical Delivery Team" loading="lazy"></div>
          <div class="team-meta">
            <span>04</span>
            <div>
              <h3 class="team-name">TECHNICAL ASSOCIATES</h3>
              <p class="team-role">Planning &amp; Structural Surveying Team</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       09. CLIENT TESTIMONIAL SLIDER
       ========================================================= -->
  <section class="testimonial-zone">
    <div class="container">
      <div class="section-head" data-reveal>
        <div>
          <div class="mono-tag mb-12">Client Experience</div>
          <h2 class="testimonial-section-title">TRUST BUILT <span class="text-brand-red">THROUGH DELIVERY.</span></h2>
        </div>
      </div>

      <div class="testimonial-slider-wrap" data-reveal>
        <div class="testimonial-track-container">
          <div class="testimonial-track" id="testimonialTrack">
            <!-- Slide 1 -->
            <div class="testimonial-slide">
              <div class="testimonial-media">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80" alt="Bentry Road Residential Client" loading="lazy">
              </div>
              <div class="testimonial-copy">
                <div class="quote-icon" aria-hidden="true">“</div>
                <blockquote>
                  VPDL managed our home extension drawings and Building Control package seamlessly up to RIBA Stage 4. Having structural calculations resolved by the same practice eliminated costly on-site variation claims.
                </blockquote>
                <div class="client-foot">
                  <div>
                    <strong class="client-name">David Jenkins</strong>
                    <span class="client-project">Residential Extension Scheme · Bentry Road</span>
                  </div>
                  <div class="rating-stars" aria-label="5 out of 5 stars">★★★★★</div>
                </div>
              </div>
            </div>

            <!-- Slide 2 -->
            <div class="testimonial-slide">
              <div class="testimonial-media">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80" alt="Commercial Fit-Out Client" loading="lazy">
              </div>
              <div class="testimonial-copy">
                <div class="quote-icon" aria-hidden="true">“</div>
                <blockquote>
                  Managing council planning requirements while keeping contractor procurement on budget seemed daunting until VPDL stepped in. Their 360-degree coordination was invaluable to our business expansion.
                </blockquote>
                <div class="client-foot">
                  <div>
                    <strong class="client-name">Elinor Hughes</strong>
                    <span class="client-project">Commercial Office Fit-Out · Hayes</span>
                  </div>
                  <div class="rating-stars" aria-label="5 out of 5 stars">★★★★★</div>
                </div>
              </div>
            </div>

            <!-- Slide 3 -->
            <div class="testimonial-slide">
              <div class="testimonial-media">
                <img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=1000&q=80" alt="Property Investment Client" loading="lazy">
              </div>
              <div class="testimonial-copy">
                <div class="quote-icon" aria-hidden="true">“</div>
                <blockquote>
                  Outstanding regional knowledge across Wales and Newport. They sourced our buy-to-let property, managed the structural reconfiguration, and oversaw tenant handover with absolute professionalism.
                </blockquote>
                <div class="client-foot">
                  <div>
                    <strong class="client-name">Marcus Vance</strong>
                    <span class="client-project">Buy-to-Let Investment Portfolio · South Wales</span>
                  </div>
                  <div class="rating-stars" aria-label="5 out of 5 stars">★★★★★</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="slider-controls-deck">
          <div class="slider-dots" id="testimonialDots">
            <button class="slider-dot is-active" data-index="0" aria-label="Slide 1"></button>
            <button class="slider-dot" data-index="1" aria-label="Slide 2"></button>
            <button class="slider-dot" data-index="2" aria-label="Slide 3"></button>
          </div>
          <div class="slider-arrows-group">
            <button class="slider-nav-btn" id="prevSlide" aria-label="Previous review">←</button>
            <button class="slider-nav-btn" id="nextSlide" aria-label="Next review">→</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       10. PRACTICE FAQ
       ========================================================= -->
  <section class="faq-zone">
    <div class="container">
      <div class="faq-grid" data-reveal>
        <div>
          <div class="mono-tag mb-12">FAQ</div>
          <h2 class="faq-section-title">QUESTIONS BEFORE<br>YOU GET STARTED?</h2>
          <p class="faq-section-desc">Answers regarding our services, consultation fees, and multidisciplinary practice model.</p>
        </div>
        <div class="faq-feed">
          <div class="faq-unit is-open">
            <button type="button" aria-expanded="true" aria-controls="faq1">
              <div><span>01</span>ARE INITIAL CONSULTATIONS REALLY FREE OF CHARGE?</div>
              <i aria-hidden="true">+</i>
            </button>
            <div class="faq-content" id="faq1">
              <p>Yes. While competitors in the market charge up to £150 for an initial meeting, VPDL provides early planning and project feasibility advice free of charge to give your scheme the best possible start.</p>
            </div>
          </div>
          <div class="faq-unit">
            <button type="button" aria-expanded="false" aria-controls="faq2">
              <div><span>02</span>WHAT DISCIPLINES DOES VPDL COMBINE IN-HOUSE?</div>
              <i aria-hidden="true">+</i>
            </button>
            <div class="faq-content" id="faq2">
              <p>We provide full-spectrum services including Town Planning &amp; Prior Approval, Architectural Design &amp; 3D Modeling, Eurocode Structural Calculations, Development Consulting, Project &amp; Site Management, and Building Surveys &amp; Party Wall Awards.</p>
            </div>
          </div>
          <div class="faq-unit">
            <button type="button" aria-expanded="false" aria-controls="faq3">
              <div><span>03</span>WHICH GEOGRAPHICAL REGIONS DO YOU COVER?</div>
              <i aria-hidden="true">+</i>
            </button>
            <div class="faq-content" id="faq3">
              <p>Our core UK operations cover Wales, Newport, Bristol, Northern England, and Greater London, alongside international engineering hubs in Dhaka (Bangladesh) and Johor (Malaysia).</p>
            </div>
          </div>
          <div class="faq-unit">
            <button type="button" aria-expanded="false" aria-controls="faq4">
              <div><span>04</span>HOW DOES THE 50% PARTNER PROGRAMME WORK?</div>
              <i aria-hidden="true">+</i>
            </button>
            <div class="faq-content" id="faq4">
              <p>We offer strategic partners, estate agents, and intermediaries up to 50% commission on client introductions or up to 50% project shares in qualified property development joint ventures.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       11. DIRECT PROJECT INTAKE FORM
       ========================================================= -->
  <section class="intake-zone" id="consultation">
    <div class="container">
      <div class="intake-card" data-reveal>
        <div class="intake-side-deck">
          <div>
            <div class="mono-tag mono-tag-red-tint">Free Project Intake</div>
            <h2>START YOUR CONSULTATION.</h2>
            <p>Tell us about your property, goals, and timeline. Our directors will review your parameters and provide initial feasibility guidance free of charge.</p>
          </div>
          <div class="direct-callout-box">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            <div>
              <strong>Prefer To Call Directly?</strong>
              <a href="tel:+443333445807">+44 (0) 3333 44 5807</a>
            </div>
          </div>
        </div>

        <div class="intake-form-deck">
          <form id="projectIntakeForm" method="POST" action="<?php echo esc_url(home_url('/consultation')); ?>" novalidate autocomplete="on">
            <div class="intake-form-grid">
              <div class="form-group-full">
                <label class="form-label">Project Scope</label>
                <div class="pill-select-grid">
                  <div class="pill-radio">
                    <input type="radio" id="scope1" name="project_scope" value="Planning & Development" checked>
                    <label for="scope1">Planning</label>
                  </div>
                  <div class="pill-radio">
                    <input type="radio" id="scope2" name="project_scope" value="Architectural & 3D Modeling">
                    <label for="scope2">Architecture &amp; 3D</label>
                  </div>
                  <div class="pill-radio">
                    <input type="radio" id="scope3" name="project_scope" value="Structural Calculations">
                    <label for="scope3">Structural</label>
                  </div>
                  <div class="pill-radio">
                    <input type="radio" id="scope4" name="project_scope" value="Party Wall & Surveys">
                    <label for="scope4">Party Wall</label>
                  </div>
                </div>
              </div>

              <div>
                <label class="form-label" for="clientName">Full Name <span class="required-star">*</span></label>
                <input class="form-control" type="text" id="clientName" name="client_name" required placeholder="John Smith">
              </div>

              <div>
                <label class="form-label" for="clientEmail">Email Address <span class="required-star">*</span></label>
                <input class="form-control" type="email" id="clientEmail" name="client_email" required placeholder="john@example.com">
              </div>

              <div>
                <label class="form-label" for="clientPhone">Phone Number <span class="required-star">*</span></label>
                <input class="form-control" type="tel" id="clientPhone" name="client_phone" required placeholder="+44 3333 44 5807">
              </div>

              <div>
                <label class="form-label" for="projectLocation">Site Location (Postcode / City)</label>
                <input class="form-control" type="text" id="projectLocation" name="project_location" placeholder="e.g. Newport, Bristol, London">
              </div>

              <div class="form-group-full">
                <label class="form-label">Target Investment Bracket</label>
                <div class="pill-select-grid">
                  <div class="pill-radio">
                    <input type="radio" id="budget1" name="project_budget" value="Under £50k">
                    <label for="budget1">Under £50k</label>
                  </div>
                  <div class="pill-radio">
                    <input type="radio" id="budget2" name="project_budget" value="£50k-£150k">
                    <label for="budget2">£50k – £150k</label>
                  </div>
                  <div class="pill-radio">
                    <input type="radio" id="budget3" name="project_budget" value="£150k-£350k" checked>
                    <label for="budget3">£150k – £350k</label>
                  </div>
                  <div class="pill-radio">
                    <input type="radio" id="budget4" name="project_budget" value="£350k+">
                    <label for="budget4">£350k+</label>
                  </div>
                </div>
              </div>

              <div class="form-group-full">
                <label class="form-label" for="projectSummary">Project Brief &amp; Key Requirements</label>
                <textarea class="form-control" id="projectSummary" name="project_summary" placeholder="Outline your property address, current stage, timeline goals, or structural requirements..."></textarea>
              </div>

              <div class="form-group-full">
                <button type="submit" id="homeConsultationBtn" class="btn-brand-submit w-100">
                  <span id="homeBtnText">Submit Free Consultation Request</span>
                  <i>↗</i>
                </button>
              </div>
            </div>
            <div id="formSuccessMessage" class="form-status is-hidden mt-18" role="status" aria-live="polite">
              Thank you. Your consultation brief has been recorded. Our practice directors will review your parameters and follow up within 24 business hours.
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       12. INTER-SECTION CTA BRIDGE
       ========================================================= -->
  <section class="inter-section-cta-zone">
    <div class="container">
      <div class="inter-cta-banner" data-reveal>
        <div class="inter-cta-copy">
          <div class="mono-tag mb-8">Direct Practice Access</div>
          <h3>PREFER AN IMMEDIATE TELEPHONE APPRAISAL?</h3>
          <p>Speak directly with our chartered consultants to confirm planning thresholds, permitted development allowances, or structural bearing constraints before preparing documents.</p>
        </div>
        <div class="inter-cta-actions">
          <a class="btn-brand-submit" href="tel:+443333445807">
            <span>Call +44 (0) 3333 44 5807</span>
            <i>↗</i>
          </a>
          <a class="btn-ghost-dark" href="#consultation">
            <span>Book Early Intake</span>
            <i>↓</i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       13. VIRTUAL SITE WALKTHROUGH & VIDEO CONSULTATION APPRAISAL
       ========================================================= -->
  <section class="video-appraisal-zone" id="video-consultation">
    <div class="container">
      <div class="video-appraisal-card" data-reveal>
        <!-- Left Overview & Technical Video Guidelines -->
        <div class="video-appraisal-info">
          <div>
            <div class="mono-tag mono-tag-red-tint mb-12">Virtual Feasibility Desk</div>
            <h2>RECORD &amp; SUBMIT A SITE WALKTHROUGH.</h2>
            <p>Cannot accommodate an immediate on-site visit? Film a quick 60–90 second smartphone video walkthrough of your property. Our structural engineers and planning consultants review your footage in advance of your scheduled video meeting.</p>
          </div>

          <!-- Video Recording Tips -->
          <div class="video-guidance-box">
            <h4 class="video-guidance-title">Recommended Filming Protocol:</h4>
            <ul class="video-guidance-list">
              <li>
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span><strong>Internal Layout &amp; Walls:</strong> Film chimney breasts, internal loadbearing partition walls, and ceiling joist directions.</span>
              </li>
              <li>
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span><strong>External Boundaries:</strong> Show the rear garden, shared party wall fences, side return, and neighboring properties.</span>
              </li>
              <li>
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span><strong>Key Technical Areas:</strong> Capture drainage manholes, electrical meters, gas intake, and loft access if applicable.</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Right: Video Upload & Meeting Preference Form -->
        <div class="video-appraisal-form-deck">
          <form id="videoAppraisalForm" method="POST" action="<?php echo esc_url(home_url('/consultation')); ?>" enctype="multipart/form-data">
            <input type="hidden" name="form_type" value="video_walkthrough_booking">

            <div class="intake-form-grid">
              <div>
                <label class="form-label" for="videoClientName">Full Name <span class="required-star">*</span></label>
                <input class="form-control" type="text" id="videoClientName" name="video_client_name" required placeholder="e.g. David Morrison">
              </div>

              <div>
                <label class="form-label" for="videoClientEmail">Email Address <span class="required-star">*</span></label>
                <input class="form-control" type="email" id="videoClientEmail" name="video_client_email" required placeholder="david@example.com">
              </div>

              <div>
                <label class="form-label" for="videoClientPhone">Telephone / WhatsApp <span class="required-star">*</span></label>
                <input class="form-control" type="tel" id="videoClientPhone" name="video_client_phone" required placeholder="+44 7911 123456">
              </div>

              <div>
                <label class="form-label" for="videoSitePostcode">Property Postcode / City</label>
                <input class="form-control" type="text" id="videoSitePostcode" name="video_postcode" placeholder="e.g. NP20 / BS1 / London E6">
              </div>

              <!-- Meeting Preference Platform -->
              <div class="form-group-full">
                <label class="form-label">Preferred Video Meeting Platform</label>
                <div class="pill-select-grid pill-grid-3">
                  <div class="pill-radio">
                    <input type="radio" id="platform1" name="meeting_platform" value="Google Meet" checked>
                    <label for="platform1">Google Meet</label>
                  </div>
                  <div class="pill-radio">
                    <input type="radio" id="platform2" name="meeting_platform" value="Microsoft Teams">
                    <label for="platform2">MS Teams</label>
                  </div>
                  <div class="pill-radio">
                    <input type="radio" id="platform3" name="meeting_platform" value="Zoom">
                    <label for="platform3">Zoom</label>
                  </div>
                </div>
              </div>

              <!-- Option 1: File Dropzone (Up to 100MB MP4/MOV) -->
              <div class="form-group-full">
                <label class="form-label">Option A: Upload Site Video File (MP4, MOV, WebM · Max 100MB)</label>
                <div class="video-dropzone" id="videoDropzone">
                  <input class="is-hidden" type="file" id="siteVideoFile" name="site_video_file" accept="video/mp4,video/quicktime,video/webm,video/x-msvideo">
                  <div class="dropzone-content" id="dropzoneContent">
                    <svg class="dropzone-icon" viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    <p class="dropzone-title">Drag &amp; drop video here, or <span class="dropzone-browse">browse files</span></p>
                    <small class="dropzone-hint">Recommended max length: 90 seconds (compressed format)</small>
                  </div>
                  <div class="dropzone-selected-chip is-hidden" id="dropzoneSelectedChip">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
                    <span class="selected-video-name" id="selectedVideoName"></span>
                    <button class="remove-video-btn" type="button" id="removeVideoFileBtn" aria-label="Remove video">&times;</button>
                  </div>
                </div>
              </div>

              <!-- Option 2: Cloud Video Link -->
              <div class="form-group-full">
                <label class="form-label" for="videoCloudLink">Option B: Or Paste Cloud Video Link (Google Drive / Dropbox / Loom / iCloud)</label>
                <input class="form-control" type="url" id="videoCloudLink" name="video_cloud_link" placeholder="https://drive.google.com/... or https://loom.com/share/...">
              </div>

              <!-- Notes -->
              <div class="form-group-full">
                <label class="form-label" for="videoNotes">Specific Questions for the Meeting</label>
                <textarea class="form-control textarea-sm" id="videoNotes" name="video_notes" rows="2" placeholder="e.g. Can we remove the rear loadbearing wall without an intermediate column?"></textarea>
              </div>

              <div class="form-group-full">
                <button type="submit" id="videoSubmitBtn" class="btn-brand-submit w-100">
                  <span id="videoBtnText">Submit Walkthrough &amp; Book Video Meeting</span>
                  <i>↗</i>
                </button>
              </div>
            </div>

            <div id="videoSuccessMessage" class="form-status is-hidden mt-18" role="status" aria-live="polite">
              Thank you. Your site walkthrough has been forwarded to our engineering desk. We will review your footage and issue meeting invites via your preferred video platform shortly.
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>