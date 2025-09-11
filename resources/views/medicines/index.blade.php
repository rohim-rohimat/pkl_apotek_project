@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">💊 Medicine Inventory</h2>

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">
            {{-- Tombol Add Medicine --}}
            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold">List of Medicines</h5>
                <a href="{{ route('medicines.create') }}" class="btn btn-primary rounded-pill px-4">
                    ➕ Add Medicine
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-primary text-dark">
                        <tr>
                            <th>No</th>
                            <th>Medicine Name</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($medicines as $index => $medicine)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $medicine->name }}</td>
                            <td>{{ $medicine->stock }}</td>
                            <td>Rp {{ number_format($medicine->price, 0, ',', '.') }}</td>
                         

                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('medicines.edit', $medicine->id) }}"
                                        class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                        Edit
                                    </a>
                                    <form action="{{ route('medicines.destroy', $medicine->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                            onclick="return confirm('Are you sure you want to delete this medicine?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="bi bi-inbox"></i> No medicine data available.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $medicines->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- Custom Table Style (opsional biar konsisten) --}}
<style>
    .table td, .table th {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.85rem;
    }
</style>
@endsection
