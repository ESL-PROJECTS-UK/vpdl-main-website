<?php
// Home page template for VPDL.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$vpdl_phone_display = '+44 7806 990035';
$vpdl_wa_link       = 'https://wa.me/447806990035';
$vpdl_email         = 'info@vpdl.co.uk';
$vpdl_calc_url      = home_url( '/quote-calculator' );
$vpdl_consult_url   = home_url( '/consultation' );
$vpdl_case_url      = add_query_arg( array( 'id' => 'bentry-road' ), home_url( '/project-single' ) );
$vpdl_site_req_url  = add_query_arg( array( 'subject' => 'Site Inspection Booking' ), home_url( '/contact' ) );
$vpdl_img_base      = get_template_directory_uri() . '/assets/img/';

get_header();
?>

<main id="vpdl-primary" class="vpdl-homepage-wrapper">

	<!-- Hero section -->
	<div class="vpdl-hero-top-backdrop">
		<div class="vpdl-blueprint-grid-overlay" aria-hidden="true"></div>

		<section class="vpdl-hero" id="vpdl-home">
			<div class="vpdl-container">
				<div class="vpdl-hero-grid" data-reveal>
					<div class="vpdl-hero-copy-column">
						<div class="vpdl-hero-kicker-pill">
							<span class="vpdl-kicker-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Planning · Architecture · Structural Engineering · Management', 'vpdl-theme' ); ?></span>
						</div>
						<h1 class="vpdl-hero-title">
							<?php
							echo wp_kses(
								__( 'BUILDING <span class="vpdl-highlight-brand">BETTER PLACES</span> FROM THE START.', 'vpdl-theme' ),
								array( 'span' => array( 'class' => array() ) )
							);
							?>
						</h1>
						<p class="vpdl-hero-lead"><?php esc_html_e( 'From statutory town planning permissions and architectural BIM modeling to Eurocode structural calculations, site supervision, and property investments. VPDL delivers integrated multi-stage certainty across South Wales, Bristol, London, and Northern England.', 'vpdl-theme' ); ?></p>

						<div class="vpdl-hero-actions">
							<a class="vpdl-btn-calc-fast vpdl-hero-calc-btn" href="<?php echo esc_url( $vpdl_calc_url ); ?>">
								<span><?php esc_html_e( 'Calculate in 60s', 'vpdl-theme' ); ?></span>
								<span class="vpdl-calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
								<i aria-hidden="true">↗</i>
							</a>
							<a class="vpdl-btn-ghost-dark" href="#vpdl-consultation">
								<span><?php esc_html_e( 'Book Feasibility Consultation', 'vpdl-theme' ); ?></span>
								<i aria-hidden="true">↓</i>
							</a>
						</div>
					</div>

					<div class="vpdl-hero-card">
						<img
							src="<?php echo esc_url( $vpdl_img_base . '22.jpg' ); ?>"
							alt="<?php esc_attr_e( 'Bentry Road Residential Development - VPDL', 'vpdl-theme' ); ?>"
							width="1200"
							height="800"
							loading="eager"
							fetchpriority="high"
							decoding="async"
						>
						<div class="vpdl-hero-tag-chip">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
							<div>
								<strong class="vpdl-hero-chip-title"><?php esc_html_e( 'Single Accountable Practice', 'vpdl-theme' ); ?></strong>
								<span class="vpdl-hero-chip-sub"><?php esc_html_e( 'Integrated Team', 'vpdl-theme' ); ?></span>
							</div>
						</div>
						<div class="vpdl-hero-float-info">
							<div>
								<small class="vpdl-hero-float-kicker"><?php esc_html_e( 'Featured Case Study', 'vpdl-theme' ); ?></small>
								<strong class="vpdl-hero-float-title"><?php esc_html_e( 'Bentry Road Extension', 'vpdl-theme' ); ?></strong>
							</div>
							<a class="vpdl-hero-float-link" href="<?php echo esc_url( $vpdl_case_url ); ?>"><?php esc_html_e( 'View Scheme ↗', 'vpdl-theme' ); ?></a>
						</div>
					</div>
				</div>

				<!-- Stats bar -->
				<div class="vpdl-metric-ribbon" data-reveal>
					<article class="vpdl-metric-block">
						<div class="vpdl-metric-value">2013</div>
						<div class="vpdl-metric-label"><?php esc_html_e( 'In Practice Since', 'vpdl-theme' ); ?></div>
					</article>
					<article class="vpdl-metric-block">
						<div class="vpdl-metric-value">25+</div>
						<div class="vpdl-metric-label"><?php esc_html_e( 'Years Engineering Leadership', 'vpdl-theme' ); ?></div>
					</article>
					<article class="vpdl-metric-block">
						<div class="vpdl-metric-value">100%</div>
						<div class="vpdl-metric-label"><?php esc_html_e( 'Building Control Clearance', 'vpdl-theme' ); ?></div>
					</article>
					<article class="vpdl-metric-block">
						<div class="vpdl-metric-value">50%</div>
						<div class="vpdl-metric-label"><?php esc_html_e( 'Partner JV Commission Share', 'vpdl-theme' ); ?></div>
					</article>
				</div>
			</div>
		</section>
	</div>

	<!-- About section -->
	<section class="vpdl-about-zone" id="vpdl-about">
		<div class="vpdl-container">
			<div class="vpdl-about-grid" data-reveal>
				<div class="vpdl-about-visual-cluster">
					<div class="vpdl-about-img-large">
						<img src="<?php echo esc_url( $vpdl_img_base . '11.jpg' ); ?>" alt="<?php esc_attr_e( 'VPDL Multi-Unit Conversion Design', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
					</div>
					<div class="vpdl-about-img-small">
						<img src="<?php echo esc_url( $vpdl_img_base . '2.jpg' ); ?>" alt="<?php esc_attr_e( 'VPDL Dormer Roof and Brickwork Elevation', 'vpdl-theme' ); ?>" width="1000" height="750" loading="lazy" decoding="async">
					</div>
				</div>
				<div class="vpdl-about-copy">
					<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Practice Overview', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'FROM FIRST IDEA <span class="vpdl-text-brand-red">TO FINAL HANDOVER.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
					<p class="vpdl-about-subtitle"><?php esc_html_e( 'Successful projects start with coordinated decisions before construction begins.', 'vpdl-theme' ); ?></p>
					<p class="vpdl-about-desc"><?php esc_html_e( 'VPDL unites statutory town planning, architectural BIM design, Eurocode structural engineering, party wall surveying, and on-site project management. By keeping all key disciplines under one roof, we reduce consultant miscommunication and help prevent expensive variations on site.', 'vpdl-theme' ); ?></p>

					<div class="vpdl-value-cards">
						<div class="vpdl-value-card">
							<span>01</span>
							<div>
								<strong class="vpdl-value-card-title"><?php esc_html_e( 'Planning & Feasibility First', 'vpdl-theme' ); ?></strong>
								<small class="vpdl-value-card-desc"><?php esc_html_e( 'De-risking property acquisitions with clear early planning feasibility reviews.', 'vpdl-theme' ); ?></small>
							</div>
						</div>
						<div class="vpdl-value-card">
							<span>02</span>
							<div>
								<strong class="vpdl-value-card-title"><?php esc_html_e( 'In-House Structural & BIM Rigour', 'vpdl-theme' ); ?></strong>
								<small class="vpdl-value-card-desc"><?php esc_html_e( 'Architectural volumes engineered directly alongside Eurocode 3 calculation packages.', 'vpdl-theme' ); ?></small>
							</div>
						</div>
						<div class="vpdl-value-card">
							<span>03</span>
							<div>
								<strong class="vpdl-value-card-title"><?php esc_html_e( 'Coordinated Regional Delivery', 'vpdl-theme' ); ?></strong>
								<small class="vpdl-value-card-desc"><?php esc_html_e( 'Active UK project management across South Wales, Bristol, Northern England, and London.', 'vpdl-theme' ); ?></small>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Services section -->
	<section class="vpdl-services-zone" id="vpdl-services">
		<div class="vpdl-container">
			<div class="vpdl-services-bento" data-reveal>
				<div>
					<div class="vpdl-mono-tag vpdl-mono-tag-dark-glass vpdl-mb-12"><?php esc_html_e( 'Core Disciplines', 'vpdl-theme' ); ?></div>
					<h2 class="vpdl-services-bento-title">
						<?php
						echo wp_kses(
							__( 'COMPLETE PROJECT <span class="vpdl-text-sky-accent">SOLUTIONS.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
					<p class="vpdl-services-bento-desc"><?php esc_html_e( 'From site feasibility and statutory planning permissions to structural engineering calculation packs, building surveying, contractor administration, and commercial property sourcing.', 'vpdl-theme' ); ?></p>

					<div class="vpdl-services-quadrant">
						<a href="<?php echo esc_url( home_url( '/services#planning' ) ); ?>" class="vpdl-service-module">
							<strong><?php esc_html_e( 'Town Planning & Prior Approval', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'Planning appeals, Permitted Development Class MA, and statutory LPA approvals.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#architecture' ) ); ?>" class="vpdl-service-module">
							<strong><?php esc_html_e( 'Architectural & 3D Modeling', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'Laser measured surveys, BIM modeling, photorealistic visuals, and working drawings.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#structural' ) ); ?>" class="vpdl-service-module">
							<strong><?php esc_html_e( 'Structural Calculations', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'Eurocode calculations for structural steel, concrete rafts, padstones, and timber.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#surveys' ) ); ?>" class="vpdl-service-module">
							<strong><?php esc_html_e( 'Party Wall & Building Surveys', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'Party Wall etc. Act 1996 notices, schedules of condition, and formal legal awards.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#management' ) ); ?>" class="vpdl-service-module">
							<strong><?php esc_html_e( 'Project & Site Management', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'JCT contract administration, tender package vetting, and site hold-point audits.', 'vpdl-theme' ); ?></p>
						</a>
						<a href="<?php echo esc_url( home_url( '/services#consulting' ) ); ?>" class="vpdl-service-module">
							<strong><?php esc_html_e( 'Development Consulting & JV', 'vpdl-theme' ); ?></strong>
							<p><?php esc_html_e( 'GDV residual models, strategic site disposal, and 50% joint-venture partnerships.', 'vpdl-theme' ); ?></p>
						</a>
					</div>
				</div>
				<div class="vpdl-services-image-frame">
					<img src="<?php echo esc_url( $vpdl_img_base . '3.jpg' ); ?>" alt="<?php esc_attr_e( 'Aerial property context by VPDL', 'vpdl-theme' ); ?>" width="1000" height="800" loading="lazy" decoding="async">
				</div>
			</div>
		</div>
	</section>

	<!-- Site operations section -->
	<section class="vpdl-field-zone" id="vpdl-on-site">
		<div class="vpdl-container">
			<div class="vpdl-section-head" data-reveal>
				<div>
					<div class="vpdl-mono-tag"><?php esc_html_e( 'Site Operations & Verification', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'ENGINEERING <span class="vpdl-text-brand-red">ON THE GROUND.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
				</div>
				<p><?php esc_html_e( 'Precision design only succeeds with rigorous site compliance. We verify structural integrity, manage Building Control milestone sign-offs, and ensure trade works match approved calculations.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="vpdl-field-equal-grid" data-reveal>
				<article class="vpdl-field-box">
					<div class="vpdl-field-box-img">
						<img src="<?php echo esc_url( $vpdl_img_base . '1.jpg' ); ?>" alt="<?php esc_attr_e( 'Brickwork elevation and superstructure design', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
						<span class="vpdl-field-box-badge"><?php esc_html_e( '01 / Superstructure', 'vpdl-theme' ); ?></span>
					</div>
					<div class="vpdl-field-box-body">
						<div>
							<small class="vpdl-field-box-kicker vpdl-text-brand-red"><?php esc_html_e( 'Stage 4 · Structural Rigour', 'vpdl-theme' ); ?></small>
							<h3 class="vpdl-field-box-title"><?php esc_html_e( 'Steel Frame & Bearing Inspections', 'vpdl-theme' ); ?></h3>
							<p class="vpdl-field-box-desc"><?php esc_html_e( 'Verification of universal beams (RSJs), moment connections, padstone bearings, and holding-down assemblies directly against Eurocode 3 calculation packages.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-field-card-action"><?php esc_html_e( 'Pre-Boarding Audit →', 'vpdl-theme' ); ?></div>
					</div>
				</article>

				<article class="vpdl-field-box">
					<div class="vpdl-field-box-img">
						<img src="<?php echo esc_url( $vpdl_img_base . '4.jpg' ); ?>" alt="<?php esc_attr_e( 'Residential front elevation and site context', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
						<span class="vpdl-field-box-badge"><?php esc_html_e( '02 / Substructure', 'vpdl-theme' ); ?></span>
					</div>
					<div class="vpdl-field-box-body">
						<div>
							<small class="vpdl-field-box-kicker vpdl-text-brand-red"><?php esc_html_e( 'Approved Document A', 'vpdl-theme' ); ?></small>
							<h3 class="vpdl-field-box-title"><?php esc_html_e( 'Ground Bearing & Trench Sign-Off', 'vpdl-theme' ); ?></h3>
							<p class="vpdl-field-box-desc"><?php esc_html_e( 'Inspection of foundation trenches, strata competence, radon barriers, and sub-base compaction prior to concrete pours, preventing long-term differential settlement.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-field-card-action"><?php esc_html_e( 'Pre-Pour Sign-Off →', 'vpdl-theme' ); ?></div>
					</div>
				</article>

				<article class="vpdl-field-box">
					<div class="vpdl-field-box-img">
						<img src="<?php echo esc_url( $vpdl_img_base . '5.jpg' ); ?>" alt="<?php esc_attr_e( 'Completed rear extension and patio works', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
						<span class="vpdl-field-box-badge"><?php esc_html_e( '03 / Building Control', 'vpdl-theme' ); ?></span>
					</div>
					<div class="vpdl-field-box-body">
						<div>
							<small class="vpdl-field-box-kicker vpdl-text-brand-blue"><?php esc_html_e( 'Statutory Coordination', 'vpdl-theme' ); ?></small>
							<h3 class="vpdl-field-box-title"><?php esc_html_e( 'Building Control Liaison', 'vpdl-theme' ); ?></h3>
							<p class="vpdl-field-box-desc"><?php esc_html_e( 'Managing statutory inspection hold-points for drainage air tests, thermal envelope cavity insulation (Part L), and fire escape barriers (Part B) to secure completion certificates.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-field-card-action"><?php esc_html_e( 'Final Sign-Off →', 'vpdl-theme' ); ?></div>
					</div>
				</article>
			</div>

			<div class="vpdl-field-equal-footer vpdl-mt-30" data-reveal>
				<div class="vpdl-field-equal-footer-left">
					<span class="vpdl-field-footer-idx">04</span>
					<div>
						<strong class="vpdl-field-footer-title"><?php esc_html_e( 'Need Staged Site Inspection Support?', 'vpdl-theme' ); ?></strong>
						<small class="vpdl-field-footer-desc"><?php esc_html_e( 'Our chartered structural engineers and surveyors carry out scheduled audits across South Wales, Bristol, and Greater London to clear Building Control notices.', 'vpdl-theme' ); ?></small>
					</div>
				</div>
				<a class="vpdl-btn-brand-submit" href="<?php echo esc_url( $vpdl_site_req_url ); ?>">
					<span><?php esc_html_e( 'Request Site Engineer', 'vpdl-theme' ); ?></span>
					<i aria-hidden="true">↗</i>
				</a>
			</div>
		</div>
	</section>

	<!-- Why choose VPDL -->
	<section class="vpdl-why-zone" id="vpdl-why-choose">
		<div class="vpdl-container">
			<div class="vpdl-why-grid" data-reveal>
				<div class="vpdl-why-image-card">
					<img src="<?php echo esc_url( $vpdl_img_base . '6.jpg' ); ?>" alt="<?php esc_attr_e( 'VPDL Rear Extension Project', 'vpdl-theme' ); ?>" width="1000" height="750" loading="lazy" decoding="async">
				</div>
				<div class="vpdl-why-copy">
					<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Why Choose VPDL', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'ONE PRACTICE.<br><span class="vpdl-text-brand-red">ENGINEERED CERTAINTY.</span>', 'vpdl-theme' ),
							array(
								'br'   => array(),
								'span' => array( 'class' => array() ),
							)
						);
						?>
					</h2>
					<p class="vpdl-why-subtitle"><?php esc_html_e( 'Your project remains connected from early feasibility to practical handover.', 'vpdl-theme' ); ?></p>

					<div class="vpdl-value-cards">
						<div class="vpdl-value-card">
							<span>01</span>
							<div>
								<h3 class="vpdl-why-card-title"><?php esc_html_e( 'Free early project consultations', 'vpdl-theme' ); ?></h3>
								<p class="vpdl-why-card-desc"><?php esc_html_e( 'While competitors frequently charge up to £150 for an initial meeting, our directors offer preliminary feasibility advice free of charge.', 'vpdl-theme' ); ?></p>
							</div>
						</div>
						<div class="vpdl-value-card">
							<span>02</span>
							<div>
								<h3 class="vpdl-why-card-title"><?php esc_html_e( 'In-house structural engineering rigour', 'vpdl-theme' ); ?></h3>
								<p class="vpdl-why-card-desc"><?php esc_html_e( 'Over 25 years of design experience across steel, concrete, timber, and foundation systems backing every architectural drawing.', 'vpdl-theme' ); ?></p>
							</div>
						</div>
						<div class="vpdl-value-card">
							<span>03</span>
							<div>
								<h3 class="vpdl-why-card-title"><?php esc_html_e( 'Complete 360° project coordination', 'vpdl-theme' ); ?></h3>
								<p class="vpdl-why-card-desc"><?php esc_html_e( 'Seamless alignment between structural engineers, planning officers, main contractors, letting agents, and warranty insurers.', 'vpdl-theme' ); ?></p>
							</div>
						</div>
						<div class="vpdl-value-card">
							<span>04</span>
							<div>
								<h3 class="vpdl-why-card-title"><?php esc_html_e( 'BIM & enterprise cloud tracking', 'vpdl-theme' ); ?></h3>
								<p class="vpdl-why-card-desc"><?php esc_html_e( 'Modern Building Information Modeling, laser surveying, and transparent technical documentation across all project stages.', 'vpdl-theme' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Process section -->
	<section class="vpdl-process-zone" id="vpdl-process">
		<div class="vpdl-container">
			<div class="vpdl-process-header" data-reveal>
				<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Our Process', 'vpdl-theme' ); ?></div>
				<h2 class="vpdl-process-title"><?php esc_html_e( 'A CLEAR ROUTE TO COMPLETION.', 'vpdl-theme' ); ?></h2>
				<p class="vpdl-process-desc"><?php esc_html_e( 'Our structured workflow keeps decisions, statutory approvals, and on-site delivery moving forward without friction.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="vpdl-process-timeline" data-reveal>
				<div class="vpdl-process-step">
					<span class="vpdl-process-step-idx">01</span>
					<h3><?php esc_html_e( 'CONSULT', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Free preliminary consultation to assess project aspirations, boundaries, and initial viability.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-process-step">
					<span class="vpdl-process-step-idx">02</span>
					<h3><?php esc_html_e( 'ASSESS', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Review local planning policy, geotechnical soil constraints, and structural parameters.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-process-step">
					<span class="vpdl-process-step-idx">03</span>
					<h3><?php esc_html_e( 'PLAN & DESIGN', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Develop 3D visual concepts, floor plans, and statutory planning application submissions.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-process-step">
					<span class="vpdl-process-step-idx">04</span>
					<h3><?php esc_html_e( 'ENGINEER', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Produce full Eurocode structural calculations, connection details, and Building Control packs.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-process-step">
					<span class="vpdl-process-step-idx">05</span>
					<h3><?php esc_html_e( 'DELIVER', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Administer building contracts, inspect quality on site, and achieve certified practical completion.', 'vpdl-theme' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- Sectors section -->
	<section class="vpdl-sectors-zone" id="vpdl-sectors">
		<div class="vpdl-container">
			<div class="vpdl-sector-duo" data-reveal>
				<div class="vpdl-sector-frame">
					<img src="<?php echo esc_url( $vpdl_img_base . '22.jpg' ); ?>" alt="<?php esc_attr_e( 'Residential sector development', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
					<div class="vpdl-sector-frame-overlay">
						<span class="vpdl-sector-kicker"><?php esc_html_e( '01 / RESIDENTIAL & BTL', 'vpdl-theme' ); ?></span>
						<h3 class="vpdl-sector-title"><?php echo wp_kses( __( 'HOMES DESIGNED<br>AROUND REAL LIFE.', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h3>
						<p class="vpdl-sector-desc"><?php esc_html_e( 'House extensions, vertical additions, buy-to-let sourcing, HMO conversions, and new-build housing.', 'vpdl-theme' ); ?></p>
					</div>
				</div>
				<div class="vpdl-sector-frame">
					<img src="<?php echo esc_url( $vpdl_img_base . '11.jpg' ); ?>" alt="<?php esc_attr_e( 'Commercial and industrial property sector', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
					<div class="vpdl-sector-frame-overlay">
						<span class="vpdl-sector-kicker"><?php esc_html_e( '02 / COMMERCIAL & LOGISTICS', 'vpdl-theme' ); ?></span>
						<h3 class="vpdl-sector-title"><?php echo wp_kses( __( 'SPACES BUILT<br>FOR BUSINESS.', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h3>
						<p class="vpdl-sector-desc"><?php esc_html_e( 'Commercial conversions, office fit-outs, industrial warehouses, and development site disposal agency.', 'vpdl-theme' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Team section (SVG avatars only, no personal names) -->
	<section class="vpdl-team-zone" id="vpdl-leadership">
		<div class="vpdl-container">
			<div class="vpdl-section-head" data-reveal>
				<div>
					<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Executive Directorate', 'vpdl-theme' ); ?></div>
					<h2 class="vpdl-team-section-title"><?php echo wp_kses( __( 'EXPERIENCE BEHIND<br>EVERY DECISION.', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h2>
				</div>
				<p class="vpdl-team-section-desc"><?php esc_html_e( 'Decades of combined multidisciplinary leadership across structural engineering, human resources, and enterprise IT systems.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="vpdl-team-grid" data-reveal>
	<!-- 01: Principal Consultant -->
	<div class="vpdl-team-card">
		<div class="vpdl-team-photo" style="display:flex;align-items:flex-end;justify-content:center;background:#ededed;min-height:240px;overflow:hidden;">
			<svg viewBox="0 0 240 240" width="100%" height="240" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
				<path d="M22 240c6-38 30-56 70-62l28 18 28-18c40 6 64 24 70 62H22z" fill="#9ca3af"/>
				<path d="M92 178l14 26 14-8-28-18zm56 0l-14 26-14-8 28-18z" fill="#b4b9c2"/>
				<path d="M108 188h24l-12 24-12-24z" fill="#e5e7eb"/>
				<rect x="96" y="142" width="48" height="44" rx="14" fill="#c4c8cf"/>
				<path d="M78 106c-6 0-8 10-6 20 2 9 7 15 11 14l-5-34zm84 0c6 0 8 10 6 20-2 9-7 15-11 14l5-34z" fill="#c4c8cf"/>
				<path d="M80 96c0-28 18-46 40-46s40 18 40 46c0 30-14 58-40 58s-40-28-40-58z" fill="#d1d5db"/>
				<path d="M78 96c-2-28 14-50 44-50 28 0 42 18 40 46-3-16-8-24-22-24-10 0-20 4-36 2-12-1-20 6-26 26z" fill="#8b9099"/>
			</svg>
		</div>
		<div class="vpdl-team-meta">
			<span>01</span>
			<div>
				<h3 class="vpdl-team-name"><?php esc_html_e( 'PRINCIPAL CONSULTANT', 'vpdl-theme' ); ?></h3>
				<p class="vpdl-team-role"><?php esc_html_e( 'Structural Engineering Leadership (25+ Yrs Exp)', 'vpdl-theme' ); ?></p>
			</div>
		</div>
	</div>

	<!-- 02: Operations Director -->
	<div class="vpdl-team-card">
		<div class="vpdl-team-photo" style="display:flex;align-items:flex-end;justify-content:center;background:#ededed;min-height:240px;overflow:hidden;">
			<svg viewBox="0 0 240 240" width="100%" height="240" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
				<path d="M28 240c6-36 30-54 68-60l24 22 24-22c38 6 62 24 68 60H28z" fill="#9ca3af"/>
				<path d="M96 180l24 28 24-28-24 14-24-14z" fill="#e5e7eb"/>
				<rect x="98" y="142" width="44" height="44" rx="14" fill="#c4c8cf"/>
				<path d="M74 128c-2-36 8-76 46-76s48 40 46 76c-4 18-10 34-18 42h-56c-8-8-14-24-18-42z" fill="#8b9099"/>
				<path d="M84 100c0-26 16-44 36-44s36 18 36 44c0 28-13 54-36 54s-36-26-36-54z" fill="#d1d5db"/>
				<path d="M82 96c2-24 18-40 38-40 22 0 36 16 38 40-10-16-24-24-42-22-14 1-24 8-34 22z" fill="#8b9099"/>
			</svg>
		</div>
		<div class="vpdl-team-meta">
			<span>02</span>
			<div>
				<h3 class="vpdl-team-name"><?php esc_html_e( 'OPERATIONS DIRECTOR', 'vpdl-theme' ); ?></h3>
				<p class="vpdl-team-role"><?php esc_html_e( 'HR & Operations Leadership', 'vpdl-theme' ); ?></p>
			</div>
		</div>
	</div>

	<!-- 03: IT & BIM Director -->
	<div class="vpdl-team-card">
		<div class="vpdl-team-photo" style="display:flex;align-items:flex-end;justify-content:center;background:#ededed;min-height:240px;overflow:hidden;">
			<svg viewBox="0 0 240 240" width="100%" height="240" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
				<path d="M22 240c6-38 30-56 70-62l28 18 28-18c40 6 64 24 70 62H22z" fill="#9ca3af"/>
				<path d="M92 178l14 26 14-8-28-18zm56 0l-14 26-14-8 28-18z" fill="#b4b9c2"/>
				<path d="M108 188h24l-12 24-12-24z" fill="#e5e7eb"/>
				<rect x="96" y="142" width="48" height="44" rx="14" fill="#c4c8cf"/>
				<path d="M78 106c-6 0-8 10-6 20 2 9 7 15 11 14l-5-34zm84 0c6 0 8 10 6 20-2 9-7 15-11 14l5-34z" fill="#c4c8cf"/>
				<path d="M80 96c0-28 18-46 40-46s40 18 40 46c0 30-14 58-40 58s-40-28-40-58z" fill="#d1d5db"/>
				<path d="M78 92c2-26 18-46 44-46 24 0 40 18 40 44-6-12-16-20-34-20-16 0-34 4-50 22z" fill="#8b9099"/>
			</svg>
		</div>
		<div class="vpdl-team-meta">
			<span>03</span>
			<div>
				<h3 class="vpdl-team-name"><?php esc_html_e( 'IT & BIM DIRECTOR', 'vpdl-theme' ); ?></h3>
				<p class="vpdl-team-role"><?php esc_html_e( 'Systems & BIM Technology', 'vpdl-theme' ); ?></p>
			</div>
		</div>
	</div>

	<!-- 04: Technical Associates -->
	<div class="vpdl-team-card">
		<div class="vpdl-team-photo" style="display:flex;align-items:flex-end;justify-content:center;background:#ededed;min-height:240px;overflow:hidden;">
			<svg viewBox="0 0 240 240" width="100%" height="240" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
				<!-- Back member -->
				<path d="M108 240c4-28 20-42 50-46l18 14 18-14c22 4 36 16 40 46H108z" fill="#aeb3bc"/>
				<rect x="150" y="160" width="32" height="32" rx="10" fill="#cfd3da"/>
				<path d="M138 124c0-20 12-34 28-34s28 14 28 34c0 22-10 42-28 42s-28-20-28-42z" fill="#d8dce2"/>
				<path d="M136 120c2-18 14-32 32-32 16 0 28 12 28 30-8-10-18-14-32-12-12 1-20 5-28 14z" fill="#9ca3af"/>
				<!-- Front member -->
				<path d="M14 240c5-34 26-50 62-56l24 16 24-16c36 6 57 22 62 56H14z" fill="#9ca3af"/>
				<rect x="80" y="148" width="40" height="38" rx="12" fill="#c4c8cf"/>
				<path d="M66 108c0-24 15-40 34-40s34 16 34 40c0 26-12 48-34 48s-34-22-34-48z" fill="#d1d5db"/>
				<path d="M64 104c2-22 16-38 38-38 20 0 34 14 34 36-8-12-20-18-38-16-14 1-24 6-34 18z" fill="#8b9099"/>
			</svg>
		</div>
		<div class="vpdl-team-meta">
			<span>04</span>
			<div>
				<h3 class="vpdl-team-name"><?php esc_html_e( 'TECHNICAL ASSOCIATES', 'vpdl-theme' ); ?></h3>
				<p class="vpdl-team-role"><?php esc_html_e( 'Planning & Structural Surveying Team', 'vpdl-theme' ); ?></p>
			</div>
		</div>
	</div>
</div>
		</div>
	</section>

	<!-- Testimonials section -->
	<section class="vpdl-testimonial-zone" id="vpdl-testimonials">
		<div class="vpdl-container">
			<div class="vpdl-section-head" data-reveal>
				<div>
					<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Client Experience', 'vpdl-theme' ); ?></div>
					<h2 class="vpdl-testimonial-section-title">
						<?php
						echo wp_kses(
							__( 'TRUST BUILT <span class="vpdl-text-brand-red">THROUGH DELIVERY.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
				</div>
			</div>

			<div class="vpdl-testimonial-slider-wrap" data-reveal>
				<div class="vpdl-testimonial-track-container">
					<div class="vpdl-testimonial-track" id="vpdlTestimonialTrack">
						<div class="vpdl-testimonial-slide">
							<div class="vpdl-testimonial-media">
								<img src="<?php echo esc_url( $vpdl_img_base . '6.jpg' ); ?>" alt="<?php esc_attr_e( 'Bentry Road Residential Client', 'vpdl-theme' ); ?>" width="1000" height="750" loading="lazy" decoding="async">
							</div>
							<div class="vpdl-testimonial-copy">
								<div class="vpdl-quote-icon" aria-hidden="true">“</div>
								<blockquote>
									<?php esc_html_e( 'VPDL managed our home extension drawings and Building Control package seamlessly up to RIBA Stage 4. Having structural calculations resolved by the same practice eliminated costly on-site variation claims.', 'vpdl-theme' ); ?>
								</blockquote>
								<div class="vpdl-client-foot">
									<div>
										<strong class="vpdl-client-name"><?php esc_html_e( 'Residential Client', 'vpdl-theme' ); ?></strong>
										<span class="vpdl-client-project"><?php esc_html_e( 'Residential Extension Scheme · Bentry Road', 'vpdl-theme' ); ?></span>
									</div>
									<div class="vpdl-rating-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'vpdl-theme' ); ?>">★★★★★</div>
								</div>
							</div>
						</div>

						<div class="vpdl-testimonial-slide">
							<div class="vpdl-testimonial-media">
								<img src="<?php echo esc_url( $vpdl_img_base . '11.jpg' ); ?>" alt="<?php esc_attr_e( 'Commercial Fit-Out Client', 'vpdl-theme' ); ?>" width="1000" height="750" loading="lazy" decoding="async">
							</div>
							<div class="vpdl-testimonial-copy">
								<div class="vpdl-quote-icon" aria-hidden="true">“</div>
								<blockquote>
									<?php esc_html_e( 'Managing council planning requirements while keeping contractor procurement on budget seemed daunting until VPDL stepped in. Their 360-degree coordination was invaluable to our business expansion.', 'vpdl-theme' ); ?>
								</blockquote>
								<div class="vpdl-client-foot">
									<div>
										<strong class="vpdl-client-name"><?php esc_html_e( 'Commercial Client', 'vpdl-theme' ); ?></strong>
										<span class="vpdl-client-project"><?php esc_html_e( 'Commercial Office Fit-Out · Hayes', 'vpdl-theme' ); ?></span>
									</div>
									<div class="vpdl-rating-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'vpdl-theme' ); ?>">★★★★★</div>
								</div>
							</div>
						</div>

						<div class="vpdl-testimonial-slide">
							<div class="vpdl-testimonial-media">
								<img src="<?php echo esc_url( $vpdl_img_base . '4.jpg' ); ?>" alt="<?php esc_attr_e( 'Property Investment Client', 'vpdl-theme' ); ?>" width="1000" height="750" loading="lazy" decoding="async">
							</div>
							<div class="vpdl-testimonial-copy">
								<div class="vpdl-quote-icon" aria-hidden="true">“</div>
								<blockquote>
									<?php esc_html_e( 'Outstanding regional knowledge across Wales and Newport. They sourced our buy-to-let property, managed the structural reconfiguration, and oversaw tenant handover with absolute professionalism.', 'vpdl-theme' ); ?>
								</blockquote>
								<div class="vpdl-client-foot">
									<div>
										<strong class="vpdl-client-name"><?php esc_html_e( 'Investment Client', 'vpdl-theme' ); ?></strong>
										<span class="vpdl-client-project"><?php esc_html_e( 'Buy-to-Let Investment Portfolio · South Wales', 'vpdl-theme' ); ?></span>
									</div>
									<div class="vpdl-rating-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'vpdl-theme' ); ?>">★★★★★</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="vpdl-slider-controls-deck">
					<div class="vpdl-slider-dots" id="vpdlTestimonialDots">
						<button type="button" class="vpdl-slider-dot vpdl-is-active" data-index="0" aria-label="<?php esc_attr_e( 'Slide 1', 'vpdl-theme' ); ?>"></button>
						<button type="button" class="vpdl-slider-dot" data-index="1" aria-label="<?php esc_attr_e( 'Slide 2', 'vpdl-theme' ); ?>"></button>
						<button type="button" class="vpdl-slider-dot" data-index="2" aria-label="<?php esc_attr_e( 'Slide 3', 'vpdl-theme' ); ?>"></button>
					</div>
					<div class="vpdl-slider-arrows-group">
						<button type="button" class="vpdl-slider-nav-btn" id="vpdlPrevSlide" aria-label="<?php esc_attr_e( 'Previous review', 'vpdl-theme' ); ?>">←</button>
						<button type="button" class="vpdl-slider-nav-btn" id="vpdlNextSlide" aria-label="<?php esc_attr_e( 'Next review', 'vpdl-theme' ); ?>">→</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- FAQ section -->
	<section class="vpdl-faq-zone" id="vpdl-faq">
		<div class="vpdl-container">
			<div class="vpdl-faq-grid" data-reveal>
				<div>
					<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'FAQ', 'vpdl-theme' ); ?></div>
					<h2 class="vpdl-faq-section-title"><?php echo wp_kses( __( 'QUESTIONS BEFORE<br>YOU GET STARTED?', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h2>
					<p class="vpdl-faq-section-desc"><?php esc_html_e( 'Answers regarding our services, consultation fees, and multidisciplinary practice model.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-faq-feed">
					<div class="vpdl-faq-unit vpdl-is-open">
						<button type="button" aria-expanded="true" aria-controls="vpdl-faq1">
							<div><span>01</span><?php esc_html_e( 'ARE INITIAL CONSULTATIONS REALLY FREE OF CHARGE?', 'vpdl-theme' ); ?></div>
							<i aria-hidden="true">+</i>
						</button>
						<div class="vpdl-faq-content" id="vpdl-faq1">
							<p><?php esc_html_e( 'Yes. While competitors in the market charge up to £150 for an initial meeting, VPDL provides early planning and project feasibility advice free of charge to give your scheme the best possible start.', 'vpdl-theme' ); ?></p>
						</div>
					</div>
					<div class="vpdl-faq-unit">
						<button type="button" aria-expanded="false" aria-controls="vpdl-faq2">
							<div><span>02</span><?php esc_html_e( 'WHAT DISCIPLINES DOES VPDL COMBINE IN-HOUSE?', 'vpdl-theme' ); ?></div>
							<i aria-hidden="true">+</i>
						</button>
						<div class="vpdl-faq-content" id="vpdl-faq2">
							<p><?php esc_html_e( 'We provide full-spectrum services including Town Planning & Prior Approval, Architectural Design & 3D Modeling, Eurocode Structural Calculations, Development Consulting, Project & Site Management, and Building Surveys & Party Wall Awards.', 'vpdl-theme' ); ?></p>
						</div>
					</div>
					<div class="vpdl-faq-unit">
						<button type="button" aria-expanded="false" aria-controls="vpdl-faq3">
							<div><span>03</span><?php esc_html_e( 'WHICH GEOGRAPHICAL REGIONS DO YOU COVER?', 'vpdl-theme' ); ?></div>
							<i aria-hidden="true">+</i>
						</button>
						<div class="vpdl-faq-content" id="vpdl-faq3">
							<p><?php esc_html_e( 'Our core UK operations cover Wales, Newport, Bristol, Northern England, and Greater London. Registered in England.', 'vpdl-theme' ); ?></p>
						</div>
					</div>
					<div class="vpdl-faq-unit">
						<button type="button" aria-expanded="false" aria-controls="vpdl-faq4">
							<div><span>04</span><?php esc_html_e( 'HOW DOES THE 50% PARTNER PROGRAMME WORK?', 'vpdl-theme' ); ?></div>
							<i aria-hidden="true">+</i>
						</button>
						<div class="vpdl-faq-content" id="vpdl-faq4">
							<p><?php esc_html_e( 'We offer strategic partners, estate agents, and intermediaries up to 50% commission on client introductions or up to 50% project shares in qualified property development joint ventures.', 'vpdl-theme' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Consultation intake form -->
	<section class="vpdl-intake-zone" id="vpdl-consultation">
		<div class="vpdl-container">
			<div class="vpdl-intake-card" data-reveal>
				<div class="vpdl-intake-side-deck">
					<div>
						<div class="vpdl-mono-tag vpdl-mono-tag-red-tint"><?php esc_html_e( 'Free Project Intake', 'vpdl-theme' ); ?></div>
						<h2><?php esc_html_e( 'START YOUR CONSULTATION.', 'vpdl-theme' ); ?></h2>
						<p><?php esc_html_e( 'Tell us about your property, goals, and timeline. Our directors will review your parameters and provide initial feasibility guidance free of charge.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="vpdl-direct-callout-box">
						<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
						<div>
							<strong><?php esc_html_e( 'Prefer WhatsApp or Email?', 'vpdl-theme' ); ?></strong>
							<a href="<?php echo esc_url( $vpdl_wa_link ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $vpdl_phone_display ); ?></a>
							<br>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $vpdl_email ) ); ?>"><?php echo esc_html( antispambot( $vpdl_email ) ); ?></a>
						</div>
					</div>
				</div>

				<div class="vpdl-intake-form-deck">
					<form id="vpdlProjectIntakeForm" method="POST" action="<?php echo esc_url( $vpdl_consult_url ); ?>" novalidate autocomplete="on">
						<?php wp_nonce_field( 'vpdl_project_intake_action', 'vpdl_project_intake_nonce' ); ?>
						<input type="hidden" name="form_type" value="project_intake">

						<div class="vpdl-intake-form-grid">
							<fieldset class="vpdl-form-group-full">
								<legend class="vpdl-form-label"><?php esc_html_e( 'Project Scope', 'vpdl-theme' ); ?></legend>
								<div class="vpdl-pill-select-grid">
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-scope1" name="project_scope" value="Planning & Development" checked>
										<label for="vpdl-scope1"><?php esc_html_e( 'Planning', 'vpdl-theme' ); ?></label>
									</div>
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-scope2" name="project_scope" value="Architectural & 3D Modeling">
										<label for="vpdl-scope2"><?php esc_html_e( 'Architecture & 3D', 'vpdl-theme' ); ?></label>
									</div>
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-scope3" name="project_scope" value="Structural Calculations">
										<label for="vpdl-scope3"><?php esc_html_e( 'Structural', 'vpdl-theme' ); ?></label>
									</div>
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-scope4" name="project_scope" value="Party Wall & Surveys">
										<label for="vpdl-scope4"><?php esc_html_e( 'Party Wall', 'vpdl-theme' ); ?></label>
									</div>
								</div>
							</fieldset>

							<div>
								<label class="vpdl-form-label" for="vpdlClientName"><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input class="vpdl-form-control" type="text" id="vpdlClientName" name="client_name" required placeholder="<?php esc_attr_e( 'Your name', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlClientEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input class="vpdl-form-control" type="email" id="vpdlClientEmail" name="client_email" required placeholder="<?php esc_attr_e( 'you@example.com', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlClientPhone"><?php esc_html_e( 'WhatsApp / Phone', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input class="vpdl-form-control" type="tel" id="vpdlClientPhone" name="client_phone" required placeholder="<?php esc_attr_e( '+44 7806 990035', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlProjectLocation"><?php esc_html_e( 'Site Location (Postcode / City)', 'vpdl-theme' ); ?></label>
								<input class="vpdl-form-control" type="text" id="vpdlProjectLocation" name="project_location" placeholder="<?php esc_attr_e( 'e.g. Newport, Bristol, London', 'vpdl-theme' ); ?>">
							</div>

							<fieldset class="vpdl-form-group-full">
								<legend class="vpdl-form-label"><?php esc_html_e( 'Target Investment Bracket', 'vpdl-theme' ); ?></legend>
								<div class="vpdl-pill-select-grid">
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-budget1" name="project_budget" value="Under £50k">
										<label for="vpdl-budget1"><?php esc_html_e( 'Under £50k', 'vpdl-theme' ); ?></label>
									</div>
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-budget2" name="project_budget" value="£50k-£150k">
										<label for="vpdl-budget2"><?php esc_html_e( '£50k – £150k', 'vpdl-theme' ); ?></label>
									</div>
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-budget3" name="project_budget" value="£150k-£350k" checked>
										<label for="vpdl-budget3"><?php esc_html_e( '£150k – £350k', 'vpdl-theme' ); ?></label>
									</div>
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-budget4" name="project_budget" value="£350k+">
										<label for="vpdl-budget4"><?php esc_html_e( '£350k+', 'vpdl-theme' ); ?></label>
									</div>
								</div>
							</fieldset>

							<div class="vpdl-form-group-full">
								<label class="vpdl-form-label" for="vpdlProjectSummary"><?php esc_html_e( 'Project Brief & Key Requirements', 'vpdl-theme' ); ?></label>
								<textarea class="vpdl-form-control" id="vpdlProjectSummary" name="project_summary" placeholder="<?php esc_attr_e( 'Outline your property type, current stage, timeline goals, or structural requirements...', 'vpdl-theme' ); ?>"></textarea>
							</div>

							<div class="vpdl-form-group-full">
								<small style="display:block;margin-bottom:10px;color:#4b5563;"><?php esc_html_e( 'Note: VPDL does not charge VAT. Any VAT shown in estimates is for client budgeting purposes only.', 'vpdl-theme' ); ?></small>
								<button type="submit" id="vpdlHomeConsultationBtn" class="vpdl-btn-brand-submit vpdl-w-100">
									<span id="vpdlHomeBtnText"><?php esc_html_e( 'Submit Free Consultation Request', 'vpdl-theme' ); ?></span>
									<i aria-hidden="true">↗</i>
								</button>
							</div>
						</div>
						<div id="vpdlFormSuccessMessage" class="vpdl-form-status vpdl-is-hidden vpdl-mt-18" role="status" aria-live="polite">
							<?php esc_html_e( 'Thank you. Your consultation brief has been recorded. Our practice directors will review your parameters and follow up within 24 business hours.', 'vpdl-theme' ); ?>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA bridge -->
	<section class="vpdl-inter-section-cta-zone" id="vpdl-direct-appraisal">
		<div class="vpdl-container">
			<div class="vpdl-inter-cta-banner" data-reveal>
				<div class="vpdl-inter-cta-copy">
					<div class="vpdl-mono-tag vpdl-mb-8"><?php esc_html_e( 'Direct Practice Access', 'vpdl-theme' ); ?></div>
					<h3><?php esc_html_e( 'PREFER AN IMMEDIATE WHATSAPP APPRAISAL?', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Speak directly with our chartered consultants to confirm planning thresholds, permitted development allowances, or structural bearing constraints before preparing documents.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-inter-cta-actions">
					<a class="vpdl-btn-brand-submit" href="<?php echo esc_url( $vpdl_wa_link ); ?>" target="_blank" rel="noopener noreferrer">
						<span><?php printf( esc_html__( 'WhatsApp %s', 'vpdl-theme' ), esc_html( $vpdl_phone_display ) ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
					<a class="vpdl-btn-ghost-dark" href="#vpdl-consultation">
						<span><?php esc_html_e( 'Book Early Intake', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↓</i>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Video walkthrough form -->
	<section class="vpdl-video-appraisal-zone" id="vpdl-video-consultation">
		<div class="vpdl-container">
			<div class="vpdl-video-appraisal-card" data-reveal>
				<div class="vpdl-video-appraisal-info">
					<div>
						<div class="vpdl-mono-tag vpdl-mono-tag-red-tint vpdl-mb-12"><?php esc_html_e( 'Virtual Feasibility Desk', 'vpdl-theme' ); ?></div>
						<h2><?php esc_html_e( 'RECORD & SUBMIT A SITE WALKTHROUGH.', 'vpdl-theme' ); ?></h2>
						<p><?php esc_html_e( 'Cannot accommodate an immediate on-site visit? Film a quick 60–90 second smartphone video walkthrough of your property. Our structural engineers and planning consultants review your footage in advance of your scheduled video meeting.', 'vpdl-theme' ); ?></p>
					</div>

					<div class="vpdl-video-guidance-box">
						<h4 class="vpdl-video-guidance-title"><?php esc_html_e( 'Recommended Filming Protocol:', 'vpdl-theme' ); ?></h4>
						<ul class="vpdl-video-guidance-list">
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

				<div class="vpdl-video-appraisal-form-deck">
					<form id="vpdlVideoAppraisalForm" method="POST" action="<?php echo esc_url( $vpdl_consult_url ); ?>" enctype="multipart/form-data" novalidate>
						<?php wp_nonce_field( 'vpdl_video_appraisal_action', 'vpdl_video_appraisal_nonce' ); ?>
						<input type="hidden" name="form_type" value="video_walkthrough_booking">

						<div class="vpdl-intake-form-grid">
							<div>
								<label class="vpdl-form-label" for="vpdlVideoClientName"><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input class="vpdl-form-control" type="text" id="vpdlVideoClientName" name="video_client_name" required placeholder="<?php esc_attr_e( 'Your name', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlVideoClientEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input class="vpdl-form-control" type="email" id="vpdlVideoClientEmail" name="video_client_email" required placeholder="<?php esc_attr_e( 'you@example.com', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlVideoClientPhone"><?php esc_html_e( 'Telephone / WhatsApp', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input class="vpdl-form-control" type="tel" id="vpdlVideoClientPhone" name="video_client_phone" required placeholder="<?php esc_attr_e( '+44 7806 990035', 'vpdl-theme' ); ?>">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlVideoSitePostcode"><?php esc_html_e( 'Property Postcode / City', 'vpdl-theme' ); ?></label>
								<input class="vpdl-form-control" type="text" id="vpdlVideoSitePostcode" name="video_postcode" placeholder="<?php esc_attr_e( 'e.g. NP20 / BS1 / London', 'vpdl-theme' ); ?>">
							</div>

							<fieldset class="vpdl-form-group-full">
								<legend class="vpdl-form-label"><?php esc_html_e( 'Preferred Video Meeting Platform', 'vpdl-theme' ); ?></legend>
								<div class="vpdl-pill-select-grid vpdl-pill-grid-3">
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-platform1" name="meeting_platform" value="Google Meet" checked>
										<label for="vpdl-platform1"><?php esc_html_e( 'Google Meet', 'vpdl-theme' ); ?></label>
									</div>
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-platform2" name="meeting_platform" value="Microsoft Teams">
										<label for="vpdl-platform2"><?php esc_html_e( 'MS Teams', 'vpdl-theme' ); ?></label>
									</div>
									<div class="vpdl-pill-radio">
										<input type="radio" id="vpdl-platform3" name="meeting_platform" value="Zoom">
										<label for="vpdl-platform3"><?php esc_html_e( 'Zoom', 'vpdl-theme' ); ?></label>
									</div>
								</div>
							</fieldset>

							<div class="vpdl-form-group-full">
								<label class="vpdl-form-label" for="vpdlSiteVideoFile"><?php esc_html_e( 'Option A: Upload Site Video File (MP4, MOV, WebM · Max 100MB)', 'vpdl-theme' ); ?></label>
								<div class="vpdl-video-dropzone" id="vpdlVideoDropzone">
									<input class="vpdl-is-hidden" type="file" id="vpdlSiteVideoFile" name="site_video_file" accept="video/mp4,video/quicktime,video/webm,video/x-msvideo">
									<div class="vpdl-dropzone-content" id="vpdlDropzoneContent">
										<svg class="vpdl-dropzone-icon" viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
										<p class="vpdl-dropzone-title">
											<?php
											echo wp_kses(
												__( 'Drag &amp; drop video here, or <span class="vpdl-dropzone-browse">browse files</span>', 'vpdl-theme' ),
												array( 'span' => array( 'class' => array() ) )
											);
											?>
										</p>
										<small class="vpdl-dropzone-hint"><?php esc_html_e( 'Recommended max length: 90 seconds (compressed format)', 'vpdl-theme' ); ?></small>
									</div>
									<div class="vpdl-dropzone-selected-chip vpdl-is-hidden" id="vpdlDropzoneSelectedChip">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" aria-hidden="true" focusable="false"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
										<span class="vpdl-selected-video-name" id="vpdlSelectedVideoName"></span>
										<button class="vpdl-remove-video-btn" type="button" id="vpdlRemoveVideoFileBtn" aria-label="<?php esc_attr_e( 'Remove video', 'vpdl-theme' ); ?>">&times;</button>
									</div>
								</div>
							</div>

							<div class="vpdl-form-group-full">
								<label class="vpdl-form-label" for="vpdlVideoCloudLink"><?php esc_html_e( 'Option B: Or Paste Cloud Video Link (Google Drive / Dropbox / Loom / iCloud)', 'vpdl-theme' ); ?></label>
								<input class="vpdl-form-control" type="url" id="vpdlVideoCloudLink" name="video_cloud_link" placeholder="<?php esc_attr_e( 'https://drive.google.com/... or https://loom.com/share/...', 'vpdl-theme' ); ?>">
							</div>

							<div class="vpdl-form-group-full">
								<label class="vpdl-form-label" for="vpdlVideoNotes"><?php esc_html_e( 'Specific Questions for the Meeting', 'vpdl-theme' ); ?></label>
								<textarea class="vpdl-form-control vpdl-textarea-sm" id="vpdlVideoNotes" name="video_notes" rows="2" placeholder="<?php esc_attr_e( 'e.g. Can we remove the rear loadbearing wall without an intermediate column?', 'vpdl-theme' ); ?>"></textarea>
							</div>

							<div class="vpdl-form-group-full">
								<button type="submit" id="vpdlVideoSubmitBtn" class="vpdl-btn-brand-submit vpdl-w-100">
									<span id="vpdlVideoBtnText"><?php esc_html_e( 'Submit Walkthrough & Book Video Meeting', 'vpdl-theme' ); ?></span>
									<i aria-hidden="true">↗</i>
								</button>
							</div>
						</div>

						<div id="vpdlVideoSuccessMessage" class="vpdl-form-status vpdl-is-hidden vpdl-mt-18" role="status" aria-live="polite">
							<?php esc_html_e( 'Thank you. Your site walkthrough has been forwarded to our engineering desk. We will review your footage and issue meeting invites via your preferred video platform shortly.', 'vpdl-theme' ); ?>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>