<?php
/**
 * Template Name: Projects
 * Template Post Type: page
 *
 * Projects Portfolio & Visual Gallery: VPDL
 * Description: Executive multidisciplinary project archive featuring category filters, project counter chips, technical datum styling, interactive visual lightbox gallery, and regional operations hub.
 *
 * @package VPDL_Theme
 */

get_header();
?>

  <main class="projects-page-wrapper">

    <!-- =========================================================
         01. ARCHITECTURAL HERO & METRIC STRIP
         ========================================================= -->
    <div class="projects-top-backdrop">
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
            <span class="current" aria-current="page">Projects &amp; Gallery</span>
          </nav>
        </div>
      </div>

      <section class="projects-hero centered-hero">
        <div class="container hero-container" data-reveal>
          <div class="hero-kicker-pill">
            <span class="kicker-dot"></span>
            <span>Multidisciplinary Project Delivery</span>
          </div>
          <h1>PROJECTS SHAPED <span class="highlight-brand">WITH RIGOUR.</span></h1>
          <p class="hero-lead">From complex residential alterations and high-density commercial conversions to industrial warehouses and high-yield property investment portfolios.</p>

          <div class="hero-stats-band">
            <div class="h-stat-item">
              <strong>£28M+</strong>
              <small>Delivered GDV</small>
            </div>
            <div class="h-stat-separator"></div>
            <div class="h-stat-item">
              <strong>100%</strong>
              <small>Building Control Clearance</small>
            </div>
            <div class="h-stat-separator"></div>
            <div class="h-stat-item">
              <strong>4 Regional Hubs</strong>
              <small>South Wales, Bristol, London, North</small>
            </div>
            <div class="h-stat-separator"></div>
            <div class="h-stat-item">
              <strong>RIBA 0–6</strong>
              <small>Full Lifecycle Coverage</small>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- =========================================================
         02. PORTFOLIO SHOWCASE & INTERACTIVE FILTER DECK
         ========================================================= -->
    <section class="container projects-portfolio-section">
      
      <div class="filter-deck-wrapper" data-reveal>
        <div class="filter-deck" role="toolbar" aria-label="<?php esc_attr_e('Project category filter', 'vpdl-theme'); ?>">
          <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">
            <span>All Projects</span>
            <span class="filter-count" id="count-all">6</span>
          </button>
          <button type="button" class="filter-btn" data-filter="residential" aria-pressed="false">
            <span>Residential</span>
            <span class="filter-count" id="count-residential">2</span>
          </button>
          <button type="button" class="filter-btn" data-filter="commercial" aria-pressed="false">
            <span>Commercial &amp; Fit-Out</span>
            <span class="filter-count" id="count-commercial">2</span>
          </button>
          <button type="button" class="filter-btn" data-filter="industrial" aria-pressed="false">
            <span>Industrial &amp; Logistics</span>
            <span class="filter-count" id="count-industrial">1</span>
          </button>
          <button type="button" class="filter-btn" data-filter="investment" aria-pressed="false">
            <span>Property Investment</span>
            <span class="filter-count" id="count-investment">1</span>
          </button>
        </div>
        <div class="filter-view-note">Showing verified case studies with engineering specifications</div>
      </div>

      <!-- Projects Grid -->
      <div class="projects-grid" id="projectsGrid" data-reveal>
        
        <!-- Project 1: House Extension (Bentry Road, UK) -->
        <article class="project-card" data-category="residential">
          <a href="<?php echo esc_url(add_query_arg('id', 'bentry-road', home_url('/project-single'))); ?>" class="project-card-img" aria-label="<?php esc_attr_e('View Bentry Road project details', 'vpdl-theme'); ?>">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="Bentry Road Residential Kitchen and Utility Extension" loading="lazy">
            <span class="project-card-badge">Residential Extension</span>
            <span class="project-card-uplift">+60% Footprint</span>
          </a>
          <div class="project-card-body">
            <div>
              <span class="project-card-discipline">RIBA Stage 4 · Building Control Sign-Off</span>
              <h3><a href="<?php echo esc_url(add_query_arg('id', 'bentry-road', home_url('/project-single'))); ?>">House Extension &amp; Garden Integration</a></h3>
              <p>House extension drawings for planning and building control up to RIBA Stage 4. Kitchen enlarged from 500 sq ft to 800 sq ft, incorporating a utility room, linked living area, and redesigned garden access.</p>
            </div>
            <div class="project-card-footer">
              <div class="project-location-meta">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>Bentry Road, UK</span>
              </div>
              <a class="project-card-link" href="<?php echo esc_url(add_query_arg('id', 'bentry-road', home_url('/project-single'))); ?>">View Case Study <i>→</i></a>
            </div>
          </div>
        </article>

        <!-- Project 2: Office Fit-out Design Extension (Hayes, UK) -->
        <article class="project-card" data-category="commercial">
          <a href="<?php echo esc_url(add_query_arg('id', 'hayes-fitout', home_url('/project-single'))); ?>" class="project-card-img" aria-label="<?php esc_attr_e('View Hayes Office Fit-Out project details', 'vpdl-theme'); ?>">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80" alt="Hayes Commercial Office Fit-Out and Spatial Design Extension" loading="lazy">
            <span class="project-card-badge">Commercial Fit-Out</span>
            <span class="project-card-uplift">140+ Workstations</span>
          </a>
          <div class="project-card-body">
            <div>
              <span class="project-card-discipline">Commercial Extension · Spatial Design</span>
              <h3><a href="<?php echo esc_url(add_query_arg('id', 'hayes-fitout', home_url('/project-single'))); ?>">Office Fit-Out Design &amp; Extension</a></h3>
              <p>Comprehensive layout reconfiguration creating expansive office space, modern client waiting area, board meeting rooms, employee breakout facilities, and health-focused circulation pathways.</p>
            </div>
            <div class="project-card-footer">
              <div class="project-location-meta">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>Hayes, UK</span>
              </div>
              <a class="project-card-link" href="<?php echo esc_url(add_query_arg('id', 'hayes-fitout', home_url('/project-single'))); ?>">View Case Study <i>→</i></a>
            </div>
          </div>
        </article>

        <!-- Project 3: Major Industrial Warehouse Design (Johor, Malaysia) -->
        <article class="project-card" data-category="industrial">
          <a href="<?php echo esc_url(add_query_arg('id', 'johor-warehouse', home_url('/project-single'))); ?>" class="project-card-img" aria-label="<?php esc_attr_e('View Johor Industrial Warehouse project details', 'vpdl-theme'); ?>">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80" alt="Johor Multi-Use Industrial Warehouse Facility Design" loading="lazy">
            <span class="project-card-badge">Industrial &amp; Logistics</span>
            <span class="project-card-uplift">120k sq ft Clear Span</span>
          </a>
          <div class="project-card-body">
            <div>
              <span class="project-card-discipline">Industrial Design · Logistics Layout</span>
              <h3><a href="<?php echo esc_url(add_query_arg('id', 'johor-warehouse', home_url('/project-single'))); ?>">Major Industrial Warehouse Complex</a></h3>
              <p>Multi-use industrial/office warehouse design delivering high-capacity logistics space, integrated administration suites, meeting hubs, staff facilities, and functional vehicular circulation.</p>
            </div>
            <div class="project-card-footer">
              <div class="project-location-meta">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>Johor, Malaysia</span>
              </div>
              <a class="project-card-link" href="<?php echo esc_url(add_query_arg('id', 'johor-warehouse', home_url('/project-single'))); ?>">View Case Study <i>→</i></a>
            </div>
          </div>
        </article>

        <!-- Project 4: Residential Multi-Storey Development (Dhaka, Bangladesh) -->
        <article class="project-card" data-category="residential">
          <a href="<?php echo esc_url(add_query_arg('id', 'dhaka-residential', home_url('/project-single'))); ?>" class="project-card-img" aria-label="<?php esc_attr_e('View Dhaka Residential Development project details', 'vpdl-theme'); ?>">
            <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80" alt="Dhaka Vertical Residential Development and Engineering Design" loading="lazy">
            <span class="project-card-badge">Vertical Development</span>
            <span class="project-card-uplift">700 → 1,800 sqm</span>
          </a>
          <div class="project-card-body">
            <div>
              <span class="project-card-discipline">Structural Design · Planning Stage</span>
              <h3><a href="<?php echo esc_url(add_query_arg('id', 'dhaka-residential', home_url('/project-single'))); ?>">Vertical Residential Development</a></h3>
              <p>Planning and structural engineering drawings for a major vertical residential extension, scaling total gross building area from 700 sqm up to 1,800 sqm with modern open-plan living and landscape integration.</p>
            </div>
            <div class="project-card-footer">
              <div class="project-location-meta">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>Dhaka, Bangladesh</span>
              </div>
              <a class="project-card-link" href="<?php echo esc_url(add_query_arg('id', 'dhaka-residential', home_url('/project-single'))); ?>">View Case Study <i>→</i></a>
            </div>
          </div>
        </article>

        <!-- Project 5: High-Yield Buy-to-Let Sourcing & Conversion (Newport / Bristol Hub) -->
        <article class="project-card" data-category="investment">
          <a href="<?php echo esc_url(add_query_arg('id', 'welsh-investment', home_url('/project-single'))); ?>" class="project-card-img" aria-label="<?php esc_attr_e('View Welsh Buy-to-Let Portfolio details', 'vpdl-theme'); ?>">
            <img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=1200&q=80" alt="UK Welsh Property Investment Portfolio" loading="lazy">
            <span class="project-card-badge">Property Investment</span>
            <span class="project-card-uplift">12.4% Net Yield</span>
          </a>
          <div class="project-card-body">
            <div>
              <span class="project-card-discipline">Acquisition · Turnkey Refurbishment</span>
              <h3><a href="<?php echo esc_url(add_query_arg('id', 'welsh-investment', home_url('/project-single'))); ?>">High-Yield Buy-to-Let Portfolio Scheme</a></h3>
              <p>End-to-end investment journey covering property acquisition, structural reconfiguration, building control certification, and full lettings onboarding across high-demand regional growth zones.</p>
            </div>
            <div class="project-card-footer">
              <div class="project-location-meta">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>Newport &amp; Bristol, UK</span>
              </div>
              <a class="project-card-link" href="<?php echo esc_url(add_query_arg('id', 'welsh-investment', home_url('/project-single'))); ?>">View Case Study <i>→</i></a>
            </div>
          </div>
        </article>

        <!-- Project 6: Commercial Class MA Conversion Scheme (Northern England) -->
        <article class="project-card" data-category="commercial">
          <a href="<?php echo esc_url(add_query_arg('id', 'northern-conversion', home_url('/project-single'))); ?>" class="project-card-img" aria-label="<?php esc_attr_e('View Northern England Conversion Scheme details', 'vpdl-theme'); ?>">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80" alt="Northern England Commercial Conversion" loading="lazy">
            <span class="project-card-badge">Commercial Conversion</span>
            <span class="project-card-uplift">Class MA 14 Units</span>
          </a>
          <div class="project-card-body">
            <div>
              <span class="project-card-discipline">Class MA · Development Consulting</span>
              <h3><a href="<?php echo esc_url(add_query_arg('id', 'northern-conversion', home_url('/project-single'))); ?>">Commercial to Multi-Unit Conversion</a></h3>
              <p>Development consulting, permitted development prior approval, structural beam engineering, and spatial optimization to repurpose an underutilised commercial asset into multi-unit residential accommodation.</p>
            </div>
            <div class="project-card-footer">
              <div class="project-location-meta">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>Northern England, UK</span>
              </div>
              <a class="project-card-link" href="<?php echo esc_url(add_query_arg('id', 'northern-conversion', home_url('/project-single'))); ?>">View Case Study <i>→</i></a>
            </div>
          </div>
        </article>

      </div>
    </section>

    <!-- =========================================================
         03. VISUAL GALLERY & LIGHTBOX ZOOM (Serves #gallery link)
         ========================================================= -->
    <section class="gallery-section" id="gallery">
      <div class="container">
        
        <div class="section-head-centered" data-reveal>
          <div class="mono-tag">Visual Archives</div>
          <h2>ARCHITECTURAL &amp; ENGINEERING <span class="text-brand-red">GALLERY.</span></h2>
          <p>Click any plate to inspect structural details, BIM working models, 3D renderings, and certified on-site milestones.</p>
        </div>

        <div class="gallery-grid" data-reveal>
          
          <figure class="gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="Bentry Road Exterior Elevation" data-lightbox-desc="3D Photorealistic Render & Structural Glazing Layout">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80" alt="Contemporary Residential Extension Exterior" loading="lazy">
            <div class="gallery-zoom-badge">⤢</div>
            <figcaption class="gallery-caption">
              <span class="gallery-tag">Residential BIM</span>
              <strong>Bentry Road Exterior Elevation</strong>
              <small>3D Visualization &amp; Glazing Layout</small>
            </figcaption>
          </figure>

          <figure class="gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="Eurocode 3 Structural Steel Rigour" data-lightbox-desc="Universal Column Moment Connection & Padstone Bearings">
            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80" alt="Universal Steel Beam Installation" loading="lazy">
            <div class="gallery-zoom-badge">⤢</div>
            <figcaption class="gallery-caption">
              <span class="gallery-tag">Structural Steel</span>
              <strong>Eurocode 3 Structural Steel Rigour</strong>
              <small>Padstone Bearings &amp; Moment Connections</small>
            </figcaption>
          </figure>

          <figure class="gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="Commercial Office Spatial Reconfiguration" data-lightbox-desc="Hayes Executive Boardroom & Acoustic Separation">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80" alt="Commercial Fit-Out Boardroom Layout" loading="lazy">
            <div class="gallery-zoom-badge">⤢</div>
            <figcaption class="gallery-caption">
              <span class="gallery-tag">Commercial Fit-Out</span>
              <strong>Commercial Office Spatial Reconfiguration</strong>
              <small>Hayes Boardroom &amp; Acoustic Partitions</small>
            </figcaption>
          </figure>

          <figure class="gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="Ground Bearing & Substructure Audit" data-lightbox-desc="Approved Document A Foundation Trench Inspection">
            <img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=900&q=80" alt="Substructure Excavation and Foundation Sign-Off" loading="lazy">
            <div class="gallery-zoom-badge">⤢</div>
            <figcaption class="gallery-caption">
              <span class="gallery-tag">Site Inspection</span>
              <strong>Ground Bearing &amp; Trench Audit</strong>
              <small>Approved Document A Pre-Pour Verification</small>
            </figcaption>
          </figure>

          <figure class="gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="BIM Modeling & Working Drawings" data-lightbox-desc="Building Regulations Full Plans Technical Specification">
            <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=900&q=80" alt="Architectural Plan Drafting and CAD Modeling" loading="lazy">
            <div class="gallery-zoom-badge">⤢</div>
            <figcaption class="gallery-caption">
              <span class="gallery-tag">Drafting Pack</span>
              <strong>BIM Modeling &amp; Working Drawings</strong>
              <small>Full Building Control Statutory Package</small>
            </figcaption>
          </figure>

          <figure class="gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="Commercial to Residential Repurposing" data-lightbox-desc="Class MA Prior Approval Multi-Unit Conversion Scheme">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=80" alt="Commercial Class MA Conversion Facade" loading="lazy">
            <div class="gallery-zoom-badge">⤢</div>
            <figcaption class="gallery-caption">
              <span class="gallery-tag">Class MA Conversion</span>
              <strong>Commercial to Residential Repurposing</strong>
              <small>Northern England Multi-Unit Scheme</small>
            </figcaption>
          </figure>

        </div>
      </div>
    </section>

    <!-- =========================================================
         04. GOOGLE MAP & REGIONAL PROJECT MANAGEMENT HUB
         ========================================================= -->
    <section class="management-map-section" id="management-map">
      <div class="container">
        
        <div class="management-map-deck" data-reveal>
          
          <div class="management-info-pane">
            <div>
              <div class="mono-tag mono-tag-red-tint">Regional Delivery</div>
              <h2>ON-SITE PROJECT MANAGEMENT &amp; COVERAGE</h2>
              <p>Our chartered engineers and project administrators oversee live schemes, coordinate with local Building Control officers, and audit critical structural bearings across our regional operational hubs.</p>

              <div class="hub-list">
                <div class="hub-item is-active" data-hub="newport">
                  <span class="hub-dot"></span>
                  <div class="hub-item-body">
                    <div class="hub-title-row">
                      <strong>South Wales &amp; Newport Hub</strong>
                      <span class="hub-status-pill">Active Lead Hub</span>
                    </div>
                    <small>Coverage: Newport, Cardiff, Caerphilly, Monmouthshire, Swansea</small>
                  </div>
                </div>

                <div class="hub-item" data-hub="bristol">
                  <span class="hub-dot"></span>
                  <div class="hub-item-body">
                    <div class="hub-title-row">
                      <strong>Bristol &amp; West of England Hub</strong>
                      <span class="hub-status-pill">Active Live Sites</span>
                    </div>
                    <small>Coverage: Clifton, Bedminster, Filton, Bath, North Somerset</small>
                  </div>
                </div>

                <div class="hub-item" data-hub="london">
                  <span class="hub-dot"></span>
                  <div class="hub-item-body">
                    <div class="hub-title-row">
                      <strong>Greater London &amp; Hayes Hub</strong>
                      <span class="hub-status-pill">Active Live Sites</span>
                    </div>
                    <small>Coverage: Hayes, Hillingdon, Ealing, Hounslow, West London</small>
                  </div>
                </div>

                <div class="hub-item" data-hub="north">
                  <span class="hub-dot"></span>
                  <div class="hub-item-body">
                    <div class="hub-title-row">
                      <strong>Northern England Regional Hub</strong>
                      <span class="hub-status-pill">Active Conversions</span>
                    </div>
                    <small>Coverage: Leeds, Manchester, Sheffield commercial Class MA conversions</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="hub-pane-actions">
              <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator')); ?>">
                <span>Calculate Project in 60s</span>
                <span class="calc-pill-time">Free</span>
                <i>↗</i>
              </a>
              <a class="btn-ghost-dark" href="<?php echo esc_url(home_url('/consultation')); ?>">Book Site Inspection</a>
            </div>
          </div>

          <!-- Embedded Map View Container -->
          <div class="management-map-frame">
            <iframe 
              id="regionalMapIframe"
              class="regional-map-iframe"
              title="<?php esc_attr_e('VPDL Regional Project Management Coverage Map', 'vpdl-theme'); ?>"
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.4734005888!2d-3.0805569!3d51.5877429!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4871e44fefb4d7f5%3A0x6b9d62d2948bc8c4!2sNewport%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000000!5m2!1sen!2suk"
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>

        <!-- Bottom Feasibility Prompt Ribbon -->
        <div class="field-equal-footer mt-45" data-reveal>
          <div class="field-equal-footer-left">
            <span class="start-badge">START</span>
            <div>
              <strong class="projects-footer-title">Have a Site Requiring Engineering or Management Oversight?</strong>
              <small class="projects-footer-desc">Arrange a preliminary feasibility audit and structural review with our practice directors free of charge.</small>
            </div>
          </div>
          <a class="btn-brand-submit" href="<?php echo esc_url(home_url('/consultation')); ?>">
            <span>Book Free Consultation</span>
            <i aria-hidden="true">↗</i>
          </a>
        </div>

      </div>
    </section>

    <!-- =========================================================
         05. FULL-SCREEN LIGHTBOX MODAL
         ========================================================= -->
    <div class="gallery-lightbox-modal" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Visual Gallery Lightbox', 'vpdl-theme'); ?>">
      <div class="gallery-lightbox-box">
        <button type="button" class="lightbox-close-btn" id="closeGalleryLightboxBtn" aria-label="<?php esc_attr_e('Close image viewer', 'vpdl-theme'); ?>">&times;</button>
        <img id="lightboxImage" src="" alt="<?php esc_attr_e('Zoomed Technical Specification Plate', 'vpdl-theme'); ?>">
        <div class="lightbox-caption-card">
          <strong id="lightboxTitle"></strong>
          <small id="lightboxDesc"></small>
        </div>
      </div>
    </div>

  </main>

<?php get_footer(); ?>