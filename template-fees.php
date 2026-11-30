<?php
/**
 * Template Name: Fees
 * Template Post Type: page
 *
 * Professional Fee Tariffs & Free Consultations: VPDL
 *
 * @package VPDL_Theme
 */

get_header();
?>

  <!-- Schema.org JSON-LD Structured Data: Service + BreadcrumbList -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Service",
        "@id": "<?php echo esc_url(home_url('/fees#service')); ?>",
        "name": "VPDL Professional Fee Tariffs & Free Consultations",
        "serviceType": "Architectural & Engineering Fee Structuring",
        "provider": {
          "@type": "ProfessionalService",
          "name": "Volume Planning & Developments Ltd",
          "telephone": "+443333445807",
          "email": "vpdl.uk@gmail.com",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "ESL Office 256B, 182-184 High Street North",
            "addressLocality": "London",
            "postalCode": "E6 2JA",
            "addressCountry": "GB"
          }
        },
        "description": "Transparent UK fee benchmarks and complimentary initial consultations for planning, structural engineering, and project management."
      },
      {
        "@type": "BreadcrumbList",
        "@id": "<?php echo esc_url(home_url('/fees#breadcrumb')); ?>",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "<?php echo esc_url(home_url('/')); ?>" },
          { "@type": "ListItem", "position": 2, "name": "Tariffs & Free Consultations", "item": "<?php echo esc_url(home_url('/fees')); ?>" }
        ]
      }
    ]
  }
  </script>

  <!-- =========================================================
       FEES & TARIFF STRUCTURE - VOLUME PLANNING & DEVELOPMENTS LTD
       ========================================================= -->
  <main class="fees-page-wrapper">

    <!-- Top Light Backdrop: Brand Tint + Architectural Grid -->
    <div class="fees-top-backdrop">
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
            <span class="current" aria-current="page">Tariffs &amp; Fees</span>
          </nav>
        </div>
      </div>

      <!-- Centered Hero Header -->
      <section class="fees-hero centered-hero">
        <div class="container hero-container" data-reveal>
          <h1>TRANSPARENT PRICING.<br><span class="highlight-brand">ZERO HIDDEN CONSULTATION FEES.</span></h1>
          <p class="fees-hero-lead">
            While typical market consultancies charge up to £150 for an initial meeting, VPDL provides early planning and feasibility consultations free of charge. Explore our structured fee schedules across planning, structural engineering, building surveying, and property management.
          </p>
        </div>
      </section>
    </div>

    <!-- Consultation Comparison Banner -->
    <section class="container fees-comparison-section">
      <div class="consultation-highlight-box" data-reveal>
        <div class="highlight-left">
          <div class="pill-badge">The VPDL Advantage</div>
          <h2>Free Early Project &amp; Planning Consultations</h2>
          <p>Our competitors frequently charge upfront advisory rates of £100–£150 before reviewing your drawings or site. At VPDL, we believe every homeowner and developer deserves clear advice and feasibility guidance from day one without financial friction.</p>
        </div>
        <div class="highlight-right">
          <div class="price-comparison">
            <div class="price-competitor">
              <span>Competitor Consultations</span>
              <strong>Up to £150</strong>
            </div>
            <div class="price-vpdl">
              <span>VPDL Advisory</span>
              <strong>£0 · Free</strong>
            </div>
          </div>
          <a class="btn-brand-submit w-100 justify-center" href="<?php echo esc_url(home_url('/consultation')); ?>">
            <span>Book Free Session</span>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
          </a>
        </div>
      </div>
    </section>

    <!-- Core Fee Schedules Matrix -->
    <section class="container fees-matrix-section">
      <div class="section-title-wrap" data-reveal>
        <div class="mono-tag mb-12">Service Fee Schedules</div>
        <h2 class="fees-section-heading">INDICATIVE TARIFFS BY DISCIPLINE</h2>
        <p class="fees-section-subtext">Fixed and stage-gated transparent pricing tailored to domestic extensions, multi-unit schemes, and commercial developments.</p>
      </div>

      <div class="fee-cards-grid" data-reveal>
        
        <!-- Tariff Card 01: Planning Design Management (PDM) -->
        <div class="fee-card">
          <div class="fee-card-top">
            <span class="discipline-tag tag-red">PDM Discipline</span>
            <h3>Planning &amp; Design Management</h3>
            <p>From initial concept through to formal local authority planning application submissions.</p>
          </div>
          <div class="fee-price-block">
            <span class="from-text">From</span>
            <span class="price-amount">£750</span>
            <span class="vat-text">+ VAT (Stage Gated)</span>
          </div>
          <ul class="fee-features">
            <li>Existing &amp; proposed floor plans and elevations</li>
            <li>Permitted Development / Full Planning submissions</li>
            <li>Liaison with local council planning officers</li>
            <li>Free preliminary feasibility review</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/services#planning')); ?>" class="fee-action-link">Explore PDM Scope →</a>
        </div>

        <!-- Tariff Card 02: Structural Design Management (SDM) -->
        <div class="fee-card highlighted-fee-card">
          <div class="highlight-corner-badge">Most Popular</div>
          <div class="fee-card-top">
            <span class="discipline-tag tag-blue">SDM Discipline</span>
            <h3>Structural Calculations (SDM)</h3>
            <p>Comprehensive steel, timber, and foundation calculations approved for UK Building Control.</p>
          </div>
          <div class="fee-price-block">
            <span class="from-text">From</span>
            <span class="price-amount">£650</span>
            <span class="vat-text">+ VAT (Calculations &amp; Details)</span>
          </div>
          <ul class="fee-features">
            <li>Steel beam &amp; column calculations (RSJ/box frames)</li>
            <li>Foundation, slab &amp; underpinning engineering</li>
            <li>Direct submission to Building Control (Council or AI)</li>
            <li>Signed off by chartered structural consultants (25+ yrs exp)</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/services#structural')); ?>" class="fee-action-link">Explore SDM Scope →</a>
        </div>

        <!-- Tariff Card 03: Architectural & 3D Visual Modeling -->
        <div class="fee-card">
          <div class="fee-card-top">
            <span class="discipline-tag tag-purple">RIBA Stages 1–4</span>
            <h3>Architectural &amp; 3D Modeling</h3>
            <p>High-definition spatial layout plans, building extensions, and photorealistic 3D visualisations.</p>
          </div>
          <div class="fee-price-block">
            <span class="from-text">From</span>
            <span class="price-amount">£950</span>
            <span class="vat-text">+ VAT (Drawing Package)</span>
          </div>
          <ul class="fee-features">
            <li>High-end 3D visual concept modeling</li>
            <li>Detailed building regulations technical drawing pack</li>
            <li>Fit-out design, layout optimisation &amp; utility planning</li>
            <li>End-to-end guidance up to RIBA Stage 4</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/services#architecture')); ?>" class="fee-action-link">Explore Architecture Scope →</a>
        </div>

        <!-- Tariff Card 04: Building Survey Management (BSM) & Party Wall -->
        <div class="fee-card">
          <div class="fee-card-top">
            <span class="discipline-tag tag-blue">BSM Discipline</span>
            <h3>Building Surveys &amp; Party Wall</h3>
            <p>Statutory boundary surveys, condition schedules, and Party Wall etc. Act 1996 dispute resolutions.</p>
          </div>
          <div class="fee-price-block">
            <span class="from-text">From</span>
            <span class="price-amount">£450</span>
            <span class="vat-text">+ VAT (Notice / Inspection)</span>
          </div>
          <ul class="fee-features">
            <li>Party Wall Notice preparation &amp; service</li>
            <li>Schedule of Condition inspections with photo evidence</li>
            <li>Agreed Surveyor Party Wall Awards</li>
            <li>Comprehensive ground-level local market insight</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/services#surveys')); ?>" class="fee-action-link">Explore BSM Scope →</a>
        </div>

        <!-- Tariff Card 05: Project & Property Management (PMC / IPM) -->
        <div class="fee-card">
          <div class="fee-card-top">
            <span class="discipline-tag tag-purple">PMC / IPM</span>
            <h3>Project &amp; Property Management</h3>
            <p>Contract administration, contractor vetting, site oversight, and ongoing lettings management.</p>
          </div>
          <div class="fee-price-block">
            <span class="from-text">From</span>
            <span class="price-amount">6–12%</span>
            <span class="vat-text">of Build Cost / Lettings Yield</span>
          </div>
          <ul class="fee-features">
            <li>Contractor procurement &amp; JCT tender administration</li>
            <li>Site inspection, quality control &amp; staged payment sign-offs</li>
            <li>Tenant placement &amp; recurring property management</li>
            <li>Enterprise cloud portal tracking &amp; document security</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/services#management')); ?>" class="fee-action-link">Explore PMC Scope →</a>
        </div>

        <!-- Tariff Card 06: Buy-to-Let Yield Sourcing & Development Consulting -->
        <div class="fee-card">
          <div class="fee-card-top">
            <span class="discipline-tag tag-red">Investment Advisory</span>
            <h3>Buy-to-Let &amp; Development Advisory</h3>
            <p>End-to-end investment sourcing, conversion appraisal, and asset value maximisation across high-yield UK regions.</p>
          </div>
          <div class="fee-price-block">
            <span class="from-text">Sourcing Fee</span>
            <span class="price-amount">1.5–2%</span>
            <span class="vat-text">or Tailored Retainer</span>
          </div>
          <ul class="fee-features">
            <li>Targeted sourcing across Newport, Bristol, and Northern England</li>
            <li>Gross &amp; net yield financial modeling and stress-testing</li>
            <li>Turnkey refurbishment &amp; structural value uplift oversight</li>
            <li>Access to strategic 50% project share partnerships</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/projects')); ?>" class="fee-action-link">Explore Investment Advisory →</a>
        </div>

      </div>
    </section>

    <!-- Partner Referral Revenue Banner -->
    <section class="container fees-partner-section">
      <div class="partner-revenue-box" data-reveal>
        <div class="partner-box-content">
          <div class="mono-tag mono-tag-amber">Strategic Partner Programme</div>
          <h2>EARN UP TO 50% COMMISSION OR PROJECT SHARES</h2>
          <p>Are you an estate agent, mortgage broker, contractor, or commercial intermediary? Refer your clients to VPDL's planning, engineering, and development services to generate recurring monthly returns or share equity on major schemes.</p>
          <div class="partner-metrics">
            <div>
              <strong>Up to 50%</strong>
              <span>Commission Paid on New Business</span>
            </div>
            <div>
              <strong>Up to £5,000</strong>
              <span>Recurring Returns Available</span>
            </div>
            <div>
              <strong>Cloud Portal</strong>
              <span>Transparent Tracking &amp; Statements</span>
            </div>
          </div>
        </div>
        <div class="partner-box-action">
          <a class="btn-brand-submit" href="<?php echo esc_url(home_url('/consultation')); ?>">
            <span>Join Partner Programme</span>
            <i aria-hidden="true">↗</i>
          </a>
        </div>
      </div>
    </section>

    <!-- Tariff FAQ Section -->
    <section class="container fees-faq-section">
      <div class="section-title-wrap" data-reveal>
        <div class="mono-tag mb-12">Frequently Asked Questions</div>
        <h2 class="fees-faq-heading">TARIFF &amp; BILLING CLARITY</h2>
      </div>

      <div class="faq-accordion-list" data-reveal>
        <details class="faq-item">
          <summary>Are your initial project consultations genuinely free of charge?</summary>
          <div class="faq-content">
            <p>Yes. While many UK architectural practices and surveying consultancies charge £100 to £150 for an initial consultation, VPDL provides preliminary project and planning feasibility consultations completely free of charge to give your scheme the best possible foundation.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary>How are structural engineering calculations charged?</summary>
          <div class="faq-content">
            <p>Structural calculations (SDM) are priced on a transparent fixed-fee basis depending on the complexity of your scheme (e.g. single RSJ knockout vs. multi-storey vertical extension or multi-unit frame). Once we review your architectural drawings, we issue a clear fixed quote with no hidden extras.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary>Do your fees include council planning application and building control submission charges?</summary>
          <div class="faq-content">
            <p>Our fees cover all professional drawings, calculations, documentation, and agent representation. Statutory council planning fees and approved inspector/building control application charges are statutory disbursements paid directly to the respective authorities.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary>How does the 50% commission or project share structure work?</summary>
          <div class="faq-content">
            <p>We provide strategic partners and introducers up to 50% commission on incremental fee revenue or equivalent equity shares on qualified development projects. Commission statements are logged and tracked via our secure cloud data management platform.</p>
          </div>
        </details>
      </div>
    </section>
  </main>

<?php get_footer(); ?>