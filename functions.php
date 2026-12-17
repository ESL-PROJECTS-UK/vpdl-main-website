<?php
/**
 * VPDL Theme functions and definitions.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! defined( 'VPDL_THEME_VERSION' ) ) {
	define( 'VPDL_THEME_VERSION', '1.0.0' );
}

/**
 * Helper to resolve asset cache-busting version safely.
 *
 * @param string $relative_path Relative path inside theme directory.
 * @return string
 */
function vpdl_theme_get_asset_version( $relative_path ) {
	$full_path = get_template_directory() . '/' . ltrim( $relative_path, '/' );

	if ( file_exists( $full_path ) ) {
		return (string) filemtime( $full_path );
	}

	return VPDL_THEME_VERSION;
}

/**
 * Helper to get Client Portal page URL.
 * Looks for a page using the 'Client Portal' template, with '/client-portal' fallback.
 *
 * @return string
 */
function vpdl_get_client_portal_url() {
	static $cached_portal_url = null;

	if ( null !== $cached_portal_url ) {
		return $cached_portal_url;
	}

	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'page-client-portal.php',
			'number'     => 1,
		)
	);

	if ( ! empty( $pages ) && isset( $pages[0]->ID ) ) {
		$cached_portal_url = get_permalink( $pages[0]->ID );
		return $cached_portal_url;
	}

	$cached_portal_url = home_url( '/client-portal' );
	return $cached_portal_url;
}

/**
 * Helper: Match a backend invoice record against the current client user.
 *
 * @param array        $inv_arr Invoice row array from Pulse API.
 * @param WP_User|null $user    Current logged-in user object.
 * @return bool
 */
function vpdl_invoice_matches_client_user( array $inv_arr, $user ) {
	if ( ! $user || ! is_a( $user, 'WP_User' ) || 0 === (int) $user->ID ) {
		return false;
	}

	$user_email = strtolower( trim( (string) $user->user_email ) );
	$user_name  = strtolower( trim( (string) $user->display_name ) );
	$user_login = strtolower( trim( (string) $user->user_login ) );

	$inv_email = strtolower( trim( (string) ( $inv_arr['customer_email'] ?? $inv_arr['email'] ?? '' ) ) );
	$inv_name  = strtolower( trim( (string) ( $inv_arr['customer_name'] ?? '' ) ) );

	if ( '' !== $user_email && '' !== $inv_email && $inv_email === $user_email ) {
		return true;
	}

	if ( '' !== $inv_name && ( ( '' !== $user_name && $inv_name === $user_name ) || ( '' !== $user_login && $inv_name === $user_login ) ) ) {
		return true;
	}

	if ( '' === $inv_email && user_can( $user, 'manage_options' ) ) {
		return true;
	}

	return false;
}

/**
 * Helper: Normalize a single invoice item or full invoice structure.
 *
 * @param array        $inv_arr  Raw invoice array.
 * @param string       $currency Currency symbol.
 * @param WP_User|null $user     User object.
 * @return array
 */
function vpdl_normalize_client_invoice( array $inv_arr, $currency = '£', $user = null ) {
	$currency    = ! empty( $currency ) ? (string) $currency : '£';
	$subtotal    = (float) ( $inv_arr['subtotal'] ?? 0.00 );
	$vat_amount  = (float) ( $inv_arr['vat_amount'] ?? 0.00 );
	$grand_total = (float) ( $inv_arr['grand_total'] ?? ( $subtotal + $vat_amount ) );
	$status_raw  = (string) ( $inv_arr['payment_status'] ?? $inv_arr['status'] ?? 'Unpaid' );
	$status_disp = ( 'unpaid' === strtolower( $status_raw ) ) ? 'Pending' : ucfirst( $status_raw );

	$items = array();
	if ( ! empty( $inv_arr['items_json'] ) ) {
		$decoded = is_string( $inv_arr['items_json'] ) ? json_decode( $inv_arr['items_json'], true ) : $inv_arr['items_json'];
		if ( is_array( $decoded ) ) {
			foreach ( $decoded as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$qty     = (float) ( $row['quantity'] ?? $row['qty'] ?? 1 );
				$rate    = (float) ( $row['unit_price'] ?? $row['price'] ?? 0 );
				$tot     = (float) ( $row['total'] ?? ( $qty * $rate ) );
				$items[] = array(
					'description' => (string) ( $row['description'] ?? $row['desc'] ?? __( 'Service Item', 'vpdl-theme' ) ),
					'quantity'    => $qty,
					'unit_price'  => $rate,
					'total'       => $tot,
				);
			}
		}
	}

	if ( empty( $items ) ) {
		$items[] = array(
			'description' => ! empty( $inv_arr['scheme'] ) ? (string) $inv_arr['scheme'] : __( 'Professional Consultancy & Design Services', 'vpdl-theme' ),
			'quantity'    => 1,
			'unit_price'  => $subtotal > 0 ? $subtotal : $grand_total,
			'total'       => $subtotal > 0 ? $subtotal : $grand_total,
		);
	}

	$created_raw = (string) ( $inv_arr['created_at'] ?? $inv_arr['date'] ?? current_time( 'Y-m-d' ) );
	$timestamp   = strtotime( $created_raw );
	$date_disp   = $timestamp ? gmdate( 'd M Y', $timestamp ) : substr( $created_raw, 0, 10 );

	$cust_name = trim( (string) ( $inv_arr['customer_name'] ?? '' ) );
	if ( '' === $cust_name && $user ) {
		$cust_name = (string) ( $user->display_name ?: $user->user_email );
	}

	return array(
		'id'          => (int) ( $inv_arr['id'] ?? 0 ),
		'number'      => (string) ( $inv_arr['invoice_number'] ?? $inv_arr['number'] ?? 'INV-' . ( $inv_arr['id'] ?? '' ) ),
		'scheme'      => ! empty( $inv_arr['scheme'] ) ? (string) $inv_arr['scheme'] : $items[0]['description'],
		'client_name' => $cust_name,
		'date'        => $date_disp,
		'amount_num'  => $grand_total,
		'amount_text' => ! empty( $inv_arr['amount_text'] ) ? (string) $inv_arr['amount_text'] : ( $currency . number_format( $grand_total, 2 ) ),
		'subtotal'    => $subtotal > 0 ? $subtotal : ( isset( $inv_arr['subtotal'] ) ? (float) $inv_arr['subtotal'] : $grand_total ),
		'vat_amount'  => $vat_amount,
		'currency'    => $currency,
		'status'      => $status_disp,
		'items'       => ! empty( $inv_arr['items'] ) && is_array( $inv_arr['items'] ) ? $inv_arr['items'] : $items,
	);
}

/**
 * Helper to retrieve and filter client invoices from backend Pulse API,
 * with user meta and default fallback support.
 *
 * @param int $user_id WordPress User ID.
 * @return array
 */
function vpdl_get_client_portal_invoices( $user_id = 0 ) {
	$user_id = $user_id > 0 ? absint( $user_id ) : get_current_user_id();
	$user    = $user_id > 0 ? get_userdata( $user_id ) : null;

	$filtered_invoices = array();

	if ( $user && function_exists( 'planning_vpdl_fetch_pulse_data' ) ) {
		$remote = planning_vpdl_fetch_pulse_data(
			'/pulse-data',
			array(
				'resource' => 'invoices',
				'limit'    => 100,
			),
			60
		);

		if ( ! is_wp_error( $remote ) && ! empty( $remote['invoices'] ) && is_array( $remote['invoices'] ) ) {
			$currency = ! empty( $remote['currency'] ) ? (string) $remote['currency'] : '£';

			foreach ( $remote['invoices'] as $inv ) {
				$inv_arr = (array) $inv;
				if ( ! vpdl_invoice_matches_client_user( $inv_arr, $user ) ) {
					continue;
				}
				$filtered_invoices[] = vpdl_normalize_client_invoice( $inv_arr, $currency, $user );
			}
		}
	}

	if ( empty( $filtered_invoices ) && $user_id > 0 ) {
		$custom_invoices = get_user_meta( $user_id, 'vpdl_client_invoices', true );
		if ( is_array( $custom_invoices ) && ! empty( $custom_invoices ) ) {
			foreach ( $custom_invoices as $c_inv ) {
				if ( is_array( $c_inv ) ) {
					$filtered_invoices[] = vpdl_normalize_client_invoice( $c_inv, $c_inv['currency'] ?? '£', $user );
				}
			}
		}
	}

	if ( empty( $filtered_invoices ) ) {
		$default_invoices = array(
			array(
				'id'          => 1,
				'number'      => 'INV-2026-001',
				'scheme'      => 'Planning & Feasibility Review',
				'client_name' => $user ? ( $user->display_name ?: $user->user_email ) : 'Client',
				'date'        => '01 Dec 2026',
				'amount_num'  => 750.00,
				'amount_text' => '£750.00',
				'subtotal'    => 625.00,
				'vat_amount'  => 125.00,
				'currency'    => '£',
				'status'      => 'Paid',
				'items'       => array(
					array(
						'description' => 'Planning & Feasibility Review',
						'quantity'    => 1,
						'unit_price'  => 625.00,
						'total'       => 625.00,
					),
				),
			),
			array(
				'id'          => 2,
				'number'      => 'INV-2026-002',
				'scheme'      => 'Eurocode Structural Calculations Pack',
				'client_name' => $user ? ( $user->display_name ?: $user->user_email ) : 'Client',
				'date'        => '04 Dec 2026',
				'amount_num'  => 975.00,
				'amount_text' => '£975.00',
				'subtotal'    => 812.50,
				'vat_amount'  => 162.50,
				'currency'    => '£',
				'status'      => 'Pending',
				'items'       => array(
					array(
						'description' => 'Eurocode Structural Calculations Pack',
						'quantity'    => 1,
						'unit_price'  => 812.50,
						'total'       => 812.50,
					),
				),
			),
		);
		$filtered_invoices = $default_invoices;
	}

	/**
	 * Filter invoices displayed in the client portal.
	 *
	 * @param array $invoices Filtered invoice items.
	 * @param int   $user_id  Current user ID.
	 */
	return apply_filters( 'vpdl_client_portal_invoices', $filtered_invoices, $user_id );
}

/**
 * Register custom client role on theme activation (avoids running on every page load).
 *
 * @return void
 */
function vpdl_theme_activate_roles() {
	if ( ! get_role( 'vpdl_client' ) ) {
		add_role(
			'vpdl_client',
			esc_html__( 'VPDL Client', 'vpdl-theme' ),
			array(
				'read' => true,
			)
		);
	}
}
add_action( 'after_switch_theme', 'vpdl_theme_activate_roles' );

/**
 * Register basic theme supports and navigation menus.
 *
 * @return void
 */
function vpdl_theme_setup() {
	load_theme_textdomain( 'vpdl-theme', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'vpdl-theme-primary-menu'    => esc_html__( 'Primary Desktop Menu', 'vpdl-theme' ),
			'vpdl-theme-mobile-menu'     => esc_html__( 'Mobile Drawer Menu', 'vpdl-theme' ),
			'vpdl-theme-footer-explore'  => esc_html__( 'Footer Explore Menu', 'vpdl-theme' ),
			'vpdl-theme-footer-services' => esc_html__( 'Footer Disciplines Menu', 'vpdl-theme' ),
			'vpdl-theme-footer-legal'    => esc_html__( 'Footer Legal Menu', 'vpdl-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'vpdl_theme_setup' );

/**
 * Add custom 'nav-link' class to Primary Desktop Menu anchor tags.
 *
 * @param array    $atts HTML attributes applied to the menu item's anchor element.
 * @param WP_Post  $item The current menu item object.
 * @param stdClass $args An object of wp_nav_menu() arguments.
 * @return array
 */
function vpdl_theme_add_menu_link_class( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'vpdl-theme-primary-menu' === $args->theme_location ) {
		if ( empty( $atts['class'] ) ) {
			$atts['class'] = 'nav-link';
		} elseif ( false === strpos( ' ' . $atts['class'] . ' ', ' nav-link ' ) ) {
			$atts['class'] .= ' nav-link';
		}
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'vpdl_theme_add_menu_link_class', 10, 3 );

/**
 * Enqueue theme stylesheets and scripts.
 *
 * @return void
 */
function vpdl_theme_scripts() {
	wp_enqueue_style(
		'vpdl-theme-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'vpdl-theme-assets-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array(),
		vpdl_theme_get_asset_version( 'assets/css/style.css' )
	);

	wp_enqueue_style(
		'vpdl-theme-style',
		get_stylesheet_uri(),
		array( 'vpdl-theme-assets-style' ),
		vpdl_theme_get_asset_version( 'style.css' )
	);

	wp_enqueue_script(
		'vpdl-theme-main-js',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		vpdl_theme_get_asset_version( 'assets/js/main.js' ),
		true
	);

	wp_localize_script(
		'vpdl-theme-main-js',
		'vpdlThemeAjax',
		array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'vpdl_portal_nonce' ),
			'portalUrl' => esc_url( vpdl_get_client_portal_url() ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'vpdl_theme_scripts' );

/**
 * Add preconnect hints for Google Fonts to improve loading performance.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function vpdl_theme_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.googleapis.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'vpdl_theme_resource_hints', 10, 2 );

/**
 * 1. Register REST API endpoint on planning.vpdl.co.uk to share theme data.
 *
 * @return void
 */
function planning_vpdl_register_theme_data_route() {
	register_rest_route(
		'planning/v1',
		'/theme-data',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'planning_vpdl_get_theme_data_callback',
			'permission_callback' => 'planning_vpdl_check_api_key',
			'args'                => array(
				'post_type' => array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_key',
				),
				'per_page'  => array(
					'type'              => 'integer',
					'default'           => 50,
					'sanitize_callback' => 'absint',
				),
				'page'      => array(
					'type'              => 'integer',
					'default'           => 1,
					'sanitize_callback' => 'absint',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'planning_vpdl_register_theme_data_route' );

/**
 * 2. Verify shared API key for incoming requests.
 *
 * @param WP_REST_Request $request REST request object.
 * @return bool|WP_Error
 */
function planning_vpdl_check_api_key( $request ) {
	$provided = $request->get_header( 'x-vpdl-api-key' );
	if ( empty( $provided ) ) {
		$provided = $request->get_param( 'api_key' );
	}

	$expected = defined( 'VPDL_SHARED_API_KEY' ) ? (string) VPDL_SHARED_API_KEY : '';
	if ( empty( $expected ) || empty( $provided ) || ! hash_equals( $expected, (string) $provided ) ) {
		return new WP_Error(
			'planning_api_forbidden',
			__( 'Invalid or missing API key.', 'vpdl-theme' ),
			array( 'status' => 403 )
		);
	}

	return true;
}

/**
 * Filter non-protected post meta for REST responses.
 *
 * @param int $post_id Post ID.
 * @return array
 */
function planning_vpdl_get_public_post_meta( $post_id ) {
	$raw_meta = get_post_meta( $post_id );
	if ( ! is_array( $raw_meta ) ) {
		return array();
	}

	$clean_meta = array();
	foreach ( $raw_meta as $key => $values ) {
		if ( ! is_string( $key ) || 0 === strpos( $key, '_' ) ) {
			continue;
		}
		if ( is_array( $values ) && 1 === count( $values ) ) {
			$clean_meta[ $key ] = maybe_unserialize( $values[0] );
		} else {
			$clean_meta[ $key ] = array_map( 'maybe_unserialize', (array) $values );
		}
	}

	return $clean_meta;
}

/**
 * 3. Return theme posts, pages, custom post types, and non-protected metadata.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response
 */
function planning_vpdl_get_theme_data_callback( $request ) {
	$post_type = sanitize_key( (string) $request->get_param( 'post_type' ) );
	$per_page  = max( 1, min( 100, (int) $request->get_param( 'per_page' ) ) );
	$paged     = max( 1, (int) $request->get_param( 'page' ) );

	if ( ! empty( $post_type ) && post_type_exists( $post_type ) && 'attachment' !== $post_type ) {
		$types = array( $post_type );
	} else {
		$cpts = get_post_types(
			array(
				'public'   => true,
				'_builtin' => false,
			),
			'names'
		);
		$types = array_merge( array( 'post', 'page' ), array_values( $cpts ) );
	}

	$query = new WP_Query(
		array(
			'post_type'              => $types,
			'post_status'            => 'publish',
			'posts_per_page'         => $per_page,
			'paged'                  => $paged,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'update_post_term_cache' => false,
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		foreach ( $query->posts as $post ) {
			$items[] = array(
				'id'        => (int) $post->ID,
				'title'     => get_the_title( $post ),
				'slug'      => $post->post_name,
				'type'      => $post->post_type,
				'excerpt'   => wp_strip_all_tags( get_the_excerpt( $post ) ),
				'content'   => apply_filters( 'the_content', $post->post_content ),
				'permalink' => get_permalink( $post ),
				'date'      => $post->post_date,
				'meta'      => planning_vpdl_get_public_post_meta( $post->ID ),
			);
		}
	}
	wp_reset_postdata();

	return new WP_REST_Response(
		array(
			'source_site'  => home_url(),
			'active_theme' => wp_get_theme()->get( 'Name' ),
			'page'         => $paged,
			'per_page'     => $per_page,
			'total_items'  => (int) $query->found_posts,
			'total_pages'  => (int) $query->max_num_pages,
			'items'        => $items,
			'fetched_at'   => current_time( 'c' ),
		),
		200
	);
}

/**
 * 4. Helper to fetch data from pulse.vpdl.co.uk plugin REST API (with caching).
 *
 * @param string $endpoint_path Relative REST path under pulse/v1 (e.g. '/pulse-data').
 * @param array  $query_args    Optional query parameters.
 * @param int    $cache_ttl     Cache duration in seconds (default 60s).
 * @return array|WP_Error
 */
function planning_vpdl_fetch_pulse_data( $endpoint_path = '/pulse-data', $query_args = array(), $cache_ttl = 60 ) {
	$pulse_base_url = defined( 'VPDL_PULSE_SITE_URL' )
		? untrailingslashit( VPDL_PULSE_SITE_URL )
		: 'https://pulse.vpdl.co.uk';

	$api_key = defined( 'VPDL_SHARED_API_KEY' ) ? (string) VPDL_SHARED_API_KEY : '';
	if ( empty( $api_key ) ) {
		return new WP_Error( 'missing_api_key', __( 'VPDL_SHARED_API_KEY is not defined.', 'vpdl-theme' ) );
	}

	$url = $pulse_base_url . '/wp-json/pulse/v1/' . ltrim( $endpoint_path, '/' );
	if ( ! empty( $query_args ) && is_array( $query_args ) ) {
		$url = add_query_arg( $query_args, $url );
	}

	$cache_key = 'vpdl_pulse_' . md5( $url );
	if ( $cache_ttl > 0 ) {
		$cached = get_transient( $cache_key );
		if ( false !== $cached ) {
			return $cached;
		}
	}

	$response = wp_remote_get(
		$url,
		array(
			'timeout' => 15,
			'headers' => array(
				'X-VPDL-API-Key' => $api_key,
				'Accept'         => 'application/json',
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$code = wp_remote_retrieve_response_code( $response );
	$body = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( $code < 200 || $code >= 300 ) {
		return new WP_Error(
			'pulse_api_error',
			/* translators: %d: HTTP response status code */
			sprintf( __( 'Pulse API returned status %d.', 'vpdl-theme' ), $code ),
			array(
				'status' => $code,
				'body'   => $body,
			)
		);
	}

	if ( $cache_ttl > 0 ) {
		set_transient( $cache_key, $body, $cache_ttl );
	}

	return is_array( $body ) ? $body : array();
}

/**
 * 5. Direct Cache-Proof AJAX Auth for VPDL Client Portal.
 *
 * @return void
 */
function vpdl_ajax_portal_direct_auth() {
	if ( isset( $_POST['nonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'vpdl_portal_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page and try again.', 'vpdl-theme' ) ), 403 );
	}

	$mode         = isset( $_POST['mode'] ) ? sanitize_key( wp_unslash( $_POST['mode'] ) ) : '';
	$default_url  = vpdl_get_client_portal_url();
	$raw_redirect = isset( $_POST['portal_url'] ) ? esc_url_raw( wp_unslash( $_POST['portal_url'] ) ) : $default_url;
	$portal_url   = wp_validate_redirect( $raw_redirect, $default_url );

	vpdl_theme_activate_roles();

	if ( 'login' === $mode ) {
		$user_login = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
		$password   = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';
		$remember   = ! empty( $_POST['rememberme'] );

		if ( '' === $user_login || '' === $password ) {
			wp_send_json_error( array( 'message' => __( 'Please enter both your email/username and password.', 'vpdl-theme' ) ) );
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
			wp_send_json_error( array( 'message' => __( 'Invalid email/username or password. Please try again.', 'vpdl-theme' ) ) );
		}

		wp_set_current_user( $signed_in->ID );
		wp_set_auth_cookie( $signed_in->ID, $remember, is_ssl() );

		wp_send_json_success(
			array(
				'message'  => __( 'Signed in successfully. Redirecting...', 'vpdl-theme' ),
				'redirect' => esc_url_raw( $portal_url ),
			)
		);
	}

	if ( 'register' === $mode ) {
		$full_name = isset( $_POST['client_name'] ) ? sanitize_text_field( wp_unslash( $_POST['client_name'] ) ) : '';
		$email     = isset( $_POST['client_email'] ) ? sanitize_email( wp_unslash( $_POST['client_email'] ) ) : '';
		$pass_one  = isset( $_POST['client_password'] ) ? (string) wp_unslash( $_POST['client_password'] ) : '';
		$pass_two  = isset( $_POST['client_password_confirm'] ) ? (string) wp_unslash( $_POST['client_password_confirm'] ) : '';

		if ( ! is_email( $email ) ) {
			wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'vpdl-theme' ) ) );
		}
		if ( strlen( $pass_one ) < 8 ) {
			wp_send_json_error( array( 'message' => __( 'Password must be at least 8 characters long.', 'vpdl-theme' ) ) );
		}
		if ( $pass_one !== $pass_two ) {
			wp_send_json_error( array( 'message' => __( 'Passwords do not match. Please re-type your password accurately.', 'vpdl-theme' ) ) );
		}
		if ( email_exists( $email ) ) {
			wp_send_json_error( array( 'message' => __( 'An account with this email already exists. Please log in instead.', 'vpdl-theme' ) ) );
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
			wp_send_json_error( array( 'message' => $new_user_id->get_error_message() ) );
		}

		wp_set_current_user( $new_user_id );
		wp_set_auth_cookie( $new_user_id, true, is_ssl() );

		wp_send_json_success(
			array(
				'message'  => __( 'Account created successfully. Redirecting...', 'vpdl-theme' ),
				'redirect' => esc_url_raw( $portal_url ),
			)
		);
	}

	wp_send_json_error( array( 'message' => __( 'Invalid request.', 'vpdl-theme' ) ) );
}
add_action( 'wp_ajax_nopriv_vpdl_portal_direct_auth', 'vpdl_ajax_portal_direct_auth' );
add_action( 'wp_ajax_vpdl_portal_direct_auth', 'vpdl_ajax_portal_direct_auth' );

/**
 * 6. Client Portal Password Update AJAX Handler.
 *
 * @return void
 */
function vpdl_ajax_portal_update_password() {
	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => __( 'You must be signed in to update your password.', 'vpdl-theme' ) ), 401 );
	}

	if ( isset( $_POST['nonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'vpdl_portal_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page and try again.', 'vpdl-theme' ) ), 403 );
	}

	$current_pass = isset( $_POST['current_password'] ) ? (string) wp_unslash( $_POST['current_password'] ) : '';
	$new_pass     = isset( $_POST['new_password'] ) ? (string) wp_unslash( $_POST['new_password'] ) : '';
	$confirm_pass = isset( $_POST['confirm_password'] ) ? (string) wp_unslash( $_POST['confirm_password'] ) : '';

	if ( '' === $current_pass || '' === $new_pass || '' === $confirm_pass ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in current password, new password, and confirm password.', 'vpdl-theme' ) ) );
	}

	if ( strlen( $new_pass ) < 8 ) {
		wp_send_json_error( array( 'message' => __( 'New password must be at least 8 characters long.', 'vpdl-theme' ) ) );
	}

	if ( $new_pass !== $confirm_pass ) {
		wp_send_json_error( array( 'message' => __( 'New password and confirmation password do not match.', 'vpdl-theme' ) ) );
	}

	$user = wp_get_current_user();
	if ( ! $user || ! wp_check_password( $current_pass, $user->user_pass, $user->ID ) ) {
		wp_send_json_error( array( 'message' => __( 'Your current password is incorrect.', 'vpdl-theme' ) ) );
	}

	wp_set_password( $new_pass, $user->ID );
	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, true, is_ssl() );

	wp_send_json_success(
		array(
			'message' => __( 'Your password has been updated successfully.', 'vpdl-theme' ),
		)
	);
}
add_action( 'wp_ajax_vpdl_portal_update_password', 'vpdl_ajax_portal_update_password' );

/**
 * 7. Dynamic Website Helpers (Pulse API Bridge + Local Option Fallback).
 */

/**
 * Fetch Quote Calculator settings & repeaters from Pulse API with caching & local fallback.
 *
 * @param string $key     Option suffix (without 'vpdl_web_' prefix).
 * @param mixed  $default Default fallback value.
 * @return mixed
 */
function vpdl_get_calculator_setting( $key, $default = '' ) {
	static $remote_settings = null;

	if ( null === $remote_settings ) {
		$remote_settings = array();

		if ( function_exists( 'planning_vpdl_fetch_pulse_data' ) ) {
			$remote = planning_vpdl_fetch_pulse_data(
				'/pulse-data',
				array( 'resource' => 'calculator' ),
				300
			);

			if ( ! is_wp_error( $remote ) && is_array( $remote ) ) {
				if ( isset( $remote['calculator'] ) && is_array( $remote['calculator'] ) ) {
					$remote_settings = $remote['calculator'];
				} elseif ( isset( $remote['settings'] ) && is_array( $remote['settings'] ) ) {
					$remote_settings = $remote['settings'];
				} else {
					$remote_settings = $remote;
				}
			}
		}
	}

	if ( isset( $remote_settings[ $key ] ) && '' !== $remote_settings[ $key ] ) {
		return $remote_settings[ $key ];
	}

	$full_key = 'vpdl_web_' . $key;
	if ( isset( $remote_settings[ $full_key ] ) && '' !== $remote_settings[ $full_key ] ) {
		return $remote_settings[ $full_key ];
	}

	$local = get_option( $full_key, null );
	if ( null !== $local && false !== $local && '' !== $local ) {
		return $local;
	}

	return $default;
}

/**
 * Fetch all active Careers from Pulse API with local fallback.
 *
 * @return array
 */
function vpdl_get_all_careers() {
	if ( function_exists( 'planning_vpdl_fetch_pulse_data' ) ) {
		$remote = planning_vpdl_fetch_pulse_data(
			'/pulse-data',
			array(
				'resource' => 'careers',
				'limit'    => 100,
			),
			300
		);

		if ( ! is_wp_error( $remote ) && is_array( $remote ) ) {
			if ( ! empty( $remote['careers'] ) && is_array( $remote['careers'] ) ) {
				return array_values( $remote['careers'] );
			}
			if ( ! empty( $remote['items'] ) && is_array( $remote['items'] ) ) {
				return array_values( $remote['items'] );
			}
		}
	}

	$local = get_option( 'vpdl_web_careers_list', array() );
	return is_array( $local ) ? array_values( $local ) : array();
}

/**
 * Fetch Projects bundle (list, stats, gallery, hubs, settings) from Pulse API with local fallback.
 *
 * @return array
 */
function vpdl_get_projects_bundle() {
	if ( function_exists( 'planning_vpdl_fetch_pulse_data' ) ) {
		$remote = planning_vpdl_fetch_pulse_data(
			'/pulse-data',
			array(
				'resource' => 'projects',
				'limit'    => 100,
			),
			300
		);

		if ( ! is_wp_error( $remote ) && is_array( $remote ) ) {
			return isset( $remote['projects_data'] ) && is_array( $remote['projects_data'] )
				? $remote['projects_data']
				: $remote;
		}
	}

	return array(
		'projects'      => array_values( (array) get_option( 'vpdl_web_projects_list', array() ) ),
		'stats'         => (array) get_option( 'vpdl_web_proj_stats', array() ),
		'gallery'       => (array) get_option( 'vpdl_web_proj_gallery', array() ),
		'hubs'          => (array) get_option( 'vpdl_web_proj_hubs', array() ),
		'hero_kicker'   => get_option( 'vpdl_web_proj_hero_kicker', '' ),
		'hero_title'    => get_option( 'vpdl_web_proj_hero_title', '' ),
		'hero_lead'     => get_option( 'vpdl_web_proj_hero_lead', '' ),
		'map_embed_url' => get_option( 'vpdl_web_proj_map_embed_url', '' ),
	);
}

/**
 * Fetch Services bundle (services, tariffs, faqs, settings) from Pulse API with local fallback.
 *
 * @return array
 */
function vpdl_get_services_bundle() {
	if ( function_exists( 'planning_vpdl_fetch_pulse_data' ) ) {
		$remote = planning_vpdl_fetch_pulse_data(
			'/pulse-data',
			array(
				'resource' => 'services',
				'limit'    => 100,
			),
			300
		);

		if ( ! is_wp_error( $remote ) && is_array( $remote ) ) {
			return isset( $remote['services_data'] ) && is_array( $remote['services_data'] )
				? $remote['services_data']
				: $remote;
		}
	}

	return array(
		'services'      => array_values( (array) get_option( 'vpdl_web_services_list', array() ) ),
		'tariffs'       => (array) get_option( 'vpdl_web_srv_tariffs', array() ),
		'faqs'          => (array) get_option( 'vpdl_web_srv_faqs', array() ),
		'hero_tag'      => get_option( 'vpdl_web_srv_hero_tag', '' ),
		'hero_title'    => get_option( 'vpdl_web_srv_hero_title', '' ),
		'hero_lead'     => get_option( 'vpdl_web_srv_hero_lead', '' ),
		'phone_display' => get_option( 'vpdl_web_srv_phone_display', '' ),
		'phone_link'    => get_option( 'vpdl_web_srv_phone_link', '' ),
		'hours'         => get_option( 'vpdl_web_srv_hours', '' ),
	);
}

// $vpdl_theme_settings_file = get_template_directory() . '/inc/theme-settings.php';
// if ( file_exists( $vpdl_theme_settings_file ) ) {
// 	require_once $vpdl_theme_settings_file;
// }