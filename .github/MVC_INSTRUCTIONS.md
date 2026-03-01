# MVC Instructions — Sipora v12

## Tech Stack

- **Backend**: Laravel 10, PHP 8.1+, MySQL
- **Frontend Admin**: Bootstrap 5, jQuery, jQuery DataTables (server-side), Select2, SweetAlert2, TinyMCE, LoadingOverlay
- **Permission**: Spatie Laravel Permission (role & permission based)
- **Datatable**: Yajra DataTables (server-side processing)

---

## Struktur Folder

```
app/
├── Http/Controllers/Admin/         # Controller per modul
├── Models/                         # Eloquent Model + datatable query
├── Traits/                         # Reusable trait (HasDatatableQuery, dll)
├── Helpers/                        # Global helper functions
│   ├── helper.php                  # h_prefix, adminBreadcumb, resource_loader, dll
│   └── user_access.php             # auth_can, is_admin, dll
├── Services/
├── Rules/
├── Mail/
└── Jobs/

resources/
├── views/
│   ├── layouts/admin/master.blade.php   # Layout utama admin
│   └── pages/admin/{modul}/             # View per modul
└── js/views/pages/admin/{modul}/        # JS per view (di-serve via LoaderController)

routes/
├── web.php                         # Route publik & auth
├── web_admin.php                   # Route admin
├── web_koordinator.php             # Route koordinator
├── web_kurator.php                 # Route kurator
├── web_peserta.php                 # Route peserta
├── web_verifikator.php             # Route verifikator
└── web_{role}.php                  # Route per role lainnya
```

---

## 1. Route

File: `routes/web_{role}.php`

Pattern: prefix nested, permission middleware dari route name.

```php
// routes/web_admin.php
$name = 'admin';

$prefix = 'latsar';
Route::prefix($prefix)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.latsar

    Route::controller(LatsarController::class)->group(function () use ($name) {
        Route::get('/', 'index')->name($name)->middleware("permission:$name");
        Route::get('/find', 'find')->name("$name.find")->middleware("permission:$name.update");
        Route::post('/', 'insert')->name("$name.insert")->middleware("permission:$name.insert");
        Route::post('/update', 'update')->name("$name.update")->middleware("permission:$name.update");
        Route::post('/delete', 'delete_bulk')->name("$name.delete_bulk")->middleware("permission:$name.delete");
        Route::get('/{model}/delete', 'delete')->name("$name.delete")->middleware("permission:$name.delete");
    });
});
```

**Konvensi route name:** `{role}.{modul}.{aksi}` → `admin.latsar.insert`

**Konvensi permission:** sama dengan route name.

---

## 2. Controller

File: `app/Http/Controllers/Admin/{Modul}/{Modul}Controller.php`

Method standar: `index`, `insert`, `update`, `delete`, `delete_bulk`, `find`.

```php
<?php

namespace App\Http\Controllers\Admin\Latsar;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Latsar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class LatsarController extends Controller
{
    private $validate_model = [
        'nama' => ['required', 'string'],
        'kode' => ['required', 'string', 'unique:' . Latsar::tableName],
        'angkatan_sekarang' => ['required', 'integer'],
        'dibuka' => ['required', 'integer'],
    ];

    private $image_folder = Latsar::image_folder;

    // INDEX — tampilkan halaman + handle ajax datatable
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Latsar::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.latsar.latsar');
        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    // INSERT
    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);
            $model = new Latsar();
            // handle foto upload
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
                $model->foto = $foto;
            }
            $model->nama = $request->nama;
            $model->kode = $request->kode;
            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    // UPDATE
    public function update(Request $request): mixed
    {
        try {
            $model = Latsar::findOrFail($request->id);
            $this->validate_model['kode'] = ['required', 'string', 'unique:' . Latsar::tableName . ',kode,' . $model->id];
            $request->validate(array_merge(['id' => ['required', 'int']], $this->validate_model));
            $model->nama = $request->nama;
            $model->kode = $request->kode;
            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    // DELETE
    public function delete(Latsar $model): mixed
    {
        try {
            $model->delete();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    // DELETE BULK (dari checkbox datatable)
    public function delete_bulk(Request $request): mixed
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $return = $this->delete(Latsar::find($id));
                if ($return->getStatusCode() != 200) {
                    return response()->json($return->original, $return->getStatusCode());
                }
            }
            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    // FIND (untuk edit)
    public function find(Request $request)
    {
        return Latsar::findOrFail($request->id);
    }
}
```

---

## 3. Model

File: `app/Models/{Modul}/{Modul}.php`

Setiap model punya konstanta & method datatable.

```php
<?php

namespace App\Models\Latsar;

use App\Traits\HasDatatableQuery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Latsar extends Model
{
    use HasDatatableQuery;

    protected $fillable = ['kode', 'nama', 'foto', 'angkatan_sekarang', 'dibuka'];

    protected $primaryKey = 'id';
    protected $table = 'latsar';
    const tableName = 'latsar';                      // untuk raw query
    const image_folder = '/upload/latsar';            // folder upload
    const image_default = 'upload/latsar/default.png'; // default image

    public static function datatable(Request $request): mixed
    {
        $table = static::tableName;
        $base_url = url(str_replace('./', '', static::image_folder)) . '/';
        $default = url(static::image_default);

        $dt = static::dtBuilder($table);

        // Kolom tanggal
        $dt->addDateColumn('created_at', '%d-%b-%Y', 'created');
        $dt->addDateColumn('created_at', '%W, %d %M %Y %H:%i:%s', 'created_str');
        $dt->addDateColumn('updated_at', '%d-%b-%Y', 'updated');
        $dt->addDateColumn('updated_at', '%W, %d %M %Y %H:%i:%s', 'updated_str');

        // Kolom file
        $dt->addFileColumn('foto_link', $base_url, "$table.foto", $default);

        // Kolom boolean custom (3 value: bukan addBoolColumn karena bukan 0/1)
        $dt->addRawColumn('dibuka_str', "(if($table.dibuka = 1, 'Dibuka', if($table.dibuka = 2, 'Diumukan', 'Ditutup')))");
        $dt->addRawColumn('dibuka_class', "(if($table.dibuka = 1, 'success', if($table.dibuka = 2, 'primary', 'danger')))");

        // Build select
        $model = $dt->buildSelect();

        // Filter
        $dt->applyExactFilters($model, $request, ['dibuka']);

        return $dt->buildDatatable($model);
    }
}
```

### HasDatatableQuery Trait API

File: `app/Traits/HasDatatableQuery.php`

| Method | Fungsi |
|---|---|
| `dtBuilder($table)` | Inisialisasi builder |
| `addDateColumn($col, $format, $alias)` | `DATE_FORMAT(table.col, format) as alias` |
| `addBoolColumn($col, $true, $false, $trueClass, $falseClass)` | Buat `{col}_str` + `{col}_class` sekaligus |
| `addFileColumn($alias, $baseUrl, $src, $default)` | `IFNULL(CONCAT(...), default)` |
| `addConcatColumn($alias, $prefix, $col)` | `CONCAT(prefix, col)` tanpa default |
| `addAliasColumn($alias, $expr)` | Kolom dari join table |
| `addRawColumn($alias, $expr)` | Raw SQL expression |
| `applyRangeFilter($model, $req, $col)` | Filter `{col}_dari` & `{col}_sampai` |
| `applyExactFilters($model, $req, [...])` | Exact match dengan parameter binding |
| `applyNullFilter($model, $req, $col, $filterParam)` | NULL / NOT NULL filter |
| `buildSelect()` | Return Eloquent Builder dengan select |
| `buildDatatable($model)` | Build Yajra Datatable + global search |

---

## 4. View (Blade)

File: `resources/views/pages/admin/{modul}/{modul}.blade.php`

Layout: `@extends('layouts.admin.master')`

### Struktur Standar

```blade
@extends('layouts.admin.master')

@section('content')
    @php
        $can_insert = auth_can(h_prefix('insert'));
        $can_update = auth_can(h_prefix('update'));
        $can_delete = auth_can(h_prefix('delete'));
    @endphp

    {{-- Card utama dengan tabel --}}
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <h6 class="mt-2">Tabel {{ $page_attr['title'] }}</h6>
                <div>
                    @if ($can_delete)
                        <button type="button" class="btn btn-rounded btn-danger btn-sm me-1"
                            id="btnCheckboxDelete" style="display: none" onclick="checkBoxActionDelete()">
                            <i class="fas fa-trash"></i> Hapus Data</button>
                    @endif
                    @if ($can_insert)
                        <button type="button" class="btn btn-rounded btn-primary btn-sm"
                            data-bs-toggle="modal" href="#modal-default" onclick="addFunc()">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    @endif
                </div>
            </div>
            <hr class="mt-1 mb-0" />

            {{-- Filter (accordion) --}}
            <div class="accordion accordion-flush" id="accordionOption">
                <div class="accordion-item">
                    <h6 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#filterData">
                            Filter Data
                        </button>
                    </h6>
                    <div id="filterData" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            <form action="javascript:void(0)" id="FilterForm">
                                {{-- filter fields disini --}}
                            </form>
                            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2">
                                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel --}}
            <table class="table table-striped table-hover w-100" id="tbl_main">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="checkboxAll" onclick="checkBoxSetAll(this)" class="form-check-input position-relative ms-1"></th>
                        <th>No</th>
                        {{-- kolom data --}}
                        {!! $can_delete || $can_update ? '<th>Aksi</th>' : '' !!}
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- Modal form insert/update --}}
    <div class="modal fade" id="modal-default">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-default-title"></h6>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="MainForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" id="id" name="id">
                        {{-- form fields --}}
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="btn-save" form="MainForm">
                        <li class="fas fa-save mr-1"></li> Simpan Perubahan
                    </button>
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="{{ asset_admin('plugins/datatable/css/dataTables.bootstrap5.min.css') }}" />
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'can_update' => $can_update ? 'true' : 'false',
                'can_delete' => $can_delete ? 'true' : 'false',
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
```

---

## 5. JavaScript

File: `resources/js/views/pages/admin/{modul}/{modul}.js`

JS di-serve via `LoaderController` → Blade::render → minify. Bisa pakai syntax `{{ }}` untuk inject variable dari `resource_loader params`.

### Global Functions (dari `admin.js`)

Sudah tersedia di semua halaman admin:

| Function | Fungsi |
|---|---|
| `setBtnLoading(selector, text, status)` | Loading state pada button |
| `setErrorAfterInput(error, element)` | Tampilkan error validasi di bawah input |
| `resetErrorAfterInput()` | Reset semua error validasi |
| `tooltip_refresh()` | Refresh tooltip setelah datatable redraw |
| `datatable_indonesia_language_url` | URL bahasa Indonesia untuk DataTables |

### Struktur Standar JS

```javascript
const can_update = "{{ $can_update == 'true' ? 'true' : 'false' }}" === "true";
const can_delete = "{{ $can_delete == 'true' ? 'true' : 'false' }}" === "true";
let isEdit = true;
const table_html = $('#tbl_main');
let dt_checkbox = new Map();
const btn_checkbox_list = ['#btnCheckboxDelete'];

$(document).ready(function () {
    // DataTable =============================
    const new_table = table_html.DataTable({
        searchDelay: 1500,
        processing: true,
        serverSide: true,
        scrollX: true,
        pageLength: 100,
        ajax: {
            url: "{{ route(l_prefix($hpu)) }}",
            data: function (d) {
                // kirim filter ke server
                d['filter[dibuka]'] = $('#filter_dibuka').val();
            },
            complete: function (data) {
                // refresh checkbox state
                data.responseJSON.data.forEach(e => {
                    const id = String(e.id);
                    if (dt_checkbox.get(id) == undefined) dt_checkbox.set(id, false);
                    checkBoxRefresh();
                });
            }
        },
        columns: [
            // checkbox
            { data: 'id', orderable: false, render(data) {
                return `<input type="checkbox" id="checkbox-${data}" data-id="${data}" class="form-check-input position-relative ms-1" onclick="checkBoxSet(this)">`;
            }},
            // nomor urut
            { data: null, name: 'id' },
            // kolom data
            { data: 'nama', name: 'nama' },
            // kolom dengan render custom
            { data: 'dibuka', name: 'dibuka', render(data, type, full) {
                return `<i class="fas fa-circle text-${full.dibuka_class}"></i> ${full.dibuka_str}`;
            }},
            // kolom aksi
            ...(can_update || can_delete ? [{
                data: 'id', orderable: false,
                render(data) {
                    const btn_update = can_update ? `<button class="btn btn-rounded btn-primary btn-sm me-1" onClick="editFunc('${data}')"><i class="fas fa-edit"></i></button>` : '';
                    const btn_delete = can_delete ? `<button class="btn btn-rounded btn-danger btn-sm me-1" onClick="deleteFunc('${data}')"><i class="fas fa-trash"></i></button>` : '';
                    return btn_update + btn_delete;
                },
            }] : []),
        ],
        language: { url: datatable_indonesia_language_url },
        order: [[3, 'asc']],
    });

    // Nomor urut
    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(1, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });

    // Filter submit
    $('#FilterForm').submit(function (e) {
        e.preventDefault();
        checkBoxBtnReset();
        table_html.dataTable().fnDraw(false);
    });

    // Form submit (insert/update)
    $('#MainForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        const formData = new FormData(this);
        setBtnLoading('#btn-save', 'Simpan Perubahan');
        const route = ($('#id').val() == '')
            ? "{{ route(l_prefix($hpu, 'insert')) }}"
            : "{{ route(l_prefix($hpu, 'update')) }}";
        $.ajax({
            type: "POST",
            url: route,
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                $("#modal-default").modal('hide');
                table_html.dataTable().fnDraw(false);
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
                Swal.fire({ position: 'center', icon: 'error', title: res.message ?? 'Something went wrong', showConfirmButton: false, timer: 1500 });
            },
            complete: function () {
                setBtnLoading('#btn-save', '<li class="fas fa-save mr-1"></li> Simpan Perubahan', false);
            }
        });
    });
});

// ADD — reset form & buka modal
function addFunc() {
    if (!isEdit) return false;
    $('#MainForm').trigger("reset");
    $('#modal-default-title').html("Tambah");
    $('#modal-default').modal('show');
    $('#id').val('');
    resetErrorAfterInput();
    isEdit = false;
}

// EDIT — fetch data & isi form
function editFunc(id) {
    $.LoadingOverlay("show");
    $.ajax({
        type: "GET",
        url: `{{ route(l_prefix($hpu, 'find')) }}`,
        data: { id },
        success: (data) => {
            isEdit = true;
            $('#modal-default-title').html("Ubah");
            $('#modal-default').modal('show');
            $('#id').val(data.id);
            $('#nama').val(data.nama);
            // isi field lainnya...
        },
        error: function () {
            Swal.fire({ position: 'center', icon: 'error', title: 'Something went wrong', showConfirmButton: false, timer: 1500 });
        },
        complete: function () { $.LoadingOverlay("hide"); }
    });
}

// DELETE
function deleteFunc(id) {
    swal.fire({
        title: 'Are you sure?',
        text: "Are you sure you want to proceed?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ url(l_prefix_uri($hpu)) }}/${id}/delete`,
                type: 'GET',
                dataType: 'json',
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function () {
                    Swal.fire({ position: 'center', icon: 'success', title: 'Data deleted successfully', showConfirmButton: false, timer: 1500 });
                    table_html.dataTable().fnDraw(false);
                    checkBoxBtnReset();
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

// CHECKBOX FUNCTIONS (bulk delete) ==================
function checkBoxSet(element) {
    dt_checkbox.set(String(element.dataset.id), element.checked);
    checkBoxRefresh(element.dataset.id);
}
function checkBoxRefresh(except = 0) { /* ... refresh state ... */ }
function checkBoxSetAll(element) { /* ... select/deselect all ... */ }
function checkBoxBtn(show) { /* ... show/hide bulk action buttons ... */ }
function checkBoxBtnReset() { dt_checkbox = new Map(); checkBoxBtn(false); }

function checkBoxActionDelete() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (!value) continue;
        form.append('ids[]', key);
        jml_data++;
    }
    swal.fire({ /* confirm */ }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'delete_bulk')) }}`,
                type: 'POST',
                data: form,
                cache: false, contentType: false, processData: false,
                /* success, error handlers */
            });
        }
    });
}
```

---

## 6. Helper Functions — Referensi Cepat

### Route & Prefix (PHP)

| Function | Contoh | Hasil |
|---|---|---|
| `h_prefix()` | Di URL `/admin/latsar` | `admin.latsar` |
| `h_prefix('insert')` | Di URL `/admin/latsar` | `admin.latsar.insert` |
| `h_prefix_uri()` | Di URL `/admin/latsar` | `admin/latsar` |

### Route & Prefix (JS — Blade render)

| Function | Contoh | Hasil |
|---|---|---|
| `l_prefix($hpu)` | `$hpu = 'admin/latsar'` | `admin.latsar` |
| `l_prefix($hpu, 'insert')` | `$hpu = 'admin/latsar'` | `admin.latsar.insert` |
| `l_prefix_uri($hpu)` | `$hpu = 'admin/latsar'` | `admin/latsar` |

> `$hpu` otomatis tersedia di JS karena `resource_loader` mengirim `hpu => h_prefix_uri()` sebagai query param.

### View & Resource

| Function | Fungsi |
|---|---|
| `adminBreadcumb(h_prefix())` | Generate page title + breadcrumb dari menu DB |
| `path_view('pages.admin.latsar.latsar')` | Return view path string (pass-through) |
| `resource_loader(blade_path: $view, params: [...])` | Generate URL JS yang di-serve LoaderController |
| `auth_can(h_prefix('insert'))` | Cek permission user |

---

## 7. Alur Request (CRUD Lengkap)

```
1. Browser GET /admin/latsar
   → LatsarController@index
   → return view('pages.admin.latsar.latsar')

2. DataTable AJAX GET /admin/latsar (ajax)
   → LatsarController@index
   → Latsar::datatable($request)
   → return JSON (server-side datatable)

3. Tambah: POST /admin/latsar
   → LatsarController@insert
   → return response()->json()

4. Edit (fetch): GET /admin/latsar/find?id=1
   → LatsarController@find
   → return Latsar::findOrFail($id)

5. Update: POST /admin/latsar/update
   → LatsarController@update
   → return response()->json()

6. Delete: GET /admin/latsar/{model}/delete
   → LatsarController@delete
   → return response()->json()

7. Bulk Delete: POST /admin/latsar/delete
   → LatsarController@delete_bulk
   → return response()->json()
```

---

## 8. Konvensi File Naming

| Komponen | Path |
|---|---|
| Route | `routes/web_{role}.php` |
| Controller | `app/Http/Controllers/Admin/{Modul}/{Modul}Controller.php` |
| Model | `app/Models/{Modul}/{Modul}.php` |
| View | `resources/views/pages/admin/{modul}/{modul}.blade.php` |
| JavaScript | `resources/js/views/pages/admin/{modul}/{modul}.js` |
| CSS (opsional) | `resources/css/views/pages/admin/{modul}/{modul}.css` |

> Path view dan JS harus mirror. `resource_loader(blade_path: $view)` mengubah dot-notation ke path: `pages.admin.latsar.latsar` → `pages/admin/latsar/latsar.js`

---

## 9. Filter DataTable dari Frontend

Frontend kirim filter via `data` callback di DataTable ajax config:

```javascript
// JS
data: function (d) {
    d['filter[dibuka]'] = $('#filter_dibuka').val();
    d['filter[ktp_provinsi_id]'] = $('#filter_ktp_provinsi_id').val();
}
```

Backend terima di `$request->filter`:

```php
// Model datatable
$dt->applyExactFilters($model, $request, ['dibuka']);
$dt->applyRangeFilter($model, $request, 'tanggal_lahir');
// range: filter[tanggal_lahir_dari] & filter[tanggal_lahir_sampai]
```
