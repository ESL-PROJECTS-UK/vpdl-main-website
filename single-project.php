<?php
/**
 * Template Name: Single Project Case Study
 * Template Post Type: page
 *
 * Technical multidisciplinary presentation featuring Before/After interactive slider,
 * engineering metrics, tabbed scope breakdown, responsive sidebar, and full-screen lightbox.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// 1. Default Technical Project Registry (Fallback).
$default_projects = array(
	'bentry-road'     => array(
		'title'         => 'House Extension & Garden Integration',
		'scheme_type'   => 'Residential Extension & Structural Remodeling',
		'location'      => 'Bentry Road, UK',
		'riba_stage'    => 'RIBA Stage 4 · Building Control Sign-Off',
		'lpa'           => 'London Borough Planning Authority',
		'duration'      => '14 Weeks (Design, Calculations & Sign-Off)',
		'area_uplift'   => '+60% Usable Footprint',
		'steel_tonnage' => '2.4 Tonnes Structural Steel',
		'compliance'    => 'Approved Docs A, B & L Cleared',
		'disciplines'   => array( 'Town Planning', '3D Architectural Modeling', 'Structural Engineering', 'Building Control Liaison' ),
		'hero_img'      => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1800&q=80',
		'before_img'    => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1200&q=80',
		'after_img'     => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
		'summary'       => 'A complete ground-floor transformation reconfiguring a restricted 500 sq ft rear footprint into an expansive 800 sq ft open-plan living hub with bespoke floor-to-ceiling structural glazed apertures.',
		'challenge'     => 'The existing loadbearing masonry rear elevation and an unsupported internal chimney breast restricted spatial flow. The client required removing 7.2 meters of internal brickwork without intrusive columns breaking sightlines.',
		'solution'      => 'VPDL engineered an integrated structural steel goalpost frame using twin universal beams (UB) connected with full-depth web moment plates, dispersing point loads onto bespoke C35 reinforced concrete padstones.',
		'deliverables'  => array(
			'planning'     => array(
				'title'  => 'Statutory Planning & Permitted Development',
				'points' => array(
					'Lawful Development Certificate (LDC) application prepared and submitted with zero LPA pushback.',
					'Permitted development rights audited against Article 4 boundary constraints.',
					'Full party wall notices served under Sections 2 & 6 of the Party Wall etc. Act 1996.',
				),
			),
			'architecture' => array(
				'title'  => 'Architectural BIM & Spatial Detailing',
				'points' => array(
					'High-density 3D Revit digital twin coordinating mechanical ducts with ceiling joist heights.',
					'Sun-path daylight calculations optimizing roof lantern orientation.',
					'Bespoke flush-threshold detailing ensuring zero trip hazard between living zone and terrace.',
				),
			),
			'structural'   => array(
				'title'  => 'Structural Calculations & Eurocode Verification',
				'points' => array(
					'Eurocode 3 structural steel design with deflection limits restricted to span/360.',
					'Foundation trial pit assessments and soil bearing capacity sign-off (150 kN/m²).',
					'Padstone bearing calculations avoiding localized masonry crushing under point loads.',
				),
			),
		),
		'gallery'       => array(
			array(
				'img' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Completed Rear Elevation & Terrace Integration',
			),
			array(
				'img' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Moment Connection & Universal Steel Beam Audit',
			),
			array(
				'img' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Approved Stage 4 Construction Blueprint Pack',
			),
			array(
				'img' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Substructure Ground Bearing & Trench Sign-Off',
			),
		),
	),
	'hayes-fitout'    => array(
		'title'         => 'Office Fit-Out Design & Extension',
		'scheme_type'   => 'Commercial Fit-Out & Spatial Reconfiguration',
		'location'      => 'Hayes, Greater London, UK',
		'riba_stage'    => 'RIBA Stage 5 · Practical Completion',
		'lpa'           => 'London Borough of Hillingdon',
		'duration'      => '18 Weeks',
		'area_uplift'   => '140+ Workstations Added',
		'steel_tonnage' => 'Reinforced Plant Risers',
		'compliance'    => 'Part B (Fire) & Part M (DDA)',
		'disciplines'   => array( 'Space Planning', 'Structural Alterations', 'Fire Strategy', 'JCT Contract Admin' ),
		'hero_img'      => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1800&q=80',
		'before_img'    => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1200&q=80',
		'after_img'     => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
		'summary'       => 'Corporate headquarters overhaul converting cellular partitions into high-density agile zones, board meeting pods, and certified fire escape circulation corridors.',
		'challenge'     => 'Balancing high-density open-plan layout demands while adhering to travel distance safety regulations under Approved Document B and acoustic separation thresholds.',
		'solution'      => 'Implemented acoustic glass partitions with structural steel trimmers supporting heavier plant equipment on upper levels, fully administered under JCT Minor Works.',
		'deliverables'  => array(
			'planning'     => array(
				'title'  => 'Statutory Compliance & Building Notice',
				'points' => array(
					'Approved Document B compliance with 30-minute fire compartmentation partitions.',
					'DDA accessibility clearance and step-free disabled access verification.',
					'Landlord license-for-alterations (LTA) structural approval pack.',
				),
			),
			'architecture' => array(
				'title'  => 'Acoustic & Interior Architecture',
				'points' => array(
					'48dB acoustic sound attenuation between executive suites and open bullpens.',
					'Integrated mechanical ventilation heat recovery (MVHR) ceiling coffer design.',
					'Ergonomic workstation density mapping maximizing natural light penetration.',
				),
			),
			'structural'   => array(
				'title'  => 'Structural Modifications',
				'points' => array(
					'Roof plant load-distribution grillages for industrial chiller units.',
					'Floor core penetration checks for M&E riser additions.',
					'Lintel replacement for widened structural emergency exit openings.',
				),
			),
		),
		'gallery'       => array(
			array(
				'img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Executive Boardroom & Acoustic Glazing',
			),
			array(
				'img' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Facade & Entrance Circulation Hub',
			),
			array(
				'img' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'On-Site Milestone Sign-Off & Inspection',
			),
		),
	),
	'johor-warehouse' => array(
		'title'         => 'Major Industrial Logistics Complex',
		'scheme_type'   => 'Industrial Infrastructure & Civil Design',
		'location'      => 'Johor, Malaysia',
		'riba_stage'    => 'RIBA Stages 2–4 · Masterplanning',
		'lpa'           => 'Regional Development Authority',
		'duration'      => '28 Weeks',
		'area_uplift'   => '120,000 sq ft Logistics Capacity',
		'steel_tonnage' => '140 Tonnes Portal Frame',
		'compliance'    => 'Heavy Civil 45 kN/m² Rated',
		'disciplines'   => array( 'Portal Frame Design', 'Geotechnical Engineering', 'Heavy Apron Civil Design' ),
		'hero_img'      => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1800&q=80',
		'before_img'    => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1200&q=80',
		'after_img'     => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
		'summary'       => 'State-of-the-art 34-meter clear-span portal frame distribution warehouse incorporating high-bay automated racking and dual-storey operational administration suites.',
		'challenge'     => 'Variable alluvial soil with high water table posing high differential settlement risks under 45 kN/m² dynamic floor loads.',
		'solution'      => 'Engineered driven precast displacement piles tied directly with continuous ground tie beams and steel-fiber reinforced floor slabs with saw-cut movement joints.',
		'deliverables'  => array(
			'planning'     => array(
				'title'  => 'Civil Masterplanning & Traffic Flow',
				'points' => array(
					'HGV turning circle modeling ensuring seamless articulated truck turnaround.',
					'Surface water attenuation ponds calculated for 1-in-100 year storm events.',
					'Industrial boundary zoning and environmental acoustic mitigation buffers.',
				),
			),
			'architecture' => array(
				'title'  => 'Industrial Spatial Planning',
				'points' => array(
					'6 high-dock levelers with automated inflatable shelter seals.',
					'Cantilevered canopy design for weather-protected external staging.',
					'Natural smoke and heat exhaust ventilation (SHEV) roof lights.',
				),
			),
			'structural'   => array(
				'title'  => 'Portal Frame Structural Calculations',
				'points' => array(
					'34-meter clear span tapered portal rafters with haunch reinforcements.',
					'Dynamic wind uplift calculations and horizontal roof-bracing diaphragm.',
					'Steel-fiber concrete slab calculation checking punch-shear under forklift wheel loads.',
				),
			),
		),
		'gallery'       => array(
			array(
				'img' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Main Logistics Clear Span & Racking Layout',
			),
			array(
				'img' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Steel Haunch & Column Base Plate Detail',
			),
			array(
				'img' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1200&q=80',
				'cap' => 'Substructure Piling & Tie Beam Reinforcement',
			),
		),
	),
);

// 2. Fetch live projects from Pulse API (or local option fallback) & merge with defaults.
$remote_projects_raw = array();
if ( function_exists( 'planning_vpdl_fetch_pulse_data' ) ) {
	$remote = planning_vpdl_fetch_pulse_data(
		'/pulse-data',
		array(
			'resource' => 'projects',
			'limit'    => 100,
		),
		300
	);
	if ( ! is_wp_error( $remote ) && is_array( $remote ) ) {
		if ( ! empty( $remote['projects_data']['projects'] ) && is_array( $remote['projects_data']['projects'] ) ) {
			$remote_projects_raw = $remote['projects_data']['projects'];
		} elseif ( ! empty( $remote['projects'] ) && is_array( $remote['projects'] ) ) {
			$remote_projects_raw = $remote['projects'];
		}
	}
}

if ( empty( $remote_projects_raw ) ) {
	$local_opt = get_option( 'vpdl_web_projects_list', array() );
	if ( is_array( $local_opt ) && ! empty( $local_opt ) ) {
		$remote_projects_raw = $local_opt;
	}
}

$projects = $default_projects;
foreach ( $remote_projects_raw as $row ) {
	if ( ! is_array( $row ) ) {
		continue;
	}
	$slug = ! empty( $row['slug'] ) ? sanitize_key( (string) $row['slug'] ) : '';
	if ( '' === $slug ) {
		continue;
	}
	$base = isset( $projects[ $slug ] ) ? $projects[ $slug ] : array(
		'title'         => '',
		'scheme_type'   => 'Multidisciplinary Project',
		'location'      => 'United Kingdom',
		'riba_stage'    => 'RIBA Stage 4',
		'lpa'           => 'Local Planning Authority',
		'duration'      => '12–16 Weeks',
		'area_uplift'   => '',
		'steel_tonnage' => 'Eurocode Structural Pack',
		'compliance'    => 'Building Control Cleared',
		'disciplines'   => array( 'Town Planning', 'Architecture', 'Structural Engineering' ),
		'hero_img'      => '',
		'before_img'    => '',
		'after_img'     => '',
		'summary'       => '',
		'challenge'     => '',
		'solution'      => '',
		'deliverables'  => array(
			'planning'     => array( 'title' => 'Statutory Planning', 'points' => array() ),
			'architecture' => array( 'title' => 'Architecture & BIM', 'points' => array() ),
			'structural'   => array( 'title' => 'Structural Engineering', 'points' => array() ),
		),
		'gallery'       => array(),
	);

	$img = ! empty( $row['image_url'] ) ? (string) $row['image_url'] : (string) ( $base['hero_img'] ?? '' );

	$projects[ $slug ] = array_merge(
		$base,
		array(
			'title'       => ! empty( $row['title'] ) ? (string) $row['title'] : $base['title'],
			'scheme_type' => ! empty( $row['badge'] ) ? (string) $row['badge'] : $base['scheme_type'],
			'location'    => ! empty( $row['location'] ) ? (string) $row['location'] : $base['location'],
			'riba_stage'  => ! empty( $row['discipline'] ) ? (string) $row['discipline'] : $base['riba_stage'],
			'area_uplift' => ! empty( $row['uplift'] ) ? (string) $row['uplift'] : $base['area_uplift'],
			'summary'     => ! empty( $row['short_desc'] ) ? (string) $row['short_desc'] : $base['summary'],
			'hero_img'    => $img,
			'after_img'   => ! empty( $base['after_img'] ) ? $base['after_img'] : $img,
			'before_img'  => ! empty( $base['before_img'] ) ? $base['before_img'] : $img,
		)
	);
}

// 3. Dynamic Router / Fallback Handler.
$requested_id = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : 'bentry-road';
$project_id   = array_key_exists( $requested_id, $projects ) ? $requested_id : array_key_first( $projects );
$p            = $projects[ $project_id ];

$vpdl_phone_display = '+44 (0) 3333 44 5807';
$vpdl_phone_link    = 'tel:+443333445807';
$vpdl_projects_url  = home_url( '/projects' );
$vpdl_calc_url      = home_url( '/quote-calculator' );
$vpdl_consult_url   = home_url( '/consultation' );

get_header();
?>

<main class="single-project-wrapper">

	<!-- =========================================================
	     1. ARCHITECTURAL HERO BANNER
	     ========================================================= -->
	<header class="project-hero-deck">
		<div class="container">
			<nav class="breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Practice', 'vpdl-theme' ); ?></a>
				<span class="separator" aria-hidden="true">/</span>
				<a href="<?php echo esc_url( $vpdl_projects_url ); ?>"><?php esc_html_e( 'Projects', 'vpdl-theme' ); ?></a>
				<span class="separator" aria-hidden="true">/</span>
				<span class="current" aria-current="page"><?php echo esc_html( $p['title'] ); ?></span>
			</nav>

			<div class="project-title-area" data-reveal>
				<div class="project-badges-row">
					<span class="badge-red"><?php echo esc_html( $p['scheme_type'] ); ?></span>
					<span class="badge-subtle"><?php echo esc_html( $p['riba_stage'] ); ?></span>
					<span class="badge-subtle"><?php esc_html_e( 'Verified Delivery', 'vpdl-theme' ); ?></span>
				</div>
				<h1><?php echo esc_html( $p['title'] ); ?></h1>
				<p class="project-standfirst"><?php echo esc_html( $p['summary'] ); ?></p>
			</div>

			<!-- Quick Metrics Ribbon -->
			<div class="project-metrics-grid" data-reveal>
				<div class="p-metric-cell">
					<small><?php esc_html_e( 'Spatial Transformation', 'vpdl-theme' ); ?></small>
					<strong><?php echo esc_html( $p['area_uplift'] ); ?></strong>
				</div>
				<div class="p-metric-cell">
					<small><?php esc_html_e( 'Structural Specification', 'vpdl-theme' ); ?></small>
					<strong><?php echo esc_html( $p['steel_tonnage'] ); ?></strong>
				</div>
				<div class="p-metric-cell">
					<small><?php esc_html_e( 'Statutory Clearance', 'vpdl-theme' ); ?></small>
					<strong><?php echo esc_html( $p['compliance'] ); ?></strong>
				</div>
				<div class="p-metric-cell">
					<small><?php esc_html_e( 'Location & Hub', 'vpdl-theme' ); ?></small>
					<strong class="text-brand-red"><?php echo esc_html( $p['location'] ); ?></strong>
				</div>
			</div>
		</div>
	</header>

	<!-- =========================================================
	     02. INTERACTIVE BEFORE / AFTER SLIDER
	     ========================================================= -->
	<?php if ( ! empty( $p['before_img'] ) && ! empty( $p['after_img'] ) ) : ?>
		<section class="container project-ba-section">
			<div class="slider-wrapper-deck" data-reveal>
				<div class="slider-head">
					<div>
						<span class="project-kicker"><?php esc_html_e( 'Interactive Project Verification', 'vpdl-theme' ); ?></span>
						<h3><?php esc_html_e( 'TRANSFORMATION: PRE-EXISTING VS. COMPLETED', 'vpdl-theme' ); ?></h3>
					</div>
					<small class="slider-instruction"><?php esc_html_e( '◀ Drag the slider to compare before & after ▶', 'vpdl-theme' ); ?></small>
				</div>

				<div class="ba-slider-container" id="baSlider">
					<!-- After Image (Base) -->
					<img class="ba-img ba-after" src="<?php echo esc_url( $p['after_img'] ); ?>" alt="<?php esc_attr_e( 'After Completion', 'vpdl-theme' ); ?>" loading="eager">
					<span class="ba-badge ba-badge-after"><?php esc_html_e( 'Completed Works', 'vpdl-theme' ); ?></span>

					<!-- Before Image (Clipped Overlay) -->
					<div class="ba-before-wrapper" id="baBeforeWrapper">
						<img class="ba-img ba-before" src="<?php echo esc_url( $p['before_img'] ); ?>" alt="<?php esc_attr_e( 'Pre-existing Site Condition', 'vpdl-theme' ); ?>" loading="eager">
						<span class="ba-badge ba-badge-before"><?php esc_html_e( 'Pre-Existing Condition', 'vpdl-theme' ); ?></span>
					</div>

					<!-- Slider Handle -->
					<div class="ba-handle" id="baHandle" aria-hidden="true">
						<div class="ba-handle-line"></div>
						<div class="ba-handle-button">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" focusable="false"><polyline points="15 18 9 12 15 6"></polyline></svg>
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" focusable="false"><polyline points="9 18 15 12 9 6"></polyline></svg>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- =========================================================
	     03. TECHNICAL CASE STUDY NARRATIVE & TABS
	     ========================================================= -->
	<section class="container project-detail-section">
		<div class="project-grid-layout">

			<!-- Main Content Column -->
			<div class="project-main-column">
				<?php if ( ! empty( $p['challenge'] ) ) : ?>
					<div class="narrative-card" data-reveal>
						<div class="card-icon-kicker">
							<span class="num-chip">01</span>
							<h3><?php esc_html_e( 'THE STRUCTURAL & SPATIAL CHALLENGE', 'vpdl-theme' ); ?></h3>
						</div>
						<p><?php echo esc_html( $p['challenge'] ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $p['solution'] ) ) : ?>
					<div class="narrative-card solution-border" data-reveal>
						<div class="card-icon-kicker">
							<span class="num-chip num-chip-accent">02</span>
							<h3><?php esc_html_e( 'THE VPDL ENGINEERED SOLUTION', 'vpdl-theme' ); ?></h3>
						</div>
						<p><?php echo esc_html( $p['solution'] ); ?></p>
					</div>
				<?php endif; ?>

				<!-- Interactive Deliverable Tabs -->
				<div class="deliverable-tabs-deck" data-reveal>
					<div class="d-tabs-nav" role="tablist" aria-label="<?php esc_attr_e( 'Project Deliverables', 'vpdl-theme' ); ?>">
						<button type="button" class="d-tab-btn active" data-target="d-tab-planning" role="tab" aria-selected="true"><?php esc_html_e( 'Planning (PDM)', 'vpdl-theme' ); ?></button>
						<button type="button" class="d-tab-btn" data-target="d-tab-architecture" role="tab" aria-selected="false"><?php esc_html_e( 'Architecture & BIM', 'vpdl-theme' ); ?></button>
						<button type="button" class="d-tab-btn" data-target="d-tab-structural" role="tab" aria-selected="false"><?php esc_html_e( 'Structural (SDM)', 'vpdl-theme' ); ?></button>
					</div>

					<div class="d-tab-body">
						<div class="d-tab-panel active" id="d-tab-planning" role="tabpanel">
							<h4><?php echo esc_html( $p['deliverables']['planning']['title'] ?? '' ); ?></h4>
							<ul class="d-checklist">
								<?php foreach ( (array) ( $p['deliverables']['planning']['points'] ?? array() ) as $pt ) : ?>
									<li>
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
										<span><?php echo esc_html( $pt ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>

						<div class="d-tab-panel" id="d-tab-architecture" role="tabpanel">
							<h4><?php echo esc_html( $p['deliverables']['architecture']['title'] ?? '' ); ?></h4>
							<ul class="d-checklist">
								<?php foreach ( (array) ( $p['deliverables']['architecture']['points'] ?? array() ) as $pt ) : ?>
									<li>
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
										<span><?php echo esc_html( $pt ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>

						<div class="d-tab-panel" id="d-tab-structural" role="tabpanel">
							<h4><?php echo esc_html( $p['deliverables']['structural']['title'] ?? '' ); ?></h4>
							<ul class="d-checklist">
								<?php foreach ( (array) ( $p['deliverables']['structural']['points'] ?? array() ) as $pt ) : ?>
									<li>
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--vpdl-red)" stroke-width="2.5" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
										<span><?php echo esc_html( $pt ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<!-- Sticky Technical Sidebar -->
			<aside class="project-sidebar-column">
				<div class="sidebar-sticky-box" data-reveal>
					<div class="blueprint-stamp"><?php esc_html_e( 'VPDL / APPROVED SCHEME', 'vpdl-theme' ); ?></div>
					<h3><?php esc_html_e( 'Need a Similar Project Delivered?', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Our integrated team resolves architectural design, statutory planning permissions, and structural calculations under one contract.', 'vpdl-theme' ); ?></p>

					<div class="sidebar-meta-list">
						<div class="s-meta-row">
							<span><?php esc_html_e( 'Authority', 'vpdl-theme' ); ?></span>
							<strong><?php echo esc_html( $p['lpa'] ); ?></strong>
						</div>
						<div class="s-meta-row">
							<span><?php esc_html_e( 'Lead Time', 'vpdl-theme' ); ?></span>
							<strong><?php echo esc_html( $p['duration'] ); ?></strong>
						</div>
						<div class="s-meta-row">
							<span><?php esc_html_e( 'Delivery Scope', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'RIBA Stages 0–4+', 'vpdl-theme' ); ?></strong>
						</div>
					</div>

					<div class="sidebar-action-group">
						<a class="btn-calc-fast w-100" href="<?php echo esc_url( $vpdl_calc_url ); ?>">
							<span><?php esc_html_e( 'Calculate Project in 60s', 'vpdl-theme' ); ?></span>
							<span class="calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
							<i aria-hidden="true">↗</i>
						</a>
						<a class="btn-ghost-dark w-100" href="<?php echo esc_url( $vpdl_consult_url ); ?>">
							<span><?php esc_html_e( 'Book Feasibility Consultation', 'vpdl-theme' ); ?></span>
							<i aria-hidden="true">→</i>
						</a>
					</div>

					<div class="desk-direct-contact">
						<small><?php esc_html_e( 'Direct Principal Engineering Desk:', 'vpdl-theme' ); ?></small>
						<a href="<?php echo esc_url( $vpdl_phone_link ); ?>"><?php echo esc_html( $vpdl_phone_display ); ?></a>
					</div>
				</div>
			</aside>

		</div>
	</section>

	<!-- =========================================================
	     04. TECHNICAL SCHEME GALLERY WITH LIGHTBOX ZOOM
	     ========================================================= -->
	<?php if ( ! empty( $p['gallery'] ) ) : ?>
		<section class="gallery-light-deck">
			<div class="container">
				<div class="section-head-centered" data-reveal>
					<div class="mono-tag"><?php esc_html_e( 'Drawing & Milestone Archive', 'vpdl-theme' ); ?></div>
					<h2><?php esc_html_e( 'VERIFIED STAGE PHOTOGRAPHY & PLANS', 'vpdl-theme' ); ?></h2>
					<p><?php esc_html_e( 'Click any technical plate below to inspect drawings, structural node details, and verified on-site milestone audits.', 'vpdl-theme' ); ?></p>
				</div>

				<div class="lightbox-gallery-grid" data-reveal>
					<?php foreach ( $p['gallery'] as $g_item ) : ?>
						<figure class="gallery-photo-card" data-lightbox-src="<?php echo esc_url( $g_item['img'] ); ?>" data-lightbox-caption="<?php echo esc_attr( $g_item['cap'] ); ?>">
							<button type="button" class="gallery-photo-trigger" aria-label="<?php echo esc_attr( $g_item['cap'] ); ?>">
								<img src="<?php echo esc_url( $g_item['img'] ); ?>" alt="<?php echo esc_attr( $g_item['cap'] ); ?>" loading="lazy">
								<span class="gallery-hover-overlay">
									<span class="zoom-icon" aria-hidden="true">⤢</span>
									<strong><?php echo esc_html( $g_item['cap'] ); ?></strong>
								</span>
							</button>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- =========================================================
	     05. RELATED SCHEMES CAROUSEL
	     ========================================================= -->
	<section class="container related-schemes-section">
		<div class="related-strip-head" data-reveal>
			<div>
				<span class="project-kicker"><?php esc_html_e( 'Cross-Disciplinary Portfolio', 'vpdl-theme' ); ?></span>
				<h3 class="related-heading"><?php esc_html_e( 'OTHER FEATURED PRACTICE SCHEMES', 'vpdl-theme' ); ?></h3>
			</div>
			<a href="<?php echo esc_url( $vpdl_projects_url ); ?>" class="btn-ghost-dark"><span><?php esc_html_e( 'All Projects', 'vpdl-theme' ); ?></span> <i aria-hidden="true">→</i></a>
		</div>

		<div class="related-schemes-grid" data-reveal>
			<?php foreach ( $projects as $key => $proj ) : ?>
				<?php if ( $key !== $project_id ) : ?>
					<?php $rel_url = add_query_arg( array( 'id' => $key ), home_url( '/project-single' ) ); ?>
					<a class="related-card" href="<?php echo esc_url( $rel_url ); ?>">
						<div class="related-card-img">
							<?php if ( ! empty( $proj['hero_img'] ) ) : ?>
								<img src="<?php echo esc_url( $proj['hero_img'] ); ?>" alt="<?php echo esc_attr( $proj['title'] ); ?>" loading="lazy">
							<?php endif; ?>
							<span class="related-card-tag"><?php echo esc_html( $proj['scheme_type'] ); ?></span>
						</div>
						<div class="related-card-body">
							<h4><?php echo esc_html( $proj['title'] ); ?></h4>
							<p><?php echo esc_html( $proj['location'] . ' · ' . $proj['riba_stage'] ); ?></p>
						</div>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- Lightbox Modal Container -->
	<div class="lightbox-modal" id="imageLightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image Zoom', 'vpdl-theme' ); ?>">
		<div class="lightbox-content">
			<button type="button" class="lightbox-close-btn" id="closeSingleLightboxBtn" aria-label="<?php esc_attr_e( 'Close Lightbox', 'vpdl-theme' ); ?>">&times;</button>
			<img id="lightboxImg" src="" alt="<?php esc_attr_e( 'Zoomed Technical Plate', 'vpdl-theme' ); ?>">
			<p id="lightboxCaption"></p>
		</div>
	</div>

</main>

<?php
get_footer();