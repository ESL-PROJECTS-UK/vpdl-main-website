<?php
/**
 * Template Name: About
 * Template Post Type: page
 *
 * Corporate Profile & Practice Governance.
 * Executive practice overview, leadership, chronology, and operational model for VPDL.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<!-- =========================================================
     CORPORATE PROFILE / ABOUT US - VOLUME PLANNING & DEVELOPMENTS LTD
     ========================================================= -->
<main class="about-page-wrapper">

	<!-- Top Light Backdrop: Brand Gradient Tint + Architectural Grid -->
	<div class="about-top-backdrop">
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
					<span class="current" aria-current="page"><?php esc_html_e( 'About Practice', 'vpdl-theme' ); ?></span>
				</nav>
			</div>
		</div>

		<!-- Centered Executive Hero Section -->
		<section class="about-hero centered-hero">
			<div class="container hero-container" data-reveal>
				<h1>
					<?php
					echo wp_kses(
						__( 'MORE THAN JUST ARCHITECTS.<br><span class="highlight-brand">INTEGRATED DESIGN &amp; DEVELOPMENT.</span>', 'vpdl-theme' ),
						array(
							'br'   => array(),
							'span' => array( 'class' => array() ),
						)
					);
					?>
				</h1>
				<p class="about-hero-lead">
					<?php esc_html_e( 'Volume Planning & Developments Ltd (VPDL) provides comprehensive project management, civil and structural engineering, planning design, and high-yield property investment consultancy across Wales, South West England (Newport/Bristol), Northern England, and international hubs.', 'vpdl-theme' ); ?>
				</p>
			</div>
		</section>
	</div>

	<!-- Institutional Philosophy Matrix -->
	<section class="container about-philosophy-section">
		<div class="philosophy-grid" data-reveal>

			<!-- Pillar 01 -->
			<div class="phil-card">
				<div class="phil-header">
					<span class="phil-code"><?php esc_html_e( '01 / PROJECT & PROPERTY MANAGEMENT', 'vpdl-theme' ); ?></span>
					<div class="phil-icon-badge badge-red">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
					</div>
				</div>
				<h3><?php esc_html_e( 'Full-Lifecycle Governance', 'vpdl-theme' ); ?></h3>
				<p><?php esc_html_e( 'Our integrated Property Management Team (IPM) and Project Management Consultancy (PMC) deliver comprehensive management solutions for commercial and residential developments from conception to completion.', 'vpdl-theme' ); ?></p>
			</div>

			<!-- Pillar 02 -->
			<div class="phil-card">
				<div class="phil-header">
					<span class="phil-code"><?php esc_html_e( '02 / DEVELOPMENT CONSULTING', 'vpdl-theme' ); ?></span>
					<div class="phil-icon-badge badge-purple">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><line x1="22" y1="12" x2="18" y2="12"></line><line x1="6" y1="12" x2="2" y2="12"></line><line x1="12" y1="6" x2="12" y2="2"></line><line x1="12" y1="22" x2="12" y2="18"></line></svg>
					</div>
				</div>
				<h3><?php esc_html_e( 'Asset Value Maximization', 'vpdl-theme' ); ?></h3>
				<p><?php esc_html_e( 'We provide implementable solutions to planning, architectural, and development challenges, helping clients and investors maximize asset values across sites, buildings, and conversion schemes.', 'vpdl-theme' ); ?></p>
			</div>

			<!-- Pillar 03 -->
			<div class="phil-card">
				<div class="phil-header">
					<span class="phil-code"><?php esc_html_e( '03 / STRUCTURAL & BUILDING CONSULTANCY', 'vpdl-theme' ); ?></span>
					<div class="phil-icon-badge badge-blue">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
					</div>
				</div>
				<h3><?php esc_html_e( 'Engineering Rigour & Surveying', 'vpdl-theme' ); ?></h3>
				<p><?php esc_html_e( 'Backed by over 25 years of structural design experience across concrete, steel, and timber, we offer complete building surveying, calculations, and inspection packages up to RIBA Stage 4.', 'vpdl-theme' ); ?></p>
			</div>

		</div>
	</section>

	<!-- Operational Model / Cluster -->
	<section class="about-zone about-methodology-zone">
		<div class="container">
			<div class="about-grid" data-reveal>

				<div class="about-visual-cluster">
					<div class="about-img-large">
						<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="<?php esc_attr_e( 'VPDL Architectural & Engineering Studio', 'vpdl-theme' ); ?>" width="1200" height="800" loading="lazy">
					</div>
					<div class="about-img-small">
						<img src="https://images.unsplash.com/photo-1541888946425-d0fbb186c5f8?auto=format&fit=crop&w=600&q=80" alt="<?php esc_attr_e( 'Structural Engineering and Site Verification', 'vpdl-theme' ); ?>" width="600" height="400" loading="lazy">
					</div>
				</div>

				<div class="about-copy">
					<div class="mono-tag mb-12"><?php esc_html_e( 'Methodology & Values', 'vpdl-theme' ); ?></div>
					<h2>
						<?php
						echo wp_kses(
							__( 'IN-HOUSE SPECIALISTS.<br><span class="text-brand-purple">END-TO-END EXECUTION.</span>', 'vpdl-theme' ),
							array(
								'br'   => array(),
								'span' => array( 'class' => array() ),
							)
						);
						?>
					</h2>
					<p class="about-methodology-lead">
						<?php esc_html_e( 'Our practice brings together designers, technicians, surveyors, and planning consultants under one roof. We eliminate delivery fragmentation by providing 360-degree coordination between structural engineers, contractors, insurers, and letting agents.', 'vpdl-theme' ); ?>
					</p>

					<div class="value-cards">
						<!-- Value Point 1 -->
						<div class="value-card">
							<div class="value-icon-box badge-red">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
							</div>
							<div>
								<strong><?php esc_html_e( 'Regional Presence & Overseas Hubs', 'vpdl-theme' ); ?></strong>
								<p><?php esc_html_e( 'Established operations across Newport, Bristol, Wales, and Northern England, combined with our Dhaka liaison office for international development projects.', 'vpdl-theme' ); ?></p>
							</div>
						</div>

						<!-- Value Point 2 -->
						<div class="value-card">
							<div class="value-icon-box badge-purple">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
							</div>
							<div>
								<strong><?php esc_html_e( 'Free Initial Consultations', 'vpdl-theme' ); ?></strong>
								<p><?php esc_html_e( 'While competitors often charge upfront consultation fees, we provide property owners with initial planning and feasibility advice free of charge.', 'vpdl-theme' ); ?></p>
							</div>
						</div>

						<!-- Value Point 3 -->
						<div class="value-card">
							<div class="value-icon-box badge-blue">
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

	<!-- Executive Leadership Section -->
	<section class="leadership-section">
		<div class="container">
			<div class="leadership-header">
				<div>
					<div class="mono-tag mb-12"><?php esc_html_e( 'Executive Directorate', 'vpdl-theme' ); ?></div>
					<h2 class="leadership-title">
						<?php
						echo wp_kses(
							__( 'EXPERT CONSULTANTS<br><span class="text-brand-purple">DRIVING EVERY PROJECT.</span>', 'vpdl-theme' ),
							array(
								'br'   => array(),
								'span' => array( 'class' => array() ),
							)
						);
						?>
					</h2>
				</div>
				<p class="leadership-subtitle">
					<?php esc_html_e( 'Our directors and lead consultants bring over 50 years of collective experience across civil and structural engineering, international development, and secure enterprise infrastructure.', 'vpdl-theme' ); ?>
				</p>
			</div>

			<div class="leadership-grid" data-reveal>

				<!-- Leader 01 -->
				<article class="leader-card">
					<div class="leader-photo">
						<img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1000&q=86" alt="<?php esc_attr_e( 'Engr. Mir Salauddin - Founder & Principal Consultant', 'vpdl-theme' ); ?>" width="1000" height="1000" loading="lazy">
						<div class="leader-overlay">
							<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="leader-social-btn" aria-label="<?php esc_attr_e( 'Connect with Mir Salauddin on LinkedIn', 'vpdl-theme' ); ?>">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.64 1.64 0 1 0 0-3.28 1.64 1.64 0 0 0 0 3.28m1.39 9.74v-8.37H5.07v8.37h2.78z"></path></svg>
							</a>
						</div>
					</div>
					<div class="leader-info">
						<div class="leader-head-meta">
							<small><?php esc_html_e( 'Founder & Principal Consultant', 'vpdl-theme' ); ?></small>
							<span class="leader-creds"><?php esc_html_e( '25+ Yrs Experience', 'vpdl-theme' ); ?></span>
						</div>
						<h3><?php esc_html_e( 'Engr. Mir Salauddin', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Founder and active personnel across construction and infrastructure projects, managing major commercial and residential schemes from conception to completion.', 'vpdl-theme' ); ?></p>
					</div>
				</article>

				<!-- Leader 02 -->
				<article class="leader-card">
					<div class="leader-photo">
						<img src="https://images.unsplash.com/photo-1744301062835-b5b8fd23251b?auto=format&fit=crop&w=1000&q=86" alt="<?php esc_attr_e( 'Kaniz Fatema - Director', 'vpdl-theme' ); ?>" width="1000" height="1000" loading="lazy">
						<div class="leader-overlay">
							<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="leader-social-btn" aria-label="<?php esc_attr_e( 'Connect with Kaniz Fatema on LinkedIn', 'vpdl-theme' ); ?>">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.64 1.64 0 1 0 0-3.28 1.64 1.64 0 0 0 0 3.28m1.39 9.74v-8.37H5.07v8.37h2.78z"></path></svg>
							</a>
						</div>
					</div>
					<div class="leader-info">
						<div class="leader-head-meta">
							<small><?php esc_html_e( 'Director', 'vpdl-theme' ); ?></small>
							<span class="leader-creds"><?php esc_html_e( '10+ Yrs HR Leadership', 'vpdl-theme' ); ?></span>
						</div>
						<h3><?php esc_html_e( 'Kaniz Fatema', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Directs organizational governance, diversity & inclusion initiatives, policy compliance, employee relations, and strategic performance management.', 'vpdl-theme' ); ?></p>
					</div>
				</article>

				<!-- Leader 03 -->
				<article class="leader-card">
					<div class="leader-photo">
						<img src="https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&fit=crop&w=1000&q=86" alt="<?php esc_attr_e( 'Nigran Islam Mizan - Director & IT Manager', 'vpdl-theme' ); ?>" width="1000" height="1000" loading="lazy">
						<div class="leader-overlay">
							<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="leader-social-btn" aria-label="<?php esc_attr_e( 'Connect with Nigran Islam Mizan on LinkedIn', 'vpdl-theme' ); ?>">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.64 1.64 0 1 0 0-3.28 1.64 1.64 0 0 0 0 3.28m1.39 9.74v-8.37H5.07v8.37h2.78z"></path></svg>
							</a>
						</div>
					</div>
					<div class="leader-info">
						<div class="leader-head-meta">
							<small><?php esc_html_e( 'Director & IT Manager', 'vpdl-theme' ); ?></small>
							<span class="leader-creds"><?php esc_html_e( '15+ Yrs Tech Systems', 'vpdl-theme' ); ?></span>
						</div>
						<h3><?php esc_html_e( 'Nigran Islam Mizan', 'vpdl-theme' ); ?></h3>
						<p><?php esc_html_e( 'Certified System & Network Administrator directing business-relevant software integration, technical operations, and enterprise data security.', 'vpdl-theme' ); ?></p>
					</div>
				</article>

			</div>
		</div>
	</section>

	<!-- Track Record / Milestone Progression -->
	<section class="timeline-section">
		<div class="container">
			<div class="mono-tag mb-12"><?php esc_html_e( 'Chronology', 'vpdl-theme' ); ?></div>
			<h2 class="timeline-title">
				<?php
				echo wp_kses(
					__( 'INSTITUTIONAL GROWTH &amp;<br><span class="text-brand-purple">BENCHMARKS.</span>', 'vpdl-theme' ),
					array(
						'br'   => array(),
						'span' => array( 'class' => array() ),
					)
				);
				?>
			</h2>

			<div class="timeline-grid" data-reveal>
				<!-- Milestone 1 -->
				<div class="timeline-item">
					<div class="timeline-item-top">
						<span class="timeline-year">2013</span>
						<span class="timeline-tag tag-red"><?php esc_html_e( 'Market Launch', 'vpdl-theme' ); ?></span>
					</div>
					<h4><?php esc_html_e( 'Practice Foundation', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'VPDL commenced providing development services to UK property owners and commercial clients, covering structural design and building works.', 'vpdl-theme' ); ?></p>
				</div>

				<!-- Milestone 2 -->
				<div class="timeline-item">
					<div class="timeline-item-top">
						<span class="timeline-year">2018</span>
						<span class="timeline-tag tag-purple"><?php esc_html_e( 'Regional Hubs', 'vpdl-theme' ); ?></span>
					</div>
					<h4><?php esc_html_e( 'Regional Expansion', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Solidified operations across Newport, Bristol, and Northern England, expanding high-yield buy-to-let sourcing and structural surveying.', 'vpdl-theme' ); ?></p>
				</div>

				<!-- Milestone 3 -->
				<div class="timeline-item">
					<div class="timeline-item-top">
						<span class="timeline-year">2022</span>
						<span class="timeline-tag tag-blue"><?php esc_html_e( 'Cross-Border', 'vpdl-theme' ); ?></span>
					</div>
					<h4><?php esc_html_e( 'International Portfolio', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'Delivered major overseas designs including multi-use industrial warehouses in Johor, Malaysia, and vertical developments in Dhaka, Bangladesh.', 'vpdl-theme' ); ?></p>
				</div>

				<!-- Milestone 4 -->
				<div class="timeline-item">
					<div class="timeline-item-top">
						<span class="timeline-year">2026</span>
						<span class="timeline-tag tag-red"><?php esc_html_e( 'Today', 'vpdl-theme' ); ?></span>
					</div>
					<h4><?php esc_html_e( 'Integrated Ecosystem', 'vpdl-theme' ); ?></h4>
					<p><?php esc_html_e( 'A full-spectrum practice offering 360-degree coordination, referral partnerships, and end-to-end design-build governance.', 'vpdl-theme' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- Governance & Practice Capabilities Bar -->
	<section class="container about-governance-section">
		<div class="governance-bar" data-reveal>
			<div class="gov-item">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-red)" stroke-width="2" aria-hidden="true" focusable="false"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
				<div>
					<strong><?php esc_html_e( 'Full Design-to-Build Oversight', 'vpdl-theme' ); ?></strong>
					<span><?php esc_html_e( 'Seamless coordination between structural engineers, planning officers, contractors, and insurers.', 'vpdl-theme' ); ?></span>
				</div>
			</div>
			<div class="gov-item">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-purple)" stroke-width="2" aria-hidden="true" focusable="false"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
				<div>
					<strong><?php esc_html_e( 'Established Track Record', 'vpdl-theme' ); ?></strong>
					<span><?php esc_html_e( 'Serving commercial, residential, and institutional property developers continuously since 2013.', 'vpdl-theme' ); ?></span>
				</div>
			</div>
			<div class="gov-item">
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="var(--vpdl-blue)" stroke-width="2" aria-hidden="true" focusable="false"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
				<div>
					<strong><?php esc_html_e( 'Enterprise Cloud Infrastructure', 'vpdl-theme' ); ?></strong>
					<span><?php esc_html_e( 'Secure cloud management systems ensuring complete client document integrity and project transparency.', 'vpdl-theme' ); ?></span>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>