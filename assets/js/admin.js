(() => {
  'use strict';

  document.querySelectorAll('[data-admin-file-preview]').forEach(input => {
    const preview = document.getElementById(input.dataset.adminFilePreview);
    const name = input.dataset.adminFileName ? document.getElementById(input.dataset.adminFileName) : null;
    const remove = input.dataset.adminFileRemove ? document.getElementById(input.dataset.adminFileRemove) : null;
    let objectUrl = null;

    const releaseObjectUrl = () => {
      if (objectUrl) URL.revokeObjectURL(objectUrl);
      objectUrl = null;
    };

    const clear = () => {
      releaseObjectUrl();
      input.value = '';
      if (preview) {
        preview.removeAttribute('src');
        preview.classList.add('d-none');
      }
      if (name) name.textContent = '';
    };

    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (!file) return;
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
        clear();
        window.alert('Pilih foto JPG, PNG, atau WEBP maksimal 5 MB.');
        return;
      }
      releaseObjectUrl();
      objectUrl = URL.createObjectURL(file);
      if (preview) {
        preview.src = objectUrl;
        preview.classList.remove('d-none');
      }
      if (name) name.textContent = file.name;
    });
    if (remove) remove.addEventListener('click', clear);
    window.addEventListener('pagehide', releaseObjectUrl, { once: true });
  });

  document.querySelectorAll('form[data-admin-submit]').forEach(form => {
    form.addEventListener('submit', () => {
      const button = form.querySelector('button[type="submit"]');
      if (!button) return;
      button.disabled = true;
      button.dataset.originalText = button.textContent;
      button.textContent = 'Menyimpan...';
      window.setTimeout(() => {
        if (document.body.contains(button)) {
          button.disabled = false;
          button.textContent = button.dataset.originalText;
        }
      }, 10000);
    });
  });

  document.querySelectorAll('[data-password-toggle]').forEach(button => {
    const target = document.getElementById(button.dataset.passwordToggle);
    if (!target) return;
    button.addEventListener('click', () => {
      const visible = target.type === 'text';
      target.type = visible ? 'password' : 'text';
      button.setAttribute('aria-pressed', String(!visible));
    });
  });
})();
