<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chapter Details - Laravel From Beginner To Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <!-- Course Title -->
        <div class="mb-5">
            <h1 class="display-6 fw-bold text-dark mb-4">Laravel From Beginner To Master</h1>
        </div>

        <!-- Chapter Details Card -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <!-- Title Section -->
                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold mb-2">Title</label>
                    <p class="fs-5 text-dark mb-0">Laravel Introduction - Persiapan</p>
                </div>

                <!-- Video URL Section -->
                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold mb-2">video url</label>
                    <p class="text-dark mb-0">
                        <a href="https://youtu.be/oHJ-AdH18E8" target="_blank" class="text-decoration-none">
                            https://youtu.be/oHJ-AdH18E8
                        </a>
                    </p>
                </div>

                <!-- Duration Section -->
                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold mb-2">duration</label>
                    <p class="text-dark mb-0 fw-medium">03:45</p>
                </div>

                <!-- Description Section -->
                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold mb-2">Description</label>
                    <p class="text-dark lh-lg">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mt-5">
                    <button class="btn btn-primary btn-lg px-4" onclick="editChapter()">Edit Chapter</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editChapter() {
            // Navigate to edit chapter page
            window.location.href = "{{ route('edit-chapter', ['id' => $chapter->id ?? 1]) }}";

            // Alternative: Direct URL
            // window.location.href = '/chapter/{{ $chapter->id ?? 1 }}/edit';
        }
    </script>
</body>

</html>
