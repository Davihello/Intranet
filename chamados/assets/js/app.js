// Confirmação antes de ações destrutivas
document.addEventListener('click', function (e) {
  var el = e.target.closest('[data-confirm]');
  if (el && !window.confirm(el.getAttribute('data-confirm'))) e.preventDefault();
});

// Filtros: selects enviam ao mudar; busca de texto envia após pausa na digitação
document.querySelectorAll('[data-autosubmit]').forEach(function (s) {
  s.addEventListener('change', function () { s.form.submit(); });
});
document.querySelectorAll('[data-debounce]').forEach(function (i) {
  var t;
  i.addEventListener('input', function () { clearTimeout(t); t = setTimeout(function () { i.form.submit(); }, 600); });
  if (i.value) { i.focus(); i.setSelectionRange(i.value.length, i.value.length); }
});

// Formulário de chamado: data de resolução só aparece quando o status é "Resolvido"
(function () {
  var status = document.getElementById('status'), wrap = document.getElementById('wrap-resolucao');
  if (!status || !wrap) return;
  var data = wrap.querySelector('input');
  function sync() {
    var res = status.value === 'resolvido';
    wrap.style.display = res ? '' : 'none';
    if (res && !data.value) data.value = new Date().toISOString().slice(0, 10);
    if (!res) data.value = '';
  }
  status.addEventListener('change', sync);
  sync();
})();
