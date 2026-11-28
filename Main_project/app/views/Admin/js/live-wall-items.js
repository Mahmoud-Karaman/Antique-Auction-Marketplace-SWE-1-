// View/Admin/js/live-wall-items.js
// Live Wall Items: search + confirm before removing from the wall.

const searchInput = document.getElementById('searchInput');
const emptyRow    = document.getElementById('emptyRow');

function applyFilter() {
    const query = searchInput.value.trim().toLowerCase();
    let visible = 0;

    document.querySelectorAll('.item-row').forEach((row) => {
        const show = row.dataset.search.includes(query);
        row.classList.toggle('hidden', !show);
        if (show) visible++;
    });

    emptyRow.classList.toggle('hidden', visible > 0);
}

searchInput.addEventListener('input', applyFilter);

document.querySelectorAll('.remove-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const row = btn.closest('tr');
        if (!confirm('Remove "' + row.dataset.title + '" from the wall?')) return;

        // TODO: send { id: row.dataset.id } to your PHP Controller here (fetch/AJAX)
        // so the item is removed from the Wall in SQL Server.

        row.remove();
        applyFilter();
    });
});

applyFilter();
