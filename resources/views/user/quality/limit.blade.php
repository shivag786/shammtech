@extends('super_admin_layout.main')

@section('template_title')
    Quality Limit
@endsection

@section('content')
<style>
    /* Hide number input arrows */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type=number] {
        -moz-appearance: textfield; /* Firefox */
    }
</style>

<div class="page-header">
    <div class="row align-items-center">
        <div class="col-sm-12">
            <h3 class="page-title text-primary">
                <i class="fa-solid fa-gauge-high me-2"></i> {{ $type ?? 'Quality Limit' }}
            </h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ url('/admin/dashboard') }}">
                        <i class="fa-solid fa-house me-1"></i> Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item active">{{ $type ?? 'Quality Limit' }}</li>
            </ul>
        </div>
    </div>
</div>

<div class="row justify-content-center mt-3">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #007bff, #6610f2);">
                <h5 class="mb-0">
                    <i class="fa-solid fa-sliders me-2"></i> Update Quality Limit
                </h5>
            </div>
            <div class="card-body">
                <form id="workForm" autocomplete="off">
                    @csrf
                    @php 
                        $getLimit = DB::table('qualityPackages')->get();
                    @endphp
                    <div class="mb-4">
                        <label for="limit" class="form-label fw-bold text-muted">
                            <i class="fa-solid fa-chart-line me-2 text-primary"></i> Fetch Limit 
                            <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="number" 
                            required 
                            value="{{ $getLimit[0]->fetchlimit ?? 0 }}" 
                            class="form-control form-control-lg border-primary" 
                            id="limit" 
                            name="limit"
                            placeholder="Enter fetch limit"
                        >
                    </div>

                    <div class="text-center">
                        <button type="submit" id="submitBtn" class="btn btn-primary btn-lg px-4">
                            <span id="btnText"><i class="fa-solid fa-circle-check me-2"></i> Update Limit</span>
                            <span id="btnLoader" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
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
        e.preventDefault();

        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        $("#submitBtn").attr("disabled", true);
        $("#btnText").addClass("d-none");
        $("#btnLoader").removeClass("d-none");

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('update.limit') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    $("#result").html(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> ${res.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    setTimeout(() => location.reload(), 2000);
                } else {
                    $("#result").html(`
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i> ${res.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        let input = $('#' + field);
                        input.addClass('is-invalid').focus();
                        input.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                    });
                }
            },
            complete: function() {
                $("#submitBtn").attr("disabled", false);
                $("#btnText").removeClass("d-none");
                $("#btnLoader").addClass("d-none");
            }
        });
    });
</script>
@endsection
