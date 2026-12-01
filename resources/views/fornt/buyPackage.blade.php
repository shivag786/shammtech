@extends('front_layout.main')
@section('title','Checkout')

@section('content')
<div class="container py-5 contact-section-home1">
    <h2 class="text-center fw-bold mb-4">🛒 Checkout</h2>

    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 p-4 rounded-4">
                
                {{-- Package Summary --}}
                <div class="mb-2">
                    <h4 class="fw-bold">{{ $package->name }}</h4>
                    <p class="mb-1">💰 <strong>Price:</strong> ₹{{ number_format($package->price, 2) }}</p>
                </div>

                {{-- Checkout Form --}}
                <form id="checkoutForm" method="POST" action="{{ route('purchase.package') }}">
                    @csrf
                    <input type="hidden" name="package_id" value="{{ $package->id }}">
                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                    
                    {{-- Razorpay Button --}}
                    <button type="button" id="payButton" class="btn btn-success w-100 py-2 fw-bold" style="border-radius: 50px;">
                        💳 Pay ₹{{ number_format($package->price, 2) }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('payButton').onclick = function(e){
    e.preventDefault();

    var options = {
        "key": "{{ env('RAZORPAY_KEY') }}", // Enter the Key ID from Razorpay Dashboard
        "amount": "{{ $package->price * 100 }}", // Amount in paise
        // "amount": "{{ 1 * 100 }}", // Amount in paise
        "currency": "INR",
        "name": "{{ $package->name }}",
        "description": "Purchase of {{ $package->name }}",
        "image": "{{ URL::to('/') }}/front_assets/images/logo/logo_new.png", // optional logo
        "handler": function (response){
            $.ajax({
                url: "{{ route('purchase.package') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    package_id: "{{ $package->id }}",
                    razorpay_payment_id: response.razorpay_payment_id,
                },
                beforeSend: function(){
                    $("#payButton").prop("disabled", true).text("Processing...");
                },
                success: function(res){
                    if(res.status === 'success'){
                        window.location.href = res.redirect_url;
                    } else {
                        alert(res.message);
                    }
                },
                error: function(xhr){
                    alert("Payment successful but server error. Please contact support.");
                    $("#payButton").prop("disabled", false).text("💳 Pay ₹{{ number_format($package->price, 2) }}");
                }
            });
        },
        "theme": {
            "color": "#ac0145",
        }
    };
    var rzp = new Razorpay(options);
    rzp.open();
};
</script>
@endsection
