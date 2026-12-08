<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$opts       = popset_get_options();
$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
?><!doctype html>
<html dir="rtl" lang="fa-IR">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="<?php echo esc_attr( $opts['primary_color'] ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> <?php popset_body_attributes(); ?>>
<?php wp_body_open(); ?>

<?php if ( '1' === $opts['announcement_enabled'] && ! empty( $opts['announcement_text'] ) ) : ?>
	<div class="announcement-bar">
		<?php if ( ! empty( $opts['announcement_url'] ) ) : ?>
			<a href="<?php echo esc_url( $opts['announcement_url'] ); ?>"><?php echo esc_html( $opts['announcement_text'] ); ?></a>
		<?php else : ?>
			<?php echo esc_html( $opts['announcement_text'] ); ?>
		<?php endif; ?>
	</div>
<?php endif; ?>

<header class="site-header">
	<div class="container header-inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="logo-dot" aria-hidden="true"></span>
				<span><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>

		<nav class="desktop-nav" aria-label="منوی اصلی">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
				) );
			} else {
				echo '<ul>';
				echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">صفحه اصلی</a></li>';
				if ( function_exists( 'wc_get_page_permalink' ) ) {
					echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">فروشگاه</a></li>';
					echo '<li><a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">حساب کاربری</a></li>';
				}
				echo '</ul>';
			}
			?>
		</nav>

		<div class="header-actions">
			<button type="button" class="icon-btn" data-open-sheet="popset-search-sheet" aria-label="جستجوی محصولات">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
			</button>

			<?php if ( '1' === $opts['enable_size_finder'] ) : ?>
				<button type="button" class="icon-btn" data-open-sheet="popset-size-sheet" aria-label="سایزیاب هوشمند" title="سایز من چنده؟">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 8l5-5 13 13-5 5L3 8z"/><path d="M7 12l2-2M10 15l2-2M13 18l2-2"/></svg>
				</button>
			<?php endif; ?>

			<?php if ( '1' === $opts['enable_wishlist'] ) : ?>
				<button type="button" class="icon-btn" data-open-sheet="popset-wishlist-sheet" aria-label="علاقه‌مندی‌ها">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
					<span class="badge-count is-zero" data-wishlist-count>0</span>
				</button>
			<?php endif; ?>

			<button type="button" class="icon-btn" data-open-sheet="popset-cart-sheet" aria-label="سبد خرید">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M6 6L5 3H2"/></svg>
				<span class="badge-count <?php echo $cart_count ? '' : 'is-zero'; ?>" data-cart-count><?php echo esc_html( popset_to_persian_digits( $cart_count ) ); ?></span>
			</button>
		</div>
	</div>
</header>

<main id="primary" class="site-main">
