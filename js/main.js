document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile navigation toggle
    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // 2. Event category filtering on Events/Gallery page
    const filterButtons = document.querySelectorAll('.filter-btn');
    const eventCards = document.querySelectorAll('.event-card');

    if (filterButtons.length > 0 && eventCards.length > 0) {
        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const selectedCategory = button.dataset.category;

                filterButtons.forEach((btn) => btn.classList.remove('active'));
                button.classList.add('active');

                eventCards.forEach((card) => {
                    const cardCategory = card.dataset.category;
                    const matches = selectedCategory === 'all' || cardCategory === selectedCategory;
                    card.style.display = matches ? 'flex' : 'none';
                });
            });
        });
    }

    // 3. FAQ accordion on About page
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            if (item) {
                item.classList.toggle('open');
            }
        });
    });

    // 4. Client-side validation helper for forms on Join/Contact page
    const forms = document.querySelectorAll('.validated-form');

    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const requiredInputs = form.querySelectorAll('[required]');
            let valid = true;

            requiredInputs.forEach((input) => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = '#d93025';
                } else {
                    input.style.borderColor = '#c5d6e6';
                }
            });

            if (!valid) {
                event.preventDefault();
                alert('Please fill out all required fields before submitting.');
            }
        });
    });
});