<script>
(function () {
    const selectAll = document.getElementById('selectAllNotifications');
    const checkboxes = Array.from(document.querySelectorAll('.notification-select-checkbox'));
    const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
    const countLabel = document.getElementById('selectedNotificationsCount');
    const bulkDeleteForm = document.getElementById('bulkDeleteForm');
    const bulkDeleteScope = document.getElementById('bulkDeleteScope');
    const singleDeleteForm = document.getElementById('singleDeleteNotificationForm');
    const modalMessage = document.getElementById('deleteNotificationModalMessage');
    const modalSubtext = document.getElementById('deleteNotificationModalSubtext');
    const confirmDeleteBtn = document.getElementById('confirmDeleteNotificationBtn');

    let pendingDeleteMode = 'single';

    function getCheckedCount() {
        return checkboxes.filter(cb => cb.checked).length;
    }

    function syncBulkToolbar() {
        const checkedCount = getCheckedCount();
        if (countLabel) {
            countLabel.textContent = checkedCount + ' selected';
        }
        if (deleteSelectedBtn) {
            deleteSelectedBtn.disabled = checkedCount === 0;
        }
        if (selectAll) {
            selectAll.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
            });
            syncBulkToolbar();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', syncBulkToolbar);
    });

    syncBulkToolbar();

    document.querySelectorAll('.btn-open-delete-notif-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            pendingDeleteMode = this.dataset.mode || 'single';

            if (pendingDeleteMode === 'single') {
                if (singleDeleteForm) {
                    singleDeleteForm.action = this.dataset.url || '';
                }
                const title = this.dataset.message || '';
                modalMessage.textContent = 'Are you sure you want to delete this notification?';
                modalSubtext.textContent = title ? '"' + title + '"' : 'This action cannot be undone.';
            } else if (pendingDeleteMode === 'selected') {
                const count = getCheckedCount();
                modalMessage.textContent = 'Are you sure you want to delete ' + count + ' selected notification(s)?';
                modalSubtext.textContent = 'Selected notifications will be permanently removed.';
            } else if (pendingDeleteMode === 'all') {
                modalMessage.textContent = 'Are you sure you want to delete all notifications?';
                modalSubtext.textContent = 'All of your notifications will be permanently removed.';
            }
        });
    });

    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function () {
            if (pendingDeleteMode === 'single' && singleDeleteForm) {
                singleDeleteForm.submit();
            } else if (pendingDeleteMode === 'selected' && bulkDeleteForm && bulkDeleteScope) {
                bulkDeleteScope.value = 'selected';
                bulkDeleteForm.submit();
            } else if (pendingDeleteMode === 'all' && bulkDeleteForm && bulkDeleteScope) {
                bulkDeleteScope.value = 'all';
                bulkDeleteForm.submit();
            }
        });
    }
})();
</script>
