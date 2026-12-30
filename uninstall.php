<?php
/**
 * Removes the plugin's one setting when the plugin is deleted.
 *
 * @package TalkyOwl_Site_Assistant_Embed
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'talkyowl_site_assistant_embed_key' );
