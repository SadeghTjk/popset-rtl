<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function popset_add_product_data_tab( $tabs ) {
	$tabs['popset_apparel'] = array(
		'label'    => 'مشخصات پاپ‌ست (پوشاک)',
		'target'   => 'popset_apparel_product_data',
		'class'    => array(),
		'priority' => 25,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'popset_add_product_data_tab' );

function popset_render_product_data_panel() {
	echo '<div id="popset_apparel_product_data" class="panel woocommerce_options_panel">';

	woocommerce_wp_checkbox( array(
		'id'          => '_popset_is_complete_set',
		'label'       => 'ست کامل (مثلاً تیشرت + شلوارک)',
		'description' => 'نشان سبز «ست کامل» روی کارت محصول نمایش داده می‌شود و در فیلتر ست‌ها قرار می‌گیرد.',
	) );

	woocommerce_wp_select( array(
		'id'      => '_popset_fit_type',
		'label'   => 'فرم تن‌خور (Fit)',
		'options' => array(
			''             => 'انتخاب نشده',
			'نرمال (راحت)' => 'نرمال (راحت)',
			'لش / اورسایز' => 'لش / اورسایز',
			'جذب (فیت)'    => 'جذب (فیت)',
		),
	) );

	woocommerce_wp_text_input( array(
		'id'          => '_popset_fabric_info',
		'label'       => 'جنس پارچه و نوع چاپ',
		'placeholder' => 'مثلاً: ۱۰۰٪ نخ‌پنبه سوپر • چاپ DTF ضدترک',
	) );

	woocommerce_wp_text_input( array(
		'id'          => '_popset_wash_care',
		'label'       => 'راهنمای شستشو',
		'placeholder' => 'مثلاً: شستشو پشت‌ورو با آب سرد ۳۰ درجه',
	) );

	woocommerce_wp_text_input( array(
		'id'          => '_popset_custom_badge',
		'label'       => 'برچسب ویژه کارت (اختیاری)',
		'placeholder' => 'مثلاً: ترند هفته / تعداد محدود',
	) );

	echo '</div>';
}
add_action( 'woocommerce_product_data_panels', 'popset_render_product_data_panel' );

function popset_save_product_data_fields( $product_id ) {
	$is_set = isset( $_POST['_popset_is_complete_set'] ) ? 'yes' : 'no';
	update_post_meta( $product_id, '_popset_is_complete_set', $is_set );

	$fields = array( '_popset_fit_type', '_popset_fabric_info', '_popset_wash_care', '_popset_custom_badge' );
	foreach ( $fields as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $product_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'woocommerce_process_product_meta', 'popset_save_product_data_fields' );
