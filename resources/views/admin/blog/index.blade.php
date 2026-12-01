@extends('super_admin_layout.main')

@section('template_title')
 Add Blog
@endsection

@push('css_scr_link')
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" rel="stylesheet"/>
<style>
    .custom-edit-service .upload-wrap li .upload-images {
        width: 190px;
        position: relative;
    }

    /* Style for bootstrap-tagsinput */
    .bootstrap-tagsinput {
        width: 100%;
        min-height: 38px;
        line-height: 1.5;
        padding: 6px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        background-color: #fff;
    }
    .bootstrap-tagsinput .tag {
        margin-right: 2px;
        color: white;
        background-color: #007bff;
        padding: 3px 6px;
        border-radius: 3px;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <h3 class="page-title">{{$type ?? 'Add Blog'}}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">Dashboard</a></li>
                <li class="breadcrumb-item active">{{$type ?? 'Add Blog'}}</li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header text-end">
                <a class="btn btn-primary" href="{{url('/admin/blog-list')}}">Blog List</a>
            </div>
            <div class="card-body custom-edit-service">
                <form action="{{URL::Current()}}" method="POST" class="form1" enctype="multipart/form-data">
                    @csrf

                    {{-- BLOG BASIC DETAILS --}}
                    <div class="service-fields mb-3">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="mb-2">Blog Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="Blog Name" name="blog_name" id="blog_name">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="mb-2">Slug <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="auto-generated or edit manually" name="slug" id="slug">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CATEGORY & TAGS --}}
                    <div class="service-fields mb-3">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="mb-2">Category <span class="text-danger">*</span></label>
                                    <select class="form-select1 form-control" name="category_id">
                                        @php
                                            $category = DB::table('blog_category')->where('status',1)->get();
                                        @endphp
                                        <option value="">Select Category</option>
                                        @foreach ($category as $c)
                                            <option value="{{$c->id}}">{{$c->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="mb-2">Tags</label>
                                    <input type="text" class="form-control" name="tags" id="tags" data-role="tagsinput" placeholder="e.g. business, technology, tips">
                                    <small class="text-muted">Press Enter or comma to add multiple tags.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="service-fields mb-3">
                        <div class="mb-3">
                            <label class="mb-2">Full Description <span class="text-danger">*</span></label>
                            <textarea id="m_desc" class="form-control service-desc ckeditor" name="m_desc" placeholder="Full blog content here..."></textarea>
                        </div>
                    </div>

                    {{-- FEATURE IMAGE --}}
                    <div class="service-fields mb-3">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="service-upload">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Upload Blog Image *</span>
                                    <input type="file" name="m_img" id="m_img" class="form-control" accept="image/jpeg, image/png, image/gif">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div id="uploadPreview">
                                    <ul class="upload-wrap">
                                        <li>
                                            <div class="upload-images">
                                                <img src="{{url('/')}}/admin_assets/blank.jpg" alt="m_img" id="blah">
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SEO META FIELDS --}}
                    <div class="service-fields mb-3">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="mb-2">Meta Title</label>
                                    <input type="text" class="form-control" name="meta_title" placeholder="SEO Title">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="mb-2">Meta Description</label>
                                    <textarea name="meta_description" class="form-control" rows="2" placeholder="SEO Description"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="mb-2">Meta Keywords</label>
                                    <input type="text" class="form-control" name="meta_keywords" placeholder="keyword1, keyword2, keyword3">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="submit-section">
                        <button class="btn btn-primary submit-btn btnload" type="submit" name="form_submit" value="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
<script type="text/javascript" src="{{url('/')}}/admin_assets/ckeditor/ckeditor.js"></script>
<script>
function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#blah').attr('src', e.target.result);

        }
        reader.readAsDataURL(input.files[0]);
    }
}
$(document).ready(function(){
    
    $("#m_img").change(function() {
        readURL(this);
    });
    //CKEDITOR.replace( 'm_desc' );
    // Ensure csrfToken is available in your JavaScript, you can inject it from Blade if using Laravel
    var csrfToken = '{{ csrf_token() }}';

    CKEDITOR.replace('m_desc', {
        filebrowserUploadUrl: "{{ url('/') }}/ckeditor-image-upload?p=12",  // Correct URL for the upload route
        filebrowserUploadMethod: 'form',  // Use form method
        //extraPlugins: 'easyimage',  // Optional: You can remove this if you don't want to use easyimage plugin

        // Event handling
        on: {
            fileUploadRequest: function(evt) {
                var xhr = evt.data.fileLoader.xhr;
                xhr.setRequestHeader('X-CSRFToken', csrfToken);  // Add CSRF token in headers
            },
            fileUploadResponse: function(evt) {
                console.log(evt.data.fileLoader.xhr);
            //     var base64Image = evt.data.fileLoader.fileReader.result;  // Base64 string from fileReader
            // var base64ImageElement = '<img src="' + base64Image + '" alt="Image" />';  // Insert base64 image tag
            // evt.editor.insertHtml(base64ImageElement);  // Insert into CKEditor
                var response = JSON.parse(evt.data.fileLoader.xhr.response);
                
                if (response.uploaded ) {
                    var imageUrl = response.url;  // Image URL returned from the server
                    
                    var imageElement = '<figure class="easyimage easyimage-full"><img src="' + imageUrl + '" alt="Image" /><figcaption></figcaption></figure>';  // Image HTML element
                    evt.editor.insertHtml(imageElement);  // Insert the image into the editor
                } else {
                    alert('Upload failed: ' + response.error);  // Error handling
                }
            }
        }
    });

    // Automatically generate slug when typing blog name
    $('#blog_name').on('keyup change', function(){
        let name = $(this).val();
        let slug = name.toLowerCase()
                       .trim()
                       .replace(/[^a-z0-9\s-]/g, '')   // remove invalid chars
                       .replace(/\s+/g, '-')            // replace spaces with hyphens
                       .replace(/-+/g, '-');            // collapse multiple hyphens
        $('#slug').val(slug);
    });

    // Preview uploaded image
    $('#m_img').on('change', function(){
        const [file] = this.files;
        if (file) {
            $('#blah').attr('src', URL.createObjectURL(file));
        }
    });
});
</script>
@endsection
