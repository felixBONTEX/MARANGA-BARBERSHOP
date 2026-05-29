const navToggle = document.querySelector('.nav-toggle');
const siteNav = document.querySelector('.site-nav');
const searchInput = document.getElementById('searchInput');
const filterButtons = document.querySelectorAll('.filter-btn');
const galleryCards = document.querySelectorAll('.gallery-card');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        siteNav.classList.toggle('nav-active');
    });
}

if (searchInput) {
    searchInput.addEventListener('input', () => {
        const query = searchInput.value.toLowerCase();
        galleryCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const category = card.dataset.category.toLowerCase();
            card.style.display = title.includes(query) || category.includes(query) ? 'grid' : 'none';
        });
    });
}

filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        filterButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        const filter = button.dataset.filter.toLowerCase();
        galleryCards.forEach(card => {
            const category = card.dataset.category.toLowerCase();
            card.style.display = filter === 'all' || category === filter ? 'grid' : 'none';
        });
    });
});

const counters = document.querySelectorAll('.counter');
counters.forEach(counter => {
    const updateCount = () => {
        const target = +counter.dataset.target;
        const current = +counter.innerText;
        const speed = 45;
        const increment = Math.ceil(target / speed);
        if (current < target) {
            counter.innerText = current + increment;
            setTimeout(updateCount, 25);
        } else {
            counter.innerText = target;
        }
    };
    updateCount();
});

const revealElements = document.querySelectorAll('.section-header, .style-card, .team-card, .testimonial-card, .service-card, .gallery-card, .booking-form-card, .booking-info-card, .admin-card, .history-card');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.15 });
revealElements.forEach(el => revealObserver.observe(el));
