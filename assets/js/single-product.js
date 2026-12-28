jQuery(function ($) {
  var $root = $('.nsp');
  if (!$root.length) return;
  $root.addClass('nsp-js');

  var pid = parseInt($root.attr('data-product-id'), 10) || 0;
  var $form = $root.find('#nsp-buy form.cart').first();
  var isVar = $form.hasClass('variations_form');
  var $bar = $('#nsp-bar');
  var rootEl = $root[0];
  if ($bar.length) $root.addClass('nsp-has-bar');

  /* ---------- ابزارهای کوچک ---------- */
  function wcUrl(endpoint) {
    var p = window.wc_add_to_cart_params;
    return (p && p.wc_ajax_url) ? String(p.wc_ajax_url).replace('%%endpoint%%', endpoint) : (location.origin + '/?wc-ajax=' + endpoint);
  }
  function curVid() {
    return isVar ? (parseInt($form.find('input[name="variation_id"]').val(), 10) || 0) : 0;
  }
  var flashTimer = null;
  function flash(msg, isError) {
    var $f = $root.find('.nsp-flash');
    if (!$f.length) $f = $('<div class="nsp-flash" role="status" aria-live="polite"></div>').appendTo($root);
    clearTimeout(flashTimer);
    $f.text(msg).toggleClass('is-error', !!isError).addClass('is-on');
    flashTimer = setTimeout(function () { $f.removeClass('is-on'); }, 3200);
  }
  function smoothTo(el, block) {
    if (!el) return;
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    el.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: block || 'start' });
  }

  /* فاصلهٔ نوار ناوبری از بالا: اگر هدر سایت چسبان/ثابت است زیر آن می‌نشیند */
  function setStickyTop() {
    var top = 0;
    var h = document.querySelector('#masthead, .site-header, header.header, body > header, header');
    if (h) {
      var pos = getComputedStyle(h).position;
      if (pos === 'fixed' || pos === 'sticky') top = Math.round(h.getBoundingClientRect().height);
    }
    rootEl.style.setProperty('--nsp-top', top + 'px');
  }
  setStickyTop();
  $(window).on('resize', setStickyTop);

  /* ---------- انتخاب رنگ/سایز (دکمه‌ها متصل به selectهای ووکامرس) ---------- */
  function swatches() {
    var $box = $root.find('.nsp-swatches').empty();
    $form.find('.variations select').each(function () {
      var $s = $(this);
      var name = $s.attr('name');
      var label = $.trim($form.find('label[for="' + this.id + '"]').text());
      var cur = $s.val();
      var $g = $('<div class="nsp-group" role="group">').attr({ 'data-attr': name, 'aria-label': label });
      $g.append(
        $('<h2 class="nsp-group__title">')
          .append($('<span>').text(label + ':'))
          .append($('<b>').text(cur ? $s.find(':selected').text() : 'انتخاب کنید'))
      );
      $s.find('option').each(function () {
        if (!this.value) return;
        var v = this.value;
        var $b = $('<button type="button" class="nsp-opt">').text($(this).text())
          .attr('aria-pressed', cur === v ? 'true' : 'false').prop('disabled', this.disabled)
          .on('click', function () { $s.val($s.val() === v ? '' : v).trigger('change'); }); // کلیک دوباره = برداشتن انتخاب
        var c = window.nsColors && nsColors[v];
        if (c && /color/.test(name)) $b.prepend($('<i>').css('background', c));
        $g.append($b);
      });
      $g.append($('<span class="nsp-group__err" role="alert" hidden>').text('لطفاً ' + label + ' را انتخاب کنید'));
      $box.append($g);
    });
  }
  if ($form.length) {
    $form.on('woocommerce_update_variation_values check_variations reset_data found_variation', function () { setTimeout(swatches, 0); });
    swatches();
  }

  /* اگر کاربر انتخاب نکرده: همان‌جا ببریم و راهنمایی کنیم */
  function promptSelection() {
    var $miss = $root.find('.nsp-group').filter(function () {
      var n = $(this).attr('data-attr');
      return !$form.find('select').filter(function () { return this.name === n; }).val();
    }).first();
    if (!$miss.length) {
      flash('این ترکیب در حال حاضر موجود نیست. گزینهٔ دیگری انتخاب کنید.', true);
      return;
    }
    $miss.addClass('is-missing').find('.nsp-group__err').prop('hidden', false);
    smoothTo($miss[0], 'center');
    setTimeout(function () { $miss.removeClass('is-missing').find('.nsp-group__err').prop('hidden', true); }, 3000);
  }

  /* دکمهٔ غیرفعال دسکتاپ: به‌جای alert زشت ووکامرس، همان راهنمایی بالا */
  if ($form.length && $form[0].addEventListener) {
    $form[0].addEventListener('click', function (e) {
      var b = e.target.closest && e.target.closest('.single_add_to_cart_button');
      if (b && (b.classList.contains('disabled') || b.classList.contains('wc-variation-selection-needed') || b.classList.contains('wc-variation-is-unavailable'))) {
        e.preventDefault();
        e.stopPropagation();
        promptSelection();
      }
    }, true);
  }

  /* ---------- قیمت و درصد تخفیف هنگام انتخاب تنوع ---------- */
  var $amount = $root.find('.nsp-price__amount');
  var $off = $root.find('.nsp-off');
  var $barAmount = $bar.find('.nsp-bar__amount');
  var orig = { amount: $amount.html(), off: $off.text(), offHidden: $off.prop('hidden'), bar: $barAmount.html() };
  $form.on('found_variation', function (e, v) {
    if (!v) return;
    if (v.price_html) { $amount.html(v.price_html); $barAmount.html(v.price_html); }
    var r = parseFloat(v.display_regular_price), p = parseFloat(v.display_price);
    if (r > p && p > 0) $off.text(Math.round((1 - p / r) * 100) + '٪').prop('hidden', false);
    else $off.prop('hidden', true);
  });
  $form.on('reset_data hide_variation', function () {
    $amount.html(orig.amount); $barAmount.html(orig.bar);
    $off.text(orig.off).prop('hidden', orig.offHidden);
  });

  /* ---------- تعداد: دکمه‌های واقعی + و − (به‌جای حدس کلیک روی نیمهٔ راست/چپ) ---------- */
  var icoMinus = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>';
  var icoPlus = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>';
  $form.find('div.quantity').each(function () {
    var $q = $(this), $in = $q.find('input.qty');
    if (!$in.length || $in.attr('type') === 'hidden' || $q.hasClass('hidden') || $q.find('.nsp-qty__btn').length) return;
    $in.attr('inputmode', 'numeric');
    $q.prepend($('<button type="button" class="nsp-qty__btn nsp-qty__minus" aria-label="کاهش تعداد">').html(icoMinus));
    $q.append($('<button type="button" class="nsp-qty__btn nsp-qty__plus" aria-label="افزایش تعداد">').html(icoPlus));
    function limits() {
      var min = parseFloat($in.attr('min')); if (isNaN(min)) min = 1;
      var max = parseFloat($in.attr('max')); if (isNaN(max) || max <= 0) max = Infinity;
      return { min: min, max: max, step: parseFloat($in.attr('step')) || 1 };
    }
    function sync() {
      var l = limits(), v = parseFloat($in.val()) || l.min;
      $q.find('.nsp-qty__minus').prop('disabled', v <= l.min);
      $q.find('.nsp-qty__plus').prop('disabled', v >= l.max);
    }
    $q.on('click', '.nsp-qty__btn', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var l = limits(), v = parseFloat($in.val()) || l.min;
      v += $(this).hasClass('nsp-qty__plus') ? l.step : -l.step;
      v = Math.min(l.max, Math.max(l.min, v));
      $in.val(v).trigger('change');
    });
    $in.on('change input', function () {
      var l = limits(), v = parseFloat($in.val());
      if ($in.is(':focus') && isNaN(v)) return;
      if (isNaN(v)) v = l.min;
      var c = Math.min(l.max, Math.max(l.min, v));
      if (c !== v && !$in.is(':focus')) $in.val(c);
      sync();
    });
    $in.on('blur', function () { var l = limits(), v = parseFloat($in.val()); $in.val(isNaN(v) ? l.min : Math.min(l.max, Math.max(l.min, v))); sync(); });
    sync();
  });

  /* ---------- نوار خرید موبایل + وضعیت سبد ---------- */
  var cartQty = {};
  var pending = false;

  var hasCtl = $root.find('#nsp-buy .nsp-cartctl').length && /^(simple|variable)$/.test($root.attr('data-product-type'));
  if (hasCtl) $root.addClass('nsp-has-ctl');

  function syncBar() {
    var vid = curVid();
    var q = cartQty[vid] || 0;
    var inCart = hasCtl && (!isVar || vid > 0) && q > 0;
    $root.toggleClass('nsp-in-cart', !!inCart);
    $root.find('.nsp-cartctl').prop('hidden', !inCart);
    $bar.find('.nsp-bar__add').prop('hidden', !!inCart);
    // شمارنده دقیقاً جای دکمه «افزودن به سبد خرید»
    var $c = $root.find('#nsp-buy .nsp-cartctl'), $b = $root.find('#nsp-buy form.cart .single_add_to_cart_button').first();
    if ($c.length && $b.length && $c.next()[0] !== $b[0]) $c.insertBefore($b);
    if (inCart) {
      $root.find('.nsp-val').text(q);
      $root.find('.nsp-minus').toggleClass('is-trash', q <= 1).attr('aria-label', q <= 1 ? 'حذف از سبد خرید' : 'کاهش تعداد');
    }
  }

  function applyFragments(frags) {
    if (!frags) return;
    $.each(frags, function (selector, html) { $(selector).replaceWith(html); });
  }

  function refreshState(force) {
    if (!pid) return;
    if (!force && !/(?:^|;\s*)woocommerce_items_in_cart=/.test(document.cookie)) { cartQty = {}; syncBar(); return; }
    $.ajax({ url: wcUrl('ns_cart_state'), data: { product_id: pid }, dataType: 'json', cache: false }).done(function (r) {
      cartQty = {};
      $.each((r && r.items) || {}, function (k, v) { cartQty[parseInt(k, 10)] = parseFloat(v) || 0; });
      syncBar();
    });
  }

  function setQty(newQ) {
    if (pending) return;
    var vid = curVid(), old = cartQty[vid] || 0;
    newQ = Math.max(0, newQ);
    pending = true;
    $root.addClass('nsp-busy');
    cartQty[vid] = newQ; syncBar();
    var data = { product_id: pid, variation_id: vid, quantity: newQ };
    $form.find('select[name^="attribute_"]').each(function () { data[this.name] = $(this).val(); });
    $.ajax({ type: 'POST', url: wcUrl('ns_cart_qty'), data: data, dataType: 'json' }).done(function (r) {
      if (r && r.success) {
        cartQty[vid] = parseFloat(r.data.qty) || 0;
        applyFragments(r.data.fragments);
        if (r.data.message) flash(r.data.message, true);
      } else {
        cartQty[vid] = old;
        flash((r && r.data && r.data.message) || 'تغییر تعداد انجام نشد.', true);
      }
    }).fail(function () {
      cartQty[vid] = old;
      flash('ارتباط با فروشگاه برقرار نشد. دوباره تلاش کنید.', true);
    }).always(function () {
      pending = false; $root.removeClass('nsp-busy'); syncBar();
    });
  }

  $bar.on('click', '.nsp-bar__add', function () {
    if (isVar && !curVid()) { promptSelection(); return; }
    if ($bar.hasClass('is-loading')) return;
    $bar.addClass('is-loading');
    setTimeout(function () { $bar.removeClass('is-loading'); }, 15000);
    $form.trigger('submit'); // همان مسیر AJAX و پیام موفقیت قالب
  });
  $root.on('click', '.nsp-plus', function () { setQty((cartQty[curVid()] || 0) + 1); });
  $root.on('click', '.nsp-minus', function () { setQty((cartQty[curVid()] || 0) - 1); });

  $(document).ajaxComplete(function (e, xhr, opts) {
    if (opts && opts.url && opts.url.indexOf('ns_add_to_cart') > -1) $bar.removeClass('is-loading');
  });
  $(document.body).on('added_to_cart', function (e, frags, hash, $btn) {
    if ($btn && $btn.closest && $btn.closest('form.cart').length) {
      var vid = curVid(), add = parseFloat($form.find('input.qty').val()) || 1;
      cartQty[vid] = (cartQty[vid] || 0) + add; // نمایش فوری؛ مقدار دقیق بلافاصله از سرور همگام می‌شود
      syncBar();
    }
    refreshState(true);
  });
  // تغییر رنگ/سایز: دکمه دوباره به «افزودن» یا «تعداد» همان تنوع برمی‌گردد
  $form.on('found_variation reset_data hide_variation show_variation', function () { setTimeout(syncBar, 0); });
  syncBar();
  refreshState(false);

  /* ---------- ابزارک‌های اقساطی افزونه‌ها: همه در یک جای مشخص ---------- */
  var $slot = $root.find('.nsp-gateways');
  function placeGateways() {
    $form.add($form.find('.woocommerce-variation-add-to-cart, .single_variation_wrap')).children()
      .not('.nsp-cartctl, .quantity, .single_add_to_cart_button, .single_variation_wrap, .single_variation, .woocommerce-variation-add-to-cart, .added_to_cart, table, input, select, textarea, script, style, br, a.reset_variations')
      .filter(function () { return !$(this).is('[type="submit"], button:not([type])') && !$(this).find('input, select, textarea, [type="submit"]').length; })
      .appendTo($slot);
    // بعضی افزونه‌ها متن سفید روی زمینهٔ روشن چاپ می‌کنند؛ فقط همان‌ها تیره می‌شوند
    function rgb(c) { return (c.match(/[\d.]+/g) || []).map(Number); }
    function light(c) { return c[0] > 215 && c[1] > 215 && c[2] > 215; }
    $slot.find('*').not('script, style, svg, svg *').each(function () {
      var hasText = $(this).contents().filter(function () { return this.nodeType === 3 && $.trim(this.nodeValue); }).length;
      if (!hasText || !light(rgb(getComputedStyle(this).color))) return;
      for (var el = this; el && el !== $slot[0]; el = el.parentElement) {
        var s = getComputedStyle(el), bg = rgb(s.backgroundColor);
        if (s.backgroundImage !== 'none') return;
        if (bg.length && bg[3] !== 0) { if (!light(bg)) return; break; }
      }
      this.style.setProperty('color', 'var(--text-color)', 'important');
    });
  }
  placeGateways();
  $(window).on('load', function () { placeGateways(); setTimeout(placeGateways, 1500); });

  /* ---------- دیدگاه‌ها: اسلایدر کشیدنی ---------- */
  (function () {
    var $list = $root.find('#comments ol.commentlist');
    if (!$list.length || typeof Swiper === 'undefined') return;
    var $sw = $('<div class="swiper nsp-rvs">');
    $list.before($sw).appendTo($sw).addClass('swiper-wrapper').children('li').addClass('swiper-slide');
    function arrow(cls, label, d) {
      return $('<button type="button">').addClass(cls).attr('aria-label', label)
        .html('<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="' + d + '" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>');
    }
    var $prev = arrow('nsp-rvs__btn', 'دیدگاه قبلی', 'M9 5l7 7-7 7');
    var $next = arrow('nsp-rvs__btn', 'دیدگاه بعدی', 'M15 5l-7 7 7 7');
    $('<div class="nsp-rvs__nav">').append($prev, $next).insertAfter($sw);
    var swiper = new Swiper($sw[0], {
      slidesPerView: 1.15, spaceBetween: 10, watchOverflow: true,
      navigation: { prevEl: $prev[0], nextEl: $next[0] },
      breakpoints: { 600: { slidesPerView: 2.2, spaceBetween: 12 }, 1025: { slidesPerView: 3.2, spaceBetween: 14 } }
    });
    // متن بلند: چهار خط + «ادامهٔ نظر»
    $list.find('> li > .comment_container .description').each(function () {
      if (this.scrollHeight <= this.clientHeight + 4) return;
      var $d = $(this);
      $('<button type="button" class="nsp-rvs__more">ادامهٔ نظر</button>').insertAfter($d).on('click', function () {
        var open = $d.toggleClass('is-open').hasClass('is-open');
        $(this).text(open ? 'بستن' : 'ادامهٔ نظر');
        swiper.update();
      });
    });
    var $target = /^#comment-\d+$/.test(location.hash) ? $(location.hash).closest('li.swiper-slide') : $();
    if ($target.length) swiper.slideTo($target.index(), 0);
  })();

  /* ---------- نمای بزرگ تصویر ---------- */
  var lb = $root.find('.nsp-lb')[0];
  var lbImgs = [], lbIdx = 0;
  function lbShow(i) {
    if (!lbImgs.length) return;
    lbIdx = (i + lbImgs.length) % lbImgs.length;
    var $l = $(lb);
    $l.find('.nsp-lb__stage img').attr({ src: lbImgs[lbIdx].src, alt: lbImgs[lbIdx].alt });
    $l.find('.nsp-lb__count').text(lbImgs.length > 1 ? (lbIdx + 1) + ' / ' + lbImgs.length : '');
    $l.find('.nsp-lb__nav').prop('hidden', lbImgs.length < 2);
  }
  function lbOpen(i) {
    lbImgs = $root.find('.ns-main-swiper .swiper-slide img').map(function () {
      return { src: this.getAttribute('data-full') || this.currentSrc || this.src, alt: this.alt || '' };
    }).get();
    if (!lbImgs.length) return;
    if (!lb || !lb.showModal) { window.open(lbImgs[i || 0].src, '_blank'); return; }
    lbShow(i || 0);
    lb.showModal();
    document.documentElement.classList.add('nsp-lb-open');
    $(lb).find('.nsp-lb__close').trigger('focus');
  }
  if (lb) {
    $(lb).on('close cancel', function () { document.documentElement.classList.remove('nsp-lb-open'); });
    $(lb).on('click', '.nsp-lb__close', function () { lb.close(); });
    $(lb).on('click', '.nsp-lb__prev', function () { lbShow(lbIdx - 1); }); // راست = قبلی (راست‌به‌چپ)
    $(lb).on('click', '.nsp-lb__next', function () { lbShow(lbIdx + 1); });
    $(lb).on('click', function (e) { if (e.target === lb || $(e.target).hasClass('nsp-lb__stage')) lb.close(); }); // کلیک روی پس‌زمینه
    $(lb).on('keydown', function (e) {
      if (e.key === 'ArrowLeft') lbShow(lbIdx + 1);
      else if (e.key === 'ArrowRight') lbShow(lbIdx - 1);
    });
    var tx = null;
    $(lb).find('.nsp-lb__stage').on('touchstart', function (e) { tx = e.originalEvent.touches[0].clientX; })
      .on('touchend', function (e) {
        if (tx === null) return;
        var dx = e.originalEvent.changedTouches[0].clientX - tx; tx = null;
        if (Math.abs(dx) > 50) lbShow(lbIdx + (dx > 0 ? 1 : -1)); // کشیدن به راست = تصویر بعدی (مثل اسلایدر)
      });
  }
  $root.on('click', '.ns-main-swiper img', function () { lbOpen($(this).closest('.swiper-slide').index()); });

  // زوم با حرکت ماوس در دسکتاپ
  $root.on('mousemove', '.ns-main-swiper .swiper-slide img', function (e) {
    var r = this.parentNode.getBoundingClientRect();
    this.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
  });

  /* ---------- اشتراک‌گذاری: کپی لینک + پیام کوتاهی که خودش می‌رود ---------- */
  var copiedTimer = null;
  function copyText(text) {
    return new Promise(function (resolve, reject) {
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(resolve, function () { legacy(); });
      } else { legacy(); }
      function legacy() {
        var ta = document.createElement('textarea');
        ta.value = text; ta.setAttribute('readonly', ''); ta.style.cssText = 'position:fixed;top:0;left:0;opacity:0';
        document.body.appendChild(ta); ta.select();
        var ok = false; try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
        document.body.removeChild(ta);
        ok ? resolve() : reject();
      }
    });
  }
  $root.on('click', '.nsp-share', function () {
    var canon = document.querySelector('link[rel="canonical"]');
    var url = (canon && canon.href) || location.href.split('#')[0];
    var $tip = $root.find('.nsp-copied');
    function show(msg) {
      clearTimeout(copiedTimer);
      $tip.text(msg).addClass('is-on');
      copiedTimer = setTimeout(function () { $tip.removeClass('is-on'); }, 1800);
    }
    copyText(url).then(function () { show('لینک کپی شد'); }, function () { show('کپی انجام نشد'); });
  });

  /* ---------- نوار ناوبری بخش‌ها (اسکرول‌اسپای) ---------- */
  var $links = $root.find('.nsp-nav a');
  var secs = $links.map(function () { return document.querySelector(this.getAttribute('href')); }).get();
  var ticking = false;
  function spy() {
    ticking = false;
    var navH = $root.find('.nsp-nav').outerHeight() || 0;
    var line = (parseInt(rootEl.style.getPropertyValue('--nsp-top'), 10) || 0) + navH + 24;
    var active = 0;
    $.each(secs, function (i, s) { if (s && s.getBoundingClientRect().top <= line) active = i; });
    $links.removeClass('is-active').removeAttr('aria-current').eq(active).addClass('is-active').attr('aria-current', 'true');
  }
  $(window).on('scroll resize', function () { if (!ticking) { ticking = true; requestAnimationFrame(spy); } });
  spy();
  $root.on('click', '.nsp-nav a', function (e) {
    var t = document.querySelector(this.getAttribute('href'));
    if (!t) return;
    e.preventDefault();
    smoothTo(t, 'start');
    if (history.replaceState) history.replaceState(null, '', this.getAttribute('href'));
  });

  /* ---------- رفتن به دیدگاه‌ها از لینک امتیاز ---------- */
  $(document).on('click', 'a[href="#reviews"], a[href="#nsp-reviews"]', function (e) {
    var t = document.getElementById('nsp-reviews');
    if (!t) return;
    e.preventDefault();
    smoothTo(t, 'start');
  });

  /* ---------- فرم دیدگاه: با دکمهٔ «ثبت دیدگاه شما» باز می‌شود ---------- */
  function openReviewForm() {
    var $w = $('#review_form_wrapper');
    if (!$w.length) $w = $('#respond');
    $w.addClass('is-open');
    if ($w[0]) smoothTo($w[0], 'center');
    setTimeout(function () { $w.find('textarea').first().trigger('focus'); }, 350);
  }
  $root.on('click', '.nsp-rv__write', openReviewForm);
  if (/^#(respond|review_form|comment-)/.test(location.hash)) $('#review_form_wrapper').addClass('is-open');

  /* ---------- معرفی بلند: جمع‌شده با «مشاهده بیشتر» ---------- */
  function initClamp() {
    $root.find('.nsp-clamp').each(function () {
      var $c = $(this);
      if ($c.data('nspClamp')) return;
      var lim = parseInt($c.attr('data-limit'), 10) || 360;
      if (this.scrollHeight <= lim + 80) return;
      $c.data('nspClamp', true).addClass('is-clamped').css('--nsp-clamp', lim + 'px');
      var $btn = $('<button type="button" class="nsp-btn nsp-btn--ghost nsp-clamp__btn" aria-expanded="false">مشاهده بیشتر</button>').insertAfter($c);
      $btn.on('click', function () {
        var open = $c.toggleClass('is-clamped').hasClass('is-clamped') === false;
        $btn.text(open ? 'مشاهده کمتر' : 'مشاهده بیشتر').attr('aria-expanded', open ? 'true' : 'false');
        if (!open) smoothTo($c[0], 'start');
      });
    });
  }
  initClamp();
  $(window).on('load', initClamp);

  /* ---------- برچسب‌ها: نمایش همه / کمتر ---------- */
  $root.on('click', '.nsp-tags__more', function () {
    var $w = $(this).closest('.nsp-tags');
    var open = $w.toggleClass('is-open').hasClass('is-open');
    $(this).text(open ? $(this).data('less') : $(this).data('more')).attr('aria-expanded', open ? 'true' : 'false');
  });
});
