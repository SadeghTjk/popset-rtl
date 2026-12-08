<?php
/**
 * POPSET Maintenance Mode Controller & Admin Submenu
 *
 * @package POPSET_RTL
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function popset_get_maintenance_options() {
	$defaults = array(
		'enabled' => '0',
		'title'   => 'داریم ست‌های جدید رو اتو می‌کنیم! ✨',
		'message' => 'فروشگاه برای یه آپدیت کوچولو و اضافه کردن کلی طرح فانتزی جدید موقتاً در حال به‌روزرسانی است. خیلی زود برمی‌گردیم!',
		'eta'     => 'زمان تقریبی بازگشت: کمتر از ۱ ساعت',
	);
	$saved = get_option( 'popset_maintenance_options', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
}

/**
 * Add Submenu under existing "تنظیمات پاپ‌ست"
 */
function popset_register_maintenance_submenu() {
	add_submenu_page(
		'popset-settings',
		'حالت تعمیر و نگهداری',
		'حالت تعمیرات',
		'manage_options',
		'popset-maintenance',
		'popset_render_maintenance_settings'
	);
}
add_action( 'admin_menu', 'popset_register_maintenance_submenu', 20 );

/**
 * Save Maintenance Settings
 */
function popset_save_maintenance_settings() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_POST['popset_maint_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['popset_maint_nonce'] ) ), 'popset_save_maint' ) ) {
		return;
	}

	$raw = isset( $_POST['maint'] ) && is_array( $_POST['maint'] ) ? wp_unslash( $_POST['maint'] ) : array();
	$clean = array(
		'enabled' => ! empty( $raw['enabled'] ) ? '1' : '0',
		'title'   => sanitize_text_field( $raw['title'] ?? '' ),
		'message' => sanitize_textarea_field( $raw['message'] ?? '' ),
		'eta'     => sanitize_text_field( $raw['eta'] ?? '' ),
	);

	update_option( 'popset_maintenance_options', $clean );
	wp_safe_redirect( add_query_arg( array( 'page' => 'popset-maintenance', 'saved' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_init', 'popset_save_maintenance_settings' );

/**
 * Render Admin Settings Page
 */
function popset_render_maintenance_settings() {
	$m           = popset_get_maintenance_options();
	$preview_url = add_query_arg( 'popset_preview_maintenance', '1', home_url( '/' ) );
	?>
	<div class="wrap popset-admin-wrap">
		<h1>حالت تعمیر و نگهداری (Maintenance Mode)</h1>
		<p>وقتی این حالت فعال باشد، بازدیدکنندگان صفحه فانتزی به‌روزرسانی را می‌بینند ولی مدیران واردشده به سایت دسترسی کامل دارند.</p>

		<?php if ( isset( $_GET['saved'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>تنظیمات حالت تعمیرات ذخیره شد.</p></div>
		<?php endif; ?>

		<form method="post" class="popset-card" style="max-width:680px; margin-top:16px;">
			<?php wp_nonce_field( 'popset_save_maint', 'popset_maint_nonce' ); ?>
			<table class="form-table">
				<tr>
					<th>وضعیت سایت</th>
					<td>
						<label style="font-weight:700;">
							<input type="checkbox" name="maint[enabled]" value="1" <?php checked( $m['enabled'], '1' ); ?>>
							فعال‌سازی حالت تعمیر و نگهداری (ارسال کد ۵۰۳ به موتورهای جستجو)
						</label>
					</td>
				</tr>
				<tr>
					<th>تیتر صفحه</th>
					<td><input type="text" class="large-text" name="maint[title]" value="<?php echo esc_attr( $m['title'] ); ?>"></td>
				</tr>
				<tr>
					<th>متن توضیحات</th>
					<td><textarea class="large-text" rows="3" name="maint[message]"><?php echo esc_textarea( $m['message'] ); ?></textarea></td>
				</tr>
				<tr>
					<th>متن زمان بازگشت</th>
					<td><input type="text" class="regular-text" name="maint[eta]" value="<?php echo esc_attr( $m['eta'] ); ?>"></td>
				</tr>
			</table>
			<p class="submit" style="display:flex; gap:10px; align-items:center;">
				<button type="submit" class="button button-primary">ذخیره تغییرات</button>
				<a href="<?php echo esc_url( $preview_url ); ?>" target="_blank" class="button button-secondary">پیش‌نمایش صفحه تعمیرات</a>
			</p>
		</form>
	</div>
	<?php
}

/**
 * Intercept Front-End Requests when Maintenance Mode is Active
 */
function popset_maybe_render_maintenance_page() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}

	// Allow admin live preview via ?popset_preview_maintenance=1
	$is_preview = isset( $_GET['popset_preview_maintenance'] ) && current_user_can( 'manage_options' );
	$m          = popset_get_maintenance_options();

	if ( ! $is_preview ) {
		if ( '1' !== $m['enabled'] || current_user_can( 'manage_options' ) ) {
			return;
		}
		status_header( 503 );
		header( 'Retry-After: 3600' );
		nocache_headers();
	}

	$template = POPSET_DIR . '/maintenance.php';
	if ( file_exists( $template ) ) {
		include $template;
		exit;
	}
}
add_action( 'template_redirect', 'popset_maybe_render_maintenance_page', 0 );

/**
 * Show Bright Warning Badge in WP Admin Bar while Active
 */
function popset_maintenance_admin_bar_badge( $wp_admin_bar ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$m = popset_get_maintenance_options();
	if ( '1' !== $m['enabled'] ) {
		return;
	}
	$wp_admin_bar->add_node( array(
		'id'    => 'popset-maint-active',
		'title' => '<span style="background:#ef4444;color:#fff;padding:2px 10px;border-radius:99px;font-weight:700;">🚧 حالت تعمیرات فعال است</span>',
		'href'  => admin_url( 'admin.php?page=popset-maintenance' ),
	) );
}
add_action( 'admin_bar_menu', 'popset_maintenance_admin_bar_badge', 999 );