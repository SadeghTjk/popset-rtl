<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function popset_register_fandom_taxonomy() {
	$labels = array(
		'name'              => 'فندوم‌ها (شخصیت‌ها)',
		'singular_name'     => 'فندوم',
		'search_items'      => 'جستجوی فندوم',
		'all_items'         => 'همه فندوم‌ها',
		'edit_item'         => 'ویرایش فندوم و رنگ‌بندی',
		'update_item'       => 'به‌روزرسانی فندوم',
		'add_new_item'      => 'افزودن فندوم جدید',
		'new_item_name'     => 'نام فندوم جدید',
		'menu_name'         => 'فندوم‌ها و تم‌ها',
	);

	register_taxonomy( 'fandom', array( 'product' ), array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'fandom' ),
	) );
}
add_action( 'init', 'popset_register_fandom_taxonomy', 5 );

function popset_get_fandom_meta( $term_id ) {
	$opts      = popset_get_options();
	$avatar_id = (int) get_term_meta( $term_id, 'popset_story_avatar', true );
	$banner_id = (int) get_term_meta( $term_id, 'popset_hero_banner', true );

	return array(
		'primary_color'   => get_term_meta( $term_id, 'popset_primary_color', true ) ?: $opts['primary_color'],
		'secondary_color' => get_term_meta( $term_id, 'popset_secondary_color', true ) ?: $opts['secondary_color'],
		'surface_color'   => get_term_meta( $term_id, 'popset_surface_color', true ) ?: $opts['surface_color'],
		'style_preset'    => get_term_meta( $term_id, 'popset_style_preset', true ) ?: $opts['default_style_preset'],
		'emoji'           => get_term_meta( $term_id, 'popset_emoji', true ) ?: '',
		'badge_text'      => get_term_meta( $term_id, 'popset_badge_text', true ) ?: '',
		'hero_title'      => get_term_meta( $term_id, 'popset_hero_title', true ) ?: '',
		'hero_subtitle'   => get_term_meta( $term_id, 'popset_hero_subtitle', true ) ?: '',
		'sort_order'      => (int) get_term_meta( $term_id, 'popset_sort_order', true ),
		'story_avatar_id' => $avatar_id,
		'story_avatar'    => $avatar_id ? wp_get_attachment_image_url( $avatar_id, 'thumbnail' ) : '',
		'hero_banner_id'  => $banner_id,
		'hero_banner'     => $banner_id ? wp_get_attachment_image_url( $banner_id, 'large' ) : '',
	);
}

function popset_get_all_fandoms_data() {
	$terms = get_terms( array(
		'taxonomy'   => 'fandom',
		'hide_empty' => false,
	) );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return array();
	}

	$items = array();
	foreach ( $terms as $term ) {
		$meta    = popset_get_fandom_meta( $term->term_id );
		$items[] = array_merge( $meta, array(
			'term_id' => $term->term_id,
			'slug'    => $term->slug,
			'name'    => $term->name,
			'count'   => (int) $term->count,
			'url'     => get_term_link( $term ),
		) );
	}

	usort( $items, function( $a, $b ) {
		if ( $a['sort_order'] === $b['sort_order'] ) {
			return $a['term_id'] <=> $b['term_id'];
		}
		return $a['sort_order'] <=> $b['sort_order'];
	} );

	return $items;
}

function popset_get_current_fandom_config() {
	$opts    = popset_get_options();
	$default = array(
		'primary_color'   => $opts['primary_color'],
		'secondary_color' => $opts['secondary_color'],
		'surface_color'   => $opts['surface_color'],
		'style_preset'    => $opts['default_style_preset'],
	);

	if ( is_tax( 'fandom' ) ) {
		$term = get_queried_object();
		if ( $term && isset( $term->term_id ) ) {
			return popset_get_fandom_meta( $term->term_id );
		}
	} elseif ( is_singular( 'product' ) ) {
		$terms = get_the_terms( get_the_ID(), 'fandom' );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			return popset_get_fandom_meta( $terms[0]->term_id );
		}
	}

	return $default;
}

function popset_get_style_presets() {
	return array(
		'minimal' => 'مینیمال مدرن (Minimal)',
		'comic'   => 'کمیک بوک و ابرقهرمانی (Comic — حاشیه مشکی و سایه تیز)',
		'kawaii'  => 'کاوایی و فانتزی نرم (Kawaii — گوشه‌های خیلی گرد و شاد)',
		'fantasy' => 'فانتزی درخشان (Fantasy — سایه‌های نئونی و جادویی)',
	);
}

function popset_fandom_add_form_fields() {
	$presets = popset_get_style_presets();
	?>
	<div class="form-field">
		<label for="popset_emoji">ایموجی یا نماد استوری (مثلاً 🕷️، 🧽، 🎀)</label>
		<input type="text" name="popset_emoji" id="popset_emoji" value="" placeholder="🕷️">
	</div>
	<div class="form-field">
		<label for="popset_badge_text">برچسب کوچک زیر استوری (اختیاری، مثلاً جدید / پرفروش)</label>
		<input type="text" name="popset_badge_text" id="popset_badge_text" value="" placeholder="جدید">
	</div>
	<div class="form-field">
		<label for="popset_primary_color">رنگ اصلی فندوم</label>
		<input type="text" name="popset_primary_color" id="popset_primary_color" class="popset-color-field" value="#4f46e5">
	</div>
	<div class="form-field">
		<label for="popset_secondary_color">رنگ دوم (گرادیان هیرو و حلقه استوری)</label>
		<input type="text" name="popset_secondary_color" id="popset_secondary_color" class="popset-color-field" value="#8b5cf6">
	</div>
	<div class="form-field">
		<label for="popset_surface_color">رنگ پس‌زمینه نرم کارت‌ها</label>
		<input type="text" name="popset_surface_color" id="popset_surface_color" class="popset-color-field" value="#eef2ff">
	</div>
	<div class="form-field">
		<label for="popset_style_preset">استایل ظاهری کارت‌ها و هیرو</label>
		<select name="popset_style_preset" id="popset_style_preset">
			<?php foreach ( $presets as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="form-field">
		<label for="popset_hero_title">تیتر اختصاصی بنر هیرو</label>
		<input type="text" name="popset_hero_title" id="popset_hero_title" value="" placeholder="کالکشن ویژه مرد عنکبوتی">
	</div>
	<div class="form-field">
		<label for="popset_hero_subtitle">توضیح کوتاه بنر هیرو</label>
		<textarea name="popset_hero_subtitle" id="popset_hero_subtitle" rows="2"></textarea>
	</div>
	<div class="form-field">
		<label>تصویر آواتار استوری (اختیاری)</label>
		<input type="hidden" name="popset_story_avatar" id="popset_story_avatar" value="">
		<button type="button" class="button popset-upload-btn" data-target="#popset_story_avatar" data-preview="#preview_story_avatar">انتخاب تصویر آواتار</button>
		<button type="button" class="button popset-clear-btn" data-target="#popset_story_avatar" data-preview="#preview_story_avatar">حذف</button>
		<div id="preview_story_avatar"></div>
	</div>
	<div class="form-field">
		<label>تصویر بنر هیرو (اختیاری)</label>
		<input type="hidden" name="popset_hero_banner" id="popset_hero_banner" value="">
		<button type="button" class="button popset-upload-btn" data-target="#popset_hero_banner" data-preview="#preview_hero_banner">انتخاب تصویر بنر</button>
		<button type="button" class="button popset-clear-btn" data-target="#popset_hero_banner" data-preview="#preview_hero_banner">حذف</button>
		<div id="preview_hero_banner"></div>
	</div>
	<div class="form-field">
		<label for="popset_sort_order">ترتیب نمایش در نوار استوری</label>
		<input type="number" name="popset_sort_order" id="popset_sort_order" value="10">
	</div>
	<?php
}
add_action( 'fandom_add_form_fields', 'popset_fandom_add_form_fields' );

function popset_fandom_edit_form_fields( $term ) {
	$meta    = popset_get_fandom_meta( $term->term_id );
	$presets = popset_get_style_presets();
	?>
	<tr class="form-field">
		<th scope="row"><label for="popset_emoji">ایموجی استوری</label></th>
		<td><input type="text" name="popset_emoji" id="popset_emoji" value="<?php echo esc_attr( $meta['emoji'] ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="popset_badge_text">برچسب کوچک استوری</label></th>
		<td><input type="text" name="popset_badge_text" id="popset_badge_text" value="<?php echo esc_attr( $meta['badge_text'] ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="popset_primary_color">رنگ اصلی</label></th>
		<td><input type="text" name="popset_primary_color" id="popset_primary_color" class="popset-color-field" value="<?php echo esc_attr( $meta['primary_color'] ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="popset_secondary_color">رنگ دوم (گرادیان)</label></th>
		<td><input type="text" name="popset_secondary_color" id="popset_secondary_color" class="popset-color-field" value="<?php echo esc_attr( $meta['secondary_color'] ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="popset_surface_color">رنگ پس‌زمینه کارت</label></th>
		<td><input type="text" name="popset_surface_color" id="popset_surface_color" class="popset-color-field" value="<?php echo esc_attr( $meta['surface_color'] ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="popset_style_preset">استایل ظاهری (Preset)</label></th>
		<td>
			<select name="popset_style_preset" id="popset_style_preset">
				<?php foreach ( $presets as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $meta['style_preset'], $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="popset_hero_title">تیتر بنر هیرو</label></th>
		<td><input type="text" name="popset_hero_title" id="popset_hero_title" value="<?php echo esc_attr( $meta['hero_title'] ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="popset_hero_subtitle">توضیح بنر هیرو</label></th>
		<td><textarea name="popset_hero_subtitle" id="popset_hero_subtitle" rows="3"><?php echo esc_textarea( $meta['hero_subtitle'] ); ?></textarea></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label>آواتار استوری</label></th>
		<td>
			<input type="hidden" name="popset_story_avatar" id="popset_story_avatar" value="<?php echo esc_attr( $meta['story_avatar_id'] ); ?>">
			<button type="button" class="button popset-upload-btn" data-target="#popset_story_avatar" data-preview="#preview_story_avatar">انتخاب تصویر</button>
			<button type="button" class="button popset-clear-btn" data-target="#popset_story_avatar" data-preview="#preview_story_avatar">حذف</button>
			<div id="preview_story_avatar">
				<?php if ( $meta['story_avatar'] ) : ?>
					<img class="popset-media-preview" src="<?php echo esc_url( $meta['story_avatar'] ); ?>" alt="">
				<?php endif; ?>
			</div>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label>تصویر بنر هیرو</label></th>
		<td>
			<input type="hidden" name="popset_hero_banner" id="popset_hero_banner" value="<?php echo esc_attr( $meta['hero_banner_id'] ); ?>">
			<button type="button" class="button popset-upload-btn" data-target="#popset_hero_banner" data-preview="#preview_hero_banner">انتخاب تصویر</button>
			<button type="button" class="button popset-clear-btn" data-target="#popset_hero_banner" data-preview="#preview_hero_banner">حذف</button>
			<div id="preview_hero_banner">
				<?php if ( $meta['hero_banner'] ) : ?>
					<img class="popset-media-preview" src="<?php echo esc_url( $meta['hero_banner'] ); ?>" alt="">
				<?php endif; ?>
			</div>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="popset_sort_order">ترتیب نمایش</label></th>
		<td><input type="number" name="popset_sort_order" id="popset_sort_order" value="<?php echo esc_attr( $meta['sort_order'] ); ?>"></td>
	</tr>
	<?php
}
add_action( 'fandom_edit_form_fields', 'popset_fandom_edit_form_fields' );

function popset_save_fandom_meta( $term_id ) {
	$color_fields = array( 'popset_primary_color', 'popset_secondary_color', 'popset_surface_color' );
	foreach ( $color_fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			$val = sanitize_hex_color( wp_unslash( $_POST[ $field ] ) );
			if ( $val ) {
				update_term_meta( $term_id, $field, $val );
			}
		}
	}

	$text_fields = array( 'popset_emoji', 'popset_badge_text', 'popset_hero_title', 'popset_style_preset' );
	foreach ( $text_fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_term_meta( $term_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}

	if ( isset( $_POST['popset_hero_subtitle'] ) ) {
		update_term_meta( $term_id, 'popset_hero_subtitle', sanitize_textarea_field( wp_unslash( $_POST['popset_hero_subtitle'] ) ) );
	}

	$int_fields = array( 'popset_story_avatar', 'popset_hero_banner', 'popset_sort_order' );
	foreach ( $int_fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_term_meta( $term_id, $field, (int) $_POST[ $field ] );
		}
	}
}
add_action( 'created_fandom', 'popset_save_fandom_meta' );
add_action( 'edited_fandom', 'popset_save_fandom_meta' );

function popset_fandom_admin_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $title ) {
		$new[ $key ] = $title;
		if ( 'name' === $key ) {
			$new['popset_theme'] = 'رنگ و استایل';
		}
	}
	return $new;
}
add_filter( 'manage_edit-fandom_columns', 'popset_fandom_admin_columns' );

function popset_fandom_admin_column_content( $content, $column_name, $term_id ) {
	if ( 'popset_theme' === $column_name ) {
		$m = popset_get_fandom_meta( $term_id );
		return sprintf(
			'<span class="popset-swatch-pill"><span class="popset-swatch-dot" style="background:%1$s"></span><span class="popset-swatch-dot" style="background:%2$s"></span> %3$s %4$s</span>',
			esc_attr( $m['primary_color'] ),
			esc_attr( $m['secondary_color'] ),
			esc_html( $m['emoji'] ),
			esc_html( strtoupper( $m['style_preset'] ) )
		);
	}
	return $content;
}
add_filter( 'manage_fandom_custom_column', 'popset_fandom_admin_column_content', 10, 3 );
