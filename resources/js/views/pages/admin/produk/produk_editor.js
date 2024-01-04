const isEdit = "{{ $isEdit == 'true' ? 'true' : 'false' }}" === "true";
let isEditFoto = true;
let isEditMarketplace = true;
const table_html_foto = $('#tbl_foto');
const table_html_marketplace = $('#tbl_marketplace');
$(document).ready(function () {
    $('#produk_tampilkan_harga').change(function () {
        const harga = $('#row-harga');
        if (this.value == 1) harga.fadeIn();
        else harga.fadeOut();
    });

    $('.select2').select2();
    $('#marketplace_jenis_id').select2({
        dropdownParent: $('#modal-marketplace'),
    });

    tinymce.init({
        selector: '.tinymce',
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount code',
        toolbar: 'undo redo | fontsize bold italic underline strikethrough align lineheight | link image media table | addcomment showcomments | spellcheckdialog a11ycheck | checklist numlist bullist indent outdent | emoticons charmap | blocks fontfamily removeformat',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        mergetags_list: [{
            value: 'First.Name',
            title: 'First Name'
        },
        {
            value: 'Email',
            title: 'Email'
        },
        ],
        height: 600,
        image_class_list: [{
            title: 'none',
            value: ''
        },
        {
            title: 'Margin Right 1',
            value: 'me-1'
        },
        {
            title: 'Margin Right 2',
            value: 'me-2'
        },
        {
            title: 'Margin Right 3',
            value: 'me-3'
        },
        {
            title: 'Margin Right 4',
            value: 'me-4'
        },
        ],
        images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', "{{ route('image_to_base64') }}");
            xhr.setRequestHeader("X-CSRF-TOKEN", $('meta[name="csrf-token"]').attr('content'));
            xhr.upload.onprogress = (e) => {
                progress(e.loaded / e.total * 100);
            };
            xhr.onload = () => {
                if (xhr.status === 403) {
                    reject({ message: 'HTTP Error: ' + xhr.status, remove: true });
                    return;
                }

                if (xhr.status < 200 || xhr.status >= 300) {
                    reject('HTTP Error: ' + xhr.status);
                    return;
                }

                const json = JSON.parse(xhr.responseText);

                if (!json || typeof json.base64 != 'string') {
                    reject('Invalid JSON: ' + xhr.responseText);
                    return;
                }

                resolve(json.base64);
            };

            xhr.onerror = () => {
                reject('Image upload failed due to a XHR Transport error. Code: ' + xhr.status);
            };

            const formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());

            xhr.send(formData);
        }),
        relative_urls: false,
        skin: document.querySelector('html').classList.contains('dark-theme') ? "oxide-dark" : "oxide",
        content_css: document.querySelector('html').classList.contains('dark-theme') ? "dark" : "default",
    });


    // Datatable
    const table_foto = table_html_foto.DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        // responsive: false,
        scrollX: true,
        aAutoWidth: false,
        bAutoWidth: false,
        type: 'GET',
        ajax: {
            url: "{{ route(l_prefix($hpu,'foto', $prefix_count)) }}",
            data: function (d) {
                d['filter[produk_id]'] = '{{ $produk->id }}';
            }
        },
        columns: [{
            data: 'urutan',
            name: 'urutan',
        },
        {
            data: 'foto_link',
            name: 'foto_link',
            render(data, type, full, meta) {
                return data ? `
                            <img class="table-foto" src="${data}" alt="${full.nama}" onclick="viewImage('${data}', 'Foto icon ${full.nama}')">
                            ` : '';
            },
            orderable: false
        },
        {
            data: 'nama',
            name: 'nama',
        }, {
            data: 'id',
            name: 'id',
            render(data, type, full, meta) {
                const btn_update = `<button type="button" class="btn btn-rounded btn-primary btn-sm me-1" data-toggle="tooltip" title="Ubah Data" onClick="foto_edit('${data}')">
                                <i class="fas fa-edit"></i> </button>`;
                const btn_delete = `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1" data-toggle="tooltip" title="Hapus Data" onClick="foto_delete('${data}')">
                                <i class="fas fa-trash"></i> </button>`;
                return btn_update + btn_delete;
            },
            orderable: false,
            className: 'text-nowrap'
        },
        ],
        order: [
            [0, 'asc']
        ],
        language: { url: datatable_indonesia_language_url }
    });

    const table_marketplace = table_html_marketplace.DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        // responsive: false,
        scrollX: true,
        aAutoWidth: false,
        bAutoWidth: false,
        type: 'GET',
        ajax: {
            url: "{{ route(l_prefix($hpu,'prod_mt', $prefix_count)) }}",
            data: function (d) {
                d['filter[produk_id]'] = '{{ $produk->id }}';
            }
        },
        columns: [{
            data: null,
            name: 'id',
            orderable: false,
        },
        {
            data: 'jenis_nama',
            name: 'jenis_nama',
        },
        {
            data: 'link',
            name: 'link',
            render(data, type, full, meta) {
                let jenis = full.jenis_link_produk == null ? full.jenis_link : full
                    .jenis_link_produk;
                let link = data == null ? (jenis) : data;
                return `<a target="_blank" href="${link}">Lihat</a>`;
            },
            orderable: false
        },
        {
            data: 'id',
            name: 'id',
            render(data, type, full, meta) {
                const btn_update = `<button type="button" class="btn btn-rounded btn-primary btn-sm me-1" data-toggle="tooltip" title="Ubah Data" onClick="marketplace_edit('${data}')">
                                <i class="fas fa-edit"></i> </button>`;
                const btn_delete = `<button type="button" class="btn btn-rounded btn-danger btn-sm me-1" data-toggle="tooltip" title="Hapus Data" onClick="marketplace_delete('${data}')">
                                <i class="fas fa-trash"></i> </button>`;
                return btn_update + btn_delete;
            },
            orderable: false,
            className: 'text-nowrap'
        },
        ],
        order: [
            [1, 'asc']
        ],
        language: { url: datatable_indonesia_language_url }
    });

    table_marketplace.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html_marketplace.DataTable().page.info();
        table_marketplace.column(0, {
            page: 'current'
        }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });

    // Main form
    $('#MainForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        var formData = new FormData(this);
        setBtnLoading('button[form=MainForm]', 'Simpan');
        $.ajax({
            type: "POST",
            url: '{{ $route_save }}',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                Swal.fire({ position: 'center', icon: 'success', title: 'Data saved successfully', showConfirmButton: false, timer: 1500 });
                if (isEdit) {
                    window.location.reload();
                } else {
                    window.location.href =
                        `{{ route(l_prefix($hpu,'update', $prefix_count), $produk->id) }}`;
                }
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
                setBtnLoading('button[form=MainForm]',
                    '<li class="fas fa-save mr-1"></li> Simpan',
                    false);
            },
            complete: function () {
                setBtnLoading('button[form=MainForm]',
                    '<li class="fas fa-save mr-1"></li> Simpan',
                    false);
            }
        });
    });

    // Foto form
    $('#FotoForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        var formData = new FormData(this);
        setBtnLoading('button[form=FotoForm]', 'Simpan');
        const route = ($('#foto_id').val() == '') ?
            "{{ route(l_prefix($hpu,'foto.insert', $prefix_count)) }}" :
            "{{ route(l_prefix($hpu,'foto.update', $prefix_count)) }}";
        $.ajax({
            type: "POST",
            url: route,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                $("#modal-foto").modal('hide');
                var oTable = table_html_foto.dataTable();
                oTable.fnDraw(false);
                Swal.fire({ position: 'center', icon: 'success', title: 'Data saved successfully', showConfirmButton: false, timer: 1500 });
                isEditFoto = true;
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
                setBtnLoading('button[form=FotoForm]',
                    '<li class="fas fa-save mr-1"></li> Simpan Perubahan',
                    false);
            },
            complete: function () {
                setBtnLoading('button[form=FotoForm]',
                    '<li class="fas fa-save mr-1"></li> Simpan Perubahan',
                    false);
            }
        });
    });

    // Marketplace form
    $('#MarketplaceForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        var formData = new FormData(this);
        setBtnLoading('button[form=MarketplaceForm]', 'Simpan');
        const route = ($('#marketplace_id').val() == '') ?
            "{{ route(l_prefix($hpu,'prod_mt.insert', $prefix_count)) }}" :
            "{{ route(l_prefix($hpu,'prod_mt.update', $prefix_count)) }}";
        $.ajax({
            type: "POST",
            url: route,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                $("#modal-marketplace").modal('hide');
                var oTable = table_html_marketplace.dataTable();
                oTable.fnDraw(false);
                Swal.fire({ position: 'center', icon: 'success', title: 'Data saved successfully', showConfirmButton: false, timer: 1500 });
                isEditMarketplace = true;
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
                setBtnLoading('button[form=MarketplaceForm]',
                    '<li class="fas fa-save mr-1"></li> Simpan Perubahan',
                    false);
            },
            complete: function () {
                setBtnLoading('button[form=MarketplaceForm]',
                    '<li class="fas fa-save mr-1"></li> Simpan Perubahan',
                    false);
            }
        });
    });
});

// foto
function foto_insert() {
    if (!isEditFoto) return false;
    $('#FotoForm').trigger("reset");
    $('#modal-foto-title').html("Tambah Foto Produk");
    $('#modal-foto').modal('show');
    $('#foto_id').val('');
    $('#foto_foto').val('');
    $('#lihat-foto_foto').hide();
    $('#foto_foto').attr('required', '');
    resetErrorAfterInput();
    isEditFoto = false;
    return true;
}

function foto_edit(id) {
    $.LoadingOverlay("show");
    $.ajax({
        type: "GET",
        url: `{{ route(l_prefix($hpu,'foto.find', $prefix_count)) }}`,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: { id },
        success: (data) => {
            isEditFoto = true;
            $('#modal-foto-title').html("Ubah Foto Produk");
            $('#modal-foto').modal('show');
            $('#foto_id').val(data.id);
            $('#foto_nama').val(data.nama);
            $('#foto_urutan').val(data.urutan);
            $('#lihat-foto').fadeIn();
            $('#lihat-foto')
                .attr('onclick', `viewImage('${data.foto_link}', 'Foto Icon ${data.nama}')`);
            $('#foto').removeAttr('required');
            $('#foto').val('');
        },
        error: function (data) {
            Swal.fire({ position: 'center', icon: 'error', title: 'Something went wrong', showConfirmButton: false, timer: 1500 })
        },
        complete: function () {
            $.LoadingOverlay("hide");
        }
    });

}

function foto_delete(id) {
    swal.fire({
        title: 'Are you sure?',
        text: "Are you sure you want to proceed ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ url(l_prefix_uri($hpu,'foto', $prefix_count)) }}/${id}/delete`,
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
                        title: 'Data berhasil dihapus',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    var oTable = table_html_foto.dataTable();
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

// marketplace
function marketplace_insert() {
    if (!isEditMarketplace) return false;
    $('#MarketplaceForm').trigger("reset");
    $('#modal-marketplace-title').html("Tambah Marketplace Produk");
    $('#modal-marketplace').modal('show');
    $('#marketplace_id').val('');
    $('#marketplace_jenis_id').val('').trigger('change');
    resetErrorAfterInput();
    isEditMarketplace = false;
    return true;
}

function marketplace_edit(id) {
    $.LoadingOverlay("show");
    $.ajax({
        type: "GET",
        url: `{{ route(l_prefix($hpu,'prod_mt.find', $prefix_count)) }}`,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: { id },
        success: (data) => {
            isEditMarketplace = true;
            $('#modal-marketplace-title').html("Ubah Marketplace Produk");
            $('#modal-marketplace').modal('show');
            $('#marketplace_id').val(data.id);
            $('#marketplace_link').val(data.link);
            $('#marketplace_jenis_id').val(data.jenis_id).trigger('change');
        },
        error: function (data) {
            Swal.fire({ position: 'center', icon: 'error', title: 'Something went wrong', showConfirmButton: false, timer: 1500 })
        },
        complete: function () {
            $.LoadingOverlay("hide");
        }
    });

}

function marketplace_delete(id) {
    swal.fire({
        title: 'Are you sure?',
        text: "Are you sure you want to proceed ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ url(l_prefix_uri($hpu,'prod_mt', $prefix_count)) }}/${id}/delete`,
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
                        title: 'Data berhasil dihapus',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    var oTable = table_html_marketplace.dataTable();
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
