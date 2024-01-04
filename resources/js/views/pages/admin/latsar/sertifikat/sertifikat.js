const can_update = "{{ $can_update == 'true' ? 'true' : 'false' }}" === "true";
const can_delete = "{{ $can_delete == 'true' ? 'true' : 'false' }}" === "true";
const can_modul = "{{ $can_modul == 'true' ? 'true' : 'false' }}" === "true";
const can_peserta = "{{ $can_peserta == 'true' ? 'true' : 'false' }}" === "true";
let isEdit = true;
const table_html = $('#tbl_main');
let dt_checkbox = new Map();
const btn_checkbox_list = [
    '#btnCheckboxDelete',
];

const pageTitleDefault = $('#page-title').text();

$(document).ready(function () {
    refreshPageTitle();
    // select2 ======================================================================================
    $('.select2').select2({
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    // datatable ====================================================================================
    function formatDetail(full) {
        return `<table class="table table-striped table-hover ">
                    <tr> <td> <b>Detail Data</b> </td> </tr>
                    <tr>
                        <td>Latar Depan</td>
                        <td>Latar Belakang Nilai</td>
                        <td>Gambar Tanda Tangan</td>
                    </tr>
                    <tr>
                        <td><img onclick="viewImage('${full.bg_depan_link}','Latar Depan')" src="${full.bg_depan_link}" alt="Latar Depan" style="max-width: 200px; height: 100%"></td>
                        <td><img onclick="viewImage('${full.bg_belakang_link}','Latar Belakang Nilai')" src="${full.bg_belakang_link}" alt="Latar Belakang Nilai" style="max-width: 200px; height: 100%"></td>
                        <td><img onclick="viewImage('${full.ttd_link}','Gambar Tanda Tangan')" src="${full.ttd_link}" alt="Gambar Tanda Tangan" style="max-width: 200px; height: 100%"></td>
                    </tr>
                </table>
                <table class="table table-striped table-hover ">
                    <tr> <td> <b>Data Lain</b> </td> </tr>
                    <tr>
                        <td>No Sertifikat</td>
                        <td>:</td>
                        <td>${full.no_sertifikat ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Diberikan Kepada(narasi)</td>
                        <td>:</td>
                        <td>${full.diberikan ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Tempat Sebelum Tanggal</td>
                        <td>:</td>
                        <td>${full.tempat ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Keterangan/Deskripsi</td>
                        <td>:</td>
                        <td>${full.keterangan ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Instansi</td>
                        <td>:</td>
                        <td>${full.instansi ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Pejabat ttd</td>
                        <td>:</td>
                        <td>${full.pejabat ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Jabatan Pejabat ttd</td>
                        <td>:</td>
                        <td>${full.jabatan ?? ''}</td>
                    </tr>
                    <tr>
                        <td>NIP Pejabat ttd</td>
                        <td>:</td>
                        <td>${full.nip ?? ''}</td>
                    </tr>
                </table>`;
    }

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
            url: "{{ route(l_prefix($hpu)) }}",
            data: function (d) {
                d['filter[latsar_id]'] = $('#filter_latsar_id').val();
                d['filter[angkatan]'] = $('#filter_angkatan').val();
                d['filter[status]'] = $('#filter_status').val();
            },
            complete: function (data) {
                data.responseJSON.data.forEach(e => {
                    const id = String(e.id);
                    if (dt_checkbox.get(id) == undefined) {
                        dt_checkbox.set(id, false);
                    }
                    checkBoxRefresh();
                });
            }
        },
        columns: [{
            data: 'id',
            name: 'id',
            orderable: false,
            render(data, type, full, meta) {
                return `<input type="checkbox" id="checkbox-${data}" data-id="${data}" class="form-check-input position-relative ms-1" class="checkbox-bulk" onclick="checkBoxSet(this)">`;
            },
        },
        {
            data: null,
            name: 'id',
            className: 'dt-control',
        },
        {
            data: 'latsar',
            name: 'latsar',
            className: 'dt-control',
        },
        {
            data: 'angkatan',
            name: 'angkatan',
            className: 'dt-control',
        },
        {
            data: 'nama',
            name: 'nama',
            className: 'dt-control',
        },
        {
            data: 'tanggal_str',
            name: 'tanggal',
            className: 'dt-control',
        },
        {
            data: 'status',
            name: 'status',
            render(data, type, full, meta) {
                return `<span class="text-nowrap"><i class="fas fa-circle me-1 text-${full.status_class}"></i> ${full.status_str}</span>`;
            },
            className: 'dt-control',
        },
        ...(can_peserta || can_modul || can_update || can_delete ? [{
            data: 'id',
            name: 'id',
            render(data, type, full, meta) {
                const btn_peserta = can_peserta ? `<a class="btn btn-rounded btn-secondary btn-sm me-1 mt-1" href="{{url(l_prefix_uri($hpu, min:1))}}/${full.slug}" data-toggle="tooltip" title="Daftar Penerima Sertifikat">
                        <i class="fas fa-users"></i></a>`: '';
                const btn_modul = can_modul ? `<a class="btn btn-rounded btn-warning btn-sm me-1 mt-1" href="{{url(l_prefix_uri($hpu, 'modul',1))}}/${full.slug}" data-toggle="tooltip" title="Daftar Modul Nilai Sertifikat">
                        <i class="fas fa-list"></i></a>`: '';
                const btn_publish = (can_update && full.status == 0) ? `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" data-toggle="tooltip" title="Publish Sertifikat" onClick="setStatusFunc('${data}', 1)">
                        <i class="fas fa-check"></i></i></button>` : '';
                const btn_simpan = (can_update && full.status == 1) ? `<button type="button" class="btn btn-rounded btn-success btn-sm me-1 mt-1" data-toggle="tooltip" title="Batal Publish Sertifikat" onClick="setStatusFunc('${data}', 0)">
                        <i class="fas fa-times"></i></button>` : '';
                const btn_update = can_update ? `<button type="button" class="btn btn-rounded btn-primary btn-sm me-1 mt-1" data-toggle="tooltip" title="Ubah Data" onClick="editFunc('${data}')">
                        <i class="fas fa-edit"></i></button>` : '';
                const btn_delete = can_delete ? `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" data-toggle="tooltip" title="Hapus Data" onClick="deleteFunc('${data}')">
                        <i class="fas fa-trash"></i></button>` : '';
                return btn_peserta + btn_modul + btn_simpan + btn_publish + btn_update + btn_delete;
            },
            orderable: false
        }] : []),
        ],
        language: { url: datatable_indonesia_language_url },
        order: [
            [5, 'asc'],
            [3, 'asc'],
            [2, 'asc'],
        ],
    });

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(1, {
            page: 'current'
        }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });

    table_html.on('click', 'td.dt-control', function () {
        var tr = $(this).closest('tr');
        var row = new_table.row(tr);

        if (row.child.isShown()) {
            row.child.hide();
            tr.removeClass('shown');
        } else {
            row.child(formatDetail(row.data())).show();
            tr.addClass('shown');
        }
    });

    $('#FilterForm').submit(function (e) {
        e.preventDefault();
        checkBoxBtnReset();
        var oTable = table_html.dataTable();
        oTable.fnDraw(false);
        refreshPageTitle();
    });


    // insertForm ===================================================================================
    $('#MainForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        const formData = new FormData(this);
        setBtnLoading('#btn-save', 'Simpan Perubahan');
        const route = ($('#id').val() == '') ?
            "{{ route(l_prefix($hpu,'insert')) }}" :
            "{{ route(l_prefix($hpu,'update')) }}";
        $.ajax({
            type: "POST",
            url: route,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                $("#modal-default").modal('hide');
                var oTable = table_html.dataTable();
                oTable.fnDraw(false);
                Swal.fire({ position: 'center', icon: 'success', title: 'Data saved successfully', showConfirmButton: false, timer: 1500 });
                isEdit = true;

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


function addFunc() {
    if (!isEdit) return false;
    $('#MainForm').trigger("reset");
    $('#modal-default-title').html("Tambah");
    $('#modal-default').modal('show');
    $('#id').val('');
    $('#tempat').val('Bandung');
    $('#bg_depan').attr('required', '');
    $('#bg_belakang').attr('required', '');
    $('#ttd').attr('required', '');
    render_tanggal('#tanggal');
    isEdit = false;
    return true;
}

function editFunc(id) {
    $.LoadingOverlay("show");
    $.ajax({
        type: "GET",
        url: `{{ route(l_prefix($hpu,'find')) }}`,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: { id },
        success: (data) => {
            isEdit = true;
            $('#modal-default-title').html("Ubah");
            $('#modal-default').modal('show');
            $('#id').val(data.id);
            $('#latsar_id').val(data.latsar_id);
            $('#angkatan').val(data.angkatan);
            $('#nama').val(data.nama);
            $('#tanggal').val(data.tanggal);
            $('#no_sertifikat').val(data.no_sertifikat);
            $('#diberikan').val(data.diberikan);
            $('#keterangan').val(data.keterangan);
            $('#instansi').val(data.instansi);
            $('#pejabat').val(data.pejabat);
            $('#jabatan').val(data.jabatan);
            $('#tempat').val(data.tempat);
            $('#nip').val(data.nip);
            $('#bg_depan').removeAttr('required');
            $('#bg_depan').val('');
            $('#bg_belakang').removeAttr('required');
            $('#bg_belakang').val('');
            $('#ttd').removeAttr('required');
            $('#ttd').val('');
            render_tanggal('#tanggal');
        },
        error: function (data) {
            Swal.fire({ position: 'center', icon: 'error', title: 'Something went wrong', showConfirmButton: false, timer: 1500 })
        },
        complete: function () {
            $.LoadingOverlay("hide");
        }
    });

}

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
                url: `{{ url(l_prefix_uri($hpu)) }}/${id}/delete`,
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
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
                    checkBoxBtnReset();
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


// Datatable Checkbox =================================================================================================
function checkBoxSet(element) {
    const id = element.dataset.id;
    const checked = element.checked;
    dt_checkbox.set(String(id), checked);
    checkBoxRefresh(id);
}

function checkBoxRefresh(except = 0) {
    let all = true;
    let btn_show = false;
    for (const [key, value] of dt_checkbox) {
        if (value == false) all = false;
        if (value) btn_show = true;
        if (key == except) continue;
        $(`#checkbox-${key}`).prop("checked", value);
    }
    $('#checkboxAll').prop("checked", all);
    checkBoxBtn(btn_show);
}

function checkBoxSetAll(element) {
    const checked = element.checked;
    let btn_show = false;
    for (const [key, value] of dt_checkbox) {
        $(`#checkbox-${key}`).prop("checked", checked);
        dt_checkbox.set(key, checked);
    }
    checkBoxBtn(checked);
}

function checkBoxBtn(show) {
    btn_checkbox_list.forEach(e => {
        const el = $(e);
        if (show && dt_checkbox.size > 0) {
            el.fadeIn();
        } else {
            el.fadeOut();
        }
    });
}

function checkBoxBtnReset() {
    dt_checkbox = new Map();
    checkBoxBtn(false);
}

// Datatable Checkbox Action ==========================================================================================
function checkBoxActionDelete() {
    const form = new FormData();
    let jml_data = 0;
    // preproces
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Are you sure?',
        text: `Are you sure you want to delete ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'delete_bulk')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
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
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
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


function setStatusFunc(id, status) {
    const form = new FormData();
    form.append('id', id);
    form.append('status', status);
    const text = status == 0 ? `Jika status sertifikat dipublish, maka peserta dapat melihat sertifikat ?` : 'Jika status sertifikat dipublish, maka peserta dapat melihat sertifikat ?';
    swal.fire({
        title: 'Apakah anda yakin?',
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'set_status')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data Berhasil disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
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

function viewImage(image, title) {
    $('#modal-image').modal('show');
    $('#modal-image-title').html(title);
    const ele = $('#modal-image-element');
    ele.attr('src', image);
    ele.attr('alt', title);
};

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
