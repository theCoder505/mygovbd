<script>
    $(document).on('click', '.btn-delete-service', function () {
        const url = $(this).data('url');
        const name = $(this).data('name');
        const submissions = parseInt($(this).data('submissions'), 10) || 0;
        const returnTo = $(this).data('return-to') || '';

        $('#deleteServiceForm').attr('action', url);
        $('#deleteServiceReturnTo').val(returnTo);
        $('#deleteServiceName').text('"' + name + '"');
        if (submissions > 0) {
            $('#deleteServiceWarning').text('Only the service and its form fields will be deleted. Existing ' + submissions + ' submission(s), notifications, and user balances will remain intact.');
        } else {
            $('#deleteServiceWarning').text('The service and its configured form fields will be deleted.');
        }
    });

    $(document).on('click', '.btn-toggle-tagline-edit', function () {
        const id = $(this).data('service-id');
        $('#taglineDisplay' + id).removeClass('d-flex').hide();
        $('#taglineEditForm' + id).css('display', 'flex');
        $('#taglineEditForm' + id + ' input[name="tagline"]').focus();
    });

    $(document).on('click', '.btn-cancel-tagline-edit', function () {
        const id = $(this).data('service-id');
        $('#taglineEditForm' + id).hide();
        $('#taglineDisplay' + id).addClass('d-flex').show();
    });

    (function () {
        const tbody = document.getElementById('servicesTableBody');
        const saveBtn = document.getElementById('saveServicesOrderBtn');
        const saveForm = document.getElementById('saveServicesOrderForm');
        const inputsWrap = document.getElementById('orderedIdsInputs');
        const statusText = document.getElementById('orderStatusText');

        if (!tbody || !saveBtn || !saveForm || !inputsWrap) {
            return;
        }

        function getRows() {
            return Array.from(tbody.querySelectorAll('tr[data-service-id]'));
        }

        const initialIds = getRows().map(row => row.dataset.serviceId).join(',');

        function syncOrderUi() {
            const rows = getRows();
            const currentIds = rows.map(row => row.dataset.serviceId).join(',');
            const hasChanged = currentIds !== initialIds;
            saveBtn.disabled = !hasChanged;

            if (statusText) {
                if (hasChanged) {
                    statusText.innerHTML = '<span class="text-primary font-weight-bold">Order changed. Click Save Order to apply.</span>';
                } else {
                    statusText.innerHTML = 'Drag and drop rows to arrange services, then click <strong>Save Order</strong>.';
                }
            }
        }

        let draggedRow = null;

        tbody.addEventListener('dragstart', function (e) {
            if (e.target.closest('input, button, a, select, textarea')) {
                e.preventDefault();
                return;
            }
            const row = e.target.closest('tr.service-drag-row');
            if (!row) {
                return;
            }
            draggedRow = row;
            row.classList.add('is-dragging');
            if (e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', row.dataset.serviceId || '');
            }
        });

        tbody.addEventListener('dragover', function (e) {
            e.preventDefault();
            if (!draggedRow) {
                return;
            }
            const targetRow = e.target.closest('tr.service-drag-row');
            if (!targetRow || targetRow === draggedRow) {
                return;
            }

            const rect = targetRow.getBoundingClientRect();
            const insertAfter = (e.clientY - rect.top) > (rect.height / 2);
            if (insertAfter) {
                tbody.insertBefore(draggedRow, targetRow.nextElementSibling);
            } else {
                tbody.insertBefore(draggedRow, targetRow);
            }
        });

        tbody.addEventListener('drop', function (e) {
            e.preventDefault();
            if (draggedRow) {
                syncOrderUi();
            }
        });

        tbody.addEventListener('dragend', function () {
            if (draggedRow) {
                draggedRow.classList.remove('is-dragging');
                draggedRow = null;
                syncOrderUi();
            }
        });

        saveForm.addEventListener('submit', function () {
            inputsWrap.innerHTML = '';
            getRows().forEach(row => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ordered_ids[]';
                input.value = row.dataset.serviceId;
                inputsWrap.appendChild(input);
            });
        });

        syncOrderUi();
    })();
</script>
