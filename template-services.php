<?php
/**
 * Template Name: Services
 * Template Post Type: page
 *
 * Multidisciplinary Practice Disciplines Encyclopedia (100% Dynamic + Pulse API Sync).
 * Practice: Volume Planning and Developments Ltd (VPDL).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// 1. Fetch remote Services bundle from Pulse API (with caching).
$vpdl_remote_services_data = array();
if ( function_exists( 'planning_vpdl_fetch_pulse_data' ) ) {
	$remote = planning_vpdl_fetch_pulse_data(
		'/pulse-data',
		array(
			'resource' => 'services',
			'limit'    => 100,
		),
		300
	);
	if ( ! is_wp_error( $remote ) && is_array( $remote ) ) {
		$vpdl_remote_services_data = isset( $remote['services_data'] ) && is_array( $remote['services_data'] )
			? $remote['services_data']
			: $remote;
	}
}

$vpdl_srv_opt = static function ( $key, $default = '' ) use ( $vpdl_remote_services_data ) {
	if ( isset( $vpdl_remote_services_data[ $key ] ) && '' !== $vpdl_remote_services_data[ $key ] ) {
		return (string) $vpdl_remote_services_data[ $key ];
	}
	$full_key = 'vpdl_web_srv_' . $key;
	if ( isset( $vpdl_remote_services_data[ $full_key ] ) && '' !== $vpdl_remote_services_data[ $full_key ] ) {
		return (string) $vpdl_remote_services_data[ $full_key ];
	}
	$local = get_option( $full_key, null );
	if ( null !== $local && false !== $local && '' !== $local ) {
		return (string) $local;
	}
	return $default;
};

// Dynamic Hero & Contact Desk.
$hero_tag           = $vpdl_srv_opt( 'hero_tag', 'Chartered Multidisciplinary Practice' );
$hero_title         = $vpdl_srv_opt( 'hero_title', 'INTEGRATED EXPERTISE. <span class="vpdl-highlight-brand">ENGINEERED CERTAINTY.</span>' );
$hero_lead          = $vpdl_srv_opt( 'hero_lead', 'Eliminating the friction between conceptual design, statutory planning permissions, Eurocode structural calculations, and live site management. Explore our operational disciplines below.' );
$vpdl_phone_display = $vpdl_srv_opt( 'phone_display', '+44 (0) 3333 44 5807' );
$vpdl_phone_link    = $vpdl_srv_opt( 'phone_link', 'tel:+443333445807' );
$vpdl_hours         = $vpdl_srv_opt( 'hours', 'Mon–Fri: 08:30 – 17:30 GMT' );
$vpdl_calc_base_url = home_url( '/quote-calculator' );
$vpdl_consult_url   = home_url( '/consultation' );

// 2. Dynamic Services List (with original 6 units as fallback).
$services_list = array();
if ( ! empty( $vpdl_remote_services_data['services'] ) && is_array( $vpdl_remote_services_data['services'] ) ) {
	$services_list = array_values( $vpdl_remote_services_data['services'] );
} else {
	$local_srv = get_option( 'vpdl_web_services_list', array() );
	if ( is_array( $local_srv ) && ! empty( $local_srv ) ) {
		$services_list = array_values( $local_srv );
	}
}

if ( empty( $services_list ) ) {
	$services_list = array(
		array(
			'slug'          => 'planning',
			'number'        => '01',
			'nav_title'     => 'Planning & Feasibility',
			'nav_subtitle'  => 'LPA Submissions & Prior Approval',
			'kicker'        => 'Stage 01 · Statutory Compliance & Strategic Feasibility',
			'title'         => 'Town Planning & Development Management',
			'lead_text'     => 'Navigating complex planning frameworks across South Wales, Bristol, Northern England, and Greater London. We de-risk land acquisitions, resolve local development plan (LDP) policies, and secure viable statutory approvals without speculative delays.',
			'deliverables'  => array(
				'Permitted Development & Prior Approval: Class MA commercial-to-residential conversions, Class E alterations, Class Q agricultural conversions, residential larger home rear extensions, and Lawful Development Certificates (LDC).',
				'Full Planning Applications: Comprehensive architectural submission packages, Design and Access Statements (DAS), Heritage Impact Assessments, Flood Consequence Assessments (FCA / TAN 15), and Ecology appraisals.',
				'Planning Appeals & Enforcement Defence: Section 78 planning appeals via written representations, informal hearings, and enforcement notice defence under Section 174.',
				'Strategic Site Feasibility Audits: Pre-acquisition zoning reviews, brownfield uplift modeling, LDP allocation analysis, and formal LPA pre-application meetings.',
			),
			'steps'         => array(
				array( 'title' => 'Desktop Appraisal & Policy Mapping', 'desc' => 'Verification of local Article 4 Directions, listed building registers, flood zones, TPOs, and council parking standards.' ),
				array( 'title' => 'Submission Pack Compilation', 'desc' => 'Drafting existing and proposed 1:100 / 1:50 plan sets, location plans (1:1250), block plans (1:500), and policy justification statements.' ),
				array( 'title' => 'LPA Case Officer Negotiation', 'desc' => 'Weekly tracking through statutory 8-week (minor) or 13-week (major) determination cycles, addressing consultee comments directly.' ),
			),
			'matrix_title'  => 'Statutory Compliance Matrix: Town Planning',
			'matrix_rows'   => array(
				array( 'col1' => 'Householder Planning', 'col2' => '8 Weeks', 'col3' => 'Local Plan Householder SPG' ),
				array( 'col1' => 'Class MA Prior Approval', 'col2' => '56 Days (8 Weeks)', 'col3' => 'GPDO Schedule 2, Part 3, Class MA' ),
				array( 'col1' => 'Lawful Development Certificate', 'col2' => '8 Weeks', 'col3' => 'TCPA 1990 Sections 191/192' ),
				array( 'col1' => 'Full Commercial Conversion', 'col2' => '8–13 Weeks', 'col3' => 'National Planning Policy Framework (NPPF)' ),
			),
			'metric_1_lbl'  => 'Target Turnaround',
			'metric_1_val'  => '2–3 Weeks Submission Pack',
			'metric_2_lbl'  => 'Statutory Framework',
			'metric_2_val'  => 'Town & Country Planning Act 1990',
			'metric_3_lbl'  => 'Pre-App Appraisal',
			'metric_3_val'  => '£0 Complimentary',
			'image_url'     => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1000&q=80',
			'cta_primary'   => 'Calculate Planning Fees',
			'cta_url'       => add_query_arg( array( 'service' => 'planning' ), $vpdl_calc_base_url ),
			'callout_title' => 'Statutory Note: Prior Approval Thresholds',
			'callout_text'  => 'Commercial Class MA conversions require prior approval sign-offs for transport impacts, contamination risk, air quality, natural daylight, and local flood risks prior to commencement.',
			'dark_title'    => 'Key Documentation Supplied',
			'dark_text'     => '1:1250 OS Location Maps · 1:500 Block Plans · Detailed Existing & Proposed Elevations · Planning Statements · Sustainability Matrices',
		),
		array(
			'slug'          => 'architecture',
			'number'        => '02',
			'nav_title'     => 'Architecture & 3D BIM',
			'nav_subtitle'  => 'RIBA 0–4 Working Drawings',
			'kicker'        => 'Stage 02 · Concept, Spatial & Working Drawings',
			'title'         => 'Architectural & 3D Visual Modeling',
			'lead_text'     => 'Translating client spatial requirements into coordinated BIM construction packages. Architectural volumes are engineered directly alongside structural and buildability parameters, reducing costly variations on site.',
			'deliverables'  => array(
				'Laser Measured Building Surveys: Millimeter-accurate 2D CAD floor plans, cross-sections, roof geometries, and street-scene contextual elevations.',
				'Photorealistic 3D Visualisations: CGI exterior renders, interior lighting models, and virtual walk-through videos.',
				'Building Regulations Packages: Working drawings satisfying UK Approved Documents (Part A, B, E, K, L, M, and O).',
				'Tender & Construction Packs: Specification schedules, door and window schedules, finishes schedules, and procurement drawing sets.',
			),
			'steps'         => array(
				array( 'title' => 'Stage 1–2: Spatial Concept', 'desc' => 'Multiple spatial layouts optimizing circulation, solar orientation, internal sightlines, and external massing.' ),
				array( 'title' => 'Stage 3: Spatial Coordination', 'desc' => 'Finalized technical drawings incorporating material textures, structural grid lines, and boundary clear-zones.' ),
				array( 'title' => 'Stage 4: Construction Detailing', 'desc' => '1:5, 1:10, and 1:20 construction details for thermal bridging (Part L), acoustic dampening (Part E), and DPM continuity.' ),
			),
			'matrix_title'  => 'Building Regulations Approved Document Compliance',
			'matrix_rows'   => array(
				array( 'col1' => 'Part A', 'col2' => 'Structure', 'col3' => 'Coordinated steel beam sizes & foundation design' ),
				array( 'col1' => 'Part B', 'col2' => 'Fire Safety', 'col3' => 'Fire doors (FD30), egress windows, 30-min fire resistance' ),
				array( 'col1' => 'Part E', 'col2' => 'Sound Insulation', 'col3' => 'Acoustic floor/wall build-ups (min. 43–45 dB reduction)' ),
				array( 'col1' => 'Part L', 'col2' => 'Fuel & Power', 'col3' => 'U-value insulation specifications (SAP/EPC calculations)' ),
			),
			'metric_1_lbl'  => 'Standard Process',
			'metric_1_val'  => 'RIBA Stages 0 through 4+',
			'metric_2_lbl'  => 'Software Stack',
			'metric_2_val'  => 'Autodesk Revit BIM, AutoCAD, Lumion',
			'metric_3_lbl'  => 'Statutory Packs',
			'metric_3_val'  => 'LABC & Approved Inspectors',
			'image_url'     => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80',
			'cta_primary'   => 'Calculate Design Fees',
			'cta_url'       => add_query_arg( array( 'service' => 'architecture' ), $vpdl_calc_base_url ),
			'callout_title' => 'Design-Led Feasibility',
			'callout_text'  => 'Producing architectural drawings alongside structural calculations under one roof reduces cross-consultant coordination discrepancies.',
			'dark_title'    => 'Technical Outputs Included',
			'dark_text'     => 'Full 2D CAD Plans & Elevations (DWG/PDF) · 3D BIM Data Models (IFC/RVT) · High-Res 4K Exterior Renders · Window & Ironmongery Schedules',
		),
		array(
			'slug'          => 'structural',
			'number'        => '03',
			'nav_title'     => 'Structural Engineering',
			'nav_subtitle'  => 'Eurocode Steel, Concrete & Timber',
			'kicker'        => 'Stage 03 · Chartered Engineering & Eurocode Rigour',
			'title'         => 'Structural Calculations & Design',
			'lead_text'     => 'Over 25 years of principal engineering experience across domestic alterations, commercial frame extensions, and heavy civil substructures. Complete calculation books ready for Building Control plan approval.',
			'deliverables'  => array(
				'Structural Steelwork (Eurocode 3 / BS EN 1993): Universal beams (UBs), universal columns (UCs), box frames, goalposts, portal frames, and padstone bearings.',
				'Foundations & Substructure Engineering: Mass concrete strip foundations, trench-fill, reinforced raft foundations, underpinning, and retaining walls.',
				'Domestic Structural Alterations: Loadbearing spine wall removals, chimney breast removals, wide bi-fold openings, and dormer loft conversions.',
				'Timber & Masonry Engineering: Flitch beams, glulam purlins, timber roof trimmers, and lateral wind-post stability checks.',
			),
			'steps'         => array(
				array( 'title' => 'Load Path Mapping', 'desc' => 'Quantifying dead loads, live imposed loads (BS EN 1991), and site-specific wind loads.' ),
				array( 'title' => 'Section Sizing & SLS', 'desc' => 'Sizing steel sections against ultimate strength criteria and strict deflection tolerances (span/360).' ),
				array( 'title' => 'Bearing & Padstone Checks', 'desc' => 'Calculating stress transfer into masonry and detailing C35 precast padstone sizes.' ),
			),
			'matrix_title'  => 'Structural Engineering Design Limits',
			'matrix_rows'   => array(
				array( 'col1' => 'Live Load: Domestic Floors', 'col2' => 'BS EN 1991-1-1', 'col3' => '1.5 kN/m² + 0.5 kN/m² partitions' ),
				array( 'col1' => 'Dead Load: Masonry', 'col2' => 'BS EN 1991-1-1', 'col3' => '20.0 kN/m³ (standard brickwork)' ),
				array( 'col1' => 'Deflection Limit (Floors)', 'col2' => 'BS EN 1993-1-1', 'col3' => 'Span / 360 under total load' ),
				array( 'col1' => 'Padstone Concrete Grade', 'col2' => 'BS EN 1992-1-1', 'col3' => 'C35 Precast or Class B Engineering Brick' ),
			),
			'metric_1_lbl'  => 'Standard Turnaround',
			'metric_1_val'  => '5–10 Business Days',
			'metric_2_lbl'  => 'Design Standards',
			'metric_2_val'  => 'Eurocodes BS EN 1990–1997',
			'metric_3_lbl'  => 'Approval Track Record',
			'metric_3_val'  => 'Building Control Compliant',
			'image_url'     => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1000&q=80',
			'cta_primary'   => 'Calculate Structural Fees',
			'cta_url'       => add_query_arg( array( 'service' => 'structural' ), $vpdl_calc_base_url ),
			'callout_title' => 'Direct Building Control Sign-Off',
			'callout_text'  => 'Calculation packages include dimensioned connection details, bearing lengths, and load run summaries ready for submission.',
			'dark_title'    => 'What is in Your Structural Pack?',
			'dark_text'     => 'Structural Calculation Report (30–50 pages) · General Arrangement (GA) Structural Layouts · Connection Detail Sheets · Padstone Schedule',
		),
	);
}

// 3. Dynamic Tariff Matrix Repeater.
$tariffs_list = array();
if ( ! empty( $vpdl_remote_services_data['tariffs'] ) && is_array( $vpdl_remote_services_data['tariffs'] ) ) {
	$tariffs_list = $vpdl_remote_services_data['tariffs'];
} else {
	$local_t = get_option( 'vpdl_web_srv_tariffs', array() );
	if ( is_array( $local_t ) && ! empty( $local_t ) ) {
		$tariffs_list = $local_t;
	}
}
if ( empty( $tariffs_list ) ) {
	$tariffs_list = array(
		array( 'name' => 'Structural Calculations', 'deliverable' => 'Individual beam/bearing or single wall removal', 'turnaround' => '3–5 Business Days', 'fee' => 'From £295 + VAT' ),
		array( 'name' => 'Full House Extension Engineering', 'deliverable' => 'Foundations, goalposts, steels, padstones, roof trimmers', 'turnaround' => '5–10 Business Days', 'fee' => 'From £650 + VAT' ),
		array( 'name' => 'Planning Submissions (Householder)', 'deliverable' => 'Full 2D CAD existing/proposed, DAS, location plans, LPA management', 'turnaround' => '2–3 Weeks', 'fee' => 'From £850 + VAT' ),
		array( 'name' => 'Class MA Prior Approval', 'deliverable' => 'Prior approval pack, transport statements, daylight checks', 'turnaround' => '3–4 Weeks', 'fee' => 'From £1,950 + VAT' ),
		array( 'name' => 'Party Wall Award (Single Wall)', 'deliverable' => 'Statutory notices, photographic schedule of condition, legal award', 'turnaround' => '2–4 Weeks', 'fee' => 'From £750 + VAT' ),
		array( 'name' => 'Combined Extension Package', 'deliverable' => 'Planning + Architectural BIM + Full Structural Engineering', 'turnaround' => '4–6 Weeks Complete', 'fee' => 'From £1,750 + VAT (Save up to 25%)' ),
	);
}

// 4. Dynamic FAQs Repeater.
$faqs_list = array();
if ( ! empty( $vpdl_remote_services_data['faqs'] ) && is_array( $vpdl_remote_services_data['faqs'] ) ) {
	$faqs_list = $vpdl_remote_services_data['faqs'];
} else {
	$local_f = get_option( 'vpdl_web_srv_faqs', array() );
	if ( is_array( $local_f ) && ! empty( $local_f ) ) {
		$faqs_list = $local_f;
	}
}
if ( empty( $faqs_list ) ) {
	$faqs_list = array(
		array( 'q' => 'Why should I bundle planning, architecture, and structural engineering under one practice?', 'a' => 'Traditional property projects hire separate architects and independent structural engineers, which often creates communication gaps and redesign delays. At VPDL, architects design alongside chartered structural engineers under one roof, streamlining Building Control clearance and saving up to 25% on combined consultant fees.' ),
		array( 'q' => 'How quickly can I get structural calculations for a load-bearing wall or extension?', 'a' => 'Standard turnaround for domestic alterations is typically 5 to 10 business days, including a full calculation booklet and dimensioned connection details.' ),
		array( 'q' => 'Do I need planning permission or can I use Permitted Development Rights?', 'a' => 'Many residential extensions, loft conversions, and commercial Class MA conversions fall under Permitted Development rights, though securing a Lawful Development Certificate (LDC) or Prior Approval is recommended to legally verify compliance.' ),
	);
}

// Build Dynamic Schema.org JSON-LD.
$schema_offers = array();
foreach ( $services_list as $s_row ) {
	$schema_offers[] = array(
		'@type'       => 'Offer',
		'itemOffered' => array(
			'@type' => 'Service',
			'name'  => (string) ( $s_row['title'] ?? '' ),
		),
	);
}

$schema_faqs = array();
foreach ( $faqs_list as $f_row ) {
	$schema_faqs[] = array(
		'@type'          => 'Question',
		'name'           => (string) ( $f_row['q'] ?? '' ),
		'acceptedAnswer' => array(
			'@type' => 'Answer',
			'text'  => (string) ( $f_row['a'] ?? '' ),
		),
	);
}

$vpdl_services_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => home_url( '/services#breadcrumb' ),
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => __( 'Practice', 'vpdl-theme' ), 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => __( 'Services Directory', 'vpdl-theme' ), 'item' => home_url( '/services' ) ),
			),
		),
		array(
			'@type'           => 'Service',
			'@id'             => home_url( '/services#catalog' ),
			'name'            => __( 'VPDL Multidisciplinary Planning, Architecture & Structural Engineering Services', 'vpdl-theme' ),
			'provider'        => array( '@type' => 'ProfessionalService', 'name' => 'Volume Planning and Developments Limited', 'url' => home_url( '/' ) ),
			'hasOfferCatalog' => array( '@type' => 'OfferCatalog', 'name' => __( 'Practice Disciplines', 'vpdl-theme' ), 'itemListElement' => $schema_offers ),
		),
		array(
			'@type'      => 'FAQPage',
			'@id'        => home_url( '/services#faq' ),
			'mainEntity' => $schema_faqs,
		),
	),
);

get_header();
?>

<!-- Schema.org JSON-LD Structured Data: Service Catalog + FAQPage + BreadcrumbList -->
<script type="application/ld+json">
<?php echo wp_json_encode( $vpdl_services_schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
</script>

<main id="vpdl-primary" class="vpdl-services-page-wrapper">

	<!-- 1. BREADCRUMB & HERO BACKDROP -->
	<div class="vpdl-services-top-backdrop">
		<div class="vpdl-breadcrumb-section">
			<div class="vpdl-container vpdl-breadcrumb-container">
				<nav class="vpdl-breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
							<polyline points="9 22 9 12 15 12 15 22"></polyline>
						</svg>
						<?php esc_html_e( 'Practice', 'vpdl-theme' ); ?>
					</a>
					<span class="vpdl-separator" aria-hidden="true">/</span>
					<span class="vpdl-current" aria-current="page"><?php esc_html_e( 'Services Directory', 'vpdl-theme' ); ?></span>
				</nav>
			</div>
		</div>

		<section class="vpdl-services-hero vpdl-centered-hero" id="vpdl-services-hero">
			<div class="vpdl-container vpdl-hero-container" data-reveal>
				<div class="vpdl-mono-tag"><?php echo esc_html( $hero_tag ); ?></div>
				<h1><?php echo wp_kses( $hero_title, array( 'span' => array( 'class' => array() ) ) ); ?></h1>
				<p class="vpdl-hero-lead"><?php echo esc_html( $hero_lead ); ?></p>
			</div>
		</section>
	</div>

	<!-- 2. VERTICAL TWO-COLUMN DESK -->
	<section class="vpdl-services-desk-section" id="vpdl-services-desk">
		<div class="vpdl-container">
			<div class="vpdl-services-desk-grid">

				<!-- LEFT SIDEBAR -->
				<aside class="vpdl-services-sidebar-col" id="vpdl-services-sidebar">
					<div class="vpdl-services-sidebar-sticky">
						<div class="vpdl-sidebar-desk-header">
							<span class="vpdl-sidebar-desk-title"><?php esc_html_e( 'Discipline Index', 'vpdl-theme' ); ?></span>
							<span class="vpdl-sidebar-desk-count"><?php printf( esc_html__( '%d Units', 'vpdl-theme' ), count( $services_list ) ); ?></span>
						</div>

						<nav class="vpdl-services-vtab-nav" role="tablist" aria-label="<?php esc_attr_e( 'Services Disciplines', 'vpdl-theme' ); ?>">
							<?php foreach ( $services_list as $idx => $srv ) : ?>
								<?php $s_slug = ! empty( $srv['slug'] ) ? sanitize_key( (string) $srv['slug'] ) : 'service-' . $idx; ?>
								<button type="button" class="vpdl-vtab-btn <?php echo ( 0 === $idx ) ? 'vpdl-is-active' : ''; ?>" data-tab="<?php echo esc_attr( $s_slug ); ?>" role="tab" aria-selected="<?php echo ( 0 === $idx ) ? 'true' : 'false'; ?>" aria-controls="vpdlPanel-<?php echo esc_attr( $s_slug ); ?>">
									<span class="vpdl-vtab-num"><?php echo esc_html( (string) ( $srv['number'] ?? sprintf( '%02d', $idx + 1 ) ) ); ?></span>
									<span class="vpdl-vtab-text">
										<strong><?php echo esc_html( (string) ( $srv['nav_title'] ?? $srv['title'] ?? '' ) ); ?></strong>
										<?php if ( ! empty( $srv['nav_subtitle'] ) ) : ?>
											<small><?php echo esc_html( (string) $srv['nav_subtitle'] ); ?></small>
										<?php endif; ?>
									</span>
									<span class="vpdl-vtab-arrow" aria-hidden="true">→</span>
								</button>
							<?php endforeach; ?>
						</nav>

						<div class="vpdl-sidebar-help-box">
							<small><?php esc_html_e( 'Need multi-stage packaging?', 'vpdl-theme' ); ?></small>
							<strong><?php esc_html_e( 'Direct Engineering Desk', 'vpdl-theme' ); ?></strong>
							<a href="<?php echo esc_url( $vpdl_phone_link ); ?>"><?php echo esc_html( $vpdl_phone_display ); ?></a>
							<span class="vpdl-operating-hours"><?php echo esc_html( $vpdl_hours ); ?></span>
						</div>
					</div>
				</aside>

				<!-- RIGHT COLUMN -->
				<div class="vpdl-services-content-col" id="vpdl-services-content">
					<div class="vpdl-tab-content-area">
						<?php foreach ( $services_list as $idx => $srv ) : ?>
							<?php
							$s_slug  = ! empty( $srv['slug'] ) ? sanitize_key( (string) $srv['slug'] ) : 'service-' . $idx;
							$cta_url = ! empty( $srv['cta_url'] ) ? (string) $srv['cta_url'] : add_query_arg( array( 'service' => $s_slug ), $vpdl_calc_base_url );
							?>
							<article class="vpdl-tab-panel <?php echo ( 0 === $idx ) ? 'vpdl-is-active' : ''; ?>" id="vpdlPanel-<?php echo esc_attr( $s_slug ); ?>" role="tabpanel">
								<div class="vpdl-panel-inner-grid">
									<div class="vpdl-tab-copy">
										<?php if ( ! empty( $srv['kicker'] ) ) : ?>
											<span class="vpdl-tab-kicker"><?php echo esc_html( (string) $srv['kicker'] ); ?></span>
										<?php endif; ?>
										<h2><?php echo esc_html( (string) ( $srv['title'] ?? '' ) ); ?></h2>
										<?php if ( ! empty( $srv['lead_text'] ) ) : ?>
											<p class="vpdl-lead-text"><?php echo esc_html( (string) $srv['lead_text'] ); ?></p>
										<?php endif; ?>

										<?php if ( ! empty( $srv['deliverables'] ) && is_array( $srv['deliverables'] ) ) : ?>
											<div class="vpdl-service-detail-block">
												<h3><?php esc_html_e( 'Core Deliverables & Statutory Applications', 'vpdl-theme' ); ?></h3>
												<ul class="vpdl-tab-feature-list">
													<?php foreach ( $srv['deliverables'] as $dv ) : ?>
														<li><?php echo esc_html( (string) $dv ); ?></li>
													<?php endforeach; ?>
												</ul>
											</div>
										<?php endif; ?>

										<?php if ( ! empty( $srv['steps'] ) && is_array( $srv['steps'] ) ) : ?>
											<div class="vpdl-service-detail-block">
												<h3><?php esc_html_e( 'Workflow & Milestones', 'vpdl-theme' ); ?></h3>
												<ol class="vpdl-tab-step-list">
													<?php foreach ( $srv['steps'] as $st ) : ?>
														<li>
															<strong><?php echo esc_html( (string) ( $st['title'] ?? '' ) ); ?></strong>
															<span><?php echo esc_html( (string) ( $st['desc'] ?? '' ) ); ?></span>
														</li>
													<?php endforeach; ?>
												</ol>
											</div>
										<?php endif; ?>

										<?php if ( ! empty( $srv['matrix_rows'] ) && is_array( $srv['matrix_rows'] ) ) : ?>
											<div class="vpdl-service-detail-block">
												<?php if ( ! empty( $srv['matrix_title'] ) ) : ?>
													<h3><?php echo esc_html( (string) $srv['matrix_title'] ); ?></h3>
												<?php endif; ?>
												<div class="vpdl-specs-table-wrapper">
													<table class="vpdl-specs-table">
														<thead>
															<tr>
																<th><?php esc_html_e( 'Item / Type', 'vpdl-theme' ); ?></th>
																<th><?php esc_html_e( 'Standard / Target', 'vpdl-theme' ); ?></th>
																<th><?php esc_html_e( 'Reference / Detail', 'vpdl-theme' ); ?></th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ( $srv['matrix_rows'] as $mx ) : ?>
																<tr>
																	<td><?php echo esc_html( (string) ( $mx['col1'] ?? '' ) ); ?></td>
																	<td><?php echo esc_html( (string) ( $mx['col2'] ?? '' ) ); ?></td>
																	<td><?php echo esc_html( (string) ( $mx['col3'] ?? '' ) ); ?></td>
																</tr>
															<?php endforeach; ?>
														</tbody>
													</table>
												</div>
											</div>
										<?php endif; ?>

										<div class="vpdl-service-metrics-row">
											<?php if ( ! empty( $srv['metric_1_val'] ) ) : ?>
												<div class="vpdl-metric-cell">
													<strong><?php echo esc_html( (string) ( $srv['metric_1_lbl'] ?? '' ) ); ?></strong>
													<span><?php echo esc_html( (string) $srv['metric_1_val'] ); ?></span>
												</div>
											<?php endif; ?>
											<?php if ( ! empty( $srv['metric_2_val'] ) ) : ?>
												<div class="vpdl-metric-cell">
													<strong><?php echo esc_html( (string) ( $srv['metric_2_lbl'] ?? '' ) ); ?></strong>
													<span><?php echo esc_html( (string) $srv['metric_2_val'] ); ?></span>
												</div>
											<?php endif; ?>
											<?php if ( ! empty( $srv['metric_3_val'] ) ) : ?>
												<div class="vpdl-metric-cell">
													<strong><?php echo esc_html( (string) ( $srv['metric_3_lbl'] ?? '' ) ); ?></strong>
													<span><?php echo esc_html( (string) $srv['metric_3_val'] ); ?></span>
												</div>
											<?php endif; ?>
										</div>

										<div class="vpdl-tab-actions">
											<a class="vpdl-btn-calc-fast" href="<?php echo esc_url( $cta_url ); ?>">
												<span><?php echo esc_html( ! empty( $srv['cta_primary'] ) ? (string) $srv['cta_primary'] : __( 'Calculate Fees', 'vpdl-theme' ) ); ?></span>
												<span class="vpdl-calc-pill-time"><?php esc_html_e( '60s', 'vpdl-theme' ); ?></span>
												<i aria-hidden="true">↗</i>
											</a>
											<a class="vpdl-btn-ghost-dark" href="<?php echo esc_url( $vpdl_consult_url ); ?>"><?php esc_html_e( 'Book Consultation', 'vpdl-theme' ); ?></a>
										</div>
									</div>

									<div class="vpdl-tab-visual-column">
										<?php if ( ! empty( $srv['image_url'] ) ) : ?>
											<div class="vpdl-tab-visual">
												<img src="<?php echo esc_url( (string) $srv['image_url'] ); ?>" alt="<?php echo esc_attr( (string) ( $srv['title'] ?? '' ) ); ?>" width="1000" height="750" loading="lazy" decoding="async">
											</div>
										<?php endif; ?>
										<?php if ( ! empty( $srv['callout_title'] ) || ! empty( $srv['callout_text'] ) ) : ?>
											<div class="vpdl-callout-card">
												<h4><?php echo esc_html( (string) ( $srv['callout_title'] ?? '' ) ); ?></h4>
												<p><?php echo esc_html( (string) ( $srv['callout_text'] ?? '' ) ); ?></p>
											</div>
										<?php endif; ?>
										<?php if ( ! empty( $srv['dark_title'] ) || ! empty( $srv['dark_text'] ) ) : ?>
											<div class="vpdl-callout-card vpdl-callout-card-dark">
												<h4><?php echo esc_html( (string) ( $srv['dark_title'] ?? '' ) ); ?></h4>
												<p><?php echo esc_html( (string) ( $srv['dark_text'] ?? '' ) ); ?></p>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- 3. TARIFF MATRIX -->
	<section class="vpdl-services-tariffs-zone" id="vpdl-services-tariffs">
		<div class="vpdl-container">
			<div class="vpdl-section-head-centered" data-reveal>
				<div class="vpdl-mono-tag"><?php esc_html_e( 'Pricing Transparency', 'vpdl-theme' ); ?></div>
				<h2><?php echo wp_kses( __( 'INDICATIVE PROFESSIONAL <span class="vpdl-text-brand-red">FEES &amp; TIMEFRAMES.</span>', 'vpdl-theme' ), array( 'span' => array( 'class' => array() ) ) ); ?></h2>
				<p><?php esc_html_e( 'Transparent fee structures for individual professional disciplines and integrated multi-stage project packages across our regional service hubs.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="vpdl-tariff-matrix-card" data-reveal>
				<div class="vpdl-specs-table-wrapper">
					<table class="vpdl-specs-table vpdl-tariff-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Service Discipline', 'vpdl-theme' ); ?></th>
								<th><?php esc_html_e( 'Standard Deliverable Pack', 'vpdl-theme' ); ?></th>
								<th><?php esc_html_e( 'Average Turnaround', 'vpdl-theme' ); ?></th>
								<th><?php esc_html_e( 'Fee Baseline', 'vpdl-theme' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $tariffs_list as $tf ) : ?>
								<tr>
									<td><strong><?php echo esc_html( (string) ( $tf['name'] ?? '' ) ); ?></strong></td>
									<td><?php echo esc_html( (string) ( $tf['deliverable'] ?? '' ) ); ?></td>
									<td><?php echo esc_html( (string) ( $tf['turnaround'] ?? '' ) ); ?></td>
									<td><?php echo esc_html( (string) ( $tf['fee'] ?? '' ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<div class="vpdl-tariff-card-foot">
					<small><?php esc_html_e( '* All fees are indicative and vary by site complexity, boundary conditions, and LPA statutory requirements. Use our 60-second estimator for a tailored quote.', 'vpdl-theme' ); ?></small>
					<a class="vpdl-btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_base_url ); ?>">
						<span><?php esc_html_e( 'Calculate Your Project', 'vpdl-theme' ); ?></span>
						<span class="vpdl-calc-pill-time"><?php esc_html_e( 'Live', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. FAQ SECTION -->
	<section class="vpdl-services-faq-section" id="vpdl-services-faq">
		<div class="vpdl-container">
			<div class="vpdl-section-head-centered" data-reveal>
				<div class="vpdl-mono-tag"><?php esc_html_e( 'Technical Answers', 'vpdl-theme' ); ?></div>
				<h2><?php echo wp_kses( __( 'FREQUENTLY ASKED <span class="vpdl-text-brand-red">QUESTIONS.</span>', 'vpdl-theme' ), array( 'span' => array( 'class' => array() ) ) ); ?></h2>
				<p><?php esc_html_e( 'Clear, direct answers regarding statutory approvals, structural engineering sign-offs, and multidisciplinary delivery.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="vpdl-faq-accordion-grid" data-reveal>
				<?php foreach ( $faqs_list as $fq ) : ?>
					<details class="vpdl-faq-item">
						<summary><?php echo esc_html( (string) ( $fq['q'] ?? '' ) ); ?></summary>
						<p><?php echo esc_html( (string) ( $fq['a'] ?? '' ) ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 5. INTER-SECTION CTA BANNER -->
	<section class="vpdl-inter-section-cta-zone vpdl-services-bottom-cta" id="vpdl-services-bottom-cta">
		<div class="vpdl-container">
			<div class="vpdl-inter-cta-banner" data-reveal>
				<div class="vpdl-inter-cta-copy">
					<div class="vpdl-mono-tag vpdl-mb-8"><?php esc_html_e( 'Need Multiple Disciplines?', 'vpdl-theme' ); ?></div>
					<h3><?php esc_html_e( 'INTEGRATED MULTI-STAGE PACKAGES', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Bundling architectural design, structural calculations, and planning permissions under one practice typically saves up to 25% on consultant fees and reduces cross-discipline discrepancies.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-inter-cta-actions">
					<a class="vpdl-btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_base_url ); ?>">
						<span><?php esc_html_e( 'Calculate in 60s', 'vpdl-theme' ); ?></span>
						<span class="vpdl-calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
					<a class="vpdl-btn-ghost-dark" href="<?php echo esc_url( $vpdl_phone_link ); ?>">
						<?php printf( esc_html__( 'Call %s', 'vpdl-theme' ), esc_html( $vpdl_phone_display ) ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>