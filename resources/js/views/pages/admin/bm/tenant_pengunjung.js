const can_update = "{{ $can_update == 'true' ? 'true' : 'false' }}" === "true";
const can_delete = "{{ $can_delete == 'true' ? 'true' : 'false' }}" === "true";
const table_html = $('#tbl_main');

$(document).ready(function () {
    // datatable ====================================================================================
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const new_table = table_html.DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        scrollX: true,
        aAutoWidth: false,
        bAutoWidth: false,
        pageLength: 100,
        type: 'GET',
        ajax: {
            url: "{{ route(l_prefix($hpu,'datatable', min:1)) }}",
            data: function (d) {
                d['filter[tenant_id]'] = $('#filter_tenant_id').val();
                d['filter[pengunjung_id]'] = $('#filter_pengunjung_id').val();
            },
        },
        columns: [{
            data: null,
            name: 'id'
        },
        {
            data: 'waktu',
            name: 'waktu',
        },
        {
            data: 'pengunjung',
            name: 'pengunjung',
            render(data, type, full, meta) {
                return `${data}<small class="d-block">${full.pengunjung_no_whatsapp}</small>`;
            }
        },
        {
            data: 'nilai_pelayanan',
            name: 'nilai_pelayanan',
            render(data, type, full, meta) {
                return `<span class="fw-bold text-${configTenantNilaiWarna(data)}">${data}</span> ${configTenantNilaiText(data)}`;
            }
        },
        {
            data: 'nilai_produk',
            name: 'nilai_produk',
            render(data, type, full, meta) {
                return `<span class="fw-bold text-${configTenantNilaiWarna(data)}">${data}</span> ${configTenantNilaiText(data)}`;
            }
        },
        {
            data: 'nilai_promisi',
            name: 'nilai_promisi',
            render(data, type, full, meta) {
                return `<span class="fw-bold text-${configTenantNilaiWarna(data)}">${data}</span> ${configTenantNilaiText(data)}`;
            }
        },
        {
            data: 'nilai_tampilan',
            name: 'nilai_tampilan',
            render(data, type, full, meta) {
                return `<span class="fw-bold text-${configTenantNilaiWarna(data)}">${data}</span> ${configTenantNilaiText(data)}`;
            }
        },
        {
            data: 'nilai_total',
            name: 'nilai_total',
            render(data, type, full, meta) {
                return `<b>${data}</b>`;
            }
        },
        {
            data: 'nilai_saran',
            name: 'nilai_saran',
            render(data, type, full, meta) {
                return `<small data-toggle="tooltip" title="${data}">${String(data).substring(0, 50)} ${String(data).length > 100 ? '...' : ''}</small>`;
            }
        },
        ],
        language: { url: datatable_indonesia_language_url },
        order: [
            [6, 'desc'],
        ],
    });

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(0, {
            page: 'current'
        }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });
});
