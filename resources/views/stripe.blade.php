 <!DOCTYPE html>
<html>

<head>
    <title>Laravel - Stripe Payment Gateway Integration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
</head>

<body>

    <div class="container">
        <h1>Laravel - Stripe Payment Gateway Integration</h1>

        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-default credit-card-box">
                    <div class="panel-heading">
                        <h3 class="panel-title">Payment Details</h3>
                    </div>
                    <div class="panel-body">

                        <!-- Payment Status Messages -->
                        @if (session(key: 'success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @elseif (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form id="payment-form" action="{{ route('stripe.store') }}" method="POST">
                            @csrf

                            <div class="form-row">
                                <label for="card-element">Credit or debit card</label>
                                <div id="card-element" class="form-control">
                                    <!-- Stripe.js injects card input here -->
                                </div>
                                <div id="card-errors" class="text-danger mt-2" role="alert"></div>
                            </div>

                            <input type="hidden" name="stripeToken" id="stripeToken">

                            <!-- Hidden Fields -->
                            @foreach (['grand_total', 'name', 'email', 'phone', 'address', 'city', 'zip_code'] as $field)
                                @if (isset($$field))
                                    <input type="hidden" name="{{ $field }}" value="{{ $$field }}">
                                @endif
                            @endforeach

                            <div class="row">
                                <div class="col-xs-12">
                                    <button id="submit-button" class="btn btn-primary btn-lg btn-block">
                                        Pay Now ${{ $grand_total ?? '0.00' }}
                                    </button>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

<script src="https://js.stripe.com/v3/"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var stripe = Stripe("{{ env('STRIPE_KEY') }}");
        //var stripe = Stripe("{{ config('services.stripe.key') }}");
        var elements = stripe.elements();
        var card = elements.create("card");
        card.mount("#card-element");

        var form = document.getElementById("payment-form");
        var submitButton = document.getElementById("submit-button");

        form.addEventListener("submit", function(event) {
            event.preventDefault();
            submitButton.disabled = true; // Prevent multiple clicks

            stripe.createToken(card).then(function(result) {
                if (result.error) {
                    document.getElementById("card-errors").textContent = result.error.message;
                    submitButton.disabled = false;
                } else {
                    document.getElementById("stripeToken").value = result.token.id;
                    form.submit();
                }
            });
        });
    }); 
</script>

</html>

