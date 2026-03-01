const table_html = $('#tbl_main');

$(document).ready(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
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
                d['filter[category_id]'] = $('#filter_category').val();
                d['filter[is_active]'] = $('#filter_active').val();
                d['filter[low_stock]'] = $('#filter_low_stock').is(':checked') ? '1' : '';
            },
        },
        columns: [
            { data: null, name: null },
            { data: 'sku', name: 'p.sku' },
            { data: 'name', name: 'p.name' },
            { data: 'category_name', name: 'cat.name', orderable: false },
            { data: 'unit', name: 'p.unit' },
            {
                data: 'stock_on_hand', name: 'p.stock_on_hand', className: 'text-end',
                render(data) {
                    const num = parseFloat(data) || 0;
                    const cls = num <= 5 ? 'text-danger fw-bold' : '';
                    return `<span class="${cls}">${formatNumber(num)}</span>`;
                },
            },
            {
                data: 'sell_price', name: 'p.sell_price', className: 'text-end',
                render(data) { return formatRupiah(data); },
            },
            {
                data: 'cost_price', name: 'p.cost_price', className: 'text-end',
                render(data) { return data ? formatRupiah(data) : '-'; },
            },
            {
                data: 'stock_value_cost', name: 'stock_value_cost', className: 'text-end', orderable: false, searchable: false,
                render(data) { return data ? formatRupiah(data) : '-'; },
            },
            {
                data: 'stock_value_sell', name: 'stock_value_sell', className: 'text-end', orderable: false, searchable: false,
                render(data) { return formatRupiah(data); },
            },
            {
                data: 'status_label', name: 'status_label', orderable: false, searchable: false,
                render(data) {
                    const cls = data === 'Aktif' ? 'success' : 'secondary';
                    return `<span class="badge bg-${cls}">${data}</span>`;
                },
            },
        ],
        order: [[2, 'asc']],
        language: { url: datatable_indonesia_language_url },
    });

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(0, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });

    // Filter form
    $('#FilterForm').submit(function (e) {
        e.preventDefault();
        var oTable = table_html.dataTable();
        oTable.fnDraw(false);
    });
});

// ─── Helpers ────────────────────────────────────────────────────────
function formatRupiah(num) {
    if (num === null || num === undefined || num === '') return '-';
    return Number(num).toLocaleString('id-ID', { minimumFractionDigits: 0 });
}

function formatNumber(num) {
    if (num === null || num === undefined) return '0';
    return Number(num).toLocaleString('id-ID');
}
