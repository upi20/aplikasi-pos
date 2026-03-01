const table_html = $('#tbl_main');

$(document).ready(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Default date range: today
    const today = new Date().toISOString().slice(0, 10);
    $('#filter_date_from').val(today);
    $('#filter_date_to').val(today);

    // ─── DataTable ──────────────────────────────────────────────
    const new_table = table_html.DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        scrollX: false,
        type: 'GET',
        ajax: {
            url: "{{ route(l_prefix($hpu)) }}",
            data: function (d) {
                d['filter[issued_at][from]'] = $('#filter_date_from').val();
                d['filter[issued_at][to]'] = $('#filter_date_to').val();
                d['filter[status]'] = $('#filter_status').val();
                d['filter[payment_method]'] = $('#filter_payment').val();
                d['filter[cashier_user_id]'] = $('#filter_cashier').val();
                d['filter[customer_id]'] = $('#filter_customer').val();
            },
        },
        columns: [
            { data: null, name: null },
            { data: 'invoice_no', name: 'i.invoice_no' },
            { data: 'issued_at_fmt', name: 'i.issued_at' },
            { data: 'cashier_name', name: 'u.name', orderable: false },
            { data: 'customer_name', name: 'c.name', orderable: false },
            { data: 'payment_method', name: 'i.payment_method' },
            {
                data: 'status', name: 'i.status',
                render(data) {
                    const colors = { PAID: 'success', UNPAID: 'warning', CANCELLED: 'danger' };
                    return `<span class="badge bg-${colors[data] || 'secondary'}">${data}</span>`;
                },
            },
            {
                data: 'subtotal_amount', name: 'i.subtotal_amount', className: 'text-end',
                render(data) { return formatRupiah(data); },
            },
            {
                data: 'discount_amount', name: 'i.discount_amount', className: 'text-end',
                render(data) { return formatRupiah(data); },
            },
            {
                data: 'tax_amount', name: 'i.tax_amount', className: 'text-end',
                render(data) { return formatRupiah(data); },
            },
            {
                data: 'total_amount', name: 'i.total_amount', className: 'text-end',
                render(data) { return formatRupiah(data); },
            },
        ],
        order: [[2, 'desc']],
        language: { url: datatable_indonesia_language_url },
    });

    // ─── Fetch & render footer totals (server-side aggregate) ──────
    function loadFooterTotals() {
        $.ajax({
            url: "{{ route(l_prefix($hpu)) }}",
            type: 'GET',
            data: {
                totals: 1,
                'filter[issued_at][from]': $('#filter_date_from').val(),
                'filter[issued_at][to]': $('#filter_date_to').val(),
                'filter[status]': $('#filter_status').val(),
                'filter[payment_method]': $('#filter_payment').val(),
                'filter[cashier_user_id]': $('#filter_cashier').val(),
                'filter[customer_id]': $('#filter_customer').val(),
            },
            success: function (res) {
                $('#foot_subtotal').text(formatRupiah(res.subtotal));
                $('#foot_discount').text(formatRupiah(res.discount));
                $('#foot_tax').text(formatRupiah(res.tax));
                $('#foot_total').text(formatRupiah(res.total));
            },
        });
    }

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(0, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
        loadFooterTotals();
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
