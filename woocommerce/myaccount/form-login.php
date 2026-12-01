<?php
/**
 * Login Form — Nasim Jasmine OTP
 * Override for: woocommerce/myaccount/form-login.php
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

do_action( 'woocommerce_before_customer_login_form' );
?>

<div class="ns-otp-wrap" id="ns-otp-app" dir="rtl">

    <!-- لوگو / گل یاس -->
   <!-- ============ هدر فانتزی تمام‌عرض ============ -->
<div class="ns-otp-hero">
    <!-- لایه‌های تزئینی SVG -->
    <svg class="ns-hero-bg" viewBox="0 0 440 200" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <!-- گرادیان پس‌زمینه اصلی -->
            <linearGradient id="heroBg" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#7e52a0"/>
                <stop offset="50%" stop-color="#9d6cc4"/>
                <stop offset="100%" stop-color="#654080"/>
            </linearGradient>

            <!-- گرادیان نور بالای صفحه -->
            <radialGradient id="heroGlow" cx="50%" cy="0%" r="80%">
                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.35"/>
                <stop offset="60%" stop-color="#ffffff" stop-opacity="0"/>
            </radialGradient>

            <!-- گرادیان دایره نوری -->
            <radialGradient id="heroOrb1" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#e8d0f5" stop-opacity="0.6"/>
                <stop offset="100%" stop-color="#e8d0f5" stop-opacity="0"/>
            </radialGradient>
            <radialGradient id="heroOrb2" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#c9a7e0" stop-opacity="0.5"/>
                <stop offset="100%" stop-color="#c9a7e0" stop-opacity="0"/>
            </radialGradient>

            <!-- گرادیان گلبرگ‌های تزئینی -->
            <radialGradient id="heroPetal" cx="30%" cy="25%" r="75%">
                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.5"/>
                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.1"/>
            </radialGradient>

            <!-- ماسک موج پایین -->
            <clipPath id="heroClip">
                <rect x="0" y="0" width="440" height="200" rx="24"/>
            </clipPath>
        </defs>

        <g clip-path="url(#heroClip)">
            <!-- پس‌زمینه گرادیان -->
            <rect width="440" height="200" fill="url(#heroBg)"/>

            <!-- نور بالای صفحه -->
            <rect width="440" height="200" fill="url(#heroGlow)"/>

            <!-- دایره‌های نوری محو -->
            <circle cx="80" cy="40" r="90" fill="url(#heroOrb1)"/>
            <circle cx="380" cy="160" r="110" fill="url(#heroOrb2)"/>
            <circle cx="220" cy="20" r="60" fill="url(#heroOrb2)"/>

            <!-- گلبرگ‌های تزئینی پراکنده -->
            <g opacity="0.7">
                <path d="M60 120C55 110 55 100 60 92C65 100 65 110 60 120Z" fill="url(#heroPetal)"/>
                <path d="M75 110C65 108 58 104 55 96C63 96 70 100 75 110Z" fill="url(#heroPetal)"/>
                <path d="M60 120C65 112 70 106 78 102C75 110 68 116 60 120Z" fill="url(#heroPetal)"/>
            </g>
            <g opacity="0.5" transform="translate(360 130) rotate(45)">
                <path d="M0 -14C-4 -7 -4 0 0 6C4 0 4 -7 0 -14Z" fill="url(#heroPetal)"/>
                <path d="M14 6C7 2 0 2 -6 6C0 10 7 10 14 6Z" fill="url(#heroPetal)"/>
                <path d="M0 26C4 19 4 12 0 6C-4 12 -4 19 0 26Z" fill="url(#heroPetal)"/>
                <path d="M-14 6C-7 10 0 10 6 6C0 2 -7 2 -14 6Z" fill="url(#heroPetal)"/>
            </g>

            <!-- ستاره‌های ریز -->
            <g fill="#fff" opacity="0.6">
                <circle cx="120" cy="40" r="1.5"/>
                <circle cx="320" cy="50" r="1"/>
                <circle cx="400" cy="30" r="1.5"/>
                <circle cx="180" cy="150" r="1"/>
                <circle cx="280" cy="170" r="1.5"/>
                <circle cx="40" cy="170" r="1"/>
            </g>

            <!-- موج پایین -->
            <path d="M0 170 Q110 150 220 170 T440 170 L440 200 L0 200 Z" fill="#ffffff" opacity="0.08"/>
            <path d="M0 180 Q110 165 220 180 T440 180 L440 200 L0 200 Z" fill="#ffffff" opacity="0.06"/>
        </g>
    </svg>

    <!-- محتوای روی هدر -->
    <div class="ns-hero-content">

        <!-- گل یاس سه‌بعدی بزرگ -->
        <div class="ns-hero-flower">
            <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <radialGradient id="heroFlowerPetal" cx="30%" cy="25%" r="75%">
                        <stop offset="0%" stop-color="#ffffff"/>
                        <stop offset="60%" stop-color="#f3e6fa"/>
                        <stop offset="100%" stop-color="#d8b8ea"/>
                    </radialGradient>
                    <radialGradient id="heroFlowerCenter" cx="35%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#fff8e7"/>
                        <stop offset="100%" stop-color="#f0d9a8"/>
                    </radialGradient>
                    <linearGradient id="heroFlowerGloss" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#fff" stop-opacity="0.8"/>
                        <stop offset="100%" stop-color="#fff" stop-opacity="0"/>
                    </linearGradient>
                    <filter id="heroFlowerShadow" x="-30%" y="-30%" width="160%" height="160%">
                        <feDropShadow dx="0" dy="3" stdDeviation="4" flood-color="#3a1f4d" flood-opacity="0.35"/>
                    </filter>
                </defs>

                <!-- گلبرگ‌های قطری پشت -->
                <path d="M56 20C50 24 46 30 44 36C50 34 56 30 56 20Z" fill="#a87dc8" opacity="0.7"/>
                <path d="M56 52C50 48 46 42 44 36C50 38 56 42 56 52Z" fill="#a87dc8" opacity="0.7"/>
                <path d="M24 52C30 48 34 42 36 36C30 38 24 42 24 52Z" fill="#a87dc8" opacity="0.7"/>
                <path d="M24 20C30 24 34 30 36 36C30 34 24 30 24 20Z" fill="#a87dc8" opacity="0.7"/>

                <!-- گلبرگ‌های اصلی -->
                <g filter="url(#heroFlowerShadow)">
                    <path d="M40 8C33 19 33 28 40 34C47 28 47 19 40 8Z" fill="url(#heroFlowerPetal)"/>
                    <path d="M66 36C55 29 46 29 40 36C46 43 55 43 66 36Z" fill="url(#heroFlowerPetal)"/>
                    <path d="M40 64C47 53 47 44 40 38C33 44 33 53 40 64Z" fill="url(#heroFlowerPetal)"/>
                    <path d="M14 36C25 43 34 43 40 36C34 29 25 29 14 36Z" fill="url(#heroFlowerPetal)"/>
                </g>

                <!-- هایلایت -->
                <path d="M40 12C36 19 36 25 39 30C40 26 40 20 40 12Z" fill="url(#heroFlowerGloss)"/>
                <path d="M60 36C53 32 47 32 42 35C46 36 52 36 60 36Z" fill="url(#heroFlowerGloss)" opacity="0.7"/>

                <!-- مرکز -->
                <circle cx="40" cy="36" r="6" fill="url(#heroFlowerCenter)"/>
                <circle cx="40" cy="34" r="3" fill="#fff" opacity="0.7"/>
                <circle cx="37" cy="34" r="1" fill="#b88fd4"/>
                <circle cx="43" cy="34" r="1" fill="#b88fd4"/>
                <circle cx="40" cy="39" r="1" fill="#b88fd4"/>
            </svg>
        </div>

        <!-- عنوان و زیرعنوان -->
        <h2 class="ns-hero-title">به پوشاک نسیم استایل خوش آمدید</h2>

    </div>

    <!-- قوس پایین هدر برای اتصال نرم به بدنه -->
    <svg class="ns-hero-curve" viewBox="0 0 440 40" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 0 Q220 40 440 0 L440 40 L0 40 Z" fill="#ffffff"/>
    </svg>
</div>

    <p class="ns-otp-sub">با شماره موبایل خود وارد شوید<br>رمز عبور لازم نیست، فقط پیامک کافیست</p>

    <div class="ns-otp-divider">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C9 5 9 8 12 10C15 8 15 5 12 2ZM22 12C19 9 16 9 14 12C16 15 19 15 22 12ZM12 22C15 19 15 16 12 14C9 16 9 19 12 22ZM2 12C5 15 8 15 10 12C8 9 5 9 2 12Z"/></svg>
    </div>

    <div class="ns-otp-msg" id="ns-otp-msg"></div>

    <!-- ============ مرحله ۱: شماره موبایل ============ -->
    <div class="ns-otp-step is-active" id="ns-step-phone">
        <div class="ns-otp-field">
            <label for="ns-otp-phone">شماره موبایل شما</label>
            <input
                type="tel"
                id="ns-otp-phone"
                class="ns-otp-input"
                placeholder="09123456789"
                maxlength="11"
                inputmode="numeric"
                autocomplete="tel"
                dir="ltr"
            >
        </div>
        <button type="button" class="ns-otp-btn" id="ns-otp-send">
            <span class="ns-otp-btn-text">دریافت کد تأیید</span>
            <span class="ns-otp-loader"></span>
        </button>
    </div>

    <!-- ============ مرحله ۲: کد تأیید ============ -->
    <div class="ns-otp-step" id="ns-step-code">
        <div class="ns-otp-phone-display">
            <span id="ns-otp-phone-show">—</span>
            <button type="button" id="ns-otp-edit-phone">ویرایش</button>
        </div>
        <div class="ns-otp-field">
            <label for="ns-otp-code">کد تأیید ۴ رقمی</label>
            <input
                type="tel"
                id="ns-otp-code"
                class="ns-otp-input is-code"
                placeholder="----"
                maxlength="4"
                inputmode="numeric"
                autocomplete="one-time-code"
                dir="ltr"
            >
        </div>
        <button type="button" class="ns-otp-btn" id="ns-otp-verify">
            <span class="ns-otp-btn-text">تأیید و ورود</span>
            <span class="ns-otp-loader"></span>
        </button>
        <button type="button" class="ns-otp-back" id="ns-otp-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            بازگشت به مرحله قبل
        </button>
        <div class="ns-otp-resend">
            کد را دریافت نکردید؟
            <button type="button" id="ns-otp-resend" disabled>ارسال مجدد (<span id="ns-otp-timer">60</span> ثانیه)</button>
        </div>
    </div>

</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>

<script>
(function($) {
    if (typeof jQuery === 'undefined') return;
    $(function() {
        var $msg       = $('#ns-otp-msg');
        var $stepPhone = $('#ns-step-phone');
        var $stepCode  = $('#ns-step-code');
        var $phone     = $('#ns-otp-phone');
        var $code      = $('#ns-otp-code');
        var $send      = $('#ns-otp-send');
        var $verify    = $('#ns-otp-verify');
        var $resend    = $('#ns-otp-resend');
        var $timerEl   = $('#ns-otp-timer');
        var currentPhone = '';
        var timerInt = null;
        var ajaxUrl = (window.woocommerce_params && woocommerce_params.ajax_url) || '<?php echo esc_js( admin_url( "admin-ajax.php" ) ); ?>';

        function showMsg(type, text) {
            $msg.removeClass('is-error is-success').addClass('is-visible ' + (type === 'error' ? 'is-error' : 'is-success')).text(text);
        }
        function clearMsg() { $msg.removeClass('is-visible is-error is-success').text(''); }
        function setStep(step) {
            $stepPhone.toggleClass('is-active', step === 'phone');
            $stepCode.toggleClass('is-active', step === 'code');
        }
        function normalizeNum(s) {
            s = String(s || '');
            return s.replace(/[۰-۹]/g, function(d){ return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); })
                    .replace(/[٠-٩]/g, function(d){ return '٠١٢٣٤٥٦٧٨٩'.indexOf(d); })
                    .replace(/\D/g, '');
        }
        function isValidPhone(p) { return /^09[0-9]{9}$/.test(p); }
        function setLoading($btn, loading) {
            $btn.toggleClass('is-loading', loading).prop('disabled', loading);
        }
        function startTimer(seconds) {
            if (timerInt) clearInterval(timerInt);
            var remain = seconds;
            $resend.prop('disabled', true).html('ارسال مجدد (<span id="ns-otp-timer">' + remain + '</span> ثانیه)');
            $timerEl = $('#ns-otp-timer');
            timerInt = setInterval(function() {
                remain--;
                $timerEl.text(remain);
                if (remain <= 0) {
                    clearInterval(timerInt);
                    $resend.prop('disabled', false).text('ارسال مجدد');
                }
            }, 1000);
        }

        $send.on('click', function() {
            var phone = normalizeNum($phone.val());
            if (!isValidPhone(phone)) {
                $phone.addClass('is-error');
                showMsg('error', 'شماره موبایل معتبر نیست. مثال: 09123456789');
                return;
            }
            $phone.removeClass('is-error');
            clearMsg();
            setLoading($send, true);
            $.post(ajaxUrl, { action: 'ns_otp_send', phone: phone }, function(res) {
                setLoading($send, false);
                if (res && res.success) {
                    currentPhone = phone;
                    $('#ns-otp-phone-show').text(phone);
                    setStep('code');
                    showMsg('success', 'کد تأیید ارسال شد. (کد آزمایشی: ' + res.data.debug_code + ')');
                    startTimer(60);
                    $code.val('').focus();
                } else {
                    showMsg('error', (res && res.data && res.data.message) || 'خطا در ارسال کد.');
                }
            }, 'json').fail(function() {
                setLoading($send, false);
                showMsg('error', 'خطا در ارتباط با سرور.');
            });
        });

        $verify.on('click', function() {
            var code = normalizeNum($code.val());
            if (code.length !== 6) {
                $code.addClass('is-error');
                showMsg('error', 'کد تأیید باید ۴ رقم باشد.');
                return;
            }
            $code.removeClass('is-error');
            clearMsg();
            setLoading($verify, true);
            $.post(ajaxUrl, { action: 'ns_otp_verify', phone: currentPhone, code: code }, function(res) {
                setLoading($verify, false);
                if (res && res.success) {
                    showMsg('success', 'ورود موفق! در حال انتقال...');
                    window.location.href = res.data.redirect || window.location.href;
                } else {
                    showMsg('error', (res && res.data && res.data.message) || 'کد وارد شده صحیح نیست.');
                }
            }, 'json').fail(function() {
                setLoading($verify, false);
                showMsg('error', 'خطا در ارتباط با سرور.');
            });
        });

        $('#ns-otp-edit-phone, #ns-otp-back').on('click', function() {
            setStep('phone');
            clearMsg();
            if (timerInt) { clearInterval(timerInt); $resend.prop('disabled', true); }
            $phone.focus();
        });

        $resend.on('click', function() {
            if ($resend.prop('disabled')) return;
            $resend.prop('disabled', true);
            clearMsg();
            $.post(ajaxUrl, { action: 'ns_otp_send', phone: currentPhone }, function(res) {
                if (res && res.success) {
                    showMsg('success', 'کد جدید ارسال شد. (کد آزمایشی: ' + res.data.debug_code + ')');
                    startTimer(60);
                } else {
                    showMsg('error', 'خطا در ارسال مجدد.');
                    $resend.prop('disabled', false);
                }
            }, 'json');
        });

        $phone.add($code).on('input', function() {
            var v = normalizeNum($(this).val());
            var max = $(this).attr('maxlength');
            if (max) v = v.slice(0, parseInt(max, 10));
            $(this).val(v).removeClass('is-error');
        });

        $phone.on('keydown', function(e){ if (e.key === 'Enter') { e.preventDefault(); $send.trigger('click'); } });
        $code.on('keydown',  function(e){ if (e.key === 'Enter') { e.preventDefault(); $verify.trigger('click'); } });
    });
})(jQuery);
</script>