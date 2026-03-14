<?php
/**
 * Footer – matches www.antares-tech.com live design
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$contact_anchor = home_url( '/#get_in' );
?>
<footer>
	<div class="container-fluid">
		<div class="cmn_hdr text-center">
			<h2><span> CONNECT WITH US</span><br/> WE'RE READY TO<br/> TALK OPPORTUNITIES</h2>
			<p><a href="<?php echo esc_url( $contact_anchor ); ?>" class="btn btn-primary cmn_btn">Get In Touch</a></p>
		</div>
		<div class="footer-menu">
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
				<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'about' ) ) ?: home_url( '/about/' ) ); ?>">About</a></li>
				<li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'our-work' ) ) ?: home_url( '/our-work/' ) ); ?>">Our Work</a></li>
				<li><a href="<?php echo esc_url( $contact_anchor ); ?>">Contact</a></li>
			</ul>
		</div>
		<p class="text-center">&copy; <?php echo esc_html( date( 'Y' ) ); ?> Antares Tech. All rights reserved.</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
