<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>

<section class="hero">
	<div class="container">
		<span class="eyebrow">Xin chao</span>
		<h1>Website cua ban tren <span>WordPress</span></h1>
		<p>Trang duoc dung boi Docker: WordPress, MySQL va phpMyAdmin chay cung nhau. Chinh sua giao dien ngay trong thu muc <code>wp-content/themes</code>.</p>
		<div class="hero-actions">
			<a class="btn btn-primary" href="<?php echo esc_url( admin_url() ); ?>">Vao trang quan tri</a>
			<a class="btn btn-secondary" href="#bai-viet">Xem bai viet</a>
		</div>
	</div>
</section>

<section class="features">
	<div class="container">
		<div class="section-heading">
			<h2>Moi thu da san sang</h2>
			<p>Mot vai diem noi bat cua he thong hien tai.</p>
		</div>
		<div class="feature-grid">
			<div class="feature-card">
				<div class="feature-icon">&#9889;</div>
				<h3>Docker hoa</h3>
				<p>WordPress, MySQL, phpMyAdmin chay doc lap, de nhan ban va trien khai.</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">&#127912;</div>
				<h3>Giao dien rieng</h3>
				<p>Theme tuy chinh, sua truc tiep tren may qua thu muc mount san.</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">&#128274;</div>
				<h3>Du lieu an toan</h3>
				<p>Database va file duoc luu vao Docker volume, khong mat khi restart.</p>
			</div>
		</div>
	</div>
</section>

<section class="content-section" id="bai-viet">
	<div class="container">
		<div class="section-heading">
			<h2>Bai viet moi nhat</h2>
			<p>Cac bai viet gan day tu blog cua ban.</p>
		</div>
		<?php
		$dachieu_recent = new WP_Query( array(
			'posts_per_page' => 6,
			'post_status'    => 'publish',
		) );
		?>
		<?php if ( $dachieu_recent->have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( $dachieu_recent->have_posts() ) : $dachieu_recent->the_post(); ?>
					<a class="post-card" href="<?php the_permalink(); ?>">
						<div class="post-thumb">
							<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large' ); } ?>
						</div>
						<div class="post-card-body">
							<span class="post-date"><?php echo esc_html( get_the_date() ); ?></span>
							<h3><?php the_title(); ?></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						</div>
					</a>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<div class="empty-state">
				<p>Chua co bai viet nao. Tao bai viet dau tien trong trang quan tri.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="container">
	<div class="cta-band">
		<h2>San sang bat dau?</h2>
		<p>Truy cap trang quan tri de them noi dung, tuy chinh theme hoac cai plugin moi.</p>
		<a class="btn btn-primary" href="<?php echo esc_url( admin_url() ); ?>">Mo trang quan tri</a>
	</div>
</section>

<?php get_footer(); ?>
