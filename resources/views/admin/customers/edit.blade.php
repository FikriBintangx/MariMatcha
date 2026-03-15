@extends('layouts.admin')
@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')

@section('content')
    <div class="mb-32">
        <div class="flex items-center gap-12 mb-16">
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline" style="width: 40px; height: 40px; padding: 0;"><i class="fas fa-arrow-left"></i></a>
            <div>
                <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin:0;">Edit Customer Data</h1>
                <p class="text-muted" style="font-size: 14px; font-weight: 500; margin:0; margin-top:4px;">Perbarui informasi kontak dan alamat pelanggan pengiriman pelanggan.</p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
        @csrf @method('PUT')
        
        <div class="card p-24 max-w-4xl">
            <h3 style="font-size: 16px; font-weight: 800; border-bottom: 2px solid var(--border); padding-bottom: 16px; margin-bottom: 24px;">Customer Information</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                <div class="flex flex-col gap-8">
                    <label class="text-xs fw-800 text-muted uppercase tracking-wider">Full Name <span class="text-danger">*</span></label>
                    <input name="name" type="text" class="btn btn-outline" value="{{ old('name', $customer->name) }}" required style="text-align: left; background: white; padding: 12px 16px;">
                </div>
                <div class="flex flex-col gap-8">
                    <label class="text-xs fw-800 text-muted uppercase tracking-wider">Email Address <span class="text-danger">*</span></label>
                    <input name="email" type="email" class="btn btn-outline" value="{{ old('email', $customer->email) }}" required style="text-align: left; background: white; padding: 12px 16px;">
                </div>
            </div>

            <div class="flex flex-col gap-8 margin-bottom: 24px;">
                <label class="text-xs fw-800 text-muted uppercase tracking-wider">Phone Number</label>
                <input name="phone" type="text" class="btn btn-outline" value="{{ old('phone', $customer->phone) }}" style="text-align: left; background: white; padding: 12px 16px;">
            </div>

            <h3 style="font-size: 16px; font-weight: 800; border-bottom: 2px solid var(--border); padding-bottom: 16px; margin-bottom: 24px; margin-top: 40px;">Shipping Location</h3>

            <div class="flex flex-col gap-8 margin-bottom: 24px;">
                <label class="text-xs fw-800 text-muted uppercase tracking-wider">Street Address</label>
                <textarea name="address" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; min-height: 100px;">{{ old('address', $customer->address) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 40px; margin-top:24px;">
                <div class="flex flex-col gap-8">
                    <label class="text-xs fw-800 text-muted uppercase tracking-wider">City</label>
                    <input name="city" type="text" class="btn btn-outline" value="{{ old('city', $customer->city) }}" style="text-align: left; background: white; padding: 12px 16px;">
                </div>
                <div class="flex flex-col gap-8">
                    <label class="text-xs fw-800 text-muted uppercase tracking-wider">Postal Code</label>
                    <input name="postal_code" type="text" class="btn btn-outline" value="{{ old('postal_code', $customer->postal_code) }}" style="text-align: left; background: white; padding: 12px 16px;">
                </div>
            </div>

            <div class="border-top pt-20 flex justify-end gap-12">
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline px-24 py-12">Batalkan</a>
                <button type="submit" class="btn btn-primary px-24 py-12"><i class="fas fa-save mr-2"></i> Simpan Perubahan</button>
            </div>
        </div>
    </form>
@endsection