@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @elseif(session('error'))
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="fas fa-times-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4 py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-capsules me-2"></i> Add New Medicine
                    </h6>
                </div>
                <div class="card-body px-4 py-4 small">
                    <form action="{{ route('medicines.store') }}" method="POST">
                        @csrf

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror"
                                   id="name" name="name" placeholder="Medicine Name" value="{{ old('name') }}" required>
                            <label for="name">Medicine Name</label>
                            @error('name')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select form-select-sm @error('type') is-invalid @enderror" id="type" name="type">
                                <option value="">Select Type</option>
                                @foreach($types as $type)
                                    <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="type">Medicine Type</label>
                            @error('type')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control form-control-sm @error('stock') is-invalid @enderror"
                                   id="stock" name="stock" placeholder="Stock" value="{{ old('stock') }}" min="0" required>
                            <label for="stock">Stock</label>
                            @error('stock')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control form-control-sm @error('minimum_stock') is-invalid @enderror"
                                   id="minimum_stock" name="minimum_stock" placeholder="Minimum Stock" value="{{ old('minimum_stock') }}" min="0" required>
                            <label for="minimum_stock">Minimum Stock</label>
                            @error('minimum_stock')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold small">Price (Rp)</label>
                            <div class="input-group input-group-sm has-validation">
                                <span class="input-group-text">Rp</span>
                                <input type="number" step="0.01"
                                       class="form-control @error('price') is-invalid @enderror"
                                       id="price" name="price" placeholder="000000"
                                       value="{{ old('price') }}" min="0" required>
                                @error('price')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between pt-2">
                            <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="fas fa-arrow-left me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success btn-sm px-3">
                                <i class="fas fa-save me-1"></i> Save Medicine
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
