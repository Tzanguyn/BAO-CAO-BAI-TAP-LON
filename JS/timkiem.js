$(document).ready(function () {
  // Su dung o tim kiem inline ngay canh icon kinh lup.
  var inlineSearchCreated = false;

  function ensureInlineSearch() {
    if (inlineSearchCreated) {
      return;
    }

    var $iconAnchor = $('#searchIcon');
    if ($iconAnchor.length === 0) {
      return;
    }

    var $iconContainer = $iconAnchor.closest('.icon');
    if ($iconContainer.length === 0) {
      $iconContainer = $iconAnchor.parent();
    }

    if ($('#inlineSearchInput').length === 0) {
      var inlineHtml = '' +
        '<div id="inlineSearchWrap" style="display:flex; align-items:center; margin-right:12px; min-width:0; flex:1 1 auto; justify-content:flex-end;">' +
        '<input type="search" id="inlineSearchInput" class="form-control" ' +
        'placeholder="Tìm kiếm sản phẩm..." aria-label="Tìm kiếm sản phẩm" ' +
        'style="display:inline-block; width:clamp(150px, 16vw, 260px); max-width:100%; height: 38px; border-radius: 20px; border: 1px solid #c8c8c8; padding: 0 14px;">' +
        '</div>';
      $iconContainer.prepend(inlineHtml);
    }

    // An thanh tim kiem cu de tranh trung UI.
    if ($('#legacySearchStyle').length === 0) {
      $('head').append('<style id="legacySearchStyle">#searchTable{display:none !important; visibility:hidden !important; height:0 !important; overflow:hidden !important;}</style>');
    }
    $('#searchTable').hide();

    inlineSearchCreated = true;
  }

  function redirectToSearch(keyword) {
    var q = $.trim(keyword || '');
    if (q === '') {
      return;
    }

    var currentPath = window.location.pathname.toLowerCase();
    if (currentPath.indexOf('/php/category.php') !== -1) {
      var url = new URL(window.location.href);
      url.searchParams.set('q', q);
      url.searchParams.delete('page');
      window.location.href = url.toString();
      return;
    }

    window.location.href = 'Category.php?q=' + encodeURIComponent(q);
  }

  function filterOnCategory(keyword) {
    var q = $.trim(keyword || '').toLowerCase();
    var $items = $('.product-item');
    if ($items.length === 0) {
      return;
    }

    if (q === '') {
      $items.closest('.col-3, .col-md-3').show();
      return;
    }

    $items.each(function () {
      var $item = $(this);
      var name = ($item.find('.product-name').text() || '').toLowerCase();
      var desc = ($item.find('.chi_tiet_sp').text() || '').toLowerCase();
      var matched = name.indexOf(q) !== -1 || desc.indexOf(q) !== -1;
      $item.closest('.col-3, .col-md-3').toggle(matched);
    });
  }

  ensureInlineSearch();

  $('#searchIcon').on('click', function (e) {
    e.preventDefault();
    ensureInlineSearch();

    var $input = $('#inlineSearchInput');
    var text = $.trim($input.val() || '');

    if (text !== '') {
      redirectToSearch(text);
      return;
    }

    $input.focus();
  });

  $('#inlineSearchInput, #searchBar input[type="search"]').on('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      redirectToSearch($(this).val());
    }
  });

  // Loc nhanh tren trang Category ngay khi nguoi dung go.
  $('#inlineSearchInput, #searchBar input[type="search"]').on('input', function () {
    var currentPath = window.location.pathname.toLowerCase();
    if (currentPath.indexOf('/php/category.php') !== -1) {
      filterOnCategory($(this).val());
    }
  });

  // Giu o tim kiem hien thi co dinh ben canh icon kinh lup.
});