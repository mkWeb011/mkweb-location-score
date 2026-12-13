<?php

declare(strict_types=1);

namespace NestScore\WordPress;

use NestScore\Contracts\HasHooks;
use NestScore\Support\Hooks;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the "nestscore_property" custom post type.
 */
final class PropertyPostType implements HasHooks {

	public const NAME = 'nestscore_property';

	public function hooks( Hooks $hooks ): void {
		$hooks->action( 'init', $this->register( ... ) );
	}

	public function register(): void {
		register_post_type(
			self::NAME,
			array(
				'labels'          => array(
					'name'               => __( 'Properties', 'mkweb-location-score' ),
					'singular_name'      => __( 'Property', 'mkweb-location-score' ),
					'add_new_item'       => __( 'Add new property', 'mkweb-location-score' ),
					'edit_item'          => __( 'Edit property', 'mkweb-location-score' ),
					'all_items'          => __( 'All properties', 'mkweb-location-score' ),
					'search_items'       => __( 'Search properties', 'mkweb-location-score' ),
					'not_found'          => __( 'No properties found.', 'mkweb-location-score' ),
					'not_found_in_trash' => __( 'No properties found in Trash.', 'mkweb-location-score' ),
					'menu_name'          => __( 'Location Score', 'mkweb-location-score' ),
				),
				'public'          => true,
				'has_archive'     => true,
				'rewrite'         => array(
					'slug'       => _x( 'properties', 'URL slug of the listings archive', 'mkweb-location-score' ),
					'with_front' => false,
				),
				'menu_icon'       => 'dashicons-building',
				'menu_position'   => 20,
				'show_in_rest'    => true, // Required for the block editor.
				'rest_base'       => 'nestscore-properties',
				'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ),
				// Own capabilities ("edit_nestscore_properties" ...) so the Agent role can manage ONLY listings.
				'capability_type' => array( 'nestscore_property', 'nestscore_properties' ),
				'map_meta_cap'    => true,
				// Blocks a new listing starts with.
				'template'        => array(
					array( 'core/paragraph', array( 'placeholder' => __( 'Describe the property, or generate a description with AI from the sidebar…', 'mkweb-location-score' ) ) ),
					array( 'nestscore/location-score' ),
					array( 'nestscore/property-map', array( 'mode' => 'current' ) ),
				),
			)
		);
	}
}
