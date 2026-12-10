<?php
/*
Template Name: تماس با ما | نسیم استایل
*/
get_header();
?>

<div class="ns-contact">

    <!-- ═══════════ HERO — چیدمان نامتقارن ═══════════ -->
    <section class="ns-hero">
        <div class="ns-container">
            <div class="ns-hero-grid">

                <div class="ns-hero-text reveal">
                    <span class="ns-hero-eyebrow">— تماس با ما</span>

                    <h1>
                        همراه شماییم<br>
                        برای یک تجربه خرید<br>
                        <span class="ns-hero-highlight">دلنشین‌تر 🌸</span>
                    </h1>

                    <p class="ns-hero-lead">
                        هر سؤالی دارید، هر سفارشی که می‌خواهید پیگیری کنید،
                        یا فقط می‌خواهید از تخفیف‌های تازه باخبر شوید —
                        ما همین‌جا هستیم.
                    </p>

                    <div class="ns-hero-cta">
                        <a href="#ns-support" class="ns-btn ns-btn--dark">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            گفتگو با پشتیبانی
                        </a>
                        <a href="https://balad.ir/p/6byWYXFI1Gi85T" target="_blank" rel="noopener"
                            class="ns-btn ns-btn--dark">
                            مسیر فروشگاه
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 12H5M12 19l-7-7 7-7" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="ns-hero-visual reveal">
                    <div class="ns-hero-photo">
                        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/stor1.jpg'); ?>"
                            alt="فروشگاه نسیم استایل" loading="lazy">
                    </div>

                    <div class="ns-hero-logo-badge">
                        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/logo.jpg'); ?>"
                            alt="نسیم استایل" loading="lazy">
                    </div>

                    <div class="ns-hero-note">
                        <span class="ns-hero-note-dot"></span>
                        پاسخگویی از ۹ صبح تا ۹ شب
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div class="ns-container">

        <!-- ═══════════ CONTACT — کارت‌های افقی ═══════════ -->
        <section class="ns-section" id="ns-support">
            <header class="ns-head reveal">
                <h2>از کدام راه راحت‌ترید؟</h2>
                <p>هر کدام را که خواستید انتخاب کنید — همه‌شان به ما می‌رسند.</p>
            </header>

            <div class="ns-contact-row">

                <a href="https://t.me/bynasimstyle_support" target="_blank" rel="noopener"
                    class="ns-contact-item reveal">
                    <div class="ns-contact-icon ns-contact-icon--tg">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                        </svg>
                    </div>
                    <div class="ns-contact-body">
                        <strong>پشتیبانی تلگرام</strong>
                        <span>سریع‌ترین راه برای پاسخ گرفتن</span>
                    </div>
                    <span class="ns-contact-go">→</span>
                </a>

                <a href="https://ble.ir/bynasimstyle_support" target="_blank" rel="noopener"
                    class="ns-contact-item reveal">
                    <div class="ns-contact-icon ns-contact-icon--bale">
                        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/bale.svg'); ?>"
                            alt="بله" loading="lazy">
                    </div>
                    <div class="ns-contact-body">
                        <strong>پشتیبانی بله</strong>
                        <span>پیگیری سفارش‌ها و مشاوره</span>
                    </div>
                    <span class="ns-contact-go">→</span>
                </a>

                <div class="ns-contact-item ns-contact-item--static reveal">
                    <div class="ns-contact-icon ns-contact-icon--pin">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div class="ns-contact-body">
                        <strong>فروشگاه حضوری</strong>
                        <span>پاکدشت، خیابان شیرنژاد، پلاک ۵۰</span>
                    </div>
                </div>

            </div>
        </section>

        <!-- ═══════════ SOCIAL ═══════════ -->
        <section class="ns-section">
            <header class="ns-head reveal">
                <h2>شبکه‌های اجتماعی نسیم استایل</h2>
                <p>محصولات جدید و تخفیف‌ها را اول از همه ببینید.</p>
            </header>

            <div class="ns-social-showcase">

                <a class="ns-social-tile ns-social-tile--ig reveal"
                    href="https://www.instagram.com/bynasimstyle?jplx=MXRia2RoMnhrZWJxcg==" target="_blank"
                    rel="noopener">
                    <div class="ns-tile-top">
                        <div class="ns-tile-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                            </svg>
                        </div>
                        <span class="ns-tile-badge">پرطرفدار</span>
                    </div>
                    <h3>اینستاگرام</h3>
                    <p>گالری محصولات و استایل‌های جدید</p>
                    <span class="ns-tile-link">
                        مشاهده پیج
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </span>
                </a>

                <a class="ns-social-tile ns-social-tile--tg reveal" href="https://t.me/bynasimstyle" target="_blank"
                    rel="noopener">
                    <div class="ns-tile-top">
                        <div class="ns-tile-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                            </svg>
                        </div>
                        <span class="ns-tile-badge">کانال رسمی</span>
                    </div>
                    <h3>کانال تلگرام</h3>
                    <p>محصولات جدید و اطلاع‌رسانی تخفیف‌ها</p>
                    <span class="ns-tile-link">
                        عضویت در کانال
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </span>
                </a>

                <a class="ns-social-tile ns-social-tile--bale reveal" href="https://ble.ir/bynasimstyle_support"
                    target="_blank" rel="noopener">
                    <div class="ns-tile-top">
                        <div class="ns-tile-icon ns-tile-icon--img">
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/bale.svg'); ?>"
                                alt="بله" loading="lazy">
                        </div>
                        <span class="ns-tile-badge">پشتیبانی</span>
                    </div>
                    <h3>بله</h3>
                    <p>پیگیری سفارش‌ها و پاسخگویی</p>
                    <span class="ns-tile-link">
                        دریافت پشتیبانی
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </span>
                </a>

                <a class="ns-social-tile ns-social-tile--map reveal" href="https://balad.ir/p/6byWYXFI1Gi85T"
                    target="_blank" rel="noopener">
                    <div class="ns-tile-top">
                        <div class="ns-tile-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <span class="ns-tile-badge">فروشگاه</span>
                    </div>
                    <h3>نشان مکان</h3>
                    <p>مسیریابی تا فروشگاه حضوری</p>
                    <span class="ns-tile-link">
                        مشاهده نقشه
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </span>
                </a>

            </div>
        </section>

        <!-- ═══════════ STORE — با ضرب‌المثل ═══════════ -->
        <section class="ns-store reveal">
            <div class="ns-store-grid">

                <div class="ns-store-photo">
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/stor1.jpg'); ?>"
                        alt="فروشگاه نسیم استایل" loading="lazy">
                    <div class="ns-store-photo-tag">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                        فروشگاه حضوری
                    </div>
                </div>

                <div class="ns-store-text">
                    <span class="ns-store-kicker">دیدار حضوری</span>

                    <h2>جنس خوب، خودش مشتری پیدا می‌کند</h2>

                    <p>
                        حرف راست را باید از نزدیک شنید. محصولات را ببینید،
                        پرو کنید، و با خیال راحت انتخاب کنید — ما مشتاق
                        دیدارتان هستیم.
                    </p>

                    <ul class="ns-store-points">
                        <li>پرو و انتخاب حضوری</li>
                        <li>مشاوره استایل رایگان</li>
                        <li>دسترسی و پارکینگ آسان</li>
                    </ul>

                    <div class="ns-store-foot">
                        <a href="https://balad.ir/p/6byWYXFI1Gi85T" target="_blank" rel="noopener"
                            class="ns-btn ns-btn--dark">
                            مسیریابی
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 12H5M12 19l-7-7 7-7" />
                            </svg>
                        </a>
                        <div class="ns-store-postal">
                            <span>کد پستی</span>
                            <strong>3391855916</strong>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ═══════════ CLOSING ═══════════ -->
        <section class="ns-closing reveal">
            <p class="ns-closing-line">نسیم استایل، همراه انتخاب‌های زیبای شما</p>
            <p class="ns-closing-sub">از اعتماد و همراهی‌تان سپاسگزاریم.</p>
        </section>

    </div>
</div>
<script>
    (function () {
        /* ---------- Reveal on scroll ---------- */
        var items = document.querySelectorAll('.ns-contact .reveal');
        if (items.length) {
            if (!('IntersectionObserver' in window)) {
                items.forEach(function (el) { el.classList.add('is-visible'); });
            } else {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
                items.forEach(function (el) { io.observe(el); });
            }
        }

        /* ---------- Smooth anchor scroll ---------- */
        var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function smoothScrollTo(targetY, duration) {
            var startY = window.pageYOffset;
            var diff = targetY - startY;
            var startTime = null;

            // easing: easeInOutCubic — نرم و طبیعی
            function easeInOutCubic(t) {
                return t < 0.5
                    ? 4 * t * t * t
                    : 1 - Math.pow(-2 * t + 2, 3) / 2;
            }

            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                var elapsed = timestamp - startTime;
                var progress = Math.min(elapsed / duration, 1);
                window.scrollTo(0, startY + diff * easeInOutCubic(progress));
                if (progress < 1) {
                    requestAnimationFrame(step);
                }
            }
            requestAnimationFrame(step);
        }

        document.querySelectorAll('.ns-contact a[href^="#"]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                var id = this.getAttribute('href');
                if (id === '#' || id.length < 2) return;

                var target = document.querySelector(id);
                if (!target) return;

                e.preventDefault();

                var headerOffset = 30; // فاصله از بالای صفحه
                var targetY = target.getBoundingClientRect().top
                    + window.pageYOffset
                    - headerOffset;

                if (prefersReduced) {
                    window.scrollTo(0, targetY);
                } else {
                    smoothScrollTo(targetY, 900); // 900ms = نرم و طبیعی
                }
            });
        });
    })();
</script>

<?php get_footer(); ?>