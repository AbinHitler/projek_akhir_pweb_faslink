$(function () {
  $('#sidebarToggle').on('click', function () {
    $('#appSidebar').toggleClass('open');
    if (!$('.sidebar-backdrop').length) {
      $('body').append('<div class="sidebar-backdrop"></div>');
    }
    $('.sidebar-backdrop').toggleClass('show');
  });

  $(document).on('click', '.sidebar-backdrop', function () {
    $('#appSidebar').removeClass('open');
    $(this).removeClass('show');
  });

  $('[data-status-filter]').on('click', function () {
    const value = $(this).data('status-filter');
    $('[data-status-filter]').removeClass('active');
    $(this).addClass('active');
    $('#loanRows tr').each(function () {
      $(this).toggle(value === 'all' || $(this).data('status') === value);
    });
  });
});
