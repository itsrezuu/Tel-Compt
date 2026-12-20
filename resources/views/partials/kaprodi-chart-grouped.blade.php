{{-- Grafik batang berkelompok. Variabel: $labels, $series [[name,color,values]], $ariaLabel --}}
@php
    $labels = array_values($labels);
    $series = collect($series)->map(fn (array $item): array => [
        'name' => (string) $item['name'],
        'color' => (string) $item['color'],
        'values' => array_map('floatval', array_slice(array_pad($item['values'], count($labels), 0), 0, count($labels))),
    ])->all();
    $maximum = collect($series)->flatMap(fn (array $item): array => $item['values'])->push(1)->max();
@endphp

@if ($labels === [])
    <p class="dsh-chart-empty">Belum ada aktivitas untuk ditampilkan.</p>
@else
    <div class="kp-grouped-chart">
        <ul class="kp-grouped-legend" aria-label="Jenis aktivitas">
            @foreach ($series as $item)
                <li><i style="background: {{ $item['color'] }}" aria-hidden="true"></i>{{ $item['name'] }}</li>
            @endforeach
        </ul>
        <div class="kp-grouped-list" role="group" aria-label="{{ $ariaLabel }}">
            @foreach ($labels as $index => $label)
                <div class="kp-grouped-row" aria-label="{{ $label }}">
                    <span class="kp-grouped-name">{{ $label }}</span>
                    <div class="kp-grouped-values">
                        @foreach ($series as $item)
                            @php
                                $value = (float) ($item['values'][$index] ?? 0);
                                $width = number_format($value / $maximum * 100, 2, '.', '');
                            @endphp
                            <div class="kp-grouped-value">
                                <span class="kp-grouped-track" role="img" aria-label="{{ $item['name'] }}: {{ $value }}">
                                    <span style="width: {{ $width }}%; background: {{ $item['color'] }}"></span>
                                </span>
                                <strong>{{ $value }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
