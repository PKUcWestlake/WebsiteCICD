document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('menuToggle');
  const nav = document.getElementById('navLinks');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      nav.classList.toggle('open');
      toggle.textContent = nav.classList.contains('open') ? '×' : '☰';
      toggle.setAttribute('aria-expanded', nav.classList.contains('open') ? 'true' : 'false');
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => nav.classList.remove('open')));
  }

  const search = document.getElementById('competitionSearch');
  const cards = [...document.querySelectorAll('.searchable-card')];
  const filters = [...document.querySelectorAll('.filter-btn')];
  let activeFilter = 'all';
  function filterCards() {
    const query = (search?.value || '').toLowerCase();
    let visible = 0;
    cards.forEach(card => {
      const matchesText = card.textContent.toLowerCase().includes(query);
      const matchesCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
      card.hidden = !(matchesText && matchesCategory);
      if (!card.hidden) visible++;
    });
    const empty = document.getElementById('emptySearch');
    if (empty) empty.hidden = visible !== 0;
  }
  search?.addEventListener('input', filterCards);
  filters.forEach(btn => btn.addEventListener('click', () => {
    filters.forEach(item => item.classList.remove('active'));
    btn.classList.add('active'); activeFilter = btn.dataset.filter; filterCards();
  }));

  const form = document.getElementById('contactForm');
  form?.addEventListener('submit', event => {
    event.preventDefault();
    const name = new FormData(form).get('name');
    document.getElementById('formFeedback').textContent = `Terima kasih, ${name}! Pesan demo berhasil divalidasi di browser.`;
    form.reset();
  });
});
