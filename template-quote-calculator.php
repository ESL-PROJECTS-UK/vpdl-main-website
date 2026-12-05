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

get_header();
?>

	<!-- =========================================================
	     FEE CALCULATOR BODY CONTENT (PREMIUM VPDL BRAND SYSTEM)
	     ========================================================= -->
	<main class="calculator-page-wrapper" data-preset-service="<?php echo esc_attr( $preset_service ); ?>">

		<!-- Top Architectural Datum & Backdrop -->
		<div class="calculator-top-backdrop">
			<div class="blueprint-grid-overlay" aria-hidden="true"></div>

			<!-- Centered Glassmorphic Breadcrumb Trail -->
			<div class="breadcrumb-section">
				<div class="container breadcrumb-container">
					<nav class="breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
								<polyline points="9 22 9 12 15 12 15 22"></polyline>
							</svg>
							<?php esc_html_e( 'Practice', 'vpdl-theme' ); ?>
						</a>
						<span class="separator" aria-hidden="true">/</span>
						<span class="current" aria-current="page"><?php esc_html_e( 'Fee Estimator', 'vpdl-theme' ); ?></span>
					</nav>
				</div>
			</div>

			<!-- Centered Hero Header -->
			<section class="calculator-hero centered-hero">
				<div class="container hero-container" data-reveal>
					<div class="hero-kicker-pill">
						<span class="kicker-dot" aria-hidden="true"></span>
						<span><?php esc_html_e( 'Instant Tariff Assessment · 60-Second Turnaround', 'vpdl-theme' ); ?></span>
					</div>
					<h1>
						<?php
						echo wp_kses(
							__( 'INSTANT <span class="highlight-brand">FEE ESTIMATOR.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="hero-lead"><?php esc_html_e( 'Configure your development parameters across town planning, architectural BIM design, Eurocode structural calculations, and party wall surveying for a transparent, itemized estimate with statutory 20% UK VAT breakdown.', 'vpdl-theme' ); ?></p>

					<!-- Fast Benchmark Chips -->
					<div class="hero-stats-band">
						<div class="h-stat-item">
							<strong><?php esc_html_e( '60 Seconds', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Instant Live Estimate', 'vpdl-theme' ); ?></small>
						</div>
						<div class="h-stat-separator" aria-hidden="true"></div>
						<div class="h-stat-item">
							<strong><?php esc_html_e( '100% Fixed', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Transparent Tariff Schedule', 'vpdl-theme' ); ?></small>
						</div>
						<div class="h-stat-separator" aria-hidden="true"></div>
						<div class="h-stat-item">
							<strong><?php esc_html_e( 'Zero Obligation', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Free Preliminary Assessment', 'vpdl-theme' ); ?></small>
						</div>
						<div class="h-stat-separator" aria-hidden="true"></div>
						<div class="h-stat-item">
							<strong><?php esc_html_e( 'Save up to 25%', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Integrated Multi-Stage Bundles', 'vpdl-theme' ); ?></small>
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
						<span class="step-badge"><?php esc_html_e( 'Step 01', 'vpdl-theme' ); ?></span>
						<div>
							<h2 class="card-heading"><?php esc_html_e( 'Select Project Typology & Scale', 'vpdl-theme' ); ?></h2>
							<p class="section-subtext"><?php esc_html_e( 'Choose your primary development scope and adjust estimated internal floor area:', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<fieldset class="calc-section-group">
						<legend class="section-label"><?php esc_html_e( 'Primary Development Typology', 'vpdl-theme' ); ?></legend>
						<div class="typology-card-grid">

							<label class="typology-tile">
								<input type="radio" name="calc_typology" value="extension" checked>
								<div class="tile-content">
									<div class="tile-icon-wrap">
										<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
									</div>
									<strong><?php esc_html_e( 'Rear / Side Extension', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Single / Double Storey Enlargement', 'vpdl-theme' ); ?></small>
								</div>
							</label>

							<label class="typology-tile">
								<input type="radio" name="calc_typology" value="loft">
								<div class="tile-content">
									<div class="tile-icon-wrap">
										<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path></svg>
									</div>
									<strong><?php esc_html_e( 'Loft / Mansard Conversion', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Dormer, Velux or Hip-to-Gable', 'vpdl-theme' ); ?></small>
								</div>
							</label>

							<label class="typology-tile">
								<input type="radio" name="calc_typology" value="newbuild">
								<div class="tile-content">
									<div class="tile-icon-wrap">
										<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16"></path><path d="M1 21h22"></path><path d="M9 7h1"></path><path d="M9 11h1"></path><path d="M9 15h1"></path><path d="M14 7h1"></path><path d="M14 11h1"></path><path d="M14 15h1"></path></svg>
									</div>
									<strong><?php esc_html_e( 'New Build Housing', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Bespoke Dwellings & Infill Schemes', 'vpdl-theme' ); ?></small>
								</div>
							</label>

							<label class="typology-tile">
								<input type="radio" name="calc_typology" value="conversion">
								<div class="tile-content">
									<div class="tile-icon-wrap">
										<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
									</div>
									<strong><?php esc_html_e( 'Flat / HMO Conversion', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Commercial Class MA / Multi-Unit', 'vpdl-theme' ); ?></small>
								</div>
							</label>

						</div>
					</fieldset>

					<!-- SLIDER: GROSS INTERNAL AREA -->
					<div class="calc-section-group slider-group-box">
						<div class="range-header">
							<div>
								<label class="section-label mb-2" for="floorAreaRange"><?php esc_html_e( 'Estimated Gross Internal Area (GIA)', 'vpdl-theme' ); ?></label>
								<span class="subtext-slider"><?php esc_html_e( 'Drag slider to adjust proposed development footprint', 'vpdl-theme' ); ?></span>
							</div>
							<div class="range-display-badge">
								<span class="range-val" id="areaDisplay">45</span>
								<span class="range-unit"><?php esc_html_e( 'sq m', 'vpdl-theme' ); ?></span>
							</div>
						</div>

						<div class="slider-wrapper">
							<input type="range" class="range-slider" id="floorAreaRange" min="15" max="350" step="5" value="45" aria-label="<?php esc_attr_e( 'Estimated Gross Internal Area in square meters', 'vpdl-theme' ); ?>">
							<div class="slider-fill-track" id="sliderFillTrack"></div>
						</div>

						<div class="range-limits">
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
					<div class="step-header mt-42">
						<span class="step-badge step-badge-purple"><?php esc_html_e( 'Step 02', 'vpdl-theme' ); ?></span>
						<div>
							<h2 class="card-heading"><?php esc_html_e( 'Select Practice Disciplines', 'vpdl-theme' ); ?></h2>
							<p class="section-subtext"><?php esc_html_e( 'Toggle the statutory and technical services required for your scheme:', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<div class="disciplines-stack">

						<!-- 01. Town Planning -->
						<div class="discipline-box is-selected" id="box_planning" data-chk="chk_planning">
							<div class="custom-toggle">
								<input type="checkbox" id="chk_planning" checked aria-label="<?php esc_attr_e( 'Include Town Planning & Permitted Development', 'vpdl-theme' ); ?>">
								<span class="toggle-slider"></span>
							</div>
							<div class="discipline-copy">
								<div class="discipline-title">
									<strong><?php esc_html_e( 'Town Planning & Prior Approval', 'vpdl-theme' ); ?></strong>
									<span class="badge-code badge-planning"><?php esc_html_e( 'Planning', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( 'Laser survey coordination, Permitted Development Class MA prior approval, Lawful Development Certificates, or full council planning applications.', 'vpdl-theme' ); ?></p>
							</div>
							<div class="discipline-fee" id="fee_planning">£850.00</div>
						</div>

						<!-- 02. Architecture & BIM -->
						<div class="discipline-box is-selected" id="box_architecture" data-chk="chk_architecture">
							<div class="custom-toggle">
								<input type="checkbox" id="chk_architecture" checked aria-label="<?php esc_attr_e( 'Include Architectural 3D Modeling & Working Drawings', 'vpdl-theme' ); ?>">
								<span class="toggle-slider"></span>
							</div>
							<div class="discipline-copy">
								<div class="discipline-title">
									<strong><?php esc_html_e( 'Architectural Design & 3D Modeling', 'vpdl-theme' ); ?></strong>
									<span class="badge-code badge-architecture"><?php esc_html_e( 'Architecture', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( '3D Revit BIM digital twins, photorealistic exterior renders, spatial layouts, and detailed Building Regulations construction sets (Parts A–S).', 'vpdl-theme' ); ?></p>
							</div>
							<div class="discipline-fee" id="fee_architecture">£925.00</div>
						</div>

						<!-- 03. Structural Calculations -->
						<div class="discipline-box is-selected" id="box_structural" data-chk="chk_structural">
							<div class="custom-toggle">
								<input type="checkbox" id="chk_structural" checked aria-label="<?php esc_attr_e( 'Include Structural Calculations & Eurocode Design', 'vpdl-theme' ); ?>">
								<span class="toggle-slider"></span>
							</div>
							<div class="discipline-copy">
								<div class="discipline-title">
									<strong><?php esc_html_e( 'Structural Calculations & Design', 'vpdl-theme' ); ?></strong>
									<span class="badge-code badge-structural"><?php esc_html_e( 'Structural', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( 'Chartered Eurocode 3 engineering calculation booklet, universal steel beams (RSJs), padstone bearings, moment connections, and Building Control packs.', 'vpdl-theme' ); ?></p>
							</div>
							<div class="discipline-fee" id="fee_structural">£975.00</div>
						</div>

						<!-- 04. Building Surveys & Party Wall -->
						<div class="discipline-box" id="box_surveys" data-chk="chk_surveys">
							<div class="custom-toggle">
								<input type="checkbox" id="chk_surveys" aria-label="<?php esc_attr_e( 'Include Party Wall Notices & Building Surveys', 'vpdl-theme' ); ?>">
								<span class="toggle-slider"></span>
							</div>
							<div class="discipline-copy">
								<div class="discipline-title">
									<strong><?php esc_html_e( 'Party Wall & Building Surveys', 'vpdl-theme' ); ?></strong>
									<span class="badge-code badge-surveys"><?php esc_html_e( 'Party Wall', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( 'Party Wall etc. Act 1996 statutory notices (Sections 1, 2, 6), photographic schedules of condition, and legally binding neighbor dispute awards.', 'vpdl-theme' ); ?></p>
							</div>
							<div class="discipline-fee" id="fee_surveys">£725.00</div>
						</div>

						<!-- 05. Site & Contract Management -->
						<div class="discipline-box" id="box_management" data-chk="chk_management">
							<div class="custom-toggle">
								<input type="checkbox" id="chk_management" aria-label="<?php esc_attr_e( 'Include Project & Site Management', 'vpdl-theme' ); ?>">
								<span class="toggle-slider"></span>
							</div>
							<div class="discipline-copy">
								<div class="discipline-title">
									<strong><?php esc_html_e( 'Project & Site Management', 'vpdl-theme' ); ?></strong>
									<span class="badge-code badge-management"><?php esc_html_e( 'Management', 'vpdl-theme' ); ?></span>
								</div>
								<p><?php esc_html_e( 'Tender pack compilation, contractor vetting, JCT Minor Works contract administration, interim payment certifications, and milestone hold-point sign-offs.', 'vpdl-theme' ); ?></p>
							</div>
							<div class="discipline-fee" id="fee_management">£2,475.00</div>
						</div>

					</div>

					<!-- STEP 3: DIRECT CONSULTATION HAND-OFF INTAKE -->
					<div class="step-header mt-42">
						<span class="step-badge step-badge-black"><?php esc_html_e( 'Step 03', 'vpdl-theme' ); ?></span>
						<div>
							<h2 class="card-heading"><?php esc_html_e( 'Lock Estimate & Direct Brief Transmission', 'vpdl-theme' ); ?></h2>
							<p class="section-subtext"><?php esc_html_e( 'Submit your calculated configuration directly to our principal engineering desk for preliminary verification:', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<form id="calculatorDirectForm" method="POST" action="<?php echo esc_url( $vpdl_consult_url ); ?>" class="calc-lead-form">
						<?php wp_nonce_field( 'vpdl_calculator_estimate_action', 'vpdl_calculator_estimate_nonce' ); ?>
						<input type="hidden" name="form_type" value="quote_calculator_lead">
						<input type="hidden" name="calc_scope" id="postScope" value="Rear / Side Extension">
						<input type="hidden" name="calc_sqm" id="postSqm" value="45">
						<input type="hidden" name="calc_services" id="postServices" value="Planning, Architecture, Structural">
						<input type="hidden" name="calc_subtotal" id="postSubtotal" value="£2,750.00">
						<input type="hidden" name="calc_vat" id="postVat" value="£550.00">
						<input type="hidden" name="calc_grand_total" id="postGrandTotal" value="£3,300.00">

						<div class="form-inputs-grid">
							<div class="form-field">
								<label for="leadName"><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input type="text" id="leadName" name="client_name" required placeholder="<?php esc_attr_e( 'e.g. David Jenkins', 'vpdl-theme' ); ?>" class="calc-input">
							</div>

							<div class="form-field">
								<label for="leadEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input type="email" id="leadEmail" name="client_email" required placeholder="<?php esc_attr_e( 'e.g. david@example.com', 'vpdl-theme' ); ?>" class="calc-input">
							</div>

							<div class="form-field">
								<label for="leadPhone"><?php esc_html_e( 'Phone / Mobile', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
								<input type="tel" id="leadPhone" name="client_phone" required placeholder="<?php esc_attr_e( 'e.g. +44 7911 123456', 'vpdl-theme' ); ?>" class="calc-input">
							</div>

							<div class="form-field">
								<label for="leadPostcode"><?php esc_html_e( 'Site Postcode / Area', 'vpdl-theme' ); ?></label>
								<input type="text" id="leadPostcode" name="project_location" placeholder="<?php esc_attr_e( 'e.g. Newport, Bristol, London', 'vpdl-theme' ); ?>" class="calc-input">
							</div>

							<div class="form-field full-width">
								<label for="leadNotes"><?php esc_html_e( 'Specific Project Constraints / Target Start Date', 'vpdl-theme' ); ?></label>
								<textarea id="leadNotes" name="project_summary" rows="2" placeholder="<?php esc_attr_e( 'Outline load-bearing walls to remove, boundary wall conditions, or target submission deadlines...', 'vpdl-theme' ); ?>" class="calc-input calc-textarea"></textarea>
							</div>

							<div class="form-field full-width">
								<button type="submit" id="btnSubmitEstimateLead" class="btn-calc-submit">
									<span id="btnSubmitLeadText"><?php esc_html_e( 'Lock Estimate & Book Free Consultation', 'vpdl-theme' ); ?></span>
									<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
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
								<small class="summary-kicker"><?php esc_html_e( 'Real-Time Tariff Breakdown', 'vpdl-theme' ); ?></small>
								<h3><?php esc_html_e( 'Fee Estimate', 'vpdl-theme' ); ?></h3>
							</div>
							<span class="statutory-badge">
								<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
								<?php esc_html_e( 'Fixed Tariff', 'vpdl-theme' ); ?>
							</span>
						</div>

						<!-- Active Project Scope Banner -->
						<div class="selected-scheme-banner">
							<div>
								<span class="scheme-title-label"><?php esc_html_e( 'Selected Typology', 'vpdl-theme' ); ?></span>
								<strong id="displaySchemeTitle"><?php esc_html_e( 'Rear / Side Extension', 'vpdl-theme' ); ?></strong>
							</div>
							<span class="scheme-area-badge" id="displaySchemeArea"><?php esc_html_e( '45 m²', 'vpdl-theme' ); ?></span>
						</div>

						<!-- Dynamically populated breakdown lines -->
						<div class="summary-breakdown-list" id="summaryList"></div>

						<!-- Totals Matrix -->
						<div class="summary-math-deck">
							<div class="math-row">
								<span><?php esc_html_e( 'Net Professional Fee', 'vpdl-theme' ); ?></span>
								<strong id="displaySubtotal">£2,750.00</strong>
							</div>
							<div class="math-row">
								<span><?php esc_html_e( 'UK Standard VAT (20.0%)', 'vpdl-theme' ); ?></span>
								<strong id="displayVat">£550.00</strong>
							</div>
							<div class="math-row total-row">
								<div>
									<span class="total-label"><?php esc_html_e( 'Total Estimated Fee', 'vpdl-theme' ); ?></span>
									<small class="total-sub-note"><?php esc_html_e( 'Including 20% VAT & Sign-Off', 'vpdl-theme' ); ?></small>
								</div>
								<span class="grand-total" id="displayGrandTotal">£3,300.00</span>
							</div>
						</div>

						<p class="summary-notes">
							<?php esc_html_e( 'Indicative benchmark quotation based on standard LPA parameters across South Wales, Bristol, Northern England, and Greater London. Complex basements, listed buildings, and major developments are scoped upon complimentary preliminary consultation.', 'vpdl-theme' ); ?>
						</p>

						<div class="summary-footer-guarantee">
							<div class="shield-icon-wrap">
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
						<div class="summary-direct-contact">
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
		<section class="container calc-bottom-guidance-section">
			<div class="guidance-callout-card" data-reveal>
				<div>
					<span class="mono-tag mb-8"><?php esc_html_e( 'Statutory Knowledge Base', 'vpdl-theme' ); ?></span>
					<h3><?php esc_html_e( 'CONFUSED ABOUT PERMITTED DEVELOPMENT OR PARTY WALL NOTICES?', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Review our comprehensive guides covering Class MA commercial conversions, permitted extensions, staircase headroom limits, and mandatory neighbor notice lead times.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="guidance-actions">
					<a class="btn-outline-interactive" href="<?php echo esc_url( $vpdl_resources_url ); ?>">
						<span><?php esc_html_e( 'Explore Technical Guidelines', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">→</i>
					</a>
					<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_projects_url ); ?>">
						<span><?php esc_html_e( 'View Completed Projects', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">→</i>
					</a>
				</div>
			</div>
		</section>

	</main>

<?php get_footer(); ?>