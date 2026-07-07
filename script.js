// Scroll-reveal: fade + rise elements into view as the user scrolls
const revealEls = document.querySelectorAll('.reveal');
const io = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('is-visible');
      io.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });
revealEls.forEach(el => io.observe(el));

// Journey video: click-to-play/pause, hide the play ring once playing
const video = document.getElementById('journeyVideo');
const playBtn = document.getElementById('mediaPlay');
const frame = document.getElementById('mediaFrame');

if (video && playBtn && frame) {
  frame.addEventListener('click', () => {
    if (video.paused) {
      video.play().catch(() => {}); // swallow autoplay/format errors gracefully
      playBtn.classList.add('is-hidden');
    } else {
      video.pause();
      playBtn.classList.remove('is-hidden');
    }
  });

  video.addEventListener('ended', () => {
    playBtn.classList.remove('is-hidden');
  });
}