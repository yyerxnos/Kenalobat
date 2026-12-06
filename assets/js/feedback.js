/**
 * Feedback Form Controller
 * Mengelola pengiriman kritik dan saran pengunjung.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('feedback-form');
  if (!form) return;

  const submitBtn = form.querySelector('button[type="submit"]');
  const btnText = submitBtn.innerHTML;
  const feedbackAlert = document.getElementById('feedback-alert');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(form);
    const payload = {
      nama: formData.get('nama'),
      email: formData.get('email'),
      jenis: formData.get('jenis'),
      pesan: formData.get('pesan')
    };

    // Validasi sederhana
    if (!payload.jenis || !payload.pesan) {
      showAlert('danger', 'Mohon isi jenis masukan dan pesan Anda.');
      return;
    }

    setLoading(true);

    try {
      const result = await FeedbackService.submit(payload);

      if (result.success) {
        showAlert('success', 'Terima kasih! Masukan Anda telah berhasil dikirim.');
        form.reset();
      } else {
        // Jika backend belum tersedia atau error
        if (result.error && result.error.kind === 'http' && result.error.detail.status === 404) {
          showAlert('warning', '<strong>Integrasi Tertunda:</strong> Backend untuk pengiriman masukan belum tersedia (BLOCKED: BACKEND DEPENDENCY).');
        } else {
          showAlert('danger', 'Gagal mengirim masukan: ' + result.error.message);
        }
      }
    } catch (err) {
      showAlert('danger', 'Terjadi kesalahan sistem. Silakan coba lagi nanti.');
    } finally {
      setLoading(false);
    }
  });

  function setLoading(isLoading) {
    if (isLoading) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        Mengirim...
      `;
    } else {
      submitBtn.disabled = false;
      submitBtn.innerHTML = btnText;
    }
  }

  function showAlert(type, message) {
    feedbackAlert.className = `alert alert-${type} alert-dismissible fade show mb-4`;
    feedbackAlert.innerHTML = `
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    feedbackAlert.classList.remove('d-none');
    
    // Scroll ke alert
    feedbackAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
});
