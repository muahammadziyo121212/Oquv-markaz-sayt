document.addEventListener('DOMContentLoaded', () => {
  const root = document.documentElement, saved = localStorage.getItem('adm-theme'); if (saved) root.setAttribute('data-bs-theme', saved);
  document.getElementById('themeBtn')?.addEventListener('click', () => { const t = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark'; root.setAttribute('data-bs-theme', t); localStorage.setItem('adm-theme', t); });
  const sb = document.getElementById('sidebar');
  document.getElementById('menuBtn')?.addEventListener('click', () => sb.classList.toggle('open'));
  document.getElementById('backdrop')?.addEventListener('click', () => sb.classList.remove('open'));
  document.querySelectorAll('.status-sel').forEach(s => s.addEventListener('change', () => s.form.submit()));
  document.querySelectorAll('.js-confirm').forEach(f => f.addEventListener('submit', e => { if (!confirm('O‘chirishni tasdiqlaysizmi?')) e.preventDefault(); }));
  const mk = (id, type) => { const c = document.getElementById(id); if (!c || !window.Chart) return;
    new Chart(c, { type, data: { labels: JSON.parse(c.dataset.labels), datasets: [{ data: JSON.parse(c.dataset.values), label: 'Arizalar', borderColor: '#6366f1', backgroundColor: type === 'line' ? 'rgba(99,102,241,.15)' : ['#6366f1', '#ec4899', '#22c55e', '#f59e0b', '#06b6d4'], fill: true, tension: .4 }] }, options: { plugins: { legend: { display: type !== 'line' } } } }); };
  mk('chartDay', 'line'); mk('chartCourse', 'doughnut');
});
