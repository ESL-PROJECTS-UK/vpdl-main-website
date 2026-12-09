<?php
/**
 * Template Name: Client Portal
 * Template Post Type: page
 *
 * Self-contained Client Portal with Login, Create Account (Email + Password + Re-type Password),
 * and a tabbed My Account dashboard (Account Information + Password Update & Backend Invoices with Full View).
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

// Standard POST fallback handler for logged-out login/registration.
if ( ! is_user_logged_in() && isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] ) {
	$portal_action = isset( $_POST['vpdl_portal_action'] ) ? sanitize_key( wp_unslash( $_POST['vpdl_portal_action'] ) ) : '';
	if ( in_array( $portal_action, array( 'login', 'register' ), true ) ) {
		$auth_state['active_tab'] = $portal_action;
		$res                      = $vpdl_process_portal_auth( $portal_action, $_POST );
		if ( $res['ok'] && ! empty( $res['redirect'] ) ) {
			wp_safe_redirect( $res['redirect'] );
			exit;
		}
		$auth_state['type']    = 'error';
		$auth_state['message'] = $res['message'];
	}
}

$logout_url      = wp_logout_url( $portal_url );
$current_user    = is_user_logged_in() ? wp_get_current_user() : null;
$is_register_tab = ( 'register' === $auth_state['active_tab'] );

$invoices       = array();
$total_invoiced = 0.0;
$total_paid     = 0.0;
$total_pending  = 0.0;
$primary_curr   = '£';

if ( is_user_logged_in() && $current_user ) {
	$invoices = function_exists( 'vpdl_get_client_portal_invoices' )
		? vpdl_get_client_portal_invoices( $current_user->ID )
		: array();

	foreach ( $invoices as $inv ) {
		if ( ! empty( $inv['currency'] ) ) {
			$primary_curr = (string) $inv['currency'];
		}
		$amt = isset( $inv['amount_num'] ) ? (float) $inv['amount_num'] : 0.0;
		$total_invoiced += $amt;
		if ( isset( $inv['status'] ) && 'paid' === strtolower( $inv['status'] ) ) {
			$total_paid += $amt;
		} else {
			$total_pending += $amt;
		}
	}
}

get_header();
?>

<style>
	.portal-page-wrapper .portal-auth-shell,
	.portal-page-wrapper .portal-auth-card,
	.portal-page-wrapper .portal-form,
	.portal-page-wrapper .portal-dashboard {
		opacity: 1 !important;
		visibility: visible !important;
	}
	.portal-page-wrapper .is-hidden {
		display: none !important;
	}
	.portal-subcard {
		margin-top: 22px;
		padding-top: 22px;
		border-top: 1px solid var(--border-subtle, rgba(148, 163, 184, 0.25));
	}
	.portal-subcard-head {
		display: flex;
		justify-content: space-between;
		align-items: center;
		flex-wrap: wrap;
		gap: 10px;
		margin-bottom: 14px;
	}
	.portal-subcard-head h4 {
		margin: 0;
		font-size: 16px;
		font-weight: 700;
	}
	.portal-pwd-grid {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 14px;
	}
	@media (max-width: 820px) {
		.portal-pwd-grid { grid-template-columns: 1fr; }
	}
	.portal-view-btn {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 6px 12px;
		border-radius: 8px;
		border: 1px solid rgba(2, 132, 199, 0.35);
		background: rgba(2, 132, 199, 0.08);
		color: inherit;
		font-size: 12.5px;
		font-weight: 600;
		cursor: pointer;
		transition: all 0.15s ease;
	}
	.portal-view-btn:hover {
		background: rgba(2, 132, 199, 0.18);
	}
	.portal-modal-backdrop {
		position: fixed;
		inset: 0;
		background: rgba(15, 23, 42, 0.65);
		backdrop-filter: blur(4px);
		z-index: 9999;
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 20px;
	}
	.portal-modal-box {
		width: 100%;
		max-width: 680px;
		max-height: 90vh;
		overflow-y: auto;
		background: #ffffff;
		color: #0f172a;
		border-radius: 14px;
		padding: 24px 26px;
		box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.35);
	}
	.portal-modal-header {
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 12px;
		padding-bottom: 14px;
		border-bottom: 1px solid #e2e8f0;
		margin-bottom: 18px;
	}
	.portal-modal-close {
		background: #f1f5f9;
		border: none;
		width: 34px;
		height: 34px;
		border-radius: 8px;
		font-size: 20px;
		line-height: 1;
		cursor: pointer;
		color: #334155;
	}
	.portal-modal-meta {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 12px;
		background: #f8fafc;
		padding: 14px;
		border-radius: 10px;
		margin-bottom: 18px;
		font-size: 13px;
	}
	.portal-modal-table {
		width: 100%;
		border-collapse: collapse;
		margin-bottom: 16px;
		font-size: 13px;
	}
	.portal-modal-table th,
	.portal-modal-table td {
		padding: 10px 8px;
		border-bottom: 1px solid #e2e8f0;
		text-align: left;
	}
	.portal-modal-totals {
		margin-left: auto;
		max-width: 280px;
		font-size: 13.5px;
	}
	.portal-modal-total-line {
		display: flex;
		justify-content: space-between;
		padding: 5px 0;
	}
	.portal-modal-grand {
		border-top: 2px solid #0f172a;
		margin-top: 6px;
		padding-top: 8px;
		font-size: 15px;
		font-weight: 800;
	}
</style>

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
					<p class="hero-lead"><?php esc_html_e( 'Switch between your account information, security password settings, and backend invoices.', 'vpdl-theme' ); ?></p>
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
							<span><?php esc_html_e( 'Clean client profile & password management', 'vpdl-theme' ); ?></span>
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

					<!-- CREATE ACCOUNT FORM -->
					<form
						method="POST"
						action="<?php echo esc_url( $portal_url ); ?>"
						id="vpdlClientRegisterForm"
						class="portal-form <?php echo ! $is_register_tab ? 'is-hidden' : ''; ?>"
						novalidate
					>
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
						<p class="portal-dash-sub"><?php esc_html_e( 'Manage your account information & password, or inspect your full invoices.', 'vpdl-theme' ); ?></p>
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

				<!-- TAB 1: ACCOUNT INFORMATION + PASSWORD UPDATE -->
				<div class="portal-tab-panel is-active" id="portalTabInfo" role="tabpanel" aria-labelledby="tabBtnInfo">
					<article class="portal-panel-card">
						<div class="portal-panel-top">
							<h3><?php esc_html_e( 'Client Account Information', 'vpdl-theme' ); ?></h3>
							<span class="portal-verified-pill"><?php esc_html_e( 'Active Account', 'vpdl-theme' ); ?></span>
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
								<strong><?php echo esc_html( implode( ', ', $current_user->roles ) ); ?></strong>
							</div>
							<div class="portal-info-row">
								<span><?php esc_html_e( 'Member Since', 'vpdl-theme' ); ?></span>
								<strong><?php echo esc_html( gmdate( 'd M Y', strtotime( $current_user->user_registered ) ) ); ?></strong>
							</div>
						</div>

						<!-- Password Update Section -->
						<div class="portal-subcard">
							<div class="portal-subcard-head">
								<div>
									<h4><?php esc_html_e( 'Update Password', 'vpdl-theme' ); ?></h4>
									<p style="margin:4px 0 0 0; font-size:13px; opacity:0.78;">
										<?php esc_html_e( 'Change only your account password while keeping your profile details intact.', 'vpdl-theme' ); ?>
									</p>
								</div>
							</div>

							<form id="vpdlPasswordUpdateForm" novalidate>
								<div class="portal-pwd-grid">
									<div class="portal-field">
										<label class="form-label" for="vpdlCurrentPass">
											<?php esc_html_e( 'Current Password', 'vpdl-theme' ); ?> <span class="required-star">*</span>
										</label>
										<div class="portal-pass-wrap">
											<input type="password" id="vpdlCurrentPass" name="current_password" class="form-control portal-pass-input" required autocomplete="current-password">
											<button type="button" class="portal-pass-toggle" data-target="vpdlCurrentPass"><?php esc_html_e( 'Show', 'vpdl-theme' ); ?></button>
										</div>
									</div>

									<div class="portal-field">
										<label class="form-label" for="vpdlNewPass">
											<?php esc_html_e( 'New Password', 'vpdl-theme' ); ?> <span class="required-star">*</span>
										</label>
										<div class="portal-pass-wrap">
											<input type="password" id="vpdlNewPass" name="new_password" class="form-control portal-pass-input" required minlength="8" autocomplete="new-password" placeholder="<?php esc_attr_e( 'Min 8 characters', 'vpdl-theme' ); ?>">
											<button type="button" class="portal-pass-toggle" data-target="vpdlNewPass"><?php esc_html_e( 'Show', 'vpdl-theme' ); ?></button>
										</div>
									</div>

									<div class="portal-field">
										<label class="form-label" for="vpdlConfirmPass">
											<?php esc_html_e( 'Confirm New Password', 'vpdl-theme' ); ?> <span class="required-star">*</span>
										</label>
										<div class="portal-pass-wrap">
											<input type="password" id="vpdlConfirmPass" name="confirm_password" class="form-control portal-pass-input" required minlength="8" autocomplete="new-password" placeholder="<?php esc_attr_e( 'Re-type new password', 'vpdl-theme' ); ?>">
											<button type="button" class="portal-pass-toggle" data-target="vpdlConfirmPass"><?php esc_html_e( 'Show', 'vpdl-theme' ); ?></button>
										</div>
									</div>
								</div>

								<div style="margin-top:14px; display:flex; justify-content:flex-end;">
									<button type="submit" class="btn-brand-submit" id="vpdlSavePasswordBtn">
										<span><?php esc_html_e( 'Update Password', 'vpdl-theme' ); ?></span>
									</button>
								</div>
							</form>
						</div>

						<div class="portal-card-foot">
							<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="portal-inline-link">
								<?php esc_html_e( 'Need help with your account or details? Contact our team →', 'vpdl-theme' ); ?>
							</a>
						</div>
					</article>
				</div>

				<!-- TAB 2: BACKEND INVOICES WITH FULL DETAILS VIEW -->
				<div class="portal-tab-panel" id="portalTabInvoices" role="tabpanel" aria-labelledby="tabBtnInvoices">
					<div class="portal-metrics-grid">
						<div class="portal-metric-card">
							<small><?php esc_html_e( 'Total Billed', 'vpdl-theme' ); ?></small>
							<strong><?php echo esc_html( $primary_curr . number_format_i18n( $total_invoiced, 2 ) ); ?></strong>
						</div>
						<div class="portal-metric-card">
							<small><?php esc_html_e( 'Paid Invoices', 'vpdl-theme' ); ?></small>
							<strong class="text-success-green"><?php echo esc_html( $primary_curr . number_format_i18n( $total_paid, 2 ) ); ?></strong>
						</div>
						<div class="portal-metric-card">
							<small><?php esc_html_e( 'Balance Due', 'vpdl-theme' ); ?></small>
							<strong class="text-brand-red"><?php echo esc_html( $primary_curr . number_format_i18n( $total_pending, 2 ) ); ?></strong>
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
										<th><?php esc_html_e( 'Details', 'vpdl-theme' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $invoices as $idx => $inv ) : ?>
										<?php
										$status_label = isset( $inv['status'] ) ? $inv['status'] : 'Pending';
										$is_paid      = 'paid' === strtolower( $status_label );
										$inv_json_val = wp_json_encode( $inv );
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
											<td>
												<button
													type="button"
													class="portal-view-btn vpdl-open-invoice-modal"
													data-invoice="<?php echo esc_attr( (string) $inv_json_val ); ?>"
												>
													<span><?php esc_html_e( 'View', 'vpdl-theme' ); ?></span>
												</button>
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

	<!-- FULL INVOICE DETAILS MODAL -->
	<div id="vpdlInvoiceModal" class="portal-modal-backdrop is-hidden" role="dialog" aria-modal="true" aria-labelledby="vpdlModalTitle">
		<div class="portal-modal-box">
			<div class="portal-modal-header">
				<div>
					<h3 id="vpdlModalTitle" style="margin:0; font-size:19px; font-weight:800;"><?php esc_html_e( 'Invoice Details', 'vpdl-theme' ); ?></h3>
					<p id="vpdlModalSubtitle" style="margin:4px 0 0 0; font-size:12.5px; color:#64748b;"></p>
				</div>
				<button type="button" class="portal-modal-close" id="vpdlCloseModalBtn" aria-label="<?php esc_attr_e( 'Close invoice details', 'vpdl-theme' ); ?>">&times;</button>
			</div>

			<div class="portal-modal-meta" id="vpdlModalMeta"></div>

			<table class="portal-modal-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Description', 'vpdl-theme' ); ?></th>
						<th style="text-align:center;"><?php esc_html_e( 'Qty', 'vpdl-theme' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Unit Price', 'vpdl-theme' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Total', 'vpdl-theme' ); ?></th>
					</tr>
				</thead>
				<tbody id="vpdlModalItemsBody"></tbody>
			</table>

			<div class="portal-modal-totals" id="vpdlModalTotals"></div>

			<div style="margin-top:20px; display:flex; justify-content:flex-end; gap:10px;">
				<button type="button" class="portal-view-btn" onclick="window.print();">
					<span><?php esc_html_e( 'Print Invoice', 'vpdl-theme' ); ?></span>
				</button>
				<button type="button" class="btn-brand-submit" id="vpdlModalDoneBtn" style="padding:9px 18px;">
					<span><?php esc_html_e( 'Close', 'vpdl-theme' ); ?></span>
				</button>
			</div>
		</div>
	</div>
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
	var pwdForm          = document.getElementById('vpdlPasswordUpdateForm');
	var titleEl          = document.getElementById('portalAuthTitle');
	var descEl           = document.getElementById('portalAuthDesc');
	var errorBox         = document.getElementById('portalClientFormError');
	var globalAlert      = document.getElementById('portalGlobalAlert');

	function showAlert(msg, isError) {
		if (!globalAlert) return;
		globalAlert.textContent = msg;
		globalAlert.classList.remove('is-hidden', 'is-error', 'is-success');
		globalAlert.classList.add(isError ? 'is-error' : 'is-success');
		globalAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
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

	if (loginBtn) loginBtn.addEventListener('click', function () { setPortalMode('login'); });
	if (registerBtn) registerBtn.addEventListener('click', function () { setPortalMode('register'); });
	if (inlineToRegBtn) inlineToRegBtn.addEventListener('click', function () { setPortalMode('register'); });
	if (inlineToLoginBtn) inlineToLoginBtn.addEventListener('click', function () { setPortalMode('login'); });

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
		fd.append('action', 'vpdl_portal_direct_auth');
		fd.append('mode', mode);
		fd.append('portal_url', portalUrl);

		var submitBtn = form.querySelector('button[type="submit"]');
		if (submitBtn) submitBtn.disabled = true;

		fetch(ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: fd
		})
		.then(function (r) { return r.json(); })
		.then(function (res) {
			if (submitBtn) submitBtn.disabled = false;
			if (res && res.success && res.data) {
				showAlert(res.data.message || 'Success', false);
				window.location.href = res.data.redirect || portalUrl;
				return;
			}
			var errMsg = (res && res.data && res.data.message)
				? res.data.message
				: '<?php echo esc_js( __( 'Unable to complete request. Please try again.', 'vpdl-theme' ) ); ?>';
			showAlert(errMsg, true);
			if (mode === 'register') showInlineError(errMsg);
		})
		.catch(function () {
			if (submitBtn) submitBtn.disabled = false;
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

	// Password update form handler
	if (pwdForm) {
		pwdForm.addEventListener('submit', function (e) {
			e.preventDefault();
			clearAlerts();

			var curP  = document.getElementById('vpdlCurrentPass');
			var newP  = document.getElementById('vpdlNewPass');
			var confP = document.getElementById('vpdlConfirmPass');

			if (!curP || !curP.value || !newP || !newP.value || !confP || !confP.value) {
				showAlert('<?php echo esc_js( __( 'Please fill in all password fields.', 'vpdl-theme' ) ); ?>', true);
				return;
			}
			if (newP.value.length < 8) {
				showAlert('<?php echo esc_js( __( 'New password must be at least 8 characters long.', 'vpdl-theme' ) ); ?>', true);
				newP.focus();
				return;
			}
			if (newP.value !== confP.value) {
				showAlert('<?php echo esc_js( __( 'New password and confirmation do not match.', 'vpdl-theme' ) ); ?>', true);
				confP.focus();
				return;
			}

			var btn = document.getElementById('vpdlSavePasswordBtn');
			if (btn) btn.disabled = true;

			var fd = new FormData();
			fd.append('action', 'vpdl_portal_update_password');
			fd.append('current_password', curP.value);
			fd.append('new_password', newP.value);
			fd.append('confirm_password', confP.value);

			fetch(ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: fd
			})
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (btn) btn.disabled = false;
				if (res && res.success) {
					pwdForm.reset();
					showAlert((res.data && res.data.message) ? res.data.message : 'Password updated.', false);
				} else {
					showAlert((res && res.data && res.data.message) ? res.data.message : 'Unable to update password.', true);
				}
			})
			.catch(function () {
				if (btn) btn.disabled = false;
				showAlert('<?php echo esc_js( __( 'Network error occurred while updating password.', 'vpdl-theme' ) ); ?>', true);
			});
		});
	}

	// Invoice Full Details Modal
	var modal       = document.getElementById('vpdlInvoiceModal');
	var modalTitle  = document.getElementById('vpdlModalTitle');
	var modalSub    = document.getElementById('vpdlModalSubtitle');
	var modalMeta   = document.getElementById('vpdlModalMeta');
	var modalBody   = document.getElementById('vpdlModalItemsBody');
	var modalTotals = document.getElementById('vpdlModalTotals');
	var closeBtn    = document.getElementById('vpdlCloseModalBtn');
	var doneBtn     = document.getElementById('vpdlModalDoneBtn');

	function formatMoney(curr, num) {
		var val = Number(num || 0);
		return (curr || '£') + val.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	}

	function openInvoiceModal(inv) {
		if (!modal || !inv) return;
		var curr = inv.currency || '£';
		modalTitle.textContent = '<?php echo esc_js( __( 'Invoice', 'vpdl-theme' ) ); ?> ' + (inv.number || '');
		modalSub.textContent   = inv.scheme || '';

		modalMeta.innerHTML =
			'<div><strong><?php echo esc_js( __( 'Client:', 'vpdl-theme' ) ); ?></strong> ' + escText(inv.client_name || '') + '</div>' +
			'<div><strong><?php echo esc_js( __( 'Issued Date:', 'vpdl-theme' ) ); ?></strong> ' + escText(inv.date || '') + '</div>' +
			'<div><strong><?php echo esc_js( __( 'Status:', 'vpdl-theme' ) ); ?></strong> ' + escText(inv.status || 'Pending') + '</div>' +
			'<div><strong><?php echo esc_js( __( 'Total Amount:', 'vpdl-theme' ) ); ?></strong> ' + escText(inv.amount_text || formatMoney(curr, inv.amount_num)) + '</div>';

		var items = Array.isArray(inv.items) && inv.items.length ? inv.items : [{
			description: inv.scheme || 'Service Item',
			quantity: 1,
			unit_price: inv.subtotal || inv.amount_num || 0,
			total: inv.subtotal || inv.amount_num || 0
		}];

		modalBody.innerHTML = items.map(function (it) {
			return '<tr>' +
				'<td>' + escText(it.description || '') + '</td>' +
				'<td style="text-align:center;">' + escText(String(it.quantity || 1)) + '</td>' +
				'<td style="text-align:right;">' + escText(formatMoney(curr, it.unit_price)) + '</td>' +
				'<td style="text-align:right;"><strong>' + escText(formatMoney(curr, it.total)) + '</strong></td>' +
			'</tr>';
		}).join('');

		var sub = Number(inv.subtotal || 0);
		var vat = Number(inv.vat_amount || 0);
		var tot = Number(inv.amount_num || (sub + vat));

		modalTotals.innerHTML =
			'<div class="portal-modal-total-line"><span><?php echo esc_js( __( 'Subtotal:', 'vpdl-theme' ) ); ?></span><strong>' + escText(formatMoney(curr, sub)) + '</strong></div>' +
			'<div class="portal-modal-total-line"><span><?php echo esc_js( __( 'VAT:', 'vpdl-theme' ) ); ?></span><strong>' + escText(formatMoney(curr, vat)) + '</strong></div>' +
			'<div class="portal-modal-total-line portal-modal-grand"><span><?php echo esc_js( __( 'Grand Total:', 'vpdl-theme' ) ); ?></span><span>' + escText(formatMoney(curr, tot)) + '</span></div>';

		modal.classList.remove('is-hidden');
	}

	function escText(str) {
		var d = document.createElement('div');
		d.textContent = str;
		return d.innerHTML;
	}

	function closeInvoiceModal() {
		if (modal) modal.classList.add('is-hidden');
	}

	document.querySelectorAll('.vpdl-open-invoice-modal').forEach(function (btn) {
		btn.addEventListener('click', function () {
			try {
				var raw = btn.getAttribute('data-invoice');
				var parsed = raw ? JSON.parse(raw) : null;
				openInvoiceModal(parsed);
			} catch (err) {}
		});
	});

	if (closeBtn) closeBtn.addEventListener('click', closeInvoiceModal);
	if (doneBtn) doneBtn.addEventListener('click', closeInvoiceModal);
	if (modal) {
		modal.addEventListener('click', function (e) {
			if (e.target === modal) closeInvoiceModal();
		});
	}
});
</script>

<?php
get_footer();