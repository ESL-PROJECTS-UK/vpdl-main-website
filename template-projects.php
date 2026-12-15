<?php
/**
 * Template Name: Projects
 * Template Post Type: page
 *
 * Projects Portfolio & Visual Gallery: VPDL.
 * Executive multidisciplinary project archive featuring category filters, project counter chips,
 * technical datum styling, interactive visual lightbox gallery, and regional operations hub.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_single_project_base = home_url( '/project-single' );
$vpdl_calc_url            = home_url( '/quote-calculator' );
$vpdl_consult_url         = home_url( '/consultation' );
$vpdl_regional_map_url    = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.4734005888!2d-3.0805569!3d51.5877429!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4871e44fefb4d7f5%3A0x6b9d62d2948bc8c4!2sNewport%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000000!5m2!1sen!2suk';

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
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => __( 'House Extension & Garden Integration (Bentry Road, UK)', 'vpdl-theme' ),
						'url'      => add_query_arg( array( 'id' => 'bentry-road' ), $vpdl_single_project_base ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => __( 'Office Fit-Out Design & Extension (Hayes, UK)', 'vpdl-theme' ),
						'url'      => add_query_arg( array( 'id' => 'hayes-fitout' ), $vpdl_single_project_base ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 3,
						'name'     => __( 'Major Industrial Warehouse Complex (Johor, Malaysia)', 'vpdl-theme' ),
						'url'      => add_query_arg( array( 'id' => 'johor-warehouse' ), $vpdl_single_project_base ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 4,
						'name'     => __( 'Vertical Residential Development (Dhaka, Bangladesh)', 'vpdl-theme' ),
						'url'      => add_query_arg( array( 'id' => 'dhaka-residential' ), $vpdl_single_project_base ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 5,
						'name'     => __( 'High-Yield Buy-to-Let Portfolio Scheme (Newport & Bristol, UK)', 'vpdl-theme' ),
						'url'      => add_query_arg( array( 'id' => 'welsh-investment' ), $vpdl_single_project_base ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 6,
						'name'     => __( 'Commercial to Multi-Unit Conversion (Northern England, UK)', 'vpdl-theme' ),
						'url'      => add_query_arg( array( 'id' => 'northern-conversion' ), $vpdl_single_project_base ),
					),
				),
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
						<span><?php esc_html_e( 'Multidisciplinary Project Delivery', 'vpdl-theme' ); ?></span>
					</div>
					<h1>
						<?php
						echo wp_kses(
							__( 'PROJECTS SHAPED <span class="vpdl-highlight-brand">WITH RIGOUR.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="vpdl-hero-lead"><?php esc_html_e( 'From complex residential alterations and high-density commercial conversions to industrial warehouses and high-yield property investment portfolios.', 'vpdl-theme' ); ?></p>

					<div class="vpdl-hero-stats-band">
						<div class="vpdl-h-stat-item">
							<strong><?php esc_html_e( '£28M+', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Delivered GDV', 'vpdl-theme' ); ?></small>
						</div>
						<div class="vpdl-h-stat-separator" aria-hidden="true"></div>
						<div class="vpdl-h-stat-item">
							<strong><?php esc_html_e( '100%', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Building Control Clearance', 'vpdl-theme' ); ?></small>
						</div>
						<div class="vpdl-h-stat-separator" aria-hidden="true"></div>
						<div class="vpdl-h-stat-item">
							<strong><?php esc_html_e( '4 Regional Hubs', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'South Wales, Bristol, London, North', 'vpdl-theme' ); ?></small>
						</div>
						<div class="vpdl-h-stat-separator" aria-hidden="true"></div>
						<div class="vpdl-h-stat-item">
							<strong><?php esc_html_e( 'RIBA 0–6', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Full Lifecycle Coverage', 'vpdl-theme' ); ?></small>
						</div>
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
						<span class="vpdl-filter-count" id="vpdlCountAll">6</span>
					</button>
					<button type="button" class="vpdl-filter-btn" data-filter="residential" aria-pressed="false">
						<span><?php esc_html_e( 'Residential', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountResidential">2</span>
					</button>
					<button type="button" class="vpdl-filter-btn" data-filter="commercial" aria-pressed="false">
						<span><?php esc_html_e( 'Commercial & Fit-Out', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountCommercial">2</span>
					</button>
					<button type="button" class="vpdl-filter-btn" data-filter="industrial" aria-pressed="false">
						<span><?php esc_html_e( 'Industrial & Logistics', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountIndustrial">1</span>
					</button>
					<button type="button" class="vpdl-filter-btn" data-filter="investment" aria-pressed="false">
						<span><?php esc_html_e( 'Property Investment', 'vpdl-theme' ); ?></span>
						<span class="vpdl-filter-count" id="vpdlCountInvestment">1</span>
					</button>
				</div>
				<div class="vpdl-filter-view-note"><?php esc_html_e( 'Showing verified case studies with engineering specifications', 'vpdl-theme' ); ?></div>
			</div>

			<!-- Projects Grid -->
			<div class="vpdl-projects-grid" id="vpdlProjectsGrid" data-reveal>

				<!-- Project 1: House Extension (Bentry Road, UK) -->
				<article class="vpdl-project-card" id="vpdl-project-bentry-road" data-category="residential">
					<?php $p1_url = add_query_arg( array( 'id' => 'bentry-road' ), $vpdl_single_project_base ); ?>
					<a href="<?php echo esc_url( $p1_url ); ?>" class="vpdl-project-card-img" aria-label="<?php esc_attr_e( 'View Bentry Road project details', 'vpdl-theme' ); ?>">
						<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'Bentry Road Residential Kitchen and Utility Extension', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
						<span class="vpdl-project-card-badge"><?php esc_html_e( 'Residential Extension', 'vpdl-theme' ); ?></span>
						<span class="vpdl-project-card-uplift"><?php esc_html_e( '+60% Footprint', 'vpdl-theme' ); ?></span>
					</a>
					<div class="vpdl-project-card-body">
						<div>
							<span class="vpdl-project-card-discipline"><?php esc_html_e( 'RIBA Stage 4 · Building Control Sign-Off', 'vpdl-theme' ); ?></span>
							<h3><a href="<?php echo esc_url( $p1_url ); ?>"><?php esc_html_e( 'House Extension & Garden Integration', 'vpdl-theme' ); ?></a></h3>
							<p><?php esc_html_e( 'House extension drawings for planning and building control up to RIBA Stage 4. Kitchen enlarged from 500 sq ft to 800 sq ft, incorporating a utility room, linked living area, and redesigned garden access.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-project-card-footer">
							<div class="vpdl-project-location-meta">
								<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								<span><?php esc_html_e( 'Bentry Road, UK', 'vpdl-theme' ); ?></span>
							</div>
							<a class="vpdl-project-card-link" href="<?php echo esc_url( $p1_url ); ?>"><?php esc_html_e( 'View Case Study', 'vpdl-theme' ); ?> <i aria-hidden="true">→</i></a>
						</div>
					</div>
				</article>

				<!-- Project 2: Office Fit-out Design Extension (Hayes, UK) -->
				<article class="vpdl-project-card" id="vpdl-project-hayes-fitout" data-category="commercial">
					<?php $p2_url = add_query_arg( array( 'id' => 'hayes-fitout' ), $vpdl_single_project_base ); ?>
					<a href="<?php echo esc_url( $p2_url ); ?>" class="vpdl-project-card-img" aria-label="<?php esc_attr_e( 'View Hayes Office Fit-Out project details', 'vpdl-theme' ); ?>">
						<img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'Hayes Commercial Office Fit-Out and Spatial Design Extension', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
						<span class="vpdl-project-card-badge"><?php esc_html_e( 'Commercial Fit-Out', 'vpdl-theme' ); ?></span>
						<span class="vpdl-project-card-uplift"><?php esc_html_e( '140+ Workstations', 'vpdl-theme' ); ?></span>
					</a>
					<div class="vpdl-project-card-body">
						<div>
							<span class="vpdl-project-card-discipline"><?php esc_html_e( 'Commercial Extension · Spatial Design', 'vpdl-theme' ); ?></span>
							<h3><a href="<?php echo esc_url( $p2_url ); ?>"><?php esc_html_e( 'Office Fit-Out Design & Extension', 'vpdl-theme' ); ?></a></h3>
							<p><?php esc_html_e( 'Comprehensive layout reconfiguration creating expansive office space, modern client waiting area, board meeting rooms, employee breakout facilities, and health-focused circulation pathways.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-project-card-footer">
							<div class="vpdl-project-location-meta">
								<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								<span><?php esc_html_e( 'Hayes, UK', 'vpdl-theme' ); ?></span>
							</div>
							<a class="vpdl-project-card-link" href="<?php echo esc_url( $p2_url ); ?>"><?php esc_html_e( 'View Case Study', 'vpdl-theme' ); ?> <i aria-hidden="true">→</i></a>
						</div>
					</div>
				</article>

				<!-- Project 3: Major Industrial Warehouse Design (Johor, Malaysia) -->
				<article class="vpdl-project-card" id="vpdl-project-johor-warehouse" data-category="industrial">
					<?php $p3_url = add_query_arg( array( 'id' => 'johor-warehouse' ), $vpdl_single_project_base ); ?>
					<a href="<?php echo esc_url( $p3_url ); ?>" class="vpdl-project-card-img" aria-label="<?php esc_attr_e( 'View Johor Industrial Warehouse project details', 'vpdl-theme' ); ?>">
						<img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'Johor Multi-Use Industrial Warehouse Facility Design', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
						<span class="vpdl-project-card-badge"><?php esc_html_e( 'Industrial & Logistics', 'vpdl-theme' ); ?></span>
						<span class="vpdl-project-card-uplift"><?php esc_html_e( '120k sq ft Clear Span', 'vpdl-theme' ); ?></span>
					</a>
					<div class="vpdl-project-card-body">
						<div>
							<span class="vpdl-project-card-discipline"><?php esc_html_e( 'Industrial Design · Logistics Layout', 'vpdl-theme' ); ?></span>
							<h3><a href="<?php echo esc_url( $p3_url ); ?>"><?php esc_html_e( 'Major Industrial Warehouse Complex', 'vpdl-theme' ); ?></a></h3>
							<p><?php esc_html_e( 'Multi-use industrial/office warehouse design delivering high-capacity logistics space, integrated administration suites, meeting hubs, staff facilities, and functional vehicular circulation.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-project-card-footer">
							<div class="vpdl-project-location-meta">
								<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								<span><?php esc_html_e( 'Johor, Malaysia', 'vpdl-theme' ); ?></span>
							</div>
							<a class="vpdl-project-card-link" href="<?php echo esc_url( $p3_url ); ?>"><?php esc_html_e( 'View Case Study', 'vpdl-theme' ); ?> <i aria-hidden="true">→</i></a>
						</div>
					</div>
				</article>

				<!-- Project 4: Residential Multi-Storey Development (Dhaka, Bangladesh) -->
				<article class="vpdl-project-card" id="vpdl-project-dhaka-residential" data-category="residential">
					<?php $p4_url = add_query_arg( array( 'id' => 'dhaka-residential' ), $vpdl_single_project_base ); ?>
					<a href="<?php echo esc_url( $p4_url ); ?>" class="vpdl-project-card-img" aria-label="<?php esc_attr_e( 'View Dhaka Residential Development project details', 'vpdl-theme' ); ?>">
						<img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'Dhaka Vertical Residential Development and Engineering Design', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
						<span class="vpdl-project-card-badge"><?php esc_html_e( 'Vertical Development', 'vpdl-theme' ); ?></span>
						<span class="vpdl-project-card-uplift"><?php esc_html_e( '700 → 1,800 sqm', 'vpdl-theme' ); ?></span>
					</a>
					<div class="vpdl-project-card-body">
						<div>
							<span class="vpdl-project-card-discipline"><?php esc_html_e( 'Structural Design · Planning Stage', 'vpdl-theme' ); ?></span>
							<h3><a href="<?php echo esc_url( $p4_url ); ?>"><?php esc_html_e( 'Vertical Residential Development', 'vpdl-theme' ); ?></a></h3>
							<p><?php esc_html_e( 'Planning and structural engineering drawings for a major vertical residential extension, scaling total gross building area from 700 sqm up to 1,800 sqm with modern open-plan living and landscape integration.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-project-card-footer">
							<div class="vpdl-project-location-meta">
								<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								<span><?php esc_html_e( 'Dhaka, Bangladesh', 'vpdl-theme' ); ?></span>
							</div>
							<a class="vpdl-project-card-link" href="<?php echo esc_url( $p4_url ); ?>"><?php esc_html_e( 'View Case Study', 'vpdl-theme' ); ?> <i aria-hidden="true">→</i></a>
						</div>
					</div>
				</article>

				<!-- Project 5: High-Yield Buy-to-Let Sourcing & Conversion (Newport / Bristol Hub) -->
				<article class="vpdl-project-card" id="vpdl-project-welsh-investment" data-category="investment">
					<?php $p5_url = add_query_arg( array( 'id' => 'welsh-investment' ), $vpdl_single_project_base ); ?>
					<a href="<?php echo esc_url( $p5_url ); ?>" class="vpdl-project-card-img" aria-label="<?php esc_attr_e( 'View Welsh Buy-to-Let Portfolio details', 'vpdl-theme' ); ?>">
						<img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'UK Welsh Property Investment Portfolio', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
						<span class="vpdl-project-card-badge"><?php esc_html_e( 'Property Investment', 'vpdl-theme' ); ?></span>
						<span class="vpdl-project-card-uplift"><?php esc_html_e( '12.4% Net Yield', 'vpdl-theme' ); ?></span>
					</a>
					<div class="vpdl-project-card-body">
						<div>
							<span class="vpdl-project-card-discipline"><?php esc_html_e( 'Acquisition · Turnkey Refurbishment', 'vpdl-theme' ); ?></span>
							<h3><a href="<?php echo esc_url( $p5_url ); ?>"><?php esc_html_e( 'High-Yield Buy-to-Let Portfolio Scheme', 'vpdl-theme' ); ?></a></h3>
							<p><?php esc_html_e( 'End-to-end investment journey covering property acquisition, structural reconfiguration, building control certification, and full lettings onboarding across high-demand regional growth zones.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-project-card-footer">
							<div class="vpdl-project-location-meta">
								<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								<span><?php esc_html_e( 'Newport & Bristol, UK', 'vpdl-theme' ); ?></span>
							</div>
							<a class="vpdl-project-card-link" href="<?php echo esc_url( $p5_url ); ?>"><?php esc_html_e( 'View Case Study', 'vpdl-theme' ); ?> <i aria-hidden="true">→</i></a>
						</div>
					</div>
				</article>

				<!-- Project 6: Commercial Class MA Conversion Scheme (Northern England) -->
				<article class="vpdl-project-card" id="vpdl-project-northern-conversion" data-category="commercial">
					<?php $p6_url = add_query_arg( array( 'id' => 'northern-conversion' ), $vpdl_single_project_base ); ?>
					<a href="<?php echo esc_url( $p6_url ); ?>" class="vpdl-project-card-img" aria-label="<?php esc_attr_e( 'View Northern England Conversion Scheme details', 'vpdl-theme' ); ?>">
						<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'Northern England Commercial Conversion', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
						<span class="vpdl-project-card-badge"><?php esc_html_e( 'Commercial Conversion', 'vpdl-theme' ); ?></span>
						<span class="vpdl-project-card-uplift"><?php esc_html_e( 'Class MA 14 Units', 'vpdl-theme' ); ?></span>
					</a>
					<div class="vpdl-project-card-body">
						<div>
							<span class="vpdl-project-card-discipline"><?php esc_html_e( 'Class MA · Development Consulting', 'vpdl-theme' ); ?></span>
							<h3><a href="<?php echo esc_url( $p6_url ); ?>"><?php esc_html_e( 'Commercial to Multi-Unit Conversion', 'vpdl-theme' ); ?></a></h3>
							<p><?php esc_html_e( 'Development consulting, permitted development prior approval, structural beam engineering, and spatial optimization to repurpose an underutilised commercial asset into multi-unit residential accommodation.', 'vpdl-theme' ); ?></p>
						</div>
						<div class="vpdl-project-card-footer">
							<div class="vpdl-project-location-meta">
								<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								<span><?php esc_html_e( 'Northern England, UK', 'vpdl-theme' ); ?></span>
							</div>
							<a class="vpdl-project-card-link" href="<?php echo esc_url( $p6_url ); ?>"><?php esc_html_e( 'View Case Study', 'vpdl-theme' ); ?> <i aria-hidden="true">→</i></a>
						</div>
					</div>
				</article>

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

					<figure class="vpdl-gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="<?php esc_attr_e( 'Bentry Road Exterior Elevation', 'vpdl-theme' ); ?>" data-lightbox-desc="<?php esc_attr_e( '3D Photorealistic Render & Structural Glazing Layout', 'vpdl-theme' ); ?>">
						<button type="button" class="vpdl-gallery-trigger" aria-label="<?php esc_attr_e( 'Inspect Bentry Road Exterior Elevation', 'vpdl-theme' ); ?>">
							<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Contemporary Residential Extension Exterior', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
							<span class="vpdl-gallery-zoom-badge" aria-hidden="true">⤢</span>
						</button>
						<figcaption class="vpdl-gallery-caption">
							<span class="vpdl-gallery-tag"><?php esc_html_e( 'Residential BIM', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'Bentry Road Exterior Elevation', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( '3D Visualization & Glazing Layout', 'vpdl-theme' ); ?></small>
						</figcaption>
					</figure>

					<figure class="vpdl-gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="<?php esc_attr_e( 'Eurocode 3 Structural Steel Rigour', 'vpdl-theme' ); ?>" data-lightbox-desc="<?php esc_attr_e( 'Universal Column Moment Connection & Padstone Bearings', 'vpdl-theme' ); ?>">
						<button type="button" class="vpdl-gallery-trigger" aria-label="<?php esc_attr_e( 'Inspect Eurocode 3 Structural Steel Rigour', 'vpdl-theme' ); ?>">
							<img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Universal Steel Beam Installation', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
							<span class="vpdl-gallery-zoom-badge" aria-hidden="true">⤢</span>
						</button>
						<figcaption class="vpdl-gallery-caption">
							<span class="vpdl-gallery-tag"><?php esc_html_e( 'Structural Steel', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'Eurocode 3 Structural Steel Rigour', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Padstone Bearings & Moment Connections', 'vpdl-theme' ); ?></small>
						</figcaption>
					</figure>

					<figure class="vpdl-gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="<?php esc_attr_e( 'Commercial Office Spatial Reconfiguration', 'vpdl-theme' ); ?>" data-lightbox-desc="<?php esc_attr_e( 'Hayes Executive Boardroom & Acoustic Separation', 'vpdl-theme' ); ?>">
						<button type="button" class="vpdl-gallery-trigger" aria-label="<?php esc_attr_e( 'Inspect Commercial Office Spatial Reconfiguration', 'vpdl-theme' ); ?>">
							<img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Commercial Fit-Out Boardroom Layout', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
							<span class="vpdl-gallery-zoom-badge" aria-hidden="true">⤢</span>
						</button>
						<figcaption class="vpdl-gallery-caption">
							<span class="vpdl-gallery-tag"><?php esc_html_e( 'Commercial Fit-Out', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'Commercial Office Spatial Reconfiguration', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Hayes Boardroom & Acoustic Partitions', 'vpdl-theme' ); ?></small>
						</figcaption>
					</figure>

					<figure class="vpdl-gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="<?php esc_attr_e( 'Ground Bearing & Substructure Audit', 'vpdl-theme' ); ?>" data-lightbox-desc="<?php esc_attr_e( 'Approved Document A Foundation Trench Inspection', 'vpdl-theme' ); ?>">
						<button type="button" class="vpdl-gallery-trigger" aria-label="<?php esc_attr_e( 'Inspect Ground Bearing & Substructure Audit', 'vpdl-theme' ); ?>">
							<img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Substructure Excavation and Foundation Sign-Off', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
							<span class="vpdl-gallery-zoom-badge" aria-hidden="true">⤢</span>
						</button>
						<figcaption class="vpdl-gallery-caption">
							<span class="vpdl-gallery-tag"><?php esc_html_e( 'Site Inspection', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'Ground Bearing & Trench Audit', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Approved Document A Pre-Pour Verification', 'vpdl-theme' ); ?></small>
						</figcaption>
					</figure>

					<figure class="vpdl-gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="<?php esc_attr_e( 'BIM Modeling & Working Drawings', 'vpdl-theme' ); ?>" data-lightbox-desc="<?php esc_attr_e( 'Building Regulations Full Plans Technical Specification', 'vpdl-theme' ); ?>">
						<button type="button" class="vpdl-gallery-trigger" aria-label="<?php esc_attr_e( 'Inspect BIM Modeling & Working Drawings', 'vpdl-theme' ); ?>">
							<img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Architectural Plan Drafting and CAD Modeling', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
							<span class="vpdl-gallery-zoom-badge" aria-hidden="true">⤢</span>
						</button>
						<figcaption class="vpdl-gallery-caption">
							<span class="vpdl-gallery-tag"><?php esc_html_e( 'Drafting Pack', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'BIM Modeling & Working Drawings', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Full Building Control Statutory Package', 'vpdl-theme' ); ?></small>
						</figcaption>
					</figure>

					<figure class="vpdl-gallery-item" data-lightbox-src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=85" data-lightbox-title="<?php esc_attr_e( 'Commercial to Residential Repurposing', 'vpdl-theme' ); ?>" data-lightbox-desc="<?php esc_attr_e( 'Class MA Prior Approval Multi-Unit Conversion Scheme', 'vpdl-theme' ); ?>">
						<button type="button" class="vpdl-gallery-trigger" aria-label="<?php esc_attr_e( 'Inspect Commercial to Residential Repurposing', 'vpdl-theme' ); ?>">
							<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=80" alt="<?php esc_attr_e( 'Commercial Class MA Conversion Facade', 'vpdl-theme' ); ?>" width="900" height="600" loading="lazy" decoding="async">
							<span class="vpdl-gallery-zoom-badge" aria-hidden="true">⤢</span>
						</button>
						<figcaption class="vpdl-gallery-caption">
							<span class="vpdl-gallery-tag"><?php esc_html_e( 'Class MA Conversion', 'vpdl-theme' ); ?></span>
							<strong><?php esc_html_e( 'Commercial to Residential Repurposing', 'vpdl-theme' ); ?></strong>
							<small><?php esc_html_e( 'Northern England Multi-Unit Scheme', 'vpdl-theme' ); ?></small>
						</figcaption>
					</figure>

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
								<div class="vpdl-hub-item vpdl-is-active" data-hub="newport">
									<span class="vpdl-hub-dot" aria-hidden="true"></span>
									<div class="vpdl-hub-item-body">
										<div class="vpdl-hub-title-row">
											<strong><?php esc_html_e( 'South Wales & Newport Hub', 'vpdl-theme' ); ?></strong>
											<span class="vpdl-hub-status-pill"><?php esc_html_e( 'Active Lead Hub', 'vpdl-theme' ); ?></span>
										</div>
										<small><?php esc_html_e( 'Coverage: Newport, Cardiff, Caerphilly, Monmouthshire, Swansea', 'vpdl-theme' ); ?></small>
									</div>
								</div>

								<div class="vpdl-hub-item" data-hub="bristol">
									<span class="vpdl-hub-dot" aria-hidden="true"></span>
									<div class="vpdl-hub-item-body">
										<div class="vpdl-hub-title-row">
											<strong><?php esc_html_e( 'Bristol & West of England Hub', 'vpdl-theme' ); ?></strong>
											<span class="vpdl-hub-status-pill"><?php esc_html_e( 'Active Live Sites', 'vpdl-theme' ); ?></span>
										</div>
										<small><?php esc_html_e( 'Coverage: Clifton, Bedminster, Filton, Bath, North Somerset', 'vpdl-theme' ); ?></small>
									</div>
								</div>

								<div class="vpdl-hub-item" data-hub="london">
									<span class="vpdl-hub-dot" aria-hidden="true"></span>
									<div class="vpdl-hub-item-body">
										<div class="vpdl-hub-title-row">
											<strong><?php esc_html_e( 'Greater London & Hayes Hub', 'vpdl-theme' ); ?></strong>
											<span class="vpdl-hub-status-pill"><?php esc_html_e( 'Active Live Sites', 'vpdl-theme' ); ?></span>
										</div>
										<small><?php esc_html_e( 'Coverage: Hayes, Hillingdon, Ealing, Hounslow, West London', 'vpdl-theme' ); ?></small>
									</div>
								</div>

								<div class="vpdl-hub-item" data-hub="north">
									<span class="vpdl-hub-dot" aria-hidden="true"></span>
									<div class="vpdl-hub-item-body">
										<div class="vpdl-hub-title-row">
											<strong><?php esc_html_e( 'Northern England Regional Hub', 'vpdl-theme' ); ?></strong>
											<span class="vpdl-hub-status-pill"><?php esc_html_e( 'Active Conversions', 'vpdl-theme' ); ?></span>
										</div>
										<small><?php esc_html_e( 'Coverage: Leeds, Manchester, Sheffield commercial Class MA conversions', 'vpdl-theme' ); ?></small>
									</div>
								</div>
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