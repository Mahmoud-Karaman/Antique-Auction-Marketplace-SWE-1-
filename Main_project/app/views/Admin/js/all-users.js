// View/Admin/js/all-users.js
// All Users: read-only list with search.

const searchInput = document.getElementById('searchInput');
const rows        = document.querySelectorAll('.user-row');
const emptyRow    = document.getElementById('emptyRow');

function applyFilter() {
    const query = searchInput.value.trim().toLowerCase();
    let visible = 0;

    rows.forEach((row) => {
        const show = row.dataset.search.includes(query);
        row.classList.toggle('hidden', !show);
        if (show) visible++;
    });

    emptyRow.classList.toggle('hidden', visible > 0);
}

// TODO: if you later load users with pagination from the Controller,
// replace this client-side filter with a server-side search request.
searchInput.addEventListener('input', applyFilter);
applyFilter();
