<?php
/**
 * VPDL Settings Tab: Careers (All Careers + Add/Edit Career + Applications Inbox, No Modal).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return default careers seed items if none saved yet.
 *
 * @return array<int, array<string, mixed>>
 */
function vpdl_get_default_careers_list() {
	return array(
		array(
			'id'               => 'vpdl-job-01',
			'slug'             => 'structural-engineer',
			'code'             => 'SDM-2026-01',
			'discipline'       => 'Structural Engineering (SDM)',
			'tag_color'        => 'blue',
			'status'           => 'Active Recruitment',
			'title'            => 'Senior / Chartered Structural Design Engineer',
			'location'         => 'Newport / Bristol Hub · Hybrid',
			'employment_type'  => 'Full-Time (Permanent)',
			'experience'       => '5+ Years UK Practice',
			'salary'           => '£45,000 – £58,000 + Benefits',
			'salary_min'       => '45000',
			'salary_max'       => '58000',
			'short_desc'       => 'Lead structural engineering calculations and detail drafting for residential house extensions, steel frame knockouts (RSJ/box frames), reinforced concrete foundations, and multi-storey commercial conversions up to RIBA Stage 4. You will work alongside our founder and lead structural consultant (25+ years experience) to interface directly with local authority Building Control and private approved inspectors.',
			'responsibilities' => "Produce Eurocode (BS EN 1990–1997) structural calculations for steel, concrete, timber, and masonry.\nPrepare clear structural general arrangement drawings and connection details up to RIBA Stage 4.\nLiaise directly with Local Authority Building Control (LABC) and private approved inspectors.\nConduct site structural audits, foundation bearing checks, and steelwork inspections.",
			'requirements'     => "MEng / BEng (Hons) in Civil or Structural Engineering (Chartered or near-Chartered MIStructE / MICE).\nMinimum 5 years of UK residential and commercial structural design consultancy experience.\nProficiency in MasterSeries, Tekla Tedds, and AutoCAD / Revit.\nStrong understanding of UK Building Regulations Approved Document A.",
			'benefits'         => "Competitive salary (£45,000 – £58,000) plus performance bonus.\nHybrid working across Newport / Bristol studio and remote home office.\nProfessional chartership sponsorship and annual CPD allowance.\n28 days annual leave plus UK bank holidays and workplace pension.",
			'tags'             => 'Steel (BS EN 1993), Concrete & Raft Foundations, Building Control Sign-Off, MasterSeries / Tedds, RIBA Stages 1–4',
		),
		array(
			'id'               => 'vpdl-job-02',
			'slug'             => 'planning-consultant',
			'code'             => 'PDM-2026-02',
			'discipline'       => 'Planning Design Management (PDM)',
			'tag_color'        => 'red',
			'status'           => 'Active Recruitment',
			'title'            => 'Chartered Town Planning Consultant & PDM Lead',
			'location'         => 'London / Newport Studio · Hybrid',
			'employment_type'  => 'Full-Time',
			'experience'       => '3+ Years Planning Consultancy',
			'salary'           => '£38,000 – £48,000 + Bonus',
			'salary_min'       => '38000',
			'salary_max'       => '48000',
			'short_desc'       => 'Lead statutory planning appraisals, Design & Access Statements (DAS), Class MA prior approval submissions, and lawful development certificates. You will negotiate directly with local planning officers across Newport, Bristol, Cardiff, London, and Northern England to de-risk investment assets and unlock development potential.',
			'responsibilities' => "Prepare planning feasibility appraisals, Design & Access Statements, and policy justifications.\nManage Class MA Prior Approval, Householder, Full Planning, and Lawful Development Certificate submissions.\nNegotiate directly with Local Planning Authority (LPA) case officers and statutory consultees.\nLead Section 78 written representation appeals and pre-application enquiries.",
			'requirements'     => "RTPI accredited degree in Town & Country Planning (MRTPI preferred).\n3+ years UK private consultancy or local authority development management experience.\nIn-depth knowledge of GPDO 2015, NPPF, and commercial-to-residential conversions.\nExcellent written advocacy and client communication skills.",
			'benefits'         => "Salary £38,000 – £48,000 plus project approval bonus scheme.\nFlexible hybrid model between London E6 / Newport hubs.\nFull RTPI membership fees paid annually.\n28 days annual leave plus pension contribution.",
			'tags'             => 'Town Planning Appeals, Permitted Development (GPDO 2015), Class MA Conversions, Section 106 Negotiations, LPA Officer Liaison',
		),
		array(
			'id'               => 'vpdl-job-03',
			'slug'             => 'architectural-designer',
			'code'             => 'ARC-2026-03',
			'discipline'       => 'Architectural Design (ARC)',
			'tag_color'        => 'purple',
			'status'           => 'Active Recruitment',
			'title'            => 'Architectural Designer & 3D Visualisation Specialist',
			'location'         => 'London / South Wales Studio',
			'employment_type'  => 'Full-Time',
			'experience'       => '2+ Years Technical Architecture',
			'salary'           => '£32,000 – £42,000',
			'salary_min'       => '32000',
			'salary_max'       => '42000',
			'short_desc'       => 'Develop 1:50 general arrangement plans, contextual elevations, high-resolution photorealistic 3D renders, and technical Building Regulations drawing packs. You will collaborate directly with our structural engineering team to ensure aesthetic designs align with structural load paths and building fabric constraints.',
			'responsibilities' => "Produce 1:50 existing and proposed architectural plans, sections, and contextual elevations.\nCreate photorealistic 3D exterior and interior visualisations for planning and investor decks.\nCompile detailed Building Regulations packages (Parts B, E, K, L, M, O).\nCoordinate CAD/BIM models directly with in-house structural engineers.",
			'requirements'     => "Degree in Architecture (RIBA Part 1/2) or Architectural Technology (CIAT).\n2+ years UK residential extension, loft conversion, and commercial fit-out experience.\nHigh proficiency in Revit, AutoCAD, SketchUp, and Lumion / V-Ray.\nSound working knowledge of UK Building Regulations Approved Documents.",
			'benefits'         => "Salary £32,000 – £42,000 reviewed annually.\nModern studio environment with high-spec BIM & rendering workstations.\nMentorship towards RIBA Part 3 or MCIAT chartership.\n28 days holiday plus bank holidays.",
			'tags'             => '3D Concept Modeling, Revit / AutoCAD / SketchUp, 1:20 Technical Junctions, Approved Document L & B, Residential & Commercial',
		),
		array(
			'id'               => 'vpdl-job-04',
			'slug'             => 'project-management-surveyor',
			'code'             => 'PMC-2026-04',
			'discipline'       => 'Project Management & Surveying (PMC/BSM)',
			'tag_color'        => 'blue',
			'status'           => 'Active Recruitment',
			'title'            => 'Project Management & Party Wall Surveying Officer',
			'location'         => 'Regional UK / South West · Site & Office',
			'employment_type'  => 'Full-Time',
			'experience'       => '4+ Years Site & Surveying Exp',
			'salary'           => '£42,000 – £52,000 + Travel',
			'salary_min'       => '42000',
			'salary_max'       => '52000',
			'short_desc'       => 'Administer JCT minor works and intermediate building contracts, oversee on-site quality verification milestones, manage contractor vetting, and draft statutory Party Wall Act 1996 notices and Schedules of Condition across commercial and residential sites.',
			'responsibilities' => "Prepare and serve statutory Party Wall etc. Act 1996 notices (Sections 1, 2, and 6).\nCarry out detailed photographic Schedules of Condition and draft Party Wall Awards.\nAdminister JCT Minor Works contracts, tender vetting, and interim payment valuations.\nConduct regular site quality and progress audits across South West England and Wales.",
			'requirements'     => "Degree in Building Surveying, Construction Management, or Civil Engineering (RICS / MCIOB pathway).\n4+ years practical UK site supervision and Party Wall surveying experience.\nFull UK driving licence and willingness to travel to regional sites.\nStrong commercial awareness and contractor negotiation skills.",
			'benefits'         => "Salary £42,000 – £52,000 plus mileage / travel allowance.\nRICS / CIOB professional subscription support.\nCompany laptop, mobile, and laser surveying equipment provided.\n28 days annual leave plus workplace pension.",
			'tags'             => 'JCT Contract Administration, Party Wall Act 1996 Awards, Photographic Schedules, Site Milestone Sign-Off, Contractor Vetting',
		),
	);
}

/**
 * Retrieve all stored careers (or seed defaults on first run).
 *
 * @return array<int, array<string, mixed>>
 */
function vpdl_get_all_careers() {
	$saved = get_option( 'vpdl_careers_items', null );
	if ( null === $saved || ! is_array( $saved ) ) {$defaults = vpdl_get_default_careers_list();
		update_option( 'vpdl_careers_items', $defaults );
		return $defaults;
	}
	return $saved;
}

/**
 * Retrieve all submitted career applications (newest first).
 *
 * @return array<int, array<string, string>>
 */
function vpdl_get_career_applications() {
	$apps = get_option( 'vpdl_career_applications_list', array() );
	return is_array( $apps ) ?$apps : array();
}

/**
 * Save a new career application entry into WordPress options.
 *
 * @param array<string, string> $data Sanitized application fields.
 * @return string Generated application ID.
 */
function vpdl_save_career_application( array $data ) {
	$apps   = vpdl_get_career_applications();$app_id = 'vpdl-app-' . wp_generate_password( 8, false, false );

	$entry = array(
		'id'           => $app_id,
		'position'     => sanitize_text_field( (string) ( $data['position'] ?? '' ) ),
		'ref_code'     => sanitize_text_field( (string) ( $data['ref_code'] ?? '' ) ),
		'name'         => sanitize_text_field( (string) ( $data['name'] ?? '' ) ),
		'email'        => sanitize_email( (string) ( $data['email'] ?? '' ) ),
		'phone'        => sanitize_text_field( (string) ( $data['phone'] ?? '' ) ),
		'location'     => sanitize_text_field( (string) ( $data['location'] ?? '' ) ),
		'link'         => esc_url_raw( (string) ( $data['link'] ?? '' ) ),
		'notes'        => sanitize_textarea_field( (string) ( $data['notes'] ?? '' ) ),
		'submitted_at' => current_time( 'mysql' ),
		'status'       => 'New',
	);

	array_unshift( $apps,$entry );
	update_option( 'vpdl_career_applications_list', $apps );

	return $app_id;
}

/**
 * Handle Add, Edit, Delete for Careers and Delete/Mark-Read for Applications in WP Admin.
 *
 * @return void
 */
function vpdl_handle_careers_admin_actions() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$page = isset($_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';$tab  = isset( $_GET['vpdl_tab'] ) ? sanitize_key( wp_unslash( $_GET['vpdl_tab'] ) ) : '';
	if ( 'vpdl-theme-settings' !== $page || 'careers' !==$tab ) {
		return;
	}

	$base_careers_url = add_query_arg(
		array(
			'page'     => 'vpdl-theme-settings',
			'vpdl_tab' => 'careers',
			'subtab'   => 'all',
		),
		admin_url( 'admin.php' )
	);

	$base_apps_url = add_query_arg(
		array(
			'page'     => 'vpdl-theme-settings',
			'vpdl_tab' => 'careers',
			'subtab'   => 'applications',
		),
		admin_url( 'admin.php' )
	);

	// 1. Delete Career Listing.
	if ( isset( $_GET['vpdl_action'] ) && 'delete' === sanitize_key( wp_unslash($_GET['vpdl_action'] ) ) ) {
		$job_id = isset($_GET['job_id'] ) ? sanitize_text_field( wp_unslash( $_GET['job_id'] ) ) : '';$nonce  = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

		if ( '' !== $job_id && wp_verify_nonce( $nonce, 'vpdl_delete_career_' .$job_id ) ) {
			$careers = vpdl_get_all_careers();$updated = array();
			foreach ( $careers as$item ) {
				if ( ( $item['id'] ?? '' ) !==$job_id ) {
					$updated[] =$item;
				}
			}
			update_option( 'vpdl_careers_items', $updated );
			wp_safe_redirect( add_query_arg( 'vpdl_notice', 'deleted', $base_careers_url ) );
			exit;
		}
	}

	// 2. Delete Submitted Application.
	if ( isset( $_GET['vpdl_action'] ) && 'delete_app' === sanitize_key( wp_unslash($_GET['vpdl_action'] ) ) ) {
		$app_id = isset($_GET['app_id'] ) ? sanitize_text_field( wp_unslash( $_GET['app_id'] ) ) : '';$nonce  = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

		if ( '' !== $app_id && wp_verify_nonce( $nonce, 'vpdl_delete_app_' .$app_id ) ) {
			$apps    = vpdl_get_career_applications();$updated = array();
			foreach ( $apps as$entry ) {
				if ( ( $entry['id'] ?? '' ) !==$app_id ) {
					$updated[] =$entry;
				}
			}
			update_option( 'vpdl_career_applications_list', $updated );
			wp_safe_redirect( add_query_arg( 'vpdl_notice', 'app_deleted', $base_apps_url ) );
			exit;
		}
	}

	// 3. Save (Add or Update) Career Listing.
	if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' ===$_SERVER['REQUEST_METHOD'] && isset( $_POST['vpdl_save_career_submit'] ) ) {$nonce = isset( $_POST['vpdl_career_form_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_career_form_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'vpdl_save_career_action' ) ) {
			return;
		}

		$edit_id = isset($_POST['vpdl_job_id'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_id'] ) ) : '';$title   = isset( $_POST['vpdl_job_title'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_title'] ) ) : '';
		if ( '' === $title ) {
			return;
		}

		$raw_slug = isset( $_POST['vpdl_job_slug'] ) ? sanitize_title( wp_unslash( $_POST['vpdl_job_slug'] ) ) : '';
		$slug     = '' !==$raw_slug ? $raw_slug : sanitize_title($title );

		$tag_color = isset( $_POST['vpdl_job_tag_color'] ) ? sanitize_key( wp_unslash( $_POST['vpdl_job_tag_color'] ) ) : 'blue';
		if ( ! in_array( $tag_color, array( 'blue', 'red', 'purple' ), true ) ) {$tag_color = 'blue';
		}

		$record = array(
			'id'               => '' !== $edit_id ? $edit_id : 'vpdl-job-' . wp_generate_password( 6, false, false ),
			'slug'             => $slug,
			'code'             => isset( $_POST['vpdl_job_code'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_code'] ) ) : 'VPDL-2026',
			'discipline'       => isset( $_POST['vpdl_job_discipline'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_discipline'] ) ) : '',
			'tag_color'        => $tag_color,
			'status'           => isset( $_POST['vpdl_job_status'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_status'] ) ) : 'Active Recruitment',
			'title'            => $title,
			'location'         => isset( $_POST['vpdl_job_location'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_location'] ) ) : '',
			'employment_type'  => isset( $_POST['vpdl_job_employment_type'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_employment_type'] ) ) : 'Full-Time',
			'experience'       => isset( $_POST['vpdl_job_experience'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_experience'] ) ) : '',
			'salary'           => isset( $_POST['vpdl_job_salary'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_salary'] ) ) : '',
			'salary_min'       => isset( $_POST['vpdl_job_salary_min'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_salary_min'] ) ) : '',
			'salary_max'       => isset( $_POST['vpdl_job_salary_max'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_salary_max'] ) ) : '',
			'short_desc'       => isset( $_POST['vpdl_job_short_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vpdl_job_short_desc'] ) ) : '',
			'responsibilities' => isset( $_POST['vpdl_job_responsibilities'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vpdl_job_responsibilities'] ) ) : '',
			'requirements'     => isset( $_POST['vpdl_job_requirements'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vpdl_job_requirements'] ) ) : '',
			'benefits'         => isset( $_POST['vpdl_job_benefits'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vpdl_job_benefits'] ) ) : '',
			'tags'             => isset( $_POST['vpdl_job_tags'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_job_tags'] ) ) : '',
		);

		$careers = vpdl_get_all_careers();$found   = false;
		foreach ( $careers as $idx =>$existing ) {
			if ( ( $existing['id'] ?? '' ) === $record['id'] ) {$careers[ $idx ] =$record;
				$found           = true;
				break;
			}
		}
		if ( ! $found ) {
			$careers[] =$record;
		}

		update_option( 'vpdl_careers_items', $careers );
		wp_safe_redirect( add_query_arg( 'vpdl_notice', $found ? 'updated' : 'created', $base_careers_url ) );
		exit;
	}
}
add_action( 'admin_init', 'vpdl_handle_careers_admin_actions' );

/**
 * Render the Careers tab with three sub-views: All Careers, Add Career & Applications (No Modal).
 *
 * @return void
 */
function vpdl_render_tab_careers_content() {
	$subtab = isset( $_GET['subtab'] ) ? sanitize_key( wp_unslash( $_GET['subtab'] ) ) : 'all';
	if ( ! in_array( $subtab, array( 'all', 'add', 'applications' ), true ) ) {
		$subtab = 'all';
	}

	$careers      = vpdl_get_all_careers();
	$applications = vpdl_get_career_applications();

	$edit_id   = isset( $_GET['edit_id'] ) ? sanitize_text_field( wp_unslash( $_GET['edit_id'] ) ) : '';
	$edit_item = null;
	if ( '' !== $edit_id ) {
		foreach ( $careers as $item ) {
			if ( ( $item['id'] ?? '' ) === $edit_id ) {
				$edit_item = $item;
				$subtab    = 'add';
				break;
			}
		}
	}

	$view_app_id = isset( $_GET['view_app_id'] ) ? sanitize_text_field( wp_unslash( $_GET['view_app_id'] ) ) : '';
	$viewed_app  = null;
	if ( '' !== $view_app_id ) {
		foreach ( $applications as $idx => $entry ) {
			if ( ( $entry['id'] ?? '' ) === $view_app_id ) {
				$viewed_app = $entry;
				$subtab     = 'applications';
				if ( 'New' === ( $entry['status'] ?? 'New' ) ) {
					$applications[ $idx ]['status'] = 'Reviewed';
					$viewed_app['status']           = 'Reviewed';
					update_option( 'vpdl_career_applications_list', $applications );
				}
				break;
			}
		}
	}

	$tab_base_url = add_query_arg(
		array(
			'page'     => 'vpdl-theme-settings',
			'vpdl_tab' => 'careers',
		),
		admin_url( 'admin.php' )
	);

	$all_url  = add_query_arg( 'subtab', 'all', $tab_base_url );
	$add_url  = add_query_arg( 'subtab', 'add', $tab_base_url );
	$apps_url = add_query_arg( 'subtab', 'applications', $tab_base_url );

	$notice = isset( $_GET['vpdl_notice'] ) ? sanitize_key( wp_unslash( $_GET['vpdl_notice'] ) ) : '';
	?>
	<div class="vpdl-settings-card" id="vpdlCareersManagerCard">
		<div class="vpdl-settings-card-head" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
			<div>
				<h2><?php esc_html_e( 'Careers Management', 'vpdl-theme' ); ?></h2>
				<p><?php esc_html_e( 'Manage open recruitment roles and inspect full candidate applications.', 'vpdl-theme' ); ?></p>
			</div>
			<div style="display:flex;gap:8px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( $all_url ); ?>" class="button <?php echo 'all' === $subtab ? 'button-primary' : ''; ?>" id="vpdlSubtabAllCareers">
					<?php
					printf(
						/* translators: %d: number of career listings */
						esc_html__( 'All Careers (%d)', 'vpdl-theme' ),
						count( $careers )
					);
					?>
				</a>
				<a href="<?php echo esc_url( $add_url ); ?>" class="button <?php echo 'add' === $subtab ? 'button-primary' : ''; ?>" id="vpdlSubtabAddCareer">
					<?php echo $edit_item ? esc_html__( 'Edit Career', 'vpdl-theme' ) : esc_html__( '+ Add Career', 'vpdl-theme' ); ?>
				</a>
				<a href="<?php echo esc_url( $apps_url ); ?>" class="button <?php echo 'applications' === $subtab ? 'button-primary' : ''; ?>" id="vpdlSubtabApplications">
					<?php
					printf(
						/* translators: %d: number of submitted applications */
						esc_html__( 'Applications (%d)', 'vpdl-theme' ),
						count( $applications )
					);
					?>
				</a>
			</div>
		</div>

		<?php if ( 'created' === $notice ) : ?>
			<div class="notice notice-success is-dismissible" style="margin:0 0 16px;"><p><?php esc_html_e( 'New career position added successfully.', 'vpdl-theme' ); ?></p></div>
		<?php elseif ( 'updated' === $notice ) : ?>
			<div class="notice notice-success is-dismissible" style="margin:0 0 16px;"><p><?php esc_html_e( 'Career position updated successfully.', 'vpdl-theme' ); ?></p></div>
		<?php elseif ( 'deleted' === $notice ) : ?>
			<div class="notice notice-warning is-dismissible" style="margin:0 0 16px;"><p><?php esc_html_e( 'Career position deleted.', 'vpdl-theme' ); ?></p></div>
		<?php elseif ( 'app_deleted' === $notice ) : ?>
			<div class="notice notice-warning is-dismissible" style="margin:0 0 16px;"><p><?php esc_html_e( 'Candidate application removed.', 'vpdl-theme' ); ?></p></div>
		<?php endif; ?>

		<?php if ( 'applications' === $subtab ) : ?>

			<?php if ( $viewed_app ) : ?>
				<!-- Full In-Page Candidate Dossier View (No Modal) -->
				<div style="background:#f8fafc;border:1px solid #cbd5e1;border-left:4px solid #e11d2a;border-radius:12px;padding:22px 24px;margin-bottom:22px;" id="vpdlApplicationDetailBox">
					<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;border-bottom:1px solid #e2e8f0;padding-bottom:14px;margin-bottom:16px;">
						<div>
							<span style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;color:#e11d2a;">
								<?php echo esc_html( (string) ( $viewed_app['ref_code'] ?: 'VPDL-APP' ) ); ?>
							</span>
							<h3 style="margin:4px 0 2px;font-size:18px;color:#0f172a;">
								<?php echo esc_html( (string) ( $viewed_app['name'] ?? '' ) ); ?>
							</h3>
							<small style="color:#64748b;">
								<?php
								printf(
									/* translators: 1: job position, 2: submission date */
									esc_html__( 'Applied for: %1$s · Submitted on %2$s', 'vpdl-theme' ),
									esc_html( (string) ( $viewed_app['position'] ?? '' ) ),
									esc_html( (string) ( $viewed_app['submitted_at'] ?? '' ) )
								);
								?>
							</small>
						</div>
						<a href="<?php echo esc_url( $apps_url ); ?>" class="button"><?php esc_html_e( '← Back to Applications List', 'vpdl-theme' ); ?></a>
					</div>

					<table class="form-table" role="presentation" style="margin:0;">
						<tr>
							<th scope="row"><?php esc_html_e( 'Position Applied', 'vpdl-theme' ); ?></th>
							<td><strong><?php echo esc_html( (string) ( $viewed_app['position'] ?? '' ) ); ?></strong> (<code><?php echo esc_html( (string) ( $viewed_app['ref_code'] ?? '' ) ); ?></code>)</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Candidate Name', 'vpdl-theme' ); ?></th>
							<td><?php echo esc_html( (string) ( $viewed_app['name'] ?? '' ) ); ?></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?></th>
							<td><a href="mailto:<?php echo esc_attr( (string) ( $viewed_app['email'] ?? '' ) ); ?>"><?php echo esc_html( (string) ( $viewed_app['email'] ?? '' ) ); ?></a></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Telephone Number', 'vpdl-theme' ); ?></th>
							<td><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) ( $viewed_app['phone'] ?? '' ) ) ); ?>"><?php echo esc_html( (string) ( $viewed_app['phone'] ?? '' ) ); ?></a></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Notice Period & Location', 'vpdl-theme' ); ?></th>
							<td><?php echo esc_html( '' !== (string) ( $viewed_app['location'] ?? '' ) ? (string) $viewed_app['location'] : '—' ); ?></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'CV / Portfolio Link', 'vpdl-theme' ); ?></th>
							<td>
								<?php if ( ! empty( $viewed_app['link'] ) ) : ?>
									<a href="<?php echo esc_url( (string) $viewed_app['link'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( (string) $viewed_app['link'] ); ?> ↗</a>
								<?php else : ?>
									<span>—</span>
								<?php endif; ?>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Practice Background / Notes', 'vpdl-theme' ); ?></th>
							<td style="white-space:pre-line;line-height:1.6;"><?php echo esc_html( '' !== (string) ( $viewed_app['notes'] ?? '' ) ? (string) $viewed_app['notes'] : '—' ); ?></td>
						</tr>
					</table>
				</div>
			<?php endif; ?>

			<div style="overflow-x:auto;">
				<table class="wp-list-table widefat fixed striped" id="vpdlApplicationsTable">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Candidate', 'vpdl-theme' ); ?></th>
							<th><?php esc_html_e( 'Applied Position', 'vpdl-theme' ); ?></th>
							<th><?php esc_html_e( 'Contact', 'vpdl-theme' ); ?></th>
							<th><?php esc_html_e( 'Location / Notice', 'vpdl-theme' ); ?></th>
							<th style="width:140px;"><?php esc_html_e( 'Submitted', 'vpdl-theme' ); ?></th>
							<th style="width:100px;"><?php esc_html_e( 'Status', 'vpdl-theme' ); ?></th>
							<th style="width:165px;"><?php esc_html_e( 'Actions', 'vpdl-theme' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $applications ) ) : ?>
							<tr>
								<td colspan="7" style="text-align:center;padding:26px;color:#64748b;">
									<?php esc_html_e( 'No candidate applications have been submitted yet.', 'vpdl-theme' ); ?>
								</td>
							</tr>
						<?php else : ?>
							<?php foreach ( $applications as $app ) : ?>
								<?php
								$aid       = (string) ( $app['id'] ?? '' );
								$is_new    = ( 'New' === ( $app['status'] ?? 'New' ) );
								$view_url  = add_query_arg(
									array(
										'subtab'      => 'applications',
										'view_app_id' => $aid,
									),
									$tab_base_url
								);
								$del_url   = wp_nonce_url(
									add_query_arg(
										array(
											'vpdl_action' => 'delete_app',
											'app_id'      => $aid,
										),
										$tab_base_url
									),
									'vpdl_delete_app_' . $aid
								);
								?>
								<tr id="vpdlAppRow-<?php echo esc_attr( $aid ); ?>">
									<td>
										<strong><?php echo esc_html( (string) ( $app['name'] ?? '' ) ); ?></strong><br>
										<small style="color:#64748b;"><?php echo esc_html( (string) ( $app['email'] ?? '' ) ); ?></small>
									</td>
									<td>
										<strong><?php echo esc_html( (string) ( $app['position'] ?? '' ) ); ?></strong><br>
										<code style="font-size:11px;"><?php echo esc_html( (string) ( $app['ref_code'] ?? '' ) ); ?></code>
									</td>
									<td>
										<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) ( $app['phone'] ?? '' ) ) ); ?>"><?php echo esc_html( (string) ( $app['phone'] ?? '' ) ); ?></a>
										<?php if ( ! empty( $app['link'] ) ) : ?>
											<br><a href="<?php echo esc_url( (string) $app['link'] ); ?>" target="_blank" rel="noopener noreferrer" style="font-size:11.5px;"><?php esc_html_e( 'Portfolio / CV ↗', 'vpdl-theme' ); ?></a>
										<?php endif; ?>
									</td>
									<td><?php echo esc_html( '' !== (string) ( $app['location'] ?? '' ) ? (string) $app['location'] : '—' ); ?></td>
									<td><small><?php echo esc_html( (string) ( $app['submitted_at'] ?? '' ) ); ?></small></td>
									<td>
										<?php if ( $is_new ) : ?>
											<span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;background:rgba(225,29,42,0.12);color:#e11d2a;">
												<?php esc_html_e( 'New', 'vpdl-theme' ); ?>
											</span>
										<?php else : ?>
											<span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;background:rgba(16,185,129,0.12);color:#059669;">
												<?php esc_html_e( 'Reviewed', 'vpdl-theme' ); ?>
											</span>
										<?php endif; ?>
									</td>
									<td>
										<div style="display:flex;gap:6px;flex-wrap:wrap;">
											<a href="<?php echo esc_url( $view_url ); ?>" class="button button-small button-primary">
												<?php esc_html_e( 'View Details', 'vpdl-theme' ); ?>
											</a>
											<a href="<?php echo esc_url( $del_url ); ?>" class="button button-small" style="color:#b91c1c;border-color:#fca5a5;" onclick="return confirm('<?php echo esc_js( __( 'Delete this candidate application permanently?', 'vpdl-theme' ) ); ?>');">
												<?php esc_html_e( 'Delete', 'vpdl-theme' ); ?>
											</a>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

		<?php elseif ( 'all' === $subtab ) : ?>

			<div style="overflow-x:auto;">
				<table class="wp-list-table widefat fixed striped" id="vpdlAllCareersTable">
					<thead>
						<tr>
							<th style="width:110px;"><?php esc_html_e( 'Job Code', 'vpdl-theme' ); ?></th>
							<th><?php esc_html_e( 'Position Title & Discipline', 'vpdl-theme' ); ?></th>
							<th><?php esc_html_e( 'Location & Type', 'vpdl-theme' ); ?></th>
							<th><?php esc_html_e( 'Salary', 'vpdl-theme' ); ?></th>
							<th style="width:130px;"><?php esc_html_e( 'Status', 'vpdl-theme' ); ?></th>
							<th style="width:190px;"><?php esc_html_e( 'Actions', 'vpdl-theme' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $careers ) ) : ?>
							<tr>
								<td colspan="6" style="text-align:center;padding:24px;">
									<?php esc_html_e( 'No career listings found. Click "+ Add Career" to create your first position.', 'vpdl-theme' ); ?>
								</td>
							</tr>
						<?php else : ?>
							<?php foreach ( $careers as $job ) : ?>
								<?php
								$jid       = (string) ( $job['id'] ?? '' );
								$jslug     = (string) ( $job['slug'] ?? '' );
								$view_link = add_query_arg( array( 'role' => $jslug ), home_url( '/career-single' ) );
								$edit_link = add_query_arg(
									array(
										'subtab'  => 'add',
										'edit_id' => $jid,
									),
									$tab_base_url
								);
								$del_link  = wp_nonce_url(
									add_query_arg(
										array(
											'vpdl_action' => 'delete',
											'job_id'      => $jid,
										),
										$tab_base_url
									),
									'vpdl_delete_career_' . $jid
								);
								?>
								<tr id="vpdlCareerRow-<?php echo esc_attr( $jid ); ?>">
									<td><code><?php echo esc_html( (string) ( $job['code'] ?? '' ) ); ?></code></td>
									<td>
										<strong><?php echo esc_html( (string) ( $job['title'] ?? '' ) ); ?></strong><br>
										<small style="color:#64748b;"><?php echo esc_html( (string) ( $job['discipline'] ?? '' ) ); ?></small>
									</td>
									<td>
										<span><?php echo esc_html( (string) ( $job['location'] ?? '' ) ); ?></span><br>
										<small style="color:#64748b;"><?php echo esc_html( (string) ( $job['employment_type'] ?? '' ) ); ?></small>
									</td>
									<td><?php echo esc_html( (string) ( $job['salary'] ?? '' ) ); ?></td>
									<td>
										<span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:700;background:rgba(16,185,129,0.12);color:#059669;">
											<?php echo esc_html( (string) ( $job['status'] ?? 'Active Recruitment' ) ); ?>
										</span>
									</td>
									<td>
										<div style="display:flex;gap:6px;flex-wrap:wrap;">
											<a href="<?php echo esc_url( $view_link ); ?>" target="_blank" rel="noopener noreferrer" class="button button-small">
												<?php esc_html_e( 'View', 'vpdl-theme' ); ?>
											</a>
											<a href="<?php echo esc_url( $edit_link ); ?>" class="button button-small">
												<?php esc_html_e( 'Edit', 'vpdl-theme' ); ?>
											</a>
											<a href="<?php echo esc_url( $del_link ); ?>" class="button button-small" style="color:#b91c1c;border-color:#fca5a5;" onclick="return confirm('<?php echo esc_js( __( 'Are you sure you want to delete this career listing?', 'vpdl-theme' ) ); ?>');">
												<?php esc_html_e( 'Delete', 'vpdl-theme' ); ?>
											</a>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

		<?php else : ?>

			<form method="post" action="<?php echo esc_url( $add_url ); ?>" id="vpdlAddEditCareerForm">
				<?php wp_nonce_field( 'vpdl_save_career_action', 'vpdl_career_form_nonce' ); ?>
				<input type="hidden" name="vpdl_job_id" value="<?php echo esc_attr( (string) ( $edit_item['id'] ?? '' ) ); ?>">

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="vpdl_job_title"><?php esc_html_e( 'Position Title *', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_title" name="vpdl_job_title" required value="<?php echo esc_attr( (string) ( $edit_item['title'] ?? '' ) ); ?>" class="large-text" placeholder="e.g. Senior / Chartered Structural Design Engineer"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_slug"><?php esc_html_e( 'URL Slug', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_slug" name="vpdl_job_slug" value="<?php echo esc_attr( (string) ( $edit_item['slug'] ?? '' ) ); ?>" class="regular-text" placeholder="e.g. structural-engineer"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_code"><?php esc_html_e( 'Reference Code', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_code" name="vpdl_job_code" value="<?php echo esc_attr( (string) ( $edit_item['code'] ?? 'VPDL-2026-05' ) ); ?>" class="regular-text" placeholder="e.g. SDM-2026-01"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_discipline"><?php esc_html_e( 'Discipline Badge Label', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_discipline" name="vpdl_job_discipline" value="<?php echo esc_attr( (string) ( $edit_item['discipline'] ?? '' ) ); ?>" class="regular-text" placeholder="e.g. Structural Engineering (SDM)"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_tag_color"><?php esc_html_e( 'Discipline Badge Color', 'vpdl-theme' ); ?></label></th>
						<td>
							<?php $cur_color = (string) ( $edit_item['tag_color'] ?? 'blue' ); ?>
							<select id="vpdl_job_tag_color" name="vpdl_job_tag_color">
								<option value="blue" <?php selected( $cur_color, 'blue' ); ?>><?php esc_html_e( 'Blue (Engineering / Surveying)', 'vpdl-theme' ); ?></option>
								<option value="red" <?php selected( $cur_color, 'red' ); ?>><?php esc_html_e( 'Red (Planning / PDM)', 'vpdl-theme' ); ?></option>
								<option value="purple" <?php selected( $cur_color, 'purple' ); ?>><?php esc_html_e( 'Purple (Architecture / Management)', 'vpdl-theme' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_status"><?php esc_html_e( 'Recruitment Status', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_status" name="vpdl_job_status" value="<?php echo esc_attr( (string) ( $edit_item['status'] ?? 'Active Recruitment' ) ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_location"><?php esc_html_e( 'Location & Work Mode', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_location" name="vpdl_job_location" value="<?php echo esc_attr( (string) ( $edit_item['location'] ?? '' ) ); ?>" class="regular-text" placeholder="e.g. Newport / Bristol Hub · Hybrid"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_employment_type"><?php esc_html_e( 'Employment Type', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_employment_type" name="vpdl_job_employment_type" value="<?php echo esc_attr( (string) ( $edit_item['employment_type'] ?? 'Full-Time (Permanent)' ) ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_experience"><?php esc_html_e( 'Required Experience', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_experience" name="vpdl_job_experience" value="<?php echo esc_attr( (string) ( $edit_item['experience'] ?? '' ) ); ?>" class="regular-text" placeholder="e.g. 5+ Years UK Practice"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_salary"><?php esc_html_e( 'Salary Display Label', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_salary" name="vpdl_job_salary" value="<?php echo esc_attr( (string) ( $edit_item['salary'] ?? '' ) ); ?>" class="regular-text" placeholder="e.g. £45,000 – £58,000 + Benefits"></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_salary_min"><?php esc_html_e( 'Schema Min / Max Salary (GBP)', 'vpdl-theme' ); ?></label></th>
						<td>
							<input type="text" id="vpdl_job_salary_min" name="vpdl_job_salary_min" value="<?php echo esc_attr( (string) ( $edit_item['salary_min'] ?? '' ) ); ?>" class="small-text" placeholder="45000">
							&nbsp;–&nbsp;
							<input type="text" id="vpdl_job_salary_max" name="vpdl_job_salary_max" value="<?php echo esc_attr( (string) ( $edit_item['salary_max'] ?? '' ) ); ?>" class="small-text" placeholder="58000">
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_short_desc"><?php esc_html_e( 'Role Overview / Summary', 'vpdl-theme' ); ?></label></th>
						<td><textarea id="vpdl_job_short_desc" name="vpdl_job_short_desc" rows="4" class="large-text"><?php echo esc_textarea( (string) ( $edit_item['short_desc'] ?? '' ) ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_responsibilities"><?php esc_html_e( 'Key Responsibilities (One per line)', 'vpdl-theme' ); ?></label></th>
						<td><textarea id="vpdl_job_responsibilities" name="vpdl_job_responsibilities" rows="5" class="large-text"><?php echo esc_textarea( (string) ( $edit_item['responsibilities'] ?? '' ) ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_requirements"><?php esc_html_e( 'Candidate Requirements (One per line)', 'vpdl-theme' ); ?></label></th>
						<td><textarea id="vpdl_job_requirements" name="vpdl_job_requirements" rows="5" class="large-text"><?php echo esc_textarea( (string) ( $edit_item['requirements'] ?? '' ) ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_benefits"><?php esc_html_e( 'Package & Benefits (One per line)', 'vpdl-theme' ); ?></label></th>
						<td><textarea id="vpdl_job_benefits" name="vpdl_job_benefits" rows="4" class="large-text"><?php echo esc_textarea( (string) ( $edit_item['benefits'] ?? '' ) ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="vpdl_job_tags"><?php esc_html_e( 'Technical Skill Tags (Comma separated)', 'vpdl-theme' ); ?></label></th>
						<td><input type="text" id="vpdl_job_tags" name="vpdl_job_tags" value="<?php echo esc_attr( (string) ( $edit_item['tags'] ?? '' ) ); ?>" class="large-text" placeholder="Steel (BS EN 1993), Concrete & Raft Foundations, RIBA Stages 1–4"></td>
					</tr>
				</table>

				<div class="vpdl-settings-submit-bar" style="gap:10px;">
					<a href="<?php echo esc_url( $all_url ); ?>" class="button"><?php esc_html_e( 'Cancel', 'vpdl-theme' ); ?></a>
					<button type="submit" name="vpdl_save_career_submit" value="1" class="button button-primary">
						<?php echo $edit_item ? esc_html__( 'Update Career Position', 'vpdl-theme' ) : esc_html__( 'Publish Career Position', 'vpdl-theme' ); ?>
					</button>
				</div>
			</form>

		<?php endif; ?>
	</div>
	<?php
}
add_action( 'vpdl_render_settings_tab_careers', 'vpdl_render_tab_careers_content' );