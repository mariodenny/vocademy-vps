<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Chapter - Laravel From Beginner To Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <!-- Course Title -->
        <div class="mb-5">
            <h1 class="display-6 fw-bold text-dark mb-4">Laravel From Beginner To Master</h1>
        </div>

        <!-- Edit Chapter Form -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('update-chapter', ['id' => $chapter->id ?? 1]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Title Section -->
                    <div class="mb-4">
                        <label for="title" class="form-label text-muted fw-semibold mb-2">Title</label>
                        <input type="text" class="form-control form-control-lg" id="title" name="title"
                            value="{{ old('title', 'Laravel Introduction - Persiapan') }}" required>
                        @error('title')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Video URL Section -->
                    <div class="mb-4">
                        <label for="video_url" class="form-label text-muted fw-semibold mb-2">video url</label>
                        <input type="url" class="form-control form-control-lg" id="video_url" name="video_url"
                            value="{{ old('video_url', 'https://youtu.be/oHJ-AdH18E8') }}"
                            placeholder="https://youtu.be/example" required>
                        @error('video_url')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Duration Section -->
                    <div class="mb-4">
                        <label for="duration" class="form-label text-muted fw-semibold mb-2">duration</label>
                        <input type="text" class="form-control form-control-lg" id="duration" name="duration"
                            value="{{ old('duration', '03:45') }}" placeholder="mm:ss" pattern="[0-9]{2}:[0-9]{2}"
                            required>
                        <div class="form-text">Format: MM:SS (e.g., 03:45)</div>
                        @error('duration')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description Section -->
                    <div class="mb-4">
                        <label for="description" class="form-label text-muted fw-semibold mb-2">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.') }}</textarea>
                        @error('description')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 mt-5">
                        <button type="submit" class="btn btn-success btn-lg px-4">Update Chapter</button>
                        <button type="button" class="btn btn-outline-danger btn-lg px-4"
                            onclick="deleteChapter()">Delete Chapter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteChapter() {
            if (confirm('Are you sure you want to delete this chapter? This action cannot be undone.')) {
                // Create form for DELETE request
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('delete-chapter', ['id' => $chapter->id ?? 1]) }}";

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

        // Auto-format duration input
        document.getElementById('duration').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d]/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + ':' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    </script>
</body>

</html>
