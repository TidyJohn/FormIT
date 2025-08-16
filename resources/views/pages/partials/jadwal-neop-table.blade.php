@if($jadwalNeop && $jadwalNeop->isNotEmpty())
<div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
        <thead>
            <tr>
                <th>Nama Karyawan</th>
                <th>Tanggal Training</th>
                <th>Status Training</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwalNeop as $jadwal)
            <tr>
                <td>{{ $jadwal->nama_karyawan }}</td>
                <td>{{ $jadwal->tanggal_training->format('Y-m-d') }}</td>
                <td>{{ $jadwal->status_training }}</td>
                <td>
                    <a href="{{ route('trainings.show', $jadwal->id) }}"
                        class="btn btn-sm btn-outline-info px-2" title="View">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="d-flex justify-content-end">
    {{ $jadwalNeop->links() }}
</div>
@else
<div class="d-flex flex-column align-items-center justify-content-center text-muted py-4" style="min-height: 80px; background-color: rgba(255,255,255,0.05); border-radius: 0.5rem; animation: fadeInUp 0.5s ease;">
    <i class="bi bi-calendar-x fs-2 mb-2"></i>
    <span class="fw-semibold" style="font-size: 1.1rem;">Tidak ada jadwal NEOP saat ini.</span>
</div>
@endif