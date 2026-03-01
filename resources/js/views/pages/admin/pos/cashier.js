const can_checkout = "{{ $can_checkout == 'true' ? 'true' : 'false' }}" === "true";

// Cart state: array of { product_id, sku, name, sell_price, qty, discount_amount, stock_on_hand, unit }
let cart = [];
let searchTimeout = null;

// ─── Number formatting ──────────────────────────────────────────────
function formatNumber(n) {
    return Number(n).toLocaleString('id-ID');
}

function parseNum(v) {
    return parseFloat(v) || 0;
}

// ─── Init ───────────────────────────────────────────────────────────
$(document).ready(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Select2 for customer
    $('#pos_customer_id').select2({
        width: '100%',
        placeholder: 'Pilih konsumen...',
        allowClear: true,
    });

    // Product search
    const $search = $('#searchProduct');
    const $results = $('#searchResults');

    $search.on('input', function () {
        clearTimeout(searchTimeout);
        const q = $(this).val().trim();
        if (q.length < 1) {
            $results.hide().empty();
            return;
        }
        searchTimeout = setTimeout(() => searchProducts(q), 300);
    });

    $search.on('keydown', function (e) {
        // Enter selects first result
        if (e.key === 'Enter') {
            e.preventDefault();
            const first = $results.find('.list-group-item').first();
            if (first.length) first.click();
        }
        // Escape closes results
        if (e.key === 'Escape') {
            $results.hide().empty();
            $search.val('');
        }
    });

    // Close search results on click outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#searchProduct, #searchResults').length) {
            $results.hide().empty();
        }
    });

    // Payment method change
    $('#pos_payment_method').on('change', function () {
        if ($(this).val() === 'TEMPO') {
            $('#dueDateGroup').show();
        } else {
            $('#dueDateGroup').hide();
            $('#pos_due_date').val('');
        }
    });

    // Discount / Tax change recalculate total
    $('#pos_discount, #pos_tax').on('input', function () {
        renderSummary();
    });

    // Focus search on load
    $search.focus();
});

// ─── Product Search (AJAX) ──────────────────────────────────────────
function searchProducts(q) {
    const $results = $('#searchResults');
    $.ajax({
        type: 'GET',
        url: "{{ route(l_prefix($hpu, 'search_product')) }}",
        data: { q },
        success: function (data) {
            $results.empty();
            if (data.length === 0) {
                $results.append('<div class="list-group-item text-muted">Tidak ditemukan</div>');
            } else {
                data.forEach(function (p) {
                    const stockClass = p.stock_on_hand > 0 ? 'text-success' : 'text-danger';
                    $results.append(`
                        <a href="javascript:void(0)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                           onclick="addToCart(${JSON.stringify(p).replace(/"/g, '&quot;')})">
                            <div>
                                <span class="text-muted small">${p.sku}</span>
                                <strong class="ms-2">${p.name}</strong>
                                <span class="text-muted small ms-1">(${p.unit})</span>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold">Rp ${formatNumber(p.sell_price)}</div>
                                <small class="${stockClass}">Stok: ${p.stock_on_hand}</small>
                            </div>
                        </a>
                    `);
                });
            }
            $results.show();
        },
    });
}

// ─── Cart Management ────────────────────────────────────────────────
function addToCart(product) {
    // Check if product already in cart
    const existing = cart.find(item => item.product_id === product.id);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({
            product_id: product.id,
            sku: product.sku,
            name: product.name,
            sell_price: parseFloat(product.sell_price),
            qty: 1,
            discount_amount: 0,
            stock_on_hand: product.stock_on_hand,
            unit: product.unit,
        });
    }

    // Clear search
    $('#searchProduct').val('').focus();
    $('#searchResults').hide().empty();

    renderCart();
}

function updateQty(index, newQty) {
    newQty = Math.max(1, Math.round(parseInt(newQty) || 0));
    cart[index].qty = newQty;
    renderCart();
}

function updateItemDiscount(index, discount) {
    cart[index].discount_amount = parseNum(discount);
    renderCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

function clearCart() {
    if (cart.length === 0) return;
    Swal.fire({
        title: 'Kosongkan keranjang?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            cart = [];
            renderCart();
        }
    });
}

// ─── Render Cart & Summary ──────────────────────────────────────────
function renderCart() {
    const $body = $('#cartBody');
    $body.empty();

    if (cart.length === 0) {
        $body.append(`
            <tr id="cartEmpty">
                <td colspan="8" class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                    Keranjang masih kosong
                </td>
            </tr>
        `);
        $('#btnCheckout').prop('disabled', true);
    } else {
        cart.forEach((item, i) => {
            const lineTotal = (item.sell_price * item.qty) - item.discount_amount;
            const stockWarn = item.qty > item.stock_on_hand ? 'text-danger fw-bold' : '';
            $body.append(`
                <tr>
                    <td>${i + 1}</td>
                    <td><span class="text-muted small">${item.sku}</span></td>
                    <td>
                        ${item.name}
                        <span class="text-muted small">(${item.unit})</span>
                        ${item.qty > item.stock_on_hand ? '<br><small class="text-danger">Stok: ' + item.stock_on_hand + '</small>' : ''}
                    </td>
                    <td class="text-end">${formatNumber(item.sell_price)}</td>
                    <td class="text-center">
                        <input type="number" class="form-control form-control-sm text-center ${stockWarn}"
                            value="${item.qty}" min="1" style="width:70px; margin:0 auto"
                            onchange="updateQty(${i}, this.value)" />
                    </td>
                    <td class="text-end">
                        <input type="number" class="form-control form-control-sm text-end"
                            value="${item.discount_amount}" min="0" step="any" style="width:90px; margin-left:auto"
                            onchange="updateItemDiscount(${i}, this.value)" />
                    </td>
                    <td class="text-end fw-semibold">${formatNumber(lineTotal)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${i})">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `);
        });
        if (can_checkout) {
            $('#btnCheckout').prop('disabled', false);
        }
    }

    renderSummary();
}

function renderSummary() {
    let subtotal = 0;
    cart.forEach(item => {
        subtotal += (item.sell_price * item.qty) - item.discount_amount;
    });

    const discount = parseNum($('#pos_discount').val());
    const tax = parseNum($('#pos_tax').val());
    const total = subtotal - discount + tax;

    $('#summarySubtotal').text('Rp ' + formatNumber(subtotal));
    $('#summaryTotal').text('Rp ' + formatNumber(total));
}

// ─── Checkout ───────────────────────────────────────────────────────
function doCheckout() {
    if (cart.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Keranjang kosong', timer: 1500, showConfirmButton: false });
        return;
    }

    const paymentMethod = $('#pos_payment_method').val();
    const dueDate = $('#pos_due_date').val();

    // Validate tempo
    if (paymentMethod === 'TEMPO' && !dueDate) {
        Swal.fire({ icon: 'warning', title: 'Tanggal jatuh tempo wajib diisi untuk metode Tempo', showConfirmButton: true });
        return;
    }

    // Build payload
    const payload = {
        customer_id: $('#pos_customer_id').val() || null,
        payment_method: paymentMethod,
        due_date: dueDate || null,
        discount_amount: parseNum($('#pos_discount').val()),
        tax_amount: parseNum($('#pos_tax').val()),
        notes: $('#pos_notes').val() || null,
        items: cart.map(item => ({
            product_id: item.product_id,
            qty: item.qty,
            discount_amount: item.discount_amount,
        })),
    };

    Swal.fire({
        title: 'Proses Pembayaran?',
        html: `<p>Metode: <strong>${paymentMethod}</strong></p><p>Total: <strong>${$('#summaryTotal').text()}</strong></p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Proses',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.LoadingOverlay("show");
        $.ajax({
            type: 'POST',
            url: "{{ route(l_prefix($hpu, 'checkout')) }}",
            data: JSON.stringify(payload),
            contentType: 'application/json',
            success: function (data) {
                // Show success modal
                $('#resultInvoiceNo').text(data.invoice_no);
                $('#resultInvoiceTotal').text('Rp ' + formatNumber(data.total_amount));
                $('#btnPrintInvoice').attr('href', "{{ url(l_prefix_uri($hpu, '', 1)) }}/invoice/" + data.invoice_id + "/print");
                $('#modal-invoice-result').modal('show');
            },
            error: function (xhr) {
                const res = xhr.responseJSON ?? {};
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: res.message || 'Terjadi kesalahan saat memproses transaksi.',
                    showConfirmButton: true,
                });
            },
            complete: function () {
                $.LoadingOverlay("hide");
            },
        });
    });
}

// ─── New Transaction (reset) ────────────────────────────────────────
function newTransaction() {
    cart = [];
    renderCart();
    $('#pos_customer_id').val(null).trigger('change');
    $('#pos_discount').val(0);
    $('#pos_tax').val(0);
    $('#pos_payment_method').val('CASH').trigger('change');
    $('#pos_notes').val('');
    $('#modal-invoice-result').modal('hide');
    $('#searchProduct').focus();
}
