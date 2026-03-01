const table_html = $('#tbl_main');

$(document).ready(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Select2 for product filter
    $('#filter_product_id').select2({
        width: '100%',
        placeholder: 'Semua',
        allowClear: true,
        theme: 'bootstrap-5',
    });

    // ─── DataTable ──────────────────────────────────────────────
    const new_table = table_html.DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        responsive: false,
        scrollX: true,
        aAutoWidth: false,
        bAutoWidth: false,
        type: 'GET',
        ajax: {
            url: "{{ route(l_prefix($hpu)) }}",
            data: function (d) {
                d['filter[product_id]'] = $('#filter_product_id').val();
                d['filter[movement_type]'] = $('#filter_movement_type').val();
                d['filter[occurred_at][from]'] = $('#filter_date_from').val();
                d['filter[occurred_at][to]'] = $('#filter_date_to').val();
            },
        },
        columns: [
            { data: null, name: null },
            { data: 'occurred_at_fmt', name: 'occurred_at' },
            { data: 'product_sku', name: 'product_sku' },
            { data: 'product_name', name: 'product_name' },
            {
                data: 'movement_type', name: 'movement_type',
                render(data) {
                    const colors = {
                        'SALE': 'danger',
                        'SALE_VOID': 'warning',
                        'ADJUSTMENT': 'info',
                        'STOCK_OPNAME': 'secondary',
                        'INITIAL': 'primary',
                        'RECEIVING': 'success',
                    };
                    return `<span class="badge bg-${colors[data] || 'secondary'}">${data}</span>`;
                },
            },
            {
                data: 'ref_type', name: 'ref_type',
                render(data, type, full) {
                    if (!data) return '-';
                    return `${data}` + (full.ref_id ? ` #${full.ref_id}` : '');
                },
            },
            {
                data: 'qty_change', name: 'qty_change',
                className: 'text-end fw-semibold',
                render(data) {
                    const num = parseInt(data);
                    const cls = num > 0 ? 'text-success' : (num < 0 ? 'text-danger' : '');
                    const prefix = num > 0 ? '+' : '';
                    return `<span class="${cls}">${prefix}${num}</span>`;
                },
            },
            { data: 'actor_name', name: 'actor_name' },
            { data: 'notes', name: 'notes', render(data) { return data || '-'; } },
        ],
        order: [[1, 'desc']],
        language: { url: datatable_indonesia_language_url },
    });

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(0, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });

    // Filter
    $('#FilterForm').submit(function (e) {
        e.preventDefault();
        var oTable = table_html.dataTable();
        oTable.fnDraw(false);
    });
});
