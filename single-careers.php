<?php
/**
 * Template Name: Single Career
 * Template Post Type: page
 *
 * Single Career Opportunity Detail: VPDL.
 * Dedicated dynamic position dossier, specification profile, and direct in-page application gateway (No Modal).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// 1. Load Dynamic Careers from Settings.
$vpdl_all_careers = function_exists( 'vpdl_get_all_careers' ) ? vpdl_get_all_careers() : array();

$vpdl_roles = array();
foreach ( $vpdl_all_careers as $vpdl_item ) {
	$r_slug = (string) ( $vpdl_item['slug'] ?? '' );
	if ( '' === $r_slug ) {
		continue;
	}

	$resp_raw = $vpdl_item['responsibilities'] ?? array();
	$resp_arr = is_array( $resp_raw ) ? $resp_raw : array_filter( array_map( 'trim', explode( "\n", (string) $resp_raw ) ) );

	$req_raw = $vpdl_item['requirements'] ?? array();
	$req_arr = is_array( $req_raw ) ? $req_raw : array_filter( array_map( 'trim', explode( "\n", (string) $req_raw ) ) );

	$ben_raw = $vpdl_item['benefits'] ?? array();
	$ben_arr = is_array( $ben_raw ) ? $ben_raw : array_filter( array_map( 'trim', explode( "\n", (string) $ben_raw ) ) );

	$tag_color = (string) ( $vpdl_item['tag_color'] ?? 'blue' );
	$tag_class = 'vpdl-tag-' . ( in_array( $tag_color, array( 'blue', 'red', 'purple' ), true ) ? $tag_color : 'blue' );

	$vpdl_roles[ $r_slug ] = array(
		'id'               => $r_slug,
		'title'            => (string) ( $vpdl_item['title'] ?? '' ),
		'discipline'       => (string) ( $vpdl_item['discipline'] ?? '' ),
		'discipline_tag'   => $tag_class,
		'ref_code'         => (string) ( $vpdl_item['code'] ?? 'VPDL-2026' ),
		'location'         => (string) ( $vpdl_item['location'] ?? '' ),
		'type'             => (string) ( $vpdl_item['employment_type'] ?? 'Full-Time' ),
		'experience'       => (string) ( $vpdl_item['experience'] ?? '' ),
		'remuneration'     => (string) ( $vpdl_item['salary'] ?? '' ),
		'posted'           => '2026-01-15',
		'lead'             => (string) ( $vpdl_item['short_desc'] ?? '' ),
		'overview'         => (string) ( $vpdl_item['overview'] ?? ( $vpdl_item['short_desc'] ?? '' ) ),
		'responsibilities' => $resp_arr,
		'requirements'     => $req_arr,
		'benefits'         => $ben_arr,
	);
}

// 2. Determine Active Role from Query String (?role= or ?id=).
$vpdl_requested_id = '';
if ( isset( $_GET['role'] ) ) {
	$vpdl_requested_id = sanitize_title( wp_unslash( $_GET['role'] ) );
} elseif ( isset( $_GET['id'] ) ) {
	$vpdl_requested_id = sanitize_title( wp_unslash( $_GET['id'] ) );
}

$vpdl_first_key = ! empty( $vpdl_roles ) ? (string) array_key_first( $vpdl_roles ) : '';
$vpdl_role      = ( '' !== $vpdl_requested_id && isset( $vpdl_roles[ $vpdl_requested_id ] ) )
	? $vpdl_roles[ $vpdl_requested_id ]
	: ( '' !== $vpdl_first_key ? $vpdl_roles[ $vpdl_first_key ] : array(
		'id'               => 'general-role',
		'title'            => __( 'Practice Opportunity', 'vpdl-theme' ),
		'discipline'       => __( 'VPDL Practice', 'vpdl-theme' ),
		'discipline_tag'   => 'vpdl-tag-blue',
		'ref_code'         => 'VPDL-2026',
		'location'         => __( 'United Kingdom', 'vpdl-theme' ),
		'type'             => __( 'Full-Time', 'vpdl-theme' ),
		'experience'       => __( 'UK Practice', 'vpdl-theme' ),
		'remuneration'     => __( 'Competitive', 'vpdl-theme' ),
		'posted'           => '2026-01-15',
		'lead'             => '',
		'overview'         => '',
		'responsibilities' => array(),
		'requirements'     => array(),
		'benefits'         => array(),
	) );

$vpdl_single_base_url = home_url( '/career-single' );
$vpdl_careers_url     = home_url( '/careers' );
$vpdl_current_url     = add_query_arg( array( 'role' => $vpdl_role['id'] ), $vpdl_single_base_url );
$vpdl_email           = (string) get_option( 'vpdl_careers_hr_email', 'vpdl.uk@gmail.com' );

// 3. Handle Direct In-Page Application Submission -> Save to Applications Tab + Send Email.
$vpdl_apply_success = false;
$vpdl_apply_error   = '';

if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['vpdl_career_apply_submit'] ) ) {
	$nonce = isset( $_POST['vpdl_career_application_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_career_application_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'vpdl_career_application_action' ) ) {
		$vpdl_apply_error = __( 'Security verification failed. Please refresh the page and try again.', 'vpdl-theme' );
	} else {
		$app_name     = isset( $_POST['applicant_name'] ) ? sanitize_text_field( wp_unslash( $_POST['applicant_name'] ) ) : '';
		$app_email    = isset( $_POST['applicant_email'] ) ? sanitize_email( wp_unslash( $_POST['applicant_email'] ) ) : '';
		$app_phone    = isset( $_POST['applicant_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['applicant_phone'] ) ) : '';
		$app_location = isset( $_POST['applicant_location'] ) ? sanitize_text_field( wp_unslash( $_POST['applicant_location'] ) ) : '';
		$app_notes    = isset( $_POST['applicant_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['applicant_notes'] ) ) : '';
		$app_link     = isset( $_POST['applicant_link'] ) ? esc_url_raw( wp_unslash( $_POST['applicant_link'] ) ) : '';
		$app_pos      = isset( $_POST['applied_position'] ) ? sanitize_text_field( wp_unslash( $_POST['applied_position'] ) ) : $vpdl_role['title'];
		$app_ref      = isset( $_POST['position_ref'] ) ? sanitize_text_field( wp_unslash( $_POST['position_ref'] ) ) : $vpdl_role['ref_code'];

		if ( '' === $app_name || ! is_email( $app_email ) || '' === $app_phone ) {
			$vpdl_apply_error = __( 'Please ensure your full name, valid email address, and contact number are provided.', 'vpdl-theme' );
		} else {
			if ( function_exists( 'vpdl_save_career_application' ) ) {
				vpdl_save_career_application(
					array(
						'position' => $app_pos,
						'ref_code' => $app_ref,
						'name'     => $app_name,
						'email'    => $app_email,
						'phone'    => $app_phone,
						'location' => $app_location,
						'link'     => $app_link,
						'notes'    => $app_notes,
					)
				);
			}

			$subject = sprintf( 'VPDL Career Application [%s]: %s — %s', $app_ref, $app_pos, $app_name );
			$body    = "Position: {$app_pos} ({$app_ref})\n"
					 . "Applicant Name: {$app_name}\n"
					 . "Email: {$app_email}\n"
					 . "Phone: {$app_phone}\n"
					 . "Notice Period & Location: {$app_location}\n"
					 . "CV / Portfolio Link: {$app_link}\n\n"
					 . "Practice Background / Cover Note:\n{$app_notes}";

			$headers = array( 'Reply-To: ' . $app_name . ' <' . $app_email . '>' );
			wp_mail( $vpdl_email, $subject, $body, $headers );
			$vpdl_apply_success = true;
		}
	}
}

$vpdl_career_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $vpdl_current_url . '#breadcrumb',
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
					'name'     => __( 'Careers', 'vpdl-theme' ),
					'item'     => $vpdl_careers_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => $vpdl_role['title'],
					'item'     => $vpdl_current_url,
				),
			),
		),
		array(
			'@type'              => 'JobPosting',
			'title'              => $vpdl_role['title'],
			'description'        => $vpdl_role['lead'],
			'identifier'         => array(
				'@type' => 'PropertyValue',
				'name'  => 'Volume Planning & Developments Ltd',
				'value' => $vpdl_role['ref_code'],
			),
			'datePosted'         => $vpdl_role['posted'],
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
					'addressLocality' => $vpdl_role['location'],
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
	<?php echo wp_json_encode( $vpdl_career_schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<!-- =========================================================
	     SINGLE CAREER ROLE DOSSIER (NO MODAL - DIRECT IN-PAGE FORM)
	     ========================================================= -->
	<main id="vpdl-primary" class="vpdl-single-career-wrapper">

		<!-- Top Ambient Backdrop -->
		<div class="vpdl-career-top-backdrop">
			<!-- Centered Breadcrumbs -->
			<div class="vpdl-breadcrumb-section">
				<div class="vpdl-container vpdl-breadcrumb-container">
					<nav class="vpdl-breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
							<?php esc_html_e( 'Home', 'vpdl-theme' ); ?>
						</a>
						<span class="vpdl-separator" aria-hidden="true">/</span>
						<a href="<?php echo esc_url( $vpdl_careers_url ); ?>"><?php esc_html_e( 'Careers', 'vpdl-theme' ); ?></a>
						<span class="vpdl-separator" aria-hidden="true">/</span>
						<span class="vpdl-current" aria-current="page"><?php echo esc_html( $vpdl_role['title'] ); ?></span>
					</nav>
				</div>
			</div>

			<!-- Hero Header -->
			<section class="vpdl-career-hero vpdl-centered-hero" id="vpdl-career-hero">
				<div class="vpdl-container vpdl-hero-container" data-reveal>
					<h1><?php echo esc_html( $vpdl_role['title'] ); ?></h1>
					<p class="vpdl-career-hero-lead"><?php echo esc_html( $vpdl_role['lead'] ); ?></p>
				</div>
			</section>
		</div>

		<!-- Main Workspace Layout -->
		<section class="vpdl-container vpdl-single-career-main-section" id="vpdl-single-career-main">
			<div class="vpdl-single-career-grid" data-reveal>

				<!-- Left Column: Detailed Specification Dossier & Direct Application Form -->
				<article class="vpdl-career-spec-panel" id="vpdl-career-spec-panel">

					<!-- Key Metrics Pill Ribbon -->
					<div class="vpdl-spec-metrics-ribbon">
						<div class="vpdl-metric-node">
							<span class="vpdl-metric-title"><?php esc_html_e( 'Location', 'vpdl-theme' ); ?></span>
							<strong><?php echo esc_html( $vpdl_role['location'] ); ?></strong>
						</div>
						<div class="vpdl-metric-node">
							<span class="vpdl-metric-title"><?php esc_html_e( 'Employment Basis', 'vpdl-theme' ); ?></span>
							<strong><?php echo esc_html( $vpdl_role['type'] ); ?></strong>
						</div>
						<div class="vpdl-metric-node">
							<span class="vpdl-metric-title"><?php esc_html_e( 'Experience Level', 'vpdl-theme' ); ?></span>
							<strong><?php echo esc_html( $vpdl_role['experience'] ); ?></strong>
						</div>
						<div class="vpdl-metric-node">
							<span class="vpdl-metric-title"><?php esc_html_e( 'Remuneration', 'vpdl-theme' ); ?></span>
							<strong class="vpdl-text-brand-red"><?php echo esc_html( $vpdl_role['remuneration'] ); ?></strong>
						</div>
					</div>

					<!-- Role Overview -->
					<?php if ( '' !== trim( $vpdl_role['overview'] ) ) : ?>
						<div class="vpdl-spec-section">
							<div class="vpdl-spec-section-header">
								<span class="vpdl-mono-idx">01</span>
								<h2><?php esc_html_e( 'Practice Context & Purpose', 'vpdl-theme' ); ?></h2>
							</div>
							<p><?php echo esc_html( $vpdl_role['overview'] ); ?></p>
						</div>
					<?php endif; ?>

					<!-- Responsibilities -->
					<?php if ( ! empty( $vpdl_role['responsibilities'] ) ) : ?>
						<div class="vpdl-spec-section">
							<div class="vpdl-spec-section-header">
								<span class="vpdl-mono-idx">02</span>
								<h2><?php esc_html_e( 'Core Responsibilities & Deliverables', 'vpdl-theme' ); ?></h2>
							</div>
							<ul class="vpdl-spec-checklist">
								<?php foreach ( $vpdl_role['responsibilities'] as $resp ) : ?>
									<li>
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
										<span><?php echo esc_html( $resp ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<!-- Candidate Requirements -->
					<?php if ( ! empty( $vpdl_role['requirements'] ) ) : ?>
						<div class="vpdl-spec-section">
							<div class="vpdl-spec-section-header">
								<span class="vpdl-mono-idx">03</span>
								<h2><?php esc_html_e( 'Experience & Technical Capabilities', 'vpdl-theme' ); ?></h2>
							</div>
							<ul class="vpdl-spec-checklist">
								<?php foreach ( $vpdl_role['requirements'] as $req ) : ?>
									<li>
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
										<span><?php echo esc_html( $req ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<!-- Benefits -->
					<?php if ( ! empty( $vpdl_role['benefits'] ) ) : ?>
						<div class="vpdl-spec-section">
							<div class="vpdl-spec-section-header">
								<span class="vpdl-mono-idx">04</span>
								<h2><?php esc_html_e( 'Package & Practice Benefits', 'vpdl-theme' ); ?></h2>
							</div>
							<ul class="vpdl-spec-checklist">
								<?php foreach ( $vpdl_role['benefits'] as $ben ) : ?>
									<li>
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>
										<span><?php echo esc_html( $ben ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<!-- Direct In-Page Application Section (No Modal) -->
					<div class="vpdl-spec-section" id="vpdl-direct-application-form">
						<div class="vpdl-spec-section-header">
							<span class="vpdl-mono-idx"><?php echo ! empty( $vpdl_role['benefits'] ) ? '05' : '04'; ?></span>
							<h2><?php esc_html_e( 'Apply for this Position', 'vpdl-theme' ); ?></h2>
						</div>

						<p class="vpdl-mb-12"><?php esc_html_e( 'Applications are reviewed directly by our founders and practice directors with absolute confidentiality.', 'vpdl-theme' ); ?></p>

						<?php if ( $vpdl_apply_success ) : ?>
							<div class="vpdl-form-status-alert vpdl-mb-12" id="vpdlCareerSuccessAlert" role="status" aria-live="polite">
								<?php esc_html_e( 'Thank you. Your candidate dossier has been recorded and forwarded directly to our directors. We will contact you following technical review.', 'vpdl-theme' ); ?>
							</div>
						<?php elseif ( '' !== $vpdl_apply_error ) : ?>
							<div class="vpdl-form-status-alert vpdl-is-error vpdl-mb-12" id="vpdlCareerErrorAlert" role="alert">
								<?php echo esc_html( $vpdl_apply_error ); ?>
							</div>
						<?php endif; ?>

						<form id="vpdlSingleCareerApplyForm" method="POST" action="<?php echo esc_url( $vpdl_current_url ); ?>#vpdl-direct-application-form" novalidate>
							<?php wp_nonce_field( 'vpdl_career_application_action', 'vpdl_career_application_nonce' ); ?>
							<input type="hidden" name="form_type" value="career_application">
							<input type="hidden" name="applied_position" value="<?php echo esc_attr( $vpdl_role['title'] ); ?>">
							<input type="hidden" name="position_ref" value="<?php echo esc_attr( $vpdl_role['ref_code'] ); ?>">

							<div class="vpdl-modal-form-grid">
								<div>
									<label class="vpdl-form-label" for="vpdlAppName"><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
									<input class="vpdl-form-control" type="text" id="vpdlAppName" name="applicant_name" required placeholder="<?php esc_attr_e( 'e.g. John Doe', 'vpdl-theme' ); ?>">
								</div>

								<div>
									<label class="vpdl-form-label" for="vpdlAppEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
									<input class="vpdl-form-control" type="email" id="vpdlAppEmail" name="applicant_email" required placeholder="<?php esc_attr_e( 'john@example.com', 'vpdl-theme' ); ?>">
								</div>

								<div>
									<label class="vpdl-form-label" for="vpdlAppPhone"><?php esc_html_e( 'Phone Number', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
									<input class="vpdl-form-control" type="tel" id="vpdlAppPhone" name="applicant_phone" required placeholder="<?php esc_attr_e( '+44 7123 456789', 'vpdl-theme' ); ?>">
								</div>

								<div>
									<label class="vpdl-form-label" for="vpdlAppLocation"><?php esc_html_e( 'Notice Period & Location', 'vpdl-theme' ); ?></label>
									<input class="vpdl-form-control" type="text" id="vpdlAppLocation" name="applicant_location" placeholder="<?php esc_attr_e( 'e.g. 1 Month / Bristol', 'vpdl-theme' ); ?>">
								</div>

								<div class="vpdl-modal-field-full">
									<label class="vpdl-form-label" for="vpdlAppCover"><?php esc_html_e( 'Brief Note / Practice Background', 'vpdl-theme' ); ?></label>
									<textarea class="vpdl-form-control" id="vpdlAppCover" name="applicant_notes" rows="3" placeholder="<?php esc_attr_e( 'Briefly highlight your experience with UK Eurocodes, Planning Portal, or project coordination...', 'vpdl-theme' ); ?>"></textarea>
								</div>

								<div class="vpdl-modal-field-full">
									<label class="vpdl-form-label" for="vpdlAppLink"><?php esc_html_e( 'CV / Portfolio Web Link (LinkedIn, Drive, Dropbox)', 'vpdl-theme' ); ?></label>
									<input class="vpdl-form-control" type="url" id="vpdlAppLink" name="applicant_link" placeholder="<?php esc_attr_e( 'https://linkedin.com/in/... or portfolio URL', 'vpdl-theme' ); ?>">
								</div>

								<div class="vpdl-modal-field-full vpdl-mt-6">
									<button type="submit" name="vpdl_career_apply_submit" value="1" id="vpdlBtnSubmitCareer" class="vpdl-btn-brand-submit vpdl-btn-career-cta vpdl-w-100">
										<span id="vpdlBtnCareerText"><?php esc_html_e( 'Submit Application to Practice Directors', 'vpdl-theme' ); ?></span>
										<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
									</button>
								</div>
							</div>
						</form>
					</div>

				</article>

				<!-- Right Column: Sticky Navigation & Practice Sidebar -->
				<aside class="vpdl-career-sidebar" id="vpdl-career-sidebar">

					<!-- Sticky Snapshot Box -->
					<div class="vpdl-sidebar-action-card">
						<span class="vpdl-box-kicker"><?php esc_html_e( 'Candidate Gateway', 'vpdl-theme' ); ?></span>
						<h4><?php esc_html_e( 'Apply for this Role', 'vpdl-theme' ); ?></h4>
						<p><?php esc_html_e( 'Direct applications are processed directly by our directorate team within 5 business days.', 'vpdl-theme' ); ?></p>

						<a href="#vpdl-direct-application-form" class="vpdl-btn-brand-submit vpdl-btn-career-cta vpdl-w-100">
							<span><?php esc_html_e( 'Start Application', 'vpdl-theme' ); ?></span>
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg>
						</a>

						<div class="vpdl-sidebar-contact-note">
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
					<div class="vpdl-sidebar-roles-box">
						<h4><?php esc_html_e( 'Other Open Roles', 'vpdl-theme' ); ?></h4>
						<nav class="vpdl-sidebar-roles-list" aria-label="<?php esc_attr_e( 'Other Open Roles', 'vpdl-theme' ); ?>">
							<?php foreach ( $vpdl_roles as $r_key => $r_data ) : ?>
								<a href="<?php echo esc_url( add_query_arg( array( 'role' => $r_key ), $vpdl_single_base_url ) ); ?>" class="<?php echo $r_key === $vpdl_role['id'] ? 'vpdl-is-active' : ''; ?>">
									<div>
										<strong><?php echo esc_html( $r_data['title'] ); ?></strong>
										<small><?php echo esc_html( $r_data['location'] ); ?></small>
									</div>
									<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="9 18 15 12 9 6"></polyline></svg>
								</a>
							<?php endforeach; ?>
						</nav>
					</div>

				</aside>

			</div>
		</section>

	</main>

<?php get_footer(); ?>