@extends('super_admin_layout.main')

@section('template_title')
    Edit Portfolio Category
@endsection
@section('content')
    @push('css_scr_link')
        <style>
            .preview-img-wrapper {
                position: relative;
                display: inline-block;
                margin: 5px;
            }

            .preview-img {
                width: 100px;
                height: 100px;
                object-fit: cover;
                border: 1px solid #ddd;
                border-radius: 5px;
            }

            .remove-btn {
                position: absolute;
                top: -8px;
                right: -8px;
                background: red;
                color: white;
                border: none;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                cursor: pointer;
                font-size: 14px;
                line-height: 18px;
                padding: 0;
            }
        </style>
    @endpush
    <div class="page-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="page-title">{{ $type ?? 'Add Service' }}</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">{{ $type ?? 'Add Service' }}</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-end">
                    <a class="btn btn-primary" href="{{ url('/admin/portfolio-management') }}"> Add Portfolio</a>
                    <a class="btn btn-success ms-2" href="{{ url('/admin/portfolio-category-list') }}"> Category List</a>
                </div>
                <div class="card-body custom-edit-service ">
                    <form id="workForm">
                        @csrf
                        <input type="hidden" name="id" value="<?= $category[0]->id; ?>">
                        <div class="row">
                            <div class="mb-3 col-12 col-md-3">
                                <label for="name" class="form-label">Category Name <b class="text-danger">*</b></label>
                                <input type="text" required class="form-control" id="name" value="<?= $category[0]->name; ?>" name="name">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                    <div id="result" class="mt-4"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $("#workForm").on("submit", function(e) {
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('service_category.update') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        $("#result").html('<div class="alert alert-success">' + res.message + '</div>');
                        location.reload();
                    } else {
                        $("#result").html('<div class="alert alert-danger">'+res.message+'</div>');
                    }
                },
                error: function(xhr,status) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(field, messages) {
                            let input = $('#' + field);
                            // alert(field)

                            // Add red border
                            input.addClass('is-invalid').focus();

                            // Add error message below the input
                            input.after('<div class="invalid-feedback">' + messages[0] +
                                '</div>');
                        });
                    }
                    //$("#result").html('<div class="alert alert-danger">' + xhr.responseText + '</div>');
                }
            });
        });
    </script>
@endsection
