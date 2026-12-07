(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* mobile sidebar */
  var sb = $('#sidebar'), sc = $('#scrim');
  function toggle(open) { if (!sb) return; sb.classList.toggle('open', open); sc.classList.toggle('show', open); }
  if ($('#menuBtn')) $('#menuBtn').onclick = function () { toggle(!sb.classList.contains('open')); };
  if (sc) sc.onclick = function () { toggle(false); };

  /* confirm before delete */
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
  });

  /* auto-hide success alerts */
  setTimeout(function () {
    $$('.alert-success[data-autoclose]').forEach(function (a) { a.style.transition = '.4s'; a.style.opacity = 0; setTimeout(function () { a.remove(); }, 400); });
  }, 4500);

  /* slug from title (only while slug is untouched) */
  var title = $('[data-slug-source]'), slug = $('[data-slug-target]');
  if (title && slug) {
    var touched = slug.value.length > 0;
    slug.addEventListener('input', function () { touched = true; });
    title.addEventListener('input', function () {
      if (touched) return;
      slug.value = title.value.toLowerCase().trim().replace(/[^\w\u0900-\u097F]+/g, '-').replace(/^-+|-+$/g, '');
    });
  }

  /* character counters */
  $$('[data-count]').forEach(function (el) {
    var out = $('[data-count-for="' + el.name + '"]');
    function upd() { if (out) out.textContent = el.value.length + '/' + el.dataset.count; }
    el.addEventListener('input', upd); upd();
  });

  /* image preview */
  $$('input[type=file][data-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var img = $(inp.dataset.preview);
      if (img && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.style.display = 'block'; }
    });
  });

  /* rich text editor */
  var ed = $('#editor');
  if (ed && window.Quill) {
    var q = new Quill('#editor', {
      theme: 'snow',
      modules: { toolbar: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'link'], ['clean']] }
    });
    var ta = $('#content');
    q.root.innerHTML = ta.value;
    q.root.closest('form').addEventListener('submit', function () {
      ta.value = q.getText().trim() === '' && !q.root.querySelector('img') ? '' : q.root.innerHTML;
    });
  }
})();
