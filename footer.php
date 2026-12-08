<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$opts       = popset_get_options();
$fandoms    = popset_get_all_fandoms_data();
$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<div class="site-logo" style="margin-bottom:8px;">
					<span class="logo-dot"></span>
					<span><?php bloginfo( 'name' ); ?></span>
				</div>
				<p style="font-size:0.84rem; color:var(--text-muted); margin:0 0 12px;">
					<?php echo esc_html( get_bloginfo( 'description' ) ?: 'فروشگاه تخصصی پوشاک فانتزی، ست‌های تیشرت و شلوارک کاراکتری با پارچه نخ‌پنبه و چاپ ماندگار.' ); ?>
				</p>
				<div class="social-row">
					<?php if ( ! empty( $opts['instagram_url'] ) ) : ?>
						<a class="social-pill" href="<?php echo esc_url( $opts['instagram_url'] ); ?>" target="_blank" rel="noopener">اینستاگرام</a>
					<?php endif; ?>
					<?php if ( ! empty( $opts['telegram_url'] ) ) : ?>
						<a class="social-pill" href="<?php echo esc_url( $opts['telegram_url'] ); ?>" target="_blank" rel="noopener">تلگرام</a>
					<?php endif; ?>
					<?php if ( ! empty( $opts['whatsapp_url'] ) ) : ?>
						<a class="social-pill" href="<?php echo esc_url( $opts['whatsapp_url'] ); ?>" target="_blank" rel="noopener">واتساپ</a>
					<?php endif; ?>
				</div>
			</div>

			<div>
				<h4 class="footer-title">فندوم‌های محبوب</h4>
				<ul class="footer-links">
					<?php foreach ( array_slice( $fandoms, 0, 6 ) as $f ) : ?>
						<li><a href="<?php echo esc_url( $f['url'] ); ?>"><?php echo esc_html( trim( $f['emoji'] . ' ' . $f['name'] ) ); ?></a></li>
					<?php endforeach; ?>
					<?php if ( empty( $fandoms ) ) : ?>
						<li><span>فندوم‌ها از پنل مدیریت اضافه می‌شوند.</span></li>
					<?php endif; ?>
				</ul>
			</div>

			<div>
				<h4 class="footer-title">راهنما و پشتیبانی</h4>
				<ul class="footer-links">
					<?php if ( '1' === $opts['enable_size_finder'] ) : ?>
						<li><a href="#" data-open-sheet="popset-size-sheet">سایزیاب هوشمند فارسی</a></li>
					<?php endif; ?>
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">پیگیری سفارش / حساب کاربری</a></li>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">همه محصولات فروشگاه</a></li>
					<?php endif; ?>
					<?php if ( ! empty( $opts['support_phone'] ) ) : ?>
						<li>تلفن پشتیبانی: <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $opts['support_phone'] ) ); ?>"><?php echo esc_html( popset_to_persian_digits( $opts['support_phone'] ) ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<span>© <?php echo esc_html( popset_to_persian_digits( date( 'Y' ) ) ); ?> <?php bloginfo( 'name' ); ?> — تمامی حقوق محفوظ است.</span>
			<span>قالب فروشگاهی موبایل‌فرست POPSET RTL</span>
		</div>
	</div>
</footer>

<?php if ( '1' === $opts['enable_bottom_nav'] ) : ?>
<nav class="mobile-bottom-nav" aria-label="ناوبری موبایل">
	<a class="bnav-item <?php echo is_front_page() ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
		<span>خانه</span>
	</a>
	<button type="button" class="bnav-item" data-open-sheet="popset-menu-sheet">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>
		<span>فندوم‌ها</span>
	</button>
	<button type="button" class="bnav-item" data-open-sheet="popset-search-sheet">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
		<span>جستجو</span>
	</button>
	<button type="button" class="bnav-item" data-open-sheet="popset-wishlist-sheet">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
		<span class="bnav-badge is-zero" data-wishlist-count>0</span>
		<span>علاقه‌مندی</span>
	</button>
	<button type="button" class="bnav-item" data-open-sheet="popset-cart-sheet">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M6 6L5 3H2"/></svg>
		<span class="bnav-badge <?php echo $cart_count ? '' : 'is-zero'; ?>" data-cart-count><?php echo esc_html( popset_to_persian_digits( $cart_count ) ); ?></span>
		<span>سبد خرید</span>
	</button>
</nav>
<?php endif; ?>

<dialog id="popset-quick-sheet" class="popset-sheet" aria-label="انتخاب سریع محصول">
	<div class="sheet-panel">
		<div class="sheet-handle"></div>
		<div class="sheet-header">
			<h3 class="sheet-title">انتخاب سریع و افزودن به سبد</h3>
			<button type="button" class="sheet-close" data-close-sheet aria-label="بستن">✕</button>
		</div>
		<div id="popset-qv-body">
			<p style="text-align:center; color:var(--text-muted);">در حال بارگذاری...</p>
		</div>
	</div>
</dialog>

<dialog id="popset-cart-sheet" class="popset-sheet" aria-label="سبد خرید">
	<div class="sheet-panel">
		<div class="sheet-handle"></div>
		<div class="sheet-header">
			<h3 class="sheet-title">سبد خرید شما</h3>
			<button type="button" class="sheet-close" data-close-sheet aria-label="بستن">✕</button>
		</div>

		<?php if ( (int) $opts['free_shipping_threshold'] > 0 ) : ?>
			<div id="popset-shipping-meter" class="shipping-meter">
				<p id="popset-shipping-text" class="shipping-text">در حال محاسبه ارسال رایگان...</p>
				<div class="shipping-track"><div id="popset-shipping-fill" class="shipping-fill" style="width:0%;"></div></div>
			</div>
		<?php endif; ?>

		<div id="popset-cart-items" class="cart-items-list"></div>

		<div id="popset-cart-footer" class="cart-footer" style="display:none;">
			<div class="cart-subtotal-row">
				<span>جمع کل سفارش:</span>
				<span id="popset-cart-subtotal">۰ تومان</span>
			</div>
			<div style="display:grid; grid-template-columns: 1fr 1.6fr; gap:10px;">
				<a id="popset-cart-link" class="btn btn-outline" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>">مشاهده سبد</a>
				<a id="popset-checkout-link" class="btn btn-primary" href="<?php echo esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '#' ); ?>">تسویه حساب سریع</a>
			</div>
		</div>
	</div>
</dialog>

<dialog id="popset-size-sheet" class="popset-sheet" aria-label="سایزیاب هوشمند فارسی">
	<div class="sheet-panel">
		<div class="sheet-handle"></div>
		<div class="sheet-header">
			<h3 class="sheet-title">سایزیاب هوشمند پاپ‌ست (سایز من چنده؟)</h3>
			<button type="button" class="sheet-close" data-close-sheet aria-label="بستن">✕</button>
		</div>

		<form id="popset-size-form">
			<div class="size-form-grid">
				<div class="field-group">
					<label for="sf-height">قد شما (سانتی‌متر)</label>
					<input type="number" id="sf-height" class="popset-input" min="130" max="210" value="168" required>
				</div>
				<div class="field-group">
					<label for="sf-weight">وزن شما (کیلوگرم)</label>
					<input type="number" id="sf-weight" class="popset-input" min="35" max="140" value="64" required>
				</div>
			</div>
			<div class="attr-group">
				<div class="attr-label"><span>تن‌خور دلخواه شما چطور باشه؟</span></div>
				<div class="pill-options" id="sf-fit-options">
					<button type="button" class="option-pill" data-fit="slim">جذب و فیت</button>
					<button type="button" class="option-pill is-selected" data-fit="regular">نرمال و راحت</button>
					<button type="button" class="option-pill" data-fit="oversize">لش / اورسایز</button>
				</div>
			</div>
			<button type="submit" class="btn btn-primary btn-block">محاسبه دقیق سایز من</button>
		</form>

		<div id="sf-result" class="size-result-box" style="display:none;">
			<div class="size-result-badge" id="sf-size-badge">L</div>
			<p id="sf-size-desc" style="margin:0; font-size:0.84rem; font-weight:700;"></p>
		</div>

		<table class="size-table" aria-label="جدول راهنمای سایز">
			<thead>
				<tr><th>سایز</th><th>عرض سینه (cm)</th><th>قد تیشرت (cm)</th><th>مناسب وزن (kg)</th></tr>
			</thead>
			<tbody>
				<tr><td><strong>S</strong></td><td>۴۸</td><td>۶۶</td><td>۴۵ تا ۵۷</td></tr>
				<tr><td><strong>M</strong></td><td>۵۱</td><td>۶۹</td><td>۵۷ تا ۶۷</td></tr>
				<tr><td><strong>L</strong></td><td>۵۴</td><td>۷۲</td><td>۶۷ تا ۷۸</td></tr>
				<tr><td><strong>XL</strong></td><td>۵۷</td><td>۷۵</td><td>۷۸ تا ۹۰</td></tr>
				<tr><td><strong>2XL</strong></td><td>۶۱</td><td>۷۸</td><td>۹۰ تا ۱۰۸</td></tr>
			</tbody>
		</table>
	</div>
</dialog>

<dialog id="popset-search-sheet" class="popset-sheet" aria-label="جستجوی زنده">
	<div class="sheet-panel">
		<div class="sheet-handle"></div>
		<div class="sheet-header">
			<h3 class="sheet-title">جستجو بین فندوم‌ها و ست‌ها</h3>
			<button type="button" class="sheet-close" data-close-sheet aria-label="بستن">✕</button>
		</div>
		<div class="search-input-wrap">
			<input type="search" id="popset-live-search-input" class="popset-input" placeholder="مثلاً: مرد عنکبوتی، هلو کیتی، شلوارک..." autocomplete="off">
		</div>
		<div id="popset-search-results" class="search-results-list">
			<p style="font-size:0.82rem; color:var(--text-muted); text-align:center;">حداقل ۲ حرف تایپ کنید تا نتایج فوری نمایش داده شوند.</p>
		</div>
	</div>
</dialog>

<dialog id="popset-wishlist-sheet" class="popset-sheet" aria-label="لیست علاقه‌مندی‌ها">
	<div class="sheet-panel">
		<div class="sheet-handle"></div>
		<div class="sheet-header">
			<h3 class="sheet-title">علاقه‌مندی‌های شما</h3>
			<button type="button" class="sheet-close" data-close-sheet aria-label="بستن">✕</button>
		</div>
		<div id="popset-wishlist-body" class="search-results-list"></div>
	</div>
</dialog>

<dialog id="popset-menu-sheet" class="popset-sheet" aria-label="فهرست فندوم‌ها">
	<div class="sheet-panel">
		<div class="sheet-handle"></div>
		<div class="sheet-header">
			<h3 class="sheet-title">انتخاب دنیای فندوم</h3>
			<button type="button" class="sheet-close" data-close-sheet aria-label="بستن">✕</button>
		</div>
		<div class="search-results-list">
			<?php foreach ( $fandoms as $f ) : ?>
				<a class="search-result-item" href="<?php echo esc_url( $f['url'] ); ?>">
					<span style="width:42px; height:42px; border-radius:50%; background:<?php echo esc_attr( $f['surface_color'] ); ?>; border:2px solid <?php echo esc_attr( $f['primary_color'] ); ?>; display:grid; place-items:center; font-size:1.25rem;">
						<?php echo esc_html( $f['emoji'] ?: '✨' ); ?>
					</span>
					<div style="flex:1;">
						<strong style="display:block; font-size:0.9rem;"><?php echo esc_html( $f['name'] ); ?></strong>
						<span style="font-size:0.74rem; color:var(--text-muted);"><?php echo esc_html( popset_to_persian_digits( $f['count'] ) ); ?> محصول</span>
					</div>
					<span style="color:var(--text-muted);">←</span>
				</a>
			<?php endforeach; ?>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="btn btn-primary btn-block" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">مشاهده کل فروشگاه</a>
			<?php endif; ?>
		</div>
	</div>
</dialog>

<div id="popset-toast" class="popset-toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
