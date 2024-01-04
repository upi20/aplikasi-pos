const can_update = "{{ $can_update == 'true' ? 'true' : 'false' }}" === "true";
const can_delete = "{{ $can_delete == 'true' ? 'true' : 'false' }}" === "true";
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
                    <tr> <td> <b>Data Lain</b> </td> </tr>
                    <tr>
                        <td>Lampiran</td>
                        <td>:</td>
                        <td>${full.lampiran ? `<a href="${full.lampiran_link}">Download</a>` : 'Tidak ada'}</td>
                    </tr>
                    <tr>
                        <td>Nilai Pengumpulan</td>
                        <td>:</td>
                        <td>${full.nilai_pertama ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Kode</td>
                        <td>:</td>
                        <td>${full.kode ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Nilai Khusus</td>
                        <td>:</td>
                        <td>${full.nilai_khusus_str ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Nilai Khusus Nama</td>
                        <td>:</td>
                        <td>${full.nilai_khusus_title ?? ''}</td>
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
                d['filter[dibuka]'] = $('#filter_dibuka').val();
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
            className: 'dt-control'
        },
        {
            data: 'latsar',
            name: 'latsar',
            className: 'dt-control'
        },
        {
            data: 'angkatan',
            name: 'angkatan',
            className: 'dt-control'
        },
        {
            data: 'nama',
            name: 'nama',
            className: 'dt-control'
        },
        {
            data: 'tanggal_str',
            name: 'tanggal',
            className: 'dt-control'
        },
        {
            data: 'dibuka',
            name: 'dibuka',
            render(data, type, full, meta) {
                return `<span class="text-nowrap"><i class="fas fa-circle me-1 text-${full.dibuka_class}"></i> ${full.dibuka_str}</span>`;
            },
            className: 'dt-control'
        },
        {
            data: 'id',
            name: 'id',
            render(data, type, full, meta) {
                const btn_peserta = `<a class="btn btn-rounded btn-secondary btn-sm me-1 mt-1" href="{{url(l_prefix_uri($hpu,'penilaian/peserta', min:1))}}/${full.slug}" data-toggle="tooltip" title="Daftar Peserta">
                    <i class="fas fa-users"></i></a>`;

                const btn_buka = (can_update && full.dibuka == 0) ? `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" data-toggle="tooltip" title="Buka Tugas" onClick="setStatusFunc('${data}', 1)">
                    <i class="fas fa-check"></i></i></button>` : '';
                const btn_tutup = (can_update && full.dibuka == 1) ? `<button type="button" class="btn btn-rounded btn-success btn-sm me-1 mt-1" data-toggle="tooltip" title="Tutup Tugas" onClick="setStatusFunc('${data}', 0)">
                    <i class="fas fa-times"></i></button>` : '';

                const btn_update = can_update ? `<a href="{{url(l_prefix_uri($hpu, 'tambah'))}}/${full.slug}" class="btn btn-rounded btn-primary btn-sm me-1 mt-1" data-toggle="tooltip" title="Ubah Data">
                        <i class="fas fa-edit"></i></a>` : '';
                const btn_delete = can_delete ? `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" data-toggle="tooltip" title="Hapus Data" onClick="deleteFunc('${data}')">
                        <i class="fas fa-trash"></i></button>` : '';
                return btn_peserta + btn_buka + btn_tutup + btn_update + btn_delete;
            },
            orderable: false
        },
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
});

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
                    checkBoxRefresh();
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

function setStatusFunc(id, dibuka) {
    const form = new FormData();
    form.append('id', id);
    form.append('dibuka', dibuka);
    const text = dibuka == 0 ? `Jika tugas dibuka, maka peserta dapat mengerjakan tugas ?` : 'Jika tugas ditutup, maka peserta tidak dapat mengerjakan tugas ?';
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
