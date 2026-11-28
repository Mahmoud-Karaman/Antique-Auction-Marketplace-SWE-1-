// View/Admin/js/curator-approvals.js
// Curator Approvals: tabs, live counts, search, approve / reject.

const rows        = document.querySelectorAll('.curator-row');
const tabButtons  = document.querySelectorAll('.tab-btn');
const searchInput = document.getElementById('searchInput');
const emptyRow    = document.getElementById('emptyRow');

const badgeStyles = {
    pending:  { text: 'Pending',  classes: ['bg-yellow-300'] },
    approved: { text: 'Approved', classes: ['bg-green-700', 'text-white'] },
    rejected: { text: 'Rejected', classes: ['bg-red-700', 'text-white'] }
};

let currentTab = 'pending';

function updateCounts() {
    ['pending', 'approved', 'rejected'].forEach((status) => {
        const total = [...rows].filter((r) => r.dataset.status === status).length;
        document.getElementById('count-' + status).textContent = total;
    });
}

function applyFilter() {
    const query = searchInput.value.trim().toLowerCase();
    let visible = 0;

    rows.forEach((row) => {
        const show = row.dataset.status === currentTab && row.dataset.search.includes(query);
        row.classList.toggle('hidden', !show);
        if (show) visible++;
    });

    emptyRow.classList.toggle('hidden', visible > 0);
}

function setStatus(row, status) {
    row.dataset.status = status;

    const badge = row.querySelector('.status-badge');
    badge.className = 'status-badge px-3 py-1 rounded-full ' + badgeStyles[status].classes.join(' ');
    badge.textContent = badgeStyles[status].text;

    // Approve / Reject buttons only make sense while pending
    row.querySelector('.actions').classList.toggle('hidden', status !== 'pending');

    // TODO: send { id: row.dataset.id, status } to your PHP Controller here (fetch/AJAX)
    // and update the curator's accountStatus in SQL Server.

    updateCounts();
    applyFilter();
}

tabButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        currentTab = btn.dataset.tab;
        tabButtons.forEach((b) => {
            const active = b === btn;
            b.classList.toggle('border-ink', active);
            b.classList.toggle('font-bold', active);
            b.classList.toggle('border-transparent', !active);
            b.classList.toggle('text-gray-600', !active);
        });
        applyFilter();
    });
});

document.querySelectorAll('.action-btn').forEach((btn) => {
    btn.addEventListener('click', () => setStatus(btn.closest('tr'), btn.dataset.action));
});

searchInput.addEventListener('input', applyFilter);

updateCounts();
applyFilter();
