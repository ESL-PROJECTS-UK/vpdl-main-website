<?php
/**
 * Template Name: Projects
 * Template Post Type: page
 *
 * Projects Portfolio & Visual Gallery: VPDL (100% Dynamic + Pulse API Sync).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_single_project_base = home_url( '/project-single' );
$vpdl_calc_url            = home_url( '/quote-calculator' );
$vpdl_consult_url         = home_url( '/consultation' );

// 1. Fetch remote Projects bundle from Pulse API (with caching).
$vpdl_remote_projects_data = array();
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
		$vpdl_remote_projects_data = isset( $remote['projects_data'] ) && is_array( $remote['projects_data'] )
			? $remote['projects_data']
			: $remote;
	}
}

$vpdl_proj_opt = static function ( $key, $default = '' ) use ( $vpdl_remote_projects_data ) {
	if ( isset( $vpdl_remote_projects_data[ $key ] ) && '' !== $vpdl_remote_projects_data[ $key ] ) {
		return (string) $vpdl_remote_projects_data[ $key ];
	}
	$full_key = 'vpdl_web_proj_' . $key;
	if ( isset( $vpdl_remote_projects_data[ $full_key ] ) && '' !== $vpdl_remote_projects_data[ $full_key ] ) {
		return (string) $vpdl_remote_projects_data[ $full_key ];
	}
	$local = get_option( $full_key, null );
	if ( null !== $local && false !== $local && '' !== $local ) {
		return (string) $local;
	}
	return $default;
};

// Dynamic Hero & Map Settings.
$hero_kicker           = $vpdl_proj_opt( 'hero_kicker', 'Multidisciplinary Project Delivery' );
$hero_title            = $vpdl_proj_opt( 'hero_title', 'PROJECTS SHAPED <span class="vpdl-highlight-brand">WITH RIGOUR.</span>' );
$hero_lead             = $vpdl_proj_opt( 'hero_lead', 'From complex residential alterations and high-density commercial conversions to industrial warehouses and high-yield property investment portfolios.' );
$vpdl_regional_map_url = $vpdl_proj_opt(
	'map_embed_url',
	'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.4734005888!2d-3.0805569!3d51.5877429!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4871e44fefb4d7f5%3A0x6b9d62d2948bc8c4!2sNewport%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000000!5m2!1sen!2suk'
);

// Dynamic Hero Stats Repeater.
$stats_list = array();
if ( ! empty( $vpdl_remote_projects_data['stats'] ) && is_array( $vpdl_remote_projects_data['stats'] ) ) {
	$stats_list = $vpdl_remote_projects_data['stats'];
} else {
	$local_stats = get_option( 'vpdl_web_proj_stats', array() );
	if ( is_array( $local_stats ) && ! empty( $local_stats ) ) {
		$stats_list = $local_stats;
	}
}
if ( empty( $stats_list ) ) {
	$stats_list = array(
		array( 'label' => '£28M+', 'sub' => 'Delivered GDV' ),
		array( 'label' => '100%', 'sub' => 'Building Control Clearance' ),
		array( 'label' => '4 Regional Hubs', 'sub' => 'South Wales, Bristol, London, North' ),
		array( 'label' => 'RIBA 0–6', 'sub' => 'Full Lifecycle Coverage' ),
	);
}

// Dynamic Projects List.
$projects_list = array();
if ( ! empty( $vpdl_remote_projects_data['projects'] ) && is_array( $vpdl_remote_projects_data['projects'] ) ) {
	$projects_list = array_values( $vpdl_remote_projects_data['projects'] );
} else {
	$local_projects = get_option( 'vpdl_web_projects_list', array() );
	if ( is_array( $local_projects ) && ! empty( $local_projects ) ) {
		$projects_list = array_values( $local_projects );
	}
}
if ( empty( $projects_list ) ) {
	$projects_list = array(
		array(
			'slug'       => 'bentry-road',
			'title'      => 'House Extension & Garden Integration',
			'category'   => 'residential',
			'badge'      => 'Residential Extension',
			'uplift'     => '+60% Footprint',
			'discipline' => 'RIBA Stage 4 · Building Control Sign-Off',
			'location'   => 'Bentry Road, UK',
			'image_url'  => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
			'image_alt'  => 'Bentry Road Residential Kitchen and Utility Extension',
			'short_desc' => 'House extension drawings for planning and building control up to RIBA Stage 4. Kitchen enlarged from 500 sq ft to 800 sq ft, incorporating a utility room, linked living area, and redesigned garden access.',
		),
		array(
			'slug'       => 'hayes-fitout',
			'title'      => 'Office Fit-Out Design & Extension',
			'category'   => 'commercial',
			'badge'      => 'Commercial Fit-Out',
			'uplift'     => '140+ Workstations',
			'discipline' => 'Commercial Extension · Spatial Design',
			'location'   => 'Hayes, UK',
			'image_url'  => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
			'image_alt'  => 'Hayes Commercial Office Fit-Out and Spatial Design Extension',
			'short_desc' => 'Comprehensive layout reconfiguration creating expansive office space, modern client waiting area, board meeting rooms, employee breakout facilities, and health-focused circulation pathways.',
		),
		array(
			'slug'       => 'johor-warehouse',
			'title'      => 'Major Industrial Warehouse Complex',
			'category'   => 'industrial',
			'badge'      => 'Industrial & Logistics',
			'uplift'     => '120k sq ft Clear Span',
			'discipline' => 'Industrial Design · Logistics Layout',
			'location'   => 'Johor, Malaysia',
			'image_url'  => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
			'image_alt'  => 'Johor Multi-Use Industrial Warehouse Facility Design',
			'short_desc' => 'Multi-use industrial/office warehouse design delivering high-capacity logistics space, integrated administration suites, meeting hubs, staff facilities, and functional vehicular circulation.',
		),
		array(
			'slug'       => 'dhaka-residential',
			'title'      => 'Vertical Residential Development',
			'category'   => 'residential',
			'badge'      => 'Vertical Development',
			'uplift'     => '700 → 1,800 sqm',
			'discipline' => 'Structural Design · Planning Stage',
			'location'   => 'Dhaka, Bangladesh',
			'image_url'  => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80',
			'image_alt'  => 'Dhaka Vertical Residential Development and Engineering Design',
			'short_desc' => 'Planning and structural engineering drawings for a major vertical residential extension, scaling total gross building area from 700 sqm up to 1,800 sqm with modern open-plan living and landscape integration.',
		),
		array(
			'slug'       => 'welsh-investment',
			'title'      => 'High-Yield Buy-to-Let Portfolio Scheme',
			'category'   => 'investment',
			'badge'      => 'Property Investment',
			'uplift'     => '12.4% Net Yield',
			'discipline' => 'Acquisition · Turnkey Refurbishment',
			'location'   => 'Newport & Bristol, UK',
			'image_url'  => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=1200&q=80',
			'image_alt'  => 'UK Welsh Property Investment Portfolio',
			'short_desc' => 'End-to-end investment journey covering property acquisition, structural reconfiguration, building control certification, and full lettings onboarding across high-demand regional growth zones.',
		),
		array(
			'slug'       => 'northern-conversion',
			'title'      => 'Commercial to Multi-Unit Conversion',
			'category'   => 'commercial',
			'badge'      => 'Commercial Conversion',
			'uplift'     => 'Class MA 14 Units',
			'discipline' => 'Class MA · Development Consulting',
			'location'   => 'Northern England, UK',
			'image_url'  => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
			'image_alt'  => 'Northern England Commercial Conversion',
			'short_desc' => 'Development consulting, permitted development prior approval, structural beam engineering, and spatial optimization to repurpose an underutilised commercial asset into multi-unit residential accommodation.',
		),
	);
}

// Count projects per category dynamically.
$cat_counts = array(
	'all'         => count( $projects_list ),
	'residential' => 0,
	'commercial'  => 0,
	'industrial'  => 0,
	'investment'  => 0,
);
foreach ( $projects_list as $p_item ) {
	$c_slug = sanitize_key( (string) ( $p_item['category'] ?? 'residential' ) );
	if ( isset( $cat_counts[ $c_slug ] ) ) {
		++$cat_counts[ $c_slug ];
	}
}

// Dynamic Visual Gallery Repeater.
$gallery_list = array();
if ( ! empty( $vpdl_remote_projects_data['gallery'] ) && is_array( $vpdl_remote_projects_data['gallery'] ) ) {
	$gallery_list = $vpdl_remote_projects_data['gallery'];
} else {
	$local_gallery = get_option( 'vpdl_web_proj_gallery', array() );
	if ( is_array( $local_gallery ) && ! empty( $local_gallery ) ) {
		$gallery_list = $local_gallery;
	}
}
if ( empty( $gallery_list ) ) {
	$gallery_list = array(
		array( 'image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=85', 'tag' => 'Residential BIM', 'title' => 'Bentry Road Exterior Elevation', 'desc' => '3D Photorealistic Render & Structural Glazing Layout' ),
		array( 'image_url' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=85', 'tag' => 'Structural Steel', 'title' => 'Eurocode 3 Structural Steel Rigour', 'desc' => 'Padstone Bearings & Moment Connections' ),
		array( 'image_url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=85', 'tag' => 'Commercial Fit-Out', 'title' => 'Commercial Office Spatial Reconfiguration', 'desc' => 'Hayes Boardroom & Acoustic Partitions' ),
		array( 'image_url' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1600&q=85', 'tag' => 'Site Inspection', 'title' => 'Ground Bearing & Trench Audit', 'desc' => 'Approved Document A Pre-Pour Verification' ),
		array( 'image_url' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=85', 'tag' => 'Drafting Pack', 'title' => 'BIM Modeling & Working Drawings', 'desc' => 'Full Building Control Statutory Package' ),
		array( 'image_url' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=85', 'tag' => 'Class MA Conversion', 'title' => 'Commercial to Residential Repurposing', 'desc' => 'Northern England Multi-Unit Scheme' ),
	);
}

// Dynamic Regional Hubs Repeater.
$hubs_list = array();
if ( ! empty( $vpdl_remote_projects_data['hubs'] ) && is_array( $vpdl_remote_projects_data['hubs'] ) ) {
	$hubs_list = $vpdl_remote_projects_data['hubs'];
} else {
	$local_hubs = get_option( 'vpdl_web_proj_hubs', array() );
	if ( is_array( $local_hubs ) && ! empty( $local_hubs ) ) {
		$hubs_list = $local_hubs;
	}
}
if ( empty( $hubs_list ) ) {
	$hubs_list = array(
		array( 'slug' => 'newport', 'name' => 'South Wales & Newport Hub', 'status' => 'Active Lead Hub', 'coverage' => 'Coverage: Newport, Cardiff, Caerphilly, Monmouthshire, Swansea' ),
		array( 'slug' => 'bristol', 'name' => 'Bristol & West of England Hub', 'status' => 'Active Live Sites', 'coverage' => 'Coverage: Clifton, Bedminster, Filton, Bath, North Somerset' ),
		array( 'slug' => 'london', 'name' => 'Greater London & Hayes Hub', 'status' => 'Active Live Sites', 'coverage' => 'Coverage: Hayes, Hillingdon, Ealing, Hounslow, West London' ),
		array( 'slug' => 'north', 'name' => 'Northern England Regional Hub', 'status' => 'Active Conversions', 'coverage' => 'Coverage: Leeds, Manchester, Sheffield commercial Class MA conversions' ),
	);
}

// Build dynamic Schema.org ItemList.
$schema_items = array();
$pos          = 1;
foreach ( $projects_list as $p_row ) {
	$p_slug         = ! empty( $p_row['slug'] ) ? sanitize_title( (string) $p_row['slug'] ) : 'project-' . $pos;
	$schema_items[] = array(
		'@type'    => 'ListItem',
		'position' => $pos,
		'name'     => (string) ( $p_row['title'] ?? '' ) . ( ! empty( $p_row['location'] ) ? ' (' . $p_row['location'] . ')' : '' ),
		'url'      => add_query_arg( array( 'id' => $p_slug ), $vpdl_single_project_base ),
	);
	++$pos;
}

$vpdl_projects_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => home_url( '/projects#breadcrumb' ),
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
					'name'     => __( 'Projects & Gallery', 'vpdl-theme' ),
					'item'     => home_url( '/projects' ),
				),
			),
		),
		array(
			'@type'       => 'CollectionPage',
			'@id'         => home_url( '/projects#collection' ),
			'name'        => __( 'VPDL Projects Portfolio & Engineering Gallery', 'vpdl-theme' ),
			'description' => __( 'Residential extensions, commercial fit-outs, Class MA conversions, industrial logistics facilities, and buy-to-let investment case studies by VPDL.', 'vpdl-theme' ),
			'mainEntity'  => array(
				'@type'           => 'ItemList',
				'itemListElement' => $schema_items,
			),
		),
	),
);

get_header();
?>

	<!-- Schema.org JSON-LD Structured Data: CollectionPage + BreadcrumbList -->
	<script type="application/ld+json">
	<?php echo wp_json_encode( $vpdl_projects_schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<main id="vpdl-primary" class="vpdl-projects-page-wrapper">

		<!-- =========================================================
		     1. ARCHITECTURAL HERO & METRIC STRIP
		     ========================================================= -->
		<div class="vpdl-projects-top-backdrop">
			<div class="vpdl-blueprint-grid-overlay" aria-hidden="true"></div>

			<div class="vpdl-breadcrumb-section">
				<div class="vpdl-container vpdl-breadcrumb-container">
					<nav class="vpdl-breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
								<polyline points="9 22 9 12 15 12 15 22"></polyline>
							</svg>
							<?php esc_html_e( 'Practice', 'vpdl-theme' ); ?>
						</a>
						<span class="vpdl-separator" aria-hidden="true">/</span>
						<span class="vpdl-current" aria-current="page"><?php esc_html_e( 'Projects & Gallery', 'vpdl-theme' ); ?></span>
					</nav>
				</div>
			</div>

			<section class="vpdl-projects-hero vpdl-centered-hero" id="vpdl-projects-hero">
				<div class="vpdl-container vpdl-hero-container" data-reveal>
					<div class="vpdl-hero-kicker-pill">
						<span class="vpdl-kicker-dot" aria-hidden="true"></span>
						<span><?php echo esc_html( $hero_kicker ); ?></span>
					</div>
					<h1>
						<?php echo wp_kses( $hero_title, array( 'span' => array( 'class' => array() ) ) ); ?>
					</h1>
					<p class="vpdl-hero-lead"><?php echo esc_html( $hero_lead ); ?></p>

					<div class="vpdl-hero-stats-band">
						<?php foreach ( $stats_list as $s_idx => $st ) : ?>
							<?php if ( $s_idx > 0 ) : ?>
								<div class="vpdl-h-stat-separator" aria-hidden="true"></div>
							<?php endif; ?>
							<div class="vpdl-h-stat-item">
								<strong><?php echo esc_html( (string) ( $st['label'] ?? '' ) ); ?></strong>
								<small><?php echo esc_html( (string) ( $st['sub'] ?? '' ) ); ?></small>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		</div>

		<!-- =========================================================
		     02. PORTFOLIO SHOWCASE & INTERACTIVE FILTER DECK
		     ========================================================= -->
		<section class="vpdl-container vpdl-projects-portfolio-section" id="vpdl-portfolio-section">

			<div class="vpdl-filter-deck-wrapper" data-reveal>
				<div class="vpdl-filter-deck" role="toolbar" aria-label="<?php esc_attr_e( 'Project category filter', 'vpdl-theme' ); ?>">
					<button type="button" class="vpdl-filter-btn vpdl-active" data-filter="all" aria-pressed="true">
						<span><?php esc_html_e( 'All Projects', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountAll"><?php echo esc_html( (string) $cat_counts['all'] ); ?></span>
					</button>
					<button type="button" class="vpdl-filter-btn" data-filter="residential" aria-pressed="false">
						<span><?php esc_html_e( 'Residential', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountResidential"><?php echo esc_html( (string) $cat_counts['residential'] ); ?></span>
					</button>
					<button type="button" class="vpdl-filter-btn" data-filter="commercial" aria-pressed="false">
						<span><?php esc_html_e( 'Commercial & Fit-Out', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountCommercial"><?php echo esc_html( (string) $cat_counts['commercial'] ); ?></span>
					</button>
					<button type="button" class="vpdl-filter-btn" data-filter="industrial" aria-pressed="false">
						<span><?php esc_html_e( 'Industrial & Logistics', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountIndustrial"><?php echo esc_html( (string) $cat_counts['industrial'] ); ?></span>
					</button>
					<button type="button" class="vpdl-filter-btn" data-filter="investment" aria-pressed="false">
						<span><?php esc_html_e( 'Property Investment', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountInvestment"><?php echo esc_html( (string) $cat_counts['investment'] ); ?></span>
					</button>
				</div>
				<div class="vpdl-filter-view-note"><?php esc_html_e( 'Showing verified case studies with engineering specifications', 'vpdl-theme' ); ?></div>
			</div>

			<!-- Dynamic Projects Grid -->
			<div class="vpdl-projects-grid" id="vpdlProjectsGrid" data-reveal>
				<?php foreach ( $projects_list as $p_idx => $prj ) : ?>
					<?php
					$p_slug  = ! empty( $prj['slug'] ) ? sanitize_title( (string) $prj['slug'] ) : 'project-' . $p_idx;
					$p_cat   = sanitize_key( (string) ( $prj['category'] ?? 'residential' ) );
					$p_url   = add_query_arg( array( 'id' => $p_slug ), $vpdl_single_project_base );
					$p_title = (string) ( $prj['title'] ?? '' );
					$p_img   = ! empty( $prj['image_url'] ) ? (string) $prj['image_url'] : '';
					$p_alt   = ! empty( $prj['image_alt'] ) ? (string) $prj['image_alt'] : $p_title;
					?>
					<article class="vpdl-project-card" id="vpdl-project-<?php echo esc_attr( $p_slug ); ?>" data-category="<?php echo esc_attr( $p_cat ); ?>">
						<a href="<?php echo esc_url( $p_url ); ?>" class="vpdl-project-card-img" aria-label="<?php echo esc_attr( sprintf( __( 'View %s project details', 'vpdl-theme' ), $p_title ) ); ?>">
							<?php if ( '' !== $p_img ) : ?>
								<img src="<?php echo esc_url( $p_img ); ?>" alt="<?php echo esc_attr( $p_alt ); ?>" width="1200" height="800" loading="lazy" decoding="async">
							<?php endif; ?>
							<?php if ( ! empty( $prj['badge'] ) ) : ?>
								<span class="vpdl-project-card-badge"><?php echo esc_html( (string) $prj['badge'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $prj['uplift'] ) ) : ?>
								<span class="vpdl-project-card-uplift"><?php echo esc_html( (string) $prj['uplift'] ); ?></span>
							<?php endif; ?>
						</a>
						<div class="vpdl-project-card-body">
							<div>
								<?php if ( ! empty( $prj['discipline'] ) ) : ?>
									<span class="vpdl-project-card-discipline"><?php echo esc_html( (string) $prj['discipline'] ); ?></span>
								<?php endif; ?>
								<h3><a href="<?php echo esc_url( $p_url ); ?>"><?php echo esc_html( $p_title ); ?></a></h3>
								<?php if ( ! empty( $prj['short_desc'] ) ) : ?>
									<p><?php echo esc_html( (string) $prj['short_desc'] ); ?></p>
								<?php endif; ?>
							</div>
							<div class="vpdl-project-card-footer">
								<div class="vpdl-project-location-meta">
									<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
									<span><?php echo esc_html( (string) ( $prj['location'] ?? '' ) ); ?></span>
								</div>
								<a class="vpdl-project-card-link" href="<?php echo esc_url( $p_url ); ?>"><?php esc_html_e( 'View Case Study', 'vpdl-theme' ); ?> <i aria-hidden="true">→</i></a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- =========================================================
		     03. VISUAL GALLERY & LIGHTBOX ZOOM (Serves #vpdl-gallery link)
		     ========================================================= -->
		<section class="vpdl-gallery-section" id="vpdl-gallery">
			<div class="vpdl-container">

				<div class="vpdl-section-head-centered" data-reveal>
					<div class="vpdl-mono-tag"><?php esc_html_e( 'Visual Archives', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'ARCHITECTURAL &amp; ENGINEERING <span class="vpdl-text-brand-red">GALLERY.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h2>
					<p><?php esc_html_e( 'Click any plate to inspect structural details, BIM working models, 3D renderings, and certified on-site milestones.', 'vpdl-theme' ); ?></p>
				</div>

				<div class="vpdl-gallery-grid" data-reveal>
					<?php foreach ( $gallery_list as $gl ) : ?>
						<?php
						$g_img   = ! empty( $gl['image_url'] ) ? (string) $gl['image_url'] : '';
						$g_tag   = (string) ( $gl['tag'] ?? '' );
						$g_title = (string) ( $gl['title'] ?? '' );
						$g_desc  = (string) ( $gl['desc'] ?? '' );
						?>
						<figure class="vpdl-gallery-item" data-lightbox-src="<?php echo esc_url( $g_img ); ?>" data-lightbox-title="<?php echo esc_attr( $g_title ); ?>" data-lightbox-desc="<?php echo esc_attr( $g_desc ); ?>">
							<button type="button" class="vpdl-gallery-trigger" aria-label="<?php echo esc_attr( sprintf( __( 'Inspect %s', 'vpdl-theme' ), $g_title ) ); ?>">
								<?php if ( '' !== $g_img ) : ?>
									<img src="<?php echo esc_url( $g_img ); ?>" alt="<?php echo esc_attr( $g_title ); ?>" width="900" height="600" loading="lazy" decoding="async">
								<?php endif; ?>
								<span class="vpdl-gallery-zoom-badge" aria-hidden="true">⤢</span>
							</button>
							<figcaption class="vpdl-gallery-caption">
								<?php if ( '' !== $g_tag ) : ?>
									<span class="vpdl-gallery-tag"><?php echo esc_html( $g_tag ); ?></span>
								<?php endif; ?>
								<strong><?php echo esc_html( $g_title ); ?></strong>
								<small><?php echo esc_html( $g_desc ); ?></small>
							</figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- =========================================================
		     04. GOOGLE MAP & REGIONAL PROJECT MANAGEMENT HUB
		     ========================================================= -->
		<section class="vpdl-management-map-section" id="vpdl-management-map">
			<div class="vpdl-container">

				<div class="vpdl-management-map-deck" data-reveal>

					<div class="vpdl-management-info-pane">
						<div>
							<div class="vpdl-mono-tag vpdl-mono-tag-red-tint"><?php esc_html_e( 'Regional Delivery', 'vpdl-theme' ); ?></div>
							<h2><?php esc_html_e( 'ON-SITE PROJECT MANAGEMENT & COVERAGE', 'vpdl-theme' ); ?></h2>
							<p><?php esc_html_e( 'Our chartered engineers and project administrators oversee live schemes, coordinate with local Building Control officers, and audit critical structural bearings across our regional operational hubs.', 'vpdl-theme' ); ?></p>

							<div class="vpdl-hub-list">
								<?php foreach ( $hubs_list as $h_idx => $hb ) : ?>
									<div class="vpdl-hub-item <?php echo ( 0 === $h_idx ) ? 'vpdl-is-active' : ''; ?>" data-hub="<?php echo esc_attr( sanitize_key( (string) ( $hb['slug'] ?? 'hub-' . $h_idx ) ) ); ?>">
										<span class="vpdl-hub-dot" aria-hidden="true"></span>
										<div class="vpdl-hub-item-body">
											<div class="vpdl-hub-title-row">
												<strong><?php echo esc_html( (string) ( $hb['name'] ?? '' ) ); ?></strong>
												<?php if ( ! empty( $hb['status'] ) ) : ?>
													<span class="vpdl-hub-status-pill"><?php echo esc_html( (string) $hb['status'] ); ?></span>
												<?php endif; ?>
											</div>
											<?php if ( ! empty( $hb['coverage'] ) ) : ?>
												<small><?php echo esc_html( (string) $hb['coverage'] ); ?></small>
											<?php endif; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="vpdl-hub-pane-actions">
							<a class="vpdl-btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_url ); ?>">
								<span><?php esc_html_e( 'Calculate Project in 60s', 'vpdl-theme' ); ?></span>
								<span class="vpdl-calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
								<i aria-hidden="true">↗</i>
							</a>
							<a class="vpdl-btn-ghost-dark" href="<?php echo esc_url( $vpdl_consult_url ); ?>"><?php esc_html_e( 'Book Site Inspection', 'vpdl-theme' ); ?></a>
						</div>
					</div>

					<!-- Embedded Map View Container -->
					<div class="vpdl-management-map-frame">
						<iframe
							id="vpdlRegionalMapIframe"
							class="vpdl-regional-map-iframe"
							title="<?php esc_attr_e( 'VPDL Regional Project Management Coverage Map', 'vpdl-theme' ); ?>"
							src="<?php echo esc_url( $vpdl_regional_map_url ); ?>"
							allowfullscreen=""
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade">
						</iframe>
					</div>
				</div>

				<!-- Bottom Feasibility Prompt Ribbon -->
				<div class="vpdl-field-equal-footer vpdl-mt-45" data-reveal>
					<div class="vpdl-field-equal-footer-left">
						<span class="vpdl-start-badge"><?php esc_html_e( 'START', 'vpdl-theme' ); ?></span>
						<div>
							<strong class="vpdl-projects-footer-title"><?php esc_html_e( 'Have a Site Requiring Engineering or Management Oversight?', 'vpdl-theme' ); ?></strong>
							<small class="vpdl-projects-footer-desc"><?php esc_html_e( 'Arrange a preliminary feasibility audit and structural review with our practice directors free of charge.', 'vpdl-theme' ); ?></small>
						</div>
					</div>
					<a class="vpdl-btn-brand-submit" href="<?php echo esc_url( $vpdl_consult_url ); ?>">
						<span><?php esc_html_e( 'Book Free Consultation', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
				</div>

			</div>
		</section>

		<!-- =========================================================
		     05. FULL-SCREEN LIGHTBOX MODAL
		     ========================================================= -->
		<div class="vpdl-gallery-lightbox-modal" id="vpdlGalleryLightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php esc_attr_e( 'Visual Gallery Lightbox', 'vpdl-theme' ); ?>">
			<div class="vpdl-gallery-lightbox-box">
				<button type="button" class="vpdl-lightbox-close-btn" id="vpdlCloseGalleryLightboxBtn" aria-label="<?php esc_attr_e( 'Close image viewer', 'vpdl-theme' ); ?>">&times;</button>
				<img id="vpdlLightboxImage" src="" alt="<?php esc_attr_e( 'Zoomed Technical Specification Plate', 'vpdl-theme' ); ?>">
				<div class="vpdl-lightbox-caption-card">
					<strong id="vpdlLightboxTitle"></strong>
					<small id="vpdlLightboxDesc"></small>
				</div>
			</div>
		</div>

	</main>

<?php get_footer(); ?>