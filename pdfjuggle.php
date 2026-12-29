<?php
/**
 * Plugin Name:       PDFJuggle — PDF Tools
 * Plugin URI:        https://pdfjuggle.com/
 * Description:       Add free & premium PDF tool cards (Merge, Split, Compress, PDF to Word, Sign, OCR and more) to any page with a shortcode. Connect your free PDFJuggle account to unlock premium tools. Tools run on pdfjuggle.com in the visitor's browser — files are never uploaded to your site or any server.
 * Version:           1.2.2
 * Author:            PDFJuggle
 * Author URI:        https://pdfjuggle.com/about
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pdfjuggle-pdf-tools
 * Requires at least: 5.0
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The catalogue of PDFJuggle tools this plugin can link to.
 * slug => array( name, desc, icon (SVG path data, 24x24), premium (bool) ).
 * Slugs match the tool pages on pdfjuggle.com.
 */
function pdfjuggle_tools() {
	return array(
		'merge-pdf'          => array(
			'name'    => 'Merge PDF',
			'desc'    => 'Combine PDFs into one file',
			'icon'    => '<rect x="3" y="7" width="12" height="14" rx="2"/><path d="M7 7V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-2"/>',
			'premium' => false,
		),
		'split-pdf'          => array(
			'name'    => 'Split PDF',
			'desc'    => 'Split a PDF into pages',
			'icon'    => '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M8.5 8.5 20 20M8.5 15.5 20 4"/>',
			'premium' => false,
		),
		'compress-pdf'       => array(
			'name'    => 'Compress PDF',
			'desc'    => 'Reduce PDF file size',
			'icon'    => '<path d="M9 3H5a2 2 0 0 0-2 2v4M15 3h4a2 2 0 0 1 2 2v4M9 21H5a2 2 0 0 1-2-2v-4M15 21h4a2 2 0 0 0 2-2v-4"/><path d="M12 8v8M9 13l3 3 3-3"/>',
			'premium' => false,
		),
		'pdf-to-word'        => array(
			'name'    => 'PDF to Word',
			'desc'    => 'Convert PDF to editable Word',
			'icon'    => '<path d="M6 2h8l4 4v16H6z"/><path d="M14 2v4h4"/><path d="M9 12l1.5 5L12 13l1.5 4L15 12"/>',
			'premium' => false,
		),
		'word-to-pdf'        => array(
			'name'    => 'Word to PDF',
			'desc'    => 'Convert Word to PDF',
			'icon'    => '<path d="M6 2h8l4 4v16H6z"/><path d="M14 2v4h4"/><path d="M9 13h6M13 10l3 3-3 3"/>',
			'premium' => false,
		),
		'pdf-to-excel'       => array(
			'name'    => 'PDF to Excel',
			'desc'    => 'Convert PDF tables to Excel',
			'icon'    => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M4 9h16M4 15h16M10 9v12M16 9v12"/>',
			'premium' => false,
		),
		'pdf-to-jpg'         => array(
			'name'    => 'PDF to JPG',
			'desc'    => 'Convert PDF pages to images',
			'icon'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10" r="1.5"/><path d="M21 15l-5-5-9 9"/>',
			'premium' => false,
		),
		'jpg-to-pdf'         => array(
			'name'    => 'JPG to PDF',
			'desc'    => 'Convert images to PDF',
			'icon'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10" r="1.5"/><path d="M21 15l-5-5-9 9"/><path d="M12 21v-4"/>',
			'premium' => false,
		),
		'sign-pdf'           => array(
			'name'    => 'Sign PDF',
			'desc'    => 'Sign a PDF online',
			'icon'    => '<path d="M17 3a2.8 2.8 0 1 1 4 4L8 20l-5 1 1-5z"/>',
			'premium' => true,
		),
		'pdf-ocr'            => array(
			'name'    => 'OCR (Scan to Text)',
			'desc'    => 'Extract text from scans',
			'icon'    => '<path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3"/><path d="M7 12h10"/>',
			'premium' => true,
		),
		'protect-pdf'        => array(
			'name'    => 'Protect PDF',
			'desc'    => 'Password-protect a PDF',
			'icon'    => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
			'premium' => true,
		),
		'rotate-pdf'         => array(
			'name'    => 'Rotate PDF',
			'desc'    => 'Rotate PDF pages',
			'icon'    => '<path d="M21 12a9 9 0 1 1-2.6-6.4M21 3v6h-6"/>',
			'premium' => false,
		),
		'extract-pages'      => array(
			'name'    => 'Extract Pages',
			'desc'    => 'Extract pages from a PDF',
			'icon'    => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M12 18v-6M9 15l3-3 3 3"/>',
			'premium' => false,
		),
		'delete-pdf-pages'   => array(
			'name'    => 'Delete Pages',
			'desc'    => 'Remove pages from a PDF',
			'icon'    => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/>',
			'premium' => false,
		),
		'ai-pdf-summarizer'  => array(
			'name'    => 'AI Summarizer',
			'desc'    => 'AI summary of any PDF',
			'icon'    => '<path d="M12 3l1.8 4.6L18 9l-4.2 1.4L12 15l-1.8-4.6L6 9l4.2-1.4z"/><path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9z"/>',
			'premium' => true,
		),
		'translate-pdf'      => array(
			'name'    => 'Translate PDF',
			'desc'    => 'Translate a PDF document',
			'icon'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.9 5.7 3.9 9s-1.4 6.4-3.9 9c-2.5-2.6-3.9-5.7-3.9-9S9.5 5.6 12 3z"/>',
			'premium' => true,
		),
		'edit-pdf'           => array(
			'name'    => 'Edit PDF',
			'desc'    => 'Edit PDF text & pages',
			'icon'    => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/><path d="M15.5 13.5l-4.5 4.5-2 .5.5-2 4.5-4.5a1.4 1.4 0 0 1 2 2z"/>',
			'premium' => true,
		),
		'watermark-pdf'      => array(
			'name'    => 'Watermark PDF',
			'desc'    => 'Add a watermark to a PDF',
			'icon'    => '<path d="M12 3s6 6.2 6 10a6 6 0 0 1-12 0c0-3.8 6-10 6-10z"/>',
			'premium' => false,
		),
		'add-page-numbers'   => array(
			'name'    => 'Page Numbers',
			'desc'    => 'Add page numbers to a PDF',
			'icon'    => '<path d="M9 3 7 21M17 3l-2 18M4 8h17M3 16h17"/>',
			'premium' => false,
		),
		'pdf-to-ppt'         => array(
			'name'    => 'PDF to PPT',
			'desc'    => 'Convert PDF to PowerPoint',
			'icon'    => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M12 16v3M8 21l4-2 4 2"/>',
			'premium' => false,
		),
		'excel-to-pdf'       => array(
			'name'    => 'Excel to PDF',
			'desc'    => 'Convert Excel to PDF',
			'icon'    => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M4 9h16M4 15h16M10 9v6M16 9v6"/><path d="M9 18h6M13 15.5l2.5 2.5-2.5 2.5"/>',
			'premium' => false,
		),
		'compress-image'     => array(
			'name'    => 'Compress Image',
			'desc'    => 'Reduce image file size',
			'icon'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10" r="1.5"/><path d="M21 15l-5-5-9 9"/><path d="M12 8v5M10 11l2 2 2-2"/>',
			'premium' => false,
		),
		'background-remover' => array(
			'name'    => 'Background Remover',
			'desc'    => 'Remove image backgrounds',
			'icon'    => '<path d="M7 21h13M5 15l9-9 5 5-6 6H8z"/>',
			'premium' => false,
		),
		'qr-code-generator'  => array(
			'name'    => 'QR Code Generator',
			'desc'    => 'Create QR codes free',
			'icon'    => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM21 14v.01M14 21v.01M18 18h3v3h-3z"/>',
			'premium' => false,
		),
	);
}

/**
 * Slugs of the premium tools (mirrors the premium list on pdfjuggle.com).
 */
function pdfjuggle_premium_tools() {
	$premium = array();
	foreach ( pdfjuggle_tools() as $slug => $tool ) {
		if ( ! empty( $tool['premium'] ) ) {
			$premium[] = $slug;
		}
	}
	return $premium;
}

/**
 * Default settings.
 */
function pdfjuggle_defaults() {
	return array(
		'tools'   => array_keys( pdfjuggle_tools() ),
		'color'   => '#FF2E93',
		'new_tab' => 1,
	);
}

/**
 * Get saved settings merged with defaults.
 */
function pdfjuggle_settings() {
	$saved = get_option( 'pdfjuggle_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( pdfjuggle_defaults(), $saved );
}

/**
 * Build the URL of a tool page on pdfjuggle.com.
 */
function pdfjuggle_tool_url( $slug ) {
	return 'https://pdfjuggle.com/' . $slug;
}

/**
 * Get the connected PDFJuggle account (sanitized), or an empty array.
 */
function pdfjuggle_account() {
	$account = get_option( 'pdfjuggle_account', array() );
	if ( ! is_array( $account ) || empty( $account['token'] ) ) {
		return array();
	}
	return $account;
}

/**
 * Whether the connected account is on the Premium plan.
 */
function pdfjuggle_is_premium() {
	$account = pdfjuggle_account();
	return ! empty( $account ) && isset( $account['plan'] ) && 'premium' === $account['plan'];
}

/**
 * Call the PDFJuggle plugin API (server-side, JSON).
 *
 * @param string $endpoint e.g. 'plugin-login.php'.
 * @param array  $payload  Request body.
 * @return array Decoded response, always with an 'ok' key.
 */
function pdfjuggle_api_request( $endpoint, $payload ) {
	$response = wp_remote_post(
		'https://pdfjuggle.com/api/' . $endpoint,
		array(
			'timeout' => 15,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $payload ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return array(
			'ok'    => false,
			'error' => $response->get_error_message(),
		);
	}

	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) || ! isset( $data['ok'] ) ) {
		return array(
			'ok'    => false,
			'error' => __( 'Unexpected response from PDFJuggle. Please try again.', 'pdfjuggle-pdf-tools' ),
		);
	}
	return $data;
}

/**
 * Sanitize an API status payload into the stored account array.
 *
 * @param array       $data  API response.
 * @param string|null $token Token to keep (login response carries it; status does not).
 * @return array
 */
function pdfjuggle_sanitize_account( $data, $token = null ) {
	$plan = isset( $data['plan'] ) && 'premium' === $data['plan'] ? 'premium' : 'free';

	$premium_tools = array();
	if ( isset( $data['premium_tools'] ) && is_array( $data['premium_tools'] ) ) {
		$premium_tools = array_map( 'sanitize_key', $data['premium_tools'] );
	}

	return array(
		'token'         => null !== $token ? sanitize_text_field( $token ) : '',
		'email'         => isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '',
		'name'          => isset( $data['name'] ) ? sanitize_text_field( $data['name'] ) : '',
		'plan'          => $plan,
		'billing_label' => isset( $data['billing_label'] ) ? sanitize_text_field( $data['billing_label'] ) : '',
		'purchased'     => isset( $data['purchased'] ) ? sanitize_text_field( $data['purchased'] ) : '',
		'expires'       => isset( $data['expires'] ) ? sanitize_text_field( $data['expires'] ) : '',
		'days_left'     => isset( $data['days_left'] ) ? absint( $data['days_left'] ) : 0,
		'premium_tools' => $premium_tools,
	);
}

/**
 * Small inline SVG icon (stroke style, currentColor).
 *
 * @param string $paths SVG inner markup (from the tool catalogue).
 * @param int    $size  Icon size in px.
 * @return string
 */
function pdfjuggle_svg_icon( $paths, $size = 22 ) {
	return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
}

/**
 * Crown SVG used in the PREMIUM badge.
 */
function pdfjuggle_crown_svg() {
	return '<svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M3 8l4.2 3.8L12 5l4.8 6.8L21 8l-1.6 9.5H4.6z"/><rect x="5" y="19.5" width="14" height="2" rx="1"/></svg>';
}

/**
 * Render one tool card.
 */
function pdfjuggle_card( $slug, $settings ) {
	$tools = pdfjuggle_tools();
	if ( ! isset( $tools[ $slug ] ) ) {
		return '';
	}
	$tool      = $tools[ $slug ];
	$is_prem   = ! empty( $tool['premium'] );
	$unlocked  = ! $is_prem || pdfjuggle_is_premium();
	$color     = isset( $settings['color'] ) ? $settings['color'] : '#FF2E93';

	if ( $unlocked ) {
		$href   = pdfjuggle_tool_url( $slug );
		$target = ! empty( $settings['new_tab'] ) ? ' target="_blank" rel="noopener"' : '';
		$class  = 'pdfjuggle-card' . ( $is_prem ? ' is-premium' : '' );
		$title  = '';
	} else {
		$href   = 'https://pdfjuggle.com/pricing';
		$target = ' target="_blank" rel="noopener"';
		$class  = 'pdfjuggle-card is-premium is-locked';
		$title  = ' title="' . esc_attr__( 'Premium tool — upgrade to unlock', 'pdfjuggle-pdf-tools' ) . '"';
	}

	if ( $is_prem ) {
		$badge = '<span class="pdfjuggle-badge pdfjuggle-badge-premium">' . pdfjuggle_crown_svg() . esc_html__( 'Premium', 'pdfjuggle-pdf-tools' ) . '</span>';
	} else {
		$badge = '<span class="pdfjuggle-badge pdfjuggle-badge-free">' . esc_html__( 'Free', 'pdfjuggle-pdf-tools' ) . '</span>';
	}

	$lock = '';
	if ( ! $unlocked ) {
		$lock = '<span class="pdfjuggle-card-lock">' . pdfjuggle_svg_icon( '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>', 14 ) . '</span>';
	}

	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $href ) . '"' . $target . $title . ' style="--pdfjuggle-accent:' . esc_attr( $color ) . '">'
		. '<span class="pdfjuggle-card-icon">' . pdfjuggle_svg_icon( $tool['icon'] ) . '</span>'
		. '<span class="pdfjuggle-card-text">'
		. '<span class="pdfjuggle-card-name">' . esc_html( $tool['name'] ) . '</span>'
		. '<span class="pdfjuggle-card-desc">' . esc_html( $tool['desc'] ) . '</span>'
		. '</span>'
		. $badge
		. $lock
		. '</a>';
}

/**
 * Shortcode: [pdfjuggle] — grid of tool cards.
 * Attributes:
 *   tools   = comma-separated slugs to show (default: the ones enabled in Settings)
 *   columns = number of columns, 1-4 (default 3)
 */
function pdfjuggle_shortcode( $atts ) {
	$settings = pdfjuggle_settings();
	$atts     = shortcode_atts(
		array(
			'tools'   => '',
			'columns' => '3',
		),
		$atts,
		'pdfjuggle-pdf-tools'
	);

	if ( '' !== $atts['tools'] ) {
		$slugs = array_map( 'sanitize_key', array_map( 'trim', explode( ',', $atts['tools'] ) ) );
	} else {
		$slugs = isset( $settings['tools'] ) && is_array( $settings['tools'] ) ? $settings['tools'] : array();
	}

	$columns = (int) $atts['columns'];
	if ( $columns < 1 ) {
		$columns = 1;
	}
	if ( $columns > 4 ) {
		$columns = 4;
	}

	$cards = '';
	foreach ( $slugs as $slug ) {
		$cards .= pdfjuggle_card( $slug, $settings );
	}
	if ( '' === $cards ) {
		return '';
	}

	return '<div class="pdfjuggle-grid pdfjuggle-cols-' . esc_attr( $columns ) . '">' . $cards . '</div>'
		. '<p class="pdfjuggle-note">' . esc_html__( 'Powered by PDFJuggle — free PDF tools. Files are processed in your browser and never uploaded.', 'pdfjuggle-pdf-tools' ) . '</p>';
}
add_shortcode( 'pdfjuggle-pdf-tools', 'pdfjuggle_shortcode' );

/**
 * Shortcode: [pdfjuggle_tool slug="merge-pdf"] — a single tool card/button.
 */
function pdfjuggle_tool_shortcode( $atts ) {
	$settings = pdfjuggle_settings();
	$atts     = shortcode_atts(
		array(
			'slug' => 'merge-pdf',
		),
		$atts,
		'pdfjuggle_tool'
	);
	return pdfjuggle_card( sanitize_key( $atts['slug'] ), $settings );
}
add_shortcode( 'pdfjuggle_tool', 'pdfjuggle_tool_shortcode' );

/**
 * Load the small stylesheet (only on the front end).
 */
function pdfjuggle_enqueue_styles() {
	wp_enqueue_style(
		'pdfjuggle-pdf-tools',
		plugins_url( 'assets/pdfjuggle.css', __FILE__ ),
		array(),
		'1.2.2'
	);
}
add_action( 'wp_enqueue_scripts', 'pdfjuggle_enqueue_styles' );

/**
 * Register the settings page under Settings → PDFJuggle.
 */
function pdfjuggle_admin_menu() {
	add_options_page(
		__( 'PDFJuggle Settings', 'pdfjuggle-pdf-tools' ),
		__( 'PDFJuggle', 'pdfjuggle-pdf-tools' ),
		'manage_options',
		'pdfjuggle-pdf-tools',
		'pdfjuggle_settings_page'
	);
}
add_action( 'admin_menu', 'pdfjuggle_admin_menu' );

/**
 * Register the settings with a sanitization callback.
 */
function pdfjuggle_register_settings() {
	register_setting(
		'pdfjuggle_options',
		'pdfjuggle_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'pdfjuggle_sanitize_settings',
			'default'           => pdfjuggle_defaults(),
		)
	);
}
add_action( 'admin_init', 'pdfjuggle_register_settings' );

/**
 * Sanitize submitted settings.
 */
function pdfjuggle_sanitize_settings( $input ) {
	$clean  = array();
	$valid  = array_keys( pdfjuggle_tools() );

	$tools = array();
	if ( isset( $input['tools'] ) && is_array( $input['tools'] ) ) {
		foreach ( $input['tools'] as $slug ) {
			$slug = sanitize_key( $slug );
			if ( in_array( $slug, $valid, true ) ) {
				$tools[] = $slug;
			}
		}
	}
	$clean['tools'] = $tools;

	$color = isset( $input['color'] ) ? sanitize_hex_color( $input['color'] ) : '';
	$clean['color'] = $color ? $color : '#FF2E93';

	$clean['new_tab'] = ! empty( $input['new_tab'] ) ? 1 : 0;

	return $clean;
}

/**
 * Redirect back to the settings page with a notice code (and optional message).
 */
function pdfjuggle_redirect_back( $notice, $message = '' ) {
	$args = array(
		'page'              => 'pdfjuggle-pdf-tools',
		'pdfjuggle_notice'  => sanitize_key( $notice ),
	);
	if ( '' !== $message ) {
		$args['pdfjuggle_msg'] = sanitize_text_field( $message );
	}
	wp_safe_redirect( add_query_arg( $args, admin_url( 'options-general.php' ) ) );
	exit;
}

/**
 * Handle the account login form (email + password, or email + plugin code).
 */
function pdfjuggle_handle_login() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'pdfjuggle-pdf-tools' ) );
	}
	check_admin_referer( 'pdfjuggle_login' );

	$email = isset( $_POST['pdfjuggle_email'] ) ? sanitize_email( wp_unslash( $_POST['pdfjuggle_email'] ) ) : '';
	$code  = isset( $_POST['pdfjuggle_code'] ) ? sanitize_text_field( wp_unslash( $_POST['pdfjuggle_code'] ) ) : '';
	// Passwords are sent over HTTPS only and are never stored; do not sanitize beyond unslashing.
	$password = isset( $_POST['pdfjuggle_password'] ) ? wp_unslash( $_POST['pdfjuggle_password'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	if ( '' === $email ) {
		pdfjuggle_redirect_back( 'login_failed', __( 'Please enter your PDFJuggle email address.', 'pdfjuggle-pdf-tools' ) );
	}

	if ( '' !== $code ) {
		$payload = array(
			'email'  => $email,
			'code'   => $code,
			'source' => 'wordpress',
		);
	} elseif ( '' !== $password ) {
		$payload = array(
			'email'    => $email,
			'password' => $password,
			'source'   => 'wordpress',
		);
	} else {
		pdfjuggle_redirect_back( 'login_failed', __( 'Please enter your password or a plugin code.', 'pdfjuggle-pdf-tools' ) );
	}

	$data = pdfjuggle_api_request( 'plugin-login.php', $payload );
	if ( empty( $data['ok'] ) || empty( $data['token'] ) ) {
		$error = isset( $data['error'] ) ? sanitize_text_field( $data['error'] ) : __( 'Login failed. Please check your details and try again.', 'pdfjuggle-pdf-tools' );
		pdfjuggle_redirect_back( 'login_failed', $error );
	}

	update_option( 'pdfjuggle_account', pdfjuggle_sanitize_account( $data, $data['token'] ) );
	pdfjuggle_redirect_back( 'connected' );
}
add_action( 'admin_post_pdfjuggle_login', 'pdfjuggle_handle_login' );

/**
 * Handle the "Refresh status" button.
 */
function pdfjuggle_handle_refresh() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'pdfjuggle-pdf-tools' ) );
	}
	check_admin_referer( 'pdfjuggle_refresh' );

	$account = pdfjuggle_account();
	if ( empty( $account ) ) {
		pdfjuggle_redirect_back( 'refresh_failed', __( 'No account is connected.', 'pdfjuggle-pdf-tools' ) );
	}

	$data = pdfjuggle_api_request( 'plugin-status.php', array( 'token' => $account['token'] ) );
	if ( empty( $data['ok'] ) ) {
		$error = isset( $data['error'] ) ? sanitize_text_field( $data['error'] ) : __( 'Could not refresh the account status.', 'pdfjuggle-pdf-tools' );
		pdfjuggle_redirect_back( 'refresh_failed', $error );
	}

	update_option( 'pdfjuggle_account', pdfjuggle_sanitize_account( $data, $account['token'] ) );
	pdfjuggle_redirect_back( 'refreshed' );
}
add_action( 'admin_post_pdfjuggle_refresh', 'pdfjuggle_handle_refresh' );

/**
 * Handle the "Disconnect" button.
 */
function pdfjuggle_handle_disconnect() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'pdfjuggle-pdf-tools' ) );
	}
	check_admin_referer( 'pdfjuggle_disconnect' );

	$account = pdfjuggle_account();
	if ( ! empty( $account ) ) {
		// Best effort: tell the server the token is no longer used.
		pdfjuggle_api_request( 'plugin-logout.php', array( 'token' => $account['token'] ) );
	}
	delete_option( 'pdfjuggle_account' );
	pdfjuggle_redirect_back( 'disconnected' );
}
add_action( 'admin_post_pdfjuggle_disconnect', 'pdfjuggle_handle_disconnect' );

/**
 * Admin styles for the settings page only.
 */
function pdfjuggle_admin_styles( $hook ) {
	if ( 'settings_page_pdfjuggle-pdf-tools' !== $hook ) {
		return;
	}
	wp_register_style( 'pdfjuggle-admin', false, array(), '1.2.2' );
	wp_enqueue_style( 'pdfjuggle-admin' );
	wp_add_inline_style(
		'pdfjuggle-admin',
		'.pdfjuggle-admin-header{display:flex;align-items:center;gap:14px;margin:10px 0 18px}'
		. '.pdfjuggle-admin-logo{display:flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:12px;background:#FF2E93;color:#fff;box-shadow:0 4px 14px rgba(255,46,147,.35)}'
		. '.pdfjuggle-admin-header h1{margin:0;padding:0;font-size:22px;line-height:1.2}'
		. '.pdfjuggle-admin-header .pdfjuggle-version{font-size:12px;color:#646970;background:#f0f0f1;border:1px solid #dcdcde;border-radius:999px;padding:2px 9px;margin-left:8px;vertical-align:middle}'
		. '.pdfjuggle-admin-header p{margin:2px 0 0;color:#50575e}'
		. '.pdfjuggle-section{max-width:820px;background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:20px 22px;margin:0 0 18px;box-shadow:0 1px 2px rgba(0,0,0,.04)}'
		. '.pdfjuggle-section>h2{margin:0 0 4px;font-size:16px}'
		. '.pdfjuggle-section>.description{margin:0 0 14px}'
		. '.pdfjuggle-profile{display:flex;gap:18px;flex-wrap:wrap;align-items:flex-start}'
		. '.pdfjuggle-avatar{display:flex;align-items:center;justify-content:center;width:64px;height:64px;border-radius:50%;background:#141414;color:#fff;font-size:26px;font-weight:700;flex:0 0 auto}'
		. '.pdfjuggle-profile-main{flex:1;min-width:260px}'
		. '.pdfjuggle-profile-name{font-size:17px;font-weight:600;margin:0}'
		. '.pdfjuggle-profile-email{color:#50575e;margin:2px 0 8px}'
		. '.pdfjuggle-plan-badge{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;border-radius:999px;padding:3px 10px}'
		. '.pdfjuggle-plan-free{background:#eef7ee;color:#1e7e34;border:1px solid #bfe3c6}'
		. '.pdfjuggle-plan-premium{background:#fff4d6;color:#8a6100;border:1px solid #f0d48a}'
		. '.pdfjuggle-profile-meta{display:flex;gap:26px;flex-wrap:wrap;margin-top:12px}'
		. '.pdfjuggle-profile-meta .pdfjuggle-meta-label{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#646970;margin-bottom:2px}'
		. '.pdfjuggle-profile-meta .pdfjuggle-meta-value{font-weight:600}'
		. '.pdfjuggle-days{margin-top:14px}'
		. '.pdfjuggle-days-number{font-size:30px;font-weight:800;line-height:1}'
		. '.pdfjuggle-days-label{font-size:12px;color:#646970;text-transform:uppercase;letter-spacing:.05em}'
		. '.pdfjuggle-progress{height:8px;border-radius:999px;background:#f0f0f1;overflow:hidden;margin-top:8px;max-width:420px}'
		. '.pdfjuggle-progress-bar{height:100%;background:#FF2E93;border-radius:999px}'
		. '.pdfjuggle-profile-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:16px;align-items:center}'
		. '.pdfjuggle-profile-actions form{margin:0}'
		. '.pdfjuggle-login-form .form-table th{width:150px}'
		. '.pdfjuggle-login-form input[type=email],.pdfjuggle-login-form input[type=password],.pdfjuggle-login-form input[type=text]{width:320px;max-width:100%}'
		. '.pdfjuggle-code-details{margin-top:14px;border-top:1px solid #f0f0f1;padding-top:12px}'
		. '.pdfjuggle-code-details summary{cursor:pointer;color:#2271b1;font-weight:600}'
		. '.pdfjuggle-tools-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px 14px}'
		. '@media(max-width:782px){.pdfjuggle-tools-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}'
		. '.pdfjuggle-tools-grid label{display:flex;align-items:center;gap:6px;padding:4px 0}'
		. '.pdfjuggle-premium-pill{display:inline-flex;align-items:center;gap:3px;font-size:9.5px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:#fff4d6;color:#8a6100;border:1px solid #f0d48a;border-radius:999px;padding:1px 7px;margin-left:4px}'
		. '.pdfjuggle-shortcode-help{background:#f6f7f7;border:1px solid #e2e4e7;border-radius:8px;padding:12px 16px;margin-top:16px}'
		. '.pdfjuggle-shortcode-help p{margin:6px 0}'
		. '.pdfjuggle-shortcode-help code{background:#fff;border:1px solid #e2e4e7;border-radius:4px;padding:1px 6px}'
	);
}
add_action( 'admin_enqueue_scripts', 'pdfjuggle_admin_styles' );

/**
 * Format an API date string for display.
 */
function pdfjuggle_format_date( $value ) {
	if ( '' === $value ) {
		return '—';
	}
	$timestamp = strtotime( $value );
	if ( false === $timestamp ) {
		return $value;
	}
	return date_i18n( get_option( 'date_format', 'F j, Y' ), $timestamp );
}

/**
 * Render the settings page.
 */
function pdfjuggle_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = pdfjuggle_settings();
	$tools    = pdfjuggle_tools();
	$enabled  = isset( $settings['tools'] ) && is_array( $settings['tools'] ) ? $settings['tools'] : array();
	$account  = pdfjuggle_account();
	$premium  = pdfjuggle_is_premium();

	// Notices from account actions.
	$notice = isset( $_GET['pdfjuggle_notice'] ) ? sanitize_key( wp_unslash( $_GET['pdfjuggle_notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$msg    = isset( $_GET['pdfjuggle_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['pdfjuggle_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<div class="wrap">
		<div class="pdfjuggle-admin-header">
			<span class="pdfjuggle-admin-logo"><?php echo pdfjuggle_svg_icon( '<path d="M6 2h8l4 4v16H6z"/><path d="M14 2v4h4"/><path d="M9 13h6M9 17h6"/>', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></span>
			<div>
				<h1><?php echo esc_html__( 'PDFJuggle', 'pdfjuggle-pdf-tools' ); ?><span class="pdfjuggle-version">v1.2.2</span></h1>
				<p><?php echo esc_html__( 'Free & premium PDF tools for your visitors — powered by pdfjuggle.com.', 'pdfjuggle-pdf-tools' ); ?></p>
			</div>
		</div>

		<?php if ( 'connected' === $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html__( 'Your PDFJuggle account is connected.', 'pdfjuggle-pdf-tools' ); ?></p></div>
		<?php elseif ( 'refreshed' === $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html__( 'Account status refreshed.', 'pdfjuggle-pdf-tools' ); ?></p></div>
		<?php elseif ( 'disconnected' === $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html__( 'Account disconnected. Premium tools are now locked for visitors.', 'pdfjuggle-pdf-tools' ); ?></p></div>
		<?php elseif ( 'login_failed' === $notice || 'refresh_failed' === $notice ) : ?>
			<div class="notice notice-error is-dismissible"><p><?php echo esc_html( '' !== $msg ? $msg : __( 'Something went wrong. Please try again.', 'pdfjuggle-pdf-tools' ) ); ?></p></div>
		<?php endif; ?>

		<div class="pdfjuggle-section">
			<h2><?php echo esc_html__( 'Account', 'pdfjuggle-pdf-tools' ); ?></h2>
			<?php if ( empty( $account ) ) : ?>
				<p class="description"><?php echo esc_html__( 'Connect your PDFJuggle account to unlock the premium tools for your visitors. Free tools work without an account.', 'pdfjuggle-pdf-tools' ); ?></p>
				<form class="pdfjuggle-login-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="pdfjuggle_login">
					<?php wp_nonce_field( 'pdfjuggle_login' ); ?>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="pdfjuggle-email"><?php echo esc_html__( 'Email', 'pdfjuggle-pdf-tools' ); ?></label></th>
							<td><input type="email" id="pdfjuggle-email" name="pdfjuggle_email" autocomplete="email" required></td>
						</tr>
						<tr>
							<th scope="row"><label for="pdfjuggle-password"><?php echo esc_html__( 'Password', 'pdfjuggle-pdf-tools' ); ?></label></th>
							<td>
								<input type="password" id="pdfjuggle-password" name="pdfjuggle_password" autocomplete="current-password">
								<p class="description"><?php echo esc_html__( 'Your pdfjuggle.com password. It is sent securely to PDFJuggle once and is never stored on this site.', 'pdfjuggle-pdf-tools' ); ?></p>
							</td>
						</tr>
					</table>
					<?php submit_button( __( 'Connect account', 'pdfjuggle-pdf-tools' ) ); ?>
				</form>

				<details class="pdfjuggle-code-details">
					<summary><?php echo esc_html__( 'Use a plugin code instead', 'pdfjuggle-pdf-tools' ); ?></summary>
					<form class="pdfjuggle-login-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="pdfjuggle_login">
						<?php wp_nonce_field( 'pdfjuggle_login' ); ?>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row"><label for="pdfjuggle-code-email"><?php echo esc_html__( 'Email', 'pdfjuggle-pdf-tools' ); ?></label></th>
								<td><input type="email" id="pdfjuggle-code-email" name="pdfjuggle_email" autocomplete="email" required></td>
							</tr>
							<tr>
								<th scope="row"><label for="pdfjuggle-code"><?php echo esc_html__( 'Plugin code', 'pdfjuggle-pdf-tools' ); ?></label></th>
								<td>
									<input type="text" id="pdfjuggle-code" name="pdfjuggle_code" autocomplete="off">
									<p class="description"><?php echo esc_html__( 'Find your plugin code in your profile on pdfjuggle.com.', 'pdfjuggle-pdf-tools' ); ?></p>
								</td>
							</tr>
						</table>
						<?php submit_button( __( 'Connect with code', 'pdfjuggle-pdf-tools' ), 'secondary' ); ?>
					</form>
				</details>
			<?php else : ?>
				<p class="description"><?php echo esc_html__( 'Your PDFJuggle account is connected.', 'pdfjuggle-pdf-tools' ); ?></p>
				<div class="pdfjuggle-profile">
					<?php
					$display_name = '' !== $account['name'] ? $account['name'] : $account['email'];
					$initial      = strtoupper( substr( $display_name, 0, 1 ) );
					?>
					<span class="pdfjuggle-avatar" aria-hidden="true"><?php echo esc_html( $initial ); ?></span>
					<div class="pdfjuggle-profile-main">
						<p class="pdfjuggle-profile-name"><?php echo esc_html( $display_name ); ?></p>
						<p class="pdfjuggle-profile-email"><?php echo esc_html( $account['email'] ); ?></p>
						<?php if ( $premium ) : ?>
							<span class="pdfjuggle-plan-badge pdfjuggle-plan-premium"><?php echo pdfjuggle_crown_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?><?php echo esc_html__( 'Premium', 'pdfjuggle-pdf-tools' ); ?></span>
						<?php else : ?>
							<span class="pdfjuggle-plan-badge pdfjuggle-plan-free"><?php echo esc_html__( 'Free', 'pdfjuggle-pdf-tools' ); ?></span>
						<?php endif; ?>

						<div class="pdfjuggle-profile-meta">
							<?php if ( '' !== $account['billing_label'] ) : ?>
								<span>
									<span class="pdfjuggle-meta-label"><?php echo esc_html__( 'Plan', 'pdfjuggle-pdf-tools' ); ?></span>
									<span class="pdfjuggle-meta-value"><?php echo esc_html( $account['billing_label'] ); ?></span>
								</span>
							<?php endif; ?>
							<?php if ( '' !== $account['purchased'] ) : ?>
								<span>
									<span class="pdfjuggle-meta-label"><?php echo esc_html__( 'Purchased', 'pdfjuggle-pdf-tools' ); ?></span>
									<span class="pdfjuggle-meta-value"><?php echo esc_html( pdfjuggle_format_date( $account['purchased'] ) ); ?></span>
								</span>
							<?php endif; ?>
							<?php if ( '' !== $account['expires'] ) : ?>
								<span>
									<span class="pdfjuggle-meta-label"><?php echo esc_html__( 'Expires', 'pdfjuggle-pdf-tools' ); ?></span>
									<span class="pdfjuggle-meta-value"><?php echo esc_html( pdfjuggle_format_date( $account['expires'] ) ); ?></span>
								</span>
							<?php endif; ?>
						</div>

						<?php if ( $premium ) : ?>
							<?php
							$days_left = (int) $account['days_left'];
							$percent   = 100;
							$start     = strtotime( $account['purchased'] );
							$end       = strtotime( $account['expires'] );
							if ( false !== $start && false !== $end && $end > $start ) {
								$percent = max( 0, min( 100, round( ( $days_left * DAY_IN_SECONDS ) / ( $end - $start ) * 100 ) ) );
							}
							?>
							<div class="pdfjuggle-days">
								<span class="pdfjuggle-days-number"><?php echo esc_html( number_format_i18n( $days_left ) ); ?></span>
								<span class="pdfjuggle-days-label"><?php echo esc_html__( 'days left', 'pdfjuggle-pdf-tools' ); ?></span>
								<div class="pdfjuggle-progress"><div class="pdfjuggle-progress-bar" style="width:<?php echo esc_attr( $percent ); ?>%"></div></div>
							</div>
						<?php endif; ?>

						<div class="pdfjuggle-profile-actions">
							<a class="button button-primary" href="https://pdfjuggle.com/pricing" target="_blank" rel="noopener"><?php echo esc_html( $premium ? __( 'Renew Premium', 'pdfjuggle-pdf-tools' ) : __( 'Upgrade to Premium', 'pdfjuggle-pdf-tools' ) ); ?></a>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<input type="hidden" name="action" value="pdfjuggle_refresh">
								<?php wp_nonce_field( 'pdfjuggle_refresh' ); ?>
								<?php submit_button( __( 'Refresh status', 'pdfjuggle-pdf-tools' ), 'secondary', 'submit', false ); ?>
							</form>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<input type="hidden" name="action" value="pdfjuggle_disconnect">
								<?php wp_nonce_field( 'pdfjuggle_disconnect' ); ?>
								<?php submit_button( __( 'Disconnect', 'pdfjuggle-pdf-tools' ), 'delete', 'submit', false ); ?>
							</form>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'pdfjuggle_options' ); ?>

			<div class="pdfjuggle-section">
				<h2><?php echo esc_html__( 'Tools', 'pdfjuggle-pdf-tools' ); ?></h2>
				<p class="description"><?php echo esc_html__( 'Choose which PDFJuggle tools appear when you use the [pdfjuggle] shortcode. Premium tools stay locked for visitors until a Premium account is connected above.', 'pdfjuggle-pdf-tools' ); ?></p>
				<div class="pdfjuggle-tools-grid">
					<?php foreach ( $tools as $slug => $tool ) : ?>
						<label>
							<input type="checkbox" name="pdfjuggle_settings[tools][]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $enabled, true ) ); ?>>
							<span><?php echo esc_html( $tool['name'] ); ?><?php if ( ! empty( $tool['premium'] ) ) : ?><span class="pdfjuggle-premium-pill"><?php echo pdfjuggle_crown_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?><?php echo esc_html__( 'Premium', 'pdfjuggle-pdf-tools' ); ?></span><?php endif; ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="pdfjuggle-section">
				<h2><?php echo esc_html__( 'Display', 'pdfjuggle-pdf-tools' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="pdfjuggle-color"><?php echo esc_html__( 'Accent colour', 'pdfjuggle-pdf-tools' ); ?></label></th>
						<td>
							<input type="color" id="pdfjuggle-color" name="pdfjuggle_settings[color]" value="<?php echo esc_attr( $settings['color'] ); ?>">
							<p class="description"><?php echo esc_html__( 'Used for the tool card icon, accent bar and hover state.', 'pdfjuggle-pdf-tools' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Open in new tab', 'pdfjuggle-pdf-tools' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="pdfjuggle_settings[new_tab]" value="1" <?php checked( ! empty( $settings['new_tab'] ) ); ?>>
								<?php echo esc_html__( 'Open tool pages in a new browser tab', 'pdfjuggle-pdf-tools' ); ?>
							</label>
						</td>
					</tr>
				</table>

				<div class="pdfjuggle-shortcode-help">
					<p><strong><?php echo esc_html__( 'Shortcodes', 'pdfjuggle-pdf-tools' ); ?></strong></p>
					<p><code>[pdfjuggle]</code> — <?php echo esc_html__( 'grid of the tools enabled above.', 'pdfjuggle-pdf-tools' ); ?></p>
					<p><code>[pdfjuggle tools="merge-pdf,split-pdf,compress-pdf" columns="3"]</code> — <?php echo esc_html__( 'grid with only the listed tools.', 'pdfjuggle-pdf-tools' ); ?></p>
					<p><code>[pdfjuggle_tool slug="merge-pdf"]</code> — <?php echo esc_html__( 'a single tool card.', 'pdfjuggle-pdf-tools' ); ?></p>
				</div>
			</div>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
