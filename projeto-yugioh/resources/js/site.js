document.addEventListener('DOMContentLoaded', () => {
    const category = document.querySelector('select[name="category"]');
    const monsterType = document.querySelector('select[name="monster_type"]');
    const level = document.querySelector('select[name="level"]');
    const updateMonsterFilters = () => {
        const enabled = !category || !category.value || category.value === 'monster';
        [monsterType, level].filter(Boolean).forEach((control) => {
            control.disabled = !enabled;
            control.closest('label')?.classList.toggle('is-disabled', !enabled);
        });
    };
    category?.addEventListener('change', updateMonsterFilters);
    updateMonsterFilters();
});
