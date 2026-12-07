// Animasi hero: enhancement terpisah tanpa menyentuh data katalog atau detail obat.
document.addEventListener('DOMContentLoaded', () => {
  const hero = document.querySelector('.hero-section');
  if (!hero) return;
  const input = hero.querySelector('#home-search');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let typingTimer = null;
  let typingStopped = false;
  const placeholders = ['Cari Paracetamol...', 'Cari Cetirizine...', 'Cari Oralit...'];
  let placeholderIndex = 0;
  let characterIndex = 0;

  const typePlaceholder = () => {
    if (!input || typingStopped || reduceMotion.matches) return;
    const text = placeholders[placeholderIndex];
    input.setAttribute('placeholder', text.slice(0, characterIndex));
    characterIndex += 1;
    if (characterIndex <= text.length) { typingTimer = window.setTimeout(typePlaceholder, 70); return; }
    typingTimer = window.setTimeout(() => {
      placeholderIndex = (placeholderIndex + 1) % placeholders.length;
      characterIndex = 0;
      typePlaceholder();
    }, 1400);
  };
  const stopTyping = () => {
    typingStopped = true;
    if (typingTimer) window.clearTimeout(typingTimer);
  };
  input?.addEventListener('focus', stopTyping, { once: true });
  window.addEventListener('pagehide', stopTyping, { once: true });
  typePlaceholder();
});

// Stagger entrance dan IntersectionObserver scroll reveal untuk kartu obat & artikel
document.addEventListener('DOMContentLoaded', () => {
  const animTargets = Array.from(document.querySelectorAll('.medicine-card, .article-card, .feature-pillar-card, .principle-item'));
  if (!animTargets.length) return;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const root = document.documentElement;

  if (reduceMotion.matches) return;

  root.classList.add('js-motion');

  animTargets.forEach((el, index) => {
    el.classList.add('anim-ready');
    el.style.setProperty('--card-index', String(index % 6));
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
  
  animTargets.forEach((el) => observer.observe(el));

  // Tilt hanya untuk medicine-card di desktop
  if (finePointer && window.innerWidth >= 992) {
    document.querySelectorAll('.medicine-card').forEach((card) => {
      card.classList.add('tilt-on');
      card.addEventListener('pointermove', (event) => {
        const box = card.getBoundingClientRect();
        const x = (event.clientX - box.left) / box.width - 0.5;
        const y = (event.clientY - box.top) / box.height - 0.5;
        card.style.setProperty('--tilt-x', `${(x * 4).toFixed(2)}deg`);
        card.style.setProperty('--tilt-y', `${(-y * 4).toFixed(2)}deg`);
      });
      card.addEventListener('pointerleave', () => {
        card.style.setProperty('--tilt-x', '0deg');
        card.style.setProperty('--tilt-y', '0deg');
      });
    });
  }
});

// Halaman detail: progress baca, gambar masuk sekali, info muncul bertahap saat terlihat.
document.addEventListener('DOMContentLoaded', () => {
  const detail = document.querySelector('.detail-page');
  if (!detail) return;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (reduceMotion.matches) return;

  document.documentElement.classList.add('js-motion');

  const bar = document.createElement('div');
  bar.className = 'read-progress';
  bar.setAttribute('aria-hidden', 'true');
  document.body.appendChild(bar);
  const updateBar = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    const ratio = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
    bar.style.transform = `scaleX(${ratio.toFixed(3)})`;
  };
  updateBar();
  window.addEventListener('scroll', updateBar, { passive: true });
  window.addEventListener('resize', updateBar);

  const image = document.querySelector('.product-visual img');
  if (image) image.classList.add('detail-image-in');

  const articles = Array.from(document.querySelectorAll('.info-list article'));
  articles.forEach((article, index) => {
    article.classList.add('info-ready');
    article.style.setProperty('--info-index', String(index));
    if (index === 2 || index === 3) article.classList.add('is-caution');
  });
  if (!articles.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.2, rootMargin: '0px 0px -30px 0px' });
  articles.forEach((article) => observer.observe(article));
});

// Halaman Edukasi & Tentang: aktifkan motion mode jika bukan reduced motion
document.addEventListener('DOMContentLoaded', () => {
  const pageContainer = document.querySelector('.edukasi-page, .tentang-page, .catalog-page');
  if (!pageContainer) return;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (reduceMotion.matches) return;
  document.documentElement.classList.add('js-motion');
});
