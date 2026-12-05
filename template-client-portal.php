<?php
/**
 * Template Name: Client Portal
 * Template Post Type: page
 *
 * Basic Client Portal with Login, Account Registration (Email + Password + Re-type Password),
 * My Account Client Information, and Invoices overview.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$auth_state   = vpdl_handle_client_portal_auth();
$portal_url   = vpdl_get_client_portal_url();
$logout_url   = wp_logout_url( $portal_url );
$current_user = is_user_logged_in() ? wp_get_current_user() : null;

// Basic sample/placeholder invoice structure (ready to connect with CPT or user meta later).
$sample_invoices = array(
	array(
		'number' => 'INV-2026-001',
		'scheme' => 'Planning & Feasibility Review',
		'date'   => '01 Dec 2026',
		'amount' => '£750.00',
		'status' => 'Paid',
	),
	array(
		'number' => 'INV-2026-002',
		'scheme' => 'Eurocode Structural Calculations Pack',
		'date'   => '04 Dec 2026',
		'amount' => '£975.00',
		'status' => 'Pending',
	),
);

get_header();
?>

<main class="portal-page-wrapper">
	<section class="container portal-section">
		<?php if ( ! empty( $auth_state['message'] ) ) : ?>
			<div class="form-status <?php echo 'error' === $auth_state['type'] ? 'is-error' : ''; ?> mb-30" role="status" aria-live="polite">
				<?php echo esc_html( $auth_state['message'] ); ?>
			</div>
		<?php endif; ?>

		<?php if ( ! is_user_logged_in() ) : ?>
			<!-- GUEST VIEW: LOGIN & CREATE ACCOUNT -->
			<div class="portal-auth-card" data-reveal>
				<div class="portal-auth-head">
					<span class="mono-tag mb-8"><?php esc_html_e( 'Client Portal', 'vpdl-theme' ); ?></span>
					<h1 id="portalAuthTitle">
						<?php echo 'register' === $auth_state['active_tab'] ? esc_html__( 'Create Client Account', 'vpdl-theme' ) : esc_html__( 'Client Login', 'vpdl-theme' ); ?>
					</h1>
					<p id="portalAuthDesc">
						<?php echo 'register' === $auth_state['active_tab'] ? esc_html__( 'Register with your email and password to access your client account.', 'vpdl-theme' ) : esc_html__( 'Sign in to view your account details and invoices.', 'vpdl-theme' ); ?>
					</p>
				</div>

				<div class="portal-mode-switch" role="tablist" aria-label="<?php esc_attr_e( 'Authentication mode', 'vpdl-theme' ); ?>">
					<button
						type="button"
						class="portal-switch-btn <?php echo 'register' !== $auth_state['active_tab'] ? 'is-active' : ''; ?>"
						id="showLoginFormBtn"
						role="tab"
						aria-selected="<?php echo 'register' !== $auth_state['active_tab'] ? 'true' : 'false'; ?>"
					>
						<?php esc_html_e( 'Log In', 'vpdl-theme' ); ?>
					</button>
					<button
						type="button"
						class="portal-switch-btn <?php echo 'register' === $auth_state['active_tab'] ? 'is-active' : ''; ?>"
						id="showRegisterFormBtn"
						role="tab"
						aria-selected="<?php echo 'register' === $auth_state['active_tab'] ? 'true' : 'false'; ?>"
					>
						<?php esc_html_e( 'Create Account', 'vpdl-theme' ); ?>
					</button>
				</div>

				<!-- LOGIN FORM -->
				<form
					method="POST"
					action="<?php echo esc_url( $portal_url ); ?>"
					id="vpdlClientLoginForm"
					class="portal-form <?php echo 'register' === $auth_state['active_tab'] ? 'is-hidden' : ''; ?>"
				>
					<?php wp_nonce_field( 'vpdl_client_login_action', 'vpdl_login_nonce' ); ?>
					<input type="hidden" name="vpdl_portal_action" value="login">

					<div class="portal-field">
						<label class="form-label" for="portalLoginUser"><?php esc_html_e( 'Email or Username', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
						<input class="form-control" type="text" id="portalLoginUser" name="log" required autocomplete="username" placeholder="<?php esc_attr_e( 'client@example.com', 'vpdl-theme' ); ?>">
					</div>

					<div class="portal-field">
						<label class="form-label" for="portalLoginPass"><?php esc_html_e( 'Password', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
						<input class="form-control" type="password" id="portalLoginPass" name="pwd" required autocomplete="current-password" placeholder="••••••••">
					</div>

					<div class="portal-remember-row">
						<label class="portal-checkbox-label">
							<input type="checkbox" name="rememberme" value="forever">
							<span><?php esc_html_e( 'Remember me', 'vpdl-theme' ); ?></span>
						</label>
						<a href="<?php echo esc_url( wp_lostpassword_url( $portal_url ) ); ?>" class="portal-inline-link">
							<?php esc_html_e( 'Forgot password?', 'vpdl-theme' ); ?>
						</a>
					</div>

					<button type="submit" class="btn-brand-submit w-100 mt-18">
						<span><?php esc_html_e( 'Log In to My Account', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</button>
				</form>

				<!-- CREATE ACCOUNT FORM (Email + Password + Re-type Password) -->
				<form
					method="POST"
					action="<?php echo esc_url( $portal_url ); ?>"
					id="vpdlClientRegisterForm"
					class="portal-form <?php echo 'register' !== $auth_state['active_tab'] ? 'is-hidden' : ''; ?>"
				>
					<?php wp_nonce_field( 'vpdl_client_register_action', 'vpdl_register_nonce' ); ?>
					<input type="hidden" name="vpdl_portal_action" value="register">

					<div class="portal-field">
						<label class="form-label" for="portalRegEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
						<input class="form-control" type="email" id="portalRegEmail" name="client_email" required autocomplete="email" placeholder="<?php esc_attr_e( 'client@example.com', 'vpdl-theme' ); ?>">
					</div>

					<div class="portal-field">
						<label class="form-label" for="portalRegPass"><?php esc_html_e( 'Password', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
						<input class="form-control" type="password" id="portalRegPass" name="client_password" required minlength="6" autocomplete="new-password" placeholder="<?php esc_attr_e( 'At least 6 characters', 'vpdl-theme' ); ?>">
					</div>

					<div class="portal-field">
						<label class="form-label" for="portalRegPassConfirm"><?php esc_html_e( 'Re-type Password', 'vpdl-theme' ); ?> <span class="required-star">*</span></label>
						<input class="form-control" type="password" id="portalRegPassConfirm" name="client_password_confirm" required minlength="6" autocomplete="new-password" placeholder="<?php esc_attr_e( 'Re-enter your password', 'vpdl-theme' ); ?>">
					</div>

					<button type="submit" class="btn-brand-submit w-100 mt-18">
						<span><?php esc_html_e( 'Create Account', 'vpdl-theme' ); ?></span>
						<i aria-hidden="true">↗</i>
					</button>
				</form>
			</div>

		<?php else : ?>
			<!-- LOGGED-IN VIEW: MY ACCOUNT (CLIENT INFORMATION + INVOICES) -->
			<div class="portal-dashboard" data-reveal>
				<div class="portal-dash-header">
					<div>
						<span class="mono-tag mb-8"><?php esc_html_e( 'My Account', 'vpdl-theme' ); ?></span>
						<h1>
							<?php
							printf(
								/* translators: %s: user display name or email */
								esc_html__( 'Welcome, %s', 'vpdl-theme' ),
								esc_html( $current_user->display_name ? $current_user->display_name : $current_user->user_email )
							);
							?>
						</h1>
						<p class="portal-dash-sub"><?php esc_html_e( 'Manage your client profile details and review your invoices.', 'vpdl-theme' ); ?></p>
					</div>
					<a href="<?php echo esc_url( $logout_url ); ?>" class="btn-ghost-dark">
						<span><?php esc_html_e( 'Log Out', 'vpdl-theme' ); ?></span>
					</a>
				</div>

				<div class="portal-dash-grid">
					<!-- 1. Client Information -->
					<article class="portal-panel-card">
						<h2><?php esc_html_e( 'Client Information', 'vpdl-theme' ); ?></h2>
						<div class="portal-info-list">
							<div class="portal-info-row">
								<span><?php esc_html_e( 'Account Email', 'vpdl-theme' ); ?></span>
								<strong><?php echo esc_html( $current_user->user_email ); ?></strong>
							</div>
							<div class="portal-info-row">
								<span><?php esc_html_e( 'Username', 'vpdl-theme' ); ?></span>
								<strong><?php echo esc_html( $current_user->user_login ); ?></strong>
							</div>
							<div class="portal-info-row">
								<span><?php esc_html_e( 'Account Type', 'vpdl-theme' ); ?></span>
								<strong><?php esc_html_e( 'Client Account', 'vpdl-theme' ); ?></strong>
							</div>
						</div>
					</article>

					<!-- 2. Invoices -->
					<article class="portal-panel-card portal-panel-wide">
						<div class="portal-panel-top">
							<h2><?php esc_html_e( 'Invoices', 'vpdl-theme' ); ?></h2>
							<span class="portal-count-badge">
								<?php
								printf(
									/* translators: %d: number of invoices */
									esc_html__( '%d Records', 'vpdl-theme' ),
									count( $sample_invoices )
								);
								?>
							</span>
						</div>

						<div class="specs-table-wrapper">
							<table class="specs-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Invoice #', 'vpdl-theme' ); ?></th>
										<th><?php esc_html_e( 'Description / Scheme', 'vpdl-theme' ); ?></th>
										<th><?php esc_html_e( 'Date', 'vpdl-theme' ); ?></th>
										<th><?php esc_html_e( 'Amount', 'vpdl-theme' ); ?></th>
										<th><?php esc_html_e( 'Status', 'vpdl-theme' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $sample_invoices as $inv ) : ?>
										<tr>
											<td><strong><?php echo esc_html( $inv['number'] ); ?></strong></td>
											<td><?php echo esc_html( $inv['scheme'] ); ?></td>
											<td><?php echo esc_html( $inv['date'] ); ?></td>
											<td><strong><?php echo esc_html( $inv['amount'] ); ?></strong></td>
											<td>
												<span class="portal-status-pill <?php echo 'Paid' === $inv['status'] ? 'is-paid' : 'is-pending'; ?>">
													<?php echo esc_html( $inv['status'] ); ?>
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
	var loginBtn    = document.getElementById('showLoginFormBtn');
	var registerBtn = document.getElementById('showRegisterFormBtn');
	var loginForm   = document.getElementById('vpdlClientLoginForm');
	var regForm     = document.getElementById('vpdlClientRegisterForm');
	var titleEl     = document.getElementById('portalAuthTitle');
	var descEl      = document.getElementById('portalAuthDesc');

	if (!loginBtn || !registerBtn || !loginForm || !regForm) {
		return;
	}

	loginBtn.addEventListener('click', function () {
		loginBtn.classList.add('is-active');
		registerBtn.classList.remove('is-active');
		loginBtn.setAttribute('aria-selected', 'true');
		registerBtn.setAttribute('aria-selected', 'false');
		loginForm.classList.remove('is-hidden');
		regForm.classList.add('is-hidden');
		if (titleEl) titleEl.textContent = '<?php echo esc_js( __( 'Client Login', 'vpdl-theme' ) ); ?>';
		if (descEl) descEl.textContent = '<?php echo esc_js( __( 'Sign in to view your account details and invoices.', 'vpdl-theme' ) ); ?>';
	});

	registerBtn.addEventListener('click', function () {
		registerBtn.classList.add('is-active');
		loginBtn.classList.remove('is-active');
		registerBtn.setAttribute('aria-selected', 'true');
		loginBtn.setAttribute('aria-selected', 'false');
		regForm.classList.remove('is-hidden');
		loginForm.classList.add('is-hidden');
		if (titleEl) titleEl.textContent = '<?php echo esc_js( __( 'Create Client Account', 'vpdl-theme' ) ); ?>';
		if (descEl) descEl.textContent = '<?php echo esc_js( __( 'Register with your email and password to access your client account.', 'vpdl-theme' ) ); ?>';
	});

	regForm.addEventListener('submit', function (e) {
		var p1 = document.getElementById('portalRegPass');
		var p2 = document.getElementById('portalRegPassConfirm');
		if (p1 && p2 && p1.value !== p2.value) {
			e.preventDefault();
			p2.setCustomValidity('<?php echo esc_js( __( 'Passwords do not match.', 'vpdl-theme' ) ); ?>');
			p2.reportValidity();
		} else if (p2) {
			p2.setCustomValidity('');
		}
	});
});
</script>

<?php
get_footer();