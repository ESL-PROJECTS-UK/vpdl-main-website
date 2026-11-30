<?php
/**
 * Template Name: Resources
 * Template Post Type: page
 *
 * Technical Project Guidelines & Statutory Directory
 * Practice: Volume Planning and Developments Ltd (VPDL)
 *
 * @package VPDL_Theme
 */

get_header();
?>

<main class="guidelines-page-wrapper">

  <!-- =========================================================
       01. ARCHITECTURAL DATUM HERO
       ========================================================= -->
  <div class="guidelines-top-backdrop">
    <div class="blueprint-grid-overlay" aria-hidden="true"></div>

    <div class="breadcrumb-section">
      <div class="container breadcrumb-container">
        <nav class="breadcrumb-glass" aria-label="<?php esc_attr_e('Breadcrumb', 'vpdl-theme'); ?>">
          <a href="<?php echo esc_url(home_url('/')); ?>">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
              <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            Practice
          </a>
          <span class="separator" aria-hidden="true">/</span>
          <span class="current" aria-current="page">Technical Guidelines</span>
        </nav>
      </div>
    </div>

    <section class="guidelines-hero centered-hero">
      <div class="container hero-container" data-reveal>
        <div class="hero-kicker-pill">
          <span class="kicker-dot"></span>
          <span>Statutory Framework · UK Building Law 2026 Edition</span>
        </div>
        <h1>PROJECT GUIDELINES. <span class="highlight-brand">STATUTORY CERTAINTY.</span></h1>
        <p class="hero-lead">An authoritative technical reference on town planning orders, Approved Documents, and statutory boundary rights. Written by chartered engineers to de-risk acquisitions, extensions, and commercial conversions.</p>

        <!-- Fast Executive Stat Badges -->
        <div class="hero-stats-band">
          <div class="h-stat-item">
            <strong>56 Days</strong>
            <small>Class MA Prior Approval Window</small>
          </div>
          <div class="h-stat-separator"></div>
          <div class="h-stat-item">
            <strong>16 Codes</strong>
            <small>Approved Documents (A–S)</small>
          </div>
          <div class="h-stat-separator"></div>
          <div class="h-stat-item">
            <strong>1–2 Months</strong>
            <small>Party Wall Notice Protocol</small>
          </div>
          <div class="h-stat-separator"></div>
          <div class="h-stat-item">
            <strong>100%</strong>
            <small>Statutory Compliance Guarantee</small>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- =========================================================
       02. STICKY IN-PAGE SUB-NAVIGATION DOCK
       ========================================================= -->
  <nav class="guidelines-subnav" id="guidelineNav" aria-label="<?php esc_attr_e('Guidelines jump links', 'vpdl-theme'); ?>">
    <div class="container guidelines-subnav-inner">
      <a class="subnav-chip active" href="#permitted-development">
        <span class="chip-num">01</span> Permitted Development
      </a>
      <a class="subnav-chip" href="#building-regulations">
        <span class="chip-num">02</span> Building Regulations
      </a>
      <a class="subnav-chip" href="#party-wall">
        <span class="chip-num">03</span> Party Wall Act 1996
      </a>
      <a class="subnav-chip" href="#workflow">
        <span class="chip-num">04</span> 8-Step Delivery Workflow
      </a>
      <a class="subnav-cta-btn" href="<?php echo esc_url(home_url('/quote-calculator')); ?>">
        <span>Calculate Project in 60s</span> <i>↗</i>
      </a>
    </div>
  </nav>

  <!-- =========================================================
       03. SECTION 1: PERMITTED DEVELOPMENT (Bento Layout)
       ========================================================= -->
  <section class="guideline-block" id="permitted-development">
    <div class="container">
      
      <div class="section-title-wrap" data-reveal>
        <span class="section-kicker">Town &amp; Country Planning (GPDO)</span>
        <h2>01. PERMITTED DEVELOPMENT RIGHTS (PDR)</h2>
        <p>Execute conversions and residential expansions without full planning permission. All allowances require adherence to statutory limits and formal verification.</p>
      </div>

      <!-- Bento Grid Layout -->
      <div class="bento-grid" data-reveal>
        
        <!-- Bento Big Card: Class MA Commercial to Residential -->
        <div class="bento-card bento-span-2 bento-card-featured">
          <div class="bento-badge-row">
            <span class="tag-accent">Class MA</span>
            <span class="tag-neutral">Use Class E → Residential (C3)</span>
          </div>
          <h3>Commercial-to-Residential Prior Approval</h3>
          <p class="bento-lead">Allows conversion of offices, retail units, and commercial premises into residential flats under a streamlined 56-day statutory determination period.</p>

          <div class="bento-specs-matrix">
            <div class="bento-spec-cell">
              <span class="spec-label">Vacancy Threshold</span>
              <strong class="spec-value">3 Continuous Months</strong>
              <small>Must be demonstrably vacant prior to application</small>
            </div>
            <div class="bento-spec-cell">
              <span class="spec-label">Prior Use Record</span>
              <strong class="spec-value">2 Years Minimum</strong>
              <small>Continuous commercial (Class E) operation</small>
            </div>
            <div class="bento-spec-cell">
              <span class="spec-label">Floor Area Cap</span>
              <strong class="spec-value">1,500 sq m</strong>
              <small>Maximum cumulative floor space per scheme</small>
            </div>
            <div class="bento-spec-cell">
              <span class="spec-label">Habitable Light</span>
              <strong class="spec-value">Mandatory Standard</strong>
              <small>Daylight/sunlight to all living &amp; bedroom spaces</small>
            </div>
          </div>

          <div class="bento-callout-strip">
            <span class="strip-icon">!</span>
            <p><strong>Critical Constraint:</strong> Areas designated under an Article 4 Direction require a standard Full Planning Application. Our directors review council registers prior to acquisition.</p>
          </div>
        </div>

        <!-- Bento Card: Lawful Development Certificate -->
        <div class="bento-card bento-card-light">
          <div class="bento-badge-row">
            <span class="tag-neutral">Sections 191 &amp; 192</span>
          </div>
          <h3>Lawful Development Certificate</h3>
          <p>The definitive legal certificate proving that an existing or proposed alteration does not require planning permission. Vital for future remortgages and buyer conveyancing.</p>
          <ul class="clean-bullet-list">
            <li>Immunity against council enforcement notices</li>
            <li>Conclusive proof for RICS mortgage valuation</li>
            <li>8-week statutory council determination cycle</li>
          </ul>
          <a class="btn-ghost-dark mt-14" href="<?php echo esc_url(home_url('/quote-calculator?service=planning')); ?>">Check Certificate Fees →</a>
        </div>

        <!-- Bento Card: Residential Extensions (Class A) -->
        <div class="bento-card">
          <div class="bento-badge-row">
            <span class="tag-neutral">Class A Domestic</span>
          </div>
          <h3>Rear Extensions &amp; Depth Limits</h3>
          <p>Statutory boundary allowances for single-storey home enlargements:</p>
          <div class="micro-stat-row">
            <div class="m-stat">
              <strong>4.0m</strong>
              <small>Standard Attached</small>
            </div>
            <div class="m-stat">
              <strong>8.0m</strong>
              <small>Prior Approval Scheme</small>
            </div>
            <div class="m-stat">
              <strong>4.0m</strong>
              <small>Max Eaves Height</small>
            </div>
          </div>
        </div>

        <!-- Bento Card: Loft Conversions (Class B/C) -->
        <div class="bento-card">
          <div class="bento-badge-row">
            <span class="tag-neutral">Class B Roofspace</span>
          </div>
          <h3>Dormer Volume Allowances</h3>
          <p>Roof alterations and dormer additions without raising ridge heights:</p>
          <div class="micro-stat-row">
            <div class="m-stat">
              <strong>40 m³</strong>
              <small>Terraced Dwellings</small>
            </div>
            <div class="m-stat">
              <strong>50 m³</strong>
              <small>Semi &amp; Detached</small>
            </div>
            <div class="m-stat">
              <strong>0.2m</strong>
              <small>Min Eaves Setback</small>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       04. SECTION 2: BUILDING REGULATIONS (Card Grid)
       ========================================================= -->
  <section class="guideline-block alt-surface" id="building-regulations">
    <div class="container">
      
      <div class="section-title-wrap" data-reveal>
        <span class="section-kicker">Approved Documents Matrix</span>
        <h2>02. UK BUILDING REGULATIONS COMPLIANCE</h2>
        <p>Every structural alteration, habitable conversion, and commercial fit-out must adhere to the Building Act 1984. Below is our practice checklist for technical clearance.</p>
      </div>

      <!-- Approved Documents Grid -->
      <div class="reg-matrix-grid" data-reveal>
        
        <div class="reg-card">
          <div class="reg-code-pill">Part A</div>
          <h4>Structural Stability</h4>
          <p>Ground-bearing foundations, strip trenches, concrete pads, and Eurocode 3 steel beam design under static and dynamic loads.</p>
          <div class="reg-card-meta">Span / 360 Deflection Limit</div>
        </div>

        <div class="reg-card">
          <div class="reg-code-pill">Part B</div>
          <h4>Fire Safety</h4>
          <p>Safe escape routes, 30-minute fire compartmentation (FD30), mains-interlinked alarms, and structural intumescent coatings.</p>
          <div class="reg-card-meta">30–60 Min Fire Resistance</div>
        </div>

        <div class="reg-card">
          <div class="reg-code-pill">Part E</div>
          <h4>Resistance to Sound</h4>
          <p>Acoustic insulation build-ups preventing impact and airborne sound transmission between separating domestic walls and floors.</p>
          <div class="reg-card-meta">Min. 43–45 dB Reduction</div>
        </div>

        <div class="reg-card">
          <div class="reg-code-pill">Part K</div>
          <h4>Protection from Falling</h4>
          <p>Staircase pitch tolerances, minimum 2.0-meter headroom clearances, balustrade guarding heights, and step rise calculations.</p>
          <div class="reg-card-meta">Max. 42° Stair Pitch</div>
        </div>

        <div class="reg-card">
          <div class="reg-code-pill">Part L</div>
          <h4>Conservation of Fuel &amp; Power</h4>
          <p>Thermal insulation specs, strict U-value limits on fabric elements, thermal bridging details, and whole-house SAP calculations.</p>
          <div class="reg-card-meta">U-Values: 0.18 Roof / 0.18 Wall</div>
        </div>

        <div class="reg-card">
          <div class="reg-code-pill">Part M</div>
          <h4>Access to Buildings</h4>
          <p>Level step-free entrance thresholds, door clear-opening widths, ground-floor WC provisions, and accessible circulation paths.</p>
          <div class="reg-card-meta">DDA &amp; Step-Free Access</div>
        </div>

        <div class="reg-card">
          <div class="reg-code-pill">Part O</div>
          <h4>Overheating Mitigation</h4>
          <p>Dynamic thermal modeling for residential properties, calculating glazing ratios, solar gain limits, and natural purge ventilation.</p>
          <div class="reg-card-meta">Solar G-Value Audits</div>
        </div>

        <div class="reg-card">
          <div class="reg-code-pill">Part P</div>
          <h4>Electrical Safety</h4>
          <p>Certified electrical circuit design, consumer unit isolation, earthing bonding, and Part P certified sign-off documentation.</p>
          <div class="reg-card-meta">BS 7671 18th Edition</div>
        </div>

      </div>

      <!-- Comparative Authority Selector -->
      <div class="dual-authority-banner" data-reveal>
        <div class="authority-side">
          <div class="auth-tag">Route A</div>
          <h4>Local Authority Building Control (LABC)</h4>
          <p>Administered directly by council officers. We prepare Full Plans submissions, schedule mandatory site hold-point audits, and secure the final Local Authority Completion Certificate.</p>
        </div>
        <div class="auth-divider"></div>
        <div class="authority-side">
          <div class="auth-tag auth-tag-red">Route B</div>
          <h4>Private Approved Inspectors (RBI)</h4>
          <p>Privately licensed registered building control approvers. Offers accelerated plan checking (typically 5–7 business days) and commercial scheduling flexibility for rapid on-site inspections.</p>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================
       05. SECTION 3: PARTY WALL ACT 1996 (Notice Protocol)
       ========================================================= -->
  <section class="guideline-block" id="party-wall">
    <div class="container">
      
      <div class="section-title-wrap" data-reveal>
        <span class="section-kicker">Statutory Boundary Law</span>
        <h2>03. PARTY WALL ETC. ACT 1996 PROCEDURES</h2>
        <p>A legally binding statutory procedure to protect building owners and adjoining neighbors during structural works, avoiding costly court injunctions.</p>
      </div>

      <div class="party-wall-split" data-reveal>
        
        <!-- Left: Statutory Notice Types -->
        <div class="notices-timeline-column">
          
          <div class="notice-card-interactive">
            <div class="notice-index-badge">Section 1</div>
            <div class="notice-content">
              <div class="notice-title-row">
                <h4>Line of Junction Notice</h4>
                <span class="notice-time-pill">1 Month Notice</span>
              </div>
              <p>Served when constructing a new wall directly astride the boundary line or building up to the boundary on your own land.</p>
            </div>
          </div>

          <div class="notice-card-interactive">
            <div class="notice-index-badge">Section 2</div>
            <div class="notice-content">
              <div class="notice-title-row">
                <h4>Party Structure Notice</h4>
                <span class="notice-time-pill">2 Months Notice</span>
              </div>
              <p>Mandatory when cutting into a shared party wall to insert steel universal beams (RSJs), removing internal chimney breasts, or underpinning party walls.</p>
            </div>
          </div>

          <div class="notice-card-interactive">
            <div class="notice-index-badge">Section 6</div>
            <div class="notice-content">
              <div class="notice-title-row">
                <h4>Adjacent Excavation Notice</h4>
                <span class="notice-time-pill">1 Month Notice</span>
              </div>
              <p>Required when excavating foundations deeper than neighboring footings within 3 meters, or within 6 meters where a 45° angle plane is met.</p>
            </div>
          </div>

        </div>

        <!-- Right: Legal Protocol & Schedule of Condition Box -->
        <div class="party-wall-aside">
          <div class="aside-framed-box">
            <div class="mono-tag mb-10">Essential Safeguard</div>
            <h3>Schedule of Condition Survey</h3>
            <p>Before construction begins, our party wall surveyors conduct a rigorous photographic and written audit of all adjoining properties. Every existing hairline crack is cataloged to prevent spurious damage claims during construction.</p>

            <div class="aside-feature-checklist">
              <div class="afc-item">
                <span class="afc-check">✓</span>
                <span>Pre-commencement high-resolution photographic index</span>
              </div>
              <div class="afc-item">
                <span class="afc-check">✓</span>
                <span>Legally binding Section 10 Party Wall Award drafting</span>
              </div>
              <div class="afc-item">
                <span class="afc-check">✓</span>
                <span>Agreed Surveyor or Building Owner Surveyor representation</span>
              </div>
            </div>

            <div class="aside-btn-wrap">
              <a class="btn-calc-fast w-100 justify-center" href="<?php echo esc_url(home_url('/quote-calculator?service=party-wall')); ?>">
                <span>Calculate Party Wall Fees</span>
                <span class="calc-pill-time">60s</span>
                <i>↗</i>
              </a>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- =========================================================
       06. SECTION 4: 8-STEP WORKFLOW (Architectural Timeline)
       ========================================================= -->
  <section class="guideline-block alt-surface" id="workflow">
    <div class="container">
      
      <div class="section-head-centered" data-reveal>
        <span class="section-kicker">Delivery Framework</span>
        <h2>04. OUR 8-STEP PROJECT WORKFLOW</h2>
        <p>A disciplined, multidisciplinary engineering roadmap taking projects from initial measured laser survey through to final Building Control sign-off.</p>
      </div>

      <!-- 8-Step Interactive Timeline Deck -->
      <div class="timeline-deck" data-reveal>
        
        <div class="timeline-card">
          <div class="t-card-num">01</div>
          <h4>Laser Measured Survey</h4>
          <p>Millimeter-accurate 3D point-cloud and laser surveying documenting internal floor plates, ceiling joist levels, and exterior elevations.</p>
          <span class="t-card-stage">RIBA Stage 0–1</span>
        </div>

        <div class="timeline-card">
          <div class="t-card-num">02</div>
          <h4>Architectural BIM Concepts</h4>
          <p>2D layouts, spatial flow modeling, and photorealistic 3D external visualizations to explore options with clients and stakeholders.</p>
          <span class="t-card-stage">RIBA Stage 2</span>
        </div>

        <div class="timeline-card">
          <div class="t-card-num">03</div>
          <h4>Planning Submissions</h4>
          <p>Drafting formal submission packs, Design &amp; Access Statements, and managing LPA case officer negotiations through to determination.</p>
          <span class="t-card-stage">RIBA Stage 3</span>
        </div>

        <div class="timeline-card">
          <div class="t-card-num">04</div>
          <h4>Party Wall Notices</h4>
          <p>Serving statutory Section 1, 2, and 6 notices to adjoining owners and publishing legally binding Party Wall Awards.</p>
          <span class="t-card-stage">Statutory Act</span>
        </div>

        <div class="timeline-card">
          <div class="t-card-num">05</div>
          <h4>Eurocode Calculations</h4>
          <p>Comprehensive calculations for steel universal beams, moment plates, foundation trenches, and timber trimmers under Eurocodes.</p>
          <span class="t-card-stage">RIBA Stage 4</span>
        </div>

        <div class="timeline-card">
          <div class="t-card-num">06</div>
          <h4>Building Control Sign-Off</h4>
          <p>Coordinating architectural and structural packages to clear Approved Documents Part A through P with LABC or private inspectors.</p>
          <span class="t-card-stage">Statutory Approval</span>
        </div>

        <div class="timeline-card">
          <div class="t-card-num">07</div>
          <h4>Tender Procurement &amp; JCT</h4>
          <p>Preparing contractor tender packages, auditing contractor insurance and references, and drafting JCT Minor Works contracts.</p>
          <span class="t-card-stage">RIBA Stage 5</span>
        </div>

        <div class="timeline-card">
          <div class="t-card-num">08</div>
          <h4>Site Milestone Audits</h4>
          <p>Chartered engineers inspect and certify foundation trenches, steel frame bolt torquing, and padstone alignments prior to concrete pours.</p>
          <span class="t-card-stage">RIBA Stage 6</span>
        </div>

      </div>

    </div>
  </section>

  <!-- =========================================================
       07. INTERACTIVE FAST ESTIMATOR BRIDGE
       ========================================================= -->
  <section class="inter-section-cta-zone guidelines-bottom-cta">
    <div class="container">
      <div class="inter-cta-banner" data-reveal>
        <div class="inter-cta-copy">
          <div class="mono-tag mb-8">Instant Cost Breakdown</div>
          <h3>CHECK STATUTORY &amp; ENGINEERING FEES IN 60 SECONDS</h3>
          <p>Select your property type, extension parameters, and required disciplines to get an itemized professional fee estimate instantly.</p>
        </div>
        <div class="inter-cta-actions">
          <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator')); ?>">
            <span>Calculate in 60s</span>
            <span class="calc-pill-time">Free</span>
            <i>↗</i>
          </a>
          <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/consultation')); ?>">Book Free Consultation</a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>