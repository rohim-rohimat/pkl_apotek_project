@extends('layouts.app')

@section('content')
<div class="container">
<div class="card shadow-sm border-0 rounded-4">
<div class="card-body p-4">
<h3 class="fw-bold mb-3 text-success">Help & Support 📖</h3>

<p class="text-muted">Here are some guidelines for using the app:</p>
<ol>
<li><strong>Log in</strong> using your account to start using the app.</li>
<li><strong>Customers</strong> can order medications through the <em>Orders</em> menu.</li>
<li><strong>Admins</strong> can manage medication data in the <em>Medicines</em> menu.</li>
<li>Use the menu <em>Payment History</em> to view your transaction history.</li>
</ol>

<div class="alert alert-info mt-4 rounded-4 shadow-sm">
<i class="fas fa-envelope me-2"></i>
If you encounter any issues, please contact the admin at <strong>support@medicineapp.com</strong>
</div>
</div>
</div>
</div>
@endsection