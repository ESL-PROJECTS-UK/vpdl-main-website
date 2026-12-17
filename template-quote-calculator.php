<?php
/**
 * Template Name: Quote Calculator
 * Template Post Type: page
 *
 * 60-Second Instant Fee & Quotation Calculator: VPDL (100% Dynamic + Repeater Sync + PDF Export).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// 1. Read optional preset query parameters from header/service links.
$preset_service = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : '';

// Helper to fetch dynamic options saved from views/website/page-calculator.php.
$vpdl_opt = static function ( $key, $default = '' ) {
	$val = get_option( 'vpdl_web_' . $key, $default );
	return ( '' === $val || false === $val ) ? $default : (string) $val;
};

// Dynamic Links & Contact.
$vpdl_phone_display = $vpdl_opt( 'calc_phone_display', '+447806990035' );
$vpdl_phone_link    = $vpdl_opt( 'calc_phone_link', 'tel:+447806990035' );
$vpdl_consult_url   = $vpdl_opt( 'calc_consult_url', home_url( '/consultation' ) );
$vpdl_resources_url = $vpdl_opt( 'calc_resources_url', home_url( '/resources' ) );
$vpdl_projects_url  = $vpdl_opt( 'calc_projects_url', home_url( '/projects' ) );

// Dynamic Hero Header.
$hero_kicker = $vpdl_opt( 'calc_hero_kicker', 'Instant Tariff Assessment · 60-Second Turnaround' );
$hero_title  = $vpdl_opt( 'calc_hero_title', 'INSTANT <span class="vpdl-highlight-brand">FEE ESTIMATOR.</span>' );
$hero_lead   = $vpdl_opt( 'calc_hero_lead', 'Configure your development parameters across town planning, architectural BIM design, Eurocode structural calculations, and party wall surveying for a transparent, itemized estimate with budget VAT allowance breakdown.' );

// Dynamic Highlight Stats Repeater.
$stats_list = get_option( 'vpdl_web_calc_stats', array() );
if ( ! is_array( $stats_list ) || empty( $stats_list ) ) {
	$stats_list = array(
		array( 'label' => '60 Seconds', 'sub' => 'Instant Live Estimate' ),
		array( 'label' => '100% Fixed', 'sub' => 'Transparent Tariff Schedule' ),
		array( 'label' => 'Zero Obligation', 'sub' => 'Free Preliminary Assessment' ),
		array( 'label' => 'Save up to 25%', 'sub' => 'Integrated Multi-Stage Bundles' ),
	);
}

// Dynamic Step Headings & Subtexts.
$step1_badge   = $vpdl_opt( 'calc_step1_badge', 'Step 01' );
$step1_title   = $vpdl_opt( 'calc_step1_title', 'Select Project Typology & Scale' );
$step1_subtext = $vpdl_opt( 'calc_step1_subtext', 'Choose your primary development scope and adjust estimated internal floor area:' );

$step2_badge   = $vpdl_opt( 'calc_step2_badge', 'Step 02' );
$step2_title   = $vpdl_opt( 'calc_step2_title', 'Select Practice Disciplines' );
$step2_subtext = $vpdl_opt( 'calc_step2_subtext', 'Toggle the statutory and technical services required for your scheme:' );

$step3_badge   = $vpdl_opt( 'calc_step3_badge', 'Step 03' );
$step3_title   = $vpdl_opt( 'calc_step3_title', 'Lock Estimate & Direct Brief Transmission' );
$step3_subtext = $vpdl_opt( 'calc_step3_subtext', 'Submit your calculated configuration directly to our principal engineering desk for preliminary verification:' );

// Dynamic Project Typologies Repeater.
$typology_list = get_option( 'vpdl_web_calc_typologies', array() );
if ( ! is_array( $typology_list ) || empty( $typology_list ) ) {
	$typology_list = array(
		array( 'slug' => 'extension', 'title' => 'Rear / Side Extension', 'sub' => 'Single / Double Storey Enlargement' ),
		array( 'slug' => 'loft', 'title' => 'Loft / Mansard Conversion', 'sub' => 'Dormer, Velux or Hip-to-Gable' ),
		array( 'slug' => 'newbuild', 'title' => 'New Build Housing', 'sub' => 'Bespoke Dwellings & Infill Schemes' ),
		array( 'slug' => 'conversion', 'title' => 'Flat / HMO Conversion', 'sub' => 'Commercial Class MA / Multi-Unit' ),
	);
}

// Dynamic Slider, Currency & VAT Budget Settings.
$currency       = $vpdl_opt( 'calc_currency', '£' );
$vat_rate       = (float) $vpdl_opt( 'calc_vat_rate', '20' );
$area_min       = (int) $vpdl_opt( 'calc_area_min', '15' );
$area_max       = (int) $vpdl_opt( 'calc_area_max', '350' );
$area_step      = max( 1, (int) $vpdl_opt( 'calc_area_step', '5' ) );
$area_default   = (int) $vpdl_opt( 'calc_area_default', '45' );
$area_min_label = $vpdl_opt( 'calc_area_min_label', '(Single Kitchen/Side Pod)' );
$area_mid_label = $vpdl_opt( 'calc_area_mid_label', '120 m² (Average Full Home)' );
$area_max_label = $vpdl_opt( 'calc_area_max_label', '(Major Complex Scheme)' );

// Dynamic Service Disciplines Repeater.
$discipline_list = get_option( 'vpdl_web_calc_disciplines', array() );
if ( ! is_array( $discipline_list ) || empty( $discipline_list ) ) {
	$discipline_list = array(
		array(
			'slug'            => 'planning',
			'title'           => 'Town Planning & Prior Approval',
			'badge'           => 'Planning',
			'desc'            => 'Laser survey coordination, Permitted Development Class MA prior approval, Lawful Development Certificates, or full council planning applications.',
			'fee'             => '850.00',
			'default_checked' => 1,
		),
		array(
			'slug'            => 'architecture',
			'title'           => 'Architectural Design & 3D Modeling',
			'badge'           => 'Architecture',
			'desc'            => '3D Revit BIM digital twins, photorealistic exterior renders, spatial layouts, and detailed Building Regulations construction sets (Parts A–S).',
			'fee'             => '925.00',
			'default_checked' => 1,
		),
		array(
			'slug'            => 'structural',
			'title'           => 'Structural Calculations & Design',
			'badge'           => 'Structural',
			'desc'            => 'Chartered Eurocode 3 engineering calculation booklet, universal steel beams (RSJs), padstone bearings, moment connections, and Building Control packs.',
			'fee'             => '975.00',
			'default_checked' => 1,
		),
		array(
			'slug'            => 'surveys',
			'title'           => 'Party Wall & Building Surveys',
			'badge'           => 'Party Wall',
			'desc'            => 'Party Wall etc. Act 1996 statutory notices (Sections 1, 2, 6), photographic schedules of condition, and legally binding neighbor dispute awards.',
			'fee'             => '725.00',
			'default_checked' => 0,
		),
		array(
			'slug'            => 'management',
			'title'           => 'Project & Site Management',
			'badge'           => 'Management',
			'desc'            => 'Tender pack compilation, contractor vetting, JCT Minor Works contract administration, interim payment certifications, and milestone hold-point sign-offs.',
			'fee'             => '2475.00',
			'default_checked' => 0,
		),
	);
}

// Compute Initial Selected Scope, Services & Totals.
$first_typology_title = ! empty( $typology_list[0]['title'] ) ? (string) $typology_list[0]['title'] : 'Rear / Side Extension';
$init_subtotal        = 0.0;
$init_services        = array();
foreach ( $discipline_list as $ds ) {
	if ( ! empty( $ds['default_checked'] ) ) {
		$init_subtotal  += (float) ( $ds['fee'] ?? 0 );
		$init_services[] = ! empty( $ds['badge'] ) ? (string) $ds['badge'] : (string) ( $ds['title'] ?? '' );
	}
}
$init_vat   = round( $init_subtotal * ( $vat_rate / 100 ), 2 );
$init_grand = round( $init_subtotal + $init_vat, 2 );

// Dynamic Form Button, Summary Card & Bottom Guidance.
$submit_btn_text = $vpdl_opt( 'calc_submit_btn_text', 'Lock Estimate & Book Free Consultation' );
$summary_kicker  = $vpdl_opt( 'calc_summary_kicker', 'Real-Time Tariff Breakdown' );
$summary_title   = $vpdl_opt( 'calc_summary_title', 'Fee Estimate' );
$summary_note    = $vpdl_opt( 'calculator_note', 'We do not charge clients any separate VAT. The VAT allowance shown here is included strictly for client budgeting of the total estimated price.' );
$guarantee_title = $vpdl_opt( 'calc_guarantee_title', 'Zero-Dispute Statutory Guarantee' );
$guarantee_desc  = $vpdl_opt( 'calc_guarantee_desc', 'All Eurocode structural calculations and architectural drawings are warranted for local authority & Building Control compliance.' );
$guidance_tag    = $vpdl_opt( 'calc_guidance_tag', 'Statutory Knowledge Base' );
$guidance_title  = $vpdl_opt( 'calc_guidance_title', 'CONFUSED ABOUT PERMITTED DEVELOPMENT OR PARTY WALL NOTICES?' );
$guidance_desc   = $vpdl_opt( 'calc_guidance_desc', 'Review our comprehensive guides covering Class MA commercial conversions, permitted extensions, staircase headroom limits, and mandatory neighbor notice lead times.' );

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

	<!-- PDF Download Button Styles Only (Existing layout unchanged) -->
	<style>
		.vpdl-pdf-export-wrap {
			margin: 14px 0;
		}
		.vpdl-btn-calc-pdf {
			width: 100%;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 12px 16px;
			border-radius: 8px;
			border: 1.5px solid #0B0B0D;
			background: #FFFFFF;
			color: #0B0B0D;
			font-size: 13.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.16s ease;
		}
		.vpdl-btn-calc-pdf:hover {
			background: #0B0B0D;
			color: #FFFFFF;
		}
	</style>

	<!-- =========================================================
	     FEE CALCULATOR BODY CONTENT (DYNAMIC VPDL BRAND SYSTEM)
	     ========================================================= -->
	<main id="vpdl-primary" class="vpdl-calculator-page-wrapper" data-preset-service="<?php echo esc_attr( $preset_service ); ?>" data-currency="<?php echo esc_attr( $currency ); ?>" data-vat-rate="<?php echo esc_attr( (string) $vat_rate ); ?>">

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
						<span><?php echo esc_html( $hero_kicker ); ?></span>
					</div>
					<h1>
						<?php echo wp_kses( $hero_title, array( 'span' => array( 'class' => array() ) ) ); ?>
					</h1>
					<p class="vpdl-hero-lead"><?php echo esc_html( $hero_lead ); ?></p>

					<!-- Dynamic Fast Benchmark Chips (Repeater) -->
					<div class="vpdl-hero-stats-band">
						<?php foreach ( $stats_list as $idx => $stat ) : ?>
							<?php if ( $idx > 0 ) : ?>
								<div class="vpdl-h-stat-separator" aria-hidden="true"></div>
							<?php endif; ?>
							<div class="vpdl-h-stat-item">
								<strong><?php echo esc_html( (string) ( $stat['label'] ?? '' ) ); ?></strong>
								<small><?php echo esc_html( (string) ( $stat['sub'] ?? '' ) ); ?></small>
							</div>
						<?php endforeach; ?>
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
						<span class="vpdl-step-badge"><?php echo esc_html( $step1_badge ); ?></span>
						<div>
							<h2 class="vpdl-card-heading"><?php echo esc_html( $step1_title ); ?></h2>
							<p class="vpdl-section-subtext"><?php echo esc_html( $step1_subtext ); ?></p>
						</div>
					</div>

					<fieldset class="vpdl-calc-section-group">
						<legend class="vpdl-section-label"><?php esc_html_e( 'Primary Development Typology', 'vpdl-theme' ); ?></legend>
						<div class="vpdl-typology-card-grid">
							<?php foreach ( $typology_list as $t_idx => $tp ) : ?>
								<?php
								$tp_slug  = ! empty( $tp['slug'] ) ? sanitize_key( (string) $tp['slug'] ) : 'type-' . $t_idx;
								$tp_title = ! empty( $tp['title'] ) ? (string) $tp['title'] : '';
								$tp_sub   = ! empty( $tp['sub'] ) ? (string) $tp['sub'] : '';
								?>
								<label class="vpdl-typology-tile">
									<input type="radio" name="vpdl_calc_typology" value="<?php echo esc_attr( $tp_slug ); ?>" data-title="<?php echo esc_attr( $tp_title ); ?>" <?php checked( 0 === $t_idx ); ?>>
									<div class="vpdl-tile-content">
										<div class="vpdl-tile-icon-wrap">
											<?php if ( 0 === $t_idx % 4 ) : ?>
												<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
											<?php elseif ( 1 === $t_idx % 4 ) : ?>
												<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path></svg>
											<?php elseif ( 2 === $t_idx % 4 ) : ?>
												<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16"></path><path d="M1 21h22"></path><path d="M9 7h1"></path><path d="M9 11h1"></path><path d="M9 15h1"></path><path d="M14 7h1"></path><path d="M14 11h1"></path><path d="M14 15h1"></path></svg>
											<?php else : ?>
												<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
											<?php endif; ?>
										</div>
										<strong><?php echo esc_html( $tp_title ); ?></strong>
										<small><?php echo esc_html( $tp_sub ); ?></small>
									</div>
								</label>
							<?php endforeach; ?>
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
								<span class="vpdl-range-val" id="vpdlAreaDisplay"><?php echo esc_html( (string) $area_default ); ?></span>
								<span class="vpdl-range-unit"><?php esc_html_e( 'sq m', 'vpdl-theme' ); ?></span>
							</div>
						</div>

						<div class="vpdl-slider-wrapper">
							<input type="range" class="vpdl-range-slider" id="vpdlFloorAreaRange" min="<?php echo esc_attr( (string) $area_min ); ?>" max="<?php echo esc_attr( (string) $area_max ); ?>" step="<?php echo esc_attr( (string) $area_step ); ?>" value="<?php echo esc_attr( (string) $area_default ); ?>" aria-label="<?php esc_attr_e( 'Estimated Gross Internal Area in square meters', 'vpdl-theme' ); ?>">
							<div class="vpdl-slider-fill-track" id="vpdlSliderFillTrack"></div>
						</div>

						<div class="vpdl-range-limits">
							<span><strong><?php echo esc_html( $area_min . ' m²' ); ?></strong> <?php echo esc_html( $area_min_label ); ?></span>
							<span><?php echo esc_html( $area_mid_label ); ?></span>
							<span><strong><?php echo esc_html( $area_max . ' m²' ); ?></strong> <?php echo esc_html( $area_max_label ); ?></span>
						</div>
					</div>

					<!-- STEP 2: PROFESSIONAL SERVICE DISCIPLINES -->
					<div class="vpdl-step-header vpdl-mt-42">
						<span class="vpdl-step-badge vpdl-step-badge-purple"><?php echo esc_html( $step2_badge ); ?></span>
						<div>
							<h2 class="vpdl-card-heading"><?php echo esc_html( $step2_title ); ?></h2>
							<p class="vpdl-section-subtext"><?php echo esc_html( $step2_subtext ); ?></p>
						</div>
					</div>

					<div class="vpdl-disciplines-stack" id="vpdlDisciplinesStack">
						<?php foreach ( $discipline_list as $d_idx => $ds ) : ?>
							<?php
							$d_slug    = ! empty( $ds['slug'] ) ? sanitize_key( (string) $ds['slug'] ) : 'service-' . $d_idx;
							$d_id      = 'vpdlChk_' . $d_slug;
							$d_title   = ! empty( $ds['title'] ) ? (string) $ds['title'] : '';
							$d_badge   = ! empty( $ds['badge'] ) ? (string) $ds['badge'] : $d_title;
							$d_desc    = ! empty( $ds['desc'] ) ? (string) $ds['desc'] : '';
							$d_fee     = (float) ( $ds['fee'] ?? 0 );
							$d_checked = ! empty( $ds['default_checked'] );
							?>
							<div class="vpdl-discipline-box <?php echo $d_checked ? 'vpdl-is-selected' : ''; ?>" data-chk="<?php echo esc_attr( $d_id ); ?>" data-base-fee="<?php echo esc_attr( (string) $d_fee ); ?>" data-badge="<?php echo esc_attr( $d_badge ); ?>">
								<div class="vpdl-custom-toggle">
									<input type="checkbox" id="<?php echo esc_attr( $d_id ); ?>" class="vpdl-disc-checkbox" <?php checked( $d_checked ); ?> aria-label="<?php echo esc_attr( $d_title ); ?>">
									<span class="vpdl-toggle-slider"></span>
								</div>
								<div class="vpdl-discipline-copy">
									<div class="vpdl-discipline-title">
										<strong><?php echo esc_html( $d_title ); ?></strong>
										<span class="vpdl-badge-code vpdl-badge-<?php echo esc_attr( $d_slug ); ?>"><?php echo esc_html( $d_badge ); ?></span>
									</div>
									<p><?php echo esc_html( $d_desc ); ?></p>
								</div>
								<div class="vpdl-discipline-fee"><?php echo esc_html( $currency . number_format( $d_fee, 2 ) ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>

					<!-- STEP 3: DIRECT CONSULTATION HAND-OFF INTAKE -->
					<div class="vpdl-step-header vpdl-mt-42">
						<span class="vpdl-step-badge vpdl-step-badge-black"><?php echo esc_html( $step3_badge ); ?></span>
						<div>
							<h2 class="vpdl-card-heading"><?php echo esc_html( $step3_title ); ?></h2>
							<p class="vpdl-section-subtext"><?php echo esc_html( $step3_subtext ); ?></p>
						</div>
					</div>

					<form id="vpdlCalculatorDirectForm" method="POST" action="<?php echo esc_url( $vpdl_consult_url ); ?>" class="vpdl-calc-lead-form" novalidate autocomplete="on">
						<?php wp_nonce_field( 'vpdl_calculator_estimate_action', 'vpdl_calculator_estimate_nonce' ); ?>
						<input type="hidden" name="form_type" value="quote_calculator_lead">
						<input type="hidden" name="calc_scope" id="vpdlPostScope" value="<?php echo esc_attr( $first_typology_title ); ?>">
						<input type="hidden" name="calc_sqm" id="vpdlPostSqm" value="<?php echo esc_attr( (string) $area_default ); ?>">
						<input type="hidden" name="calc_services" id="vpdlPostServices" value="<?php echo esc_attr( implode( ', ', $init_services ) ); ?>">
						<input type="hidden" name="calc_subtotal" id="vpdlPostSubtotal" value="<?php echo esc_attr( $currency . number_format( $init_subtotal, 2 ) ); ?>">
						<input type="hidden" name="calc_vat" id="vpdlPostVat" value="<?php echo esc_attr( $currency . number_format( $init_vat, 2 ) ); ?>">
						<input type="hidden" name="calc_grand_total" id="vpdlPostGrandTotal" value="<?php echo esc_attr( $currency . number_format( $init_grand, 2 ) ); ?>">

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
									<span id="vpdlBtnSubmitLeadText"><?php echo esc_html( $submit_btn_text ); ?></span>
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
								<small class="vpdl-summary-kicker"><?php echo esc_html( $summary_kicker ); ?></small>
								<h3><?php echo esc_html( $summary_title ); ?></h3>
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
								<strong id="vpdlDisplaySchemeTitle"><?php echo esc_html( $first_typology_title ); ?></strong>
							</div>
							<span class="vpdl-scheme-area-badge" id="vpdlDisplaySchemeArea"><?php echo esc_html( $area_default . ' m²' ); ?></span>
						</div>

						<!-- Dynamically populated breakdown lines -->
						<div class="vpdl-summary-breakdown-list" id="vpdlSummaryList"></div>

						<!-- Totals Matrix -->
						<div class="vpdl-summary-math-deck">
							<div class="vpdl-math-row">
								<span><?php esc_html_e( 'Net Professional Fee', 'vpdl-theme' ); ?></span>
								<strong id="vpdlDisplaySubtotal"><?php echo esc_html( $currency . number_format( $init_subtotal, 2 ) ); ?></strong>
							</div>
							<div class="vpdl-math-row">
								<span>
									<?php
									printf(
										/* translators: %s: VAT percentage */
										esc_html__( 'VAT Budget Allowance (%s%%)', 'vpdl-theme' ),
										esc_html( number_format( $vat_rate, 1 ) )
									);
									?>
								</span>
								<strong id="vpdlDisplayVat"><?php echo esc_html( $currency . number_format( $init_vat, 2 ) ); ?></strong>
							</div>
							<div class="vpdl-math-row vpdl-total-row">
								<div>
									<span class="vpdl-total-label"><?php esc_html_e( 'Total Budget Estimate', 'vpdl-theme' ); ?></span>
									<small class="vpdl-total-sub-note"><?php esc_html_e( 'For client total budget planning', 'vpdl-theme' ); ?></small>
								</div>
								<span class="vpdl-grand-total" id="vpdlDisplayGrandTotal"><?php echo esc_html( $currency . number_format( $init_grand, 2 ) ); ?></span>
							</div>
						</div>

						<p class="vpdl-summary-notes">
							<?php echo esc_html( $summary_note ); ?>
						</p>

						<!-- Download Estimate as PDF Button -->
						<div class="vpdl-pdf-export-wrap">
							<button type="button" id="vpdlBtnDownloadPdf" class="vpdl-btn-calc-pdf">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
									<polyline points="7 10 12 15 17 10"></polyline>
									<line x1="12" y1="15" x2="12" y2="3"></line>
								</svg>
								<span><?php esc_html_e( 'Download Estimate as PDF', 'vpdl-theme' ); ?></span>
							</button>
						</div>

						<div class="vpdl-summary-footer-guarantee">
							<div class="vpdl-shield-icon-wrap">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
									<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
									<polyline points="9 12 11 14 15 10"></polyline>
								</svg>
							</div>
							<div>
								<strong><?php echo esc_html( $guarantee_title ); ?></strong>
								<span><?php echo esc_html( $guarantee_desc ); ?></span>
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
					<span class="vpdl-mono-tag vpdl-mb-8"><?php echo esc_html( $guidance_tag ); ?></span>
					<h3><?php echo esc_html( $guidance_title ); ?></h3>
					<p><?php echo esc_html( $guidance_desc ); ?></p>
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

	<script>
	(function() {
		var main = document.getElementById('vpdl-primary');
		if (!main) return;

		var currency = main.getAttribute('data-currency') || '£';
		var vatRate = parseFloat(main.getAttribute('data-vat-rate') || '20');
		if (!Number.isFinite(vatRate) || vatRate < 0) vatRate = 20;

		var areaRange = document.getElementById('vpdlFloorAreaRange');
		var areaDisplay = document.getElementById('vpdlAreaDisplay');
		var schemeAreaBadge = document.getElementById('vpdlDisplaySchemeArea');
		var schemeTitleEl = document.getElementById('vpdlDisplaySchemeTitle');
		var summaryList = document.getElementById('vpdlSummaryList');
		var subtotalEl = document.getElementById('vpdlDisplaySubtotal');
		var vatEl = document.getElementById('vpdlDisplayVat');
		var grandEl = document.getElementById('vpdlDisplayGrandTotal');

		var postScope = document.getElementById('vpdlPostScope');
		var postSqm = document.getElementById('vpdlPostSqm');
		var postServices = document.getElementById('vpdlPostServices');
		var postSubtotal = document.getElementById('vpdlPostSubtotal');
		var postVat = document.getElementById('vpdlPostVat');
		var postGrand = document.getElementById('vpdlPostGrandTotal');

		function money(val) {
			var n = Number.isFinite(val) ? val : 0;
			return currency + n.toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
		}

		function esc(str) {
			return String(str || '').replace(/[&<>"']/g, function(m) {
				return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[m];
			});
		}

		function updateCalc() {
			var sqm = areaRange ? parseInt(areaRange.value, 10) : 45;
			if (!Number.isFinite(sqm)) sqm = 45;
			if (areaDisplay) areaDisplay.textContent = String(sqm);
			if (schemeAreaBadge) schemeAreaBadge.textContent = sqm + ' m²';
			if (postSqm) postSqm.value = String(sqm);

			var selectedRadio = document.querySelector('input[name="vpdl_calc_typology"]:checked');
			var scopeTitle = selectedRadio ? (selectedRadio.getAttribute('data-title') || selectedRadio.value) : '';
			if (schemeTitleEl && scopeTitle) schemeTitleEl.textContent = scopeTitle;
			if (postScope && scopeTitle) postScope.value = scopeTitle;

			var boxes = document.querySelectorAll('#vpdlDisciplinesStack .vpdl-discipline-box');
			var subtotal = 0;
			var picked = [];
			var html = '';

			boxes.forEach(function(box) {
				var chk = box.querySelector('input[type="checkbox"]');
				var isOn = chk && chk.checked;
				box.classList.toggle('vpdl-is-selected', !!isOn);
				if (isOn) {
					var fee = parseFloat(box.getAttribute('data-base-fee') || '0');
					if (!Number.isFinite(fee)) fee = 0;
					var badge = box.getAttribute('data-badge') || '';
					subtotal += fee;
					picked.push(badge);
					html += '<div class="vpdl-breakdown-row"><span>' + esc(badge) + '</span><strong>' + esc(money(fee)) + '</strong></div>';
				}
			});

			var vatAmt = subtotal * (vatRate / 100);
			var grand = subtotal + vatAmt;

			if (summaryList) summaryList.innerHTML = html;
			if (subtotalEl) subtotalEl.textContent = money(subtotal);
			if (vatEl) vatEl.textContent = money(vatAmt);
			if (grandEl) grandEl.textContent = money(grand);

			if (postServices) postServices.value = picked.join(', ');
			if (postSubtotal) postSubtotal.value = money(subtotal);
			if (postVat) postVat.value = money(vatAmt);
			if (postGrand) postGrand.value = money(grand);
		}

		if (areaRange) areaRange.addEventListener('input', updateCalc);
		document.querySelectorAll('input[name="vpdl_calc_typology"]').forEach(function(r) {
			r.addEventListener('change', updateCalc);
		});
		document.querySelectorAll('#vpdlDisciplinesStack .vpdl-discipline-box').forEach(function(box) {
			var chk = box.querySelector('input[type="checkbox"]');
			if (chk) chk.addEventListener('change', updateCalc);
		});

		updateCalc();

		// =========================================================
		// EXPORT ALL CALCULATOR DATA AS A CLEAN A4 PDF QUOTATION
		// =========================================================
		var pdfBtn = document.getElementById('vpdlBtnDownloadPdf');
		if (pdfBtn) {
			pdfBtn.addEventListener('click', function() {
				var scopeTitle = (postScope && postScope.value) ? postScope.value : 'Rear / Side Extension';
				var sqmVal     = (postSqm && postSqm.value) ? postSqm.value : '45';
				var subtotal   = (postSubtotal && postSubtotal.value) ? postSubtotal.value : '£0.00';
				var vat        = (postVat && postVat.value) ? postVat.value : '£0.00';
				var grand      = (postGrand && postGrand.value) ? postGrand.value : '£0.00';

				var clientName  = (document.getElementById('vpdlLeadName') || {}).value || 'Not Provided';
				var clientEmail = (document.getElementById('vpdlLeadEmail') || {}).value || 'Not Provided';
				var clientPhone = (document.getElementById('vpdlLeadPhone') || {}).value || 'Not Provided';
				var clientArea  = (document.getElementById('vpdlLeadPostcode') || {}).value || 'Not Provided';
				var clientNotes = (document.getElementById('vpdlLeadNotes') || {}).value || '';

				var rowsHtml = '';
				document.querySelectorAll('#vpdlDisciplinesStack .vpdl-discipline-box').forEach(function(box) {
					var chk = box.querySelector('input[type="checkbox"]');
					if (chk && chk.checked) {
						var titleEl = box.querySelector('.vpdl-discipline-title strong');
						var descEl  = box.querySelector('.vpdl-discipline-copy p');
						var badge   = box.getAttribute('data-badge') || '';
						var fee     = parseFloat(box.getAttribute('data-base-fee') || '0');
						if (!Number.isFinite(fee)) fee = 0;

						rowsHtml += '<tr>' +
							'<td><strong>' + esc(titleEl ? titleEl.textContent : badge) + '</strong>' +
							(descEl ? '<div class="row-desc">' + esc(descEl.textContent) + '</div>' : '') +
							'</td>' +
							'<td class="col-badge">' + esc(badge) + '</td>' +
							'<td class="col-fee">' + esc(money(fee)) + '</td>' +
						'</tr>';
					}
				});

				if (!rowsHtml) {
					rowsHtml = '<tr><td colspan="3" style="text-align:center;color:#64748B;">No services selected.</td></tr>';
				}

				var todayStr = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' });
				var refCode  = 'VPDL-EST-' + new Date().getFullYear() + '-' + String(Math.floor(1000 + Math.random() * 9000));

				var printWin = window.open('', '_blank', 'width=900,height=750');
				if (!printWin) {
					alert('Please allow pop-ups in your browser to download the PDF estimate.');
					return;
				}

				var summaryNote = <?php echo wp_json_encode( $summary_note ); ?>;
				var deskPhone   = <?php echo wp_json_encode( $vpdl_phone_display ); ?>;

				var docHtml = '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">' +
					'<title>' + esc(refCode) + ' - VPDL Fee Estimate</title>' +
					'<style>' +
						'@page { size: A4; margin: 16mm; }' +
						'* { box-sizing: border-box; }' +
						'body { font-family: "Segoe UI", Arial, sans-serif; color: #0B0B0D; margin: 0; font-size: 13px; line-height: 1.5; background: #fff; }' +
						'.pdf-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 3px solid #D71920; padding-bottom: 14px; margin-bottom: 20px; }' +
						'.brand-title { font-size: 20px; font-weight: 800; margin: 0; color: #0B0B0D; }' +
						'.brand-sub { font-size: 11px; color: #64748B; margin-top: 2px; }' +
						'.ref-block { text-align: right; font-size: 12px; }' +
						'.ref-block strong { display: block; font-size: 13px; color: #D71920; }' +
						'.meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px; }' +
						'.meta-card { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 12px 14px; }' +
						'.meta-card h4 { margin: 0 0 6px; font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; }' +
						'.meta-card p { margin: 2px 0; font-size: 12.5px; }' +
						'table { width: 100%; border-collapse: collapse; margin: 16px 0; }' +
						'th { background: #0B0B0D; color: #fff; text-align: left; padding: 9px 12px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.4px; }' +
						'td { padding: 10px 12px; border-bottom: 1px solid #E2E8F0; vertical-align: top; }' +
						'.row-desc { font-size: 11px; color: #64748B; margin-top: 3px; }' +
						'.col-badge { width: 110px; font-weight: 700; color: #5C4D8C; font-size: 11.5px; }' +
						'.col-fee { width: 120px; text-align: right; font-weight: 700; white-space: nowrap; }' +
						'.totals-wrap { width: 320px; margin-left: auto; margin-top: 12px; border: 1px solid #E2E8F0; border-radius: 6px; overflow: hidden; }' +
						'.tot-row { display: flex; justify-content: space-between; padding: 8px 14px; border-bottom: 1px solid #E2E8F0; font-size: 12.5px; }' +
						'.tot-row.grand { background: #0B0B0D; color: #fff; font-size: 15px; font-weight: 800; border-bottom: none; }' +
						'.notes-box { margin-top: 20px; padding: 12px 14px; background: #F8FAFC; border-left: 3px solid #5C4D8C; font-size: 11.5px; color: #475569; }' +
						'.pdf-footer { margin-top: 28px; padding-top: 10px; border-top: 1px solid #E2E8F0; font-size: 11px; color: #64748B; display: flex; justify-content: space-between; }' +
					'</style></head><body>' +
					'<div class="pdf-header">' +
						'<div><h1 class="brand-title">VOLUME PLANNING &amp; DEVELOPMENTS LTD</h1><div class="brand-sub">Town Planning · Architecture &amp; BIM · Structural Engineering · Party Wall Surveying</div></div>' +
						'<div class="ref-block"><strong>' + esc(refCode) + '</strong><span>Date: ' + esc(todayStr) + '</span></div>' +
					'</div>' +
					'<div class="meta-grid">' +
						'<div class="meta-card"><h4>Project Configuration</h4>' +
							'<p><strong>Typology:</strong> ' + esc(scopeTitle) + '</p>' +
							'<p><strong>Estimated Floor Area:</strong> ' + esc(sqmVal) + ' m² (GIA)</p>' +
							'<p><strong>Location / Postcode:</strong> ' + esc(clientArea) + '</p>' +
						'</div>' +
						'<div class="meta-card"><h4>Client Contact Details</h4>' +
							'<p><strong>Name:</strong> ' + esc(clientName) + '</p>' +
							'<p><strong>Email:</strong> ' + esc(clientEmail) + '</p>' +
							'<p><strong>Phone:</strong> ' + esc(clientPhone) + '</p>' +
						'</div>' +
					'</div>' +
					'<table><thead><tr><th>Selected Discipline &amp; Scope</th><th>Category</th><th style="text-align:right;">Fee</th></tr></thead><tbody>' + rowsHtml + '</tbody></table>' +
					'<div class="totals-wrap">' +
						'<div class="tot-row"><span>Net Professional Fee</span><strong>' + esc(subtotal) + '</strong></div>' +
						'<div class="tot-row"><span>VAT Budget Allowance (' + vatRate.toFixed(1) + '%)</span><strong>' + esc(vat) + '</strong></div>' +
						'<div class="tot-row grand"><span>Total Budget Estimate</span><span>' + esc(grand) + '</span></div>' +
					'</div>' +
					(clientNotes ? '<div class="notes-box"><strong>Client Project Constraints / Notes:</strong><br>' + esc(clientNotes) + '</div>' : '') +
					'<div class="notes-box">' + esc(summaryNote) + '</div>' +
					'<div class="pdf-footer"><span>Direct Engineering Desk: ' + esc(deskPhone) + '</span><span>Indicative Quotation · Generated via VPDL Fee Estimator</span></div>' +
					'</body></html>';

				printWin.document.open();
				printWin.document.write(docHtml);
				printWin.document.close();
				printWin.focus();
				setTimeout(function() {
					printWin.print();
				}, 250);
			});
		}
	})();
	</script>

<?php get_footer(); ?>