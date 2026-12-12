document.addEventListener('DOMContentLoaded', () => {
  if (!window.gsap) return; gsap.registerPlugin(ScrollTrigger);
  // Page entrance + hero stagger
  gsap.from('main', { y: 30, opacity: 0, duration: .8, ease: 'power3.out', delay: .2 });
  gsap.from('.hero-anim', { y: 40, opacity: 0, duration: .8, stagger: .15, delay: .5, ease: 'power3.out' });
  gsap.from('.float-card', { scale: .6, opacity: 0, duration: .9, stagger: .2, delay: .9, ease: 'back.out(1.7)' });
  // Scroll reveals
  gsap.utils.toArray('.reveal').forEach((el, i) => gsap.from(el, { y: 50, opacity: 0, duration: .8, ease: 'power3.out', delay: (i % 4) * .08,
    scrollTrigger: { trigger: el, start: 'top 88%', once: true } }));
  // Counter up
  document.querySelectorAll('.counter').forEach(c => { const o = { v: 0 };
    ScrollTrigger.create({ trigger: c, start: 'top 90%', once: true, onEnter: () => gsap.to(o, { v: +c.dataset.target, duration: 2, ease: 'power2.out', onUpdate: () => c.textContent = Math.round(o.v) }) }); });
  // 3D tilt
  document.querySelectorAll('.tilt').forEach(card => {
    card.addEventListener('mousemove', e => { const r = card.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      gsap.to(card, { rotateY: x * 10, rotateX: -y * 10, y: -6, transformPerspective: 800, duration: .3 }); });
    card.addEventListener('mouseleave', () => gsap.to(card, { rotateY: 0, rotateX: 0, y: 0, duration: .5 })); });
});
