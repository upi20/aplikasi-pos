const can_update = "{{ $can_update == 'true' ? 'true' : 'false' }}" === "true";
const can_delete = "{{ $can_delete == 'true' ? 'true' : 'false' }}" === "true";

const table_html = $('#tbl_main');
let isEdit = true;

let dt_checkbox = new Map();
const btn_checkbox_list = ['#btnCheckboxDelete'];

$(document).ready(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // DataTable
    const new_table = table_html.DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        responsive: false,
        scrollX: true,
        aAutoWidth: false,
        bAutoWidth: false,
        type: 'GET',
        ajax: {
            url: "{{ route(l_prefix($hpu)) }}",
            data: function (d) {
                d['filter[is_active]'] = $('#filter_is_active').val();
                d['filter[category_id]'] = $('#filter_category_id').val();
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
        columns: [
            {
                data: 'id', name: 'id', orderable: false,
                render(data, type, full, meta) {
                    return `<input type="checkbox" id="checkbox-${data}" data-id="${data}" class="form-check-input position-relative ms-1" onclick="checkBoxSet(this)">`;
                },
            },
            { data: null, name: null },
            { data: 'sku', name: 'sku' },
            { data: 'name', name: 'name' },
            { data: 'category_name', name: 'category_name' },
            { data: 'sell_price_fmt', name: 'sell_price' },
            { data: 'stock_on_hand_fmt', name: 'stock_on_hand' },
            {
                data: 'is_active', name: 'is_active',
                render(data, type, full) {
                    return `<span class="badge bg-${full.is_active_class}">${full.is_active_str}</span>`;
                }
            },
            ...(can_update || can_delete ? [{
                data: 'id', name: 'id', orderable: false,
                render(data, type, full, meta) {
                    const btn_update = can_update ? `<button type="button" class="btn btn-rounded btn-primary btn-sm me-1 mt-1" data-toggle="tooltip" title="Ubah Data" onClick="editFunc('${data}')"><i class="fas fa-edit"></i></button>` : '';
                    const btn_delete = can_delete ? `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1 mt-1" data-toggle="tooltip" title="Hapus Data" onClick="deleteFunc('${data}')"><i class="fas fa-trash"></i></button>` : '';
                    return btn_update + btn_delete;
                },
            }] : []),
        ],
        order: [[3, 'asc']],
        language: { url: datatable_indonesia_language_url }
    });

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(1, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });

    $('#FilterForm').submit(function (e) {
        e.preventDefault();
        checkBoxBtnReset();
        var oTable = table_html.dataTable();
        oTable.fnDraw(false);
    });

    // Form submit
    $('#MainForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        var formData = new FormData(this);
        setBtnLoading('#btn-save', 'Simpan Perubahan');
        const route = ($('#id').val() == '') ?
            "{{ route(l_prefix($hpu, 'insert')) }}" :
            "{{ route(l_prefix($hpu, 'update')) }}";
        $.ajax({
            type: "POST", url: route,
            data: formData, cache: false, contentType: false, processData: false,
            success: (data) => {
                $("#modal-default").modal('hide');
                var oTable = table_html.dataTable(); oTable.fnDraw(false);
                Swal.fire({ position: 'center', icon: 'success', title: 'Data berhasil disimpan', showConfirmButton: false, timer: 1500 });
                isEdit = true;
            },
            error: function (data) {
                const res = data.responseJSON ?? {};
                errorAfterInput = [];
                for (const property in res.errors) {
                    errorAfterInput.push(property);
                    setErrorAfterInput(res.errors[property], `#${property}`);
                }
                Swal.fire({ position: 'center', icon: 'error', title: res.message ?? 'Something went wrong', showConfirmButton: false, timer: 1500 });
            },
            complete: function () {
                setBtnLoading('#btn-save', '<li class="fas fa-save mr-1"></li> Simpan Perubahan', false);
            }
        });
    });
});

function addFunc() {
    if (!isEdit) return false;
    $('#MainForm').trigger("reset");
    $('#modal-default-title').html("Tambah Produk");
    $('#modal-default').modal('show');
    $('#id').val('');
    $('#is_active').prop('checked', true);
    $('#unit').val('pcs');
    $('#stock_initial_group').show();
    resetErrorAfterInput();
    isEdit = false;
    return true;
}

function editFunc(id) {
    $.LoadingOverlay("show");
    $.ajax({
        type: "GET", url: `{{ route(l_prefix($hpu, 'find')) }}`,
        data: { id },
        success: (data) => {
            isEdit = true;
            $('#modal-default-title').html("Ubah Produk");
            $('#modal-default').modal('show');
            $('#id').val(data.id);
            $('#sku').val(data.sku);
            $('#name').val(data.name);
            $('#category_id').val(data.category_id ?? '');
            $('#unit').val(data.unit);
            $('#sell_price').val(data.sell_price);
            $('#cost_price').val(data.cost_price);
            $('#description').val(data.description);
            $('#is_active').prop('checked', data.is_active == 1);
            // Sembunyikan stok awal saat edit (stok tidak boleh diubah via form ini)
            $('#stock_initial_group').hide();
            $('#stock_initial').val('');
        },
        error: function (data) {
            Swal.fire({ position: 'center', icon: 'error', title: 'Something went wrong', showConfirmButton: false, timer: 1500 });
        },
        complete: function () { $.LoadingOverlay("hide"); }
    });
}

function deleteFunc(id) {
    swal.fire({
        title: 'Yakin hapus?', text: "Data yang dihapus tidak bisa dikembalikan",
        icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ url(l_prefix_uri($hpu)) }}/${id}/delete`,
                type: 'GET', dataType: 'json',
                beforeSend: function () { swal.fire({ title: 'Mohon tunggu...', text: 'Sedang memproses', onOpen: function () { Swal.showLoading() } }); },
                success: function (data) {
                    Swal.fire({ position: 'center', icon: 'success', title: 'Data berhasil dihapus', showConfirmButton: false, timer: 1500 });
                    var oTable = table_html.dataTable(); oTable.fnDraw(false); checkBoxRefresh();
                },
                complete: function () { swal.hideLoading(); },
                error: function (jqXHR) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true });
                }
            });
        }
    });
}

// Checkbox functions
function checkBoxSet(element) {
    const id = element.dataset.id;
    dt_checkbox.set(String(id), element.checked);
    checkBoxRefresh(id);
}

function checkBoxRefresh(except = 0) {
    let all = true, btn_show = false;
    for (const [key, value] of dt_checkbox) {
        if (!value) all = false;
        if (value) btn_show = true;
        if (key == except) continue;
        $(`#checkbox-${key}`).prop("checked", value);
    }
    $('#checkboxAll').prop("checked", all);
    checkBoxBtn(btn_show);
}

function checkBoxSetAll(element) {
    const checked = element.checked;
    for (const [key, value] of dt_checkbox) {
        $(`#checkbox-${key}`).prop("checked", checked);
        dt_checkbox.set(key, checked);
    }
    checkBoxBtn(checked);
}

function checkBoxBtn(show) {
    btn_checkbox_list.forEach(e => {
        const el = $(e);
        if (show && dt_checkbox.size > 0) el.fadeIn(); else el.fadeOut();
    });
}

function checkBoxBtnReset() {
    dt_checkbox = new Map();
    checkBoxBtn(false);
}

function checkBoxActionDelete() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (!value) continue;
        form.append('ids[]', key);
        jml_data++;
    }
    swal.fire({
        title: 'Yakin hapus?', text: `Hapus ${jml_data} data yang dipilih?`,
        icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'delete_bulk')) }}`,
                type: 'POST', data: form, cache: false, contentType: false, processData: false,
                beforeSend: function () { swal.fire({ title: 'Mohon tunggu...', text: 'Sedang memproses', onOpen: function () { Swal.showLoading() } }); },
                success: function (data) {
                    Swal.fire({ position: 'center', icon: 'success', title: 'Data berhasil dihapus', showConfirmButton: false, timer: 1500 });
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable(); oTable.fnDraw(false);
                },
                complete: function () { swal.hideLoading(); },
                error: function (jqXHR) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true });
                }
            });
        }
    });
}
