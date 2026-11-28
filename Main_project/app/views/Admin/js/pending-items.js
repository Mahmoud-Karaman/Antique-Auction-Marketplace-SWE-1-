// View/Admin/js/pending-items.js
// Pending Items: approve & publish / reject cards + empty state.

const emptyMsg = document.getElementById('emptyMsg');

function showEmptyIfNeeded() {
    if (document.querySelectorAll('.item-card').length === 0) {
        emptyMsg.classList.remove('hidden');
    }
}

document.querySelectorAll('.action-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const card = btn.closest('.item-card');
        const approved = btn.dataset.action === 'approve';

        // TODO: send { id: card.dataset.id, approved } to your PHP Controller here (fetch/AJAX)
        // approved = true  -> publish the item on the Wall
        // approved = false -> reject the item

        card.remove();
        showEmptyIfNeeded();
    });
});
