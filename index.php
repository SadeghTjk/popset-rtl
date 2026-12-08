<?php get_header(); ?>
<div class="container page-shell">
	<div class="page-card">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class(); ?> style="margin-bottom:28px;">
					<h1 style="margin-top:0;"><?php the_title(); ?></h1>
					<div><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>محتوایی برای نمایش یافت نشد. هنوز اتو کشی مونده!</p>
		<?php endif; ?>
	</div>
</div>
<?php get_footer(); ?>
