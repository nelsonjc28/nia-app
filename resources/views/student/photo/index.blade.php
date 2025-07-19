@extends('layouts.layout_home')
@section('title')
    <title>
        Mis recursos</title>
    <style>
        #payment-element {
            border: 1px solid currentColor;
            border-radius: 4px;
            height: 50px;
            background: #fff;
            margin-bottom: 20px;
            padding-top: 10px;
        }
    </style>
@endsection
@section('content')
    <section class="h-100 h-custom" style="background-color: #eee;">

        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col">
                    <div class="card">
                        <div class="card-body p-4">

                            <div class="row">

                                <div class="col-lg-7">
                                    <h5 class="mb-3"><a href="{{ url()->previous() }}" class="text-body"><i
                                                class="fas fa-long-arrow-alt-left me-2"></i>Volver</a></h5>
                                    <hr>

                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div>
                                            <p class="mb-1">Carrito de compras</p>
                                            <p class="mb-0">Tienes {{ $totalItems }} items en tu carrito</p>
                                        </div>
                                        {{-- <div>
                                            <p class="mb-0"><span class="text-muted">Sort by:</span> <a href="#!"
                                                    class="text-body">price <i class="fas fa-angle-down mt-1"></i></a></p>
                                        </div> --}}
                                    </div>
                                    @if (session()->has('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong>Exito!</strong> {{ session()->get('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="Close"></button>
                                        </div>
                                    @endif
                                    @if ($errors->any())
                                        @foreach ($errors->all() as $error)
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                <strong>Error!</strong> {{ $error }}
                                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                    aria-label="Close"></button>
                                            </div>
                                        @endforeach
                                    @endif
                                    @foreach ($cart as $item)
                                        @php
                                            $img = null;
                                            $GroupImage = null;
                                            if ($item->name == 'imagen') {
                                                $GroupImage = App\Models\GroupImage::find($item->id);
                                                $img = App\Models\Image::where('imageable_type', get_class($GroupImage))
                                                    ->where('imageable_id', $GroupImage->id)
                                                    ->where('type', 'original')
                                                    ->first();
                                            } else {
                                                $package = App\Models\Package::find($item->id);
                                            }
                                        @endphp

                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div class="d-flex flex-row align-items-center">
                                                        <div>
                                                            @if ($img != null)
                                                                <img src="{{ asset('/groups/' . $GroupImage->group->name . '/' . $img->image) }}"
                                                                    class="img-fluid rounded-3" alt="Shopping item"
                                                                    style="width: 65px;">
                                                            @else
                                                                <i class="fa fa-folder fa-5x" aria-hidden="true"></i>
                                                            @endif

                                                        </div>
                                                        <div class="ms-3">
                                                            @if ($GroupImage != null)
                                                                <h5>Imagen</h5>
                                                            @else
                                                                <h5>Paquete</h5>
                                                            @endif
                                                            <p class="small mb-0"></p>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-row align-items-center">
                                                        <div style="width: 50px;">
                                                            <h5 class="fw-normal mb-0">1</h5>
                                                        </div>
                                                        <div style="width: 80px;">
                                                            {{-- @if ($GroupImage != null)
                                                                <h5 class="mb-0">${{ $GroupImage->price }}</h5>
                                                            @else
                                                                <h5 class="mb-0">${{ $package->price }}</h5>
                                                            @endif --}}
                                                        </div>
                                                        <form method="post"
                                                            action="{{ route('shoppingcart.delete', $item->rowId) }}"
                                                            class="form-horizontal form-label-left">
                                                            @csrf
                                                            {{ method_field('DELETE') }}
                                                            <button type="submit" data-bs-toggle="tooltip"
                                                                data-bs-placement="top" title="Borrar"
                                                                style="color: #cecece; background-color: transparent;
                                                                border: none;"><i
                                                                    class="fas fa-trash-alt"></i></button>
                                                        </form>
                                                        {{-- <a href="#!" style="color: #cecece;"><i
                                                                class="fas fa-trash-alt"></i></a> --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-lg-5">

                                    <div class="card bg-primary text-white rounded-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                @if ($total != 0)
                                                    <h5 class="mb-0">Detalles de la tarjeta </h5>
                                                @else
                                                    <h5 class="mb-0">Detalles</h5>
                                                @endif
                                            </div>

                                            <form action="{{ route('payment.store') }}" method="POST" id="payment-form"
                                                class="mt-4">
                                                @csrf
                                                @if ($total != 0)
                                               
                                                    <div id="payment-element">
                                                        <!--Stripe.js injects the Payment Element-->
                                                    </div>
                                                @else
                                                    <input type="hidden" name="stripeToken" value="ddvdgs">
                                                @endif
                                                <input type="hidden" name="amount" value="{{ $total }}">
                                                {{-- <div class="form-outline form-white mb-4">
                                                    <input type="text" id="typeName"
                                                        class="form-control form-control-lg" siez="17"
                                                        placeholder="Cardholder's Name" />
                                                    <label class="form-label" for="typeName">Cardholder's Name</label>
                                                </div>

                                                <div class="form-outline form-white mb-4">
                                                    <input type="text" id="typeText"
                                                        class="form-control form-control-lg" siez="17"
                                                        placeholder="1234 5678 9012 3457" minlength="19" maxlength="19" />
                                                    <label class="form-label" for="typeText">Card Number</label>
                                                </div>

                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <div class="form-outline form-white">
                                                            <input type="text" id="typeExp"
                                                                class="form-control form-control-lg" placeholder="MM/YYYY"
                                                                size="7" id="exp" minlength="7"
                                                                maxlength="7" />
                                                            <label class="form-label" for="typeExp">Expiration</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-outline form-white">
                                                            <input type="password" id="typeText"
                                                                class="form-control form-control-lg"
                                                                placeholder="&#9679;&#9679;&#9679;" size="1"
                                                                minlength="3" maxlength="3" />
                                                            <label class="form-label" for="typeText">Cvv</label>
                                                        </div>
                                                    </div>
                                                </div> --}}

                                                <hr class="my-4">

                                                <div class="d-flex justify-content-between mb-4">
                                                    <p class="mb-2">Total</p>
                                                    <p class="mb-2">${{ $total }}</p>
                                                </div>
                                                @if ($total != 0)
                                                    <button type="submit" class="btn btn-info btn-block btn-lg">
                                                        <div class="d-flex justify-content-between">
                                                            <span>Pagar <i
                                                                    class="fas fa-long-arrow-alt-right ms-2"></i></span>
                                                            <span>${{ $total }}</span>
                                                        </div>
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn btn-info btn-block btn-lg">
                                                        <div class="d-flex justify-content-between">
                                                            <span>Agregar a mis fotos</span>
                                                        </div>
                                                    </button>
                                                @endif

                                            </form>



                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        function getTotalItems() {
            $.get({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: window.location.origin + "/shoppingcart/total/cart",
                success: function(data) {
                    $('#notificationCart').append(`
    <span class="notif-badge animation-blink"></span>
    `);

                },
                error: function(errors) {


                }
            })
        }

        function addItem(id) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: window.location.origin + "/shoppingcart/store",
                type: 'POST',
                data: {
                    id: id
                },
                success: function(data) {
                    getTotalItems();

                    toastr.success(
                        'El item se ha agregado al carrito.',
                        'Exito!');
                },
                error: function(errors) {

                    $.each(errors.responseJSON.errors, function(i, item) {
                        toastr.error(
                            item,
                            'Error!')
                    });
                }
            });
        }

        $(document).ready(function() {


            let adjustments = {
                hidePostalCode: true,
                style: {
                    base: {
                        // backgroundColor: "#cbf5f8",
                        fontWeight: "400",
                        fontFamily: "Avenir, Helvetica, Arial, sans-serif",
                        fontSize: "16px",
                        fontSmoothing: "antialiased",
                        ":-webkit-autofill": {
                            color: "#fce883",
                        },
                    },
                    invalid: {
                        iconColor: "#FFC7EE",
                        color: "#FFC7EE",
                    },
                },
            };

            // Initialize Stripe and elements
            var stripe = Stripe('{{ env('STRIPE_KEY') }}');
            var elements = stripe.elements();
            var card = elements.create('card', adjustments);
            card.mount('#payment-element');

            // Handle form submission
            var form = document.getElementById('payment-form');
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        // Inform the user if there was an error.
                        toastr.error(
                            result.error.message,
                            'Error!');
                    } else {
                        // Send the token to your server.
                        stripeTokenHandler(result.token);
                    }
                });
            });

            function stripeTokenHandler(token) {
                // Insert the token ID into the form so it gets submitted to the server
                var form = document.getElementById('payment-form');
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);

                // Submit the form
                form.submit();
            }

            /* // This is your test publishable API key.
            const stripe = Stripe();

            // The items the customer wants to buy
            const items = [{
                id: "xl-tshirt"
            }];

            let elements;

            /* initialize(); 
            checkStatus();

            document
                .querySelector("#payment-form")
                .addEventListener("submit", handleSubmit);

            // Fetches a payment intent and captures the client secret
            /* async function initialize() {
                const {
                    clientSecret
                } = await fetch("/create.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        items
                    }),
                }).then((r) => r.json());

                elements = stripe.elements({
                    clientSecret
                });

                const paymentElementOptions = {
                    layout: "tabs",
                };

                const paymentElement = elements.create("payment", paymentElementOptions);
                paymentElement.mount("#payment-element");
            } *

            async function handleSubmit(e) {
                e.preventDefault();
                setLoading(true);

                const {
                    error
                } = await stripe.confirmPayment({
                    elements,
                    confirmParams: {
                        // Make sure to change this to your payment completion page
                        return_url: "http://localhost:4242/checkout.html",
                    },
                });

                // This point will only be reached if there is an immediate error when
                // confirming the payment. Otherwise, your customer will be redirected to
                // your `return_url`. For some payment methods like iDEAL, your customer will
                // be redirected to an intermediate site first to authorize the payment, then
                // redirected to the `return_url`.
                if (error.type === "card_error" || error.type === "validation_error") {
                    showMessage(error.message);
                } else {
                    showMessage("An unexpected error occurred.");
                }

                setLoading(false);
            }

            // Fetches the payment intent status after payment submission
            async function checkStatus() {
                const clientSecret = new URLSearchParams(window.location.search).get(
                    "payment_intent_client_secret"
                );

                if (!clientSecret) {
                    return;
                }

                const {
                    paymentIntent
                } = await stripe.retrievePaymentIntent(clientSecret);

                switch (paymentIntent.status) {
                    case "succeeded":
                        showMessage("Payment succeeded!");
                        break;
                    case "processing":
                        showMessage("Your payment is processing.");
                        break;
                    case "requires_payment_method":
                        showMessage("Your payment was not successful, please try again.");
                        break;
                    default:
                        showMessage("Something went wrong.");
                        break;
                }
            }

            // ------- UI helpers -------

            function showMessage(messageText) {
                const messageContainer = document.querySelector("#payment-message");

                messageContainer.classList.remove("hidden");
                messageContainer.textContent = messageText;

                setTimeout(function() {
                    messageContainer.classList.add("hidden");
                    messageContainer.textContent = "";
                }, 4000);
            }

            // Show a spinner on payment submission
            function setLoading(isLoading) {
                if (isLoading) {
                    // Disable the button and show a spinner
                    document.querySelector("#submit").disabled = true;
                    document.querySelector("#spinner").classList.remove("hidden");
                    document.querySelector("#button-text").classList.add("hidden");
                } else {
                    document.querySelector("#submit").disabled = false;
                    document.querySelector("#spinner").classList.add("hidden");
                    document.querySelector("#button-text").classList.remove("hidden");
                }
            } */
        })
    </script>
@endsection
