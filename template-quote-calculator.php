<?php
/**
 * Template Name: Quote Calculator
 * Template Post Type: page
 *
 * 60-Second Instant Fee & Quotation Calculator: VPDL.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// 1. Read optional preset query parameters from header/service links.
$preset_service = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : '';

$vpdl_phone_display = '+44 (0) 3333 44 5807';
$vpdl_phone_link    = 'tel:+443333445807';
$vpdl_consult_url   = home_url( '/consultation' );
$vpdl_resources_url = home_url( '/resources' );
$vpdl_projects_url  = home_url( '/projects' );

$vpdl_calc_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => home_url( '/quote-calculator#breadcrumb' ),
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => __( 'Practice', 'vpdl-theme' ),
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => __( 'Fee Estimator', 'vpdl-theme' ),
					'item'     => home_url( '/quote-calculator' ),
				),
			),
		),
		array(
			'@type'               => 'WebApplication',
			'name'                => __( 'VPDL 60-Second Instant Architectural & Structural Fee Estimator', 'vpdl-theme' ),
			'url'                 => home_url( '/quote-calculator' ),
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'All',
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'GBP',
			),
			'provider'            => array(
				'@type' => 'ProfessionalService',
				'name'  => 'Volume Planning & Developments Ltd',
				'url'   => home_url( '/' ),
			),
		),
	),
);

get_header();
?>

	<!-- Schema.org JSON-LD Structured Data: WebApplication + BreadcrumbList -->
	<script type="application/ld+json">
	<?php echo wp_json_encode( $vpdl_calc_schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<!-- =========================================================
	     FEE CALCULATOR BODY CONTENT (PREMIUM VPDL BRAND SYSTEM)
	     ========================================================= -->
	<main id="vpdl-primary" class="vpdl-calculator-page-wrapper" data-preset-service="<?php echo esc_attr( $preset_service ); ?>">

		<!-- Top Architectural Datum & Backdrop -->
		<div class="vpdl-calculator-top-backdrop">
			<div class="vpdl-blueprint-grid-overlay" aria-hidden="true"></div>

			<!-- Centered Glassmorphic Breadcrumb Trail -->
			<div class="vpdl-breadcrumb-section">
				<div class="vpdl-container vpdl-breadcrumb-container">
					<nav class="vpdl-breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
								<polyline points="9 22 9 12 15 12 15 22"></polyline>
							</svg>
							<?php esc_html_e( 'Practice', 'vpdl-theme' ); ?>
						</a>
						<span class="vpdl-separator" aria-hidden="true">/</span>
						<span class="vpdl-current" aria-current="page"><?php esc_html_e( 'Fee Estimator', 'vpdl-theme' ); ?></span>
					</nav>
				</div>
			</div>

			<!-- Centered Hero Header -->
			<section class="vpdl-calculator-hero vpdl-centered-hero" id="vpdl-calculator-hero">
				<div class="vpdl-container vpdl-hero-container" data-reveal>
					<div class="vpdl-hero-kicker-pill">
						<span class="vpdl-kicker-dot" aria-hidden="true"></span>
						<span><?php esc_html_e( 'Instant Tariff Assessment · 60-Second Turnaround', 'vpdl-theme' ); ?></span>
					</div>
					<h1>
						<?php
						echo wp_kses(
							__( 'INSTANT <span class="vpdl-highlight-brand">FEE ESTIMATOR.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="vpdl-hero-lead"><?php esc_html_e( 'Configure your development parameters across town planning, architectural BIM design, Eurocode structural calculations, and party wall surveying for a transparent, itemized estimate with statutory 20% UK VAT breakdown.', 'vpdl-theme' ); ?></p>

					<!-- Fast Benchmark Chips -->
					<div class="vpdl-hero-stats-band">
						<div class="vpdl-h-stat-item">
							<strong><?php esc_html_e( '60 Seconds', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Instant Live Estimate', 'vpdl-theme' ); ?></small>
						</div>
						<div class="vpdl-h-stat-separator" aria-hidden="true"></div>
						<div class="vpdl-h-stat-item">
							<strong><?php esc_html_e( '100% Fixed', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Transparent Tariff Schedule', 'vpdl-theme' ); ?></small>
						</div>
						<div class="vpdl-h-stat-separator" aria-hidden="true"></div>
						<div class="vpdl-h-stat-item">
							<strong><?php esc_html_e( 'Zero Obligation', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Free Preliminary Assessment', 'vpdl-theme' ); ?></small>
						</div>
						<div class="vpdl-h-stat-separator" aria-hidden="true"></div>
						<div class="vpdl-h-stat-item">
							<strong><?php esc_html_e( 'Save up to 25%', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Integrated Multi-Stage Bundles', 'vpdl-theme' ); ?></small>
						</div>
					</div>
				</div>
			</section>
		</div>

		<!-- Calculator Main Layout Section -->
		<section class="vpdl-container vpdl-calculator-main-section" id="vpdl-calculator-main">
			<div class="vpdl-calc-grid-layout" data-reveal>

				<!-- Left Column: Interactive Configuration Matrix -->
				<div class="vpdl-calc-controls-card" id="vpdl-calc-controls">

					<!-- STEP 1: TYPOLOGY -->
					<div class="vpdl-step-header">
						<span class="vpdl-step-badge"><?php esc_html_e( 'Step 01', 'vpdl-theme' ); ?></span>
						<div>
							<h2 class="vpdl-card-heading"><?php esc_html_e( 'Select Project Typology & Scale', 'vpdl-theme' ); ?></h2>
							<p class="vpdl-section-subtext"><?php esc_html_e( 'Choose your primary development scope and adjust estimated internal floor area:', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<fieldset class="vpdl-calc-section-group">
						<legend class="vpdl-section-label"><?php esc_html_e( 'Primary Development Typology', 'vpdl-theme' ); ?></legend>
						<div class="vpdl-typology-card-grid">

							<label class="vpdl-typology-tile">
								<input type="radio" name="vpdl_calc_typology" value="extension" checked>
								<div class="vpdl-tile-content">
									<div class="vpdl-tile-icon-wrap">
										<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
									</div>
									<strong><?php esc_html_e( 'Rear / Side Extension', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Single / Double Storey Enlargement', 'vpdl-theme' ); ?></small>
								</div>
							</label>

							<label class="vpdl-typology-tile">
								<input type="radio" name="vpdl_calc_typology" value="loft">
								<div class="vpdl-tile-content">
									<div class="vpdl-tile-icon-wrap">
										<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path></svg>
									</div>
									<strong><?php esc_html_e( 'Loft / Mansard Conversion', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Dormer, Velux or Hip-to-Gable', 'vpdl-theme' ); ?></small>
								</div>
							</label>

							<label class="vpdl-typology-tile">
								<input type="radio" name="vpdl_calc_typology" value="newbuild">
								<div class="vpdl-tile-content">
									<div class="vpdl-tile-icon-wrap">
										<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16"></path><path d="M1 21h22"></path><path d="M9 7h1"></path><path d="M9 11h1"></path><path d="M9 15h1"></path><path d="M14 7h1"></path><path d="M14 11h1"></path><path d="M14 15h1"></path></svg>
									</div>
									<strong><?php esc_html_e( 'New Build Housing', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Bespoke Dwellings & Infill Schemes', 'vpdl-theme' ); ?></small>
								</div>
							</label>

							<label class="vpdl-typology-tile">
								<input type="radio" name="vpdl_calc_typology" value="conversion">
								<div class="vpdl-tile-content">
									<div class="vpdl-tile-icon-wrap">
										<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
									</div>
									<strong><?php esc_html_e( 'Flat / HMO Conversion', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Commercial Class MA / Multi-Unit', 'vpdl-theme' ); ?></small>
								</div>
							</label>

						</div>
					</fieldset>

					<!-- SLIDER: GROSS INTERNAL AREA -->
					<div class="vpdl-calc-section-group vpdl-slider-group-box">
						<div class="vpdl-range-header">
							<div>
								<label class="vpdl-section-label vpdl-mb-2" for="vpdlFloorAreaRange"><?php esc_html_e( 'Estimated Gross Internal Area (GIA)', 'vpdl-theme' ); ?></label>
								<span class="vpdl-subtext-slider"><?php esc_html_e( 'Drag slider to adjust proposed development footprint', 'vpdl-theme' ); ?></span>
							</div>
							<div class="vpdl-range-display-badge">
								<span class="vpdl-range-val" id="vpdlAreaDisplay">45</span>
								<span class="vpdl-range-unit"><?php esc_html_e( 'sq m', 'vpdl-theme' ); ?></span>
							</div>
						</div>

						<div class="vpdl-slider-wrapper">
							<input type="range" class="vpdl-range-slider" id="vpdlFloorAreaRange" min="15" max="350" step="5" value="45" aria-label="<?php esc_attr_e( 'Estimated Gross Internal Area in square meters', 'vpdl-theme' ); ?>">
							<div class="vpdl-slider-fill-track" id="vpdlSliderFillTrack"></div>
						</div>

						<div class="vpdl-range-limits">
							<span>
								<?php
								echo wp_kses(
									__( '<strong>15 m²</strong> (Single Kitchen/Side Pod)', 'vpdl-theme' ),
									array( 'strong' => array() )
								);
								?>
							</span>
							<span>
								<?php
								echo wp_kses(
									__( '<strong>120 m²</strong> (Average Full Home)', 'vpdl-theme' ),
									array( 'strong' => array() )
								);
								?>
							</span>
							<span>
								<?php
								echo wp_kses(
									__( '<strong>350 m²</strong> (Major Complex Scheme)', 'vpdl-theme' ),
									array( 'strong' => array() )
								);
								?>
							</span>
						</div>
					</div>

					<!-- STEP 2: PROFESSIONAL SERVICE DISCIPLINES -->
					<div class="vpdl-step-header vpdl-mt-42">
						<span class="vpdl-step-badge vpdl-step-badge-purple"><?php esc_html_e( 'Step 02', 'vpdl-theme' ); ?></span>
						<div>
							<h2 class="vpdl-card-heading"><?php esc_html_e( 'Select Practice Disciplines', 'vpdl-theme' ); ?></h2>
							<p class="vpdl-section-subtext"><?php esc_html_e( 'Toggle the statutory and technical services required for your scheme:', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<div class="vpdl-disciplines-stack">

						<!-- 01. Town Planning -->
						<div class="vpdl-discipline-box vpdl-is-selected" id="vpdlBoxPlanning" data-chk="vpdlChkPlanning">
							<div class="vpdl-custom-toggle">
								<input type="checkbox" id="vpdlChkPlanning" checked aria-label="<?php esc_attr_e( 'Include Town Planning & Permitted Development', 'vpdl-theme' ); ?>">
								<span class="vpdl-toggle-slider"></span>
							</div>
							<div class="vpdl-discipline-copy">
								<div class="vpdl-discipline-title">
									<strong><?php esc_html_e( 'Town Planning & Prior Approval', 'vpdl-theme' ); ?></strong>
									<span class="vpdl-badge-code vpdl-badge-planning"><?php esc_html_e( 'Planning', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( 'Laser survey coordination, Permitted Development Class MA prior approval, Lawful Development Certificates, or full council planning applications.', 'vpdl-theme' ); ?></p>
							</div>
							<div class="vpdl-discipline-fee" id="vpdlFeePlanning">£850.00</div>
						</div>

						<!-- 02. Architecture & BIM -->
						<div class="vpdl-discipline-box vpdl-is-selected" id="vpdlBoxArchitecture" data-chk="vpdlChkArchitecture">
							<div class="vpdl-custom-toggle">
								<input type="checkbox" id="vpdlChkArchitecture" checked aria-label="<?php esc_attr_e( 'Include Architectural 3D Modeling & Working Drawings', 'vpdl-theme' ); ?>">
								<span class="vpdl-toggle-slider"></span>
							</div>
							<div class="vpdl-discipline-copy">
								<div class="vpdl-discipline-title">
									<strong><?php esc_html_e( 'Architectural Design & 3D Modeling', 'vpdl-theme' ); ?></strong>
									<span class="vpdl-badge-code vpdl-badge-architecture"><?php esc_html_e( 'Architecture', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( '3D Revit BIM digital twins, photorealistic exterior renders, spatial layouts, and detailed Building Regulations construction sets (Parts A–S).', 'vpdl-theme' ); ?></p>
							</div>
							<div class="vpdl-discipline-fee" id="vpdlFeeArchitecture">£925.00</div>
						</div>

						<!-- 03. Structural Calculations -->
						<div class="vpdl-discipline-box vpdl-is-selected" id="vpdlBoxStructural" data-chk="vpdlChkStructural">
							<div class="vpdl-custom-toggle">
								<input type="checkbox" id="vpdlChkStructural" checked aria-label="<?php esc_attr_e( 'Include Structural Calculations & Eurocode Design', 'vpdl-theme' ); ?>">
								<span class="vpdl-toggle-slider"></span>
							</div>
							<div class="vpdl-discipline-copy">
								<div class="vpdl-discipline-title">
									<strong><?php esc_html_e( 'Structural Calculations & Design', 'vpdl-theme' ); ?></strong>
									<span class="vpdl-badge-code vpdl-badge-structural"><?php esc_html_e( 'Structural', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( 'Chartered Eurocode 3 engineering calculation booklet, universal steel beams (RSJs), padstone bearings, moment connections, and Building Control packs.', 'vpdl-theme' ); ?></p>
							</div>
							<div class="vpdl-discipline-fee" id="vpdlFeeStructural">£975.00</div>
						</div>

						<!-- 04. Building Surveys & Party Wall -->
						<div class="vpdl-discipline-box" id="vpdlBoxSurveys" data-chk="vpdlChkSurveys">
							<div class="vpdl-custom-toggle">
								<input type="checkbox" id="vpdlChkSurveys" aria-label="<?php esc_attr_e( 'Include Party Wall Notices & Building Surveys', 'vpdl-theme' ); ?>">
								<span class="vpdl-toggle-slider"></span>
							</div>
							<div class="vpdl-discipline-copy">
								<div class="vpdl-discipline-title">
									<strong><?php esc_html_e( 'Party Wall & Building Surveys', 'vpdl-theme' ); ?></strong>
									<span class="vpdl-badge-code vpdl-badge-surveys"><?php esc_html_e( 'Party Wall', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( 'Party Wall etc. Act 1996 statutory notices (Sections 1, 2, 6), photographic schedules of condition, and legally binding neighbor dispute awards.', 'vpdl-theme' ); ?></p>
							</div>
							<div class="vpdl-discipline-fee" id="vpdlFeeSurveys">£725.00</div>
						</div>

						<!-- 05. Site & Contract Management -->
						<div class="vpdl-discipline-box" id="vpdlBoxManagement" data-chk="vpdlChkManagement">
							<div class="vpdl-custom-toggle">
								<input type="checkbox" id="vpdlChkManagement" aria-label="<?php esc_attr_e( 'Include Project & Site Management', 'vpdl-theme' ); ?>">
								<span class="vpdl-toggle-slider"></span>
							</div>
							<div class="vpdl-discipline-copy">
								<div class="vpdl-discipline-title">
									<strong><?php esc_html_e( 'Project & Site Management', 'vpdl-theme' ); ?></strong>
									<span class="vpdl-badge-code vpdl-badge-management"><?php esc_html_e( 'Management', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( 'Tender pack compilation, contractor vetting, JCT Minor Works contract administration, interim payment certifications, and milestone hold-point sign-offs.', 'vpdl-theme' ); ?></p>
							</div>
							<div class="vpdl-discipline-fee" id="vpdlFeeManagement">£2,475.00</div>
						</div>

					</div>

					<!-- STEP 3: DIRECT CONSULTATION HAND-OFF INTAKE -->
					<div class="vpdl-step-header vpdl-mt-42">
						<span class="vpdl-step-badge vpdl-step-badge-black"><?php esc_html_e( 'Step 03', 'vpdl-theme' ); ?></span>
						<div>
							<h2 class="vpdl-card-heading"><?php esc_html_e( 'Lock Estimate & Direct Brief Transmission', 'vpdl-theme' ); ?></h2>
							<p class="vpdl-section-subtext"><?php esc_html_e( 'Submit your calculated configuration directly to our principal engineering desk for preliminary verification:', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<form id="vpdlCalculatorDirectForm" method="POST" action="<?php echo esc_url( $vpdl_consult_url ); ?>" class="vpdl-calc-lead-form" novalidate autocomplete="on">
						<?php wp_nonce_field( 'vpdl_calculator_estimate_action', 'vpdl_calculator_estimate_nonce' ); ?>
						<input type="hidden" name="form_type" value="quote_calculator_lead">
						<input type="hidden" name="calc_scope" id="vpdlPostScope" value="Rear / Side Extension">
						<input type="hidden" name="calc_sqm" id="vpdlPostSqm" value="45">
						<input type="hidden" name="calc_services" id="vpdlPostServices" value="Planning, Architecture, Structural">
						<input type="hidden" name="calc_subtotal" id="vpdlPostSubtotal" value="£2,750.00">
						<input type="hidden" name="calc_vat" id="vpdlPostVat" value="£550.00">
						<input type="hidden" name="calc_grand_total" id="vpdlPostGrandTotal" value="£3,300.00">

						<div class="vpdl-hp-field-wrap" aria-hidden="true">
							<input type="text" name="website_hp" tabindex="-1" autocomplete="off">
						</div>

						<div class="vpdl-form-inputs-grid">
							<div class="vpdl-form-field">
								<label for="vpdlLeadName"><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input type="text" id="vpdlLeadName" name="client_name" required placeholder="<?php esc_attr_e( 'e.g. David Jenkins', 'vpdl-theme' ); ?>" class="vpdl-calc-input" autocomplete="name">
							</div>

							<div class="vpdl-form-field">
								<label for="vpdlLeadEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input type="email" id="vpdlLeadEmail" name="client_email" required placeholder="<?php esc_attr_e( 'e.g. david@example.com', 'vpdl-theme' ); ?>" class="vpdl-calc-input" autocomplete="email">
							</div>

							<div class="vpdl-form-field">
								<label for="vpdlLeadPhone"><?php esc_html_e( 'Phone / Mobile', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input type="tel" id="vpdlLeadPhone" name="client_phone" required placeholder="<?php esc_attr_e( 'e.g. +44 7911 123456', 'vpdl-theme' ); ?>" class="vpdl-calc-input" autocomplete="tel">
							</div>

							<div class="vpdl-form-field">
								<label for="vpdlLeadPostcode"><?php esc_html_e( 'Site Postcode / Area', 'vpdl-theme' ); ?></label>
								<input type="text" id="vpdlLeadPostcode" name="project_location" placeholder="<?php esc_attr_e( 'e.g. Newport, Bristol, London', 'vpdl-theme' ); ?>" class="vpdl-calc-input">
							</div>

							<div class="vpdl-form-field vpdl-full-width">
								<label for="vpdlLeadNotes"><?php esc_html_e( 'Specific Project Constraints / Target Start Date', 'vpdl-theme' ); ?></label>
								<textarea id="vpdlLeadNotes" name="project_summary" rows="2" placeholder="<?php esc_attr_e( 'Outline load-bearing walls to remove, boundary wall conditions, or target submission deadlines...', 'vpdl-theme' ); ?>" class="vpdl-calc-input vpdl-calc-textarea"></textarea>
							</div>

							<div class="vpdl-form-field vpdl-full-width">
								<button type="submit" id="vpdlBtnSubmitEstimateLead" class="vpdl-btn-calc-submit">
									<span id="vpdlBtnSubmitLeadText"><?php esc_html_e( 'Lock Estimate & Book Free Consultation', 'vpdl-theme' ); ?></span>
									<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
										<line x1="7" y1="17" x2="17" y2="7"></line>
										<polyline points="7 7 17 7 17 17"></polyline>
									</svg>
								</button>
							</div>
						</div>

						<div id="vpdlCalcStatusMessage" class="vpdl-calc-status-box vpdl-is-hidden" role="status" aria-live="polite"></div>
					</form>

				</div>

				<!-- Right Column: Real-Time Sticky Quotation Invoice -->
				<aside class="vpdl-calc-summary-deck" id="vpdl-calc-summary">
					<div class="vpdl-summary-sticky-card">

						<div class="vpdl-summary-top">
							<div>
								<small class="vpdl-summary-kicker"><?php esc_html_e( 'Real-Time Tariff Breakdown', 'vpdl-theme' ); ?></small>
								<h3><?php esc_html_e( 'Fee Estimate', 'vpdl-theme' ); ?></h3>
							</div>
							<span class="vpdl-statutory-badge">
								<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
								<?php esc_html_e( 'Fixed Tariff', 'vpdl-theme' ); ?>
							</span>
						</div>

						<!-- Active Project Scope Banner -->
						<div class="vpdl-selected-scheme-banner">
							<div>
								<span class="vpdl-scheme-title-label"><?php esc_html_e( 'Selected Typology', 'vpdl-theme' ); ?></span>
								<strong id="vpdlDisplaySchemeTitle"><?php esc_html_e( 'Rear / Side Extension', 'vpdl-theme' ); ?></strong>
							</div>
							<span class="vpdl-scheme-area-badge" id="vpdlDisplaySchemeArea"><?php esc_html_e( '45 m²', 'vpdl-theme' ); ?></span>
						</div>

						<!-- Dynamically populated breakdown lines -->
						<div class="vpdl-summary-breakdown-list" id="vpdlSummaryList"></div>

						<!-- Totals Matrix -->
						<div class="vpdl-summary-math-deck">
							<div class="vpdl-math-row">
								<span><?php esc_html_e( 'Net Professional Fee', 'vpdl-theme' ); ?></span>
								<strong id="vpdlDisplaySubtotal">£2,750.00</strong>
							</div>
							<div class="vpdl-math-row">
								<span><?php esc_html_e( 'UK Standard VAT (20.0%)', 'vpdl-theme' ); ?></span>
								<strong id="vpdlDisplayVat">£550.00</strong>
							</div>
							<div class="vpdl-math-row vpdl-total-row">
								<div>
									<span class="vpdl-total-label"><?php esc_html_e( 'Total Estimated Fee', 'vpdl-theme' ); ?></span>
									<small class="vpdl-total-sub-note"><?php esc_html_e( 'Including 20% VAT & Sign-Off', 'vpdl-theme' ); ?></small>
								</div>
								<span class="vpdl-grand-total" id="vpdlDisplayGrandTotal">£3,300.00</span>
							</div>
						</div>

						<p class="vpdl-summary-notes">
							<?php esc_html_e( 'Indicative benchmark quotation based on standard LPA parameters across South Wales, Bristol, Northern England, and Greater London. Complex basements, listed buildings, and major developments are scoped upon complimentary preliminary consultation.', 'vpdl-theme' ); ?>
						</p>

						<div class="vpdl-summary-footer-guarantee">
							<div class="vpdl-shield-icon-wrap">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
									<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
									<polyline points="9 12 11 14 15 10"></polyline>
								</svg>
							</div>
							<div>
								<strong><?php esc_html_e( 'Zero-Dispute Statutory Guarantee', 'vpdl-theme' ); ?></strong>
								<span><?php esc_html_e( 'All Eurocode structural calculations and architectural drawings are warranted for local authority & Building Control compliance.', 'vpdl-theme' ); ?></span>
							</div>
						</div>

						<!-- Fast Call Link -->
						<div class="vpdl-summary-direct-contact">
							<small><?php esc_html_e( 'Need to verify specific structural constraints?', 'vpdl-theme' ); ?></small>
							<a href="<?php echo esc_url( $vpdl_phone_link ); ?>">
								<?php
								/* translators: %s: telephone number */
								printf( esc_html__( 'Direct Desk: %s', 'vpdl-theme' ), esc_html( $vpdl_phone_display ) );
								?>
							</a>
						</div>

					</div>
				</aside>

			</div>
		</section>

		<!-- Bottom Feasibility Guidance Ribbon -->
		<section class="vpdl-container vpdl-calc-bottom-guidance-section" id="vpdl-calc-guidance">
			<div class="vpdl-guidance-callout-card" data-reveal>
				<div>
					<span class="vpdl-mono-tag vpdl-mb-8"><?php esc_html_e( 'Statutory Knowledge Base', 'vpdl-theme' ); ?></span>
					<h3><?php esc_html_e( 'CONFUSED ABOUT PERMITTED DEVELOPMENT OR PARTY WALL NOTICES?', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Review our comprehensive guides covering Class MA commercial conversions, permitted extensions, staircase headroom limits, and mandatory neighbor notice lead times.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-guidance-actions">
					<a class="vpdl-btn-outline-interactive" href="<?php echo esc_url( $vpdl_resources_url ); ?>">
						<span><?php esc_html_e( 'Explore Technical Guidelines', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">→</i>
					</a>
					<a class="vpdl-btn-ghost-dark" href="<?php echo esc_url( $vpdl_projects_url ); ?>">
						<span><?php esc_html_e( 'View Completed Projects', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">→</i>
					</a>
				</div>
			</div>
		</section>

	</main>

<?php get_footer(); ?>