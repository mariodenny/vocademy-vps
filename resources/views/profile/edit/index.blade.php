<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @vite(['resources/js/app.js'])
</head>

<body>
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
                            <a href="/edit-profile"
                                class="list-group-item list-group-item-action bg-warning text-white">Profile</a>
                            <a href="/my-course" class="list-group-item list-group-item-action bg-light">My Course</a>
                            <a href="#" class="list-group-item list-group-item-action bg-light">My Reviews</a>
                            <a href="#" class="list-group-item list-group-item-action bg-light">About me</a>
                            <a href="#" class="list-group-item list-group-item-action bg-light">Message</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <form action="/update-profile" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Personal Information Section -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label">First name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        value="{{ old('first_name', $user->first_name ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Last name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        value="{{ old('last_name', $user->last_name ?? '') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="headline" class="form-label">Headline</label>
                                <input type="text" class="form-control" id="headline" name="headline"
                                    value="{{ old('headline', $user->headline ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $user->description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Image Upload Section -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Image Preview</h5>

                            <div class="mb-3">
                                <label for="profile_image" class="form-label">Upload image</label>
                                <div class="border rounded p-3 mb-3 text-center">
                                    <div class="d-inline-block p-3">
                                        <svg width="100" height="100" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="3" width="18" height="18" rx="2"
                                                ry="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                            <circle cx="17.5" cy="15.5" r="2.5" stroke-width="2"></circle>
                                            <path d="M16 16l1.5 1.5"></path>
                                        </svg>
                                    </div>
                                    {{-- @if ($user->profile_image)
                                        <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile Image"
                                            class="img-fluid mb-2" style="max-height: 150px;">
                                    @else
                                        <div class="d-inline-block p-3">
                                            <svg width="100" height="100" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="3" width="18" height="18" rx="2"
                                                    ry="2"></rect>
                                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                <polyline points="21 15 16 10 5 21"></polyline>
                                                <circle cx="17.5" cy="15.5" r="2.5" stroke-width="2"></circle>
                                                <path d="M16 16l1.5 1.5"></path>
                                            </svg>
                                        </div>
                                    @endif --}}
                                </div>

                                <label class="form-label">Add/Change image</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="image_label" readonly>
                                    <label for="profile_image" class="btn btn-outline-secondary">Upload image</label>
                                    <input type="file" class="d-none" id="profile_image" name="profile_image"
                                        onchange="document.getElementById('image_label').value = this.files[0].name">
                                </div>

                                <div class="mt-3">
                                    <button type="button" class="btn btn-warning" id="save_image">Save
                                        image</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links Section -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Links</h5>

                            <div class="mb-3">
                                <label for="website" class="form-label">Website</label>
                                <input type="url" class="form-control" id="website" name="website"
                                    placeholder="www.yourwebsite.com"
                                    value="{{ old('website', $user->website ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label for="linkedin" class="form-label">LinkedIn</label>
                                <input type="url" class="form-control" id="linkedin" name="linkedin"
                                    placeholder="www.linkedin.com/your-profile"
                                    value="{{ old('linkedin', $user->linkedin ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label for="instagram" class="form-label">Instagram</label>
                                <input type="url" class="form-control" id="instagram" name="instagram"
                                    placeholder="www.instagram.com/username"
                                    value="{{ old('instagram', $user->instagram ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label for="facebook" class="form-label">Facebook</label>
                                <input type="url" class="form-control" id="facebook" name="facebook"
                                    placeholder="www.facebook.com/your.username"
                                    value="{{ old('facebook', $user->facebook ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Handle image upload preview
            document.getElementById('profile_image').addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewContainer = document.querySelector('.border.rounded.p-3.mb-3');
                        previewContainer.innerHTML =
                            `<img src="${e.target.result}" alt="Profile Preview" class="img-fluid mb-2" style="max-height: 150px;">`;
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Handle save image button (in a real app, this would be an AJAX request)
            document.getElementById('save_image').addEventListener('click', function() {
                const fileInput = document.getElementById('profile_image');
                if (fileInput.files.length > 0) {
                    alert('Image would be saved (this is just a demo)');
                    // In a real application, you would submit the form or make an AJAX request here
                } else {
                    alert('Please select an image first');
                }
            });
        </script>
    @endpush

    <footer>
        @include('core.footer')
    </footer>

    @vite(['resources/js/app.js'])
</body>

</html>
