@if($misiTrainer->count() > 0)
<div class="table-responsive rounded-3 shadow-sm">
    <table class="table table-striped align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Nama Peserta</th>
                <th>Jenis Training</th>
                <th>Trainer</th>
                <th>Status Training</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($misiTrainer as $training)
            @if($training->status_approval !== 'approved' && strtolower($training->status_training) !== 'drafted')
            <tr>
                <td>{{ $training->nama_karyawan }}</td>
                <td>
                    @if($training->jenis_training === 'Belting')
                    @php
                    $beltType = strtolower($training->tipe_belting ?? '');
                    $badgeClass = 'bg-secondary';
                    if ($beltType === 'white') {
                    $badgeClass = 'bg-light text-dark';
                    } elseif ($beltType === 'green') {
                    $badgeClass = 'bg-success';
                    } elseif ($beltType === 'black') {
                    $badgeClass = 'bg-dark text-light';
                    }
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $training->jenis_training }} - {{ $training->tipe_belting }}</span>
                    @else
                    {{ $training->jenis_training }}
                    @endif
                </td>
                <td>{{ $training->trainer ? $training->trainer->nama_trainer : '-' }}</td>
                <td>
                    @php
                    $status = strtolower($training->status_training);
                    $badgeClass = 'bg-secondary bg-opacity-10 text-secondary';
                    if ($status === 'dalam training') {
                    $badgeClass = 'bg-info bg-opacity-10 text-info';
                    } elseif ($status === 'selesai training') {
                    $badgeClass = 'bg-success bg-opacity-10 text-success';
                    } elseif ($status === 'new') {
                    $badgeClass = 'bg-warning bg-opacity-10 text-warning';
                    } elseif ($status === 'status training') {
                    $badgeClass = 'bg-primary bg-opacity-10 text-primary';
                    }
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($training->status_training) }}</span>
                </td>
                <td>
                    @if($training->jenis_training === 'Belting')
                    @php
                    $isSelesai = strtolower($training->status_training) === 'selesai training';
                    $disabledClass = $isSelesai ? 'disabled' : '';
                    $ariaDisabled = $isSelesai ? 'true' : 'false';
                    @endphp
                    <a href="{{ $training->scoring_route }}" class="btn btn-sm btn-success {{ $disabledClass }}" @if($isSelesai) tabindex="-1" aria-disabled="true" @endif>Scoring</a>
                    @else
                    <span class="text-muted">N/A</span>
                    @endif
                </td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
</div>
<div class="d-flex justify-content-end mt-3">
    {{ $misiTrainer->links() }}
</div>
@else
<div class="text-muted text-center py-4">
    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
    Tidak ada peserta training.
</div>
@endif