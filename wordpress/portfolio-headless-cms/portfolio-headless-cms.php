<?php
/**
 * Plugin Name:       Portfolio Headless CMS
 * Description:       Content types, fields and WPGraphQL schema for the alamgirhossen.online Next.js frontend. Requires WPGraphQL.
 * Version:           1.0.0
 * Author:            Md Alamgir Hossen
 * Requires PHP:      7.4
 * Requires at least: 6.4
 * Update URI:        false
 * Text Domain:       portfolio-headless-cms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Where visitors are sent if they open the CMS domain in a browser. */
if ( ! defined( 'PHC_FRONTEND_URL' ) ) {
	define( 'PHC_FRONTEND_URL', 'https://www.alamgirhossen.online' );
}

/* -------------------------------------------------------------------------
 * Content model
 * ---------------------------------------------------------------------- */

/**
 * Every repeatable section of the portfolio is a post type. The post title is
 * the item's main label; everything else is a field in the "Details" box.
 * Order items with the "Order" box (lower numbers first).
 *
 * Field types: text, textarea, url, select, list (one item per line).
 */
function phc_types() {
	return array(
		'pf_project'     => array(
			'plural'   => 'Projects',
			'singular' => 'Project',
			'gql'      => array( 'portfolioProject', 'portfolioProjects' ),
			'icon'     => 'dashicons-portfolio',
			'title'    => 'Project name',
			'fields'   => array(
				'url'      => array( 'label' => 'Live URL', 'type' => 'url' ),
				'domain'   => array( 'label' => 'Domain shown on the card', 'type' => 'text', 'help' => 'e.g. chornelaw.com' ),
				'desc'     => array( 'label' => 'Description', 'type' => 'textarea' ),
				'role'     => array( 'label' => 'My role', 'type' => 'text' ),
				'category' => array(
					'label'   => 'Category',
					'type'    => 'select',
					'options' => array( 'Headless & Next.js', 'E-commerce', 'Corporate', 'Agency & Media' ),
				),
				'tags'     => array( 'label' => 'Tags', 'type' => 'list', 'help' => 'One tag per line' ),
				'flag'     => array( 'label' => 'Flag emoji', 'type' => 'text', 'help' => 'e.g. 🇬🇧 🇧🇩 🇺🇸 🌐' ),
			),
		),
		'pf_service'     => array(
			'plural'   => 'Services',
			'singular' => 'Service',
			'gql'      => array( 'portfolioService', 'portfolioServices' ),
			'icon'     => 'dashicons-hammer',
			'title'    => 'Service name',
			'fields'   => array(
				'desc' => array( 'label' => 'Description', 'type' => 'textarea' ),
				'icon' => array(
					'label'   => 'Icon',
					'type'    => 'select',
					'options' => array( 'theme', 'plugin', 'widget', 'cart', 'headless', 'stack', 'seo', 'ai' ),
				),
			),
		),
		'pf_build'       => array(
			'plural'   => 'Signature Builds',
			'singular' => 'Signature Build',
			'gql'      => array( 'portfolioBuild', 'portfolioBuilds' ),
			'icon'     => 'dashicons-star-filled',
			'title'    => 'Build name',
			'fields'   => array(
				'kind'   => array( 'label' => 'Kind', 'type' => 'text', 'help' => 'e.g. Custom WordPress Plugin' ),
				'desc'   => array( 'label' => 'Description', 'type' => 'textarea' ),
				'tags'   => array( 'label' => 'Tags', 'type' => 'list', 'help' => 'One tag per line' ),
				'accent' => array(
					'label'   => 'Accent colour',
					'type'    => 'select',
					'options' => array( 'lime', 'violet', 'cyan', 'amber' ),
				),
			),
		),
		'pf_testimonial' => array(
			'plural'   => 'Testimonials',
			'singular' => 'Testimonial',
			'gql'      => array( 'portfolioTestimonial', 'portfolioTestimonials' ),
			'icon'     => 'dashicons-format-quote',
			'title'    => 'Client name',
			'fields'   => array(
				'role'  => array( 'label' => 'Client role / company', 'type' => 'text' ),
				'flag'  => array( 'label' => 'Flag emoji', 'type' => 'text' ),
				'quote' => array( 'label' => 'Quote', 'type' => 'textarea' ),
				'photo' => array( 'label' => 'Photo URL', 'type' => 'url', 'help' => 'Optional. Upload in Media and paste the file URL here.' ),
			),
		),
		'pf_experience'  => array(
			'plural'   => 'Experience',
			'singular' => 'Job',
			'gql'      => array( 'portfolioExperience', 'portfolioExperiences' ),
			'icon'     => 'dashicons-businessman',
			'title'    => 'Job title',
			'fields'   => array(
				'company' => array( 'label' => 'Company', 'type' => 'text' ),
				'place'   => array( 'label' => 'Location', 'type' => 'text' ),
				'period'  => array( 'label' => 'Period', 'type' => 'text', 'help' => 'e.g. Oct 2024 — Present' ),
				'points'  => array( 'label' => 'Bullet points', 'type' => 'list', 'help' => 'One point per line' ),
				'tags'    => array( 'label' => 'Tags', 'type' => 'list', 'help' => 'One tag per line' ),
			),
		),
		'pf_education'   => array(
			'plural'   => 'Education',
			'singular' => 'Education / Certificate',
			'gql'      => array( 'portfolioEducation', 'portfolioEducationItems' ),
			'icon'     => 'dashicons-welcome-learn-more',
			'title'    => 'Degree or certificate',
			'fields'   => array(
				'school' => array( 'label' => 'Institute', 'type' => 'text' ),
				'year'   => array( 'label' => 'Year', 'type' => 'text' ),
				'note'   => array( 'label' => 'Note', 'type' => 'text', 'help' => 'e.g. CGPA, credential ID' ),
			),
		),
		'pf_skill_group' => array(
			'plural'   => 'Skill Groups',
			'singular' => 'Skill Group',
			'gql'      => array( 'portfolioSkillGroup', 'portfolioSkillGroups' ),
			'icon'     => 'dashicons-lightbulb',
			'title'    => 'Group name',
			'fields'   => array(
				'desc'   => array( 'label' => 'Short description', 'type' => 'text' ),
				'skills' => array( 'label' => 'Skills', 'type' => 'list', 'help' => 'One skill per line' ),
			),
		),
	);
}

/**
 * Single-value site settings (Portfolio → Site settings).
 * "lines" fields hold one item per line, parts separated by "|".
 */
function phc_settings_fields() {
	return array(
		'name'          => array( 'label' => 'Full name', 'type' => 'text' ),
		'first_name'    => array( 'label' => 'First name', 'type' => 'text' ),
		'role'          => array( 'label' => 'Role / headline', 'type' => 'text' ),
		'tagline'       => array( 'label' => 'Tagline', 'type' => 'textarea' ),
		'email'         => array( 'label' => 'Email', 'type' => 'text' ),
		'phone'         => array( 'label' => 'Phone (display)', 'type' => 'text', 'help' => 'e.g. +880 1790-079711' ),
		'phone_raw'     => array( 'label' => 'Phone (digits only, for WhatsApp/tel links)', 'type' => 'text', 'help' => 'e.g. 8801790079711' ),
		'location'      => array( 'label' => 'Location', 'type' => 'text' ),
		'linkedin'      => array( 'label' => 'LinkedIn URL', 'type' => 'url' ),
		'github'        => array( 'label' => 'GitHub URL', 'type' => 'url' ),
		'availability'  => array( 'label' => 'Availability badge', 'type' => 'text' ),
		'stats'         => array( 'label' => 'Hero stats', 'type' => 'lines', 'help' => 'One per line: number | suffix | label — e.g. 9 | + | Years of Experience' ),
		'journey'       => array( 'label' => 'Journey timeline (About)', 'type' => 'lines', 'help' => 'One per line: year | text' ),
		'clients'       => array( 'label' => 'Clients (hero wall)', 'type' => 'lines', 'help' => 'One per line: name | flag emoji' ),
		'marquee_tech'  => array( 'label' => 'Tech marquee', 'type' => 'lines', 'help' => 'One technology per line' ),
		'headless_flow' => array( 'label' => 'Headless flow steps', 'type' => 'lines', 'help' => 'One per line: step | description' ),
		'modern_stacks' => array( 'label' => 'Modern stacks', 'type' => 'lines', 'help' => 'One per line: name | stack | best for' ),
	);
}

/* -------------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */

function phc_camel( $key ) {
	return lcfirst( str_replace( ' ', '', ucwords( str_replace( '_', ' ', $key ) ) ) );
}

/** Non-empty trimmed lines of a textarea value. */
function phc_lines( $value ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $value );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/** Lines split on "|" into trimmed parts. */
function phc_rows( $value ) {
	return array_map(
		function ( $line ) {
			return array_map( 'trim', explode( '|', $line ) );
		},
		phc_lines( $value )
	);
}

function phc_sanitize( $type, $value ) {
	$value = is_string( $value ) ? wp_unslash( $value ) : '';
	switch ( $type ) {
		case 'url':
			return esc_url_raw( trim( $value ) );
		case 'textarea':
		case 'list':
		case 'lines':
			return sanitize_textarea_field( $value );
		default:
			return sanitize_text_field( $value );
	}
}

function phc_meta_key( $key ) {
	return '_phc_' . $key;
}

function phc_option_key( $key ) {
	return 'phc_' . $key;
}

/* -------------------------------------------------------------------------
 * Post types, meta and settings
 * ---------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		foreach ( phc_types() as $type => $def ) {
			register_post_type(
				$type,
				array(
					'labels'              => array(
						'name'               => $def['plural'],
						'singular_name'      => $def['singular'],
						'menu_name'          => $def['plural'],
						'all_items'          => $def['plural'],
						'add_new_item'       => 'Add ' . $def['singular'],
						'edit_item'          => 'Edit ' . $def['singular'],
						'new_item'           => 'New ' . $def['singular'],
						'search_items'       => 'Search ' . $def['plural'],
						'not_found'          => 'Nothing found',
						'not_found_in_trash' => 'Nothing found in Trash',
					),
					// Public so WPGraphQL/REST serve published items without auth.
					// Front-end URLs are disabled and redirected below.
					'public'              => true,
					'publicly_queryable'  => true,
					'exclude_from_search' => true,
					'show_in_nav_menus'   => false,
					'has_archive'         => false,
					'rewrite'             => false,
					'query_var'           => false,
					'show_ui'             => true,
					'show_in_menu'        => 'phc',
					'menu_icon'           => $def['icon'],
					'supports'            => array( 'title', 'page-attributes', 'custom-fields' ),
					'show_in_rest'        => true,
					'rest_base'           => str_replace( '_', '-', $type ),
					'show_in_graphql'     => true,
					'graphql_single_name' => $def['gql'][0],
					'graphql_plural_name' => $def['gql'][1],
				)
			);

			foreach ( $def['fields'] as $key => $field ) {
				register_post_meta(
					$type,
					phc_meta_key( $key ),
					array(
						'type'              => 'string',
						'single'            => true,
						'default'           => '',
						'show_in_rest'      => true,
						'sanitize_callback' => function ( $value ) use ( $field ) {
							return phc_sanitize( $field['type'], $value );
						},
						'auth_callback'     => function () {
							return current_user_can( 'edit_posts' );
						},
					)
				);
			}
		}

		foreach ( phc_settings_fields() as $key => $field ) {
			register_setting(
				'phc_settings',
				phc_option_key( $key ),
				array(
					'type'              => 'string',
					'default'           => '',
					'show_in_rest'      => true,
					'sanitize_callback' => function ( $value ) use ( $field ) {
						return phc_sanitize( $field['type'], $value );
					},
				)
			);
		}
	}
);

// Simple classic edit screen (title + Details box) for portfolio items.
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	return array_key_exists( $post_type, phc_types() ) ? false : $use;
}, 10, 2 );

add_filter( 'enter_title_here', function ( $text, $post ) {
	$types = phc_types();
	return isset( $types[ $post->post_type ] ) ? $types[ $post->post_type ]['title'] : $text;
}, 10, 2 );

/* -------------------------------------------------------------------------
 * Admin UI
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Portfolio', 'Portfolio', 'edit_posts', 'phc', 'phc_render_settings_page', 'dashicons-id-alt', 3 );
		add_submenu_page( 'phc', 'Site settings', 'Site settings', 'manage_options', 'phc', 'phc_render_settings_page' );
	}
);

function phc_render_field( $name, $id, $field, $value ) {
	$type = $field['type'];
	echo '<p style="margin:0 0 14px">';
	printf( '<label for="%s" style="display:block;font-weight:600;margin-bottom:4px">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
	if ( 'select' === $type ) {
		printf( '<select name="%s" id="%s">', esc_attr( $name ), esc_attr( $id ) );
		echo '<option value="">— Select —</option>';
		foreach ( $field['options'] as $opt ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $opt ), selected( $value, $opt, false ), esc_html( $opt ) );
		}
		echo '</select>';
	} elseif ( in_array( $type, array( 'textarea', 'list', 'lines' ), true ) ) {
		$rows = 'textarea' === $type ? 4 : 6;
		printf( '<textarea name="%s" id="%s" rows="%d" class="large-text">%s</textarea>', esc_attr( $name ), esc_attr( $id ), (int) $rows, esc_textarea( $value ) );
	} else {
		printf( '<input type="%s" name="%s" id="%s" value="%s" class="large-text" />', 'url' === $type ? 'url' : 'text', esc_attr( $name ), esc_attr( $id ), esc_attr( $value ) );
	}
	if ( ! empty( $field['help'] ) ) {
		printf( '<span class="description" style="display:block;margin-top:3px">%s</span>', esc_html( $field['help'] ) );
	}
	echo '</p>';
}

add_action(
	'add_meta_boxes',
	function () {
		foreach ( phc_types() as $type => $def ) {
			add_meta_box(
				'phc_details',
				'Details',
				function ( $post ) use ( $def ) {
					wp_nonce_field( 'phc_save_' . $post->ID, 'phc_nonce' );
					foreach ( $def['fields'] as $key => $field ) {
						$value = get_post_meta( $post->ID, phc_meta_key( $key ), true );
						phc_render_field( 'phc[' . $key . ']', 'phc_' . $key, $field, (string) $value );
					}
				},
				$type,
				'normal',
				'high'
			);
		}
	}
);

add_action(
	'save_post',
	function ( $post_id, $post ) {
		$types = phc_types();
		if ( ! isset( $types[ $post->post_type ] ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! isset( $_POST['phc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['phc_nonce'] ) ), 'phc_save_' . $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized per field below.
		$input = isset( $_POST['phc'] ) && is_array( $_POST['phc'] ) ? $_POST['phc'] : array();
		foreach ( $types[ $post->post_type ]['fields'] as $key => $field ) {
			$value = isset( $input[ $key ] ) ? $input[ $key ] : '';
			update_post_meta( $post_id, phc_meta_key( $key ), phc_sanitize( $field['type'], $value ) );
		}
	},
	10,
	2
);

// Show the sort order in the admin lists and sort by it.
foreach ( array_keys( phc_types() ) as $phc_type ) {
	add_filter( "manage_{$phc_type}_posts_columns", function ( $cols ) {
		$cols['phc_order'] = 'Order';
		return $cols;
	} );
	add_action( "manage_{$phc_type}_posts_custom_column", function ( $col, $post_id ) {
		if ( 'phc_order' === $col ) {
			echo (int) get_post_field( 'menu_order', $post_id );
		}
	}, 10, 2 );
}
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() && $query->is_main_query() && array_key_exists( (string) $query->get( 'post_type' ), phc_types() ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', 'menu_order' );
		$query->set( 'order', 'ASC' );
	}
} );

function phc_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		echo '<div class="wrap"><h1>Portfolio</h1><p>Use the menu on the left to edit projects, services and other sections.</p></div>';
		return;
	}
	echo '<div class="wrap"><h1>Portfolio — Site settings</h1>';
	echo '<p>Profile details and the small lists used across alamgirhossen.online. Changes show on the live site within about 5 minutes.</p>';
	echo '<form method="post" action="options.php" style="max-width:860px">';
	settings_fields( 'phc_settings' );
	foreach ( phc_settings_fields() as $key => $field ) {
		$opt = phc_option_key( $key );
		phc_render_field( $opt, $opt, $field, (string) get_option( $opt, '' ) );
	}
	submit_button();
	echo '</form></div>';
}

/* -------------------------------------------------------------------------
 * WPGraphQL schema
 * ---------------------------------------------------------------------- */

add_action(
	'graphql_register_types',
	function () {
		foreach ( phc_types() as $type => $def ) {
			$gql_type     = ucfirst( $def['gql'][0] );
			$details_type = $gql_type . 'Details';
			$fields       = array(
				'title' => array(
					'type'        => 'String',
					'description' => 'Plain (unformatted) post title.',
				),
			);
			foreach ( $def['fields'] as $key => $field ) {
				$fields[ phc_camel( $key ) ] = array(
					'type'        => 'list' === $field['type'] ? array( 'list_of' => 'String' ) : 'String',
					'description' => $field['label'],
				);
			}
			register_graphql_object_type(
				$details_type,
				array(
					'description' => $def['singular'] . ' fields.',
					'fields'      => $fields,
				)
			);
			register_graphql_field(
				$gql_type,
				'details',
				array(
					'type'        => $details_type,
					'description' => 'Portfolio fields for this ' . strtolower( $def['singular'] ) . '.',
					'resolve'     => function ( $post ) use ( $def ) {
						$id  = isset( $post->databaseId ) ? (int) $post->databaseId : (int) $post->ID;
						$out = array( 'title' => html_entity_decode( (string) get_post_field( 'post_title', $id ), ENT_QUOTES, 'UTF-8' ) );
						foreach ( $def['fields'] as $key => $field ) {
							$val                     = (string) get_post_meta( $id, phc_meta_key( $key ), true );
							$out[ phc_camel( $key ) ] = 'list' === $field['type'] ? phc_lines( $val ) : $val;
						}
						return $out;
					},
				)
			);
		}

		register_graphql_object_type( 'PortfolioStat', array(
			'fields' => array(
				'value'  => array( 'type' => 'Int' ),
				'suffix' => array( 'type' => 'String' ),
				'label'  => array( 'type' => 'String' ),
			),
		) );
		register_graphql_object_type( 'PortfolioJourneyItem', array(
			'fields' => array(
				'year' => array( 'type' => 'String' ),
				'what' => array( 'type' => 'String' ),
			),
		) );
		register_graphql_object_type( 'PortfolioClient', array(
			'fields' => array(
				'name' => array( 'type' => 'String' ),
				'flag' => array( 'type' => 'String' ),
			),
		) );
		register_graphql_object_type( 'PortfolioFlowStep', array(
			'fields' => array(
				'step' => array( 'type' => 'String' ),
				'desc' => array( 'type' => 'String' ),
			),
		) );
		register_graphql_object_type( 'PortfolioStack', array(
			'fields' => array(
				'name'  => array( 'type' => 'String' ),
				'stack' => array( 'type' => 'String' ),
				'use'   => array( 'type' => 'String' ),
			),
		) );

		$settings_fields = array();
		foreach ( phc_settings_fields() as $key => $field ) {
			if ( 'lines' !== $field['type'] ) {
				$settings_fields[ phc_camel( $key ) ] = array( 'type' => 'String', 'description' => $field['label'] );
			}
		}
		$settings_fields['stats']        = array( 'type' => array( 'list_of' => 'PortfolioStat' ) );
		$settings_fields['journey']      = array( 'type' => array( 'list_of' => 'PortfolioJourneyItem' ) );
		$settings_fields['clients']      = array( 'type' => array( 'list_of' => 'PortfolioClient' ) );
		$settings_fields['marqueeTech']  = array( 'type' => array( 'list_of' => 'String' ) );
		$settings_fields['headlessFlow'] = array( 'type' => array( 'list_of' => 'PortfolioFlowStep' ) );
		$settings_fields['modernStacks'] = array( 'type' => array( 'list_of' => 'PortfolioStack' ) );

		register_graphql_object_type( 'PortfolioSettings', array(
			'description' => 'Profile details and small lists for the portfolio site.',
			'fields'      => $settings_fields,
		) );

		register_graphql_field( 'RootQuery', 'portfolioSettings', array(
			'type'        => 'PortfolioSettings',
			'description' => 'Portfolio site settings (Portfolio → Site settings).',
			'resolve'     => 'phc_settings_payload',
		) );
	}
);

function phc_settings_payload() {
	$out = array();
	foreach ( phc_settings_fields() as $key => $field ) {
		if ( 'lines' !== $field['type'] ) {
			$out[ phc_camel( $key ) ] = (string) get_option( phc_option_key( $key ), '' );
		}
	}

	$out['stats'] = array_map( function ( $p ) {
		return array(
			'value'  => (int) preg_replace( '/[^0-9]/', '', $p[0] ),
			'suffix' => isset( $p[1] ) ? $p[1] : '',
			'label'  => isset( $p[2] ) ? $p[2] : '',
		);
	}, phc_rows( get_option( 'phc_stats', '' ) ) );

	$out['journey'] = array_map( function ( $p ) {
		return array( 'year' => $p[0], 'what' => isset( $p[1] ) ? $p[1] : '' );
	}, phc_rows( get_option( 'phc_journey', '' ) ) );

	$out['clients'] = array_map( function ( $p ) {
		return array( 'name' => $p[0], 'flag' => isset( $p[1] ) ? $p[1] : '' );
	}, phc_rows( get_option( 'phc_clients', '' ) ) );

	$out['marqueeTech'] = phc_lines( get_option( 'phc_marquee_tech', '' ) );

	$out['headlessFlow'] = array_map( function ( $p ) {
		return array( 'step' => $p[0], 'desc' => isset( $p[1] ) ? $p[1] : '' );
	}, phc_rows( get_option( 'phc_headless_flow', '' ) ) );

	$out['modernStacks'] = array_map( function ( $p ) {
		return array(
			'name'  => $p[0],
			'stack' => isset( $p[1] ) ? $p[1] : '',
			'use'   => isset( $p[2] ) ? $p[2] : '',
		);
	}, phc_rows( get_option( 'phc_modern_stacks', '' ) ) );

	return $out;
}

/* -------------------------------------------------------------------------
 * Headless hardening
 * ---------------------------------------------------------------------- */

// This WordPress is only a content API: send browser visits to the real site.
add_action(
	'template_redirect',
	function () {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_preview() ) {
			return;
		}
		if ( function_exists( 'is_graphql_http_request' ) && is_graphql_http_request() ) {
			return;
		}
		wp_redirect( PHC_FRONTEND_URL, 302 );
		exit;
	},
	1
);

// Keep the CMS domain out of search engines.
add_filter( 'pre_option_blog_public', function () {
	return '0';
} );

// Friendly notice if WPGraphQL is missing.
add_action(
	'admin_notices',
	function () {
		if ( ! class_exists( 'WPGraphQL' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p><strong>Portfolio Headless CMS:</strong> install and activate the <em>WPGraphQL</em> plugin so the Next.js site can read this content.</p></div>';
		}
	}
);
