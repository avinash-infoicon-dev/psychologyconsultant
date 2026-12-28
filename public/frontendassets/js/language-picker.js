(function () {
  function addLanguage(input, label) {
    if (!input || !label) return;
    const parts = input.value.split(',').map(function (item) { return item.trim(); }).filter(Boolean);
    const exists = parts.some(function (item) { return item.toLowerCase() === label.toLowerCase(); });
    if (!exists) parts.push(label);
    input.value = parts.join(', ');
    input.dispatchEvent(new Event('input', { bubbles: true }));
  }

  document.querySelectorAll('[data-language-pick]').forEach(function (select) {
    select.addEventListener('change', function () {
      const input = document.getElementById(select.getAttribute('data-language-pick'));
      addLanguage(input, select.value);
      select.value = '';
    });
  });
})();
