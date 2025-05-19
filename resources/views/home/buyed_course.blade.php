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

            <div class="row">
                <!-- Left: Video and Course Info -->
                <div class="col-md-8">
                    <h3 class="mb-4">Chemical Industry: QA and QC</h3>

                    <div class="mb-4">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen></iframe>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#details">Details</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#instructor">Instructor</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#course">Course</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#review">Review</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- Details Tab -->
                        <div class="tab-pane fade show active" id="details">
                            <h5>Course Overview</h5>
                            <p>This course introduces the fundamental principles of Quality Control (QC) and Quality
                                Assurance (QA) in the chemical industry. ...</p>

                            <h5>Learning Objectives</h5>
                            <ul>
                                <li>Differentiate between QA and QC roles in a chemical manufacturing environment.</li>
                                <li>Understand the basic principles of analytical chemistry in QC.</li>
                                <li>Conduct proper sampling and documentation procedures.</li>
                                <li>Apply international standards and regulatory frameworks (e.g. ISO 9001, GMP).</li>
                                <li>Create essential QA documentation such as SOPs, CAPA, Batch Records, and COAs.</li>
                            </ul>
                        </div>

                        <!-- Instructor Tab -->
                        <div class="tab-pane fade" id="instructor">
                            <div class="d-flex align-items-start mt-4">
                                <img src="https://via.placeholder.com/80" class="rounded-circle me-3" alt="Instructor">
                                <div>
                                    <h6>Margarin Doe</h6>
                                    <small class="text-muted">Chemical Expert</small>
                                    <div class="my-2">
                                        <span class="me-3"><i class="bi bi-person-fill"></i> 15,000 Students</span>
                                        <span><i class="bi bi-journal-text"></i> 10 Courses</span>
                                    </div>
                                    <p>With over a decade of experience in quality management... regulatory compliance,
                                        risk-based QA planning, and laboratory method validation.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Course Tab -->
                        <div class="tab-pane fade" id="course">
                            <p>Course content will go here.</p>
                        </div>

                        <!-- Review Tab -->
                        <div class="tab-pane fade" id="review">
                            <p>Student reviews will go here.</p>
                        </div>
                    </div>
                </div>

                <!-- Right: Course Progress -->
                <div class="col-md-4">
                    <div class="bg-light p-3 rounded shadow-sm">
                        <h5 class="mb-3">Course Completion</h5>

                        <div class="accordion" id="courseAccordion">
                            <!-- Section 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne">
                                        Basic Introduction of QC QA
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    data-bs-parent="#courseAccordion">
                                    <div class="accordion-body">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check2-square text-primary"></i> What is QC and QA in
                                                chemical industry <span class="float-end">4 min</span></li>
                                            <li><i class="bi bi-play-circle"></i> Concept of QC and QA <span
                                                    class="float-end">4 min</span></li>
                                            <li><i class="bi bi-play-circle"></i> Deep into QC and QA <span
                                                    class="float-end">4 min</span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo">
                                        Advanced of QC and QA
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse"
                                    data-bs-parent="#courseAccordion">
                                    <div class="accordion-body">Coming soon...</div>
                                </div>
                            </div>

                            <!-- More sections -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree">
                                        Automation in QC and QA
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    data-bs-parent="#courseAccordion">
                                    <div class="accordion-body">Coming soon...</div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour">
                                        Logging to database
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse"
                                    data-bs-parent="#courseAccordion">
                                    <div class="accordion-body">Coming soon...</div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                        Manual mode
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse"
                                    data-bs-parent="#courseAccordion">
                                    <div class="accordion-body">Coming soon...</div>
                                </div>
                            </div>
                        </div>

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
