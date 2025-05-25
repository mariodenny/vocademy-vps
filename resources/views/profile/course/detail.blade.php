<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel From Beginner To Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <header>
        @include('core.header')
    </header>

    <div class="container py-5">
        <!-- Course Title -->
        <div class="mb-5">
            <h1 class="display-5 fw-bold text-dark">Laravel From Beginner To Master</h1>
        </div>

        <!-- Chapters Table -->
        <div class="table-responsive">
            <table class="table table-hover bg-white">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="text-muted fw-semibold">Chapter</th>
                        <th scope="col" class="text-muted fw-semibold">Title</th>
                        <th scope="col" class="text-muted fw-semibold">Updated At</th>
                        <th scope="col" class="text-muted fw-semibold">Duration</th>
                        <th scope="col" class="text-muted fw-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="align-middle">
                            <span class="text-dark fw-medium">1</span>
                        </td>
                        <td class="align-middle">
                            <span class="text-dark">Laravel Introduction - Persiapan</span>
                        </td>
                        <td class="align-middle">
                            <span class="text-muted">15 May 2020 9:00 am</span>
                        </td>
                        <td class="align-middle">
                            <span class="text-dark fw-medium">03:45</span>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex gap-2">
                                <button class="btn btn-info text-light btn-sm px-3"
                                    onclick="viewChapter(1)">View</button>
                                <button class="btn btn-success btn-sm px-3" onclick="editChapter(1)">Edit</button>
                                <button class="btn btn-danger btn-sm px-3" onclick="deleteChapter(1)">Delete</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="align-middle">
                            <span class="text-dark fw-medium">2</span>
                        </td>
                        <td class="align-middle">
                            <span class="text-dark">Laravel Installation with Composer</span>
                        </td>
                        <td class="align-middle">
                            <span class="text-muted">15 May 2020 9:00 am</span>
                        </td>
                        <td class="align-middle">
                            <span class="text-dark fw-medium">02:48</span>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex gap-2">
                                <button class="btn btn-info text-light btn-sm px-3"
                                    onclick="viewChapter(2)">View</button>
                                <button class="btn btn-success btn-sm px-3" onclick="editChapter(2)">Edit</button>
                                <button class="btn btn-danger btn-sm px-3" onclick="deleteChapter(2)">Delete</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Add Chapter Button -->
        <div class="mt-4">
            <button class="btn btn-primary btn-lg" onclick="addChapter()">Add New Chapter</button>
        </div>
    </div>

    <footer>
        @include('core.footer')
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewChapter(chapterId) {
            window.location.href = "{{ route('view-chapter', ['id' => ':id']) }}".replace(':id', chapterId);
        }

        function editChapter(chapterId) {
            // Navigate to edit chapter page
            window.location.href = "{{ route('edit-chapter', ['id' => ':id']) }}".replace(':id', chapterId);
        }

        function deleteChapter(chapterId) {
            if (confirm('Are you sure you want to delete this chapter?')) {
                // Create form for DELETE request
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('delete-chapter', ['id' => ':id']) }}".replace(':id', chapterId);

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

        function addChapter() {
            // Navigate to add chapter page
            window.location.href = "{{ route('add-chapter') }}";

        }
    </script>
</body>

</html>
