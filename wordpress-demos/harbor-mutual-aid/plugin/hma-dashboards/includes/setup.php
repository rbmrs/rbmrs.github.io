<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function hma_register_cpt() {
	register_post_type(
		'hma_activity',
		array(
			'labels'       => array(
				'name'          => 'Activities',
				'singular_name' => 'Activity',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'supports'     => array( 'title' ),
			'menu_icon'    => 'dashicons-groups',
		)
	);
}

function hma_ensure_roles() {
	$defs = array(
		'volunteer' => array(
			'title' => 'Volunteer',
			'meta'  => array(
				'_um_can_access_wpadmin'      => 0,
				'_um_can_edit_profile'        => 1,
				'_um_can_edit_everyone'       => 0,
				'_um_can_delete_profile'      => 0,
				'_um_status'                  => 'approved',
				'_um_priority'                => 10,
				'_um_default_homepage'        => 1,
				'_um_redirect_after_login'    => 'redirect_profile',
			),
		),
		'sponsor'   => array(
			'title' => 'Sponsor',
			'meta'  => array(
				'_um_can_access_wpadmin'      => 0,
				'_um_can_edit_profile'        => 1,
				'_um_can_edit_everyone'       => 0,
				'_um_can_delete_profile'      => 0,
				'_um_status'                  => 'approved',
				'_um_priority'                => 10,
				'_um_default_homepage'        => 1,
				'_um_redirect_after_login'    => 'redirect_profile',
			),
		),
	);

	$um_roles = get_option( 'um_roles', array() );
	if ( ! is_array( $um_roles ) ) {
		$um_roles = array();
	}

	foreach ( $defs as $id => $def ) {
		$wp_role = 'um_' . $id;
		if ( ! get_role( $wp_role ) ) {
			add_role(
				$wp_role,
				$def['title'],
				array(
					'read' => true,
				)
			);
		}
		update_option( "um_role_{$id}_meta", array_merge( array( '_um_is_custom' => 1 ), $def['meta'] ) );
		if ( ! in_array( $id, $um_roles, true ) ) {
			$um_roles[] = $id;
		}
	}
	update_option( 'um_roles', $um_roles );
}

function hma_maybe_seed() {
	if ( ! get_option( 'hma_needs_seed' ) ) {
		return;
	}
	if ( ! function_exists( 'um_user' ) && ! class_exists( 'UM' ) ) {
		return;
	}

	hma_ensure_roles();
	hma_seed_users();
	hma_seed_activities();
	hma_seed_pages();
	delete_option( 'hma_needs_seed' );
	update_option( 'hma_seeded', 1 );
}

function hma_seed_users() {
	$users = array(
		'volunteer' => array(
			'login' => 'maya.chen',
			'email' => 'maya@harbor-mutual.demo',
			'pass'  => 'VolunteerDemo1!',
			'name'  => 'Maya Chen',
			'first' => 'Maya',
			'last'  => 'Chen',
			'meta'  => array(
				'hma_hours'             => 42,
				'hma_shifts_done'       => 18,
				'hma_neighborhood'      => 'East Pier',
				'hma_joined'            => '2025-03-12',
				'hma_skills'            => 'Food packing, delivery, intake desk',
				'hma_profile_complete'  => 85,
				'description'           => 'Weekend volunteer focused on pantry packing and neighborhood delivery routes.',
			),
		),
		'sponsor'   => array(
			'login' => 'jordan.okonkwo',
			'email' => 'jordan@harbor-mutual.demo',
			'pass'  => 'SponsorDemo1!',
			'name'  => 'Jordan Okonkwo',
			'first' => 'Jordan',
			'last'  => 'Okonkwo',
			'meta'  => array(
				'hma_pledged'           => 2400,
				'hma_gifts'             => 6,
				'hma_org'               => 'North Wharf Collective',
				'hma_joined'            => '2024-11-02',
				'hma_focus'             => 'Pantry restock & winter coats',
				'hma_profile_complete'  => 92,
				'description'           => 'Local sponsor supporting seasonal drives and pantry restocks.',
			),
		),
	);

	foreach ( $users as $role => $u ) {
		$id = username_exists( $u['login'] );
		if ( ! $id ) {
			$id = wp_insert_user(
				array(
					'user_login'   => $u['login'],
					'user_email'   => $u['email'],
					'user_pass'    => $u['pass'],
					'display_name' => $u['name'],
					'first_name'   => $u['first'],
					'last_name'    => $u['last'],
					'role'         => 'um_' . $role,
				)
			);
		} else {
			$wp_user = new WP_User( $id );
			$wp_user->set_role( 'um_' . $role );
			wp_set_password( $u['pass'], $id );
		}
		if ( is_wp_error( $id ) ) {
			continue;
		}
		foreach ( $u['meta'] as $key => $value ) {
			update_user_meta( $id, $key, $value );
		}
		update_user_meta( $id, 'account_status', 'approved' );
		update_option( 'hma_user_' . $role, (int) $id );
	}
}

function hma_seed_activities() {
	if ( wp_count_posts( 'hma_activity' )->publish > 0 ) {
		return;
	}

	$volunteer = (int) get_option( 'hma_user_volunteer' );
	$sponsor   = (int) get_option( 'hma_user_sponsor' );

	$items = array(
		array(
			'title'  => 'Saturday pantry pack',
			'type'   => 'shift',
			'user'   => $volunteer,
			'status' => 'completed',
			'when'   => '-3 days',
			'hours'  => 3,
		),
		array(
			'title'  => 'East Pier delivery route',
			'type'   => 'shift',
			'user'   => $volunteer,
			'status' => 'upcoming',
			'when'   => '+2 days',
			'hours'  => 2,
		),
		array(
			'title'  => 'Intake desk coverage',
			'type'   => 'shift',
			'user'   => $volunteer,
			'status' => 'upcoming',
			'when'   => '+5 days',
			'hours'  => 4,
		),
		array(
			'title'  => 'Winter coat drive pledge',
			'type'   => 'pledge',
			'user'   => $sponsor,
			'status' => 'completed',
			'when'   => '-10 days',
			'amount' => 500,
		),
		array(
			'title'  => 'Monthly pantry restock',
			'type'   => 'pledge',
			'user'   => $sponsor,
			'status' => 'active',
			'when'   => '-2 days',
			'amount' => 350,
		),
		array(
			'title'  => 'School break snack kits',
			'type'   => 'pledge',
			'user'   => $sponsor,
			'status' => 'planned',
			'when'   => '+14 days',
			'amount' => 400,
		),
	);

	foreach ( $items as $item ) {
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'hma_activity',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'post_author' => $item['user'],
				'post_date'   => gmdate( 'Y-m-d H:i:s', strtotime( $item['when'] ) ),
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, 'hma_type', $item['type'] );
			update_post_meta( $post_id, 'hma_status', $item['status'] );
			update_post_meta( $post_id, 'hma_member', $item['user'] );
			if ( isset( $item['hours'] ) ) {
				update_post_meta( $post_id, 'hma_hours', $item['hours'] );
			}
			if ( isset( $item['amount'] ) ) {
				update_post_meta( $post_id, 'hma_amount', $item['amount'] );
			}
		}
	}
}

function hma_seed_pages() {
	$pages = array(
		'volunteer' => array(
			'title'   => 'Volunteer Dashboard',
			'content' => '[hma_dashboard role="volunteer"]',
			'option'  => 'hma_page_volunteer',
		),
		'sponsor'   => array(
			'title'   => 'Sponsor Dashboard',
			'content' => '[hma_dashboard role="sponsor"]',
			'option'  => 'hma_page_sponsor',
		),
		'login'     => array(
			'title'   => 'Member Login',
			'content' => '[hma_demo_login]',
			'option'  => 'hma_page_login',
		),
	);

	foreach ( $pages as $key => $page ) {
		$existing = (int) get_option( $page['option'] );
		if ( $existing && get_post( $existing ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_title'   => $page['title'],
				'post_content' => $page['content'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_option( $page['option'], $id );
		}
	}

	$login_id = (int) get_option( 'hma_page_login' );
	if ( $login_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $login_id );
	}
}

function hma_dashboard_url_for_user( $user_id ) {
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return '';
	}
	if ( in_array( 'um_sponsor', (array) $user->roles, true ) ) {
		$id = (int) get_option( 'hma_page_sponsor' );
	} elseif ( in_array( 'um_volunteer', (array) $user->roles, true ) ) {
		$id = (int) get_option( 'hma_page_volunteer' );
	} else {
		return '';
	}
	return $id ? get_permalink( $id ) : '';
}

function hma_handle_switch() {
	if ( empty( $_GET['hma_switch'] ) ) {
		return;
	}
	$role = sanitize_key( wp_unslash( $_GET['hma_switch'] ) );
	if ( ! in_array( $role, array( 'volunteer', 'sponsor' ), true ) ) {
		return;
	}
	$user_id = (int) get_option( 'hma_user_' . $role );
	if ( ! $user_id ) {
		return;
	}
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true );
	wp_safe_redirect( hma_dashboard_url_for_user( $user_id ) );
	exit;
}
