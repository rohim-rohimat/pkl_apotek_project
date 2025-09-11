@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Profile Settings</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2c7da0;
            --secondary-color: #a9d6e5;
            --accent-color: #01497c;
            --bg: #f1f8ff;
            --shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            font-size: 0.9rem;
        }

        .settings-container {
            padding: 1rem 0;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        .card-header {
            background: linear-gradient(120deg, var(--primary-color), var(--accent-color));
            color: #fff;
            padding: 1rem 1.5rem;
        }

        .card-header h5 {
            font-size: 1.2rem;
            margin: 0;
        }

        .card-body {
            padding: 1.25rem;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
        }

        .input-group-text {
            background-color: var(--secondary-color);
            border: none;
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
        }

        .form-control {
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
        }

        .form-control:focus {
            box-shadow: none;
            background-color: #f8fbff;
        }

        textarea.form-control {
            min-height: 80px;
        }

        .section-title {
            font-weight: 600;
            color: var(--accent-color);
            font-size: 0.95rem;
            margin-bottom: 0.75rem;
            margin-top: 1.25rem;
        }

        .btn-save {
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: #fff;
            font-size: 0.85rem;
            border: none;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
        }

        .btn-save:hover {
            background: linear-gradient(to right, #27ae60, #219653);
        }

        .alert-success {
            font-size: 0.85rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            background: linear-gradient(to right, #d4edda, #e8f5e9);
            color: #155724;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1rem;
            }

            .form-control,
            .input-group-text {
                font-size: 0.8rem;
                padding: 0.4rem 0.6rem;
            }

            .btn-save {
                font-size: 0.8rem;
                padding: 0.45rem 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container settings-container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-7">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <i class="bi bi-prescription2 me-2" style="font-size: 1.4rem;"></i>
                        <h5 class="mb-0">Pharmacy Profile Settings</h5>
                    </div>

                    <div class="card-body">
                        {{-- Success Alert --}}
                        @if(session('success'))
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                        @endif

                        <form action="{{ route('settings.store') }}" method="POST">
                            @csrf

                            <h6 class="section-title">Basic Information</h6>

                            <div class="mb-3">
                                <label class="form-label">Pharmacy Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                                    <input type="text" name="pharmacy_name" class="form-control"
                                           placeholder="Enter Pharmacy Name">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">License No</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-checklist"></i></span>
                                    <input type="text" name="license_no" class="form-control"
                                           placeholder="Enter License Number">
                                </div>
                            </div>

                            <h6 class="section-title">Contact Information</h6>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                                    <textarea name="address" class="form-control"
                                              placeholder="Enter Address"></textarea>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="number" name="phone" class="form-control"
                                           placeholder="Enter Phone Number">
                                </div>
                            </div>

                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-save">
                                    <i class="bi bi-save me-1"></i> Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection
