<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <header>
        @include('core.header')
    </header>

    <main>
        <div class="container py-5">
            <h2 class="mb-4">Checkout</h2>
            <div class="row">
                <!-- Checkout Form -->
                <div class="col-lg-8">
                    <form>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <input type="text" class="form-control" placeholder="Enter Country">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">State/Union Territory</label>
                                <input type="text" class="form-control" placeholder="Enter Country">
                            </div>
                        </div>

                        <h5 class="mt-4 mb-2 fw-bold">Payment Method</h5>
                        <div class="card p-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="card"
                                    checked>
                                <label class="form-check-label fw-bold" for="card">
                                    Credit/Debit Card
                                </label>
                                <div class="row mt-3">
                                    <div class="col-md-6 mb-2">
                                        <input type="text" class="form-control" placeholder="Name of Card">
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input type="text" class="form-control" placeholder="Card Number">
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input type="text" class="form-control" placeholder="Expiry Date">
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input type="text" class="form-control" placeholder="CVC/CVV">
                                    </div>
                                </div>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="paypal">
                                <label class="form-check-label fw-bold" for="paypal">
                                    PayPal
                                </label>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Order Details -->
                <div class="col-lg-4">
                    <div class="card p-4 mb-3">
                        <h5 class="fw-bold">Order Details</h5>
                        <ul class="list-unstyled">
                            <li class="d-flex justify-content-between">Price <span>$69.99</span></li>
                            <li class="d-flex justify-content-between text-danger">Discount <span>-$20.00</span></li>
                            <li class="d-flex justify-content-between">Tax <span>$10.00</span></li>
                            <hr>
                            <li class="d-flex justify-content-between fw-bold">Total <span>$59.99</span></li>
                        </ul>
                        <button class="btn btn-dark w-100 mt-3">Proceed To Checkout</button>
                    </div>

                    <!-- Coupon -->
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Enter Coupon">
                        <button class="btn btn-warning">Apply</button>
                    </div>
                    <div class="form-text mt-1 text-muted small">
                        DENNYTAMVANG.PEMBERANI2025 is expired
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        @include('core.footer')
    </footer>
</body>

</html>
