@extends('layouts.admin-full.master')

@section('content')
    <textarea><p>&nbsp;</p><p>Welcome to TinyMCE!</p><p>&nbsp;</p><p><img src="upload/lab/20230629005222.png"></p></textarea>
    <button class="btn btn-primary" onclick="$('#preview').html(tinymce.activeEditor.getContent())">
        Preview
    </button>
    <div class="card">
        <div class="card-body" id="preview">

        </div>
    </div>
@endsection

@section('stylesheet')
    <style>
        .tox-promotion {
            display: none;
        }
    </style>
@endsection

@section('javascript')
    <script src="{{ asset('js/tinymce/tinymce.min.js') }}"></script>
    <script>
        tinymce.init({
            selector: 'textarea',
            plugins: ['anchor',
                'autolink',
                'charmap',
                'codesample',
                'emoticons',
                'image',
                'link',
                'lists',
                'media',
                'searchreplace',
                'table',
                'visualblocks',
                'wordcount',
                // 'checklist',
                // 'mediaembed',
                'case',
                // 'export',
                // 'formatpainter',
                // 'pageembed',
                // 'linkchecker',
                // 'a11ychecker',
                // 'tinymcespellchecker',
                // 'permanentpen',
                // 'powerpaste',
                'advtable',
                'advcode',
                'editimage',
                // 'tinycomments',
                'tableofcontents',
                'footnotes',
                'mergetags',
                'autocorrect',
                'typography',
                'inlinecss',
                'codeeditor'
            ],
            toolbar: 'undo redo | blocks fontfamily fontsize | case bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat | codeeditor',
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
            height: 700,
            images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', "{{ route('lab.upload') }}");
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

                    if (!json || typeof json.location != 'string') {
                        reject('Invalid JSON: ' + xhr.responseText);
                        return;
                    }

                    resolve(json.location);
                };

                xhr.onerror = () => {
                    reject('Image upload failed due to a XHR Transport error. Code: ' + xhr.status);
                };

                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());

                xhr.send(formData);
            }),
            relative_urls: false,
        });
    </script>
@endsection
