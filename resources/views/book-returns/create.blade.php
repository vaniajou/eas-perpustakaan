@extends('layouts.app')

@section('title', 'Proses Pengembalian Buku')

@section('content')
<div class="container py-4">
    <x-alert />

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0">Proses Pengembalian Buku</h2>
                <a href="{{ route('book-returns.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            @if ($activeBorrowings->isEmpty())
                <div class="alert alert-info">
                    Saat ini tidak ada peminjaman berstatus <strong>dipinjam</strong> yang menunggu pengembalian.
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('book-returns.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="borrowing_id" class="form-label fw-semibold">
                                    Pilih Peminjaman Aktif (Status: Dipinjam) <span class="text-danger">*</span>
                                </label>
                                <select name="borrowing_id" id="borrowing_id"
                                        class="form-select @error('borrowing_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Data Peminjaman --</option>
                                    @foreach ($activeBorrowings as $borrowing)
                                        @php
                                            $dueFormatted = \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y');
                                            $borrowFormatted = \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y');
                                            $isLateToday = \Carbon\Carbon::today()->gt(\Carbon\Carbon::parse($borrowing->due_date)->startOfDay());
                                        @endphp
                                        <option value="{{ $borrowing->id }}"
                                                data-due-date="{{ \Carbon\Carbon::parse($borrowing->due_date)->format('Y-m-d') }}"
                                                {{ (string) old('borrowing_id') === (string) $borrowing->id ? 'selected' : '' }}>
                                            [{{ $borrowing->member->member_code ?? '-' }}] {{ $borrowing->member->name ?? '-' }}
                                            — {{ $borrowing->book->title ?? '-' }}
                                            (Pinjam: {{ $borrowFormatted }} | Jatuh Tempo: {{ $dueFormatted }}{{ $isLateToday ? ' - TERLAMBAT' : '' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('borrowing_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="return_date" class="form-label fw-semibold">
                                    Tanggal Pengembalian <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="return_date" id="return_date"
                                       value="{{ old('return_date', now()->format('Y-m-d')) }}"
                                       class="form-control @error('return_date') is-invalid @enderror" required>
                                @error('return_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-light border mb-3" id="fine-preview-box">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-semibold">Estimasi Denda Keterlambatan:</span>
                                        <div class="small text-muted">Tarif Rp 2.000/hari jika melewati jatuh tempo (dihitung ulang secara akurat di server).</div>
                                    </div>
                                    <span class="badge bg-secondary fs-6" id="fine-preview-badge">Rp 0</span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="notes" class="form-label fw-semibold">Catatan Pengembalian (Opsional)</label>
                                <textarea name="notes" id="notes" rows="3"
                                          class="form-control @error('notes') is-invalid @enderror"
                                          placeholder="Contoh: Kondisi buku baik / terlambat 2 hari">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('book-returns.index') }}" class="btn btn-light border">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Pengembalian</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const borrowingSelect = document.getElementById('borrowing_id');
    const returnDateInput = document.getElementById('return_date');
    const badge = document.getElementById('fine-preview-badge');

    if (!borrowingSelect || !returnDateInput || !badge) return;

    function updateFinePreview() {
        const selectedOption = borrowingSelect.options[borrowingSelect.selectedIndex];
        const dueDateStr = selectedOption ? selectedOption.getAttribute('data-due-date') : null;
        const returnDateStr = returnDateInput.value;

        if (!dueDateStr || !returnDateStr) {
            badge.textContent = 'Rp 0';
            badge.className = 'badge bg-secondary fs-6';
            return;
        }

        const dueDate = new Date(dueDateStr + 'T00:00:00');
        const returnDate = new Date(returnDateStr + 'T00:00:00');

        if (returnDate > dueDate) {
            const diffDays = Math.round((returnDate - dueDate) / (1000 * 60 * 60 * 24));
            const fine = diffDays * 2000;
            badge.textContent = 'Rp ' + fine.toLocaleString('id-ID') + ' (' + diffDays + ' hari)';
            badge.className = 'badge bg-danger fs-6';
        } else {
            badge.textContent = 'Rp 0 (Tepat Waktu)';
            badge.className = 'badge bg-success fs-6';
        }
    }

    borrowingSelect.addEventListener('change', updateFinePreview);
    returnDateInput.addEventListener('change', updateFinePreview);
    updateFinePreview();
});
</script>
@endsection