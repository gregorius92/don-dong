// One scroll position drives the journey in both directions, including anchor jumps.
(() => {
  const main = document.querySelector('[data-scroll-story]');
  if (!main) return;

  const header = document.querySelector('.header');
  const motion = matchMedia('(prefers-reduced-motion: no-preference) and (min-height: 471px)');
  const depthCache = new WeakMap();
  const scenes = [...main.querySelectorAll(
    '.product-photo, .product-select, .taste-img, .taste-copy, .buy .section-head, .channels, .review-grid, .faq-inner'
  )];
  const ease = t => t * t * (3 - 2 * t);
  const clamp = n => Math.min(1, Math.max(0, n));
  let frame = 0;

  function render() {
    frame = 0;
    const height = window.innerHeight;
    const head = header.offsetHeight;
    const bottom = document.documentElement.scrollHeight - height - window.scrollY;
    const bounds = scenes.map(scene => scene.getBoundingClientRect());

    // Each scene starts as it enters the viewport. Keep all controls accessible
    // on short pages where the final section cannot reach the viewport center.
    scenes.forEach((scene, i) => {
      const rect = bounds[i];
      const distance = Math.min(height * .43, rect.height * .55 + 100);
      const available = Math.max(1, Math.min(distance, height - rect.top + bottom));
      const enter = ease(clamp((height - rect.top) / available));
      const exit = ease(clamp((head - rect.bottom + distance) / distance));
      const depth = enter - exit;
      if (depthCache.get(scene) === depth) return;
      depthCache.set(scene, depth);
      scene.style.setProperty('--depth', depth);
      scene.style.setProperty('--drift', 1 - enter - exit);
    });
  }

  function schedule() {
    if (!frame) frame = requestAnimationFrame(render);
  }

  const observer = new ResizeObserver(schedule);
  function configure() {
    main.classList.toggle('scrolling', motion.matches);
    if (motion.matches) {
      window.addEventListener('scroll', schedule, {passive: true});
      window.addEventListener('resize', schedule);
      [main, ...scenes].forEach(el => observer.observe(el));
      schedule();
    } else {
      window.removeEventListener('scroll', schedule);
      window.removeEventListener('resize', schedule);
      observer.disconnect();
      cancelAnimationFrame(frame);
      frame = 0;
    }
  }
  motion.addEventListener('change', configure);
  configure();
})();
