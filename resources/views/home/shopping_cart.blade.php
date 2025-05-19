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
        <div class="container my-5">
            <h2 class="mb-4">Shopping Cart</h2>
            <div class="row">
                <!-- Left side: Course details -->
                <div class="col-md-8">
                    <div class="d-flex border p-3 mb-4">
                        <div class="me-3">
                            <div class="bg-secondary" style="width: 100px; height: 80px;"></div>
                        </div>
                        <div>
                            <h5><strong>Laravel Development</strong></h5>
                            <small class="text-muted">by Denny Mario Teguh</small>
                            <div class="text-warning my-1">
                                ★★★★☆ <span class="text-muted">(2000 Ratings)</span>
                            </div>
                            <small class="text-muted">48 Hours, 500 Lecture, Beginner</small>
                        </div>
                        <div class="ms-auto text-end">
                            <button class="btn btn-sm btn-outline-danger mb-2">🗑 Remove</button>
                            <div><strong>$69.99</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Right side: Order Summary -->
                <div class="col-md-4">
                    <div class="border p-3 rounded mb-3 bg-light">
                        <h5>Order Details</h5>
                        <ul class="list-unstyled">
                            <li class="d-flex justify-content-between">
                                <span>Price</span>
                                <span>$69.99</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span>Discount</span>
                                <span class="text-danger">- $20.00</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span>Tax</span>
                                <span>$10.00</span>
                            </li>
                            <li class="d-flex justify-content-between fw-bold border-top pt-2 mt-2">
                                <span>Total</span>
                                <span>$59.99</span>
                            </li>
                        </ul>
                    </div>
                    <button class="btn btn-primary w-100 mb-3">Proceed To Checkout</button>

                    <div class="input-group mb-2">
                        <input type="text" class="form-control" placeholder="Enter Coupon">
                        <button class="btn btn-warning text-white">Apply</button>
                    </div>
                    <div class="bg-light border px-2 py-1 small text-muted rounded">
                        DENNYTAMVANG.PEMBERANI2025 <span class="text-danger">×</span><br>
                        <small>Instructor Coupon</small>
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
