<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<footer class="site-footer" id="lien-he">
		<div class="container">
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
			<ul class="footer-links">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chu</a></li>
				<li><a href="<?php echo esc_url( admin_url() ); ?>">Quan tri</a></li>
			</ul>
		</div>
	</footer>
<?php wp_footer(); ?>
</body>
</html>
