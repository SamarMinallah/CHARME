/* CHARME — interactive layer */
(() => {
  /* ---------- NAV ---------- */
  const nav = document.getElementById('nav');
  const burger = document.getElementById('burger');
  const overlay = document.getElementById('overlay');

  const setNavScroll = () => nav.classList.toggle('scrolled', window.scrollY > 20);
  setNavScroll();
  window.addEventListener('scroll', setNavScroll, { passive: true });

  const toggleMenu = (force) => {
    const open = force ?? !nav.classList.contains('open');
    nav.classList.toggle('open', open);
    overlay.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open);
    document.body.style.overflow = open ? 'hidden' : '';
  };
  burger.addEventListener('click', () => toggleMenu());
  overlay.querySelectorAll('a').forEach(a => a.addEventListener('click', () => toggleMenu(false)));

  /* ---------- HERO LINES ---------- */
  document.querySelectorAll('.hero__lines .reveal').forEach(p => {
    const d = +p.dataset.delay || 0;
    setTimeout(() => p.classList.add('in'), 700 + d);
  });

  /* ---------- INTERSECTION OBSERVER ---------- */
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('in');
        if (e.target.classList.contains('metrics')) startCounters();
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.18 });

  document.querySelectorAll('.zoom, .fade-up, .metrics').forEach(el => io.observe(el));

  /* ---------- COUNTERS ---------- */
  let countersStarted = false;
  function startCounters(){
    if (countersStarted) return; countersStarted = true;
    document.querySelectorAll('.metric__num').forEach(el => {
      const target = +el.dataset.count;
      const dur = 1800;
      const t0 = performance.now();
      const tick = (now) => {
        const p = Math.min(1, (now - t0) / dur);
        const eased = 1 - Math.pow(1 - p, 3);
        const val = Math.floor(target * eased);
        el.textContent = val >= 1000 ? val.toLocaleString() : val;
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    });
  }

  /* ---------- CAROUSEL ---------- */
  const carousel = document.getElementById('carousel');
  document.querySelectorAll('.carousel-arrows button').forEach(btn => {
    btn.addEventListener('click', () => {
      const dir = +btn.dataset.dir;
      const card = carousel.querySelector('.slide');
      const step = card.getBoundingClientRect().width + 16;
      carousel.scrollBy({ left: dir * step, behavior: 'smooth' });
    });
  });

  /* ---------- FAQ — close others ---------- */
  document.querySelectorAll('.faq details').forEach(d => {
    d.addEventListener('toggle', () => {
      if (d.open) document.querySelectorAll('.faq details').forEach(o => { if (o !== d) o.open = false; });
    });
  });

  /* ---------- BOOKING WIZARD ---------- */
  const wizard = document.getElementById('wizard');
  const steps = [...wizard.querySelectorAll('.step')];
  const dots = [...wizard.querySelectorAll('.dot')];
  let current = 0;
  const data = { service:'', staff:'', date:'', time:'', name:'', email:'', phone:'', notes:'' };

  /* Build dates dynamically (next 10 days, skipping Sundays) */
  const datesEl = document.getElementById('dates');
  const months = ['JAN','FEB','MAR','APR','MAY','JUN','JUL','AUG','SEP','OCT','NOV','DEC'];
  const days = ['SUN','MON','TUE','WED','THU','FRI','SAT'];
  const today = new Date();
  let added = 0, offset = 0;
  while (added < 10) {
    const d = new Date(today); d.setDate(today.getDate() + offset++);
    if (d.getDay() === 0) continue;
    const btn = document.createElement('button');
    btn.type='button';
    btn.dataset.date = `${days[d.getDay()]} ${d.getDate()} ${months[d.getMonth()]}`;
    btn.innerHTML = `<span class="d">${d.getDate()}</span><span class="m">${days[d.getDay()]}</span>`;
    datesEl.appendChild(btn);
    added++;
  }

  /* Toggle handlers (radios fire change, others click) */
  wizard.addEventListener('change', (e) => {
    if (e.target.name === 'service') data.service = e.target.value;
    if (e.target.name === 'staff') data.staff = e.target.value;
  });
  datesEl.addEventListener('click', (e) => {
    const b = e.target.closest('button'); if (!b) return;
    datesEl.querySelectorAll('button').forEach(x => x.classList.remove('active'));
    b.classList.add('active'); data.date = b.dataset.date;
  });
  wizard.querySelector('.times').addEventListener('click', (e) => {
    const b = e.target.closest('button'); if (!b) return;
    wizard.querySelectorAll('.times button').forEach(x => x.classList.remove('active'));
    b.classList.add('active'); data.time = b.dataset.time;
  });

  /* Step navigation */
  const goto = (i) => {
    if (i < 0 || i >= steps.length) return;
    steps[current].classList.remove('active');
    current = i;
    steps[current].classList.add('active');
    dots.forEach((d, idx) => d.classList.toggle('active', idx <= current));
    wizard.scrollIntoView({ behavior:'smooth', block:'start' });
  };

  const validate = () => {
    if (current === 0 && !data.service) return alert('Please select a ritual.'), false;
    if (current === 1 && !data.staff) return alert('Please choose your artist.'), false;
    if (current === 2 && (!data.date || !data.time)) return alert('Please pick a date and time.'), false;
    if (current === 3) {
      const f = wizard.querySelector('[data-step="4"]');
      data.name = f.querySelector('[name=name]').value.trim();
      data.email = f.querySelector('[name=email]').value.trim();
      data.phone = f.querySelector('[name=phone]').value.trim();
      data.notes = f.querySelector('[name=notes]').value.trim();
      if (!data.name || !data.email || !data.phone) { alert('Name, email and phone are required.'); return false; }
    }
    return true;
  };

  wizard.addEventListener('click', (e) => {
    if (e.target.matches('[data-next]'))  { if (validate()) goto(current + 1); }
    if (e.target.matches('[data-prev]'))    goto(current - 1);
    if (e.target.matches('[data-submit]')) { if (validate()) { renderSummary(); goto(4); } }
    if (e.target.matches('[data-restart]')){ resetForm(); goto(0); }
  });

  const renderSummary = () => {
    const s = document.getElementById('summary');
    s.innerHTML = `
      <b>Ritual</b>${data.service}
      <b>Artist</b>${data.staff}
      <b>When</b>${data.date} · ${data.time}
      <b>Confirmation sent to</b>${data.email}
    `;
  };

  const resetForm = () => {
    wizard.reset();
    Object.keys(data).forEach(k => data[k] = '');
    wizard.querySelectorAll('.active').forEach(el => {
      if (el.matches('button')) el.classList.remove('active');
    });
  };
})();
// alerts

