<?php
/**
 * Header – matches www.antares-tech.com live design
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$home_url     = home_url( '/' );
$about_url    = get_permalink( get_page_by_path( 'about' ) ) ?: home_url( '/about/' );
$our_work_url = get_permalink( get_page_by_path( 'our-work' ) ) ?: home_url( '/our-work/' );
$webrtc_url   = get_permalink( get_page_by_path( 'webrtc' ) ) ?: home_url( '/webrtc/' );
$blog_url     = get_permalink( get_page_by_path( 'blog' ) ) ?: home_url( '/blog/' );
$contact_anchor = home_url( '/#get_in' );
$live_images  = 'https://antares-tech.com/wp-content/themes/antares-tech/images';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="shortcut icon" href="<?php echo esc_url( $live_images . '/favicon.png' ); ?>" alt=""/>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'home page wp-singular' ); ?>>
<?php wp_body_open(); ?>

<header id="header_id">
	<div class="cus_nav">
		<div class="cus_nav_outr">
			<div class="container-fluid">
				<div class="cus_nav_innr">
					<div class="logo_area">
						<a href="<?php echo esc_url( $home_url ); ?>"><img class="img-fluid" src="<?php echo esc_url( $live_images . '/logo.png' ); ?>" alt="Antares Tech"/></a>
					</div>
					<div class="nav_area">
						<div class="right_nav">
							<div class="navbar-header">
								<div class="open">
									<span class="cls"></span>
									<span>
										<ul id="menu-header-menu" class="sub-menu">
											<li class="<?php echo is_front_page() ? 'current-menu-item active' : ''; ?>"><a title="Home" href="<?php echo esc_url( $home_url ); ?>">Home</a></li>
											<li><a title="About" href="<?php echo esc_url( $about_url ); ?>">About</a></li>
											<li><a title="Our Work" href="<?php echo esc_url( $our_work_url ); ?>">Our Work</a></li>
											<li><a title="WebRTC" href="<?php echo esc_url( $webrtc_url ); ?>">WebRTC</a></li>
											<li><a title="Blog" href="<?php echo esc_url( $blog_url ); ?>">Blog</a></li>
										</ul>
									</span>
									<span class="cls"></span>
								</div>
							</div>
							<div class="team-social-innr">
								<div class="socila-media">
									<ul class="fllow_bx">
										<li>
											<a href="<?php echo esc_url( $contact_anchor ); ?>"> Get In Touch </a>
										</li>
										<li>
											<a href="https://www.linkedin.com/company/antares-tech/" target="_blank" rel="noopener"> <i class="fa fa-linkedin" aria-hidden="true"></i> </a>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</header>
