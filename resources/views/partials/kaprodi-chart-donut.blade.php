{{-- Diagram donat untuk ringkasan nilai. Variabel: $items [[name, color, value]], $ariaLabel --}}
@php
    $items = collect($items)->map(fn (array $item): array => [
        'name' => (string) $item['name'],
        'color' => (string) $item['color'],
        'value' => max(0, (int) $item['value']),
    ])->all();
    $total = array_sum(array_column($items, 'value'));
    $cursor = 0.0;
    $stops = [];

    foreach ($items as $item) {
        if ($item['value'] === 0) {
            continue;
        }

        $start = $cursor / $total * 100;
        $cursor += $item['value'];
        $end = $cursor / $total * 100;
        $stops[] = $item['color'].' '.number_format($start, 2, '.', '').'% '.number_format($end, 2, '.', '').'%';
    }
@endphp

@if ($total === 0)
    <p class="dsh-chart-empty">Belum ada data status bimbingan pada periode ini.</p>
@else
    <div class="kp-donut-chart">
        <div class="kp-donut-visual" role="img" aria-label="{{ $ariaLabel }}" style="background: conic-gradient({{ implode(', ', $stops) }});">
            <span class="kp-donut-center">
                <strong class="kp-donut-total">{{ $total }}</strong>
                <span class="kp-donut-caption">pengajuan</span>
            </span>
        </div>
        <ul class="kp-donut-legend" aria-label="Rincian status bimbingan">
            @foreach ($items as $item)
                <li>
                    <i style="background: {{ $item['color'] }}" aria-hidden="true"></i>
                    <span>{{ $item['name'] }}</span>
                    <strong>{{ $item['value'] }}</strong>
                </li>
            @endforeach
        </ul>
    </div>
@endif
