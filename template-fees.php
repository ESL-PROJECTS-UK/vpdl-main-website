<?php
// Fees page template for VPDL.
// Template Name: Fees
// Template Post Type: page

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$vpdl_fees_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'       => 'Service',
			'@id'         => home_url( '/fees#service' ),
			'name'        => __( 'VPDL Professional Fee Guide & Free Consultations', 'vpdl-theme' ),
			'serviceType' => __( 'Architectural & Engineering Fee Structuring', 'vpdl-theme' ),
			'provider'    => array(
				'@type'     => 'ProfessionalService',
				'name'      => 'VPDL',
				'telephone' => '+447806990035',
				'email'     => 'info@vpdl.co.uk',
			),
			'description' => __( 'Transparent UK fee benchmarks and complimentary initial consultations for planning, structural engineering, and project management.', 'vpdl-theme' ),
		),
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => home_url( '/fees#breadcrumb' ),
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => __( 'Home', 'vpdl-theme' ),
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => __( 'Fees & Free Consultations', 'vpdl-theme' ),
					'item'     => home_url( '/fees' ),
				),
			),
		),
		array(
			'@type'      => 'FAQPage',
			'@id'        => home_url( '/fees#faq' ),
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => __( 'Are your initial project consultations genuinely free of charge?', 'vpdl-theme' ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => __( 'Yes. While many UK architectural practices and surveying consultancies charge £100 to £150 for an initial consultation, VPDL provides preliminary project and planning feasibility consultations completely free of charge to give your scheme the best possible foundation.', 'vpdl-theme' ),
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => __( 'How are structural engineering calculations charged?', 'vpdl-theme' ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => __( 'Structural calculations (SDM) are priced on a transparent fixed-fee basis depending on the complexity of your scheme (e.g. single RSJ knockout vs. multi-storey vertical extension or multi-unit frame). Once we review your architectural drawings, we issue a clear fixed quote with no hidden extras.', 'vpdl-theme' ),
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => __( 'Do you charge VAT?', 'vpdl-theme' ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => __( 'No. VPDL does not charge VAT to clients. Where VAT figures appear within estimates or budget breakdowns, they are displayed strictly for client budgeting purposes.', 'vpdl-theme' ),
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => __( 'Do your fees include council planning application and building control submission charges?', 'vpdl-theme' ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => __( 'Our fees cover all professional drawings, calculations, documentation, and agent representation. Statutory council planning fees and approved inspector/building control application charges are statutory disbursements paid directly to the respective authorities.', 'vpdl-theme' ),
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => __( 'How does the 50% commission or project share structure work?', 'vpdl-theme' ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => __( 'We provide strategic partners and introducers up to 50% commission on incremental fee revenue or equivalent equity shares on qualified development projects. Commission statements are logged and tracked via our secure cloud data management platform.', 'vpdl-theme' ),
					),
				),
			),
		),
	),
);

$vpdl_consult_url = home_url( '/consultation' );

get_header();
?>

	<!-- Schema data -->
	<script type="application/ld+json">
	<?php echo wp_json_encode( $vpdl_fees_schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<!-- Fees page -->
	<main id="vpdl-primary" class="vpdl-fees-page-wrapper">

		<!-- Top backdrop and hero -->
		<div class="vpdl-fees-top-backdrop">
			<!-- Breadcrumb -->
			<div class="vpdl-breadcrumb-section">
				<div class="vpdl-container vpdl-breadcrumb-container">
					<nav class="vpdl-breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
								<polyline points="9 22 9 12 15 12 15 22"></polyline>
							</svg>
							<?php esc_html_e( 'Home', 'vpdl-theme' ); ?>
						</a>
						<span class="vpdl-separator" aria-hidden="true">/</span>
						<span class="vpdl-current" aria-current="page"><?php esc_html_e( 'Fees & Consultations', 'vpdl-theme' ); ?></span>
					</nav>
				</div>
			</div>

			<!-- Hero header -->
			<section class="vpdl-fees-hero vpdl-centered-hero" id="vpdl-fees-hero">
				<div class="vpdl-container vpdl-hero-container" data-reveal>
					<h1>
						<?php
						echo wp_kses(
							__( 'TRANSPARENT PRICING.<br><span class="vpdl-highlight-brand">ZERO HIDDEN CONSULTATION FEES.</span>', 'vpdl-theme' ),
							array(
								'br'   => array(),
								'span' => array( 'class' => array() ),
							)
						);
						?>
					</h1>
					<p class="vpdl-fees-hero-lead">
						<?php esc_html_e( 'While typical market consultancies charge up to £150 for an initial meeting, VPDL provides early planning and feasibility consultations free of charge. Explore our structured fee guides across planning, structural engineering, building surveying, and property management. VPDL does not charge VAT.', 'vpdl-theme' ); ?>
					</p>
				</div>
			</section>
		</div>

		<!-- Consultation comparison -->
		<section class="vpdl-container vpdl-fees-comparison-section" id="vpdl-fees-comparison">
			<div class="vpdl-consultation-highlight-box" data-reveal>
				<div class="vpdl-highlight-left">
					<div class="vpdl-pill-badge"><?php esc_html_e( 'The VPDL Advantage', 'vpdl-theme' ); ?></div>
					<h2><?php esc_html_e( 'Free Early Project & Planning Consultations', 'vpdl-theme' ); ?></h2>
					<p><?php esc_html_e( 'Our competitors frequently charge upfront advisory rates of £100–£150 before reviewing your drawings or site. At VPDL, we believe every homeowner and developer deserves clear advice and feasibility guidance from day one without financial friction.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-highlight-right">
					<div class="vpdl-price-comparison">
						<div class="vpdl-price-competitor">
							<span><?php esc_html_e( 'Competitor Consultations', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'Up to £150', 'vpdl-theme' ); ?></strong>
						</div>
						<div class="vpdl-price-vpdl">
							<span><?php esc_html_e( 'VPDL Advisory', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( '£0 · Free', 'vpdl-theme' ); ?></strong>
						</div>
					</div>
					<a class="vpdl-btn-brand-submit vpdl-w-100 vpdl-justify-center" href="<?php echo esc_url( $vpdl_consult_url ); ?>">
						<span><?php esc_html_e( 'Book Free Session', 'vpdl-theme' ); ?></span>
						<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
					</a>
				</div>
			</div>
		</section>

		<!-- Fee schedules -->
		<section class="vpdl-container vpdl-fees-matrix-section" id="vpdl-fees-matrix">
			<div class="vpdl-section-title-wrap" data-reveal>
				<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Service Fee Schedules', 'vpdl-theme' ); ?></div>
				<h2 class="vpdl-fees-section-heading"><?php esc_html_e( 'INDICATIVE FEES BY DISCIPLINE', 'vpdl-theme' ); ?></h2>
				<p class="vpdl-fees-section-subtext"><?php esc_html_e( 'Fixed and stage-gated transparent pricing tailored to domestic extensions, multi-unit schemes, and commercial developments. VPDL does not charge VAT.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="vpdl-fee-cards-grid" data-reveal>

				<!-- Card 1: PDM -->
				<div class="vpdl-fee-card" id="vpdl-tariff-pdm">
					<div class="vpdl-fee-card-top">
						<span class="vpdl-discipline-tag vpdl-tag-red"><?php esc_html_e( 'PDM Discipline', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Planning & Design Management', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'From initial concept through to formal local authority planning application submissions.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="vpdl-fee-price-block">
						<span class="vpdl-from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="vpdl-price-amount"><?php esc_html_e( '£750', 'vpdl-theme' ); ?></span>
						<span class="vpdl-vat-text"><?php esc_html_e( 'No VAT Charged (Stage Gated)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="vpdl-fee-features">
						<li><?php esc_html_e( 'Existing & proposed floor plans and elevations', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Permitted Development / Full Planning submissions', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Liaison with local council planning officers', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Free preliminary feasibility review', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#planning' ) ); ?>" class="vpdl-fee-action-link"><?php esc_html_e( 'Explore PDM Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Card 2: SDM -->
				<div class="vpdl-fee-card vpdl-highlighted-fee-card" id="vpdl-tariff-sdm">
					<div class="vpdl-highlight-corner-badge"><?php esc_html_e( 'Most Popular', 'vpdl-theme' ); ?></div>
					<div class="vpdl-fee-card-top">
						<span class="vpdl-discipline-tag vpdl-tag-blue"><?php esc_html_e( 'SDM Discipline', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Structural Calculations (SDM)', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Comprehensive steel, timber, and foundation calculations approved for UK Building Control.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="vpdl-fee-price-block">
						<span class="vpdl-from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="vpdl-price-amount"><?php esc_html_e( '£650', 'vpdl-theme' ); ?></span>
						<span class="vpdl-vat-text"><?php esc_html_e( 'No VAT Charged (Calculations & Details)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="vpdl-fee-features">
						<li><?php esc_html_e( 'Steel beam & column calculations (RSJ/box frames)', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Foundation, slab & underpinning engineering', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Direct submission to Building Control (Council or AI)', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Signed off by structural consultants (25+ yrs exp)', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#structural' ) ); ?>" class="vpdl-fee-action-link"><?php esc_html_e( 'Explore SDM Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Card 3: Architecture -->
				<div class="vpdl-fee-card" id="vpdl-tariff-architecture">
					<div class="vpdl-fee-card-top">
						<span class="vpdl-discipline-tag vpdl-tag-purple"><?php esc_html_e( 'RIBA Stages 1–4', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Architectural & 3D Modeling', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'High-definition spatial layout plans, building extensions, and photorealistic 3D visualisations.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="vpdl-fee-price-block">
						<span class="vpdl-from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="vpdl-price-amount"><?php esc_html_e( '£950', 'vpdl-theme' ); ?></span>
						<span class="vpdl-vat-text"><?php esc_html_e( 'No VAT Charged (Drawing Package)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="vpdl-fee-features">
						<li><?php esc_html_e( 'High-end 3D visual concept modeling', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Detailed building regulations technical drawing pack', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Fit-out design, layout optimisation & utility planning', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'End-to-end guidance up to RIBA Stage 4', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#architecture' ) ); ?>" class="vpdl-fee-action-link"><?php esc_html_e( 'Explore Architecture Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Card 4: BSM -->
				<div class="vpdl-fee-card" id="vpdl-tariff-surveys">
					<div class="vpdl-fee-card-top">
						<span class="vpdl-discipline-tag vpdl-tag-blue"><?php esc_html_e( 'BSM Discipline', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Building Surveys & Party Wall', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Statutory boundary surveys, condition schedules, and Party Wall etc. Act 1996 dispute resolutions.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="vpdl-fee-price-block">
						<span class="vpdl-from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="vpdl-price-amount"><?php esc_html_e( '£450', 'vpdl-theme' ); ?></span>
						<span class="vpdl-vat-text"><?php esc_html_e( 'No VAT Charged (Notice / Inspection)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="vpdl-fee-features">
						<li><?php esc_html_e( 'Party Wall Notice preparation & service', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Schedule of Condition inspections with photo evidence', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Agreed Surveyor Party Wall Awards', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Comprehensive ground-level local market insight', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#surveys' ) ); ?>" class="vpdl-fee-action-link"><?php esc_html_e( 'Explore BSM Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Card 5: PMC / IPM -->
				<div class="vpdl-fee-card" id="vpdl-tariff-management">
					<div class="vpdl-fee-card-top">
						<span class="vpdl-discipline-tag vpdl-tag-purple"><?php esc_html_e( 'PMC / IPM', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Project & Property Management', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Contract administration, contractor vetting, site oversight, and ongoing lettings management.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="vpdl-fee-price-block">
						<span class="vpdl-from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="vpdl-price-amount"><?php esc_html_e( '6–12%', 'vpdl-theme' ); ?></span>
						<span class="vpdl-vat-text"><?php esc_html_e( 'of Build Cost / Lettings Yield', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="vpdl-fee-features">
						<li><?php esc_html_e( 'Contractor procurement & JCT tender administration', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Site inspection, quality control & staged payment sign-offs', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Tenant placement & recurring property management', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Enterprise cloud portal tracking & document security', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#management' ) ); ?>" class="vpdl-fee-action-link"><?php esc_html_e( 'Explore PMC Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Card 6: Investment Advisory -->
				<div class="vpdl-fee-card" id="vpdl-tariff-advisory">
					<div class="vpdl-fee-card-top">
						<span class="vpdl-discipline-tag vpdl-tag-red"><?php esc_html_e( 'Investment Advisory', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Buy-to-Let & Development Advisory', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'End-to-end investment sourcing, conversion appraisal, and asset value maximisation across high-yield UK regions.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="vpdl-fee-price-block">
						<span class="vpdl-from-text"><?php esc_html_e( 'Sourcing Fee', 'vpdl-theme' ); ?></span>
						<span class="vpdl-price-amount"><?php esc_html_e( '1.5–2%', 'vpdl-theme' ); ?></span>
						<span class="vpdl-vat-text"><?php esc_html_e( 'or Tailored Retainer (No VAT)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="vpdl-fee-features">
						<li><?php esc_html_e( 'Targeted sourcing across Newport, Bristol, and Northern England', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Gross & net yield financial modeling and stress-testing', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Turnkey refurbishment & structural value uplift oversight', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Access to strategic 50% project share partnerships', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/projects' ) ); ?>" class="vpdl-fee-action-link"><?php esc_html_e( 'Explore Investment Advisory →', 'vpdl-theme' ); ?></a>
				</div>

			</div>
		</section>

		<!-- Partner banner -->
		<section class="vpdl-container vpdl-fees-partner-section" id="vpdl-fees-partner">
			<div class="vpdl-partner-revenue-box" data-reveal>
				<div class="vpdl-partner-box-content">
					<div class="vpdl-mono-tag vpdl-mono-tag-amber"><?php esc_html_e( 'Strategic Partner Programme', 'vpdl-theme' ); ?></div>
					<h2><?php esc_html_e( 'EARN UP TO 50% COMMISSION OR PROJECT SHARES', 'vpdl-theme' ); ?></h2>
					<p><?php esc_html_e( 'Are you an estate agent, mortgage broker, contractor, or commercial intermediary? Refer your clients to VPDL’s planning, engineering, and development services to generate recurring monthly returns or share equity on major schemes.', 'vpdl-theme' ); ?></p>
					<div class="vpdl-partner-metrics">
						<div>
							<strong><?php esc_html_e( 'Up to 50%', 'vpdl-theme' ); ?></strong>
							<span><?php esc_html_e( 'Commission Paid on New Business', 'vpdl-theme' ); ?></span>
						</div>
						<div>
							<strong><?php esc_html_e( 'Up to £5,000', 'vpdl-theme' ); ?></strong>
							<span><?php esc_html_e( 'Recurring Returns Available', 'vpdl-theme' ); ?></span>
						</div>
						<div>
							<strong><?php esc_html_e( 'Cloud Portal', 'vpdl-theme' ); ?></strong>
							<span><?php esc_html_e( 'Transparent Tracking & Statements', 'vpdl-theme' ); ?></span>
						</div>
					</div>
				</div>
				<div class="vpdl-partner-box-action">
					<a class="vpdl-btn-brand-submit" href="<?php echo esc_url( add_query_arg( array( 'subject' => 'Partner Programme Inquiry' ), $vpdl_consult_url ) ); ?>">
						<span><?php esc_html_e( 'Join Partner Programme', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
				</div>
			</div>
		</section>

		<!-- FAQ section -->
		<section class="vpdl-container vpdl-fees-faq-section" id="vpdl-fees-faq">
			<div class="vpdl-section-title-wrap" data-reveal>
				<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Frequently Asked Questions', 'vpdl-theme' ); ?></div>
				<h2 class="vpdl-fees-faq-heading"><?php esc_html_e( 'FEES & BILLING CLARITY', 'vpdl-theme' ); ?></h2>
			</div>

			<div class="vpdl-faq-accordion-list" data-reveal>
				<details class="vpdl-faq-item">
					<summary><?php esc_html_e( 'Are your initial project consultations genuinely free of charge?', 'vpdl-theme' ); ?></summary>
					<div class="vpdl-faq-content">
						<p><?php esc_html_e( 'Yes. While many UK architectural practices and surveying consultancies charge £100 to £150 for an initial consultation, VPDL provides preliminary project and planning feasibility consultations completely free of charge to give your scheme the best possible foundation.', 'vpdl-theme' ); ?></p>
					</div>
				</details>

				<details class="vpdl-faq-item">
					<summary><?php esc_html_e( 'How are structural engineering calculations charged?', 'vpdl-theme' ); ?></summary>
					<div class="vpdl-faq-content">
						<p><?php esc_html_e( 'Structural calculations (SDM) are priced on a transparent fixed-fee basis depending on the complexity of your scheme (e.g. single RSJ knockout vs. multi-storey vertical extension or multi-unit frame). Once we review your architectural drawings, we issue a clear fixed quote with no hidden extras.', 'vpdl-theme' ); ?></p>
					</div>
				</details>

				<details class="vpdl-faq-item">
					<summary><?php esc_html_e( 'Do you charge VAT?', 'vpdl-theme' ); ?></summary>
					<div class="vpdl-faq-content">
						<p><?php esc_html_e( 'No. VPDL does not charge VAT to clients. Where VAT figures appear within estimates or budget breakdowns, they are displayed strictly for client budgeting purposes.', 'vpdl-theme' ); ?></p>
					</div>
				</details>

				<details class="vpdl-faq-item">
					<summary><?php esc_html_e( 'Do your fees include council planning application and building control submission charges?', 'vpdl-theme' ); ?></summary>
					<div class="vpdl-faq-content">
						<p><?php esc_html_e( 'Our fees cover all professional drawings, calculations, documentation, and agent representation. Statutory council planning fees and approved inspector/building control application charges are statutory disbursements paid directly to the respective authorities.', 'vpdl-theme' ); ?></p>
					</div>
				</details>

				<details class="vpdl-faq-item">
					<summary><?php esc_html_e( 'How does the 50% commission or project share structure work?', 'vpdl-theme' ); ?></summary>
					<div class="vpdl-faq-content">
						<p><?php esc_html_e( 'We provide strategic partners and introducers up to 50% commission on incremental fee revenue or equivalent equity shares on qualified development projects. Commission statements are logged and tracked via our secure cloud data management platform.', 'vpdl-theme' ); ?></p>
					</div>
				</details>
			</div>
		</section>
	</main>

<?php get_footer(); ?>