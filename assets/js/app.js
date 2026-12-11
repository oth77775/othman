(function () {
  var root = document.documentElement;
  root.dataset.theme = 'dark';
  try { var t = localStorage.getItem('theme'); if (t) root.dataset.theme = t; } catch (e) {}
  var themeBtn = document.getElementById('theme');
  if (themeBtn) themeBtn.addEventListener('click', function () {
    var n = root.dataset.theme === 'dark' ? 'light' : 'dark'; root.dataset.theme = n;
    try { localStorage.setItem('theme', n); } catch (e) {}
  });

  /* ---------- Search modal (Ctrl+K) with live suggestions ---------- */
  var modal = document.getElementById('search-modal'), input = document.getElementById('sm-q');
  var tools = document.getElementById('sm-tools'), res = document.getElementById('sm-res'), timer;
  function open() { modal.hidden = false; input.value = ''; show(false); setTimeout(function () { input.focus(); }, 30); }
  function close() { modal.hidden = true; }
  function show(has) { tools.hidden = has; res.hidden = !has; }
  function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
  document.getElementById('open-search').addEventListener('click', open);
  document.getElementById('sm-x').addEventListener('click', close);
  modal.addEventListener('mousedown', function (e) { if (e.target === modal) close(); });
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); modal.hidden ? open() : close(); }
    if (e.key === 'Escape' && !modal.hidden) close();
  });
  input.addEventListener('input', function () {
    clearTimeout(timer); var v = input.value.trim();
    if (v.length < 1) { show(false); return; }
    timer = setTimeout(function () {
      fetch('api_search.php?q=' + encodeURIComponent(v)).then(function (r) { return r.json(); }).then(function (d) {
        var h = '<div><h6>PERFUMES</h6>';
        d.perfumes.forEach(function (p) { h += '<a href="product.php?id=' + p.id + '"><img src="' + p.img + '" alt=""><span>' + esc(p.brand) + '<small>' + esc(p.name) + '</small></span></a>'; });
        h += '</div><div><h6>BRANDS</h6>';
        d.brands.forEach(function (b) { h += '<a href="perfumes.php?brand=' + b.id + '"><span>' + esc(b.name) + '<small>' + esc(b.country) + '</small></span></a>'; });
        h += '</div><div><h6>NOTES</h6>';
        d.notes.forEach(function (n) { h += '<a href="search.php?notes[]=' + n.id + '"><span>' + esc(n.name) + '<small>' + esc(n.category) + '</small></span></a>'; });
        res.innerHTML = h + '</div>'; show(true);
      }).catch(function () {});
    }, 180);
  });
  input.addEventListener('keydown', function (e) { if (e.key === 'Enter' && input.value.trim()) location.href = 'perfumes.php?q=' + encodeURIComponent(input.value.trim()); });
})();
