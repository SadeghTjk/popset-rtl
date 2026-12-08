<?php
get_header();

$opts    = popset_get_options();
$fandoms = popset_get_all_fandoms_data();
?>

<section class="fandom-stories-wrap" aria-label="انتخاب فندوم">
	<div class="container">
		<div class="fandom-stories" id="popset-fandom-stories">
			<button type="button"
				class="story-item is-active"
				data-fandom-slug="all"
				style="--item-primary: <?php echo esc_attr( $opts['primary_color'] ); ?>; --item-secondary: <?php echo esc_attr( $opts['secondary_color'] ); ?>; --item-surface: <?php echo esc_attr( $opts['surface_color'] ); ?>;">
				<span class="story-ring">
					<span class="story-avatar">🔥</span>
				</span>
				<span class="story-label">همه ست‌ها</span>
			</button>

			<?php foreach ( $fandoms as $f ) : ?>
				<button type="button"
					class="story-item"
					data-fandom-slug="<?php echo esc_attr( $f['slug'] ); ?>"
					style="--item-primary: <?php echo esc_attr( $f['primary_color'] ); ?>; --item-secondary: <?php echo esc_attr( $f['secondary_color'] ); ?>; --item-surface: <?php echo esc_attr( $f['surface_color'] ); ?>;">
					<span class="story-ring">
						<span class="story-avatar">
							<?php if ( ! empty( $f['story_avatar'] ) ) : ?>
								<img src="<?php echo esc_url( $f['story_avatar'] ); ?>" alt="<?php echo esc_attr( $f['name'] ); ?>">
							<?php else : ?>
								<?php echo esc_html( $f['emoji'] ?: '✨' ); ?>
							<?php endif; ?>
						</span>
						<?php if ( ! empty( $f['badge_text'] ) ) : ?>
							<span class="story-badge"><?php echo esc_html( $f['badge_text'] ); ?></span>
						<?php endif; ?>
					</span>
					<span class="story-label"><?php echo esc_html( $f['name'] ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<div class="container">
	<section class="hero-capsule" id="popset-hero-capsule">
		<div class="hero-content">
			<span class="hero-eyebrow" id="hero-eyebrow"><?php echo esc_html( $opts['hero_eyebrow'] ); ?></span>
			<h1 class="hero-title" id="hero-title"><?php echo esc_html( $opts['hero_title'] ); ?></h1>
			<p class="hero-desc" id="hero-desc"><?php echo esc_html( $opts['hero_desc'] ); ?></p>
			<div class="hero-actions">
				<a href="#popset-catalog" class="btn btn-white"><?php echo esc_html( $opts['hero_cta_text'] ); ?></a>
				<?php if ( '1' === $opts['enable_size_finder'] ) : ?>
					<button type="button" class="btn btn-glass" data-open-sheet="popset-size-sheet">سایز من چنده؟ 📏</button>
				<?php endif; ?>
			</div>
		</div>
		<div class="hero-media" id="hero-media">
			<img id="hero-banner-img" src="" alt="">
		</div>
	</section>

	<section id="popset-catalog">
		<div class="section-toolbar">
			<h2 class="section-heading" id="catalog-heading">جدیدترین ست‌ها و پوشاک فانتزی</h2>
			<div class="filter-strip" id="popset-filter-chips">
				<button type="button" class="chip-btn is-active" data-filter="all">همه</button>
				<button type="button" class="chip-btn" data-filter="sets">ست کامل (تیشرت + شلوارک)</button>
				<button type="button" class="chip-btn" data-filter="sale">تخفیف‌دار 🔥</button>
				<button type="button" class="chip-btn" data-filter="bestsellers">پرفروش‌ترین‌ها</button>
			</div>
		</div>

		<div class="products-grid" id="popset-products-grid">
			<?php
			if ( class_exists( 'WooCommerce' ) ) {
				$initial_query = new WP_Query( array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
				) );
				if ( $initial_query->have_posts() ) {
					while ( $initial_query->have_posts() ) {
						$initial_query->the_post();
						popset_render_product_card( get_the_ID() );
					}
					wp_reset_postdata();
				} else {
					echo '<div class="empty-state"><strong>هنوز محصولی در ووکامرس منتشر نشده است.</strong><p>از پیشخوان وردپرس ← محصولات ← افزودن جدید، اولین ست فانتزی خود را بسازید.</p></div>';
				}
				$max_pages = (int) $initial_query->max_num_pages;
			} else {
				$max_pages = 1;
				echo '<div class="empty-state"><strong>افزونه ووکامرس (WooCommerce) فعال نیست.</strong><p>لطفاً افزونه WooCommerce را نصب و فعال کنید.</p></div>';
			}
			?>
		</div>

		<div class="load-more-wrap" id="popset-load-more-wrap" <?php echo ( $max_pages <= 1 ) ? 'style="display:none;"' : ''; ?>>
			<button type="button" class="btn btn-outline" id="popset-load-more-btn" data-page="1" data-max="<?php echo esc_attr( $max_pages ); ?>">
				نمایش محصولات بیشتر
			</button>
		</div>
	</section>

	<?php if ( '1' === $opts['enable_size_finder'] ) : ?>
	<section class="size-banner">
		<div>
			<h3>در انتخاب سایز مطمئن نیستی؟ 🤔</h3>
			<p>قد و وزنت رو وارد کن تا سایزیاب هوشمند پاپ‌ست در ۳ ثانیه بهترین سایز رو بهت پیشنهاد بده.</p>
		</div>
		<button type="button" class="btn btn-white" data-open-sheet="popset-size-sheet">محاسبه سایز من</button>
	</section>
	<?php endif; ?>

	<section class="trust-strip" aria-label="مزایای خرید از پاپ‌ست">
		<div class="trust-item">
			<span class="trust-icon">🧵</span>
			<div>
				<p class="trust-title">۱۰۰٪ نخ‌پنبه سوپر</p>
				<p class="trust-sub">ضدحساسیت، خنک و بادوام</p>
			</div>
		</div>
		<div class="trust-item">
			<span class="trust-icon">🎨</span>
			<div>
				<p class="trust-title">چاپ DTF ضدترک</p>
				<p class="trust-sub">ثابت بعد از ده‌ها شستشو</p>
			</div>
		</div>
		<div class="trust-item">
			<span class="trust-icon">🔄</span>
			<div>
				<p class="trust-title">۷ روز تعویض سایز</p>
				<p class="trust-sub">خیال راحت در خرید آنلاین</p>
			</div>
		</div>
		<div class="trust-item">
			<span class="trust-icon">🚀</span>
			<div>
				<p class="trust-title">ارسال سریع سراسری</p>
				<p class="trust-sub">بسته‌بندی فانتزی و امن</p>
			</div>
		</div>
	</section>
</div>

<?php get_footer(); ?>
