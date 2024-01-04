const table_html = $('#tbl_main');

$(document).ready(function () {

    // datatable ====================================================================================
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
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
            url: "{{ route(l_prefix($hpu, 'datatable', min:2)) }}",
            data: function (d) {
                d['tugas_id'] = $('#tugas_id').val();
                // d['filter[angkatan]'] = $('#filter_angkatan').val();
            },
        },
        columns: [{
            data: null,
            name: 'id',
            className: 'dt-control'
        },
        {
            data: 'nama',
            name: 'nama',
            className: 'dt-control'
        },
        {
            data: 'nilai',
            name: 'nilai',
            className: 'dt-control'
        },
        {
            data: 'status',
            name: 'status',
            render(data, type, full, meta) {
                return `<span class="text-nowrap"><i class="fas fa-circle me-1 text-${full.status_class}"></i> ${full.status_str}</span>`;
            },
            className: 'dt-control'
        },
        {
            data: 'id',
            name: 'id',
            render(data, type, full, meta) {
                const btn_periksa = full.tugas_peserta_id ? `<a class="btn btn-rounded btn-secondary btn-sm me-1 mt-1" href="{{url(l_prefix_uri($hpu,'detail', min:1))}}/${full.tugas_peserta_id}" data-toggle="tooltip" title="Periksa Tugas">
                <i class="fas fa-clipboard-check"></i></a>`: '';
                return btn_periksa;
            },
            orderable: false
        },
        ],
        language: { url: datatable_indonesia_language_url },
        order: [
            [1, 'asc'],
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
