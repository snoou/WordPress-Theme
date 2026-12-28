<?php
/**
 * Login Form — Nasim Jasmine OTP
 * Override for: woocommerce/myaccount/form-login.php
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( is_user_logged_in() ) {
    wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
    exit;
}

do_action( 'woocommerce_before_customer_login_form' );

$ns_otp_length = absint( get_option( 'dig_otp_size', 6 ) );

if ( $ns_otp_length < 4 || $ns_otp_length > 10 ) {
    $ns_otp_length = 6;
}
?>

<div class="ns-otp-wrap" id="ns-otp-app" dir="rtl">

    <!-- هدر اختصاصی نسیم استایل -->
    <div class="ns-otp-hero">

        <svg class="ns-hero-bg" viewBox="0 0 440 200"
             preserveAspectRatio="xMidYMid slice"
             xmlns="http://www.w3.org/2000/svg">

            <defs>
                <linearGradient id="heroBg" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#7e52a0"/>
                    <stop offset="50%" stop-color="#9d6cc4"/>
                    <stop offset="100%" stop-color="#654080"/>
                </linearGradient>

                <radialGradient id="heroGlow" cx="50%" cy="0%" r="80%">
                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.35"/>
                    <stop offset="60%" stop-color="#ffffff" stop-opacity="0"/>
                </radialGradient>

                <radialGradient id="heroOrb1" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#e8d0f5" stop-opacity="0.6"/>
                    <stop offset="100%" stop-color="#e8d0f5" stop-opacity="0"/>
                </radialGradient>

                <radialGradient id="heroOrb2" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#c9a7e0" stop-opacity="0.5"/>
                    <stop offset="100%" stop-color="#c9a7e0" stop-opacity="0"/>
                </radialGradient>

                <radialGradient id="heroPetal" cx="30%" cy="25%" r="75%">
                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.5"/>
                    <stop offset="100%" stop-color="#ffffff" stop-opacity="0.1"/>
                </radialGradient>

                <clipPath id="heroClip">
                    <rect x="0" y="0" width="440" height="200" rx="24"/>
                </clipPath>
            </defs>

            <g clip-path="url(#heroClip)">

                <rect width="440" height="200" fill="url(#heroBg)"/>
                <rect width="440" height="200" fill="url(#heroGlow)"/>

                <circle cx="80" cy="40" r="90" fill="url(#heroOrb1)"/>
                <circle cx="380" cy="160" r="110" fill="url(#heroOrb2)"/>
                <circle cx="220" cy="20" r="60" fill="url(#heroOrb2)"/>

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

                <g fill="#fff" opacity="0.6">
                    <circle cx="120" cy="40" r="1.5"/>
                    <circle cx="320" cy="50" r="1"/>
                    <circle cx="400" cy="30" r="1.5"/>
                    <circle cx="180" cy="150" r="1"/>
                    <circle cx="280" cy="170" r="1.5"/>
                    <circle cx="40" cy="170" r="1"/>
                </g>

                <path d="M0 170 Q110 150 220 170 T440 170 L440 200 L0 200 Z"
                      fill="#ffffff" opacity="0.08"/>

                <path d="M0 180 Q110 165 220 180 T440 180 L440 200 L0 200 Z"
                      fill="#ffffff" opacity="0.06"/>

            </g>
        </svg>

        <div class="ns-hero-content">

            <div class="ns-hero-flower">

                <svg viewBox="0 0 80 80" fill="none"
                     xmlns="http://www.w3.org/2000/svg">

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
                            <feDropShadow dx="0" dy="3" stdDeviation="4"
                                          flood-color="#3a1f4d" flood-opacity="0.35"/>
                        </filter>
                    </defs>

                    <path d="M56 20C50 24 46 30 44 36C50 34 56 30 56 20Z" fill="#a87dc8" opacity="0.7"/>
                    <path d="M56 52C50 48 46 42 44 36C50 38 56 42 56 52Z" fill="#a87dc8" opacity="0.7"/>
                    <path d="M24 52C30 48 34 42 36 36C30 38 24 42 24 52Z" fill="#a87dc8" opacity="0.7"/>
                    <path d="M24 20C30 24 34 30 36 36C30 34 24 30 24 20Z" fill="#a87dc8" opacity="0.7"/>

                    <g filter="url(#heroFlowerShadow)">
                        <path d="M40 8C33 19 33 28 40 34C47 28 47 19 40 8Z" fill="url(#heroFlowerPetal)"/>
                        <path d="M66 36C55 29 46 29 40 36C46 43 55 43 66 36Z" fill="url(#heroFlowerPetal)"/>
                        <path d="M40 64C47 53 47 44 40 38C33 44 33 53 40 64Z" fill="url(#heroFlowerPetal)"/>
                        <path d="M14 36C25 43 34 43 40 36C34 29 25 29 14 36Z" fill="url(#heroFlowerPetal)"/>
                    </g>

                    <path d="M40 12C36 19 36 25 39 30C40 26 40 20 40 12Z" fill="url(#heroFlowerGloss)"/>
                    <path d="M60 36C53 32 47 32 42 35C46 36 52 36 60 36Z" fill="url(#heroFlowerGloss)" opacity="0.7"/>

                    <circle cx="40" cy="36" r="6" fill="url(#heroFlowerCenter)"/>
                    <circle cx="40" cy="34" r="3" fill="#fff" opacity="0.7"/>
                    <circle cx="37" cy="34" r="1" fill="#b88fd4"/>
                    <circle cx="43" cy="34" r="1" fill="#b88fd4"/>
                    <circle cx="40" cy="39" r="1" fill="#b88fd4"/>

                </svg>

            </div>

            <h2 class="ns-hero-title">به پوشاک نسیم استایل خوش آمدید</h2>

        </div>

        <svg class="ns-hero-curve" viewBox="0 0 440 40"
             preserveAspectRatio="none"
             xmlns="http://www.w3.org/2000/svg">

            <path d="M0 0 Q220 40 440 0 L440 40 L0 40 Z"
                  fill="#ffffff"/>

        </svg>

    </div>

    <p class="ns-otp-sub">
        با شماره موبایل خود وارد شوید<br>
        رمز عبور لازم نیست، فقط پیامک کافیست
    </p>

    <div class="ns-otp-divider">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C9 5 9 8 12 10C15 8 15 5 12 2ZM22 12C19 9 16 9 14 12C16 15 19 15 22 12ZM12 22C15 19 15 16 12 14C9 16 9 19 12 22ZM2 12C5 15 8 15 10 12C8 9 5 9 2 12Z"/>
        </svg>
    </div>

    <div class="ns-otp-msg" id="ns-otp-msg"></div>

    <!-- مرحله اول: شماره موبایل -->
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

    <!-- مرحله دوم: کد تأیید -->
    <div class="ns-otp-step" id="ns-step-code">

        <div class="ns-otp-phone-display">

            <span id="ns-otp-phone-show">—</span>

            <button type="button" id="ns-otp-edit-phone">
                ویرایش
            </button>

        </div>

        <div class="ns-otp-field">

            <label for="ns-otp-code">
                کد تأیید <?php echo esc_html( $ns_otp_length ); ?> رقمی
            </label>

            <input
                type="tel"
                id="ns-otp-code"
                class="ns-otp-input is-code"
                placeholder="<?php echo esc_attr( str_repeat( '-', $ns_otp_length ) ); ?>"
                maxlength="<?php echo esc_attr( $ns_otp_length ); ?>"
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

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">

                <polyline points="9 18 15 12 9 6"/>

            </svg>

            بازگشت به مرحله قبل

        </button>

        <div class="ns-otp-resend">

            کد را دریافت نکردید؟

            <button type="button" id="ns-otp-resend" disabled>
                ارسال مجدد (<span id="ns-otp-timer">60</span> ثانیه)
            </button>

        </div>

    </div>

</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>

<script>
(function ($) {
    'use strict';

    $(function () {

        var $msg       = $('#ns-otp-msg');
        var $stepPhone = $('#ns-step-phone');
        var $stepCode  = $('#ns-step-code');
        var $phone     = $('#ns-otp-phone');
        var $code      = $('#ns-otp-code');
        var $send      = $('#ns-otp-send');
        var $verify    = $('#ns-otp-verify');
        var $resend    = $('#ns-otp-resend');

        var ajaxUrl = '<?php echo esc_js(admin_url("admin-ajax.php")); ?>';
        var nonce = '<?php echo esc_js(wp_create_nonce("dig_form")); ?>';

        var currentPhone = '';
        var otpMode = '';
        var timerInt = null;

        var otpLength = <?php echo absint(get_option('dig_otp_size', 6)); ?>;

        $code.attr('maxlength', otpLength);

        $code.closest('.ns-otp-field')
            .find('label')
            .text('کد تأیید ' + otpLength + ' رقمی');

        $code.attr('placeholder', '•'.repeat(otpLength));

        function normalizeNum(value) {
            return String(value || '')
                .replace(/[۰-۹]/g, function (d) {
                    return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d);
                })
                .replace(/[٠-٩]/g, function (d) {
                    return '٠١٢٣٤٥٦٧٨٩'.indexOf(d);
                })
                .replace(/\D/g, '');
        }

        function showMsg(type, message) {
            $msg
                .removeClass('is-error is-success')
                .addClass('is-visible ' + (type === 'error' ? 'is-error' : 'is-success'))
                .text(message);
        }

        function clearMsg() {
            $msg
                .removeClass('is-visible is-error is-success')
                .text('');
        }

        function setLoading($button, loading) {
            $button
                .toggleClass('is-loading', loading)
                .prop('disabled', loading);
        }

        function setStep(step) {
            $stepPhone.toggleClass('is-active', step === 'phone');
            $stepCode.toggleClass('is-active', step === 'code');
        }

        function ajaxRequest(data) {
            data.json = 1;

            return $.ajax({
                url: ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: data
            });
        }

        function getPhoneData(loginType) {
            return {
                countrycode: '+98',
                mobileNo: currentPhone.substring(1),
                csrf: nonce,
                login: loginType,
                json: 1
            };
        }

        function startTimer(seconds) {
            if (timerInt) {
                clearInterval(timerInt);
            }

            var remain = seconds;

            $resend
                .prop('disabled', true)
                .html('ارسال مجدد (<span id="ns-otp-timer">' + remain + '</span> ثانیه)');

            var $timer = $('#ns-otp-timer');

            timerInt = setInterval(function () {
                remain--;

                $timer.text(remain);

                if (remain <= 0) {
                    clearInterval(timerInt);
                    $resend.prop('disabled', false).text('ارسال مجدد');
                }

            }, 1000);
        }

        function handleError(xhr) {
            var message = 'خطا در ارتباط با سرور. لطفاً دوباره تلاش کنید.';

            if (xhr.responseJSON) {
                message =
                    xhr.responseJSON.message ||
                    (xhr.responseJSON.data && xhr.responseJSON.data.message) ||
                    (xhr.responseJSON.data && xhr.responseJSON.data.msg) ||
                    message;
            }

            showMsg('error', message);
        }

        // ==========================================
        // ارسال کد: ابتدا بررسی ورود، سپس ثبت‌نام
        // ==========================================

        $send.on('click', function () {

            var phone = normalizeNum($phone.val());

            if (!/^09[0-9]{9}$/.test(phone)) {
                $phone.addClass('is-error');
                showMsg('error', 'شماره موبایل معتبر نیست. مثال: 09123456789');
                return;
            }

            $phone.removeClass('is-error');
            clearMsg();

            currentPhone = phone;

            setLoading($send, true);

            // ابتدا بررسی می‌کنیم کاربر قبلاً ثبت‌نام کرده یا نه
            ajaxRequest({
                action: 'digits_check_mob',
                ...getPhoneData(1)
            })

            .done(function (res) {

                // کاربر جدید است؛ مسیر ثبت‌نام را اجرا می‌کنیم
                if (res && String(res.code) === '-11') {

                    ajaxRequest({
                        action: 'digits_check_mob',
                        ...getPhoneData(2)
                    })

                   .done(function (registerRes) {

    setLoading($send, false);


    if (registerRes && String(registerRes.code) === '1') {

        otpMode = 'register';
        showOtpStep();

    } else {

        var errorMessage = 'ارسال کد ثبت‌نام ناموفق بود.';

        if (registerRes) {
            errorMessage =
                registerRes.message ||
                (registerRes.data && registerRes.data.message) ||
                (registerRes.data && registerRes.data.msg) ||
                (registerRes.data && registerRes.data.code
                    ? 'خطای Digits با کد ' + registerRes.data.code
                    : '') ||
                (registerRes.code !== undefined
                    ? 'خطای Digits با کد ' + registerRes.code
                    : '') ||
                errorMessage;
        }

        showMsg('error', errorMessage);

    }

})
                    .fail(function (xhr) {
                        setLoading($send, false);
                        handleError(xhr);
                    });

                    return;
                }

                // کاربر قبلاً ثبت‌نام کرده است
                setLoading($send, false);

                if (res && String(res.code) === '1') {

                    otpMode = 'login';
                    showOtpStep();

                } else {

                    showMsg(
                        'error',
                        (res && res.message) ||
                        'امکان ارسال کد تأیید وجود ندارد.'
                    );

                }

            })

            .fail(function (xhr) {
                setLoading($send, false);
                handleError(xhr);
            });

        });

        var otpAbort;
function readSms() {
    // تکمیل خودکار کد از پیامک (اندروید). آیفون با autocomplete="one-time-code" پیشنهاد می‌دهد
    if (!('OTPCredential' in window)) return;
    if (otpAbort) otpAbort.abort();
    otpAbort = new AbortController();
    navigator.credentials.get({ otp: { transport: ['sms'] }, signal: otpAbort.signal })
        .then(function (o) { if (o) $code.val(o.code).trigger('input'); })
        .catch(function () {});
}
var sentCode = '';
$code.on('input', function () {
    var c = normalizeNum($code.val());
    if (c.length === otpLength && c !== sentCode) { sentCode = c; setTimeout(function () { $verify.trigger('click'); }, 150); }
});
// شماره‌ای که در پاپ‌آپ عضویت وارد شده
try {
    var p = sessionStorage.getItem('nsPhone');
    if (p) { sessionStorage.removeItem('nsPhone'); $phone.val(p).trigger('input'); setTimeout(function () { $send.trigger('click'); }, 300); }
} catch (e) {}

function showOtpStep() {
    sentCode = '';

            $('#ns-otp-phone-show').text(currentPhone);

            $code.val('');

            setStep('code');

            showMsg(
                'success',
                'کد تأیید برای شماره موبایل شما ارسال شد.'
            );

            startTimer(60);

            $code.focus();
    readSms();

        }

        // ==========================================
        // تأیید کد و ورود یا ثبت‌نام
        // ==========================================

        $verify.on('click', function () {

            var code = normalizeNum($code.val());

            if (code.length !== otpLength) {

                $code.addClass('is-error');

                showMsg(
                    'error',
                    'کد تأیید باید ' + otpLength + ' رقم باشد.'
                );

                return;
            }

            $code.removeClass('is-error');

            clearMsg();

            setLoading($verify, true);

            // مسیر ورود کاربران قبلی
            if (otpMode === 'login') {

                ajaxRequest({
                    action: 'digits_verifyotp_login',
                    countrycode: '+98',
                    mobileNo: currentPhone.substring(1),
                    csrf: nonce,
                    otp: code,
                    dtype: 1,
                    rememberMe: 'true'
                })

                .done(function (res) {

                    setLoading($verify, false);

                    if (res && res.success && res.data) {

                        if (
                            String(res.data.code) === '1' ||
                            String(res.data.code) === '11'
                        ) {

                            showMsg('success', 'ورود موفق! در حال انتقال...');

                            var redirect = res.data.redirect;

                            if (!redirect || redirect === '-1') {
                                redirect = window.location.href;
                            }

                            window.location.href = redirect;

                        } else {

                            showMsg('error', 'کد تأیید معتبر نیست.');

                        }

                    } else {

                        showMsg('error', 'کد وارد شده صحیح نیست یا منقضی شده است.');

                    }

                })

                .fail(function (xhr) {
                    setLoading($verify, false);
                    handleError(xhr);
                });

                return;
            }

            // مسیر ثبت‌نام کاربران جدید
            if (otpMode === 'register') {

                ajaxRequest({
                    action: 'digits_submit_form',

                    dig_nounce: nonce,

                    digregcode: '+98',

                    digits_reg_mail: currentPhone,

                    dig_otp: code,

                    json: 1
                })

                .done(function (res) {

                    setLoading($verify, false);

                    if (res && res.success && res.data) {

                        if (String(res.data.code) === '1') {

                            showMsg(
                                'success',
                                'ثبت‌نام با موفقیت انجام شد! در حال انتقال...'
                            );

                            var redirect = res.data.redirect;

                            if (!redirect || redirect === '-1') {
                                redirect = window.location.href;
                            }

                            window.location.href = redirect;

                        } else {

                            showMsg(
                                'error',
                                res.data.msg || 'ثبت‌نام انجام نشد.'
                            );

                        }

                    } else {

                        showMsg(
                            'error',
                            (res && res.data && (res.data.msg || res.data.message)) ||
                            'کد تأیید اشتباه است یا ثبت‌نام با خطا مواجه شد.'
                        );

                    }

                })

                .fail(function (xhr) {
                    setLoading($verify, false);
                    handleError(xhr);
                });

            }

        });

        // ==========================================
        // ارسال مجدد کد
        // ==========================================

        $resend.on('click', function () {

            if ($resend.prop('disabled')) {
                return;
            }

            clearMsg();

            $resend.prop('disabled', true);

            ajaxRequest({
                action: 'digits_resendotp',
                ...getPhoneData(otpMode === 'register' ? 2 : 1)
            })

            .done(function (res) {

                if (res && String(res.code) === '1') {

                    showMsg('success', 'کد جدید ارسال شد.');

                    startTimer(60);

                } else {

                    showMsg(
                        'error',
                        (res && res.message) || 'ارسال مجدد کد انجام نشد.'
                    );

                    $resend.prop('disabled', false);

                }

            })

            .fail(function (xhr) {

                $resend.prop('disabled', false);

                handleError(xhr);

            });

        });

        // ==========================================
        // بازگشت و ویرایش شماره
        // ==========================================

        $('#ns-otp-edit-phone, #ns-otp-back').on('click', function () {

            if (timerInt) {
                clearInterval(timerInt);
            }

            setStep('phone');

            clearMsg();

            $resend.prop('disabled', true);

            $phone.focus();

        });

        // ==========================================
        // ورودی اعداد فارسی و انگلیسی
        // ==========================================

        $phone.add($code).on('input', function () {

            var value = normalizeNum($(this).val());

            var max = parseInt($(this).attr('maxlength'), 10);

            if (max) {
                value = value.slice(0, max);
            }

            $(this).val(value).removeClass('is-error');

        });

        $phone.on('keydown', function (e) {

            if (e.key === 'Enter') {
                e.preventDefault();
                $send.trigger('click');
            }

        });

        $code.on('keydown', function (e) {

            if (e.key === 'Enter') {
                e.preventDefault();
                $verify.trigger('click');
            }

        });

    });

})(jQuery);
</script>