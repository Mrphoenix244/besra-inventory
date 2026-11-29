document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.querySelector('.sidebar');
  document.querySelector('[data-menu]')?.addEventListener('click', () => sidebar?.classList.toggle('open'));
  document.querySelectorAll('form[data-loading]').forEach(form => form.addEventListener('submit', () => {
    const button = form.querySelector('button[type="submit"]');
    if (!button || button.disabled) return;
    button.disabled = true;
    button.dataset.label = button.innerHTML;
    button.innerHTML = '<span class="spinner"></span> Memproses...';
  }));
  document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => {
    if (!confirm(form.dataset.confirm || 'Lanjutkan tindakan ini?')) event.preventDefault();
  }));
});
