@extends('front_layout.main')
@section('title','Thank You')

@section('content')
<style>
/* Gradient Button */
.btn-gradient {
    background: linear-gradient(135deg, #667eea, #764ba2)!important;
    color: #fff;
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
    width:max-content!important;
}
.btn-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

/* Smooth fade-in */
.fade-in {
    animation: fadeInUp 0.9s ease;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
<div class="container py-5 text-center">
    
    {{-- Success Card --}}
    <div class="card shadow-lg border-0 p-4 rounded-4 fade-in" style="background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);">
        <div class="mb-3">
            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                 style="width:80px; height:80px; font-size:38px; box-shadow:0 4px 12px rgba(0,0,0,0.2);">
                ✅
            </div>
        </div>
        
        <h3 class="fw-bold text-success mb-2">Payment Successful!</h3>
        <p class="lead text-muted">Thank you for your purchase 🎉 Your package is now active.</p>

        @php 
            $getLastDetail = DB::table('user_packages')->orderBy('id', 'desc')->first();
        @endphp

        {{-- Expiry Date Highlight --}}
        <div class="alert alert-warning w-100 rounded-pill fw-bold fade-in mt-3" style="max-width:400px; margin:0 auto; font-size:18px;">
            ⏳ Package Expiry: <br>{{ date('d-m-Y', strtotime($getLastDetail->end_date)) }}
        </div>

        {{-- Button --}}
        <a href="{{ route('package') }}" class="btn btn-gradient mt-4 mx-auto px-4 py-2 rounded-pill shadow-lg">
            🚀 Explore More Packages
        </a>
    </div>
</div>
@endsection

