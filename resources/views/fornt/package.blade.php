@extends('user_layout.main')
@section('title','Packages | Shammtech IT Solution Jhansi')

@section('content')
@php
    $packages = DB::table('packages')->where('status',1)->get(); 
@endphp

<div class="container pb-2">
    <h2 class="text-center fw-bold mb-2 display-5">💼 Choose Your Package</h2>
    <p class="text-center text-muted mb-5 fs-5">Flexible plans to match your business growth 🚀</p>
    
    <div class="row justify-content-center">
        @foreach($packages as $package)
        <div class="col-md-4 mb-4">
            <div class="card package-card h-100 text-center position-relative">
                
                {{-- Ribbon Badge --}}
                @if($package->duration == 180) 
                    <div class="ribbon"><span>⭐ Most Popular</span></div>
                @endif

                {{-- Header --}}
                <div class="card-header package-header py-5" 
                     style="background: linear-gradient(135deg, {{ $package->color ?? '#0d6efd' }}, #6a11cb);">
                    <h4 class="fw-bold text-uppercase text-white">{{ $package->name }}</h4>
                    <h2 class="fw-bolder my-3 text-white" style="font-size: 2.8rem;">
                        ₹{{ $package->price }}
                    </h2>
                </div>
                
                {{-- Body --}}
                <div class="card-body p-4 pb-0 text-start">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-stars text-primary me-2 fs-5"></i> 
                            <span>Access to Quality Compression Tool</span>
                        </li>
                    </ul>
                </div>
                
                {{-- Footer --}}
                <div class="card-footer bg-transparent border-0 pb-4">
                    <form id="checkoutForm" method="POST" action="{{ route('purchase.package') }}">
                        @csrf
                        <button type="button" onclick="payNow('<?= $package->id; ?>','<?= $package->name; ?>','<?= $package->price; ?>')" class="btn btn-lg fw-bold w-100 buy-btn">
                            Buy Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
<style>
    /* Card Glass Effect */
    .package-card {
        border-radius: 25px;
        overflow: hidden;
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        transition: all 0.4s ease-in-out;
    }
    .package-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        border: 2px solid #6a11cb40;
    }

    /* Header */
    .package-header {
        border-bottom: none;
    }

    .buy-btn {
        border-radius: 50px;
        background: linear-gradient(90deg, #0d6efd, #6a11cb);
        color: #fff;
        transition: 0.4s ease;
        padding: 12px 0;
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        border: 2px solid transparent;
    }
    
    .buy-btn:hover {
        background: #fff !important; /* white background */
        color: #0d6efd !important; /* blue text */
        border-color: #0d6efd; /* blue border */
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        transform: translateY(-3px);
    }

    /* Ribbon Badge */
    .ribbon {
        width: 160px;
        height: 160px;
        overflow: hidden;
        position: absolute;
        top: -10px;
        right: -10px;
        z-index: 1;
    }
    .ribbon span {
        position: absolute;
        display: block;
        width: 220px;
        padding: 10px 0;
        background: linear-gradient(90deg, #ffc107, #ff9800);
        color: #000;
        font-weight: bold;
        text-align: center;
        transform: rotate(45deg);
        top: 35px;
        right: -55px;
        font-size: 0.9rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.3);
    }
</style>
@endsection

@section('script')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    
    function payNow(id, name, price) {
    
        var options = {
            "key": "{{ env('RAZORPAY_KEY') }}",
            "amount": price * 100,    // convert to paise
            "currency": "INR",
            "name": name,
            "description": "Purchase of " + name,
            "image": "{{ URL::to('/') }}/front_assets/images/logo/logo_new.png",
    
            "handler": function (response) {
    
                // AJAX to store order in database
                $.ajax({
                    url: "{{ route('purchase.package') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        package_id: id,
                        razorpay_payment_id: response.razorpay_payment_id
                    },
                    beforeSend: function(){
                        $(".buy-btn").prop("disabled", true).text("Processing...");
                    },
                    success: function(res){
                        Swal.fire({
                            icon: 'success',
                            title: 'Payment Successful!',
                            text: 'Your package has been activated.',
                            confirmButtonText: 'Go to Dashboard'
                        }).then(() => {
                            window.location.href = "/user/dashboard";
                        });
                    },
                    error: function(){
                        Swal.fire({
                            icon: 'warning',
                            title: 'Payment Success, but Server Error',
                            text: 'Please contact support with your payment ID.'
                        });
                        $(".buy-btn").prop("disabled", false).text("Buy Now");
                    }
                });
            },
    
            "theme": {
                "color": "#0d6efd"
            }
        };
    
        var rzp = new Razorpay(options);
        rzp.open();
    }
</script>
@endsection
