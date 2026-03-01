$(document).ready(function () {
    // =========================================================================
    // POS Dashboard Stats
    // =========================================================================
    loadPosStats();

    // =========================================================================
    // Visitor Counter (existing)
    // =========================================================================
    var start = moment().startOf('month');
    var end = moment().endOf('month');

    function cb(start, end) {
        $('#datepicker span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        const date_start = start.format('YYYY-MM-DD');
        const date_end = end.format('YYYY-MM-DD');
        refreshVistor({
            start: date_start,
            end: date_end
        });
    }

    $('#datepicker').daterangepicker({
        startDate: start,
        endDate: end,
        ranges: {
            'Hari ini': [moment(), moment()],
            'Hari Kemarin': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Bulan ini': [moment().startOf('month'), moment().endOf('month')],
            'Bulan kemarin': [moment().subtract(1, 'month').startOf('month'),
            moment().subtract(1, 'month').endOf('month')
            ],
        }
    }, cb);

    // cb(start, end);

    $('#datepicker').on('apply.daterangepicker', function (ev, picker) {
        global_date_start = picker.startDate.format('YYYY-MM-DD');
        global_date_end = picker.endDate.format('YYYY-MM-DD');
    });
});

// =============================================================================
// POS Stats
// =============================================================================
function formatRupiah(value) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(value));
}

function loadPosStats() {
    const container = $('#pos-dashboard');
    container.LoadingOverlay("show");
    $.ajax({
        type: "GET",
        url: "{{ route(l_prefix($hpu,'pos_stats')) }}",
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function (response) {
            if (response.status === 'success') {
                const data = response.data;
                renderCards(data.cards);
                renderSalesChart(data.sales_chart);
                renderTopProducts(data.top_products);
                renderRecentInvoices(data.recent_invoices);
                renderLowStock(data.low_stock);
                renderPaymentMethods(data.payment_methods);
            }
            container.LoadingOverlay("hide");
        },
        error: function () {
            container.LoadingOverlay("hide");
        }
    });
}

function renderCards(cards) {
    $('#card-revenue-today').text(formatRupiah(cards.revenue_today));
    $('#card-revenue-month').text(formatRupiah(cards.revenue_month));
    $('#card-invoices-today').text(cards.invoices_today);
    $('#card-invoices-month').text(cards.invoices_month);
    $('#card-total-products').text(cards.total_products);
    $('#card-low-stock').text(cards.low_stock);
    $('#card-total-customers').text(cards.total_customers);
    $('#card-unpaid-invoices').text(cards.unpaid_invoices);
}

function renderSalesChart(salesData) {
    const labels = salesData.dates.map(function (d) {
        return moment(d).format('DD/MM');
    });

    var options = {
        chart: {
            foreColor: '#9ba7b2',
            type: 'area',
            height: 350,
            toolbar: { show: true },
        },
        series: [
            {
                name: 'Pendapatan',
                type: 'area',
                data: salesData.totals
            },
            {
                name: 'Jumlah Transaksi',
                type: 'line',
                data: salesData.counts
            }
        ],
        xaxis: {
            categories: labels,
            labels: { rotate: -45 }
        },
        yaxis: [
            {
                title: { text: 'Pendapatan (Rp)' },
                labels: {
                    formatter: function (val) { return formatRupiah(val); }
                }
            },
            {
                opposite: true,
                title: { text: 'Transaksi' },
                labels: {
                    formatter: function (val) { return Math.round(val); }
                }
            }
        ],
        stroke: { curve: 'smooth', width: [2, 3] },
        fill: {
            type: ['gradient', 'solid'],
            opacity: [0.3, 1]
        },
        colors: ['#008FFB', '#00E396'],
        tooltip: {
            y: {
                formatter: function (val, opts) {
                    if (opts.seriesIndex === 0) return formatRupiah(val);
                    return val + ' transaksi';
                }
            }
        },
        dataLabels: { enabled: false },
    };

    var chart = new ApexCharts(document.querySelector("#chart-sales"), options);
    chart.render();
}

function renderTopProducts(products) {
    const tbody = $('#table-top-products');
    tbody.empty();

    if (!products || products.length === 0) {
        tbody.append('<tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>');
        return;
    }

    products.forEach(function (item, index) {
        tbody.append(
            '<tr>' +
            '<td>' + (index + 1) + '</td>' +
            '<td>' + item.name + '</td>' +
            '<td class="text-end">' + parseFloat(item.total_qty).toLocaleString('id-ID') + '</td>' +
            '<td class="text-end">' + formatRupiah(item.total_revenue) + '</td>' +
            '</tr>'
        );
    });
}

function renderRecentInvoices(invoices) {
    const tbody = $('#table-recent-invoices');
    tbody.empty();

    if (!invoices || invoices.length === 0) {
        tbody.append('<tr><td colspan="7" class="text-center text-muted">Belum ada transaksi</td></tr>');
        return;
    }

    invoices.forEach(function (inv) {
        let statusBadge = '';
        if (inv.status === 'PAID') {
            statusBadge = '<span class="badge bg-success">LUNAS</span>';
        } else if (inv.status === 'UNPAID') {
            statusBadge = '<span class="badge bg-warning text-dark">BELUM BAYAR</span>';
        } else {
            statusBadge = '<span class="badge bg-danger">BATAL</span>';
        }

        tbody.append(
            '<tr>' +
            '<td><strong>' + inv.invoice_no + '</strong></td>' +
            '<td>' + (inv.issued_at || '-') + '</td>' +
            '<td>' + inv.customer + '</td>' +
            '<td>' + inv.cashier + '</td>' +
            '<td>' + (inv.payment_method || '-') + '</td>' +
            '<td class="text-end">' + formatRupiah(inv.total_amount) + '</td>' +
            '<td class="text-center">' + statusBadge + '</td>' +
            '</tr>'
        );
    });
}

function renderLowStock(items) {
    const tbody = $('#table-low-stock');
    tbody.empty();

    if (!items || items.length === 0) {
        tbody.append('<tr><td colspan="5" class="text-center text-muted"><i class="bx bx-check-circle text-success"></i> Semua stok aman</td></tr>');
        return;
    }

    items.forEach(function (item, index) {
        const stockClass = parseFloat(item.stock_on_hand) <= 0 ? 'text-danger fw-bold' : 'text-warning fw-bold';
        tbody.append(
            '<tr>' +
            '<td>' + (index + 1) + '</td>' +
            '<td><code>' + item.sku + '</code></td>' +
            '<td>' + item.name + '</td>' +
            '<td class="text-end ' + stockClass + '">' + parseFloat(item.stock_on_hand).toLocaleString('id-ID') + '</td>' +
            '<td>' + (item.unit || '-') + '</td>' +
            '</tr>'
        );
    });
}

function renderPaymentMethods(methods) {
    if (!methods || methods.length === 0) {
        $('#chart-payment-methods').html('<p class="text-center text-muted mt-5">Belum ada data</p>');
        return;
    }

    const columns = [];
    methods.forEach(function (m) {
        columns.push([m.payment_method || 'Lainnya', parseFloat(m.total)]);
    });

    c3.generate({
        bindto: '#chart-payment-methods',
        data: {
            columns: columns,
            type: 'donut',
        },
        donut: {
            title: 'Pembayaran',
            label: {
                format: function (value) { return formatRupiah(value); }
            }
        },
        legend: { show: true },
        padding: { bottom: 0, top: 0 },
    });
}

// =============================================================================
// Visitor Counter (existing)
// =============================================================================
function refreshVistor(tanggal) {
    const container = $('#penghitung-container');
    container.LoadingOverlay("show");
    $.ajax({
        type: "GET",
        url: "{{ route(l_prefix($hpu,'vistor_counter')) }}",
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: tanggal,
        success: (data) => {
            renderVistor(data.vistors);
            renderPlatform(data.platforms);
            renderBrowser(data.browsers);
            container.LoadingOverlay("hide");
        },
        error: function (data) {
            container.LoadingOverlay("hide");
        },
        complete: function () {
            container.LoadingOverlay("hide");
        }
    });
}

function renderVistor(datas) {
    const data = [];
    const categories = [];

    datas.forEach(e => {
        data.push(e.value);
        categories.push(e.title);
    })

    var options = {
        chart: {
            foreColor: '#9ba7b2',
            type: 'bar',
            height: 360
        },
        series: [{
            name: 'Pengunjung',
            data
        }],
        xaxis: {
            categories
        },
        plotOptions: {
            bar: {
                horizontal: false,
            },
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
    }

    var chart = new ApexCharts(document.querySelector("#chart-pengunjung"), options);
    chart.render();
}

function renderPlatform(datas) {
    let counter = 1;
    const columns = [];

    datas.forEach(e => {
        columns.push([e.title, e.value]);
        counter++;
    });

    var chart = c3.generate({
        bindto: '#chart-platform',
        data: {
            columns,
            type: 'donut',
        },
        axis: {},
        legend: {
            show: true,
        },
        padding: {
            bottom: 0,
            top: 0
        },
    });
}

function renderBrowser(datas) {
    const columns = [];

    datas.forEach(e => {
        columns.push([e.title, e.value]);
    });

    var chart = c3.generate({
        bindto: '#chart-browser',
        data: {
            columns,
            type: 'donut',
        },
        legend: {
            show: true,
        },
        label: {
            show: true
        },
        padding: {
            bottom: 0,
            top: 0
        },
    });
}
