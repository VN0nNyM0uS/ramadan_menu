(function () {
  // Add another offer row
  var add = document.getElementById('addoffer'), box = document.getElementById('offers');
  if (add && box) add.addEventListener('click', function () {
    var row = box.querySelector('.offerrow').cloneNode(true);
    row.querySelectorAll('input').forEach(function (i) { i.value = ''; });
    box.appendChild(row);
    row.querySelector('input').focus();
  });
  // Confirm before deleting
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
  });
})();
