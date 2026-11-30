<?php
/**
 * Template Name: Careers
 * Template Post Type: page
 *
 * Careers & Practice Opportunities: VPDL
 *
 * @package VPDL_Theme
 */

get_header();
?>

  <!-- Schema.org JSON-LD Structured Data: Breadcrumbs + JobPosting Graph -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "BreadcrumbList",
        "@id": "<?php echo esc_url(home_url('/careers#breadcrumb')); ?>",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "<?php echo esc_url(home_url('/')); ?>" },
          { "@type": "ListItem", "position": 2, "name": "Careers & Practice Opportunities", "item": "<?php echo esc_url(home_url('/careers')); ?>" }
        ]
      },
      {
        "@type": "JobPosting",
        "title": "Senior / Chartered Structural Design Engineer",
        "description": "Lead structural Eurocode calculations, steel connection schedules, and foundation engineering for residential extensions and multi-storey builds across the South West and Wales.",
        "identifier": { "@type": "PropertyValue", "name": "VPDL", "value": "SDM-2026-01" },
        "datePosted": "2026-01-15",
        "employmentType": "FULL_TIME",
        "hiringOrganization": {
          "@type": "Organization",
          "name": "Volume Planning & Developments Ltd",
          "sameAs": "<?php echo esc_url(home_url('/')); ?>"
        },
        "jobLocation": {
          "@type": "Place",
          "address": {
            "@type": "PostalAddress",
            "addressLocality": "Newport / Bristol Hub",
            "addressRegion": "South Wales & South West",
            "addressCountry": "GB"
          }
        }
      }
    ]
  }
  </script>

  <!-- =========================================================
       CAREERS & OPPORTUNITIES - VOLUME PLANNING & DEVELOPMENTS LTD
       ========================================================= -->
  <main class="careers-page-wrapper">

    <!-- Top Light Backdrop: Brand Gradient Tint + Architectural Grid -->
    <div class="careers-top-backdrop">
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
            <span class="current" aria-current="page">Careers &amp; Opportunities</span>
          </nav>
        </div>
      </div>

      <!-- Centered Careers Hero Section -->
      <section class="careers-hero centered-hero">
        <div class="container hero-container" data-reveal>
          <h1>BUILD YOUR CAREER WITH <span class="highlight-brand">VPDL.</span></h1>
          <p class="careers-hero-lead">
            Volume Planning and Developments Limited (VPDL) brings together chartered engineers, planning consultants, architectural designers, technicians, and project managers under one accountable roof. Operating across Wales, South West England (Newport/Bristol), Northern England, and international development hubs, we are expanding our multidisciplinary team to meet growing UK property and construction demands.
          </p>
        </div>
      </section>
    </div>

    <!-- Why Work at VPDL Culture Matrix -->
    <section class="container careers-culture-section">
      <div class="careers-culture-banner" data-reveal>
        <div class="culture-card">
          <div class="culture-icon badge-red">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
          </div>
          <div>
            <h3>360° Multidisciplinary Practice</h3>
            <p>Collaborate across architectural concept design, structural Eurocode calculations, party wall surveying, and on-site building works without discipline silos.</p>
          </div>
        </div>

        <div class="culture-card">
          <div class="culture-icon badge-purple">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
          </div>
          <div>
            <h3>Regional Hubs &amp; Global Scope</h3>
            <p>Gain direct exposure to high-yield residential conversions, Class MA repurposing schemes, and cross-border commercial and industrial development schemes.</p>
          </div>
        </div>

        <div class="culture-card">
          <div class="culture-icon badge-blue">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
          </div>
          <div>
            <h3>BIM &amp; Enterprise Cloud Platforms</h3>
            <p>Design using advanced Building Information Modeling (BIM), laser point-cloud surveys, and secure cloud management systems guided by in-house IT leadership.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Open Positions Grid -->
    <section class="container careers-positions-section">
      <div class="section-title-wrap mb-30" data-reveal>
        <h2 class="careers-section-heading">EXPLORE OPEN POSITIONS</h2>
        <p class="careers-section-subtext">We are welcoming applications across structural design, statutory town planning, 3D architectural delivery, and site project management.</p>
      </div>

      <div class="positions-list" data-reveal>
        
        <!-- Role 01: Structural Engineer -->
        <article class="position-card" id="role-structural">
          <div class="pos-header">
            <div>
              <div class="pos-top-badge-row">
                <span class="discipline-tag tag-blue">Structural Engineering (SDM)</span>
                <span class="status-live-tag">Active Recruitment</span>
              </div>
              <h3>Senior / Chartered Structural Design Engineer</h3>
              <div class="pos-meta">
                <span>📍 Newport / Bristol Hub &middot; Hybrid</span>
                <span>⏱ Full-Time (Permanent)</span>
                <span>💼 5+ Years UK Practice</span>
                <span>💷 £45,000 – £58,000 + Benefits</span>
              </div>
            </div>
            <a href="<?php echo esc_url(home_url('/career-single')); ?>" class="btn-brand-submit btn-apply-compact">
              <span>Enquire to Apply</span>
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </a>
          </div>
          <p class="pos-desc">
            Lead structural engineering calculations and detail drafting for residential house extensions, steel frame knockouts (RSJ/box frames), reinforced concrete foundations, and multi-storey commercial conversions up to RIBA Stage 4. You will work alongside our founder and lead structural consultant (25+ years experience) to interface directly with local authority Building Control and private approved inspectors.
          </p>
          <div class="pos-tags">
            <span>Steel (BS EN 1993)</span>
            <span>Concrete &amp; Raft Foundations</span>
            <span>Building Control Sign-Off</span>
            <span>MasterSeries / Tedds</span>
            <span>RIBA Stages 1–4</span>
          </div>
        </article>

        <!-- Role 02: Planning Consultant & PDM Coordinator -->
        <article class="position-card" id="role-planning">
          <div class="pos-header">
            <div>
              <div class="pos-top-badge-row">
                <span class="discipline-tag tag-red">Planning Design Management (PDM)</span>
                <span class="status-live-tag">Active Recruitment</span>
              </div>
              <h3>Chartered Town Planning Consultant &amp; PDM Lead</h3>
              <div class="pos-meta">
                <span>📍 London / Newport Studio &middot; Hybrid</span>
                <span>⏱ Full-Time</span>
                <span>💼 3+ Years Planning Consultancy</span>
                <span>💷 £38,000 – £48,000 + Bonus</span>
              </div>
            </div>
            <a href="<?php echo esc_url(home_url('/career-single')); ?>" class="btn-brand-submit btn-apply-compact">
              <span>Enquire to Apply</span>
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </a>
          </div>
          <p class="pos-desc">
            Lead statutory planning appraisals, Design &amp; Access Statements (DAS), Class MA prior approval submissions, and lawful development certificates. You will negotiate directly with local planning officers across Newport, Bristol, Cardiff, London, and Northern England to de-risk investment assets and unlock development potential.
          </p>
          <div class="pos-tags">
            <span>Town Planning Appeals</span>
            <span>Permitted Development (GPDO 2015)</span>
            <span>Class MA Conversions</span>
            <span>Section 106 Negotiations</span>
            <span>LPA Officer Liaison</span>
          </div>
        </article>

        <!-- Role 03: Architectural Designer & 3D Visualiser -->
        <article class="position-card" id="role-architecture">
          <div class="pos-header">
            <div>
              <div class="pos-top-badge-row">
                <span class="discipline-tag tag-purple">Architectural Design (ARC)</span>
                <span class="status-live-tag">Active Recruitment</span>
              </div>
              <h3>Architectural Designer &amp; 3D Visualisation Specialist</h3>
              <div class="pos-meta">
                <span>📍 London / South Wales Studio</span>
                <span>⏱ Full-Time</span>
                <span>💼 2+ Years Technical Architecture</span>
                <span>💷 £32,000 – £42,000</span>
              </div>
            </div>
            <a href="<?php echo esc_url(home_url('/career-single')); ?>" class="btn-brand-submit btn-apply-compact">
              <span>Enquire to Apply</span>
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </a>
          </div>
          <p class="pos-desc">
            Develop 1:50 general arrangement plans, contextual elevations, high-resolution photorealistic 3D renders, and technical Building Regulations drawing packs. You will collaborate directly with our structural engineering team to ensure aesthetic designs align with structural load paths and building fabric constraints.
          </p>
          <div class="pos-tags">
            <span>3D Concept Modeling</span>
            <span>Revit / AutoCAD / SketchUp</span>
            <span>1:20 Technical Junctions</span>
            <span>Approved Document L &amp; B</span>
            <span>Residential &amp; Commercial</span>
          </div>
        </article>

        <!-- Role 04: Project Management & Surveyor (PMC/BSM) -->
        <article class="position-card" id="role-management">
          <div class="pos-header">
            <div>
              <div class="pos-top-badge-row">
                <span class="discipline-tag tag-blue">Project Management &amp; Surveying (PMC/BSM)</span>
                <span class="status-live-tag">Active Recruitment</span>
              </div>
              <h3>Project Management &amp; Party Wall Surveying Officer</h3>
              <div class="pos-meta">
                <span>📍 Regional UK / South West &middot; Site &amp; Office</span>
                <span>⏱ Full-Time</span>
                <span>💼 4+ Years Site &amp; Surveying Exp</span>
                <span>💷 £42,000 – £52,000 + Travel</span>
              </div>
            </div>
            <a href="<?php echo esc_url(home_url('/career-single')); ?>" class="btn-brand-submit btn-apply-compact">
              <span>Enquire to Apply</span>
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </a>
          </div>
          <p class="pos-desc">
            Administer JCT minor works and intermediate building contracts, oversee on-site quality verification milestones, manage contractor vetting, and draft statutory Party Wall Act 1996 notices and Schedules of Condition across commercial and residential sites.
          </p>
          <div class="pos-tags">
            <span>JCT Contract Administration</span>
            <span>Party Wall Act 1996 Awards</span>
            <span>Photographic Schedules</span>
            <span>Site Milestone Sign-Off</span>
            <span>Contractor Vetting</span>
          </div>
        </article>

      </div>
    </section>

  </main>

<?php get_footer(); ?>