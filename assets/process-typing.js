(() => {
  const phrase = document.querySelector('.ref-process > h2 mark');
  if (!phrase || !phrase.textContent.trim() || !('IntersectionObserver' in window)) return;

  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const text = phrase.textContent;
  const letters = typeof Intl.Segmenter === 'function'
    ? Array.from(new Intl.Segmenter().segment(text), part => part.segment)
    : Array.from(text);
  const interval = Math.min(110, 1800 / letters.length);
  const readingPause = 2000;

  // The original sets the width and supplies the accessible text during every cycle.
  const original = document.createElement('span');
  original.className = 'ref-typing-original';
  const preview = document.createElement('span');
  preview.className = 'ref-typing-preview';
  preview.setAttribute('aria-hidden', 'true');

  let visible = false;
  let timer;
  let count;

  function type() {
    count++;
    preview.textContent = letters.slice(0, count).join('');
    if (count === letters.length) {
      phrase.classList.remove('is-typing');
      timer = window.setTimeout(start, readingPause);
    } else {
      timer = window.setTimeout(type, interval);
    }
  }

  function start() {
    count = 0;
    preview.textContent = '';
    phrase.classList.add('is-typing');
    timer = window.setTimeout(type, interval);
  }

  function sync() {
    if (visible && !document.hidden && !motion.matches) {
      if (original.parentNode === phrase) return;
      original.append(...phrase.childNodes);
      phrase.append(original, preview);
      phrase.classList.add('ref-typing');
      start();
    } else if (original.parentNode === phrase) {
      window.clearTimeout(timer);
      phrase.classList.remove('ref-typing', 'is-typing');
      phrase.replaceChildren(...original.childNodes);
    }
  }

  const observer = new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    sync();
  });
  motion.addEventListener('change', sync);
  document.addEventListener('visibilitychange', sync);
  observer.observe(phrase.parentElement);
})();
