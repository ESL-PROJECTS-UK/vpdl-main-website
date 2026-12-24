<?php
// About page template for VPDL.
// Template Name: About
// Template Post Type: page

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- About page -->
<main id="vpdl-primary" class="vpdl-about-page-wrapper">

	<!-- Top backdrop and hero -->
	<div class="vpdl-about-top-backdrop">
		<!-- Breadcrumb -->
		<div class="vpdl-breadcrumb-section">
			<div class="vpdl-container vpdl-breadcrumb-container">
				<nav class="vpdl-breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>" itemscope itemtype="https://schema.org/BreadcrumbList">
					<span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="item">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
								<polyline points="9 22 9 12 15 12 15 22"></polyline>
							</svg>
							<span itemprop="name"><?php esc_html_e( 'Home', 'vpdl-theme' ); ?></span>
						</a>
						<meta itemprop="position" content="1">
					</span>
					<span class="vpdl-separator" aria-hidden="true">/</span>
					<span class="vpdl-current" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
						<span itemprop="name"><?php esc_html_e( 'About Practice', 'vpdl-theme' ); ?></span>
						<meta itemprop="position" content="2">
					</span>
				</nav>
			</div>
		</div>

		<!-- Hero section -->
		<section class="vpdl-about-hero vpdl-centered-hero" id="vpdl-about-hero">
			<div class="vpdl-container vpdl-hero-container" data-reveal>
				<h1>
					<?php
					echo wp_kses(
						__( 'MORE THAN JUST ARCHITECTS.<br><span class="vpdl-highlight-brand">INTEGRATED DESIGN &amp; DEVELOPMENT.</span>', 'vpdl-theme' ),
						array(
							'br'   => array(),
							'span' => array( 'class' => array() ),
						)
					);
					?>
				</h1>
				<p class="vpdl-about-hero-lead">
					<?php esc_html_e( 'VPDL provides comprehensive project management, civil and structural engineering, planning design, and property investment consultancy across Wales, South West England (Newport/Bristol), Northern England, and Greater London. Registered in England.', 'vpdl-theme' ); ?>
				</p>
			</div>
		</section>
	</div>

	<!-- Philosophy cards -->
	<section class="vpdl-container vpdl-about-philosophy-section" id="vpdl-philosophy">
		<div class="vpdl-philosophy-grid" data-reveal>

			<!-- Pillar 1 -->
			<div class="vpdl-phil-card">
				<div class="vpdl-phil-header">
					<span class="vpdl-phil-code"><?php esc_html_e( '01 / PROJECT & PROPERTY MANAGEMENT', 'vpdl-theme' ); ?></span>
					<div class="vpdl-phil-icon-badge vpdl-badge-red">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
					</div>
				</div>
				<h3><?php esc_html_e( 'Full-Lifecycle Governance', 'vpdl-theme' ); ?></h3>
				<p><?php esc_html_e( 'Our integrated Property Management Team (IPM) and Project Management Consultancy (PMC) deliver comprehensive management solutions for commercial and residential developments from conception to completion.', 'vpdl-theme' ); ?></p>
			</div>

			<!-- Pillar 2 -->
			<div class="vpdl-phil-card">
				<div class="vpdl-phil-header">
					<span class="vpdl-phil-code"><?php esc_html_e( '02 / DEVELOPMENT CONSULTING', 'vpdl-theme' ); ?></span>
					<div class="vpdl-phil-icon-badge vpdl-badge-purple">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><line x1="22" y1="12" x2="18" y2="12"></line><line x1="6" y1="12" x2="2" y2="12"></line><line x1="12" y1="6" x2="12" y2="2"></line><line x1="12" y1="22" x2="12" y2="18"></line></svg>
					</div>
				</div>
				<h3><?php esc_html_e( 'Asset Value Maximization', 'vpdl-theme' ); ?></h3>
				<p><?php esc_html_e( 'We provide implementable solutions to planning, architectural, and development challenges, helping clients and investors maximize asset values across sites, buildings, and conversion schemes.', 'vpdl-theme' ); ?></p>
			</div>

			<!-- Pillar 3 -->
			<div class="vpdl-phil-card">
				<div class="vpdl-phil-header">
					<span class="vpdl-phil-code"><?php esc_html_e( '03 / STRUCTURAL & BUILDING CONSULTANCY', 'vpdl-theme' ); ?></span>
					<div class="vpdl-phil-icon-badge vpdl-badge-blue">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
					</div>
				</div>
				<h3><?php esc_html_e( 'Engineering Rigour & Surveying', 'vpdl-theme' ); ?></h3>
				<p><?php esc_html_e( 'Backed by over 25 years of structural design experience across concrete, steel, and timber, we offer complete building surveying, calculations, and inspection packages up to RIBA Stage 4.', 'vpdl-theme' ); ?></p>
			</div>

		</div>
	</section>

	<!-- Methodology section -->
	<section class="vpdl-about-zone vpdl-about-methodology-zone" id="vpdl-methodology">
		<div class="vpdl-container">
			<div class="vpdl-about-grid" data-reveal>

				<div class="vpdl-about-visual-cluster">
					<div class="vpdl-about-img-large">
						<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'VPDL Architectural & Engineering Studio', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy" decoding="async">
					</div>
					<div class="vpdl-about-img-small">
						<img src="https://images.unsplash.com/photo-1541888946425-d0fbb186c5f8?auto=format&fit=crop&w=600&q=80" alt="<?php esc_attr_e( 'Structural Engineering and Site Verification', 'vpdl-theme' ); ?>" width="600" height="400" loading="lazy" decoding="async">
					</div>
				</div>

				<div class="vpdl-about-copy">
					<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Methodology & Values', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'IN-HOUSE SPECIALISTS.<br><span class="vpdl-text-brand-purple">END-TO-END EXECUTION.</span>', 'vpdl-theme' ),
							array(
								'br'   => array(),
								'span' => array( 'class' => array() ),
							)
						);
						?>
					</h2>
					<p class="vpdl-about-methodology-lead">
						<?php esc_html_e( 'Our practice brings together designers, technicians, surveyors, and planning consultants under one roof. We reduce delivery fragmentation by providing 360-degree coordination between structural engineers, contractors, insurers, and letting agents.', 'vpdl-theme' ); ?>
					</p>

					<div class="vpdl-value-cards">
						<div class="vpdl-value-card">
							<div class="vpdl-value-icon-box vpdl-badge-red">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
							</div>
							<div>
								<strong><?php esc_html_e( 'Regional Presence Across the UK', 'vpdl-theme' ); ?></strong>
								<p><?php esc_html_e( 'Established operations across Newport, Bristol, Wales, Northern England, and Greater London.', 'vpdl-theme' ); ?></p>
							</div>
						</div>

						<div class="vpdl-value-card">
							<div class="vpdl-value-icon-box vpdl-badge-purple">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
							</div>
							<div>
								<strong><?php esc_html_e( 'Free Initial Consultations', 'vpdl-theme' ); ?></strong>
								<p><?php esc_html_e( 'While competitors often charge upfront consultation fees, we provide property owners with initial planning and feasibility advice free of charge.', 'vpdl-theme' ); ?></p>
							</div>
						</div>

						<div class="vpdl-value-card">
							<div class="vpdl-value-icon-box vpdl-badge-blue">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
							</div>
							<div>
								<strong><?php esc_html_e( 'BIM & Technology Integration', 'vpdl-theme' ); ?></strong>
								<p><?php esc_html_e( 'Integrating Building Information Modeling (BIM) and drone surveys to optimize project timelines, streamline costs, and support Net Zero sustainability goals.', 'vpdl-theme' ); ?></p>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- Leadership section (SVG avatars only, no personal names) -->
	<section class="vpdl-leadership-section" id="vpdl-executive-leadership">
		<div class="vpdl-container">
			<div class="vpdl-leadership-header">
				<div>
					<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Executive Directorate', 'vpdl-theme' ); ?></div>
					<h2 class="vpdl-leadership-title">
						<?php
						echo wp_kses(
							__( 'EXPERT CONSULTANTS<br><span class="vpdl-text-brand-purple">DRIVING EVERY PROJECT.</span>', 'vpdl-theme' ),
							array(
								'br'   => array(),
								'span' => array( 'class' => array() ),
							)
						);
						?>
					</h2>
				</div>
				<p class="vpdl-leadership-subtitle">
					<?php esc_html_e( 'Our directors and lead consultants bring over 50 years of collective experience across civil and structural engineering, operations management, and enterprise IT systems.', 'vpdl-theme' ); ?>
				</p>
			</div>

			<div class="vpdl-leadership-grid" data-reveal>

				<!-- Role 1 -->
				<article class="vpdl-leader-card">
					<div class="vpdl-leader-photo" style="display:flex;align-items:center;justify-content:center;background:#f3f4f6;min-height:240px;">
						<svg viewBox="0 0 64 64" width="96" height="96" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="32" cy="22" r="10"></circle>
							<path d="M14 54c0-10 8-16 18-16s18 6 18 16"></path>
						</svg>
					</div>
					<div class="vpdl-leader-info">
						<div class="vpdl-leader-head-meta">
							<small><?php esc_html_e( 'Founder & Principal Consultant', 'vpdl-theme' ); ?></small>
							<span class="vpdl-leader-creds"><?php esc_html_e( '25+ Yrs Experience', 'vpdl-theme' ); ?></span>
						</div>
						<h3><?php esc_html_e( 'Principal Consultant', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Leads construction and infrastructure projects, overseeing major commercial and residential schemes from conception to completion.', 'vpdl-theme' ); ?></p>
					</div>
				</article>

				<!-- Role 2 -->
				<article class="vpdl-leader-card">
					<div class="vpdl-leader-photo" style="display:flex;align-items:center;justify-content:center;background:#f3f4f6;min-height:240px;">
						<svg viewBox="0 0 64 64" width="96" height="96" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="32" cy="22" r="10"></circle>
							<path d="M14 54c0-10 8-16 18-16s18 6 18 16"></path>
						</svg>
					</div>
					<div class="vpdl-leader-info">
						<div class="vpdl-leader-head-meta">
							<small><?php esc_html_e( 'Director', 'vpdl-theme' ); ?></small>
							<span class="vpdl-leader-creds"><?php esc_html_e( '10+ Yrs HR Leadership', 'vpdl-theme' ); ?></span>
						</div>
						<h3><?php esc_html_e( 'Operations Director', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Directs organizational governance, diversity & inclusion initiatives, policy compliance, employee relations, and strategic performance management.', 'vpdl-theme' ); ?></p>
					</div>
				</article>

				<!-- Role 3 -->
				<article class="vpdl-leader-card">
					<div class="vpdl-leader-photo" style="display:flex;align-items:center;justify-content:center;background:#f3f4f6;min-height:240px;">
						<svg viewBox="0 0 64 64" width="96" height="96" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="32" cy="22" r="10"></circle>
							<path d="M14 54c0-10 8-16 18-16s18 6 18 16"></path>
						</svg>
					</div>
					<div class="vpdl-leader-info">
						<div class="vpdl-leader-head-meta">
							<small><?php esc_html_e( 'Director & IT Manager', 'vpdl-theme' ); ?></small>
							<span class="vpdl-leader-creds"><?php esc_html_e( '15+ Yrs Tech Systems', 'vpdl-theme' ); ?></span>
						</div>
						<h3><?php esc_html_e( 'IT & BIM Director', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Certified System & Network Administrator directing business-relevant software integration, technical operations, and enterprise data security.', 'vpdl-theme' ); ?></p>
					</div>
				</article>

			</div>
		</div>
	</section>

	<!-- Timeline section -->
	<section class="vpdl-timeline-section" id="vpdl-chronology">
		<div class="vpdl-container">
			<div class="vpdl-mono-tag vpdl-mb-12"><?php esc_html_e( 'Chronology', 'vpdl-theme' ); ?></div>
			<h2 class="vpdl-timeline-title">
				<?php
				echo wp_kses(
					__( 'INSTITUTIONAL GROWTH &amp;<br><span class="vpdl-text-brand-purple">BENCHMARKS.</span>', 'vpdl-theme' ),
					array(
						'br'   => array(),
						'span' => array( 'class' => array() ),
					)
				);
				?>
			</h2>

			<div class="vpdl-timeline-grid" data-reveal>
				<div class="vpdl-timeline-item">
					<div class="vpdl-timeline-item-top">
						<span class="vpdl-timeline-year">2013</span>
						<span class="vpdl-timeline-tag vpdl-tag-red"><?php esc_html_e( 'Market Launch', 'vpdl-theme' ); ?></span>
					</div>
					<h4><?php esc_html_e( 'Practice Foundation', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'VPDL commenced providing development services to UK property owners and commercial clients, covering structural design and building works.', 'vpdl-theme' ); ?></p>
				</div>

				<div class="vpdl-timeline-item">
					<div class="vpdl-timeline-item-top">
						<span class="vpdl-timeline-year">2018</span>
						<span class="vpdl-timeline-tag vpdl-tag-purple"><?php esc_html_e( 'Regional Hubs', 'vpdl-theme' ); ?></span>
					</div>
					<h4><?php esc_html_e( 'Regional Expansion', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Expanded operations across Newport, Bristol, and Northern England, growing buy-to-let sourcing and structural surveying.', 'vpdl-theme' ); ?></p>
				</div>

				<div class="vpdl-timeline-item">
					<div class="vpdl-timeline-item-top">
						<span class="vpdl-timeline-year">2022</span>
						<span class="vpdl-timeline-tag vpdl-tag-blue"><?php esc_html_e( 'Cross-Border', 'vpdl-theme' ); ?></span>
					</div>
					<h4><?php esc_html_e( 'Commercial & Residential Growth', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Delivered major commercial, industrial, and residential design packages across multiple regions.', 'vpdl-theme' ); ?></p>
				</div>

				<div class="vpdl-timeline-item">
					<div class="vpdl-timeline-item-top">
						<span class="vpdl-timeline-year">2026</span>
						<span class="vpdl-timeline-tag vpdl-tag-red"><?php esc_html_e( 'Today', 'vpdl-theme' ); ?></span>
					</div>
					<h4><?php esc_html_e( 'Integrated Ecosystem', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'A full-spectrum practice offering 360-degree coordination, referral partnerships, and end-to-end design-build governance.', 'vpdl-theme' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- Governance bar -->
	<section class="vpdl-container vpdl-about-governance-section" id="vpdl-governance">
		<div class="vpdl-governance-bar" data-reveal>
			<div class="vpdl-gov-item">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-red)" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
				<div>
					<strong><?php esc_html_e( 'Full Design-to-Build Oversight', 'vpdl-theme' ); ?></strong>
					<span><?php esc_html_e( 'Seamless coordination between structural engineers, planning officers, contractors, and insurers.', 'vpdl-theme' ); ?></span>
				</div>
			</div>
			<div class="vpdl-gov-item">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-purple)" stroke-width="2" aria-hidden="true" focusable="false"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
				<div>
					<strong><?php esc_html_e( 'Established Track Record', 'vpdl-theme' ); ?></strong>
					<span><?php esc_html_e( 'Serving commercial, residential, and institutional property developers continuously since 2013.', 'vpdl-theme' ); ?></span>
				</div>
			</div>
			<div class="vpdl-gov-item">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-blue)" stroke-width="2" aria-hidden="true" focusable="false"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
				<div>
					<strong><?php esc_html_e( 'Enterprise Cloud Infrastructure', 'vpdl-theme' ); ?></strong>
					<span><?php esc_html_e( 'Secure cloud management systems supporting client document integrity and project transparency.', 'vpdl-theme' ); ?></span>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>