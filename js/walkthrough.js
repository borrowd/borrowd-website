// Homepage product walkthrough (How it works section).
// - Swaps in the square mobile cut at <=780px (same breakpoint as styles.css).
// - Autoplays muted once the video is half in view; pauses when scrolled away
//   and resumes on return. Never autoplays under prefers-reduced-motion.
// - Plays once (no loop). One button: Pause while playing, Play when paused,
//   Replay once finished.
// Without JS the <video> keeps its native controls and the desktop file.
(function () {
  const figure = document.querySelector('.walkthrough');
  if (!figure) return;
  const video = figure.querySelector('video');
  const source = video.querySelector('source');
  const btn = figure.querySelector('.walkthrough-toggle');

  const desktop = { src: source.getAttribute('src'), poster: video.getAttribute('poster') };
  const mobile = { src: video.dataset.mobileSrc, poster: video.dataset.mobilePoster };
  const narrow = window.matchMedia('(max-width: 780px)');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  let inView = false;
  let userPaused = false;

  // Translated labels come from data-label-* attributes on the button.
  const labels = {
    playing: btn.dataset.labelPlaying || 'Pause video',
    paused: btn.dataset.labelPaused || 'Play video',
    ended: btn.dataset.labelEnded || 'Replay video',
  };
  function setState(state) {
    btn.dataset.state = state;
    btn.setAttribute('aria-label', labels[state]);
  }

  function pickSource() {
    const want = narrow.matches ? mobile : desktop;
    if (source.getAttribute('src') === want.src) return;
    source.setAttribute('src', want.src);
    video.setAttribute('poster', want.poster);
    video.load();
    setState('paused');
  }

  function shouldAutoplay() {
    return inView && !userPaused && !video.ended && !reducedMotion.matches;
  }

  function tryPlay() {
    const p = video.play();
    // Autoplay can still be refused (e.g. low-power mode); the Play button covers it.
    if (p && p.catch) p.catch(function () { setState('paused'); });
  }

  // Hand control to our button.
  video.removeAttribute('controls');
  btn.hidden = false;
  pickSource();

  video.addEventListener('play', function () { setState('playing'); });
  video.addEventListener('pause', function () { if (!video.ended) setState('paused'); });
  video.addEventListener('ended', function () { setState('ended'); });

  btn.addEventListener('click', function () {
    if (video.ended) {
      video.currentTime = 0;
      userPaused = false;
      tryPlay();
    } else if (video.paused) {
      userPaused = false;
      tryPlay();
    } else {
      userPaused = true;
      video.pause();
    }
  });

  narrow.addEventListener('change', function () {
    pickSource();
    if (shouldAutoplay()) tryPlay();
  });

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      inView = entries[0].isIntersecting;
      if (shouldAutoplay()) tryPlay();
      else if (!inView && !video.paused) video.pause();
    }, { threshold: 0.5 }).observe(video);
  }
})();
