<?php
/** Expandable, link-rich homepage SEO guide below the main footer. @package Netelec */
if ( ! is_front_page() ) { return; }
$netelec_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$netelec_contact_url = function_exists( 'netelec_page_url' ) ? netelec_page_url( 'contact' ) : home_url( '/contact/' );
$netelec_tree = function_exists( 'netelec_mega_menu_tree' ) ? netelec_mega_menu_tree() : array();
?>
<section class="section section--seo-content section--footer-seo" aria-labelledby="footer-seo-title">
    <div class="container">
        <div class="seo-content-box">
            <div class="seo-content-box__intro">
                <span class="seo-content-box__eyebrow">راهنمای خرید و انتخاب</span>
                <h2 id="footer-seo-title">راهنمای خرید تجهیزات شبکه از نت‌الک شاپ</h2>
                <p>برای راه‌اندازی یا توسعه یک شبکه پایدار، انتخاب تجهیزات باید براساس نوع کاربری، تعداد کاربران، سرعت موردنیاز و زیرساخت موجود انجام شود. در نت‌الک شاپ می‌توانید گروه‌های اصلی تجهیزات اکتیو و پسیو، فیبر نوری، نظارت تصویری، امنیت شبکه و ابزار نصب را از مسیرهای زیر بررسی کنید.</p>
            </div>
            <details class="seo-content-box__details">
                <summary><span>بیشتر بخوانید</span><span class="seo-content-box__summary-icon" aria-hidden="true">＋</span></summary>
                <div class="seo-content-box__body">
                    <h3>دسته‌بندی‌های فروشگاه</h3>
                    <?php if ( $netelec_tree ) : ?>
                        <div class="seo-content-box__category-grid">
                            <?php foreach ( $netelec_tree as $netelec_row ) : $netelec_term = $netelec_row['term']; ?>
                                <section class="seo-content-box__category">
                                    <h4><a href="<?php echo esc_url( get_term_link( $netelec_term ) ); ?>"><?php echo esc_html( $netelec_term->name ); ?></a></h4>
                                    <?php if ( $netelec_term->description ) : ?><p><?php echo esc_html( wp_strip_all_tags( $netelec_term->description ) ); ?></p><?php endif; ?>
                                    <ul>
                                        <?php foreach ( $netelec_row['children'] as $netelec_child ) : ?>
                                            <li><a href="<?php echo esc_url( get_term_link( $netelec_child ) ); ?>"><?php echo esc_html( $netelec_child->name ); ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </section>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <h3>برای انتخاب تجهیزات شبکه به چه نکاتی توجه کنیم؟</h3>
                    <p>در انتخاب روتر و مودم، نوع اتصال اینترنت، سرعت WAN و LAN، تعداد پورت‌ها، پوشش بی‌سیم و قابلیت‌هایی مانند VLAN و VPN را بررسی کنید. برای سوئیچ و اکسس‌پوینت، تعداد کاربران و دستگاه‌ها، سرعت uplink، پشتیبانی PoE و بودجه توان اهمیت دارد. مشخصات تبلیغاتی مانند سرعت بی‌سیم یا ظرفیت سوئیچینگ را با سناریوی واقعی استفاده مقایسه کنید.</p>
                    <p>در زیرساخت پسیو، رده کابل، جنس هادی، نوع شیلد، طول مسیر و سازگاری کابل با کیستون و پچ‌پنل بر کیفیت لینک اثر می‌گذارد. رک را نیز با توجه به ارتفاع یونیت، عمق مفید، تهویه، وزن تجهیزات و فضای توسعه انتخاب کنید. برای لینک فیبر نوری، نوع فیبر، طول موج، برد، سرعت و کانکتور باید در تمام اجزای مسیر با هم سازگار باشند.</p>
                    <p>در سامانه‌های نظارت تصویری، رزولوشن به‌تنهایی معیار کافی نیست؛ زاویه لنز، نور محیط، WDR، دید در شب، درجه حفاظت، نوع ضبط‌کننده، تعداد کانال و ظرفیت هارد را هم در نظر بگیرید. برای فایروال و گیت‌وی، توان عبوری در حالت فعال بودن قابلیت‌های امنیتی، تعداد WAN، نوع VPN و شرایط لایسنس را بررسی کنید. هنگام تهیه ابزار تست نیز نوع کانکتور و قابلیت اندازه‌گیری موردنیاز پروژه را مشخص کنید.</p>
                    <h3>مشخصات، قیمت و گارانتی</h3>
                    <p>در صفحه هر محصول، مدل و مشخصات درج‌شده را با نیاز پروژه و برگه فنی سازنده یا تأمین‌کننده تطبیق دهید. در کالاهای عمومی و بدون برند، ویژگی‌ها ممکن است با سری تولید یا تأمین‌کننده تغییر کنند؛ بنابراین مشخصات نهایی، اقلام همراه، قیمت، موجودی و مدت گارانتی باید پیش از سفارش تأیید شوند. برای کالاهای برنددار نیز نسخه سخت‌افزاری و منطقه عرضه می‌تواند در برخی ویژگی‌ها تفاوت ایجاد کند.</p>
                    <p>برای مشاهده همه کالاها به <a href="<?php echo esc_url( $netelec_shop_url ); ?>">فروشگاه تجهیزات شبکه</a> بروید. اگر درباره انتخاب مدل، سازگاری تجهیزات یا استعلام قیمت و موجودی سؤال دارید، از صفحه <a href="<?php echo esc_url( $netelec_contact_url ); ?>">تماس با نت‌الک شاپ</a> با کارشناسان فروش در ارتباط باشید.</p>
                </div>
            </details>
        </div>
    </div>
</section>
