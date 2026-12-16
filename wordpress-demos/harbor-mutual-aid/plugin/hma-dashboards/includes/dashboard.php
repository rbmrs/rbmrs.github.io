<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'hma_dashboard', 'hma_render_dashboard' );
add_shortcode( 'hma_demo_login', 'hma_render_demo_login' );
add_filter( 'um_profile_tabs', 'hma_profile_tabs', 1000 );
add_action( 'um_profile_content_hma_dash', 'hma_profile_tab_content' );

function hma_activities_for( $user_id, $type = null ) {
	$args = array(
		'post_type'      => 'hma_activity',
		'posts_per_page' => 8,
		'meta_query'     => array(
			array(
				'key'   => 'hma_member',
				'value' => $user_id,
			),
		),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $type ) {
		$args['meta_query'][] = array(
			'key'   => 'hma_type',
			'value' => $type,
		);
	}
	return get_posts( $args );
}

function hma_initials( $user_id ) {
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return '?';
	}
	$first = mb_substr( $user->first_name ?: $user->display_name, 0, 1 );
	$last  = mb_substr( $user->last_name ?: '', 0, 1 );
	return strtoupper( $first . $last );
}

function hma_switcher_html( $current_role ) {
	$vol = add_query_arg( 'hma_switch', 'volunteer', home_url( '/' ) );
	$spo = add_query_arg( 'hma_switch', 'sponsor', home_url( '/' ) );
	ob_start();
	?>
	<div class="hma-switcher" role="navigation" aria-label="Demo account switcher">
		<span class="hma-switcher__label">Demo accounts</span>
		<a class="hma-switcher__btn<?php echo 'volunteer' === $current_role ? ' is-active' : ''; ?>" href="<?php echo esc_url( $vol ); ?>">Volunteer — Maya</a>
		<a class="hma-switcher__btn<?php echo 'sponsor' === $current_role ? ' is-active' : ''; ?>" href="<?php echo esc_url( $spo ); ?>">Sponsor — Jordan</a>
	</div>
	<?php
	return ob_get_clean();
}

function hma_render_demo_login() {
	$vol = add_query_arg( 'hma_switch', 'volunteer', home_url( '/' ) );
	$spo = add_query_arg( 'hma_switch', 'sponsor', home_url( '/' ) );
	ob_start();
	?>
	<div class="hma-shell hma-shell--login">
		<header class="hma-hero">
			<p class="hma-kicker">Harbor Mutual Aid</p>
			<h1>Member access</h1>
			<p class="hma-lede">Fictional community volunteer network demo. Open either dashboard below — no password typing needed.</p>
		</header>
		<div class="hma-login-grid">
			<a class="hma-login-card" href="<?php echo esc_url( $vol ); ?>">
				<span class="hma-avatar" aria-hidden="true">MC</span>
				<strong>Maya Chen</strong>
				<span>Volunteer</span>
				<code>maya.chen / VolunteerDemo1!</code>
			</a>
			<a class="hma-login-card" href="<?php echo esc_url( $spo ); ?>">
				<span class="hma-avatar hma-avatar--sponsor" aria-hidden="true">JO</span>
				<strong>Jordan Okonkwo</strong>
				<span>Sponsor</span>
				<code>jordan.okonkwo / SponsorDemo1!</code>
			</a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function hma_render_dashboard( $atts ) {
	$atts = shortcode_atts( array( 'role' => 'volunteer' ), $atts, 'hma_dashboard' );
	$role = 'sponsor' === $atts['role'] ? 'sponsor' : 'volunteer';

	if ( ! is_user_logged_in() ) {
		$login = (int) get_option( 'hma_page_login' );
		$url   = $login ? get_permalink( $login ) : wp_login_url();
		return '<p class="hma-note">Please <a href="' . esc_url( $url ) . '">log in</a> to view this dashboard.</p>';
	}

	$user_id   = get_current_user_id();
	$demo_role = hma_demo_role_for_user( $user_id );
	if ( $demo_role && $demo_role !== $role && ! current_user_can( 'manage_options' ) ) {
		$mine = hma_dashboard_url_for_user( $user_id );
		return '<p class="hma-note">This dashboard is for ' . esc_html( $role ) . 's. <a href="' . esc_url( $mine ?: home_url( '/' ) ) . '">Go to your dashboard</a>.</p>';
	}
	if ( ! $demo_role && ! current_user_can( 'manage_options' ) ) {
		$login = (int) get_option( 'hma_page_login' );
		$url   = $login ? get_permalink( $login ) : home_url( '/member-login/' );
		return '<p class="hma-note">Please <a href="' . esc_url( $url ) . '">open a demo account</a> to view this dashboard.</p>';
	}

	// When an admin previews, show the requested role’s seeded user data.
	if ( current_user_can( 'manage_options' ) && $demo_role !== $role ) {
		$seeded = (int) get_option( 'hma_user_' . $role );
		if ( $seeded ) {
			$user_id = $seeded;
		}
	}

	return 'sponsor' === $role ? hma_sponsor_dashboard( $user_id ) : hma_volunteer_dashboard( $user_id );
}

function hma_stat_card( $label, $value, $hint = '' ) {
	return '<div class="hma-stat"><span class="hma-stat__value">' . esc_html( $value ) . '</span><span class="hma-stat__label">' . esc_html( $label ) . '</span>' . ( $hint ? '<span class="hma-stat__hint">' . esc_html( $hint ) . '</span>' : '' ) . '</div>';
}

function hma_progress( $pct ) {
	$pct = max( 0, min( 100, (int) $pct ) );
	return '<div class="hma-progress" role="img" aria-label="Profile ' . $pct . '% complete"><div class="hma-progress__track"><div class="hma-progress__bar" style="width:' . $pct . '%"></div></div><span>' . $pct . '% profile complete</span></div>';
}

function hma_activity_list( $posts, $mode ) {
	if ( ! $posts ) {
		return '<p class="hma-empty">No recent activity yet.</p>';
	}
	$html = '<ul class="hma-activity">';
	foreach ( $posts as $post ) {
		$status = get_post_meta( $post->ID, 'hma_status', true );
		$when   = get_post_meta( $post->ID, 'hma_event_date', true );
		$label  = $when ? date_i18n( 'M j, Y', strtotime( $when ) ) : get_the_date( 'M j, Y', $post );
		$extra  = 'shift' === $mode
			? get_post_meta( $post->ID, 'hma_hours', true ) . ' hrs'
			: '$' . number_format( (float) get_post_meta( $post->ID, 'hma_amount', true ) );
		$html  .= '<li><div><strong>' . esc_html( get_the_title( $post ) ) . '</strong><span class="hma-activity__meta">' . esc_html( $label ) . ' · ' . esc_html( $extra ) . '</span></div><span class="hma-pill hma-pill--' . esc_attr( $status ) . '">' . esc_html( $status ) . '</span></li>';
	}
	$html .= '</ul>';
	return $html;
}

function hma_actions( $items ) {
	$html = '<div class="hma-actions">';
	foreach ( $items as $item ) {
		$html .= '<a class="hma-action" href="' . esc_url( $item['url'] ) . '"><strong>' . esc_html( $item['label'] ) . '</strong><span>' . esc_html( $item['desc'] ) . '</span></a>';
	}
	$html .= '</div>';
	return $html;
}

function hma_volunteer_dashboard( $user_id ) {
	$user   = get_userdata( $user_id );
	$hours  = (int) get_user_meta( $user_id, 'hma_hours', true );
	$shifts = (int) get_user_meta( $user_id, 'hma_shifts_done', true );
	$hood   = get_user_meta( $user_id, 'hma_neighborhood', true );
	$skills = get_user_meta( $user_id, 'hma_skills', true );
	$joined = get_user_meta( $user_id, 'hma_joined', true );
	$pct    = (int) get_user_meta( $user_id, 'hma_profile_complete', true );
	$acts   = hma_activities_for( $user_id, 'shift' );
	$profile = function_exists( 'um_user_profile_url' ) ? um_user_profile_url( $user_id ) : get_author_posts_url( $user_id );

	ob_start();
	echo hma_switcher_html( 'volunteer' );
	?>
	<div class="hma-shell hma-shell--volunteer">
		<header class="hma-head">
			<span class="hma-avatar" aria-hidden="true"><?php echo esc_html( hma_initials( $user_id ) ); ?></span>
			<div>
				<p class="hma-kicker">Harbor Mutual Aid · Volunteer</p>
				<h1><?php echo esc_html( $user->display_name ); ?></h1>
				<p class="hma-lede"><?php echo esc_html( $hood ); ?> neighborhood · joined <?php echo esc_html( $joined ); ?></p>
			</div>
		</header>
		<?php echo hma_progress( $pct ); ?>
		<section class="hma-section">
			<h2>Your impact</h2>
			<div class="hma-stats">
				<?php
				echo hma_stat_card( 'Hours logged', (string) $hours, 'lifetime' );
				echo hma_stat_card( 'Shifts completed', (string) $shifts, 'all time' );
				echo hma_stat_card( 'Upcoming', (string) count( array_filter( $acts, function ( $p ) {
					return 'upcoming' === get_post_meta( $p->ID, 'hma_status', true );
				} ) ), 'on the board' );
				?>
			</div>
		</section>
		<section class="hma-section">
			<h2>Recent & upcoming shifts</h2>
			<?php echo hma_activity_list( $acts, 'shift' ); ?>
		</section>
		<section class="hma-section">
			<h2>Skills on file</h2>
			<p class="hma-skills"><?php echo esc_html( $skills ); ?></p>
		</section>
		<section class="hma-section">
			<h2>Quick actions</h2>
			<?php
			echo hma_actions(
				array(
					array( 'label' => 'Browse open shifts', 'desc' => 'Claim a pantry or delivery slot', 'url' => home_url( '/' ) ),
					array( 'label' => 'Edit profile', 'desc' => 'Update skills and availability', 'url' => $profile ),
					array( 'label' => 'Switch to sponsor demo', 'desc' => 'View Jordan’s dashboard', 'url' => add_query_arg( 'hma_switch', 'sponsor', home_url( '/' ) ) ),
				)
			);
			?>
		</section>
	</div>
	<?php
	return ob_get_clean();
}

function hma_sponsor_dashboard( $user_id ) {
	$user    = get_userdata( $user_id );
	$pledged = (float) get_user_meta( $user_id, 'hma_pledged', true );
	$gifts   = (int) get_user_meta( $user_id, 'hma_gifts', true );
	$org     = get_user_meta( $user_id, 'hma_org', true );
	$focus   = get_user_meta( $user_id, 'hma_focus', true );
	$joined  = get_user_meta( $user_id, 'hma_joined', true );
	$pct     = (int) get_user_meta( $user_id, 'hma_profile_complete', true );
	$acts    = hma_activities_for( $user_id, 'pledge' );
	$profile = function_exists( 'um_user_profile_url' ) ? um_user_profile_url( $user_id ) : get_author_posts_url( $user_id );
	$active  = count( array_filter( $acts, function ( $p ) {
		return in_array( get_post_meta( $p->ID, 'hma_status', true ), array( 'active', 'planned' ), true );
	} ) );

	ob_start();
	echo hma_switcher_html( 'sponsor' );
	?>
	<div class="hma-shell hma-shell--sponsor">
		<header class="hma-head">
			<span class="hma-avatar hma-avatar--sponsor" aria-hidden="true"><?php echo esc_html( hma_initials( $user_id ) ); ?></span>
			<div>
				<p class="hma-kicker">Harbor Mutual Aid · Sponsor</p>
				<h1><?php echo esc_html( $user->display_name ); ?></h1>
				<p class="hma-lede"><?php echo esc_html( $org ); ?> · joined <?php echo esc_html( $joined ); ?></p>
			</div>
		</header>
		<?php echo hma_progress( $pct ); ?>
		<section class="hma-section">
			<h2>Giving overview</h2>
			<div class="hma-stats">
				<?php
				echo hma_stat_card( 'Total pledged', '$' . number_format( $pledged ), 'USD' );
				echo hma_stat_card( 'Supported drives', (string) $gifts, 'completed' );
				echo hma_stat_card( 'Open pledges', (string) $active, 'active & planned' );
				?>
			</div>
		</section>
		<section class="hma-section">
			<h2>Recent pledges</h2>
			<?php echo hma_activity_list( $acts, 'pledge' ); ?>
		</section>
		<section class="hma-section">
			<h2>Funding focus</h2>
			<p class="hma-skills"><?php echo esc_html( $focus ); ?></p>
		</section>
		<section class="hma-section">
			<h2>Quick actions</h2>
			<?php
			echo hma_actions(
				array(
					array( 'label' => 'Start a new pledge', 'desc' => 'Fund a pantry or coat drive', 'url' => home_url( '/' ) ),
					array( 'label' => 'Edit profile', 'desc' => 'Update organization details', 'url' => $profile ),
					array( 'label' => 'Switch to volunteer demo', 'desc' => 'View Maya’s dashboard', 'url' => add_query_arg( 'hma_switch', 'volunteer', home_url( '/' ) ) ),
				)
			);
			?>
		</section>
	</div>
	<?php
	return ob_get_clean();
}

function hma_profile_tabs( $tabs ) {
	if ( ! is_user_logged_in() ) {
		return $tabs;
	}
	if ( ! hma_demo_role_for_user( get_current_user_id() ) ) {
		return $tabs;
	}
	$tabs['hma_dash'] = array(
		'name'   => 'Dashboard',
		'icon'   => 'um-faicon-dashboard',
		'custom' => true,
	);
	return $tabs;
}

function hma_profile_tab_content() {
	$role = hma_demo_role_for_user( get_current_user_id() ) ?: 'volunteer';
	echo do_shortcode( '[hma_dashboard role="' . esc_attr( $role ) . '"]' );
}
