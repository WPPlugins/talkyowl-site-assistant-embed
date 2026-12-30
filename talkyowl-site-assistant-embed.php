<?php
/**
 * Plugin Name:       TalkyOwl Site Assistant Embed
 * Description:       Adds your TalkyOwl assistant to every page of the site: paste the site key from the assistant's install step.
 * Version:           1.0.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Liomi Labs, LLC
 * Author URI:        https://talkyowl.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       talkyowl-site-assistant-embed
 *
 * @package TalkyOwl_Site_Assistant_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-talkyowl-site-assistant-embed.php';

/**
 * The loader's origin; a filter may point it elsewhere (a test environment).
 *
 * @return string
 */
function talkyowl_site_assistant_embed_widget_url() {
	return (string) apply_filters( 'talkyowl_site_assistant_embed_widget_url', TalkyOwl_Site_Assistant_Embed::DEFAULT_WIDGET_URL );
}

/**
 * Adds the loader on the site's pages (never in the admin), deferred and in the footer, once a key is saved.
 */
function talkyowl_site_assistant_embed_enqueue() {
	$key = TalkyOwl_Site_Assistant_Embed::clean_key( get_option( TalkyOwl_Site_Assistant_Embed::OPTION, '' ) );
	if ( '' === $key ) {
		return;
	}
	wp_enqueue_script(
		'talkyowl-site-assistant-embed',
		TalkyOwl_Site_Assistant_Embed::loader_url( talkyowl_site_assistant_embed_widget_url() ),
		array(),
		null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- the host versions the loader itself.
		array(
			'strategy'  => 'async',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'talkyowl_site_assistant_embed_enqueue' );

/**
 * Gives the loader's tag the site key it reads.
 *
 * @param string $tag    The script tag.
 * @param string $handle The script's handle.
 * @return string
 */
function talkyowl_site_assistant_embed_tag( $tag, $handle ) {
	if ( 'talkyowl-site-assistant-embed' !== $handle ) {
		return $tag;
	}
	$key = TalkyOwl_Site_Assistant_Embed::clean_key( get_option( TalkyOwl_Site_Assistant_Embed::OPTION, '' ) );
	if ( '' === $key ) {
		return $tag;
	}
	return str_replace( ' src=', ' data-assistant-site="' . esc_attr( $key ) . '" src=', $tag );
}
add_filter( 'script_loader_tag', 'talkyowl_site_assistant_embed_tag', 10, 2 );

/**
 * The setting, kept only when it is a site key.
 */
function talkyowl_site_assistant_embed_register_setting() {
	register_setting(
		'talkyowl_site_assistant_embed',
		TalkyOwl_Site_Assistant_Embed::OPTION,
		array(
			'type'              => 'string',
			'sanitize_callback' => array( 'TalkyOwl_Site_Assistant_Embed', 'clean_key' ),
			'default'           => '',
		)
	);
}
add_action( 'admin_init', 'talkyowl_site_assistant_embed_register_setting' );

/**
 * The page under Settings.
 */
function talkyowl_site_assistant_embed_menu() {
	add_options_page(
		__( 'Site assistant', 'talkyowl-site-assistant-embed' ),
		__( 'Site assistant', 'talkyowl-site-assistant-embed' ),
		'manage_options',
		'talkyowl-site-assistant-embed',
		'talkyowl_site_assistant_embed_page'
	);
}
add_action( 'admin_menu', 'talkyowl_site_assistant_embed_menu' );

/**
 * Settings, Site assistant: the site key field and where to find it.
 */
function talkyowl_site_assistant_embed_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$key = TalkyOwl_Site_Assistant_Embed::clean_key( get_option( TalkyOwl_Site_Assistant_Embed::OPTION, '' ) );
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Site assistant', 'talkyowl-site-assistant-embed' ); ?></h1>
		<p><?php echo esc_html__( 'Paste the site key from the install step of your assistant. It starts with pk_. The assistant then shows on every page of this site.', 'talkyowl-site-assistant-embed' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'talkyowl_site_assistant_embed' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="talkyowl-site-assistant-embed-key"><?php echo esc_html__( 'Site key', 'talkyowl-site-assistant-embed' ); ?></label></th>
					<td>
						<input type="text" class="regular-text code" id="talkyowl-site-assistant-embed-key" name="<?php echo esc_attr( TalkyOwl_Site_Assistant_Embed::OPTION ); ?>" value="<?php echo esc_attr( $key ); ?>" placeholder="pk_" autocomplete="off" spellcheck="false" />
						<p class="description"><?php echo esc_html__( 'A key that does not start with pk_ followed by letters and digits is not saved.', 'talkyowl-site-assistant-embed' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<p>
			<?php
			echo esc_html(
				'' === $key
					? __( 'No key is saved: nothing is added to the site.', 'talkyowl-site-assistant-embed' )
					: __( 'The assistant is added to every page. Clear your page cache so visitors get the new pages.', 'talkyowl-site-assistant-embed' )
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * A Settings link beside the plugin in the plugins list.
 *
 * @param array $links The plugin's action links.
 * @return array
 */
function talkyowl_site_assistant_embed_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=talkyowl-site-assistant-embed' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'talkyowl-site-assistant-embed' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'talkyowl_site_assistant_embed_action_links' );
