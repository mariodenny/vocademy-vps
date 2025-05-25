<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header>
        @include('core.header')
    </header>

    <div class="container py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card bg-light mb-4">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="mx-auto rounded-circle overflow-hidden"
                                style="width: 120px; height: 120px; background-color: #e0e0e0;">
                                {{-- @if ($user->profile_image)
                                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}"
                                        class="img-fluid">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <span class="text-muted">No Image</span>
                                    </div>
                                @endif --}}
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <span class="text-muted">No Image</span>
                                </div>
                            </div>
                        </div>
                        <h5 class="mb-4">
                            {{ $user->profile->first_name . ' ' . $user->profile->last_name ?? 'John Doe' }}</h5>
                        <div class="list-group">
                            <a href="/edit-profile" class="list-group-item list-group-item-action bg-light">Profile</a>
                            <a href="/my-course" class="list-group-item list-group-item-action bg-warning text-light">My
                                Course</a>
                            <a href="#" class="list-group-item list-group-item-action bg-light">My Reviews</a>
                            <a href="#" class="list-group-item list-group-item-action bg-light">About me</a>
                            <a href="#" class="list-group-item list-group-item-action bg-light">Message</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 py-4">
                <!-- Add Course Button -->
                <div class="mb-4">
                    <button class="btn btn-success btn-lg px-4">Add Course</button>
                </div>

                <!-- Course 1: Laravel -->
                <div class="card mb-4" style="cursor: pointer;" onclick="goToCourse(1)">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Title</label>
                                    <input type="text" class="form-control" value="Laravel From Beginner To Master"
                                        readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">level</label>
                                    <input type="text" class="form-control" value="Beginner" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">price</label>
                                    <input type="text" class="form-control" value="$89.99" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">categories</label>
                                    <input type="text" class="form-control" value="Tech and Science" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" rows="3" readonly>Learn Laravel in a precious way. This course will help you understand Laravel faster.</textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success flex-fill"
                                onclick="event.stopPropagation(); editCourse(1)">Edit</button>
                            <button class="btn btn-danger flex-fill"
                                onclick="event.stopPropagation(); deleteCourse(1)">Delete</button>
                        </div>
                    </div>
                </div>

                <!-- Course 2: Chemistry -->
                <div class="card mb-4" style="cursor: pointer;" onclick="goToCourse(2)">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Title</label>
                                    <input type="text" class="form-control" value="Basic Chemistry" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">level</label>
                                    <input type="text" class="form-control" value="Beginner" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">price</label>
                                    <input type="text" class="form-control" value="$89.99" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">categories</label>
                                    <input type="text" class="form-control" value="Tech and Science" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" rows="3" readonly>Understand atoms, molecules, and chemical reactions.</textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success flex-fill"
                                onclick="event.stopPropagation(); editCourse(2)">Edit</button>
                            <button class="btn btn-danger flex-fill"
                                onclick="event.stopPropagation(); deleteCourse(2)">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        @include('core.footer')
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function goToCourse(courseId) {
            {{-- Laravel Blade way - you can use Laravel routes --}}
            {{-- window.location.href = "{{ route('course.show', ['id' => ':id']) }}".replace(':id', courseId); --}}

            window.location.href = '/my-course/' + courseId;
        }

        function editCourse(courseId) {
            {{-- Navigate to edit page --}}
            {{-- window.location.href = "{{ route('course.edit', ['id' => ':id']) }}".replace(':id', courseId) --}}

            // Alternative: Direct URL
            // window.location.href = '/course/' + courseId + '/edit';
        }

        function deleteCourse(courseId) {
            if (confirm('Are you sure you want to delete this course?')) {
                // You can use a form submission or AJAX for DELETE request
                // For Laravel, you might want to create a form and submit it

                // Example with form submission:
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('my-course-delete', ['id' => ':id']) }}".replace(':id', courseId);

                // Add CSRF token
                let csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                // Add method override for DELETE
                let methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>

</html>
