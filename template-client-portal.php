<?php
/**
 * Template Name: Client Portal
 * Template Post Type: page
 *
 * Self-contained Client Portal with Login, Create Account (Email + Password + Re-type Password),
 * and a tabbed My Account dashboard (Account Information & Invoices).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

nocache_headers();

$portal_url = get_permalink() ? get_permalink() : home_url( '/client-portal' );

if ( ! get_role( 'vpdl_client' ) ) {
	add_role(
		'vpdl_client',
		esc_html__( 'VPDL Client', 'vpdl-theme' ),
		array(
			'read' => true,
		)
	);
}

$auth_state = array(
	'type'       => '',
	'message'    => '',
	'active_tab' => ( isset( $_GET['mode'] ) && 'register' === sanitize_key( wp_unslash( $_GET['mode'] ) ) ) ? 'register' : 'login',
);

/**
 * Helper to process client login or registration cleanly.
 *
 * @param string $action 'login'|'register'
 * @param array  $input  Request data.
 * @return array { ok: bool, message: string, redirect: string }
 */
$vpdl_process_portal_auth = static function ( $action, array $input ) use ( $portal_url ) {
	if ( 'login' === $action ) {
		$user_login = isset( $input['log'] ) ? sanitize_text_field( wp_unslash( $input['log'] ) ) : '';
		$password   = isset( $input['pwd'] ) ? (string) $input['pwd'] : '';
		$remember   = ! empty( $input['rememberme'] );

		if ( '' === $user_login || '' === $password ) {
			return array(
				'ok'       => false,
				'message'  => __( 'Please enter both your email/username and password.', 'vpdl-theme' ),
				'redirect' => '',
			);
		}

		if ( is_email( $user_login ) ) {
			$user_obj = get_user_by( 'email', $user_login );
			if ( $user_obj ) {
				$user_login = $user_obj->user_login;
			}
		}

		$signed_in = wp_signon(
			array(
				'user_login'    => $user_login,
				'user_password' => $password,
				'remember'      => $remember,
			),
			is_ssl()
		);

		if ( is_wp_error( $signed_in ) ) {
			return array(
				'ok'       => false,
				'message'  => __( 'Invalid email/username or password. Please try again.', 'vpdl-theme' ),
				'redirect' => '',
			);
		}

		wp_set_current_user( $signed_in->ID );
		wp_set_auth_cookie( $signed_in->ID, $remember, is_ssl() );

		return array(
			'ok'       => true,
			'message'  => __( 'Logged in successfully. Redirecting...', 'vpdl-theme' ),
			'redirect' => $portal_url,
		);
	}

	if ( 'register' === $action ) {
		$full_name = isset( $input['client_name'] ) ? sanitize_text_field( wp_unslash( $input['client_name'] ) ) : '';
		$email     = isset( $input['client_email'] ) ? sanitize_email( wp_unslash( $input['client_email'] ) ) : '';
		$pass_one  = isset( $input['client_password'] ) ? (string) $input['client_password'] : '';
		$pass_two  = isset( $input['client_password_confirm'] ) ? (string) $input['client_password_confirm'] : '';

		if ( ! is_email( $email ) ) {
			return array(
				'ok'       => false,
				'message'  => __( 'Please enter a valid email address.', 'vpdl-theme' ),
				'redirect' => '',
			);
		}

		if ( strlen( $pass_one ) < 6 ) {
			return array(
				'ok'       => false,
				'message'  => __( 'Password must be at least 6 characters long.', 'vpdl-theme' ),
				'redirect' => '',
			);
		}

		if ( $pass_one !== $pass_two ) {
			return array(
				'ok'       => false,
				'message'  => __( 'Passwords do not match. Please re-type your password accurately.', 'vpdl-theme' ),
				'redirect' => '',
			);
		}

		if ( email_exists( $email ) ) {
			return array(
				'ok'       => false,
				'message'  => __( 'An account with this email already exists. Please log in instead.', 'vpdl-theme' ),
				'redirect' => '',
			);
		}

		$base_username = sanitize_user( current( explode( '@', $email ) ), true );
		if ( '' === $base_username ) {
			$base_username = 'client';
		}
		$username = $base_username;
		$suffix   = 1;
		while ( username_exists( $username ) ) {
			$username = $base_username . $suffix;
			$suffix++;
		}

		$user_args = array(
			'user_login' => $username,
			'user_email' => $email,
			'user_pass'  => $pass_one,
			'role'       => 'vpdl_client',
		);

		if ( '' !== $full_name ) {
			$user_args['display_name'] = $full_name;
			$name_parts                = preg_split( '/\s+/', $full_name, 2 );
			if ( ! empty( $name_parts[0] ) ) {
				$user_args['first_name'] = $name_parts[0];
			}
			if ( ! empty( $name_parts[1] ) ) {
				$user_args['last_name'] = $name_parts[1];
			}
		}

		$new_user_id = wp_insert_user( $user_args );

		if ( is_wp_error( $new_user_id ) ) {
			return array(
				'ok'       => false,
				'message'  => $new_user_id->get_error_message(),
				'redirect' => '',
			);
		}

		wp_set_current_user( $new_user_id );
		wp_set_auth_cookie( $new_user_id, true, is_ssl() );

		return array(
			'ok'       => true,
			'message'  => __( 'Account created successfully. Redirecting...', 'vpdl-theme' ),
			'redirect' => $portal_url,
		);
	}

	return array(
		'ok'       => false,
		'message'  => __( 'Invalid request.', 'vpdl-theme' ),
		'redirect' => '',
	);
};

// Standard POST fallback handler.
if ( ! is_user_logged_in() && isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] ) {
	$portal_action = isset( $_POST['vpdl_portal_action'] ) ? sanitize_key( wp_unslash( $_POST['vpdl_portal_action'] ) ) : '';
	if ( in_array( $portal_action, array( 'login', 'register' ), true ) ) {
		$auth_state['active_tab'] = $portal_action;
		$nonce_field              = ( 'login' === $portal_action ) ? 'vpdl_login_nonce' : 'vpdl_register_nonce';
		$nonce_action             = ( 'login' === $portal_action ) ? 'vpdl_client_login_action' : 'vpdl_client_register_action';

		$nonce_valid = isset( $_POST[ $nonce_field ] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_field ] ) ), $nonce_action );

		if ( ! $nonce_valid ) {
			$auth_state['type']    = 'error';
			$auth_state['message'] = __( 'Security check failed on page POST. Please try submitting via the form again.', 'vpdl-theme' );
		} else {
			$res = $vpdl_process_portal_auth( $portal_action, $_POST );
			if ( $res['ok'] && ! empty( $res['redirect'] ) ) {
				wp_safe_redirect( $res['redirect'] );
				exit;
			}
			$auth_state['type']    = 'error';
			$auth_state['message'] = $res['message'];
		}
	}
}

$logout_url      = wp_logout_url( $portal_url );
$current_user    = is_user_logged_in() ? wp_get_current_user() : null;
$is_register_tab = ( 'register' === $auth_state['active_tab'] );

// Client invoices list.
$invoices = array();
if ( is_user_logged_in() && $current_user ) {
	$saved_invoices = get_user_meta( $current_user->ID, 'vpdl_client_invoices', true );
	if ( is_array( $saved_invoices ) && ! empty( $saved_invoices ) ) {
		$invoices = $saved_invoices;
	} else {
		$invoices = array(
			array(
				'number'      => 'INV-2026-001',
				'scheme'      => 'Planning & Feasibility Review',
				'date'        => '01 Dec 2026',
				'amount_num'  => 750.00,
				'amount_text' => '£750.00',
				'status'      => 'Paid',
			),
			array(
				'number'      => 'INV-2026-002',
				'scheme'      => 'Eurocode Structural Calculations Pack',
				'date'        => '04 Dec 2026',
				'amount_num'  => 975.00,
				'amount_text' => '£975.00',
				'status'      => 'Pending',
			),
		);
	}
	$invoices = apply_filters( 'vpdl_client_portal_invoices', $invoices, $current_user->ID );
}

$total_invoiced = 0.0;
$total_paid     = 0.0;
$total_pending  = 0.0;

foreach ( $invoices as $inv ) {
	$amt = isset( $inv['amount_num'] ) ? (float) $inv['amount_num'] : 0.0;
	$total_invoiced += $amt;
	if ( isset( $inv['status'] ) && 'paid' === strtolower( $inv['status'] ) ) {
		$total_paid += $amt;
	} else {
		$total_pending += $amt;
	}
}

get_header();
?>

<main class="portal-page-wrapper">
	<div class="portal-top-backdrop">
		<div class="blueprint-grid-overlay" aria-hidden="true"></div>

		<div class="breadcrumb-section">
			<div class="container breadcrumb-container">
				<nav class="breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
							<polyline points="9 22 9 12 15 12 15 22"></polyline>
						</svg>
						<?php esc_html_e( 'Practice', 'vpdl-theme' ); ?>
					</a>
					<span class="separator" aria-hidden="true">/</span>
					<span class="current" aria-current="page">
						<?php echo is_user_logged_in() ? esc_html__( 'My Account', 'vpdl-theme' ) : esc_html__( 'Client Portal', 'vpdl-theme' ); ?>
					</span>
				</nav>
			</div>
		</div>

		<section class="portal-hero centered-hero">
			<div class="container hero-container" data-reveal>
				<div class="hero-kicker-pill">
					<span class="kicker-dot" aria-hidden="true"></span>
					<span><?php esc_html_e( 'VPDL Client Access · Account & Billing Desk', 'vpdl-theme' ); ?></span>
				</div>
				<?php if ( ! is_user_logged_in() ) : ?>
					<h1>
						<?php
						echo wp_kses(
							__( 'CLIENT <span class="highlight-brand">PORTAL.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="hero-lead"><?php esc_html_e( 'Sign in to your account to view your client information and invoices, or create a new client account in seconds.', 'vpdl-theme' ); ?></p>
				<?php else : ?>
					<h1>
						<?php
						echo wp_kses(
							__( 'MY <span class="highlight-brand">ACCOUNT.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="hero-lead"><?php esc_html_e( 'Switch between your account information and invoices using the tabs below.', 'vpdl-theme' ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<section class="container portal-section">
		<div
			id="portalGlobalAlert"
			class="portal-alert <?php echo ! empty( $auth_state['message'] ) ? ( 'error' === $auth_state['type'] ? 'is-error' : 'is-success' ) : 'is-hidden'; ?>"
			role="status"
			aria-live="polite"
		><?php echo esc_html( $auth_state['message'] ); ?></div>

		<?php if ( ! is_user_logged_in() ) : ?>
			<!-- =====================================================
			     GUEST VIEW: LOGIN & CREATE ACCOUNT CARD
			     ===================================================== -->
			<div class="portal-auth-shell" data-reveal>
				<aside class="portal-auth-aside">
					<div>
						<span class="mono-tag mono-tag-dark-glass mb-12"><?php esc_html_e( 'Account Access', 'vpdl-theme' ); ?></span>
						<h2><?php esc_html_e( 'STREAMLINED CLIENT ACCESS.', 'vpdl-theme' ); ?></h2>
						<p><?php esc_html_e( 'Access your client profile, inspect your invoices, and stay connected with Volume Planning & Developments Ltd.', 'vpdl-theme' ); ?></p>
					</div>

					<ul class="portal-aside-features">
						<li>
							<span class="portal-check" aria-hidden="true">✓</span>
							<span><?php esc_html_e( 'Instant access to your invoices & payment status', 'vpdl-theme' ); ?></span>
						</li>
						<li>
							<span class="portal-check" aria-hidden="true">✓</span>
							<span><?php esc_html_e( 'Clean client profile & account overview', 'vpdl-theme' ); ?></span>
						</li>
						<li>
							<span class="portal-check" aria-hidden="true">✓</span>
							<span><?php esc_html_e( 'Quick account creation with email & password', 'vpdl-theme' ); ?></span>
						</li>
					</ul>

					<div class="portal-aside-foot">
						<small><?php esc_html_e( 'Direct Practice Desk', 'vpdl-theme' ); ?></small>
						<a href="tel:+443333445807">+44 (0) 3333 44 5807</a>
					</div>
				</aside>

				<div class="portal-auth-card">
					<div class="portal-mode-switch" role="tablist" aria-label="<?php esc_attr_e( 'Account login or registration', 'vpdl-theme' ); ?>">
						<button
							type="button"
							class="portal-switch-btn <?php echo ! $is_register_tab ? 'is-active' : ''; ?>"
							id="showLoginFormBtn"
							role="tab"
							aria-selected="<?php echo ! $is_register_tab ? 'true' : 'false'; ?>"
						>
							<?php esc_html_e( 'Log In', 'vpdl-theme' ); ?>
						</button>
						<button
							type="button"
							class="portal-switch-btn <?php echo $is_register_tab ? 'is-active' : ''; ?>"
							id="showRegisterFormBtn"
							role="tab"
							aria-selected="<?php echo $is_register_tab ? 'true' : 'false'; ?>"
						>
							<?php esc_html_e( 'Create Account', 'vpdl-theme' ); ?>
						</button>
					</div>

					<div class="portal-auth-head">
						<h2 id="portalAuthTitle">
							<?php echo $is_register_tab ? esc_html__( 'Create Your Client Account', 'vpdl-theme' ) : esc_html__( 'Sign In to Your Account', 'vpdl-theme' ); ?>
						</h2>
						<p id="portalAuthDesc">
							<?php echo $is_register_tab ? esc_html__( 'Enter your email, password, and re-type your password to create your account.', 'vpdl-theme' ) : esc_html__( 'Enter your credentials to access My Account and your invoices.', 'vpdl-theme' ); ?>
						</p>
					</div>

					<!-- LOGIN FORM -->
					<form
						method="POST"
						action="<?php echo esc_url( $portal_url ); ?>"
						id="vpdlClientLoginForm"
						class="portal-form <?php echo $is_register_tab ? 'is-hidden' : ''; ?>"
						novalidate
					>
						<?php wp_nonce_field( 'vpdl_client_login_action', 'vpdl_login_nonce' ); ?>
						<input type="hidden" name="vpdl_portal_action" value="login">

						<div class="portal-field">
							<label class="form-label" for="portalLoginUser">
								<?php esc_html_e( 'Email or Username', 'vpdl-theme' ); ?> <span class="required-star">*</span>
							</label>
							<input
								class="form-control"
								type="text"
								id="portalLoginUser"
								name="log"
								required
								autocomplete="username"
								placeholder="<?php esc_attr_e( 'name@example.com', 'vpdl-theme' ); ?>"
							>
						</div>

						<div class="portal-field">
							<label class="form-label" for="portalLoginPass">
								<?php esc_html_e( 'Password', 'vpdl-theme' ); ?> <span class="required-star">*</span>
							</label>
							<div class="portal-pass-wrap">
								<input
									class="form-control portal-pass-input"
									type="password"
									id="portalLoginPass"
									name="pwd"
									required
									autocomplete="current-password"
									placeholder="••••••••"
								>
								<button type="button" class="portal-pass-toggle" data-target="portalLoginPass" aria-label="<?php esc_attr_e( 'Toggle password visibility', 'vpdl-theme' ); ?>">
									<?php esc_html_e( 'Show', 'vpdl-theme' ); ?>
								</button>
							</div>
						</div>

						<div class="portal-remember-row">
							<label class="portal-checkbox-label">
								<input type="checkbox" name="rememberme" value="forever">
								<span><?php esc_html_e( 'Keep me signed in', 'vpdl-theme' ); ?></span>
							</label>
							<a href="<?php echo esc_url( wp_lostpassword_url( $portal_url ) ); ?>" class="portal-inline-link">
								<?php esc_html_e( 'Forgot password?', 'vpdl-theme' ); ?>
							</a>
						</div>

						<button type="submit" class="btn-brand-submit w-100 mt-14">
							<span><?php esc_html_e( 'Log In to My Account', 'vpdl-theme' ); ?></span>
							<i aria-hidden="true">↗</i>
						</button>

						<div class="portal-switch-footer">
							<span><?php esc_html_e( 'Don’t have an account yet?', 'vpdl-theme' ); ?></span>
							<button type="button" class="portal-link-btn" id="inlineSwitchToRegister">
								<?php esc_html_e( 'Create an Account', 'vpdl-theme' ); ?> →
							</button>
						</div>
					</form>

					<!-- CREATE ACCOUNT FORM (Email + Password + Re-type Password) -->
					<form
						method="POST"
						action="<?php echo esc_url( $portal_url ); ?>"
						id="vpdlClientRegisterForm"
						class="portal-form <?php echo ! $is_register_tab ? 'is-hidden' : ''; ?>"
						novalidate
					>
						<?php wp_nonce_field( 'vpdl_client_register_action', 'vpdl_register_nonce' ); ?>
						<input type="hidden" name="vpdl_portal_action" value="register">

						<div class="portal-field">
							<label class="form-label" for="portalRegName">
								<?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?>
							</label>
							<input
								class="form-control"
								type="text"
								id="portalRegName"
								name="client_name"
								autocomplete="name"
								placeholder="<?php esc_attr_e( 'e.g. David Jenkins', 'vpdl-theme' ); ?>"
							>
						</div>

						<div class="portal-field">
							<label class="form-label" for="portalRegEmail">
								<?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="required-star">*</span>
							</label>
							<input
								class="form-control"
								type="email"
								id="portalRegEmail"
								name="client_email"
								required
								autocomplete="email"
								placeholder="<?php esc_attr_e( 'client@example.com', 'vpdl-theme' ); ?>"
							>
						</div>

						<div class="portal-field">
							<label class="form-label" for="portalRegPass">
								<?php esc_html_e( 'Password', 'vpdl-theme' ); ?> <span class="required-star">*</span>
							</label>
							<div class="portal-pass-wrap">
								<input
									class="form-control portal-pass-input"
									type="password"
									id="portalRegPass"
									name="client_password"
									required
									minlength="6"
									autocomplete="new-password"
									placeholder="<?php esc_attr_e( 'Minimum 6 characters', 'vpdl-theme' ); ?>"
								>
								<button type="button" class="portal-pass-toggle" data-target="portalRegPass" aria-label="<?php esc_attr_e( 'Toggle password visibility', 'vpdl-theme' ); ?>">
									<?php esc_html_e( 'Show', 'vpdl-theme' ); ?>
								</button>
							</div>
						</div>

						<div class="portal-field">
							<label class="form-label" for="portalRegPassConfirm">
								<?php esc_html_e( 'Re-type Password', 'vpdl-theme' ); ?> <span class="required-star">*</span>
							</label>
							<div class="portal-pass-wrap">
								<input
									class="form-control portal-pass-input"
									type="password"
									id="portalRegPassConfirm"
									name="client_password_confirm"
									required
									minlength="6"
									autocomplete="new-password"
									placeholder="<?php esc_attr_e( 'Re-enter your password', 'vpdl-theme' ); ?>"
								>
								<button type="button" class="portal-pass-toggle" data-target="portalRegPassConfirm" aria-label="<?php esc_attr_e( 'Toggle password visibility', 'vpdl-theme' ); ?>">
									<?php esc_html_e( 'Show', 'vpdl-theme' ); ?>
								</button>
							</div>
						</div>

						<div id="portalClientFormError" class="portal-inline-error is-hidden" role="alert"></div>

						<button type="submit" class="btn-brand-submit w-100 mt-14">
							<span><?php esc_html_e( 'Create Client Account', 'vpdl-theme' ); ?></span>
							<i aria-hidden="true">↗</i>
						</button>

						<div class="portal-switch-footer">
							<span><?php esc_html_e( 'Already have an account?', 'vpdl-theme' ); ?></span>
							<button type="button" class="portal-link-btn" id="inlineSwitchToLogin">
								<?php esc_html_e( 'Log In Instead', 'vpdl-theme' ); ?> →
							</button>
						</div>
					</form>
				</div>
			</div>

		<?php else : ?>
			<!-- =====================================================
			     LOGGED-IN VIEW: TABBED MY ACCOUNT DASHBOARD
			     ===================================================== -->
			<div class="portal-dashboard" data-reveal>
				<div class="portal-dash-banner">
					<div>
						<span class="mono-tag mb-8"><?php esc_html_e( 'My Account', 'vpdl-theme' ); ?></span>
						<h2>
							<?php
							printf(
								/* translators: %s: user display name or email */
								esc_html__( 'Welcome back, %s', 'vpdl-theme' ),
								esc_html( $current_user->display_name ? $current_user->display_name : $current_user->user_email )
							);
							?>
						</h2>
						<p class="portal-dash-sub"><?php esc_html_e( 'View your account information and invoices in the tabs below.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="portal-dash-actions">
						<a href="<?php echo esc_url( home_url( '/quote-calculator' ) ); ?>" class="btn-calc-fast">
							<span><?php esc_html_e( 'New Estimate', 'vpdl-theme' ); ?></span>
							<span class="calc-pill-time">60s</span>
							<i aria-hidden="true">↗</i>
						</a>
						<a href="<?php echo esc_url( $logout_url ); ?>" class="btn-ghost-dark">
							<span><?php esc_html_e( 'Log Out', 'vpdl-theme' ); ?></span>
						</a>
					</div>
				</div>

				<!-- Tab Bar -->
				<div class="portal-tabs-bar" role="tablist" aria-label="<?php esc_attr_e( 'My Account Sections', 'vpdl-theme' ); ?>">
					<button
						type="button"
						class="portal-dash-tab is-active"
						id="tabBtnInfo"
						role="tab"
						aria-selected="true"
						aria-controls="portalTabInfo"
						data-portal-tab="portalTabInfo"
					>
						<span><?php esc_html_e( 'Account Information', 'vpdl-theme' ); ?></span>
					</button>
					<button
						type="button"
						class="portal-dash-tab"
						id="tabBtnInvoices"
						role="tab"
						aria-selected="false"
						aria-controls="portalTabInvoices"
						data-portal-tab="portalTabInvoices"
					>
						<span><?php esc_html_e( 'Invoices', 'vpdl-theme' ); ?></span>
						<span class="portal-tab-badge"><?php echo esc_html( (string) count( $invoices ) ); ?></span>
					</button>
				</div>

				<!-- TAB 1: ACCOUNT INFORMATION -->
				<div class="portal-tab-panel is-active" id="portalTabInfo" role="tabpanel" aria-labelledby="tabBtnInfo">
					<article class="portal-panel-card">
						<div class="portal-panel-top">
							<h3><?php esc_html_e( 'Client Account Information', 'vpdl-theme' ); ?></h3>
							<span class="portal-verified-pill"><?php esc_html_e( 'Active', 'vpdl-theme' ); ?></span>
						</div>

						<div class="portal-info-list">
							<div class="portal-info-row">
								<span><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?></span>
								<strong><?php echo esc_html( $current_user->display_name ? $current_user->display_name : $current_user->user_login ); ?></strong>
							</div>
							<div class="portal-info-row">
								<span><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?></span>
								<strong><?php echo esc_html( $current_user->user_email ); ?></strong>
							</div>
							<div class="portal-info-row">
								<span><?php esc_html_e( 'Username', 'vpdl-theme' ); ?></span>
								<strong><?php echo esc_html( $current_user->user_login ); ?></strong>
							</div>
							<div class="portal-info-row">
								<span><?php esc_html_e( 'Account Role', 'vpdl-theme' ); ?></span>
								<strong><?php esc_html_e( 'Client Account', 'vpdl-theme' ); ?></strong>
							</div>
						</div>

						<div class="portal-card-foot">
							<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="portal-inline-link">
								<?php esc_html_e( 'Need help with your account or details? Contact our team →', 'vpdl-theme' ); ?>
							</a>
						</div>
					</article>
				</div>

				<!-- TAB 2: INVOICES -->
				<div class="portal-tab-panel" id="portalTabInvoices" role="tabpanel" aria-labelledby="tabBtnInvoices">
					<div class="portal-metrics-grid">
						<div class="portal-metric-card">
							<small><?php esc_html_e( 'Total Billed', 'vpdl-theme' ); ?></small>
							<strong><?php echo esc_html( '£' . number_format_i18n( $total_invoiced, 2 ) ); ?></strong>
						</div>
						<div class="portal-metric-card">
							<small><?php esc_html_e( 'Paid Invoices', 'vpdl-theme' ); ?></small>
							<strong class="text-success-green"><?php echo esc_html( '£' . number_format_i18n( $total_paid, 2 ) ); ?></strong>
						</div>
						<div class="portal-metric-card">
							<small><?php esc_html_e( 'Balance Due', 'vpdl-theme' ); ?></small>
							<strong class="text-brand-red"><?php echo esc_html( '£' . number_format_i18n( $total_pending, 2 ) ); ?></strong>
						</div>
						<div class="portal-metric-card">
							<small><?php esc_html_e( 'Total Invoices', 'vpdl-theme' ); ?></small>
							<strong><?php echo esc_html( (string) count( $invoices ) ); ?></strong>
						</div>
					</div>

					<article class="portal-panel-card">
						<div class="portal-panel-top">
							<h3><?php esc_html_e( 'Invoices', 'vpdl-theme' ); ?></h3>
							<span class="portal-count-badge">
								<?php
								printf(
									/* translators: %d: number of invoices */
									esc_html__( '%d Invoices', 'vpdl-theme' ),
									count( $invoices )
								);
								?>
							</span>
						</div>

						<div class="specs-table-wrapper">
							<table class="specs-table portal-invoice-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Invoice #', 'vpdl-theme' ); ?></th>
										<th><?php esc_html_e( 'Project / Service', 'vpdl-theme' ); ?></th>
										<th><?php esc_html_e( 'Issued', 'vpdl-theme' ); ?></th>
										<th><?php esc_html_e( 'Amount', 'vpdl-theme' ); ?></th>
										<th><?php esc_html_e( 'Status', 'vpdl-theme' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $invoices as $inv ) : ?>
										<?php
										$status_label = isset( $inv['status'] ) ? $inv['status'] : 'Pending';
										$is_paid      = 'paid' === strtolower( $status_label );
										?>
										<tr>
											<td><strong><?php echo esc_html( $inv['number'] ); ?></strong></td>
											<td><?php echo esc_html( $inv['scheme'] ); ?></td>
											<td><?php echo esc_html( $inv['date'] ); ?></td>
											<td><strong><?php echo esc_html( $inv['amount_text'] ); ?></strong></td>
											<td>
												<span class="portal-status-pill <?php echo $is_paid ? 'is-paid' : 'is-pending'; ?>">
													<?php echo esc_html( $status_label ); ?>
												</span>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</article>
				</div>
			</div>
		<?php endif; ?>
	</section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var ajaxUrl          = '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>';
	var portalUrl        = '<?php echo esc_url( $portal_url ); ?>';
	var loginBtn         = document.getElementById('showLoginFormBtn');
	var registerBtn      = document.getElementById('showRegisterFormBtn');
	var inlineToRegBtn   = document.getElementById('inlineSwitchToRegister');
	var inlineToLoginBtn = document.getElementById('inlineSwitchToLogin');
	var loginForm        = document.getElementById('vpdlClientLoginForm');
	var regForm          = document.getElementById('vpdlClientRegisterForm');
	var titleEl          = document.getElementById('portalAuthTitle');
	var descEl           = document.getElementById('portalAuthDesc');
	var errorBox         = document.getElementById('portalClientFormError');
	var globalAlert      = document.getElementById('portalGlobalAlert');

	// Fetch fresh nonces via AJAX on load so cached pages never use stale tokens.
	function refreshPortalNonces() {
		var fd = new FormData();
		fd.append('action', 'vpdl_portal_fresh_nonce');
		fetch(ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: fd
		})
		.then(function (r) { return r.json(); })
		.then(function (res) {
			if (!res || !res.success || !res.data) return;
			var loginNonceInput = loginForm ? loginForm.querySelector('input[name="vpdl_login_nonce"]') : null;
			var regNonceInput   = regForm ? regForm.querySelector('input[name="vpdl_register_nonce"]') : null;
			if (loginNonceInput && res.data.login_nonce) {
				loginNonceInput.value = res.data.login_nonce;
			}
			if (regNonceInput && res.data.register_nonce) {
				regNonceInput.value = res.data.register_nonce;
			}
		})
		.catch(function () {});
	}

	refreshPortalNonces();

	function showAlert(msg, isError) {
		if (!globalAlert) return;
		globalAlert.textContent = msg;
		globalAlert.classList.remove('is-hidden', 'is-error', 'is-success');
		globalAlert.classList.add(isError ? 'is-error' : 'is-success');
	}

	function clearAlerts() {
		if (errorBox) {
			errorBox.textContent = '';
			errorBox.classList.add('is-hidden');
		}
		if (globalAlert) {
			globalAlert.textContent = '';
			globalAlert.classList.add('is-hidden');
		}
	}

	function setPortalMode(mode) {
		var isRegister = (mode === 'register');
		if (loginBtn && registerBtn) {
			loginBtn.classList.toggle('is-active', !isRegister);
			registerBtn.classList.toggle('is-active', isRegister);
			loginBtn.setAttribute('aria-selected', String(!isRegister));
			registerBtn.setAttribute('aria-selected', String(isRegister));
		}
		if (loginForm && regForm) {
			loginForm.classList.toggle('is-hidden', isRegister);
			regForm.classList.toggle('is-hidden', !isRegister);
		}
		if (titleEl && descEl) {
			if (isRegister) {
				titleEl.textContent = '<?php echo esc_js( __( 'Create Your Client Account', 'vpdl-theme' ) ); ?>';
				descEl.textContent = '<?php echo esc_js( __( 'Enter your email, password, and re-type your password to create your account.', 'vpdl-theme' ) ); ?>';
			} else {
				titleEl.textContent = '<?php echo esc_js( __( 'Sign In to Your Account', 'vpdl-theme' ) ); ?>';
				descEl.textContent = '<?php echo esc_js( __( 'Enter your credentials to access My Account and your invoices.', 'vpdl-theme' ) ); ?>';
			}
		}
		clearAlerts();
	}

	if (loginBtn) {
		loginBtn.addEventListener('click', function () { setPortalMode('login'); });
	}
	if (registerBtn) {
		registerBtn.addEventListener('click', function () { setPortalMode('register'); });
	}
	if (inlineToRegBtn) {
		inlineToRegBtn.addEventListener('click', function () { setPortalMode('register'); });
	}
	if (inlineToLoginBtn) {
		inlineToLoginBtn.addEventListener('click', function () { setPortalMode('login'); });
	}

	var dashTabs   = document.querySelectorAll('.portal-dash-tab');
	var dashPanels = document.querySelectorAll('.portal-tab-panel');

	dashTabs.forEach(function (tab) {
		tab.addEventListener('click', function () {
			var targetId = tab.getAttribute('data-portal-tab');
			dashTabs.forEach(function (t) {
				var active = (t === tab);
				t.classList.toggle('is-active', active);
				t.setAttribute('aria-selected', String(active));
			});
			dashPanels.forEach(function (panel) {
				panel.classList.toggle('is-active', panel.id === targetId);
			});
		});
	});

	var toggles = document.querySelectorAll('.portal-pass-toggle');
	toggles.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var targetId = btn.getAttribute('data-target');
			var input = targetId ? document.getElementById(targetId) : null;
			if (!input) return;
			var makeVisible = (input.type === 'password');
			input.type = makeVisible ? 'text' : 'password';
			btn.textContent = makeVisible ? '<?php echo esc_js( __( 'Hide', 'vpdl-theme' ) ); ?>' : '<?php echo esc_js( __( 'Show', 'vpdl-theme' ) ); ?>';
		});
	});

	function showInlineError(msg) {
		if (!errorBox) return;
		errorBox.textContent = msg;
		errorBox.classList.remove('is-hidden');
	}

	function submitPortalAjax(form, mode) {
		var fd = new FormData(form);
		fd.append('action', 'vpdl_portal_auth_ajax');
		fd.append('mode', mode);
		fd.append('portal_url', portalUrl);

		var submitBtn = form.querySelector('button[type="submit"]');
		if (submitBtn) {
			submitBtn.disabled = true;
		}

		fetch(ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: fd
		})
		.then(function (r) { return r.json(); })
		.then(function (res) {
			if (submitBtn) {
				submitBtn.disabled = false;
			}
			if (res && res.success && res.data) {
				showAlert(res.data.message || 'Success', false);
				window.location.href = res.data.redirect || portalUrl;
				return;
			}
			var errMsg = (res && res.data && res.data.message)
				? res.data.message
				: '<?php echo esc_js( __( 'Unable to complete request. Please try again.', 'vpdl-theme' ) ); ?>';
			if (res && res.data) {
				var loginNonceInput = loginForm ? loginForm.querySelector('input[name="vpdl_login_nonce"]') : null;
				var regNonceInput   = regForm ? regForm.querySelector('input[name="vpdl_register_nonce"]') : null;
				if (loginNonceInput && res.data.login_nonce) loginNonceInput.value = res.data.login_nonce;
				if (regNonceInput && res.data.register_nonce) regNonceInput.value = res.data.register_nonce;
			}
			showAlert(errMsg, true);
			if (mode === 'register') {
				showInlineError(errMsg);
			}
		})
		.catch(function () {
			if (submitBtn) {
				submitBtn.disabled = false;
			}
			showAlert('<?php echo esc_js( __( 'Network error occurred. Please try again.', 'vpdl-theme' ) ); ?>', true);
		});
	}

	if (loginForm) {
		loginForm.addEventListener('submit', function (e) {
			e.preventDefault();
			clearAlerts();
			var u = document.getElementById('portalLoginUser');
			var p = document.getElementById('portalLoginPass');
			if (!u || !u.value.trim() || !p || !p.value) {
				showAlert('<?php echo esc_js( __( 'Please enter both your email/username and password.', 'vpdl-theme' ) ); ?>', true);
				if (u && !u.value.trim()) u.focus();
				else if (p) p.focus();
				return;
			}
			submitPortalAjax(loginForm, 'login');
		});
	}

	if (regForm) {
		regForm.addEventListener('submit', function (e) {
			e.preventDefault();
			clearAlerts();
			var em = document.getElementById('portalRegEmail');
			var p1 = document.getElementById('portalRegPass');
			var p2 = document.getElementById('portalRegPassConfirm');

			if (!em || !em.value.trim() || em.value.indexOf('@') === -1) {
				showInlineError('<?php echo esc_js( __( 'Please enter a valid email address.', 'vpdl-theme' ) ); ?>');
				if (em) em.focus();
				return;
			}

			if (!p1 || p1.value.length < 6) {
				showInlineError('<?php echo esc_js( __( 'Password must be at least 6 characters long.', 'vpdl-theme' ) ); ?>');
				if (p1) p1.focus();
				return;
			}

			if (!p2 || p1.value !== p2.value) {
				showInlineError('<?php echo esc_js( __( 'Passwords do not match. Please re-type your password.', 'vpdl-theme' ) ); ?>');
				if (p2) p2.focus();
				return;
			}

			submitPortalAjax(regForm, 'register');
		});
	}
});
</script>

<?php
get_footer();