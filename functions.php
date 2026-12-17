<?php
/**
 * POPSET RTL Theme Functions & Definitions
 *
 * @package POPSET_RTL
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'POPSET_VERSION', '1.0.2' );
define( 'POPSET_DIR', get_template_directory() );
define( 'POPSET_URI', get_template_directory_uri() );

function popset_get_options() {
	$defaults = array(
		'primary_color'           => '#4f46e5',
		'secondary_color'         => '#8b5cf6',
		'surface_color'           => '#eef2ff',
		'default_style_preset'    => 'kawaii',
		'announcement_enabled'    => '1',
		'announcement_text'       => 'ارسال رایگان برای سفارش‌های بالای ۱٬۵۰۰٬۰۰۰ تومان • ضمانت تعویض سایز ۷ روزه',
		'announcement_url'        => '',
		'hero_eyebrow'            => 'کالکشن جدید پاپ‌ست',
		'hero_title'              => 'ست‌های فانتزی و کاراکتری برای استایل خاص تو',
		'hero_desc'               => 'تیشرت و شلوارک‌های نخ‌پنبه با طرح‌های مرد عنکبوتی، باب‌اسفنجی، هلو کیتی و انیمه با چاپ ضدترک و تن‌خور عالی.',
		'hero_cta_text'           => 'مشاهده همه ست‌ها',
		'free_shipping_threshold' => 1500000,
		'whatsapp_url'            => '',
		'telegram_url'            => '',
		'instagram_url'           => '',
		'support_phone'           => '021-00000000',
		'enable_confetti'         => '1',
		'enable_size_finder'      => '1',
		'enable_wishlist'         => '1',
		'enable_bottom_nav'       => '1',
		'font_source'             => 'yekanbakh_local',
	);

	$saved = get_option( 'popset_theme_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, $defaults );
}

function popset_to_persian_digits( $str ) {
	$western = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	return str_replace( $western, $persian, (string) $str );
}

function popset_format_toman( $amount ) {
	$formatted = number_format( (float) $amount, 0, '.', '٬' );
	return popset_to_persian_digits( $formatted ) . ' تومان';
}

function popset_setup() {
	load_theme_textdomain( 'popset', POPSET_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );

	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 480,
		'single_image_width'    => 900,
		'product_grid'          => array(
			'default_rows'    => 4,
			'min_rows'        => 2,
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 4,
		),
	) );
	register_nav_menus( array(
		'primary' => 'منوی اصلی هدر (دسکتاپ)',
		'footer'  => 'منوی دسترسی سریع فوتر',
	) );
}
add_action( 'after_setup_theme', 'popset_setup' );

function popset_enqueue_assets() {
	$opts = popset_get_options();

	wp_enqueue_style( 'popset-style', get_stylesheet_uri(), array(), POPSET_VERSION );

	$active_fandom = popset_get_current_fandom_config();
	$inline_css    = sprintf(
		':root { --brand-primary: %1$s; --brand-secondary: %2$s; --brand-surface: %3$s; --fandom-primary: %4$s; --fandom-secondary: %5$s; --fandom-surface: %6$s; }',
		esc_attr( $opts['primary_color'] ),
		esc_attr( $opts['secondary_color'] ),
		esc_attr( $opts['surface_color'] ),
		esc_attr( $active_fandom['primary_color'] ),
		esc_attr( $active_fandom['secondary_color'] ),
		esc_attr( $active_fandom['surface_color'] )
	);
	wp_add_inline_style( 'popset-style', $inline_css );

	wp_enqueue_script( 'popset-app', POPSET_URI . '/assets/js/app.js', array(), POPSET_VERSION, true );

	$cart_count   = 0;
	$checkout_url = home_url( '/' );
	$cart_url     = home_url( '/' );
	if ( function_exists( 'WC' ) && WC()->cart ) {
		$cart_count   = WC()->cart->get_cart_contents_count();
		$checkout_url = wc_get_checkout_url();
		$cart_url     = wc_get_cart_url();
	}

	wp_localize_script( 'popset-app', 'POPSET_DATA', array(
		'ajaxUrl'               => admin_url( 'admin-ajax.php' ),
		'nonce'                 => wp_create_nonce( 'popset_nonce' ),
		'freeShippingThreshold' => (int) $opts['free_shipping_threshold'],
		'enableConfetti'        => '1' === $opts['enable_confetti'],
		'cartCount'             => (int) $cart_count,
		'cartUrl'               => esc_url_raw( $cart_url ),
		'checkoutUrl'           => esc_url_raw( $checkout_url ),
		'defaultTheme'          => array(
			'slug'            => 'all',
			'name'            => 'همه فندوم‌ها',
			'primary_color'   => $opts['primary_color'],
			'secondary_color' => $opts['secondary_color'],
			'surface_color'   => $opts['surface_color'],
			'style_preset'    => $opts['default_style_preset'],
			'hero_eyebrow'    => $opts['hero_eyebrow'],
			'hero_title'      => $opts['hero_title'],
			'hero_subtitle'   => $opts['hero_desc'],
			'hero_banner'     => '',
		),
		'fandoms'               => popset_get_all_fandoms_data(),
		'i18n'                  => array(
			'addedToCart'   => 'به سبد خرید اضافه شد!',
			'selectOptions' => 'لطفاً ابتدا همه گزینه‌ها (مثلاً سایز) را انتخاب کنید.',
			'loading'       => 'در حال بارگذاری...',
			'emptyCart'     => 'سبد خرید شما فعلاً خالی است. یک ست باحال انتخاب کن!',
			'emptyWishlist' => 'هنوز محصولی به علاقه‌مندی‌ها اضافه نکرده‌اید.',
			'noResults'     => 'محصولی با این مشخصات پیدا نشد.',
			'errorGeneric'  => 'خطایی رخ داد. لطفاً دوباره تلاش کنید.',
		),
	) );
}
add_action( 'wp_enqueue_scripts', 'popset_enqueue_assets' );

function popset_preload_font() {
	if ( 'custom' === popset_get_options()['font_source'] ) {
		return;
	}
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( POPSET_URI . '/assets/fonts/YekanBakhNoEn-VF.woff2' )
	);
}
add_action( 'wp_head', 'popset_preload_font', 1 );

function popset_is_custom_product_page() {
	return function_exists( 'is_product' ) && is_product();
}

// The product page is fully theme-styled; WooCommerce and core block CSS only fight it.
function popset_trim_wc_styles( $styles ) {
	return popset_is_custom_product_page() ? array() : $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'popset_trim_wc_styles' );

function popset_dequeue_core_styles() {
	if ( ! popset_is_custom_product_page() ) {
		return;
	}
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles', 'wc-blocks-style' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'popset_dequeue_core_styles', 100 );

add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'woocommerce_product_additional_information_heading', '__return_empty_string' );

function popset_enqueue_admin_assets( $hook ) {
	$screen = get_current_screen();
	$is_popset_page = (
		( $screen && 'fandom' === $screen->taxonomy ) ||
		false !== strpos( (string) $hook, 'popset-settings' )
	);

	if ( ! $is_popset_page ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();
	wp_enqueue_style( 'popset-admin-css', POPSET_URI . '/assets/css/admin.css', array(), POPSET_VERSION );
	wp_enqueue_script(
		'popset-admin-js',
		POPSET_URI . '/assets/js/admin-fandom.js',
		array( 'jquery', 'wp-color-picker' ),
		POPSET_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'popset_enqueue_admin_assets' );

require_once POPSET_DIR . '/inc/fandom-taxonomy.php';
require_once POPSET_DIR . '/inc/theme-options.php';
require_once POPSET_DIR . '/inc/product-meta.php';
require_once POPSET_DIR . '/inc/ajax-handlers.php';
require_once POPSET_DIR . '/inc/maintenance-mode.php';

function popset_body_attributes() {
	$active = popset_get_current_fandom_config();
	printf( ' data-fandom-style="%s"', esc_attr( $active['style_preset'] ) );
}

function popset_render_product_card( $product_id ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return;
	}
	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		return;
	}

	$opts         = popset_get_options();
	$is_set       = 'yes' === get_post_meta( $product_id, '_popset_is_complete_set', true );
	$custom_badge = get_post_meta( $product_id, '_popset_custom_badge', true );
	$fit_type     = get_post_meta( $product_id, '_popset_fit_type', true );

	$terms        = get_the_terms( $product_id, 'fandom' );
	$fandom_name  = '';
	$fandom_emoji = '';
	$card_accent  = $opts['primary_color'];
	$card_surface = $opts['surface_color'];

	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		$term         = $terms[0];
		$f_data       = popset_get_fandom_meta( $term->term_id );
		$fandom_name  = $term->name;
		$fandom_emoji = $f_data['emoji'];
		$card_accent  = $f_data['primary_color'];
		$card_surface = $f_data['surface_color'];
	}

	$thumb_url = get_the_post_thumbnail_url( $product_id, 'woocommerce_thumbnail' );
	if ( ! $thumb_url ) {
		$thumb_url = wc_placeholder_img_src( 'woocommerce_thumbnail' );
	}

	$sale_percent = '';
	if ( $product->is_on_sale() && $product->is_type( 'simple' ) ) {
		$reg  = (float) $product->get_regular_price();
		$sale = (float) $product->get_sale_price();
		if ( $reg > 0 && $sale < $reg ) {
			$sale_percent = popset_to_persian_digits( round( ( ( $reg - $sale ) / $reg ) * 100 ) ) . '٪';
		}
	}
	?>
	<article class="product-card"
		style="--card-accent: <?php echo esc_attr( $card_accent ); ?>; --card-surface: <?php echo esc_attr( $card_surface ); ?>;"
		data-product-id="<?php echo esc_attr( $product_id ); ?>">
		<div class="card-media">
			<a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
				<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy">
			</a>

			<div class="card-badges">
				<?php if ( $is_set ) : ?>
					<span class="pill-badge is-set">ست کامل</span>
				<?php endif; ?>
				<?php if ( $sale_percent ) : ?>
					<span class="pill-badge is-sale"><?php echo esc_html( $sale_percent ); ?> تخفیف</span>
				<?php elseif ( $product->is_on_sale() ) : ?>
					<span class="pill-badge is-sale">حراج</span>
				<?php endif; ?>
				<?php if ( $custom_badge ) : ?>
					<span class="pill-badge is-custom"><?php echo esc_html( $custom_badge ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( '1' === $opts['enable_wishlist'] ) : ?>
				<button type="button"
					class="wishlist-btn"
					data-wishlist-toggle="<?php echo esc_attr( $product_id ); ?>"
					aria-label="افزودن به علاقه‌مندی‌ها">
					<svg viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
				</button>
			<?php endif; ?>

			<button type="button"
				class="quick-add-fab"
				data-quick-view="<?php echo esc_attr( $product_id ); ?>"
				aria-label="خرید سریع <?php echo esc_attr( $product->get_name() ); ?>"
				title="انتخاب سایز و افزودن سریع">+</button>
		</div>

		<div class="card-body">
			<?php if ( $fandom_name ) : ?>
				<span class="card-fandom-tag">
					<?php if ( $fandom_emoji ) : ?><span><?php echo esc_html( $fandom_emoji ); ?></span><?php endif; ?>
					<?php echo esc_html( $fandom_name ); ?>
				</span>
			<?php endif; ?>

			<h3 class="card-title">
				<a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
					<?php echo esc_html( $product->get_name() ); ?>
				</a>
			</h3>

			<?php if ( $fit_type ) : ?>
				<div class="card-meta-mini">تن‌خور: <?php echo esc_html( $fit_type ); ?></div>
			<?php endif; ?>

			<div class="card-price">
				<?php echo wp_kses_post( $product->get_price_html() ); ?>
			</div>
		</div>
	</article>
	<?php
}
