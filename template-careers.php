<?php
/**
 * Template Name: Careers
 * Template Post Type: page
 *
 * Dynamic Careers & Practice Opportunities: VPDL (Pulse API + Local Fallback).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_apply_url = home_url( '/career-single' );
$vpdl_careers   = array();

// 1. Primary: Fetch from Pulse plugin REST API via existing bridge in functions.php.
if ( function_exists( 'planning_vpdl_fetch_pulse_data' ) ) {
	$remote = planning_vpdl_fetch_pulse_data(
		'/pulse-data',
		array(
			'resource' => 'careers',
			'limit'    => 100,
		),
		300 // Cache for 5 minutes.
	);

	if ( ! is_wp_error( $remote ) && is_array( $remote ) ) {
		if ( isset( $remote['careers'] ) && is_array( $remote['careers'] ) ) {
			$vpdl_careers = $remote['careers'];
		} elseif ( isset( $remote['items'] ) && is_array( $remote['items'] ) ) {
			$vpdl_careers = $remote['items'];
		}
	}
}

// 2. Fallback: Existing theme helper if present.
if ( empty( $vpdl_careers ) && function_exists( 'vpdl_get_all_careers' ) ) {
	$local_helper = vpdl_get_all_careers();
	if ( is_array( $local_helper ) && ! empty( $local_helper ) ) {
		$vpdl_careers = $local_helper;
	}
}

// 3. Fallback: Local option saved by views/website/page-careers.php.
if ( empty( $vpdl_careers ) ) {
	$local_opt = get_option( 'vpdl_web_careers_list', array() );
	if ( is_array( $local_opt ) && ! empty( $local_opt ) ) {
		$vpdl_careers = array_values( $local_opt );
	}
}

$vpdl_job_postings_graph = array(
	array(
		'@type'           => 'BreadcrumbList',
		'@id'             => home_url( '/careers#breadcrumb' ),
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
				'name'     => __( 'Careers & Practice Opportunities', 'vpdl-theme' ),
				'item'     => home_url( '/careers' ),
			),
		),
	),
);

foreach ( $vpdl_careers as $vpdl_job_item ) {
	$posting = array(
		'@type'              => 'JobPosting',
		'title'              => (string) ( $vpdl_job_item['title'] ?? '' ),
		'description'        => (string) ( $vpdl_job_item['short_desc'] ?? '' ),
		'identifier'         => array(
			'@type' => 'PropertyValue',
			'name'  => 'VPDL',
			'value' => (string) ( $vpdl_job_item['code'] ?? '' ),
		),
		'datePosted'         => '2026-01-15',
		'employmentType'     => 'FULL_TIME',
		'hiringOrganization' => array(
			'@type'  => 'Organization',
			'name'   => 'Volume Planning & Developments Ltd',
			'sameAs' => home_url( '/' ),
		),
		'jobLocation'        => array(
			'@type'   => 'Place',
			'address' => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => (string) ( $vpdl_job_item['location'] ?? 'United Kingdom' ),
				'addressCountry'  => 'GB',
			),
		),
	);

	if ( ! empty( $vpdl_job_item['salary_min'] ) && ! empty( $vpdl_job_item['salary_max'] ) ) {
		$posting['baseSalary'] = array(
			'@type'    => 'MonetaryAmount',
			'currency' => 'GBP',
			'value'    => array(
				'@type'    => 'QuantitativeValue',
				'minValue' => (int) $vpdl_job_item['salary_min'],
				'maxValue' => (int) $vpdl_job_item['salary_max'],
				'unitText' => 'YEAR',
			),
		);
	}

	$vpdl_job_postings_graph[] = $posting;
}

$vpdl_careers_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => $vpdl_job_postings_graph,
);

get_header();
?>

	<!-- Schema.org JSON-LD Structured Data: Breadcrumbs + Dynamic JobPosting Graph -->
	<script type="application/ld+json">
	<?php echo wp_json_encode( $vpdl_careers_schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<main id="vpdl-primary" class="vpdl-careers-page-wrapper">

		<!-- Top Light Backdrop: Brand Gradient Tint + Architectural Grid -->
		<div class="vpdl-careers-top-backdrop">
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
						<span class="vpdl-current" aria-current="page"><?php esc_html_e( 'Careers & Opportunities', 'vpdl-theme' ); ?></span>
					</nav>
				</div>
			</div>

			<section class="vpdl-careers-hero vpdl-centered-hero" id="vpdl-careers-hero">
				<div class="vpdl-container vpdl-hero-container" data-reveal>
					<h1>
						<?php
						echo wp_kses(
							__( 'BUILD YOUR CAREER WITH <span class="vpdl-highlight-brand">VPDL.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="vpdl-careers-hero-lead">
						<?php esc_html_e( 'Volume Planning and Developments Limited (VPDL) brings together chartered engineers, planning consultants, architectural designers, technicians, and project managers under one accountable roof. Operating across Wales, South West England (Newport/Bristol), Northern England, and international development hubs, we are expanding our multidisciplinary team to meet growing UK property and construction demands.', 'vpdl-theme' ); ?>
					</p>
				</div>
			</section>
		</div>

		<!-- Why Work at VPDL Culture Matrix -->
		<section class="vpdl-container vpdl-careers-culture-section" id="vpdl-careers-culture">
			<div class="vpdl-careers-culture-banner" data-reveal>
				<div class="vpdl-culture-card">
					<div class="vpdl-culture-icon vpdl-badge-red">
						<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
					</div>
					<div>
						<h3><?php esc_html_e( '360° Multidisciplinary Practice', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Collaborate across architectural concept design, structural Eurocode calculations, party wall surveying, and on-site building works without discipline silos.', 'vpdl-theme' ); ?></p>
					</div>
				</div>

				<div class="vpdl-culture-card">
					<div class="vpdl-culture-icon vpdl-badge-purple">
						<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
					</div>
					<div>
						<h3><?php esc_html_e( 'Regional Hubs & Global Scope', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Gain direct exposure to high-yield residential conversions, Class MA repurposing schemes, and cross-border commercial and industrial development schemes.', 'vpdl-theme' ); ?></p>
					</div>
				</div>

				<div class="vpdl-culture-card">
					<div class="vpdl-culture-icon vpdl-badge-blue">
						<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
					</div>
					<div>
						<h3><?php esc_html_e( 'BIM & Enterprise Cloud Platforms', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Design using advanced Building Information Modeling (BIM), laser point-cloud surveys, and secure cloud management systems guided by in-house IT leadership.', 'vpdl-theme' ); ?></p>
					</div>
				</div>
			</div>
		</section>

		<!-- Dynamic Open Positions List -->
		<section class="vpdl-container vpdl-careers-positions-section" id="vpdl-open-positions">
			<div class="vpdl-section-title-wrap vpdl-mb-30" data-reveal>
				<h2 class="vpdl-careers-section-heading"><?php esc_html_e( 'EXPLORE OPEN POSITIONS', 'vpdl-theme' ); ?></h2>
				<p class="vpdl-careers-section-subtext"><?php esc_html_e( 'We are welcoming applications across structural design, statutory town planning, 3D architectural delivery, and site project management.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="vpdl-positions-list" data-reveal>
				<?php if ( empty( $vpdl_careers ) ) : ?>
					<article class="vpdl-position-card">
						<h3><?php esc_html_e( 'No Open Positions Currently Listed', 'vpdl-theme' ); ?></h3>
						<p class="vpdl-pos-desc"><?php esc_html_e( 'We are always pleased to hear from chartered structural engineers, town planners, and architectural designers. Send your CV directly to our practice desk.', 'vpdl-theme' ); ?></p>
					</article>
				<?php else : ?>
					<?php foreach ( $vpdl_careers as $vpdl_job ) : ?>
						<?php
						$slug      = (string) ( $vpdl_job['slug'] ?? '' );
						$tag_color = (string) ( $vpdl_job['tag_color'] ?? 'blue' );
						$tag_cls   = 'vpdl-tag-' . ( in_array( $tag_color, array( 'blue', 'red', 'purple' ), true ) ? $tag_color : 'blue' );
						$role_url  = add_query_arg( array( 'role' => $slug ), $vpdl_apply_url );
						$tags_raw  = (string) ( $vpdl_job['tags'] ?? '' );
						$tags_list = array_filter( array_map( 'trim', explode( ',', $tags_raw ) ) );
						?>
						<article class="vpdl-position-card" id="vpdl-role-<?php echo esc_attr( $slug ); ?>">
							<div class="vpdl-pos-header">
								<div>
									<div class="vpdl-pos-top-badge-row">
										<?php if ( ! empty( $vpdl_job['discipline'] ) ) : ?>
											<span class="vpdl-discipline-tag <?php echo esc_attr( $tag_cls ); ?>"><?php echo esc_html( (string) $vpdl_job['discipline'] ); ?></span>
										<?php endif; ?>
										<?php if ( ! empty( $vpdl_job['status'] ) ) : ?>
											<span class="vpdl-status-live-tag"><?php echo esc_html( (string) $vpdl_job['status'] ); ?></span>
										<?php endif; ?>
									</div>
									<h3><?php echo esc_html( (string) ( $vpdl_job['title'] ?? '' ) ); ?></h3>
									<div class="vpdl-pos-meta">
										<?php if ( ! empty( $vpdl_job['location'] ) ) : ?>
											<span><?php echo esc_html( '📍 ' . $vpdl_job['location'] ); ?></span>
										<?php endif; ?>
										<?php if ( ! empty( $vpdl_job['employment_type'] ) ) : ?>
											<span><?php echo esc_html( '⏱ ' . $vpdl_job['employment_type'] ); ?></span>
										<?php endif; ?>
										<?php if ( ! empty( $vpdl_job['experience'] ) ) : ?>
											<span><?php echo esc_html( '💼 ' . $vpdl_job['experience'] ); ?></span>
										<?php endif; ?>
										<?php if ( ! empty( $vpdl_job['salary'] ) ) : ?>
											<span><?php echo esc_html( '💷 ' . $vpdl_job['salary'] ); ?></span>
										<?php endif; ?>
									</div>
								</div>
								<a href="<?php echo esc_url( $role_url ); ?>" class="vpdl-btn-brand-submit vpdl-btn-apply-compact">
									<span><?php esc_html_e( 'Enquire to Apply', 'vpdl-theme' ); ?></span>
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
								</a>
							</div>
							<?php if ( ! empty( $vpdl_job['short_desc'] ) ) : ?>
								<p class="vpdl-pos-desc"><?php echo esc_html( (string) $vpdl_job['short_desc'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $tags_list ) ) : ?>
								<div class="vpdl-pos-tags">
									<?php foreach ( $tags_list as $tg ) : ?>
										<span><?php echo esc_html( $tg ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</section>

	</main>

<?php get_footer(); ?>