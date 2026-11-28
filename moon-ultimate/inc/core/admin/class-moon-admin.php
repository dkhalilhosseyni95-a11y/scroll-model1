<?php
/**
 * Admin panel: menu, pages, assets, save handlers and tools.
 *
 * The panel is schema driven: every page below renders the tabs and fields that
 * `Moon_Settings::schema()` declares, so a new option needs no new markup. The
 * three builder screens (homepage, footer, elements) have dedicated views.
 *
 * @package Moon_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * The MOON admin panel.
 */
class Moon_Admin {

	/**
	 * Capability required for every panel action.
	 */
	const CAP = 'manage_options';

	/**
	 * Hook registration.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_post_moon_tools', array( __CLASS__, 'handle_tools' ) );
	}

	/**
	 * Panel pages: slug => [label, view].
	 *
	 * @return array
	 */
	public static function pages() {
		$pages = array(
			'moon-theme'       => array( __( 'داشبورد', 'moon-theme' ), 'dashboard' ),
			// The companion importer owns demo installation to avoid two competing
			// screens that can replace content and reset homepage settings.
			'moon-homepage'    => array( __( 'صفحه اصلی', 'moon-theme' ), 'homepage' ),
			'moon-sample-products' => array( __( 'افزودن ۲۴ محصول نمونه', 'moon-theme' ), 'sample_products' ),
			'moon-design'      => array( __( 'ظاهر و طراحی', 'moon-theme' ), 'design' ),
			'moon-header'      => array( __( 'هدر', 'moon-theme' ), 'header' ),
			'moon-footer'      => array( __( 'فوتر', 'moon-theme' ), 'footer' ),
			'moon-shop'        => array( __( 'فروشگاه', 'moon-theme' ), 'shop' ),
			'moon-account-panel' => array( __( 'حساب کاربری', 'moon-theme' ), 'account' ),
			'moon-sms'         => array( __( 'ورود پیامکی', 'moon-theme' ), 'sms' ),
			'moon-blog'        => array( __( 'وبلاگ و مجله', 'moon-theme' ), 'blog' ),
			'moon-images'      => array( __( 'تنظیمات تصاویر', 'moon-theme' ), 'images' ),
			'moon-mobile'      => array( __( 'موبایل', 'moon-theme' ), 'mobile' ),
			'moon-performance' => array( __( 'عملکرد', 'moon-theme' ), 'performance' ),
			'moon-seo'         => array( __( 'سئو و کد سفارشی', 'moon-theme' ), 'seo' ),
			'moon-tools'       => array( __( 'ابزارها', 'moon-theme' ), 'tools' ),
			'moon-subscribers' => array( __( 'خبرنامه', 'moon-theme' ), 'subscribers' ),
		);

		return apply_filters( 'moon_admin_pages', $pages );
	}

	/**
	 * Register the admin menu.
	 */
	public static function menu() {
		$pages = self::pages();
		$first = true;

		foreach ( $pages as $slug => $page ) {
			$callback = array( __CLASS__, 'render_' . $page[1] );

			if ( $first ) {
				add_menu_page(
					__( 'MOON', 'moon-theme' ),
					__( 'MOON', 'moon-theme' ),
					self::CAP,
					$slug,
					$callback,
					'dashicons-star-filled',
					58
				);

				$first = false;
				continue;
			}

			add_submenu_page( 'moon-theme', $page[0], $page[0], self::CAP, $slug, $callback );
		}

	}

	/**
	 * Panel styles and scripts.
	 *
	 * @param string $hook Current page hook.
	 */
	public static function assets( $hook ) {
		$screen   = get_current_screen();
		$is_panel = 0 === strpos( (string) $hook, 'moon-' ) || false !== strpos( (string) $hook, 'moon-' );

		if ( ! $is_panel && ( ! $screen || ! in_array( $screen->post_type, array( 'moon_rack', 'moon_outfit' ), true ) ) ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_media();
		wp_enqueue_style( 'moon-core-admin', MOON_THEME_URI . '/assets/admin/core-admin.css', array( 'wp-color-picker' ), MOON_THEME_VERSION );
		wp_enqueue_script( 'moon-core-admin', MOON_THEME_URI . '/assets/admin/core-admin.js', array( 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ), MOON_THEME_VERSION, true );

		if ( false !== strpos( (string) $hook, 'moon-sample-products' ) ) {
			wp_enqueue_script( 'moon-sample-products-import', MOON_THEME_URI . '/assets/admin/sample-products-import.js', array(), MOON_THEME_VERSION, true );
			wp_localize_script( 'moon-sample-products-import', 'MoonSampleProducts', array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'moon_sample_products' ),
				'error' => __( 'افزودن محصولات متوقف شد. اتصال را بررسی و دوباره تلاش کنید.', 'moon-theme' ),
			) );
		}

		if ( false !== strpos( (string) $hook, 'moon-demo' ) ) {
			wp_enqueue_script( 'moon-demo-import', MOON_THEME_URI . '/assets/admin/demo-import.js', array(), MOON_THEME_VERSION, true );
			wp_localize_script( 'moon-demo-import', 'MoonDemo', array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'moon_demo_import' ),
				'error'   => __( 'ایمپورت متوقف شد. دوباره تلاش کنید.', 'moon-theme' ),
				'confirm' => __( 'همه محصولات، نوشته‌ها و دسته‌بندی‌های فعلی جایگزین می‌شوند. ادامه می‌دهید؟', 'moon-theme' ),
			) );
		}
	}

	/* ----------------------------------------------------------------------
	 * Views
	 * -------------------------------------------------------------------- */

	/**
	 * Dashboard.
	 */
	public static function render_dashboard() {
		self::guard();
		include MOON_THEME_CORE_DIR . 'admin/views/dashboard.php';
	}

	/**
	 * One-click demo import.
	 */
	public static function render_demo() {
		self::guard();
		if ( class_exists( 'Moon_Demo_Importer', false ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=moon-demo' ) );
			exit;
		}
		wp_die( esc_html__( 'برای نصب محتوای دمو، افزونه MOON Demo Importer را نصب و فعال کنید.', 'moon-theme' ) );
	}

	/**
	 * Homepage builder.
	 */
	public static function render_homepage() {
		self::guard();
		include MOON_THEME_CORE_DIR . 'admin/views/builder.php';
		self::render_settings_page( 'homepage' );
	}

	/**
	 * Non-destructive sample product catalogue installer.
	 */
	public static function render_sample_products() {
		self::guard();
		include MOON_THEME_CORE_DIR . 'admin/views/sample-products.php';
	}

	/**
	 * Design settings.
	 */
	public static function render_design() {
		self::guard();
		self::render_settings_page( 'design' );
	}

	/**
	 * Header settings.
	 */
	public static function render_header() {
		self::guard();
		self::render_settings_page( 'header' );
	}

	/**
	 * Footer builder + content.
	 */
	public static function render_footer() {
		self::guard();
		include MOON_THEME_CORE_DIR . 'admin/views/footer.php';
	}

	/**
	 * Shop settings.
	 */
	public static function render_shop() {
		self::guard();
		self::render_settings_page( 'shop' );
	}

	/**
	 * Account settings.
	 */
	public static function render_account() {
		self::guard();
		self::render_settings_page( 'account' );
	}

	/**
	 * Phone login and SMS provider.
	 */
	public static function render_sms() {
		self::guard();
		Moon_SMS_Admin::render();
	}

	/**
	 * Blog settings.
	 */
	public static function render_blog() {
		self::guard();
		self::render_settings_page( 'blog' );
	}

	/**
	 * Image settings.
	 */
	public static function render_images() {
		self::guard();
		self::render_settings_page( 'images' );
	}

	/**
	 * Mobile settings.
	 */
	public static function render_mobile() {
		self::guard();
		self::render_settings_page( 'mobile' );
	}

	/**
	 * Performance settings.
	 */
	public static function render_performance() {
		self::guard();
		self::render_settings_page( 'performance' );
	}

	/**
	 * SEO and custom code.
	 */
	public static function render_seo() {
		self::guard();
		self::render_settings_page( 'seo' );
	}

	/**
	 * Tools: export, import, reset, status.
	 */
	public static function render_tools() {
		self::guard();
		include MOON_THEME_CORE_DIR . 'admin/views/tools.php';
	}

	/**
	 * Newsletter subscribers.
	 */
	public static function render_subscribers() {
		self::guard();
		include MOON_THEME_CORE_DIR . 'admin/views/subscribers.php';
	}

	/**
	 * Shared settings page renderer.
	 *
	 * Inputs live inside tab panels but submit through one hidden form using
	 * the HTML5 `form` attribute, so a builder form on the same screen never
	 * nests inside the options form.
	 *
	 * @param string $page Page key in the schema.
	 */
	public static function render_settings_page( $page ) {
		$schema = Moon_Settings::schema();

		if ( ! isset( $schema[ $page ] ) ) {
			return;
		}

		$definition = $schema[ $page ];
		$options    = Moon_Settings::all();
		$first_tab  = key( $definition['tabs'] );
		?>
		<div class="wrap moon-admin" dir="rtl">
			<h1 class="moon-admin__title">
				<span class="moon-admin__mark">MOON</span>
				<?php echo esc_html( $definition['label'] ); ?>
			</h1>

			<?php self::notices(); ?>

			<form id="moon-options-form" method="post" action="options.php">
				<?php settings_fields( 'moon_options_group' ); ?>
				<input type="hidden" name="moon_options[moon_page]" value="<?php echo esc_attr( $page ); ?>">
			</form>

			<nav class="nav-tab-wrapper moon-admin__tabs" aria-label="<?php esc_attr_e( 'بخش‌های تنظیمات', 'moon-theme' ); ?>">
				<?php foreach ( $definition['tabs'] as $tab_key => $tab ) : ?>
					<a href="#moon-tab-<?php echo esc_attr( $tab_key ); ?>" class="nav-tab<?php echo $tab_key === $first_tab ? ' nav-tab-active' : ''; ?>" data-moon-tab><?php echo esc_html( $tab['label'] ); ?></a>
				<?php endforeach; ?>
			</nav>

			<?php foreach ( $definition['tabs'] as $tab_key => $tab ) : ?>
				<section class="moon-tab-panel<?php echo $tab_key === $first_tab ? ' is-active' : ''; ?>" id="moon-tab-<?php echo esc_attr( $tab_key ); ?>">
					<?php if ( ! empty( $tab['desc'] ) ) : ?>
						<p class="moon-panel-desc"><?php echo esc_html( $tab['desc'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $tab['fields'] ) ) : ?>
						<div class="moon-fields">
							<?php foreach ( $tab['fields'] as $field ) : ?>
								<?php
								$key   = $field['key'];
								$value = array_key_exists( $key, $options ) ? $options[ $key ] : $field['default'];
								self::field_row( $field, $value );
								?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>

			<div class="moon-admin__save">
				<button type="submit" form="moon-options-form" class="button button-primary button-hero"><?php esc_html_e( 'ذخیره تنظیمات', 'moon-theme' ); ?></button>
				<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'مشاهده سایت', 'moon-theme' ); ?></a>
				<a class="button button-link-delete" href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'moon_tools', 'moon_action' => 'reset', 'moon_page_key' => $page ), admin_url( 'admin-post.php' ) ), 'moon_tools' ) ); ?>" data-moon-confirm="<?php esc_attr_e( 'تنظیمات این صفحه به مقادیر پیش‌فرض بازگردد؟', 'moon-theme' ); ?>"><?php esc_html_e( 'بازگردانی این بخش', 'moon-theme' ); ?></a>
			</div>
		</div>
		<?php
	}

	/**
	 * Render a single field row.
	 *
	 * @param array $field Field definition.
	 * @param mixed $value Current value.
	 */
	public static function field_row( $field, $value ) {
		$key  = $field['key'];
		$name = 'moon_options[' . $key . ']';
		$id   = 'moon_field_' . $key;
		$type = $field['type'];
		$desc = isset( $field['desc'] ) ? $field['desc'] : '';
		$form = ' form="moon-options-form"';
		$ltr  = ! empty( $field['ltr'] );
		?>
		<div class="moon-field moon-field--<?php echo esc_attr( $type ); ?>">
			<label class="moon-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
			<div class="moon-field__control">
				<?php if ( 'textarea' === $type ) : ?>
					<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="4" class="large-text"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_textarea( (string) $value ); ?></textarea>
				<?php elseif ( 'code' === $type ) : ?>
					<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="8" class="large-text code moon-ltr" dir="ltr" spellcheck="false"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_textarea( (string) $value ); ?></textarea>
				<?php elseif ( 'checkbox' === $type ) : ?>
					<label class="moon-toggle">
						<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php checked( ! empty( $value ) ); ?>>
						<span><?php esc_html_e( 'فعال', 'moon-theme' ); ?></span>
					</label>
				<?php elseif ( 'checkboxes' === $type ) : ?>
					<?php $selected = array_filter( explode( ',', (string) $value ) ); ?>
					<div class="moon-checkgroup">
						<?php foreach ( (array) $field['options'] as $option_value => $option_label ) : ?>
							<label class="moon-checkbox">
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[]" value="<?php echo esc_attr( (string) $option_value ); ?>" <?php checked( in_array( (string) $option_value, $selected, true ) ); ?><?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span><?php echo esc_html( $option_label ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				<?php elseif ( 'sortable' === $type ) : ?>
					<?php
					$rows  = array();
					$parts = explode( ',', (string) $value );

					foreach ( $parts as $chunk ) {
						$pair = explode( ':', $chunk );

						if ( isset( $field['options'][ $pair[0] ] ) ) {
							$rows[ $pair[0] ] = ! empty( $pair[1] );
						}
					}

					foreach ( (array) $field['options'] as $option_value => $option_label ) {
						if ( ! isset( $rows[ $option_value ] ) ) {
							$rows[ $option_value ] = false;
						}
					}
					?>
					<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" data-moon-sortable-input<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<ul class="moon-sortable" data-moon-sortable>
						<?php foreach ( $rows as $option_value => $enabled ) : ?>
							<li class="moon-sortable__row" data-key="<?php echo esc_attr( (string) $option_value ); ?>">
								<span class="moon-sortable__grip" aria-hidden="true">☰</span>
								<label class="moon-toggle">
									<input type="checkbox" data-moon-sortable-toggle <?php checked( $enabled ); ?>>
									<span><?php echo esc_html( $field['options'][ $option_value ] ); ?></span>
								</label>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php elseif ( 'select' === $type ) : ?>
					<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php foreach ( (array) $field['options'] as $option_value => $option_label ) : ?>
							<option value="<?php echo esc_attr( (string) $option_value ); ?>" <?php selected( (string) $value, (string) $option_value ); ?>><?php echo esc_html( $option_label ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php elseif ( 'color' === $type ) : ?>
					<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" class="moon-color" dir="ltr"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php elseif ( 'media' === $type ) : ?>
					<div class="moon-media" data-moon-media data-type="image">
						<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) (int) $value ); ?>" data-moon-media-input<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<div class="moon-media__preview">
							<?php if ( (int) $value ) : ?>
								<?php echo wp_get_attachment_image( (int) $value, 'medium' ); ?>
							<?php endif; ?>
						</div>
						<button type="button" class="button" data-moon-media-select><?php esc_html_e( 'انتخاب تصویر', 'moon-theme' ); ?></button>
						<button type="button" class="button-link moon-media__remove" data-moon-media-remove <?php echo (int) $value ? '' : 'hidden'; ?>><?php esc_html_e( 'حذف', 'moon-theme' ); ?></button>
					</div>
				<?php elseif ( 'media_url' === $type ) : ?>
					<div class="moon-media" data-moon-media data-type="file" data-url-input>
						<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" class="regular-text moon-ltr" dir="ltr" data-moon-media-url<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<button type="button" class="button" data-moon-media-select><?php esc_html_e( 'انتخاب فایل', 'moon-theme' ); ?></button>
					</div>
				<?php elseif ( 'repeater' === $type ) : ?>
					<?php self::repeater_control( $field, self::repeater_rows( $value ), $name ); ?>
				<?php elseif ( 'number' === $type ) : ?>
					<input type="number" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" min="<?php echo esc_attr( (string) ( isset( $field['min'] ) ? $field['min'] : 0 ) ); ?>" max="<?php echo esc_attr( (string) ( isset( $field['max'] ) ? $field['max'] : 999999999 ) ); ?>" class="small-text"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php elseif ( 'url' === $type ) : ?>
					<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" class="regular-text moon-ltr" dir="ltr" placeholder="https://"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php else : ?>
					<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" class="regular-text"<?php echo $ltr ? ' dir="ltr"' : ''; ?><?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php endif; ?>

				<?php if ( $desc ) : ?>
					<p class="moon-field__desc"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Rows stored for a repeatable field.
	 *
	 * @param mixed $value Stored value.
	 * @return array
	 */
	public static function repeater_rows( $value ) {
		if ( is_string( $value ) ) {
			$decoded = json_decode( $value, true );
			$value   = is_array( $decoded ) ? $decoded : array();
		}

		if ( ! is_array( $value ) ) {
			return array();
		}

		return array_values( array_filter( $value, 'is_array' ) );
	}

	/**
	 * Repeatable field: a list of rows the owner can add, edit and remove.
	 *
	 * @param array  $field Field definition.
	 * @param array  $rows  Current rows.
	 * @param string $name  Input name prefix.
	 */
	public static function repeater_control( $field, $rows, $name ) {
		?>
		<div class="moon-repeater" data-moon-repeater>
			<?php // Marker so an empty list is saved as empty instead of keeping the old rows. ?>
			<input type="hidden" name="<?php echo esc_attr( $name ); ?>[__marker]" value="1" form="moon-options-form">

			<div class="moon-repeater__rows" data-moon-repeater-rows>
				<?php foreach ( $rows as $index => $row ) : ?>
					<?php self::repeater_row( $field, $row, $name . '[' . $index . ']' ); ?>
				<?php endforeach; ?>
			</div>

			<template data-moon-repeater-template>
				<?php self::repeater_row( $field, array(), $name . '[__i__]' ); ?>
			</template>

			<p class="moon-repeater__actions">
				<button type="button" class="button" data-moon-repeater-add><?php esc_html_e( 'افزودن مورد', 'moon-theme' ); ?></button>
				<?php if ( ! empty( $field['max'] ) ) : ?>
					<span class="moon-field__desc"><?php echo esc_html( sprintf( __( 'حداکثر %s مورد.', 'moon-theme' ), number_format_i18n( (int) $field['max'] ) ) ); ?></span>
				<?php endif; ?>
			</p>
		</div>
		<?php
	}

	/**
	 * One repeater row.
	 *
	 * @param array  $field Field definition.
	 * @param array  $row   Row values.
	 * @param string $name  Input name prefix.
	 */
	private static function repeater_row( $field, $row, $name ) {
		?>
		<div class="moon-repeater__row" data-moon-repeater-row>
			<span class="moon-builder__grip" aria-hidden="true">☰</span>

			<div class="moon-repeater__fields">
				<?php foreach ( (array) $field['fields'] as $sub ) : ?>
					<?php
					$sub_name  = $name . '[' . $sub['key'] . ']';
					$sub_value = isset( $row[ $sub['key'] ] ) ? $row[ $sub['key'] ] : ( isset( $sub['default'] ) ? $sub['default'] : '' );

					if ( 'hidden' === $sub['type'] ) {
						?>
						<input type="hidden" name="<?php echo esc_attr( $sub_name ); ?>" value="<?php echo esc_attr( (string) $sub_value ); ?>" form="moon-options-form">
						<?php
						continue;
					}

					self::repeater_input( $sub, $sub_value, $sub_name );
					?>
				<?php endforeach; ?>
			</div>

			<button type="button" class="button-link button-link-delete moon-repeater__remove" data-moon-repeater-remove aria-label="<?php esc_attr_e( 'حذف این مورد', 'moon-theme' ); ?>">✕</button>
		</div>
		<?php
	}

	/**
	 * One control inside a repeater row.
	 *
	 * @param array  $sub   Sub-field definition.
	 * @param mixed  $value Current value.
	 * @param string $name  Input name.
	 */
	private static function repeater_input( $sub, $value, $name ) {
		$type = isset( $sub['type'] ) ? $sub['type'] : 'text';
		$id   = 'moon_rep_' . md5( $name );
		$form = ' form="moon-options-form"';
		?>
		<div class="moon-repeater__field moon-repeater__field--<?php echo esc_attr( $type ); ?>">
			<label class="moon-repeater__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( isset( $sub['label'] ) ? $sub['label'] : '' ); ?></label>

			<?php if ( 'textarea' === $type ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="2"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_textarea( (string) $value ); ?></textarea>
			<?php elseif ( 'select' === $type ) : ?>
				<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( (array) $sub['options'] as $option_value => $option_label ) : ?>
						<option value="<?php echo esc_attr( (string) $option_value ); ?>" <?php selected( (string) $value, (string) $option_value ); ?>><?php echo esc_html( $option_label ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif ( 'media' === $type ) : ?>
				<div class="moon-media" data-moon-media>
					<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) (int) $value ); ?>" data-moon-media-input<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<div class="moon-media__preview">
						<?php if ( (int) $value ) : ?>
							<?php echo wp_get_attachment_image( (int) $value, 'thumbnail' ); ?>
						<?php endif; ?>
					</div>
					<button type="button" class="button" data-moon-media-select><?php esc_html_e( 'انتخاب تصویر', 'moon-theme' ); ?></button>
					<button type="button" class="button-link" data-moon-media-remove <?php echo (int) $value ? '' : 'hidden'; ?>><?php esc_html_e( 'حذف', 'moon-theme' ); ?></button>
				</div>
			<?php else : ?>
				<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" class="regular-text"<?php echo ! empty( $sub['ltr'] ) ? ' dir="ltr"' : ''; ?><?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render admin notices queued by handlers.
	 */
	public static function notices() {
		// Settings API feedback (options.php): success and validation errors.
		if ( isset( $_GET['settings-updated'] ) || isset( $_GET['settings-errors'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			settings_errors( 'moon_options_group' );
		}

		$notice = isset( $_GET['moon_notice'] ) ? sanitize_key( wp_unslash( $_GET['moon_notice'] ) ) : '';

		if ( ! $notice ) {
			return;
		}

		$messages = array(
			'saved'         => __( 'تنظیمات ذخیره شد و روی سایت اعمال شد.', 'moon-theme' ),
			'order'         => __( 'ترتیب ذخیره شد.', 'moon-theme' ),
			'added'         => __( 'بخش جدید اضافه شد و روی سایت نمایش داده می‌شود.', 'moon-theme' ),
			'duplicated'    => __( 'بخش کپی شد.', 'moon-theme' ),
			'deleted'       => __( 'بخش حذف شد.', 'moon-theme' ),
			'reset'         => __( 'صفحه اصلی به حالت پیش‌فرض بازگشت.', 'moon-theme' ),
			'footer-saved'  => __( 'ستون‌های فوتر ذخیره شد.', 'moon-theme' ),
			'footer-reset'  => __( 'ستون‌های فوتر به حالت پیش‌فرض بازگشت.', 'moon-theme' ),
			'exported'      => __( 'فایل تنظیمات ساخته شد.', 'moon-theme' ),
			'imported'      => __( 'تنظیمات با موفقیت وارد شد.', 'moon-theme' ),
			'import-failed' => __( 'فایل تنظیمات معتبر نبود؛ چیزی تغییر نکرد.', 'moon-theme' ),
			'backup'        => __( 'نسخه پشتیبان از تنظیمات ذخیره شد.', 'moon-theme' ),
			'restored'      => __( 'تنظیمات از نسخه پشتیبان بازگردانده شد.', 'moon-theme' ),
			'reset-all'     => __( 'همه تنظیمات به مقادیر پیش‌فرض بازگشتند.', 'moon-theme' ),
			'failed'        => __( 'عملیات انجام نشد؛ دسترسی یا nonce معتبر نبود.', 'moon-theme' ),
		);

		$class = in_array( $notice, array( 'failed', 'import-failed' ), true ) ? 'notice-error' : 'notice-success';

		printf(
			'<div class="notice %1$s is-dismissible"><p>%2$s</p></div>',
			esc_attr( $class ),
			esc_html( isset( $messages[ $notice ] ) ? $messages[ $notice ] : '' )
		);
	}

	/* ----------------------------------------------------------------------
	 * Tools
	 * -------------------------------------------------------------------- */

	/**
	 * Export, import, backup, restore and reset.
	 */
	public static function handle_tools() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'دسترسی کافی ندارید.', 'moon-theme' ), 403 );
		}

		check_admin_referer( 'moon_tools' );

		$action = isset( $_REQUEST['moon_action'] ) ? sanitize_key( wp_unslash( $_REQUEST['moon_action'] ) ) : '';
		$page   = isset( $_REQUEST['moon_page_key'] ) ? sanitize_key( wp_unslash( $_REQUEST['moon_page_key'] ) ) : 'all';

		switch ( $action ) {
			case 'export':
				$json = wp_json_encode( Moon_Settings::export(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );

				nocache_headers();
				header( 'Content-Type: application/json; charset=utf-8' );
				header( 'Content-Disposition: attachment; filename="moon-settings-' . gmdate( 'Ymd-His' ) . '.json"' );
				echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON download.
				exit;

			case 'backup':
				update_option( 'moon_settings_backup', array(
					'time' => time(),
					'data' => Moon_Settings::export(),
				), false );

				self::redirect( 'moon-tools', 'backup' );
				break;

			case 'restore':
				$backup = get_option( 'moon_settings_backup' );

				if ( is_array( $backup ) && ! empty( $backup['data'] ) ) {
					Moon_Settings::import( wp_json_encode( $backup['data'] ) );
					self::redirect( 'moon-tools', 'restored' );
				}

				self::redirect( 'moon-tools', 'failed' );
				break;

			case 'import':
				$file = isset( $_FILES['moon_import'] ) ? $_FILES['moon_import'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

				if ( empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) ) {
					self::redirect( 'moon-tools', 'import-failed' );
				}

				$raw    = file_get_contents( $file['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local upload.
				$result = Moon_Settings::import( (string) $raw );

				self::redirect( 'moon-tools', is_wp_error( $result ) ? 'import-failed' : 'imported' );
				break;

			case 'reset':
				Moon_Settings::reset( $page );
				self::redirect( self::slug_for( $page ), 'all' === $page ? 'reset-all' : 'saved' );
				break;
		}

		self::redirect( 'moon-tools', 'failed' );
	}

	/**
	 * Panel slug that shows one settings page.
	 *
	 * @param string $schema_key Page key in the schema.
	 * @return string
	 */
	public static function slug_for( $schema_key ) {
		foreach ( self::pages() as $slug => $page ) {
			if ( $page[1] === $schema_key ) {
				return $slug;
			}
		}

		return 'moon-theme';
	}

	/**
	 * Redirect back to a panel page with a notice.
	 *
	 * @param string $page   Page slug.
	 * @param string $notice Notice key.
	 */
	private static function redirect( $page, $notice ) {
		wp_safe_redirect( add_query_arg( 'moon_notice', $notice, moon_core_admin_url( $page ) ) );
		exit;
	}

	/**
	 * Capability guard.
	 */
	public static function guard() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'دسترسی کافی ندارید.', 'moon-theme' ), 403 );
		}
	}
}
