// Shared behaviour for the portfolio starters: hash routing, enquiry forms, reveals.
// Each page defines window.WORK = [{slug, title, ...}] and window.renderWork(item, next) -> HTML.

const IMG = (id, w = 1600) =>
  `https://images.unsplash.com/${id}?w=${w}&q=80&auto=format&fit=crop`;
const SRCSET = (id) =>
  [640, 1080, 1600, 2200].map((w) => `${IMG(id, w)} ${w}w`).join(', ');
const pic = (id, alt, cls = '', sizes = '100vw') =>
  `<img class="${cls}" src="${IMG(id)}" srcset="${SRCSET(id)}" sizes="${sizes}" alt="${alt}" loading="lazy" decoding="async">`;

function route() {
  const m = location.hash.match(/^#\/work\/([\w-]+)/);
  const home = document.querySelector('[data-view="home"]');
  const work = document.querySelector('[data-view="work"]');
  if (m && window.WORK) {
    const i = WORK.findIndex((w) => w.slug === m[1]);
    if (i > -1) {
      work.innerHTML = renderWork(WORK[i], WORK[(i + 1) % WORK.length]);
      home.hidden = true;
      work.hidden = false;
      window.scrollTo(0, 0);
      document.title = `${WORK[i].title} · ${document.body.dataset.site}`;
      reveal(work);
      return;
    }
  }
  work.hidden = true;
  home.hidden = false;
  document.title = document.body.dataset.title;
  const target = location.hash.replace('#/', '');
  if (target) {
    const el = document.getElementById(target);
    if (el) el.scrollIntoView();
  }
}

function forms() {
  document.querySelectorAll('form[data-enquire]').forEach((f) => {
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!f.reportValidity()) return;
      const name = (new FormData(f).get('name') || '').toString().trim().split(' ')[0];
      const done = f.querySelector('[data-done]');
      done.querySelector('[data-name]').textContent = name || 'there';
      f.classList.add('is-sent');
      done.focus();
    });
  });
}

function reveal(root = document) {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const io = new IntersectionObserver(
    (es) => es.forEach((e) => {
      if (e.isIntersecting) {
        e.target.classList.add('in');
        io.unobserve(e.target);
      }
    }),
    { rootMargin: '0px 0px -8% 0px' }
  );
  root.querySelectorAll('.rv').forEach((el) => io.observe(el));
}

window.addEventListener('hashchange', route);
document.addEventListener('DOMContentLoaded', () => {
  document.documentElement.classList.add('js');
  route();
  forms();
  reveal();
});

// Inside a gallery card (framed), remove the Spacefast toolbar it injects into every page.
if (window.self !== window.top) {
  const strip = () => document.querySelectorAll('spacefast-bar, spacefast-collab').forEach((el) => el.remove());
  strip();
  new MutationObserver(strip).observe(document.documentElement, { childList: true, subtree: true });
}
