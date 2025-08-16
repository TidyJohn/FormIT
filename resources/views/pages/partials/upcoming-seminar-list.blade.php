<div id="upcomingSeminarList" class="list-group list-group-flush" style="max-height: 263px; overflow-y: auto;">
    @forelse($upcomingSeminarCalendar as $seminar)
    <div class="list-group-item d-flex align-items-center slideInRight">
        <div class="me-3">
            <span class="badge bg-info bg-opacity-10 text-info">Seminar</span>
        </div>
        <div>
            <small class="text-muted">{{ $seminar->tanggal_seminar_formatted }}</small>
            <div>{{ $seminar->judul_seminar }}</div>
        </div>
    </div>
    @empty
    <div class="list-group-item">No upcoming seminars</div>
    @endforelse
</div>
<div class="d-flex justify-content-center mt-2">
    @if($upcomingSeminarCalendar->hasMorePages())
    <button id="loadMoreSeminarBtn" class="btn btn-outline-primary">Load More</button>
    @endif
</div>