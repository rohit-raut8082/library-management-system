<script src="<?php echo BASE_URL ?>assets/js/jquery-3.7.1.js"></script>
<script src="<?php echo BASE_URL ?>assets/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL ?>assets/js/dataTables.js"></script>
<script src="<?php echo BASE_URL ?>assets/js/dataTables.bootstrap5.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('table.data-table').forEach(function (tableElement) {
        const hasCustomSearch = !!document.querySelector('[data-table-search="' + tableElement.id + '"]');
        const table = new DataTable(tableElement, {
            dom: hasCustomSearch ? 'lrtip' : 'lfrtip',
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
            order: [],
            columnDefs: [
                { orderable: false, targets: 'no-sort' }
            ],
            language: {
                search: '',
                searchPlaceholder: 'Search records...'
            }
        });

        document.querySelectorAll('[data-table-search="' + tableElement.id + '"]').forEach(function (input) {
            input.addEventListener('input', function () {
                table.search(this.value).draw();
            });
        });

        document.querySelectorAll('[data-table-column="' + tableElement.id + '"]').forEach(function (select) {
            select.addEventListener('change', function () {
                const column = table.column(parseInt(this.dataset.columnIndex, 10));
                const value = this.value;
                column.search(value ? '^' + value + '$' : '', true, false).draw();
            });
        });
    });

    document.querySelectorAll('[data-confirm]').forEach(function (element) {
        element.addEventListener('click', function (event) {
            if (!confirm(this.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
});
</script>
</body>
</html>
