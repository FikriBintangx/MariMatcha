@extends('layouts.admin')
@section('title', 'Create Promo')
@section('page-title', 'Create Promo')

@section('content')
    <div style="max-width:640px;">
        <form action="{{ route('admin.promos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Promo Details</div>
                </div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:16px;">
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Promo Name *</label>
                            <input name="name" type="text" class="form-control" value="{{ old('name') }}" required
                                placeholder="e.g. Spring Sale">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Voucher Code *</label>
                            <input name="code" type="text" class="form-control" value="{{ old('code') }}" required
                                placeholder="e.g. SPRING10" style="text-transform:uppercase;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"
                            placeholder="Promo description...">{{ old('description') }}</textarea>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Discount Type</label>
                            <select name="type" class="form-control form-select">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount ($)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Discount Value *</label>
                            <input name="value" type="number" step="0.01" class="form-control" value="{{ old('value') }}"
                                required placeholder="e.g. 15">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Min Purchase ($)</label>
                            <input name="min_purchase" type="number" step="0.01" class="form-control"
                                value="{{ old('min_purchase', 0) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Max Discount ($)</label>
                            <input name="max_discount" type="number" step="0.01" class="form-control"
                                value="{{ old('max_discount') }}" placeholder="Leave empty = unlimited">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Valid From *</label>
                            <input name="valid_from" type="date" class="form-control"
                                value="{{ old('valid_from', now()->format('Y-m-d')) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Valid Until *</label>
                            <input name="valid_until" type="date" class="form-control" value="{{ old('valid_until') }}"
                                required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Usage Limit (optional)</label>
                        <input name="usage_limit" type="number" class="form-control" value="{{ old('usage_limit') }}"
                            placeholder="Leave empty = unlimited">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Banner Image (optional)</label>
                        <input name="banner" type="file" accept="image/*" class="form-control">
                    </div>
                    <label class="form-check">
                        <input type="checkbox" name="is_active" checked>
                        <span class="fw-600">Active immediately</span>
                    </label>
                    <div class="flex gap-8">
                        <a href="{{ route('admin.promos.index') }}" class="btn btn-outline w-full"
                            style="justify-content:center;">Cancel</a>
                        <button type="submit" class="btn btn-primary w-full" style="justify-content:center;"><i
                                class="fas fa-save"></i> Create Promo</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection