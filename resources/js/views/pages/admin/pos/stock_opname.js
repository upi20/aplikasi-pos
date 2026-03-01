const can_insert  = "{{ $can_insert == 'true' ? 'true' : 'false' }}" === "true";
const can_submit  = "{{ $can_submit == 'true' ? 'true' : 'false' }}" === "true";
const can_approve = "{{ $can_approve == 'true' ? 'true' : 'false' }}" === "true";
const can_cancel  = "{{ $can_cancel == 'true' ? 'true' : 'false' }}" === "true";
const can_items   = "{{ $can_items == 'true' ? 'true' : 'false' }}" === "true";

const table_html = $('#tbl_main');

// `products` is declared as a global variable in the Blade template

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
                d['filter[counted_at][from]'] = $('#filter_date_from').val();
                d['filter[counted_at][to]'] = $('#filter_date_to').val();
            },
        },
        columns: [
            { data: null, name: null },
            {
                data: 'opname_no', name: 'opname_no',
                render(data, type, full) {
                    return `<a href="javascript:void(0)" onclick="showDetail('${full.id}')" class="fw-semibold">${data || '-'}</a>`;
                },
            },
            { data: 'counted_at_fmt', name: 'counted_at' },
            {
                data: 'status', name: 'status',
                render(data, type, full) {
                    return `<span class="badge bg-${full.status_class}">${data}</span>`;
                },
            },
            { data: 'item_count', name: 'item_count', className: 'text-center' },
            { data: 'creator_name', name: 'creator_name' },
            { data: 'approver_name', name: 'approver_name' },
            {
                data: 'id', name: 'id', orderable: false,
                render(data, type, full) {
                    let btns = `<button type="button" class="btn btn-rounded btn-info btn-sm me-1 mt-1" title="Detail" onclick="showDetail('${data}')"><i class="fas fa-eye"></i></button>`;
                    if (can_cancel && full.status !== 'APPROVED' && full.status !== 'CANCELLED') {
                        btns += `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" title="Batalkan" onclick="cancelOpname('${data}', '${full.opname_no}')"><i class="fas fa-ban"></i></button>`;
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

    // Filter form
    $('#FilterForm').submit(function (e) {
        e.preventDefault();
        var oTable = table_html.dataTable();
        oTable.fnDraw(false);
    });

    // ─── Create Form ────────────────────────────────────────────
    // Set default date to today
    $('#create_counted_at').val(new Date().toISOString().slice(0, 10));

    $('#CreateForm').submit(function (e) {
        e.preventDefault();
        const counted_at = $('#create_counted_at').val();
        if (!counted_at) {
            Swal.fire({ icon: 'warning', title: 'Tanggal hitung wajib diisi', showConfirmButton: true });
            return;
        }

        $.LoadingOverlay("show");
        $.ajax({
            type: 'POST',
            url: "{{ route(l_prefix($hpu, 'store')) }}",
            data: {
                counted_at: counted_at,
                notes: $('#create_notes').val(),
            },
            success: function (data) {
                $('#modal-create').modal('hide');
                $('#create_notes').val('');
                Swal.fire({ icon: 'success', title: data.message, timer: 1500, showConfirmButton: false });
                table_html.dataTable().fnDraw(false);
                // Open detail immediately so user can add items
                if (data.data && data.data.id) {
                    setTimeout(function () { showDetail(data.data.id); }, 500);
                }
            },
            error: function (xhr) {
                const res = xhr.responseJSON ?? {};
                Swal.fire({ icon: 'error', title: res.message || 'Terjadi kesalahan', showConfirmButton: true });
            },
            complete: function () { $.LoadingOverlay("hide"); },
        });
    });
});

// ─── Show Detail ────────────────────────────────────────────────────
let currentOpname = null;

function showDetail(id) {
    $.LoadingOverlay("show");
    $.ajax({
        type: 'GET',
        url: "{{ route(l_prefix($hpu, 'show')) }}",
        data: { id },
        success: function (opn) {
            currentOpname = opn;
            renderDetail(opn);
            $('#modal-detail').modal('show');
        },
        error: function () {
            Swal.fire({ icon: 'error', title: 'Gagal memuat data', showConfirmButton: true });
        },
        complete: function () { $.LoadingOverlay("hide"); },
    });
}

function renderDetail(opn) {
    const isDraft = opn.status === 'DRAFT';
    const isSubmitted = opn.status === 'SUBMITTED';
    const statusColors = { DRAFT: 'warning', SUBMITTED: 'info', APPROVED: 'success', CANCELLED: 'danger' };

    $('#detailTitle').text('Stok Opname ' + (opn.opname_no || '#' + opn.id));

    // Header info
    let html = `
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>No. Opname:</strong> ${opn.opname_no || '-'}</p>
                <p class="mb-1"><strong>Tanggal Hitung:</strong> ${formatDate(opn.counted_at)}</p>
                <p class="mb-1"><strong>Dibuat Oleh:</strong> ${opn.created_by ? opn.created_by.name : '-'}</p>
            </div>
            <div class="col-md-6 text-end">
                <p class="mb-1"><span class="badge bg-${statusColors[opn.status] || 'secondary'} fs-6">${opn.status}</span></p>
                ${opn.submitted_at ? '<p class="mb-1"><strong>Submit:</strong> ' + formatDateTime(opn.submitted_at) + '</p>' : ''}
                ${opn.approved_at ? '<p class="mb-1"><strong>Approve:</strong> ' + formatDateTime(opn.approved_at) + ' oleh ' + (opn.approved_by ? opn.approved_by.name : '-') + '</p>' : ''}
            </div>
        </div>
        ${opn.notes ? '<div class="alert alert-secondary py-2 mb-3"><strong>Catatan:</strong> ' + escapeHtml(opn.notes) + '</div>' : ''}
    `;

    // Items table
    if (isDraft && can_items) {
        // Editable items table
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Item Opname</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addItemRow()">
                    <i class="fas fa-plus me-1"></i> Tambah Produk
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered" id="tbl_items">
                    <thead class="table-light">
                        <tr>
                            <th style="width:40px">#</th>
                            <th>Produk</th>
                            <th style="width:140px" class="text-center">Stok Sistem</th>
                            <th style="width:140px" class="text-center">Qty Fisik</th>
                            <th style="width:50px"></th>
                        </tr>
                    </thead>
                    <tbody id="items_body">
                    </tbody>
                </table>
            </div>
        `;
    } else {
        // Read-only items table
        html += `
            <h6 class="mb-2">Item Opname</h6>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="width:40px">#</th>
                            <th>Produk</th>
                            <th class="text-center">Stok Sistem</th>
                            <th class="text-center">Qty Fisik</th>
                            <th class="text-center">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        if (opn.items && opn.items.length > 0) {
            opn.items.forEach(function (item, idx) {
                const diffClass = item.diff_qty > 0 ? 'text-success' : (item.diff_qty < 0 ? 'text-danger' : '');
                const diffPrefix = item.diff_qty > 0 ? '+' : '';
                const prodLabel = item.product ? (item.product.sku + ' — ' + item.product.name) : ('Product #' + item.product_id);
                html += `<tr>
                    <td>${idx + 1}</td>
                    <td>${escapeHtml(prodLabel)}</td>
                    <td class="text-center">${item.system_qty_snapshot}</td>
                    <td class="text-center">${item.physical_qty}</td>
                    <td class="text-center fw-semibold ${diffClass}">${diffPrefix}${item.diff_qty}</td>
                </tr>`;
            });
        } else {
            html += '<tr><td colspan="5" class="text-center text-muted">Tidak ada item.</td></tr>';
        }

        html += '</tbody></table></div>';
    }

    $('#detailBody').html(html);

    // Footer buttons
    let footerHtml = '';

    if (isDraft && can_items) {
        footerHtml += `<button type="button" class="btn btn-success btn-sm" onclick="saveItems(${opn.id})"><i class="fas fa-save me-1"></i> Simpan Item</button> `;
    }
    if (isDraft && can_submit) {
        footerHtml += `<button type="button" class="btn btn-primary btn-sm" onclick="submitOpname(${opn.id})"><i class="fas fa-paper-plane me-1"></i> Submit</button> `;
    }
    if (isSubmitted && can_approve) {
        footerHtml += `<button type="button" class="btn btn-success btn-sm" onclick="approveOpname(${opn.id})"><i class="fas fa-check me-1"></i> Approve</button> `;
    }
    if ((isDraft || isSubmitted) && can_cancel) {
        footerHtml += `<button type="button" class="btn btn-danger btn-sm" onclick="cancelOpname('${opn.id}', '${opn.opname_no}')"><i class="fas fa-ban me-1"></i> Batalkan</button> `;
    }
    footerHtml += `<button class="btn btn-light btn-sm" data-bs-dismiss="modal"><i class="fas fa-times"></i> Tutup</button>`;

    $('#detailFooter').html(footerHtml);

    // Populate existing items if DRAFT
    if (isDraft && can_items && opn.items) {
        opn.items.forEach(function (item) {
            addItemRow(item);
        });
        renumberItems();
    }
}

// ─── Item Row Management (DRAFT) ────────────────────────────────────
let itemRowCounter = 0;

function addItemRow(existingItem) {
    itemRowCounter++;
    const rowId = itemRowCounter;
    const selectedProductId = existingItem ? existingItem.product_id : '';
    const physicalQty = existingItem ? existingItem.physical_qty : 0;

    // Build product options
    let optionsHtml = '<option value="">-- Pilih Produk --</option>';
    products.forEach(function (p) {
        const selected = (p.id == selectedProductId) ? 'selected' : '';
        optionsHtml += `<option value="${p.id}" data-stock="${p.stock_on_hand || 0}" ${selected}>${p.sku} — ${p.name}</option>`;
    });

    const currentStock = existingItem && existingItem.product ? (existingItem.product.stock_on_hand || 0) : '-';

    const row = `<tr id="item_row_${rowId}">
        <td class="item-num text-center">${rowId}</td>
        <td>
            <select class="form-select form-select-sm item-product" data-row="${rowId}">
                ${optionsHtml}
            </select>
        </td>
        <td class="text-center item-system-qty" data-row="${rowId}">${currentStock}</td>
        <td>
            <input type="number" class="form-control form-control-sm text-center item-physical-qty"
                   data-row="${rowId}" value="${physicalQty}" min="0" step="1" />
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItemRow(${rowId})">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>`;

    $('#items_body').append(row);

    // Update system qty on product change
    $(`#item_row_${rowId} .item-product`).on('change', function () {
        const opt = $(this).find('option:selected');
        const stock = opt.data('stock');
        $(`td.item-system-qty[data-row="${rowId}"]`).text(stock !== undefined ? stock : '-');
    });
}

function removeItemRow(rowId) {
    $(`#item_row_${rowId}`).remove();
    renumberItems();
}

function renumberItems() {
    let num = 0;
    $('#items_body tr').each(function () {
        num++;
        $(this).find('.item-num').text(num);
    });
}

function collectItems() {
    const items = [];
    const seen = new Set();
    let hasDuplicate = false;

    $('#items_body tr').each(function () {
        const productId = $(this).find('.item-product').val();
        const physicalQty = parseInt($(this).find('.item-physical-qty').val()) || 0;
        if (productId) {
            if (seen.has(productId)) {
                hasDuplicate = true;
            }
            seen.add(productId);
            items.push({ product_id: parseInt(productId), physical_qty: physicalQty });
        }
    });

    return { items, hasDuplicate };
}

// ─── Save Items ─────────────────────────────────────────────────────
function saveItems(opnameId) {
    const { items, hasDuplicate } = collectItems();

    if (items.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Tambahkan minimal 1 produk', showConfirmButton: true });
        return;
    }
    if (hasDuplicate) {
        Swal.fire({ icon: 'warning', title: 'Produk tidak boleh duplikat', showConfirmButton: true });
        return;
    }

    $.LoadingOverlay("show");
    $.ajax({
        type: 'POST',
        url: "{{ route(l_prefix($hpu, 'items')) }}",
        data: { id: opnameId, items: items },
        success: function (data) {
            Swal.fire({ icon: 'success', title: data.message, timer: 1500, showConfirmButton: false });
            table_html.dataTable().fnDraw(false);
            // Refresh detail
            showDetail(opnameId);
        },
        error: function (xhr) {
            const res = xhr.responseJSON ?? {};
            Swal.fire({ icon: 'error', title: res.message || 'Terjadi kesalahan', showConfirmButton: true });
        },
        complete: function () { $.LoadingOverlay("hide"); },
    });
}

// ─── Submit Opname ──────────────────────────────────────────────────
function submitOpname(opnameId) {
    // First save items, then submit
    const { items, hasDuplicate } = collectItems();

    if (items.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Tambahkan minimal 1 produk sebelum submit', showConfirmButton: true });
        return;
    }
    if (hasDuplicate) {
        Swal.fire({ icon: 'warning', title: 'Produk tidak boleh duplikat', showConfirmButton: true });
        return;
    }

    Swal.fire({
        title: 'Submit Stok Opname?',
        text: 'Setelah submit, data item tidak bisa diubah. Snapshot stok sistem akan diambil saat ini.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Submit',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.LoadingOverlay("show");

        // Save items first
        $.ajax({
            type: 'POST',
            url: "{{ route(l_prefix($hpu, 'items')) }}",
            data: { id: opnameId, items: items },
            success: function () {
                // Then submit
                $.ajax({
                    type: 'POST',
                    url: "{{ route(l_prefix($hpu, 'submit')) }}",
                    data: { id: opnameId },
                    success: function (data) {
                        Swal.fire({ icon: 'success', title: data.message, timer: 1500, showConfirmButton: false });
                        table_html.dataTable().fnDraw(false);
                        showDetail(opnameId);
                    },
                    error: function (xhr) {
                        const res = xhr.responseJSON ?? {};
                        Swal.fire({ icon: 'error', title: res.message || 'Terjadi kesalahan', showConfirmButton: true });
                    },
                    complete: function () { $.LoadingOverlay("hide"); },
                });
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");
                const res = xhr.responseJSON ?? {};
                Swal.fire({ icon: 'error', title: res.message || 'Gagal menyimpan item', showConfirmButton: true });
            },
        });
    });
}

// ─── Approve Opname ─────────────────────────────────────────────────
function approveOpname(opnameId) {
    Swal.fire({
        title: 'Approve Stok Opname?',
        text: 'Stok akan disesuaikan berdasarkan selisih yang ditemukan. Aksi ini tidak bisa dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Approve',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.LoadingOverlay("show");
        $.ajax({
            type: 'POST',
            url: "{{ route(l_prefix($hpu, 'approve')) }}",
            data: { id: opnameId },
            success: function (data) {
                Swal.fire({ icon: 'success', title: data.message, timer: 2000, showConfirmButton: false });
                table_html.dataTable().fnDraw(false);
                showDetail(opnameId);
            },
            error: function (xhr) {
                const res = xhr.responseJSON ?? {};
                Swal.fire({ icon: 'error', title: res.message || 'Terjadi kesalahan', showConfirmButton: true });
            },
            complete: function () { $.LoadingOverlay("hide"); },
        });
    });
}

// ─── Cancel Opname ──────────────────────────────────────────────────
function cancelOpname(opnameId, opnameNo) {
    Swal.fire({
        title: 'Batalkan Stok Opname?',
        text: `Dokumen ${opnameNo || '#' + opnameId} akan dibatalkan. Tidak ada efek terhadap stok.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Tidak',
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.LoadingOverlay("show");
        $.ajax({
            type: 'POST',
            url: "{{ route(l_prefix($hpu, 'cancel')) }}",
            data: { id: opnameId },
            success: function (data) {
                $('#modal-detail').modal('hide');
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
}

// ─── Utility ────────────────────────────────────────────────────────
function formatDate(str) {
    if (!str) return '-';
    const d = new Date(str);
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

function formatDateTime(str) {
    if (!str) return '-';
    const d = new Date(str);
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}

function escapeHtml(text) {
    if (!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
}
