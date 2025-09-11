@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">
                <i class="fas fa-edit me-2"></i>
                Edit Medicine: {{ $medicine->name }}
            </h2>
        </div>
        <div class="card-body">

            {{-- Notifikasi stok menipis --}}
            @if($medicine->stock < $medicine->minimum_stock)
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Stok <strong>{{ $medicine->stock }}</strong> menipis! 
                    Batas minimum adalah <strong>{{ $medicine->minimum_stock }}</strong>.
                </div>
            @endif

            <form action="{{ route('medicines.update', $medicine->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- Nama Obat --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Medicine Name *</label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $medicine->name) }}" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tipe Obat --}}
                <div class="mb-3">
                    <label for="type" class="form-label">Medicine Type</label>
                    <select class="form-select @error('type') is-invalid @enderror" 
                            id="type" name="type">
                        <option value="">Select Type</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" 
                                {{ old('type', $medicine->type) == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Stok --}}
                <div class="mb-3">
                    <label for="stock" class="form-label">Current Stock *</label>
                    <input type="number" 
                           class="form-control @error('stock') is-invalid @enderror" 
                           id="stock" 
                           name="stock" 
                           value="{{ old('stock', $medicine->stock) }}" 
                           min="0" 
                           required>
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Minimum Stok --}}
                <div class="mb-3">
                    <label for="minimum_stock" class="form-label">Minimum Stock *</label>
                    <input type="number" 
                           class="form-control @error('minimum_stock') is-invalid @enderror" 
                           id="minimum_stock" 
                           name="minimum_stock" 
                           value="{{ old('minimum_stock', $medicine->minimum_stock) }}" 
                           min="1" 
                           required>
                    @error('minimum_stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label for="price" class="form-label">Unit Price (Rp) *</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" step="0.01" 
                               class="form-control @error('price') is-invalid @enderror" 
                               id="price" 
                               name="price" 
                               value="{{ old('price', $medicine->price) }}" 
                               min="0" 
                               required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('medicines.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Medicine
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
