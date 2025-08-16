<div id="upcomingTrainingList" class="list-group list-group-flush">
    @forelse($upcomingTrainingCalendar as $training)
    @if(strtolower($training->jenis_training) !== 'seminar')
    <div class="list-group-item d-flex align-items-center slideInRight">
        <div class="me-3">
            <span class="badge bg-primary bg-opacity-10 text-primary">Training</span>
        </div>
        <div>
            <small class="text-muted">{{ $training->tanggal_training_formatted }}</small>
            <div>{{ $training->nama_karyawan }} - {{ $training->jenis_training }}</div>
        </div>
    </div>
    @endif
    @empty
    <div class="list-group-item">No upcoming trainings</div>
    @endforelse
</div>
<div class="d-flex justify-content-center mt-2">
    @if($upcomingTrainingCalendar->hasMorePages())
    <button id="loadMoreTrainingBtn" class="btn btn-outline-primary">Load More</button>
    @endif
</div>