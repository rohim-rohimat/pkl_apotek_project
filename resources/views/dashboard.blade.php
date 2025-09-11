@extends('layouts.app')

@section('content')

@if(Auth::check() && Auth::user()->role == 'admin')
<style>
    html, body {
        height: 100%;
        overflow: hidden; /* Hilangkan scroll */
    }
    .container {
        height: 100vh; /* penuh layar */    
        display: flex;
        flex-direction: column;
    }
    #salesChart {
        max-height: 60vh; /* batasi tinggi grafik */
    }
</style>

<div class="container py-4">
    <h2 class="mb-4 text-center">Sales report</h2>

    <!-- Ringkasan Dashboard -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white shadow-sm" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-2">Number of medicines</h6>
                        <h3 class="fw-bold">{{ $totalMedicines }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                        style="width: 60px; height: 60px; background: rgba(255,255,255,0.2);">
                        <i class="fas fa-pills fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white shadow-sm" style="background: linear-gradient(135deg, #43e97b, #38f9d7); border: none;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-2">Number of Orders</h6>
                        <h3 class="fw-bold">{{ $totalOrders }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                        style="width: 60px; height: 60px; background: rgba(255,255,255,0.2);">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white shadow-sm" style="background: linear-gradient(135deg, #ff9a9e, #fad0c4); border: none;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-2">Number of Payments</h6>
                        <h3 class="fw-bold">{{ $transactions->count() }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                        style="width: 60px; height: 60px; background: rgba(255,255,255,0.2);">
                        <i class="fas fa-cash-register fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white shadow-sm" style="background: linear-gradient(135deg, #f7971e, #ffd200); border: none;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-2">Outstanding Orders</h6>
                        <h3 class="fw-bold">{{ $outstandingOrders }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                        style="width: 60px; height: 60px; background: rgba(255,255,255,0.2);">
                        <i class="fas fa-box-open fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tanggal -->
    <form method="GET" class="mb-4 d-flex gap-3 justify-content-center align-items-center flex-wrap">
        <div>
            <label for="start_date" class="form-label">From Date:</label>
            <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="form-control" style="max-width: 200px;">
        </div>
        <div>
            <label for="end_date" class="form-label">To Date:</label>
            <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="form-control" style="max-width: 200px;">
        </div>
        <div class="align-self-end">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <!-- Grafik Penjualan -->
    <div class="card mb-4 shadow-sm flex-grow-1">
        <div class="card-header bg-primary text-white">
            Total Sales Chart
        </div>
        <div class="card-body">
            <canvas id="salesChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesData = @json($salesData);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: salesData.map(d => d.date),
            datasets: [{
                label: 'Total Penjualan',
                data: salesData.map(d => d.total),
                borderColor: 'rgba(13, 110, 253, 1)',
                backgroundColor: 'rgba(13, 110, 253, 0.5)',
                borderWidth: 1,
                borderRadius: 4,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                x: {
                    barPercentage: 0.4,
                    categoryPercentage: 0.6,
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });
</script>
@endif

@if(Auth::check() && Auth::user()->role == 'user')
<style>
    :root {
        --primary: #1a56db;
        --primary-dark: #1e3a8a;
        --secondary: #0e9f6e;
        --light: #f9fafb;
        --dark: #1f2937;
        --gray: #6b7280;
        --light-gray: #f3f4f6;
        --border: #e5e7eb;
    }
    
    body {
        min-height: 100vh;
        font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        background-color: var(--light);
        color: var(--dark);
        line-height: 1.6;
        display: flex;
        flex-direction: column;
    }

    .about-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 85vh;
        padding: 40px 20px;
        flex: 1;
    }

    .about-card {
        background: white;
        border-radius: 16px;
        padding: 60px 50px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.03), 0 1px 3px rgba(0, 0, 0, 0.05);
        text-align: center;
        max-width: 900px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--border);
    }

    .about-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .about-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .about-icon {
        width: 100px;
        height: 100px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        font-size: 2.5rem;
        color: white;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow: 0 10px 15px -3px rgba(26, 86, 219, 0.2);
        transition: all 0.3s ease;
    }

    .about-card:hover .about-icon {
        transform: rotate(5deg) scale(1.05);
    }

    .about-header {
        font-weight: 700;
        font-size: 2.5rem;
        color: var(--primary-dark);
        margin-bottom: 25px;
        position: relative;
        display: inline-block;
        letter-spacing: -0.025em;
    }

    .about-header::after {
        content: '';
        position: absolute;
        bottom: -12px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: var(--secondary);
        border-radius: 2px;
    }

    .about-text {
        font-size: 1.1rem;
        color: var(--gray);
        line-height: 1.7;
        margin-bottom: 25px;
        text-align: center;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .highlight {
        font-weight: 600;
        color: var(--primary);
        background-color: rgba(26, 86, 219, 0.08);
        padding: 3px 8px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .highlight:hover {
        background-color: rgba(26, 86, 219, 0.15);
    }

    @media (max-width: 768px) {
        .about-card {
            padding: 40px 30px;
            margin: 0 15px;
        }
        
        .about-header {
            font-size: 2rem;
        }
        
        .about-text {
            font-size: 1rem;
        }
        
        .about-icon {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
    }

    @media (max-width: 480px) {
        .about-card {
            padding: 30px 20px;
        }
        
        .about-header {
            font-size: 1.8rem;
        }
        
        .about-text {
            font-size: 0.95rem;
        }
    }
</style>

<div class="container about-wrapper">
    <div class="about-card">
        <div class="about-icon">
            <i class="fas fa-clinic-medical"></i>
        </div>
        <h2 class="about-header">About Our Application</h2>
        <p class="about-text">
          Welcome to<span class="highlight">Pharmacy Application<span> 🌿.  
         We are here to help you order medicine more easily. <strong>cfast, safe and reliable</strong>.
        </p>
        <p class="about-text">
     Through this digital system, you can easily <strong>monitor orders</strong>,  
           do <strong>online payment</strong>, and check <strong>transaction history </strong>anytime.
        </p>
        <p class="about-text">
          We are committed to providing services that<strong>transparent, efficient and user-friendly</strong>  
       in order to provide the best experience for every customer.
        </p>
    </div>
</div>
@endif

@endsection