const menuToggle = document.querySelector('[data-menu-toggle]');
const siteHeader = document.querySelector('[data-site-header]');

menuToggle?.addEventListener('click', () => {
    const isOpen = siteHeader?.classList.toggle('open') ?? false;
    menuToggle.setAttribute('aria-expanded', String(isOpen));
});

const entryType = document.querySelector('#entry-type');
const entryCategory = document.querySelector('#entry-category');

function syncEntryCategories(keepPrevious = false) {
    if (!entryType || !entryCategory) {
        return;
    }

    const groupLabel = entryType.value === 'income' ? 'Income' : entryType.value === 'savings' ? 'Savings' : 'Expenses';
    const groups = [...entryCategory.querySelectorAll('optgroup')];
    groups.forEach((group) => {
        group.hidden = group.label !== groupLabel;
    });

    const activeGroup = groups.find((group) => group.label === groupLabel);
    const priorCategory = keepPrevious ? entryCategory.dataset.previousCategory : '';
    const matchingOption = activeGroup?.querySelector('option') && [...activeGroup.querySelectorAll('option')].find((option) => option.value === priorCategory);

    if (matchingOption) {
        matchingOption.selected = true;
    } else if (activeGroup?.querySelector('option')) {
        activeGroup.querySelector('option').selected = true;
    }
}

entryType?.addEventListener('change', () => syncEntryCategories());
syncEntryCategories(true);
