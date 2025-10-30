@extends('layouts.app')

@section('content')
    <h3>Add New Item</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('items.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Item Code</label>
            <input name="item_code" value="{{ old('item_code') }}" class="form-control" maxlength="6" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Item Name</label>
            <input name="item_name" value="{{ old('item_name') }}" class="form-control" maxlength="50" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input name="quantity" type="number" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Expired Date</label>
            <input name="expired_date" type="date" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Note</label>
            <input name="note" class="form-control" maxlength="60">
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
