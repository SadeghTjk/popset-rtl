<?php get_header(); ?>
<div class="container page-shell">
	<div class="page-card">
		<?php while ( have_posts() ) : the_post(); ?>
			<h1 style="margin-top:0; font-size:1.45rem; font-weight:900;"><?php the_title(); ?></h1>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</div>
<?php get_footer(); ?>
