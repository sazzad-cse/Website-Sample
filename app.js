$(document).ready(function () {

  // Load any page dynamically via AJAX
  function loadPage(pageName, pushState = true) {
    $('#page-content').fadeTo(120, 0.35, function () {
      $.ajax({
        url: 'pages/' + pageName + '.php',
        method: 'GET',
        success: function (html) {
          $('#page-content').html(html).fadeTo(150, 1);

          // Update active nav link
          $('.nav-link').removeClass('active');
          if (pageName.startsWith('code_')) {
            $('.dropdown-toggle').addClass('active');
          } else {
            $('.nav-link[data-page="' + pageName + '"]').addClass('active');
          }

          if (pushState) {
            history.pushState({ page: pageName }, '', 'main.php?page=' + pageName);
          }

          if (pageName === 'home') {
            initSlideshow();
          }
        },
        error: function () {
          $('#page-content').html('<div class="page-card"><h2>Error</h2><p>Could not load page.</p></div>').fadeTo(150, 1);
        }
      });
    });
  }

  // Navigation clicks
  $(document).on('click', '[data-page]', function (e) {
    e.preventDefault();
    const targetPage = $(this).data('page');
    $('#searchResults').hide();
    $('.nav-item.dropdown').removeClass('open');
    loadPage(targetPage);
  });

  // Toggle dropdown on click (mobile friendly)
  $('.dropdown-toggle').on('click', function (e) {
    e.preventDefault();
    $(this).parent().toggleClass('open');
  });

  // Browser back/forward button support
  window.onpopstate = function (event) {
    const page = event.state && event.state.page ? event.state.page : 'home';
    loadPage(page, false);
  };

  // ================= SLIDESHOW =================
  let slideTimer = null;

  function initSlideshow() {
    clearInterval(slideTimer);
    const $slides = $('.slide');
    const $dots = $('.slide-dot');
    if ($slides.length === 0) return;

    let current = 0;

    function showSlide(index) {
      current = (index + $slides.length) % $slides.length;
      $slides.removeClass('active-slide').eq(current).addClass('active-slide');
      $dots.removeClass('active').eq(current).addClass('active');
    }

    $('.slide-next').off('click').on('click', () => showSlide(current + 1));
    $('.slide-prev').off('click').on('click', () => showSlide(current - 1));
    $dots.off('click').on('click', function () {
      showSlide($(this).index());
    });

    slideTimer = setInterval(() => showSlide(current + 1), 5000);
  }

  initSlideshow();

  // ================= READ MORE TOGGLE =================
  $(document).on('click', '.read-more-btn[data-toggle="more"]', function () {
    const $btn = $(this);
    const $extra = $btn.siblings('.extra-content');
    $extra.slideToggle(220, function () {
      $btn.text($extra.is(':visible') ? 'Read Less' : 'Read More');
    });
  });

  // ================= LIVE AJAX SEARCH =================
  function performSearch(query) {
    if (!query.trim()) {
      $('#searchResults').hide().empty();
      return;
    }

    $.ajax({
      url: 'search.php',
      method: 'GET',
      data: { q: query },
      dataType: 'json',
      success: function (results) {
        const $box = $('#searchResults').empty();
        if (results.length === 0) {
          $box.append('<div class="search-result-item">No matching topics found.</div>');
        } else {
          results.forEach(function (item) {
            $box.append(
              `<a href="main.php?page=${item.page}" class="search-result-item" data-page="${item.page}">
                <strong>${item.title}</strong>
                <small>${item.summary}</small>
              </a>`
            );
          });
        }
        $box.show();
      }
    });
  }

  $('#searchInput').on('keyup', function () {
    performSearch($(this).val());
  });

  $('#searchForm').on('submit', function (e) {
    e.preventDefault();
    performSearch($('#searchInput').val());
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('.search-box-wrap').length) {
      $('#searchResults').hide();
    }
  });

  // ================= COPY CODE BUTTON =================
  $(document).on('click', '.copy-btn', function () {
    const codeText = $(this).closest('.code-snippet-box').find('pre code').text();
    const $btn = $(this);
    navigator.clipboard.writeText(codeText).then(function () {
      $btn.text('Copied!');
      setTimeout(() => $btn.text('Copy'), 1500);
    });
  });

  // ================= ADMIN: AJAX CODE FILE UPLOAD =================
  $(document).on('submit', '.code-upload-form', function (e) {
    e.preventDefault();
    const $form = $(this);
    const formData = new FormData(this);
    const targetPage = $form.data('reload-page');
    const $status = $form.find('.upload-status');

    $.ajax({
      url: 'upload_code.php',
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function (res) {
        if (res.success) {
          $status.css('color', '#4ade80').text(res.message);
          setTimeout(() => loadPage(targetPage, false), 600);
        } else {
          $status.css('color', '#f87171').text(res.message);
        }
      },
      error: function () {
        $status.css('color', '#f87171').text('Upload failed. Check server permissions.');
      }
    });
  });

  // ================= ADMIN: ADD HOME NEWS =================
  $(document).on('submit', '#addNewsForm', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('action', 'add');
    const $status = $('#newsStatus');

    $.ajax({
      url: 'manage_news.php',
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function (res) {
        if (res.success) {
          $status.css('color', '#4ade80').text(res.message);
          setTimeout(() => loadPage('home', false), 500);
        } else {
          $status.css('color', '#f87171').text(res.message);
        }
      },
      error: function () {
        $status.css('color', '#f87171').text('Could not add news.');
      }
    });
  });

  // ================= ADMIN: DELETE HOME NEWS =================
  $(document).on('click', '.delete-news-btn', function () {
    if (!confirm('Delete this news article from the Home page?')) return;
    const newsId = $(this).data('id');

    $.ajax({
      url: 'manage_news.php',
      method: 'POST',
      data: { action: 'delete', id: newsId },
      dataType: 'json',
      success: function (res) {
        if (res.success) {
          loadPage('home', false);
        } else {
          alert(res.message);
        }
      }
    });
  });

});