<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Shopping Cart</title>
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
                            @if ($course->thumbnail_url)
                                <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" style="width: 100px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-secondary" style="width: 100px; height: 80px;"></div>
                            @endif
                        </div>
                        <div>
                            <h5><strong>{{ $course->title }}</strong></h5>
                            <small class="text-muted">by {{ $course->instructor }}</small>
                            <div class="text-warning my-1">
                                {!! str_repeat('★', $course->rating) !!}{!! str_repeat('☆', 5 - $course->rating) !!}
                                <span class="text-muted">({{ $course->reviews }} Ratings)</span>
                            </div>
                            <small class="text-muted">
                                {{ $course->duration }} Hours, {{ $course->lectures }} Lectures, {{ $course->level }}
                            </small>
                        </div>
                        <div class="ms-auto text-end">
                            <button class="btn btn-sm btn-outline-danger mb-2">🗑 Remove</button>
                            <div><strong>${{ number_format($course->price, 2) }}</strong></div>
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
                                <span>Rp{{ number_format($course->price, 2) }}</span>
                            </li>
                        
                        </ul>
                    </div>
                    <button class="btn btn-primary w-100 mb-3">Proceed To Checkout</button>

                    <div class="input-group mb-2">
                        <input type="text" class="form-control" placeholder="Enter Coupon">
                        <button class="btn btn-warning text-white">Apply</button>
                    </div>
                    @if (!empty($course->coupon))
                        <div class="bg-light border px-2 py-1 small text-muted rounded">
                            {{ strtoupper($course->coupon) }} <span class="text-danger">×</span><br>
                            <small>Instructor Coupon</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <footer class="fixed-bottom">
        @include('core.footer')
    </footer>
</body>

</html>
