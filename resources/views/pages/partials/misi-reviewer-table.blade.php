@if($misiReviewer->count() > 0)
<div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
        <thead>
            <tr>
                <th>Nama Reviewer</th>
                <th>Jenis Training</th>
                <th>Reviewer</th>
                <th>Status Training</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($misiReviewer as $training)
            @if($training->status_approval !== 'approved' && strtolower($training->status_training) !== 'drafted' && in_array(strtolower($training->status_training), ['new', 'dalam training', 'selesai training']))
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
                <td>{{ $training->reviewer ? $training->reviewer->nama_reviewers : '-' }}</td>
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
                    @if($status === 'new')
                    <span class="badge {{ $badgeClass }}">Belum Di Train</span>
                    @else
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($training->status_training) }}</span>
                    @endif
                </td>
                <td>
                    @php
                    $isDisabled = in_array($status, ['new', 'dalam training']);
                    @endphp
                    <a href="{{ $isDisabled ? '#' : route('trainings.show', $training->id) }}"
                        class="btn btn-sm btn-success {{ $isDisabled ? 'disabled' : '' }}" title="View" @if($isDisabled) tabindex="-1" aria-disabled="true" @endif>
                        View
                    </a>
                </td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
</div>
<div class="d-flex justify-content-end">
    {{ $misiReviewer->links() }}
</div>
@else
<div class="text-muted text-center py-4">
    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
    Tidak ada yang perlu di review.
</div>
@endif