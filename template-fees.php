<?php
/**
 * Template Name: Fees
 * Template Post Type: page
 *
 * Professional Fee Tariffs & Free Consultations: VPDL.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_fees_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'        => 'Service',
			'@id'          => home_url( '/fees#service' ),
			'name'         => __( 'VPDL Professional Fee Tariffs & Free Consultations', 'vpdl-theme' ),
			'serviceType'  => __( 'Architectural & Engineering Fee Structuring', 'vpdl-theme' ),
			'provider'     => array(
				'@type'     => 'ProfessionalService',
				'name'      => 'Volume Planning & Developments Ltd',
				'telephone' => '+443333445807',
				'email'     => 'vpdl.uk@gmail.com',
				'address'   => array(
					'@type'           => 'PostalAddress',
					'streetAddress' => 'ESL Office 256B, 182-184 High Street North',
					'addressLocality' => 'London',
					'postalCode'      => 'E6 2JA',
					'addressCountry'  => 'GB',
				),
			),
			'description'  => __( 'Transparent UK fee benchmarks and complimentary initial consultations for planning, structural engineering, and project management.', 'vpdl-theme' ),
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
					'name'     => __( 'Tariffs & Free Consultations', 'vpdl-theme' ),
					'item'     => home_url( '/fees' ),
				),
			),
		),
	),
);

$vpdl_consult_url = home_url( '/consultation' );

get_header();
?>

	<!-- Schema.org JSON-LD Structured Data: Service + BreadcrumbList -->
	<script type="application/ld+json">
	<?php echo wp_json_encode( $vpdl_fees_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<!-- =========================================================
	     FEES & TARIFF STRUCTURE - VOLUME PLANNING & DEVELOPMENTS LTD
	     ========================================================= -->
	<main class="fees-page-wrapper">

		<!-- Top Light Backdrop: Brand Tint + Architectural Grid -->
		<div class="fees-top-backdrop">
			<!-- Centered Glassmorphic Breadcrumb Trail -->
			<div class="breadcrumb-section">
				<div class="container breadcrumb-container">
					<nav class="breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
								<polyline points="9 22 9 12 15 12 15 22"></polyline>
							</svg>
							<?php esc_html_e( 'Home', 'vpdl-theme' ); ?>
						</a>
						<span class="separator" aria-hidden="true">/</span>
						<span class="current" aria-current="page"><?php esc_html_e( 'Tariffs & Fees', 'vpdl-theme' ); ?></span>
					</nav>
				</div>
			</div>

			<!-- Centered Hero Header -->
			<section class="fees-hero centered-hero">
				<div class="container hero-container" data-reveal>
					<h1>
						<?php
						echo wp_kses(
							__( 'TRANSPARENT PRICING.<br><span class="highlight-brand">ZERO HIDDEN CONSULTATION FEES.</span>', 'vpdl-theme' ),
							array(
								'br'   => array(),
								'span' => array( 'class' => array() ),
							)
						);
						?>
					</h1>
					<p class="fees-hero-lead">
						<?php esc_html_e( 'While typical market consultancies charge up to £150 for an initial meeting, VPDL provides early planning and feasibility consultations free of charge. Explore our structured fee schedules across planning, structural engineering, building surveying, and property management.', 'vpdl-theme' ); ?>
					</p>
				</div>
			</section>
		</div>

		<!-- Consultation Comparison Banner -->
		<section class="container fees-comparison-section">
			<div class="consultation-highlight-box" data-reveal>
				<div class="highlight-left">
					<div class="pill-badge"><?php esc_html_e( 'The VPDL Advantage', 'vpdl-theme' ); ?></div>
					<h2><?php esc_html_e( 'Free Early Project & Planning Consultations', 'vpdl-theme' ); ?></h2>
					<p><?php esc_html_e( 'Our competitors frequently charge upfront advisory rates of £100–£150 before reviewing your drawings or site. At VPDL, we believe every homeowner and developer deserves clear advice and feasibility guidance from day one without financial friction.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="highlight-right">
					<div class="price-comparison">
						<div class="price-competitor">
							<span><?php esc_html_e( 'Competitor Consultations', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'Up to £150', 'vpdl-theme' ); ?></strong>
						</div>
						<div class="price-vpdl">
							<span><?php esc_html_e( 'VPDL Advisory', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( '£0 · Free', 'vpdl-theme' ); ?></strong>
						</div>
					</div>
					<a class="btn-brand-submit w-100 justify-center" href="<?php echo esc_url( $vpdl_consult_url ); ?>">
						<span><?php esc_html_e( 'Book Free Session', 'vpdl-theme' ); ?></span>
						<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
					</a>
				</div>
			</div>
		</section>

		<!-- Core Fee Schedules Matrix -->
		<section class="container fees-matrix-section">
			<div class="section-title-wrap" data-reveal>
				<div class="mono-tag mb-12"><?php esc_html_e( 'Service Fee Schedules', 'vpdl-theme' ); ?></div>
				<h2 class="fees-section-heading"><?php esc_html_e( 'INDICATIVE TARIFFS BY DISCIPLINE', 'vpdl-theme' ); ?></h2>
				<p class="fees-section-subtext"><?php esc_html_e( 'Fixed and stage-gated transparent pricing tailored to domestic extensions, multi-unit schemes, and commercial developments.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="fee-cards-grid" data-reveal>

				<!-- Tariff Card 01: Planning Design Management (PDM) -->
				<div class="fee-card">
					<div class="fee-card-top">
						<span class="discipline-tag tag-red"><?php esc_html_e( 'PDM Discipline', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Planning & Design Management', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'From initial concept through to formal local authority planning application submissions.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="fee-price-block">
						<span class="from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="price-amount"><?php esc_html_e( '£750', 'vpdl-theme' ); ?></span>
						<span class="vat-text"><?php esc_html_e( '+ VAT (Stage Gated)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="fee-features">
						<li><?php esc_html_e( 'Existing & proposed floor plans and elevations', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Permitted Development / Full Planning submissions', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Liaison with local council planning officers', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Free preliminary feasibility review', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#planning' ) ); ?>" class="fee-action-link"><?php esc_html_e( 'Explore PDM Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Tariff Card 02: Structural Design Management (SDM) -->
				<div class="fee-card highlighted-fee-card">
					<div class="highlight-corner-badge"><?php esc_html_e( 'Most Popular', 'vpdl-theme' ); ?></div>
					<div class="fee-card-top">
						<span class="discipline-tag tag-blue"><?php esc_html_e( 'SDM Discipline', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Structural Calculations (SDM)', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Comprehensive steel, timber, and foundation calculations approved for UK Building Control.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="fee-price-block">
						<span class="from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="price-amount"><?php esc_html_e( '£650', 'vpdl-theme' ); ?></span>
						<span class="vat-text"><?php esc_html_e( '+ VAT (Calculations & Details)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="fee-features">
						<li><?php esc_html_e( 'Steel beam & column calculations (RSJ/box frames)', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Foundation, slab & underpinning engineering', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Direct submission to Building Control (Council or AI)', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Signed off by chartered structural consultants (25+ yrs exp)', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#structural' ) ); ?>" class="fee-action-link"><?php esc_html_e( 'Explore SDM Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Tariff Card 03: Architectural & 3D Visual Modeling -->
				<div class="fee-card">
					<div class="fee-card-top">
						<span class="discipline-tag tag-purple"><?php esc_html_e( 'RIBA Stages 1–4', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Architectural & 3D Modeling', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'High-definition spatial layout plans, building extensions, and photorealistic 3D visualisations.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="fee-price-block">
						<span class="from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="price-amount"><?php esc_html_e( '£950', 'vpdl-theme' ); ?></span>
						<span class="vat-text"><?php esc_html_e( '+ VAT (Drawing Package)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="fee-features">
						<li><?php esc_html_e( 'High-end 3D visual concept modeling', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Detailed building regulations technical drawing pack', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Fit-out design, layout optimisation & utility planning', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'End-to-end guidance up to RIBA Stage 4', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#architecture' ) ); ?>" class="fee-action-link"><?php esc_html_e( 'Explore Architecture Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Tariff Card 04: Building Survey Management (BSM) & Party Wall -->
				<div class="fee-card">
					<div class="fee-card-top">
						<span class="discipline-tag tag-blue"><?php esc_html_e( 'BSM Discipline', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Building Surveys & Party Wall', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Statutory boundary surveys, condition schedules, and Party Wall etc. Act 1996 dispute resolutions.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="fee-price-block">
						<span class="from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="price-amount"><?php esc_html_e( '£450', 'vpdl-theme' ); ?></span>
						<span class="vat-text"><?php esc_html_e( '+ VAT (Notice / Inspection)', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="fee-features">
						<li><?php esc_html_e( 'Party Wall Notice preparation & service', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Schedule of Condition inspections with photo evidence', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Agreed Surveyor Party Wall Awards', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Comprehensive ground-level local market insight', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#surveys' ) ); ?>" class="fee-action-link"><?php esc_html_e( 'Explore BSM Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Tariff Card 05: Project & Property Management (PMC / IPM) -->
				<div class="fee-card">
					<div class="fee-card-top">
						<span class="discipline-tag tag-purple"><?php esc_html_e( 'PMC / IPM', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Project & Property Management', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Contract administration, contractor vetting, site oversight, and ongoing lettings management.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="fee-price-block">
						<span class="from-text"><?php esc_html_e( 'From', 'vpdl-theme' ); ?></span>
						<span class="price-amount"><?php esc_html_e( '6–12%', 'vpdl-theme' ); ?></span>
						<span class="vat-text"><?php esc_html_e( 'of Build Cost / Lettings Yield', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="fee-features">
						<li><?php esc_html_e( 'Contractor procurement & JCT tender administration', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Site inspection, quality control & staged payment sign-offs', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Tenant placement & recurring property management', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Enterprise cloud portal tracking & document security', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/services#management' ) ); ?>" class="fee-action-link"><?php esc_html_e( 'Explore PMC Scope →', 'vpdl-theme' ); ?></a>
				</div>

				<!-- Tariff Card 06: Buy-to-Let Yield Sourcing & Development Consulting -->
				<div class="fee-card">
					<div class="fee-card-top">
						<span class="discipline-tag tag-red"><?php esc_html_e( 'Investment Advisory', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'Buy-to-Let & Development Advisory', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'End-to-end investment sourcing, conversion appraisal, and asset value maximisation across high-yield UK regions.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="fee-price-block">
						<span class="from-text"><?php esc_html_e( 'Sourcing Fee', 'vpdl-theme' ); ?></span>
						<span class="price-amount"><?php esc_html_e( '1.5–2%', 'vpdl-theme' ); ?></span>
						<span class="vat-text"><?php esc_html_e( 'or Tailored Retainer', 'vpdl-theme' ); ?></span>
					</div>
					<ul class="fee-features">
						<li><?php esc_html_e( 'Targeted sourcing across Newport, Bristol, and Northern England', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Gross & net yield financial modeling and stress-testing', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Turnkey refurbishment & structural value uplift oversight', 'vpdl-theme' ); ?></li>
						<li><?php esc_html_e( 'Access to strategic 50% project share partnerships', 'vpdl-theme' ); ?></li>
					</ul>
					<a href="<?php echo esc_url( home_url( '/projects' ) ); ?>" class="fee-action-link"><?php esc_html_e( 'Explore Investment Advisory →', 'vpdl-theme' ); ?></a>
				</div>

			</div>
		</section>

		<!-- Partner Referral Revenue Banner -->
		<section class="container fees-partner-section">
			<div class="partner-revenue-box" data-reveal>
				<div class="partner-box-content">
					<div class="mono-tag mono-tag-amber"><?php esc_html_e( 'Strategic Partner Programme', 'vpdl-theme' ); ?></div>
					<h2><?php esc_html_e( 'EARN UP TO 50% COMMISSION OR PROJECT SHARES', 'vpdl-theme' ); ?></h2>
					<p><?php esc_html_e( 'Are you an estate agent, mortgage broker, contractor, or commercial intermediary? Refer your clients to VPDL’s planning, engineering, and development services to generate recurring monthly returns or share equity on major schemes.', 'vpdl-theme' ); ?></p>
					<div class="partner-metrics">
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
				<div class="partner-box-action">
					<a class="btn-brand-submit" href="<?php echo esc_url( $vpdl_consult_url ); ?>">
						<span><?php esc_html_e( 'Join Partner Programme', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
				</div>
			</div>
		</section>

		<!-- Tariff FAQ Section -->
		<section class="container fees-faq-section">
			<div class="section-title-wrap" data-reveal>
				<div class="mono-tag mb-12"><?php esc_html_e( 'Frequently Asked Questions', 'vpdl-theme' ); ?></div>
				<h2 class="fees-faq-heading"><?php esc_html_e( 'TARIFF & BILLING CLARITY', 'vpdl-theme' ); ?></h2>
			</div>

			<div class="faq-accordion-list" data-reveal>
				<details class="faq-item">
					<summary><?php esc_html_e( 'Are your initial project consultations genuinely free of charge?', 'vpdl-theme' ); ?></summary>
					<div class="faq-content">
						<p><?php esc_html_e( 'Yes. While many UK architectural practices and surveying consultancies charge £100 to £150 for an initial consultation, VPDL provides preliminary project and planning feasibility consultations completely free of charge to give your scheme the best possible foundation.', 'vpdl-theme' ); ?></p>
					</div>
				</details>

				<details class="faq-item">
					<summary><?php esc_html_e( 'How are structural engineering calculations charged?', 'vpdl-theme' ); ?></summary>
					<div class="faq-content">
						<p><?php esc_html_e( 'Structural calculations (SDM) are priced on a transparent fixed-fee basis depending on the complexity of your scheme (e.g. single RSJ knockout vs. multi-storey vertical extension or multi-unit frame). Once we review your architectural drawings, we issue a clear fixed quote with no hidden extras.', 'vpdl-theme' ); ?></p>
					</div>
				</details>

				<details class="faq-item">
					<summary><?php esc_html_e( 'Do your fees include council planning application and building control submission charges?', 'vpdl-theme' ); ?></summary>
					<div class="faq-content">
						<p><?php esc_html_e( 'Our fees cover all professional drawings, calculations, documentation, and agent representation. Statutory council planning fees and approved inspector/building control application charges are statutory disbursements paid directly to the respective authorities.', 'vpdl-theme' ); ?></p>
					</div>
				</details>

				<details class="faq-item">
					<summary><?php esc_html_e( 'How does the 50% commission or project share structure work?', 'vpdl-theme' ); ?></summary>
					<div class="faq-content">
						<p><?php esc_html_e( 'We provide strategic partners and introducers up to 50% commission on incremental fee revenue or equivalent equity shares on qualified development projects. Commission statements are logged and tracked via our secure cloud data management platform.', 'vpdl-theme' ); ?></p>
					</div>
				</details>
			</div>
		</section>
	</main>

<?php get_footer(); ?>