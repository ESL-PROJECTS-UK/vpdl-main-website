<?php
/**
 * Template Name: About
 * Template Post Type: page
 *
 * Corporate Profile & Practice Governance
 * Description: Executive practice overview, leadership, chronology, and operational model for VPDL.
 *
 * @package VPDL_Theme
 */

get_header();
?>

  <!-- =========================================================
       CORPORATE PROFILE / ABOUT US - VOLUME PLANNING & DEVELOPMENTS LTD
       ========================================================= -->
  <main class="about-page-wrapper">

    <!-- Top Light Backdrop: Brand Gradient Tint + Architectural Grid -->
    <div class="about-top-backdrop">
      <!-- Centered Glassmorphic Breadcrumb Trail -->
      <div class="breadcrumb-section">
        <div class="container breadcrumb-container">
          <nav class="breadcrumb-glass" aria-label="<?php esc_attr_e('Breadcrumb', 'vpdl-theme'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
              </svg>
              Home
            </a>
            <span class="separator" aria-hidden="true">/</span>
            <span class="current" aria-current="page">About Practice</span>
          </nav>
        </div>
      </div>

      <!-- Centered Executive Hero Section -->
      <section class="about-hero centered-hero">
        <div class="container hero-container" data-reveal>
          <h1>MORE THAN JUST ARCHITECTS.<br><span class="highlight-brand">INTEGRATED DESIGN &amp; DEVELOPMENT.</span></h1>
          <p class="about-hero-lead">
            Volume Planning &amp; Developments Ltd (VPDL) provides comprehensive project management, civil and structural engineering, planning design, and high-yield property investment consultancy across Wales, South West England (Newport/Bristol), Northern England, and international hubs.
          </p>
        </div>
      </section>
    </div>

    <!-- Institutional Philosophy Matrix -->
    <section class="container about-philosophy-section">
      <div class="philosophy-grid" data-reveal>
        
        <!-- Pillar 01 -->
        <div class="phil-card">
          <div class="phil-header">
            <span class="phil-code">01 / PROJECT &amp; PROPERTY MANAGEMENT</span>
            <div class="phil-icon-badge badge-red">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
            </div>
          </div>
          <h3>Full-Lifecycle Governance</h3>
          <p>Our integrated Property Management Team (IPM) and Project Management Consultancy (PMC) deliver comprehensive management solutions for commercial and residential developments from conception to completion.</p>
        </div>

        <!-- Pillar 02 -->
        <div class="phil-card">
          <div class="phil-header">
            <span class="phil-code">02 / DEVELOPMENT CONSULTING</span>
            <div class="phil-icon-badge badge-purple">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="22" y1="12" x2="18" y2="12"></line><line x1="6" y1="12" x2="2" y2="12"></line><line x1="12" y1="6" x2="12" y2="2"></line><line x1="12" y1="22" x2="12" y2="18"></line></svg>
            </div>
          </div>
          <h3>Asset Value Maximization</h3>
          <p>We provide implementable solutions to planning, architectural, and development challenges, helping clients and investors maximize asset values across sites, buildings, and conversion schemes.</p>
        </div>

        <!-- Pillar 03 -->
        <div class="phil-card">
          <div class="phil-header">
            <span class="phil-code">03 / STRUCTURAL &amp; BUILDING CONSULTANCY</span>
            <div class="phil-icon-badge badge-blue">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            </div>
          </div>
          <h3>Engineering Rigour &amp; Surveying</h3>
          <p>Backed by over 25 years of structural design experience across concrete, steel, and timber, we offer complete building surveying, calculations, and inspection packages up to RIBA Stage 4.</p>
        </div>

      </div>
    </section>

    <!-- Operational Model / Cluster -->
    <section class="about-zone about-methodology-zone">
      <div class="container">
        <div class="about-grid" data-reveal>
          
          <div class="about-visual-cluster">
            <div class="about-img-large">
              <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="VPDL Architectural &amp; Engineering Studio" width="1200" height="800" loading="lazy">
            </div>
            <div class="about-img-small">
              <img src="https://images.unsplash.com/photo-1541888946425-d0fbb186c5f8?auto=format&fit=crop&w=600&q=80" alt="Structural Engineering and Site Verification" width="600" height="400" loading="lazy">
            </div>
          </div>

          <div class="about-copy">
            <div class="mono-tag mb-12">Methodology &amp; Values</div>
            <h2>IN-HOUSE SPECIALISTS.<br><span class="text-brand-purple">END-TO-END EXECUTION.</span></h2>
            <p class="about-methodology-lead">
              Our practice brings together designers, technicians, surveyors, and planning consultants under one roof. We eliminate delivery fragmentation by providing 360-degree coordination between structural engineers, contractors, insurers, and letting agents.
            </p>

            <div class="value-cards">
              <!-- Value Point 1 -->
              <div class="value-card">
                <div class="value-icon-box badge-red">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                </div>
                <div>
                  <strong>Regional Presence &amp; Overseas Hubs</strong>
                  <p>Established operations across Newport, Bristol, Wales, and Northern England, combined with our Dhaka liaison office for international development projects.</p>
                </div>
              </div>

              <!-- Value Point 2 -->
              <div class="value-card">
                <div class="value-icon-box badge-purple">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                <div>
                  <strong>Free Initial Consultations</strong>
                  <p>While competitors often charge upfront consultation fees, we provide property owners with initial planning and feasibility advice free of charge.</p>
                </div>
              </div>

              <!-- Value Point 3 -->
              <div class="value-card">
                <div class="value-icon-box badge-blue">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                </div>
                <div>
                  <strong>BIM &amp; Technology Integration</strong>
                  <p>Integrating Building Information Modeling (BIM) and drone surveys to optimize project timelines, streamline costs, and support Net Zero sustainability goals.</p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Executive Leadership Section -->
    <section class="leadership-section">
      <div class="container">
        <div class="leadership-header">
          <div>
            <div class="mono-tag mb-12">Executive Directorate</div>
            <h2 class="leadership-title">
              EXPERT CONSULTANTS<br><span class="text-brand-purple">DRIVING EVERY PROJECT.</span>
            </h2>
          </div>
          <p class="leadership-subtitle">
            Our directors and lead consultants bring over 50 years of collective experience across civil and structural engineering, international development, and secure enterprise infrastructure.
          </p>
        </div>
        
        <div class="leadership-grid" data-reveal>
          
          <!-- Leader 01 -->
          <article class="leader-card">
            <div class="leader-photo">
              <img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1000&q=86" alt="Engr. Mir Salauddin - Founder &amp; Principal Consultant" width="1000" height="1000" loading="lazy">
              <div class="leader-overlay">
                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="leader-social-btn" aria-label="<?php esc_attr_e('Connect with Mir Salauddin on LinkedIn', 'vpdl-theme'); ?>">
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.64 1.64 0 1 0 0-3.28 1.64 1.64 0 0 0 0 3.28m1.39 9.74v-8.37H5.07v8.37h2.78z"></path></svg>
                </a>
              </div>
            </div>
            <div class="leader-info">
              <div class="leader-head-meta">
                <small>Founder &amp; Principal Consultant</small>
                <span class="leader-creds">25+ Yrs Experience</span>
              </div>
              <h3>Engr. Mir Salauddin</h3>
              <p>Founder and active personnel across construction and infrastructure projects, managing major commercial and residential schemes from conception to completion.</p>
            </div>
          </article>

          <!-- Leader 02 -->
          <article class="leader-card">
            <div class="leader-photo">
              <img src="https://images.unsplash.com/photo-1744301062835-b5b8fd23251b?auto=format&fit=crop&w=1000&q=86" alt="Kaniz Fatema - Director" width="1000" height="1000" loading="lazy">
              <div class="leader-overlay">
                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="leader-social-btn" aria-label="<?php esc_attr_e('Connect with Kaniz Fatema on LinkedIn', 'vpdl-theme'); ?>">
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.64 1.64 0 1 0 0-3.28 1.64 1.64 0 0 0 0 3.28m1.39 9.74v-8.37H5.07v8.37h2.78z"></path></svg>
                </a>
              </div>
            </div>
            <div class="leader-info">
              <div class="leader-head-meta">
                <small>Director</small>
                <span class="leader-creds">10+ Yrs HR Leadership</span>
              </div>
              <h3>Kaniz Fatema</h3>
              <p>Directs organizational governance, diversity &amp; inclusion initiatives, policy compliance, employee relations, and strategic performance management.</p>
            </div>
          </article>

          <!-- Leader 03 -->
          <article class="leader-card">
            <div class="leader-photo">
              <img src="https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&fit=crop&w=1000&q=86" alt="Nigran Islam Mizan - Director &amp; IT Manager" width="1000" height="1000" loading="lazy">
              <div class="leader-overlay">
                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="leader-social-btn" aria-label="<?php esc_attr_e('Connect with Nigran Islam Mizan on LinkedIn', 'vpdl-theme'); ?>">
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.64 1.64 0 1 0 0-3.28 1.64 1.64 0 0 0 0 3.28m1.39 9.74v-8.37H5.07v8.37h2.78z"></path></svg>
                </a>
              </div>
            </div>
            <div class="leader-info">
              <div class="leader-head-meta">
                <small>Director &amp; IT Manager</small>
                <span class="leader-creds">15+ Yrs Tech Systems</span>
              </div>
              <h3>Nigran Islam Mizan</h3>
              <p>Certified System &amp; Network Administrator directing business-relevant software integration, technical operations, and enterprise data security.</p>
            </div>
          </article>

        </div>
      </div>
    </section>

    <!-- Track Record / Milestone Progression -->
    <section class="timeline-section">
      <div class="container">
        <div class="mono-tag mb-12">Chronology</div>
        <h2 class="timeline-title">
          INSTITUTIONAL GROWTH &amp;<br><span class="text-brand-purple">BENCHMARKS.</span>
        </h2>

        <div class="timeline-grid" data-reveal>
          <!-- Milestone 1 -->
          <div class="timeline-item">
            <div class="timeline-item-top">
              <span class="timeline-year">2013</span>
              <span class="timeline-tag tag-red">Market Launch</span>
            </div>
            <h4>Practice Foundation</h4>
            <p>VPDL commenced providing development services to UK property owners and commercial clients, covering structural design and building works.</p>
          </div>

          <!-- Milestone 2 -->
          <div class="timeline-item">
            <div class="timeline-item-top">
              <span class="timeline-year">2018</span>
              <span class="timeline-tag tag-purple">Regional Hubs</span>
            </div>
            <h4>Regional Expansion</h4>
            <p>Solidified operations across Newport, Bristol, and Northern England, expanding high-yield buy-to-let sourcing and structural surveying.</p>
          </div>

          <!-- Milestone 3 -->
          <div class="timeline-item">
            <div class="timeline-item-top">
              <span class="timeline-year">2022</span>
              <span class="timeline-tag tag-blue">Cross-Border</span>
            </div>
            <h4>International Portfolio</h4>
            <p>Delivered major overseas designs including multi-use industrial warehouses in Johor, Malaysia, and vertical developments in Dhaka, Bangladesh.</p>
          </div>

          <!-- Milestone 4 -->
          <div class="timeline-item">
            <div class="timeline-item-top">
              <span class="timeline-year">2026</span>
              <span class="timeline-tag tag-red">Today</span>
            </div>
            <h4>Integrated Ecosystem</h4>
            <p>A full-spectrum practice offering 360-degree coordination, referral partnerships, and end-to-end design-build governance.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Governance & Practice Capabilities Bar -->
    <section class="container about-governance-section">
      <div class="governance-bar" data-reveal>
        <div class="gov-item">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-red)" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          <div>
            <strong>Full Design-to-Build Oversight</strong>
            <span>Seamless coordination between structural engineers, planning officers, contractors, and insurers.</span>
          </div>
        </div>
        <div class="gov-item">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-purple)" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          <div>
            <strong>Established Track Record</strong>
            <span>Serving commercial, residential, and institutional property developers continuously since 2013.</span>
          </div>
        </div>
        <div class="gov-item">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-blue)" stroke-width="2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          <div>
            <strong>Enterprise Cloud Infrastructure</strong>
            <span>Secure cloud management systems ensuring complete client document integrity and project transparency.</span>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>