$(document).ready(function () {
    // ===== DataTables initialization =====
    if ($.fn.DataTable) {
        $('.data-table').each(function () {
            var $table = $(this);
            var noSortTargets = [];

            $table.find('thead th').each(function (index) {
                var label = $(this).text().trim().toLowerCase();
                if (label === 'aksi' || label === 'no') {
                    noSortTargets.push(index);
                }
            });

            $table.DataTable({
                dom: '<"dt-toolbar"lf>t<"dt-footer"ip>',
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Data tidak ditemukan",
                    emptyTable: "Belum ada data",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                },
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                order: [],
                autoWidth: false,
                columnDefs: noSortTargets.length ? [{
                    targets: noSortTargets,
                    orderable: false,
                    searchable: false
                }] : []
            });
        });
    }

    // ===== Generic quick filters =====
    // <select data-filter-table="#id" data-filter-column="4" data-filter-exact="true">
    function collectFilters($scope, tableSelector) {
        var filters = [];
        $scope.find('[data-filter-table="' + tableSelector + '"]').each(function () {
            var col = parseInt($(this).data('filter-column'), 10);
            var value = String($(this).val() || '').trim();
            if (!isNaN(col) && value !== '') {
                filters.push({
                    column: col,
                    value: value,
                    exact: String($(this).data('filter-exact')) === 'true'
                });
            }
        });
        return filters;
    }

    function applyQuickFilter($el) {
        var tableSelector = $el.data('filter-table');
        var col = parseInt($el.data('filter-column'), 10);
        var exact = String($el.data('filter-exact')) === 'true';
        if (!tableSelector || isNaN(col)) return;

        // Jalur utama: gunakan DataTables bila tersedia.
        if ($.fn.DataTable && $.fn.DataTable.isDataTable(tableSelector)) {
            var dt = $(tableSelector).DataTable();
            var val = String($el.val() || '').trim();

            if (val !== '') {
                if (exact) {
                    dt.column(col).search('^' + $.fn.dataTable.util.escapeRegex(val) + '$', true, false);
                } else {
                    dt.column(col).search(val);
                }
            } else {
                dt.column(col).search('');
            }
            dt.draw();
            return;
        }

        // Cadangan: filter baris langsung jika DataTables gagal dimuat.
        var $scope = $el.closest('[data-filter-scope]');
        if (!$scope.length) {
            $scope = $(document);
        }
        var filters = collectFilters($scope, tableSelector);

        $(tableSelector).find('tbody tr').each(function () {
            var $row = $(this);
            var show = true;

            for (var i = 0; i < filters.length; i++) {
                var filter = filters[i];
                var text = $.trim($row.children('td').eq(filter.column).text()).toLowerCase();
                var needle = filter.value.toLowerCase();
                var match = filter.exact ? (text === needle) : (text.indexOf(needle) !== -1);
                if (!match) {
                    show = false;
                    break;
                }
            }

            $row.toggle(show);
        });
    }

    $(document).on('change', '[data-filter-table]', function () {
        applyQuickFilter($(this));
    });

    $(document).on('click', '[data-filter-reset]', function () {
        var tableSelector = $(this).data('filter-reset');
        if (!tableSelector) return;

        var $scope = $(this).closest('[data-filter-scope]');
        var $filters = $scope.length
            ? $scope.find('[data-filter-table="' + tableSelector + '"]')
            : $('[data-filter-table="' + tableSelector + '"]');
        $filters.val('');

        if ($.fn.DataTable && $.fn.DataTable.isDataTable(tableSelector)) {
            var dt = $(tableSelector).DataTable();
            dt.search('');
            dt.columns().search('');
            dt.draw();
        } else {
            $(tableSelector).find('tbody tr').show();
        }
    });

    // ===== Sidebar toggle for mobile =====
    $('.navbar-toggler').on('click', function () {
        $('#sidebar').toggleClass('show');
    });

    // Close sidebar when clicking outside on mobile
    $(document).on('click', function (e) {
        if ($(window).width() < 992) {
            if (!$(e.target).closest('.sidebar, .navbar-toggler').length) {
                $('#sidebar').removeClass('show');
            }
        }
    });

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function () {
        $('.alert-custom').fadeOut('slow');
    }, 5000);

    // Delete confirmation
    $(document).on('click', '.btn-delete', function (e) {
        if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            e.preventDefault();
        }
    });
});
