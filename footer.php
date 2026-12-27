<footer class="ns-footer">

    <!-- تزئینات گل یاس (عکس‌های بدون پس‌زمینه خود را جایگزین کنید) -->
    <?php if (file_exists(get_template_directory() . '/assets/images/yas-flower-right.png')) : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/images/yas-flower-right.png" alt=""
        class="footer-floral footer-floral-top-right" loading="lazy"><?php endif; ?>
    <?php if (file_exists(get_template_directory() . '/assets/images/yas-flower-left.png')) : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/images/yas-flower-left.png" alt=""
        class="footer-floral footer-floral-bottom-left" loading="lazy"><?php endif; ?>

    <div class="footer-container">

        <!-- ستون اول: درباره فروشگاه و شبکه‌های اجتماعی -->
        <div class="footer-col footer-about">
            <h3 class="footer-logo">نسیم استایل</h3>
            <p class="footer-desc">
                نسیم استایل، پنجره‌ای به دنیای مد و زیبایی. ما با انتخاب بهترین و باکیفیت‌ترین متریال‌ها، استایلی متمایز
                و شیک را برای شما به ارمغان می‌آوریم. زیبایی شما، الهام‌بخش ماست.
            </p>

            <div class="footer-socials">
                <a href="https://www.instagram.com/bynasimstyle" target="_blank" rel="noopener" aria-label="اینستاگرام" class="social-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>
                <a href="https://t.me/bynasimstyle" target="_blank" rel="noopener" aria-label="تلگرام" class="social-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </a>
                <a href="https://ble.ir/bynasimstyle_support" target="_blank" rel="noopener" aria-label="بله" class="social-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z">
                        </path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- ستون دوم: دسترسی سریع -->
        <div class="footer-col footer-links">
            <h4 class="footer-title">دسترسی سریع</h4>
            <ul>
                <li><a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">فروشگاه</a></li>
                <li><a href="<?php echo esc_url(site_url('/blog/')); ?>">مجله استایل</a></li>
                <li><a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>">حساب کاربری من</a></li>
                <?php if (get_page_by_path('faq')) : ?><li><a href="<?php echo esc_url(site_url('/faq/')); ?>">سوالات متداول</a></li><?php endif; ?>
                <?php foreach (array('size-guide' => 'راهنمای سایز', 'shipping-returns' => 'ارسال و بازگشت کالا') as $slug => $label) : $pg = get_page_by_path($slug); if ($pg && 'publish' === $pg->post_status) : ?><li><a href="<?php echo esc_url(get_permalink($pg)); ?>"><?php echo esc_html($label); ?></a></li><?php endif; endforeach; ?>
                <?php foreach (array('play' => 'شب زمستانی نسیم') as $slug => $label) : $pg = get_page_by_path($slug); if ($pg && 'publish' === $pg->post_status) : ?><li><a href="<?php echo esc_url(get_permalink($pg)); ?>"><?php echo esc_html($label); ?></a></li><?php endif; endforeach; ?>
                <?php if (get_page_by_path('terms')) : ?><li><a href="<?php echo esc_url(site_url('/terms/')); ?>">قوانین و مقررات</a></li><?php endif; ?>
            </ul>
        </div>

        <!-- ستون سوم: اطلاعات تماس -->
        <div class="footer-col footer-contact">
            <h4 class="footer-title">ارتباط با ما</h4>
            <ul class="contact-list">
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                        </path>
                    </svg>
                    <span class="contact-label">موبایل</span>
                    <a class="contact-value" href="tel:+989367786351">09367786351</a>
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <span class="contact-label">ایمیل</span>
                    <a class="contact-value" href="mailto:bynasimstyle@gmail.com">bynasimstyle@gmail.com</a>
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span class="contact-label">آدرس</span>
                    <span class="contact-value">تهران، پاکدشت، گلها، خ مطهری، خ شقایق چهارم، خ شیرنژاد پلاک ۵۰</span>
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span class="contact-label">پشتیبانی</span>
                    <span class="contact-value">۲۴ ساعته، تمام روزهای هفته</span>
                </li>
            </ul>
        </div>

        <!-- ستون چهارم: نماد اعتماد (ای‌نماد) -->
        <div class="footer-col footer-trust">
            <h4 class="footer-title">نماد اعتماد</h4>
            <div class="trust-symbols">
                <!-- جایگاه ای‌نماد -->
                  <a class="enamad-box" referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=9128420&Code=u8ECPcdtJeRpnAL5XPcYFoGOWen3HJtS'><img referrerpolicy='origin' src='https://trustseal.enamad.ir/logo.aspx?id=9128420&Code=u8ECPcdtJeRpnAL5XPcYFoGOWen3HJtS' alt='' style='cursor:pointer' code='u8ECPcdtJeRpnAL5XPcYFoGOWen3HJtS'></a>

                <!-- جایگاه ساماندهی یا درگاه پرداخت -->
                <?php if (file_exists(get_template_directory() . '/assets/images/zarinpal-placeholder.png')) : ?>
                <span class="enamad-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/zarinpal-placeholder.png"
                        alt="درگاه پرداخت" loading="lazy">
                </span>
                <?php endif; ?>
            </div>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>



</body>

</html>