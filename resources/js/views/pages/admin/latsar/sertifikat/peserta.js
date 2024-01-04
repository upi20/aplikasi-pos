const can_update = "{{ $can_update == 'true' ? 'true' : 'false' }}" === "true";
const can_delete = "{{ $can_delete == 'true' ? 'true' : 'false' }}" === "true";

const table_html = $('#tbl_main');

$(document).ready(function () {
    $('#peserta_id').select2({
        ajax: {
            url: "{{ route(l_prefix($hpu,'select2_peserta', min:1))}}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {

                const sertifikat_id = $('#sertifikat_id').val();
                var query = {
                    search: params.term,
                    sertifikat_id
                }
                return query;
            }
        },
        dropdownParent: $('#modal-default'),
        placeholder: 'Piliha peserta',
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#MainForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        const latsar_id = $('#sertifikat_id').val();
        var formData = new FormData(this);
        formData.append('latsar_id', latsar_id);
        setBtnLoading('#btn-save', 'Simpan Perubahan');
        const route = ($('#id').val() == '') ? "{{ route(l_prefix($hpu,'insert', min:1)) }}" : "{{ route(l_prefix($hpu,'update', min:1)) }}";
        $.ajax({
            type: "POST",
            url: route,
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
                setBtnLoading('#btn-save', '<li class="fas fa-save mr-1"></li> Simpan Perubahan', false);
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
        element_table.html(`<thead> <tr> <th></th> <th></th> </tr> </thead> <tbody> <tr> <td></td> <td></td> </tr> </tbody>`);

        const table_body = element_table.find('tbody');
        const table_head = element_table.find('thead');
        table_body.html('');
        table_head.html('');

        // generate table header
        let table_head_html_item = '';
        datas.headers.forEach((e, i) => {
            table_head_html_item += ` <th>${e.nama}<br>${e.absensi.tanggal}</th>`;
        });

        let table_head_html = `<tr>
                <th>No</th>
                <th>Peserta</th>
                ${table_head_html_item}
                <th>Total</th>
                <th>Aksi</th>
            </tr>`;

        // generate table body
        let table_body_html = '';
        datas.body.forEach(e => {
            let table_body_html_item = '';

            e.nilais.forEach((j, i) => {
                table_body_html_item += ` <td>${j ? j.nilai : ''}</td> `;
            });

            const nopeserta = e.peserta.nopeserta ? `<br><small data-toggle="tooltip" title="Nomor Peserta">${e.peserta.nopeserta}</small>` : '';
            const nama = e.peserta.nama + nopeserta;

            const btn_update = can_update ? `<button type="button" class="btn btn-rounded btn-primary btn-sm me-1 mt-1" data-toggle="tooltip" title="Ubah Data" onClick="editFunc('${e.id}')">
            <i class="fas fa-edit"></i></button>`: '';
            const btn_delete = can_delete ? `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" data-toggle="tooltip" title="Hapus Data" onClick="deleteFunc('${e.id}')">
            <i class="fas fa-trash"></i></button>`: '';
            const btn_lihat = `<a class="btn btn-rounded btn-warning btn-sm me-1 mt-1" href="{{url('latsar/sertifikat/peserta/')}}/${e.key}" data-toggle="tooltip" title="Lihat Sertifikat" target="_blank">
            <i class="fas fa-eye"></i></a>`;
            const btn_download = `<a class="btn btn-rounded btn-secondary btn-sm me-1 mt-1" href="{{url(l_prefix_uri($hpu, 'download', 1))}}/${e.key}" data-toggle="tooltip" title="Download Sertifikat" target="_blank">
            <i class="fas fa-file-download"></i></a>`;
            const btn = btn_update + btn_delete + btn_lihat + btn_download;

            table_body_html += ` <tr> <td></td>
            <td>${nama}</td>
            ${table_body_html_item}<td data-toggle="tooltip" title="${e.total_str}">${e.total}</td><td class="text-nowrap">${btn}</td></tr>`;
        });
        // render table
        table_head.html(table_head_html);
        table_body.html(table_body_html);
        renderTable(element_table);
    }

    const sertifikat_id = $('#sertifikat_id').val();
    $.ajax({
        method: 'get',
        url: `{{ route(l_prefix($hpu, 'datatable', min:1)) }}`,
        data: {
            sertifikat_id
        }
    }).done((data) => {
        renderTabelCalon(data);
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

function deleteFunc(id) {
    swal.fire({
        title: 'Are you sure?',
        text: "Are you sure you want to proceed ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ url(l_prefix_uri($hpu,min:1)) }}/${id}/delete`,
                type: 'GET' + '',
                dataType: 'json',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data deleted successfully',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    getTable();
                },
                complete: function () {
                    swal.hideLoading();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true, })
                }
            });
        }
    });
}

function editFunc(id) {
    const render = (datas) => {
        $('#id').val(datas.id);
        $('#peserta_id').append((new Option(datas.peserta.nama, datas.peserta.id, true, true))).trigger('change');
        $('#peserta_id').prop("disabled", true);
        const conteiner = $('#myForm');
        let html = '';

        datas.nilais.forEach(e => {
            const values = e.nilai ? e.nilai.nilai : '';
            const id = e.nilai ? e.nilai.id : '';
            html += `
            <input type="hidden" class="form-control" name="ids[${e.id}]" value="${id}"/>
            <div class="form-group">
                <label class="form-label mb-1" for="nilai${e.id}">${e.nama} (Max ${e.nilai_jpl})<span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="nilai${e.id}" name="nilais[${e.id}]" value="${values}" max="${e.nilai_jpl}"/>
            </div>
            `;
        });

        conteiner.html(html);

        $('#modal-default').modal('show');
        $('#modal-default-title').html("Ubah");
    };

    $.LoadingOverlay("show");
    const latsar_id = $('#filter_latsar_id').val();
    const angkatan = $('#filter_angkatan').val();
    $.ajax({
        type: "GET",
        url: `{{ route(l_prefix($hpu, 'find', min:1)) }}`,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            peserta_id: id, latsar_id, angkatan
        },
        success: (data) => {
            $('#modal-default-title').html("Ubah");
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

function addFunc() {
    const render = (datas) => {
        $('#id').val('');
        $('#peserta_id').append((new Option('', '', true, true))).trigger('change');
        $('#peserta_id').prop("disabled", false);
        const conteiner = $('#myForm');
        let html = '';

        datas.nilais.forEach(e => {
            html += `
            <input type="hidden" class="form-control" name="ids[${e.id}]" value=""/>
            <div class="form-group">
                <label class="form-label mb-1" for="nilai${e.id}">${e.nama} (Max ${e.nilai_jpl})<span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="nilai${e.id}" name="nilais[${e.id}]" value="" max="${e.nilai_jpl}"/>
            </div>
            `;
        });

        conteiner.html(html);

        $('#modal-default').modal('show');
        $('#modal-default-title').html("Ubah");
    };

    $.LoadingOverlay("show");
    const sertifikat_id = $('#sertifikat_id').val();
    $.ajax({
        type: "GET",
        url: `{{ route(l_prefix($hpu, 'insert_modul', min:1)) }}`,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            sertifikat_id
        },
        success: (data) => {
            $('#modal-default-title').html("Tambah");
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
