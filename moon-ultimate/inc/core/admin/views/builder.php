<?php
/**
 * Homepage builder: order, enable/disable, add, duplicate, delete, per-section
 * settings, draft preview and publish.
 *
 * Rows live in a draft option until "انتشار" is pressed, so a half-finished
 * layout is never shown to shoppers. Administrators can preview the draft with
 * `?moon_sections_preview=1`.
 *
 * @package Moon_Core
 */

defined( 'ABSPATH' ) || exit;

$moon_registry = Moon_Sections::registry();
$moon_rows     = Moon_Sections::draft_rows();
$moon_draft    = Moon_Sections::has_draft();

/**
 * Render one option control for a builder row.
 *
 * @param array  $field Field definition.
 * @param mixed  $value Current value.
 * @param string $name  Input name.
 */
$moon_option_field = function ( $field, $value, $name ) {
	$id   = 'moon_opt_' . md5( $name );
	$form = ' form="moon-builder-form"';
	?>
	<div class="moon-field moon-field--<?php echo esc_attr( $field['type'] ); ?>">
		<label class="moon-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
		<div class="moon-field__control">
			<?php if ( 'textarea' === $field['type'] ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="3"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_textarea( (string) $value ); ?></textarea>
			<?php elseif ( 'code' === $field['type'] ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="6" class="code moon-ltr" dir="ltr"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_textarea( (string) $value ); ?></textarea>
			<?php elseif ( 'checkbox' === $field['type'] ) : ?>
				<label class="moon-toggle">
					<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php checked( ! empty( $value ) ); ?>>
					<span><?php esc_html_e( 'فعال', 'moon-theme' ); ?></span>
				</label>
			<?php elseif ( 'select' === $field['type'] ) : ?>
				<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( (array) $field['options'] as $option_value => $option_label ) : ?>
						<option value="<?php echo esc_attr( (string) $option_value ); ?>" <?php selected( (string) $value, (string) $option_value ); ?>><?php echo esc_html( $option_label ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif ( 'color' === $field['type'] ) : ?>
				<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" class="moon-color" dir="ltr"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php elseif ( 'media' === $field['type'] ) : ?>
				<div class="moon-media" data-moon-media>
					<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) (int) $value ); ?>" data-moon-media-input<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<div class="moon-media__preview">
						<?php if ( (int) $value ) : ?>
							<?php echo wp_get_attachment_image( (int) $value, 'medium' ); ?>
						<?php endif; ?>
					</div>
					<button type="button" class="button" data-moon-media-select><?php esc_html_e( 'انتخاب تصویر', 'moon-theme' ); ?></button>
					<button type="button" class="button-link" data-moon-media-remove <?php echo (int) $value ? '' : 'hidden'; ?>><?php esc_html_e( 'حذف', 'moon-theme' ); ?></button>
				</div>
			<?php elseif ( 'number' === $field['type'] ) : ?>
				<input type="number" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" class="small-text" min="<?php echo esc_attr( (string) ( isset( $field['min'] ) ? $field['min'] : 0 ) ); ?>" max="<?php echo esc_attr( (string) ( isset( $field['max'] ) ? $field['max'] : 999999 ) ); ?>"<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php else : ?>
				<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" class="regular-text"<?php echo ! empty( $field['ltr'] ) ? ' dir="ltr"' : ''; ?><?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php endif; ?>

			<?php if ( ! empty( $field['desc'] ) ) : ?>
				<p class="moon-field__desc"><?php echo esc_html( $field['desc'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
};
?>
<div class="wrap moon-admin" dir="rtl">
	<h1 class="moon-admin__title">
		<span class="moon-admin__mark">MOON</span>
		<?php esc_html_e( 'صفحه‌ساز صفحه اصلی', 'moon-theme' ); ?>
	</h1>

	<?php Moon_Admin::notices(); ?>

	<form id="moon-builder-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="moon_builder">
		<?php wp_nonce_field( 'moon_builder' ); ?>
	</form>

	<div class="moon-builder-toolbar">
		<button type="submit" form="moon-builder-form" name="builder_action" value="save" class="button button-primary button-hero"><?php esc_html_e( 'ذخیره تغییرات', 'moon-theme' ); ?></button>
		<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'مشاهده صفحه اصلی', 'moon-theme' ); ?></a>
		<button type="button" class="button" data-moon-builder-expand><?php esc_html_e( 'بازکردن همه تنظیمات', 'moon-theme' ); ?></button>
		<button type="button" class="button" data-moon-builder-collapse><?php esc_html_e( 'بستن همه تنظیمات', 'moon-theme' ); ?></button>
		<button type="submit" form="moon-builder-form" name="builder_action" value="reset" class="button button-link-delete" data-moon-confirm="<?php esc_attr_e( 'صفحه اصلی به چیدمان پیش‌فرض بازگردد؟', 'moon-theme' ); ?>"><?php esc_html_e( 'بازگردانی پیش‌فرض', 'moon-theme' ); ?></button>
		<span class="moon-builder-toolbar__hint"><?php esc_html_e( 'ترتیب، فعال‌سازی و تنظیمات هر بخش با همین دکمه ذخیره می‌شود و بلافاصله روی سایت اعمال می‌شود.', 'moon-theme' ); ?></span>
	</div>

	<div class="moon-builder" data-moon-builder>
		<?php foreach ( $moon_rows as $moon_index => $moon_row ) : ?>
			<?php
			$moon_type = $moon_row['type'];
			$moon_def  = isset( $moon_registry[ $moon_type ] ) ? $moon_registry[ $moon_type ] : null;

			if ( ! $moon_def ) {
				continue;
			}

			$moon_prefix = 'rows[' . $moon_index . ']';
			?>
			<div class="moon-builder__row" data-moon-row data-type="<?php echo esc_attr( $moon_type ); ?>">
				<div class="moon-builder__head">
					<span class="moon-builder__grip" aria-hidden="true">☰</span>

					<input type="hidden" name="<?php echo esc_attr( $moon_prefix ); ?>[id]" value="<?php echo esc_attr( $moon_row['id'] ); ?>" form="moon-builder-form">

					<div class="moon-builder__text">
						<strong><?php echo esc_html( $moon_def['label'] ); ?></strong>
						<span><?php echo esc_html( $moon_def['desc'] ); ?></span>
					</div>

					<label class="moon-toggle moon-builder__toggle">
						<input type="checkbox" name="<?php echo esc_attr( $moon_prefix ); ?>[enabled]" value="1" form="moon-builder-form" <?php checked( ! empty( $moon_row['enabled'] ) ); ?>>
						<span><?php esc_html_e( 'نمایش', 'moon-theme' ); ?></span>
					</label>

					<span class="moon-builder__move">
						<button type="button" class="button" data-moon-move="up" aria-label="<?php esc_attr_e( 'انتقال به بالا', 'moon-theme' ); ?>">▲</button>
						<button type="button" class="button" data-moon-move="down" aria-label="<?php esc_attr_e( 'انتقال به پایین', 'moon-theme' ); ?>">▼</button>
					</span>
					<button type="button" class="button" data-moon-toggle-settings aria-expanded="false"><?php esc_html_e( 'تنظیمات', 'moon-theme' ); ?></button>

					<?php if ( empty( $moon_def['legacy'] ) ) : ?>
						<button type="submit" form="moon-builder-form" name="builder_action" value="duplicate:<?php echo esc_attr( $moon_row['id'] ); ?>" class="button" aria-label="<?php esc_attr_e( 'کپی بخش', 'moon-theme' ); ?>">⧉</button>
					<?php endif; ?>
					<button type="submit" form="moon-builder-form" name="builder_action" value="delete:<?php echo esc_attr( $moon_row['id'] ); ?>" class="button button-link-delete" data-moon-confirm="<?php esc_attr_e( 'این بخش حذف شود؟', 'moon-theme' ); ?>" aria-label="<?php esc_attr_e( 'حذف بخش', 'moon-theme' ); ?>">✕</button>
				</div>

				<div class="moon-builder__settings" data-moon-row-settings hidden>
					<?php if ( empty( $moon_def['fields'] ) ) : ?>
						<p class="moon-field__desc"><?php esc_html_e( 'محتوای این بخش در تنظیمات اختصاصی آن قرار دارد؛ از لینک زیر مستقیم به همان تنظیمات بروید.', 'moon-theme' ); ?></p>
						<?php
						$moon_setting_tabs = array(
							'hero' => 'hero', 'categories' => 'cats', 'rack' => 'rack', 'studio' => 'studio',
							'products' => 'products', 'campaign' => 'campaign', 'story' => 'story',
							'scrollstory' => 'chapters', 'testimonials' => 'voices',
							'journal' => 'journal', 'seo_intro' => 'seo_content',
						);
						if ( isset( $moon_setting_tabs[ $moon_type ] ) ) :
						?>
						<a class="button button-small" href="#moon-tab-<?php echo esc_attr( $moon_setting_tabs[ $moon_type ] ); ?>" data-moon-settings-link><?php esc_html_e( 'ویرایش محتوای این بخش', 'moon-theme' ); ?> ←</a>
						<?php endif; ?>
					<?php endif; ?>

					<div class="moon-fields moon-fields--compact">
						<?php foreach ( $moon_def['fields'] as $moon_field_def ) : ?>
							<?php
							$moon_key   = $moon_field_def['key'];
							$moon_value = isset( $moon_row['options'][ $moon_key ] ) ? $moon_row['options'][ $moon_key ] : ( isset( $moon_field_def['default'] ) ? $moon_field_def['default'] : '' );
							$moon_option_field( $moon_field_def, $moon_value, $moon_prefix . '[options][' . $moon_key . ']' );
							?>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="moon-builder__add">
		<label class="screen-reader-text" for="moon-section-type"><?php esc_html_e( 'نوع بخش جدید', 'moon-theme' ); ?></label>
		<select id="moon-section-type" name="section_type" form="moon-builder-form">
			<?php foreach ( $moon_registry as $moon_key => $moon_definition ) : ?>
				<option value="<?php echo esc_attr( $moon_key ); ?>"><?php echo esc_html( $moon_definition['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
		<button type="submit" form="moon-builder-form" name="builder_action" value="add" class="button button-primary"><?php esc_html_e( 'افزودن بخش', 'moon-theme' ); ?></button>

		<p class="moon-field__desc">
			<?php esc_html_e( 'بخش‌های طرح MOON (هیرو، رگال، استودیو، داستان اسکرولی…) محتوای خود را از تب‌های «صفحه اصلی» می‌خوانند. هر دکمه (افزودن، حذف، کپی، ذخیره) ابتدا تغییرات فرم را ذخیره می‌کند و نتیجه بلافاصله روی سایت دیده می‌شود. با دسته ☰ هر بخش را جابه‌جا کنید؛ ترتیب ذخیره‌شده همان ترتیب صفحه اصلی است.', 'moon-theme' ); ?>
		</p>
	</div>
</div>
