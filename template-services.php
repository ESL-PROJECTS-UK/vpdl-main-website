<?php
/**
 * Template Name: Services
 * Template Post Type: page
 *
 * Multidisciplinary Practice Disciplines Encyclopedia
 * Practice: Volume Planning and Developments Ltd (VPDL)
 *
 * @package VPDL_Theme
 */

get_header();
?>

<main class="services-page-wrapper">

  <!-- =========================================================
       01. BREADCRUMB & HERO BACKDROP
       ========================================================= -->
  <div class="services-top-backdrop">
    <div class="breadcrumb-section">
      <div class="container breadcrumb-container">
        <nav class="breadcrumb-glass" aria-label="<?php esc_attr_e('Breadcrumb', 'vpdl-theme'); ?>">
          <a href="<?php echo esc_url(home_url('/')); ?>">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
              <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            Practice
          </a>
          <span class="separator" aria-hidden="true">/</span>
          <span class="current" aria-current="page">Services Directory</span>
        </nav>
      </div>
    </div>

    <section class="services-hero centered-hero">
      <div class="container hero-container" data-reveal>
        <div class="mono-tag">Chartered Multidisciplinary Practice</div>
        <h1>INTEGRATED EXPERTISE. <span class="highlight-brand">ENGINEERED CERTAINTY.</span></h1>
        <p class="hero-lead">Eliminating the friction between conceptual design, statutory planning permissions, Eurocode structural calculations, and live site management. Explore our operational disciplines below.</p>
      </div>
    </section>
  </div>

  <!-- =========================================================
       02. VERTICAL TWO-COLUMN DESK (Left Sticky Desk + Right Content)
       ========================================================= -->
  <section class="services-desk-section">
    <div class="container">
      <div class="services-desk-grid">

        <!-- LEFT SIDEBAR: Sticky Interactive Navigation Menu -->
        <aside class="services-sidebar-col">
          <div class="services-sidebar-sticky">
            <div class="sidebar-desk-header">
              <span class="sidebar-desk-title">Discipline Index</span>
              <span class="sidebar-desk-count">6 Units</span>
            </div>

            <nav class="services-vtab-nav" role="tablist" aria-label="<?php esc_attr_e('Services Disciplines', 'vpdl-theme'); ?>">
              <button class="vtab-btn is-active" data-tab="planning" role="tab" aria-selected="true" aria-controls="panel-planning">
                <span class="vtab-num">01</span>
                <span class="vtab-text">
                  <strong>Planning &amp; Feasibility</strong>
                  <small>LPA Submissions &amp; Prior Approval</small>
                </span>
                <span class="vtab-arrow" aria-hidden="true">→</span>
              </button>

              <button class="vtab-btn" data-tab="architecture" role="tab" aria-selected="false" aria-controls="panel-architecture">
                <span class="vtab-num">02</span>
                <span class="vtab-text">
                  <strong>Architecture &amp; 3D BIM</strong>
                  <small>RIBA 0–4 Working Drawings</small>
                </span>
                <span class="vtab-arrow" aria-hidden="true">→</span>
              </button>

              <button class="vtab-btn" data-tab="structural" role="tab" aria-selected="false" aria-controls="panel-structural">
                <span class="vtab-num">03</span>
                <span class="vtab-text">
                  <strong>Structural Engineering</strong>
                  <small>Eurocode Steel, Concrete &amp; Timber</small>
                </span>
                <span class="vtab-arrow" aria-hidden="true">→</span>
              </button>

              <button class="vtab-btn" data-tab="surveys" role="tab" aria-selected="false" aria-controls="panel-surveys">
                <span class="vtab-num">04</span>
                <span class="vtab-text">
                  <strong>Party Wall &amp; Surveys</strong>
                  <small>1996 Act Awards &amp; Schedules</small>
                </span>
                <span class="vtab-arrow" aria-hidden="true">→</span>
              </button>

              <button class="vtab-btn" data-tab="management" role="tab" aria-selected="false" aria-controls="panel-management">
                <span class="vtab-num">05</span>
                <span class="vtab-text">
                  <strong>Site &amp; Contract PM</strong>
                  <small>JCT Contract Administration</small>
                </span>
                <span class="vtab-arrow" aria-hidden="true">→</span>
              </button>

              <button class="vtab-btn" data-tab="consulting" role="tab" aria-selected="false" aria-controls="panel-consulting">
                <span class="vtab-num">06</span>
                <span class="vtab-text">
                  <strong>Development Advisory</strong>
                  <small>GDV Appraisals &amp; Class MA JV</small>
                </span>
                <span class="vtab-arrow" aria-hidden="true">→</span>
              </button>
            </nav>

            <div class="sidebar-help-box">
              <small>Need multi-stage packaging?</small>
              <strong>Direct Engineering Desk</strong>
              <a href="tel:+443333445807">+44 (0) 3333 44 5807</a>
              <span class="operating-hours">Mon–Fri: 08:30 – 17:30 GMT</span>
            </div>
          </div>
        </aside>

        <!-- RIGHT COLUMN: Detailed Discipline Documentation Panels -->
        <div class="services-content-col">
          <div class="tab-content-area">

            <!-- =========================================================
                 01. PLANNING & DEVELOPMENT (PDM)
                 ========================================================= -->
            <article class="tab-panel is-active" id="panel-planning" role="tabpanel">
              <div class="panel-inner-grid">
                <div class="tab-copy">
                  <span class="tab-kicker">Stage 01 · Statutory Compliance &amp; Strategic Feasibility</span>
                  <h2>Town Planning &amp; Development Management</h2>
                  <p class="lead-text">Navigating complex planning frameworks across South Wales, Bristol, Northern England, and Greater London. We de-risk land acquisitions, resolve local development plan (LDP) policies, and secure viable statutory approvals without speculative delays.</p>
                  
                  <div class="service-detail-block">
                    <h3>Core Deliverables &amp; Statutory Applications</h3>
                    <ul class="tab-feature-list">
                      <li><strong>Permitted Development &amp; Prior Approval:</strong> Class MA commercial-to-residential conversions, Class E alterations, Class Q agricultural conversions, residential larger home rear extensions, and Lawful Development Certificates (LDC under Sections 191 &amp; 192 of the 1990 Act).</li>
                      <li><strong>Full Planning Applications:</strong> Comprehensive architectural submission packages, Design and Access Statements (DAS), Heritage Impact Assessments for Conservation Areas, Flood Consequence Assessments (FCA / TAN 15), and Ecology appraisals.</li>
                      <li><strong>Planning Appeals &amp; Enforcement Defence:</strong> Section 78 planning appeals via written representations, informal hearings, and enforcement notice defence under Section 174.</li>
                      <li><strong>Strategic Site Feasibility Audits:</strong> Pre-acquisition zoning reviews, brownfield uplift modeling, Local Development Plan (LDP) allocation analysis, and formal LPA pre-application meetings.</li>
                    </ul>
                  </div>

                  <div class="service-detail-block">
                    <h3>Statutory Workflow &amp; Approval Milestones</h3>
                    <ol class="tab-step-list">
                      <li>
                        <strong>Desktop Appraisal &amp; Policy Mapping</strong>
                        <span>Verification of local Article 4 Directions, listed building registers, flood zones, tree preservation orders (TPOs), and council parking standards.</span>
                      </li>
                      <li>
                        <strong>Submission Pack Compilation</strong>
                        <span>Drafting existing and proposed 1:100 / 1:50 plan sets, location plans (1:1250), block plans (1:500), and policy justification statements.</span>
                      </li>
                      <li>
                        <strong>LPA Case Officer Negotiation</strong>
                        <span>Weekly tracking through statutory 8-week (minor) or 13-week (major) determination cycles, addressing consultee comments directly.</span>
                      </li>
                    </ol>
                  </div>

                  <div class="service-detail-block">
                    <h3>Statutory Compliance Matrix: Town Planning</h3>
                    <div class="specs-table-wrapper">
                      <table class="specs-table">
                        <thead>
                          <tr>
                            <th>Application Type</th>
                            <th>Statutory Target</th>
                            <th>Key Governing Policy</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Householder Planning</td>
                            <td>8 Weeks</td>
                            <td>Local Plan Householder SPG</td>
                          </tr>
                          <tr>
                            <td>Class MA Prior Approval</td>
                            <td>56 Days (8 Weeks)</td>
                            <td>GPDO Schedule 2, Part 3, Class MA</td>
                          </tr>
                          <tr>
                            <td>Lawful Development Certificate</td>
                            <td>8 Weeks</td>
                            <td>TCPA 1990 Sections 191/192</td>
                          </tr>
                          <tr>
                            <td>Full Commercial Conversion</td>
                            <td>8–13 Weeks</td>
                            <td>National Planning Policy Framework (NPPF)</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="service-metrics-row">
                    <div class="metric-cell">
                      <strong>Target Turnaround</strong>
                      <span>2–3 Weeks Submission Pack</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Statutory Framework</strong>
                      <span>Town &amp; Country Planning Act 1990</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Pre-App Appraisal</strong>
                      <span class="text-brand-red-bold">£0 Complimentary</span>
                    </div>
                  </div>

                  <div class="tab-actions">
                    <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator?service=planning')); ?>">
                      <span>Calculate Planning Fees</span>
                      <span class="calc-pill-time">60s</span>
                      <i>↗</i>
                    </a>
                    <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/consultation')); ?>">Book Early Feasibility</a>
                  </div>
                </div>

                <div class="tab-visual-column">
                  <div class="tab-visual">
                    <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1000&q=80" alt="Town Planning and Site Feasibility Consultation" loading="lazy">
                  </div>
                  <div class="callout-card">
                    <h4>Statutory Note: Prior Approval Thresholds</h4>
                    <p>Commercial Class MA conversions require prior approval sign-offs for external transport impacts, transport contamination risk, air quality, natural daylight to all habitable rooms, and local flood risks prior to commencement.</p>
                  </div>
                  <div class="callout-card callout-card-dark">
                    <h4>Key Documentation Supplied</h4>
                    <p>1:1250 OS Location Maps · 1:500 Block Plans · Detailed Existing &amp; Proposed Elevations · Planning Statements · Sustainability Matrices</p>
                  </div>
                </div>
              </div>
            </article>

            <!-- =========================================================
                 02. ARCHITECTURE & 3D VISUAL MODELING
                 ========================================================= -->
            <article class="tab-panel" id="panel-architecture" role="tabpanel">
              <div class="panel-inner-grid">
                <div class="tab-copy">
                  <span class="tab-kicker">Stage 02 · Concept, Spatial &amp; Working Drawings</span>
                  <h2>Architectural &amp; 3D Visual Modeling</h2>
                  <p class="lead-text">Translating client spatial requirements into coordinated BIM construction packages. Architectural volumes are engineered directly alongside structural and buildability parameters, preventing costly variations on site.</p>
                  
                  <div class="service-detail-block">
                    <h3>Core Deliverables &amp; Design Workflow</h3>
                    <ul class="tab-feature-list">
                      <li><strong>Laser Measured Building Surveys:</strong> Millimeter-accurate 2D CAD floor plans, cross-sections, roof geometries, and street-scene contextual elevations gathered via 3D point-cloud and Leica laser instruments.</li>
                      <li><strong>Photorealistic 3D Visualisations:</strong> CGI exterior renders, interior lighting models, and virtual walk-through videos to support planning committee presentations and investor presales.</li>
                      <li><strong>Building Regulations Packages:</strong> Fully coordinated working drawings satisfying UK Approved Documents (Part A, B, E, K, L, M, and O) ready for direct submission to local authorities or approved inspectors.</li>
                      <li><strong>Tender &amp; Construction Packs:</strong> Comprehensive specification schedules, door and window schedules, finishes schedules, and contractor procurement drawing sets.</li>
                    </ul>
                  </div>

                  <div class="service-detail-block">
                    <h3>Design Standards &amp; Technical Specs</h3>
                    <ol class="tab-step-list">
                      <li>
                        <strong>Stage 1–2: Spatial Concept &amp; Volumetric Options</strong>
                        <span>Creation of multiple spatial layouts optimizing circulation, solar orientation, internal sightlines, and external massing.</span>
                      </li>
                      <li>
                        <strong>Stage 3: Spatial Coordination &amp; Planning Sets</strong>
                        <span>Finalized technical drawings incorporating material textures, structural grid lines, and boundary clear-zones.</span>
                      </li>
                      <li>
                        <strong>Stage 4: Construction Detailing</strong>
                        <span>1:5, 1:10, and 1:20 construction details for thermal bridging (Part L), acoustic dampening (Part E), and damp-proof membrane (DPM) continuity.</span>
                      </li>
                    </ol>
                  </div>

                  <div class="service-detail-block">
                    <h3>Building Regulations Approved Document Compliance</h3>
                    <div class="specs-table-wrapper">
                      <table class="specs-table">
                        <thead>
                          <tr>
                            <th>Part Code</th>
                            <th>Focus Area</th>
                            <th>Deliverable Integration</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Part A</td>
                            <td>Structure</td>
                            <td>Coordinated steel beam sizes &amp; foundation design</td>
                          </tr>
                          <tr>
                            <td>Part B</td>
                            <td>Fire Safety</td>
                            <td>Fire doors (FD30), egress windows, 30-min fire resistance</td>
                          </tr>
                          <tr>
                            <td>Part E</td>
                            <td>Sound Insulation</td>
                            <td>Acoustic floor/wall build-ups (min. 43–45 dB reduction)</td>
                          </tr>
                          <tr>
                            <td>Part L</td>
                            <td>Fuel &amp; Power</td>
                            <td>U-value insulation specifications (SAP/EPC calculations)</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="service-metrics-row">
                    <div class="metric-cell">
                      <strong>Standard Process</strong>
                      <span>RIBA Stages 0 through 4+</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Software Stack</strong>
                      <span>Autodesk Revit BIM, AutoCAD, Lumion</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Statutory Packs</strong>
                      <span>LABC &amp; Approved Inspectors</span>
                    </div>
                  </div>

                  <div class="tab-actions">
                    <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator?service=architecture')); ?>">
                      <span>Calculate Design Fees</span>
                      <span class="calc-pill-time">60s</span>
                      <i>↗</i>
                    </a>
                    <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/projects#gallery')); ?>">Explore Visual Gallery</a>
                  </div>
                </div>

                <div class="tab-visual-column">
                  <div class="tab-visual">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80" alt="Architectural Working Drawings and 3D Modeling" loading="lazy">
                  </div>
                  <div class="callout-card">
                    <h4>Design-Led Feasibility</h4>
                    <p>By producing architectural drawings directly integrated with structural calculations under one roof, we eliminate cross-consultant coordination discrepancies and avoid on-site variations.</p>
                  </div>
                  <div class="callout-card callout-card-dark">
                    <h4>Technical Outputs Included</h4>
                    <p>Full 2D CAD Plans &amp; Elevations (DWG/PDF) · 3D BIM Data Models (IFC/RVT) · High-Res 4K Exterior Renders · Window &amp; Ironmongery Schedules</p>
                  </div>
                </div>
              </div>
            </article>

            <!-- =========================================================
                 03. STRUCTURAL CALCULATIONS & DESIGN (SDM)
                 ========================================================= -->
            <article class="tab-panel" id="panel-structural" role="tabpanel">
              <div class="panel-inner-grid">
                <div class="tab-copy">
                  <span class="tab-kicker">Stage 03 · Chartered Engineering &amp; Eurocode Rigour</span>
                  <h2>Structural Calculations &amp; Design</h2>
                  <p class="lead-text">Over 25 years of principal engineering experience across domestic alterations, commercial frame extensions, and heavy civil substructures. Complete calculation books ready for Building Control plan approval.</p>
                  
                  <div class="service-detail-block">
                    <h3>Technical Calculation Packages</h3>
                    <ul class="tab-feature-list">
                      <li><strong>Structural Steelwork (Eurocode 3 / BS EN 1993):</strong> Universal beams (UBs), universal columns (UCs), box frames, goalposts, portal frames, bolted moment plates, web cleats, and padstone bearing assessments.</li>
                      <li><strong>Foundations &amp; Substructure Engineering:</strong> Mass concrete strip foundations, engineered trench-fill, reinforced raft foundations, underpinning schedules, and reinforced masonry retaining walls (Approved Document A).</li>
                      <li><strong>Domestic Structural Alterations:</strong> Loadbearing spine wall removals, chimney breast removal gallows brackets and support steels, wide bi-fold openings, and complex dormer loft conversions.</li>
                      <li><strong>Timber &amp; Masonry Engineering:</strong> Flitch beams, glulam purlins, timber roof trimmers, lateral wind-post masonry stability checks, and concentrated load dispersion calculations.</li>
                    </ul>
                  </div>

                  <div class="service-detail-block">
                    <h3>Engineering Quality Assurance &amp; Methodology</h3>
                    <ol class="tab-step-list">
                      <li>
                        <strong>Load Path Mapping &amp; Dead/Live Load Assessment</strong>
                        <span>Quantifying dead loads (finishes, masonry, joists), live imposed loads (BS EN 1991), and site-specific wind loads.</span>
                      </li>
                      <li>
                        <strong>Section Sizing &amp; Serviceability Limit State (SLS)</strong>
                        <span>Ensuring steel sections comfortably pass ultimate strength criteria and strict deflection tolerances (span/360 limit for plaster ceiling finishes).</span>
                      </li>
                      <li>
                        <strong>Bearing &amp; Padstone Distribution Checks</strong>
                        <span>Calculating stress transfer into existing masonry to prevent crushing failure, detailing minimum bearing lengths and C35 precast padstone sizes.</span>
                      </li>
                    </ol>
                  </div>

                  <div class="service-detail-block">
                    <h3>Structural Engineering Design Limits</h3>
                    <div class="specs-table-wrapper">
                      <table class="specs-table">
                        <thead>
                          <tr>
                            <th>Parameter</th>
                            <th>Code Reference</th>
                            <th>Design Standard Used</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Live Load: Domestic Floors</td>
                            <td>BS EN 1991-1-1</td>
                            <td>1.5 kN/m² + 0.5 kN/m² partitions</td>
                          </tr>
                          <tr>
                            <td>Dead Load: Masonry</td>
                            <td>BS EN 1991-1-1</td>
                            <td>20.0 kN/m³ (standard brickwork)</td>
                          </tr>
                          <tr>
                            <td>Deflection Limit (Floors)</td>
                            <td>BS EN 1993-1-1</td>
                            <td>Span / 360 under total load</td>
                          </tr>
                          <tr>
                            <td>Padstone Concrete Grade</td>
                            <td>BS EN 1992-1-1</td>
                            <td>C35 Precast or Class B Engineering Brick</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="service-metrics-row">
                    <div class="metric-cell">
                      <strong>Standard Turnaround</strong>
                      <span>5–10 Business Days</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Design Standards</strong>
                      <span>Eurocodes BS EN 1990–1997</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Approval Guarantee</strong>
                      <span>100% Building Control Clearance</span>
                    </div>
                  </div>

                  <div class="tab-actions">
                    <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator?service=structural')); ?>">
                      <span>Calculate Structural Fees</span>
                      <span class="calc-pill-time">60s</span>
                      <i>↗</i>
                    </a>
                    <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/consultation')); ?>">Submit Site Parameters</a>
                  </div>
                </div>

                <div class="tab-visual-column">
                  <div class="tab-visual">
                    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1000&q=80" alt="Structural Steel Frame and Padstone Inspection" loading="lazy">
                  </div>
                  <div class="callout-card">
                    <h4>Direct Building Control Sign-Off</h4>
                    <p>Every structural calculation package includes fully dimensioned connection details, bearing lengths, and load run summaries ready for submission to local council or private approved inspectors.</p>
                  </div>
                  <div class="callout-card callout-card-dark">
                    <h4>What is in Your Structural Pack?</h4>
                    <p>Structural Calculation Report (30-50 pages) · General Arrangement (GA) Structural Layouts · Connection Detail Sheets · Padstone Schedule</p>
                  </div>
                </div>
              </div>
            </article>

            <!-- =========================================================
                 04. BUILDING SURVEYS & PARTY WALL (BSM)
                 ========================================================= -->
            <article class="tab-panel" id="panel-surveys" role="tabpanel">
              <div class="panel-inner-grid">
                <div class="tab-copy">
                  <span class="tab-kicker">Stage 04 · Statutory Boundary &amp; Dilapidations</span>
                  <h2>Building Surveying &amp; Party Wall Awards</h2>
                  <p class="lead-text">Protecting client assets, resolving adjoining owner objections, and safeguarding construction schedules under the Party Wall etc. Act 1996. We act as Building Owner Surveyor, Adjoining Owner Surveyor, or Agreed Surveyor.</p>
                  
                  <div class="service-detail-block">
                    <h3>Statutory Procedures &amp; Services</h3>
                    <ul class="tab-feature-list">
                      <li><strong>Statutory Party Wall Notices:</strong> Service of Section 1 (Line of Junction), Section 2 (Party Structure Notices for cutting into party walls or inserting steel beams), and Section 3/6 (Adjacent Excavation notices within 3m or 6m).</li>
                      <li><strong>Schedules of Condition:</strong> Photographic and written surveys of neighboring properties prior to works to protect against false damage claims.</li>
                      <li><strong>Formal Party Wall Awards:</strong> Negotiated awards covering working hours, protective security, access rights, and structural risk management.</li>
                      <li><strong>Defect &amp; Structural Condition Audits:</strong> Cracking investigation, subsidence monitoring, damp ingress diagnosis, and dilapidations reports.</li>
                    </ul>
                  </div>

                  <div class="service-detail-block">
                    <h3>Statutory Timelines &amp; Adjoining Owner Management</h3>
                    <ol class="tab-step-list">
                      <li>
                        <strong>Statutory Notice Service</strong>
                        <span>Formal notices issued with compliant drawings and methodology at least 1 month (excavations) or 2 months (party structures) before commencement.</span>
                      </li>
                      <li>
                        <strong>Appraisal &amp; Dispute Resolution</strong>
                        <span>Where an adjoining owner dissents, acting collaboratively or appointing a third surveyor under Section 10 to resolve technical matters swiftly.</span>
                      </li>
                      <li>
                        <strong>Schedule of Condition &amp; Award Publication</strong>
                        <span>High-resolution photographic audit of adjacent properties followed by binding legal Party Wall Award release to clear site works legally.</span>
                      </li>
                    </ol>
                  </div>

                  <div class="service-detail-block">
                    <h3>Party Wall Notice Comparison</h3>
                    <div class="specs-table-wrapper">
                      <table class="specs-table">
                        <thead>
                          <tr>
                            <th>Notice Section</th>
                            <th>Trigger Works</th>
                            <th>Statutory Lead Time</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Section 1</td>
                            <td>Building new wall on or up to the boundary line</td>
                            <td>1 Month Notice</td>
                          </tr>
                          <tr>
                            <td>Section 2</td>
                            <td>Cutting into party wall, inserting RSJs, raising wall</td>
                            <td>2 Months Notice</td>
                          </tr>
                          <tr>
                            <td>Section 6 (3m)</td>
                            <td>Excavating deeper than neighbor within 3 meters</td>
                            <td>1 Month Notice</td>
                          </tr>
                          <tr>
                            <td>Section 6 (6m)</td>
                            <td>Deep piling/excavations within 6m (45° line of plane)</td>
                            <td>1 Month Notice</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="service-metrics-row">
                    <div class="metric-cell">
                      <strong>Notice Period</strong>
                      <span>1 to 2 Months Statutory Notice</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Governing Law</strong>
                      <span>Party Wall etc. Act 1996</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Coverage</strong>
                      <span>South Wales, Bristol &amp; London</span>
                    </div>
                  </div>

                  <div class="tab-actions">
                    <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator?service=party-wall')); ?>">
                      <span>Calculate Party Wall Fees</span>
                      <span class="calc-pill-time">60s</span>
                      <i>↗</i>
                    </a>
                    <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/resources')); ?>">View Party Wall Guidance</a>
                  </div>
                </div>

                <div class="tab-visual-column">
                  <div class="tab-visual">
                    <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1000&q=80" alt="Party Wall Survey and Structural Condition Audit" loading="lazy">
                  </div>
                  <div class="callout-card">
                    <h4>Mandatory Statutory Hold Point</h4>
                    <p>Excavating within 3 meters of an adjoining owner's foundation requires service of a Section 6 notice. Starting work without statutory clearance risks immediate court injunctions.</p>
                  </div>
                  <div class="callout-card callout-card-dark">
                    <h4>Our Surveying Deliverables</h4>
                    <p>Legally Enforceable Party Wall Award · Time-Stamped Photographic Schedule of Condition · Surveyor Section 10 Determinations</p>
                  </div>
                </div>
              </div>
            </article>

            <!-- =========================================================
                 05. PROJECT & SITE MANAGEMENT (PMC/IPM)
                 ========================================================= -->
            <article class="tab-panel" id="panel-management" role="tabpanel">
              <div class="panel-inner-grid">
                <div class="tab-copy">
                  <span class="tab-kicker">Stage 05 · Procurement, JCT Administration &amp; Audits</span>
                  <h2>Project &amp; Site Management</h2>
                  <p class="lead-text">Rigorous on-site technical compliance and contract administration. We protect project budgets and ensure builders, fabricators, and trades execute strictly according to approved structural drawings and statutory standards.</p>
                  
                  <div class="service-detail-block">
                    <h3>Management Oversight Services</h3>
                    <ul class="tab-feature-list">
                      <li><strong>Contractor Vetting &amp; Tender Evaluation:</strong> Contractor insurance checks, track-record vetting, tender package pricing breakdown, and supplier verification.</li>
                      <li><strong>JCT Contract Administration:</strong> Administering JCT Minor Works and Homeowner contracts, handling interim payment certificates, change orders, and defect rectification.</li>
                      <li><strong>Site Inspections &amp; Engineering Audits:</strong> On-site hold-point sign-offs for foundation trenches, rebar layout, steel frame bolt torquing, and padstone bearing.</li>
                      <li><strong>Building Control Liaison:</strong> Managing statutory council milestones for drainage air pressure tests, cavity wall thermal barriers (Part L), and fire protection (Part B).</li>
                    </ul>
                  </div>

                  <div class="service-detail-block">
                    <h3>Contract Administration &amp; On-Site Milestones</h3>
                    <ol class="tab-step-list">
                      <li>
                        <strong>Tender Review &amp; Scope Harmonization</strong>
                        <span>Aligning contractor bills of quantities (BoQ) with structural engineering and architectural drawings to eliminate unexpected variations.</span>
                      </li>
                      <li>
                        <strong>Interim Valuation Audits</strong>
                        <span>Certifying only the work completed on site before issuing payment certificates, protecting client funds against contractor abandonment or insolvency.</span>
                      </li>
                      <li>
                        <strong>Practical Completion &amp; Snagging</strong>
                        <span>Rigorous pre-handover defect identification, managing the defects liability period (DLP) and final retention release upon total sign-off.</span>
                      </li>
                    </ol>
                  </div>

                  <div class="service-detail-block">
                    <h3>Standard JCT Milestone Verification Schedule</h3>
                    <div class="specs-table-wrapper">
                      <table class="specs-table">
                        <thead>
                          <tr>
                            <th>Phase</th>
                            <th>On-Site Audit Check</th>
                            <th>Certification Output</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Substructure</td>
                            <td>Trench depth, firm subsoil, rebar cages, concrete cube tests</td>
                            <td>Interim Certificate 1</td>
                          </tr>
                          <tr>
                            <td>Superstructure</td>
                            <td>Steel bolt torque, padstone alignment, cavity wall ties</td>
                            <td>Interim Certificate 2</td>
                          </tr>
                          <tr>
                            <td>First Fix</td>
                            <td>Joist trimmers, fire stopping, acoustic batts</td>
                            <td>Interim Certificate 3</td>
                          </tr>
                          <tr>
                            <td>Practical Completion</td>
                            <td>Building Control Final Certificate, full snagging audit</td>
                            <td>Practical Completion Cert</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="service-metrics-row">
                    <div class="metric-cell">
                      <strong>Contract Forms</strong>
                      <span>JCT Standard &amp; Minor Works</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Inspection Protocol</strong>
                      <span>Scheduled Milestone Hold-Points</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Delivery Goal</strong>
                      <span>Zero-Dispute Final Handover</span>
                    </div>
                  </div>

                  <div class="tab-actions">
                    <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/contact?subject=Site+Management+Enquiry')); ?>">
                      <span>Request Site Manager</span>
                      <span class="calc-pill-time">Enquiry</span>
                      <i>↗</i>
                    </a>
                    <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/process')); ?>">Review 8-Step Workflow</a>
                  </div>
                </div>

                <div class="tab-visual-column">
                  <div class="tab-visual">
                    <img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1000&q=80" alt="Active Site Management and Construction Oversight" loading="lazy">
                  </div>
                  <div class="callout-card">
                    <h4>Independent Trade Verification</h4>
                    <p>Contractors build, but VPDL verifies. Having our chartered structural engineers audit critical steelwork and sub-base compaction prevents costly rework before concrete is poured.</p>
                  </div>
                  <div class="callout-card callout-card-dark">
                    <h4>What We Oversee on Site</h4>
                    <p>Substructure Trenches · Rebar Reinforcement Placement · Structural Steel Bolt Torquing · Part L Insulation Seals · Drainage Air Tests</p>
                  </div>
                </div>
              </div>
            </article>

            <!-- =========================================================
                 06. DEVELOPMENT CONSULTING & JV ADVISORY
                 ========================================================= -->
            <article class="tab-panel" id="panel-consulting" role="tabpanel">
              <div class="panel-inner-grid">
                <div class="tab-copy">
                  <span class="tab-kicker">Stage 06 · Asset Sourcing &amp; Commercial Structuring</span>
                  <h2>Development Consulting &amp; Joint Ventures</h2>
                  <p class="lead-text">Strategic advice for developers, investors, and landholders. We unlock land value, appraise conversion viability under permitted development, and structure profitable joint ventures.</p>
                  
                  <div class="service-detail-block">
                    <h3>Advisory &amp; Investment Services</h3>
                    <ul class="tab-feature-list">
                      <li><strong>Development Land &amp; Site Sourcing:</strong> Identifying off-market conversion opportunities, high-yield HMO assets, commercial Class MA conversion buildings, and brownfield plots.</li>
                      <li><strong>GDV &amp; Residual Feasibility Models:</strong> Detailed financial appraisals, gross development value (GDV) forecasting, build cost benchmarking, and exit yield calculations.</li>
                      <li><strong>50% Partner Programme:</strong> Strategic joint-venture structuring with property intermediaries, estate agents, and landholders offering up to 50% commission shares or equity splits.</li>
                      <li><strong>Disposal &amp; Acquisition Agency:</strong> Preparing investor data rooms, planning pack summaries, and negotiating asset sales across South Wales, Bristol, and London.</li>
                    </ul>
                  </div>

                  <div class="service-detail-block">
                    <h3>Investment Underwriting &amp; Commercial Delivery</h3>
                    <ol class="tab-step-list">
                      <li>
                        <strong>Residual Land Valuation (RLV)</strong>
                        <span>Deducting development costs, professional fees, contingency, and developer profit from forecasted GDV to establish land purchase viability.</span>
                      </li>
                      <li>
                        <strong>Planning Arbitrage Assessment</strong>
                        <span>Identifying commercial-to-residential Class MA or commercial-to-HMO conversion plays that bypass lengthy planning processes.</span>
                      </li>
                      <li>
                        <strong>Joint Venture Structuring</strong>
                        <span>Formulating SPVs, drafting private investor loan agreements, and coordinating transparent equity profit-sharing mechanics.</span>
                      </li>
                    </ol>
                  </div>

                  <div class="service-detail-block">
                    <h3>Commercial Asset Class Matrix</h3>
                    <div class="specs-table-wrapper">
                      <table class="specs-table">
                        <thead>
                          <tr>
                            <th>Asset Class</th>
                            <th>Target Yield</th>
                            <th>Value-Add Mechanism</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Class MA (Offices to C3)</td>
                            <td>12–16% ROI</td>
                            <td>Permitted development prior approval conversion</td>
                          </tr>
                          <tr>
                            <td>HMO Conversions (C4 / Sui Generis)</td>
                            <td>9–12% Net</td>
                            <td>En-suite additions &amp; high-density layouts</td>
                          </tr>
                          <tr>
                            <td>Airspace Development</td>
                            <td>20–25% Margin</td>
                            <td>Lightweight timber/steel vertical rooftop extensions</td>
                          </tr>
                          <tr>
                            <td>Brownfield Infill Plots</td>
                            <td>18–22% Margin</td>
                            <td>Full planning optimization for multi-unit schemes</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="service-metrics-row">
                    <div class="metric-cell">
                      <strong>Commission Share</strong>
                      <span class="text-brand-red-bold">Up to 50% on Joint Ventures</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Regional Focus</strong>
                      <span>Newport, Cardiff, Bristol &amp; London</span>
                    </div>
                    <div class="metric-cell">
                      <strong>Asset Classes</strong>
                      <span>Class MA, HMOs &amp; Multi-Unit</span>
                    </div>
                  </div>

                  <div class="tab-actions">
                    <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/contact?subject=Joint+Ventures')); ?>">
                      <span>Explore Partner Terms</span>
                      <span class="calc-pill-time">50%</span>
                      <i>↗</i>
                    </a>
                    <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/projects')); ?>">View Case Studies</a>
                  </div>
                </div>

                <div class="tab-visual-column">
                  <div class="tab-visual">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80" alt="Commercial Property Development Consulting" loading="lazy">
                  </div>
                  <div class="callout-card">
                    <h4>Strategic Introducer Model</h4>
                    <p>Estate agents, mortgage brokers, and property sourcers earn competitive referral fees or development equity shares when introducing viable UK conversion opportunities to VPDL.</p>
                  </div>
                  <div class="callout-card callout-card-dark">
                    <h4>Appraisal Documents Prepared</h4>
                    <p>Full Residual Valuation Models · GDV Projections · Local Yield Comparisons · Risk Registers · Exit Scenario Modeling</p>
                  </div>
                </div>
              </div>
            </article>

          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       03. TECHNICAL SPECIFICATIONS & TARIFF MATRIX
       ========================================================= -->
  <section class="services-tariffs-zone">
    <div class="container">
      <div class="section-head-centered" data-reveal>
        <div class="mono-tag">Pricing Transparency</div>
        <h2>INDICATIVE PROFESSIONAL <span class="text-brand-red">FEES &amp; TIMEFRAMES.</span></h2>
        <p>Transparent fee structures for individual professional disciplines and integrated multi-stage project packages across our regional service hubs.</p>
      </div>

      <div class="tariff-matrix-card" data-reveal>
        <div class="specs-table-wrapper">
          <table class="specs-table tariff-table">
            <thead>
              <tr>
                <th>Service Discipline</th>
                <th>Standard Deliverable Pack</th>
                <th>Average Turnaround</th>
                <th>Fee Baseline</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Structural Calculations</strong></td>
                <td>Individual beam/bearing or single wall removal</td>
                <td>3–5 Business Days</td>
                <td>From £295 + VAT</td>
              </tr>
              <tr>
                <td><strong>Full House Extension Engineering</strong></td>
                <td>Foundations, goalposts, steels, padstones, roof trimmers</td>
                <td>5–10 Business Days</td>
                <td>From £650 + VAT</td>
              </tr>
              <tr>
                <td><strong>Planning Submissions (Householder)</strong></td>
                <td>Full 2D CAD existing/proposed, DAS, location plans, LPA management</td>
                <td>2–3 Weeks</td>
                <td>From £850 + VAT</td>
              </tr>
              <tr>
                <td><strong>Class MA Prior Approval</strong></td>
                <td>Prior approval pack, transport statements, daylight checks</td>
                <td>3–4 Weeks</td>
                <td>From £1,950 + VAT</td>
              </tr>
              <tr>
                <td><strong>Party Wall Award (Single Wall)</strong></td>
                <td>Statutory notices, photographic schedule of condition, legal award</td>
                <td>2–4 Weeks</td>
                <td>From £750 + VAT</td>
              </tr>
              <tr>
                <td><strong>Combined Extension Package</strong></td>
                <td>Planning + Architectural BIM + Full Structural Engineering</td>
                <td>4–6 Weeks Complete</td>
                <td>From £1,750 + VAT (Save 25%)</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="tariff-card-foot">
          <small>* All fees subject to site complexity, localized boundary conditions, and LPA statutory fee requirements. Use our 60-second estimator for exact live pricing.</small>
          <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator')); ?>">
            <span>Calculate Your Project</span>
            <span class="calc-pill-time">Live</span>
            <i>↗</i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       04. EXPANDED PRACTICE FAQ SECTION
       ========================================================= -->
  <section class="services-faq-section">
    <div class="container">
      <div class="section-head-centered" data-reveal>
        <div class="mono-tag">Technical Answers</div>
        <h2>FREQUENTLY ASKED <span class="text-brand-red">QUESTIONS.</span></h2>
        <p>Clear, direct answers regarding statutory approvals, structural engineering sign-offs, and multidisciplinary delivery.</p>
      </div>

      <div class="faq-accordion-grid" data-reveal>
        <details class="faq-item">
          <summary>Why should I bundle planning, architecture, and structural engineering under one practice?</summary>
          <p>Traditional property projects hire separate architects and independent structural engineers. This often creates expensive communication gaps—architects draw designs that require complex, expensive steelwork that wasn't budgeted for. At VPDL, our architects design alongside our chartered structural engineers, ensuring that your drawings pass Building Control without redesign delays and saving up to 25% on combined consultant fees.</p>
        </details>

        <details class="faq-item">
          <summary>How quickly can I get structural calculations for a load-bearing wall or extension?</summary>
          <p>Our standard turnaround for domestic alterations (such as steel beams, chimney breast removals, bi-fold door openings, and dormer roof calculations) is typically 5 to 10 business days. Every package includes a comprehensive calculation booklet, load path summaries, and dimensioned connection details ready for immediate submission to your council or private approved inspector.</p>
        </details>

        <details class="faq-item">
          <summary>Do I need planning permission or can I use Permitted Development Rights?</summary>
          <p>Many residential extensions, loft conversions, and commercial Class MA conversions fall under Permitted Development rights, meaning you do not require a full planning application. However, you should secure a Lawful Development Certificate (LDC) or Prior Approval to legally verify that the works meet statutory rules. We assess your site's planning history and Article 4 constraints during our initial review to recommend the fastest approval route.</p>
        </details>

        <details class="faq-item">
          <summary>When does the Party Wall etc. Act 1996 apply to my project?</summary>
          <p>The Act applies whenever you intend to cut into a shared wall (such as inserting steel beams for a loft or extension), build on or up to the boundary line, or excavate foundations within 3 meters (or 6 meters for deep piles) of a neighboring structure. You must serve statutory notices at least 1 to 2 months prior to starting works. We prepare notices, conduct photographic condition audits, and agree formal Party Wall Awards.</p>
        </details>

        <details class="faq-item">
          <summary>What is the difference between Building Regulations and Planning Permission?</summary>
          <p>Planning Permission assesses how your proposed building looks, its impact on the local neighborhood, highways, and the environment. Building Regulations focus on structural safety, thermal efficiency, fire protection, and drainage. Even if your scheme does not require Planning Permission (e.g., under Permitted Development), it almost always requires Building Regulations approval before work commences.</p>
        </details>

        <details class="faq-item">
          <summary>How does the 50% Partner Programme operate for developers and introducers?</summary>
          <p>We work collaboratively with property sourcers, estate agents, land brokers, and private investors. When you bring an off-market commercial conversion, HMO opportunity, or brownfield site to VPDL, we provide the complete architectural, structural, and planning delivery, splitting up to 50% of agreed fees or joint-venture profits upon successful completion and exit.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- =========================================================
       05. INTER-SECTION CTA BANNER
       ========================================================= -->
  <section class="inter-section-cta-zone services-bottom-cta">
    <div class="container">
      <div class="inter-cta-banner" data-reveal>
        <div class="inter-cta-copy">
          <div class="mono-tag mb-8">Need Multiple Disciplines?</div>
          <h3>INTEGRATED MULTI-STAGE PACKAGES</h3>
          <p>Bundling architectural design, structural calculations, and planning permissions under one practice saves up to 25% on consultant fees and prevents cross-discipline discrepancies.</p>
        </div>
        <div class="inter-cta-actions">
          <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator')); ?>">
            <span>Calculate in 60s</span>
            <span class="calc-pill-time">Free</span>
            <i>↗</i>
          </a>
          <a class="btn-ghost-dark" href="tel:+443333445807">Call +44 (0) 3333 44 5807</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>