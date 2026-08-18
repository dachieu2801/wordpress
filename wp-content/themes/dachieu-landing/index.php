<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>

<section class="content-section">
	<div class="container">
		<div class="section-heading">
			<h2><?php is_home() ? _e( 'Blog', 'dachieu-landing' ) : the_archive_title(); ?></h2>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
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
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="empty-state">
				<p>Khong tim thay noi dung nao.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
