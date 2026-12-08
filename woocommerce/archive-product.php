<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container page-shell">
	<div class="section-toolbar">
		<h1 class="section-heading" style="font-size:1.35rem;"><?php woocommerce_page_title(); ?></h1>
		<?php woocommerce_catalog_ordering(); ?>
	</div>

	<?php if ( woocommerce_product_loop() ) : ?>
		<div class="products-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				popset_render_product_card( get_the_ID() );
			}
			?>
		</div>
		<div style="margin-top:26px; text-align:center;">
			<?php woocommerce_pagination(); ?>
		</div>
	<?php else : ?>
		<div class="empty-state"><strong>محصولی در این بخش یافت نشد.</strong></div>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
