@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-3 text-primary">About Medicine App 💊</h3>
                    <p class="text-muted">
                    Medicine App is a simple pharmacy app designed to help with medication sales, stock management, and transaction recording. </p>
                    <ul>
                        <li>👨‍⚕️ Customers can order medication easily.</li>
                        <li>📦 Admins can manage medication stock in real-time.</li>
                        <li>🧾 The system records transactions and displays payment history.</li>
                    </ul>
                    <p class="mt-3 text-muted">
                    This application was developed as part of a Laravel learning project.
                    </p>
            </div>
        </div>
    </div>
@endsection