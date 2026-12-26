<?php
/**
 * Plugin Name:       WorldWeatherWeb Climate Widget
 * Plugin URI:        https://worldweatherweb.com/widget/
 * Description:       Add a free month-by-month climate card (temperatures, rain days, visit score) for 158 travel destinations to any post or page.
 * Version:           1.0.2
 * Author:            WorldWeatherWeb
 * Author URI:        https://worldweatherweb.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       worldweatherweb-climate-widget
 * Requires at least: 6.0
 * Requires PHP:      7.4
 *
 * @package WorldWeatherWeb_Climate_Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'WWW_CLIMATE_WIDGET_VERSION', '1.0.2' );
define( 'WWW_CLIMATE_WIDGET_SERVICE', 'https://worldweatherweb.com' );
// GitHub build: credit link ON by default (site owner can turn it off anytime
// in Settings -> Climate Widget). The WordPress.org SVN deploy workflow
// rewrites this to 'no' so the directory build stays strictly opt-in.
define( 'WWW_CLIMATE_WIDGET_CREDIT_DEFAULT', 'yes' );

/**
 * Bundled destination list (slug, name, label, best month).
 *
 * Bundled so the editor dropdown and shortcode validation work without
 * contacting the service. Climate figures themselves are loaded from the
 * WorldWeatherWeb service when a visitor views a page containing the widget;
 * see the "External services" section of readme.txt.
 *
 * @return array<string,array{slug:string,name:string,label:string,best_month:int,best_month_name:string}>
 */
function www_climate_widget_destinations() {
	static $destinations = null;
	if ( null !== $destinations ) {
		return $destinations;
	}
	$destinations = array();
	$file         = plugin_dir_path( __FILE__ ) . 'destinations.json';
	if ( is_readable( $file ) ) {
		$decoded = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local bundled file.
		if ( is_array( $decoded ) ) {
			foreach ( $decoded as $row ) {
				if ( ! empty( $row['slug'] ) ) {
					$destinations[ $row['slug'] ] = $row;
				}
			}
		}
	}
	return $destinations;
}

/**
 * Default credit-link preference for this build ('yes' or 'no').
 *
 * Filterable so site owners/developers can override the build default.
 *
 * @return string
 */
function www_climate_widget_credit_default() {
	$default = defined( 'WWW_CLIMATE_WIDGET_CREDIT_DEFAULT' ) ? WWW_CLIMATE_WIDGET_CREDIT_DEFAULT : 'no';
	$default = apply_filters( 'www_climate_widget_credit_default', $default );
	return 'yes' === $default ? 'yes' : 'no';
}

/**
 * Plugin settings with defaults.
 *
 * @return array{destination:string,size:string,credit:string}
 */
function www_climate_widget_settings() {
	$defaults = array(
		'destination' => 'bali',
		'size'        => 'article',
		'credit'      => www_climate_widget_credit_default(),
	);
	$saved    = get_option( 'www_climate_widget_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( $defaults, array_intersect_key( $saved, $defaults ) );
}

/**
 * Validate/normalise widget attributes from shortcode, block or settings.
 *
 * @param array $atts Raw attributes.
 * @return array{destination:string,size:string,credit:bool}
 */
function www_climate_widget_sanitize_atts( $atts ) {
	$settings     = www_climate_widget_settings();
	$destinations = www_climate_widget_destinations();

	$destination = isset( $atts['destination'] ) && '' !== $atts['destination']
		? sanitize_key( $atts['destination'] )
		: sanitize_key( $settings['destination'] );
	if ( ! isset( $destinations[ $destination ] ) ) {
		$destination = isset( $destinations['bali'] ) ? 'bali' : (string) array_key_first( $destinations );
	}

	$size = isset( $atts['size'] ) && '' !== $atts['size']
		? sanitize_key( $atts['size'] )
		: sanitize_key( $settings['size'] );
	if ( ! in_array( $size, array( 'article', 'sidebar', 'strip' ), true ) ) {
		$size = 'article';
	}

	$credit_raw = isset( $atts['credit'] ) && '' !== $atts['credit'] && null !== $atts['credit']
		? $atts['credit']
		: $settings['credit'];
	$credit     = ! in_array( strtolower( (string) $credit_raw ), array( 'no', 'false', '0', 'off', '' ), true );

	return array(
		'destination' => $destination,
		'size'        => $size,
		'credit'      => $credit,
	);
}

/**
 * Render the widget embed markup.
 *
 * The placeholder div contains fallback text (plus the attribution link
 * only when the credit is enabled) so something useful exists
 * in the page HTML even before/without JavaScript. The service script
 * then replaces it with the interactive card.
 *
 * @param array $atts Raw attributes.
 * @return string
 */
function www_climate_widget_render( $atts ) {
	$clean        = www_climate_widget_sanitize_atts( is_array( $atts ) ? $atts : array() );
	$destinations = www_climate_widget_destinations();
	$dest         = $destinations[ $clean['destination'] ] ?? null;
	if ( ! $dest ) {
		return '';
	}

	// Load the service script only on pages that actually contain a widget.
	// Adding the widget is the site owner's opt-in to the documented service.
	wp_enqueue_script(
		'worldweatherweb-widget',
		WWW_CLIMATE_WIDGET_SERVICE . '/widget.js',
		array(),
		WWW_CLIMATE_WIDGET_VERSION,
		true
	);

	$best_month = strtolower( $dest['best_month_name'] );
	$guide_url  = WWW_CLIMATE_WIDGET_SERVICE . '/weather/' . $dest['slug'] . '/' . $best_month . '/';
	$link_text  = sprintf(
		/* translators: 1: destination name, 2: month name. */
		__( '%1$s climate by month — data by WorldWeatherWeb', 'worldweatherweb-climate-widget' ),
		$dest['name'],
		$dest['best_month_name']
	);

	// Only render the attribution link when the credit is enabled;
	// otherwise plain fallback text.
	$fallback = $clean['credit']
		? sprintf( '<a href="%1$s">%2$s</a>', esc_url( $guide_url ), esc_html( $link_text ) )
		: esc_html( $link_text );

	return sprintf(
		'<div class="worldweatherweb-widget" data-destination="%1$s" data-size="%2$s"%3$s>%4$s</div>',
		esc_attr( $dest['slug'] ),
		esc_attr( $clean['size'] ),
		$clean['credit'] ? '' : ' data-credit="no"',
		$fallback
	);
}

/**
 * Shortcode: [worldweatherweb destination="bali" size="article" credit="yes"]
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function www_climate_widget_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'destination' => '',
			'size'        => '',
			'credit'      => '',
		),
		$atts,
		'worldweatherweb'
	);
	return www_climate_widget_render( $atts );
}
add_shortcode( 'worldweatherweb', 'www_climate_widget_shortcode' );

/**
 * Register the Gutenberg block (dynamic render, same output as shortcode).
 */
function www_climate_widget_register_block() {
	wp_register_script(
		'worldweatherweb-climate-widget-block',
		plugins_url( 'assets/block.js', __FILE__ ),
		array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n' ),
		WWW_CLIMATE_WIDGET_VERSION,
		true
	);

	$options = array();
	foreach ( www_climate_widget_destinations() as $dest ) {
		$options[] = array(
			'value' => $dest['slug'],
			'label' => $dest['label'],
		);
	}
	wp_localize_script(
		'worldweatherweb-climate-widget-block',
		'wwwClimateWidgetData',
		array( 'destinations' => $options )
	);

	register_block_type(
		'worldweatherweb/climate-widget',
		array(
			'api_version'     => 2,
			'title'           => __( 'Climate Widget', 'worldweatherweb-climate-widget' ),
			'description'     => __( 'Month-by-month climate card for a travel destination, by WorldWeatherWeb.', 'worldweatherweb-climate-widget' ),
			'category'        => 'widgets',
			'icon'            => 'cloud',
			'keywords'        => array( 'weather', 'climate', 'travel' ),
			'editor_script'   => 'worldweatherweb-climate-widget-block',
			'render_callback' => 'www_climate_widget_render',
			'attributes'      => array(
				'destination' => array(
					'type'    => 'string',
					'default' => 'bali',
				),
				'size'        => array(
					'type'    => 'string',
					'default' => 'article',
				),
				'credit'      => array(
					'type'    => 'boolean',
					'default' => 'yes' === www_climate_widget_credit_default(),
				),
			),
		)
	);
}
add_action( 'init', 'www_climate_widget_register_block' );

/**
 * Settings page: defaults for shortcode/block, plus usage + disclosure.
 */
function www_climate_widget_admin_menu() {
	add_options_page(
		__( 'Climate Widget', 'worldweatherweb-climate-widget' ),
		__( 'Climate Widget', 'worldweatherweb-climate-widget' ),
		'manage_options',
		'worldweatherweb-climate-widget',
		'www_climate_widget_settings_page'
	);
}
add_action( 'admin_menu', 'www_climate_widget_admin_menu' );

/**
 * Register settings with sanitisation.
 */
function www_climate_widget_register_settings() {
	register_setting(
		'www_climate_widget',
		'www_climate_widget_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'www_climate_widget_sanitize_settings',
			'default'           => array(
				'destination' => 'bali',
				'size'        => 'article',
				'credit'      => www_climate_widget_credit_default(),
			),
		)
	);
}
add_action( 'admin_init', 'www_climate_widget_register_settings' );

/**
 * Sanitise settings input.
 *
 * @param mixed $input Raw input.
 * @return array{destination:string,size:string,credit:string}
 */
function www_climate_widget_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	// An unchecked checkbox submits nothing; on the settings form that means "no".
	if ( ! isset( $input['credit'] ) ) {
		$input['credit'] = 'no';
	}
	$clean = www_climate_widget_sanitize_atts( $input );
	return array(
		'destination' => $clean['destination'],
		'size'        => $clean['size'],
		'credit'      => $clean['credit'] ? 'yes' : 'no',
	);
}

/**
 * Render the settings page.
 */
function www_climate_widget_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = www_climate_widget_settings();
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'WorldWeatherWeb Climate Widget', 'worldweatherweb-climate-widget' ); ?></h1>
		<p>
			<?php
			echo esc_html__(
				'Add the “Climate Widget” block to any post or page, or use the shortcode below. These settings are the defaults when a shortcode or block does not specify its own values.',
				'worldweatherweb-climate-widget'
			);
			?>
		</p>
		<p><code>[worldweatherweb destination="bali" size="article"]</code></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'www_climate_widget' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="www-climate-destination"><?php echo esc_html__( 'Default destination', 'worldweatherweb-climate-widget' ); ?></label>
					</th>
					<td>
						<select id="www-climate-destination" name="www_climate_widget_settings[destination]">
							<?php foreach ( www_climate_widget_destinations() as $dest ) : ?>
								<option value="<?php echo esc_attr( $dest['slug'] ); ?>" <?php selected( $settings['destination'], $dest['slug'] ); ?>>
									<?php echo esc_html( $dest['label'] ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="www-climate-size"><?php echo esc_html__( 'Default size', 'worldweatherweb-climate-widget' ); ?></label>
					</th>
					<td>
						<select id="www-climate-size" name="www_climate_widget_settings[size]">
							<option value="article" <?php selected( $settings['size'], 'article' ); ?>><?php echo esc_html__( 'In-article (600px, interactive)', 'worldweatherweb-climate-widget' ); ?></option>
							<option value="sidebar" <?php selected( $settings['size'], 'sidebar' ); ?>><?php echo esc_html__( 'Sidebar (300px)', 'worldweatherweb-climate-widget' ); ?></option>
							<option value="strip" <?php selected( $settings['size'], 'strip' ); ?>><?php echo esc_html__( 'Compact strip', 'worldweatherweb-climate-widget' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php echo esc_html__( 'Credit link', 'worldweatherweb-climate-widget' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="www_climate_widget_settings[credit]" value="yes" <?php checked( $settings['credit'], 'yes' ); ?> />
							<?php echo esc_html__( 'Show the “Data: WorldWeatherWeb” credit link in the card', 'worldweatherweb-climate-widget' ); ?>
						</label>
						<p class="description">
							<?php
							echo esc_html__(
								'The widget is free either way; keeping the small credit link on is appreciated and helps other site owners find it. You can turn it off here, per shortcode with credit="no", or per block.',
								'worldweatherweb-climate-widget'
							);
							?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php echo esc_html__( 'External service', 'worldweatherweb-climate-widget' ); ?></h2>
		<p>
			<?php
			echo esc_html__(
				'When a visitor views a page containing the widget, their browser loads the widget script and climate data for the chosen destination from worldweatherweb.com. No cookies are set, no tracking or fingerprinting is used, and no personal data is collected. Nothing is loaded on pages without the widget, and nothing is sent from your WordPress admin.',
				'worldweatherweb-climate-widget'
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * One-time dismissible admin notice asking for credit-link support.
 */
function www_climate_widget_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( get_option( 'www_climate_widget_notice_dismissed' ) ) {
		return;
	}
	$settings     = www_climate_widget_settings();
	$settings_url = admin_url( 'options-general.php?page=worldweatherweb-climate-widget' );
	$dismiss_url  = wp_nonce_url(
		admin_url( 'admin-post.php?action=www_climate_widget_dismiss_notice' ),
		'www_climate_widget_dismiss_notice'
	);
	?>
	<div class="notice notice-info">
		<p>
			<strong><?php echo esc_html__( 'WorldWeatherWeb Climate Widget', 'worldweatherweb-climate-widget' ); ?></strong>
			<?php
			if ( 'yes' === $settings['credit'] ) {
				echo esc_html__( 'Thanks for using the free climate widget. The small “Data: WorldWeatherWeb” credit link is on — keeping it on helps other site owners find the plugin. You can change it anytime in the settings.', 'worldweatherweb-climate-widget' );
			} else {
				echo esc_html__( 'Thanks for using the free climate widget. Please consider turning on the small “Data: WorldWeatherWeb” credit link — it helps other site owners find the plugin, and the widget stays free either way.', 'worldweatherweb-climate-widget' );
			}
			?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( $settings_url ); ?>"><?php echo esc_html__( 'Open Climate Widget settings', 'worldweatherweb-climate-widget' ); ?></a>
			<a class="button" href="<?php echo esc_url( $dismiss_url ); ?>"><?php echo esc_html__( 'Dismiss', 'worldweatherweb-climate-widget' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'www_climate_widget_admin_notice' );

/**
 * Persist admin-notice dismissal, then return to the previous admin page.
 */
function www_climate_widget_dismiss_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'worldweatherweb-climate-widget' ) );
	}
	check_admin_referer( 'www_climate_widget_dismiss_notice' );
	update_option( 'www_climate_widget_notice_dismissed', 1 );
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
	exit;
}
add_action( 'admin_post_www_climate_widget_dismiss_notice', 'www_climate_widget_dismiss_notice' );
