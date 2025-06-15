<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Stripe Payment</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <style>
        #payment-form {
            width: 400px;
            margin: 50px auto;
        }
        .StripeElement {
            box-sizing: border-box;
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccd0d2;
            border-radius: 4px;
            background-color: white;
            box-shadow: 0 1px 3px rgba(50, 50, 93, 0.1),
                0 1px 0 rgba(0, 0, 0, 0.02);
            margin-bottom: 20px;
            font-size: 16px;
        }

        #card-element {
            min-height: 60px;
        }

        #submit-button {
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        #submit-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <form action="{{ route('payment.process') }}" method="POST" id="payment-form">
        @csrf
        <div id="card-element">
        </div>

        <input type="hidden" name="stripeToken" id="stripeToken">

        <button type="submit" id="submit-button">Pay</button>
    </form>

    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var stripe = Stripe('{{ env('STRIPE_KEY') }}');
            var elements = stripe.elements();

            var style = {
                base: {
                    color: '#32325d',
                    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': {
                        color: '#aab7c4'
                    }
                },
                invalid: {
                    color: '#fa755a',
                    iconColor: '#fa755a'
                }
            };

            var card = elements.create('card', {
                hidePostalCode: true,
                style: style
            });

            card.mount('#card-element');
            
            $('#payment-form').on('submit', function(event) {
                event.preventDefault();

                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        console.error(result.error.message);
                    } else {
                        $('#stripeToken').val(result.token.id);
                        $('#payment-form')[0].submit();
                    }
                });
            });
        });
    </script>
</body>

</html>
