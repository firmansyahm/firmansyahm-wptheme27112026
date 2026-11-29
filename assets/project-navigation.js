document.querySelectorAll('.ref-projects .hh-project-grid').forEach((track) => {
  const section = track.closest('.ref-projects');
  const cards = Array.from(track.children);
  if (cards.length < 2) return;
  ['Previous projects', 'Next projects'].forEach((label, index) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = index ? 'ref-next' : 'ref-prev';
    button.setAttribute('aria-label', label);
    button.textContent = index ? '›' : '‹';
    button.onclick = () => {
      const max = track.scrollWidth - track.clientWidth;
      const step = cards[1].offsetLeft - cards[0].offsetLeft;
      const left = index ? (track.scrollLeft >= max - 2 ? 0 : track.scrollLeft + step)
        : (track.scrollLeft <= 1 ? max : track.scrollLeft - step);
      track.scrollTo({ left, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    };
    section.append(button);
    const sync = () => { button.hidden = track.scrollWidth <= track.clientWidth + 1; };
    new ResizeObserver(sync).observe(track);
    sync();
  });
});
