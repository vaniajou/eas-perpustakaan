{{-- Form bersama untuk tambah & edit anggota. $member = null saat tambah. --}}
<div class="row g-3">
    <div class="col-md-4">
        <label for="member_code" class="form-label">Kode Anggota <span class="text-danger">*</span></label>
        <input type="text" name="member_code" id="member_code"
               class="form-control @error('member_code') is-invalid @enderror"
               value="{{ old('member_code', $member->member_code ?? '') }}" placeholder="contoh: M007">
        @error('member_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $member->name ?? '') }}">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" id="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $member->email ?? '') }}">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">No. Telepon <span class="text-danger">*</span></label>
        <input type="text" name="phone" id="phone"
               class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $member->phone ?? '') }}" placeholder="08xxxxxxxxxx">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
        <textarea name="address" id="address" rows="3"
                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $member->address ?? '') }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
