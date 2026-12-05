<?php
/**
 * Template Name: Single Career
 * Template Post Type: page
 *
 * Single Career Opportunity Detail: VPDL.
 * Dedicated position dossier, specification profile, and application gateway for VPDL.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// 1. Role Registry & Fallback Database.
$roles = array(
	'structural-engineer'  => array(
		'id'               => 'structural-engineer',
		'title'            => 'Senior / Chartered Structural Design Engineer',
		'discipline'       => 'Structural Design Management (SDM)',
		'discipline_tag'   => 'tag-blue',
		'ref_code'         => 'SDM-2026-01',
		'location'         => 'Newport / Bristol Hub · Hybrid',
		'type'             => 'Full-Time (Permanent)',
		'experience'       => '5+ Years UK Practice',
		'remuneration'     => '£45,000 – £58,000 + Benefits',
		'posted'           => '2026-01-15',
		'lead'             => 'Lead technical structural calculations, Eurocode member sizing, and construction detail drafting for residential extensions, basement alterations, steel box-frames, and commercial conversions up to RIBA Stage 4.',
		'overview'         => 'Working directly alongside our founder and lead consultant (25+ years experience) and multidisciplinary planning and architectural teams, you will act as technical signatory on general arrangement markups, calculation books, and statutory Building Control packages submitted to local councils and approved inspectors.',
		'responsibilities' => array(
			'Authoring comprehensive structural calculation books in accordance with BS EN 1990, 1991, 1992, and 1993 (Eurocodes).',
			'Designing steelwork arrangements including Universal Beams (UB), Universal Columns (UC), parallel flange channels, and rigid moment frames.',
			'Sizing concrete padstones, spreader plates, ground-bearing slabs, pile caps, and sequential bay underpinning schedules.',
			'Liaising directly with local authority Building Control officers and private registered building control approvers (RBCAs) to resolve statutory queries.',
			'Conducting staged on-site structural inspections alongside project managers to verify steel placement, bolt torque, and padstone bearing prior to boarding.',
		),
		'requirements'     => array(
			'BEng, MEng, or MSc in Civil / Structural Engineering from an accredited UK institution.',
			'Chartered or actively working toward chartership with IStructE or ICE.',
			'Minimum 5 years of verifiable UK design office experience handling domestic extensions and commercial refurbishment.',
			'Demonstrated proficiency in MasterSeries, Tekla Tedds, or IDEA StatiCa alongside AutoCAD.',
			'Thorough working knowledge of Approved Document A (Structure) and Approved Document B (Fire Safety interactions).',
		),
	),

	'planning-consultant'  => array(
		'id'               => 'planning-consultant',
		'title'            => 'Chartered Town Planning Consultant & PDM Lead',
		'discipline'       => 'Planning Design Management (PDM)',
		'discipline_tag'   => 'tag-red',
		'ref_code'         => 'PDM-2026-02',
		'location'         => 'London / Newport Studio · Hybrid',
		'type'             => 'Full-Time',
		'experience'       => '3+ Years Planning Practice',
		'remuneration'     => '£38,000 – £48,000 + Bonus',
		'posted'           => '2026-01-22',
		'lead'             => 'Lead statutory planning appraisals, lawful development certificate applications, and local authority negotiations across Wales, Bristol, London, and Northern England.',
		'overview'         => 'As part of our PDM division, you will manage projects from initial site constraint mapping through to formal Planning Committee presentations and written appeal representations, unlocking maximum development value for residential and commercial clients.',
		'responsibilities' => array(
			'Authoring robust Planning Statements, Design & Access Statements (DAS), and Heritage Impact Assessments.',
			'Managing householder, full planning, and Class MA prior approval submissions via the Planning Portal.',
			'Advising clients on Permitted Development thresholds under GPDO 2015 and securing Certificates of Lawfulness.',
			'Negotiating Section 106 agreements, Community Infrastructure Levy (CIL) exemptions, and pre-commencement condition discharges.',
		),
		'requirements'     => array(
			'Degree or postgraduate qualification in Town & Country Planning accredited by the RTPI.',
			'MRTPI chartered status (or nearing completion of APC).',
			'Minimum 3 years post-qualification experience within a UK private consultancy or Local Planning Authority.',
			'Deep fluency in English and Welsh planning policy frameworks (NPPF, Future Wales, and local development plans).',
		),
	),

	'architectural-designer' => array(
		'id'               => 'architectural-designer',
		'title'            => 'Architectural Designer & 3D Visualiser',
		'discipline'       => 'Architectural Design (ARC)',
		'discipline_tag'   => 'tag-purple',
		'ref_code'         => 'ARC-2026-03',
		'location'         => 'London / South Wales Studio',
		'type'             => 'Full-Time',
		'experience'       => '2+ Years Technical Architecture',
		'remuneration'     => '£32,000 – £42,000',
		'posted'           => '2026-02-02',
		'lead'             => 'Produce 1:50 general arrangement plans, photorealistic 3D visual concepts, and 1:20 technical Building Regulations construction packs up to RIBA Stage 4.',
		'overview'         => 'Collaborating closely with our structural and planning teams, you will turn spatial concepts into buildable, structurally pre-coordinated schemes that eliminate variations during contractor procurement.',
		'responsibilities' => array(
			'Developing 3D digital massing models and presentation visualisations for client reviews and planning advocacy.',
			'Drafting detailed 1:50 floor plans, roof geometries, and contextual streetscene elevations.',
			'Authoring 1:20 technical construction details showing thermal U-values (Part L) and acoustic floor separations (Part E).',
			'Conducting laser-measured surveys and translating point-cloud data into accurate CAD drawings.',
		),
		'requirements'     => array(
			'Part 2 architectural qualification (or equivalent architectural technology degree).',
			'High proficiency in Revit, AutoCAD, SketchUp, and Lumion/V-Ray.',
			'Demonstrated portfolio of completed UK residential extensions, conversions, or commercial fit-outs.',
		),
	),
);

// Determine Role from Query String.
$requested_id = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : 'structural-engineer';
$role         = isset( $roles[ $requested_id ] ) ? $roles[ $requested_id ] : $roles['structural-engineer'];
$current_url  = add_query_arg( array( 'id' => $role['id'] ), home_url( '/career-single' ) );
$vpdl_email   = 'vpdl.uk@gmail.com';

$vpdl_career_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $current_url . '#breadcrumb',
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
					'name'      => __( 'Careers', 'vpdl-theme' ),
					'item'      => home_url( '/careers' ),
				),
				array(
					'@type'     => 'ListItem',
					'position'  => 3,
					'name'      => $role['title'],
					'item'      => $current_url,
				),
			),
		),
		array(
			'@type'          => 'JobPosting',
			'title'          => $role['title'],
			'description'    => $role['lead'],
			'identifier'     => array(
				'@type'  => 'PropertyValue',
				'name'   => 'Volume Planning & Developments Ltd',
				'value'  => $role['ref_code'],
			),
			'datePosted'     => $role['posted'],
			'employmentType' => 'FULL_TIME',
			'hiringOrganization' => array(
				'@type'  => 'Organization',
				'name'   => 'Volume Planning & Developments Ltd',
				'sameAs' => home_url( '/' ),
			),
			'jobLocation'    => array(
				'@type'   => 'Place',
				'address' => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => $role['location'],
					'addressCountry'  => 'GB',
				),
			),
		),
	),
);

get_header();
?>

	<!-- Schema.org JSON-LD Structured Data: Dynamic JobPosting -->
	<script type="application/ld+json">
	<?php echo wp_json_encode( $vpdl_career_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<!-- =========================================================
	     SINGLE CAREER ROLE DOSSIER
	     ========================================================= -->
	<main class="single-career-wrapper">

		<!-- Top Ambient Backdrop -->
		<div class="career-top-backdrop">
			<!-- Centered Breadcrumbs -->
			<div class="breadcrumb-section">
				<div class="container breadcrumb-container">
					<nav class="breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
							<?php esc_html_e( 'Home', 'vpdl-theme' ); ?>
						</a>
						<span class="separator" aria-hidden="true">/</span>
						<a href="<?php echo esc_url( home_url( '/careers' ) ); ?>"><?php esc_html_e( 'Careers', 'vpdl-theme' ); ?></a>
						<span class="separator" aria-hidden="true">/</span>
						<span class="current" aria-current="page"><?php echo esc_html( $role['title'] ); ?></span>
					</nav>
				</div>
			</div>

			<!-- Hero Header -->
			<section class="career-hero centered-hero">
				<div class="container hero-container" data-reveal>
					<h1><?php echo esc_html( $role['title'] ); ?></h1>
					<p class="career-hero-lead"><?php echo esc_html( $role['lead'] ); ?></p>
				</div>
			</section>
		</div>

		<!-- Main Workspace Layout -->
		<section class="container single-career-main-section">
			<div class="single-career-grid" data-reveal>

				<!-- Left Column: Detailed Specification Dossier -->
				<article class="career-spec-panel">

					<!-- Key Metrics Pill Ribbon -->
					<div class="spec-metrics-ribbon">
						<div class="metric-node">
							<span class="metric-title"><?php esc_html_e( 'Location', 'vpdl-theme' ); ?></span>
							<strong><?php echo esc_html( $role['location'] ); ?></strong>
						</div>
						<div class="metric-node">
							<span class="metric-title"><?php esc_html_e( 'Employment Basis', 'vpdl-theme' ); ?></span>
							<strong><?php echo esc_html( $role['type'] ); ?></strong>
						</div>
						<div class="metric-node">
							<span class="metric-title"><?php esc_html_e( 'Experience Level', 'vpdl-theme' ); ?></span>
							<strong><?php echo esc_html( $role['experience'] ); ?></strong>
						</div>
						<div class="metric-node">
							<span class="metric-title"><?php esc_html_e( 'Remuneration', 'vpdl-theme' ); ?></span>
							<strong class="text-brand-red"><?php echo esc_html( $role['remuneration'] ); ?></strong>
						</div>
					</div>

					<!-- Role Overview -->
					<div class="spec-section">
						<div class="spec-section-header">
							<span class="mono-idx">01</span>
							<h2><?php esc_html_e( 'Practice Context & Purpose', 'vpdl-theme' ); ?></h2>
						</div>
						<p><?php echo esc_html( $role['overview'] ); ?></p>
					</div>

					<!-- Responsibilities -->
					<div class="spec-section">
						<div class="spec-section-header">
							<span class="mono-idx">02</span>
							<h2><?php esc_html_e( 'Core Responsibilities & Deliverables', 'vpdl-theme' ); ?></h2>
						</div>
						<ul class="spec-checklist">
							<?php foreach ( $role['responsibilities'] as $resp ) : ?>
								<li>
									<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
									<span><?php echo esc_html( $resp ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<!-- Candidate Requirements -->
					<div class="spec-section">
						<div class="spec-section-header">
							<span class="mono-idx">03</span>
							<h2><?php esc_html_e( 'Experience & Technical Capabilities', 'vpdl-theme' ); ?></h2>
						</div>
						<ul class="spec-checklist">
							<?php foreach ( $role['requirements'] as $req ) : ?>
								<li>
									<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
									<span><?php echo esc_html( $req ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<!-- Bottom Action Prompt -->
					<div class="spec-action-callout">
						<div>
							<h3><?php esc_html_e( 'Ready to Join Our Practice?', 'vpdl-theme' ); ?></h3>
							<p><?php esc_html_e( 'Applications are reviewed directly by our founders and practice directors with absolute confidentiality.', 'vpdl-theme' ); ?></p>
						</div>
						<button type="button" class="btn-brand-submit btn-career-cta open-apply-modal-btn">
							<span><?php esc_html_e( 'Apply for this Position', 'vpdl-theme' ); ?></span>
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
						</button>
					</div>

				</article>

				<!-- Right Column: Sticky Navigation & Practice Sidebar -->
				<aside class="career-sidebar">

					<!-- Sticky Snapshot Box -->
					<div class="sidebar-action-card">
						<span class="box-kicker"><?php esc_html_e( 'Candidate Gateway', 'vpdl-theme' ); ?></span>
						<h4><?php esc_html_e( 'Apply for this Role', 'vpdl-theme' ); ?></h4>
						<p><?php esc_html_e( 'Direct applications are processed directly by our directorate team within 5 business days.', 'vpdl-theme' ); ?></p>

						<button type="button" class="btn-brand-submit btn-career-cta w-100 open-apply-modal-btn">
							<span><?php esc_html_e( 'Start Application', 'vpdl-theme' ); ?></span>
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
						</button>

						<div class="sidebar-contact-note">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
							<span>
								<?php
								printf(
									/* translators: %s: email link */
									esc_html__( 'Enquiries: %s', 'vpdl-theme' ),
									'<a href="' . esc_url( 'mailto:' . antispambot( $vpdl_email ) ) . '">' . esc_html( antispambot( $vpdl_email ) ) . '</a>'
								);
								?>
							</span>
						</div>
					</div>

					<!-- Other Active Opportunities -->
					<div class="sidebar-roles-box">
						<h4><?php esc_html_e( 'Other Open Roles', 'vpdl-theme' ); ?></h4>
						<nav class="sidebar-roles-list" aria-label="<?php esc_attr_e( 'Other Open Roles', 'vpdl-theme' ); ?>">
							<?php foreach ( $roles as $rKey => $rData ) : ?>
								<a href="<?php echo esc_url( add_query_arg( array( 'id' => $rKey ), home_url( '/career-single' ) ) ); ?>" class="<?php echo $rKey === $role['id'] ? 'is-active' : ''; ?>">
									<div>
										<strong><?php echo esc_html( $rData['title'] ); ?></strong>
										<small><?php echo esc_html( $rData['location'] ); ?></small>
									</div>
									<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="9 18 15 12 9 6"></polyline></svg>
								</a>
							<?php endforeach; ?>
						</nav>
					</div>

				</aside>

			</div>
		</section>

		<!-- Modal Application Overlay -->
		<div id="applyModal" class="career-modal-backdrop" aria-hidden="true" role="dialog" aria-labelledby="modalRoleTitle">
			<div class="career-modal-window">
				<div class="modal-header">
					<div>
						<h3 id="modalRoleTitle"><?php echo esc_html( $role['title'] ); ?></h3>
					</div>
					<button type="button" class="modal-close-btn" id="closeApplyModal" aria-label="<?php esc_attr_e( 'Close Application Window', 'vpdl-theme' ); ?>">&times;</button>
				</div>

				<form id="singleCareerApplyForm" method="POST" action="<?php echo esc_url( home_url( '/contact' ) ); ?>" enctype="multipart/form-data">
					<?php wp_nonce_field( 'vpdl_career_application_action', 'vpdl_career_application_nonce' ); ?>
					<input type="hidden" name="form_type" value="career_application">
					<input type="hidden" name="applied_position" value="<?php echo esc_attr( $role['title'] ); ?>">
					<input type="hidden" name="position_ref" value="<?php echo esc_attr( $role['ref_code'] ); ?>">

					<div class="modal-form-grid">
						<div>
							<label class="form-label" for="appName"><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
							<input class="form-control" type="text" id="appName" name="applicant_name" required placeholder="<?php esc_attr_e( 'e.g. John Doe', 'vpdl-theme' ); ?>">
						</div>

						<div>
							<label class="form-label" for="appEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
							<input class="form-control" type="email" id="appEmail" name="applicant_email" required placeholder="<?php esc_attr_e( 'john@example.com', 'vpdl-theme' ); ?>">
						</div>

						<div>
							<label class="form-label" for="appPhone"><?php esc_html_e( 'Phone Number', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
							<input class="form-control" type="tel" id="appPhone" name="applicant_phone" required placeholder="<?php esc_attr_e( '+44 7123 456789', 'vpdl-theme' ); ?>">
						</div>

						<div>
							<label class="form-label" for="appLocation"><?php esc_html_e( 'Notice Period & Location', 'vpdl-theme' ); ?></label>
							<input class="form-control" type="text" id="appLocation" name="applicant_location" placeholder="<?php esc_attr_e( 'e.g. 1 Month / Bristol', 'vpdl-theme' ); ?>">
						</div>

						<div class="modal-field-full">
							<label class="form-label" for="appCover"><?php esc_html_e( 'Brief Note / Practice Background', 'vpdl-theme' ); ?></label>
							<textarea class="form-control" id="appCover" name="applicant_notes" rows="3" placeholder="<?php esc_attr_e( 'Briefly highlight your experience with UK Eurocodes, Planning Portal, or project coordination...', 'vpdl-theme' ); ?>"></textarea>
						</div>

						<div class="modal-field-full">
							<label class="form-label" for="appLink"><?php esc_html_e( 'CV / Portfolio Web Link (LinkedIn, Drive, Dropbox)', 'vpdl-theme' ); ?></label>
							<input class="form-control" type="url" id="appLink" name="applicant_link" placeholder="<?php esc_attr_e( 'https://linkedin.com/in/... or portfolio URL', 'vpdl-theme' ); ?>">
						</div>

						<div class="modal-field-full mt-6">
							<button type="submit" id="btnSubmitModal" class="btn-brand-submit btn-career-cta w-100">
								<span id="btnModalText"><?php esc_html_e( 'Submit Application to Practice Directors', 'vpdl-theme' ); ?></span>
								<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
							</button>
						</div>
					</div>

					<div id="modalSuccessAlert" class="form-status-alert is-hidden" role="status" aria-live="polite">
						<?php esc_html_e( 'Thank you. Your candidate dossier has been forwarded directly to our directors. We will contact you following technical review.', 'vpdl-theme' ); ?>
					</div>
				</form>
			</div>
		</div>

	</main>

<?php get_footer(); ?>