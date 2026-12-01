@extends('super_admin_layout.main')

@section('template_title')
    Category List
@endsection
@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-sm-7 col-auto">
                <h3 class="page-title">{{$type}} </h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">{{$type}} </li>
                </ul>
            </div>
            <div class="col-sm-5 col">
                <a href="{{ url('/admin/add-service-category') }}" class="btn btn-primary float-end mt-2 add_btn">Add New + </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="datatable table table-hover table-center mb-0">
                            <h2 class="mb-4">Category List</h2>

                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Category Name</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $category = DB::table('service_category')->get();
                                    ?>
                                    @foreach ($category as $k => $work)
                                        <tr id="row-{{ $work->id }}">
                                            <td>{{ ++$k }}</td>
                                            <td>{{ $work->name }}</td>
                                            <td>
                                                <button
                                                    class="btn btn-sm toggle-status {{ $work->status ? 'btn-success' : 'btn-secondary' }}"
                                                    data-id="{{ $work->id }}">
                                                    {{ $work->status ? 'Yes' : 'No' }}
                                                </button>
                                            </td>
                                            <td>
                                                <a href="{{ route('portfolio_category.edit', $work->id) }}"
                                                    class="btn btn-sm btn-primary">Edit</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).on("click", ".toggle-status", function() {
            if(confirm('Are you sure you want to update the status?'))
            {
                let id = $(this).data("id");
                let btn = $(this);
                $.ajax({
                    url: "{{ URL::to('/')}}/admin/portfolio-category/status/" + id,
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        if (res.success) {
                            if (res.status == 1) {
                                btn.removeClass("btn-secondary").addClass("btn-success").text("Yes");
                            } else {
                                btn.removeClass("btn-success").addClass("btn-secondary").text("No");
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
