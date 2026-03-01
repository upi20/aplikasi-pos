const can_insert = "{{ $can_insert == 'true' ? 'true' : 'false' }}" === "true";
const can_submit = "{{ $can_submit == 'true' ? 'true' : 'false' }}" === "true";
const can_cancel = "{{ $can_cancel == 'true' ? 'true' : 'false' }}" === "true";
const can_items  = "{{ $can_items == 'true' ? 'true' : 'false' }}" === "true";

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
                d['filter[created_at][from]'] = $('#filter_date_from').val();
                d['filter[created_at][to]'] = $('#filter_date_to').val();
            },
        },
        columns: [
            { data: null, name: null },
            {
                data: 'adjustment_no', name: 'adjustment_no',
                render(data, type, full) {
                    return `<a href="javascript:void(0)" onclick="showDetail('${full.id}')" class="fw-semibold">${data || '-'}</a>`;
                },
            },
            { data: 'created_at_fmt', name: 'created_at' },
            {
                data: 'status', name: 'status',
                render(data, type, full) {
                    return `<span class="badge bg-${full.status_class}">${data}</span>`;
                },
            },
            {
                data: 'reason', name: 'reason',
                render(data) {
                    const maxLen = 40;
                    if (data && data.length > maxLen) return escapeHtml(data.substring(0, maxLen)) + '…';
                    return escapeHtml(data || '-');
                },
            },
            { data: 'item_count', name: 'item_count', className: 'text-center' },
            { data: 'creator_name', name: 'creator_name' },
            {
                data: 'id', name: 'id', orderable: false,
                render(data, type, full) {
                    let btns = `<button type="button" class="btn btn-rounded btn-info btn-sm me-1 mt-1" title="Detail" onclick="showDetail('${data}')"><i class="fas fa-eye"></i></button>`;
                    if (can_cancel && full.status === 'DRAFT') {
                        btns += `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" title="Batalkan" onclick="cancelAdjustment('${data}', '${full.adjustment_no}')"><i class="fas fa-ban"></i></button>`;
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
    $('#CreateForm').submit(function (e) {
        e.preventDefault();
        const reason = $('#create_reason').val().trim();
        if (!reason) {
            Swal.fire({ icon: 'warning', title: 'Alasan wajib diisi', showConfirmButton: true });
            return;
        }

        $.LoadingOverlay("show");
        $.ajax({
            type: 'POST',
            url: "{{ route(l_prefix($hpu, 'store')) }}",
            data: {
                reason: reason,
                notes: $('#create_notes').val(),
            },
            success: function (data) {
                $('#modal-create').modal('hide');
                $('#create_reason').val('');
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
let currentAdjustment = null;

function showDetail(id) {
    $.LoadingOverlay("show");
    $.ajax({
        type: 'GET',
        url: "{{ route(l_prefix($hpu, 'show')) }}",
        data: { id },
        success: function (adj) {
            currentAdjustment = adj;
            renderDetail(adj);
            $('#modal-detail').modal('show');
        },
        error: function () {
            Swal.fire({ icon: 'error', title: 'Gagal memuat data', showConfirmButton: true });
        },
        complete: function () { $.LoadingOverlay("hide"); },
    });
}

function renderDetail(adj) {
    const isDraft = adj.status === 'DRAFT';
    const statusColors = { DRAFT: 'warning', SUBMITTED: 'success', CANCELLED: 'danger' };

    $('#detailTitle').text('Penyesuaian Stok ' + (adj.adjustment_no || '#' + adj.id));

    // Header info
    let html = `
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>No. Adjustment:</strong> ${adj.adjustment_no || '-'}</p>
                <p class="mb-1"><strong>Alasan:</strong> ${escapeHtml(adj.reason)}</p>
                <p class="mb-1"><strong>Dibuat Oleh:</strong> ${adj.created_by ? adj.created_by.name : '-'}</p>
                <p class="mb-1"><strong>Tanggal:</strong> ${formatDateTime(adj.created_at)}</p>
            </div>
            <div class="col-md-6 text-end">
                <p class="mb-1"><span class="badge bg-${statusColors[adj.status] || 'secondary'} fs-6">${adj.status}</span></p>
                ${adj.submitted_at ? '<p class="mb-1"><strong>Submit:</strong> ' + formatDateTime(adj.submitted_at) + '</p>' : ''}
            </div>
        </div>
        ${adj.notes ? '<div class="alert alert-secondary py-2 mb-3"><strong>Catatan:</strong> ' + escapeHtml(adj.notes) + '</div>' : ''}
    `;

    // Items table
    if (isDraft && can_items) {
        // Editable items table
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Item Penyesuaian</h6>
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
                            <th style="width:140px" class="text-center">Stok Saat Ini</th>
                            <th style="width:160px" class="text-center">Perubahan Qty</th>
                            <th style="width:180px">Catatan</th>
                            <th style="width:50px"></th>
                        </tr>
                    </thead>
                    <tbody id="items_body">
                    </tbody>
                </table>
            </div>
            <p class="text-muted small mt-1 mb-0">
                <i class="fas fa-info-circle me-1"></i> Perubahan Qty: nilai positif (+) untuk menambah stok, nilai negatif (-) untuk mengurangi stok. Tidak boleh nol.
            </p>
        `;
    } else {
        // Read-only items table
        html += `
            <h6 class="mb-2">Item Penyesuaian</h6>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="width:40px">#</th>
                            <th>Produk</th>
                            <th class="text-center">Perubahan Qty</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        if (adj.items && adj.items.length > 0) {
            adj.items.forEach(function (item, idx) {
                const qtyClass = item.qty_change > 0 ? 'text-success' : 'text-danger';
                const qtyPrefix = item.qty_change > 0 ? '+' : '';
                const prodLabel = item.product ? (item.product.sku + ' — ' + item.product.name) : ('Product #' + item.product_id);
                html += `<tr>
                    <td>${idx + 1}</td>
                    <td>${escapeHtml(prodLabel)}</td>
                    <td class="text-center fw-semibold ${qtyClass}">${qtyPrefix}${item.qty_change}</td>
                    <td>${escapeHtml(item.notes || '-')}</td>
                </tr>`;
            });
        } else {
            html += '<tr><td colspan="4" class="text-center text-muted">Tidak ada item.</td></tr>';
        }

        html += '</tbody></table></div>';
    }

    $('#detailBody').html(html);

    // Footer buttons
    let footerHtml = '';

    if (isDraft && can_items) {
        footerHtml += `<button type="button" class="btn btn-success btn-sm" onclick="saveItems(${adj.id})"><i class="fas fa-save me-1"></i> Simpan Item</button> `;
    }
    if (isDraft && can_submit) {
        footerHtml += `<button type="button" class="btn btn-primary btn-sm" onclick="submitAdjustment(${adj.id})"><i class="fas fa-paper-plane me-1"></i> Submit</button> `;
    }
    if (isDraft && can_cancel) {
        footerHtml += `<button type="button" class="btn btn-danger btn-sm" onclick="cancelAdjustment('${adj.id}', '${adj.adjustment_no}')"><i class="fas fa-ban me-1"></i> Batalkan</button> `;
    }
    footerHtml += `<button class="btn btn-light btn-sm" data-bs-dismiss="modal"><i class="fas fa-times"></i> Tutup</button>`;

    $('#detailFooter').html(footerHtml);

    // Populate existing items if DRAFT
    if (isDraft && can_items && adj.items) {
        adj.items.forEach(function (item) {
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
    const qtyChange = existingItem ? existingItem.qty_change : '';
    const itemNotes = existingItem ? (existingItem.notes || '') : '';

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
        <td class="text-center item-current-stock" data-row="${rowId}">${currentStock}</td>
        <td>
            <input type="number" class="form-control form-control-sm text-center item-qty-change"
                   data-row="${rowId}" value="${qtyChange}" step="1" placeholder="+/- qty" />
        </td>
        <td>
            <input type="text" class="form-control form-control-sm item-notes"
                   data-row="${rowId}" value="${escapeHtml(itemNotes)}" placeholder="Opsional" maxlength="500" />
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItemRow(${rowId})">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>`;

    $('#items_body').append(row);

    // Init Select2 on the product dropdown (inside modal)
    $(`#item_row_${rowId} .item-product`).select2({
        width: '100%',
        placeholder: '-- Pilih Produk --',
        allowClear: true,
        dropdownParent: $('#modal-detail'),
    });

    // Update current stock on product change
    $(`#item_row_${rowId} .item-product`).on('change', function () {
        const opt = $(this).find('option:selected');
        const stock = opt.data('stock');
        $(`td.item-current-stock[data-row="${rowId}"]`).text(stock !== undefined ? stock : '-');
    });
}

function removeItemRow(rowId) {
    $(`#item_row_${rowId} .item-product`).select2('destroy');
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
    let hasZero = false;

    $('#items_body tr').each(function () {
        const productId = $(this).find('.item-product').val();
        const qtyChange = parseInt($(this).find('.item-qty-change').val()) || 0;
        const notes = $(this).find('.item-notes').val() || '';
        if (productId) {
            if (seen.has(productId)) {
                hasDuplicate = true;
            }
            if (qtyChange === 0) {
                hasZero = true;
            }
            seen.add(productId);
            items.push({ product_id: parseInt(productId), qty_change: qtyChange, notes: notes });
        }
    });

    return { items, hasDuplicate, hasZero };
}

// ─── Save Items ─────────────────────────────────────────────────────
function saveItems(adjustmentId) {
    const { items, hasDuplicate, hasZero } = collectItems();

    if (items.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Tambahkan minimal 1 produk', showConfirmButton: true });
        return;
    }
    if (hasDuplicate) {
        Swal.fire({ icon: 'warning', title: 'Produk tidak boleh duplikat', showConfirmButton: true });
        return;
    }
    if (hasZero) {
        Swal.fire({ icon: 'warning', title: 'Perubahan qty tidak boleh nol', showConfirmButton: true });
        return;
    }

    $.LoadingOverlay("show");
    $.ajax({
        type: 'POST',
        url: "{{ route(l_prefix($hpu, 'items')) }}",
        data: { id: adjustmentId, items: items },
        success: function (data) {
            Swal.fire({ icon: 'success', title: data.message, timer: 1500, showConfirmButton: false });
            table_html.dataTable().fnDraw(false);
            showDetail(adjustmentId);
        },
        error: function (xhr) {
            const res = xhr.responseJSON ?? {};
            Swal.fire({ icon: 'error', title: res.message || 'Terjadi kesalahan', showConfirmButton: true });
        },
        complete: function () { $.LoadingOverlay("hide"); },
    });
}

// ─── Submit Adjustment ──────────────────────────────────────────────
function submitAdjustment(adjustmentId) {
    const { items, hasDuplicate, hasZero } = collectItems();

    if (items.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Tambahkan minimal 1 produk sebelum submit', showConfirmButton: true });
        return;
    }
    if (hasDuplicate) {
        Swal.fire({ icon: 'warning', title: 'Produk tidak boleh duplikat', showConfirmButton: true });
        return;
    }
    if (hasZero) {
        Swal.fire({ icon: 'warning', title: 'Perubahan qty tidak boleh nol', showConfirmButton: true });
        return;
    }

    Swal.fire({
        title: 'Submit Penyesuaian Stok?',
        text: 'Setelah submit, stok akan langsung disesuaikan dan tidak bisa diubah kembali.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Submit',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.LoadingOverlay("show");

        // Save items first, then submit
        $.ajax({
            type: 'POST',
            url: "{{ route(l_prefix($hpu, 'items')) }}",
            data: { id: adjustmentId, items: items },
            success: function () {
                // Then submit
                $.ajax({
                    type: 'POST',
                    url: "{{ route(l_prefix($hpu, 'submit')) }}",
                    data: { id: adjustmentId },
                    success: function (data) {
                        Swal.fire({ icon: 'success', title: data.message, timer: 1500, showConfirmButton: false });
                        table_html.dataTable().fnDraw(false);
                        showDetail(adjustmentId);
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

// ─── Cancel Adjustment ──────────────────────────────────────────────
function cancelAdjustment(adjustmentId, adjustmentNo) {
    Swal.fire({
        title: 'Batalkan Penyesuaian?',
        text: `Dokumen ${adjustmentNo || '#' + adjustmentId} akan dibatalkan. Tidak ada efek terhadap stok.`,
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
            data: { id: adjustmentId },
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
