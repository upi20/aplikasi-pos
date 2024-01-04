@extends('layouts.admin-full.master')

@section('content')
    <label for="editor1">editor1</label>
    <textarea id="editor1"></textarea>

    <label for="editor2">editor2</label>
    <textarea id="editor2"></textarea>

    <label for="editor3">editor3</label>
    <textarea id="editor3"></textarea>
    <button class="btn btn-primary" onclick="$('#preview').html(tinymce.activeEditor.getContent())">
        Preview
    </button>
    <div class="card">
        <div class="card-body" id="preview">

        </div>
    </div>
@endsection

@section('stylesheet')
    <script src="https://cdn.tiny.cloud/1/{{ config('app.tiny_mce_api_key') }}/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
@endsection

@section('javascript')
    <script>
        tinymce.init({
            selector: 'textarea',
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
            height: 300,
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
                        reject({
                            message: 'HTTP Error: ' + xhr.status,
                            remove: true
                        });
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
            skin: window.matchMedia("(prefers-color-scheme: dark)").matches ? "oxide-dark" : "oxide",
            content_css: window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "default",
        });

        tinymce.get("editor2").setContent("...content here... html");
    </script>
@endsection
