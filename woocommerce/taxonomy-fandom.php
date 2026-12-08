<?php
defined( 'ABSPATH' ) || exit;
get_header();

$term = get_queried_object();
$meta = popset_get_fandom_meta( $term->term_id );
?>
<div class="container page-shell">
	<section class="hero-capsule">
		<div class="hero-content">
			<span class="hero-eyebrow"><?php echo esc_html( trim( $meta['emoji'] . ' دنیای ' . $term->name ) ); ?></span>
			<h1 class="hero-title"><?php echo esc_html( $meta['hero_title'] ?: 'کالکشن اختصاصی ' . $term->name ); ?></h1>
			<?php if ( $meta['hero_subtitle'] || $term->description ) : ?>
				<p class="hero-desc"><?php echo esc_html( $meta['hero_subtitle'] ?: wp_strip_all_tags( $term->description ) ); ?></p>
			<?php endif; ?>
			<div class="hero-actions">
				<button type="button" class="btn btn-white" data-open-sheet="popset-size-sheet">سایزیاب هوشمند 📏</button>
				<a class="btn btn-glass" href="<?php echo esc_url( home_url( '/' ) ); ?>">همه فندوم‌ها</a>
			</div>
		</div>
		<?php if ( ! empty( $meta['hero_banner'] ) ) : ?>
			<div class="hero-media has-image">
				<img src="<?php echo esc_url( $meta['hero_banner'] ); ?>" alt="<?php echo esc_attr( $term->name ); ?>">
			</div>
		<?php endif; ?>
	</section>

	<?php if ( have_posts() ) : ?>
		<div class="products-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				popset_render_product_card( get_the_ID() );
			}
			?>
		</div>
		<div style="margin-top:26px; text-align:center;">
			<?php the_posts_pagination(); ?>
		</div>
	<?php else : ?>
		<div class="empty-state"><strong>هنوز محصولی برای فندوم <?php echo esc_html( $term->name ); ?> ثبت نشده است.</strong></div>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
