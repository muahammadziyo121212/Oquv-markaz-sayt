document.addEventListener('DOMContentLoaded', () => {
  // Preloader
  window.addEventListener('load', () => { const p = document.getElementById('preloader'); if (p) { p.style.transition = 'opacity .5s'; p.style.opacity = 0; setTimeout(() => p.remove(), 500); } });
  setTimeout(() => document.getElementById('preloader')?.remove(), 3000);

  // Enroll modal
  const modalEl = document.getElementById('enrollModal');
  const modal = modalEl ? new bootstrap.Modal(modalEl) : null;
  document.querySelectorAll('[data-enroll]').forEach(b => b.addEventListener('click', () => {
    const off = bootstrap.Offcanvas.getInstance(document.getElementById('mobMenu')); off?.hide();
    if (b.dataset.course) modalEl.querySelector('[name=course_id]').value = b.dataset.course;
    modal?.show();
  }));

  // Phone mask +998
  document.querySelectorAll('.phone-mask').forEach(inp => {
    const fmt = v => { let d = v.replace(/\D/g, ''); if (!d.startsWith('998')) d = '998' + d.replace(/^998?/, ''); d = d.slice(0, 12);
      const m = d.match(/^(\d{3})(\d{0,2})(\d{0,3})(\d{0,2})(\d{0,2})$/); return '+' + [m[1], m[2], m[3], m[4], m[5]].filter(Boolean).join(' '); };
    inp.addEventListener('focus', () => { if (!inp.value) inp.value = '+998 '; });
    inp.addEventListener('input', () => inp.value = fmt(inp.value));
  });

  // Form submit
  document.querySelectorAll('.enroll-form').forEach(f => f.addEventListener('submit', async e => {
    e.preventDefault(); const msg = f.querySelector('.form-msg'); const btn = f.querySelector('button[type=submit]');
    btn.disabled = true; msg.innerHTML = '';
    try {
      const r = await fetch('/submit.php', { method: 'POST', body: new FormData(f) }); const j = await r.json();
      if (j.ok) {
        f.innerHTML = '<div class="success-box"><div class="check"><i class="bi bi-check-lg"></i></div><h4 class="fw-bold">Arizangiz qabul qilindi!</h4><p class="text-muted">Tez orada siz bilan bog‘lanamiz.</p></div>';
        if (window.gsap) gsap.from('.success-box h4,.success-box p', { y: 20, opacity: 0, stagger: .15, delay: .3 });
      } else { msg.innerHTML = '<div class="alert alert-danger py-2">' + j.error + '</div>'; btn.disabled = false; }
    } catch (err) { msg.innerHTML = '<div class="alert alert-danger py-2">Tarmoq xatosi</div>'; btn.disabled = false; }
  }));

  // Ripple
  document.addEventListener('click', e => { const b = e.target.closest('.ripple'); if (!b) return;
    const r = b.getBoundingClientRect(), s = Math.max(r.width, r.height), sp = document.createElement('span');
    sp.className = 'rp'; sp.style.cssText = `width:${s}px;height:${s}px;left:${e.clientX - r.left - s / 2}px;top:${e.clientY - r.top - s / 2}px`;
    b.appendChild(sp); setTimeout(() => sp.remove(), 600); });

  // Course filter
  const grid = document.getElementById('courseGrid');
  if (grid) {
    const apply = id => {
      document.querySelectorAll('.filter-btn').forEach(b => { const on = b.dataset.filter === id; b.classList.toggle('btn-grad', on); b.classList.toggle('btn-outline-dark', !on); });
      grid.querySelectorAll('.course-item').forEach(it => { const show = id === 'all' || it.dataset.cat === id; it.style.display = show ? '' : 'none';
        if (show && window.gsap) gsap.fromTo(it, { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: .4 }); }); };
    document.querySelectorAll('.filter-btn').forEach(b => b.addEventListener('click', () => apply(b.dataset.filter)));
    const init = grid.dataset.initial; apply(init && init !== '0' ? init : 'all');
  }
});
