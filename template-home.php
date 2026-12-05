<?php
/**
 * Template Name: Home
 * Template Post Type: page
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_phone_display = '+44 (0) 3333 44 5807';
$vpdl_phone_link    = 'tel:+443333445807';
$vpdl_calc_url      = home_url( '/quote-calculator' );
$vpdl_consult_url   = home_url( '/consultation' );
$vpdl_case_url      = add_query_arg( array( 'id' => 'bentry-road' ), home_url( '/project-single' ) );
$vpdl_site_req_url  = add_query_arg( array( 'subject' => 'Site Inspection Booking' ), home_url( '/contact' ) );

get_header();
?>

<main class="homepage-wrapper">
	<!-- =========================================================
	1. HERO SECTION
	========================================================= -->
	<div class="hero-top-backdrop">
		<div class="blueprint-grid-overlay" aria-hidden="true"></div>

		<section class="hero" id="home">
			<div class="container">
				<div class="hero-grid" data-reveal>
					<div class="hero-copy-column">
						<div class="hero-kicker-pill">
							<span class="kicker-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Planning · Architecture · Structural Engineering · Management', 'vpdl-theme' ); ?></span>
						</div>
						<h1 class="hero-title">
							<?php
							echo wp_kses(
								__( 'BUILDING <span class="highlight-brand">BETTER PLACES</span> FROM THE START.', 'vpdl-theme' ),
								array( 'span' => array( 'class' => array() ) )
							);
							?>
						</h1>
						<p class="hero-lead"><?php esc_html_e( 'From statutory town planning permissions and architectural BIM modeling to Eurocode structural calculations, site supervision, and property investments. VPDL delivers integrated multi-stage certainty across South Wales, Bristol, London, and Northern England.', 'vpdl-theme' ); ?></p>

						<div class="hero-actions">
							<a class="btn-calc-fast hero-calc-btn" href="<?php echo esc_url( $vpdl_calc_url ); ?>">
								<span><?php esc_html_e( 'Calculate in 60s', 'vpdl-theme' ); ?></span>
								<span class="calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
								<i aria-hidden="true">↗</i>
							</a>
							<a class="btn-ghost-dark" href="#consultation">
								<span><?php esc_html_e( 'Book Feasibility Consultation', 'vpdl-theme' ); ?></span>
								<i aria-hidden="true">↓</i>
							</a>
						</div>
					</div>

					<div class="hero-card">
						<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'Bentry Road Residential Development - Volume Planning & Developments Ltd', 'vpdl-theme' ); ?>" loading="eager">
						<div class="hero-tag-chip">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
							<div>
								<strong class="hero-chip-title"><?php esc_html_e( 'Single Accountable Practice', 'vpdl-theme' ); ?></strong>
								<span class="hero-chip-sub"><?php esc_html_e( 'Integrated Team', 'vpdl-theme' ); ?></span>
							</div>
						</div>
						<div class="hero-float-info">
							<div>
								<small class="hero-float-kicker"><?php esc_html_e( 'Featured Case Study', 'vpdl-theme' ); ?></small>
								<strong class="hero-float-title"><?php esc_html_e( 'Bentry Road Extension', 'vpdl-theme' ); ?></strong>
							</div>
							<a class="hero-float-link" href="<?php echo esc_url( $vpdl_case_url ); ?>"><?php esc_html_e( 'View Scheme ↗', 'vpdl-theme' ); ?></a>
						</div>
					</div>
				</div>

				<!-- Metric Ribbon -->
				<div class="metric-ribbon" data-reveal>
					<article class="metric-block">
						<div class="metric-value">2013</div>
						<div class="metric-label"><?php esc_html_e( 'In Practice Since', 'vpdl-theme' ); ?></div>
					</article>
					<article class="metric-block">
						<div class="metric-value">25+</div>
						<div class="metric-label"><?php esc_html_e( 'Years Engineering Leadership', 'vpdl-theme' ); ?></div>
					</article>
					<article class="metric-block">
						<div class="metric-value">100%</div>
						<div class="metric-label"><?php esc_html_e( 'Building Control Clearance', 'vpdl-theme' ); ?></div>
					</article>
					<article class="metric-block">
						<div class="metric-value">50%</div>
						<div class="metric-label"><?php esc_html_e( 'Partner JV Commission Share', 'vpdl-theme' ); ?></div>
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
						<img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'VPDL Chartered Planning and Engineering Studio', 'vpdl-theme' ); ?>" loading="lazy">
					</div>
					<div class="about-img-small">
						<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Site Inspection and Engineering Verification', 'vpdl-theme' ); ?>" loading="lazy">
					</div>
				</div>
				<div class="about-copy">
					<div class="mono-tag mb-12"><?php esc_html_e( 'Practice Overview', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'FROM FIRST IDEA <span class="text-brand-red">TO FINAL HANDOVER.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
					<p class="about-subtitle"><?php esc_html_e( 'Successful projects start with coordinated decisions before construction begins.', 'vpdl-theme' ); ?></p>
					<p class="about-desc"><?php esc_html_e( 'Volume Planning and Developments Limited (VPDL) unites statutory town planning, architectural BIM design, Eurocode structural engineering, party wall surveying, and on-site project management. By keeping all key disciplines under one roof, we eliminate consultant miscommunication and prevent expensive variations on site.', 'vpdl-theme' ); ?></p>

					<div class="value-cards">
						<div class="value-card">
							<span>01</span>
							<div>
								<strong class="value-card-title"><?php esc_html_e( 'Planning & Feasibility First', 'vpdl-theme' ); ?></strong>
								<small class="value-card-desc"><?php esc_html_e( 'De-risking property acquisitions with clear early planning feasibility reviews.', 'vpdl-theme' ); ?></small>
							</div>
						</div>
						<div class="value-card">
							<span>02</span>
							<div>
								<strong class="value-card-title"><?php esc_html_e( 'In-House Structural & BIM Rigour', 'vpdl-theme' ); ?></strong>
								<small class="value-card-desc"><?php esc_html_e( 'Architectural volumes engineered directly alongside Eurocode 3 calculation packages.', 'vpdl-theme' ); ?></small>
							</div>
						</div>
						<div class="value-card">
							<span>03</span>
							<div>
								<strong class="value-card-title"><?php esc_html_e( 'Coordinated Regional Delivery', 'vpdl-theme' ); ?></strong>
								<small class="value-card-desc"><?php esc_html_e( 'Active UK project management across South Wales, Bristol, Northern England, and London.', 'vpdl-theme' ); ?></small>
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
					<div class="mono-tag mono-tag-dark-glass mb-12"><?php esc_html_e( 'Core Disciplines', 'vpdl-theme' ); ?></div>
					<h2 class="services-bento-title">
						<?php
						echo wp_kses(
							__( 'COMPLETE PROJECT <span class="text-sky-accent">SOLUTIONS.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
					<p class="services-bento-desc"><?php esc_html_e( 'From site feasibility and statutory planning permissions to structural engineering calculation packs, building surveying, contractor administration, and commercial property sourcing.', 'vpdl-theme' ); ?></p>

					<div class="services-quadrant">
						<a href="<?php echo esc_url( home_url( '/services#planning' ) ); ?>" class="service-module">
							<strong><?php esc_html_e( 'Town Planning & Prior Approval', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'Planning appeals, Permitted Development Class MA, and statutory LPA approvals.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#architecture' ) ); ?>" class="service-module">
							<strong><?php esc_html_e( 'Architectural & 3D Modeling', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'Laser measured surveys, BIM modeling, photorealistic visuals, and working drawings.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#structural' ) ); ?>" class="service-module">
							<strong><?php esc_html_e( 'Structural Calculations', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'Eurocode calculations for structural steel, concrete rafts, padstones, and timber.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#surveys' ) ); ?>" class="service-module">
							<strong><?php esc_html_e( 'Party Wall & Building Surveys', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'Party Wall etc. Act 1996 notices, schedules of condition, and formal legal awards.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#management' ) ); ?>" class="service-module">
							<strong><?php esc_html_e( 'Project & Site Management', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'JCT contract administration, tender package vetting, and site hold-point audits.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#consulting' ) ); ?>" class="service-module">
							<strong><?php esc_html_e( 'Development Consulting & JV', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'GDV residual models, strategic site disposal, and 50% joint-venture partnerships.', 'vpdl-theme' ); ?></p>
						</a>
					</div>
				</div>
				<div class="services-image-frame">
					<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Commercial property development by VPDL', 'vpdl-theme' ); ?>" loading="lazy">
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
					<div class="mono-tag"><?php esc_html_e( 'Site Operations & Verification', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'ENGINEERING <span class="text-brand-red">ON THE GROUND.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
				</div>
				<p><?php esc_html_e( 'Precision design only succeeds with rigorous site compliance. We verify structural integrity, manage Building Control milestone sign-offs, and ensure trade works match approved calculations.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="field-equal-grid" data-reveal>
				<!-- 01. Structural Steel & Padstone Checks -->
				<article class="field-box">
					<div class="field-box-img">
						<img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Steel beam installation and padstone bearing inspection', 'vpdl-theme' ); ?>" loading="lazy">
						<span class="field-box-badge"><?php esc_html_e( '01 / Superstructure', 'vpdl-theme' ); ?></span>
					</div>
					<div class="field-box-body">
						<div>
							<small class="field-box-kicker text-brand-red"><?php esc_html_e( 'Stage 4 · Structural Rigour', 'vpdl-theme' ); ?></small>
							<h3 class="field-box-title"><?php esc_html_e( 'Steel Frame & Bearing Inspections', 'vpdl-theme' ); ?></h3>
							<p class="field-box-desc"><?php esc_html_e( 'Verification of universal beams (RSJs), moment connections, padstone bearings, and holding-down assemblies directly against Eurocode 3 calculation packages.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="field-card-action"><?php esc_html_e( 'Pre-Boarding Audit →', 'vpdl-theme' ); ?></div>
					</div>
				</article>

				<!-- 02. Substructure & Geotechnical Verification -->
				<article class="field-box">
					<div class="field-box-img">
						<img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Substructure excavation and foundation ground bearing verification', 'vpdl-theme' ); ?>" loading="lazy">
						<span class="field-box-badge"><?php esc_html_e( '02 / Substructure', 'vpdl-theme' ); ?></span>
					</div>
					<div class="field-box-body">
						<div>
							<small class="field-box-kicker text-brand-red"><?php esc_html_e( 'Approved Document A', 'vpdl-theme' ); ?></small>
							<h3 class="field-box-title"><?php esc_html_e( 'Ground Bearing & Trench Sign-Off', 'vpdl-theme' ); ?></h3>
							<p class="field-box-desc"><?php esc_html_e( 'Inspection of foundation trenches, strata competence, radon barriers, and sub-base compaction prior to concrete pours, preventing long-term differential settlement.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="field-card-action"><?php esc_html_e( 'Pre-Pour Sign-Off →', 'vpdl-theme' ); ?></div>
					</div>
				</article>

				<!-- 03. Statutory Building Control Inspections -->
				<article class="field-box">
					<div class="field-box-img">
						<img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Site engineer reviewing architectural specifications with site contractor', 'vpdl-theme' ); ?>" loading="lazy">
						<span class="field-box-badge"><?php esc_html_e( '03 / Building Control', 'vpdl-theme' ); ?></span>
					</div>
					<div class="field-box-body">
						<div>
							<small class="field-box-kicker text-brand-blue"><?php esc_html_e( 'Statutory Coordination', 'vpdl-theme' ); ?></small>
							<h3 class="field-box-title"><?php esc_html_e( 'Building Control Liaison', 'vpdl-theme' ); ?></h3>
							<p class="field-box-desc"><?php esc_html_e( 'Managing statutory inspection hold-points for drainage air tests, thermal envelope cavity insulation (Part L), and fire escape barriers (Part B) to secure completion certificates.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="field-card-action"><?php esc_html_e( 'Final Sign-Off →', 'vpdl-theme' ); ?></div>
					</div>
				</article>
			</div>

			<!-- Technical On-Site Support Footer -->
			<div class="field-equal-footer mt-30" data-reveal>
				<div class="field-equal-footer-left">
					<span class="field-footer-idx">04</span>
					<div>
						<strong class="field-footer-title"><?php esc_html_e( 'Need Staged Site Inspection Support?', 'vpdl-theme' ); ?></strong>
						<small class="field-footer-desc"><?php esc_html_e( 'Our chartered structural engineers and surveyors carry out scheduled audits across South Wales, Bristol, and Greater London to clear Building Control notices.', 'vpdl-theme' ); ?></small>
					</div>
				</div>
				<a class="btn-brand-submit" href="<?php echo esc_url( $vpdl_site_req_url ); ?>">
					<span><?php esc_html_e( 'Request Site Engineer', 'vpdl-theme' ); ?></span>
					<i aria-hidden="true">↗</i>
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
					<img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'VPDL Multidisciplinary Design Planning', 'vpdl-theme' ); ?>" loading="lazy">
				</div>
				<div class="why-copy">
					<div class="mono-tag mb-12"><?php esc_html_e( 'Why Choose VPDL', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'ONE PRACTICE.<br><span class="text-brand-red">ENGINEERED CERTAINTY.</span>', 'vpdl-theme' ),
							array(
								'br'   => array(),
								'span' => array( 'class' => array() ),
							)
						);
						?>
					</h2>
					<p class="why-subtitle"><?php esc_html_e( 'Your project remains connected from early feasibility to practical handover.', 'vpdl-theme' ); ?></p>

					<div class="value-cards">
						<div class="value-card">
							<span>01</span>
							<div>
								<h3 class="why-card-title"><?php esc_html_e( 'Free early project consultations', 'vpdl-theme' ); ?></h3>
								<p class="why-card-desc"><?php esc_html_e( 'While competitors frequently charge up to £150 for an initial meeting, our directors offer preliminary feasibility advice free of charge.', 'vpdl-theme' ); ?></p>
							</div>
						</div>
						<div class="value-card">
							<span>02</span>
							<div>
								<h3 class="why-card-title"><?php esc_html_e( 'In-house structural engineering rigour', 'vpdl-theme' ); ?></h3>
								<p class="why-card-desc"><?php esc_html_e( 'Over 25 years of design experience across steel, concrete, timber, and foundation systems backing every architectural drawing.', 'vpdl-theme' ); ?></p>
							</div>
						</div>
						<div class="value-card">
							<span>03</span>
							<div>
								<h3 class="why-card-title"><?php esc_html_e( 'Complete 360° project coordination', 'vpdl-theme' ); ?></h3>
								<p class="why-card-desc"><?php esc_html_e( 'Seamless alignment between structural engineers, planning officers, main contractors, letting agents, and warranty insurers.', 'vpdl-theme' ); ?></p>
							</div>
						</div>
						<div class="value-card">
							<span>04</span>
							<div>
								<h3 class="why-card-title"><?php esc_html_e( 'BIM & enterprise cloud tracking', 'vpdl-theme' ); ?></h3>
								<p class="why-card-desc"><?php esc_html_e( 'Modern Building Information Modeling, laser surveying, and transparent technical documentation across all project stages.', 'vpdl-theme' ); ?></p>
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
				<div class="mono-tag mb-12"><?php esc_html_e( 'Our Process', 'vpdl-theme' ); ?></div>
				<h2 class="process-title"><?php esc_html_e( 'A CLEAR ROUTE TO COMPLETION.', 'vpdl-theme' ); ?></h2>
				<p class="process-desc"><?php esc_html_e( 'Our structured workflow keeps decisions, statutory approvals, and on-site delivery moving forward without friction.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="process-timeline" data-reveal>
				<div class="process-step">
					<span class="process-step-idx">01</span>
					<h3><?php esc_html_e( 'CONSULT', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Free preliminary consultation to assess project aspirations, boundaries, and initial viability.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="process-step">
					<span class="process-step-idx">02</span>
					<h3><?php esc_html_e( 'ASSESS', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Review local planning policy, geotechnical soil constraints, and structural parameters.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="process-step">
					<span class="process-step-idx">03</span>
					<h3><?php esc_html_e( 'PLAN & DESIGN', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Develop 3D visual concepts, floor plans, and statutory planning application submissions.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="process-step">
					<span class="process-step-idx">04</span>
					<h3><?php esc_html_e( 'ENGINEER', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Produce full Eurocode structural calculations, connection details, and Building Control packs.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="process-step">
					<span class="process-step-idx">05</span>
					<h3><?php esc_html_e( 'DELIVER', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Administer building contracts, inspect quality on site, and achieve certified practical completion.', 'vpdl-theme' ); ?></p>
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
					<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'Residential sector development', 'vpdl-theme' ); ?>" loading="lazy">
					<div class="sector-frame-overlay">
						<span class="sector-kicker"><?php esc_html_e( '01 / RESIDENTIAL & BTL', 'vpdl-theme' ); ?></span>
						<h3 class="sector-title"><?php echo wp_kses( __( 'HOMES DESIGNED<br>AROUND REAL LIFE.', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h3>
						<p class="sector-desc"><?php esc_html_e( 'House extensions, vertical additions, buy-to-let sourcing, HMO conversions, and new-build housing.', 'vpdl-theme' ); ?></p>
					</div>
				</div>
				<div class="sector-frame">
					<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'Commercial and industrial property sector', 'vpdl-theme' ); ?>" loading="lazy">
					<div class="sector-frame-overlay">
						<span class="sector-kicker"><?php esc_html_e( '02 / COMMERCIAL & LOGISTICS', 'vpdl-theme' ); ?></span>
						<h3 class="sector-title"><?php echo wp_kses( __( 'SPACES BUILT<br>FOR BUSINESS.', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h3>
						<p class="sector-desc"><?php esc_html_e( 'Commercial conversions, office fit-outs, industrial warehouses, and development site disposal agency.', 'vpdl-theme' ); ?></p>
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
					<div class="mono-tag mb-12"><?php esc_html_e( 'Executive Directorate', 'vpdl-theme' ); ?></div>
					<h2 class="team-section-title"><?php echo wp_kses( __( 'EXPERIENCE BEHIND<br>EVERY DECISION.', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h2>
				</div>
				<p class="team-section-desc"><?php esc_html_e( 'Decades of combined multidisciplinary leadership across structural engineering, human resources, and enterprise IT systems.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="team-grid" data-reveal>
				<div class="team-card">
					<div class="team-photo"><img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1000&q=86" alt="<?php esc_attr_e( 'Engr. Mir Salauddin', 'vpdl-theme' ); ?>" loading="lazy"></div>
					<div class="team-meta">
						<span>01</span>
						<div>
							<h3 class="team-name"><?php esc_html_e( 'ENGR. MIR SALAUDDIN', 'vpdl-theme' ); ?></h3>
							<p class="team-role"><?php esc_html_e( 'Founder & Principal Consultant (25+ Yrs Exp)', 'vpdl-theme' ); ?></p>
						</div>
					</div>
				</div>
				<div class="team-card">
					<div class="team-photo"><img src="https://images.unsplash.com/photo-1744301062835-b5b8fd23251b?auto=format&fit=crop&w=1000&q=86" alt="<?php esc_attr_e( 'Kaniz Fatema', 'vpdl-theme' ); ?>" loading="lazy"></div>
					<div class="team-meta">
						<span>02</span>
						<div>
							<h3 class="team-name"><?php esc_html_e( 'KANIZ FATEMA', 'vpdl-theme' ); ?></h3>
							<p class="team-role"><?php esc_html_e( 'Director (HR & Operations Leadership)', 'vpdl-theme' ); ?></p>
						</div>
					</div>
				</div>
				<div class="team-card">
					<div class="team-photo"><img src="https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&fit=crop&w=1000&q=86" alt="<?php esc_attr_e( 'Nigran Islam Mizan', 'vpdl-theme' ); ?>" loading="lazy"></div>
					<div class="team-meta">
						<span>03</span>
						<div>
							<h3 class="team-name"><?php esc_html_e( 'NIGRAN ISLAM MIZAN', 'vpdl-theme' ); ?></h3>
							<p class="team-role"><?php esc_html_e( 'Director & IT Manager (Systems & BIM Tech)', 'vpdl-theme' ); ?></p>
						</div>
					</div>
				</div>
				<div class="team-card">
					<div class="team-photo"><img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=600&q=80" alt="<?php esc_attr_e( 'Technical Delivery Team', 'vpdl-theme' ); ?>" loading="lazy"></div>
					<div class="team-meta">
						<span>04</span>
						<div>
							<h3 class="team-name"><?php esc_html_e( 'TECHNICAL ASSOCIATES', 'vpdl-theme' ); ?></h3>
							<p class="team-role"><?php esc_html_e( 'Planning & Structural Surveying Team', 'vpdl-theme' ); ?></p>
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
					<div class="mono-tag mb-12"><?php esc_html_e( 'Client Experience', 'vpdl-theme' ); ?></div>
					<h2 class="testimonial-section-title">
						<?php
						echo wp_kses(
							__( 'TRUST BUILT <span class="text-brand-red">THROUGH DELIVERY.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
				</div>
			</div>

			<div class="testimonial-slider-wrap" data-reveal>
				<div class="testimonial-track-container">
					<div class="testimonial-track" id="testimonialTrack">
						<!-- Slide 1 -->
						<div class="testimonial-slide">
							<div class="testimonial-media">
								<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Bentry Road Residential Client', 'vpdl-theme' ); ?>" loading="lazy">
							</div>
							<div class="testimonial-copy">
								<div class="quote-icon" aria-hidden="true">“</div>
								<blockquote>
									<?php esc_html_e( 'VPDL managed our home extension drawings and Building Control package seamlessly up to RIBA Stage 4. Having structural calculations resolved by the same practice eliminated costly on-site variation claims.', 'vpdl-theme' ); ?>
								</blockquote>
								<div class="client-foot">
									<div>
										<strong class="client-name"><?php esc_html_e( 'David Jenkins', 'vpdl-theme' ); ?></strong>
										<span class="client-project"><?php esc_html_e( 'Residential Extension Scheme · Bentry Road', 'vpdl-theme' ); ?></span>
									</div>
									<div class="rating-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'vpdl-theme' ); ?>">★★★★★</div>
								</div>
							</div>
						</div>

						<!-- Slide 2 -->
						<div class="testimonial-slide">
							<div class="testimonial-media">
								<img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Commercial Fit-Out Client', 'vpdl-theme' ); ?>" loading="lazy">
							</div>
							<div class="testimonial-copy">
								<div class="quote-icon" aria-hidden="true">“</div>
								<blockquote>
									<?php esc_html_e( 'Managing council planning requirements while keeping contractor procurement on budget seemed daunting until VPDL stepped in. Their 360-degree coordination was invaluable to our business expansion.', 'vpdl-theme' ); ?>
								</blockquote>
								<div class="client-foot">
									<div>
										<strong class="client-name"><?php esc_html_e( 'Elinor Hughes', 'vpdl-theme' ); ?></strong>
										<span class="client-project"><?php esc_html_e( 'Commercial Office Fit-Out · Hayes', 'vpdl-theme' ); ?></span>
									</div>
									<div class="rating-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'vpdl-theme' ); ?>">★★★★★</div>
								</div>
							</div>
						</div>

						<!-- Slide 3 -->
						<div class="testimonial-slide">
							<div class="testimonial-media">
								<img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Property Investment Client', 'vpdl-theme' ); ?>" loading="lazy">
							</div>
							<div class="testimonial-copy">
								<div class="quote-icon" aria-hidden="true">“</div>
								<blockquote>
									<?php esc_html_e( 'Outstanding regional knowledge across Wales and Newport. They sourced our buy-to-let property, managed the structural reconfiguration, and oversaw tenant handover with absolute professionalism.', 'vpdl-theme' ); ?>
								</blockquote>
								<div class="client-foot">
									<div>
										<strong class="client-name"><?php esc_html_e( 'Marcus Vance', 'vpdl-theme' ); ?></strong>
										<span class="client-project"><?php esc_html_e( 'Buy-to-Let Investment Portfolio · South Wales', 'vpdl-theme' ); ?></span>
									</div>
									<div class="rating-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'vpdl-theme' ); ?>">★★★★★</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="slider-controls-deck">
					<div class="slider-dots" id="testimonialDots">
						<button type="button" class="slider-dot is-active" data-index="0" aria-label="<?php esc_attr_e( 'Slide 1', 'vpdl-theme' ); ?>"></button>
						<button type="button" class="slider-dot" data-index="1" aria-label="<?php esc_attr_e( 'Slide 2', 'vpdl-theme' ); ?>"></button>
						<button type="button" class="slider-dot" data-index="2" aria-label="<?php esc_attr_e( 'Slide 3', 'vpdl-theme' ); ?>"></button>
					</div>
					<div class="slider-arrows-group">
						<button type="button" class="slider-nav-btn" id="prevSlide" aria-label="<?php esc_attr_e( 'Previous review', 'vpdl-theme' ); ?>">←</button>
						<button type="button" class="slider-nav-btn" id="nextSlide" aria-label="<?php esc_attr_e( 'Next review', 'vpdl-theme' ); ?>">→</button>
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
					<div class="mono-tag mb-12"><?php esc_html_e( 'FAQ', 'vpdl-theme' ); ?></div>
					<h2 class="faq-section-title"><?php echo wp_kses( __( 'QUESTIONS BEFORE<br>YOU GET STARTED?', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h2>
					<p class="faq-section-desc"><?php esc_html_e( 'Answers regarding our services, consultation fees, and multidisciplinary practice model.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="faq-feed">
					<div class="faq-unit is-open">
						<button type="button" aria-expanded="true" aria-controls="faq1">
							<div><span>01</span><?php esc_html_e( 'ARE INITIAL CONSULTATIONS REALLY FREE OF CHARGE?', 'vpdl-theme' ); ?></div>
							<i aria-hidden="true">+</i>
						</button>
						<div class="faq-content" id="faq1">
							<p><?php esc_html_e( 'Yes. While competitors in the market charge up to £150 for an initial meeting, VPDL provides early planning and project feasibility advice free of charge to give your scheme the best possible start.', 'vpdl-theme' ); ?></p>
						</div>
					</div>
					<div class="faq-unit">
						<button type="button" aria-expanded="false" aria-controls="faq2">
							<div><span>02</span><?php esc_html_e( 'WHAT DISCIPLINES DOES VPDL COMBINE IN-HOUSE?', 'vpdl-theme' ); ?></div>
							<i aria-hidden="true">+</i>
						</button>
						<div class="faq-content" id="faq2">
							<p><?php esc_html_e( 'We provide full-spectrum services including Town Planning & Prior Approval, Architectural Design & 3D Modeling, Eurocode Structural Calculations, Development Consulting, Project & Site Management, and Building Surveys & Party Wall Awards.', 'vpdl-theme' ); ?></p>
						</div>
					</div>
					<div class="faq-unit">
						<button type="button" aria-expanded="false" aria-controls="faq3">
							<div><span>03</span><?php esc_html_e( 'WHICH GEOGRAPHICAL REGIONS DO YOU COVER?', 'vpdl-theme' ); ?></div>
							<i aria-hidden="true">+</i>
						</button>
						<div class="faq-content" id="faq3">
							<p><?php esc_html_e( 'Our core UK operations cover Wales, Newport, Bristol, Northern England, and Greater London, alongside international engineering hubs in Dhaka (Bangladesh) and Johor (Malaysia).', 'vpdl-theme' ); ?></p>
						</div>
					</div>
					<div class="faq-unit">
						<button type="button" aria-expanded="false" aria-controls="faq4">
							<div><span>04</span><?php esc_html_e( 'HOW DOES THE 50% PARTNER PROGRAMME WORK?', 'vpdl-theme' ); ?></div>
							<i aria-hidden="true">+</i>
						</button>
						<div class="faq-content" id="faq4">
							<p><?php esc_html_e( 'We offer strategic partners, estate agents, and intermediaries up to 50% commission on client introductions or up to 50% project shares in qualified property development joint ventures.', 'vpdl-theme' ); ?></p>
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
						<div class="mono-tag mono-tag-red-tint"><?php esc_html_e( 'Free Project Intake', 'vpdl-theme' ); ?></div>
						<h2><?php esc_html_e( 'START YOUR CONSULTATION.', 'vpdl-theme' ); ?></h2>
						<p><?php esc_html_e( 'Tell us about your property, goals, and timeline. Our directors will review your parameters and provide initial feasibility guidance free of charge.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="direct-callout-box">
						<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
						<div>
							<strong><?php esc_html_e( 'Prefer To Call Directly?', 'vpdl-theme' ); ?></strong>
							<a href="<?php echo esc_url( $vpdl_phone_link ); ?>"><?php echo esc_html( $vpdl_phone_display ); ?></a>
						</div>
					</div>
				</div>

				<div class="intake-form-deck">
					<form id="projectIntakeForm" method="POST" action="<?php echo esc_url( $vpdl_consult_url ); ?>" novalidate autocomplete="on">
						<?php wp_nonce_field( 'vpdl_project_intake_action', 'vpdl_project_intake_nonce' ); ?>
						<input type="hidden" name="form_type" value="project_intake">

						<div class="intake-form-grid">
							<fieldset class="form-group-full">
								<legend class="form-label"><?php esc_html_e( 'Project Scope', 'vpdl-theme' ); ?></legend>
								<div class="pill-select-grid">
									<div class="pill-radio">
										<input type="radio" id="scope1" name="project_scope" value="Planning & Development" checked>
										<label for="scope1"><?php esc_html_e( 'Planning', 'vpdl-theme' ); ?></label>
									</div>
									<div class="pill-radio">
										<input type="radio" id="scope2" name="project_scope" value="Architectural & 3D Modeling">
										<label for="scope2"><?php esc_html_e( 'Architecture & 3D', 'vpdl-theme' ); ?></label>
									</div>
									<div class="pill-radio">
										<input type="radio" id="scope3" name="project_scope" value="Structural Calculations">
										<label for="scope3"><?php esc_html_e( 'Structural', 'vpdl-theme' ); ?></label>
									</div>
									<div class="pill-radio">
										<input type="radio" id="scope4" name="project_scope" value="Party Wall & Surveys">
										<label for="scope4"><?php esc_html_e( 'Party Wall', 'vpdl-theme' ); ?></label>
									</div>
								</div>
							</fieldset>

							<div>
								<label class="form-label" for="clientName"><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input class="form-control" type="text" id="clientName" name="client_name" required placeholder="<?php esc_attr_e( 'John Smith', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="form-label" for="clientEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input class="form-control" type="email" id="clientEmail" name="client_email" required placeholder="<?php esc_attr_e( 'john@example.com', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="form-label" for="clientPhone"><?php esc_html_e( 'Phone Number', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input class="form-control" type="tel" id="clientPhone" name="client_phone" required placeholder="<?php esc_attr_e( '+44 3333 44 5807', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="form-label" for="projectLocation"><?php esc_html_e( 'Site Location (Postcode / City)', 'vpdl-theme' ); ?></label>
								<input class="form-control" type="text" id="projectLocation" name="project_location" placeholder="<?php esc_attr_e( 'e.g. Newport, Bristol, London', 'vpdl-theme' ); ?>">
							</div>

							<fieldset class="form-group-full">
								<legend class="form-label"><?php esc_html_e( 'Target Investment Bracket', 'vpdl-theme' ); ?></legend>
								<div class="pill-select-grid">
									<div class="pill-radio">
										<input type="radio" id="budget1" name="project_budget" value="Under £50k">
										<label for="budget1"><?php esc_html_e( 'Under £50k', 'vpdl-theme' ); ?></label>
									</div>
									<div class="pill-radio">
										<input type="radio" id="budget2" name="project_budget" value="£50k-£150k">
										<label for="budget2"><?php esc_html_e( '£50k – £150k', 'vpdl-theme' ); ?></label>
									</div>
									<div class="pill-radio">
										<input type="radio" id="budget3" name="project_budget" value="£150k-£350k" checked>
										<label for="budget3"><?php esc_html_e( '£150k – £350k', 'vpdl-theme' ); ?></label>
									</div>
									<div class="pill-radio">
										<input type="radio" id="budget4" name="project_budget" value="£350k+">
										<label for="budget4"><?php esc_html_e( '£350k+', 'vpdl-theme' ); ?></label>
									</div>
								</div>
							</fieldset>

							<div class="form-group-full">
								<label class="form-label" for="projectSummary"><?php esc_html_e( 'Project Brief & Key Requirements', 'vpdl-theme' ); ?></label>
								<textarea class="form-control" id="projectSummary" name="project_summary" placeholder="<?php esc_attr_e( 'Outline your property address, current stage, timeline goals, or structural requirements...', 'vpdl-theme' ); ?>"></textarea>
							</div>

							<div class="form-group-full">
								<button type="submit" id="homeConsultationBtn" class="btn-brand-submit w-100">
									<span id="homeBtnText"><?php esc_html_e( 'Submit Free Consultation Request', 'vpdl-theme' ); ?></span>
									<i aria-hidden="true">↗</i>
								</button>
							</div>
						</div>
						<div id="formSuccessMessage" class="form-status is-hidden mt-18" role="status" aria-live="polite">
							<?php esc_html_e( 'Thank you. Your consultation brief has been recorded. Our practice directors will review your parameters and follow up within 24 business hours.', 'vpdl-theme' ); ?>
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
					<div class="mono-tag mb-8"><?php esc_html_e( 'Direct Practice Access', 'vpdl-theme' ); ?></div>
					<h3><?php esc_html_e( 'PREFER AN IMMEDIATE TELEPHONE APPRAISAL?', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Speak directly with our chartered consultants to confirm planning thresholds, permitted development allowances, or structural bearing constraints before preparing documents.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="inter-cta-actions">
					<a class="btn-brand-submit" href="<?php echo esc_url( $vpdl_phone_link ); ?>">
						<span>
							<?php
							/* translators: %s: telephone number */
							printf( esc_html__( 'Call %s', 'vpdl-theme' ), esc_html( $vpdl_phone_display ) );
							?>
						</span>
						<i aria-hidden="true">↗</i>
					</a>
					<a class="btn-ghost-dark" href="#consultation">
						<span><?php esc_html_e( 'Book Early Intake', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↓</i>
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
						<div class="mono-tag mono-tag-red-tint mb-12"><?php esc_html_e( 'Virtual Feasibility Desk', 'vpdl-theme' ); ?></div>
						<h2><?php esc_html_e( 'RECORD & SUBMIT A SITE WALKTHROUGH.', 'vpdl-theme' ); ?></h2>
						<p><?php esc_html_e( 'Cannot accommodate an immediate on-site visit? Film a quick 60–90 second smartphone video walkthrough of your property. Our structural engineers and planning consultants review your footage in advance of your scheduled video meeting.', 'vpdl-theme' ); ?></p>
					</div>

					<!-- Video Recording Tips -->
					<div class="video-guidance-box">
						<h4 class="video-guidance-title"><?php esc_html_e( 'Recommended Filming Protocol:', 'vpdl-theme' ); ?></h4>
						<ul class="video-guidance-list">
							<li>
								<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
								<span>
									<?php
									echo wp_kses(
										__( '<strong>Internal Layout &amp; Walls:</strong> Film chimney breasts, internal loadbearing partition walls, and ceiling joist directions.', 'vpdl-theme' ),
										array( 'strong' => array() )
									);
									?>
								</span>
							</li>
							<li>
								<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
								<span>
									<?php
									echo wp_kses(
										__( '<strong>External Boundaries:</strong> Show the rear garden, shared party wall fences, side return, and neighboring properties.', 'vpdl-theme' ),
										array( 'strong' => array() )
									);
									?>
								</span>
							</li>
							<li>
								<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
								<span>
									<?php
									echo wp_kses(
										__( '<strong>Key Technical Areas:</strong> Capture drainage manholes, electrical meters, gas intake, and loft access if applicable.', 'vpdl-theme' ),
										array( 'strong' => array() )
									);
									?>
								</span>
							</li>
						</ul>
					</div>
				</div>

				<!-- Right: Video Upload & Meeting Preference Form -->
				<div class="video-appraisal-form-deck">
					<form id="videoAppraisalForm" method="POST" action="<?php echo esc_url( $vpdl_consult_url ); ?>" enctype="multipart/form-data">
						<?php wp_nonce_field( 'vpdl_video_appraisal_action', 'vpdl_video_appraisal_nonce' ); ?>
						<input type="hidden" name="form_type" value="video_walkthrough_booking">

						<div class="intake-form-grid">
							<div>
								<label class="form-label" for="videoClientName"><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input class="form-control" type="text" id="videoClientName" name="video_client_name" required placeholder="<?php esc_attr_e( 'e.g. David Morrison', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="form-label" for="videoClientEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input class="form-control" type="email" id="videoClientEmail" name="video_client_email" required placeholder="<?php esc_attr_e( 'david@example.com', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="form-label" for="videoClientPhone"><?php esc_html_e( 'Telephone / WhatsApp', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input class="form-control" type="tel" id="videoClientPhone" name="video_client_phone" required placeholder="<?php esc_attr_e( '+44 7911 123456', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="form-label" for="videoSitePostcode"><?php esc_html_e( 'Property Postcode / City', 'vpdl-theme' ); ?></label>
								<input class="form-control" type="text" id="videoSitePostcode" name="video_postcode" placeholder="<?php esc_attr_e( 'e.g. NP20 / BS1 / London E6', 'vpdl-theme' ); ?>">
							</div>

							<!-- Meeting Preference Platform -->
							<fieldset class="form-group-full">
								<legend class="form-label"><?php esc_html_e( 'Preferred Video Meeting Platform', 'vpdl-theme' ); ?></legend>
								<div class="pill-select-grid pill-grid-3">
									<div class="pill-radio">
										<input type="radio" id="platform1" name="meeting_platform" value="Google Meet" checked>
										<label for="platform1"><?php esc_html_e( 'Google Meet', 'vpdl-theme' ); ?></label>
									</div>
									<div class="pill-radio">
										<input type="radio" id="platform2" name="meeting_platform" value="Microsoft Teams">
										<label for="platform2"><?php esc_html_e( 'MS Teams', 'vpdl-theme' ); ?></label>
									</div>
									<div class="pill-radio">
										<input type="radio" id="platform3" name="meeting_platform" value="Zoom">
										<label for="platform3"><?php esc_html_e( 'Zoom', 'vpdl-theme' ); ?></label>
									</div>
								</div>
							</fieldset>

							<!-- Option 1: File Dropzone (Up to 100MB MP4/MOV) -->
							<div class="form-group-full">
								<label class="form-label" for="siteVideoFile"><?php esc_html_e( 'Option A: Upload Site Video File (MP4, MOV, WebM · Max 100MB)', 'vpdl-theme' ); ?></label>
								<div class="video-dropzone" id="videoDropzone">
									<input class="is-hidden" type="file" id="siteVideoFile" name="site_video_file" accept="video/mp4,video/quicktime,video/webm,video/x-msvideo">
									<div class="dropzone-content" id="dropzoneContent">
										<svg class="dropzone-icon" viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
										<p class="dropzone-title">
											<?php
											echo wp_kses(
												__( 'Drag &amp; drop video here, or <span class="dropzone-browse">browse files</span>', 'vpdl-theme' ),
												array( 'span' => array( 'class' => array() ) )
											);
											?>
										</p>
										<small class="dropzone-hint"><?php esc_html_e( 'Recommended max length: 90 seconds (compressed format)', 'vpdl-theme' ); ?></small>
									</div>
									<div class="dropzone-selected-chip is-hidden" id="dropzoneSelectedChip">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" aria-hidden="true" focusable="false"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
										<span class="selected-video-name" id="selectedVideoName"></span>
										<button class="remove-video-btn" type="button" id="removeVideoFileBtn" aria-label="<?php esc_attr_e( 'Remove video', 'vpdl-theme' ); ?>">&times;</button>
									</div>
								</div>
							</div>

							<!-- Option 2: Cloud Video Link -->
							<div class="form-group-full">
								<label class="form-label" for="videoCloudLink"><?php esc_html_e( 'Option B: Or Paste Cloud Video Link (Google Drive / Dropbox / Loom / iCloud)', 'vpdl-theme' ); ?></label>
								<input class="form-control" type="url" id="videoCloudLink" name="video_cloud_link" placeholder="<?php esc_attr_e( 'https://drive.google.com/... or https://loom.com/share/...', 'vpdl-theme' ); ?>">
							</div>

							<!-- Notes -->
							<div class="form-group-full">
								<label class="form-label" for="videoNotes"><?php esc_html_e( 'Specific Questions for the Meeting', 'vpdl-theme' ); ?></label>
								<textarea class="form-control textarea-sm" id="videoNotes" name="video_notes" rows="2" placeholder="<?php esc_attr_e( 'e.g. Can we remove the rear loadbearing wall without an intermediate column?', 'vpdl-theme' ); ?>"></textarea>
							</div>

							<div class="form-group-full">
								<button type="submit" id="videoSubmitBtn" class="btn-brand-submit w-100">
									<span id="videoBtnText"><?php esc_html_e( 'Submit Walkthrough & Book Video Meeting', 'vpdl-theme' ); ?></span>
									<i aria-hidden="true">↗</i>
								</button>
							</div>
						</div>

						<div id="videoSuccessMessage" class="form-status is-hidden mt-18" role="status" aria-live="polite">
							<?php esc_html_e( 'Thank you. Your site walkthrough has been forwarded to our engineering desk. We will review your footage and issue meeting invites via your preferred video platform shortly.', 'vpdl-theme' ); ?>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>