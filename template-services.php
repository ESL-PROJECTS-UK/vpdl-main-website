<?php
/**
 * Template Name: Services
 * Template Post Type: page
 *
 * Multidisciplinary Practice Disciplines Encyclopedia.
 * Practice: Volume Planning and Developments Ltd (VPDL).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_phone_display    = '+44 (0) 3333 44 5807';
$vpdl_phone_link       = 'tel:+443333445807';
$vpdl_calc_base_url    = home_url( '/quote-calculator' );
$vpdl_calc_plan_url    = add_query_arg( array( 'service' => 'planning' ), $vpdl_calc_base_url );
$vpdl_calc_arch_url    = add_query_arg( array( 'service' => 'architecture' ), $vpdl_calc_base_url );
$vpdl_calc_struct_url  = add_query_arg( array( 'service' => 'structural' ), $vpdl_calc_base_url );
$vpdl_calc_pw_url      = add_query_arg( array( 'service' => 'party-wall' ), $vpdl_calc_base_url );
$vpdl_consult_url      = home_url( '/consultation' );
$vpdl_gallery_url      = home_url( '/projects#gallery' );
$vpdl_resources_url    = home_url( '/resources' );
$vpdl_process_url      = home_url( '/process' );
$vpdl_projects_url     = home_url( '/projects' );
$vpdl_site_pm_url      = add_query_arg( array( 'subject' => 'Site Management Enquiry' ), home_url( '/contact' ) );
$vpdl_jv_contact_url   = add_query_arg( array( 'subject' => 'Joint Ventures' ), home_url( '/contact' ) );

get_header();
?>

<main class="services-page-wrapper">

	<!-- =========================================================
	     1. BREADCRUMB & HERO BACKDROP
	     ========================================================= -->
	<div class="services-top-backdrop">
		<div class="breadcrumb-section">
			<div class="container breadcrumb-container">
				<nav class="breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
							<polyline points="9 22 9 12 15 12 15 22"></polyline>
						</svg>
						<?php esc_html_e( 'Practice', 'vpdl-theme' ); ?>
					</a>
					<span class="separator" aria-hidden="true">/</span>
					<span class="current" aria-current="page"><?php esc_html_e( 'Services Directory', 'vpdl-theme' ); ?></span>
				</nav>
			</div>
		</div>

		<section class="services-hero centered-hero">
			<div class="container hero-container" data-reveal>
				<div class="mono-tag"><?php esc_html_e( 'Chartered Multidisciplinary Practice', 'vpdl-theme' ); ?></div>
				<h1>
					<?php
					echo wp_kses(
						__( 'INTEGRATED EXPERTISE. <span class="highlight-brand">ENGINEERED CERTAINTY.</span>', 'vpdl-theme' ),
						array( 'span' => array( 'class' => array() ) )
					);
					?>
				</h1>
				<p class="hero-lead"><?php esc_html_e( 'Eliminating the friction between conceptual design, statutory planning permissions, Eurocode structural calculations, and live site management. Explore our operational disciplines below.', 'vpdl-theme' ); ?></p>
			</div>
		</section>
	</div>

	<!-- =========================================================
	     02. VERTICAL TWO-COLUMN DESK (Left Sticky Desk + Right Content)
	     ========================================================= -->
	<section class="services-desk-section">
		<div class="container">
			<div class="services-desk-grid">

				<!-- LEFT SIDEBAR: Sticky Interactive Navigation Menu -->
				<aside class="services-sidebar-col">
					<div class="services-sidebar-sticky">
						<div class="sidebar-desk-header">
							<span class="sidebar-desk-title"><?php esc_html_e( 'Discipline Index', 'vpdl-theme' ); ?></span>
							<span class="sidebar-desk-count"><?php esc_html_e( '6 Units', 'vpdl-theme' ); ?></span>
						</div>

						<nav class="services-vtab-nav" role="tablist" aria-label="<?php esc_attr_e( 'Services Disciplines', 'vpdl-theme' ); ?>">
							<button type="button" class="vtab-btn is-active" data-tab="planning" role="tab" aria-selected="true" aria-controls="panel-planning">
								<span class="vtab-num">01</span>
								<span class="vtab-text">
									<strong><?php esc_html_e( 'Planning & Feasibility', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'LPA Submissions & Prior Approval', 'vpdl-theme' ); ?></small>
								</span>
								<span class="vtab-arrow" aria-hidden="true">→</span>
							</button>

							<button type="button" class="vtab-btn" data-tab="architecture" role="tab" aria-selected="false" aria-controls="panel-architecture">
								<span class="vtab-num">02</span>
								<span class="vtab-text">
									<strong><?php esc_html_e( 'Architecture & 3D BIM', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'RIBA 0–4 Working Drawings', 'vpdl-theme' ); ?></small>
								</span>
								<span class="vtab-arrow" aria-hidden="true">→</span>
							</button>

							<button type="button" class="vtab-btn" data-tab="structural" role="tab" aria-selected="false" aria-controls="panel-structural">
								<span class="vtab-num">03</span>
								<span class="vtab-text">
									<strong><?php esc_html_e( 'Structural Engineering', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'Eurocode Steel, Concrete & Timber', 'vpdl-theme' ); ?></small>
								</span>
								<span class="vtab-arrow" aria-hidden="true">→</span>
							</button>

							<button type="button" class="vtab-btn" data-tab="surveys" role="tab" aria-selected="false" aria-controls="panel-surveys">
								<span class="vtab-num">04</span>
								<span class="vtab-text">
									<strong><?php esc_html_e( 'Party Wall & Surveys', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( '1996 Act Awards & Schedules', 'vpdl-theme' ); ?></small>
								</span>
								<span class="vtab-arrow" aria-hidden="true">→</span>
							</button>

							<button type="button" class="vtab-btn" data-tab="management" role="tab" aria-selected="false" aria-controls="panel-management">
								<span class="vtab-num">05</span>
								<span class="vtab-text">
									<strong><?php esc_html_e( 'Site & Contract PM', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'JCT Contract Administration', 'vpdl-theme' ); ?></small>
								</span>
								<span class="vtab-arrow" aria-hidden="true">→</span>
							</button>

							<button type="button" class="vtab-btn" data-tab="consulting" role="tab" aria-selected="false" aria-controls="panel-consulting">
								<span class="vtab-num">06</span>
								<span class="vtab-text">
									<strong><?php esc_html_e( 'Development Advisory', 'vpdl-theme' ); ?></strong>
									<small><?php esc_html_e( 'GDV Appraisals & Class MA JV', 'vpdl-theme' ); ?></small>
								</span>
								<span class="vtab-arrow" aria-hidden="true">→</span>
							</button>
						</nav>

						<div class="sidebar-help-box">
							<small><?php esc_html_e( 'Need multi-stage packaging?', 'vpdl-theme' ); ?></small>
							<strong><?php esc_html_e( 'Direct Engineering Desk', 'vpdl-theme' ); ?></strong>
							<a href="<?php echo esc_url( $vpdl_phone_link ); ?>"><?php echo esc_html( $vpdl_phone_display ); ?></a>
							<span class="operating-hours"><?php esc_html_e( 'Mon–Fri: 08:30 – 17:30 GMT', 'vpdl-theme' ); ?></span>
						</div>
					</div>
				</aside>

				<!-- RIGHT COLUMN: Detailed Discipline Documentation Panels -->
				<div class="services-content-col">
					<div class="tab-content-area">

						<!-- =========================================================
						     1. PLANNING & DEVELOPMENT (PDM)
						     ========================================================= -->
						<article class="tab-panel is-active" id="panel-planning" role="tabpanel">
							<div class="panel-inner-grid">
								<div class="tab-copy">
									<span class="tab-kicker"><?php esc_html_e( 'Stage 01 · Statutory Compliance & Strategic Feasibility', 'vpdl-theme' ); ?></span>
									<h2><?php esc_html_e( 'Town Planning & Development Management', 'vpdl-theme' ); ?></h2>
									<p class="lead-text"><?php esc_html_e( 'Navigating complex planning frameworks across South Wales, Bristol, Northern England, and Greater London. We de-risk land acquisitions, resolve local development plan (LDP) policies, and secure viable statutory approvals without speculative delays.', 'vpdl-theme' ); ?></p>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Core Deliverables & Statutory Applications', 'vpdl-theme' ); ?></h3>
										<ul class="tab-feature-list">
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Permitted Development &amp; Prior Approval:</strong> Class MA commercial-to-residential conversions, Class E alterations, Class Q agricultural conversions, residential larger home rear extensions, and Lawful Development Certificates (LDC under Sections 191 &amp; 192 of the 1990 Act).', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Full Planning Applications:</strong> Comprehensive architectural submission packages, Design and Access Statements (DAS), Heritage Impact Assessments for Conservation Areas, Flood Consequence Assessments (FCA / TAN 15), and Ecology appraisals.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Planning Appeals &amp; Enforcement Defence:</strong> Section 78 planning appeals via written representations, informal hearings, and enforcement notice defence under Section 174.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Strategic Site Feasibility Audits:</strong> Pre-acquisition zoning reviews, brownfield uplift modeling, Local Development Plan (LDP) allocation analysis, and formal LPA pre-application meetings.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
										</ul>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Statutory Workflow & Approval Milestones', 'vpdl-theme' ); ?></h3>
										<ol class="tab-step-list">
											<li>
												<strong><?php esc_html_e( 'Desktop Appraisal & Policy Mapping', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Verification of local Article 4 Directions, listed building registers, flood zones, tree preservation orders (TPOs), and council parking standards.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Submission Pack Compilation', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Drafting existing and proposed 1:100 / 1:50 plan sets, location plans (1:1250), block plans (1:500), and policy justification statements.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'LPA Case Officer Negotiation', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Weekly tracking through statutory 8-week (minor) or 13-week (major) determination cycles, addressing consultee comments directly.', 'vpdl-theme' ); ?></span>
											</li>
										</ol>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Statutory Compliance Matrix: Town Planning', 'vpdl-theme' ); ?></h3>
										<div class="specs-table-wrapper">
											<table class="specs-table">
												<thead>
													<tr>
														<th><?php esc_html_e( 'Application Type', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Statutory Target', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Key Governing Policy', 'vpdl-theme' ); ?></th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td><?php esc_html_e( 'Householder Planning', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '8 Weeks', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Local Plan Householder SPG', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Class MA Prior Approval', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '56 Days (8 Weeks)', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'GPDO Schedule 2, Part 3, Class MA', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Lawful Development Certificate', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '8 Weeks', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'TCPA 1990 Sections 191/192', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Full Commercial Conversion', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '8–13 Weeks', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'National Planning Policy Framework (NPPF)', 'vpdl-theme' ); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<div class="service-metrics-row">
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Target Turnaround', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( '2–3 Weeks Submission Pack', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Statutory Framework', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'Town & Country Planning Act 1990', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Pre-App Appraisal', 'vpdl-theme' ); ?></strong>
											<span class="text-brand-red-bold"><?php esc_html_e( '£0 Complimentary', 'vpdl-theme' ); ?></span>
										</div>
									</div>

									<div class="tab-actions">
										<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_plan_url ); ?>">
											<span><?php esc_html_e( 'Calculate Planning Fees', 'vpdl-theme' ); ?></span>
											<span class="calc-pill-time"><?php esc_html_e( '60s', 'vpdl-theme' ); ?></span>
											<i aria-hidden="true">↗</i>
										</a>
										<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_consult_url ); ?>"><?php esc_html_e( 'Book Early Feasibility', 'vpdl-theme' ); ?></a>
									</div>
								</div>

								<div class="tab-visual-column">
									<div class="tab-visual">
										<img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Town Planning and Site Feasibility Consultation', 'vpdl-theme' ); ?>" loading="lazy">
									</div>
									<div class="callout-card">
										<h4><?php esc_html_e( 'Statutory Note: Prior Approval Thresholds', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Commercial Class MA conversions require prior approval sign-offs for external transport impacts, transport contamination risk, air quality, natural daylight to all habitable rooms, and local flood risks prior to commencement.', 'vpdl-theme' ); ?></p>
									</div>
									<div class="callout-card callout-card-dark">
										<h4><?php esc_html_e( 'Key Documentation Supplied', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( '1:1250 OS Location Maps · 1:500 Block Plans · Detailed Existing & Proposed Elevations · Planning Statements · Sustainability Matrices', 'vpdl-theme' ); ?></p>
									</div>
								</div>
							</div>
						</article>

						<!-- =========================================================
						     02. ARCHITECTURE & 3D VISUAL MODELING
						     ========================================================= -->
						<article class="tab-panel" id="panel-architecture" role="tabpanel">
							<div class="panel-inner-grid">
								<div class="tab-copy">
									<span class="tab-kicker"><?php esc_html_e( 'Stage 02 · Concept, Spatial & Working Drawings', 'vpdl-theme' ); ?></span>
									<h2><?php esc_html_e( 'Architectural & 3D Visual Modeling', 'vpdl-theme' ); ?></h2>
									<p class="lead-text"><?php esc_html_e( 'Translating client spatial requirements into coordinated BIM construction packages. Architectural volumes are engineered directly alongside structural and buildability parameters, preventing costly variations on site.', 'vpdl-theme' ); ?></p>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Core Deliverables & Design Workflow', 'vpdl-theme' ); ?></h3>
										<ul class="tab-feature-list">
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Laser Measured Building Surveys:</strong> Millimeter-accurate 2D CAD floor plans, cross-sections, roof geometries, and street-scene contextual elevations gathered via 3D point-cloud and Leica laser instruments.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Photorealistic 3D Visualisations:</strong> CGI exterior renders, interior lighting models, and virtual walk-through videos to support planning committee presentations and investor presales.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Building Regulations Packages:</strong> Fully coordinated working drawings satisfying UK Approved Documents (Part A, B, E, K, L, M, and O) ready for direct submission to local authorities or approved inspectors.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Tender &amp; Construction Packs:</strong> Comprehensive specification schedules, door and window schedules, finishes schedules, and contractor procurement drawing sets.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
										</ul>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Design Standards & Technical Specs', 'vpdl-theme' ); ?></h3>
										<ol class="tab-step-list">
											<li>
												<strong><?php esc_html_e( 'Stage 1–2: Spatial Concept & Volumetric Options', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Creation of multiple spatial layouts optimizing circulation, solar orientation, internal sightlines, and external massing.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Stage 3: Spatial Coordination & Planning Sets', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Finalized technical drawings incorporating material textures, structural grid lines, and boundary clear-zones.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Stage 4: Construction Detailing', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( '1:5, 1:10, and 1:20 construction details for thermal bridging (Part L), acoustic dampening (Part E), and damp-proof membrane (DPM) continuity.', 'vpdl-theme' ); ?></span>
											</li>
										</ol>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Building Regulations Approved Document Compliance', 'vpdl-theme' ); ?></h3>
										<div class="specs-table-wrapper">
											<table class="specs-table">
												<thead>
													<tr>
														<th><?php esc_html_e( 'Part Code', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Focus Area', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Deliverable Integration', 'vpdl-theme' ); ?></th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td><?php esc_html_e( 'Part A', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Structure', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Coordinated steel beam sizes & foundation design', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Part B', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Fire Safety', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Fire doors (FD30), egress windows, 30-min fire resistance', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Part E', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Sound Insulation', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Acoustic floor/wall build-ups (min. 43–45 dB reduction)', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Part L', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Fuel & Power', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'U-value insulation specifications (SAP/EPC calculations)', 'vpdl-theme' ); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<div class="service-metrics-row">
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Standard Process', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'RIBA Stages 0 through 4+', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Software Stack', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'Autodesk Revit BIM, AutoCAD, Lumion', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Statutory Packs', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'LABC & Approved Inspectors', 'vpdl-theme' ); ?></span>
										</div>
									</div>

									<div class="tab-actions">
										<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_arch_url ); ?>">
											<span><?php esc_html_e( 'Calculate Design Fees', 'vpdl-theme' ); ?></span>
											<span class="calc-pill-time"><?php esc_html_e( '60s', 'vpdl-theme' ); ?></span>
											<i aria-hidden="true">↗</i>
										</a>
										<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_gallery_url ); ?>"><?php esc_html_e( 'Explore Visual Gallery', 'vpdl-theme' ); ?></a>
									</div>
								</div>

								<div class="tab-visual-column">
									<div class="tab-visual">
										<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Architectural Working Drawings and 3D Modeling', 'vpdl-theme' ); ?>" loading="lazy">
									</div>
									<div class="callout-card">
										<h4><?php esc_html_e( 'Design-Led Feasibility', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'By producing architectural drawings directly integrated with structural calculations under one roof, we eliminate cross-consultant coordination discrepancies and avoid on-site variations.', 'vpdl-theme' ); ?></p>
									</div>
									<div class="callout-card callout-card-dark">
										<h4><?php esc_html_e( 'Technical Outputs Included', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Full 2D CAD Plans & Elevations (DWG/PDF) · 3D BIM Data Models (IFC/RVT) · High-Res 4K Exterior Renders · Window & Ironmongery Schedules', 'vpdl-theme' ); ?></p>
									</div>
								</div>
							</div>
						</article>

						<!-- =========================================================
						     03. STRUCTURAL CALCULATIONS & DESIGN (SDM)
						     ========================================================= -->
						<article class="tab-panel" id="panel-structural" role="tabpanel">
							<div class="panel-inner-grid">
								<div class="tab-copy">
									<span class="tab-kicker"><?php esc_html_e( 'Stage 03 · Chartered Engineering & Eurocode Rigour', 'vpdl-theme' ); ?></span>
									<h2><?php esc_html_e( 'Structural Calculations & Design', 'vpdl-theme' ); ?></h2>
									<p class="lead-text"><?php esc_html_e( 'Over 25 years of principal engineering experience across domestic alterations, commercial frame extensions, and heavy civil substructures. Complete calculation books ready for Building Control plan approval.', 'vpdl-theme' ); ?></p>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Technical Calculation Packages', 'vpdl-theme' ); ?></h3>
										<ul class="tab-feature-list">
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Structural Steelwork (Eurocode 3 / BS EN 1993):</strong> Universal beams (UBs), universal columns (UCs), box frames, goalposts, portal frames, bolted moment plates, web cleats, and padstone bearing assessments.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Foundations &amp; Substructure Engineering:</strong> Mass concrete strip foundations, engineered trench-fill, reinforced raft foundations, underpinning schedules, and reinforced masonry retaining walls (Approved Document A).', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Domestic Structural Alterations:</strong> Loadbearing spine wall removals, chimney breast removal gallows brackets and support steels, wide bi-fold openings, and complex dormer loft conversions.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Timber &amp; Masonry Engineering:</strong> Flitch beams, glulam purlins, timber roof trimmers, lateral wind-post masonry stability checks, and concentrated load dispersion calculations.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
										</ul>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Engineering Quality Assurance & Methodology', 'vpdl-theme' ); ?></h3>
										<ol class="tab-step-list">
											<li>
												<strong><?php esc_html_e( 'Load Path Mapping & Dead/Live Load Assessment', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Quantifying dead loads (finishes, masonry, joists), live imposed loads (BS EN 1991), and site-specific wind loads.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Section Sizing & Serviceability Limit State (SLS)', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Ensuring steel sections comfortably pass ultimate strength criteria and strict deflection tolerances (span/360 limit for plaster ceiling finishes).', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Bearing & Padstone Distribution Checks', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Calculating stress transfer into existing masonry to prevent crushing failure, detailing minimum bearing lengths and C35 precast padstone sizes.', 'vpdl-theme' ); ?></span>
											</li>
										</ol>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Structural Engineering Design Limits', 'vpdl-theme' ); ?></h3>
										<div class="specs-table-wrapper">
											<table class="specs-table">
												<thead>
													<tr>
														<th><?php esc_html_e( 'Parameter', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Code Reference', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Design Standard Used', 'vpdl-theme' ); ?></th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td><?php esc_html_e( 'Live Load: Domestic Floors', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'BS EN 1991-1-1', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '1.5 kN/m² + 0.5 kN/m² partitions', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Dead Load: Masonry', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'BS EN 1991-1-1', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '20.0 kN/m³ (standard brickwork)', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Deflection Limit (Floors)', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'BS EN 1993-1-1', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Span / 360 under total load', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Padstone Concrete Grade', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'BS EN 1992-1-1', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'C35 Precast or Class B Engineering Brick', 'vpdl-theme' ); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<div class="service-metrics-row">
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Standard Turnaround', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( '5–10 Business Days', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Design Standards', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'Eurocodes BS EN 1990–1997', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Approval Guarantee', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( '100% Building Control Clearance', 'vpdl-theme' ); ?></span>
										</div>
									</div>

									<div class="tab-actions">
										<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_struct_url ); ?>">
											<span><?php esc_html_e( 'Calculate Structural Fees', 'vpdl-theme' ); ?></span>
											<span class="calc-pill-time"><?php esc_html_e( '60s', 'vpdl-theme' ); ?></span>
											<i aria-hidden="true">↗</i>
										</a>
										<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_consult_url ); ?>"><?php esc_html_e( 'Submit Site Parameters', 'vpdl-theme' ); ?></a>
									</div>
								</div>

								<div class="tab-visual-column">
									<div class="tab-visual">
										<img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Structural Steel Frame and Padstone Inspection', 'vpdl-theme' ); ?>" loading="lazy">
									</div>
									<div class="callout-card">
										<h4><?php esc_html_e( 'Direct Building Control Sign-Off', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Every structural calculation package includes fully dimensioned connection details, bearing lengths, and load run summaries ready for submission to local council or private approved inspectors.', 'vpdl-theme' ); ?></p>
									</div>
									<div class="callout-card callout-card-dark">
										<h4><?php esc_html_e( 'What is in Your Structural Pack?', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Structural Calculation Report (30-50 pages) · General Arrangement (GA) Structural Layouts · Connection Detail Sheets · Padstone Schedule', 'vpdl-theme' ); ?></p>
									</div>
								</div>
							</div>
						</article>

						<!-- =========================================================
						     04. BUILDING SURVEYS & PARTY WALL (BSM)
						     ========================================================= -->
						<article class="tab-panel" id="panel-surveys" role="tabpanel">
							<div class="panel-inner-grid">
								<div class="tab-copy">
									<span class="tab-kicker"><?php esc_html_e( 'Stage 04 · Statutory Boundary & Dilapidations', 'vpdl-theme' ); ?></span>
									<h2><?php esc_html_e( 'Building Surveying & Party Wall Awards', 'vpdl-theme' ); ?></h2>
									<p class="lead-text"><?php esc_html_e( 'Protecting client assets, resolving adjoining owner objections, and safeguarding construction schedules under the Party Wall etc. Act 1996. We act as Building Owner Surveyor, Adjoining Owner Surveyor, or Agreed Surveyor.', 'vpdl-theme' ); ?></p>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Statutory Procedures & Services', 'vpdl-theme' ); ?></h3>
										<ul class="tab-feature-list">
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Statutory Party Wall Notices:</strong> Service of Section 1 (Line of Junction), Section 2 (Party Structure Notices for cutting into party walls or inserting steel beams), and Section 3/6 (Adjacent Excavation notices within 3m or 6m).', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Schedules of Condition:</strong> Photographic and written surveys of neighboring properties prior to works to protect against false damage claims.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Formal Party Wall Awards:</strong> Negotiated awards covering working hours, protective security, access rights, and structural risk management.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Defect &amp; Structural Condition Audits:</strong> Cracking investigation, subsidence monitoring, damp ingress diagnosis, and dilapidations reports.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
										</ul>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Statutory Timelines & Adjoining Owner Management', 'vpdl-theme' ); ?></h3>
										<ol class="tab-step-list">
											<li>
												<strong><?php esc_html_e( 'Statutory Notice Service', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Formal notices issued with compliant drawings and methodology at least 1 month (excavations) or 2 months (party structures) before commencement.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Appraisal & Dispute Resolution', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Where an adjoining owner dissents, acting collaboratively or appointing a third surveyor under Section 10 to resolve technical matters swiftly.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Schedule of Condition & Award Publication', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'High-resolution photographic audit of adjacent properties followed by binding legal Party Wall Award release to clear site works legally.', 'vpdl-theme' ); ?></span>
											</li>
										</ol>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Party Wall Notice Comparison', 'vpdl-theme' ); ?></h3>
										<div class="specs-table-wrapper">
											<table class="specs-table">
												<thead>
													<tr>
														<th><?php esc_html_e( 'Notice Section', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Trigger Works', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Statutory Lead Time', 'vpdl-theme' ); ?></th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td><?php esc_html_e( 'Section 1', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Building new wall on or up to the boundary line', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '1 Month Notice', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Section 2', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Cutting into party wall, inserting RSJs, raising wall', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '2 Months Notice', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Section 6 (3m)', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Excavating deeper than neighbor within 3 meters', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '1 Month Notice', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Section 6 (6m)', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Deep piling/excavations within 6m (45° line of plane)', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '1 Month Notice', 'vpdl-theme' ); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<div class="service-metrics-row">
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Notice Period', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( '1 to 2 Months Statutory Notice', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Governing Law', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'Party Wall etc. Act 1996', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Coverage', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'South Wales, Bristol & London', 'vpdl-theme' ); ?></span>
										</div>
									</div>

									<div class="tab-actions">
										<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_pw_url ); ?>">
											<span><?php esc_html_e( 'Calculate Party Wall Fees', 'vpdl-theme' ); ?></span>
											<span class="calc-pill-time"><?php esc_html_e( '60s', 'vpdl-theme' ); ?></span>
											<i aria-hidden="true">↗</i>
										</a>
										<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_resources_url ); ?>"><?php esc_html_e( 'View Party Wall Guidance', 'vpdl-theme' ); ?></a>
									</div>
								</div>

								<div class="tab-visual-column">
									<div class="tab-visual">
										<img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Party Wall Survey and Structural Condition Audit', 'vpdl-theme' ); ?>" loading="lazy">
									</div>
									<div class="callout-card">
										<h4><?php esc_html_e( 'Mandatory Statutory Hold Point', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Excavating within 3 meters of an adjoining owner’s foundation requires service of a Section 6 notice. Starting work without statutory clearance risks immediate court injunctions.', 'vpdl-theme' ); ?></p>
									</div>
									<div class="callout-card callout-card-dark">
										<h4><?php esc_html_e( 'Our Surveying Deliverables', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Legally Enforceable Party Wall Award · Time-Stamped Photographic Schedule of Condition · Surveyor Section 10 Determinations', 'vpdl-theme' ); ?></p>
									</div>
								</div>
							</div>
						</article>

						<!-- =========================================================
						     05. PROJECT & SITE MANAGEMENT (PMC/IPM)
						     ========================================================= -->
						<article class="tab-panel" id="panel-management" role="tabpanel">
							<div class="panel-inner-grid">
								<div class="tab-copy">
									<span class="tab-kicker"><?php esc_html_e( 'Stage 05 · Procurement, JCT Administration & Audits', 'vpdl-theme' ); ?></span>
									<h2><?php esc_html_e( 'Project & Site Management', 'vpdl-theme' ); ?></h2>
									<p class="lead-text"><?php esc_html_e( 'Rigorous on-site technical compliance and contract administration. We protect project budgets and ensure builders, fabricators, and trades execute strictly according to approved structural drawings and statutory standards.', 'vpdl-theme' ); ?></p>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Management Oversight Services', 'vpdl-theme' ); ?></h3>
										<ul class="tab-feature-list">
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Contractor Vetting &amp; Tender Evaluation:</strong> Contractor insurance checks, track-record vetting, tender package pricing breakdown, and supplier verification.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>JCT Contract Administration:</strong> Administering JCT Minor Works and Homeowner contracts, handling interim payment certificates, change orders, and defect rectification.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Site Inspections &amp; Engineering Audits:</strong> On-site hold-point sign-offs for foundation trenches, rebar layout, steel frame bolt torquing, and padstone bearing.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Building Control Liaison:</strong> Managing statutory council milestones for drainage air pressure tests, cavity wall thermal barriers (Part L), and fire protection (Part B).', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
										</ul>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Contract Administration & On-Site Milestones', 'vpdl-theme' ); ?></h3>
										<ol class="tab-step-list">
											<li>
												<strong><?php esc_html_e( 'Tender Review & Scope Harmonization', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Aligning contractor bills of quantities (BoQ) with structural engineering and architectural drawings to eliminate unexpected variations.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Interim Valuation Audits', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Certifying only the work completed on site before issuing payment certificates, protecting client funds against contractor abandonment or insolvency.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Practical Completion & Snagging', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Rigorous pre-handover defect identification, managing the defects liability period (DLP) and final retention release upon total sign-off.', 'vpdl-theme' ); ?></span>
											</li>
										</ol>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Standard JCT Milestone Verification Schedule', 'vpdl-theme' ); ?></h3>
										<div class="specs-table-wrapper">
											<table class="specs-table">
												<thead>
													<tr>
														<th><?php esc_html_e( 'Phase', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'On-Site Audit Check', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Certification Output', 'vpdl-theme' ); ?></th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td><?php esc_html_e( 'Substructure', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Trench depth, firm subsoil, rebar cages, concrete cube tests', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Interim Certificate 1', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Superstructure', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Steel bolt torque, padstone alignment, cavity wall ties', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Interim Certificate 2', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'First Fix', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Joist trimmers, fire stopping, acoustic batts', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Interim Certificate 3', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Practical Completion', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Building Control Final Certificate, full snagging audit', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Practical Completion Cert', 'vpdl-theme' ); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<div class="service-metrics-row">
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Contract Forms', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'JCT Standard & Minor Works', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Inspection Protocol', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'Scheduled Milestone Hold-Points', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Delivery Goal', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'Zero-Dispute Final Handover', 'vpdl-theme' ); ?></span>
										</div>
									</div>

									<div class="tab-actions">
										<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_site_pm_url ); ?>">
											<span><?php esc_html_e( 'Request Site Manager', 'vpdl-theme' ); ?></span>
											<span class="calc-pill-time"><?php esc_html_e( 'Enquiry', 'vpdl-theme' ); ?></span>
											<i aria-hidden="true">↗</i>
										</a>
										<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_process_url ); ?>"><?php esc_html_e( 'Review 8-Step Workflow', 'vpdl-theme' ); ?></a>
									</div>
								</div>

								<div class="tab-visual-column">
									<div class="tab-visual">
										<img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Active Site Management and Construction Oversight', 'vpdl-theme' ); ?>" loading="lazy">
									</div>
									<div class="callout-card">
										<h4><?php esc_html_e( 'Independent Trade Verification', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Contractors build, but VPDL verifies. Having our chartered structural engineers audit critical steelwork and sub-base compaction prevents costly rework before concrete is poured.', 'vpdl-theme' ); ?></p>
									</div>
									<div class="callout-card callout-card-dark">
										<h4><?php esc_html_e( 'What We Oversee on Site', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Substructure Trenches · Rebar Reinforcement Placement · Structural Steel Bolt Torquing · Part L Insulation Seals · Drainage Air Tests', 'vpdl-theme' ); ?></p>
									</div>
								</div>
							</div>
						</article>

						<!-- =========================================================
						     06. DEVELOPMENT CONSULTING & JV ADVISORY
						     ========================================================= -->
						<article class="tab-panel" id="panel-consulting" role="tabpanel">
							<div class="panel-inner-grid">
								<div class="tab-copy">
									<span class="tab-kicker"><?php esc_html_e( 'Stage 06 · Asset Sourcing & Commercial Structuring', 'vpdl-theme' ); ?></span>
									<h2><?php esc_html_e( 'Development Consulting & Joint Ventures', 'vpdl-theme' ); ?></h2>
									<p class="lead-text"><?php esc_html_e( 'Strategic advice for developers, investors, and landholders. We unlock land value, appraise conversion viability under permitted development, and structure profitable joint ventures.', 'vpdl-theme' ); ?></p>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Advisory & Investment Services', 'vpdl-theme' ); ?></h3>
										<ul class="tab-feature-list">
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Development Land &amp; Site Sourcing:</strong> Identifying off-market conversion opportunities, high-yield HMO assets, commercial Class MA conversion buildings, and brownfield plots.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>GDV &amp; Residual Feasibility Models:</strong> Detailed financial appraisals, gross development value (GDV) forecasting, build cost benchmarking, and exit yield calculations.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>50% Partner Programme:</strong> Strategic joint-venture structuring with property intermediaries, estate agents, and landholders offering up to 50% commission shares or equity splits.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
											<li>
												<?php
												echo wp_kses(
													__( '<strong>Disposal &amp; Acquisition Agency:</strong> Preparing investor data rooms, planning pack summaries, and negotiating asset sales across South Wales, Bristol, and London.', 'vpdl-theme' ),
													array( 'strong' => array() )
												);
												?>
											</li>
										</ul>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Investment Underwriting & Commercial Delivery', 'vpdl-theme' ); ?></h3>
										<ol class="tab-step-list">
											<li>
												<strong><?php esc_html_e( 'Residual Land Valuation (RLV)', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Deducting development costs, professional fees, contingency, and developer profit from forecasted GDV to establish land purchase viability.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Planning Arbitrage Assessment', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Identifying commercial-to-residential Class MA or commercial-to-HMO conversion plays that bypass lengthy planning processes.', 'vpdl-theme' ); ?></span>
											</li>
											<li>
												<strong><?php esc_html_e( 'Joint Venture Structuring', 'vpdl-theme' ); ?></strong>
												<span><?php esc_html_e( 'Formulating SPVs, drafting private investor loan agreements, and coordinating transparent equity profit-sharing mechanics.', 'vpdl-theme' ); ?></span>
											</li>
										</ol>
									</div>

									<div class="service-detail-block">
										<h3><?php esc_html_e( 'Commercial Asset Class Matrix', 'vpdl-theme' ); ?></h3>
										<div class="specs-table-wrapper">
											<table class="specs-table">
												<thead>
													<tr>
														<th><?php esc_html_e( 'Asset Class', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Target Yield', 'vpdl-theme' ); ?></th>
														<th><?php esc_html_e( 'Value-Add Mechanism', 'vpdl-theme' ); ?></th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td><?php esc_html_e( 'Class MA (Offices to C3)', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '12–16% ROI', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Permitted development prior approval conversion', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'HMO Conversions (C4 / Sui Generis)', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '9–12% Net', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'En-suite additions & high-density layouts', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Airspace Development', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '20–25% Margin', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Lightweight timber/steel vertical rooftop extensions', 'vpdl-theme' ); ?></td>
													</tr>
													<tr>
														<td><?php esc_html_e( 'Brownfield Infill Plots', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( '18–22% Margin', 'vpdl-theme' ); ?></td>
														<td><?php esc_html_e( 'Full planning optimization for multi-unit schemes', 'vpdl-theme' ); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<div class="service-metrics-row">
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Commission Share', 'vpdl-theme' ); ?></strong>
											<span class="text-brand-red-bold"><?php esc_html_e( 'Up to 50% on Joint Ventures', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Regional Focus', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'Newport, Cardiff, Bristol & London', 'vpdl-theme' ); ?></span>
										</div>
										<div class="metric-cell">
											<strong><?php esc_html_e( 'Asset Classes', 'vpdl-theme' ); ?></strong>
											<span><?php esc_html_e( 'Class MA, HMOs & Multi-Unit', 'vpdl-theme' ); ?></span>
										</div>
									</div>

									<div class="tab-actions">
										<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_jv_contact_url ); ?>">
											<span><?php esc_html_e( 'Explore Partner Terms', 'vpdl-theme' ); ?></span>
											<span class="calc-pill-time"><?php esc_html_e( '50%', 'vpdl-theme' ); ?></span>
											<i aria-hidden="true">↗</i>
										</a>
										<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_projects_url ); ?>"><?php esc_html_e( 'View Case Studies', 'vpdl-theme' ); ?></a>
									</div>
								</div>

								<div class="tab-visual-column">
									<div class="tab-visual">
										<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80" alt="<?php esc_attr_e( 'Commercial Property Development Consulting', 'vpdl-theme' ); ?>" loading="lazy">
									</div>
									<div class="callout-card">
										<h4><?php esc_html_e( 'Strategic Introducer Model', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Estate agents, mortgage brokers, and property sourcers earn competitive referral fees or development equity shares when introducing viable UK conversion opportunities to VPDL.', 'vpdl-theme' ); ?></p>
									</div>
									<div class="callout-card callout-card-dark">
										<h4><?php esc_html_e( 'Appraisal Documents Prepared', 'vpdl-theme' ); ?></h4>
										<p><?php esc_html_e( 'Full Residual Valuation Models · GDV Projections · Local Yield Comparisons · Risk Registers · Exit Scenario Modeling', 'vpdl-theme' ); ?></p>
									</div>
								</div>
							</div>
						</article>

					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- =========================================================
	     03. TECHNICAL SPECIFICATIONS & TARIFF MATRIX
	     ========================================================= -->
	<section class="services-tariffs-zone">
		<div class="container">
			<div class="section-head-centered" data-reveal>
				<div class="mono-tag"><?php esc_html_e( 'Pricing Transparency', 'vpdl-theme' ); ?></div>
				<h2>
					<?php
					echo wp_kses(
						__( 'INDICATIVE PROFESSIONAL <span class="text-brand-red">FEES &amp; TIMEFRAMES.</span>', 'vpdl-theme' ),
						array( 'span' => array( 'class' => array() ) )
					);
					?>
				</h2>
				<p><?php esc_html_e( 'Transparent fee structures for individual professional disciplines and integrated multi-stage project packages across our regional service hubs.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="tariff-matrix-card" data-reveal>
				<div class="specs-table-wrapper">
					<table class="specs-table tariff-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Service Discipline', 'vpdl-theme' ); ?></th>
								<th><?php esc_html_e( 'Standard Deliverable Pack', 'vpdl-theme' ); ?></th>
								<th><?php esc_html_e( 'Average Turnaround', 'vpdl-theme' ); ?></th>
								<th><?php esc_html_e( 'Fee Baseline', 'vpdl-theme' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><strong><?php esc_html_e( 'Structural Calculations', 'vpdl-theme' ); ?></strong></td>
								<td><?php esc_html_e( 'Individual beam/bearing or single wall removal', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( '3–5 Business Days', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( 'From £295 + VAT', 'vpdl-theme' ); ?></td>
							</tr>
							<tr>
								<td><strong><?php esc_html_e( 'Full House Extension Engineering', 'vpdl-theme' ); ?></strong></td>
								<td><?php esc_html_e( 'Foundations, goalposts, steels, padstones, roof trimmers', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( '5–10 Business Days', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( 'From £650 + VAT', 'vpdl-theme' ); ?></td>
							</tr>
							<tr>
								<td><strong><?php esc_html_e( 'Planning Submissions (Householder)', 'vpdl-theme' ); ?></strong></td>
								<td><?php esc_html_e( 'Full 2D CAD existing/proposed, DAS, location plans, LPA management', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( '2–3 Weeks', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( 'From £850 + VAT', 'vpdl-theme' ); ?></td>
							</tr>
							<tr>
								<td><strong><?php esc_html_e( 'Class MA Prior Approval', 'vpdl-theme' ); ?></strong></td>
								<td><?php esc_html_e( 'Prior approval pack, transport statements, daylight checks', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( '3–4 Weeks', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( 'From £1,950 + VAT', 'vpdl-theme' ); ?></td>
							</tr>
							<tr>
								<td><strong><?php esc_html_e( 'Party Wall Award (Single Wall)', 'vpdl-theme' ); ?></strong></td>
								<td><?php esc_html_e( 'Statutory notices, photographic schedule of condition, legal award', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( '2–4 Weeks', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( 'From £750 + VAT', 'vpdl-theme' ); ?></td>
							</tr>
							<tr>
								<td><strong><?php esc_html_e( 'Combined Extension Package', 'vpdl-theme' ); ?></strong></td>
								<td><?php esc_html_e( 'Planning + Architectural BIM + Full Structural Engineering', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( '4–6 Weeks Complete', 'vpdl-theme' ); ?></td>
								<td><?php esc_html_e( 'From £1,750 + VAT (Save 25%)', 'vpdl-theme' ); ?></td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="tariff-card-foot">
					<small><?php esc_html_e( '* All fees subject to site complexity, localized boundary conditions, and LPA statutory fee requirements. Use our 60-second estimator for exact live pricing.', 'vpdl-theme' ); ?></small>
					<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_base_url ); ?>">
						<span><?php esc_html_e( 'Calculate Your Project', 'vpdl-theme' ); ?></span>
						<span class="calc-pill-time"><?php esc_html_e( 'Live', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- =========================================================
	     04. EXPANDED PRACTICE FAQ SECTION
	     ========================================================= -->
	<section class="services-faq-section">
		<div class="container">
			<div class="section-head-centered" data-reveal>
				<div class="mono-tag"><?php esc_html_e( 'Technical Answers', 'vpdl-theme' ); ?></div>
				<h2>
					<?php
					echo wp_kses(
						__( 'FREQUENTLY ASKED <span class="text-brand-red">QUESTIONS.</span>', 'vpdl-theme' ),
						array( 'span' => array( 'class' => array() ) )
					);
					?>
				</h2>
				<p><?php esc_html_e( 'Clear, direct answers regarding statutory approvals, structural engineering sign-offs, and multidisciplinary delivery.', 'vpdl-theme' ); ?></p>
			</div>

			<div class="faq-accordion-grid" data-reveal>
				<details class="faq-item">
					<summary><?php esc_html_e( 'Why should I bundle planning, architecture, and structural engineering under one practice?', 'vpdl-theme' ); ?></summary>
					<p><?php esc_html_e( 'Traditional property projects hire separate architects and independent structural engineers. This often creates expensive communication gaps—architects draw designs that require complex, expensive steelwork that wasn’t budgeted for. At VPDL, our architects design alongside our chartered structural engineers, ensuring that your drawings pass Building Control without redesign delays and saving up to 25% on combined consultant fees.', 'vpdl-theme' ); ?></p>
				</details>

				<details class="faq-item">
					<summary><?php esc_html_e( 'How quickly can I get structural calculations for a load-bearing wall or extension?', 'vpdl-theme' ); ?></summary>
					<p><?php esc_html_e( 'Our standard turnaround for domestic alterations (such as steel beams, chimney breast removals, bi-fold door openings, and dormer roof calculations) is typically 5 to 10 business days. Every package includes a comprehensive calculation booklet, load path summaries, and dimensioned connection details ready for immediate submission to your council or private approved inspector.', 'vpdl-theme' ); ?></p>
				</details>

				<details class="faq-item">
					<summary><?php esc_html_e( 'Do I need planning permission or can I use Permitted Development Rights?', 'vpdl-theme' ); ?></summary>
					<p><?php esc_html_e( 'Many residential extensions, loft conversions, and commercial Class MA conversions fall under Permitted Development rights, meaning you do not require a full planning application. However, you should secure a Lawful Development Certificate (LDC) or Prior Approval to legally verify that the works meet statutory rules. We assess your site’s planning history and Article 4 constraints during our initial review to recommend the fastest approval route.', 'vpdl-theme' ); ?></p>
				</details>

				<details class="faq-item">
					<summary><?php esc_html_e( 'When does the Party Wall etc. Act 1996 apply to my project?', 'vpdl-theme' ); ?></summary>
					<p><?php esc_html_e( 'The Act applies whenever you intend to cut into a shared wall (such as inserting steel beams for a loft or extension), build on or up to the boundary line, or excavate foundations within 3 meters (or 6 meters for deep piles) of a neighboring structure. You must serve statutory notices at least 1 to 2 months prior to starting works. We prepare notices, conduct photographic condition audits, and agree formal Party Wall Awards.', 'vpdl-theme' ); ?></p>
				</details>

				<details class="faq-item">
					<summary><?php esc_html_e( 'What is the difference between Building Regulations and Planning Permission?', 'vpdl-theme' ); ?></summary>
					<p><?php esc_html_e( 'Planning Permission assesses how your proposed building looks, its impact on the local neighborhood, highways, and the environment. Building Regulations focus on structural safety, thermal efficiency, fire protection, and drainage. Even if your scheme does not require Planning Permission (e.g., under Permitted Development), it almost always requires Building Regulations approval before work commences.', 'vpdl-theme' ); ?></p>
				</details>

				<details class="faq-item">
					<summary><?php esc_html_e( 'How does the 50% Partner Programme operate for developers and introducers?', 'vpdl-theme' ); ?></summary>
					<p><?php esc_html_e( 'We work collaboratively with property sourcers, estate agents, land brokers, and private investors. When you bring an off-market commercial conversion, HMO opportunity, or brownfield site to VPDL, we provide the complete architectural, structural, and planning delivery, splitting up to 50% of agreed fees or joint-venture profits upon successful completion and exit.', 'vpdl-theme' ); ?></p>
				</details>
			</div>
		</div>
	</section>

	<!-- =========================================================
	     05. INTER-SECTION CTA BANNER
	     ========================================================= -->
	<section class="inter-section-cta-zone services-bottom-cta">
		<div class="container">
			<div class="inter-cta-banner" data-reveal>
				<div class="inter-cta-copy">
					<div class="mono-tag mb-8"><?php esc_html_e( 'Need Multiple Disciplines?', 'vpdl-theme' ); ?></div>
					<h3><?php esc_html_e( 'INTEGRATED MULTI-STAGE PACKAGES', 'vpdl-theme' ); ?></h3>
					<p><?php esc_html_e( 'Bundling architectural design, structural calculations, and planning permissions under one practice saves up to 25% on consultant fees and prevents cross-discipline discrepancies.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="inter-cta-actions">
					<a class="btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_base_url ); ?>">
						<span><?php esc_html_e( 'Calculate in 60s', 'vpdl-theme' ); ?></span>
						<span class="calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</a>
					<a class="btn-ghost-dark" href="<?php echo esc_url( $vpdl_phone_link ); ?>">
						<?php
						/* translators: %s: telephone number */
						printf( esc_html__( 'Call %s', 'vpdl-theme' ), esc_html( $vpdl_phone_display ) );
						?>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>