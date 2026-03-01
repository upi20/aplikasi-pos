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
                d['filter[doc_type]'] = $('#filter_doc_type').val();
                d['filter[finalized_at][from]'] = $('#filter_date_from').val();
                d['filter[finalized_at][to]'] = $('#filter_date_to').val();
            },
        },
        columns: [
            { data: null, name: null },
            {
                data: 'doc_type', name: 'doc_type', orderable: false,
                render(data) {
                    const colors = { ADJUSTMENT: 'info', OPNAME: 'primary' };
                    const labels = { ADJUSTMENT: 'Penyesuaian', OPNAME: 'Opname' };
                    return `<span class="badge bg-${colors[data] || 'secondary'}">${labels[data] || data}</span>`;
                },
            },
            { data: 'doc_no', name: 'doc_no' },
            { data: 'reason', name: 'reason', orderable: false },
            {
                data: 'finalized_at', name: 'finalized_at',
                render(data) { return formatDateTime(data); },
            },
            { data: 'created_by_name', name: 'created_by_name', orderable: false },
            {
                data: 'approved_by_name', name: 'approved_by_name', orderable: false,
                render(data) { return data || '-'; },
            },
            { data: 'item_count', name: 'item_count', className: 'text-center', orderable: false },
            {
                data: 'total_abs_qty', name: 'total_abs_qty', className: 'text-end', orderable: false,
                render(data) { return formatNumber(data); },
            },
        ],
        order: [[4, 'desc']],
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
function formatDateTime(str) {
    if (!str) return '-';
    const d = new Date(str);
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}

function formatNumber(num) {
    if (num === null || num === undefined) return '0';
    return Number(num).toLocaleString('id-ID');
}
