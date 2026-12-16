jQuery(function ($) {
  var $root = $('.nsp');
  if (!$root.length) return;
  var $form = $root.find('form.variations_form');

  // دکمه‌های رنگ/سایز متصل به selectهای ووکامرس
  function swatches() {
    var $box = $root.find('.nsp-swatches').empty();
    $form.find('.variations select').each(function () {
      var $s = $(this);
      var label = $form.find('label[for="' + this.id + '"]').text();
      var $g = $('<div class="nsp-group">').append($('<h2>').text(label + ': ' + ($s.val() ? $s.find(':selected').text() : 'انتخاب کنید')));
      $s.find('option[value!=""]').each(function () {
        var v = this.value;
        var $b = $('<button type="button">').text($(this).text())
          .attr('aria-pressed', $s.val() === v).prop('disabled', this.disabled)
          .on('click', function () { $s.val(v).trigger('change'); });
        var c = window.nsColors && nsColors[v];
        if (c && /color/.test($s.attr('name'))) $b.prepend($('<i>').css('background', c));
        $g.append($b);
      });
      $box.append($g);
    });
  }
  $form.on('woocommerce_update_variation_values check_variations reset_data', function () { setTimeout(swatches, 0); });
  swatches();

  // تب‌ها
  function openTab(id) {
    $root.find('[role=tab]').each(function () { $(this).attr('aria-selected', $(this).data('tab') === id); });
    $root.find('.nsp-panel').each(function () { this.hidden = this.id !== id; });
  }
  $root.on('click', '[role=tab]', function () { openTab($(this).data('tab')); });
  $root.on('click', '.nsp-rating', function () { openTab('nsp-reviews'); });

  // زوم: حرکت ماوس در دسکتاپ، کلیک برای نمای بزرگ
  var dlg = $root.find('.nsp-zoom')[0];
  $root.on('mousemove', '.ns-main-swiper .swiper-slide img', function (e) {
    var r = this.parentNode.getBoundingClientRect();
    this.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
  });
  $root.on('click', '.ns-main-swiper img', function () {
    if (dlg.showModal) { $(dlg).find('img').attr('src', this.src); dlg.showModal(); }
  });
  $(dlg).on('click', function () { dlg.close(); });

  $root.on('click', '.nsp-share', function () {
    if (navigator.share) navigator.share({ title: document.title, url: location.href });
    else if (navigator.clipboard) navigator.clipboard.writeText(location.href).then(function () { alert('لینک کپی شد'); });
  });

  // نوار خرید موبایل
  $root.on('click', '.nsp-bar button', function () {
    var $f = $root.find('#nsp-buy form.cart');
    var ready = !$f.hasClass('variations_form') || parseInt($f.find('[name=variation_id]').val(), 10) > 0;
    if (ready) $f.find('.single_add_to_cart_button').trigger('click');
    else $root.find('.nsp-swatches')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
  });
});
