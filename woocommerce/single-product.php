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
	$in_stock   = $product->is_in_stock();
	$title      = get_the_title();

	$gallery_ids = array();
	if ( $product->get_image_id() ) {
		$gallery_ids[] = $product->get_image_id();
	}
	$gallery_ids   = array_values( array_unique( array_merge( $gallery_ids, $product->get_gallery_image_ids() ) ) );
	$gallery_count = count( $gallery_ids );
	?>
	<div class="container">
		<?php wc_print_notices(); ?>

		<div class="pdp-wrap" id="product-<?php the_ID(); ?>">
			<div class="pdp-gallery">
				<div class="pdp-slider" id="popset-pdp-slider" role="region" aria-roledescription="carousel" aria-label="<?php echo esc_attr( 'تصاویر ' . $title ); ?>" tabindex="0">
					<?php if ( $gallery_ids ) : ?>
						<?php foreach ( $gallery_ids as $idx => $img_id ) : ?>
							<div class="pdp-slide" data-image-id="<?php echo esc_attr( $img_id ); ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( popset_to_persian_digits( ( $idx + 1 ) . ' از ' . $gallery_count ) ); ?>">
								<?php
								echo wp_get_attachment_image(
									$img_id,
									'woocommerce_single',
									false,
									array(
										'alt'           => get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: $title,
										'sizes'         => '(min-width: 960px) 580px, 100vw',
										'loading'       => 0 === $idx ? 'eager' : 'lazy',
										'fetchpriority' => 0 === $idx ? 'high' : 'low',
										'decoding'      => 0 === $idx ? 'sync' : 'async',
									)
								);
								?>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div class="pdp-slide">
							<img src="<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ); ?>" alt="<?php echo esc_attr( $title ); ?>" width="600" height="600">
						</div>
					<?php endif; ?>
				</div>

				<?php if ( $gallery_count > 1 ) : ?>
					<span class="pdp-counter" aria-hidden="true"><span id="popset-pdp-current">۱</span> / <?php echo esc_html( popset_to_persian_digits( $gallery_count ) ); ?></span>

					<div class="pdp-thumbs" id="popset-pdp-thumbs">
						<?php foreach ( $gallery_ids as $idx => $img_id ) : ?>
							<button type="button" class="pdp-thumb" data-slide-index="<?php echo esc_attr( $idx ); ?>" aria-label="<?php echo esc_attr( popset_to_persian_digits( 'نمایش تصویر ' . ( $idx + 1 ) ) ); ?>"<?php echo 0 === $idx ? ' aria-current="true"' : ''; ?>>
								<?php echo wp_get_attachment_image( $img_id, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="pdp-info-card">
				<?php if ( $fandom_obj || $is_set ) : ?>
					<div class="pdp-badges">
						<?php if ( $fandom_obj ) : ?>
							<a href="<?php echo esc_url( get_term_link( $fandom_obj ) ); ?>" class="pill-badge pdp-fandom-badge"><?php echo esc_html( $fandom_obj->name ); ?></a>
						<?php endif; ?>
						<?php if ( $is_set ) : ?>
							<span class="pill-badge is-set">ست کامل (تیشرت + شلوارک)</span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<h1 class="pdp-title"><?php echo esc_html( $title ); ?></h1>

				<?php if ( wc_review_ratings_enabled() && $product->get_review_count() ) : ?>
					<a class="pdp-rating" href="#tab-reviews">
						<?php echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span><?php echo esc_html( popset_to_persian_digits( $product->get_review_count() ) . ' دیدگاه' ); ?></span>
					</a>
				<?php endif; ?>

				<div class="pdp-price" id="popset-pdp-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

				<?php if ( $product->get_short_description() ) : ?>
					<div class="pdp-excerpt"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
				<?php endif; ?>

				<div class="popset-pdp-cart-form" id="popset-pdp-cart-form">
					<?php if ( '1' === $opts['enable_size_finder'] ) : ?>
						<button type="button" class="pdp-size-link" data-open-sheet="popset-size-sheet">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M3 8l5-5 13 13-5 5L3 8z"/><path d="M7 12l2-2M10 15l2-2M13 18l2-2"/></svg>
							سایز من چنده؟
						</button>
					<?php endif; ?>
					<?php woocommerce_template_single_add_to_cart(); ?>
				</div>

				<?php if ( $fabric || $fit || $wash_care ) : ?>
					<dl class="pdp-specs">
						<?php if ( $fabric ) : ?>
							<div class="pdp-spec-box"><dt>جنس پارچه و چاپ</dt><dd><?php echo esc_html( $fabric ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $fit ) : ?>
							<div class="pdp-spec-box"><dt>فرم تن‌خور</dt><dd><?php echo esc_html( $fit ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $wash_care ) : ?>
							<div class="pdp-spec-box"><dt>نگهداری و شستشو</dt><dd><?php echo esc_html( $wash_care ); ?></dd></div>
						<?php endif; ?>
					</dl>
				<?php endif; ?>

				<?php
				$product_tabs = apply_filters( 'woocommerce_product_tabs', array() );
				if ( $product_tabs ) :
					$is_first_tab = true;
					?>
					<div class="pdp-tabs">
						<?php foreach ( $product_tabs as $key => $product_tab ) : ?>
							<?php if ( empty( $product_tab['callback'] ) ) { continue; } ?>
							<details class="pdp-tab" id="tab-<?php echo esc_attr( $key ); ?>"<?php echo $is_first_tab ? ' open' : ''; ?>>
								<summary><?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key ) ); ?></summary>
								<div class="pdp-tab-body"><?php call_user_func( $product_tab['callback'], $key, $product_tab ); ?></div>
							</details>
							<?php $is_first_tab = false; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<?php
		$related_args = array(
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => 8,
			'post__not_in'           => array( $pid ),
			'no_found_rows'          => true,
			'ignore_sticky_posts'    => true,
			'update_post_term_cache' => true,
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
			<section class="pdp-related" aria-labelledby="pdp-related-title">
				<h2 class="section-heading" id="pdp-related-title">ست‌های مشابه که ممکن است دوست داشته باشی</h2>
				<div class="related-track" tabindex="0" role="group" aria-label="محصولات مشابه">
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

	<div class="pdp-sticky-bar" id="popset-pdp-sticky">
		<div class="pdp-sticky-price">
			<span>قیمت</span>
			<strong id="popset-pdp-sticky-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></strong>
		</div>
		<button type="button" class="btn btn-primary" id="popset-pdp-sticky-cta" <?php disabled( ! $in_stock ); ?>>
			<?php echo $in_stock ? 'افزودن به سبد خرید' : 'ناموجود'; ?>
		</button>
	</div>
	<?php
endwhile;

get_footer();
