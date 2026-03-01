const can_void = "{{ $can_void == 'true' ? 'true' : 'false' }}" === "true";
const table_html = $('#tbl_main');

function formatNumber(n) {
    return Number(n).toLocaleString('id-ID');
}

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
                d['filter[status]'] = $('#filter_status').val();
                d['filter[payment_method]'] = $('#filter_payment_method').val();
                d['filter[issued_at][from]'] = $('#filter_date_from').val();
                d['filter[issued_at][to]'] = $('#filter_date_to').val();
            },
        },
        columns: [
            { data: null, name: null },
            {
                data: 'invoice_no', name: 'invoice_no',
                render(data, type, full) {
                    return `<a href="javascript:void(0)" onclick="showDetail('${full.id}')" class="fw-semibold">${data}</a>`;
                },
            },
            { data: 'issued_at_fmt', name: 'issued_at' },
            { data: 'customer_name', name: 'customer_name' },
            { data: 'payment_method', name: 'payment_method' },
            {
                data: 'total_fmt', name: 'total_amount',
                className: 'text-end',
                render(data) { return 'Rp ' + data; },
            },
            {
                data: 'status', name: 'status',
                render(data, type, full) {
                    return `<span class="badge bg-${full.status_class}">${data}</span>`;
                },
            },
            {
                data: 'id', name: 'id', orderable: false,
                render(data, type, full) {
                    let btns = `<button type="button" class="btn btn-rounded btn-info btn-sm me-1 mt-1" title="Detail" onclick="showDetail('${data}')"><i class="fas fa-eye"></i></button>`;
                    btns += `<a href="{{ url(l_prefix_uri($hpu, '', 1)) }}/invoice/${data}/print" target="_blank" class="btn btn-rounded btn-outline-primary btn-sm me-1 mt-1" title="Print"><i class="fas fa-print"></i></a>`;
                    if (can_void && full.status !== 'CANCELLED') {
                        btns += `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" title="Void" onclick="voidInvoice('${data}', '${full.invoice_no}')"><i class="fas fa-ban"></i></button>`;
                    }
                    return btns;
                },
            },
        ],
        order: [[2, 'desc']],
        language: { url: datatable_indonesia_language_url },
    });

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(0, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });

    // Filter form submit
    $('#FilterForm').submit(function (e) {
        e.preventDefault();
        var oTable = table_html.dataTable();
        oTable.fnDraw(false);
    });

    // Void form submit
    $('#VoidForm').submit(function (e) {
        e.preventDefault();
        const id = $('#void_id').val();
        const reason = $('#void_reason').val().trim();
        if (!reason) {
            Swal.fire({ icon: 'warning', title: 'Alasan wajib diisi', showConfirmButton: true });
            return;
        }

        Swal.fire({
            title: 'Yakin batalkan invoice ini?',
            text: 'Stok akan dikembalikan dan invoice menjadi CANCELLED.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Tidak',
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.LoadingOverlay("show");
            $.ajax({
                type: 'POST',
                url: "{{ route(l_prefix($hpu, 'void')) }}",
                data: { id, reason },
                success: function (data) {
                    $('#modal-void').modal('hide');
                    Swal.fire({ icon: 'success', title: data.message, timer: 1500, showConfirmButton: false });
                    table_html.dataTable().fnDraw(false);
                },
                error: function (xhr) {
                    const res = xhr.responseJSON ?? {};
                    Swal.fire({ icon: 'error', title: res.message || 'Terjadi kesalahan', showConfirmButton: true });
                },
                complete: function () { $.LoadingOverlay("hide"); },
            });
        });
    });
});

// ─── Show Invoice Detail (modal) ────────────────────────────────────
function showDetail(id) {
    $.LoadingOverlay("show");
    $.ajax({
        type: 'GET',
        url: "{{ route(l_prefix($hpu, 'show')) }}",
        data: { id },
        success: function (inv) {
            $('#detailTitle').text('Invoice ' + inv.invoice_no);
            $('#detailBtnPrint').attr('href', "{{ url(l_prefix_uri($hpu, '', 1)) }}/invoice/" + inv.id + "/print");

            let itemsHtml = '';
            let itemNo = 0;
            (inv.items || []).forEach(function (item) {
                itemNo++;
                itemsHtml += `<tr>
                    <td>${itemNo}</td>
                    <td><small class="text-muted">${item.product_sku_snapshot}</small> ${item.product_name_snapshot}</td>
                    <td class="text-end">${formatNumber(item.unit_price_snapshot)}</td>
                    <td class="text-center">${formatNumber(item.qty)}</td>
                    <td class="text-end">${formatNumber(item.discount_amount)}</td>
                    <td class="text-end fw-semibold">${formatNumber(item.line_total)}</td>
                </tr>`;
            });

            const statusClass = inv.status === 'PAID' ? 'success' : (inv.status === 'UNPAID' ? 'warning' : 'danger');
            const customerName = inv.customer ? inv.customer.name : 'Walk-in';
            const cashierName = inv.cashier ? inv.cashier.name : '-';

            let html = `
                <div class="row mb-3">
                    <div class="col-6">
                        <p class="mb-1"><strong>No. Invoice:</strong> ${inv.invoice_no}</p>
                        <p class="mb-1"><strong>Tanggal:</strong> ${new Date(inv.issued_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })}</p>
                        <p class="mb-1"><strong>Kasir:</strong> ${cashierName}</p>
                    </div>
                    <div class="col-6 text-end">
                        <p class="mb-1"><span class="badge bg-${statusClass} fs-6">${inv.status}</span></p>
                        <p class="mb-1"><strong>Konsumen:</strong> ${customerName}</p>
                        <p class="mb-1"><strong>Metode:</strong> ${inv.payment_method}</p>
                        ${inv.due_date ? '<p class="mb-1"><strong>Jatuh Tempo:</strong> ' + inv.due_date + '</p>' : ''}
                    </div>
                </div>
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Diskon</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>${itemsHtml}</tbody>
                </table>
                <div class="text-end">
                    <p class="mb-0">Subtotal: <strong>Rp ${formatNumber(inv.subtotal_amount)}</strong></p>
                    ${parseFloat(inv.discount_amount) > 0 ? '<p class="mb-0">Diskon: <strong class="text-danger">- Rp ' + formatNumber(inv.discount_amount) + '</strong></p>' : ''}
                    ${parseFloat(inv.tax_amount) > 0 ? '<p class="mb-0">Pajak: <strong>Rp ' + formatNumber(inv.tax_amount) + '</strong></p>' : ''}
                    <hr class="my-1" />
                    <p class="fs-5 fw-bold mb-0">Total: Rp ${formatNumber(inv.total_amount)}</p>
                </div>
                ${inv.cancel_reason ? '<div class="alert alert-danger mt-3 mb-0"><strong>Alasan Batal:</strong> ' + inv.cancel_reason + '</div>' : ''}
                ${inv.notes ? '<div class="alert alert-secondary mt-2 mb-0"><strong>Catatan:</strong> ' + inv.notes + '</div>' : ''}
            `;

            $('#detailBody').html(html);
            $('#modal-invoice-detail').modal('show');
        },
        error: function () {
            Swal.fire({ icon: 'error', title: 'Gagal memuat data', showConfirmButton: true });
        },
        complete: function () { $.LoadingOverlay("hide"); },
    });
}

// ─── Void Invoice ───────────────────────────────────────────────────
function voidInvoice(id, invoiceNo) {
    $('#void_id').val(id);
    $('#void_invoice_no').text(invoiceNo);
    $('#void_reason').val('');
    $('#modal-void').modal('show');
}
