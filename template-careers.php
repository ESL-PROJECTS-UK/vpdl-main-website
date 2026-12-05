<?php
/**
 * Template Name: Careers
 * Template Post Type: page
 *
 * Careers & Practice Opportunities: VPDL.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_careers_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => home_url( '/careers#breadcrumb' ),
			'itemListElement' => array(
				array(
					'@type'     => 'ListItem',
					'position'  => 1,
					'name'      => __( 'Home', 'vpdl-theme' ),
					'item'      => home_url( '/' ),
				),
				array(
					'@type'     => 'ListItem',
					'position'  => 2,
					'name'      => __( 'Careers & Practice Opportunities', 'vpdl-theme' ),
					'item'      => home_url( '/careers' ),
				),
			),
		),
		array(
			'@type'          => 'JobPosting',
			'title'          => __( 'Senior / Chartered Structural Design Engineer', 'vpdl-theme' ),
			'description'    => __( 'Lead structural Eurocode calculations, steel connection schedules, and foundation engineering for residential extensions and multi-storey builds across the South West and Wales.', 'vpdl-theme' ),
			'identifier'     => array(
				'@type'  => 'PropertyValue',
				'name'   => 'VPDL',
				'value'  => 'SDM-2026-01',
			),
			'datePosted'     => '2026-01-15',
			'employmentType' => 'FULL_TIME',
			'hiringOrganization' => array(
				'@type'  => 'Organization',
				'name'   => 'Volume Planning & Developments Ltd',
				'sameAs' => home_url( '/' ),
			),
			'jobLocation'    => array(
				'@type'    => 'Place',
				'address'  => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => 'Newport / Bristol Hub',
					'addressRegion'   => 'South Wales & South West',
					'addressCountry'  => 'GB',
				),
			),
		),
	),
);

$vpdl_apply_url = home_url( '/career-single' );

get_header();
?>

	<!-- Schema.org JSON-LD Structured Data: Breadcrumbs + JobPosting Graph -->
	<script type="application/ld+json">
	<?php echo wp_json_encode( $vpdl_careers_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<!-- =========================================================
	     CAREERS & OPPORTUNITIES - VOLUME PLANNING & DEVELOPMENTS LTD
	     ========================================================= -->
	<main class="careers-page-wrapper">

		<!-- Top Light Backdrop: Brand Gradient Tint + Architectural Grid -->
		<div class="careers-top-backdrop">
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
						<span class="current" aria-current="page"><?php esc_html_e( 'Careers & Opportunities', 'vpdl-theme' ); ?></span>
					</nav>
				</div>
			</div>

			<!-- Centered Careers Hero Section -->
			<section class="careers-hero centered-hero">
				<div class="container hero-container" data-reveal>
					<h1>
						<?php
						echo wp_kses(
							__( 'BUILD YOUR CAREER WITH <span class="highlight-brand">VPDL.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="careers-hero-lead">
						<?php esc_html_e( 'Volume Planning and Developments Limited (VPDL) brings together chartered engineers, planning consultants, architectural designers, technicians, and project managers under one accountable roof. Operating across Wales, South West England (Newport/Bristol), Northern England, and international development hubs, we are expanding our multidisciplinary team to meet growing UK property and construction demands.', 'vpdl-theme' ); ?>
					</p>
				</div>
			</section>
		</div>

		<!-- Why Work at VPDL Culture Matrix -->
		<section class="container careers-culture-section">
			<div class="careers-culture-banner" data-reveal>
				<div class="culture-card">
					<div class="culture-icon badge-red">
						<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
					</div>
					<div>
						<h3><?php esc_html_e( '360° Multidisciplinary Practice', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Collaborate across architectural concept design, structural Eurocode calculations, party wall surveying, and on-site building works without discipline silos.', 'vpdl-theme' ); ?></p>
					</div>
				</div>

				<div class="culture-card">
					<div class="culture-icon badge-purple">
						<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
					</div>
					<div>
						<h3><?php esc_html_e( 'Regional Hubs & Global Scope', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Gain direct exposure to high-yield residential conversions, Class MA repurposing schemes, and cross-border commercial and industrial development schemes.', 'vpdl-theme' ); ?></p>
					</div>
				</div>

				<div class="culture-card">
					<div class="culture-icon badge-blue">
						<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
					</div>
					<div>
						<h3><?php esc_html_e( 'BIM & Enterprise Cloud Platforms', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Design using advanced Building Information Modeling (BIM), laser point-cloud surveys, and secure cloud management systems guided by in-house IT leadership.', 'vpdl-theme' ); ?></p>
					</div>
				</div>
			</div>
		</section>

		<!-- Open Positions Grid -->
		<section class="container careers-positions-section">
			<div class="section-title-wrap mb-30" data-reveal>
				<h2 class="careers-section-heading"><?php esc_html_e( 'EXPLORE OPEN POSITIONS', 'vpdl-theme' ); ?></h2>
				<p class="careers-section-subtext"><?php esc_html_e( 'We are welcoming applications across structural design, statutory town planning, 3D architectural delivery, and site project management.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="positions-list" data-reveal>

				<!-- Role 01: Structural Engineer -->
				<article class="position-card" id="role-structural">
					<div class="pos-header">
						<div>
							<div class="pos-top-badge-row">
								<span class="discipline-tag tag-blue"><?php esc_html_e( 'Structural Engineering (SDM)', 'vpdl-theme' ); ?></span>
								<span class="status-live-tag"><?php esc_html_e( 'Active Recruitment', 'vpdl-theme' ); ?></span>
							</div>
							<h3><?php esc_html_e( 'Senior / Chartered Structural Design Engineer', 'vpdl-theme' ); ?></h3>
							<div class="pos-meta">
								<span><?php esc_html_e( '📍 Newport / Bristol Hub · Hybrid', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '⏱ Full-Time (Permanent)', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '💼 5+ Years UK Practice', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '💷 £45,000 – £58,000 + Benefits', 'vpdl-theme' ); ?></span>
							</div>
						</div>
						<a href="<?php echo esc_url( $vpdl_apply_url ); ?>" class="btn-brand-submit btn-apply-compact">
							<span><?php esc_html_e( 'Enquire to Apply', 'vpdl-theme' ); ?></span>
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
						</a>
					</div>
					<p class="pos-desc">
						<?php esc_html_e( 'Lead structural engineering calculations and detail drafting for residential house extensions, steel frame knockouts (RSJ/box frames), reinforced concrete foundations, and multi-storey commercial conversions up to RIBA Stage 4. You will work alongside our founder and lead structural consultant (25+ years experience) to interface directly with local authority Building Control and private approved inspectors.', 'vpdl-theme' ); ?>
					</p>
					<div class="pos-tags">
						<span><?php esc_html_e( 'Steel (BS EN 1993)', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Concrete & Raft Foundations', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Building Control Sign-Off', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'MasterSeries / Tedds', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'RIBA Stages 1–4', 'vpdl-theme' ); ?></span>
					</div>
				</article>

				<!-- Role 02: Planning Consultant & PDM Coordinator -->
				<article class="position-card" id="role-planning">
					<div class="pos-header">
						<div>
							<div class="pos-top-badge-row">
								<span class="discipline-tag tag-red"><?php esc_html_e( 'Planning Design Management (PDM)', 'vpdl-theme' ); ?></span>
								<span class="status-live-tag"><?php esc_html_e( 'Active Recruitment', 'vpdl-theme' ); ?></span>
							</div>
							<h3><?php esc_html_e( 'Chartered Town Planning Consultant & PDM Lead', 'vpdl-theme' ); ?></h3>
							<div class="pos-meta">
								<span><?php esc_html_e( '📍 London / Newport Studio · Hybrid', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '⏱ Full-Time', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '💼 3+ Years Planning Consultancy', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '💷 £38,000 – £48,000 + Bonus', 'vpdl-theme' ); ?></span>
							</div>
						</div>
						<a href="<?php echo esc_url( $vpdl_apply_url ); ?>" class="btn-brand-submit btn-apply-compact">
							<span><?php esc_html_e( 'Enquire to Apply', 'vpdl-theme' ); ?></span>
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
						</a>
					</div>
					<p class="pos-desc">
						<?php esc_html_e( 'Lead statutory planning appraisals, Design & Access Statements (DAS), Class MA prior approval submissions, and lawful development certificates. You will negotiate directly with local planning officers across Newport, Bristol, Cardiff, London, and Northern England to de-risk investment assets and unlock development potential.', 'vpdl-theme' ); ?>
					</p>
					<div class="pos-tags">
						<span><?php esc_html_e( 'Town Planning Appeals', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Permitted Development (GPDO 2015)', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Class MA Conversions', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Section 106 Negotiations', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'LPA Officer Liaison', 'vpdl-theme' ); ?></span>
					</div>
				</article>

				<!-- Role 03: Architectural Designer & 3D Visualiser -->
				<article class="position-card" id="role-architecture">
					<div class="pos-header">
						<div>
							<div class="pos-top-badge-row">
								<span class="discipline-tag tag-purple"><?php esc_html_e( 'Architectural Design (ARC)', 'vpdl-theme' ); ?></span>
								<span class="status-live-tag"><?php esc_html_e( 'Active Recruitment', 'vpdl-theme' ); ?></span>
							</div>
							<h3><?php esc_html_e( 'Architectural Designer & 3D Visualisation Specialist', 'vpdl-theme' ); ?></h3>
							<div class="pos-meta">
								<span><?php esc_html_e( '📍 London / South Wales Studio', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '⏱ Full-Time', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '💼 2+ Years Technical Architecture', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '💷 £32,000 – £42,000', 'vpdl-theme' ); ?></span>
							</div>
						</div>
						<a href="<?php echo esc_url( $vpdl_apply_url ); ?>" class="btn-brand-submit btn-apply-compact">
							<span><?php esc_html_e( 'Enquire to Apply', 'vpdl-theme' ); ?></span>
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
						</a>
					</div>
					<p class="pos-desc">
						<?php esc_html_e( 'Develop 1:50 general arrangement plans, contextual elevations, high-resolution photorealistic 3D renders, and technical Building Regulations drawing packs. You will collaborate directly with our structural engineering team to ensure aesthetic designs align with structural load paths and building fabric constraints.', 'vpdl-theme' ); ?>
					</p>
					<div class="pos-tags">
						<span><?php esc_html_e( '3D Concept Modeling', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Revit / AutoCAD / SketchUp', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( '1:20 Technical Junctions', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Approved Document L & B', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Residential & Commercial', 'vpdl-theme' ); ?></span>
					</div>
				</article>

				<!-- Role 04: Project Management & Surveyor (PMC/BSM) -->
				<article class="position-card" id="role-management">
					<div class="pos-header">
						<div>
							<div class="pos-top-badge-row">
								<span class="discipline-tag tag-blue"><?php esc_html_e( 'Project Management & Surveying (PMC/BSM)', 'vpdl-theme' ); ?></span>
								<span class="status-live-tag"><?php esc_html_e( 'Active Recruitment', 'vpdl-theme' ); ?></span>
							</div>
							<h3><?php esc_html_e( 'Project Management & Party Wall Surveying Officer', 'vpdl-theme' ); ?></h3>
							<div class="pos-meta">
								<span><?php esc_html_e( '📍 Regional UK / South West · Site & Office', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '⏱ Full-Time', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '💼 4+ Years Site & Surveying Exp', 'vpdl-theme' ); ?></span>
								<span><?php esc_html_e( '💷 £42,000 – £52,000 + Travel', 'vpdl-theme' ); ?></span>
							</div>
						</div>
						<a href="<?php echo esc_url( $vpdl_apply_url ); ?>" class="btn-brand-submit btn-apply-compact">
							<span><?php esc_html_e( 'Enquire to Apply', 'vpdl-theme' ); ?></span>
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
						</a>
					</div>
					<p class="pos-desc">
						<?php esc_html_e( 'Administer JCT minor works and intermediate building contracts, oversee on-site quality verification milestones, manage contractor vetting, and draft statutory Party Wall Act 1996 notices and Schedules of Condition across commercial and residential sites.', 'vpdl-theme' ); ?>
					</p>
					<div class="pos-tags">
						<span><?php esc_html_e( 'JCT Contract Administration', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Party Wall Act 1996 Awards', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Photographic Schedules', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Site Milestone Sign-Off', 'vpdl-theme' ); ?></span>
						<span><?php esc_html_e( 'Contractor Vetting', 'vpdl-theme' ); ?></span>
					</div>
				</article>

			</div>
		</section>

	</main>

<?php get_footer(); ?>