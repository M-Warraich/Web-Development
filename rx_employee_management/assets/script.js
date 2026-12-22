document.addEventListener('DOMContentLoaded', function () {
  // Mobile sidebar toggle
  var menuBtn = document.getElementById('menuBtn');
  var sidebar = document.getElementById('sidebar');
  if (menuBtn && sidebar) {
    menuBtn.addEventListener('click', function () { sidebar.classList.toggle('open'); });
    document.addEventListener('click', function (e) {
      if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuBtn) {
        sidebar.classList.remove('open');
      }
    });
  }

  // Confirm before submitting forms that have data-confirm
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!window.confirm(f.getAttribute('data-confirm'))) { e.preventDefault(); }
    });
  });

  // Live table filtering while typing in the search box
  document.querySelectorAll('[data-live-filter]').forEach(function (input) {
    var table = document.querySelector(input.getAttribute('data-live-filter'));
    if (!table) return;
    input.addEventListener('input', function () {
      var term = input.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach(function (tr) {
        tr.style.display = tr.textContent.toLowerCase().indexOf(term) > -1 ? '' : 'none';
      });
    });
  });

  // Auto-dismiss flash messages
  document.querySelectorAll('.alert-success').forEach(function (a) {
    setTimeout(function () { a.style.opacity = '0'; setTimeout(function () { a.remove(); }, 400); }, 4000);
  });

  // Show / hide password on login
  var pw = document.getElementById('pw'), tg = document.getElementById('pwToggle');
  if (pw && tg) {
    tg.addEventListener('click', function () {
      var show = pw.type === 'password';
      pw.type = show ? 'text' : 'password';
      tg.textContent = show ? 'Hide' : 'Show';
    });
  }
});
