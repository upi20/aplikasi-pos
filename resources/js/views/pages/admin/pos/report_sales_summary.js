$(document).ready(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Set default date
    const today = new Date().toISOString().slice(0, 10);
    $('#input_date').val(today);
    // Set default month
    $('#input_month').val(today.slice(0, 7));
    // Set default week
    const weekStr = getISOWeekString(new Date());
    $('#input_week').val(weekStr);

    // Toggle period fields
    $('#period_type').on('change', function () {
        const type = $(this).val();
        $('.period-field').addClass('d-none');
        $('#field_' + type).removeClass('d-none');
    });

    // Load report
    $('#btn_load').on('click', loadSummary);

    // Auto-load on page open
    loadSummary();
});

function loadSummary() {
    const type = $('#period_type').val();
    const params = { period_type: type };

    if (type === 'daily') {
        params.date = $('#input_date').val();
        if (!params.date) { Swal.fire({ icon: 'warning', title: 'Pilih tanggal' }); return; }
    } else if (type === 'weekly') {
        const weekVal = $('#input_week').val(); // e.g. "2026-W09"
        if (!weekVal) { Swal.fire({ icon: 'warning', title: 'Pilih minggu' }); return; }
        const parts = weekVal.split('-W');
        params.year = parseInt(parts[0]);
        params.week = parseInt(parts[1]);
    } else if (type === 'monthly') {
        const monthVal = $('#input_month').val(); // e.g. "2026-03"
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
            $('#lbl_period').text(data.period_label);
            $('#val_invoice_count').text(formatNumber(data.invoice_count));
            $('#val_item_qty').text(formatNumber(data.item_qty_sum));
            $('#val_gross').text(formatRupiah(data.gross_sales));
            $('#val_discount').text(formatRupiah(data.discount_total));
            $('#val_tax').text(formatRupiah(data.tax_total));
            $('#val_net').text(formatRupiah(data.net_sales));
            $('#val_avg').text(formatRupiah(data.avg_basket));

            $('#empty_state').addClass('d-none');
            $('#summary_area').removeClass('d-none');
        },
        error: function (xhr) {
            const res = xhr.responseJSON ?? {};
            Swal.fire({ icon: 'error', title: res.message || 'Gagal memuat data' });
        },
        complete: function () { $.LoadingOverlay("hide"); },
    });
}

// ─── Helpers ────────────────────────────────────────────────────────
function formatRupiah(num) {
    if (num === null || num === undefined) return 'Rp 0';
    return 'Rp ' + Number(num).toLocaleString('id-ID', { minimumFractionDigits: 0 });
}

function formatNumber(num) {
    if (num === null || num === undefined) return '0';
    return Number(num).toLocaleString('id-ID');
}

function getISOWeekString(d) {
    const date = new Date(d.getTime());
    date.setHours(0, 0, 0, 0);
    date.setDate(date.getDate() + 3 - ((date.getDay() + 6) % 7));
    const week1 = new Date(date.getFullYear(), 0, 4);
    const weekNo = 1 + Math.round(((date.getTime() - week1.getTime()) / 86400000 - 3 + ((week1.getDay() + 6) % 7)) / 7);
    return date.getFullYear() + '-W' + String(weekNo).padStart(2, '0');
}
