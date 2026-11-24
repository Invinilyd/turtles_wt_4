// Alpine.js для Laravel Breeze
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Иконки Font Awesome
import '@fortawesome/fontawesome-free/css/all.min.css';

// jQuery
import $ from 'jquery';
window.$ = window.jQuery = $;

// JS-компоненты Bootstrap (Modal, Popover, Toast и др.)
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

$(function () {
  $('[data-bs-toggle="popover"]').each(function () {
    new bootstrap.Popover(this);
  });

  // При закрытии модалки прячем открытые в ней подсказки
  $('.modal').on('hide.bs.modal', function () {
    $(this).find('[data-bs-toggle="popover"]').each(function () {
      const popover = bootstrap.Popover.getInstance(this);
      if (popover) popover.hide();
    });
  });

  // Переключение модалок стрелками
  const $modals = $('.modal');
  let switching = false;

  $(document).on('keydown', function (e) {
    if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;

    const $current = $modals.filter('.show');
    if (!$current.length || switching) return;

    const index = $modals.index($current);
    const step = e.key === 'ArrowRight' ? 1 : -1;
    const nextIndex = (index + step + $modals.length) % $modals.length;
    const next = $modals.get(nextIndex);

    switching = true;

    $current.one('hidden.bs.modal', function () {
      $(next).one('shown.bs.modal', function () {
        switching = false;
      });
      bootstrap.Modal.getOrCreateInstance(next).show();
    });

    bootstrap.Modal.getOrCreateInstance($current[0]).hide();
  });

  // Toast по кнопке «Загрузить» (только если он есть на странице)
  const toastEl = document.getElementById('uploadToast');
  if (toastEl) {
    const uploadToast = bootstrap.Toast.getOrCreateInstance(toastEl);
    $('#uploadBtn').on('click', function () {
      uploadToast.show();
    });
  }
});