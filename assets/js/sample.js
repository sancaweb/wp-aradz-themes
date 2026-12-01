function applyPortfolioFilters(section) {
    const category = section.dataset.activeCategory || 'all';
    const search = section.querySelector('[data-product-search]');
    const query = search ? search.value.trim().toLowerCase() : '';
    const manualOrder = section.dataset.manualOrder === 'true';
    let visibleProducts = 0;

    section.querySelectorAll('.cat-btn').forEach((button) => {
        const active = button.dataset.cat === category;
        button.classList.toggle('active', active);
        button.classList.toggle('bg-brand-red', active);
        button.classList.toggle('text-white', active);
        button.classList.toggle('text-slate-600', !active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    const cards = Array.from(section.querySelectorAll('.product-card'));
    cards.forEach((card) => {
        const categories = (card.dataset.category || '').split(/\s+/).filter(Boolean);
        const matchesCategory = manualOrder
            ? ('all' === category ? card.dataset.inAll === '1' : categories.includes(category))
            : ('all' === category || categories.includes(category));
        const matchesSearch = (card.dataset.name || '').toLowerCase().includes(query);
        const visible = matchesCategory && matchesSearch;
        card.style.display = visible ? '' : 'none';
        if (visible) visibleProducts++;
    });

    if (manualOrder) {
        const grid = section.querySelector('[data-product-grid]');
        if (grid) {
            const cardsWithOrder = cards.map((card) => {
                let orderByTab = {};
                try {
                    orderByTab = JSON.parse(card.dataset.orderByTab || '{}');
                } catch (error) {
                    orderByTab = {};
                }
                return {
                    card,
                    order: Object.prototype.hasOwnProperty.call(orderByTab, category) ? Number(orderByTab[category]) : Number.MAX_SAFE_INTEGER,
                    originalOrder: Number(card.dataset.originalOrder || 0),
                };
            });
            cardsWithOrder.sort((left, right) => {
                if (left.order !== right.order) return left.order - right.order;
                return left.originalOrder - right.originalOrder;
            });
            cardsWithOrder.forEach(({ card }) => grid.appendChild(card));
        }
    }

    const emptyMessage = section.querySelector('[data-product-empty]');
    if (emptyMessage) emptyMessage.classList.toggle('hidden', visibleProducts > 0);
}

function filterCategory(category) {
    document.querySelectorAll('[data-aradz-product-portfolio]').forEach((section) => {
        section.dataset.activeCategory = category;
        applyPortfolioFilters(section);
    });
}

function handleFormSubmit(event) {
    event.preventDefault();
    alert('Thank you for your inquiry! Your request has been logged. (Programmer Note: Connect this form to your PHP mailer or web3forms script).');
}

document.querySelectorAll('a[data-filter-category]').forEach((element) => {
    element.addEventListener('click', () => filterCategory(element.dataset.filterCategory));
});

document.querySelectorAll('[data-aradz-product-portfolio]').forEach((section) => {
    section.dataset.activeCategory = 'all';
    section.querySelectorAll('.cat-btn').forEach((button) => {
        button.addEventListener('click', () => {
            section.dataset.activeCategory = button.dataset.cat;
            applyPortfolioFilters(section);
        });
    });

    const search = section.querySelector('[data-product-search]');
    if (search) search.addEventListener('input', () => applyPortfolioFilters(section));
    applyPortfolioFilters(section);
});

const rfqForm = document.querySelector('#rfq form');
if (rfqForm) rfqForm.addEventListener('submit', handleFormSubmit);

const specDownloadButton = document.querySelector('[data-download-spec]');
if (specDownloadButton) {
    specDownloadButton.addEventListener('click', () => {
        alert('Programmer action: Link this button to actual PDF file inside /downloads/ folder.');
    });
}
