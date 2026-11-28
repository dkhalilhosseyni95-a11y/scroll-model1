<?php
/**
 * Demo import: one button that fills the shop with the shipped MOON catalogue.
 *
 * @package Moon_Core
 */

defined( 'ABSPATH' ) || exit;

$moon_last_import = (int) get_option( 'moon_demo_imported', 0 );
$moon_products    = wp_count_posts( 'product' );
$moon_posts       = wp_count_posts( 'post' );
?>
<div class="wrap moon-admin" dir="rtl">
	<h1 class="moon-admin__title">
		<span class="moon-admin__mark">MOON</span>
		<?php esc_html_e( 'نصب دمو', 'moon-theme' ); ?>
	</h1>

	<?php Moon_Admin::notices(); ?>

	<div class="moon-dash__grid">
		<section class="moon-box moon-demo" data-moon-demo>
			<h2><?php esc_html_e( 'ایمپورت کامل سایت', 'moon-theme' ); ?></h2>
			<p>
				<?php esc_html_e( 'با یک کلیک، سایت با کاتالوگ دموی MOON پر می‌شود: دسته‌بندی‌ها، ۹ محصول با تصویر و سایز، ۳ مقاله مجله، برگه‌ها، منوها، بخش‌های صفحه اصلی و تنظیمات فروشگاه. همه‌چیز خودکار انجام می‌شود و تا پایان مراحل، پیشرفت را همین‌جا می‌بینید.', 'moon-theme' ); ?>
			</p>

			<ul class="moon-demo__list">
				<li><?php esc_html_e( 'محصولات با تصویر، قیمت، موجودی و تنوع سایز', 'moon-theme' ); ?></li>
				<li><?php esc_html_e( 'دسته‌بندی‌ها با تصویر و لینک صحیح کارت‌های صفحه اصلی', 'moon-theme' ); ?></li>
				<li><?php esc_html_e( 'مقاله‌های مجله با تصویر شاخص', 'moon-theme' ); ?></li>
				<li><?php esc_html_e( 'برگه‌های خانه، درباره ما، تماس، قوانین و حساب کاربری', 'moon-theme' ); ?></li>
				<li><?php esc_html_e( 'منوها، صفحه اصلی و تنظیمات ارز و تسویه‌حساب', 'moon-theme' ); ?></li>
			</ul>

			<div class="moon-demo__options">
				<label class="moon-checkbox">
					<input type="checkbox" name="replace" value="1" checked>
					<span><?php esc_html_e( 'محصولات، نوشته‌ها و دسته‌بندی‌های فعلی حذف و جایگزین شوند', 'moon-theme' ); ?></span>
				</label>
				<label class="moon-checkbox">
					<input type="checkbox" name="reset_design" value="1" checked>
					<span><?php esc_html_e( 'ظاهر و بخش‌های صفحه اصلی به حالت دمو بازگردند', 'moon-theme' ); ?></span>
				</label>
			</div>

			<p class="moon-field__desc">
				<?php esc_html_e( 'سفارش‌ها، مشتریان و تنظیمات پیامک و پرداخت دست‌نخورده می‌مانند.', 'moon-theme' ); ?>
			</p>

			<p>
				<button type="button" class="button button-primary button-hero" data-moon-demo-run><?php esc_html_e( 'شروع ایمپورت کامل', 'moon-theme' ); ?></button>
				<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'مشاهده سایت', 'moon-theme' ); ?></a>
			</p>

			<div class="moon-demo__progress" data-moon-demo-progress hidden>
				<div class="moon-demo__bar"><span data-moon-demo-bar style="width:0%"></span></div>
				<p class="moon-demo__status" data-moon-demo-status role="status" aria-live="polite"></p>
				<ul class="moon-demo__log" data-moon-demo-log></ul>
			</div>
		</section>

		<section class="moon-box">
			<h2><?php esc_html_e( 'وضعیت فعلی', 'moon-theme' ); ?></h2>
			<table class="widefat striped moon-table">
				<tbody>
					<tr>
						<th scope="row"><?php esc_html_e( 'محصولات', 'moon-theme' ); ?></th>
						<td data-moon-demo-count="products"><?php echo esc_html( number_format_i18n( (int) $moon_products->publish ) ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'مقاله‌ها', 'moon-theme' ); ?></th>
						<td data-moon-demo-count="posts"><?php echo esc_html( number_format_i18n( (int) $moon_posts->publish ) ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'آخرین ایمپورت', 'moon-theme' ); ?></th>
						<td>
							<?php
							echo $moon_last_import
								? esc_html( date_i18n( 'Y/m/d — H:i', $moon_last_import ) )
								: esc_html__( 'هنوز انجام نشده', 'moon-theme' );
							?>
						</td>
					</tr>
				</tbody>
			</table>
			<p class="moon-field__desc">
				<?php esc_html_e( 'ایمپورت دوباره امن است: محصولات و مقاله‌های موجود با همان نشانی دوباره ساخته نمی‌شوند.', 'moon-theme' ); ?>
			</p>
		</section>
	</div>
</div>
