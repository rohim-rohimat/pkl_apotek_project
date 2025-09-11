@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Edit Order</h3>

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
            <form action="{{ route('orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="medicine_id" class="form-label">Medicine Name</label>
                    <select class="form-select @error('medicine_id') is-invalid @enderror" id="medicine_id" name="medicine_id" required>
                        @foreach($medicines as $medicine)
                            <option value="{{ $medicine->id }}" 
                                data-price="{{ $medicine->price }}"
                                {{ old('medicine_id', $order->medicine_id) == $medicine->id ? 'selected' : '' }}>
                                {{ $medicine->name }} (Price: Rp {{ number_format($medicine->price, 0, ',', '.') }} | Stock: {{ $medicine->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('medicine_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Purchase Quantity</label>
                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                           id="quantity" name="quantity" 
                           value="{{ old('quantity', $order->quantity) }}" min="1" required>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
