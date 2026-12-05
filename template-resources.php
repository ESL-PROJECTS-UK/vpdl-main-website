<?php
/**
 * Template Name: Resources
 * Template Post Type: page
 *
 * Technical Project Guidelines & Statutory Directory.
 * Practice: Volume Planning and Developments Ltd (VPDL).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_calc_base_url     = home_url( '/quote-calculator' );
$vpdl_calc_planning_url = add_query_arg( array( 'service' => 'planning' ), $vpdl_calc_base_url );
$vpdl_calc_pw_url       = add_query_arg( array( 'service' => 'party-wall' ), $vpdl_calc_base_url );
$vpdl_consult_url       = home_url( '/consultation' );

get_header();
?>

<main class="guidelines-page-wrapper">

	<!-- =========================================================
	     1. ARCHITECTURAL DATUM HERO
	     ========================================================= -->
	<div class="guidelines-top-backdrop">
		<div class="blueprint-grid-overlay" aria-hidden="true"></div>

		<div class="breadcrumb-section">
			<div class="container breadcrumb-container">
				<nav class="breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
							<polyline points="9 22 9 12 15 12 15 22"></polyline>
						</svg>
						<?php esc_html_e( 'Practice', 'vpdl-theme' ); ?>
					</a>
					<span class="separator" aria-hidden="true">/</span>
					<span class="current" aria-current="page"><?php esc_html_e( 'Technical Guidelines', 'vpdl-theme' ); ?></span>
				</nav>
			</div>
		</div>

		<section class="guidelines-hero centered-hero">
			<div class="container hero-container" data-reveal>
				<div class="hero-kicker-pill">
					<span class="kicker-dot" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Statutory Framework · UK Building Law 2026 Edition', 'vpdl-theme' ); ?></span>
				</div>
				<h1>
					<?php
					echo wp_kses(
						__( 'PROJECT GUIDELINES. <span class="highlight-brand">STATUTORY CERTAINTY.</span>', 'vpdl-theme' ),
						array( 'span' => array( 'class' => array() ) )
					);
					?>
				</h1>
				<p class="hero-lead"><?php esc_html_e( 'An authoritative technical reference on town planning orders, Approved Documents, and statutory boundary rights. Written by chartered engineers to de-risk acquisitions, extensions, and commercial conversions.', 'vpdl-theme' ); ?></p>

				<!-- Fast Executive Stat Badges -->
				<div class="hero-stats-band">
					<div class="h-stat-item">
						<strong><?php esc_html_e( '56 Days', 'vpdl-theme' ); ?></strong>
						<small><?php esc_html_e( 'Class MA Prior Approval Window', 'vpdl-theme' ); ?></small>
					</div>
					<div class="h-stat-separator" aria-hidden="true"></div>
					<div class="h-stat-item">
						<strong><?php esc_html_e( '16 Codes', 'vpdl-theme' ); ?></strong>
						<small><?php esc_html_e( 'Approved Documents (A–S)', 'vpdl-theme' ); ?></small>
					</div>
					<div class="h-stat-separator" aria-hidden="true"></div>
					<div class="h-stat-item">
						<strong><?php esc_html_e( '1–2 Months', 'vpdl-theme' ); ?></strong>
						<small><?php esc_html_e( 'Party Wall Notice Protocol', 'vpdl-theme' ); ?></small>
					</div>
					<div class="h-stat-separator" aria-hidden="true"></div>
					<div class="h-stat-item">
						<strong><?php esc_html_e( '100%', 'vpdl-theme' ); ?></strong>
						<small><?php esc_html_e( 'Statutory Compliance Guarantee', 'vpdl-theme' ); ?></small>
					</div>
				</div>
			</div>
		</section>
	</div>

	<!-- =========================================================
	     02. STICKY IN-PAGE SUB-NAVIGATION DOCK
	     ========================================================= -->
	<nav class="guidelines-subnav" id="guidelineNav" aria-label="<?php esc_attr_e( 'Guidelines jump links', 'vpdl-theme' ); ?>">
		<div class="container guidelines-subnav-inner">
			<a class="subnav-chip active" href="#permitted-development">
				<span class="chip-num">01</span> <?php esc_html_e( 'Permitted Development', 'vpdl-theme' ); ?>
			</a>
			<a class="subnav-chip" href="#building-regulations">
				<span class="chip-num">02</span> <?php esc_html_e( 'Building Regulations', 'vpdl-theme' ); ?>
			</a>
			<a class="subnav-chip" href="#party-wall">
				<span class="chip-num">03</span> <?php esc_html_e( 'Party Wall Act 1996', 'vpdl-theme' ); ?>
			</a>
			<a class="subnav-chip" href="#workflow">
				<span class="chip-num">04</span> <?php esc_html_e( '8-Step Delivery Workflow', 'vpdl-theme' ); ?>
			</a>
			<a class="subnav-cta-btn" href="<?php echo esc_url( $vpdl_calc_base_url ); ?>">
				<span><?php esc_html_e( 'Calculate Project in 60s', 'vpdl-theme' ); ?></span> <i aria-hidden="true">↗</i>
			</a>
		</div>
	</nav>

	<!-- =========================================================
	     03. SECTION 1: PERMITTED DEVELOPMENT (Bento Layout)
	     ========================================================= -->
	<section class="guideline-block" id="permitted-development">
		<div class="container">

			<div class="section-title-wrap" data-reveal>
				<span class="section-kicker"><?php esc_html_e( 'Town & Country Planning (GPDO)', 'vpdl-theme' ); ?></span>
				<h2><?php esc_html_e( '01. PERMITTED DEVELOPMENT RIGHTS (PDR)', 'vpdl-theme' ); ?></h2>
				<p><?php esc_html_e( 'Execute conversions and residential expansions without full planning permission. All allowances require adherence to statutory limits and formal verification.', 'vpdl-theme' ); ?></p>
			</div>

			<!-- Bento Grid Layout -->
			<div class="bento-grid" data-reveal>

				<!-- Bento Big Card: Class MA Commercial to Residential -->
				<div class="bento-card bento-span-2 bento-card-featured">
					<div class="bento-badge-row">
						<span class="tag-accent"><?php esc_html_e( 'Class MA', 'vpdl-theme' ); ?></span>
						<span class="tag-neutral"><?php esc_html_e( 'Use Class E → Residential (C3)', 'vpdl-theme' ); ?></span>
					</div>
					<h3><?php esc_html_e( 'Commercial-to-Residential Prior Approval', 'vpdl-theme' ); ?></h3>
					<p class="bento-lead"><?php esc_html_e( 'Allows conversion of offices, retail units, and commercial premises into residential flats under a streamlined 56-day statutory determination period.', 'vpdl-theme' ); ?></p>

					<div class="bento-specs-matrix">
						<div class="bento-spec-cell">
							<span class="spec-label"><?php esc_html_e( 'Vacancy Threshold', 'vpdl-theme' ); ?></span>
							<strong class="spec-value"><?php esc_html_e( '3 Continuous Months', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Must be demonstrably vacant prior to application', 'vpdl-theme' ); ?></small>
						</div>
						<div class="bento-spec-cell">
							<span class="spec-label"><?php esc_html_e( 'Prior Use Record', 'vpdl-theme' ); ?></span>
							<strong class="spec-value"><?php esc_html_e( '2 Years Minimum', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Continuous commercial (Class E) operation', 'vpdl-theme' ); ?></small>
						</div>
						<div class="bento-spec-cell">
							<span class="spec-label"><?php esc_html_e( 'Floor Area Cap', 'vpdl-theme' ); ?></span>
							<strong class="spec-value"><?php esc_html_e( '1,500 sq m', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Maximum cumulative floor space per scheme', 'vpdl-theme' ); ?></small>
						</div>
						<div class="bento-spec-cell">
							<span class="spec-label"><?php esc_html_e( 'Habitable Light', 'vpdl-theme' ); ?></span>
							<strong class="spec-value"><?php esc_html_e( 'Mandatory Standard', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Daylight/sunlight to all living & bedroom spaces', 'vpdl-theme' ); ?></small>
						</div>
					</div>

					<div class="bento-callout-strip">
						<span class="strip-icon" aria-hidden="true">!</span>
						<p>
							<?php
							echo wp_kses(
								__( '<strong>Critical Constraint:</strong> Areas designated under an Article 4 Direction require a standard Full Planning Application. Our directors review council registers prior to acquisition.', 'vpdl-theme' ),
								array( 'strong' => array() )
							);
							?>
						</p>
					</div>
				</div>

				<!-- Bento Card: Lawful Development Certificate -->
				<div class="bento-card bento-card-light">
					<div class="bento-badge-row">
						<span class="tag-neutral"><?php esc_html_e( 'Sections 191 & 192', 'vpdl-theme' ); ?></span>
					</div>
					<h3><?php esc_html_e( 'Lawful Development Certificate', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'The definitive legal certificate proving that an existing or proposed alteration does not require planning permission. Vital for future remortgages and buyer conveyancing.', 'vpdl-theme' ); ?></p>
					<ul class="clean-bullet-list">
						<li><?php esc_html_e( 'Immunity against council enforcement notices', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Conclusive proof for RICS mortgage valuation', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( '8-week statutory council determination cycle', 'vpdl-theme' ); ?></li>
					</ul>
					<a class="btn-ghost-dark mt-14" href="<?php echo esc_url( $vpdl_calc_planning_url ); ?>"><?php esc_html_e( 'Check Certificate Fees →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Bento Card: Residential Extensions (Class A) -->
				<div class="bento-card">
					<div class="bento-badge-row">
						<span class="tag-neutral"><?php esc_html_e( 'Class A Domestic', 'vpdl-theme' ); ?></span>
					</div>
					<h3><?php esc_html_e( 'Rear Extensions & Depth Limits', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Statutory boundary allowances for single-storey home enlargements:', 'vpdl-theme' ); ?></p>
					<div class="micro-stat-row">
						<div class="m-stat">
							<strong><?php esc_html_e( '4.0m', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Standard Attached', 'vpdl-theme' ); ?></small>
						</div>
						<div class="m-stat">
							<strong><?php esc_html_e( '8.0m', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Prior Approval Scheme', 'vpdl-theme' ); ?></small>
						</div>
						<div class="m-stat">
							<strong><?php esc_html_e( '4.0m', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Max Eaves Height', 'vpdl-theme' ); ?></small>
						</div>
					</div>
				</div>

				<!-- Bento Card: Loft Conversions (Class B/C) -->
				<div class="bento-card">
					<div class="bento-badge-row">
						<span class="tag-neutral"><?php esc_html_e( 'Class B Roofspace', 'vpdl-theme' ); ?></span>
					</div>
					<h3><?php esc_html_e( 'Dormer Volume Allowances', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Roof alterations and dormer additions without raising ridge heights:', 'vpdl-theme' ); ?></p>
					<div class="micro-stat-row">
						<div class="m-stat">
							<strong><?php esc_html_e( '40 m³', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Terraced Dwellings', 'vpdl-theme' ); ?></small>
						</div>
						<div class="m-stat">
							<strong><?php esc_html_e( '50 m³', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Semi & Detached', 'vpdl-theme' ); ?></small>
						</div>
						<div class="m-stat">
							<strong><?php esc_html_e( '0.2m', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Min Eaves Setback', 'vpdl-theme' ); ?></small>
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
				<span class="section-kicker"><?php esc_html_e( 'Approved Documents Matrix', 'vpdl-theme' ); ?></span>
				<h2><?php esc_html_e( '02. UK BUILDING REGULATIONS COMPLIANCE', 'vpdl-theme' ); ?></h2>
				<p><?php esc_html_e( 'Every structural alteration, habitable conversion, and commercial fit-out must adhere to the Building Act 1984. Below is our practice checklist for technical clearance.', 'vpdl-theme' ); ?></p>
			</div>

			<!-- Approved Documents Grid -->
			<div class="reg-matrix-grid" data-reveal>

				<div class="reg-card">
					<div class="reg-code-pill"><?php esc_html_e( 'Part A', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Structural Stability', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Ground-bearing foundations, strip trenches, concrete pads, and Eurocode 3 steel beam design under static and dynamic loads.', 'vpdl-theme' ); ?></p>
					<div class="reg-card-meta"><?php esc_html_e( 'Span / 360 Deflection Limit', 'vpdl-theme' ); ?></div>
				</div>

				<div class="reg-card">
					<div class="reg-code-pill"><?php esc_html_e( 'Part B', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Fire Safety', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Safe escape routes, 30-minute fire compartmentation (FD30), mains-interlinked alarms, and structural intumescent coatings.', 'vpdl-theme' ); ?></p>
					<div class="reg-card-meta"><?php esc_html_e( '30–60 Min Fire Resistance', 'vpdl-theme' ); ?></div>
				</div>

				<div class="reg-card">
					<div class="reg-code-pill"><?php esc_html_e( 'Part E', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Resistance to Sound', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Acoustic insulation build-ups preventing impact and airborne sound transmission between separating domestic walls and floors.', 'vpdl-theme' ); ?></p>
					<div class="reg-card-meta"><?php esc_html_e( 'Min. 43–45 dB Reduction', 'vpdl-theme' ); ?></div>
				</div>

				<div class="reg-card">
					<div class="reg-code-pill"><?php esc_html_e( 'Part K', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Protection from Falling', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Staircase pitch tolerances, minimum 2.0-meter headroom clearances, balustrade guarding heights, and step rise calculations.', 'vpdl-theme' ); ?></p>
					<div class="reg-card-meta"><?php esc_html_e( 'Max. 42° Stair Pitch', 'vpdl-theme' ); ?></div>
				</div>

				<div class="reg-card">
					<div class="reg-code-pill"><?php esc_html_e( 'Part L', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Conservation of Fuel & Power', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Thermal insulation specs, strict U-value limits on fabric elements, thermal bridging details, and whole-house SAP calculations.', 'vpdl-theme' ); ?></p>
					<div class="reg-card-meta"><?php esc_html_e( 'U-Values: 0.18 Roof / 0.18 Wall', 'vpdl-theme' ); ?></div>
				</div>

				<div class="reg-card">
					<div class="reg-code-pill"><?php esc_html_e( 'Part M', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Access to Buildings', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Level step-free entrance thresholds, door clear-opening widths, ground-floor WC provisions, and accessible circulation paths.', 'vpdl-theme' ); ?></p>
					<div class="reg-card-meta"><?php esc_html_e( 'DDA & Step-Free Access', 'vpdl-theme' ); ?></div>
				</div>

				<div class="reg-card">
					<div class="reg-code-pill"><?php esc_html_e( 'Part O', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Overheating Mitigation', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Dynamic thermal modeling for residential properties, calculating glazing ratios, solar gain limits, and natural purge ventilation.', 'vpdl-theme' ); ?></p>
					<div class="reg-card-meta"><?php esc_html_e( 'Solar G-Value Audits', 'vpdl-theme' ); ?></div>
				</div>

				<div class="reg-card">
					<div class="reg-code-pill"><?php esc_html_e( 'Part P', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Electrical Safety', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Certified electrical circuit design, consumer unit isolation, earthing bonding, and Part P certified sign-off documentation.', 'vpdl-theme' ); ?></p>
					<div class="reg-card-meta"><?php esc_html_e( 'BS 7671 18th Edition', 'vpdl-theme' ); ?></div>
				</div>

			</div>

			<!-- Comparative Authority Selector -->
			<div class="dual-authority-banner" data-reveal>
				<div class="authority-side">
					<div class="auth-tag"><?php esc_html_e( 'Route A', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Local Authority Building Control (LABC)', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Administered directly by council officers. We prepare Full Plans submissions, schedule mandatory site hold-point audits, and secure the final Local Authority Completion Certificate.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="auth-divider" aria-hidden="true"></div>
				<div class="authority-side">
					<div class="auth-tag auth-tag-red"><?php esc_html_e( 'Route B', 'vpdl-theme' ); ?></div>
					<h4><?php esc_html_e( 'Private Approved Inspectors (RBI)', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Privately licensed registered building control approvers. Offers accelerated plan checking (typically 5–7 business days) and commercial scheduling flexibility for rapid on-site inspections.', 'vpdl-theme' ); ?></p>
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
				<span class="section-kicker"><?php esc_html_e( 'Statutory Boundary Law', 'vpdl-theme' ); ?></span>
				<h2><?php esc_html_e( '03. PARTY WALL ETC. ACT 1996 PROCEDURES', 'vpdl-theme' ); ?></h2>
				<p><?php esc_html_e( 'A legally binding statutory procedure to protect building owners and adjoining neighbors during structural works, avoiding costly court injunctions.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="party-wall-split" data-reveal>

				<!-- Left: Statutory Notice Types -->
				<div class="notices-timeline-column">

					<div class="notice-card-interactive">
						<div class="notice-index-badge"><?php esc_html_e( 'Section 1', 'vpdl-theme' ); ?></div>
						<div class="notice-content">
							<div class="notice-title-row">
								<h4><?php esc_html_e( 'Line of Junction Notice', 'vpdl-theme' ); ?></h4>
								<span class="notice-time-pill"><?php esc_html_e( '1 Month Notice', 'vpdl-theme' ); ?></span>
							</div>
							<p><?php esc_html_e( 'Served when constructing a new wall directly astride the boundary line or building up to the boundary on your own land.', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<div class="notice-card-interactive">
						<div class="notice-index-badge"><?php esc_html_e( 'Section 2', 'vpdl-theme' ); ?></div>
						<div class="notice-content">
							<div class="notice-title-row">
								<h4><?php esc_html_e( 'Party Structure Notice', 'vpdl-theme' ); ?></h4>
								<span class="notice-time-pill"><?php esc_html_e( '2 Months Notice', 'vpdl-theme' ); ?></span>
							</div>
							<p><?php esc_html_e( 'Mandatory when cutting into a shared party wall to insert steel universal beams (RSJs), removing internal chimney breasts, or underpinning party walls.', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<div class="notice-card-interactive">
						<div class="notice-index-badge"><?php esc_html_e( 'Section 6', 'vpdl-theme' ); ?></div>
						<div class="notice-content">
							<div class="notice-title-row">
								<h4><?php esc_html_e( 'Adjacent Excavation Notice', 'vpdl-theme' ); ?></h4>
								<span class="notice-time-pill"><?php esc_html_e( '1 Month Notice', 'vpdl-theme' ); ?></span>
							</div>
							<p><?php esc_html_e( 'Required when excavating foundations deeper than neighboring footings within 3 meters, or within 6 meters where a 45° angle plane is met.', 'vpdl-theme' ); ?></p>
						</div>
					</div>

				</div>

				<!-- Right: Legal Protocol & Schedule of Condition Box -->
				<div class="party-wall-aside">
					<div class="aside-framed-box">
						<div class="mono-tag mb-10"><?php esc_html_e( 'Essential Safeguard', 'vpdl-theme' ); ?></div>
						<h3><?php esc_html_e( 'Schedule of Condition Survey', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Before construction begins, our party wall surveyors conduct a rigorous photographic and written audit of all adjoining properties. Every existing hairline crack is cataloged to prevent spurious damage claims during construction.', 'vpdl-theme' ); ?></p>

						<div class="aside-feature-checklist">
							<div class="afc-item">
								<span class="afc-check" aria-hidden="true">✓</span>
								<span><?php esc_html_e( 'Pre-commencement high-resolution photographic index', 'vpdl-theme' ); ?></span>
							</div>
							<div class="afc-item">
								<span class="afc-check" aria-hidden="true">✓</span>
								<span><?php esc_html_e( 'Legally binding Section 10 Party Wall Award drafting', 'vpdl-theme' ); ?></span>
							</div>
							<div class="afc-item">
								<span class="afc-check" aria-hidden="true">✓</span>
								<span><?php esc_html_e( 'Agreed Surveyor or Building Owner Surveyor representation', 'vpdl-theme' ); ?></span>
							</div>
						</div>

						<div class="aside-btn-wrap">
							<a class="btn-calc-fast w-100 justify-center" href="<?php echo esc_url( $vpdl_calc_pw_url ); ?>">
								<span><?php esc_html_e( 'Calculate Party Wall Fees', 'vpdl-theme' ); ?></span>
								<span class="calc-pill-time"><?php esc_html_e( '60s', 'vpdl-theme' ); ?></span>
								<i aria-hidden="true">↗</i>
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
				<span class="section-kicker"><?php esc_html_e( 'Delivery Framework', 'vpdl-theme' ); ?></span>
				<h2><?php esc_html_e( '04. OUR 8-STEP PROJECT WORKFLOW', 'vpdl-theme' ); ?></h2>
				<p><?php esc_html_e( 'A disciplined, multidisciplinary engineering roadmap taking projects from initial measured laser survey through to final Building Control sign-off.', 'vpdl-theme' ); ?></p>
			</div>

			<!-- 8-Step Interactive Timeline Deck -->
			<div class="timeline-deck" data-reveal>

				<div class="timeline-card">
					<div class="t-card-num">01</div>
					<h4><?php esc_html_e( 'Laser Measured Survey', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Millimeter-accurate 3D point-cloud and laser surveying documenting internal floor plates, ceiling joist levels, and exterior elevations.', 'vpdl-theme' ); ?></p>
					<span class="t-card-stage"><?php esc_html_e( 'RIBA Stage 0–1', 'vpdl-theme' ); ?></span>
				</div>

				<div class="timeline-card">
					<div class="t-card-num">02</div>
					<h4><?php esc_html_e( 'Architectural BIM Concepts', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( '2D layouts, spatial flow modeling, and photorealistic 3D external visualizations to explore options with clients and stakeholders.', 'vpdl-theme' ); ?></p>
					<span class="t-card-stage"><?php esc_html_e( 'RIBA Stage 2', 'vpdl-theme' ); ?></span>
				</div>

				<div class="timeline-card">
					<div class="t-card-num">03</div>
					<h4><?php esc_html_e( 'Planning Submissions', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Drafting formal submission packs, Design & Access Statements, and managing LPA case officer negotiations through to determination.', 'vpdl-theme' ); ?></p>
					<span class="t-card-stage"><?php esc_html_e( 'RIBA Stage 3', 'vpdl-theme' ); ?></span>
				</div>

				<div class="timeline-card">
					<div class="t-card-num">04</div>
					<h4><?php esc_html_e( 'Party Wall Notices', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Serving statutory Section 1, 2, and 6 notices to adjoining owners and publishing legally binding Party Wall Awards.', 'vpdl-theme' ); ?></p>
					<span class="t-card-stage"><?php esc_html_e( 'Statutory Act', 'vpdl-theme' ); ?></span>
				</div>

				<div class="timeline-card">
					<div class="t-card-num">05</div>
					<h4><?php esc_html_e( 'Eurocode Calculations', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Comprehensive calculations for steel universal beams, moment plates, foundation trenches, and timber trimmers under Eurocodes.', 'vpdl-theme' ); ?></p>
					<span class="t-card-stage"><?php esc_html_e( 'RIBA Stage 4', 'vpdl-theme' ); ?></span>
				</div>

				<div class="timeline-card">
					<div class="t-card-num">06</div>
					<h4><?php esc_html_e( 'Building Control Sign-Off', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Coordinating architectural and structural packages to clear Approved Documents Part A through P with LABC or private inspectors.', 'vpdl-theme' ); ?></p>
					<span class="t-card-stage"><?php esc_html_e( 'Statutory Approval', 'vpdl-theme' ); ?></span>
				</div>

				<div class="timeline-card">
					<div class="t-card-num">07</div>
					<h4><?php esc_html_e( 'Tender Procurement & JCT', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Preparing contractor tender packages, auditing contractor insurance and references, and drafting JCT Minor Works contracts.', 'vpdl-theme' ); ?></p>
					<span class="t-card-stage"><?php esc_html_e( 'RIBA Stage 5', 'vpdl-theme' ); ?></span>
				</div>

				<div class="timeline-card">
					<div class="t-card-num">08</div>
					<h4><?php esc_html_e( 'Site Milestone Audits', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Chartered engineers inspect and certify foundation trenches, steel frame bolt torquing, and padstone alignments prior to concrete pours.', 'vpdl-theme' ); ?></p>
					<span class="t-card-stage"><?php esc_html_e( 'RIBA Stage 6', 'vpdl-theme' ); ?></span>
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
					<div class="mono-tag mb-8"><?php esc_html_e( 'Instant Cost Breakdown', 'vpdl-theme' ); ?></div>
					<h3><?php esc_html_e( 'CHECK STATUTORY & ENGINEERING FEES IN 60 SECONDS', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Select your property type, extension parameters, and required disciplines to get an itemized professional fee estimate instantly.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="inter-cta-actions">
					<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_base_url ); ?>">
						<span><?php esc_html_e( 'Calculate in 60s', 'vpdl-theme' ); ?></span>
						<span class="calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
					<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_consult_url ); ?>"><?php esc_html_e( 'Book Free Consultation', 'vpdl-theme' ); ?></a>
				</div>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>