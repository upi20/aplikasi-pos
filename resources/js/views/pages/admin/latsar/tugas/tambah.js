const kodeNilai = new Map();
kodeNilai.set('bukan', {
    nama: '',
    tugasKhusus: 0,
    nilai: 0,
    title: '',
    deskripsi: '',
});
kodeNilai.set('nib', {
    nama: 'Pengumpulan NIB',
    tugasKhusus: 1,
    nilai: 100,
    title: 'Masukan Nomor Induk Berusaha (NIB)',
    deskripsi: 'Silahkan masukan Nomor Induk Berusaha dan Upload File PDF NIB di kolom yang telah disediakan.',
});
kodeNilai.set('compro', {
    nama: 'Pengumpulan Company Profile',
    tugasKhusus: 0,
    nilai: 100,
    title: '',
    deskripsi: `<p><b>Company Profile itu apa sih ?</b><br>
                Company profile atau diterjemahkan sebagai profil perusahaan adalah pengenalan akan berbagai informasi dari suatu perusahaan, meliputi visi, misi, tujuan, dan sejarah perusahaan tersebut.</p>
                <p>Umumnya company profile berisi narasi tentang bagaimana perusahaan tersebut berdiri, alasan perusahaan itu berdiri, dan perkenalan anggota-anggota tim yang penting dalam perusahaan.</p>
                <p>Company profile dibuat untuk menarik minat investor dalam hal pendanaan dan untuk terhubung dengan konsumen atau customer.</p>
                <p>Company profile yang telah dikumpulkan menjadi salah satu parameter penilaian dalam bentuk poin juga sebagai salah satu syarat bahwa peserta adalah seorang Wirausaha Muda Pemula.</p>
                <p>Company profile juga akan di review dan akan di jadwalkan untuk asistensi guna persiapan untuk kegiatan berikutnya di business matching.</p>
                <p>Silahkan Upload Company Profile. <a href="https://wa.me/62895385280608" target="_blank">Klik disini</a> Jika masih bingung tentang pembuatan Company Profile</p>`,
});

kodeNilai.set('cv', {
    nama: 'Curriculum Vitae',
    tugasKhusus: 0,
    nilai: 100,
    title: '',
    deskripsi: `<p><b>Company Profile itu apa sih ?</b><br>
                Curriculum vitae atau daftar riwayat hidup adalah dokumen yang memberikan gambaran mengenai pengalaman sesorang dan kualifikasi lainnya.</p>
                <p>Silahkan Upload Curriculum Vitae dalam file PDF di kolom yang sudah disediakan. <a href="https://wa.me/62895385280608" target="_blank">Klik disini</a> Jika masih bingung tentang pembuatan CV</p>`,
});

kodeNilai.set('progres_bisnis', {
    nama: 'Progres Bisnis',
    tugasKhusus: 0,
    nilai: 100,
    title: '',
    deskripsi: `<p>Silahkan ceritakan pengalaman bisnis anda di kolom yang sudah disediakan.</p>`,
});

$(document).ready(function () {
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
        height: 420,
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


    $('#nilai_khusus').change(cekNilaiKhusus);
    $('#kode').change(handleChangeKode);

    $('#MainForm').submit(function (e) {
        e.preventDefault();
        setBtnLoading('#btn-submit', 'Submit');
        const form = new FormData(this);
        $.ajax({
            url: "{{ route(l_prefix($hpu, 'store', min: $isTambah == 'true' ? 1 : 2)) }}",
            type: "POST",
            dataType: "JSON",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: form,
            cache: false,
            contentType: false,
            processData: false,
            success: function (response) {
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Data berhasil disimpan',
                    showConfirmButton: true,
                    dangerMode: true,
                }).then((willRedirect) => {
                    window.location.href = response.route;
                });
                setBtnLoading('#btn-submit', 'Submit', false);
            },
            error: function (response) {
                setBtnLoading('#btn-submit', 'Submit', false);
                Swal.fire({
                    icon: 'error',
                    title: 'Opps!',
                    text: response.responseJSON.message
                });
            },
            complete: function (response) {
                setBtnLoading('#btn-submit', 'Submit', false);
            }
        });
    });
});

function cekNilaiKhusus() {
    const title = $('#nilai-khusus');
    if ($('#nilai_khusus').val() == 1) {
        title.fadeIn();
    } else {
        title.fadeOut();
    }
}

function handleChangeKode() {
    const kode = $('#kode').val();
    const data = kodeNilai.get(kode);
    $('#nama').val(data.nama);
    $('#nilai_khusus').val(data.tugasKhusus);
    $('#nilai_khusus_title').val(data.title);
    $('#nilai_pertama').val(data.nilai);
    tinymce.get("deskripsi").setContent(data.deskripsi);
    cekNilaiKhusus();
}
