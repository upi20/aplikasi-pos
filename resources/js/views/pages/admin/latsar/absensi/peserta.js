const can_update = "{{ $can_update == 'true' ? 'true' : 'false' }}" === "true";

const pageTitleDefault = $('#page-title').text();

$(document).ready(function () {
    refreshPageTitle();

    $('#filter_angkatan').select2({
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#filter_latsar_id').select2({
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#filter_blokir').select2({
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#btn-format').click(() => {
        const latsar_id = $('#filter_latsar_id').val();
        const angkatan = $('#filter_angkatan').val();
        const blokir = $('#filter_blokir').val();
        const url = `{{route(l_prefix($hpu, 'format'))}}`;
        window.location.href = `${url}?${buildURLParams({ angkatan, latsar_id, blokir })}`;
    });

    $('#MainForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        const latsar_id = $('#filter_latsar_id').val();
        const angkatan = $('#filter_angkatan').val();
        var formData = new FormData(this);
        formData.append('latsar_id', latsar_id);
        formData.append('angkatan', angkatan);
        setBtnLoading('#btn-save', 'Simpan Perubahan');
        $.ajax({
            type: "POST",
            url: "{{ route(l_prefix($hpu, 'update')) }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                $("#modal-default").modal('hide');
                getTable();
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Data saved successfully',
                    showConfirmButton: false,
                    timer: 1500
                })

            },
            error: function (data) {
                const res = data.responseJSON ?? {};
                errorAfterInput = [];
                for (const property in res.errors) {
                    errorAfterInput.push(property);
                    setErrorAfterInput(res.errors[property], `#${property}`);
                }
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: res.message ?? 'Something went wrong',
                    showConfirmButton: false,
                    timer: 1500
                })
            },
            complete: function () {
                setBtnLoading('#btn-save',
                    '<li class="fas fa-save mr-1"></li> Simpan Perubahan',
                    false);
            }
        });
    });
});

function renderTable(element_table) {
    const tableUser = $(element_table).DataTable({
        columnDefs: [{
            orderable: false,
            targets: [0]
        }],
        scrollX: true,
        aAutoWidth: true,
        bAutoWidth: true,
        order: [
            [1, 'asc']
        ],
        language: {
            url: datatable_indonesia_language_url
        },
        pageLength: 100
    });
    tableUser.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = $(element_table).DataTable().page.info();
        tableUser.column(0, {
            page: 'current'
        }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });
}

function getTable() {
    const renderTabelCalon = (datas) => {
        // return;
        const element_table = $('#tbl_main');
        $(element_table).dataTable().fnDestroy();
        if ($.fn.DataTable.isDataTable(element_table)) {
            element_table.DataTable().destroy();
        }
        element_table.html(`<thead>
        <tr>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td></td>
        </tr>
    </tbody>`);

        const table_body = element_table.find('tbody');
        const table_head = element_table.find('thead');
        table_body.html('');
        table_head.html('');

        // generate table header
        let table_head_html_item = '';
        let table_head_html_item_detail = '';
        datas.header.forEach((e, i) => {
            table_head_html_item += `<th colspan="2" class="text-center" data-toggle="tooltip" title="${e.nama}" >${e.nama} ${e.tanggal_str}</th>`;
            table_head_html_item_detail += `<th>Datang Ke</th>`;
            table_head_html_item_detail += `<th>Nilai</th>`;
        });

        let tableHeaderNilai = datas.header.length ? `<tr>${table_head_html_item_detail}</tr>` : '';
        const btn_th = can_update ? `<th ${datas.header.length ? 'rowspan="2"' : ''}>Aksi</th>` : '';
        let table_head_html = `<tr>
                <th ${datas.header.length ? 'rowspan="2"' : ''}>No</th>
                <th ${datas.header.length ? 'rowspan="2"' : ''}>Peserta</th>
                ${table_head_html_item}
                <th ${datas.header.length ? 'rowspan="2"' : ''}>Jumlah</th>
                ${btn_th}
            </tr>${tableHeaderNilai}`;

        // generate table body
        let table_body_html = '';
        datas.body.forEach(e => {
            let table_body_html_item = '';
            e.absensis.forEach((j, i) => {
                // output catatan
                let catatan = j.nilai ? (j.nilai.catatan ? `<br><span class="text-primary fw-bold">${j.nilai.catatan}</span>` : '') : '';

                table_body_html_item += `<td>${j.nilai ? (j.nilai.no ?? '') : ''}</td>`;
                table_body_html_item += `<td>${j.nilai ? `<span class="text-${colorClass(j.nilai.nilai, 100)} h3">${j.nilai.nilai}</span>` : ''}${j.nilai ? (j.nilai.waktu ? ('<br>' + j.nilai.waktu) : '') : ''} ${catatan}</td>`;
            });

            const no_whatsapp = e.no_whatsapp ? `<br><small data-toggle="tooltip" title="Nomor Peserta"><a href="{{url('admin/setting/wa/send')}}/${e.email}" target="_blank">${e.no_whatsapp}</a></small>` : '';
            const nama = e.nama + no_whatsapp;

            const btn_update = can_update ? `<button type="button" class="btn btn-rounded btn-primary btn-sm mr-1 mt-1" data-toggle="tooltip" title="Ubah Data" onClick="editFunc('${e.id}')">
            <i class="fas fa-edit"></i></button>` : '';
            const btn = btn_update;
            const btn_td = btn != '' ? `<td class="text-nowrap">${btn}</td>` : '';

            table_body_html += ` <tr> <td></td>
            <td data-toggle="tooltip" title="${e.blokir_catatan ?? ''}" class="${e.blokir == '1' ? 'text-danger' : ''}">${nama} </td>
            ${table_body_html_item}<td>${e.nilai_sum}</td>${btn_td}</tr>`;
        });
        // render table
        table_head.html(table_head_html);
        table_body.html(table_body_html);
        renderTable(element_table);
    }

    const latsar_id = $('#filter_latsar_id').val();
    const angkatan = $('#filter_angkatan').val();
    const blokir = $('#filter_blokir').val();
    $.ajax({
        method: 'get',
        url: `{{ route(l_prefix($hpu)) }}`,
        data: {
            latsar_id, angkatan, blokir
        }
    }).done((data) => {
        renderTabelCalon(data);
        refreshPageTitle();
    }).fail(($xhr) => {
        Swal.fire({
            position: 'center',
            icon: 'error',
            title: 'Something went wrong, try again later',
            showConfirmButton: false,
            timer: 3500
        })
    })
}

getTable();

function editFunc(id) {
    const render = (datas) => {
        $('#peserta_latsar_id').val(datas.id);
        $('#id').val(datas.peserta.id);
        $('#nama').val(datas.peserta.nama);
        const conteiner = $('#myForm');
        let html = '';

        datas.absensis.forEach(e => {
            const values = e.nilai ? e.nilai.nilai : '';
            const waktu = e.nilai ? e.nilai.waktu : '';
            const catatan = e.nilai ? e.nilai.catatan : '';
            const no = e.nilai ? e.nilai.no : '';
            const id = e.nilai ? e.nilai.id : '';
            html += `
            <input type="hidden" class="form-control" name="ids[${e.id}]" value="${id}"/>
            <div class="form-group">
                <label class="form-label mb-1" for="nilai_waktu${e.id}">
                    ${e.nama}<span class="text-danger">*</span>
                    <span class="badge bg-primary" onclick="$(this).parent().next().find('input[type=time]').attr('value','')">reset</span>
                </label>
                <div class="row">
                    <div class="col-md-5">
                        <input type="time" class="form-control" id="nilai_waktu${e.id}" name="nilais_waktu[${e.id}]" value="${waktu}" />
                    </div>
                    <div class="col-md-7">
                        <input type="text" class="form-control mt-2 mt-md-0" id="nilai_catatan${e.id}" name="nilais_catatan[${e.id}]" value="${catatan ?? ''}" placeholder="Catan Absensi ${e.nama}"/>
                    </div>
                </div>
            </div>
            `;
        });

        conteiner.html(html);

        $('#modal-default').modal('show');
        $('#modal-default-title').html("Ubah Nilai");
    };

    $.LoadingOverlay("show");
    const latsar_id = $('#filter_latsar_id').val();
    const angkatan = $('#filter_angkatan').val();
    $.ajax({
        type: "GET",
        url: `{{ route(l_prefix($hpu, 'find')) }}`,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            peserta_id: id, latsar_id, angkatan
        },
        success: (data) => {
            $('#modal-default-title').html("Ubah Nilai");
            $('#modal-default').modal('show');
            render(data);
        },
        error: function (data) {
            Swal.fire({
                position: 'center',
                icon: 'error',
                title: 'Something went wrong',
                showConfirmButton: false,
                timer: 1500
            })
        },
        complete: function () {
            $.LoadingOverlay("hide");
        }
    });

}

function refreshPageTitle() {
    const angkatan = $('#filter_angkatan').val();
    const latsar_id = $('#filter_latsar_id').val();
    const latsar = JSON.parse(latsarsJson).find(e => e.id == latsar_id);

    const separator = (angkatan || latsar) ? ' |' : '';

    $('#page-title').html(pageTitleDefault
        + separator
        + (latsar ? ` Latsar <span class="text-primary">${latsar.nama}</span>` : '')
        + (angkatan ? ` Angkatan <span class="text-primary">${angkatan}</span>` : '')
    );
}
