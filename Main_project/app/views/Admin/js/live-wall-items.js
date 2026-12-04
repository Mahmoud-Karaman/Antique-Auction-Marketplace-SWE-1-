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

function removeItem(button) {
    const row = button.closest('.item-row');
    if (!row || !confirm('Remove "' + row.dataset.title + '" from the wall?')) return;

    button.disabled = true;

    $.ajax({
        url: button.dataset.endpoint,
        type: 'POST',
        dataType: 'json',
        data: { id: row.dataset.id },
        success: function (response) {
            if (!response.success) {
                alert(response.message || 'The item could not be removed.');
                return;
            }

            row.remove();
            applyFilter();
        },
        error: function (xhr) {
            const response = xhr.responseJSON;
            alert(response && response.message
                ? response.message
                : 'The item could not be removed. Please try again.');
        },
        complete: function () {
            button.disabled = false;
        }
    });
}

applyFilter();
