<div class="card mb-5">
    <div class="card-body text-center">
        <h5 class="card-title">
            {{ $schedule->title }}
            <span class="badge bg-primary ms-2">Ukupno sati: {{ $totalHours }}</span>
        </h5>
    </div>
    <ul class="list-group list-group-flush">
        @for ($d = 1; $d <= 31; $d++)
            @php
                $dayData = $days[$d] ?? null;
                $shift = $dayData->shift ?? '';
                $note = $dayData->note ?? '';
            @endphp
            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                <span>{{ str_pad($d, 2, '0', STR_PAD_LEFT) }}.{{ str_pad($schedule->month, 2, '0', STR_PAD_LEFT) }}.</span>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <input type="text" class="form-control form-control-sm day-input" data-day="{{ $d }}" value="{{ $shift }}" style="max-width:100px; text-align:center;">
                    @foreach (['07-19','19-07','OFF'] as $s)
                        <button type="button"
                                class="btn btn-sm shift-btn {{ $shift == $s ? 'btn-success' : 'btn-outline-secondary' }}"
                                data-value="{{ $s }}">{{ $s }}</button>
                    @endforeach
                    <input type="text" class="form-control form-control-sm note-input" data-day="{{ $d }}" placeholder="-" value="{{ $note }}" style="max-width:185px; opacity:0.7;">
                </div>
            </li>
        @endfor
    </ul>
</div>
