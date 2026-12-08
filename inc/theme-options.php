<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function popset_add_admin_menu() {
	add_menu_page(
		'تنظیمات قالب پاپ‌ست',
		'تنظیمات پاپ‌ست',
		'manage_options',
		'popset-settings',
		'popset_render_settings_page',
		'dashicons-art',
		58
	);
}
add_action( 'admin_menu', 'popset_add_admin_menu' );

function popset_handle_admin_actions() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['popset_save_options_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['popset_save_options_nonce'] ) ), 'popset_save_options' ) ) {
		$raw = isset( $_POST['popset'] ) && is_array( $_POST['popset'] ) ? wp_unslash( $_POST['popset'] ) : array();

		$clean = array(
			'primary_color'           => sanitize_hex_color( $raw['primary_color'] ?? '#4f46e5' ) ?: '#4f46e5',
			'secondary_color'         => sanitize_hex_color( $raw['secondary_color'] ?? '#8b5cf6' ) ?: '#8b5cf6',
			'surface_color'           => sanitize_hex_color( $raw['surface_color'] ?? '#eef2ff' ) ?: '#eef2ff',
			'default_style_preset'    => sanitize_text_field( $raw['default_style_preset'] ?? 'kawaii' ),
			'announcement_enabled'    => ! empty( $raw['announcement_enabled'] ) ? '1' : '0',
			'announcement_text'       => sanitize_text_field( $raw['announcement_text'] ?? '' ),
			'announcement_url'        => esc_url_raw( $raw['announcement_url'] ?? '' ),
			'hero_eyebrow'            => sanitize_text_field( $raw['hero_eyebrow'] ?? '' ),
			'hero_title'              => sanitize_text_field( $raw['hero_title'] ?? '' ),
			'hero_desc'               => sanitize_textarea_field( $raw['hero_desc'] ?? '' ),
			'hero_cta_text'           => sanitize_text_field( $raw['hero_cta_text'] ?? '' ),
			'free_shipping_threshold' => max( 0, (int) ( $raw['free_shipping_threshold'] ?? 1500000 ) ),
			'whatsapp_url'            => esc_url_raw( $raw['whatsapp_url'] ?? '' ),
			'telegram_url'            => esc_url_raw( $raw['telegram_url'] ?? '' ),
			'instagram_url'           => esc_url_raw( $raw['instagram_url'] ?? '' ),
			'support_phone'           => sanitize_text_field( $raw['support_phone'] ?? '' ),
			'enable_confetti'         => ! empty( $raw['enable_confetti'] ) ? '1' : '0',
			'enable_size_finder'      => ! empty( $raw['enable_size_finder'] ) ? '1' : '0',
			'enable_wishlist'         => ! empty( $raw['enable_wishlist'] ) ? '1' : '0',
			'enable_bottom_nav'       => ! empty( $raw['enable_bottom_nav'] ) ? '1' : '0',
			'font_source'             => sanitize_text_field( $raw['font_source'] ?? 'vazirmatn_cdn' ),
		);

		update_option( 'popset_theme_options', $clean );
		wp_safe_redirect( add_query_arg( array( 'page' => 'popset-settings', 'updated' => '1' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	if ( isset( $_POST['popset_seed_fandoms_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['popset_seed_fandoms_nonce'] ) ), 'popset_seed_fandoms' ) ) {
		popset_seed_demo_fandoms();
		wp_safe_redirect( add_query_arg( array( 'page' => 'popset-settings', 'seeded' => '1' ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
add_action( 'admin_init', 'popset_handle_admin_actions' );

function popset_seed_demo_fandoms() {
	$demo = array(
		array(
			'name'            => 'مرد عنکبوتی',
			'slug'            => 'spiderman',
			'emoji'           => '🕷️',
			'badge_text'      => 'پرفروش',
			'primary_color'   => '#e11d48',
			'secondary_color' => '#1d4ed8',
			'surface_color'   => '#fff1f2',
			'style_preset'    => 'comic',
			'hero_title'      => 'ست‌های کمیک مرد عنکبوتی',
			'hero_subtitle'   => 'تیشرت‌های اورسایز و ست شلوارک با چاپ برجسته و حس واقعی دنیای اسپایدرمن!',
			'sort_order'      => 1,
		),
		array(
			'name'            => 'باب‌اسفنجی',
			'slug'            => 'spongebob',
			'emoji'           => '🧽',
			'badge_text'      => 'شاد',
			'primary_color'   => '#f59e0b',
			'secondary_color' => '#0284c7',
			'surface_color'   => '#fefce8',
			'style_preset'    => 'comic',
			'hero_title'      => 'استایل پرانرژی باب‌اسفنجی و پاتریک',
			'hero_subtitle'   => 'ست‌های خونگی و بیرونی زرد و آبی با پارچه خنک ۱۰۰٪ نخ‌پنبه برای روزهای پرانرژی.',
			'sort_order'      => 2,
		),
		array(
			'name'            => 'هلو کیتی',
			'slug'            => 'hello-kitty',
			'emoji'           => '🎀',
			'badge_text'      => 'کاوایی',
			'primary_color'   => '#ec4899',
			'secondary_color' => '#f472b6',
			'surface_color'   => '#fdf2f8',
			'style_preset'    => 'kawaii',
			'hero_title'      => 'دنیای صورتی و لطیف هلو کیتی',
			'hero_subtitle'   => 'تاپ و شلوارک‌های کیوت، پاستلی و راحت با دوخت تمیز و چاپ ماندگار.',
			'sort_order'      => 3,
		),
		array(
			'name'            => 'کورومی و سانریو',
			'slug'            => 'kuromi',
			'emoji'           => '😈',
			'badge_text'      => 'ترند',
			'primary_color'   => '#7c3aed',
			'secondary_color' => '#db2777',
			'surface_color'   => '#f5f3ff',
			'style_preset'    => 'fantasy',
			'hero_title'      => 'کالکشن خاص کورومی و ملودی',
			'hero_subtitle'   => 'ترکیب جذاب بنفش و مشکی برای استایل‌های فانتزی، خیابانی و خونگی متفاوت.',
			'sort_order'      => 4,
		),
		array(
			'name'            => 'فانتزی و انیمه',
			'slug'            => 'anime-fantasy',
			'emoji'           => '✨',
			'badge_text'      => 'جدید',
			'primary_color'   => '#4f46e5',
			'secondary_color' => '#10b981',
			'surface_color'   => '#eef2ff',
			'style_preset'    => 'fantasy',
			'hero_title'      => 'پوشاک جادویی و انیمه‌ای پاپ‌ست',
			'hero_subtitle'   => 'طرح‌های کلکسیونی انیمه و فانتزی با چاپ DTF باکیفیت و سایزبندی کامل.',
			'sort_order'      => 5,
		),
	);

	foreach ( $demo as $item ) {
		$existing = term_exists( $item['slug'], 'fandom' );
		if ( ! $existing ) {
			$inserted = wp_insert_term( $item['name'], 'fandom', array( 'slug' => $item['slug'] ) );
			if ( is_wp_error( $inserted ) ) {
				continue;
			}
			$term_id = (int) $inserted['term_id'];
		} else {
			$term_id = (int) ( is_array( $existing ) ? $existing['term_id'] : $existing );
		}

		update_term_meta( $term_id, 'popset_emoji', $item['emoji'] );
		update_term_meta( $term_id, 'popset_badge_text', $item['badge_text'] );
		update_term_meta( $term_id, 'popset_primary_color', $item['primary_color'] );
		update_term_meta( $term_id, 'popset_secondary_color', $item['secondary_color'] );
		update_term_meta( $term_id, 'popset_surface_color', $item['surface_color'] );
		update_term_meta( $term_id, 'popset_style_preset', $item['style_preset'] );
		update_term_meta( $term_id, 'popset_hero_title', $item['hero_title'] );
		update_term_meta( $term_id, 'popset_hero_subtitle', $item['hero_subtitle'] );
		update_term_meta( $term_id, 'popset_sort_order', $item['sort_order'] );
	}
}

function popset_render_settings_page() {
	$opts    = popset_get_options();
	$presets = popset_get_style_presets();
	?>
	<div class="wrap popset-admin-wrap">
		<div class="popset-admin-hero">
			<div>
				<h1>تنظیمات قالب فروشگاهی پاپ‌ست (POPSET RTL)</h1>
				<p>مدیریت رنگ‌بندی، استایل پیش‌فرض، نوار ارسال رایگان، سایزیاب هوشمند و مدیریت سریع فندوم‌ها</p>
			</div>
			<div style="display:flex; gap:10px; flex-wrap:wrap;">
				<a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=fandom&post_type=product' ) ); ?>" class="button button-secondary">مدیریت فندوم‌ها و رنگ‌ها</a>
				<form method="post" style="margin:0;">
					<?php wp_nonce_field( 'popset_seed_fandoms', 'popset_seed_fandoms_nonce' ); ?>
					<button type="submit" class="button button-primary">ساخت خودکار ۵ فندوم نمونه</button>
				</form>
			</div>
		</div>

		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>تنظیمات قالب با موفقیت ذخیره شد.</p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['seeded'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>۵ فندوم نمونه (مرد عنکبوتی، باب‌اسفنجی، هلو کیتی، کورومی، فانتزی و انیمه) با رنگ‌بندی و استایل اختصاصی ساخته شدند!</p></div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'popset_save_options', 'popset_save_options_nonce' ); ?>

			<div class="popset-admin-grid">
				<div class="popset-card">
					<h2>۱. رنگ‌بندی و استایل پیش‌فرض برند</h2>
					<table class="form-table">
						<tr>
							<th>رنگ اصلی برند</th>
							<td><input type="text" name="popset[primary_color]" class="popset-color-field" value="<?php echo esc_attr( $opts['primary_color'] ); ?>"></td>
						</tr>
						<tr>
							<th>رنگ دوم (گرادیان)</th>
							<td><input type="text" name="popset[secondary_color]" class="popset-color-field" value="<?php echo esc_attr( $opts['secondary_color'] ); ?>"></td>
						</tr>
						<tr>
							<th>رنگ پس‌زمینه نرم کارت‌ها</th>
							<td><input type="text" name="popset[surface_color]" class="popset-color-field" value="<?php echo esc_attr( $opts['surface_color'] ); ?>"></td>
						</tr>
						<tr>
							<th>استایل پیش‌فرض صفحه اصلی</th>
							<td>
								<select name="popset[default_style_preset]">
									<?php foreach ( $presets as $k => $v ) : ?>
										<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $opts['default_style_preset'], $k ); ?>><?php echo esc_html( $v ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th>منبع فونت فارسی</th>
							<td>
								<select name="popset[font_source]">
									<option value="vazirmatn_cdn" <?php selected( $opts['font_source'], 'vazirmatn_cdn' ); ?>>فونت وزیرمتن (Vazirmatn CDN - پیشنهادی)</option>
									<option value="custom" <?php selected( $opts['font_source'], 'custom' ); ?>>فونت اختصاصی / افزونه فونت سایت</option>
								</select>
							</td>
						</tr>
					</table>
				</div>

				<div class="popset-card">
					<h2>۲. نوار اطلاع‌رسانی و ارسال رایگان</h2>
					<table class="form-table">
						<tr>
							<th>فعال‌سازی نوار بالایی</th>
							<td><label><input type="checkbox" name="popset[announcement_enabled]" value="1" <?php checked( $opts['announcement_enabled'], '1' ); ?>> نمایش نوار اطلاع‌رسانی بالای هدر</label></td>
						</tr>
						<tr>
							<th>متن نوار بالایی</th>
							<td><input type="text" class="regular-text" name="popset[announcement_text]" value="<?php echo esc_attr( $opts['announcement_text'] ); ?>"></td>
						</tr>
						<tr>
							<th>لینک نوار بالایی (اختیاری)</th>
							<td><input type="url" class="regular-text" name="popset[announcement_url]" value="<?php echo esc_attr( $opts['announcement_url'] ); ?>" placeholder="https://..."></td>
						</tr>
						<tr>
							<th>سقف ارسال رایگان (تومان)</th>
							<td>
								<input type="number" name="popset[free_shipping_threshold]" value="<?php echo esc_attr( $opts['free_shipping_threshold'] ); ?>" step="50000">
								<p class="description">برای نمایش نوار پیشرفت هوشمند در سبد خرید (عدد ۰ برای غیرفعال کردن).</p>
							</td>
						</tr>
					</table>
				</div>

				<div class="popset-card">
					<h2>۳. بنر هیرو صفحه اصلی (حالت همه فندوم‌ها)</h2>
					<table class="form-table">
						<tr>
							<th>برچسب بالای تیتر</th>
							<td><input type="text" class="regular-text" name="popset[hero_eyebrow]" value="<?php echo esc_attr( $opts['hero_eyebrow'] ); ?>"></td>
						</tr>
						<tr>
							<th>تیتر اصلی هیرو</th>
							<td><input type="text" class="regular-text" name="popset[hero_title]" value="<?php echo esc_attr( $opts['hero_title'] ); ?>"></td>
						</tr>
						<tr>
							<th>توضیحات هیرو</th>
							<td><textarea class="large-text" rows="3" name="popset[hero_desc]"><?php echo esc_textarea( $opts['hero_desc'] ); ?></textarea></td>
						</tr>
						<tr>
							<th>متن دکمه هیرو</th>
							<td><input type="text" class="regular-text" name="popset[hero_cta_text]" value="<?php echo esc_attr( $opts['hero_cta_text'] ); ?>"></td>
						</tr>
					</table>
				</div>

				<div class="popset-card">
					<h2>۴. امکانات تعاملی و شبکه‌های اجتماعی</h2>
					<table class="form-table">
						<tr>
							<th>امکانات مشتری</th>
							<td>
								<p><label><input type="checkbox" name="popset[enable_confetti]" value="1" <?php checked( $opts['enable_confetti'], '1' ); ?>> انیمیشن شادی (Confetti) هنگام افزودن به سبد خرید</label></p>
								<p><label><input type="checkbox" name="popset[enable_size_finder]" value="1" <?php checked( $opts['enable_size_finder'], '1' ); ?>> سایزیاب هوشمند فارسی («سایز من چنده؟»)</label></p>
								<p><label><input type="checkbox" name="popset[enable_wishlist]" value="1" <?php checked( $opts['enable_wishlist'], '1' ); ?>> لیست علاقه‌مندی‌ها بدون نیاز به ورود</label></p>
								<p><label><input type="checkbox" name="popset[enable_bottom_nav]" value="1" <?php checked( $opts['enable_bottom_nav'], '1' ); ?>> منوی پایین ثابت در موبایل (اپلیکیشنی)</label></p>
							</td>
						</tr>
						<tr>
							<th>شماره تماس پشتیبانی</th>
							<td><input type="text" name="popset[support_phone]" value="<?php echo esc_attr( $opts['support_phone'] ); ?>"></td>
						</tr>
						<tr>
							<th>لینک اینستاگرام</th>
							<td><input type="url" class="regular-text" name="popset[instagram_url]" value="<?php echo esc_attr( $opts['instagram_url'] ); ?>"></td>
						</tr>
						<tr>
							<th>لینک تلگرام / واتساپ</th>
							<td>
								<input type="url" class="regular-text" name="popset[telegram_url]" value="<?php echo esc_attr( $opts['telegram_url'] ); ?>" placeholder="https://t.me/..." style="margin-bottom:6px;"><br>
								<input type="url" class="regular-text" name="popset[whatsapp_url]" value="<?php echo esc_attr( $opts['whatsapp_url'] ); ?>" placeholder="https://wa.me/...">
							</td>
						</tr>
					</table>
				</div>
			</div>

			<p class="submit">
				<button type="submit" class="button button-primary button-hero">ذخیره همه تنظیمات پاپ‌ست</button>
			</p>
		</form>
	</div>
	<?php
}
