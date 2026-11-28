// View/Admin/js/admin-dashboard.js
// Dashboard: quick-review modal + live stat counters.

// ----- Stat counters -----
const counters = {
    curators: document.getElementById('stat-curators'),
    items:    document.getElementById('stat-items'),
    live:     document.getElementById('stat-live'),
    users:    document.getElementById('stat-users')
};

function changeCounter(el, amount) {
    el.textContent = Math.max(0, parseInt(el.textContent, 10) + amount);
}

// ----- Review modal -----
const modal      = document.getElementById('reviewModal');
const modalTitle = document.getElementById('modalTitle');
const modalName  = document.getElementById('modalName');
let currentRow = null;

function openModal(row, name) {
    currentRow = row;
    const isCurator = row.dataset.type === 'curator';
    modalTitle.textContent = isCurator ? 'Review curator request' : 'Review pending item';
    modalName.textContent  = name;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    currentRow = null;
}

function decide(approved) {
    if (!currentRow) return;
    const isCurator = currentRow.dataset.type === 'curator';

    if (isCurator) {
        changeCounter(counters.curators, -1);
        if (approved) changeCounter(counters.users, 1);
    } else {
        changeCounter(counters.items, -1);
        if (approved) changeCounter(counters.live, 1);
    }

    // TODO: send { type: currentRow.dataset.type, id: currentRow.dataset.id, approved }
    // to your PHP Controller here (fetch/AJAX) and handle the response.

    currentRow.remove();
    closeModal();
}

document.querySelectorAll('.review-btn').forEach((btn) => {
    btn.addEventListener('click', () => openModal(btn.closest('tr'), btn.dataset.name));
});

document.getElementById('approveBtn').addEventListener('click', () => decide(true));
document.getElementById('rejectBtn').addEventListener('click',  () => decide(false));
document.getElementById('cancelBtn').addEventListener('click',  closeModal);
modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
