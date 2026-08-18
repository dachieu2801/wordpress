<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>

<section class="content-section">
	<div class="container" style="max-width: 760px;">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<span class="post-date"><?php echo esc_html( get_the_date() ); ?></span>
				<h1 style="margin: 12px 0 24px; font-size: clamp(1.8rem, 4vw, 2.4rem);"><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-thumb" style="border-radius: 14px; overflow: hidden; margin-bottom: 28px;">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</section>

<?php get_footer(); ?>
