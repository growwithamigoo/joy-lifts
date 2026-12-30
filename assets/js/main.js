// Full-width hero slider: live slide counter & reduced-motion support.
(() => {
  const slider = document.querySelector('#heroSlider');
  if (!slider) return;
  const counter = slider.querySelector('[data-slide-current]');
  const dots = slider.querySelectorAll('.hero-dots button');

  slider.addEventListener('slide.bs.carousel', e => {
    if (counter) counter.textContent = String(e.to + 1).padStart(2, '0');
    dots.forEach((btn, idx) => {
      const on = idx === e.to;
      btn.classList.toggle('active', on);
      if (on) btn.setAttribute('aria-current', 'true');
      else btn.removeAttribute('aria-current');
    });
  });

  if (matchMedia('(prefers-reduced-motion: reduce)').matches && window.bootstrap) {
    bootstrap.Carousel.getOrCreateInstance(slider, { ride: false, interval: false }).pause();
  }
})();

// Hero lift: doors close, the car travels, doors open on another lift type.
(() => {
  const lift = document.querySelector('.lift');
  if (!lift) return;
  const stops = JSON.parse(lift.dataset.stops);
  const img = lift.querySelector('.lift-opening img');
  const label = lift.querySelector('.lift-display span');
  const link = lift.querySelector('.lift-caption a');
  const text = lift.querySelector('.lift-caption span');
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const wait = ms => new Promise(r => setTimeout(r, calm ? 0 : ms));
  let at = 0, busy = false;

  const load = src => new Promise(r => {
    const i = new Image();
    i.onload = i.onerror = r;
    i.src = src;
  });

  async function travel(step, button) {
    if (busy) return;
    busy = true;
    button.classList.add('lit');
    lift.classList.add('closed', step > 0 ? 'up' : 'down');
    at = (at + step + stops.length) % stops.length;
    const stop = stops[at];
    await Promise.all([wait(1050), load(stop.image)]);
    img.src = stop.image;
    img.alt = stop.alt;
    label.textContent = at + 1;
    text.textContent = stop.short;
    link.textContent = stop.name;
    link.href = stop.url;
    await wait(350);
    lift.classList.remove('closed', 'up', 'down');
    await wait(900);
    button.classList.remove('lit');
    busy = false;
  }

  lift.querySelectorAll('[data-step]').forEach(b =>
    b.addEventListener('click', () => travel(Number(b.dataset.step), b)));

  // Arrive once on page load.
  if (!calm) {
    lift.classList.add('closed');
    setTimeout(() => lift.classList.remove('closed'), 700);
  }
})();
