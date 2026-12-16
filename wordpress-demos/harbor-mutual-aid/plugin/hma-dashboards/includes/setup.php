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
		'volunteer' => 'Volunteer',
		'sponsor'   => 'Sponsor',
	);

	$um_roles = get_option( 'um_roles', array() );
	if ( ! is_array( $um_roles ) ) {
		$um_roles = array();
	}

	foreach ( $defs as $id => $title ) {
		$meta = array(
			'name'                        => $title,
			'_um_is_custom'               => '1',
			'_um_can_access_wpadmin'      => 0,
			'_um_can_edit_profile'        => 1,
			'_um_can_edit_everyone'       => 0,
			'_um_can_delete_profile'      => 0,
			'_um_status'                  => 'approved',
			'_um_priority'                => 10,
			'_um_default_homepage'        => 0,
			'_um_redirect_after_login'    => 'redirect_url',
			'_um_login_redirect_url'      => '',
			'wp_capabilities'             => array( 'read' => true ),
		);
		update_option( "um_role_{$id}_meta", $meta );

		if ( ! in_array( $id, $um_roles, true ) ) {
			$um_roles[] = $id;
		}

		$wp_role = 'um_' . $id;
		if ( ! get_role( $wp_role ) ) {
			add_role( $wp_role, $title, array( 'read' => true ) );
		}
	}

	update_option( 'um_roles', array_values( array_unique( $um_roles ) ) );

	if ( function_exists( 'wp_roles' ) ) {
		$GLOBALS['wp_roles'] = null;
		wp_roles();
	}
}

function hma_assign_role( $user_id, $role_key ) {
	$wp_role = 'um_' . $role_key;
	$user    = new WP_User( $user_id );
	$user->set_role( $wp_role );
	update_user_meta( $user_id, 'role', $wp_role );
	update_user_meta( $user_id, 'account_status', 'approved' );

	if ( function_exists( 'UM' ) && UM()->roles() ) {
		UM()->roles()->set_role( $user_id, $wp_role );
	}
}

function hma_demo_role_for_user( $user_id ) {
	$user_id = (int) $user_id;
	if ( $user_id && $user_id === (int) get_option( 'hma_user_sponsor' ) ) {
		return 'sponsor';
	}
	if ( $user_id && $user_id === (int) get_option( 'hma_user_volunteer' ) ) {
		return 'volunteer';
	}

	$user = get_userdata( $user_id );
	if ( $user ) {
		$roles = (array) $user->roles;
		if ( in_array( 'um_sponsor', $roles, true ) ) {
			return 'sponsor';
		}
		if ( in_array( 'um_volunteer', $roles, true ) ) {
			return 'volunteer';
		}
	}

	$meta = (string) get_user_meta( $user_id, 'role', true );
	if ( false !== strpos( $meta, 'sponsor' ) ) {
		return 'sponsor';
	}
	if ( false !== strpos( $meta, 'volunteer' ) ) {
		return 'volunteer';
	}

	return '';
}

function hma_maybe_seed() {
	if ( ! get_option( 'hma_needs_seed' ) ) {
		hma_repair_demo_users();
		return;
	}
	if ( ! class_exists( 'UM' ) && ! function_exists( 'UM' ) ) {
		return;
	}

	hma_ensure_roles();
	hma_seed_users();
	hma_seed_activities();
	hma_seed_pages();
	hma_point_role_redirects();
	delete_option( 'hma_needs_seed' );
	update_option( 'hma_seeded', 1 );
}

function hma_repair_demo_users() {
	if ( ! get_option( 'hma_seeded' ) ) {
		return;
	}
	hma_ensure_roles();
	foreach ( array( 'volunteer', 'sponsor' ) as $role ) {
		$id = (int) get_option( 'hma_user_' . $role );
		if ( $id ) {
			hma_assign_role( $id, $role );
		}
	}
	hma_point_role_redirects();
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
				'hma_hours'            => 42,
				'hma_shifts_done'      => 18,
				'hma_neighborhood'     => 'East Pier',
				'hma_joined'           => '2025-03-12',
				'hma_skills'           => 'Food packing, delivery, intake desk',
				'hma_profile_complete' => 85,
				'description'          => 'Weekend volunteer focused on pantry packing and neighborhood delivery routes.',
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
				'hma_pledged'          => 2400,
				'hma_gifts'            => 6,
				'hma_org'              => 'North Wharf Collective',
				'hma_joined'           => '2024-11-02',
				'hma_focus'            => 'Pantry restock & winter coats',
				'hma_profile_complete' => 92,
				'description'          => 'Local sponsor supporting seasonal drives and pantry restocks.',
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
				)
			);
		} else {
			wp_update_user(
				array(
					'ID'           => $id,
					'display_name' => $u['name'],
					'first_name'   => $u['first'],
					'last_name'    => $u['last'],
				)
			);
			wp_set_password( $u['pass'], $id );
		}
		if ( is_wp_error( $id ) ) {
			continue;
		}
		foreach ( $u['meta'] as $key => $value ) {
			update_user_meta( $id, $key, $value );
		}
		hma_assign_role( $id, $role );
		update_option( 'hma_user_' . $role, (int) $id );
	}
}

function hma_seed_activities() {
	$existing = get_posts(
		array(
			'post_type'      => 'hma_activity',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'fields'         => 'ids',
		)
	);
	if ( $existing ) {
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
		$event_ts = strtotime( $item['when'] );
		// Keep post_date in the past so WP does not schedule future-dated publishes.
		$post_id  = wp_insert_post(
			array(
				'post_type'   => 'hma_activity',
				'post_title'  => $item['title'],
				'post_status' => 'publish',
				'post_author' => $item['user'] ? $item['user'] : 1,
				'post_date'   => gmdate( 'Y-m-d H:i:s', min( $event_ts, time() - DAY_IN_SECONDS ) ),
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, 'hma_type', $item['type'] );
			update_post_meta( $post_id, 'hma_status', $item['status'] );
			update_post_meta( $post_id, 'hma_member', $item['user'] );
			update_post_meta( $post_id, 'hma_event_date', gmdate( 'Y-m-d', $event_ts ) );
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

	foreach ( $pages as $page ) {
		$existing = (int) get_option( $page['option'] );
		if ( $existing && get_post( $existing ) ) {
			wp_update_post(
				array(
					'ID'           => $existing,
					'post_content' => $page['content'],
				)
			);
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

	// Keep posts as front page to avoid login redirect loops with UM.
	update_option( 'show_on_front', 'posts' );
}

function hma_point_role_redirects() {
	$vol = (int) get_option( 'hma_page_volunteer' );
	$spo = (int) get_option( 'hma_page_sponsor' );
	if ( $vol ) {
		$meta = get_option( 'um_role_volunteer_meta', array() );
		$meta['_um_login_redirect_url'] = get_permalink( $vol );
		update_option( 'um_role_volunteer_meta', $meta );
	}
	if ( $spo ) {
		$meta = get_option( 'um_role_sponsor_meta', array() );
		$meta['_um_login_redirect_url'] = get_permalink( $spo );
		update_option( 'um_role_sponsor_meta', $meta );
	}
}

function hma_dashboard_url_for_user( $user_id ) {
	$role = hma_demo_role_for_user( $user_id );
	if ( 'sponsor' === $role ) {
		$id = (int) get_option( 'hma_page_sponsor' );
		return $id ? get_permalink( $id ) : home_url( '/sponsor-dashboard/' );
	}
	if ( 'volunteer' === $role ) {
		$id = (int) get_option( 'hma_page_volunteer' );
		return $id ? get_permalink( $id ) : home_url( '/volunteer-dashboard/' );
	}
	return '';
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
	hma_assign_role( $user_id, $role );
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true );

	$url = hma_dashboard_url_for_user( $user_id );
	if ( ! $url ) {
		$url = home_url( 'sponsor' === $role ? '/sponsor-dashboard/' : '/volunteer-dashboard/' );
	}
	wp_safe_redirect( $url );
	exit;
}
