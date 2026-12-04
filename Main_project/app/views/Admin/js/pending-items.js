// View/Admin/js/pending-items.js
// Pending Items: approve & publish / reject cards + empty state.

const emptyMsg = document.getElementById('emptyMsg');

function showEmptyIfNeeded() {
    if (document.querySelectorAll('.item-card').length === 0) {
        emptyMsg.classList.remove('hidden');
    }
}

function approveItem(button) {
    submitItemAction(button);
}

function rejectItem(button) {
    if (!confirm('Reject and delete this pending item?')) return;
    submitItemAction(button);
}

function submitItemAction(button) {
    const card = button.closest('.item-card');
    if (!card) return;

    button.disabled = true;

    $.ajax({
        url: button.dataset.endpoint,
        type: 'POST',
        dataType: 'json',
        data: { id: card.dataset.id },
        success: function (response) {
            if (!response.success) {
                alert(response.message || 'The item action failed.');
                return;
            }

            card.remove();
            showEmptyIfNeeded();
            alert(response.message || 'Action completed successfully.');
        },
        error: function (xhr) {
            const response = xhr.responseJSON;
            alert(response && response.message
                ? response.message
                : 'The item action failed. Please try again.');
        },
        complete: function () {
            button.disabled = false;
        }
    });
}
