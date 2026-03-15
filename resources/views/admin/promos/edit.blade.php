@extends('layouts.admin')
@section('title', 'Edit Promo')
@section('page-title', 'Edit Promo')

@section('content')
    <div style="max-width:640px;">
        <form action="{{ route('admin.promos.update', $promo) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Edit: {{ $promo->name }}</div>
                </div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:16px;">
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Promo Name</label>
                            <input name="name" type="text" class="form-control" value="{{ old('name', $promo->name) }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Code</label>
                            <input name="code" type="text" class="form-control" value="{{ old('code', $promo->code) }}"
                                required>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-control form-select">
                                <option value="percentage" {{ $promo->type === 'percentage' ? 'selected' : '' }}>Percentage
                                </option>
                                <option value="fixed" {{ $promo->type === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Value</label>
                            <input name="value" type="number" step="0.01" class="form-control"
                                value="{{ old('value', $promo->value) }}" required>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Valid From</label>
                            <input name="valid_from" type="date" class="form-control"
                                value="{{ $promo->valid_from->format('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Valid Until</label>
                            <input name="valid_until" type="date" class="form-control"
                                value="{{ $promo->valid_until->format('Y-m-d') }}" required>
                        </div>
                    </div>
                    <label class="form-check">
                        <input type="checkbox" name="is_active" {{ $promo->is_active ? 'checked' : '' }}>
                        <span class="fw-600">Active</span>
                    </label>
                    <div class="flex gap-8">
                        <a href="{{ route('admin.promos.index') }}" class="btn btn-outline w-full"
                            style="justify-content:center;">Cancel</a>
                        <button type="submit" class="btn btn-primary w-full" style="justify-content:center;"><i
                                class="fas fa-save"></i> Update Promo</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection