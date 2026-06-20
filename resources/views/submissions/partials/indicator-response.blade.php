@php
    $indicator = $indicator ?? null;
    $indicatorDef = $indicatorDef ?? [];
    $responseType = $indicatorDef['response_type'] ?? 'text';
    $rawResponse = $indicator?->response;
    $displayResponse = match($rawResponse) {
        'yes' => 'Ya',
        'no' => 'Tidak',
        default => $rawResponse,
    };
    $items = is_array($indicator?->items) ? $indicator->items : [];
    $groupLabels = collect($indicatorDef['list_groups'] ?? [])->mapWithKeys(function ($group) {
        if (is_array($group)) {
            return [($group['key'] ?? '') => ($group['label'] ?? ($group['key'] ?? ''))];
        }
        return [$group => $group];
    });
@endphp

<div class="fw-semibold mb-2">{{ $indicatorDef['title'] }}</div>

@if(in_array($responseType, ['yes_no', 'dropdown_yes_no', 'dropdown_options', 'dropdown', 'text']))
    <div class="mb-2"><strong>Jawapan:</strong> {{ $displayResponse ?: '-' }}</div>
@elseif($responseType === 'short_text')
    <div class="mb-2"><strong>{{ $indicatorDef['title'] }}</strong> {{ $displayResponse ?: '-' }}</div>
@elseif($responseType === 'energy_saving_calc')
    <div class="mb-2">
        <strong>Butiran Penjimatan:</strong>
        <div>{{ $items['current_year'] ?? '-' }}: {{ $items['current_kwh'] ?? '-' }} kWh</div>
        <div>{{ $items['previous_year'] ?? '-' }}: {{ $items['previous_kwh'] ?? '-' }} kWh</div>
        <div><strong>Penjimatan:</strong> {{ $items['saving_kwh'] ?? '-' }} kWh</div>
    </div>
@elseif($responseType === 'year_kwh_list')
    <div class="mb-2">
        <strong>Penggunaan Mengikut Tahun:</strong>
        <ul class="mb-0">
            @forelse($items as $item)
                @php
                    $evidenceUrls = $item['evidence'] ?? ($item['url'] ?? []);
                    if (!is_array($evidenceUrls)) { $evidenceUrls = [$evidenceUrls]; }
                    $evidenceUrls = array_values(array_filter($evidenceUrls));
                @endphp
                <li>
                    {{ $item['year'] ?? '-' }}: {{ $item['value'] ?? '-' }} kWh
                    @if(!empty($evidenceUrls))
                        <span class="text-muted">- {{ implode(', ', $evidenceUrls) }}</span>
                    @endif
                    @if(!empty($item['description']))
                        <span class="text-muted">({{ $item['description'] }})</span>
                    @endif
                </li>
            @empty
                <li class="text-muted">Tiada rekod.</li>
            @endforelse
        </ul>
    </div>
@elseif(in_array($responseType, ['entry_evidence', 'list']))
    <div class="mb-2">
        <strong>Senarai item:</strong>
        <ul class="mb-0">
            @forelse($items as $item)
                @php
                    $itemText = is_array($item) ? ($item['text'] ?? '') : (string) $item;
                    $evidenceUrls = is_array($item) ? ($item['evidence'] ?? ($item['url'] ?? [])) : [];
                    if (!is_array($evidenceUrls)) { $evidenceUrls = [$evidenceUrls]; }
                    $evidenceUrls = array_values(array_filter($evidenceUrls));
                    $description = is_array($item) ? ($item['description'] ?? '') : '';
                @endphp
                <li>
                    <span>{{ $itemText ?: '-' }}</span>
                    @if(!empty($evidenceUrls))
                        <span class="text-muted">- {{ implode(', ', $evidenceUrls) }}</span>
                    @endif
                    @if(!empty($description))
                        <span class="text-muted">({{ $description }})</span>
                    @endif
                </li>
            @empty
                <li class="text-muted">Tiada rekod.</li>
            @endforelse
        </ul>
    </div>
@elseif($responseType === 'list_group')
    <div class="mb-2">
        <strong>Senarai item:</strong>
        @forelse($items as $groupKey => $groupItems)
            <div class="mt-2">
                <div class="fw-semibold">{{ $groupLabels[$groupKey] ?? $groupKey }}</div>
                <ul class="mb-0">
                    @forelse($groupItems as $groupItem)
                        @php
                            $itemText = is_array($groupItem) ? ($groupItem['text'] ?? '') : (string) $groupItem;
                            $evidenceUrls = is_array($groupItem) ? ($groupItem['evidence'] ?? ($groupItem['url'] ?? [])) : [];
                            if (!is_array($evidenceUrls)) { $evidenceUrls = [$evidenceUrls]; }
                            $evidenceUrls = array_values(array_filter($evidenceUrls));
                            $description = is_array($groupItem) ? ($groupItem['description'] ?? '') : '';
                        @endphp
                        <li>
                            <span>{{ $itemText ?: '-' }}</span>
                            @if(!empty($evidenceUrls))
                                <span class="text-muted">- {{ implode(', ', $evidenceUrls) }}</span>
                            @endif
                            @if(!empty($description))
                                <span class="text-muted">({{ $description }})</span>
                            @endif
                        </li>
                    @empty
                        <li class="text-muted">Tiada rekod.</li>
                    @endforelse
                </ul>
            </div>
        @empty
            <div class="text-muted">Tiada rekod.</div>
        @endforelse
    </div>
@else
    <div class="mb-2"><strong>Jawapan:</strong> {{ $displayResponse ?: '-' }}</div>
@endif

@if(!empty($indicator?->sdg_tag))
    <div class="mb-2"><strong>SDG:</strong> {{ $indicator->sdg_tag }}</div>
@endif
@if(!empty($indicator?->comment))
    <div class="mb-2"><strong>Komen:</strong> {{ $indicator->comment }}</div>
@endif

@if(!empty($indicator?->evidence))
    <div class="indicator-evidence">
        <strong>Bukti:</strong>
        <ul class="mb-0 ps-3">
            @foreach($indicator->evidence as $evidence)
                <li>
                    @if($evidence->evidence_type === 'url')
                        <a href="{{ $evidence->url }}" target="_blank">{{ $evidence->url }}</a>
                        @if(!empty($evidence->description))
                            <span class="text-muted">- {{ preg_replace('/^\[group:[^\]]+\]\s*/', '', $evidence->description) }}</span>
                        @endif
                    @else
                        <a href="{{ asset('storage/'.$evidence->path) }}" target="_blank">{{ $evidence->filename }}</a>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
