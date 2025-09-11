@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Add New Order</h3>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="medicine_id" class="form-label">Medicine Name</label>
                    <select class="form-select @error('medicine_id') is-invalid @enderror" id="medicine_id" name="medicine_id" required>
                        <option value="">Choose medicine</option>
                        @foreach($medicines as $medicine)
                            <option value="{{ $medicine->id }}" 
                                data-price="{{ $medicine->price }}"
                                {{ old('medicine_id') == $medicine->id ? 'selected' : '' }}>
                                {{ $medicine->name }} (Price: Rp {{ number_format($medicine->price, 0, ',', '.') }} | Stock: {{ $medicine->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('medicine_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                           id="quantity" name="quantity" 
                           value="{{ old('quantity') }}" min="1" required>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <div class="form-control-plaintext" id="priceDisplay">
                        Rp 0
                    </div>
                    <input type="hidden" id="price_each" name="price_each">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('medicine_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || 0;
        
        document.getElementById('priceDisplay').textContent = 'Rp ' + parseInt(price).toLocaleString('id-ID');
        document.getElementById('price_each').value = price;
    });

    // Initialize price if there's old input
    window.addEventListener('DOMContentLoaded', function() {
        const medicineSelect = document.getElementById('medicine_id');
        if (medicineSelect.value) {
            medicineSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection
