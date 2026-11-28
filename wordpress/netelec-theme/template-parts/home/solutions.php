<?php
/**
 * Solution cards — mirrors the "solutions" section of web/src/pages/Home.tsx.
 *
 * @package Netelec
 */

$netelec_solutions = array(
	array(
		'icon'  => 'router',
		'title' => 'شبکه سازمانی',
		'desc'  => 'طراحی لایه دسترسی و هسته با سوئیچ مدیریتی، اکسس‌پوینت مرکزی و مسیریابی پایدار.',
		'items' => array( 'تفکیک VLAN و مدیریت متمرکز', 'PoE برای دوربین و اکسس‌پوینت' ),
		'slug'  => 'network-equipment',
		'label' => 'تجهیزات اکتیو',
	),
	array(
		'icon'  => 'fiber',
		'title' => 'زیرساخت فیبر نوری',
		'desc'  => 'ماژول، مبدل، پچ‌کورد و اتصالات فیبر برای مسیرهای پرسرعت و فاصله‌های طولانی.',
		'items' => array( 'انتخاب درست Single Mode و Multi Mode', 'سازگاری کانکتور LC و SC' ),
		'slug'  => 'fiber',
		'label' => 'تجهیزات فیبر نوری',
	),
	array(
		'icon'  => 'camera',
		'title' => 'دوربین مداربسته',
		'desc'  => 'دوربین تحت شبکه، دستگاه ضبط و ذخیره‌سازی متناسب با محیط و تعداد کانال.',
		'items' => array( 'محاسبه دقیق ظرفیت ضبط', 'تغذیه PoE و کاهش کابل‌کشی' ),
		'slug'  => 'cctv',
		'label' => 'دوربین و ضبط',
	),
);
?>
<section class="section section--flat">
	<div class="container">
		<?php netelec_section_head( 'تجهیزات شبکه را حرفه‌ای انتخاب کنید', '', 'انتخاب درست، به نوع کاربری و زیرساخت موجود بستگی دارد', 'راهکارها' ); ?>

		<div class="solutions">
			<?php foreach ( $netelec_solutions as $netelec_solution ) : ?>
				<?php
				$netelec_term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $netelec_solution['slug'], 'product_cat' ) : false;
				$netelec_url  = $netelec_term ? get_term_link( $netelec_term ) : ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) );
				?>
				<article class="solution">
					<span class="solution__icon"><?php netelec_icon( $netelec_solution['icon'] ); ?></span>
					<h3><?php echo esc_html( $netelec_solution['title'] ); ?></h3>
					<p><?php echo esc_html( $netelec_solution['desc'] ); ?></p>
					<ul class="solution__list">
						<?php foreach ( $netelec_solution['items'] as $netelec_item ) : ?>
							<li><?php netelec_icon( 'shield', 'nc-icon--sm' ); ?><?php echo esc_html( $netelec_item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="link" href="<?php echo esc_url( $netelec_url ); ?>"><?php echo esc_html( $netelec_solution['label'] ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
