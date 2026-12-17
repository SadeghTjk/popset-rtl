<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function popset_get_cart_payload() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return array(
			'count'        => 0,
			'subtotal'     => 0,
			'subtotalHtml' => popset_format_toman( 0 ),
			'items'        => array(),
		);
	}

	WC()->cart->calculate_totals();
	$items = array();

	foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
		$product = $cart_item['data'];
		if ( ! $product || ! $product->exists() ) {
			continue;
		}

		$thumb = get_the_post_thumbnail_url( $product->get_id(), 'thumbnail' );
		if ( ! $thumb && $product->get_parent_id() ) {
			$thumb = get_the_post_thumbnail_url( $product->get_parent_id(), 'thumbnail' );
		}
		if ( ! $thumb ) {
			$thumb = wc_placeholder_img_src( 'thumbnail' );
		}

		$variation_text = '';
		if ( ! empty( $cart_item['variation'] ) && is_array( $cart_item['variation'] ) ) {
			$parts = array();
			foreach ( $cart_item['variation'] as $attr_key => $attr_val ) {
				if ( '' !== $attr_val ) {
					$tax_name = str_replace( 'attribute_', '', $attr_key );
					$label    = wc_attribute_label( $tax_name, $product );
					$term_obj = taxonomy_exists( $tax_name ) ? get_term_by( 'slug', $attr_val, $tax_name ) : false;
					$val_disp = $term_obj ? $term_obj->name : $attr_val;
					$parts[]  = $label . ': ' . $val_disp;
				}
			}
			$variation_text = implode( ' • ', $parts );
		}

		$items[] = array(
			'key'        => $cart_item_key,
			'product_id' => $cart_item['product_id'],
			'name'       => $product->get_name(),
			'url'        => get_permalink( $cart_item['product_id'] ),
			'thumb'      => $thumb,
			'meta'       => $variation_text,
			'qty'        => (int) $cart_item['quantity'],
			'line_total' => WC()->cart->get_product_subtotal( $product, $cart_item['quantity'] ),
		);
	}

	return array(
		'count'        => (int) WC()->cart->get_cart_contents_count(),
		'subtotal'     => (float) WC()->cart->get_subtotal(),
		'subtotalHtml' => WC()->cart->get_cart_subtotal(),
		'items'        => $items,
	);
}

function popset_ajax_filter_products() {
	check_ajax_referer( 'popset_nonce', 'nonce' );

	$fandom = sanitize_text_field( wp_unslash( $_POST['fandom'] ?? 'all' ) );
	$filter = sanitize_text_field( wp_unslash( $_POST['filter'] ?? 'all' ) );
	$page   = max( 1, (int) ( $_POST['page'] ?? 1 ) );

	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $page,
	);

	if ( 'all' !== $fandom && '' !== $fandom ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'fandom',
				'field'    => 'slug',
				'terms'    => $fandom,
			),
		);
	}

	if ( 'sets' === $filter ) {
		$args['meta_query'] = array(
			array(
				'key'   => '_popset_is_complete_set',
				'value' => 'yes',
			),
		);
	} elseif ( 'sale' === $filter && function_exists( 'wc_get_product_ids_on_sale' ) ) {
		$sale_ids         = wc_get_product_ids_on_sale();
		$args['post__in'] = ! empty( $sale_ids ) ? $sale_ids : array( 0 );
	} elseif ( 'bestsellers' === $filter ) {
		$args['meta_key'] = 'total_sales';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
	}

	$query = new WP_Query( $args );

	ob_start();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			popset_render_product_card( get_the_ID() );
		}
		wp_reset_postdata();
	} elseif ( 1 === $page ) {
		echo '<div class="empty-state"><strong>هنوز محصولی در این دسته‌بندی ثبت نشده است.</strong><p>از بخش محصولات ووکامرس، محصولات را به این فندوم متصل کنید.</p></div>';
	}
	$html = ob_get_clean();

	wp_send_json_success( array(
		'html'      => $html,
		'max_pages' => (int) $query->max_num_pages,
		'found'     => (int) $query->found_posts,
	) );
}
add_action( 'wp_ajax_popset_filter_products', 'popset_ajax_filter_products' );
add_action( 'wp_ajax_nopriv_popset_filter_products', 'popset_ajax_filter_products' );

function popset_ajax_quick_view() {
	check_ajax_referer( 'popset_nonce', 'nonce' );

	$product_id = (int) ( $_POST['product_id'] ?? 0 );
	if ( ! $product_id || ! function_exists( 'wc_get_product' ) ) {
		wp_send_json_error( array( 'message' => 'محصول یافت نشد.' ) );
	}

	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		wp_send_json_error( array( 'message' => 'محصول معتبر نیست.' ) );
	}

	$thumb      = get_the_post_thumbnail_url( $product_id, 'woocommerce_single' ) ?: wc_placeholder_img_src();
	$attributes = array();
	$variations = array();

	if ( $product->is_type( 'variable' ) ) {
		$var_attrs = $product->get_variation_attributes();
		foreach ( $var_attrs as $attr_name => $options ) {
			$attr_key = 'attribute_' . sanitize_title( $attr_name );
			$opts_arr = array();
			foreach ( $options as $opt ) {
				$label = $opt;
				if ( taxonomy_exists( $attr_name ) ) {
					$term = get_term_by( 'slug', $opt, $attr_name );
					if ( $term ) {
						$label = $term->name;
					}
				}
				$opts_arr[] = array(
					'value' => $opt,
					'label' => $label,
				);
			}
			$attributes[] = array(
				'name'    => $attr_key,
				'label'   => wc_attribute_label( $attr_name, $product ),
				'options' => $opts_arr,
			);
		}

		foreach ( $product->get_available_variations() as $v ) {
			$variations[] = array(
				'variation_id' => $v['variation_id'],
				'attributes'   => $v['attributes'],
				'price_html'   => $v['price_html'] ?: $product->get_price_html(),
				'is_in_stock'  => (bool) $v['is_in_stock'],
				'image'        => $v['image']['src'] ?? $thumb,
			);
		}
	}

	wp_send_json_success( array(
		'id'         => $product_id,
		'type'       => $product->get_type(),
		'name'       => $product->get_name(),
		'url'        => get_permalink( $product_id ),
		'thumb'      => $thumb,
		'price_html' => $product->get_price_html(),
		'in_stock'   => $product->is_in_stock(),
		'is_set'     => 'yes' === get_post_meta( $product_id, '_popset_is_complete_set', true ),
		'fabric'     => get_post_meta( $product_id, '_popset_fabric_info', true ),
		'fit'        => get_post_meta( $product_id, '_popset_fit_type', true ),
		'wash_care'  => get_post_meta( $product_id, '_popset_wash_care', true ),
		'attributes' => $attributes,
		'variations' => $variations,
	) );
}
add_action( 'wp_ajax_popset_quick_view', 'popset_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_popset_quick_view', 'popset_ajax_quick_view' );

function popset_ajax_add_to_cart() {
	check_ajax_referer( 'popset_nonce', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => 'ووکامرس فعال نیست.' ) );
	}

	$product_id   = (int) ( $_POST['product_id'] ?? 0 );
	$quantity     = max( 1, (int) ( $_POST['quantity'] ?? 1 ) );
	$variation_id = (int) ( $_POST['variation_id'] ?? 0 );
	$variation    = array();

	// sanitize_text_field() strips %xx octets, which wipes non-Latin attribute slugs (e.g. Persian).
	if ( ! empty( $_POST['variation'] ) && is_array( $_POST['variation'] ) ) {
		foreach ( wp_unslash( $_POST['variation'] ) as $k => $v ) {
			$key = sanitize_title( $k );
			if ( 0 === strpos( $key, 'attribute_' ) && is_scalar( $v ) ) {
				$variation[ $key ] = wp_strip_all_tags( (string) $v );
			}
		}
	}

	$passed = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation );
	$added  = $passed ? WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation ) : false;

	if ( ! $added ) {
		$errors  = wc_get_notices( 'error' );
		$message = $errors ? wp_strip_all_tags( is_array( $errors[0] ) ? $errors[0]['notice'] : $errors[0] ) : 'امکان افزودن این محصول به سبد خرید وجود ندارد (موجودی یا گزینه‌ها را بررسی کنید).';
		wc_clear_notices();
		wp_send_json_error( array( 'message' => $message ) );
	}

	wc_clear_notices();
	do_action( 'woocommerce_ajax_added_to_cart', $product_id );

	wp_send_json_success( array(
		'cart' => popset_get_cart_payload(),
	) );
}
add_action( 'wp_ajax_popset_add_to_cart', 'popset_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_popset_add_to_cart', 'popset_ajax_add_to_cart' );

function popset_ajax_get_cart() {
	check_ajax_referer( 'popset_nonce', 'nonce' );
	wp_send_json_success( array( 'cart' => popset_get_cart_payload() ) );
}
add_action( 'wp_ajax_popset_get_cart', 'popset_ajax_get_cart' );
add_action( 'wp_ajax_nopriv_popset_get_cart', 'popset_ajax_get_cart' );

function popset_ajax_update_cart_item() {
	check_ajax_referer( 'popset_nonce', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error();
	}

	$key = sanitize_text_field( wp_unslash( $_POST['key'] ?? '' ) );
	$qty = max( 0, (int) ( $_POST['qty'] ?? 0 ) );

	if ( 0 === $qty ) {
		WC()->cart->remove_cart_item( $key );
	} else {
		WC()->cart->set_quantity( $key, $qty, true );
	}

	wp_send_json_success( array( 'cart' => popset_get_cart_payload() ) );
}
add_action( 'wp_ajax_popset_update_cart_item', 'popset_ajax_update_cart_item' );
add_action( 'wp_ajax_nopriv_popset_update_cart_item', 'popset_ajax_update_cart_item' );

function popset_ajax_live_search() {
	check_ajax_referer( 'popset_nonce', 'nonce' );

	$q = sanitize_text_field( wp_unslash( $_POST['q'] ?? '' ) );
	if ( mb_strlen( $q ) < 2 ) {
		wp_send_json_success( array( 'products' => array(), 'fandoms' => array() ) );
	}

	$fandoms_out = array();
	$f_terms     = get_terms( array(
		'taxonomy'   => 'fandom',
		'hide_empty' => false,
		'search'     => $q,
		'number'     => 4,
	) );
	if ( ! empty( $f_terms ) && ! is_wp_error( $f_terms ) ) {
		foreach ( $f_terms as $ft ) {
			$meta          = popset_get_fandom_meta( $ft->term_id );
			$fandoms_out[] = array(
				'name'  => $ft->name,
				'emoji' => $meta['emoji'],
				'color' => $meta['primary_color'],
				'url'   => get_term_link( $ft ),
			);
		}
	}

	$products_out = array();
	$p_query      = new WP_Query( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		's'              => $q,
		'posts_per_page' => 6,
	) );
	if ( $p_query->have_posts() ) {
		while ( $p_query->have_posts() ) {
			$p_query->the_post();
			$prod = wc_get_product( get_the_ID() );
			if ( ! $prod ) {
				continue;
			}
			$products_out[] = array(
				'id'         => $prod->get_id(),
				'name'       => $prod->get_name(),
				'url'        => get_permalink( $prod->get_id() ),
				'thumb'      => get_the_post_thumbnail_url( $prod->get_id(), 'thumbnail' ) ?: wc_placeholder_img_src( 'thumbnail' ),
				'price_html' => $prod->get_price_html(),
			);
		}
		wp_reset_postdata();
	}

	wp_send_json_success( array(
		'fandoms'  => $fandoms_out,
		'products' => $products_out,
	) );
}
add_action( 'wp_ajax_popset_live_search', 'popset_ajax_live_search' );
add_action( 'wp_ajax_nopriv_popset_live_search', 'popset_ajax_live_search' );

function popset_ajax_get_wishlist() {
	check_ajax_referer( 'popset_nonce', 'nonce' );

	$ids = isset( $_POST['ids'] ) && is_array( $_POST['ids'] ) ? array_map( 'intval', $_POST['ids'] ) : array();
	$ids = array_filter( $ids );

	if ( empty( $ids ) ) {
		wp_send_json_success( array( 'items' => array() ) );
	}

	$items = array();
	foreach ( array_slice( $ids, 0, 24 ) as $pid ) {
		$prod = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : false;
		if ( ! $prod || 'publish' !== get_post_status( $pid ) ) {
			continue;
		}
		$items[] = array(
			'id'         => $pid,
			'name'       => $prod->get_name(),
			'url'        => get_permalink( $pid ),
			'thumb'      => get_the_post_thumbnail_url( $pid, 'thumbnail' ) ?: wc_placeholder_img_src( 'thumbnail' ),
			'price_html' => $prod->get_price_html(),
		);
	}

	wp_send_json_success( array( 'items' => $items ) );
}
add_action( 'wp_ajax_popset_get_wishlist', 'popset_ajax_get_wishlist' );
add_action( 'wp_ajax_nopriv_popset_get_wishlist', 'popset_ajax_get_wishlist' );
