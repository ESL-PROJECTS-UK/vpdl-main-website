<?php
/**
 * Template Name: Quote Calculator
 * Template Post Type: page
 *
 * 60-Second Instant Fee & Quotation Calculator: VPDL
 *
 * @package VPDL_Theme
 */

// 1. Read optional preset query parameters from header/service links
$preset_service = isset($_GET['service']) ? sanitize_key(wp_unslash($_GET['service'])) : '';

get_header();
?>

  <!-- =========================================================
       FEE CALCULATOR BODY CONTENT (PREMIUM VPDL BRAND SYSTEM)
       ========================================================= -->
  <main class="calculator-page-wrapper" data-preset-service="<?php echo esc_attr($preset_service); ?>">

    <!-- Top Architectural Datum & Backdrop -->
    <div class="calculator-top-backdrop">
      <div class="blueprint-grid-overlay" aria-hidden="true"></div>

      <!-- Centered Glassmorphic Breadcrumb Trail -->
      <div class="breadcrumb-section">
        <div class="container breadcrumb-container">
          <nav class="breadcrumb-glass" aria-label="<?php esc_attr_e('Breadcrumb', 'vpdl-theme'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
              </svg>
              Practice
            </a>
            <span class="separator" aria-hidden="true">/</span>
            <span class="current" aria-current="page">Fee Estimator</span>
          </nav>
        </div>
      </div>

      <!-- Centered Hero Header -->
      <section class="calculator-hero centered-hero">
        <div class="container hero-container" data-reveal>
          <div class="hero-kicker-pill">
            <span class="kicker-dot"></span>
            <span>Instant Tariff Assessment · 60-Second Turnaround</span>
          </div>
          <h1>INSTANT <span class="highlight-brand">FEE ESTIMATOR.</span></h1>
          <p class="hero-lead">Configure your development parameters across town planning, architectural BIM design, Eurocode structural calculations, and party wall surveying for a transparent, itemized estimate with statutory 20% UK VAT breakdown.</p>
          
          <!-- Fast Benchmark Chips -->
          <div class="hero-stats-band">
            <div class="h-stat-item">
              <strong>60 Seconds</strong>
              <small>Instant Live Estimate</small>
            </div>
            <div class="h-stat-separator"></div>
            <div class="h-stat-item">
              <strong>100% Fixed</strong>
              <small>Transparent Tariff Schedule</small>
            </div>
            <div class="h-stat-separator"></div>
            <div class="h-stat-item">
              <strong>Zero Obligation</strong>
              <small>Free Preliminary Assessment</small>
            </div>
            <div class="h-stat-separator"></div>
            <div class="h-stat-item">
              <strong>Save up to 25%</strong>
              <small>Integrated Multi-Stage Bundles</small>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- Calculator Main Layout Section -->
    <section class="container calculator-main-section">
      <div class="calc-grid-layout" data-reveal>

        <!-- Left Column: Interactive Configuration Matrix -->
        <div class="calc-controls-card">
          
          <!-- STEP 1: TYPOLOGY -->
          <div class="step-header">
            <span class="step-badge">Step 01</span>
            <div>
              <h2 class="card-heading">Select Project Typology &amp; Scale</h2>
              <p class="section-subtext">Choose your primary development scope and adjust estimated internal floor area:</p>
            </div>
          </div>
          
          <div class="calc-section-group">
            <label class="section-label">Primary Development Typology</label>
            <div class="typology-card-grid">
              
              <label class="typology-tile">
                <input type="radio" name="calc_typology" value="extension" checked>
                <div class="tile-content">
                  <div class="tile-icon-wrap">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                  </div>
                  <strong>Rear / Side Extension</strong>
                  <small>Single / Double Storey Enlargement</small>
                </div>
              </label>

              <label class="typology-tile">
                <input type="radio" name="calc_typology" value="loft">
                <div class="tile-content">
                  <div class="tile-icon-wrap">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path></svg>
                  </div>
                  <strong>Loft / Mansard Conversion</strong>
                  <small>Dormer, Velux or Hip-to-Gable</small>
                </div>
              </label>

              <label class="typology-tile">
                <input type="radio" name="calc_typology" value="newbuild">
                <div class="tile-content">
                  <div class="tile-icon-wrap">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16"></path><path d="M1 21h22"></path><path d="M9 7h1"></path><path d="M9 11h1"></path><path d="M9 15h1"></path><path d="M14 7h1"></path><path d="M14 11h1"></path><path d="M14 15h1"></path></svg>
                  </div>
                  <strong>New Build Housing</strong>
                  <small>Bespoke Dwellings &amp; Infill Schemes</small>
                </div>
              </label>

              <label class="typology-tile">
                <input type="radio" name="calc_typology" value="conversion">
                <div class="tile-content">
                  <div class="tile-icon-wrap">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                  </div>
                  <strong>Flat / HMO Conversion</strong>
                  <small>Commercial Class MA / Multi-Unit</small>
                </div>
              </label>

            </div>
          </div>

          <!-- SLIDER: GROSS INTERNAL AREA -->
          <div class="calc-section-group slider-group-box">
            <div class="range-header">
              <div>
                <label class="section-label mb-2" for="floorAreaRange">Estimated Gross Internal Area (GIA)</label>
                <span class="subtext-slider">Drag slider to adjust proposed development footprint</span>
              </div>
              <div class="range-display-badge">
                <span class="range-val" id="areaDisplay">45</span>
                <span class="range-unit">sq m</span>
              </div>
            </div>

            <div class="slider-wrapper">
              <input type="range" class="range-slider" id="floorAreaRange" min="15" max="350" step="5" value="45" aria-label="<?php esc_attr_e('Estimated Gross Internal Area in square meters', 'vpdl-theme'); ?>">
              <div class="slider-fill-track" id="sliderFillTrack"></div>
            </div>

            <div class="range-limits">
              <span><strong>15 m²</strong> (Single Kitchen/Side Pod)</span>
              <span><strong>120 m²</strong> (Average Full Home)</span>
              <span><strong>350 m²</strong> (Major Complex Scheme)</span>
            </div>
          </div>

          <!-- STEP 2: PROFESSIONAL SERVICE DISCIPLINES -->
          <div class="step-header mt-42">
            <span class="step-badge step-badge-purple">Step 02</span>
            <div>
              <h2 class="card-heading">Select Practice Disciplines</h2>
              <p class="section-subtext">Toggle the statutory and technical services required for your scheme:</p>
            </div>
          </div>

          <div class="disciplines-stack">
            
            <!-- 01. Town Planning -->
            <div class="discipline-box is-selected" id="box_planning" data-chk="chk_planning">
              <div class="custom-toggle">
                <input type="checkbox" id="chk_planning" checked aria-label="<?php esc_attr_e('Include Town Planning & Permitted Development', 'vpdl-theme'); ?>">
                <span class="toggle-slider"></span>
              </div>
              <div class="discipline-copy">
                <div class="discipline-title">
                  <strong>Town Planning &amp; Prior Approval</strong>
                  <span class="badge-code badge-planning">Planning</span>
                </div>
                <p>Laser survey coordination, Permitted Development Class MA prior approval, Lawful Development Certificates, or full council planning applications.</p>
              </div>
              <div class="discipline-fee" id="fee_planning">£850.00</div>
            </div>

            <!-- 02. Architecture & BIM -->
            <div class="discipline-box is-selected" id="box_architecture" data-chk="chk_architecture">
              <div class="custom-toggle">
                <input type="checkbox" id="chk_architecture" checked aria-label="<?php esc_attr_e('Include Architectural 3D Modeling & Working Drawings', 'vpdl-theme'); ?>">
                <span class="toggle-slider"></span>
              </div>
              <div class="discipline-copy">
                <div class="discipline-title">
                  <strong>Architectural Design &amp; 3D Modeling</strong>
                  <span class="badge-code badge-architecture">Architecture</span>
                </div>
                <p>3D Revit BIM digital twins, photorealistic exterior renders, spatial layouts, and detailed Building Regulations construction sets (Parts A–S).</p>
              </div>
              <div class="discipline-fee" id="fee_architecture">£925.00</div>
            </div>

            <!-- 03. Structural Calculations -->
            <div class="discipline-box is-selected" id="box_structural" data-chk="chk_structural">
              <div class="custom-toggle">
                <input type="checkbox" id="chk_structural" checked aria-label="<?php esc_attr_e('Include Structural Calculations & Eurocode Design', 'vpdl-theme'); ?>">
                <span class="toggle-slider"></span>
              </div>
              <div class="discipline-copy">
                <div class="discipline-title">
                  <strong>Structural Calculations &amp; Design</strong>
                  <span class="badge-code badge-structural">Structural</span>
                </div>
                <p>Chartered Eurocode 3 engineering calculation booklet, universal steel beams (RSJs), padstone bearings, moment connections, and Building Control packs.</p>
              </div>
              <div class="discipline-fee" id="fee_structural">£975.00</div>
            </div>

            <!-- 04. Building Surveys & Party Wall -->
            <div class="discipline-box" id="box_surveys" data-chk="chk_surveys">
              <div class="custom-toggle">
                <input type="checkbox" id="chk_surveys" aria-label="<?php esc_attr_e('Include Party Wall Notices & Building Surveys', 'vpdl-theme'); ?>">
                <span class="toggle-slider"></span>
              </div>
              <div class="discipline-copy">
                <div class="discipline-title">
                  <strong>Party Wall &amp; Building Surveys</strong>
                  <span class="badge-code badge-surveys">Party Wall</span>
                </div>
                <p>Party Wall etc. Act 1996 statutory notices (Sections 1, 2, 6), photographic schedules of condition, and legally binding neighbor dispute awards.</p>
              </div>
              <div class="discipline-fee" id="fee_surveys">£725.00</div>
            </div>

            <!-- 05. Site & Contract Management -->
            <div class="discipline-box" id="box_management" data-chk="chk_management">
              <div class="custom-toggle">
                <input type="checkbox" id="chk_management" aria-label="<?php esc_attr_e('Include Project & Site Management', 'vpdl-theme'); ?>">
                <span class="toggle-slider"></span>
              </div>
              <div class="discipline-copy">
                <div class="discipline-title">
                  <strong>Project &amp; Site Management</strong>
                  <span class="badge-code badge-management">Management</span>
                </div>
                <p>Tender pack compilation, contractor vetting, JCT Minor Works contract administration, interim payment certifications, and milestone hold-point sign-offs.</p>
              </div>
              <div class="discipline-fee" id="fee_management">£2,475.00</div>
            </div>

          </div>

          <!-- STEP 3: DIRECT CONSULTATION HAND-OFF INTAKE -->
          <div class="step-header mt-42">
            <span class="step-badge step-badge-black">Step 03</span>
            <div>
              <h2 class="card-heading">Lock Estimate &amp; Direct Brief Transmission</h2>
              <p class="section-subtext">Submit your calculated configuration directly to our principal engineering desk for preliminary verification:</p>
            </div>
          </div>

          <form id="calculatorDirectForm" method="POST" action="<?php echo esc_url(home_url('/consultation')); ?>" class="calc-lead-form">
            <input type="hidden" name="calc_scope" id="postScope" value="Rear / Side Extension">
            <input type="hidden" name="calc_sqm" id="postSqm" value="45">
            <input type="hidden" name="calc_services" id="postServices" value="Planning, Architecture, Structural">
            <input type="hidden" name="calc_subtotal" id="postSubtotal" value="£2,750.00">
            <input type="hidden" name="calc_vat" id="postVat" value="£550.00">
            <input type="hidden" name="calc_grand_total" id="postGrandTotal" value="£3,300.00">

            <div class="form-inputs-grid">
              <div class="form-field">
                <label for="leadName">Full Name <span class="required-star">*</span></label>
                <input type="text" id="leadName" name="client_name" required placeholder="e.g. David Jenkins" class="calc-input">
              </div>

              <div class="form-field">
                <label for="leadEmail">Email Address <span class="required-star">*</span></label>
                <input type="email" id="leadEmail" name="client_email" required placeholder="e.g. david@example.com" class="calc-input">
              </div>

              <div class="form-field">
                <label for="leadPhone">Phone / Mobile <span class="required-star">*</span></label>
                <input type="tel" id="leadPhone" name="client_phone" required placeholder="e.g. +44 7911 123456" class="calc-input">
              </div>

              <div class="form-field">
                <label for="leadPostcode">Site Postcode / Area</label>
                <input type="text" id="leadPostcode" name="project_location" placeholder="e.g. Newport, Bristol, London" class="calc-input">
              </div>

              <div class="form-field full-width">
                <label for="leadNotes">Specific Project Constraints / Target Start Date</label>
                <textarea id="leadNotes" name="project_summary" rows="2" placeholder="Outline load-bearing walls to remove, boundary wall conditions, or target submission deadlines..." class="calc-input calc-textarea"></textarea>
              </div>

              <div class="form-field full-width">
                <button type="submit" id="btnSubmitEstimateLead" class="btn-calc-submit">
                  <span id="btnSubmitLeadText">Lock Estimate &amp; Book Free Consultation</span>
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="7" y1="17" x2="17" y2="7"></line>
                    <polyline points="7 7 17 7 17 17"></polyline>
                  </svg>
                </button>
              </div>
            </div>

            <div id="calcStatusMessage" class="calc-status-box is-hidden" role="status" aria-live="polite"></div>
          </form>

        </div>

        <!-- Right Column: Real-Time Sticky Quotation Invoice -->
        <aside class="calc-summary-deck">
          <div class="summary-sticky-card">
            
            <div class="summary-top">
              <div>
                <small class="summary-kicker">Real-Time Tariff Breakdown</small>
                <h3>Fee Estimate</h3>
              </div>
              <span class="statutory-badge">
                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                Fixed Tariff
              </span>
            </div>

            <!-- Active Project Scope Banner -->
            <div class="selected-scheme-banner">
              <div>
                <span class="scheme-title-label">Selected Typology</span>
                <strong id="displaySchemeTitle">Rear / Side Extension</strong>
              </div>
              <span class="scheme-area-badge" id="displaySchemeArea">45 m²</span>
            </div>

            <!-- Dynamically populated breakdown lines -->
            <div class="summary-breakdown-list" id="summaryList"></div>

            <!-- Totals Matrix -->
            <div class="summary-math-deck">
              <div class="math-row">
                <span>Net Professional Fee</span>
                <strong id="displaySubtotal">£2,750.00</strong>
              </div>
              <div class="math-row">
                <span>UK Standard VAT (20.0%)</span>
                <strong id="displayVat">£550.00</strong>
              </div>
              <div class="math-row total-row">
                <div>
                  <span class="total-label">Total Estimated Fee</span>
                  <small class="total-sub-note">Including 20% VAT &amp; Sign-Off</small>
                </div>
                <span class="grand-total" id="displayGrandTotal">£3,300.00</span>
              </div>
            </div>

            <p class="summary-notes">
              Indicative benchmark quotation based on standard LPA parameters across South Wales, Bristol, Northern England, and Greater London. Complex basements, listed buildings, and major developments are scoped upon complimentary preliminary consultation.
            </p>

            <div class="summary-footer-guarantee">
              <div class="shield-icon-wrap">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                  <polyline points="9 12 11 14 15 10"></polyline>
                </svg>
              </div>
              <div>
                <strong>Zero-Dispute Statutory Guarantee</strong>
                <span>All Eurocode structural calculations and architectural drawings are warranted for local authority &amp; Building Control compliance.</span>
              </div>
            </div>

            <!-- Fast Call Link -->
            <div class="summary-direct-contact">
              <small>Need to verify specific structural constraints?</small>
              <a href="tel:+443333445807">Direct Desk: +44 (0) 3333 44 5807</a>
            </div>

          </div>
        </aside>

      </div>
    </section>

    <!-- Bottom Feasibility Guidance Ribbon -->
    <section class="container calc-bottom-guidance-section">
      <div class="guidance-callout-card" data-reveal>
        <div>
          <span class="mono-tag mb-8">Statutory Knowledge Base</span>
          <h3>CONFUSED ABOUT PERMITTED DEVELOPMENT OR PARTY WALL NOTICES?</h3>
          <p>Review our comprehensive guides covering Class MA commercial conversions, permitted extensions, staircase headroom limits, and mandatory neighbor notice lead times.</p>
        </div>
        <div class="guidance-actions">
          <a class="btn-outline-interactive" href="<?php echo esc_url(home_url('/resources')); ?>">
            <span>Explore Technical Guidelines</span>
            <i>→</i>
          </a>
          <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/projects')); ?>">
            <span>View Completed Projects</span>
            <i>→</i>
          </a>
        </div>
      </div>
    </section>

  </main>

<?php get_footer(); ?>