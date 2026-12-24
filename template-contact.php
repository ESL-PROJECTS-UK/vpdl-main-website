<?php
// Contact page template for VPDL.
// Template Name: Contact
// Template Post Type: page

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$vpdl_phone_display   = '+44 7806 990035';
$vpdl_wa_link         = 'https://wa.me/447806990035';
$vpdl_email           = 'info@vpdl.co.uk';
$vpdl_contact_url     = home_url( '/contact' );
$vpdl_prefill_subject = isset( $_GET['subject'] ) ? sanitize_text_field( wp_unslash( $_GET['subject'] ) ) : '';

$vpdl_contact_schema = array(
	'@context'                  => 'https://schema.org',
	'@type'                     => 'ProfessionalService',
	'name'                      => 'VPDL',
	'url'                       => home_url( '/' ),
	'telephone'                 => '+44 7806 990035',
	'email'                     => $vpdl_email,
	'openingHoursSpecification' => array(
		'@type'     => 'OpeningHoursSpecification',
		'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
		'opens'     => '08:30',
		'closes'    => '17:30',
	),
	'areaServed'                => array( 'London', 'Newport', 'Bristol', 'South Wales', 'Northern England' ),
);

get_header();
?>

	<!-- Schema data -->
	<script type="application/ld+json">
	<?php echo wp_json_encode( $vpdl_contact_schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
	</script>

	<!-- Contact page -->
	<main id="vpdl-primary" class="vpdl-contact-page-wrapper">

		<!-- Top backdrop and hero -->
		<div class="vpdl-contact-top-backdrop">
			<!-- Breadcrumb -->
			<div class="vpdl-breadcrumb-section">
				<div class="vpdl-container vpdl-breadcrumb-container">
					<nav class="vpdl-breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
								<polyline points="9 22 9 12 15 12 15 22"></polyline>
							</svg>
							<?php esc_html_e( 'Home', 'vpdl-theme' ); ?>
						</a>
						<span class="vpdl-separator" aria-hidden="true">/</span>
						<span class="vpdl-current" aria-current="page"><?php esc_html_e( 'Contact Us', 'vpdl-theme' ); ?></span>
					</nav>
				</div>
			</div>

			<!-- Hero header -->
			<section class="vpdl-contact-hero vpdl-centered-hero" id="vpdl-contact-hero">
				<div class="vpdl-container vpdl-hero-container" data-reveal>
					<div class="vpdl-mono-tag"><?php esc_html_e( 'Client Direct Contact', 'vpdl-theme' ); ?></div>
					<h1>
						<?php
						echo wp_kses(
							__( 'CONNECT WITH <span class="vpdl-highlight-brand">OUR TEAM.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p><?php esc_html_e( 'Whether you are initiating a planning submission, requiring structural engineering sign-off, exploring buy-to-let investments, or inquiring about our partner programme, our consultants are available for confidential consultations.', 'vpdl-theme' ); ?></p>
				</div>
			</section>
		</div>

		<!-- Contact main layout -->
		<section class="vpdl-container vpdl-contact-main-section" id="vpdl-contact-main">
			<div class="vpdl-contact-layout" data-reveal>

				<!-- Contact info card -->
				<aside class="vpdl-contact-info-card" id="vpdl-contact-info-card" aria-label="<?php esc_attr_e( 'Company Contact Information', 'vpdl-theme' ); ?>" itemscope itemtype="https://schema.org/ProfessionalService">
					<h3 itemprop="name"><?php esc_html_e( 'VPDL', 'vpdl-theme' ); ?></h3>
					<p class="vpdl-practice-tagline"><?php esc_html_e( 'Planning, Structural Engineering, Architectural Design, Project Management & Property Investment Consultancy.', 'vpdl-theme' ); ?></p>

					<div class="vpdl-contact-detail-row">
						<div class="vpdl-icon-bubble vpdl-bubble-red">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
							</svg>
						</div>
						<div>
							<strong><?php esc_html_e( 'WhatsApp Direct', 'vpdl-theme' ); ?></strong>
							<a href="<?php echo esc_url( $vpdl_wa_link ); ?>" target="_blank" rel="noopener noreferrer" itemprop="telephone"><?php echo esc_html( $vpdl_phone_display ); ?></a>
						</div>
					</div>

					<div class="vpdl-contact-detail-row">
						<div class="vpdl-icon-bubble vpdl-bubble-purple">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
								<polyline points="22,6 12,13 2,6"></polyline>
							</svg>
						</div>
						<div>
							<strong><?php esc_html_e( 'Email Desk', 'vpdl-theme' ); ?></strong>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $vpdl_email ) ); ?>" itemprop="email"><?php echo esc_html( antispambot( $vpdl_email ) ); ?></a>
						</div>
					</div>

					<div class="vpdl-contact-detail-row">
						<div class="vpdl-icon-bubble vpdl-bubble-blue">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
								<circle cx="12" cy="10" r="3"></circle>
							</svg>
						</div>
						<div>
							<strong><?php esc_html_e( 'Registration', 'vpdl-theme' ); ?></strong>
							<span class="vpdl-address-text"><?php esc_html_e( 'Registered in England', 'vpdl-theme' ); ?></span>
						</div>
					</div>

					<div class="vpdl-contact-detail-row">
						<div class="vpdl-icon-bubble vpdl-bubble-purple">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<circle cx="12" cy="12" r="10"></circle>
								<line x1="2" y1="12" x2="22" y2="12"></line>
								<path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
							</svg>
						</div>
						<div>
							<strong><?php esc_html_e( 'Coverage Areas', 'vpdl-theme' ); ?></strong>
							<span class="vpdl-hubs-text">
								<?php esc_html_e( 'London · Newport · Bristol · South Wales · Northern England', 'vpdl-theme' ); ?>
							</span>
						</div>
					</div>

					<div class="vpdl-contact-detail-row">
						<div class="vpdl-icon-bubble vpdl-bubble-blue">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<circle cx="12" cy="12" r="10"></circle>
								<polyline points="12 6 12 12 16 14"></polyline>
							</svg>
						</div>
						<div>
							<strong><?php esc_html_e( 'Operating Hours', 'vpdl-theme' ); ?></strong>
							<span><?php esc_html_e( 'Mon – Fri · 08:30 – 17:30 GMT', 'vpdl-theme' ); ?></span>
						</div>
					</div>

					<!-- Summary notes -->
					<div class="vpdl-trust-bar">
						<div>
							<?php
							echo wp_kses(
								__( '<strong>Status:</strong> Registered in England', 'vpdl-theme' ),
								array( 'strong' => array() )
							);
							?>
						</div>
						<div>
							<?php
							echo wp_kses(
								__( '<strong>Track Record:</strong> Active in market since 2013', 'vpdl-theme' ),
								array( 'strong' => array() )
							);
							?>
						</div>
						<div>
							<?php
							echo wp_kses(
								__( '<strong>Client Benefit:</strong> Free early consultations for property owners', 'vpdl-theme' ),
								array( 'strong' => array() )
							);
							?>
						</div>
					</div>
				</aside>

				<!-- Contact form -->
				<div class="vpdl-contact-form-box" id="vpdl-contact-form-box">
					<div class="vpdl-form-header">
						<div>
							<h2><?php esc_html_e( 'Send a Direct Message', 'vpdl-theme' ); ?></h2>
							<p><?php esc_html_e( 'Direct escalation to our consultancy team.', 'vpdl-theme' ); ?></p>
						</div>
					</div>

					<form id="vpdlGeneralContactForm" method="POST" action="<?php echo esc_url( $vpdl_contact_url ); ?>" autocomplete="on" novalidate>
						<?php wp_nonce_field( 'vpdl_general_contact_action', 'vpdl_general_contact_nonce' ); ?>
						<input type="hidden" name="form_type" value="general_contact">

						<div class="vpdl-hp-field-wrap" aria-hidden="true">
							<input type="text" name="website_hp" id="vpdlWebsiteHp" tabindex="-1" autocomplete="off">
						</div>

						<div class="vpdl-form-grid">
							<div>
								<label class="vpdl-form-label" for="vpdlContactName"><?php esc_html_e( 'Your Full Name', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input class="vpdl-form-control" type="text" id="vpdlContactName" name="contactName" required placeholder="<?php esc_attr_e( 'Your name', 'vpdl-theme' ); ?>" autocomplete="name">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlContactEmail"><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input class="vpdl-form-control" type="email" id="vpdlContactEmail" name="contactEmail" required placeholder="<?php esc_attr_e( 'you@example.com', 'vpdl-theme' ); ?>" autocomplete="email">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlContactPhone"><?php esc_html_e( 'WhatsApp / Phone (Optional)', 'vpdl-theme' ); ?></label>
								<input class="vpdl-form-control" type="tel" id="vpdlContactPhone" name="contactPhone" placeholder="<?php esc_attr_e( '+44 7806 990035', 'vpdl-theme' ); ?>" autocomplete="tel">
							</div>

							<div>
								<label class="vpdl-form-label" for="vpdlProjectDiscipline"><?php esc_html_e( 'Primary Discipline / Subject', 'vpdl-theme' ); ?></label>
								<select class="vpdl-form-control" id="vpdlProjectDiscipline" name="projectDiscipline">
									<option value="General Consultation" selected><?php esc_html_e( 'General Consultation (Free Early Advice)', 'vpdl-theme' ); ?></option>
									<option value="Planning Design (PDM)"><?php esc_html_e( 'Planning Design Management (PDM)', 'vpdl-theme' ); ?></option>
									<option value="Architectural Modeling"><?php esc_html_e( 'Architectural & 3D Visual Modeling', 'vpdl-theme' ); ?></option>
									<option value="Structural Calculations (SDM)"><?php esc_html_e( 'Structural Calculations & Civil Engineering (SDM)', 'vpdl-theme' ); ?></option>
									<option value="Development Consulting"><?php esc_html_e( 'Development Consulting & Site Maximisation', 'vpdl-theme' ); ?></option>
									<option value="Project Management (PMC/IPM)"><?php esc_html_e( 'Project & Property Management (PMC / IPM)', 'vpdl-theme' ); ?></option>
									<option value="Building Survey (BSM)"><?php esc_html_e( 'Building Surveying & Party Wall Awards (BSM)', 'vpdl-theme' ); ?></option>
									<option value="Property Investment"><?php esc_html_e( 'Buy-to-Let Sourcing & Yield Investments', 'vpdl-theme' ); ?></option>
									<option value="Partnership Programme"><?php esc_html_e( 'Partner Programme (Up to 50% Commission / Shares)', 'vpdl-theme' ); ?></option>
								</select>
							</div>

							<div class="vpdl-form-group-full">
								<label class="vpdl-form-label" for="vpdlContactSubject"><?php esc_html_e( 'Subject Line', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<input
									class="vpdl-form-control"
									type="text"
									id="vpdlContactSubject"
									name="contactSubject"
									required
									value="<?php echo esc_attr( $vpdl_prefill_subject ); ?>"
									placeholder="<?php esc_attr_e( 'e.g. Structural Calculations & Planning Submission', 'vpdl-theme' ); ?>"
								>
							</div>

							<div class="vpdl-form-group-full">
								<label class="vpdl-form-label" for="vpdlContactMessage"><?php esc_html_e( 'Project Scope & Site Details', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span></label>
								<textarea class="vpdl-form-control" id="vpdlContactMessage" name="contactMessage" required placeholder="<?php esc_attr_e( 'Please outline property postcode/location, project scope, current stage, or key timelines...', 'vpdl-theme' ); ?>"></textarea>
							</div>

							<div class="vpdl-form-group-full vpdl-submit-wrap">
								<small style="display:block;margin-bottom:10px;color:#4b5563;"><?php esc_html_e( 'Note: VPDL does not charge VAT. Any VAT shown in estimates is for client budgeting purposes only.', 'vpdl-theme' ); ?></small>
								<button type="submit" id="vpdlContactSubmitBtn" class="vpdl-btn-brand-submit">
									<span><?php esc_html_e( 'Transmit Direct Inquiry', 'vpdl-theme' ); ?></span>
									<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
										<line x1="7" y1="17" x2="17" y2="7"></line>
										<polyline points="7 7 17 7 17 17"></polyline>
									</svg>
								</button>
							</div>
						</div>
						<div id="vpdlContactFormStatus" class="vpdl-form-status vpdl-is-hidden vpdl-mt-18" role="status" aria-live="polite"></div>
					</form>
				</div>

			</div>
		</section>
	</main>

<?php get_footer(); ?>