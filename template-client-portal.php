<?php
/**
 * Template Name: Client Portal
 * Template Post Type: page
 *
 * All-in-one Frontend Client Portal connected to Pulse CRM/Billing data,
 * with Login, Account Creation, Password Update, Dynamic Invoices & Receipts,
 * SVG Icons, Formatted Invoice Modal, Reliable Print, and Non-Blank Direct PDF Download.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

nocache_headers();

$portal_url = get_permalink() ? get_permalink() : home_url( '/client-portal' );

$raw_portal_tab    = isset( $_GET['portal_tab'] ) ? sanitize_key( wp_unslash( $_GET['portal_tab'] ) ) : ( isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'info' );
$active_portal_tab = in_array( $raw_portal_tab, array( 'info', 'invoices' ), true ) ? $raw_portal_tab : 'info';

$info_tab_url     = add_query_arg( 'portal_tab', 'info', $portal_url );
$invoices_tab_url = add_query_arg( 'portal_tab', 'invoices', $portal_url );

/**
 * Render clean inline SVG icons for the client portal.
 *
 * @param string $name Icon identifier.
 * @param int    $size Pixel dimension.
 * @return string
 */
$vpdl_portal_svg = static function ( $name, $size = 15 ) {
	$size = absint( $size );
	$map  = array(
		'eye'      => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
		'pdf'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M12 11v6"/><path d="m9.5 14.5 2.5 2.5 2.5-2.5"/>',
		'receipt'  => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1-2-1z"/><line x1="8" y1="7" x2="16" y2="7"/><line x1="8" y1="11" x2="16" y2="11"/><line x1="8" y1="15" x2="13" y2="15"/>',
		'printer'  => '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
		'close'    => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'user'     => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'invoice'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/>',
		'lock'     => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'bank'     => '<line x1="3" y1="22" x2="21" y2="22"/><line x1="6" y1="18" x2="6" y2="11"/><line x1="10" y1="18" x2="10" y2="11"/><line x1="14" y1="18" x2="14" y2="11"/><line x1="18" y1="18" x2="18" y2="11"/><polygon points="12 2 2 7 22 7 12 2"/>',
		'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
		'arrow_up' => '<line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>',
	);

	$path = $map[ $name ] ?? '<circle cx="12" cy="12" r="9"/>';

	return sprintf(
		'<svg viewBox="0 0 24 24" width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" style="flex-shrink:0;display:inline-block;vertical-align:middle;">%2$s</svg>',
		$size,
		$path
	);
};

/**
 * Resolve dynamic company & remittance settings from Pulse/WP options.
 *
 * @return array
 */
$vpdl_get_dynamic_pulse_settings = static function () {
	$biz_name = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
	$tagline  = (string) get_option( 'vpdl_company_tag', 'Offers Project Management, Civil and Structural Engineering, Planning and Survey Services' );
	$address  = (string) get_option( 'vpdl_address', 'ESL Office 256B, 182-184 High Street North, London, England, E6 2JA' );
	$phone    = (string) get_option( 'vpdl_phone', '+44 3333 445 807' );
	$email    = (string) get_option( 'vpdl_email', 'vpdl.uk@gmail.com' );
	$reg_no   = (string) get_option( 'vpdl_reg_no', '08456916' );
	$vat_no   = (string) get_option( 'vpdl_vat_number', 'GB 123 4567 89' );

	$logo_url = (string) get_option( 'vpdl_logo_url', '' );
	if ( '' === $logo_url && function_exists( 'vpdl_get_company_logo_url' ) ) {
		$logo_url = (string) vpdl_get_company_logo_url();
	}
	if ( '' === $logo_url && function_exists( 'get_site_icon_url' ) ) {
		$logo_url = (string) get_site_icon_url( 128 );
	}

	return array(
		'business_name'    => '' !== $biz_name ? $biz_name : 'VOLUME PLANNING AND DEVELOPMENTS LIMITED',
		'tagline'          => '' !== $tagline ? $tagline : 'Offers Project Management, Civil and Structural Engineering, Planning and Survey Services',
		'address'          => '' !== $address ? $address : 'ESL Office 256B, 182-184 High Street North, London, England, E6 2JA',
		'phone'            => '' !== $phone ? $phone : '+44 3333 445 807',
		'email'            => '' !== $email ? $email : 'vpdl.uk@gmail.com',
		'reg_no'           => '' !== $reg_no ? $reg_no : '08456916',
		'vat_number'       => '' !== $vat_no ? $vat_no : 'GB 123 4567 89',
		'logo_url'         => $logo_url,
		'currency'         => (string) get_option( 'vpdl_currency', '£' ),
		'bank_name'        => (string) get_option( 'vpdl_bank_name', '' ),
		'bank_acc_name'    => (string) get_option( 'vpdl_bank_account_name', '' ),
		'bank_acc_no'      => (string) get_option( 'vpdl_bank_account_no', '' ),
		'bank_sort_code'   => (string) get_option( 'vpdl_bank_sort_code', '' ),
		'bank_iban'        => (string) get_option( 'vpdl_bank_iban', '' ),
		'bank_swift'       => (string) get_option( 'vpdl_bank_swift', '' ),
		'quote_calc_page'  => (string) get_option( 'vpdl_quote_calculator_url', home_url( '/quote-calculator' ) ),
		'contact_page_url' => (string) get_option( 'vpdl_contact_page_url', home_url( '/contact' ) ),
	);
};

/**
 * Normalize a Pulse invoice record into a clean portal item array.
 *
 * @param array  $inv_data     Raw invoice data from Pulse.
 * @param string $default_curr Fallback currency symbol.
 * @param string $fallback_cli Fallback client name.
 * @return array
 */
$vpdl_format_pulse_invoice = static function ( array $inv_data, $default_curr, $fallback_cli ) {
	$decoded_items = array();
	if ( ! empty( $inv_data['items'] ) && is_array( $inv_data['items'] ) ) {
		$decoded_items = $inv_data['items'];
	} elseif ( ! empty( $inv_data['items_json'] ) ) {
		$tmp = json_decode( (string) $inv_data['items_json'], true );
		if ( is_array( $tmp ) ) {
			$decoded_items = $tmp;
		}
	}

	$clean_items  = array();
	$scheme_names = array();

	foreach ( $decoded_items as $it ) {
		if ( ! is_array( $it ) ) {
			continue;
		}
		$desc = (string) ( $it['description'] ?? ( $it['desc'] ?? '' ) );
		$qty  = (float) ( $it['quantity'] ?? ( $it['qty'] ?? 1 ) );
		$up   = (float) ( $it['unit_price'] ?? ( $it['price'] ?? 0 ) );
		$tot  = isset( $it['total'] ) ? (float) $it['total'] : ( $qty * $up );

		if ( '' !== $desc ) {
			$scheme_names[] = $desc;
		}
		$clean_items[] = array(
			'description' => '' !== $desc ? $desc : __( 'Consultancy Service', 'vpdl-theme' ),
			'quantity'    => $qty,
			'unit_price'  => $up,
			'total'       => $tot,
		);
	}

	$curr       = ! empty( $inv_data['currency'] ) ? (string) $inv_data['currency'] : $default_curr;
	$amount_num = isset( $inv_data['amount_num'] ) ? (float) $inv_data['amount_num'] : (float) ( $inv_data['grand_total'] ?? 0 );
	$token      = (string) ( $inv_data['access_token'] ?? ( $inv_data['token'] ?? '' ) );

	$pdf_url = ! empty( $inv_data['pdf_url'] )
		? (string) $inv_data['pdf_url']
		: ( '' !== $token
			? add_query_arg(
				array(
					'vpdl_view'    => 'invoice',
					'token'        => rawurlencode( $token ),
					'autodownload' => '1',
				),
				home_url( '/' )
			)
			: '' );

	$view_url = ! empty( $inv_data['view_url'] )
		? (string) $inv_data['view_url']
		: ( '' !== $token
			? add_query_arg(
				array(
					'vpdl_view' => 'invoice',
					'token'     => rawurlencode( $token ),
				),
				home_url( '/' )
			)
			: '' );

	$rec_token   = (string) ( $inv_data['receipt_token'] ?? '' );
	$receipt_url = ! empty( $inv_data['receipt_url'] )
		? (string) $inv_data['receipt_url']
		: ( '' !== $rec_token
			? add_query_arg(
				array(
					'vpdl_view'    => 'receipt',
					'token'        => rawurlencode( $rec_token ),
					'autodownload' => '1',
				),
				home_url( '/' )
			)
			: '' );

	$scheme_label = ! empty( $inv_data['scheme'] )
		? (string) $inv_data['scheme']
		: ( ! empty( $scheme_names )
			? implode( ', ', array_slice( $scheme_names, 0, 2 ) )
			: ( ! empty( $inv_data['site_address'] ) ? (string) $inv_data['site_address'] : __( 'Engineering & Planning Services', 'vpdl-theme' ) ) );

	$date_label = ! empty( $inv_data['date'] )
		? (string) $inv_data['date']
		: ( ! empty( $inv_data['created_at'] ) ? substr( (string) $inv_data['created_at'], 0, 10 ) : '' );

	$status_label = (string) ( $inv_data['status'] ?? ( $inv_data['payment_status'] ?? 'Unpaid' ) );
	$client_label = (string) ( $inv_data['client_name'] ?? ( $inv_data['customer_name'] ?? $fallback_cli ) );

	return array(
		'id'           => (int) ( $inv_data['id'] ?? 0 ),
		'number'       => (string) ( $inv_data['number'] ?? ( $inv_data['invoice_number'] ?? '' ) ),
		'scheme'       => $scheme_label,
		'date'         => $date_label,
		'currency'     => $curr,
		'subtotal'     => (float) ( $inv_data['subtotal'] ?? 0 ),
		'vat_amount'   => (float) ( $inv_data['vat_amount'] ?? 0 ),
		'amount_num'   => $amount_num,
		'amount_text'  => ! empty( $inv_data['amount_text'] ) ? (string) $inv_data['amount_text'] : ( $curr . number_format_i18n( $amount_num, 2 ) ),
		'status'       => $status_label,
		'client_name'  => $client_label,
		'site_address' => (string) ( $inv_data['site_address'] ?? '' ),
		'postcode'     => (string) ( $inv_data['postcode'] ?? '' ),
		'items'        => $clean_items,
		'pdf_url'      => $pdf_url,
		'view_url'     => $view_url,
		'receipt_url'  => $receipt_url,
		'receipt_num'  => (string) ( $inv_data['receipt_number'] ?? ( $inv_data['receipt_num'] ?? '' ) ),
	);
};

/**
 * Load client invoices directly from Pulse DB tables or Pulse REST endpoint.
 *
 * @param WP_User  $user         Current logged-in user.
 * @param string   $default_curr Fallback currency symbol.
 * @param callable $formatter    Row formatter callback.
 * @return array
 */
$vpdl_load_invoices_from_pulse = static function ( WP_User $user, $default_curr, callable $formatter ) {
	$fallback_client = $user->display_name ? $user->display_name : $user->user_email;
	$rows_out        = array();
	$seen_keys       = array();

	$add_row = static function ( array $raw ) use ( &$rows_out, &$seen_keys, $default_curr, $fallback_client, $formatter ) {
		$formatted = $formatter( $raw, $default_curr, $fallback_client );
		$key       = '' !== $formatted['number'] ? $formatted['number'] : (string) $formatted['id'];
		if ( '' !== $key && isset( $seen_keys[ $key ] ) ) {
			return;
		}
		if ( '' !== $key ) {
			$seen_keys[ $key ] = true;
		}
		$rows_out[] = $formatted;
	};

	global $wpdb;
	if ( isset( $wpdb ) && is_object( $wpdb ) ) {
		$t_inv      = $wpdb->prefix . 'vpdl_invoices';
		$t_cust     = $wpdb->prefix . 'vpdl_customers';
		$t_receipts = $wpdb->prefix . 'vpdl_receipts';

		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$table_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t_inv ) );
		if ( $table_exists === $t_inv ) {
			$cust_table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t_cust ) ) === $t_cust );
			$rec_table_exists  = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t_receipts ) ) === $t_receipts );

			$select_cols = 'i.*';
			$joins       = '';
			if ( $cust_table_exists ) {
				$select_cols .= ', c.name AS customer_name, c.email AS customer_email, c.site_address, c.postcode';
				$joins       .= " LEFT JOIN {$t_cust} c ON i.customer_id = c.id ";
			}
			if ( $rec_table_exists ) {
				$select_cols .= ', r.receipt_number, r.access_token AS receipt_token';
				$joins       .= " LEFT JOIN {$t_receipts} r ON r.invoice_id = i.id ";
			}

			$where_clauses = array();
			$where_params  = array();

			if ( $cust_table_exists && ! empty( $user->user_email ) ) {
				$where_clauses[] = 'LOWER(c.email) = LOWER(%s)';
				$where_params[]  = $user->user_email;
			}

			$linked_cust_id = (int) get_user_meta( $user->ID, 'vpdl_customer_id', true );
			if ( $linked_cust_id > 0 ) {
				$where_clauses[] = 'i.customer_id = %d';
				$where_params[]  = $linked_cust_id;
			}

			if ( current_user_can( 'manage_options' ) || ! empty( $where_clauses ) ) {
				$sql = "SELECT {$select_cols} FROM {$t_inv} i {$joins}";
				if ( ! empty( $where_clauses ) && ! current_user_can( 'manage_options' ) ) {
					$sql .= ' WHERE (' . implode( ' OR ', $where_clauses ) . ')';
				}
				$sql .= ' ORDER BY i.id DESC LIMIT 100';

				$db_invoices = ! empty( $where_params ) && ! current_user_can( 'manage_options' )
					? $wpdb->get_results( $wpdb->prepare( $sql, $where_params ) )
					: $wpdb->get_results( $sql );

				if ( is_array( $db_invoices ) ) {
					foreach ( $db_invoices as $inv ) {
						$add_row( (array) $inv );
					}
				}
			}
		}
		// phpcs:enable
	}

	$pulse_base_url = defined( 'VPDL_PULSE_API_URL' ) && VPDL_PULSE_API_URL
		? untrailingslashit( (string) VPDL_PULSE_API_URL )
		: ( defined( 'VPDL_PULSE_SITE_URL' ) && VPDL_PULSE_SITE_URL
			? untrailingslashit( (string) VPDL_PULSE_SITE_URL )
			: ( defined( 'VPDL_PLANNING_SITE_URL' ) && VPDL_PLANNING_SITE_URL ? untrailingslashit( (string) VPDL_PLANNING_SITE_URL ) : '' ) );
	$pulse_api_key  = defined( 'VPDL_SHARED_API_KEY' ) ? (string) VPDL_SHARED_API_KEY : '';

	if ( '' !== $pulse_base_url && '' !== $pulse_api_key ) {
		$api_url = add_query_arg(
			array(
				'resource' => 'invoices',
				'limit'    => 100,
			),
			$pulse_base_url . '/wp-json/pulse/v1/pulse-data'
		);

		$resp = wp_remote_get(
			$api_url,
			array(
				'timeout' => 10,
				'headers' => array(
					'X-VPDL-API-Key' => $pulse_api_key,
					'Accept'         => 'application/json',
				),
			)
		);

		if ( ! is_wp_error( $resp ) && wp_remote_retrieve_response_code( $resp ) >= 200 && wp_remote_retrieve_response_code( $resp ) < 300 ) {
			$body = json_decode( wp_remote_retrieve_body( $resp ), true );
			$curr = ! empty( $body['currency'] ) ? (string) $body['currency'] : $default_curr;
			if ( ! empty( $body['invoices'] ) && is_array( $body['invoices'] ) ) {
				foreach ( $body['invoices'] as $remote_inv ) {
					if ( ! is_array( $remote_inv ) ) {
						continue;
					}
					if ( ! current_user_can( 'manage_options' ) && function_exists( 'vpdl_invoice_matches_client_user' ) && ! vpdl_invoice_matches_client_user( $remote_inv, $user ) ) {
						continue;
					}
					$remote_inv['currency'] = $curr;
					$add_row( $remote_inv );
				}
			}
		}
	}

	return $rows_out;
};

$pulse_cfg  = $vpdl_get_dynamic_pulse_settings();
$auth_state = array(
	'type'       => '',
	'message'    => '',
	'active_tab' => ( isset( $_GET['mode'] ) && 'register' === sanitize_key( wp_unslash( $_GET['mode'] ) ) ) ? 'register' : 'login',
);

$vpdl_process_portal_auth = static function ( $action, array $input ) use ( $portal_url ) {
	if ( 'login' === $action ) {
		$user_login = isset( $input['log'] ) ? sanitize_text_field( wp_unslash( $input['log'] ) ) : '';
		$password   = isset( $input['pwd'] ) ? (string) wp_unslash( $input['pwd'] ) : '';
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
		$pass_one  = isset( $input['client_password'] ) ? (string) wp_unslash( $input['client_password'] ) : '';
		$pass_two  = isset( $input['client_password_confirm'] ) ? (string) wp_unslash( $input['client_password_confirm'] ) : '';

		if ( ! is_email( $email ) ) {
			return array(
				'ok'       => false,
				'message'  => __( 'Please enter a valid email address.', 'vpdl-theme' ),
				'redirect' => '',
			);
		}

		if ( strlen( $pass_one ) < 8 ) {
			return array(
				'ok'       => false,
				'message'  => __( 'Password must be at least 8 characters long.', 'vpdl-theme' ),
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

		if ( function_exists( 'vpdl_theme_activate_roles' ) ) {
			vpdl_theme_activate_roles();
		}

		$email_parts   = explode( '@', $email );
		$base_username = sanitize_user( $email_parts[0], true );
		if ( '' === $base_username ) {
			$base_username = 'client';
		}
		$username = $base_username;
		$suffix   = 1;
		while ( username_exists( $username ) ) {
			$username = $base_username . $suffix;
			++$suffix;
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

if ( ! is_user_logged_in() && isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] ) {
	$portal_action = isset( $_POST['vpdl_portal_action'] ) ? sanitize_key( wp_unslash( $_POST['vpdl_portal_action'] ) ) : '';
	if ( in_array( $portal_action, array( 'login', 'register' ), true ) ) {
		$auth_state['active_tab'] = $portal_action;
		$nonce_val                = isset( $_POST['vpdl_portal_auth_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['vpdl_portal_auth_nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce_val, 'vpdl_portal_auth_form' ) ) {
			$auth_state['type']    = 'error';
			$auth_state['message'] = __( 'Security verification failed. Please refresh the page and try again.', 'vpdl-theme' );
		} else {
			$res = $vpdl_process_portal_auth( $portal_action, $_POST );
			if ( $res['ok'] && ! empty( $res['redirect'] ) ) {
				wp_safe_redirect( wp_validate_redirect( $res['redirect'], $portal_url ) );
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

$invoices       = array();
$total_invoiced = 0.0;
$total_paid     = 0.0;
$total_pending  = 0.0;
$primary_curr   = $pulse_cfg['currency'];

if ( is_user_logged_in() && $current_user ) {
	$invoices = $vpdl_load_invoices_from_pulse( $current_user, $pulse_cfg['currency'], $vpdl_format_pulse_invoice );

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

$has_bank_details = ( '' !== $pulse_cfg['bank_name'] || '' !== $pulse_cfg['bank_acc_no'] || '' !== $pulse_cfg['bank_sort_code'] || '' !== $pulse_cfg['bank_iban'] );

get_header();
?>

<?php if ( is_user_logged_in() && 'invoices' === $active_portal_tab ) : ?>
	<script defer src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script defer src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<?php endif; ?>

<style>
	.vpdl-portal-page-wrapper .vpdl-portal-auth-shell,
	.vpdl-portal-page-wrapper .vpdl-portal-auth-card,
	.vpdl-portal-page-wrapper .vpdl-portal-form,
	.vpdl-portal-page-wrapper .vpdl-portal-dashboard {
		opacity: 1 !important;
		visibility: visible !important;
	}
	.vpdl-portal-page-wrapper .vpdl-is-hidden {
		display: none !important;
	}
	.vpdl-portal-subcard {
		margin-top: 22px;
		padding-top: 22px;
		border-top: 1px solid var(--vpdl-border, rgba(148, 163, 184, 0.25));
	}
	.vpdl-portal-subcard-head {
		display: flex;
		justify-content: space-between;
		align-items: center;
		flex-wrap: wrap;
		gap: 10px;
		margin-bottom: 14px;
	}
	.vpdl-portal-subcard-head h4 {
		margin: 0;
		font-size: 16px;
		font-weight: 700;
	}
	.vpdl-portal-pwd-grid {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 14px;
	}
	@media (max-width: 820px) {
		.vpdl-portal-pwd-grid { grid-template-columns: 1fr; }
	}
	.vpdl-portal-action-group {
		display: inline-flex;
		align-items: center;
		gap: 7px;
		flex-wrap: wrap;
	}
	.vpdl-portal-view-btn {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 7px 12px;
		border-radius: 8px;
		border: 1px solid rgba(15, 23, 42, 0.16);
		background: #ffffff;
		color: #0f172a;
		text-decoration: none;
		font-size: 12.5px;
		font-weight: 600;
		cursor: pointer;
		transition: all 0.15s ease;
	}
	.vpdl-portal-view-btn:hover {
		border-color: #0284c7;
		background: #f0f9ff;
		color: #0284c7;
	}
	.vpdl-portal-pdf-btn {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 7px 13px;
		border-radius: 8px;
		border: 1px solid #0284c7;
		background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
		color: #ffffff;
		text-decoration: none;
		font-size: 12px;
		font-weight: 700;
		cursor: pointer;
		transition: all 0.15s ease;
	}
	.vpdl-portal-pdf-btn:hover {
		filter: brightness(1.06);
		color: #ffffff;
	}
	.vpdl-portal-receipt-btn {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 7px 12px;
		border-radius: 8px;
		border: 1px solid rgba(16, 185, 129, 0.35);
		background: rgba(16, 185, 129, 0.1);
		color: #047857;
		text-decoration: none;
		font-size: 12px;
		font-weight: 700;
		cursor: pointer;
		transition: all 0.15s ease;
	}
	.vpdl-portal-receipt-btn:hover {
		background: rgba(16, 185, 129, 0.18);
	}
	.vpdl-portal-modal-backdrop {
		position: fixed;
		inset: 0;
		background: rgba(15, 23, 42, 0.68);
		backdrop-filter: blur(4px);
		z-index: 9999;
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 20px;
	}
	.vpdl-portal-modal-box {
		width: 100%;
		max-width: 740px;
		max-height: 90vh;
		overflow-y: auto;
		background: #ffffff;
		color: #0f172a;
		border-radius: 16px;
		padding: 26px 28px;
		border: 1px solid #e2e8f0;
		box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.4);
	}
	.vpdl-portal-modal-header {
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 14px;
		padding-bottom: 16px;
		border-bottom: 2px solid #0284c7;
		margin-bottom: 20px;
	}
	.vpdl-portal-modal-brand {
		display: flex;
		align-items: flex-start;
		gap: 12px;
	}
	.vpdl-portal-modal-logo {
		max-height: 46px;
		max-width: 125px;
		width: auto;
		object-fit: contain;
	}
	.vpdl-portal-modal-close {
		background: #f1f5f9;
		border: 1px solid #e2e8f0;
		width: 36px;
		height: 36px;
		border-radius: 9px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		cursor: pointer;
		color: #334155;
		flex-shrink: 0;
	}
	.vpdl-portal-modal-close:hover {
		background: #e2e8f0;
		color: #0f172a;
	}
	.vpdl-portal-modal-meta {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 14px;
		background: #f8fafc;
		border: 1px solid #e2e8f0;
		padding: 15px 16px;
		border-radius: 10px;
		margin-bottom: 20px;
		font-size: 13px;
		line-height: 1.55;
	}
	@media (max-width: 600px) {
		.vpdl-portal-modal-meta { grid-template-columns: 1fr; }
	}
	.vpdl-portal-modal-table-wrap {
		border: 1px solid #e2e8f0;
		border-radius: 10px;
		overflow: hidden;
		margin-bottom: 18px;
	}
	.vpdl-portal-modal-table {
		width: 100%;
		border-collapse: collapse;
		font-size: 13px;
	}
	.vpdl-portal-modal-table thead th {
		background: #0f172a;
		color: #ffffff;
		padding: 10px 12px;
		font-size: 11px;
		text-transform: uppercase;
		letter-spacing: 0.4px;
		text-align: left;
	}
	.vpdl-portal-modal-table tbody td {
		padding: 10px 12px;
		border-bottom: 1px solid #e2e8f0;
	}
	.vpdl-portal-modal-totals {
		margin-left: auto;
		max-width: 300px;
		background: #f8fafc;
		border: 1px solid #e2e8f0;
		border-radius: 10px;
		padding: 12px 16px;
		font-size: 13.5px;
	}
	.vpdl-portal-modal-total-line {
		display: flex;
		justify-content: space-between;
		padding: 5px 0;
	}
	.vpdl-portal-modal-grand {
		border-top: 2px solid #0284c7;
		margin-top: 6px;
		padding-top: 8px;
		font-size: 15px;
		font-weight: 800;
		color: #0284c7;
	}
	.vpdl-portal-modal-bank {
		margin-top: 16px;
		padding: 12px 14px;
		border-radius: 10px;
		border: 1px dashed #cbd5e1;
		background: #f8fafc;
		font-size: 12px;
		color: #475569;
		line-height: 1.55;
	}
</style>

<main id="vpdl-primary" class="vpdl-portal-page-wrapper">
	<div class="vpdl-portal-top-backdrop">
		<div class="vpdl-blueprint-grid-overlay" aria-hidden="true"></div>

		<div class="vpdl-breadcrumb-section">
			<div class="vpdl-container vpdl-breadcrumb-container">
				<nav class="vpdl-breadcrumb-glass" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vpdl-theme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
							<polyline points="9 22 9 12 15 12 15 22"></polyline>
						</svg>
						<?php esc_html_e( 'Practice', 'vpdl-theme' ); ?>
					</a>
					<span class="vpdl-separator" aria-hidden="true">/</span>
					<span class="vpdl-current" aria-current="page">
						<?php echo is_user_logged_in() ? esc_html__( 'My Account', 'vpdl-theme' ) : esc_html__( 'Client Portal', 'vpdl-theme' ); ?>
					</span>
				</nav>
			</div>
		</div>

		<section class="vpdl-portal-hero vpdl-centered-hero" id="vpdl-portal-hero">
			<div class="vpdl-container vpdl-hero-container" data-reveal>
				<div class="vpdl-hero-kicker-pill">
					<span class="vpdl-kicker-dot" aria-hidden="true"></span>
					<span>
						<?php
						printf(
							/* translators: %s: dynamic business name */
							esc_html__( '%s · Account & Billing Desk', 'vpdl-theme' ),
							esc_html( $pulse_cfg['business_name'] )
						);
						?>
					</span>
				</div>
				<?php if ( ! is_user_logged_in() ) : ?>
					<h1>
						<?php
						echo wp_kses(
							__( 'CLIENT <span class="vpdl-highlight-brand">PORTAL.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="vpdl-hero-lead"><?php esc_html_e( 'Sign in to your account to view your client information and invoices, or create a new client account in seconds.', 'vpdl-theme' ); ?></p>
				<?php else : ?>
					<h1>
						<?php
						echo wp_kses(
							__( 'MY <span class="vpdl-highlight-brand">ACCOUNT.</span>', 'vpdl-theme' ),
							array( 'span' => array( 'class' => array() ) )
						);
						?>
					</h1>
					<p class="vpdl-hero-lead"><?php esc_html_e( 'Navigate between your account details and live Pulse invoices & PDFs.', 'vpdl-theme' ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<section class="vpdl-container vpdl-portal-section" id="vpdl-portal-main">
		<div
			id="vpdlPortalGlobalAlert"
			class="vpdl-portal-alert <?php echo ! empty( $auth_state['message'] ) ? ( 'error' === $auth_state['type'] ? 'vpdl-is-error' : 'vpdl-is-success' ) : 'vpdl-is-hidden'; ?>"
			role="status"
			aria-live="polite"
		><?php echo esc_html( $auth_state['message'] ); ?></div>

		<?php if ( ! is_user_logged_in() ) : ?>
			<div class="vpdl-portal-auth-shell" data-reveal>
				<aside class="vpdl-portal-auth-aside">
					<div>
						<span class="vpdl-mono-tag vpdl-mono-tag-dark-glass vpdl-mb-12"><?php esc_html_e( 'Account Access', 'vpdl-theme' ); ?></span>
						<h2><?php esc_html_e( 'STREAMLINED CLIENT ACCESS.', 'vpdl-theme' ); ?></h2>
						<p>
							<?php
							printf(
								/* translators: %s: dynamic business name */
								esc_html__( 'Access your client profile, inspect your live invoices & PDFs, and stay connected with %s.', 'vpdl-theme' ),
								esc_html( $pulse_cfg['business_name'] )
							);
							?>
						</p>
					</div>

					<ul class="vpdl-portal-aside-features">
						<li>
							<span class="vpdl-portal-check" aria-hidden="true">✓</span>
							<span><?php esc_html_e( 'Instant access to live invoices, PDFs & payment status', 'vpdl-theme' ); ?></span>
						</li>
						<li>
							<span class="vpdl-portal-check" aria-hidden="true">✓</span>
							<span><?php esc_html_e( 'Clean client profile & password management', 'vpdl-theme' ); ?></span>
						</li>
						<li>
							<span class="vpdl-portal-check" aria-hidden="true">✓</span>
							<span><?php esc_html_e( 'Quick account creation with email & password', 'vpdl-theme' ); ?></span>
						</li>
					</ul>

					<?php if ( '' !== $pulse_cfg['phone'] ) : ?>
						<div class="vpdl-portal-aside-foot">
							<small><?php esc_html_e( 'Direct Practice Desk', 'vpdl-theme' ); ?></small>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $pulse_cfg['phone'] ) ); ?>">
								<?php echo esc_html( $pulse_cfg['phone'] ); ?>
							</a>
						</div>
					<?php endif; ?>
				</aside>

				<div class="vpdl-portal-auth-card">
					<div class="vpdl-portal-mode-switch" role="tablist" aria-label="<?php esc_attr_e( 'Account login or registration', 'vpdl-theme' ); ?>">
						<button
							type="button"
							class="vpdl-portal-switch-btn <?php echo ! $is_register_tab ? 'vpdl-is-active' : ''; ?>"
							id="vpdlShowLoginFormBtn"
							role="tab"
							aria-selected="<?php echo ! $is_register_tab ? 'true' : 'false'; ?>"
						>
							<?php esc_html_e( 'Log In', 'vpdl-theme' ); ?>
						</button>
						<button
							type="button"
							class="vpdl-portal-switch-btn <?php echo $is_register_tab ? 'vpdl-is-active' : ''; ?>"
							id="vpdlShowRegisterFormBtn"
							role="tab"
							aria-selected="<?php echo $is_register_tab ? 'true' : 'false'; ?>"
						>
							<?php esc_html_e( 'Create Account', 'vpdl-theme' ); ?>
						</button>
					</div>

					<div class="vpdl-portal-auth-head">
						<h2 id="vpdlPortalAuthTitle">
							<?php echo $is_register_tab ? esc_html__( 'Create Your Client Account', 'vpdl-theme' ) : esc_html__( 'Sign In to Your Account', 'vpdl-theme' ); ?>
						</h2>
						<p id="vpdlPortalAuthDesc">
							<?php echo $is_register_tab ? esc_html__( 'Enter your email, password, and re-type your password to create your account.', 'vpdl-theme' ) : esc_html__( 'Enter your credentials to access My Account and your invoices.', 'vpdl-theme' ); ?>
						</p>
					</div>

					<form
						method="POST"
						action="<?php echo esc_url( $portal_url ); ?>"
						id="vpdlClientLoginForm"
						class="vpdl-portal-form <?php echo $is_register_tab ? 'vpdl-is-hidden' : ''; ?>"
						novalidate
					>
						<?php wp_nonce_field( 'vpdl_portal_auth_form', 'vpdl_portal_auth_nonce' ); ?>
						<input type="hidden" name="vpdl_portal_action" value="login">

						<div class="vpdl-portal-field">
							<label class="vpdl-form-label" for="vpdlPortalLoginUser">
								<?php esc_html_e( 'Email or Username', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span>
							</label>
							<input
								class="vpdl-form-control"
								type="text"
								id="vpdlPortalLoginUser"
								name="log"
								required
								autocomplete="username"
								placeholder="<?php esc_attr_e( 'name@example.com', 'vpdl-theme' ); ?>"
							>
						</div>

						<div class="vpdl-portal-field">
							<label class="vpdl-form-label" for="vpdlPortalLoginPass">
								<?php esc_html_e( 'Password', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span>
							</label>
							<div class="vpdl-portal-pass-wrap">
								<input
									class="vpdl-form-control vpdl-portal-pass-input"
									type="password"
									id="vpdlPortalLoginPass"
									name="pwd"
									required
									autocomplete="current-password"
									placeholder="••••••••"
								>
								<button type="button" class="vpdl-portal-pass-toggle" data-target="vpdlPortalLoginPass" aria-label="<?php esc_attr_e( 'Toggle password visibility', 'vpdl-theme' ); ?>">
									<?php esc_html_e( 'Show', 'vpdl-theme' ); ?>
								</button>
							</div>
						</div>

						<div class="vpdl-portal-remember-row">
							<label class="vpdl-portal-checkbox-label">
								<input type="checkbox" name="rememberme" value="forever">
								<span><?php esc_html_e( 'Keep me signed in', 'vpdl-theme' ); ?></span>
							</label>
							<a href="<?php echo esc_url( wp_lostpassword_url( $portal_url ) ); ?>" class="vpdl-portal-inline-link">
								<?php esc_html_e( 'Forgot password?', 'vpdl-theme' ); ?>
							</a>
						</div>

						<button type="submit" class="vpdl-btn-brand-submit vpdl-w-100 vpdl-mt-14">
							<span><?php esc_html_e( 'Log In to My Account', 'vpdl-theme' ); ?></span>
							<?php echo $vpdl_portal_svg( 'arrow_up', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>

						<div class="vpdl-portal-switch-footer">
							<span><?php esc_html_e( 'Don’t have an account yet?', 'vpdl-theme' ); ?></span>
							<button type="button" class="vpdl-portal-link-btn" id="vpdlInlineSwitchToRegister">
								<?php esc_html_e( 'Create an Account', 'vpdl-theme' ); ?> →
							</button>
						</div>
					</form>

					<form
						method="POST"
						action="<?php echo esc_url( $portal_url ); ?>"
						id="vpdlClientRegisterForm"
						class="vpdl-portal-form <?php echo ! $is_register_tab ? 'vpdl-is-hidden' : ''; ?>"
						novalidate
					>
						<?php wp_nonce_field( 'vpdl_portal_auth_form', 'vpdl_portal_auth_nonce' ); ?>
						<input type="hidden" name="vpdl_portal_action" value="register">

						<div class="vpdl-portal-field">
							<label class="vpdl-form-label" for="vpdlPortalRegName">
								<?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?>
							</label>
							<input
								class="vpdl-form-control"
								type="text"
								id="vpdlPortalRegName"
								name="client_name"
								autocomplete="name"
								placeholder="<?php esc_attr_e( 'Your full name', 'vpdl-theme' ); ?>"
							>
						</div>

						<div class="vpdl-portal-field">
							<label class="vpdl-form-label" for="vpdlPortalRegEmail">
								<?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span>
							</label>
							<input
								class="vpdl-form-control"
								type="email"
								id="vpdlPortalRegEmail"
								name="client_email"
								required
								autocomplete="email"
								placeholder="<?php esc_attr_e( 'client@example.com', 'vpdl-theme' ); ?>"
							>
						</div>

						<div class="vpdl-portal-field">
							<label class="vpdl-form-label" for="vpdlPortalRegPass">
								<?php esc_html_e( 'Password', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span>
							</label>
							<div class="vpdl-portal-pass-wrap">
								<input
									class="vpdl-form-control vpdl-portal-pass-input"
									type="password"
									id="vpdlPortalRegPass"
									name="client_password"
									required
									minlength="8"
									autocomplete="new-password"
									placeholder="<?php esc_attr_e( 'Minimum 8 characters', 'vpdl-theme' ); ?>"
								>
								<button type="button" class="vpdl-portal-pass-toggle" data-target="vpdlPortalRegPass" aria-label="<?php esc_attr_e( 'Toggle password visibility', 'vpdl-theme' ); ?>">
									<?php esc_html_e( 'Show', 'vpdl-theme' ); ?>
								</button>
							</div>
						</div>

						<div class="vpdl-portal-field">
							<label class="vpdl-form-label" for="vpdlPortalRegPassConfirm">
								<?php esc_html_e( 'Re-type Password', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span>
							</label>
							<div class="vpdl-portal-pass-wrap">
								<input
									class="vpdl-form-control vpdl-portal-pass-input"
									type="password"
									id="vpdlPortalRegPassConfirm"
									name="client_password_confirm"
									required
									minlength="8"
									autocomplete="new-password"
									placeholder="<?php esc_attr_e( 'Re-enter your password', 'vpdl-theme' ); ?>"
								>
								<button type="button" class="vpdl-portal-pass-toggle" data-target="vpdlPortalRegPassConfirm" aria-label="<?php esc_attr_e( 'Toggle password visibility', 'vpdl-theme' ); ?>">
									<?php esc_html_e( 'Show', 'vpdl-theme' ); ?>
								</button>
							</div>
						</div>

						<div id="vpdlPortalClientFormError" class="vpdl-portal-inline-error vpdl-is-hidden" role="alert"></div>

						<button type="submit" class="vpdl-btn-brand-submit vpdl-w-100 vpdl-mt-14">
							<span><?php esc_html_e( 'Create Client Account', 'vpdl-theme' ); ?></span>
							<?php echo $vpdl_portal_svg( 'arrow_up', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>

						<div class="vpdl-portal-switch-footer">
							<span><?php esc_html_e( 'Already have an account?', 'vpdl-theme' ); ?></span>
							<button type="button" class="vpdl-portal-link-btn" id="vpdlInlineSwitchToLogin">
								<?php esc_html_e( 'Log In Instead', 'vpdl-theme' ); ?> →
							</button>
						</div>
					</form>
				</div>
			</div>

		<?php else : ?>
			<div class="vpdl-portal-dashboard" data-reveal>
				<div class="vpdl-portal-dash-banner">
					<div>
						<span class="vpdl-mono-tag vpdl-mb-8"><?php esc_html_e( 'My Account', 'vpdl-theme' ); ?></span>
						<h2>
							<?php
							printf(
								/* translators: %s: user display name or email */
								esc_html__( 'Welcome back, %s', 'vpdl-theme' ),
								esc_html( $current_user->display_name ? $current_user->display_name : $current_user->user_email )
							);
							?>
						</h2>
						<p class="vpdl-portal-dash-sub"><?php esc_html_e( 'Manage your account information & password, or open Invoices & PDFs to load live Pulse billing data.', 'vpdl-theme' ); ?></p>
					</div>
					<div class="vpdl-portal-dash-actions">
						<?php if ( '' !== $pulse_cfg['quote_calc_page'] ) : ?>
							<a href="<?php echo esc_url( $pulse_cfg['quote_calc_page'] ); ?>" class="vpdl-btn-calc-fast">
								<span><?php esc_html_e( 'New Estimate', 'vpdl-theme' ); ?></span>
								<?php echo $vpdl_portal_svg( 'arrow_up', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
						<a href="<?php echo esc_url( $logout_url ); ?>" class="vpdl-btn-ghost-dark">
							<?php echo $vpdl_portal_svg( 'logout', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Log Out', 'vpdl-theme' ); ?></span>
						</a>
					</div>
				</div>

				<div class="vpdl-portal-tabs-bar" aria-label="<?php esc_attr_e( 'My Account Sections', 'vpdl-theme' ); ?>">
					<a
						href="<?php echo esc_url( $info_tab_url ); ?>"
						class="vpdl-portal-dash-tab <?php echo 'info' === $active_portal_tab ? 'vpdl-is-active' : ''; ?>"
						style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;"
					>
						<?php echo $vpdl_portal_svg( 'user', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Account Information', 'vpdl-theme' ); ?></span>
					</a>
					<a
						href="<?php echo esc_url( $invoices_tab_url ); ?>"
						class="vpdl-portal-dash-tab <?php echo 'invoices' === $active_portal_tab ? 'vpdl-is-active' : ''; ?>"
						style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;"
					>
						<?php echo $vpdl_portal_svg( 'invoice', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Invoices & PDFs', 'vpdl-theme' ); ?></span>
						<span class="vpdl-portal-tab-badge"><?php echo esc_html( (string) count( $invoices ) ); ?></span>
					</a>
				</div>

				<?php if ( 'info' === $active_portal_tab ) : ?>
					<div class="vpdl-portal-tab-panel vpdl-is-active" id="vpdlPortalTabInfo">
						<article class="vpdl-portal-panel-card">
							<div class="vpdl-portal-panel-top">
								<h3 style="display:inline-flex;align-items:center;gap:8px;">
									<?php echo $vpdl_portal_svg( 'user', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php esc_html_e( 'Client Account Information', 'vpdl-theme' ); ?></span>
								</h3>
								<span class="vpdl-portal-verified-pill"><?php esc_html_e( 'Active Account', 'vpdl-theme' ); ?></span>
							</div>

							<div class="vpdl-portal-info-list">
								<div class="vpdl-portal-info-row">
									<span><?php esc_html_e( 'Full Name', 'vpdl-theme' ); ?></span>
									<strong><?php echo esc_html( $current_user->display_name ? $current_user->display_name : $current_user->user_login ); ?></strong>
								</div>
								<div class="vpdl-portal-info-row">
									<span><?php esc_html_e( 'Email Address', 'vpdl-theme' ); ?></span>
									<strong><?php echo esc_html( $current_user->user_email ); ?></strong>
								</div>
								<div class="vpdl-portal-info-row">
									<span><?php esc_html_e( 'Username', 'vpdl-theme' ); ?></span>
									<strong><?php echo esc_html( $current_user->user_login ); ?></strong>
								</div>
								<div class="vpdl-portal-info-row">
									<span><?php esc_html_e( 'Account Role', 'vpdl-theme' ); ?></span>
									<strong><?php echo esc_html( implode( ', ', $current_user->roles ) ); ?></strong>
								</div>
								<div class="vpdl-portal-info-row">
									<span><?php esc_html_e( 'Member Since', 'vpdl-theme' ); ?></span>
									<strong><?php echo esc_html( gmdate( 'd M Y', strtotime( $current_user->user_registered ) ) ); ?></strong>
								</div>
							</div>

							<div class="vpdl-portal-subcard">
								<div class="vpdl-portal-subcard-head">
									<div>
										<h4 style="display:inline-flex;align-items:center;gap:8px;">
											<?php echo $vpdl_portal_svg( 'lock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php esc_html_e( 'Update Password', 'vpdl-theme' ); ?></span>
										</h4>
										<p style="margin:4px 0 0 0; font-size:13px; opacity:0.78;">
											<?php esc_html_e( 'Change only your account password while keeping your profile details intact.', 'vpdl-theme' ); ?>
										</p>
									</div>
								</div>

								<form id="vpdlPasswordUpdateForm" novalidate>
									<div class="vpdl-portal-pwd-grid">
										<div class="vpdl-portal-field">
											<label class="vpdl-form-label" for="vpdlCurrentPass">
												<?php esc_html_e( 'Current Password', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span>
											</label>
											<div class="vpdl-portal-pass-wrap">
												<input type="password" id="vpdlCurrentPass" name="current_password" class="vpdl-form-control vpdl-portal-pass-input" required autocomplete="current-password">
												<button type="button" class="vpdl-portal-pass-toggle" data-target="vpdlCurrentPass"><?php esc_html_e( 'Show', 'vpdl-theme' ); ?></button>
											</div>
										</div>

										<div class="vpdl-portal-field">
											<label class="vpdl-form-label" for="vpdlNewPass">
												<?php esc_html_e( 'New Password', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span>
											</label>
											<div class="vpdl-portal-pass-wrap">
												<input type="password" id="vpdlNewPass" name="new_password" class="vpdl-form-control vpdl-portal-pass-input" required minlength="8" autocomplete="new-password" placeholder="<?php esc_attr_e( 'Min 8 characters', 'vpdl-theme' ); ?>">
												<button type="button" class="vpdl-portal-pass-toggle" data-target="vpdlNewPass"><?php esc_html_e( 'Show', 'vpdl-theme' ); ?></button>
											</div>
										</div>

										<div class="vpdl-portal-field">
											<label class="vpdl-form-label" for="vpdlConfirmPass">
												<?php esc_html_e( 'Confirm New Password', 'vpdl-theme' ); ?> <span class="vpdl-required-star">*</span>
											</label>
											<div class="vpdl-portal-pass-wrap">
												<input type="password" id="vpdlConfirmPass" name="confirm_password" class="vpdl-form-control vpdl-portal-pass-input" required minlength="8" autocomplete="new-password" placeholder="<?php esc_attr_e( 'Re-type new password', 'vpdl-theme' ); ?>">
												<button type="button" class="vpdl-portal-pass-toggle" data-target="vpdlConfirmPass"><?php esc_html_e( 'Show', 'vpdl-theme' ); ?></button>
											</div>
										</div>
									</div>

									<div style="margin-top:14px; display:flex; justify-content:flex-end;">
										<button type="submit" class="vpdl-btn-brand-submit" id="vpdlSavePasswordBtn">
											<?php echo $vpdl_portal_svg( 'lock', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php esc_html_e( 'Update Password', 'vpdl-theme' ); ?></span>
										</button>
									</div>
								</form>
							</div>

							<?php if ( '' !== $pulse_cfg['contact_page_url'] ) : ?>
								<div class="vpdl-portal-card-foot">
									<a href="<?php echo esc_url( $pulse_cfg['contact_page_url'] ); ?>" class="vpdl-portal-inline-link">
										<?php esc_html_e( 'Need help with your account or details? Contact our team →', 'vpdl-theme' ); ?>
									</a>
								</div>
							<?php endif; ?>
						</article>
					</div>
				<?php else : ?>
					<div class="vpdl-portal-tab-panel vpdl-is-active" id="vpdlPortalTabInvoices">
						<div class="vpdl-portal-metrics-grid">
							<div class="vpdl-portal-metric-card">
								<small><?php esc_html_e( 'Total Billed', 'vpdl-theme' ); ?></small>
								<strong><?php echo esc_html( $primary_curr . number_format_i18n( $total_invoiced, 2 ) ); ?></strong>
							</div>
							<div class="vpdl-portal-metric-card">
								<small><?php esc_html_e( 'Paid Invoices', 'vpdl-theme' ); ?></small>
								<strong class="vpdl-text-success-green"><?php echo esc_html( $primary_curr . number_format_i18n( $total_paid, 2 ) ); ?></strong>
							</div>
							<div class="vpdl-portal-metric-card">
								<small><?php esc_html_e( 'Balance Due', 'vpdl-theme' ); ?></small>
								<strong class="vpdl-text-brand-red"><?php echo esc_html( $primary_curr . number_format_i18n( $total_pending, 2 ) ); ?></strong>
							</div>
							<div class="vpdl-portal-metric-card">
								<small><?php esc_html_e( 'Total Invoices', 'vpdl-theme' ); ?></small>
								<strong><?php echo esc_html( (string) count( $invoices ) ); ?></strong>
							</div>
						</div>

						<?php if ( $has_bank_details ) : ?>
							<div class="vpdl-portal-panel-card" style="margin-bottom: 18px; padding: 16px 20px;">
								<div style="display:inline-flex;align-items:center;gap:7px;font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; color: #0284c7;">
									<?php echo $vpdl_portal_svg( 'bank', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php esc_html_e( 'Bank Remittance Details', 'vpdl-theme' ); ?></span>
								</div>
								<div style="display: flex; flex-wrap: wrap; gap: 16px; font-size: 13px;">
									<?php if ( '' !== $pulse_cfg['bank_acc_name'] ) : ?>
										<span><strong><?php esc_html_e( 'Account:', 'vpdl-theme' ); ?></strong> <?php echo esc_html( $pulse_cfg['bank_acc_name'] ); ?></span>
									<?php endif; ?>
									<?php if ( '' !== $pulse_cfg['bank_name'] ) : ?>
										<span><strong><?php esc_html_e( 'Bank:', 'vpdl-theme' ); ?></strong> <?php echo esc_html( $pulse_cfg['bank_name'] ); ?></span>
									<?php endif; ?>
									<?php if ( '' !== $pulse_cfg['bank_sort_code'] ) : ?>
										<span><strong><?php esc_html_e( 'Sort Code:', 'vpdl-theme' ); ?></strong> <code><?php echo esc_html( $pulse_cfg['bank_sort_code'] ); ?></code></span>
									<?php endif; ?>
									<?php if ( '' !== $pulse_cfg['bank_acc_no'] ) : ?>
										<span><strong><?php esc_html_e( 'Account No:', 'vpdl-theme' ); ?></strong> <code><?php echo esc_html( $pulse_cfg['bank_acc_no'] ); ?></code></span>
									<?php endif; ?>
									<?php if ( '' !== $pulse_cfg['bank_iban'] ) : ?>
										<span><strong><?php esc_html_e( 'IBAN:', 'vpdl-theme' ); ?></strong> <code><?php echo esc_html( $pulse_cfg['bank_iban'] ); ?></code></span>
									<?php endif; ?>
									<?php if ( '' !== $pulse_cfg['bank_swift'] ) : ?>
										<span><strong><?php esc_html_e( 'SWIFT:', 'vpdl-theme' ); ?></strong> <code><?php echo esc_html( $pulse_cfg['bank_swift'] ); ?></code></span>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<article class="vpdl-portal-panel-card">
							<div class="vpdl-portal-panel-top">
								<h3 style="display:inline-flex;align-items:center;gap:8px;">
									<?php echo $vpdl_portal_svg( 'invoice', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php esc_html_e( 'Invoices', 'vpdl-theme' ); ?></span>
								</h3>
								<span class="vpdl-portal-count-badge">
									<?php
									printf(
										/* translators: %d: number of invoices */
										esc_html__( '%d Invoices', 'vpdl-theme' ),
										count( $invoices )
									);
									?>
								</span>
							</div>

							<div class="vpdl-specs-table-wrapper">
								<table class="vpdl-specs-table vpdl-portal-invoice-table">
									<thead>
										<tr>
											<th><?php esc_html_e( 'Invoice #', 'vpdl-theme' ); ?></th>
											<th><?php esc_html_e( 'Project / Service', 'vpdl-theme' ); ?></th>
											<th><?php esc_html_e( 'Issued', 'vpdl-theme' ); ?></th>
											<th><?php esc_html_e( 'Amount', 'vpdl-theme' ); ?></th>
											<th><?php esc_html_e( 'Status', 'vpdl-theme' ); ?></th>
											<th><?php esc_html_e( 'Actions', 'vpdl-theme' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php if ( empty( $invoices ) ) : ?>
											<tr>
												<td colspan="6" style="text-align:center; padding:24px; opacity:0.75;">
													<?php esc_html_e( 'No invoices found in Pulse for your account yet.', 'vpdl-theme' ); ?>
												</td>
											</tr>
										<?php else : ?>
											<?php foreach ( $invoices as $inv ) : ?>
												<?php
												$status_label = isset( $inv['status'] ) ? $inv['status'] : 'Unpaid';
												$is_paid      = 'paid' === strtolower( $status_label );
												$inv_json_val = wp_json_encode( $inv );
												?>
												<tr>
													<td><strong><?php echo esc_html( $inv['number'] ); ?></strong></td>
													<td><?php echo esc_html( $inv['scheme'] ); ?></td>
													<td><?php echo esc_html( $inv['date'] ); ?></td>
													<td><strong><?php echo esc_html( $inv['amount_text'] ); ?></strong></td>
													<td>
														<span class="vpdl-portal-status-pill <?php echo $is_paid ? 'vpdl-is-paid' : 'vpdl-is-pending'; ?>">
															<?php echo esc_html( $status_label ); ?>
														</span>
													</td>
													<td>
														<div class="vpdl-portal-action-group">
															<button
																type="button"
																class="vpdl-portal-view-btn vpdl-open-invoice-modal"
																data-invoice="<?php echo esc_attr( (string) $inv_json_val ); ?>"
															>
																<?php echo $vpdl_portal_svg( 'eye', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
																<span><?php esc_html_e( 'View', 'vpdl-theme' ); ?></span>
															</button>

															<button
																type="button"
																class="vpdl-portal-pdf-btn vpdl-download-invoice-pdf"
																data-invoice="<?php echo esc_attr( (string) $inv_json_val ); ?>"
															>
																<?php echo $vpdl_portal_svg( 'pdf', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
																<span><?php esc_html_e( 'PDF', 'vpdl-theme' ); ?></span>
															</button>

															<?php if ( ! empty( $inv['receipt_url'] ) || ! empty( $inv['receipt_num'] ) ) : ?>
																<button
																	type="button"
																	class="vpdl-portal-receipt-btn vpdl-download-receipt-pdf"
																	data-receipt-num="<?php echo esc_attr( (string) ( $inv['receipt_num'] ?: $inv['number'] ) ); ?>"
																	data-invoice="<?php echo esc_attr( (string) $inv_json_val ); ?>"
																>
																	<?php echo $vpdl_portal_svg( 'receipt', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
																	<span><?php esc_html_e( 'Receipt PDF', 'vpdl-theme' ); ?></span>
																</button>
															<?php endif; ?>
														</div>
													</td>
												</tr>
											<?php endforeach; ?>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</article>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</section>

	<!-- CLEAN FORMATTED INVOICE VIEW MODAL -->
	<div id="vpdlInvoiceModal" class="vpdl-portal-modal-backdrop vpdl-is-hidden" role="dialog" aria-modal="true" aria-labelledby="vpdlModalTitle">
		<div class="vpdl-portal-modal-box">
			<div class="vpdl-portal-modal-header">
				<div class="vpdl-portal-modal-brand">
					<?php if ( '' !== $pulse_cfg['logo_url'] ) : ?>
						<img src="<?php echo esc_url( $pulse_cfg['logo_url'] ); ?>" alt="<?php echo esc_attr( $pulse_cfg['business_name'] ); ?>" class="vpdl-portal-modal-logo" loading="lazy" decoding="async">
					<?php endif; ?>
					<div>
						<div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:0.4px;color:#0284c7;">
							<?php echo esc_html( $pulse_cfg['business_name'] ); ?>
						</div>
						<div style="font-size:11px;color:#475569;margin-top:2px;">
							<?php echo esc_html( $pulse_cfg['tagline'] ); ?>
						</div>
						<div style="font-size:11px;color:#64748b;margin-top:2px;">
							<?php echo esc_html( $pulse_cfg['address'] ); ?>
						</div>
						<div style="font-size:11px;color:#64748b;margin-top:2px;">
							<?php echo esc_html( 'Tel: ' . $pulse_cfg['phone'] . ' • ' . $pulse_cfg['email'] ); ?>
						</div>
						<div style="font-size:11px;color:#475569;margin-top:2px;">
							<?php echo esc_html( 'Company Reg: ' . $pulse_cfg['reg_no'] . ' • VAT No: ' . $pulse_cfg['vat_number'] ); ?>
						</div>
						<h3 id="vpdlModalTitle" style="margin:8px 0 0 0; font-size:18px; font-weight:800;color:#0f172a;"><?php esc_html_e( 'Invoice Details', 'vpdl-theme' ); ?></h3>
						<p id="vpdlModalSubtitle" style="margin:3px 0 0 0; font-size:12.5px; color:#64748b;"></p>
					</div>
				</div>
				<button type="button" class="vpdl-portal-modal-close" id="vpdlCloseModalBtn" aria-label="<?php esc_attr_e( 'Close invoice details', 'vpdl-theme' ); ?>">
					<?php echo $vpdl_portal_svg( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>

			<div class="vpdl-portal-modal-meta" id="vpdlModalMeta"></div>

			<div class="vpdl-portal-modal-table-wrap">
				<table class="vpdl-portal-modal-table">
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
			</div>

			<div class="vpdl-portal-modal-totals" id="vpdlModalTotals"></div>

			<?php if ( $has_bank_details ) : ?>
				<div class="vpdl-portal-modal-bank">
					<strong style="color:#0f172a;"><?php esc_html_e( 'Remittance Information:', 'vpdl-theme' ); ?></strong>
					<?php
					$bank_bits = array();
					if ( '' !== $pulse_cfg['bank_acc_name'] ) {
						$bank_bits[] = esc_html__( 'Account:', 'vpdl-theme' ) . ' ' . esc_html( $pulse_cfg['bank_acc_name'] );
					}
					if ( '' !== $pulse_cfg['bank_name'] ) {
						$bank_bits[] = esc_html__( 'Bank:', 'vpdl-theme' ) . ' ' . esc_html( $pulse_cfg['bank_name'] );
					}
					if ( '' !== $pulse_cfg['bank_sort_code'] ) {
						$bank_bits[] = esc_html__( 'Sort Code:', 'vpdl-theme' ) . ' ' . esc_html( $pulse_cfg['bank_sort_code'] );
					}
					if ( '' !== $pulse_cfg['bank_acc_no'] ) {
						$bank_bits[] = esc_html__( 'Account No:', 'vpdl-theme' ) . ' ' . esc_html( $pulse_cfg['bank_acc_no'] );
					}
					if ( '' !== $pulse_cfg['bank_iban'] ) {
						$bank_bits[] = esc_html__( 'IBAN:', 'vpdl-theme' ) . ' ' . esc_html( $pulse_cfg['bank_iban'] );
					}
					echo implode( ' &bull; ', $bank_bits ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			<?php endif; ?>

			<div style="margin-top:20px; display:flex; justify-content:flex-end; gap:10px; flex-wrap:wrap;">
				<button type="button" id="vpdlModalPdfBtn" class="vpdl-portal-pdf-btn" style="padding:9px 16px;">
					<?php echo $vpdl_portal_svg( 'pdf', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Download PDF', 'vpdl-theme' ); ?></span>
				</button>
				<button type="button" class="vpdl-portal-view-btn" id="vpdlModalPrintBtn" style="padding:9px 14px;">
					<?php echo $vpdl_portal_svg( 'printer', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Print Invoice', 'vpdl-theme' ); ?></span>
				</button>
				<button type="button" class="vpdl-btn-brand-submit" id="vpdlModalDoneBtn" style="padding:9px 18px;">
					<?php echo $vpdl_portal_svg( 'close', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Close', 'vpdl-theme' ); ?></span>
				</button>
			</div>
		</div>
	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var ajaxUrl          = (window.vpdlThemeAjax && window.vpdlThemeAjax.ajaxUrl) ? window.vpdlThemeAjax.ajaxUrl : '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>';
	var ajaxNonce        = (window.vpdlThemeAjax && window.vpdlThemeAjax.nonce) ? window.vpdlThemeAjax.nonce : '<?php echo esc_js( wp_create_nonce( 'vpdl_portal_nonce' ) ); ?>';
	var portalUrl        = '<?php echo esc_url( $portal_url ); ?>';
	var defaultCurr      = '<?php echo esc_js( $pulse_cfg['currency'] ); ?>';
	var companyName      = '<?php echo esc_js( $pulse_cfg['business_name'] ); ?>';
	var companyTagline   = '<?php echo esc_js( $pulse_cfg['tagline'] ); ?>';
	var companyAddress   = '<?php echo esc_js( $pulse_cfg['address'] ); ?>';
	var companyPhone     = '<?php echo esc_js( $pulse_cfg['phone'] ); ?>';
	var companyEmail     = '<?php echo esc_js( $pulse_cfg['email'] ); ?>';
	var companyReg       = '<?php echo esc_js( $pulse_cfg['reg_no'] ); ?>';
	var companyVat       = '<?php echo esc_js( $pulse_cfg['vat_number'] ); ?>';
	var bankSummaryText  = '<?php echo esc_js( implode( ' | ', array_filter( array( $pulse_cfg['bank_acc_name'], $pulse_cfg['bank_name'], $pulse_cfg['bank_sort_code'] ? 'Sort: ' . $pulse_cfg['bank_sort_code'] : '', $pulse_cfg['bank_acc_no'] ? 'Acc: ' . $pulse_cfg['bank_acc_no'] : '', $pulse_cfg['bank_iban'] ? 'IBAN: ' . $pulse_cfg['bank_iban'] : '' ) ) ) ); ?>';
	var loginBtn         = document.getElementById('vpdlShowLoginFormBtn');
	var registerBtn      = document.getElementById('vpdlShowRegisterFormBtn');
	var inlineToRegBtn   = document.getElementById('vpdlInlineSwitchToRegister');
	var inlineToLoginBtn = document.getElementById('vpdlInlineSwitchToLogin');
	var loginForm        = document.getElementById('vpdlClientLoginForm');
	var regForm          = document.getElementById('vpdlClientRegisterForm');
	var pwdForm          = document.getElementById('vpdlPasswordUpdateForm');
	var titleEl          = document.getElementById('vpdlPortalAuthTitle');
	var descEl           = document.getElementById('vpdlPortalAuthDesc');
	var errorBox         = document.getElementById('vpdlPortalClientFormError');
	var globalAlert      = document.getElementById('vpdlPortalGlobalAlert');
	var activeModalInv   = null;

	function showAlert(msg, isError) {
		if (!globalAlert) return;
		globalAlert.textContent = msg;
		globalAlert.classList.remove('vpdl-is-hidden', 'vpdl-is-error', 'vpdl-is-success');
		globalAlert.classList.add(isError ? 'vpdl-is-error' : 'vpdl-is-success');
		globalAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
	}

	function clearAlerts() {
		if (errorBox) {
			errorBox.textContent = '';
			errorBox.classList.add('vpdl-is-hidden');
		}
		if (globalAlert) {
			globalAlert.textContent = '';
			globalAlert.classList.add('vpdl-is-hidden');
		}
	}

	function setPortalMode(mode) {
		var isRegister = (mode === 'register');
		if (loginBtn && registerBtn) {
			loginBtn.classList.toggle('vpdl-is-active', !isRegister);
			registerBtn.classList.toggle('vpdl-is-active', isRegister);
			loginBtn.setAttribute('aria-selected', String(!isRegister));
			registerBtn.setAttribute('aria-selected', String(isRegister));
		}
		if (loginForm && regForm) {
			loginForm.classList.toggle('vpdl-is-hidden', isRegister);
			regForm.classList.toggle('vpdl-is-hidden', !isRegister);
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

	var toggles = document.querySelectorAll('.vpdl-portal-pass-toggle');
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
		errorBox.classList.remove('vpdl-is-hidden');
	}

	function submitPortalAjax(form, mode) {
		var fd = new FormData(form);
		fd.append('action', 'vpdl_portal_direct_auth');
		fd.append('nonce', ajaxNonce);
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
			var u = document.getElementById('vpdlPortalLoginUser');
			var p = document.getElementById('vpdlPortalLoginPass');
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
			var em = document.getElementById('vpdlPortalRegEmail');
			var p1 = document.getElementById('vpdlPortalRegPass');
			var p2 = document.getElementById('vpdlPortalRegPassConfirm');

			if (!em || !em.value.trim() || em.value.indexOf('@') === -1) {
				showInlineError('<?php echo esc_js( __( 'Please enter a valid email address.', 'vpdl-theme' ) ); ?>');
				if (em) em.focus();
				return;
			}
			if (!p1 || p1.value.length < 8) {
				showInlineError('<?php echo esc_js( __( 'Password must be at least 8 characters long.', 'vpdl-theme' ) ); ?>');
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
			fd.append('nonce', ajaxNonce);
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

	var modal       = document.getElementById('vpdlInvoiceModal');
	var modalTitle  = document.getElementById('vpdlModalTitle');
	var modalSub    = document.getElementById('vpdlModalSubtitle');
	var modalMeta   = document.getElementById('vpdlModalMeta');
	var modalBody   = document.getElementById('vpdlModalItemsBody');
	var modalTotals = document.getElementById('vpdlModalTotals');
	var modalPdfBtn = document.getElementById('vpdlModalPdfBtn');
	var printBtn    = document.getElementById('vpdlModalPrintBtn');
	var closeBtn    = document.getElementById('vpdlCloseModalBtn');
	var doneBtn     = document.getElementById('vpdlModalDoneBtn');

	function formatPdfMoney(curr, num) {
		var val = Number(num || 0);
		var sym = (curr && curr !== '£') ? curr : 'GBP ';
		return sym + val.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	}

	function formatDisplayMoney(curr, num) {
		var val = Number(num || 0);
		return (curr || defaultCurr) + val.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	}

	function escText(str) {
		var d = document.createElement('div');
		d.textContent = str == null ? '' : String(str);
		return d.innerHTML;
	}

	function buildPrintHtml(docCode, docLabel, inv) {
		var data = inv || {};
		var curr = data.currency || defaultCurr;
		var items = Array.isArray(data.items) && data.items.length ? data.items : [{
			description: data.scheme || 'Consultancy Service',
			quantity: 1,
			unit_price: data.subtotal || data.amount_num || 0,
			total: data.subtotal || data.amount_num || 0
		}];

		var rowsHtml = items.map(function (it) {
			var q = Number(it.quantity || 1);
			var u = Number(it.unit_price || 0);
			var t = Number(it.total || (q * u));
			return '<tr>' +
				'<td style="padding:10px;border-bottom:1px solid #e2e8f0;">' + escText(it.description || '') + '</td>' +
				'<td style="padding:10px;border-bottom:1px solid #e2e8f0;text-align:center;font-family:monospace;">' + escText(String(q)) + '</td>' +
				'<td style="padding:10px;border-bottom:1px solid #e2e8f0;text-align:right;font-family:monospace;">' + escText(formatDisplayMoney(curr, u)) + '</td>' +
				'<td style="padding:10px;border-bottom:1px solid #e2e8f0;text-align:right;font-family:monospace;"><strong>' + escText(formatDisplayMoney(curr, t)) + '</strong></td>' +
			'</tr>';
		}).join('');

		var sub = Number(data.subtotal || 0);
		var vat = Number(data.vat_amount || 0);
		var tot = Number(data.amount_num || (sub + vat));

		var contactLine = [companyPhone ? 'Tel: ' + escText(companyPhone) : '', companyEmail ? escText(companyEmail) : ''].filter(Boolean).join(' &bull; ');
		var regVatLine  = [companyReg ? 'Company Reg: ' + escText(companyReg) : '', companyVat ? 'VAT No: ' + escText(companyVat) : ''].filter(Boolean).join(' &bull; ');

		return '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' + escText(docCode) + '</title>' +
			'<style>body{font-family:Arial,Helvetica,sans-serif;color:#0f172a;margin:28px;background:#fff;}' +
			'.hdr{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;border-bottom:2px solid #0284c7;padding-bottom:14px;margin-bottom:20px;}' +
			'.box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:14px;margin-bottom:20px;font-size:13px;line-height:1.6;}' +
			'table{width:100%;border-collapse:collapse;font-size:13px;margin-bottom:20px;}' +
			'th{background:#0f172a;color:#fff;padding:10px;text-align:left;}' +
			'.tot{margin-left:auto;max-width:280px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px 16px;font-size:13.5px;}' +
			'.line{display:flex;justify-content:space-between;padding:5px 0;}.grand{border-top:2px solid #0284c7;margin-top:6px;padding-top:8px;font-size:15px;font-weight:800;color:#0284c7;}' +
			'.bank{margin-top:18px;padding:12px;border:1px dashed #cbd5e1;border-radius:8px;background:#f8fafc;font-size:12px;color:#475569;}</style></head><body>' +
			'<div class="hdr"><div style="max-width:66%;"><div style="font-size:16px;font-weight:800;color:#0f172a;">' + escText(companyName) + '</div>' +
			(companyTagline ? '<div style="font-size:11.5px;color:#334155;margin-top:3px;">' + escText(companyTagline) + '</div>' : '') +
			(companyAddress ? '<div style="font-size:11.5px;color:#64748b;margin-top:3px;">' + escText(companyAddress) + '</div>' : '') +
			(contactLine ? '<div style="font-size:11.5px;color:#64748b;margin-top:2px;">' + contactLine + '</div>' : '') +
			(regVatLine ? '<div style="font-size:11.5px;color:#334155;font-weight:600;margin-top:3px;">' + regVatLine + '</div>' : '') +
			'</div><div style="text-align:right;flex-shrink:0;"><div style="font-size:20px;font-weight:900;color:#0284c7;">' + escText(docLabel) + '</div>' +
			'<div style="font-family:monospace;font-weight:700;margin-top:4px;">' + escText(docCode) + '</div>' +
			(data.date ? '<div style="font-size:12px;color:#64748b;">Issued: ' + escText(data.date) + '</div>' : '') +
			'</div></div>' +
			'<div class="box"><div><strong>Client:</strong> ' + escText(data.client_name || '') + '</div>' +
			(data.scheme ? '<div><strong>Service / Scheme:</strong> ' + escText(data.scheme) + '</div>' : '') +
			((data.site_address || data.postcode) ? '<div><strong>Site:</strong> ' + escText([data.site_address, data.postcode].filter(Boolean).join(', ')) + '</div>' : '') +
			'<div><strong>Status:</strong> ' + escText(data.status || 'Unpaid') + '</div></div>' +
			'<table><thead><tr><th>Description</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Unit Price</th><th style="text-align:right;">Total</th></tr></thead><tbody>' + rowsHtml + '</tbody></table>' +
			'<div class="tot"><div class="line"><span>Subtotal:</span><strong>' + escText(formatDisplayMoney(curr, sub)) + '</strong></div>' +
			'<div class="line"><span>VAT:</span><strong>' + escText(formatDisplayMoney(curr, vat)) + '</strong></div>' +
			'<div class="line grand"><span>Grand Total:</span><span>' + escText(formatDisplayMoney(curr, tot)) + '</span></div></div>' +
			(bankSummaryText ? '<div class="bank"><strong>Remittance:</strong> ' + escText(bankSummaryText) + '</div>' : '') +
			'</body></html>';
	}

	function printDocumentNow(docCode, docLabel, inv) {
		var htmlContent = buildPrintHtml(docCode, docLabel, inv);
		var win = window.open('', '_blank', 'width=840,height=920,scrollbars=yes');
		if (win && win.document) {
			win.document.open();
			win.document.write(htmlContent);
			win.document.close();
			win.focus();
			setTimeout(function () {
				win.print();
			}, 250);
		}
	}

	function directDownloadPdf(inv, isReceipt, receiptNum) {
		var data = inv || {};
		var baseCode = isReceipt && receiptNum ? receiptNum : (data.number || 'Document');
		var safeName = String(baseCode).replace(/[^A-Za-z0-9_-]/g, '_') + '.pdf';
		var docLabel = isReceipt ? 'PAYMENT RECEIPT' : 'VAT INVOICE';

		var jspdfLib = window.jspdf && window.jspdf.jsPDF ? window.jspdf.jsPDF : null;
		if (!jspdfLib) {
			printDocumentNow(baseCode, docLabel, data);
			return;
		}

		var doc = new jspdfLib({ unit: 'mm', format: 'a4', orientation: 'portrait' });
		var curr = data.currency || defaultCurr;
		var y = 16;

		doc.setFont('helvetica', 'bold');
		doc.setFontSize(12.5);
		doc.setTextColor(15, 23, 42);
		doc.text(String(companyName || 'VOLUME PLANNING AND DEVELOPMENTS LIMITED'), 14, y);

		doc.setFontSize(15);
		doc.setTextColor(2, 132, 199);
		doc.text(docLabel, 196, y, { align: 'right' });

		y += 5;
		doc.setFont('helvetica', 'normal');
		doc.setFontSize(8.2);
		doc.setTextColor(71, 85, 105);
		if (companyTagline) {
			var tagLines = doc.splitTextToSize(String(companyTagline), 125);
			doc.text(tagLines, 14, y);
			y += (tagLines.length * 3.8);
		} else {
			y += 2;
		}

		if (companyAddress) {
			var addrLines = doc.splitTextToSize(String(companyAddress), 125);
			doc.text(addrLines, 14, y);
			y += (addrLines.length * 3.8);
		}

		var contactStr = [companyPhone ? 'Tel: ' + companyPhone : '', companyEmail || ''].filter(Boolean).join('  |  ');
		if (contactStr) {
			doc.text(contactStr, 14, y);
			y += 4;
		}

		var regVatStr = [companyReg ? 'Company Reg: ' + companyReg : '', companyVat ? 'VAT No: ' + companyVat : ''].filter(Boolean).join('  |  ');
		if (regVatStr) {
			doc.setFont('helvetica', 'bold');
			doc.setTextColor(15, 23, 42);
			doc.text(regVatStr, 14, y);
			y += 4;
		}

		doc.setFont('helvetica', 'bold');
		doc.setFontSize(9.5);
		doc.setTextColor(15, 23, 42);
		doc.text('Ref: ' + String(baseCode), 196, 23, { align: 'right' });

		if (data.date) {
			doc.setFont('helvetica', 'normal');
			doc.setFontSize(9);
			doc.setTextColor(100, 116, 139);
			doc.text('Issued: ' + String(data.date), 196, 28, { align: 'right' });
		}

		y = Math.max(y + 2, 34);
		doc.setDrawColor(2, 132, 199);
		doc.setLineWidth(0.6);
		doc.line(14, y, 196, y);

		y += 7;
		doc.setFontSize(10);
		doc.setTextColor(15, 23, 42);
		doc.setFont('helvetica', 'bold');
		doc.text('Client: ', 14, y);
		doc.setFont('helvetica', 'normal');
		doc.text(String(data.client_name || 'Client'), 28, y);

		doc.setFont('helvetica', 'bold');
		doc.text('Status: ', 145, y);
		doc.setFont('helvetica', 'normal');
		doc.text(String(data.status || 'Unpaid'), 160, y);

		if (data.scheme) {
			y += 5.5;
			doc.setFont('helvetica', 'bold');
			doc.text('Service: ', 14, y);
			doc.setFont('helvetica', 'normal');
			doc.text(String(data.scheme).substring(0, 95), 31, y);
		}

		var items = Array.isArray(data.items) && data.items.length ? data.items : [{
			description: data.scheme || 'Consultancy Service',
			quantity: 1,
			unit_price: data.subtotal || data.amount_num || 0,
			total: data.subtotal || data.amount_num || 0
		}];

		var tableRows = items.map(function (it) {
			var q = Number(it.quantity || 1);
			var u = Number(it.unit_price || 0);
			var t = Number(it.total || (q * u));
			return [
				String(it.description || ''),
				String(q),
				formatPdfMoney(curr, u),
				formatPdfMoney(curr, t)
			];
		});

		y += 7;
		if (typeof doc.autoTable === 'function') {
			doc.autoTable({
				startY: y,
				head: [['Description', 'Qty', 'Unit Price', 'Total']],
				body: tableRows,
				theme: 'grid',
				headStyles: { fillColor: [15, 23, 42], textColor: [255, 255, 255], fontSize: 9.5 },
				bodyStyles: { fontSize: 9.5, textColor: [15, 23, 42] },
				columnStyles: {
					1: { halign: 'center', cellWidth: 20 },
					2: { halign: 'right', cellWidth: 34 },
					3: { halign: 'right', cellWidth: 34 }
				},
				margin: { left: 14, right: 14 }
			});
			y = (doc.lastAutoTable && doc.lastAutoTable.finalY) ? doc.lastAutoTable.finalY + 10 : y + 30;
		} else {
			tableRows.forEach(function (r) {
				doc.text(r[0] + '  -  ' + r[3], 14, y);
				y += 6;
			});
			y += 6;
		}

		var sub = Number(data.subtotal || 0);
		var vat = Number(data.vat_amount || 0);
		var tot = Number(data.amount_num || (sub + vat));

		doc.setFontSize(10);
		doc.setFont('helvetica', 'normal');
		doc.setTextColor(15, 23, 42);
		doc.text('Subtotal: ' + formatPdfMoney(curr, sub), 196, y, { align: 'right' });
		y += 6;
		doc.text('VAT: ' + formatPdfMoney(curr, vat), 196, y, { align: 'right' });
		y += 7;
		doc.setFont('helvetica', 'bold');
		doc.setFontSize(12);
		doc.setTextColor(2, 132, 199);
		doc.text('Grand Total: ' + formatPdfMoney(curr, tot), 196, y, { align: 'right' });

		if (bankSummaryText) {
			y += 14;
			doc.setFont('helvetica', 'normal');
			doc.setFontSize(8.5);
			doc.setTextColor(71, 85, 105);
			doc.text('Remittance: ' + String(bankSummaryText).substring(0, 135), 14, y);
		}

		doc.save(safeName);
	}

	function openInvoiceModal(inv) {
		if (!modal || !inv) return;
		activeModalInv = inv;
		var curr = inv.currency || defaultCurr;
		modalTitle.textContent = '<?php echo esc_js( __( 'Invoice', 'vpdl-theme' ) ); ?> ' + (inv.number || '');
		modalSub.textContent   = inv.scheme || '';

		var siteLine = '';
		if (inv.site_address || inv.postcode) {
			siteLine = '<div><strong><?php echo esc_js( __( 'Site:', 'vpdl-theme' ) ); ?></strong> ' +
				escText([inv.site_address, inv.postcode].filter(Boolean).join(', ')) + '</div>';
		}

		modalMeta.innerHTML =
			'<div><strong><?php echo esc_js( __( 'Client:', 'vpdl-theme' ) ); ?></strong> ' + escText(inv.client_name || '') + '</div>' +
			'<div><strong><?php echo esc_js( __( 'Issued Date:', 'vpdl-theme' ) ); ?></strong> ' + escText(inv.date || '') + '</div>' +
			'<div><strong><?php echo esc_js( __( 'Status:', 'vpdl-theme' ) ); ?></strong> ' + escText(inv.status || 'Unpaid') + '</div>' +
			'<div><strong><?php echo esc_js( __( 'Total Amount:', 'vpdl-theme' ) ); ?></strong> ' + escText(inv.amount_text || formatDisplayMoney(curr, inv.amount_num)) + '</div>' +
			siteLine;

		var items = Array.isArray(inv.items) && inv.items.length ? inv.items : [{
			description: inv.scheme || '<?php echo esc_js( __( 'Service Item', 'vpdl-theme' ) ); ?>',
			quantity: 1,
			unit_price: inv.subtotal || inv.amount_num || 0,
			total: inv.subtotal || inv.amount_num || 0
		}];

		modalBody.innerHTML = items.map(function (it) {
			return '<tr>' +
				'<td><strong>' + escText(it.description || '') + '</strong></td>' +
				'<td style="text-align:center;font-family:monospace;">' + escText(String(it.quantity || 1)) + '</td>' +
				'<td style="text-align:right;font-family:monospace;">' + escText(formatDisplayMoney(curr, it.unit_price)) + '</td>' +
				'<td style="text-align:right;font-family:monospace;"><strong>' + escText(formatDisplayMoney(curr, it.total)) + '</strong></td>' +
			'</tr>';
		}).join('');

		var sub = Number(inv.subtotal || 0);
		var vat = Number(inv.vat_amount || 0);
		var tot = Number(inv.amount_num || (sub + vat));

		modalTotals.innerHTML =
			'<div class="vpdl-portal-modal-total-line"><span><?php echo esc_js( __( 'Subtotal:', 'vpdl-theme' ) ); ?></span><strong style="font-family:monospace;">' + escText(formatDisplayMoney(curr, sub)) + '</strong></div>' +
			'<div class="vpdl-portal-modal-total-line"><span><?php echo esc_js( __( 'VAT:', 'vpdl-theme' ) ); ?></span><strong style="font-family:monospace;">' + escText(formatDisplayMoney(curr, vat)) + '</strong></div>' +
			'<div class="vpdl-portal-modal-total-line vpdl-portal-modal-grand"><span><?php echo esc_js( __( 'Grand Total:', 'vpdl-theme' ) ); ?></span><span style="font-family:monospace;">' + escText(formatDisplayMoney(curr, tot)) + '</span></div>';

		modal.classList.remove('vpdl-is-hidden');
	}

	function closeInvoiceModal() {
		if (modal) modal.classList.add('vpdl-is-hidden');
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

	document.querySelectorAll('.vpdl-download-invoice-pdf').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var parsed = null;
			try {
				var raw = btn.getAttribute('data-invoice');
				parsed = raw ? JSON.parse(raw) : null;
			} catch (err) {}
			directDownloadPdf(parsed, false, '');
		});
	});

	document.querySelectorAll('.vpdl-download-receipt-pdf').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var recNum = btn.getAttribute('data-receipt-num') || '';
			var parsed = null;
			try {
				var raw = btn.getAttribute('data-invoice');
				parsed = raw ? JSON.parse(raw) : null;
			} catch (err) {}
			directDownloadPdf(parsed, true, recNum);
		});
	});

	if (modalPdfBtn) {
		modalPdfBtn.addEventListener('click', function () {
			if (activeModalInv) {
				directDownloadPdf(activeModalInv, false, '');
			}
		});
	}

	if (printBtn) {
		printBtn.addEventListener('click', function () {
			if (activeModalInv) {
				printDocumentNow(activeModalInv.number || 'Invoice', 'VAT INVOICE', activeModalInv);
			}
		});
	}

	if (closeBtn) closeBtn.addEventListener('click', closeInvoiceModal);
	if (doneBtn) doneBtn.addEventListener('click', closeInvoiceModal);
	if (modal) {
		modal.addEventListener('click', function (e) {
			if (e.target === modal) closeInvoiceModal();
		});
		document.addEventListener('keydown', function (e) {
			if ('Escape' === e.key && !modal.classList.contains('vpdl-is-hidden')) {
				closeInvoiceModal();
			}
		});
	}
});
</script>

<?php
get_footer();