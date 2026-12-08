<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $product;
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
popset_render_product_card( $product->get_id() );
