<?php
defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	global $product;
	$pid        = $product->get_id();
	$opts       = popset_get_options();
	$is_set     = 'yes' === get_post_meta( $pid, '_popset_is_complete_set', true );
	$fabric     = get_post_meta( $pid, '_popset_fabric_info', true );
	$fit        = get_post_meta( $pid, '_popset_fit_type', true );
	$wash_care  = get_post_meta( $pid, '_popset_wash_care', true );
	$terms      = get_the_terms( $pid, 'fandom' );
	$fandom_obj = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0] : null;

	$gallery_ids = array();
	if ( $product->get_image_id() ) {
		$gallery_ids[] = $product->get_image_id();
	}
	$gallery_ids = array_merge( $gallery_ids, $product->get_gallery_image_ids() );
	?>
	<div class="container">
		<?php wc_print_notices(); ?>

		<div class="pdp-wrap" id="product-<?php the_ID(); ?>">
			<div class="pdp-gallery">
				<div class="pdp-slider" id="popset-pdp-slider">
					<?php if ( ! empty( $gallery_ids ) ) : ?>
						<?php foreach ( $gallery_ids as $img_id ) : ?>
							<div class="pdp-slide">
								<?php echo wp_get_attachment_image( $img_id, 'large' ); ?>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div class="pdp-slide">
							<img src="<?php echo esc_url( wc_placeholder_img_src( 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>">
						</div>
					<?php endif; ?>
				</div>

				<?php if ( count( $gallery_ids ) > 1 ) : ?>
					<div class="pdp-thumbs" id="popset-pdp-thumbs">
						<?php foreach ( $gallery_ids as $idx => $img_id ) : ?>
							<button type="button" class="pdp-thumb <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-slide-index="<?php echo esc_attr( $idx ); ?>">
								<?php echo wp_get_attachment_image( $img_id, 'thumbnail' ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="pdp-info-card">
				<div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px;">
					<?php if ( $fandom_obj ) : ?>
						<a href="<?php echo esc_url( get_term_link( $fandom_obj ) ); ?>" class="pill-badge" style="background:var(--fandom-surface); color:var(--fandom-primary);">
							<?php echo esc_html( $fandom_obj->name ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $is_set ) : ?>
						<span class="pill-badge is-set">ست کامل (تیشرت + شلوارک)</span>
					<?php endif; ?>
				</div>

				<h1 class="pdp-title"><?php the_title(); ?></h1>

				<div class="pdp-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

				<?php if ( '1' === $opts['enable_size_finder'] ) : ?>
					<div style="margin-bottom:14px;">
						<button type="button" class="btn btn-outline btn-sm" data-open-sheet="popset-size-sheet">📏 راهنمای سایز و سایزیاب هوشمند</button>
					</div>
				<?php endif; ?>

				<div class="popset-pdp-cart-form">
					<?php woocommerce_template_single_add_to_cart(); ?>
				</div>

				<?php if ( $fabric || $fit || $wash_care ) : ?>
					<div class="pdp-specs">
						<?php if ( $fabric ) : ?>
							<div class="pdp-spec-box"><strong>جنس پارچه و چاپ</strong><?php echo esc_html( $fabric ); ?></div>
						<?php endif; ?>
						<?php if ( $fit ) : ?>
							<div class="pdp-spec-box"><strong>فرم تن‌خور</strong><?php echo esc_html( $fit ); ?></div>
						<?php endif; ?>
						<?php if ( $wash_care ) : ?>
							<div class="pdp-spec-box"><strong>نگهداری و شستشو</strong><?php echo esc_html( $wash_care ); ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( get_the_content() ) : ?>
					<div style="margin-top:20px; border-top:1px solid var(--border-subtle); padding-top:16px; font-size:0.9rem; color:var(--text-muted);">
						<h3 style="margin:0 0 8px; color:var(--text-main); font-size:0.95rem;">توضیحات محصول</h3>
						<?php the_content(); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<?php
		$related_args = array(
			'post_type'      => 'product',
			'posts_per_page' => 4,
			'post__not_in'   => array( $pid ),
		);
		if ( $fandom_obj ) {
			$related_args['tax_query'] = array(
				array(
					'taxonomy' => 'fandom',
					'field'    => 'term_id',
					'terms'    => $fandom_obj->term_id,
				),
			);
		}
		$related = new WP_Query( $related_args );
		if ( $related->have_posts() ) :
			?>
			<section style="margin-bottom:36px;">
				<h2 class="section-heading" style="margin-bottom:14px;">ست‌های مشابه که ممکن است دوست داشته باشی</h2>
				<div class="products-grid">
					<?php
					while ( $related->have_posts() ) {
						$related->the_post();
						popset_render_product_card( get_the_ID() );
					}
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	</div>

	<div class="pdp-sticky-bar">
		<div>
			<div style="font-size:0.72rem; color:var(--text-muted);">قیمت محصول</div>
			<div style="font-weight:900; font-size:0.95rem; color:var(--fandom-primary);"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
		</div>
		<button type="button" class="btn btn-primary" data-quick-view="<?php echo esc_attr( $pid ); ?>">انتخاب سایز و خرید سریع</button>
	</div>
	<?php
endwhile;

get_footer();
