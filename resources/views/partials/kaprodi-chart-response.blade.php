{{-- Waktu tanggapan diurutkan dari paling cepat. Variabel: $labels, $values, $teks, $color, $ariaLabel --}}
@php
    $rows = collect($labels)
        ->values()
        ->map(fn (string $label, int $index): array => [
            'name' => $label,
            'value' => (float) ($values[$index] ?? 0),
            'text' => (string) ($teks[$index] ?? '-'),
        ])
        ->sortBy('value')
        ->values();
    $maximum = max(1, (float) $rows->max('value'));
    $midpoint = round($maximum / 2, 1);
    $maximumLabel = number_format($maximum, 1, ',', '.');
    $midpointLabel = number_format($midpoint, 1, ',', '.');
@endphp

@if ($rows->isEmpty())
    <p class="dsh-chart-empty">Belum ada data tanggapan untuk ditampilkan.</p>
@else
    <div class="kp-response-chart" role="group" aria-label="{{ $ariaLabel }}">
        <div class="kp-response-scale" aria-hidden="true">
            <span class="kp-response-scale-spacer"></span>
            <div class="kp-response-scale-values">
                <span>0 hari</span>
                <span>{{ $midpointLabel }} hari</span>
                <span>{{ $maximumLabel }} hari</span>
            </div>
            <span class="kp-response-scale-end"></span>
        </div>
        <ol class="kp-response-list">
            @foreach ($rows as $row)
                @php
                    $width = min(100, (float) $row['value'] / $maximum * 100);
                @endphp
                <li class="kp-response-row">
                    <span class="kp-response-name">{{ $row['name'] }}</span>
                    <span class="kp-response-meter" role="img" aria-label="{{ $row['name'] }}: {{ $row['text'] }}">
                        <span class="kp-response-fill" style="width: {{ number_format($width, 2, '.', '') }}%; min-width: {{ $row['value'] > 0 ? '3px' : '0' }}; background: {{ $color }}"></span>
                    </span>
                    <strong class="kp-response-value">{{ $row['text'] }}</strong>
                </li>
            @endforeach
        </ol>
        <p class="kp-response-caption">Urutan dari tanggapan tercepat ke paling lama.</p>
    </div>
@endif
