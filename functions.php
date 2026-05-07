<?php
/**
 * Theme asset loading.
 *
 * @package deepwebstudio
 */

if ( ! function_exists( 'deepwebstudio_enqueue_assets' ) ) {
	/**
	 * Enqueue frontend theme assets.
	 *
	 * @return void
	 */
	function deepwebstudio_enqueue_assets() {
		$theme_version      = wp_get_theme()->get( 'Version' );
		$style_version      = file_exists( get_theme_file_path( 'style.css' ) ) ? filemtime( get_theme_file_path( 'style.css' ) ) : $theme_version;
		$header_menu_js_version = file_exists( get_theme_file_path( 'assets/js/header-menu.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/header-menu.js' ) ) : $theme_version;
		$hero_js_version    = file_exists( get_theme_file_path( 'assets/js/hero-slider.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/hero-slider.js' ) ) : $theme_version;
		$top_js_version     = file_exists( get_theme_file_path( 'assets/js/top-sellers-carousel.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/top-sellers-carousel.js' ) ) : $theme_version;
		$ba_js_version      = file_exists( get_theme_file_path( 'assets/js/before-after-slider.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/before-after-slider.js' ) ) : $theme_version;
		$offer_banner_js_version = file_exists( get_theme_file_path( 'assets/js/offer-code-banner.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/offer-code-banner.js' ) ) : $theme_version;
		$trial_popup_js_version = file_exists( get_theme_file_path( 'assets/js/trial-pack-popup.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/trial-pack-popup.js' ) ) : $theme_version;
		$product_js_version = file_exists( get_theme_file_path( 'assets/js/product-page.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/product-page.js' ) ) : $theme_version;
		$product_css_path   = get_theme_file_path( 'assets/css/product-page.css' );
		$product_css_version = file_exists( $product_css_path ) ? filemtime( $product_css_path ) : $theme_version;
		$font_url           = 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap';

		wp_enqueue_style(
			'deepwebstudio-instrument-sans',
			$font_url,
			array(),
			null
		);

		wp_enqueue_style(
			'deepwebstudio-theme-style',
			get_stylesheet_uri(),
			array( 'deepwebstudio-instrument-sans' ),
			$style_version
		);

		if ( is_singular( 'product' ) ) {
			wp_enqueue_style(
				'deepwebstudio-product-page-style',
				get_template_directory_uri() . '/assets/css/product-page.css',
				array( 'deepwebstudio-theme-style' ),
				$product_css_version
			);
		}

		wp_enqueue_script(
			'deepwebstudio-header-menu',
			get_template_directory_uri() . '/assets/js/header-menu.js',
			array(),
			$header_menu_js_version,
			true
		);

		wp_enqueue_script(
			'deepwebstudio-hero-slider',
			get_template_directory_uri() . '/assets/js/hero-slider.js',
			array(),
			$hero_js_version,
			true
		);

		wp_enqueue_script(
			'deepwebstudio-top-sellers-carousel',
			get_template_directory_uri() . '/assets/js/top-sellers-carousel.js',
			array(),
			$top_js_version,
			true
		);

		wp_enqueue_script(
			'deepwebstudio-before-after-slider',
			get_template_directory_uri() . '/assets/js/before-after-slider.js',
			array(),
			$ba_js_version,
			true
		);

		wp_enqueue_script(
			'deepwebstudio-offer-code-banner',
			get_template_directory_uri() . '/assets/js/offer-code-banner.js',
			array(),
			$offer_banner_js_version,
			true
		);

		if ( is_front_page() ) {
			wp_enqueue_script(
				'deepwebstudio-trial-pack-popup',
				get_template_directory_uri() . '/assets/js/trial-pack-popup.js',
				array(),
				$trial_popup_js_version,
				true
			);
		}

		wp_enqueue_script(
			'deepwebstudio-product-page',
			get_template_directory_uri() . '/assets/js/product-page.js',
			array(),
			$product_js_version,
			true
		);

		wp_localize_script(
			'deepwebstudio-product-page',
			'deepwebstudioCart',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'deepwebstudio_cart_nonce' ),
				'i18n'    => array(
					'adding' => __( 'Adding...', 'deepwebstudio' ),
					'added'  => __( 'Added to cart', 'deepwebstudio' ),
					'error'  => __( 'Unable to add this product right now.', 'deepwebstudio' ),
				),
			)
		);
	}
}

add_action( 'wp_enqueue_scripts', 'deepwebstudio_enqueue_assets' );

if ( ! function_exists( 'deepwebstudio_enqueue_editor_assets' ) ) {
	/**
	 * Enqueue editor assets so template preview matches frontend behavior.
	 *
	 * @return void
	 */
	function deepwebstudio_enqueue_editor_assets() {
		$theme_version      = wp_get_theme()->get( 'Version' );
		$style_version      = file_exists( get_theme_file_path( 'style.css' ) ) ? filemtime( get_theme_file_path( 'style.css' ) ) : $theme_version;
		$hero_js_version    = file_exists( get_theme_file_path( 'assets/js/hero-slider.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/hero-slider.js' ) ) : $theme_version;
		$top_js_version     = file_exists( get_theme_file_path( 'assets/js/top-sellers-carousel.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/top-sellers-carousel.js' ) ) : $theme_version;
		$ba_js_version      = file_exists( get_theme_file_path( 'assets/js/before-after-slider.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/before-after-slider.js' ) ) : $theme_version;
		$offer_banner_js_version = file_exists( get_theme_file_path( 'assets/js/offer-code-banner.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/offer-code-banner.js' ) ) : $theme_version;
		$product_js_version = file_exists( get_theme_file_path( 'assets/js/product-page.js' ) ) ? filemtime( get_theme_file_path( 'assets/js/product-page.js' ) ) : $theme_version;
		$font_url           = 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap';

		wp_enqueue_style(
			'deepwebstudio-instrument-sans-editor',
			$font_url,
			array(),
			null
		);

		wp_enqueue_style(
			'deepwebstudio-theme-style-editor',
			get_stylesheet_uri(),
			array( 'deepwebstudio-instrument-sans-editor' ),
			$style_version
		);

		wp_enqueue_script(
			'deepwebstudio-hero-slider-editor',
			get_template_directory_uri() . '/assets/js/hero-slider.js',
			array(),
			$hero_js_version,
			true
		);

		wp_enqueue_script(
			'deepwebstudio-top-sellers-carousel-editor',
			get_template_directory_uri() . '/assets/js/top-sellers-carousel.js',
			array(),
			$top_js_version,
			true
		);

		wp_enqueue_script(
			'deepwebstudio-before-after-slider-editor',
			get_template_directory_uri() . '/assets/js/before-after-slider.js',
			array(),
			$ba_js_version,
			true
		);

		wp_enqueue_script(
			'deepwebstudio-offer-code-banner-editor',
			get_template_directory_uri() . '/assets/js/offer-code-banner.js',
			array(),
			$offer_banner_js_version,
			true
		);

		wp_enqueue_script(
			'deepwebstudio-product-page-editor',
			get_template_directory_uri() . '/assets/js/product-page.js',
			array(),
			$product_js_version,
			true
		);
	}
}

add_action( 'enqueue_block_editor_assets', 'deepwebstudio_enqueue_editor_assets' );

if ( ! function_exists( 'deepwebstudio_setup_woocommerce_support' ) ) {
	/**
	 * Declare WooCommerce support for this block theme.
	 *
	 * @return void
	 */
	function deepwebstudio_setup_woocommerce_support() {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 260,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
	}
}

add_action( 'after_setup_theme', 'deepwebstudio_setup_woocommerce_support' );

if ( ! function_exists( 'deepwebstudio_fix_front_page_document_title' ) ) {
	/**
	 * Keep the homepage browser title free of trailing separators.
	 *
	 * @param string $title Current document title.
	 *
	 * @return string
	 */
	function deepwebstudio_fix_front_page_document_title( $title ) {
		if ( ! is_front_page() ) {
			return $title;
		}

		$site_name = trim( wp_strip_all_tags( (string) get_bloginfo( 'name', 'display' ) ) );
		$site_name = preg_replace( '/\s*[-|:]+\s*$/', '', $site_name );
		$site_name = is_string( $site_name ) ? trim( $site_name ) : '';

		return '' !== $site_name ? $site_name : $title;
	}
}

add_filter( 'pre_get_document_title', 'deepwebstudio_fix_front_page_document_title', 999 );

if ( ! function_exists( 'deepwebstudio_should_require_verified_product_reviews' ) ) {
	/**
	 * Decide whether product reviews should require verified ownership.
	 *
	 * @return bool
	 */
	function deepwebstudio_should_require_verified_product_reviews() {
		$environment          = function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production';
		$require_verification = false;

		/**
		 * Filter whether verified ownership is required for product reviews.
		 *
		 * @param bool   $require_verification Whether verification is required.
		 * @param string $environment          Current WP environment type.
		 */
		return (bool) apply_filters( 'deepwebstudio_require_verified_product_reviews', $require_verification, $environment );
	}
}

if ( ! function_exists( 'deepwebstudio_filter_review_verification_requirement' ) ) {
	/**
	 * Runtime override for WooCommerce "verified owner" review gate.
	 *
	 * @param string $value Stored option value.
	 *
	 * @return string
	 */
	function deepwebstudio_filter_review_verification_requirement( $value ) {
		return deepwebstudio_should_require_verified_product_reviews() ? (string) $value : 'no';
	}
}

add_filter( 'option_woocommerce_review_rating_verification_required', 'deepwebstudio_filter_review_verification_requirement' );

if ( ! function_exists( 'deepwebstudio_allow_guest_reviews_on_product_pages' ) ) {
	/**
	 * Allow product review submissions without requiring account login.
	 *
	 * This only affects WooCommerce product pages and leaves other comment
	 * registration behavior unchanged.
	 *
	 * @param mixed $pre_option Existing pre-option value.
	 *
	 * @return mixed
	 */
	function deepwebstudio_allow_guest_reviews_on_product_pages( $pre_option ) {
		if ( function_exists( 'is_product' ) && is_product() ) {
			return '0';
		}

		return $pre_option;
	}
}

add_filter( 'pre_option_comment_registration', 'deepwebstudio_allow_guest_reviews_on_product_pages' );

if ( ! function_exists( 'deepwebstudio_maybe_sync_product_review_data' ) ) {
	/**
	 * Keep Woo review/rating aggregates aligned with actual approved product comments.
	 *
	 * @param WC_Product $product Product object.
	 *
	 * @return WC_Product
	 */
	function deepwebstudio_maybe_sync_product_review_data( $product ) {
		if ( ! ( $product instanceof WC_Product ) || ! class_exists( 'WC_Comments' ) ) {
			return $product;
		}

		$stored_review_count = (int) $product->get_review_count();
		$stored_rating_count = (int) $product->get_rating_count();
		$actual_review_count = (int) WC_Comments::get_review_count_for_product( $product );
		$actual_rating_count = array_sum( array_map( 'intval', (array) WC_Comments::get_rating_counts_for_product( $product ) ) );
		$requires_sync       = $stored_review_count !== $actual_review_count || $stored_rating_count !== $actual_rating_count;

		if ( ! $requires_sync ) {
			return $product;
		}

		WC_Comments::clear_transients( $product->get_id() );

		$fresh_product = wc_get_product( $product->get_id() );

		return $fresh_product instanceof WC_Product ? $fresh_product : $product;
	}
}

if ( ! function_exists( 'deepwebstudio_bootstrap_product_reviews' ) ) {
	/**
	 * Enable WooCommerce product reviews + ratings and run a one-time product backfill.
	 *
	 * @return void
	 */
	function deepwebstudio_bootstrap_product_reviews() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		if ( 'yes' === get_option( 'deepwebstudio_reviews_bootstrap_v1_done', 'no' ) ) {
			return;
		}

		update_option( 'woocommerce_enable_reviews', 'yes' );
		update_option( 'woocommerce_enable_review_rating', 'yes' );
		update_option( 'woocommerce_review_rating_required', 'yes' );
		update_option( 'woocommerce_review_rating_verification_required', deepwebstudio_should_require_verified_product_reviews() ? 'yes' : 'no' );

		global $wpdb;
		$wpdb->query(
			$wpdb->prepare(
				"UPDATE {$wpdb->posts}
				SET comment_status = %s
				WHERE post_type = %s
					AND comment_status <> %s",
				'open',
				'product',
				'open'
			)
		);

		update_option( 'deepwebstudio_reviews_bootstrap_v1_done', 'yes' );
	}
}

add_action( 'init', 'deepwebstudio_bootstrap_product_reviews', 20 );

if ( ! function_exists( 'deepwebstudio_default_product_comment_status' ) ) {
	/**
	 * Keep product reviews open by default for newly created products.
	 *
	 * @param string $status       Current default status.
	 * @param string $post_type    Current post type.
	 * @param string $comment_type Comment type.
	 *
	 * @return string
	 */
	function deepwebstudio_default_product_comment_status( $status, $post_type, $comment_type ) {
		if ( 'product' === $post_type && 'comment' === $comment_type ) {
			return 'open';
		}

		return $status;
	}
}

add_filter( 'get_default_comment_status', 'deepwebstudio_default_product_comment_status', 10, 3 );

if ( ! function_exists( 'deepwebstudio_force_open_product_comments_on_insert' ) ) {
	/**
	 * Ensure imported/new products without an explicit review setting stay open for reviews.
	 *
	 * @param array $data               Sanitized post data.
	 * @param array $postarr            Original post data.
	 * @param array $unsanitized_postarr Unsanitized original post data.
	 * @param bool  $update             Whether this is an update.
	 *
	 * @return array
	 */
	function deepwebstudio_force_open_product_comments_on_insert( $data, $postarr, $unsanitized_postarr, $update ) {
		if ( $update || ! is_array( $data ) || ! isset( $data['post_type'] ) || 'product' !== $data['post_type'] ) {
			return $data;
		}

		$incoming_comment_status = '';

		if ( isset( $postarr['comment_status'] ) ) {
			$incoming_comment_status = (string) $postarr['comment_status'];
		} elseif ( isset( $unsanitized_postarr['comment_status'] ) ) {
			$incoming_comment_status = (string) $unsanitized_postarr['comment_status'];
		}

		if ( '' === trim( $incoming_comment_status ) ) {
			$data['comment_status'] = 'open';
		}

		return $data;
	}
}

add_filter( 'wp_insert_post_data', 'deepwebstudio_force_open_product_comments_on_insert', 10, 4 );

if ( ! function_exists( 'deepwebstudio_customize_product_review_form_args' ) ) {
	/**
	 * Improve WooCommerce single-product review form clarity and accessibility.
	 *
	 * @param array $comment_form Comment form arguments.
	 *
	 * @return array
	 */
	function deepwebstudio_customize_product_review_form_args( $comment_form ) {
		if ( ! is_singular( 'product' ) ) {
			return $comment_form;
		}

		$is_logged_in            = is_user_logged_in();
		$commenter               = wp_get_current_commenter();
		$author_value            = isset( $commenter['comment_author'] ) ? (string) $commenter['comment_author'] : '';
		$email_value             = isset( $commenter['comment_author_email'] ) ? (string) $commenter['comment_author_email'] : '';
		$identity_required_attr  = $is_logged_in ? '' : ' required aria-required="true"';
		$identity_readonly_attr  = $is_logged_in ? ' readonly aria-readonly="true"' : '';
		$required_label_addition = '&nbsp;<span class="required" aria-hidden="true">*</span>';

		if ( $is_logged_in && function_exists( 'wp_get_current_user' ) ) {
			$current_user = wp_get_current_user();

			if ( $current_user instanceof WP_User ) {
				$author_value = '' !== trim( (string) $current_user->display_name ) ? (string) $current_user->display_name : $author_value;
				$email_value  = '' !== trim( (string) $current_user->user_email ) ? (string) $current_user->user_email : $email_value;
			}
		}

		$rating_required_attr = '';
		$rating_required_mark = '';

		if ( function_exists( 'wc_review_ratings_required' ) && wc_review_ratings_required() ) {
			$rating_required_mark = $required_label_addition;
			$rating_required_attr = ' required aria-required="true"';
		}

		$name_field_html  = '<p class="comment-form-author">';
		$name_field_html .= '<label for="author">' . esc_html__( 'Name', 'woocommerce' ) . $required_label_addition . '</label>';
		$name_field_html .= '<input id="author" name="author" type="text" value="' . esc_attr( $author_value ) . '" autocomplete="name"' . $identity_required_attr . $identity_readonly_attr . ' />';
		$name_field_html .= '</p>';

		$email_field_html  = '<p class="comment-form-email">';
		$email_field_html .= '<label for="email">' . esc_html__( 'Email', 'woocommerce' ) . $required_label_addition . '</label>';
		$email_field_html .= '<input id="email" name="email" type="email" value="' . esc_attr( $email_value ) . '" autocomplete="email"' . $identity_required_attr . $identity_readonly_attr . ' />';
		$email_field_html .= '</p>';

		$rating_group = '';

		if ( function_exists( 'wc_review_ratings_enabled' ) && wc_review_ratings_enabled() ) {
			$rating_field  = '<div class="comment-form-rating comment-form-rating--stars">';
			$rating_field .= '<label id="comment-form-rating-label">' . esc_html__( 'Your rating', 'woocommerce' ) . $rating_required_mark . '</label>';
			$rating_field .= '<p id="comment-form-rating-help" class="comment-form-rating-help">' . esc_html__( 'Click a star to rate from 1 (Very poor) to 5 (Perfect).', 'deepwebstudio' ) . '</p>';
			$rating_field .= '<fieldset class="dws-star-rating" aria-labelledby="comment-form-rating-label" aria-describedby="comment-form-rating-help">';
			$rating_field .= '<legend class="screen-reader-text">' . esc_html__( 'Product rating', 'deepwebstudio' ) . '</legend>';

			for ( $star = 5; $star >= 1; $star-- ) {
				$star_id       = 'rating-' . $star;
				$star_required = ( 5 === $star ) ? $rating_required_attr : '';
				$star_label    = sprintf(
					/* translators: %d: star count */
					_n( '%d star', '%d stars', $star, 'deepwebstudio' ),
					$star
				);
				$rating_field .= '<input type="radio" id="' . esc_attr( $star_id ) . '" name="rating" value="' . esc_attr( (string) $star ) . '"' . $star_required . ' />';
				$rating_field .= '<label for="' . esc_attr( $star_id ) . '" title="' . esc_attr( $star_label ) . '"><span class="screen-reader-text">' . esc_html( $star_label ) . '</span></label>';
			}

			$rating_field .= '</fieldset>';
			$rating_field .= '</div>';

			$rating_group  = '<div class="dws-review-group dws-review-group--rating" aria-labelledby="dws-review-rating-title">';
			$rating_group .= '<h3 id="dws-review-rating-title" class="dws-review-group__title">' . esc_html__( 'Rate this product', 'deepwebstudio' ) . '</h3>';
			$rating_group .= $rating_field;
			$rating_group .= '</div>';
		}

		$identity_group  = '<div class="dws-review-group dws-review-group--identity" aria-labelledby="dws-review-identity-title">';
		$identity_group .= '<h3 id="dws-review-identity-title" class="dws-review-group__title">' . esc_html__( 'Your details', 'deepwebstudio' ) . '</h3>';
		$identity_group .= $name_field_html . $email_field_html;
		$identity_group .= '</div>';

		$review_body_group  = '<div class="dws-review-group dws-review-group--body" aria-labelledby="dws-review-body-title">';
		$review_body_group .= '<h3 id="dws-review-body-title" class="dws-review-group__title">' . esc_html__( 'Write your review', 'deepwebstudio' ) . '</h3>';
		$review_body_group .= '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Your review', 'woocommerce' ) . $required_label_addition . '</label><textarea id="comment" name="comment" cols="45" rows="5" required aria-required="true" placeholder="' . esc_attr__( 'Share your experience with this product.', 'deepwebstudio' ) . '"></textarea></p>';
		$review_body_group .= '</div>';

		$comment_form['label_submit'] = esc_html__( 'Submit Review', 'deepwebstudio' );
		$comment_form['fields'] = array();
		$comment_form['comment_notes_before'] = '<p class="comment-notes"><span class="comment-notes__intro">' . esc_html__( 'Your email address will not be published.', 'deepwebstudio' ) . '</span><span class="comment-notes__required-note">' . esc_html__( 'Fields marked', 'deepwebstudio' ) . ' <span class="required" aria-hidden="true">*</span> ' . esc_html__( 'must be completed.', 'deepwebstudio' ) . '</span></p>';
		$comment_form['comment_field'] = $identity_group . $rating_group . $review_body_group;
		$comment_form['comment_notes_after'] = '<p class="dws-review-submit-hint">' . esc_html__( 'Review your details and rating, then submit.', 'deepwebstudio' ) . '</p>';

		return $comment_form;
	}
}

add_filter( 'woocommerce_product_review_comment_form_args', 'deepwebstudio_customize_product_review_form_args' );

if ( ! function_exists( 'deepwebstudio_get_mini_cart_state' ) ) {
	/**
	 * Build current mini cart state payload.
	 *
	 * @return array<string, mixed>
	 */
	function deepwebstudio_get_mini_cart_state() {
		$state = array(
			'count'      => 0,
			'subtotal'   => '',
			'items_html' => '',
			'is_empty'   => true,
		);

		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
			return $state;
		}

		ob_start();
		woocommerce_mini_cart();
		$items_html = ob_get_clean();

		$state['count']      = (int) WC()->cart->get_cart_contents_count();
		$state['subtotal']   = WC()->cart->get_cart_subtotal();
		$state['items_html'] = is_string( $items_html ) ? $items_html : '';
		$state['is_empty']   = $state['count'] < 1;

		return $state;
	}
}

if ( ! function_exists( 'deepwebstudio_render_mini_cart_drawer' ) ) {
	/**
	 * Render slide-in mini cart drawer markup.
	 *
	 * @return void
	 */
	function deepwebstudio_render_mini_cart_drawer() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		$state = deepwebstudio_get_mini_cart_state();
		?>
		<div class="dws-mini-cart" data-mini-cart-root hidden>
			<button class="dws-mini-cart__overlay" type="button" data-mini-cart-close aria-label="<?php esc_attr_e( 'Close cart', 'deepwebstudio' ); ?>"></button>
			<aside class="dws-mini-cart__drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mini cart', 'deepwebstudio' ); ?>">
				<header class="dws-mini-cart__header">
					<h2 class="dws-mini-cart__title">
						<?php esc_html_e( 'Your Cart', 'deepwebstudio' ); ?>
						<span class="dws-mini-cart__count" data-mini-cart-count><?php echo esc_html( (string) $state['count'] ); ?></span>
					</h2>
					<button class="dws-mini-cart__close" type="button" data-mini-cart-close aria-label="<?php esc_attr_e( 'Close cart', 'deepwebstudio' ); ?>">&times;</button>
				</header>
				<div class="dws-mini-cart__content" data-mini-cart-content>
					<?php echo wp_kses_post( $state['items_html'] ); ?>
				</div>
				<footer class="dws-mini-cart__footer">
					<div class="dws-mini-cart__subtotal-row">
						<span><?php esc_html_e( 'Subtotal', 'deepwebstudio' ); ?></span>
						<strong data-mini-cart-subtotal><?php echo wp_kses_post( $state['subtotal'] ); ?></strong>
					</div>
					<div class="dws-mini-cart__actions">
						<a class="dws-mini-cart__button dws-mini-cart__button--ghost" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'View Cart', 'deepwebstudio' ); ?></a>
						<a class="dws-mini-cart__button dws-mini-cart__button--solid" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Checkout', 'deepwebstudio' ); ?></a>
					</div>
				</footer>
			</aside>
		</div>
		<?php
	}
}

add_action( 'wp_footer', 'deepwebstudio_render_mini_cart_drawer', 20 );

if ( ! function_exists( 'deepwebstudio_render_mini_cart_item_quantity' ) ) {
	/**
	 * Render a compact quantity stepper for mini cart items.
	 *
	 * @param string $html          Existing quantity markup.
	 * @param array  $cart_item     Cart item data.
	 * @param string $cart_item_key Cart item key.
	 *
	 * @return string
	 */
	function deepwebstudio_render_mini_cart_item_quantity( $html, $cart_item, $cart_item_key ) {
		$product = isset( $cart_item['data'] ) && $cart_item['data'] instanceof WC_Product ? $cart_item['data'] : null;

		if ( ! $product || ! function_exists( 'WC' ) || ! WC()->cart ) {
			return $html;
		}

		$quantity      = isset( $cart_item['quantity'] ) ? max( 1, (int) $cart_item['quantity'] ) : 1;
		$min_quantity  = max( 1, (int) $product->get_min_purchase_quantity() );
		$max_quantity  = (int) $product->get_max_purchase_quantity();
		$decrease_lock = $quantity <= $min_quantity;
		$increase_lock = $max_quantity > 0 && $quantity >= $max_quantity;
		$price_html    = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $product ), $cart_item, $cart_item_key );

		ob_start();
		?>
		<span class="quantity dws-mini-cart__quantity-row">
			<span class="dws-mini-cart__qty-controls" data-mini-cart-qty-control data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>">
				<button class="dws-mini-cart__qty-button" type="button" data-mini-cart-qty-step="-1" aria-label="<?php esc_attr_e( 'Decrease quantity', 'deepwebstudio' ); ?>" <?php disabled( $decrease_lock ); ?>>-</button>
				<input class="dws-mini-cart__qty-input" type="number" value="<?php echo esc_attr( (string) $quantity ); ?>" min="<?php echo esc_attr( (string) $min_quantity ); ?>"<?php echo $max_quantity > 0 ? ' max="' . esc_attr( (string) $max_quantity ) . '"' : ''; ?> inputmode="numeric" aria-label="<?php esc_attr_e( 'Quantity', 'deepwebstudio' ); ?>" readonly />
				<button class="dws-mini-cart__qty-button" type="button" data-mini-cart-qty-step="1" aria-label="<?php esc_attr_e( 'Increase quantity', 'deepwebstudio' ); ?>" <?php disabled( $increase_lock ); ?>>+</button>
			
</span>
			<span class="dws-mini-cart__item-price"><?php echo wp_kses_post( $price_html ); ?></span>
		</span>
		<?php

		return trim( (string) ob_get_clean() );
	}
}

add_filter( 'woocommerce_widget_cart_item_quantity', 'deepwebstudio_render_mini_cart_item_quantity', 10, 3 );

if ( ! function_exists( 'deepwebstudio_render_whatsapp_floating_button' ) ) {
	/**
	 * Render a floating WhatsApp contact button across the site.
	 *
	 * @return void
	 */
	function deepwebstudio_render_whatsapp_floating_button() {
		$whatsapp_url = 'https://wa.me/7305193771';
		?>
		<a
			class="dws-whatsapp-float"
			href="<?php echo esc_url( $whatsapp_url ); ?>"
			target="_blank"
			rel="noopener noreferrer"
			aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'deepwebstudio' ); ?>"
		>
			<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<path d="M19.05 4.94A10.45 10.45 0 0 0 12.03 2a9.94 9.94 0 0 0-8.57 15.07L2 22l5.11-1.34a9.95 9.95 0 0 0 4.75 1.22h.01a9.94 9.94 0 0 0 7.18-16.94Zm-7.18 15.27h-.01a8.25 8.25 0 0 1-4.2-1.14l-.3-.17-3.03.79.81-2.95-.2-.31a8.26 8.26 0 0 1 6.93-12.77 8.25 8.25 0 0 1 8.27 8.24 8.26 8.26 0 0 1-8.27 8.31Zm4.53-6.19c-.25-.13-1.48-.73-1.71-.82-.23-.08-.39-.13-.56.13-.17.25-.64.82-.79.98-.15.17-.3.19-.56.07a6.74 6.74 0 0 1-1.99-1.23 7.44 7.44 0 0 1-1.37-1.71c-.14-.25-.01-.38.11-.5.11-.11.25-.29.37-.43.12-.14.16-.25.25-.42.08-.16.04-.31-.02-.43-.07-.13-.56-1.34-.77-1.84-.2-.48-.4-.41-.56-.42h-.48a.93.93 0 0 0-.68.31c-.23.25-.88.86-.88 2.1 0 1.23.9 2.42 1.02 2.59.12.16 1.76 2.69 4.26 3.77.6.25 1.06.41 1.42.52.6.19 1.14.16 1.57.1.48-.07 1.48-.6 1.69-1.2.21-.59.21-1.09.14-1.2-.06-.11-.22-.17-.47-.3Z"/>
			</svg>
		</a>
		<?php
	}
}

add_action( 'wp_footer', 'deepwebstudio_render_whatsapp_floating_button', 25 );

if ( ! function_exists( 'deepwebstudio_ajax_get_mini_cart' ) ) {
	/**
	 * AJAX endpoint for reading current mini cart state.
	 *
	 * @return void
	 */
	function deepwebstudio_ajax_get_mini_cart() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'WooCommerce is not available.', 'deepwebstudio' ),
				),
				400
			);
		}

		check_ajax_referer( 'deepwebstudio_cart_nonce', 'nonce' );

		wp_send_json_success( deepwebstudio_get_mini_cart_state() );
	}
}

add_action( 'wp_ajax_deepwebstudio_get_mini_cart', 'deepwebstudio_ajax_get_mini_cart' );
add_action( 'wp_ajax_nopriv_deepwebstudio_get_mini_cart', 'deepwebstudio_ajax_get_mini_cart' );

if ( ! function_exists( 'deepwebstudio_ajax_add_to_cart' ) ) {
	/**
	 * AJAX endpoint for adding a product to cart and returning refreshed mini cart state.
	 *
	 * @return void
	 */
	function deepwebstudio_ajax_add_to_cart() {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
			wp_send_json_error(
				array(
					'message' => __( 'Cart is not available right now.', 'deepwebstudio' ),
				),
				400
			);
		}

		check_ajax_referer( 'deepwebstudio_cart_nonce', 'nonce' );

		$product_id = isset( $_POST['product_id'] ) ? absint( wp_unslash( $_POST['product_id'] ) ) : 0;
		$quantity   = isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : 1;
		$quantity   = max( 1, (int) $quantity );

		if ( $product_id < 1 ) {
			wp_send_json_error(
				array(
					'message' => __( 'Invalid product.', 'deepwebstudio' ),
				),
				400
			);
		}

		$added = WC()->cart->add_to_cart( $product_id, $quantity );

		if ( ! $added ) {
			wp_send_json_error(
				array(
					'message' => __( 'Could not add product to cart.', 'deepwebstudio' ),
				),
				400
			);
		}

		wp_send_json_success( deepwebstudio_get_mini_cart_state() );
	}
}

add_action( 'wp_ajax_deepwebstudio_add_to_cart', 'deepwebstudio_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_deepwebstudio_add_to_cart', 'deepwebstudio_ajax_add_to_cart' );

if ( ! function_exists( 'deepwebstudio_ajax_remove_from_cart' ) ) {
	/**
	 * AJAX endpoint for removing a product from cart and returning refreshed mini cart state.
	 *
	 * @return void
	 */
	function deepwebstudio_ajax_remove_from_cart() {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
			wp_send_json_error(
				array(
					'message' => __( 'Cart is not available right now.', 'deepwebstudio' ),
				),
				400
			);
		}

		check_ajax_referer( 'deepwebstudio_cart_nonce', 'nonce' );

		$cart_item_key = isset( $_POST['cart_item_key'] ) ? wc_clean( wp_unslash( $_POST['cart_item_key'] ) ) : '';

		if ( '' === $cart_item_key ) {
			wp_send_json_error(
				array(
					'message' => __( 'Invalid cart item.', 'deepwebstudio' ),
				),
				400
			);
		}

		$removed = WC()->cart->remove_cart_item( $cart_item_key );

		if ( ! $removed ) {
			wp_send_json_error(
				array(
					'message' => __( 'Could not remove item from cart.', 'deepwebstudio' ),
				),
				400
			);
		}

		wp_send_json_success( deepwebstudio_get_mini_cart_state() );
	}
}

add_action( 'wp_ajax_deepwebstudio_remove_from_cart', 'deepwebstudio_ajax_remove_from_cart' );
add_action( 'wp_ajax_nopriv_deepwebstudio_remove_from_cart', 'deepwebstudio_ajax_remove_from_cart' );

if ( ! function_exists( 'deepwebstudio_ajax_update_cart_item_quantity' ) ) {
	/**
	 * AJAX endpoint for updating cart item quantity and returning refreshed mini cart state.
	 *
	 * @return void
	 */
	function deepwebstudio_ajax_update_cart_item_quantity() {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
			wp_send_json_error(
				array(
					'message' => __( 'Cart is not available right now.', 'deepwebstudio' ),
				),
				400
			);
		}

		check_ajax_referer( 'deepwebstudio_cart_nonce', 'nonce' );

		$cart_item_key = isset( $_POST['cart_item_key'] ) ? wc_clean( wp_unslash( $_POST['cart_item_key'] ) ) : '';
		$quantity      = isset( $_POST['quantity'] ) ? (int) wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : 0;
		$cart          = WC()->cart->get_cart();
		$cart_item     = isset( $cart[ $cart_item_key ] ) ? $cart[ $cart_item_key ] : null;

		if ( '' === $cart_item_key || ! is_array( $cart_item ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'Invalid cart item.', 'deepwebstudio' ),
				),
				400
			);
		}

		if ( $quantity < 1 ) {
			$removed = WC()->cart->remove_cart_item( $cart_item_key );

			if ( ! $removed ) {
				wp_send_json_error(
					array(
						'message' => __( 'Could not update item quantity.', 'deepwebstudio' ),
					),
					400
				);
			}

			wp_send_json_success( deepwebstudio_get_mini_cart_state() );
		}

		$product      = isset( $cart_item['data'] ) && $cart_item['data'] instanceof WC_Product ? $cart_item['data'] : null;
		$min_quantity = $product ? max( 1, (int) $product->get_min_purchase_quantity() ) : 1;
		$max_quantity = $product ? (int) $product->get_max_purchase_quantity() : 0;

		$quantity = max( $min_quantity, $quantity );

		if ( $max_quantity > 0 ) {
			$quantity = min( $max_quantity, $quantity );
		}

		$updated = WC()->cart->set_quantity( $cart_item_key, $quantity, true );

		if ( false === $updated ) {
			wp_send_json_error(
				array(
					'message' => __( 'Could not update item quantity.', 'deepwebstudio' ),
				),
				400
			);
		}

		wp_send_json_success( deepwebstudio_get_mini_cart_state() );
	}
}

add_action( 'wp_ajax_deepwebstudio_update_cart_item_quantity', 'deepwebstudio_ajax_update_cart_item_quantity' );
add_action( 'wp_ajax_nopriv_deepwebstudio_update_cart_item_quantity', 'deepwebstudio_ajax_update_cart_item_quantity' );


if ( ! function_exists( 'deepwebstudio_register_subscriber_post_type' ) ) {
	/**
	 * Register a private admin post type for newsletter subscribers.
	 *
	 * @return void
	 */
	function deepwebstudio_register_subscriber_post_type() {
		register_post_type(
			'dws_subscriber',
			array(
				'labels' => array(
					'name'               => __( 'Subscribers', 'deepwebstudio' ),
					'singular_name'      => __( 'Subscriber', 'deepwebstudio' ),
					'menu_name'          => __( 'Subscribers', 'deepwebstudio' ),
					'add_new_item'       => __( 'Add Subscriber', 'deepwebstudio' ),
					'edit_item'          => __( 'Edit Subscriber', 'deepwebstudio' ),
					'search_items'       => __( 'Search Subscribers', 'deepwebstudio' ),
					'not_found'          => __( 'No subscribers found.', 'deepwebstudio' ),
					'not_found_in_trash' => __( 'No subscribers found in Trash.', 'deepwebstudio' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_admin_bar'   => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'menu_icon'           => 'dashicons-email-alt2',
				'supports'            => array( 'title' ),
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_register_subscriber_post_type' );

if ( ! function_exists( 'deepwebstudio_get_default_faq_entries' ) ) {
	/**
	 * Return the default FAQ entries used to seed the FAQ manager.
	 *
	 * @return array<int, array<string, string>>
	 */
	function deepwebstudio_get_default_faq_entries() {
		return array(
			array(
				'question' => 'What is MinuteSoups?',
				'answer'   => 'MinuteSoups offers healthy, ready-to-make herbal and nutrient-rich soups designed for convenience and wellness. Just dip, sip, and glow.',
			),
			array(
				'question' => 'How do I prepare MinuteSoups?',
				'answer'   => 'Simply add hot water to the soup cup with the dip bag and let it steep for a few minutes. Enjoy your nutritious soup in under 3 minutes.',
			),
			array(
				'question' => 'Are MinuteSoups healthy?',
				'answer'   => 'Yes. Our soups are made with natural herbs, spices, and superfoods like moringa, amla, hibiscus, and more, rich in antioxidants, vitamins, and nutrients.',
			),
			array(
				'question' => 'Are your soups suitable for all diets?',
				'answer'   => 'Most soups are vegan, gluten-free, and free from artificial flavors. Check each product page for exact dietary details.',
			),
			array(
				'question' => 'What is the dip bag made of?',
				'answer'   => 'It is made from 100% natural cotton, free from chemicals, dyes, and synthetic fibers, and safe for food use.',
			),
			array(
				'question' => 'How should I store MinuteSoups?',
				'answer'   => 'Store in a cool, dry place and avoid direct sunlight and moisture.',
			),
			array(
				'question' => 'Do MinuteSoups contain preservatives?',
				'answer'   => 'No. We use natural ingredients without harmful preservatives.',
			),
			array(
				'question' => 'How long is the shelf life?',
				'answer'   => 'Our soups have a shelf life of up to 6 months from the manufacturing date.',
			),
			array(
				'question' => 'Where can I buy MinuteSoups?',
				'answer'   => 'You can buy them directly from our website or via WhatsApp.',
			),
			array(
				'question' => 'Can I order in bulk?',
				'answer'   => 'Yes. We offer bulk ordering options. Contact us through the website for details.',
			),
			array(
				'question' => 'How do I track my order?',
				'answer'   => 'After placing your order, you will receive a tracking link through a WhatsApp message.',
			),
		);
	}
}

if ( ! function_exists( 'deepwebstudio_register_faq_post_type' ) ) {
	/**
	 * Register a private admin post type for site FAQs.
	 *
	 * @return void
	 */
	function deepwebstudio_register_faq_post_type() {
		register_post_type(
			'dws_faq',
			array(
				'labels' => array(
					'name'               => __( 'FAQs', 'deepwebstudio' ),
					'singular_name'      => __( 'FAQ', 'deepwebstudio' ),
					'menu_name'          => __( 'FAQs', 'deepwebstudio' ),
					'add_new_item'       => __( 'Add FAQ', 'deepwebstudio' ),
					'edit_item'          => __( 'Edit FAQ', 'deepwebstudio' ),
					'new_item'           => __( 'New FAQ', 'deepwebstudio' ),
					'view_item'          => __( 'View FAQ', 'deepwebstudio' ),
					'search_items'       => __( 'Search FAQs', 'deepwebstudio' ),
					'not_found'          => __( 'No FAQs found.', 'deepwebstudio' ),
					'not_found_in_trash' => __( 'No FAQs found in Trash.', 'deepwebstudio' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_admin_bar'   => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => true,
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'menu_icon'           => 'dashicons-editor-help',
				'supports'            => array( 'title', 'editor', 'page-attributes', 'revisions' ),
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_register_faq_post_type' );

if ( ! function_exists( 'deepwebstudio_ensure_default_faq_entries' ) ) {
	/**
	 * Seed the FAQ manager with the current hardcoded FAQ entries.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_default_faq_entries() {
		$existing_faq_ids = get_posts(
			array(
				'post_type'              => 'dws_faq',
				'post_status'            => array( 'publish', 'draft', 'pending', 'private' ),
				'fields'                 => 'ids',
				'posts_per_page'         => 1,
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		if ( ! empty( $existing_faq_ids ) ) {
			return;
		}

		$default_faqs = deepwebstudio_get_default_faq_entries();

		foreach ( $default_faqs as $index => $faq ) {
			wp_insert_post(
				array(
					'post_type'    => 'dws_faq',
					'post_status'  => 'publish',
					'post_title'   => isset( $faq['question'] ) ? $faq['question'] : '',
					'post_content' => isset( $faq['answer'] ) ? $faq['answer'] : '',
					'menu_order'   => $index,
				)
			);
		}
	}
}

add_action( 'init', 'deepwebstudio_ensure_default_faq_entries', 20 );

if ( ! function_exists( 'deepwebstudio_subscriber_admin_columns' ) ) {
	/**
	 * Customize admin columns for subscribers list table.
	 *
	 * @param array $columns Existing columns.
	 *
	 * @return array
	 */
	function deepwebstudio_subscriber_admin_columns( $columns ) {
		return array(
			'cb'     => isset( $columns['cb'] ) ? $columns['cb'] : '',
			'title'  => __( 'Email', 'deepwebstudio' ),
			'source' => __( 'Source', 'deepwebstudio' ),
			'date'   => isset( $columns['date'] ) ? $columns['date'] : __( 'Date', 'deepwebstudio' ),
		);
	}
}

add_filter( 'manage_dws_subscriber_posts_columns', 'deepwebstudio_subscriber_admin_columns' );

if ( ! function_exists( 'deepwebstudio_render_subscriber_admin_column' ) ) {
	/**
	 * Render custom admin column values for subscribers list table.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 *
	 * @return void
	 */
	function deepwebstudio_render_subscriber_admin_column( $column, $post_id ) {
		if ( 'source' !== $column ) {
			return;
		}

		$source = get_post_meta( $post_id, '_dws_subscriber_source', true );
		echo esc_html( is_string( $source ) && '' !== $source ? $source : __( 'Footer', 'deepwebstudio' ) );
	}
}

add_action( 'manage_dws_subscriber_posts_custom_column', 'deepwebstudio_render_subscriber_admin_column', 10, 2 );

if ( ! function_exists( 'deepwebstudio_newsletter_redirect_url' ) ) {
	/**
	 * Build a safe redirect URL with newsletter status.
	 *
	 * @param string $status Status flag.
	 *
	 * @return string
	 */
	function deepwebstudio_newsletter_redirect_url( $status ) {
		$redirect = wp_get_referer();

		if ( ! is_string( $redirect ) || '' === trim( $redirect ) ) {
			$redirect = home_url( '/' );
		}

		$redirect = remove_query_arg( 'newsletter', $redirect );
		$redirect = add_query_arg( 'newsletter', sanitize_key( (string) $status ), $redirect );

		return is_string( $redirect ) ? $redirect : home_url( '/' );
	}
}

if ( ! function_exists( 'deepwebstudio_handle_newsletter_subscription' ) ) {
	/**
	 * Handle footer newsletter subscriptions.
	 *
	 * @return void
	 */
	function deepwebstudio_handle_newsletter_subscription() {
		$honeypot = isset( $_POST['newsletter_company'] ) ? trim( (string) wp_unslash( $_POST['newsletter_company'] ) ) : '';

		if ( '' !== $honeypot ) {
			wp_safe_redirect( deepwebstudio_newsletter_redirect_url( 'success' ) );
			exit;
		}

		$email_raw = isset( $_POST['newsletter_email'] ) ? (string) wp_unslash( $_POST['newsletter_email'] ) : '';
		$email     = sanitize_email( $email_raw );

		if ( '' === $email || ! is_email( $email ) ) {
			wp_safe_redirect( deepwebstudio_newsletter_redirect_url( 'invalid' ) );
			exit;
		}

		$email_key = strtolower( $email );
		$existing  = get_posts(
			array(
				'post_type'      => 'dws_subscriber',
				'post_status'    => array( 'publish', 'private', 'draft', 'pending' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_query'     => array(
					array(
						'key'   => '_dws_subscriber_email',
						'value' => $email_key,
					),
				),
			)
		);

		if ( ! empty( $existing ) ) {
			wp_safe_redirect( deepwebstudio_newsletter_redirect_url( 'exists' ) );
			exit;
		}

		$subscriber_id = wp_insert_post(
			array(
				'post_type'   => 'dws_subscriber',
				'post_status' => 'publish',
				'post_title'  => $email,
			),
			true
		);

		if ( is_wp_error( $subscriber_id ) || ! is_int( $subscriber_id ) ) {
			wp_safe_redirect( deepwebstudio_newsletter_redirect_url( 'error' ) );
			exit;
		}

		update_post_meta( $subscriber_id, '_dws_subscriber_email', $email_key );
		update_post_meta( $subscriber_id, '_dws_subscriber_source', 'Footer' );

		$referrer = wp_get_referer();
		if ( is_string( $referrer ) && '' !== $referrer ) {
			update_post_meta( $subscriber_id, '_dws_subscriber_referrer', esc_url_raw( $referrer ) );
		}

		/**
		 * Fires after a newsletter subscription is saved.
		 *
		 * Use this hook to sync subscribers to an external email marketing platform.
		 */
		do_action( 'deepwebstudio_newsletter_subscribed', $email_key, $subscriber_id );

		wp_safe_redirect( deepwebstudio_newsletter_redirect_url( 'success' ) );
		exit;
	}
}

add_action( 'admin_post_nopriv_deepwebstudio_subscribe_newsletter', 'deepwebstudio_handle_newsletter_subscription' );
add_action( 'admin_post_deepwebstudio_subscribe_newsletter', 'deepwebstudio_handle_newsletter_subscription' );

if ( ! function_exists( 'deepwebstudio_render_subscriber_export_button' ) ) {
	/**
	 * Render an export CSV button on the subscribers admin list.
	 *
	 * @param string $which Position of tablenav.
	 *
	 * @return void
	 */
	function deepwebstudio_render_subscriber_export_button( $which ) {
		global $typenow;

		if ( 'top' !== $which || 'dws_subscriber' !== $typenow || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$export_url = add_query_arg(
			array(
				'post_type'                        => 'dws_subscriber',
				'deepwebstudio_export_subscribers' => '1',
				'_wpnonce'                         => wp_create_nonce( 'deepwebstudio_export_subscribers' ),
			),
			admin_url( 'edit.php' )
		);

		echo '<a class="button button-secondary" href="' . esc_url( $export_url ) . '">' . esc_html__( 'Export CSV', 'deepwebstudio' ) . '</a>';
	}
}

add_action( 'manage_posts_extra_tablenav', 'deepwebstudio_render_subscriber_export_button' );

if ( ! function_exists( 'deepwebstudio_maybe_export_subscribers_csv' ) ) {
	/**
	 * Export newsletter subscribers as CSV from the admin list screen.
	 *
	 * @return void
	 */
	function deepwebstudio_maybe_export_subscribers_csv() {
		if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$post_type = isset( $_GET['post_type'] ) ? sanitize_key( (string) wp_unslash( $_GET['post_type'] ) ) : '';
		$export    = isset( $_GET['deepwebstudio_export_subscribers'] ) ? sanitize_key( (string) wp_unslash( $_GET['deepwebstudio_export_subscribers'] ) ) : '';

		if ( 'dws_subscriber' !== $post_type || '1' !== $export ) {
			return;
		}

		$nonce = isset( $_GET['_wpnonce'] ) ? (string) wp_unslash( $_GET['_wpnonce'] ) : '';
		if ( ! wp_verify_nonce( $nonce, 'deepwebstudio_export_subscribers' ) ) {
			return;
		}

		$subscriber_ids = get_posts(
			array(
				'post_type'      => 'dws_subscriber',
				'post_status'    => array( 'publish', 'private', 'draft', 'pending' ),
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'fields'         => 'ids',
			)
		);

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=subscribers-' . gmdate( 'Y-m-d-His' ) . '.csv' );

		$output = fopen( 'php://output', 'w' );
		if ( false === $output ) {
			exit;
		}

		fputcsv( $output, array( 'Email', 'Source', 'Referrer', 'Subscribed At (UTC)' ) );

		foreach ( $subscriber_ids as $subscriber_id ) {
			$email = get_post_meta( $subscriber_id, '_dws_subscriber_email', true );
			$source = get_post_meta( $subscriber_id, '_dws_subscriber_source', true );
			$referrer = get_post_meta( $subscriber_id, '_dws_subscriber_referrer', true );
			$created = get_post_field( 'post_date_gmt', $subscriber_id );

			fputcsv(
				$output,
				array(
					is_string( $email ) ? $email : '',
					is_string( $source ) ? $source : '',
					is_string( $referrer ) ? $referrer : '',
					is_string( $created ) ? $created : '',
				)
			);
		}

		fclose( $output );
		exit;
	}
}

add_action( 'admin_init', 'deepwebstudio_maybe_export_subscribers_csv' );

if ( ! function_exists( 'deepwebstudio_ensure_shop_page' ) ) {
	/**
	 * Ensure the Shop page exists so /shop/ navigation link resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_shop_page() {
		if ( get_page_by_path( 'shop', OBJECT, 'page' ) ) {
			return;
		}

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Shop',
				'post_name'    => 'shop',
				'post_content' => '',
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_ensure_shop_page' );

if ( ! function_exists( 'deepwebstudio_get_our_story_page_default_content' ) ) {
	/**
	 * Default editable content for the Our Story page.
	 *
	 * @return string
	 */
	function deepwebstudio_get_our_story_page_default_content() {
		return <<<'HTML'
<!-- wp:group {"tagName":"section","className":"our-story","layout":{"type":"default"}} -->
<section class="wp-block-group our-story">
  <!-- wp:group {"className":"our-story__container","layout":{"type":"default"}} -->
  <div class="wp-block-group our-story__container">
    <!-- wp:heading {"level":1,"className":"our-story__title","anchor":"our-story-title"} -->
    <h1 class="wp-block-heading our-story__title" id="our-story-title">OUR STORY</h1>
    <!-- /wp:heading -->

    <!-- wp:group {"className":"our-story__media","layout":{"type":"default"}} -->
    <div class="wp-block-group our-story__media">
      <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"our-story__image"} -->
      <figure class="wp-block-image size-full our-story__image"><img src="/wp-content/themes/deepwebstudio/assets/images/promo/promo-banner.jpg" alt="A warm cup of Minute Soups herbal blend" /></figure>
      <!-- /wp:image -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"our-story__content","layout":{"type":"default"}} -->
    <div class="wp-block-group our-story__content">
      <!-- wp:heading {"level":2,"className":"our-story__heading"} -->
      <h2 class="wp-block-heading our-story__heading">From Accredited Farms to Your Bowl</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"our-story__text"} -->
      <p class="our-story__text">Only the finest ingredients make the cut.</p>
      <!-- /wp:paragraph -->

      <!-- wp:paragraph {"className":"our-story__text"} -->
      <p class="our-story__text">Minute Soups is a brand by <strong>Seventh Natures</strong>, built on a simple belief: food should support everyday health in a natural way. We bring together traditional ingredient knowledge and modern ease to make soups that are both flavorful and practical for daily life.</p>
      <!-- /wp:paragraph -->

      <!-- wp:paragraph {"className":"our-story__text"} -->
      <p class="our-story__text">Our goal is to make better food choices easier. Every cup is designed to give you clean, plant-based nourishment without adding complexity to your routine.</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":2,"className":"our-story__heading"} -->
      <h2 class="wp-block-heading our-story__heading">Product Philosophy</h2>
      <!-- /wp:heading -->

      <!-- wp:heading {"level":3,"className":"our-story__subheading"} -->
      <h3 class="wp-block-heading our-story__subheading">Simple, Daily Comfort</h3>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"our-story__text"} -->
      <p class="our-story__text">Minute Soups is made for real life: quick to prepare, easy to carry, and comforting to drink. Each cotton-filter pouch brews in <strong>3&ndash;4 minutes</strong>, so you can enjoy a warm, savory cup at home, at work, or while traveling.</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":3,"className":"our-story__subheading"} -->
      <h3 class="wp-block-heading our-story__subheading">Honest Ingredients, Honest Ease</h3>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"our-story__text"} -->
      <p class="our-story__text">We use herbs, greens, and flowers such as moringa, curry leaves, hibiscus, and ginger. Our focus is clear ingredients, balanced flavor, and dependable quality in every batch.</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":2,"className":"our-story__heading"} -->
      <h2 class="wp-block-heading our-story__heading">Key Benefits</h2>
      <!-- /wp:heading -->

      <!-- wp:list {"className":"our-story__list"} -->
      <ul class="wp-block-list our-story__list"><li>100% plant-based ingredients.</li><li>Caffeine-free recipes.</li><li>No preservatives, added colors, or added flavors.</li><li>Fast preparation in 3&ndash;4 minutes.</li><li>Easy to carry for home, office, or travel.</li><li>Suitable for daily use across age groups.</li></ul>
      <!-- /wp:list -->

      <!-- wp:heading {"level":2,"className":"our-story__heading"} -->
      <h2 class="wp-block-heading our-story__heading">Why Choose Us?</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"our-story__text"} -->
      <p class="our-story__text">At Minute Soups by Seventh Natures, we do more than make instant soup. We create clean, herb-forward blends that fit modern schedules while staying rooted in traditional food wisdom.</p>
      <!-- /wp:paragraph -->

      <!-- wp:paragraph {"className":"our-story__text"} -->
      <p class="our-story__text">Each serving is crafted to deliver taste, convenience, and everyday nutritional value in one simple format. It is a practical alternative when you want something lighter and more nourishing than routine tea or coffee breaks.</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":2,"className":"our-story__heading"} -->
      <h2 class="wp-block-heading our-story__heading">What We Offer</h2>
      <!-- /wp:heading -->

      <!-- wp:list {"className":"our-story__list"} -->
      <ul class="wp-block-list our-story__list"><li><strong>Organic Soup Blends:</strong> Made from greens, herbs, and flowers sourced from accredited farmers.</li><li><strong>Nutrient-Focused Recipes:</strong> Built to provide naturally occurring vitamins, minerals, fiber, and antioxidants.</li><li><strong>Quick Daily Prep:</strong> Ready in minutes for mornings, evening breaks, or between meetings.</li><li><strong>Family-Friendly Options:</strong> Balanced recipes designed for kids, adults, and elders.</li><li><strong>Better Everyday Choice:</strong> A warm, satisfying option for mindful daily habits.</li><li><strong>Traditional Taste, Modern Format:</strong> Familiar ingredients in a convenient dip-and-steep pouch.</li></ul>
      <!-- /wp:list -->

      <!-- wp:paragraph {"className":"our-story__text"} -->
      <p class="our-story__text">Minute Soups brings nature&rsquo;s goodness into everyday living, turning healthy soup into a simple daily habit.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"feature-band","layout":{"type":"default"}} -->
<section class="wp-block-group feature-band">
  <!-- wp:group {"className":"feature-band__container","layout":{"type":"default"}} -->
  <div class="wp-block-group feature-band__container">
    <!-- wp:group {"className":"feature-band__item","layout":{"type":"default"}} -->
    <div class="wp-block-group feature-band__item">
      <!-- wp:paragraph {"className":"feature-band__icon"} -->
      <p class="feature-band__icon">&#10084;</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":3,"className":"feature-band__title"} -->
      <h3 class="wp-block-heading feature-band__title">100% Satisfaction Guarantee</h3>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"feature-band__text"} -->
      <p class="feature-band__text">Love it or we make it right - always risk free with Minute Soups.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"feature-band__item","layout":{"type":"default"}} -->
    <div class="wp-block-group feature-band__item">
      <!-- wp:paragraph {"className":"feature-band__icon"} -->
      <p class="feature-band__icon">&#128666;</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":3,"className":"feature-band__title"} -->
      <h3 class="wp-block-heading feature-band__title">Fast 2-3 Day Shipping</h3>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"feature-band__text"} -->
      <p class="feature-band__text">Quick dispatch with free shipping on qualifying orders above the threshold.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"feature-band__item","layout":{"type":"default"}} -->
    <div class="wp-block-group feature-band__item">
      <!-- wp:paragraph {"className":"feature-band__icon"} -->
      <p class="feature-band__icon">&#128172;</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":3,"className":"feature-band__title"} -->
      <h3 class="wp-block-heading feature-band__title">Hands-on Customer Service</h3>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"feature-band__text"} -->
      <p class="feature-band__text">Questions about ingredients or orders? <a class="feature-band__link" href="/contact-us/">Contact us</a>.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"feature-band__item","layout":{"type":"default"}} -->
    <div class="wp-block-group feature-band__item">
      <!-- wp:paragraph {"className":"feature-band__icon"} -->
      <p class="feature-band__icon">&#127807;</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"level":3,"className":"feature-band__title"} -->
      <h3 class="wp-block-heading feature-band__title">Eco-friendly Packaging</h3>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"className":"feature-band__text"} -->
      <p class="feature-band__text">Thoughtfully packed with lower-impact materials that are kinder to the planet.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
HTML;
	}
}

if ( ! function_exists( 'deepwebstudio_is_legacy_our_story_content' ) ) {
	/**
	 * Detect old Our Story content that was stored as Custom HTML blocks.
	 *
	 * @param string $content Page content.
	 *
	 * @return bool
	 */
	function deepwebstudio_is_legacy_our_story_content( $content ) {
		$content = (string) $content;

		return false !== strpos( $content, '<!-- wp:html -->' ) &&
			false !== strpos( $content, '<section class="our-story"' ) &&
			false !== strpos( $content, 'class="our-story__title">OUR STORY</h1>' ) &&
			false !== strpos( $content, '<section class="feature-band"' ) &&
			false !== strpos( $content, 'feature-band__title">100% Satisfaction Guarantee</h3>' );
	}
}

if ( ! function_exists( 'deepwebstudio_ensure_our_story_page' ) ) {
	/**
	 * Ensure the Our Story page exists so /our-story/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_our_story_page() {
		$our_story_page  = get_page_by_path( 'our-story', OBJECT, 'page' );
		$default_content = deepwebstudio_get_our_story_page_default_content();

		if ( $our_story_page ) {
			$current_content       = (string) $our_story_page->post_content;
			$has_empty_content     = '' === trim( $current_content );
			$legacy_html_content   = deepwebstudio_is_legacy_our_story_content( $current_content );
			$already_migrated      = (bool) get_post_meta( $our_story_page->ID, '_deepwebstudio_our_story_blocks_migrated', true );
			$should_migrate_legacy = $legacy_html_content && ! $already_migrated;

			if ( $has_empty_content || $should_migrate_legacy ) {
				wp_update_post(
					array(
						'ID'           => $our_story_page->ID,
						'post_content' => $default_content,
					)
				);

				update_post_meta( $our_story_page->ID, '_deepwebstudio_our_story_seeded', '1' );
				update_post_meta( $our_story_page->ID, '_deepwebstudio_our_story_blocks_migrated', '1' );
			}

			return;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Our Story',
				'post_name'    => 'our-story',
				'post_content' => $default_content,
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_deepwebstudio_our_story_seeded', '1' );
			update_post_meta( $page_id, '_deepwebstudio_our_story_blocks_migrated', '1' );
		}
	}
}

add_action( 'init', 'deepwebstudio_ensure_our_story_page' );

if ( ! function_exists( 'deepwebstudio_ensure_contact_us_page' ) ) {
	/**
	 * Ensure the Contact Us page exists so /contact-us/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_contact_us_page() {
		if ( get_page_by_path( 'contact-us', OBJECT, 'page' ) ) {
			return;
		}

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Contact Us',
				'post_name'    => 'contact-us',
				'post_content' => '',
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_ensure_contact_us_page' );

if ( ! function_exists( 'deepwebstudio_is_primary_contact_form' ) ) {
	/**
	 * Check whether a Contact Form 7 instance is the primary Contact Us form.
	 *
	 * @param mixed $contact_form Contact Form 7 object.
	 *
	 * @return bool
	 */
	function deepwebstudio_is_primary_contact_form( $contact_form ) {
		if ( ! is_object( $contact_form ) ) {
			return false;
		}

		$title = '';

		if ( method_exists( $contact_form, 'title' ) ) {
			$title = (string) $contact_form->title();
		} elseif ( method_exists( $contact_form, 'name' ) ) {
			$title = (string) $contact_form->name();
		}

		return 'contact form 1' === strtolower( trim( $title ) );
	}
}

if ( ! function_exists( 'deepwebstudio_contact_mobile_field_from_posted_data' ) ) {
	/**
	 * Resolve mobile field key from submitted CF7 data.
	 *
	 * @param array<string,mixed> $posted_data Submitted form data.
	 *
	 * @return string
	 */
	function deepwebstudio_contact_mobile_field_from_posted_data( $posted_data ) {
		if ( ! is_array( $posted_data ) ) {
			return '';
		}

		$candidate_fields = array( 'your-mobile', 'mobile_number', 'mobile', 'your-phone', 'phone' );
		foreach ( $candidate_fields as $candidate_field ) {
			if ( array_key_exists( $candidate_field, $posted_data ) ) {
				return (string) $candidate_field;
			}
		}

		return '';
	}
}

if ( ! function_exists( 'deepwebstudio_contact_form_has_mobile_field' ) ) {
	/**
	 * Check whether rendered CF7 markup already contains a mobile field.
	 *
	 * @param string $form_markup Rendered form HTML.
	 *
	 * @return bool
	 */
	function deepwebstudio_contact_form_has_mobile_field( $form_markup ) {
		$form_markup = (string) $form_markup;
		$needles     = array(
			'name="your-mobile"',
			"name='your-mobile'",
			'name="mobile_number"',
			"name='mobile_number'",
			'data-name="your-mobile"',
			"data-name='your-mobile'",
			'data-name="mobile_number"',
			"data-name='mobile_number'",
		);

		foreach ( $needles as $needle ) {
			if ( false !== strpos( $form_markup, $needle ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'deepwebstudio_inject_contact_mobile_field' ) ) {
	/**
	 * Inject a required mobile-number field into the Contact Us CF7 form.
	 *
	 * @param string $form_markup Rendered CF7 form markup.
	 *
	 * @return string
	 */
	function deepwebstudio_inject_contact_mobile_field( $form_markup ) {
		if ( ! class_exists( 'WPCF7_ContactForm' ) || ! method_exists( 'WPCF7_ContactForm', 'get_current' ) ) {
			return $form_markup;
		}

		$contact_form = WPCF7_ContactForm::get_current();
		if ( ! deepwebstudio_is_primary_contact_form( $contact_form ) ) {
			return $form_markup;
		}

		$form_markup = (string) $form_markup;

		if ( deepwebstudio_contact_form_has_mobile_field( $form_markup ) ) {
			return $form_markup;
		}

		$mobile_field_markup = '<p>Your mobile number *<br /><span class="wpcf7-form-control-wrap" data-name="mobile_number"><input size="40" maxlength="15" class="wpcf7-form-control wpcf7-text wpcf7-tel wpcf7-validates-as-required" aria-required="true" aria-invalid="false" autocomplete="tel" inputmode="numeric" pattern="[0-9\\s\\-\\+]{10,15}" placeholder="" value="" type="tel" name="mobile_number" required /></span></p>';

		$replacement_count = 0;
		$updated_markup    = preg_replace( '/(<p\b[^>]*>[\s\S]*?name=(["\'])(?:your-email|email)\2[\s\S]*?<\/p>\s*)(<p\b[^>]*>[\s\S]*?name=(["\'])(?:your-subject|subject)\4[\s\S]*?<\/p>)/i', '$1' . $mobile_field_markup . '$3', $form_markup, 1, $replacement_count );

		if ( is_string( $updated_markup ) && $replacement_count > 0 ) {
			return $updated_markup;
		}

		$replacement_count = 0;
		$updated_markup    = preg_replace( '/(<p\b[^>]*>[\s\S]*?name=(["\'])(?:your-subject|subject)\2[\s\S]*?<\/p>)/i', $mobile_field_markup . '$1', $form_markup, 1, $replacement_count );

		if ( is_string( $updated_markup ) && $replacement_count > 0 ) {
			return $updated_markup;
		}

		$replacement_count = 0;
		$updated_markup    = preg_replace( '/(<textarea\b[^>]*>.*?<\/textarea>)/is', $mobile_field_markup . '$1', $form_markup, 1, $replacement_count );

		if ( is_string( $updated_markup ) && $replacement_count > 0 ) {
			return $updated_markup;
		}

		$replacement_count = 0;
		$updated_markup    = preg_replace( '/(<input\b[^>]*type=(["\'])submit\2[^>]*>)/i', $mobile_field_markup . '$1', $form_markup, 1, $replacement_count );

		if ( is_string( $updated_markup ) && $replacement_count > 0 ) {
			return $updated_markup;
		}

		return $form_markup . $mobile_field_markup;
	}
}

add_filter( 'wpcf7_form_elements', 'deepwebstudio_inject_contact_mobile_field' );

if ( ! function_exists( 'deepwebstudio_validate_contact_mobile_field' ) ) {
	/**
	 * Enforce required mobile number validation for the Contact Us CF7 form.
	 *
	 * @param WPCF7_Validation $result Validation result object.
	 * @param array            $tags   Form tags (unused).
	 *
	 * @return WPCF7_Validation
	 */
	function deepwebstudio_validate_contact_mobile_field( $result, $tags ) {
		unset( $tags );

		if ( ! class_exists( 'WPCF7_Submission' ) || ! method_exists( $result, 'invalidate' ) ) {
			return $result;
		}

		$submission = WPCF7_Submission::get_instance();
		if ( ! $submission || ! method_exists( $submission, 'get_contact_form' ) ) {
			return $result;
		}

		$contact_form = $submission->get_contact_form();
		if ( ! deepwebstudio_is_primary_contact_form( $contact_form ) ) {
			return $result;
		}

		$posted_data  = $submission->get_posted_data();
		$posted_data  = is_array( $posted_data ) ? $posted_data : array();
		$mobile_field = deepwebstudio_contact_mobile_field_from_posted_data( $posted_data );
		if ( '' === $mobile_field ) {
			$mobile_field = 'mobile_number';
		}

		$mobile_raw  = isset( $posted_data[ $mobile_field ] ) ? (string) wp_unslash( $posted_data[ $mobile_field ] ) : '';
		$mobile      = trim( $mobile_raw );

		if ( '' === $mobile ) {
			$result->invalidate( $mobile_field, __( 'Mobile number is required.', 'deepwebstudio' ) );
			return $result;
		}

		$digits_only = preg_replace( '/\D+/', '', $mobile );
		if ( ! is_string( $digits_only ) || strlen( $digits_only ) < 10 || strlen( $digits_only ) > 15 ) {
			$result->invalidate( $mobile_field, __( 'Please enter a valid mobile number.', 'deepwebstudio' ) );
		}

		return $result;
	}
}

add_filter( 'wpcf7_validate', 'deepwebstudio_validate_contact_mobile_field', 10, 2 );

if ( ! function_exists( 'deepwebstudio_append_mobile_to_contact_mail' ) ) {
	/**
	 * Append submitted mobile number to outbound Contact Us CF7 mail bodies.
	 *
	 * @param array               $components   Mail components.
	 * @param WPCF7_ContactForm   $contact_form Contact form instance.
	 * @param array<string,mixed> $mail         Mail template data.
	 *
	 * @return array
	 */
	function deepwebstudio_append_mobile_to_contact_mail( $components, $contact_form, $mail ) {
		unset( $mail );

		if ( ! deepwebstudio_is_primary_contact_form( $contact_form ) ) {
			return $components;
		}

		if ( ! is_array( $components ) || ! isset( $components['body'] ) ) {
			return $components;
		}

		if ( ! class_exists( 'WPCF7_Submission' ) ) {
			return $components;
		}

		$submission = WPCF7_Submission::get_instance();
		if ( ! $submission ) {
			return $components;
		}

		$posted_data  = $submission->get_posted_data();
		$posted_data  = is_array( $posted_data ) ? $posted_data : array();
		$mobile_field = deepwebstudio_contact_mobile_field_from_posted_data( $posted_data );
		if ( '' === $mobile_field ) {
			return $components;
		}

		$mobile_raw  = isset( $posted_data[ $mobile_field ] ) ? (string) wp_unslash( $posted_data[ $mobile_field ] ) : '';
		$mobile      = trim( $mobile_raw );

		if ( '' === $mobile ) {
			return $components;
		}

		$components['body'] = rtrim( (string) $components['body'] ) . "\n\n" . sprintf( 'Mobile Number: %s', $mobile );

		return $components;
	}
}

add_filter( 'wpcf7_mail_components', 'deepwebstudio_append_mobile_to_contact_mail', 10, 3 );

if ( ! function_exists( 'deepwebstudio_ensure_product_page' ) ) {
	/**
	 * Ensure the Product page exists so /product/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_product_page() {
		if ( get_page_by_path( 'product', OBJECT, 'page' ) ) {
			return;
		}

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Product',
				'post_name'    => 'product',
				'post_content' => '',
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_ensure_product_page' );

if ( ! function_exists( 'deepwebstudio_ensure_faqs_page' ) ) {
	/**
	 * Ensure the FAQs page exists so /faqs/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_faqs_page() {
		if ( get_page_by_path( 'faqs', OBJECT, 'page' ) ) {
			return;
		}

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => "FAQ's",
				'post_name'    => 'faqs',
				'post_content' => '',
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_ensure_faqs_page' );

if ( ! function_exists( 'deepwebstudio_ensure_blog_page' ) ) {
	/**
	 * Ensure the Blog page exists so /blog/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_blog_page() {
		if ( get_page_by_path( 'blog', OBJECT, 'page' ) ) {
			return;
		}

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Blog',
				'post_name'    => 'blog',
				'post_content' => '',
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_ensure_blog_page' );

if ( ! function_exists( 'deepwebstudio_ensure_return_and_refund_policy_page' ) ) {
	/**
	 * Ensure the Return and Refund Policy page exists so /return-and-refund-policy/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_return_and_refund_policy_page() {
		if ( get_page_by_path( 'return-and-refund-policy', OBJECT, 'page' ) ) {
			return;
		}

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Return and Refund Policy',
				'post_name'    => 'return-and-refund-policy',
				'post_content' => '',
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_ensure_return_and_refund_policy_page' );

if ( ! function_exists( 'deepwebstudio_upsert_page_by_slug' ) ) {
	/**
	 * Create or update a page by slug and ensure it is published.
	 *
	 * @param string $slug  Page slug.
	 * @param string $title Page title.
	 *
	 * @return void
	 */
	function deepwebstudio_upsert_page_by_slug( $slug, $title ) {
		$slug  = sanitize_title( (string) $slug );
		$title = (string) $title;

		if ( '' === $slug || '' === trim( $title ) ) {
			return;
		}

		$page       = get_page_by_path( $slug, OBJECT, 'page' );
		$did_change = false;

		if ( $page instanceof WP_Post ) {
			$update_args = array(
				'ID' => (int) $page->ID,
			);

			if ( 'publish' !== $page->post_status ) {
				$update_args['post_status'] = 'publish';
			}

			if ( $title !== $page->post_title ) {
				$update_args['post_title'] = $title;
			}

			if ( $slug !== $page->post_name ) {
				$update_args['post_name'] = $slug;
			}

			if ( count( $update_args ) > 1 ) {
				$updated = wp_update_post( $update_args, true );
				$did_change = ! is_wp_error( $updated );
			}
		} else {
			$inserted = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => '',
				),
				true
			);
			$did_change = ! is_wp_error( $inserted );
		}

		if ( $did_change ) {
			flush_rewrite_rules( false );
		}
	}
}

if ( ! function_exists( 'deepwebstudio_ensure_privacy_policy_page' ) ) {
	/**
	 * Ensure the Privacy Policy page exists so /privacy-policy/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_privacy_policy_page() {
		deepwebstudio_upsert_page_by_slug( 'privacy-policy', 'Privacy Policy' );
	}
}

add_action( 'init', 'deepwebstudio_ensure_privacy_policy_page' );

if ( ! function_exists( 'deepwebstudio_ensure_terms_and_conditions_page' ) ) {
	/**
	 * Ensure the Terms and Conditions page exists so /terms-and-conditions/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_terms_and_conditions_page() {
		deepwebstudio_upsert_page_by_slug( 'terms-and-conditions', 'Terms and Conditions' );
	}
}

add_action( 'init', 'deepwebstudio_ensure_terms_and_conditions_page' );

if ( ! function_exists( 'deepwebstudio_ensure_shipping_policy_page' ) ) {
	/**
	 * Ensure the Shipping Policy page exists so /shipping-policy/ resolves.
	 *
	 * @return void
	 */
	function deepwebstudio_ensure_shipping_policy_page() {
		deepwebstudio_upsert_page_by_slug( 'shipping-policy', 'Shipping Policy' );
	}
}

add_action( 'init', 'deepwebstudio_ensure_shipping_policy_page' );

if ( ! function_exists( 'deepwebstudio_render_shop_products' ) ) {
	/**
	 * Fetch product objects for the shop UI.
	 *
	 * @return array
	 */
	function deepwebstudio_get_shop_products() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return array();
		}

		$products = array();

		if ( function_exists( 'wc_get_products' ) ) {
			$products = wc_get_products(
				array(
					'status'  => 'publish',
					'limit'   => -1,
					'orderby' => 'menu_order',
					'order'   => 'ASC',
					'return'  => 'objects',
				)
			);
		}

		if ( ! empty( $products ) ) {
			return $products;
		}

		if ( ! function_exists( 'wc_get_product' ) ) {
			return array();
		}

		$fallback_query = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
				'fields'         => 'ids',
			)
		);

		if ( empty( $fallback_query->posts ) ) {
			return array();
		}

		$fallback_products = array();
		foreach ( $fallback_query->posts as $product_id ) {
			$product = wc_get_product( $product_id );
			if ( $product ) {
				$fallback_products[] = $product;
			}
		}

		return $fallback_products;
	}

	/**
	 * Render shop products from WooCommerce in the existing shop-page layout.
	 *
	 * @return string
	 */
	function deepwebstudio_render_shop_products() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return '';
		}

		$products = deepwebstudio_get_shop_products();

		$product_type_terms = array();
		$category_terms     = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		ob_start();
		?>
		<section class="shop-products">
			<div class="shop-page__container shop-page__container--products">
					<div class="shop-products__layout">
						<aside class="shop-filters" aria-label="Product filters" data-shop-filters>
							<div class="shop-filter-search">
								<label class="shop-filter-search__label" for="shop-product-search">Search</label>
								<input
									id="shop-product-search"
									class="shop-filter-search__input"
									type="search"
									name="shop_product_search"
									placeholder="Search products"
									autocomplete="off"
									data-shop-search
								/>
							</div>

								<details class="shop-filter shop-filter--price" open>
									<summary>
										<span>Price</span>
										<span class="shop-filter__chevron" aria-hidden="true"></span>
								</summary>
								<div class="shop-filter__price" data-price-filter>
									<div class="shop-price-slider" data-price-slider>
										<div class="shop-price-slider__track">
											<div class="shop-price-slider__base" aria-hidden="true"></div>
											<div class="shop-price-slider__range" data-price-range aria-hidden="true"></div>
											<span class="shop-price-slider__thumb-label shop-price-slider__thumb-label--min" data-price-min-label aria-hidden="true">&#8377;0</span>
											<span class="shop-price-slider__thumb-label shop-price-slider__thumb-label--max" data-price-max-label aria-hidden="true">&#8377;0</span>
											<div class="shop-price-slider__inputs">
												<label class="screen-reader-text" for="shop-price-min">Minimum price</label>
												<input id="shop-price-min" type="range" data-price-min min="0" max="0" step="1" value="0" />
												<label class="screen-reader-text" for="shop-price-max">Maximum price</label>
												<input id="shop-price-max" type="range" data-price-max min="0" max="0" step="1" value="0" />
											</div>
										</div>
									</div>
								</div>
							</details>

							<details class="shop-filter">
								<summary>
									<span>Category</span>
									<span class="shop-filter__chevron" aria-hidden="true"></span>
							</summary>
							<ul class="shop-filter__list">
								<?php
								if ( ! empty( $category_terms ) && ! is_wp_error( $category_terms ) ) :
									foreach ( $category_terms as $category_term ) :
										?>
										<li><label><input type="checkbox" name="category" value="<?php echo esc_attr( $category_term->slug ); ?>" /><span><?php echo esc_html( $category_term->name ); ?></span></label></li>
										<?php
									endforeach;
								endif;
								?>
							</ul>
						</details>

							<details class="shop-filter">
							<summary>
								<span>Product Type</span>
								<span class="shop-filter__chevron" aria-hidden="true"></span>
							</summary>
							<ul class="shop-filter__list">
								<?php
								if ( ! empty( $products ) ) {
									foreach ( $products as $product ) {
										$category_ids = $product->get_category_ids();
										if ( empty( $category_ids ) ) {
											continue;
										}

										foreach ( $category_ids as $category_id ) {
											$term = get_term( $category_id, 'product_cat' );
											if ( ! $term || is_wp_error( $term ) ) {
												continue;
											}

											$product_type_terms[ $term->slug ] = $term->name;
										}
									}
								}

								foreach ( $product_type_terms as $type_slug => $type_name ) :
									?>
									<li><label><input type="checkbox" name="product_type" value="<?php echo esc_attr( $type_slug ); ?>" /><span><?php echo esc_html( $type_name ); ?></span></label></li>
								<?php endforeach; ?>
							</ul>
						</details>

								<details class="shop-filter">
								<summary>
									<span>Availability</span>
									<span class="shop-filter__chevron" aria-hidden="true"></span>
								</summary>
								<ul class="shop-filter__list">
									<li><label><input type="checkbox" name="availability" value="in-stock" /><span>In Stock</span></label></li>
									<li><label><input type="checkbox" name="availability" value="out-of-stock" /><span>Out of Stock</span></label></li>
								</ul>
							</details>
							<div class="shop-filters__actions">
								<button type="button" class="shop-filters__clear" data-shop-clear-filters>Clear Filters</button>
							</div>
						</aside>

					<div class="shop-products__content">
						<div class="shop-products__meta">
							<p class="shop-products__count"><?php echo esc_html( sprintf( 'Showing %d products', count( $products ) ) ); ?></p>
							<label class="shop-products__sort">
								<span>Sort by</span>
								<select name="shop_sort">
									<option value="featured">Featured</option>
									<option value="price-low-high">Price: Low to High</option>
									<option value="price-high-low">Price: High to Low</option>
									<option value="latest">Latest</option>
								</select>
							</label>
						</div>

						<div class="shop-products__grid" data-shop-grid>
							<?php
								if ( ! empty( $products ) ) :
									foreach ( $products as $product ) :
										$price_value       = (float) wc_get_price_to_display( $product );
										$product_id        = (int) $product->get_id();
										$product_url       = get_permalink( $product_id );
										$product_created   = $product->get_date_created();
										$product_created_ts = $product_created ? (int) $product_created->getTimestamp() : 0;
										$stock_status      = $product->get_stock_status();
										$availability_slug = ( 'instock' === $stock_status ) ? 'in-stock' : 'out-of-stock';
										$rating_count      = (int) $product->get_rating_count();
										$average_rating    = (float) $product->get_average_rating();
										$rating_html       = ( $rating_count > 0 && $average_rating > 0 ) ? wc_get_rating_html( $average_rating, $rating_count ) : '';
									$categories        = $product->get_category_ids();
									$product_type      = 'uncategorized';
									$category_slugs    = array();

									if ( ! empty( $categories ) ) {
										foreach ( $categories as $index => $category_id ) {
											$category_term = get_term( $category_id, 'product_cat' );
											if ( ! $category_term || is_wp_error( $category_term ) ) {
												continue;
											}

											$category_slugs[] = $category_term->slug;

											if ( 0 === $index ) {
												$product_type = $category_term->slug;
											}
										}
									}
									?>
											<article class="shop-product" data-product-url="<?php echo esc_url( $product_url ); ?>" data-product-id="<?php echo esc_attr( (string) $product_id ); ?>" data-product-name="<?php echo esc_attr( (string) $product->get_name() ); ?>" data-created-at="<?php echo esc_attr( (string) $product_created_ts ); ?>" data-price="<?php echo esc_attr( (string) $price_value ); ?>" data-product-type="<?php echo esc_attr( $product_type ); ?>" data-category="<?php echo esc_attr( implode( ',', array_unique( $category_slugs ) ) ); ?>" data-availability="<?php echo esc_attr( $availability_slug ); ?>">
										<div class="shop-product__media">
											<a class="shop-product__media-link" href="<?php echo esc_url( $product_url ); ?>">
												<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											</a>
										</div>
										<h2 class="shop-product__title">
											<a class="shop-product__title-link" href="<?php echo esc_url( $product_url ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
										</h2>
										<div class="shop-product__rating<?php echo empty( $rating_html ) ? ' is-empty' : ''; ?>"><?php echo ! empty( $rating_html ) ? wp_kses_post( $rating_html ) : ''; ?></div>
										<p class="shop-product__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
										<div class="shop-product__actions">
											<button class="shop-product__button" type="button"><span>Buy</span></button>
										</div>
									</article>
									<?php
								endforeach;
							endif;
							?>
						</div>
						<p class="shop-products__empty" data-shop-empty <?php echo empty( $products ) ? '' : 'hidden'; ?>>No products match your selected filters.</p>
					</div>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}
}

if ( ! function_exists( 'deepwebstudio_get_top_seller_products' ) ) {
	/**
	 * Fetch top-selling products for the homepage carousel.
	 *
	 * @param int $limit Number of products to return.
	 *
	 * @return array
	 */
	function deepwebstudio_get_top_seller_products( $limit = 8 ) {
		if ( ! function_exists( 'deepwebstudio_get_shop_products' ) ) {
			return array();
		}

		$limit    = max( 1, (int) $limit );
		$products = deepwebstudio_get_shop_products();

		if ( empty( $products ) ) {
			return array();
		}

		usort(
			$products,
			static function ( $product_a, $product_b ) {
				if ( ! ( $product_a instanceof WC_Product ) || ! ( $product_b instanceof WC_Product ) ) {
					return 0;
				}

				$sales_a = (int) $product_a->get_total_sales();
				$sales_b = (int) $product_b->get_total_sales();

				if ( $sales_a !== $sales_b ) {
					return $sales_b <=> $sales_a;
				}

				$date_a = $product_a->get_date_created();
				$date_b = $product_b->get_date_created();
				$time_a = $date_a ? (int) $date_a->getTimestamp() : 0;
				$time_b = $date_b ? (int) $date_b->getTimestamp() : 0;

				return $time_b <=> $time_a;
			}
		);

		return array_slice( $products, 0, $limit );
	}
}

if ( ! function_exists( 'deepwebstudio_render_top_sellers' ) ) {
	/**
	 * Render homepage top-sellers carousel from WooCommerce product data.
	 *
	 * @return string
	 */
	function deepwebstudio_render_top_sellers() {
		if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product' ) ) {
			return '';
		}

		$products = deepwebstudio_get_top_seller_products( 8 );

		ob_start();
		?>
		<section class="top-sellers" data-top-sellers-carousel aria-labelledby="top-sellers-title">
			<div class="top-sellers__container">
				<div class="top-sellers__header">
					<h2 id="top-sellers-title" class="top-sellers__title"><?php esc_html_e( 'Top Sellers', 'deepwebstudio' ); ?></h2>
				</div>

				<div class="top-sellers__controls">
					<button class="top-sellers__arrow top-sellers__arrow--prev" type="button" aria-label="<?php esc_attr_e( 'Previous products', 'deepwebstudio' ); ?>">
						<span aria-hidden="true">&larr;</span>
					</button>
					<button class="top-sellers__arrow top-sellers__arrow--next" type="button" aria-label="<?php esc_attr_e( 'Next products', 'deepwebstudio' ); ?>">
						<span aria-hidden="true">&rarr;</span>
					</button>
				</div>

				<div class="top-sellers__track-wrap">
					<div class="top-sellers__track" tabindex="0">
						<?php
						if ( ! empty( $products ) ) :
							foreach ( $products as $product ) :
								if ( ! ( $product instanceof WC_Product ) ) {
									continue;
								}

								$product_id       = $product->get_id();
								$product_url      = get_permalink( $product_id );
								$product_slug     = $product->get_slug();
								$product_name     = $product->get_name();
								$product_price    = $product->get_price_html();
								$primary_image_id = $product->get_image_id();
								$gallery_ids      = $product->get_gallery_image_ids();
								$hover_image_id   = 0;
								$rating_average   = (float) $product->get_average_rating();
								$rating_count     = (int) $product->get_rating_count();
								$rating_value     = number_format_i18n( $rating_average, 1 );

								if ( ! is_string( $product_url ) || '' === $product_url ) {
									$product_url = home_url( '/product/' );
								}

								if ( ! empty( $gallery_ids ) ) {
									foreach ( $gallery_ids as $gallery_image_id ) {
										if ( (int) $gallery_image_id !== (int) $primary_image_id ) {
											$hover_image_id = (int) $gallery_image_id;
											break;
										}
									}
								}

								$primary_image_url = $primary_image_id ? wp_get_attachment_image_url( $primary_image_id, 'woocommerce_single' ) : '';
								$hover_image_url   = $hover_image_id ? wp_get_attachment_image_url( $hover_image_id, 'woocommerce_single' ) : '';

								if ( ! $primary_image_url ) {
									$primary_image_url = wc_placeholder_img_src();
								}

								if ( ! $hover_image_url ) {
									$hover_image_url = $primary_image_url;
								}
								?>
								<article class="top-sellers__card" data-product-url="<?php echo esc_url( $product_url ); ?>" data-product-slug="<?php echo esc_attr( $product_slug ); ?>" data-product-id="<?php echo esc_attr( (string) $product_id ); ?>">
									<div class="top-sellers__media">
										<img class="top-sellers__image top-sellers__image--primary" src="<?php echo esc_url( $primary_image_url ); ?>" alt="<?php echo esc_attr( $product_name ); ?>" loading="lazy" />
										<img class="top-sellers__image top-sellers__image--hover" src="<?php echo esc_url( $hover_image_url ); ?>" alt="<?php echo esc_attr( sprintf( '%s alternate view', $product_name ) ); ?>" loading="lazy" />
									</div>
									<div class="top-sellers__content">
										<h3 class="top-sellers__product-title"><?php echo esc_html( $product_name ); ?></h3>
										<?php if ( $rating_count > 0 ) : ?>
											<p class="top-sellers__rating" aria-label="<?php echo esc_attr( sprintf( 'Rated %s out of 5', $rating_value ) ); ?>"><?php echo esc_html( sprintf( '%s / 5', $rating_value ) ); ?></p>
										<?php else : ?>
											<p class="top-sellers__rating"><?php esc_html_e( 'New', 'deepwebstudio' ); ?></p>
										<?php endif; ?>
										<p class="top-sellers__price"><?php echo wp_kses_post( $product_price ); ?></p>
										<a class="top-sellers__cart" href="<?php echo esc_url( $product_url ); ?>"><?php esc_html_e( 'Buy Now', 'deepwebstudio' ); ?></a>
									
									</div>
								</article>
								<?php
							endforeach;
						else :
							?>
							<p class="top-sellers__empty"><?php esc_html_e( 'No products found.', 'deepwebstudio' ); ?></p>
							<?php
						endif;
						?>
					</div>
				</div>
			</div>
		</section>
		<?php

		$markup = ob_get_clean();
		$markup = preg_replace( '/>\s+</', '><', $markup );
		$markup = preg_replace( '/<p>(?:\s|&nbsp;)*<\/p>/', '', $markup );

		return is_string( $markup ) ? $markup : '';
	}
}

if ( ! function_exists( 'deepwebstudio_get_shop_page_url' ) ) {
	/**
	 * Resolve the storefront Shop page URL.
	 *
	 * @return string
	 */
	function deepwebstudio_get_shop_page_url() {
		$shop_url = home_url( '/shop/' );

		if ( function_exists( 'wc_get_page_permalink' ) ) {
			$wc_shop_url = wc_get_page_permalink( 'shop' );
			if ( is_string( $wc_shop_url ) && '' !== trim( $wc_shop_url ) ) {
				$shop_url = $wc_shop_url;
			}
		}

		return (string) $shop_url;
	}
}

if ( ! function_exists( 'deepwebstudio_render_contact_bestsellers' ) ) {
	/**
	 * Render contact-page bestsellers from WooCommerce products.
	 *
	 * @return string
	 */
	function deepwebstudio_render_contact_bestsellers() {
		$shop_url = deepwebstudio_get_shop_page_url();

		if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product' ) ) {
			return sprintf(
				'<div class="story-bestsellers__action"><a class="story-bestsellers__view-all" href="%1$s">%2$s</a></div>',
				esc_url( $shop_url ),
				esc_html__( 'View All', 'deepwebstudio' )
			);
		}

		$products = deepwebstudio_get_top_seller_products( 4 );

		ob_start();
		?>
		<div class="story-bestsellers__grid">
			<?php
			if ( ! empty( $products ) ) :
				foreach ( $products as $product ) :
					if ( ! ( $product instanceof WC_Product ) ) {
						continue;
					}

					$product_url = get_permalink( $product->get_id() );
					if ( ! is_string( $product_url ) || '' === trim( $product_url ) ) {
						$product_url = $shop_url;
					}

					$product_name = $product->get_name();
					$product_image = $product->get_image(
						'woocommerce_thumbnail',
						array(
							'loading' => 'lazy',
						)
					);

					if ( ! is_string( $product_image ) || '' === trim( $product_image ) ) {
						$placeholder_image = function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src() : '';
						$product_image     = '' !== $placeholder_image ? sprintf(
							'<img src="%1$s" alt="%2$s" loading="lazy" />',
							esc_url( $placeholder_image ),
							esc_attr( $product_name )
						) : '';
					}

					$current_price_amount = (float) wc_get_price_to_display( $product );
					$regular_price_raw    = $product->get_regular_price();
					$regular_price_amount = is_numeric( $regular_price_raw ) ? (float) wc_get_price_to_display(
						$product,
						array(
							'price' => (float) $regular_price_raw,
						)
					) : 0;

					$current_price = wp_strip_all_tags( wc_price( $current_price_amount ) );
					$regular_price = $regular_price_amount > 0 ? wp_strip_all_tags( wc_price( $regular_price_amount ) ) : '';

					$price_markup = sprintf(
						'<span>%s</span>',
						esc_html( $current_price )
					);

					$badge_text = '';
					if ( $product->is_on_sale() && $regular_price_amount > $current_price_amount && '' !== $regular_price ) {
						$price_markup = sprintf(
							'<span>%1$s</span> <s>%2$s</s>',
							esc_html( $current_price ),
							esc_html( $regular_price )
						);

						$saved_amount = wp_strip_all_tags( wc_price( $regular_price_amount - $current_price_amount ) );
						$badge_text   = sprintf(
							/* translators: %s: discount amount. */
							__( 'Save %s', 'deepwebstudio' ),
							$saved_amount
						);
					}

					$rating_count = (int) $product->get_rating_count();
					$rating_value = number_format_i18n( (float) $product->get_average_rating(), 1 );
					?>
					<article class="story-bestsellers__card" data-product-url="<?php echo esc_url( $product_url ); ?>">
						<div class="story-bestsellers__media">
							<?php if ( '' !== $badge_text ) : ?>
								<span class="story-bestsellers__badge"><?php echo esc_html( $badge_text ); ?></span>
							<?php endif; ?>
							<?php echo wp_kses_post( $product_image ); ?>
						</div>
						<h3 class="story-bestsellers__name"><?php echo esc_html( $product_name ); ?></h3>
						<p class="story-bestsellers__price"><?php echo wp_kses_post( $price_markup ); ?></p>
						<?php if ( $rating_count > 0 ) : ?>
							<p class="story-bestsellers__rating" aria-label="<?php echo esc_attr( sprintf( 'Rated %s out of 5', $rating_value ) ); ?>">
								&#9733;&#9733;&#9733;&#9733;&#9733; <span>(<?php echo esc_html( $rating_value ); ?>)</span>
							</p>
						<?php else : ?>
							<p class="story-bestsellers__rating"><?php esc_html_e( 'New', 'deepwebstudio' ); ?></p>
						<?php endif; ?>
					</article>
					<?php
				endforeach;
			else :
				?>
				<p class="story-bestsellers__rating"><?php esc_html_e( 'No products found.', 'deepwebstudio' ); ?></p>
			<?php endif; ?>
		</div>

		<div class="story-bestsellers__action">
			<a class="story-bestsellers__view-all" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'View All', 'deepwebstudio' ); ?></a>
		</div>
		<?php
		$markup = ob_get_clean();
		$markup = preg_replace( '/>\s+</', '><', $markup );
		$markup = preg_replace( '/<p>(?:\s|&nbsp;)*<\/p>/', '', $markup );

		return is_string( $markup ) ? $markup : '';
	}
}

if ( ! function_exists( 'deepwebstudio_render_customer_testimonials' ) ) {
	/**
	 * Render customer testimonials from what_our_customers_are_saying.txt.
	 *
	 * @return string
	 */
	function deepwebstudio_render_customer_testimonials() {
		$file_path = get_theme_file_path( 'what_our_customers_are_saying.txt' );

		if ( ! file_exists( $file_path ) ) {
			return '';
		}

		$raw_content = file_get_contents( $file_path );

		if ( ! is_string( $raw_content ) || '' === trim( $raw_content ) ) {
			return '';
		}

		$normalized = str_replace( array( "\r\n", "\r" ), "\n", $raw_content );
		$normalized = str_replace(
			array(
				"\xE2\x80\x9C",
				"\xE2\x80\x9D",
				"\xE2\x80\x99",
				"\xE2\x80\x94",
				"\xE2\x80\x93",
			),
			array( '"', '"', "'", '-', '-' ),
			$normalized
		);
		$normalized = str_replace( array( '“', '”', '’', '—', '–' ), array( '"', '"', "'", '-', '-' ), $normalized );
		$normalized = preg_replace( '/[ \t]+/', ' ', $normalized );
		$normalized = preg_replace( '/\n{2,}/', "\n", $normalized );
		$normalized = trim( (string) $normalized );

		if ( '' === $normalized ) {
			return '';
		}

		$lines = array_values(
			array_filter(
				array_map( 'trim', explode( "\n", $normalized ) ),
				static function ( $line ) {
					return '' !== $line;
				}
			)
		);

		if ( empty( $lines ) ) {
			return '';
		}

		$title = 'What Our Customers Are Saying';
		if ( false !== stripos( $lines[0], 'what our customers' ) ) {
			$title = $lines[0];
			array_shift( $lines );
		}

		$body_text       = trim( implode( "\n", $lines ) );
		$quotes_boundary = strpos( $body_text, '"' );
		$intro_text      = $body_text;
		$quotes_text     = '';

		if ( false !== $quotes_boundary ) {
			$intro_text  = trim( substr( $body_text, 0, $quotes_boundary ) );
			$quotes_text = trim( substr( $body_text, $quotes_boundary ) );
		}

		$intro_text = preg_replace( '/\s*\n\s*/', ' ', (string) $intro_text );
		$quotes_text = preg_replace( '/\s*\n\s*/', ' ', (string) $quotes_text );

		$testimonials = array();
		if ( '' !== $quotes_text ) {
			preg_match_all( '/"([^"]+)"\s*-\s*([^,]+)\s*,\s*([^"]+?)(?=\s*"|$)/', $quotes_text, $matches, PREG_SET_ORDER );
			if ( ! empty( $matches ) ) {
				foreach ( $matches as $match ) {
					$quote    = isset( $match[1] ) ? trim( (string) $match[1] ) : '';
					$name     = isset( $match[2] ) ? trim( (string) $match[2] ) : '';
// 					$relation = isset( $match[3] ) ? trim( (string) $match[3] ) : '';

					if ( '' === $quote || '' === $name ) {
						continue;
					}

					$testimonials[] = array(
						'quote'    => $quote,
						'name'     => $name,
// 						'relation' => $relation,
					);
				}
			}
		}

		ob_start();
		?>
		<section class="customer-testimonials" aria-labelledby="customer-testimonials-title">
			<div class="customer-testimonials__container">
				<div class="customer-testimonials__header">
					<p class="customer-testimonials__eyebrow"><?php esc_html_e( 'Testimonials', 'deepwebstudio' ); ?></p>
					<h2 id="customer-testimonials-title" class="customer-testimonials__title"><?php echo esc_html( strtoupper( $title ) ); ?></h2>
					<?php if ( '' !== $intro_text ) : ?>
						<p class="customer-testimonials__intro"><?php echo esc_html( $intro_text ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $testimonials ) ) : ?>
					<div class="customer-testimonials__grid">
						<?php foreach ( $testimonials as $testimonial ) : ?>
							<?php
							$initials = '';
							$name_parts = preg_split( '/\s+/', (string) $testimonial['name'] );
							if ( is_array( $name_parts ) ) {
								foreach ( $name_parts as $name_part ) {
									$name_part = trim( (string) $name_part );
									if ( '' === $name_part ) {
										continue;
									}

									$initials .= strtoupper( substr( $name_part, 0, 1 ) );
									if ( strlen( $initials ) >= 2 ) {
										break;
									}
								}
							}

							if ( '' === $initials ) {
								$initials = 'MS';
							}
							?>
							<article class="customer-testimonials__card">
								<div class="customer-testimonials__meta">
									<span class="customer-testimonials__avatar" aria-hidden="true"><?php echo esc_html( $initials ); ?></span>
									<div class="customer-testimonials__identity">
										<h3 class="customer-testimonials__name"><?php echo esc_html( $testimonial['name'] ); ?></h3>
										
									</div>
								</div>
								<p class="customer-testimonials__stars" aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'deepwebstudio' ); ?>">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
								<p class="customer-testimonials__quote">&ldquo;<?php echo esc_html( $testimonial['quote'] ); ?>&rdquo;</p>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php

		$markup = ob_get_clean();
		$markup = preg_replace( '/>\s+</', '><', $markup );
		$markup = preg_replace( '/<p>(?:\s|&nbsp;)*<\/p>/', '', $markup );

		return is_string( $markup ) ? $markup : '';
	}
}

if ( ! function_exists( 'deepwebstudio_render_blog_posts' ) ) {
	/**
	 * Render latest WordPress blog posts in a dynamic grid.
	 *
	 * @return string
	 */
	function deepwebstudio_render_blog_posts() {
		$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

		$posts_query = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 9,
				'paged'               => $paged,
				'ignore_sticky_posts' => false,
			)
		);

		ob_start();
		?>
		<section class="blog-posts" aria-label="<?php esc_attr_e( 'Latest articles', 'deepwebstudio' ); ?>">
			<div class="blog-page__container">
				<?php if ( $posts_query->have_posts() ) : ?>
					<div class="blog-posts__grid">
						<?php
						while ( $posts_query->have_posts() ) :
							$posts_query->the_post();
							?>
							<article class="blog-post-card">
								<a class="blog-post-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
									<?php else : ?>
										<span class="blog-post-card__media-placeholder" aria-hidden="true"></span>
									<?php endif; ?>
								</a>
								<div class="blog-post-card__content">
									<p class="blog-post-card__meta"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></p>
									<h2 class="blog-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p class="blog-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?></p>
									<a class="blog-post-card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'deepwebstudio' ); ?></a>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
				<?php else : ?>
					<p class="blog-posts__empty"><?php esc_html_e( 'No blog posts found yet.', 'deepwebstudio' ); ?></p>
				<?php endif; ?>

				<?php
				if ( $posts_query->max_num_pages > 1 ) :
					$pagination = paginate_links(
						array(
							'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
							'format'    => '?paged=%#%',
							'current'   => $paged,
							'total'     => (int) $posts_query->max_num_pages,
							'type'      => 'list',
							'prev_text' => __( 'Previous', 'deepwebstudio' ),
							'next_text' => __( 'Next', 'deepwebstudio' ),
						)
					);
					?>
					<nav class="blog-posts__pagination" aria-label="<?php esc_attr_e( 'Blog pagination', 'deepwebstudio' ); ?>">
						<?php echo wp_kses_post( $pagination ); ?>
					</nav>
				<?php endif; ?>
			</div>
		</section>
		<?php

		wp_reset_postdata();

		$markup = ob_get_clean();
		$markup = preg_replace( '/>\s+</', '><', $markup );
		$markup = preg_replace( '/<p>(?:\s|&nbsp;)*<\/p>/', '', $markup );

		return is_string( $markup ) ? $markup : '';
	}
}

if ( ! function_exists( 'deepwebstudio_get_single_post_sidebar_meta_key' ) ) {
	/**
	 * Return the post meta key that stores the linked sidebar product ID.
	 *
	 * @return string
	 */
	function deepwebstudio_get_single_post_sidebar_meta_key() {
		return '_deepwebstudio_linked_product_id';
	}
}

if ( ! function_exists( 'deepwebstudio_can_manage_single_post_sidebar_meta' ) ) {
	/**
	 * Check whether the current user can manage sidebar product linkage metadata.
	 *
	 * @param bool   $allowed  Whether the user can add the post meta.
	 * @param string $meta_key Meta key.
	 * @param int    $post_id  Post ID.
	 * @param int    $user_id  User ID.
	 * @param string $cap      Capability name.
	 * @param array  $caps     Primitive capabilities.
	 *
	 * @return bool
	 */
	function deepwebstudio_can_manage_single_post_sidebar_meta( $allowed = false, $meta_key = '', $post_id = 0, $user_id = 0, $cap = '', $caps = array() ) {
		$post_id = (int) $post_id;

		if ( $post_id > 0 ) {
			return current_user_can( 'edit_post', $post_id );
		}

		return current_user_can( 'edit_posts' );
	}
}

if ( ! function_exists( 'deepwebstudio_register_single_post_sidebar_meta' ) ) {
	/**
	 * Register sidebar product linkage metadata for posts.
	 *
	 * @return void
	 */
	function deepwebstudio_register_single_post_sidebar_meta() {
		register_post_meta(
			'post',
			deepwebstudio_get_single_post_sidebar_meta_key(),
			array(
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => 'deepwebstudio_can_manage_single_post_sidebar_meta',
			)
		);
	}
}

add_action( 'init', 'deepwebstudio_register_single_post_sidebar_meta' );

if ( ! function_exists( 'deepwebstudio_register_single_post_sidebar_meta_box' ) ) {
	/**
	 * Register the post editor meta box used to link a sidebar product.
	 *
	 * @return void
	 */
	function deepwebstudio_register_single_post_sidebar_meta_box() {
		add_meta_box(
			'deepwebstudio_single_post_sidebar_product',
			__( 'Sidebar Product', 'deepwebstudio' ),
			'deepwebstudio_render_single_post_sidebar_meta_box',
			'post',
			'side',
			'default'
		);
	}
}

add_action( 'add_meta_boxes_post', 'deepwebstudio_register_single_post_sidebar_meta_box' );

if ( ! function_exists( 'deepwebstudio_render_single_post_sidebar_meta_box' ) ) {
	/**
	 * Render controls for selecting a WooCommerce product for single-post sidebar.
	 *
	 * @param WP_Post $post Current post object.
	 *
	 * @return void
	 */
	function deepwebstudio_render_single_post_sidebar_meta_box( $post ) {
		$selected_product_id = (int) get_post_meta( $post->ID, deepwebstudio_get_single_post_sidebar_meta_key(), true );

		wp_nonce_field( 'deepwebstudio_single_post_sidebar_meta', 'deepwebstudio_single_post_sidebar_nonce' );

		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_products' ) || ! function_exists( 'wc_get_product' ) ) {
			echo '<p>' . esc_html__( 'WooCommerce is not active. Sidebar product will fallback automatically when WooCommerce becomes available.', 'deepwebstudio' ) . '</p>';
			return;
		}

		$product_ids = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => -1,
				'orderby' => 'title',
				'order'   => 'ASC',
				'return'  => 'ids',
			)
		);
		?>
		<p>
			<label for="deepwebstudio_linked_product_id"><?php esc_html_e( 'Choose product for this post sidebar:', 'deepwebstudio' ); ?></label>
		</p>
		<select id="deepwebstudio_linked_product_id" name="deepwebstudio_linked_product_id" class="widefat">
			<option value="0"><?php esc_html_e( 'Use random in-stock product', 'deepwebstudio' ); ?></option>
			<?php
			if ( ! empty( $product_ids ) ) :
				foreach ( $product_ids as $product_id ) :
					$product = wc_get_product( (int) $product_id );

					if ( ! $product ) {
						continue;
					}
					?>
					<option value="<?php echo esc_attr( (string) $product->get_id() ); ?>" <?php selected( $selected_product_id, (int) $product->get_id() ); ?>>
						<?php echo esc_html( $product->get_name() ); ?>
					</option>
					<?php
				endforeach;
			endif;
			?>
		</select>
		<p class="description">
			<?php esc_html_e( 'If the selected product is unavailable or out of stock, an in-stock product is chosen automatically.', 'deepwebstudio' ); ?>
		</p>
		<?php
	}
}

if ( ! function_exists( 'deepwebstudio_save_single_post_sidebar_meta' ) ) {
	/**
	 * Save sidebar product linkage metadata when a blog post is saved.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return void
	 */
	function deepwebstudio_save_single_post_sidebar_meta( $post_id ) {
		if ( ! isset( $_POST['deepwebstudio_single_post_sidebar_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( (string) $_POST['deepwebstudio_single_post_sidebar_nonce'] ) );

		if ( ! wp_verify_nonce( $nonce, 'deepwebstudio_single_post_sidebar_meta' ) ) {
			return;
		}

		if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( ! isset( $_POST['deepwebstudio_linked_product_id'] ) ) {
			return;
		}

		$linked_product_id = absint( wp_unslash( $_POST['deepwebstudio_linked_product_id'] ) );
		$meta_key          = deepwebstudio_get_single_post_sidebar_meta_key();

		if ( $linked_product_id > 0 ) {
			update_post_meta( $post_id, $meta_key, $linked_product_id );
			return;
		}

		delete_post_meta( $post_id, $meta_key );
	}
}

add_action( 'save_post_post', 'deepwebstudio_save_single_post_sidebar_meta' );

if ( ! function_exists( 'deepwebstudio_get_featured_sidebar_post' ) ) {
	/**
	 * Get the most recent published post excluding the current post.
	 *
	 * @param int $current_post_id Current single post ID.
	 *
	 * @return WP_Post|null
	 */
	function deepwebstudio_get_featured_sidebar_post( $current_post_id ) {
		$current_post_id = max( 0, (int) $current_post_id );

		$featured_query = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 1,
				'post__not_in'        => $current_post_id > 0 ? array( $current_post_id ) : array(),
				'orderby'             => 'date',
				'order'               => 'DESC',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);

		if ( empty( $featured_query->posts ) || ! isset( $featured_query->posts[0] ) ) {
			return null;
		}

		$featured_post = $featured_query->posts[0];

		return $featured_post instanceof WP_Post ? $featured_post : null;
	}
}

if ( ! function_exists( 'deepwebstudio_get_sidebar_product_for_post' ) ) {
	/**
	 * Resolve sidebar product for the current post with linked-first fallback logic.
	 *
	 * @param int $post_id Current post ID.
	 *
	 * @return WC_Product|null
	 */
	function deepwebstudio_get_sidebar_product_for_post( $post_id ) {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
			return null;
		}

		$post_id          = max( 0, (int) $post_id );
		$linked_product_id = $post_id > 0 ? (int) get_post_meta( $post_id, deepwebstudio_get_single_post_sidebar_meta_key(), true ) : 0;

		if ( $linked_product_id > 0 ) {
			$linked_product = wc_get_product( $linked_product_id );

			if (
				$linked_product &&
				'publish' === get_post_status( $linked_product->get_id() ) &&
				method_exists( $linked_product, 'is_in_stock' ) &&
				$linked_product->is_in_stock()
			) {
				return $linked_product;
			}
		}

		if ( ! function_exists( 'wc_get_products' ) ) {
			return null;
		}

		$fallback_products = wc_get_products(
			array(
				'status'       => 'publish',
				'limit'        => 1,
				'orderby'      => 'rand',
				'stock_status' => array( 'instock' ),
				'return'       => 'objects',
			)
		);

		if ( empty( $fallback_products ) ) {
			return null;
		}

		$fallback_product = reset( $fallback_products );

		return is_object( $fallback_product ) ? $fallback_product : null;
	}
}

if ( ! function_exists( 'deepwebstudio_render_single_post_sidebar' ) ) {
	/**
	 * Render the single-post right sidebar with featured post and related product.
	 *
	 * @return string
	 */
	function deepwebstudio_render_single_post_sidebar() {
		if ( ! is_singular( 'post' ) ) {
			return '';
		}

		$current_post_id = (int) get_queried_object_id();
		if ( $current_post_id <= 0 ) {
			$current_post = get_post();

			if ( $current_post instanceof WP_Post ) {
				$current_post_id = (int) $current_post->ID;
			}
		}

		if ( $current_post_id <= 0 ) {
			return '';
		}

		$featured_post   = deepwebstudio_get_featured_sidebar_post( $current_post_id );
		$sidebar_product = deepwebstudio_get_sidebar_product_for_post( $current_post_id );

		if ( ! ( $featured_post instanceof WP_Post ) && ! is_object( $sidebar_product ) ) {
			return '';
		}

		ob_start();
		?>
		<aside class="single-post-sidebar" aria-label="<?php esc_attr_e( 'Post sidebar', 'deepwebstudio' ); ?>">
			<?php if ( $featured_post instanceof WP_Post ) : ?>
				<?php
				$featured_post_id       = (int) $featured_post->ID;
				$featured_post_url      = get_permalink( $featured_post_id );
				$featured_post_title    = get_the_title( $featured_post_id );
				$featured_post_date     = get_the_date( 'M j, Y', $featured_post_id );
				$featured_post_excerpt  = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $featured_post_id ) ), 18, '...' );
				$featured_post_has_image = has_post_thumbnail( $featured_post_id );
				?>
				<section class="single-post-sidebar__section single-post-sidebar__section--featured" aria-label="<?php esc_attr_e( 'Featured post', 'deepwebstudio' ); ?>">
					<h2 class="single-post-sidebar__title"><?php esc_html_e( 'Featured Post', 'deepwebstudio' ); ?></h2>
					<article class="single-post-sidebar__post">
						<a class="single-post-sidebar__media" href="<?php echo esc_url( (string) $featured_post_url ); ?>" aria-label="<?php echo esc_attr( $featured_post_title ); ?>">
							<?php if ( $featured_post_has_image ) : ?>
								<?php echo wp_kses_post( get_the_post_thumbnail( $featured_post_id, 'medium_large', array( 'loading' => 'lazy' ) ) ); ?>
							<?php else : ?>
								<span class="single-post-sidebar__media-placeholder" aria-hidden="true"></span>
							<?php endif; ?>
						</a>
						<div class="single-post-sidebar__card-content">
							<p class="single-post-sidebar__meta"><?php echo esc_html( $featured_post_date ); ?></p>
							<h3 class="single-post-sidebar__card-title">
								<a href="<?php echo esc_url( (string) $featured_post_url ); ?>"><?php echo esc_html( $featured_post_title ); ?></a>
							</h3>
							<?php if ( '' !== $featured_post_excerpt ) : ?>
								<p class="single-post-sidebar__excerpt"><?php echo esc_html( $featured_post_excerpt ); ?></p>
							<?php endif; ?>
							<a class="single-post-sidebar__link" href="<?php echo esc_url( (string) $featured_post_url ); ?>"><?php esc_html_e( 'Read More', 'deepwebstudio' ); ?></a>
						</div>
					</article>
				</section>
			<?php endif; ?>

			<?php if ( is_object( $sidebar_product ) && method_exists( $sidebar_product, 'get_id' ) ) : ?>
				<?php
				$product_id          = (int) $sidebar_product->get_id();
				$product_url         = get_permalink( $product_id );
				$product_name        = method_exists( $sidebar_product, 'get_name' ) ? (string) $sidebar_product->get_name() : '';
				$product_price_html  = method_exists( $sidebar_product, 'get_price_html' ) ? (string) $sidebar_product->get_price_html() : '';
				$product_image_markup = method_exists( $sidebar_product, 'get_image' ) ? (string) $sidebar_product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ) : '';

				if ( '' === trim( $product_image_markup ) && function_exists( 'wc_placeholder_img_src' ) ) {
					$product_image_markup = sprintf(
						'<img src="%1$s" alt="%2$s" loading="lazy" />',
						esc_url( wc_placeholder_img_src() ),
						esc_attr( $product_name )
					);
				}
				?>
				<section class="single-post-sidebar__section single-post-sidebar__section--product" aria-label="<?php esc_attr_e( 'Related product', 'deepwebstudio' ); ?>">
					<h2 class="single-post-sidebar__title"><?php esc_html_e( 'Related Product', 'deepwebstudio' ); ?></h2>
					<article class="single-post-sidebar__product">
						<a class="single-post-sidebar__media single-post-sidebar__media--product" href="<?php echo esc_url( (string) $product_url ); ?>" aria-label="<?php echo esc_attr( $product_name ); ?>">
							<?php echo wp_kses_post( $product_image_markup ); ?>
						</a>
						<div class="single-post-sidebar__card-content">
							<h3 class="single-post-sidebar__card-title">
								<a href="<?php echo esc_url( (string) $product_url ); ?>"><?php echo esc_html( $product_name ); ?></a>
							</h3>
							<?php if ( '' !== trim( $product_price_html ) ) : ?>
								<p class="single-post-sidebar__price"><?php echo wp_kses_post( $product_price_html ); ?></p>
							<?php endif; ?>
							<a class="single-post-sidebar__link" href="<?php echo esc_url( (string) $product_url ); ?>"><?php esc_html_e( 'View Product', 'deepwebstudio' ); ?></a>
						</div>
					</article>
				</section>
			<?php endif; ?>
		</aside>
		<?php

		$markup = ob_get_clean();
		$markup = preg_replace( '/>\s+</', '><', $markup );
		$markup = preg_replace( '/<p>(?:\s|&nbsp;)*<\/p>/', '', $markup );

		return is_string( $markup ) ? $markup : '';
	}
}

if ( ! function_exists( 'deepwebstudio_render_slider1_cta' ) ) {
	/**
	 * Render slider-1 CTA with a dynamic permalink to the Moringa product.
	 *
	 * @return string
	 */
	function deepwebstudio_render_slider1_cta() {
		$fallback_url = home_url( '/product/moringa-blend-2/' );
		$product_post = get_page_by_path( 'moringa-blend-2', OBJECT, 'product' );
		$product_url  = $fallback_url;

		if ( $product_post instanceof WP_Post && 'publish' === $product_post->post_status ) {
			$permalink = get_permalink( $product_post );

			if ( is_string( $permalink ) && '' !== $permalink ) {
				$product_url = $permalink;
			}
		}

		return sprintf(
			'<a class="hero-slider__cta" href="%1$s">%2$s</a>',
			esc_url( $product_url ),
			esc_html__( 'Shop Now', 'deepwebstudio' )
		);
	}
}

if ( ! function_exists( 'deepwebstudio_get_hero_slide_url' ) ) {
	/**
	 * Return hero slide image URL from Customizer setting or fallback theme asset.
	 *
	 * @param string $setting_key  Theme mod key for image URL.
	 * @param string $fallback_rel Fallback theme-relative image path.
	 *
	 * @return string
	 */
	function deepwebstudio_get_hero_slide_url( $setting_key, $fallback_rel ) {
		$custom_url = trim( (string) get_theme_mod( $setting_key, '' ) );
		if ( '' !== $custom_url ) {
			$parsed_url = wp_parse_url( $custom_url );
			$path       = isset( $parsed_url['path'] ) ? (string) $parsed_url['path'] : '';

			// Keep uploads path dynamic across domains (staging -> production).
			if ( '' !== $path && 0 === strpos( $path, '/wp-content/uploads/' ) ) {
				$dynamic_url = home_url( $path );
				if ( isset( $parsed_url['query'] ) && '' !== (string) $parsed_url['query'] ) {
					$dynamic_url .= '?' . (string) $parsed_url['query'];
				}

				return esc_url_raw( $dynamic_url );
			}

			return esc_url_raw( $custom_url );
		}

		return (string) get_theme_file_uri( $fallback_rel );
	}
}

if ( ! function_exists( 'deepwebstudio_render_before_after_section' ) ) {
	/**
	 * Render the homepage before/after comparison section with Customizer-controlled media.
	 *
	 * @return string
	 */
	function deepwebstudio_render_before_after_section() {
		$before_image_url = deepwebstudio_get_hero_slide_url(
			'deepwebstudio_best_for_you_before_image_url',
			'assets/images/top-sellers/moringa.jpg'
		);
		$after_image_url  = deepwebstudio_get_hero_slide_url(
			'deepwebstudio_best_for_you_after_image_url',
			'assets/images/top-sellers/moringa-hover.jpg'
		);

		$before_alt_default = __( 'Raw and natural moringa ingredients before blending', 'deepwebstudio' );
		$after_alt_default  = __( 'Finished Minute Soups moringa blend in product packaging', 'deepwebstudio' );

		$before_alt = trim( (string) get_theme_mod( 'deepwebstudio_best_for_you_before_alt_text', $before_alt_default ) );
		$after_alt  = trim( (string) get_theme_mod( 'deepwebstudio_best_for_you_after_alt_text', $after_alt_default ) );

		if ( '' === $before_alt ) {
			$before_alt = $before_alt_default;
		}

		if ( '' === $after_alt ) {
			$after_alt = $after_alt_default;
		}

		ob_start();
		?>
		<section class="before-after-section" aria-labelledby="before-after-title">
			<div class="before-after-section__container">
				<h2 id="before-after-title" class="before-after-section__title">BEST FOR YOU</h2>
				<p class="before-after-section__description">See how raw herbal ingredients transform into refined Minutesoup wellness blends.</p>

				<div class="before-after" data-before-after>
					<div class="before-after__image before-after__image--after">
						<img src="<?php echo esc_url( $after_image_url ); ?>" alt="<?php echo esc_attr( $after_alt ); ?>" loading="lazy" />
					</div>
					<div class="before-after__image before-after__image--before" data-before-layer>
						<img src="<?php echo esc_url( $before_image_url ); ?>" alt="<?php echo esc_attr( $before_alt ); ?>" loading="lazy" />
					</div>

					<div
						class="before-after__divider"
						data-handle
						role="slider"
						tabindex="0"
						aria-label="Before and after comparison handle"
						aria-valuemin="0"
						aria-valuemax="100"
						aria-valuenow="50"
					>
						<span class="before-after__handle-circle" aria-hidden="true">
							<span class="before-after__handle-arrows">&#8596;</span>
						</span>
					</div>
				</div>
			</div>
		</section>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'deepwebstudio_render_homepage_hero' ) ) {
	/**
	 * Render homepage hero slider with deploy-safe URLs and media overrides.
	 *
	 * @return string
	 */
	function deepwebstudio_render_homepage_hero() {
		$slide_1_url = deepwebstudio_get_hero_slide_url( 'deepwebstudio_hero_slide_1_url', 'assets/images/slider/minute_soup_slide_1.webp' );
		$slide_2_url = deepwebstudio_get_hero_slide_url( 'deepwebstudio_hero_slide_2_url', 'assets/images/slider/minute_soup_slide_2.webp' );

		ob_start();
		?>
		<section class="hero-slider" data-autoplay="5000" aria-label="Featured projects">
			<div class="hero-slider__slides">
				<article class="hero-slider__slide hero-slider__slide--left-center is-active" aria-hidden="false">
					<img class="hero-slider__slide-image" src="<?php echo esc_url( $slide_1_url ); ?>" alt="Minute Soups moringa blend hero image" loading="eager" />
<!-- 					<div class="hero-slider__content">
						<p class="hero-slider__eyebrow">Daily Greens, Made Effortless</p>
						<h2 class="hero-slider__title">Steep Your Way to Clean, Savoury Wellness</h2>
						<?php echo wp_kses_post( deepwebstudio_render_slider1_cta() ); ?>
					</div> -->
				</article>
				<article class="hero-slider__slide hero-slider__slide--center" aria-hidden="true">
					<img class="hero-slider__slide-image" src="<?php echo esc_url( $slide_2_url ); ?>" alt="Minute Soups hibiscus blend hero image" loading="lazy" />
					<div class="hero-slider__content">
					<?php
/*	
						<a class="hero-slider__cta" href="<?php echo esc_url( home_url( '/product/hibiscus-blend/' ) ); ?>"><?php esc_html_e( 'Shop Now', 'deepwebstudio' ); ?></a> 
						*/
?>
					</div>
				</article>
			</div>
			<div class="hero-slider__pagination" aria-label="Slider pagination"></div>
		</section>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_offer_banner_enabled' ) ) {
	/**
	 * Sanitize offer banner visibility option.
	 *
	 * @param mixed $value Raw option value.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_offer_banner_enabled( $value ) {
		return ( ! empty( $value ) && '0' !== (string) $value ) ? '1' : '0';
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_offer_banner_coupon_code' ) ) {
	/**
	 * Sanitize coupon code used in the offer banner.
	 *
	 * @param mixed $value Raw option value.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_offer_banner_coupon_code( $value ) {
		$sanitized = strtoupper( sanitize_text_field( (string) $value ) );
		$sanitized = preg_replace( '/[^A-Z0-9_-]/', '', $sanitized );

		return is_string( $sanitized ) ? trim( $sanitized ) : '';
	}
}

if ( ! function_exists( 'deepwebstudio_parse_offer_banner_expiry' ) ) {
	/**
	 * Parse offer expiry from datetime-local input to a Unix timestamp.
	 *
	 * @param mixed $value Raw option value.
	 *
	 * @return int
	 */
	function deepwebstudio_parse_offer_banner_expiry( $value ) {
		$raw_value = trim( (string) $value );

		if ( '' === $raw_value ) {
			return 0;
		}

		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $raw_value ) ) {
			return 0;
		}

		$timezone = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
		$date     = DateTime::createFromFormat( 'Y-m-d\TH:i', $raw_value, $timezone );

		if ( ! ( $date instanceof DateTime ) ) {
			return 0;
		}

		$errors = DateTime::getLastErrors();

		if ( is_array( $errors ) && ( ! empty( $errors['warning_count'] ) || ! empty( $errors['error_count'] ) ) ) {
			return 0;
		}

		return (int) $date->getTimestamp();
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_offer_banner_expiry' ) ) {
	/**
	 * Sanitize offer expiry value stored from datetime-local input.
	 *
	 * @param mixed $value Raw option value.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_offer_banner_expiry( $value ) {
		$timestamp = deepwebstudio_parse_offer_banner_expiry( $value );

		if ( $timestamp <= 0 ) {
			return '';
		}

		$timezone = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );

		return (string) wp_date( 'Y-m-d\TH:i', $timestamp, $timezone );
	}
}

if ( ! function_exists( 'deepwebstudio_get_offer_banner_settings' ) ) {
	/**
	 * Get normalized offer banner settings with safe defaults.
	 *
	 * @return array
	 */
	function deepwebstudio_get_offer_banner_settings() {
		$enabled     = deepwebstudio_sanitize_offer_banner_enabled( get_option( 'deepwebstudio_offer_banner_enabled', '1' ) );
		$coupon_code = deepwebstudio_sanitize_offer_banner_coupon_code( get_option( 'deepwebstudio_offer_banner_coupon_code', 'SOUP50' ) );
		$expiry      = deepwebstudio_sanitize_offer_banner_expiry( get_option( 'deepwebstudio_offer_banner_expiry', '2026-03-01T23:59' ) );

		if ( '' === $coupon_code ) {
			$coupon_code = 'SOUP50';
		}

		return array(
			'enabled'     => '1' === $enabled,
			'coupon_code' => $coupon_code,
			'expiry'      => $expiry,
		);
	}
}

if ( ! function_exists( 'deepwebstudio_register_offer_banner_settings' ) ) {
	/**
	 * Register offer banner settings shown in wp-admin.
	 *
	 * @return void
	 */
	function deepwebstudio_register_offer_banner_settings() {
		register_setting(
			'deepwebstudio_offer_banner_settings',
			'deepwebstudio_offer_banner_enabled',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'deepwebstudio_sanitize_offer_banner_enabled',
				'default'           => '1',
			)
		);

		register_setting(
			'deepwebstudio_offer_banner_settings',
			'deepwebstudio_offer_banner_coupon_code',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'deepwebstudio_sanitize_offer_banner_coupon_code',
				'default'           => 'SOUP50',
			)
		);

		register_setting(
			'deepwebstudio_offer_banner_settings',
			'deepwebstudio_offer_banner_expiry',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'deepwebstudio_sanitize_offer_banner_expiry',
				'default'           => '2026-03-01T23:59',
			)
		);
	}
}

add_action( 'admin_init', 'deepwebstudio_register_offer_banner_settings' );

if ( ! function_exists( 'deepwebstudio_render_offer_banner_settings_page' ) ) {
	/**
	 * Render the offer banner settings page in wp-admin.
	 *
	 * @return void
	 */
	function deepwebstudio_render_offer_banner_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings        = deepwebstudio_get_offer_banner_settings();
		$timezone_string = wp_timezone_string();

		if ( '' === $timezone_string ) {
			$timezone_string = 'UTC';
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Homepage Offer Banner', 'deepwebstudio' ); ?></h1>
			<p><?php esc_html_e( 'Control whether the homepage coupon offer is visible and update the coupon code and expiry time.', 'deepwebstudio' ); ?></p>

			<form method="post" action="options.php">
				<?php settings_fields( 'deepwebstudio_offer_banner_settings' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Display Offer Banner', 'deepwebstudio' ); ?></th>
						<td>
							<input type="hidden" name="deepwebstudio_offer_banner_enabled" value="0" />
							<label for="deepwebstudio_offer_banner_enabled">
								<input
									type="checkbox"
									id="deepwebstudio_offer_banner_enabled"
									name="deepwebstudio_offer_banner_enabled"
									value="1"
									<?php checked( true, $settings['enabled'] ); ?>
								/>
								<?php esc_html_e( 'Show coupon offer section on homepage', 'deepwebstudio' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="deepwebstudio_offer_banner_coupon_code"><?php esc_html_e( 'Coupon Code', 'deepwebstudio' ); ?></label>
						</th>
						<td>
							<input
								type="text"
								id="deepwebstudio_offer_banner_coupon_code"
								name="deepwebstudio_offer_banner_coupon_code"
								class="regular-text"
								value="<?php echo esc_attr( $settings['coupon_code'] ); ?>"
							/>
							<p class="description"><?php esc_html_e( 'Example: SOUP50. Letters, numbers, hyphens, and underscores are allowed.', 'deepwebstudio' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="deepwebstudio_offer_banner_expiry"><?php esc_html_e( 'Offer End Time', 'deepwebstudio' ); ?></label>
						</th>
						<td>
							<input
								type="datetime-local"
								id="deepwebstudio_offer_banner_expiry"
								name="deepwebstudio_offer_banner_expiry"
								value="<?php echo esc_attr( $settings['expiry'] ); ?>"
							/>
							<p class="description">
								<?php
								echo esc_html(
									sprintf(
										/* translators: %s is a timezone name. */
										__( 'Time uses your WordPress timezone (%s). Leave empty to hide the live countdown.', 'deepwebstudio' ),
										$timezone_string
									)
								);
								?>
							</p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}

if ( ! function_exists( 'deepwebstudio_add_offer_banner_settings_page' ) ) {
	/**
	 * Add offer banner options page under Appearance.
	 *
	 * @return void
	 */
	function deepwebstudio_add_offer_banner_settings_page() {
		add_theme_page(
			__( 'Offer Banner', 'deepwebstudio' ),
			__( 'Offer Banner', 'deepwebstudio' ),
			'manage_options',
			'deepwebstudio-offer-banner',
			'deepwebstudio_render_offer_banner_settings_page'
		);
	}
}

add_action( 'admin_menu', 'deepwebstudio_add_offer_banner_settings_page' );

if ( ! function_exists( 'deepwebstudio_render_offer_code_banner' ) ) {
	/**
	 * Render homepage offer code banner with deploy-safe uploads image URL.
	 *
	 * @return string
	 */
	function deepwebstudio_render_offer_code_banner() {
		$settings = deepwebstudio_get_offer_banner_settings();

		if ( empty( $settings['enabled'] ) ) {
			return '';
		}

		$upload_dir            = wp_get_upload_dir();
		$offer_image_url       = '';
		$offer_code            = (string) $settings['coupon_code'];
		$offer_expiry          = (string) $settings['expiry'];
		$offer_countdown_value = '';
		$offer_urgency_text    = __( 'Limited-time offer available now.', 'deepwebstudio' );

		if ( '' !== $offer_expiry ) {
			$offer_expiry_timestamp = deepwebstudio_parse_offer_banner_expiry( $offer_expiry );

			if ( $offer_expiry_timestamp > 0 ) {
				$timezone             = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
				$offer_countdown_value = (string) wp_date( DATE_ATOM, $offer_expiry_timestamp, $timezone );
				$offer_urgency_text    = sprintf(
					/* translators: %s is a formatted offer end date/time. */
					__( 'Ends %s', 'deepwebstudio' ),
					wp_date( 'l, F j \a\t g:i A', $offer_expiry_timestamp, $timezone )
				);
			}
		}

		if ( is_array( $upload_dir ) && ! empty( $upload_dir['baseurl'] ) ) {
			$offer_image_url = trailingslashit( (string) $upload_dir['baseurl'] ) . '2026/02/dip_soup_minutes.webp';
		}

		if ( '' === $offer_image_url ) {
			$offer_image_url = home_url( '/wp-content/uploads/2026/02/dip_soup_minutes.webp' );
		}

		ob_start();
		?>
		<section class="offer-code-banner" aria-labelledby="offer-code-banner-title">
			<div class="offer-code-banner__inner">
				<div class="offer-code-banner__content">
					<p class="offer-code-banner__eyebrow">Limited Time Coupon</p>
					<h2 id="offer-code-banner-title" class="offer-code-banner__title">Claim Your Limited-Time Coupon</h2>
					<div class="offer-code-banner__urgency-wrap">
						<p class="offer-code-banner__urgency" data-offer-countdown<?php echo '' !== $offer_countdown_value ? ' data-expiry="' . esc_attr( $offer_countdown_value ) . '"' : ''; ?>><?php echo esc_html( $offer_urgency_text ); ?></p>
					</div>
					<div class="offer-code-banner__ticket" role="group" aria-label="<?php echo esc_attr( sprintf( 'Coupon code %s', $offer_code ) ); ?>">
						<p class="offer-code-banner__ticket-label">Coupon Code</p>
						<div class="offer-code-banner__ticket-row">
							<p class="offer-code-banner__ticket-code" data-offer-code-value><?php echo esc_html( $offer_code ); ?></p>
							<button class="offer-code-banner__copy-button" type="button" data-offer-copy-button>Copy code</button>
						</div>
						<p class="offer-code-banner__ticket-meta">Paste this code at checkout to unlock the current offer.</p>
						<p class="offer-code-banner__copy-status" data-offer-copy-status aria-live="polite">Tap &quot;Copy code&quot; and use it at checkout.</p>
					</div>
					<a class="offer-code-banner__cta" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop and Apply Code</a>
				</div>
				<figure class="offer-code-banner__media">
					<img
						class="offer-code-banner__media-image"
						src="<?php echo esc_url( $offer_image_url ); ?>"
						alt="Minute Soups dip soup image highlighting the coupon offer"
						loading="lazy"
					/>
				</figure>
			</div>
		</section>
		<?php

		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'deepwebstudio_get_trial_pack_product_url' ) ) {
	/**
	 * Resolve the best available Trial Pack product URL.
	 *
	 * @return string
	 */
	function deepwebstudio_get_trial_pack_product_url() {
		$fallback_url = home_url( '/shop/' );
		$candidates   = array( 'ms-trial-pack', 'trial-pack' );

		foreach ( $candidates as $slug ) {
			$product_post = get_page_by_path( $slug, OBJECT, 'product' );

			if ( ! ( $product_post instanceof WP_Post ) ) {
				continue;
			}

			$product_url = get_permalink( $product_post );

			if ( is_string( $product_url ) && '' !== $product_url ) {
				return $product_url;
			}
		}

		return (string) $fallback_url;
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_trial_popup_delay' ) ) {
	/**
	 * Sanitize Trial Pack popup open delay.
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return int
	 */
	function deepwebstudio_sanitize_trial_popup_delay( $value ) {
		$delay = absint( $value );

		if ( $delay > 15000 ) {
			$delay = 15000;
		}

		return (int) $delay;
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_trial_popup_overlay_alpha' ) ) {
	/**
	 * Sanitize overlay alpha used by the Trial Pack popup.
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return float
	 */
	function deepwebstudio_sanitize_trial_popup_overlay_alpha( $value ) {
		$alpha = is_numeric( $value ) ? (float) $value : 0.52;

		if ( $alpha < 0.2 ) {
			$alpha = 0.2;
		} elseif ( $alpha > 0.8 ) {
			$alpha = 0.8;
		}

		return (float) round( $alpha, 2 );
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_trial_popup_color_value' ) ) {
	/**
	 * Sanitize a hex color value with a fallback default.
	 *
	 * @param mixed  $value   Raw value.
	 * @param string $default Fallback color.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_trial_popup_color_value( $value, $default ) {
		$sanitized = sanitize_hex_color( (string) $value );

		if ( ! is_string( $sanitized ) || '' === $sanitized ) {
			return (string) $default;
		}

		return $sanitized;
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_trial_popup_panel_bg' ) ) {
	/**
	 * Sanitize panel background color.
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_trial_popup_panel_bg( $value ) {
		return deepwebstudio_sanitize_trial_popup_color_value( $value, '#f8f3eb' );
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_trial_popup_text_color' ) ) {
	/**
	 * Sanitize popup text color.
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_trial_popup_text_color( $value ) {
		return deepwebstudio_sanitize_trial_popup_color_value( $value, '#121212' );
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_trial_popup_button_bg' ) ) {
	/**
	 * Sanitize popup CTA background color.
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_trial_popup_button_bg( $value ) {
		return deepwebstudio_sanitize_trial_popup_color_value( $value, '#111111' );
	}
}

if ( ! function_exists( 'deepwebstudio_sanitize_trial_popup_button_text' ) ) {
	/**
	 * Sanitize popup CTA text color.
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_trial_popup_button_text( $value ) {
		return deepwebstudio_sanitize_trial_popup_color_value( $value, '#ffffff' );
	}
}

if ( ! function_exists( 'deepwebstudio_get_trial_popup_settings' ) ) {
	/**
	 * Get normalized Trial Pack popup settings.
	 *
	 * @return array
	 */
	function deepwebstudio_get_trial_popup_settings() {
		$default_cta_url   = deepwebstudio_get_trial_pack_product_url();
		$default_image_url = get_theme_file_uri( 'assets/images/top-sellers/trial-pack.jpg' );
		$enabled           = deepwebstudio_sanitize_offer_banner_enabled( get_option( 'deepwebstudio_trial_popup_enabled', '1' ) );
		$eyebrow           = sanitize_text_field( (string) get_option( 'deepwebstudio_trial_popup_eyebrow', 'Try Every Flavor' ) );
		$title             = sanitize_text_field( (string) get_option( 'deepwebstudio_trial_popup_title', 'Discover the Trial Pack' ) );
		$description       = sanitize_textarea_field( (string) get_option( 'deepwebstudio_trial_popup_description', 'Sample all Minute Soups blends in one curated starter bundle. Perfect for finding your everyday favorite.' ) );
		$cta_label         = sanitize_text_field( (string) get_option( 'deepwebstudio_trial_popup_cta_label', 'Try the Trial Pack' ) );
		$cta_url           = esc_url_raw( (string) get_option( 'deepwebstudio_trial_popup_cta_url', $default_cta_url ) );
		$image_url         = esc_url_raw( (string) get_option( 'deepwebstudio_trial_popup_image_url', $default_image_url ) );
		$image_alt         = sanitize_text_field( (string) get_option( 'deepwebstudio_trial_popup_image_alt', 'Minute Soups Trial Pack featuring all flavors' ) );
		$delay_ms          = deepwebstudio_sanitize_trial_popup_delay( get_option( 'deepwebstudio_trial_popup_delay_ms', 4000 ) );
		$panel_bg          = deepwebstudio_sanitize_trial_popup_panel_bg( get_option( 'deepwebstudio_trial_popup_panel_bg', '#f8f3eb' ) );
		$text_color        = deepwebstudio_sanitize_trial_popup_text_color( get_option( 'deepwebstudio_trial_popup_text_color', '#121212' ) );
		$button_bg         = deepwebstudio_sanitize_trial_popup_button_bg( get_option( 'deepwebstudio_trial_popup_button_bg', '#111111' ) );
		$button_text       = deepwebstudio_sanitize_trial_popup_button_text( get_option( 'deepwebstudio_trial_popup_button_text', '#ffffff' ) );
		$overlay_alpha     = deepwebstudio_sanitize_trial_popup_overlay_alpha( get_option( 'deepwebstudio_trial_popup_overlay_alpha', 0.52 ) );

		if ( '' === $cta_url ) {
			$cta_url = $default_cta_url;
		}

		if ( '' === $image_url ) {
			$image_url = $default_image_url;
		}

		if ( '' === $eyebrow ) {
			$eyebrow = 'Try Every Flavor';
		}

		if ( '' === $title ) {
			$title = 'Discover the Trial Pack';
		}

		if ( '' === $description ) {
			$description = 'Sample all Minute Soups blends in one curated starter bundle. Perfect for finding your everyday favorite.';
		}

		if ( '' === $cta_label ) {
			$cta_label = 'Try the Trial Pack';
		}

		if ( '' === $image_alt ) {
			$image_alt = 'Minute Soups Trial Pack featuring all flavors';
		}

		return array(
			'enabled'       => '1' === $enabled,
			'eyebrow'       => $eyebrow,
			'title'         => $title,
			'description'   => $description,
			'cta_label'     => $cta_label,
			'cta_url'       => $cta_url,
			'image_url'     => $image_url,
			'image_alt'     => $image_alt,
			'delay_ms'      => $delay_ms,
			'panel_bg'      => $panel_bg,
			'text_color'    => $text_color,
			'button_bg'     => $button_bg,
			'button_text'   => $button_text,
			'overlay_alpha' => $overlay_alpha,
		);
	}
}

if ( ! function_exists( 'deepwebstudio_register_trial_popup_settings' ) ) {
	/**
	 * Register Trial Pack popup settings in wp-admin.
	 *
	 * @return void
	 */
	function deepwebstudio_register_trial_popup_settings() {
		$default_cta_url   = deepwebstudio_get_trial_pack_product_url();
		$default_image_url = get_theme_file_uri( 'assets/images/top-sellers/trial-pack.jpg' );

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_enabled',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'deepwebstudio_sanitize_offer_banner_enabled',
				'default'           => '1',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_eyebrow',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => 'Try Every Flavor',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_title',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => 'Discover the Trial Pack',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_description',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => 'Sample all Minute Soups blends in one curated starter bundle. Perfect for finding your everyday favorite.',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_cta_label',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => 'Try the Trial Pack',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_cta_url',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => $default_cta_url,
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_image_url',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => $default_image_url,
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_image_alt',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => 'Minute Soups Trial Pack featuring all flavors',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_delay_ms',
			array(
				'type'              => 'integer',
				'sanitize_callback' => 'deepwebstudio_sanitize_trial_popup_delay',
				'default'           => 4000,
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_panel_bg',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'deepwebstudio_sanitize_trial_popup_panel_bg',
				'default'           => '#f8f3eb',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_text_color',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'deepwebstudio_sanitize_trial_popup_text_color',
				'default'           => '#121212',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_button_bg',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'deepwebstudio_sanitize_trial_popup_button_bg',
				'default'           => '#111111',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_button_text',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'deepwebstudio_sanitize_trial_popup_button_text',
				'default'           => '#ffffff',
			)
		);

		register_setting(
			'deepwebstudio_trial_popup_settings',
			'deepwebstudio_trial_popup_overlay_alpha',
			array(
				'type'              => 'number',
				'sanitize_callback' => 'deepwebstudio_sanitize_trial_popup_overlay_alpha',
				'default'           => 0.52,
			)
		);
	}
}

add_action( 'admin_init', 'deepwebstudio_register_trial_popup_settings' );

if ( ! function_exists( 'deepwebstudio_render_trial_popup_settings_page' ) ) {
	/**
	 * Render Trial Pack popup settings page.
	 *
	 * @return void
	 */
	function deepwebstudio_render_trial_popup_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = deepwebstudio_get_trial_popup_settings();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Trial Pack Popup', 'deepwebstudio' ); ?></h1>
			<p><?php esc_html_e( 'Customize the homepage Trial Pack popup content, appearance, and CTA destination.', 'deepwebstudio' ); ?></p>

			<form method="post" action="options.php">
				<?php settings_fields( 'deepwebstudio_trial_popup_settings' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable Popup', 'deepwebstudio' ); ?></th>
						<td>
							<input type="hidden" name="deepwebstudio_trial_popup_enabled" value="0" />
							<label for="deepwebstudio_trial_popup_enabled">
								<input
									type="checkbox"
									id="deepwebstudio_trial_popup_enabled"
									name="deepwebstudio_trial_popup_enabled"
									value="1"
									<?php checked( true, $settings['enabled'] ); ?>
								/>
								<?php esc_html_e( 'Show Trial Pack popup on homepage', 'deepwebstudio' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_eyebrow"><?php esc_html_e( 'Eyebrow Text', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="text"
								id="deepwebstudio_trial_popup_eyebrow"
								name="deepwebstudio_trial_popup_eyebrow"
								class="regular-text"
								value="<?php echo esc_attr( $settings['eyebrow'] ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_title"><?php esc_html_e( 'Title', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="text"
								id="deepwebstudio_trial_popup_title"
								name="deepwebstudio_trial_popup_title"
								class="regular-text"
								value="<?php echo esc_attr( $settings['title'] ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_description"><?php esc_html_e( 'Description', 'deepwebstudio' ); ?></label></th>
						<td>
							<textarea
								id="deepwebstudio_trial_popup_description"
								name="deepwebstudio_trial_popup_description"
								rows="4"
								class="large-text"
							><?php echo esc_textarea( $settings['description'] ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_cta_label"><?php esc_html_e( 'CTA Label', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="text"
								id="deepwebstudio_trial_popup_cta_label"
								name="deepwebstudio_trial_popup_cta_label"
								class="regular-text"
								value="<?php echo esc_attr( $settings['cta_label'] ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_cta_url"><?php esc_html_e( 'CTA URL', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="url"
								id="deepwebstudio_trial_popup_cta_url"
								name="deepwebstudio_trial_popup_cta_url"
								class="regular-text"
								value="<?php echo esc_attr( $settings['cta_url'] ); ?>"
							/>
							<p class="description"><?php esc_html_e( 'Destination for the Trial Pack button.', 'deepwebstudio' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_image_url"><?php esc_html_e( 'Image URL', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="url"
								id="deepwebstudio_trial_popup_image_url"
								name="deepwebstudio_trial_popup_image_url"
								class="regular-text"
								value="<?php echo esc_attr( $settings['image_url'] ); ?>"
							/>
							<p class="description"><?php esc_html_e( 'Use the Trial Pack image URL from Media Library.', 'deepwebstudio' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_image_alt"><?php esc_html_e( 'Image Alt Text', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="text"
								id="deepwebstudio_trial_popup_image_alt"
								name="deepwebstudio_trial_popup_image_alt"
								class="regular-text"
								value="<?php echo esc_attr( $settings['image_alt'] ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_delay_ms"><?php esc_html_e( 'Open Delay (ms)', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="number"
								id="deepwebstudio_trial_popup_delay_ms"
								name="deepwebstudio_trial_popup_delay_ms"
								min="0"
								max="15000"
								step="500"
								value="<?php echo esc_attr( (string) $settings['delay_ms'] ); ?>"
							/>
							<p class="description"><?php esc_html_e( 'Popup open delay after homepage load. Range: 0 to 15000 ms.', 'deepwebstudio' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_panel_bg"><?php esc_html_e( 'Panel Background', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="color"
								id="deepwebstudio_trial_popup_panel_bg"
								name="deepwebstudio_trial_popup_panel_bg"
								value="<?php echo esc_attr( $settings['panel_bg'] ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_text_color"><?php esc_html_e( 'Text Color', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="color"
								id="deepwebstudio_trial_popup_text_color"
								name="deepwebstudio_trial_popup_text_color"
								value="<?php echo esc_attr( $settings['text_color'] ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_button_bg"><?php esc_html_e( 'Button Background', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="color"
								id="deepwebstudio_trial_popup_button_bg"
								name="deepwebstudio_trial_popup_button_bg"
								value="<?php echo esc_attr( $settings['button_bg'] ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_button_text"><?php esc_html_e( 'Button Text Color', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="color"
								id="deepwebstudio_trial_popup_button_text"
								name="deepwebstudio_trial_popup_button_text"
								value="<?php echo esc_attr( $settings['button_text'] ); ?>"
							/>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="deepwebstudio_trial_popup_overlay_alpha"><?php esc_html_e( 'Overlay Opacity', 'deepwebstudio' ); ?></label></th>
						<td>
							<input
								type="number"
								id="deepwebstudio_trial_popup_overlay_alpha"
								name="deepwebstudio_trial_popup_overlay_alpha"
								min="0.2"
								max="0.8"
								step="0.05"
								value="<?php echo esc_attr( (string) $settings['overlay_alpha'] ); ?>"
							/>
							<p class="description"><?php esc_html_e( 'Background dim amount. Range: 0.2 to 0.8.', 'deepwebstudio' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}

if ( ! function_exists( 'deepwebstudio_add_trial_popup_settings_page' ) ) {
	/**
	 * Add Trial Pack popup settings page under Appearance.
	 *
	 * @return void
	 */
	function deepwebstudio_add_trial_popup_settings_page() {
		add_theme_page(
			__( 'Trial Pack Popup', 'deepwebstudio' ),
			__( 'Trial Pack Popup', 'deepwebstudio' ),
			'manage_options',
			'deepwebstudio-trial-popup',
			'deepwebstudio_render_trial_popup_settings_page'
		);
	}
}

add_action( 'admin_menu', 'deepwebstudio_add_trial_popup_settings_page' );

if ( ! function_exists( 'deepwebstudio_render_trial_pack_popup' ) ) {
	/**
	 * Render homepage Trial Pack popup.
	 *
	 * @return void
	 */
	function deepwebstudio_render_trial_pack_popup() {
		if ( ! is_front_page() ) {
			return;
		}

		$settings = deepwebstudio_get_trial_popup_settings();

		if ( empty( $settings['enabled'] ) ) {
			return;
		}

		$inline_styles = sprintf(
			'--trial-pack-popup-panel-bg:%1$s;--trial-pack-popup-text-color:%2$s;--trial-pack-popup-button-bg:%3$s;--trial-pack-popup-button-text:%4$s;--trial-pack-popup-overlay-alpha:%5$s;',
			(string) $settings['panel_bg'],
			(string) $settings['text_color'],
			(string) $settings['button_bg'],
			(string) $settings['button_text'],
			(string) $settings['overlay_alpha']
		);
		?>
		<div
			class="trial-pack-popup"
			data-trial-popup-root
			data-delay-ms="<?php echo esc_attr( (string) $settings['delay_ms'] ); ?>"
			role="dialog"
			aria-modal="true"
			aria-labelledby="trial-pack-popup-title"
			style="<?php echo esc_attr( $inline_styles ); ?>"
			hidden
		>
			<button class="trial-pack-popup__overlay" type="button" data-trial-popup-close aria-label="<?php esc_attr_e( 'Close popup', 'deepwebstudio' ); ?>"></button>

			<section class="trial-pack-popup__dialog">
				<button class="trial-pack-popup__close" type="button" data-trial-popup-close aria-label="<?php esc_attr_e( 'Close popup', 'deepwebstudio' ); ?>">&times;</button>

				<figure class="trial-pack-popup__media">
					<img src="<?php echo esc_url( (string) $settings['image_url'] ); ?>" alt="<?php echo esc_attr( (string) $settings['image_alt'] ); ?>" loading="lazy" />
				</figure>

				<div class="trial-pack-popup__content">
					<?php if ( '' !== (string) $settings['eyebrow'] ) : ?>
						<p class="trial-pack-popup__eyebrow"><?php echo esc_html( (string) $settings['eyebrow'] ); ?></p>
					<?php endif; ?>
					<h2 id="trial-pack-popup-title" class="trial-pack-popup__title"><?php echo esc_html( (string) $settings['title'] ); ?></h2>
					<?php if ( '' !== (string) $settings['description'] ) : ?>
						<p class="trial-pack-popup__description"><?php echo esc_html( (string) $settings['description'] ); ?></p>
					<?php endif; ?>
					<a class="trial-pack-popup__cta" href="<?php echo esc_url( (string) $settings['cta_url'] ); ?>"><?php echo esc_html( (string) $settings['cta_label'] ); ?></a>
				</div>
			</section>
		</div>
		<?php
	}
}

add_action( 'wp_footer', 'deepwebstudio_render_trial_pack_popup', 30 );

if ( ! function_exists( 'deepwebstudio_render_policy_content_from_file' ) ) {
	/**
	 * Render policy content from a plain-text file into policy layout markup.
	 *
	 * @param string $relative_file       File path relative to the theme root.
	 * @param string $unavailable_message Message shown when file content is unavailable.
	 * @param array  $heading_keywords    Keywords used to strip the first heading line.
	 *
	 * @return string
	 */
	function deepwebstudio_render_policy_content_from_file( $relative_file, $unavailable_message, $heading_keywords = array() ) {
		$fallback_markup = sprintf(
			'<div class="policy-list"><article class="policy-item"><p>%s</p></article></div>',
			esc_html( $unavailable_message )
		);
		$file_path = get_theme_file_path( (string) $relative_file );

		if ( ! file_exists( $file_path ) ) {
			return $fallback_markup;
		}

		$raw_content = file_get_contents( $file_path );

		if ( ! is_string( $raw_content ) || '' === trim( $raw_content ) ) {
			return $fallback_markup;
		}

		$normalized = str_replace( array( "\r\n", "\r" ), "\n", $raw_content );
		$lines      = array_values(
			array_filter(
				array_map( 'trim', explode( "\n", $normalized ) ),
				static function ( $line ) {
					return '' !== $line;
				}
			)
		);
		$separator_pattern = '/^[_\-=]{5,}$/';
		$list_item_pattern = '/^(?:(?:\xC3\xA2\xE2\x82\xAC\xC2\xA2)|(?:\xE2\x80\xA2)|(?:\xC2\xB7)|[-*])\s*/';
		$subheading_pattern = '/^[A-Z][A-Za-z0-9&()\/\-\s]{1,60}$/';

		if ( empty( $lines ) ) {
			return $fallback_markup;
		}

		while ( ! empty( $lines ) && preg_match( $separator_pattern, (string) $lines[0] ) ) {
			array_shift( $lines );
		}

		while ( ! empty( $lines ) && preg_match( $separator_pattern, (string) $lines[ count( $lines ) - 1 ] ) ) {
			array_pop( $lines );
		}

		if ( empty( $lines ) ) {
			return $fallback_markup;
		}

		$first_line = strtolower( (string) $lines[0] );
		foreach ( $heading_keywords as $keyword ) {
			$keyword = strtolower( (string) $keyword );

			if ( '' !== $keyword && false !== strpos( $first_line, $keyword ) ) {
				array_shift( $lines );
				break;
			}
		}

		if ( empty( $lines ) ) {
			return $fallback_markup;
		}

		ob_start();
		?>
		<div class="policy-list">
			<?php
			$has_open_item = false;
			$has_open_list = false;

			foreach ( $lines as $line ) :
				if ( preg_match( $separator_pattern, $line ) ) :
					if ( $has_open_item ) :
						break;
					endif;

					continue;
				endif;

				if ( preg_match( '/^\d+\.\s+/', $line ) ) :
					if ( $has_open_list ) :
						?>
						</ul>
						<?php
						$has_open_list = false;
					endif;

					if ( $has_open_item ) :
						?>
						</article>
						<?php
					endif;
					?>
					<article class="policy-item">
						<h2 class="policy-item__title"><?php echo esc_html( $line ); ?></h2>
					<?php
					$has_open_item = true;
					continue;
				endif;

				if ( preg_match( '/^[A-Z]\.\s+/', $line ) ) :
					if ( ! $has_open_item ) :
						?>
						<article class="policy-item">
						<?php
						$has_open_item = true;
					endif;

					if ( $has_open_list ) :
						?>
						</ul>
						<?php
						$has_open_list = false;
					endif;
					?>
					<h3 class="policy-item__title"><?php echo esc_html( $line ); ?></h3>
					<?php
					continue;
				endif;

				if ( preg_match( $subheading_pattern, $line ) && str_word_count( $line ) <= 6 ) :
					if ( ! $has_open_item ) :
						?>
						<article class="policy-item">
						<?php
						$has_open_item = true;
					endif;

					if ( $has_open_list ) :
						?>
						</ul>
						<?php
						$has_open_list = false;
					endif;
					?>
					<h3 class="policy-item__subtitle"><?php echo esc_html( $line ); ?></h3>
					<?php
					continue;
				endif;

				$list_item_text = preg_replace( $list_item_pattern, '', $line );
				if ( is_string( $list_item_text ) && $list_item_text !== $line ) :
					if ( ! $has_open_item ) :
						?>
						<article class="policy-item">
						<?php
						$has_open_item = true;
					endif;

					if ( ! $has_open_list ) :
						?>
						<ul class="policy-item__list">
						<?php
						$has_open_list = true;
					endif;
					?>
					<li><?php echo esc_html( trim( $list_item_text ) ); ?></li>
					<?php
					continue;
				endif;

				if ( $has_open_list ) :
					?>
					</ul>
					<?php
					$has_open_list = false;
				endif;

				if ( ! $has_open_item ) :
					?>
					<article class="policy-item">
					<?php
					$has_open_item = true;
				endif;
				?>
				<p><?php echo esc_html( $line ); ?></p>
			<?php endforeach; ?>

			<?php if ( $has_open_item ) : ?>
				<?php if ( $has_open_list ) : ?>
					</ul>
				<?php endif; ?>
				</article>
			<?php endif; ?>
		</div>
		<?php

		$markup = ob_get_clean();
		$markup = preg_replace( '/>\s+</', '><', $markup );
		$markup = preg_replace( '/<p>(?:\s|&nbsp;)*<\/p>/', '', $markup );

		return is_string( $markup ) ? $markup : $fallback_markup;
	}
}

if ( ! function_exists( 'deepwebstudio_render_privacy_policy_content' ) ) {
	/**
	 * Render Privacy Policy content from privacy_policy.txt.
	 *
	 * @return string
	 */
	function deepwebstudio_render_privacy_policy_content() {
		return deepwebstudio_render_policy_content_from_file(
			'privacy_policy.txt',
			'Privacy policy content is currently unavailable.',
			array( 'privacy policy' )
		);
	}
}

if ( ! function_exists( 'deepwebstudio_render_terms_conditions_content' ) ) {
	/**
	 * Render Terms and Conditions content from Terms_and_condition.txt.
	 *
	 * @return string
	 */
	function deepwebstudio_render_terms_conditions_content() {
		return deepwebstudio_render_policy_content_from_file(
			'Terms_and_condition.txt',
			'Terms and conditions content is currently unavailable.',
			array( 'terms and conditions', 'terms and condition', 'term of use' )
		);
	}
}

if ( ! function_exists( 'deepwebstudio_render_shipping_policy_content' ) ) {
	/**
	 * Render Shipping Policy content from shipping_policy.txt.
	 *
	 * @return string
	 */
	function deepwebstudio_render_shipping_policy_content() {
		return deepwebstudio_render_policy_content_from_file(
			'shipping_policy.txt',
			'Shipping policy content is currently unavailable.',
			array( 'shipping policy', 'shipping & delivery policy' )
		);
	}
}

if ( ! function_exists( 'deepwebstudio_register_shortcodes' ) ) {
	/**
	 * Register theme shortcodes.
	 *
	 * @return void
	 */
	function deepwebstudio_register_shortcodes() {
		add_shortcode( 'deepwebstudio_homepage_hero', 'deepwebstudio_render_homepage_hero' );
		add_shortcode( 'deepwebstudio_before_after_section', 'deepwebstudio_render_before_after_section' );
		add_shortcode( 'deepwebstudio_offer_code_banner', 'deepwebstudio_render_offer_code_banner' );
		add_shortcode( 'deepwebstudio_shop_products', 'deepwebstudio_render_shop_products' );
		add_shortcode( 'deepwebstudio_faqs', 'deepwebstudio_render_faqs' );
		add_shortcode( 'deepwebstudio_single_product', 'deepwebstudio_render_single_product' );
		add_shortcode( 'deepwebstudio_top_sellers', 'deepwebstudio_render_top_sellers' );
		add_shortcode( 'deepwebstudio_contact_bestsellers', 'deepwebstudio_render_contact_bestsellers' );
		add_shortcode( 'deepwebstudio_customer_testimonials', 'deepwebstudio_render_customer_testimonials' );
		add_shortcode( 'deepwebstudio_blog_posts', 'deepwebstudio_render_blog_posts' );
		add_shortcode( 'deepwebstudio_single_post_sidebar', 'deepwebstudio_render_single_post_sidebar' );
		add_shortcode( 'deepwebstudio_slider1_cta', 'deepwebstudio_render_slider1_cta' );
		add_shortcode( 'deepwebstudio_privacy_policy_content', 'deepwebstudio_render_privacy_policy_content' );
		add_shortcode( 'deepwebstudio_terms_conditions_content', 'deepwebstudio_render_terms_conditions_content' );
		add_shortcode( 'deepwebstudio_shipping_policy_content', 'deepwebstudio_render_shipping_policy_content' );
	}
}

add_action( 'init', 'deepwebstudio_register_shortcodes' );

if ( ! function_exists( 'deepwebstudio_render_faqs' ) ) {
	/**
	 * Render the FAQ accordion from FAQ posts managed in WordPress admin.
	 *
	 * @return string
	 */
	function deepwebstudio_render_faqs() {
		$faq_posts = get_posts(
			array(
				'post_type'              => 'dws_faq',
				'post_status'            => 'publish',
				'posts_per_page'         => -1,
				'orderby'                => array(
					'menu_order' => 'ASC',
					'date'       => 'ASC',
				),
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		if ( empty( $faq_posts ) ) {
			return '';
		}

		ob_start();
		?>
		<div class="faqs-list">
			<?php foreach ( $faq_posts as $index => $faq_post ) : ?>
				<details class="faqs-item">
					<summary><?php echo esc_html( sprintf( '%1$d. %2$s', $index + 1, get_the_title( $faq_post ) ) ); ?></summary>
					<?php echo apply_filters( 'the_content', $faq_post->post_content ); ?>
				</details>
			<?php endforeach; ?>
		</div>
		<?php

		return trim( ob_get_clean() );
	}
}

if ( ! function_exists( 'deepwebstudio_register_hero_customizer_settings' ) ) {
	/**
	 * Register Hero slider image settings in the Customizer.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 *
	 * @return void
	 */
	function deepwebstudio_register_hero_customizer_settings( $wp_customize ) {
		$wp_customize->add_section(
			'deepwebstudio_homepage_hero',
			array(
				'title'       => __( 'Homepage Hero Slider', 'deepwebstudio' ),
				'description' => __( 'Upload slide images used in the homepage hero section.', 'deepwebstudio' ),
				'priority'    => 31,
			)
		);

		for ( $i = 1; $i <= 3; $i++ ) {
			$setting_id = 'deepwebstudio_hero_slide_' . $i . '_url';
			$wp_customize->add_setting(
				$setting_id,
				array(
					'type'              => 'theme_mod',
					'sanitize_callback' => 'esc_url_raw',
					'default'           => '',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					$setting_id,
					array(
						'label'    => sprintf( __( 'Hero Slide %d Image', 'deepwebstudio' ), $i ),
						'section'  => 'deepwebstudio_homepage_hero',
						'settings' => $setting_id,
					)
				)
				);
			}

			$wp_customize->add_section(
				'deepwebstudio_theme_media',
				array(
					'title'       => __( 'Theme Media', 'deepwebstudio' ),
					'description' => __( 'Upload theme placeholder images used across the storefront.', 'deepwebstudio' ),
					'priority'    => 32,
				)
			);

			$wp_customize->add_setting(
				'deepwebstudio_product_placeholder_image_url',
				array(
					'type'              => 'theme_mod',
					'sanitize_callback' => 'esc_url_raw',
					'default'           => '',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'deepwebstudio_product_placeholder_image_url',
					array(
						'label'    => __( 'Product Placeholder Image', 'deepwebstudio' ),
						'section'  => 'deepwebstudio_theme_media',
						'settings' => 'deepwebstudio_product_placeholder_image_url',
					)
				)
			);

			$wp_customize->add_setting(
				'deepwebstudio_header_logo_url',
				array(
					'type'              => 'theme_mod',
					'sanitize_callback' => 'esc_url_raw',
					'default'           => '',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'deepwebstudio_header_logo_url',
					array(
						'label'    => __( 'Header Logo Override', 'deepwebstudio' ),
						'section'  => 'deepwebstudio_theme_media',
						'settings' => 'deepwebstudio_header_logo_url',
					)
				)
			);

			$wp_customize->add_setting(
				'deepwebstudio_best_for_you_before_image_url',
				array(
					'type'              => 'theme_mod',
					'sanitize_callback' => 'esc_url_raw',
					'default'           => '',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'deepwebstudio_best_for_you_before_image_url',
					array(
						'label'    => __( 'Best For You - Before Image', 'deepwebstudio' ),
						'section'  => 'deepwebstudio_theme_media',
						'settings' => 'deepwebstudio_best_for_you_before_image_url',
					)
				)
			);

			$wp_customize->add_setting(
				'deepwebstudio_best_for_you_after_image_url',
				array(
					'type'              => 'theme_mod',
					'sanitize_callback' => 'esc_url_raw',
					'default'           => '',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'deepwebstudio_best_for_you_after_image_url',
					array(
						'label'    => __( 'Best For You - After Image', 'deepwebstudio' ),
						'section'  => 'deepwebstudio_theme_media',
						'settings' => 'deepwebstudio_best_for_you_after_image_url',
					)
				)
			);

			$wp_customize->add_setting(
				'deepwebstudio_best_for_you_before_alt_text',
				array(
					'type'              => 'theme_mod',
					'sanitize_callback' => 'sanitize_text_field',
					'default'           => __( 'Raw and natural moringa ingredients before blending', 'deepwebstudio' ),
				)
			);

			$wp_customize->add_control(
				'deepwebstudio_best_for_you_before_alt_text',
				array(
					'label'    => __( 'Best For You - Before Image Alt Text', 'deepwebstudio' ),
					'section'  => 'deepwebstudio_theme_media',
					'settings' => 'deepwebstudio_best_for_you_before_alt_text',
					'type'     => 'text',
				)
			);

			$wp_customize->add_setting(
				'deepwebstudio_best_for_you_after_alt_text',
				array(
					'type'              => 'theme_mod',
					'sanitize_callback' => 'sanitize_text_field',
					'default'           => __( 'Finished Minute Soups moringa blend in product packaging', 'deepwebstudio' ),
				)
			);

			$wp_customize->add_control(
				'deepwebstudio_best_for_you_after_alt_text',
				array(
					'label'    => __( 'Best For You - After Image Alt Text', 'deepwebstudio' ),
					'section'  => 'deepwebstudio_theme_media',
					'settings' => 'deepwebstudio_best_for_you_after_alt_text',
					'type'     => 'text',
				)
			);
		}
	}

add_action( 'customize_register', 'deepwebstudio_register_hero_customizer_settings' );

if ( ! function_exists( 'deepwebstudio_sanitize_footer_brand_mode' ) ) {
	/**
	 * Sanitize footer newsletter brand mode.
	 *
	 * @param mixed $value Raw option value.
	 *
	 * @return string
	 */
	function deepwebstudio_sanitize_footer_brand_mode( $value ) {
		$mode = strtolower( sanitize_text_field( (string) $value ) );

		if ( ! in_array( $mode, array( 'auto', 'logo', 'text' ), true ) ) {
			return 'auto';
		}

		return $mode;
	}
}

if ( ! function_exists( 'deepwebstudio_register_footer_customizer_settings' ) ) {
	/**
	 * Register footer settings in the Customizer.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 *
	 * @return void
	 */
	function deepwebstudio_register_footer_customizer_settings( $wp_customize ) {
		$wp_customize->add_section(
			'deepwebstudio_footer_settings',
			array(
				'title'       => __( 'Footer Settings', 'deepwebstudio' ),
				'description' => __( 'Customize footer newsletter branding and content.', 'deepwebstudio' ),
				'priority'    => 33,
			)
		);

		$wp_customize->add_setting(
			'deepwebstudio_footer_newsletter_brand_mode',
			array(
				'type'              => 'theme_mod',
				'sanitize_callback' => 'deepwebstudio_sanitize_footer_brand_mode',
				'default'           => 'auto',
			)
		);

		$wp_customize->add_control(
			'deepwebstudio_footer_newsletter_brand_mode',
			array(
				'label'    => __( 'Newsletter Brand Display', 'deepwebstudio' ),
				'section'  => 'deepwebstudio_footer_settings',
				'settings' => 'deepwebstudio_footer_newsletter_brand_mode',
				'type'     => 'select',
				'choices'  => array(
					'auto' => __( 'Auto (logo if available, else text)', 'deepwebstudio' ),
					'logo' => __( 'Logo only', 'deepwebstudio' ),
					'text' => __( 'Text only', 'deepwebstudio' ),
				),
			)
		);

		$wp_customize->add_setting(
			'deepwebstudio_footer_newsletter_logo_url',
			array(
				'type'              => 'theme_mod',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => '',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'deepwebstudio_footer_newsletter_logo_url',
				array(
					'label'    => __( 'Footer Newsletter Logo', 'deepwebstudio' ),
					'section'  => 'deepwebstudio_footer_settings',
					'settings' => 'deepwebstudio_footer_newsletter_logo_url',
				)
			)
		);

		$wp_customize->add_setting(
			'deepwebstudio_footer_newsletter_heading_text',
			array(
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => __( 'Newsletter', 'deepwebstudio' ),
			)
		);

		$wp_customize->add_control(
			'deepwebstudio_footer_newsletter_heading_text',
			array(
				'label'    => __( 'Newsletter Heading Text', 'deepwebstudio' ),
				'section'  => 'deepwebstudio_footer_settings',
				'settings' => 'deepwebstudio_footer_newsletter_heading_text',
				'type'     => 'text',
			)
		);

		$wp_customize->add_setting(
			'deepwebstudio_footer_newsletter_description',
			array(
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => __( 'Get wellness drops, brewing tips, and curated Minute Soups updates first.', 'deepwebstudio' ),
			)
		);

		$wp_customize->add_control(
			'deepwebstudio_footer_newsletter_description',
			array(
				'label'    => __( 'Newsletter Description', 'deepwebstudio' ),
				'section'  => 'deepwebstudio_footer_settings',
				'settings' => 'deepwebstudio_footer_newsletter_description',
				'type'     => 'textarea',
			)
		);

		$wp_customize->add_setting(
			'deepwebstudio_footer_newsletter_placeholder',
			array(
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => __( 'Enter your email', 'deepwebstudio' ),
			)
		);

		$wp_customize->add_control(
			'deepwebstudio_footer_newsletter_placeholder',
			array(
				'label'    => __( 'Email Field Placeholder', 'deepwebstudio' ),
				'section'  => 'deepwebstudio_footer_settings',
				'settings' => 'deepwebstudio_footer_newsletter_placeholder',
				'type'     => 'text',
			)
		);

		$wp_customize->add_setting(
			'deepwebstudio_footer_newsletter_button_text',
			array(
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => __( 'Subscribe', 'deepwebstudio' ),
			)
		);

		$wp_customize->add_control(
			'deepwebstudio_footer_newsletter_button_text',
			array(
				'label'    => __( 'Subscribe Button Text', 'deepwebstudio' ),
				'section'  => 'deepwebstudio_footer_settings',
				'settings' => 'deepwebstudio_footer_newsletter_button_text',
				'type'     => 'text',
			)
		);

		$wp_customize->add_setting(
			'deepwebstudio_footer_indiamart_url',
			array(
				'type'              => 'theme_mod',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => '',
			)
		);

		$wp_customize->add_control(
			'deepwebstudio_footer_indiamart_url',
			array(
				'label'       => __( 'IndiaMART URL', 'deepwebstudio' ),
				'description' => __( 'Add your IndiaMART profile/store URL to show its icon in the footer social links.', 'deepwebstudio' ),
				'section'     => 'deepwebstudio_footer_settings',
				'settings'    => 'deepwebstudio_footer_indiamart_url',
				'type'        => 'url',
			)
		);
	}
}

add_action( 'customize_register', 'deepwebstudio_register_footer_customizer_settings' );

if ( ! function_exists( 'deepwebstudio_filter_woocommerce_placeholder_img_src' ) ) {
	/**
	 * Override WooCommerce placeholder image from theme Customizer setting.
	 *
	 * @param string $src Current placeholder URL.
	 *
	 * @return string
	 */
	function deepwebstudio_filter_woocommerce_placeholder_img_src( $src ) {
		$custom_src = trim( (string) get_theme_mod( 'deepwebstudio_product_placeholder_image_url', '' ) );
		if ( '' !== $custom_src ) {
			return esc_url_raw( $custom_src );
		}

		return (string) $src;
	}
}

add_filter( 'woocommerce_placeholder_img_src', 'deepwebstudio_filter_woocommerce_placeholder_img_src' );

if ( ! function_exists( 'deepwebstudio_render_product_shortcode_block' ) ) {
	/**
	 * Prevent wpautop from corrupting the custom PDP shortcode output inside core/shortcode block.
	 *
	 * @param string $block_content Rendered block content.
	 * @param array  $block         Parsed block data.
	 *
	 * @return string
	 */
	function deepwebstudio_render_product_shortcode_block( $block_content, $block ) {
		if ( ! is_singular( 'product' ) ) {
			return $block_content;
		}

		if ( ! is_string( $block_content ) || '' === trim( $block_content ) ) {
			return $block_content;
		}

		if (
			false === strpos( $block_content, 'id="pdp-page"' ) &&
			false === strpos( $block_content, 'class="product-detail-page pdp-page"' )
		) {
			return $block_content;
		}

		return deepwebstudio_render_single_product();
	}
}

add_filter( 'render_block_core/shortcode', 'deepwebstudio_render_product_shortcode_block', 10, 2 );

if ( ! function_exists( 'deepwebstudio_render_blog_shortcode_block' ) ) {
	/**
	 * Prevent wpautop from corrupting the blog listing shortcode output inside core/shortcode block.
	 *
	 * @param string $block_content Rendered block content.
	 * @param array  $block         Parsed block data.
	 *
	 * @return string
	 */
	function deepwebstudio_render_blog_shortcode_block( $block_content, $block ) {
		if ( ! is_page( 'blog' ) ) {
			return $block_content;
		}

		if ( ! is_string( $block_content ) || '' === trim( $block_content ) ) {
			return $block_content;
		}

		if ( false === strpos( $block_content, 'class="blog-posts"' ) && false === strpos( $block_content, 'blog-post-card' ) ) {
			return $block_content;
		}

		return deepwebstudio_render_blog_posts();
	}
}

add_filter( 'render_block_core/shortcode', 'deepwebstudio_render_blog_shortcode_block', 11, 2 );

if ( ! function_exists( 'deepwebstudio_render_offer_banner_shortcode_block' ) ) {
	/**
	 * Prevent wpautop from corrupting offer-banner shortcode output inside core/shortcode block.
	 *
	 * @param string $block_content Rendered block content.
	 * @param array  $block         Parsed block data.
	 *
	 * @return string
	 */
	function deepwebstudio_render_offer_banner_shortcode_block( $block_content, $block ) {
		if ( ! is_front_page() ) {
			return $block_content;
		}

		if ( ! is_string( $block_content ) || '' === trim( $block_content ) ) {
			return $block_content;
		}

		if (
			false === strpos( $block_content, 'offer-code-banner__inner' ) &&
			false === strpos( $block_content, 'offer-code-banner__ticket-row' ) &&
			false === strpos( $block_content, 'data-offer-copy-button' )
		) {
			return $block_content;
		}

		return deepwebstudio_render_offer_code_banner();
	}
}

add_filter( 'render_block_core/shortcode', 'deepwebstudio_render_offer_banner_shortcode_block', 12, 2 );

if ( ! function_exists( 'deepwebstudio_render_before_after_shortcode_block' ) ) {
	/**
	 * Prevent wpautop from corrupting before-after shortcode output inside core/shortcode block.
	 *
	 * @param string $block_content Rendered block content.
	 * @param array  $block         Parsed block data.
	 *
	 * @return string
	 */
	function deepwebstudio_render_before_after_shortcode_block( $block_content, $block ) {
		if ( ! is_front_page() ) {
			return $block_content;
		}

		if ( ! is_string( $block_content ) || '' === trim( $block_content ) ) {
			return $block_content;
		}

		if (
			false === strpos( $block_content, 'before-after-section' ) &&
			false === strpos( $block_content, 'data-before-after' ) &&
			false === strpos( $block_content, 'before-after__divider' )
		) {
			return $block_content;
		}

		return deepwebstudio_render_before_after_section();
	}
}

add_filter( 'render_block_core/shortcode', 'deepwebstudio_render_before_after_shortcode_block', 13, 2 );

if ( ! function_exists( 'deepwebstudio_render_single_post_sidebar_shortcode_block' ) ) {
	/**
	 * Prevent wpautop from corrupting single-post sidebar shortcode output inside core/shortcode block.
	 *
	 * @param string $block_content Rendered block content.
	 * @param array  $block         Parsed block data.
	 *
	 * @return string
	 */
	function deepwebstudio_render_single_post_sidebar_shortcode_block( $block_content, $block ) {
		if ( ! is_singular( 'post' ) ) {
			return $block_content;
		}

		if ( ! is_string( $block_content ) || '' === trim( $block_content ) ) {
			return $block_content;
		}

		if ( false === strpos( $block_content, 'single-post-sidebar' ) ) {
			return $block_content;
		}

		return deepwebstudio_render_single_post_sidebar();
	}
}

add_filter( 'render_block_core/shortcode', 'deepwebstudio_render_single_post_sidebar_shortcode_block', 13, 2 );

if ( ! function_exists( 'deepwebstudio_render_faq_shortcode_block' ) ) {
	/**
	 * Prevent wpautop from corrupting FAQ shortcode output inside core/shortcode block.
	 *
	 * @param string $block_content Rendered block content.
	 * @param array  $block         Parsed block data.
	 *
	 * @return string
	 */
	function deepwebstudio_render_faq_shortcode_block( $block_content, $block ) {
		if ( ! is_page( 'faqs' ) ) {
			return $block_content;
		}

		if ( ! is_string( $block_content ) || '' === trim( $block_content ) ) {
			return $block_content;
		}

		if ( false === strpos( $block_content, 'class="faqs-list"' ) && false === strpos( $block_content, 'class="faqs-item"' ) ) {
			return $block_content;
		}

		return deepwebstudio_render_faqs();
	}
}

add_filter( 'render_block_core/shortcode', 'deepwebstudio_render_faq_shortcode_block', 14, 2 );

if ( ! function_exists( 'deepwebstudio_render_single_product' ) ) {
	/**
	 * Render a custom single-product layout from WooCommerce product data.
	 *
	 * @return string
	 */
	function deepwebstudio_render_single_product() {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) || ! is_singular( 'product' ) ) {
			return '';
		}

		$product_id = (int) get_queried_object_id();
		$product    = wc_get_product( $product_id );

		if ( ! $product ) {
			return '';
		}

		$product            = deepwebstudio_maybe_sync_product_review_data( $product );
		$review_count       = (int) $product->get_review_count();
		$rating_count       = (int) $product->get_rating_count();
		$average_rating     = (float) $product->get_average_rating();
		$rating_html        = wc_get_rating_html( $average_rating, $rating_count );
		$short_description_raw = trim( (string) $product->get_short_description() );
		$short_description     = '' !== $short_description_raw ? apply_filters( 'woocommerce_short_description', $short_description_raw ) : '';
		$full_description   = $product->get_description();
		$category_terms     = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
		$category_list      = ! is_wp_error( $category_terms ) ? implode( ', ', $category_terms ) : '';
		$stock_status       = $product->get_stock_status();
		$stock_message      = wc_get_stock_html( $product );
		$featured_image_id  = $product->get_image_id();
		$gallery_image_ids  = $product->get_gallery_image_ids();
		$max_quantity       = (int) $product->get_max_purchase_quantity();
		$max_quantity_attr  = $max_quantity > 0 ? (string) $max_quantity : '';
		$product_image_ids  = array();
		$product_attributes = $product->get_attributes();
		$related_ids        = wc_get_related_products( $product->get_id(), 3 );

		if ( $featured_image_id ) {
			$product_image_ids[] = $featured_image_id;
		}

		if ( ! empty( $gallery_image_ids ) ) {
			$product_image_ids = array_merge( $product_image_ids, $gallery_image_ids );
		}

		$product_image_ids = array_values( array_unique( array_map( 'intval', $product_image_ids ) ) );

		if ( empty( $product_image_ids ) ) {
			$product_image_ids[] = 0;
		}

		ob_start();
		?>
		<main id="pdp-page" class="product-detail-page pdp-page">
			<section class="product-detail" aria-labelledby="product-detail-title">
				<div class="product-detail__container">
					<div class="product-detail__layout">
						<div class="product-gallery" data-product-gallery>
							<div class="product-gallery__thumbnail-list" aria-label="Product images">
								<div class="product-gallery__thumbnail-scroller">
									<?php foreach ( $product_image_ids as $index => $image_id ) : ?>
										<?php
										$image_src = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_single' ) : wc_placeholder_img_src();
										$image_alt = $image_id ? get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : $product->get_name();
										?>
										<button class="product-gallery__thumbnail" type="button" data-product-thumb data-image="<?php echo esc_url( $image_src ); ?>" data-alt="<?php echo esc_attr( $image_alt ); ?>" aria-label="<?php echo esc_attr( sprintf( 'View product image %d', $index + 1 ) ); ?>" aria-current="<?php echo 0 === $index ? 'true' : 'false'; ?>">
											<img src="<?php echo esc_url( $image_src ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="lazy" />
										</button>
									<?php endforeach; ?>
								</div>
							</div>

							<div class="product-gallery__image-list">
								<div class="product-gallery__media">
									<img data-product-main-image src="<?php echo esc_url( $product_image_ids[0] ? wp_get_attachment_image_url( $product_image_ids[0], 'woocommerce_single' ) : wc_placeholder_img_src() ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="eager" />
								</div>
							</div>
						</div>

						<div class="product-detail__content product-info">
							<div class="product-info__block-item">
								<?php if ( ! empty( $category_list ) ) : ?>
									<p class="product-detail__kicker"><?php echo esc_html( $category_list ); ?></p>
								<?php endif; ?>
								<h1 id="product-detail-title" class="product-detail__title product-title"><?php echo esc_html( $product->get_name() ); ?></h1>
							</div>

							<?php if ( ! empty( $short_description ) ) : ?>
								<div class="product-info__block-item product-info__summary">
									<div class="product-info__short-description"><?php echo wp_kses_post( $short_description ); ?></div>
								</div>
							<?php endif; ?>

							<div class="product-info__block-item price-list">
								<div class="product-detail__rating" aria-label="<?php echo esc_attr( sprintf( 'Rated %1$s out of 5 based on %2$d reviews', $average_rating, $review_count ) ); ?>">
									<?php if ( ! empty( $rating_html ) ) : ?>
										<?php echo wp_kses_post( $rating_html ); ?>
									<?php else : ?>
										<span class="product-detail__rating-stars" aria-hidden="true">&#9734;&#9734;&#9734;&#9734;&#9734;</span>
									<?php endif; ?>
									<span class="product-detail__rating-count"><?php echo esc_html( $review_count > 0 ? sprintf( '(%d reviews)', $review_count ) : '(No reviews yet)' ); ?></span>
								</div>
							</div>

							<div class="product-detail__badges product-info__block-item feature-badge-list" aria-label="Product trust badges">
								<article class="product-detail__badge feature-badge" style="--background: 255 255 255; --text-color: 47 56 47; --border-color: 209 216 209;">
									<span class="product-detail__badge-icon" aria-hidden="true">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20.8 5.6a4.9 4.9 0 0 0-6.9 0L12 7.5l-1.9-1.9a4.9 4.9 0 0 0-6.9 6.9l1.9 1.9L12 21.3l6.9-6.9 1.9-1.9a4.9 4.9 0 0 0 0-6.9Z"></path></svg>
									</span>
									<div class="product-detail__badge-copy">
										<h2 class="product-detail__badge-title">100% Satisfaction Guarantee</h2>
									</div>
								</article>
								<article class="product-detail__badge feature-badge" style="--background: 255 255 255; --text-color: 47 56 47; --border-color: 209 216 209;">
									<span class="product-detail__badge-icon" aria-hidden="true">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M2.5 6.5h12v9h-12z"></path><path d="M14.5 9h3.8l3.2 3.2v3.3h-7z"></path><circle cx="7.5" cy="18.5" r="2"></circle><circle cx="17.5" cy="18.5" r="2"></circle></svg>
									</span>
									<div class="product-detail__badge-copy">
										<h2 class="product-detail__badge-title">Free shipping on eligible orders</h2>
									</div>
								</article>
								<article class="product-detail__badge feature-badge" style="--background: 255 255 255; --text-color: 47 56 47; --border-color: 209 216 209;">
									<span class="product-detail__badge-icon" aria-hidden="true">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8"></circle><path d="M4 12h16"></path><path d="M12 4c2.5 2.2 3.9 5 3.9 8S14.5 17.8 12 20c-2.5-2.2-3.9-5-3.9-8S9.5 6.2 12 4Z"></path></svg>
									</span>
									<div class="product-detail__badge-copy">
										<h2 class="product-detail__badge-title">Eco-friendly packaging</h2>
									</div>
								</article>
							</div>

							<div class="product-detail__purchase product-info__block-item">
								<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
									<form class="product-detail__cart-form" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype="multipart/form-data">
										<?php if ( ! empty( $stock_message ) ) : ?>
											<p class="product-detail__availability">
												<span class="product-detail__availability-dot" aria-hidden="true"></span>
												<?php echo esc_html( wp_strip_all_tags( $stock_message ) ); ?>
											</p>
										<?php endif; ?>
										<div class="product-detail__quantity" data-quantity-control>
											<div class="product-detail__quantity-controls">
												<button type="button" data-qty-decrement aria-label="Decrease quantity">-</button>
												<input data-qty-input type="number" name="quantity" min="<?php echo esc_attr( (string) max( 1, (int) $product->get_min_purchase_quantity() ) ); ?>" max="<?php echo esc_attr( $max_quantity_attr ); ?>" value="1" inputmode="numeric" aria-label="Quantity" />
												<button type="button" data-qty-increment aria-label="Increase quantity">+</button>
											</div>
											<span class="product-detail__quantity-label">Quantity</span>
										</div>
										<p class="product-detail__price product-detail__cta-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
										<input type="hidden" name="add-to-cart" value="<?php echo esc_attr( (string) $product->get_id() ); ?>" />
										<button class="product-detail__cta" type="submit"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></button>
									</form>
								<?php else : ?>
									<p class="product-detail__availability product-detail__availability--<?php echo esc_attr( $stock_status ); ?>">
										<?php echo ! empty( $stock_message ) ? esc_html( wp_strip_all_tags( $stock_message ) ) : esc_html__( 'Currently unavailable.', 'deepwebstudio' ); ?>
									</p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</section>

			<section class="product-insight" aria-labelledby="product-insight-title">
				<div class="product-insight__container">
					<div class="product-insight__layout">
						<div class="product-insight__main">
							<h2 id="product-insight-title" class="product-insight__kicker">About This Product</h2>
							<?php if ( ! empty( $short_description ) ) : ?>
								<div class="product-insight__supporting"><?php echo wp_kses_post( $short_description ); ?></div>
							<?php endif; ?>
							<?php if ( ! empty( $full_description ) ) : ?>
								<h3 class="product-insight__heading">Product Description</h3>
								<div class="product-insight__description"><?php echo wp_kses_post( wpautop( $full_description ) ); ?></div>
							<?php endif; ?>
							<?php if ( ! empty( $product_attributes ) ) : ?>
								<div class="product-insight__accordion" role="list" aria-label="Product details">
									<?php foreach ( $product_attributes as $attribute ) : ?>
										<?php
										if ( ! $attribute->get_visible() ) {
											continue;
										}

										$attribute_label  = wc_attribute_label( $attribute->get_name() );
										$attribute_values = '';

										if ( $attribute->is_taxonomy() ) {
											$values = wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) );
											if ( ! is_wp_error( $values ) ) {
												$attribute_values = implode( ', ', $values );
											}
										} else {
											$attribute_values = implode( ', ', $attribute->get_options() );
										}

										if ( '' === trim( $attribute_values ) ) {
											continue;
										}
										?>
										<details class="product-insight__item" role="listitem">
											<summary><span class="product-insight__item-label"><?php echo esc_html( strtoupper( $attribute_label ) ); ?></span></summary>
											<div class="product-insight__item-content"><p><?php echo esc_html( $attribute_values ); ?></p></div>
										</details>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<aside class="product-insight__sidebar" aria-label="Related products">
							<h3 class="product-insight__sidebar-title">Featured Items</h3>
							<div class="product-insight__featured-list">
								<?php foreach ( $related_ids as $related_id ) : ?>
									<?php $related_product = wc_get_product( $related_id ); ?>
									<?php if ( ! $related_product ) : ?>
										<?php continue; ?>
									<?php endif; ?>
									<article class="product-insight__featured">
										<a href="<?php echo esc_url( get_permalink( $related_product->get_id() ) ); ?>"><?php echo $related_product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
										<div class="product-insight__featured-content">
											<h4><a href="<?php echo esc_url( get_permalink( $related_product->get_id() ) ); ?>"><?php echo esc_html( $related_product->get_name() ); ?></a></h4>
											<p class="product-insight__featured-rating"><?php echo wp_kses_post( wc_get_rating_html( $related_product->get_average_rating() ) ); ?></p>
											<p class="product-insight__featured-price"><?php echo wp_kses_post( $related_product->get_price_html() ); ?></p>
										</div>
										<a class="product-insight__featured-add" href="<?php echo esc_url( get_permalink( $related_product->get_id() ) ); ?>">View</a>
									</article>
								<?php endforeach; ?>
							</div>
						</aside>
					</div>
				</div>

			</section>

			<section class="product-reviews" aria-label="<?php esc_attr_e( 'Customer reviews', 'deepwebstudio' ); ?>">
				<div class="product-reviews__container">
					<?php if ( function_exists( 'wc_reviews_enabled' ) && wc_reviews_enabled() && comments_open( $product->get_id() ) ) : ?>
						<?php
						$previous_product = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
						$GLOBALS['product'] = $product;
						comments_template();

						if ( null === $previous_product ) {
							unset( $GLOBALS['product'] );
						} else {
							$GLOBALS['product'] = $previous_product;
						}
						?>
					<?php else : ?>
						<div class="product-reviews__fallback">
							<h2><?php esc_html_e( 'Customer Reviews', 'deepwebstudio' ); ?></h2>
							<p><?php esc_html_e( 'Customer reviews are currently unavailable for this product.', 'deepwebstudio' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</section>
		</main>

		<section class="feature-band" aria-label="Why customers choose Minute Soups">
			<div class="feature-band__container">
				<article class="feature-band__item">
					<span class="feature-band__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none"><path d="M20.8 5.6a4.9 4.9 0 0 0-6.9 0L12 7.5l-1.9-1.9a4.9 4.9 0 0 0-6.9 6.9l1.9 1.9L12 21.3l6.9-6.9 1.9-1.9a4.9 4.9 0 0 0 0-6.9Z"></path></svg>
					</span>
					<h3 class="feature-band__title">100% Satisfaction Guarantee</h3>
					<p class="feature-band__text">Love it or we make it right - always risk free with Minute Soups.</p>
				</article>

				<article class="feature-band__item">
					<span class="feature-band__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none"><path d="M2.5 6.5h12v9h-12z"></path><path d="M14.5 9h3.8l3.2 3.2v3.3h-7z"></path><circle cx="7.5" cy="18.5" r="2"></circle><circle cx="17.5" cy="18.5" r="2"></circle></svg>
					</span>
					<h3 class="feature-band__title">Fast 2-3 Day Shipping</h3>
					<p class="feature-band__text">Quick dispatch with free shipping on qualifying orders above the threshold.</p>
				</article>

				<article class="feature-band__item">
					<span class="feature-band__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5c4.7 0 8.5 3.5 8.5 7.8S16.7 19 12 19c-1.4 0-2.8-.3-3.9-.8L4 20l1.3-3.4A7.3 7.3 0 0 1 3.5 11.3C3.5 7 7.3 3.5 12 3.5Z"></path></svg>
					</span>
					<h3 class="feature-band__title">Hands-on Customer Service</h3>
					<p class="feature-band__text">Questions about ingredients or orders? <a class="feature-band__link" href="/contact-us/">Contact us</a>.</p>
				</article>

				<article class="feature-band__item">
					<span class="feature-band__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none"><path d="M19.5 4.5s-6 .2-9.3 3.5-3.5 9.3-3.5 9.3 6-.2 9.3-3.5 3.5-9.3 3.5-9.3Z"></path><path d="M9 15c1.5 0 3 .5 4.1 1.6"></path></svg>
					</span>
					<h3 class="feature-band__title">Eco-friendly Packaging</h3>
					<p class="feature-band__text">Thoughtfully packed with lower-impact materials that are kinder to the planet.</p>
				</article>
			</div>
		</section>
		<?php

		$markup = ob_get_clean();
		$markup = preg_replace( '/>\s+</', '><', $markup );
		$markup = preg_replace( '/<p>(?:\s|&nbsp;)*<\/p>/', '', $markup );

		return is_string( $markup ) ? $markup : '';
	}
}

if ( ! function_exists( 'deepwebstudio_register_menus' ) ) {
	/**
	 * Register navigation menu locations.
	 *
	 * @return void
	 */
	function deepwebstudio_register_menus() {
		register_nav_menus(
			array(
				'primary_menu' => __( 'Primary Menu', 'deepwebstudio' ),
			)
		);
	}
}

add_action( 'after_setup_theme', 'deepwebstudio_register_menus' );

if ( ! function_exists( 'deepwebstudio_primary_menu_fallback' ) ) {
	/**
	 * Render fallback links when no primary menu is assigned.
	 *
	 * @return string
	 */
	function deepwebstudio_primary_menu_fallback() {
		$links = array(
			array(
				'label' => 'Home',
				'url'   => home_url( '/' ),
			),
			array(
				'label' => 'Shop',
				'url'   => home_url( '/shop/' ),
			),
			array(
				'label' => 'Our Story',
				'url'   => home_url( '/our-story/' ),
			),
			array(
				'label' => 'Contact Us',
				'url'   => home_url( '/contact-us/' ),
			),
			array(
				'label' => "FAQ's",
				'url'   => home_url( '/faqs/' ),
			),
			array(
				'label' => 'Blog',
				'url'   => home_url( '/blog/' ),
			),
		);

		$output = '<span class="luxury-header__menu-links">';
		foreach ( $links as $link ) {
			$output .= sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( $link['url'] ),
				esc_html( $link['label'] )
			);
		}
		$output .= '</span>';

		return $output;
	}
}

if ( ! function_exists( 'deepwebstudio_render_primary_menu' ) ) {
	/**
	 * Render primary menu items as plain anchors to match existing header markup.
	 *
	 * @return string
	 */
	function deepwebstudio_render_primary_menu() {
		if ( has_nav_menu( 'primary_menu' ) ) {
			$locations = get_nav_menu_locations();
			$menu_id   = isset( $locations['primary_menu'] ) ? (int) $locations['primary_menu'] : 0;

			if ( $menu_id > 0 ) {
				$menu_items = wp_get_nav_menu_items(
					$menu_id,
					array(
						'orderby' => 'menu_order',
					)
				);

				if ( ! empty( $menu_items ) ) {
					$blog_url = trailingslashit( home_url( '/blog/' ) );
					$home_url = trailingslashit( home_url( '/' ) );
					$has_blog = false;
					$has_home = false;
					$output_links = '';

					foreach ( $menu_items as $menu_item ) {
						if ( ! empty( $menu_item->menu_item_parent ) ) {
							continue;
						}

						$target = ! empty( $menu_item->target ) ? sprintf( ' target="%s"', esc_attr( $menu_item->target ) ) : '';
						$rel    = ! empty( $menu_item->xfn ) ? sprintf( ' rel="%s"', esc_attr( $menu_item->xfn ) ) : '';

						$output_links .= sprintf(
							'<a href="%1$s"%2$s%3$s>%4$s</a>',
							esc_url( $menu_item->url ),
							$target,
							$rel,
							esc_html( $menu_item->title )
						);

						if ( trailingslashit( (string) $menu_item->url ) === $home_url ) {
							$has_home = true;
						}

						if ( trailingslashit( (string) $menu_item->url ) === $blog_url ) {
							$has_blog = true;
						}
					}

					if ( ! $has_home ) {
						$output_links = sprintf(
							'<a href="%1$s">%2$s</a>',
							esc_url( $home_url ),
							esc_html__( 'Home', 'deepwebstudio' )
						) . $output_links;
					}

					if ( ! $has_blog ) {
						$output_links .= sprintf(
							'<a href="%1$s">%2$s</a>',
							esc_url( $blog_url ),
							esc_html__( 'Blog', 'deepwebstudio' )
						);
					}

					$output = '<span class="luxury-header__menu-links">' . $output_links . '</span>';

					if ( '<span class="luxury-header__menu-links"></span>' !== $output ) {
						return $output;
					}
				}
			}
		}

		return deepwebstudio_primary_menu_fallback();
	}
}

if ( ! function_exists( 'deepwebstudio_get_upload_asset_url' ) ) {
	/**
	 * Build uploads URL for a relative file path with filemtime cache-busting.
	 *
	 * @param string $relative_path Relative file path inside uploads.
	 *
	 * @return string
	 */
	function deepwebstudio_get_upload_asset_url( $relative_path ) {
		$relative_path = ltrim( trim( (string) $relative_path ), '/' );

		if ( '' === $relative_path ) {
			return '';
		}

		$upload_dir = wp_get_upload_dir();

		if (
			! is_array( $upload_dir ) ||
			empty( $upload_dir['basedir'] ) ||
			empty( $upload_dir['baseurl'] )
		) {
			return '';
		}

		$absolute_path = trailingslashit( (string) $upload_dir['basedir'] ) . $relative_path;

		if ( ! file_exists( $absolute_path ) ) {
			return '';
		}

		$asset_url = trailingslashit( (string) $upload_dir['baseurl'] ) . $relative_path;
		$file_mtime = filemtime( $absolute_path );

		if ( false !== $file_mtime ) {
			$asset_url = add_query_arg( 'ver', (string) $file_mtime, $asset_url );
		}

		return (string) $asset_url;
	}
}

if ( ! function_exists( 'deepwebstudio_render_header_brand' ) ) {
	/**
	 * Render header brand with custom logo support and text fallback.
	 *
	 * @return string
	 */
	function deepwebstudio_render_header_brand() {
		$home_url  = home_url( '/' );
		$site_name = get_bloginfo( 'name' );
		$custom_logo_url = trim( (string) get_theme_mod( 'deepwebstudio_header_logo_url', '' ) );
		$header_logo_candidates = array(
			(string) apply_filters( 'deepwebstudio_header_logo_relative_path', '2026/02/logowhite-scaled.webp' ),
			'2026/02/logowhite-scaled-1.webp',
			'2026/02/logowhite.png',
			'2026/02/Logo.webp',
		);

		if ( '' !== $custom_logo_url ) {
			$parsed_url = wp_parse_url( $custom_logo_url );
			$path       = isset( $parsed_url['path'] ) ? (string) $parsed_url['path'] : '';

			// Keep uploads path dynamic across domains (staging -> production).
			if ( '' !== $path && 0 === strpos( $path, '/wp-content/uploads/' ) ) {
				$custom_logo_url = home_url( $path );
				if ( isset( $parsed_url['query'] ) && '' !== (string) $parsed_url['query'] ) {
					$custom_logo_url .= '?' . (string) $parsed_url['query'];
				}
			}

			$custom_logo_url = esc_url_raw( $custom_logo_url );
			if ( '' !== $custom_logo_url ) {
				return sprintf(
					'<a class="luxury-header__brand luxury-header__brand--logo" href="%1$s" rel="home" aria-label="%2$s"><img class="luxury-header__brand-logo" src="%3$s" alt="%2$s" loading="eager" decoding="async" data-logo-source="theme_mod" /></a>',
					esc_url( $home_url ),
					esc_attr( $site_name ),
					esc_url( $custom_logo_url )
				);
			}
		}

		if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
			$logo_id = (int) get_theme_mod( 'custom_logo' );

			if ( $logo_id > 0 ) {
				$logo_url = (string) wp_get_attachment_image_url( $logo_id, 'full' );

				if ( '' !== trim( $logo_url ) ) {
					return sprintf(
						'<a class="luxury-header__brand luxury-header__brand--logo" href="%1$s" rel="home" aria-label="%2$s"><img class="luxury-header__brand-logo" src="%3$s" alt="%2$s" loading="eager" decoding="async" data-logo-source="custom_logo" /></a>',
						esc_url( $home_url ),
						esc_attr( $site_name ),
						esc_url( $logo_url )
					);
				}
			}
		}

		foreach ( $header_logo_candidates as $logo_path ) {
			$header_logo_url = deepwebstudio_get_upload_asset_url( $logo_path );

			if ( '' === $header_logo_url ) {
				continue;
			}

			return sprintf(
				'<a class="luxury-header__brand luxury-header__brand--logo" href="%1$s" rel="home" aria-label="%2$s"><img class="luxury-header__brand-logo" src="%3$s" alt="%2$s" loading="eager" decoding="async" data-logo-source="legacy" /></a>',
				esc_url( $home_url ),
				esc_attr( $site_name ),
				esc_url( $header_logo_url )
			);
		}

		return '';
	}
}

if ( ! function_exists( 'deepwebstudio_get_track_order_url' ) ) {
	/**
	 * Resolve the track-order page URL using the same fallback logic across theme areas.
	 *
	 * @return string
	 */
	function deepwebstudio_get_track_order_url() {
		$track_order_page = get_page_by_path( 'track-order', OBJECT, 'page' );

		if ( ! ( $track_order_page instanceof WP_Post ) ) {
			$track_order_page = get_page_by_path( 'track_order', OBJECT, 'page' );
		}

		$track_order_url = $track_order_page instanceof WP_Post ? get_permalink( $track_order_page ) : '';

		if ( ! is_string( $track_order_url ) || '' === trim( $track_order_url ) ) {
			$track_order_url = home_url( '/track-order/' );
		}

		return (string) $track_order_url;
	}
}

if ( ! function_exists( 'deepwebstudio_render_track_order_icon_link' ) ) {
	/**
	 * Render track-order icon link used in header template part.
	 *
	 * @return string
	 */
	function deepwebstudio_render_track_order_icon_link() {
		$track_order_url = deepwebstudio_get_track_order_url();

		return sprintf(
			'<a href="%1$s" aria-label="%2$s"><svg viewBox="0 0 24 24" fill="none"><path d="M2.5 6.5h12v9h-12z"></path><path d="M14.5 9h3.8l3.2 3.2v3.3h-7z"></path><circle cx="7.5" cy="18.5" r="2"></circle><circle cx="17.5" cy="18.5" r="2"></circle></svg></a>',
			esc_url( $track_order_url ),
			esc_attr__( 'Track Order', 'deepwebstudio' )
		);
	}
}

if ( ! function_exists( 'deepwebstudio_render_footer_track_order_link' ) ) {
	/**
	 * Render footer track-order list item using the same URL as header truck icon.
	 *
	 * @return string
	 */
	function deepwebstudio_render_footer_track_order_link() {
		return sprintf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( deepwebstudio_get_track_order_url() ),
			esc_html__( 'Track Your Order', 'deepwebstudio' )
		);
	}
}

if ( ! function_exists( 'deepwebstudio_render_footer_indiamart_icon' ) ) {
	/**
	 * Render footer IndiaMART social icon link.
	 *
	 * @return string
	 */
	function deepwebstudio_render_footer_indiamart_icon() {
		$indiamart_url = trim( (string) get_theme_mod( 'deepwebstudio_footer_indiamart_url', '' ) );
		$indiamart_url = esc_url_raw( $indiamart_url );

		if ( '' === $indiamart_url ) {
			return '';
		}

		return sprintf(
			'<a class="luxury-footer__social-link--indiamart" href="%1$s" aria-label="%2$s"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7.2 7.2v9.6"></path><path d="M10.8 16.8V7.2l3.2 4.3 3.2-4.3v9.6"></path></svg></a>',
			esc_url( $indiamart_url ),
			esc_attr__( 'IndiaMART', 'deepwebstudio' )
		);
	}
}

if ( ! function_exists( 'deepwebstudio_get_footer_newsletter_heading_text' ) ) {
	/**
	 * Get footer newsletter heading text from Customizer.
	 *
	 * @return string
	 */
	function deepwebstudio_get_footer_newsletter_heading_text() {
		$default_text = __( 'Newsletter', 'deepwebstudio' );
		$heading_text = trim( (string) get_theme_mod( 'deepwebstudio_footer_newsletter_heading_text', $default_text ) );

		if ( '' === $heading_text ) {
			return $default_text;
		}

		return $heading_text;
	}
}

if ( ! function_exists( 'deepwebstudio_get_footer_newsletter_description' ) ) {
	/**
	 * Get footer newsletter description from Customizer.
	 *
	 * @return string
	 */
	function deepwebstudio_get_footer_newsletter_description() {
		return trim(
			(string) get_theme_mod(
				'deepwebstudio_footer_newsletter_description',
				__( 'Get wellness drops, brewing tips, and curated Minute Soups updates first.', 'deepwebstudio' )
			)
		);
	}
}

if ( ! function_exists( 'deepwebstudio_get_footer_newsletter_placeholder' ) ) {
	/**
	 * Get footer newsletter email field placeholder from Customizer.
	 *
	 * @return string
	 */
	function deepwebstudio_get_footer_newsletter_placeholder() {
		$placeholder = trim( (string) get_theme_mod( 'deepwebstudio_footer_newsletter_placeholder', __( 'Enter your email', 'deepwebstudio' ) ) );

		if ( '' === $placeholder ) {
			return __( 'Enter your email', 'deepwebstudio' );
		}

		return $placeholder;
	}
}

if ( ! function_exists( 'deepwebstudio_get_footer_newsletter_button_text' ) ) {
	/**
	 * Get footer newsletter button text from Customizer.
	 *
	 * @return string
	 */
	function deepwebstudio_get_footer_newsletter_button_text() {
		$button_text = trim( (string) get_theme_mod( 'deepwebstudio_footer_newsletter_button_text', __( 'Subscribe', 'deepwebstudio' ) ) );

		if ( '' === $button_text ) {
			return __( 'Subscribe', 'deepwebstudio' );
		}

		return $button_text;
	}
}

if ( ! function_exists( 'deepwebstudio_render_footer_newsletter_column' ) ) {
	/**
	 * Render footer newsletter column with Customizer-controlled branding/content.
	 *
	 * @return string
	 */
	function deepwebstudio_render_footer_newsletter_column() {
		$description = deepwebstudio_get_footer_newsletter_description();
		$placeholder = deepwebstudio_get_footer_newsletter_placeholder();
		$button_text = deepwebstudio_get_footer_newsletter_button_text();

		ob_start();
		?>
		<section class="luxury-footer__column luxury-footer__column--newsletter">
			<?php echo wp_kses_post( deepwebstudio_render_footer_newsletter_logo() ); ?>
			<?php if ( '' !== $description ) : ?>
				<p class="luxury-footer__muted"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
			<form id="newsletter-signup" class="luxury-footer__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="deepwebstudio_subscribe_newsletter" />
				<input class="luxury-footer__honeypot" type="text" name="newsletter_company" value="" tabindex="-1" autocomplete="off" aria-hidden="true" />
				<input
					class="luxury-footer__input"
					type="email"
					name="newsletter_email"
					placeholder="<?php echo esc_attr( $placeholder ); ?>"
					aria-label="<?php esc_attr_e( 'Email address', 'deepwebstudio' ); ?>"
					required
				/>
				<button class="luxury-footer__subscribe" type="submit">
					<span><?php echo esc_html( $button_text ); ?></span>
				</button>
			</form>
		</section>
		<?php

		$output = (string) ob_get_clean();
		$output = preg_replace( '/>\s+</', '><', $output );

		if ( null === $output ) {
			return '';
		}

		return (string) $output;
	}
}

if ( ! function_exists( 'deepwebstudio_get_footer_newsletter_logo_id' ) ) {
	/**
	 * Resolve footer newsletter logo from Media Library in a deployment-safe way.
	 *
	 * @return int
	 */
	function deepwebstudio_get_footer_newsletter_logo_id() {
		$custom_logo_url = trim( (string) get_theme_mod( 'deepwebstudio_footer_newsletter_logo_url', '' ) );

		if ( '' !== $custom_logo_url ) {
			$logo_id = attachment_url_to_postid( $custom_logo_url );

			if ( $logo_id > 0 ) {
				return (int) $logo_id;
			}
		}

		$relative_paths = array(
			(string) apply_filters( 'deepwebstudio_footer_logo_relative_path', '2026/02/logoblack-scaled.webp' ),
			'2026/02/logoblack-scaled-1.webp',
			'2026/02/Logo.webp',
		);

		$relative_paths = array_filter(
			array_map(
				static function ( $path ) {
					return ltrim( trim( (string) $path ), '/' );
				},
				$relative_paths
			)
		);

		$upload_dir = wp_get_upload_dir();

		if ( ! empty( $upload_dir['baseurl'] ) ) {
			foreach ( $relative_paths as $relative_path ) {
				$candidate_url = trailingslashit( (string) $upload_dir['baseurl'] ) . $relative_path;
				$logo_id       = attachment_url_to_postid( $candidate_url );

				if ( $logo_id > 0 ) {
					return (int) $logo_id;
				}
			}
		}

		$candidate_filenames = array();
		foreach ( $relative_paths as $relative_path ) {
			$filename = trim( wp_basename( $relative_path ) );
			if ( '' !== $filename ) {
				$candidate_filenames[ $filename ] = $filename;
			}
		}

		$default_filename = trim( (string) apply_filters( 'deepwebstudio_footer_logo_filename', 'Logo.webp' ) );
		if ( '' !== $default_filename ) {
			$candidate_filenames[ $default_filename ] = $default_filename;
		}

		foreach ( $candidate_filenames as $filename ) {
			$attachment_ids = get_posts(
				array(
					'post_type'      => 'attachment',
					'post_status'    => 'inherit',
					'post_mime_type' => 'image',
					'fields'         => 'ids',
					'orderby'        => 'date',
					'order'          => 'DESC',
					'posts_per_page' => 1,
					'meta_query'     => array(
						array(
							'key'     => '_wp_attached_file',
							'value'   => '/' . $filename,
							'compare' => 'LIKE',
						),
					),
				)
			);

			if ( ! empty( $attachment_ids ) ) {
				return (int) $attachment_ids[0];
			}
		}

		return 0;
	}
}

if ( ! function_exists( 'deepwebstudio_render_footer_newsletter_logo' ) ) {
	/**
	 * Render the footer newsletter logo heading.
	 *
	 * @return string
	 */
	function deepwebstudio_render_footer_newsletter_logo() {
		$site_name    = get_bloginfo( 'name' );
		$home_url     = home_url( '/' );
		$logo_id      = deepwebstudio_get_footer_newsletter_logo_id();
		$heading_text = deepwebstudio_get_footer_newsletter_heading_text();
		$brand_mode   = deepwebstudio_sanitize_footer_brand_mode( get_theme_mod( 'deepwebstudio_footer_newsletter_brand_mode', 'auto' ) );
		$footer_logo_candidates = array(
			(string) apply_filters( 'deepwebstudio_footer_logo_relative_path', '2026/02/logoblack-scaled.webp' ),
			'2026/02/logoblack-scaled-1.webp',
			'2026/02/Logo.webp',
		);
		$footer_logo_url = '';

		if ( 'text' === $brand_mode ) {
			return sprintf(
				'<h2 class="luxury-footer__heading">%s</h2>',
				esc_html( $heading_text )
			);
		}

		$custom_logo_url = trim( (string) get_theme_mod( 'deepwebstudio_footer_newsletter_logo_url', '' ) );

		if ( '' !== $custom_logo_url ) {
			$footer_logo_url = esc_url_raw( $custom_logo_url );
		}

		if ( '' === $footer_logo_url && $logo_id > 0 ) {
			$footer_logo_url = (string) wp_get_attachment_image_url( $logo_id, 'full' );
		}

		if ( '' === $footer_logo_url && function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
			$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
			if ( $custom_logo_id > 0 ) {
				$footer_logo_url = (string) wp_get_attachment_image_url( $custom_logo_id, 'full' );
			}
		}

		if ( '' === $footer_logo_url ) {
			foreach ( $footer_logo_candidates as $logo_path ) {
				$footer_logo_url = deepwebstudio_get_upload_asset_url( $logo_path );
				if ( '' !== $footer_logo_url ) {
					break;
				}
			}
		}

		if ( '' === $footer_logo_url ) {
			return sprintf(
				'<h2 class="luxury-footer__heading">%s</h2>',
				esc_html( $heading_text )
			);
		}

		$logo_html = sprintf(
			'<img class="luxury-footer__newsletter-logo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
			esc_url( $footer_logo_url ),
			esc_attr( $site_name )
		);

		return sprintf(
			'<h2 class="luxury-footer__heading luxury-footer__heading--logo"><a class="luxury-footer__newsletter-brand" href="%1$s" rel="home" aria-label="%2$s">%3$s</a></h2>',
			esc_url( $home_url ),
			esc_attr( $site_name ),
			$logo_html
		);
	}
}

if ( ! function_exists( 'deepwebstudio_register_menu_shortcodes' ) ) {
	/**
	 * Register menu-related shortcodes.
	 *
	 * @return void
	 */
	function deepwebstudio_register_menu_shortcodes() {
		add_shortcode( 'deepwebstudio_primary_menu', 'deepwebstudio_render_primary_menu' );
		add_shortcode( 'deepwebstudio_header_brand', 'deepwebstudio_render_header_brand' );
		add_shortcode( 'deepwebstudio_footer_newsletter_column', 'deepwebstudio_render_footer_newsletter_column' );
		add_shortcode( 'deepwebstudio_footer_newsletter_logo', 'deepwebstudio_render_footer_newsletter_logo' );
		add_shortcode( 'deepwebstudio_footer_track_order_link', 'deepwebstudio_render_footer_track_order_link' );
		add_shortcode( 'deepwebstudio_footer_indiamart_icon', 'deepwebstudio_render_footer_indiamart_icon' );
		if ( ! shortcode_exists( 'deepwebstudio_track_order_icon_link' ) ) {
			add_shortcode( 'deepwebstudio_track_order_icon_link', 'deepwebstudio_render_track_order_icon_link' );
		}
	}
}

add_action( 'init', 'deepwebstudio_register_menu_shortcodes' );

if ( ! function_exists( 'deepwebstudio_customize_product_tabs' ) ) {
	/**
	 * Replace WooCommerce tabs with a custom accordion section.
	 *
	 * @return void
	 */
	function deepwebstudio_customize_product_tabs() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
		add_action( 'woocommerce_after_single_product_summary', 'deepwebstudio_render_product_accordion', 10 );
	}
}

add_action( 'wp', 'deepwebstudio_customize_product_tabs' );

if ( ! function_exists( 'deepwebstudio_render_product_accordion' ) ) {
	/**
	 * Render product details using a 70/30 editorial layout.
	 *
	 * @return void
	 */
	function deepwebstudio_render_product_accordion() {
		if ( ! is_product() ) {
			return;
		}

		global $product;

		if ( ! $product instanceof WC_Product ) {
			return;
		}

		$description = trim( (string) $product->get_description() );
		$sections    = array();

		if ( '' !== $description ) {
			$description_html = apply_filters( 'the_content', $description );
			$sections[]       = array(
				'title'   => __( 'Description', 'deepwebstudio' ),
				'content' => $description_html,
			);
		}

		ob_start();
		do_action( 'woocommerce_product_additional_information', $product );
		$additional_html = trim( ob_get_clean() );

		if ( '' !== wp_strip_all_tags( $additional_html ) ) {
			$sections[] = array(
				'title'   => __( 'Additional Information', 'deepwebstudio' ),
				'content' => $additional_html,
			);
		}

		if ( empty( $sections ) ) {
			return;
		}

		$primary_section   = $sections[0];
		$secondary_sections = array_slice( $sections, 1 );

		?>
		<section class="dws-product-details" aria-label="<?php echo esc_attr( sprintf( 'Product details for %s', $product->get_name() ) ); ?>">
			<div class="dws-product-details__layout">
				<div class="dws-product-details__primary">
					<h2 class="dws-product-details__heading"><?php echo esc_html( $primary_section['title'] ); ?></h2>
					<div class="dws-product-details__primary-content">
						<?php echo wp_kses_post( $primary_section['content'] ); ?>
					</div>
				</div>

				<?php if ( ! empty( $secondary_sections ) ) : ?>
					<aside class="dws-product-details__secondary" aria-label="<?php esc_attr_e( 'Secondary product details', 'deepwebstudio' ); ?>">
						<?php foreach ( $secondary_sections as $section ) : ?>
							<section class="dws-product-details__section">
								<h3 class="dws-product-details__section-heading"><?php echo esc_html( $section['title'] ); ?></h3>
								<div class="dws-product-details__section-content">
									<?php echo wp_kses_post( $section['content'] ); ?>
								</div>
							</section>
						<?php endforeach; ?>
					</aside>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
