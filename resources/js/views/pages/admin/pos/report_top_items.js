$(document).ready(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    const today = new Date().toISOString().slice(0, 10);
    $('#input_date').val(today);
    $('#input_month').val(today.slice(0, 7));
    $('#input_week').val(getISOWeekString(new Date()));

    $('#period_type').on('change', function () {
        const type = $(this).val();
        $('.period-field').addClass('d-none');
        $('#field_' + type).removeClass('d-none');
    });

    $('#btn_load').on('click', loadTopItems);

    // Auto-load on page open
    loadTopItems();
});

function loadTopItems() {
    const type = $('#period_type').val();
    const params = { period_type: type, limit: $('#input_limit').val() };

    if (type === 'daily') {
        params.date = $('#input_date').val();
        if (!params.date) { Swal.fire({ icon: 'warning', title: 'Pilih tanggal' }); return; }
    } else if (type === 'weekly') {
        const weekVal = $('#input_week').val();
        if (!weekVal) { Swal.fire({ icon: 'warning', title: 'Pilih minggu' }); return; }
        const parts = weekVal.split('-W');
        params.year = parseInt(parts[0]);
        params.week = parseInt(parts[1]);
    } else if (type === 'monthly') {
        const monthVal = $('#input_month').val();
        if (!monthVal) { Swal.fire({ icon: 'warning', title: 'Pilih bulan' }); return; }
        const parts = monthVal.split('-');
        params.year = parseInt(parts[0]);
        params.month = parseInt(parts[1]);
    }

    $.LoadingOverlay("show");
    $.ajax({
        type: 'GET',
        url: "{{ route(l_prefix($hpu)) }}",
        data: params,
        success: function (data) {
            renderTable(data.items || []);
            $('#empty_state').addClass('d-none');
            $('#result_area').removeClass('d-none');
        },
        error: function (xhr) {
            const res = xhr.responseJSON ?? {};
            Swal.fire({ icon: 'error', title: res.message || 'Gagal memuat data' });
        },
        complete: function () { $.LoadingOverlay("hide"); },
    });
}

function renderTable(items) {
    const tbody = $('#tbl_body');
    tbody.empty();

    let totalQty = 0;
    let totalRevenue = 0;

    if (items.length === 0) {
        tbody.append('<tr><td colspan="5" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>');
    } else {
        items.forEach(function (item, idx) {
            const qty = parseFloat(item.qty_sold) || 0;
            const revenue = parseFloat(item.revenue) || 0;
            totalQty += qty;
            totalRevenue += revenue;

            tbody.append(`<tr>
                <td>${idx + 1}</td>
                <td>${escapeHtml(item.product_sku)}</td>
                <td>${escapeHtml(item.product_name)}</td>
                <td class="text-end">${formatNumber(qty)}</td>
                <td class="text-end">${formatRupiah(revenue)}</td>
            </tr>`);
        });
    }

    $('#foot_qty').text(formatNumber(totalQty));
    $('#foot_revenue').text(formatRupiah(totalRevenue));
}

// ─── Helpers ────────────────────────────────────────────────────────
function formatRupiah(num) {
    if (num === null || num === undefined) return '0';
    return Number(num).toLocaleString('id-ID', { minimumFractionDigits: 0 });
}

function formatNumber(num) {
    if (num === null || num === undefined) return '0';
    return Number(num).toLocaleString('id-ID');
}

function escapeHtml(text) {
    if (!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
}

function getISOWeekString(d) {
    const date = new Date(d.getTime());
    date.setHours(0, 0, 0, 0);
    date.setDate(date.getDate() + 3 - ((date.getDay() + 6) % 7));
    const week1 = new Date(date.getFullYear(), 0, 4);
    const weekNo = 1 + Math.round(((date.getTime() - week1.getTime()) / 86400000 - 3 + ((week1.getDay() + 6) % 7)) / 7);
    return date.getFullYear() + '-W' + String(weekNo).padStart(2, '0');
}
