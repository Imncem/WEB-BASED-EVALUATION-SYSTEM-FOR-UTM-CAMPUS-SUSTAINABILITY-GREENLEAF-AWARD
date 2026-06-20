@extends('layouts.app')

@section('content')
@php
    $indicatorMap = $indicatorMap ?? collect();
@endphp

<style>
    :root {
        --primary-color: #4f46e5;
        --primary-dark: #4338ca;
        --secondary-color: #06b6d4;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --light-bg: #f8fafc;
        --soft-bg: #f1f5f9;
        --border-color: #e2e8f0;
        --text-muted: #64748b;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    }

    .page-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 2rem;
        border-radius: 1rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-lg);
    }

    .page-header h1 {
        font-size: 1.875rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .page-header p {
        opacity: 0.95;
        font-size: 0.95rem;
    }

    .form-card {
        background: white;
        border-radius: 1rem;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .form-card:hover {
        box-shadow: var(--shadow-md);
    }

    .form-card-body {
        padding: 2rem;
    }

    .nav-tabs {
        border: none;
        background: white;
        padding: 1rem;
        border-radius: 1rem;
        box-shadow: var(--shadow-sm);
        margin-bottom: 2rem;
        flex-wrap: nowrap;
        overflow-x: auto;
    }

    .nav-tabs .nav-item {
        margin-bottom: 0;
    }

    .nav-tabs .nav-link {
        border: none;
        color: var(--text-muted);
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .nav-tabs .nav-link:hover {
        background: var(--soft-bg);
        color: var(--primary-color);
    }

    .nav-tabs .nav-link.active {
        background: var(--primary-color);
        color: white;
        box-shadow: var(--shadow-sm);
    }

    .section-card {
        border: none !important;
        border-radius: 1rem;
        overflow: hidden;
    }

    .section-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border: none;
        padding: 1.5rem;
        border-bottom: 2px solid var(--border-color);
    }

    .section-card .card-header h2 {
        color: #1e293b;
        font-weight: 600;
    }

    .subsection-card {
        border-radius: 0.75rem;
        border: 1px solid var(--border-color);
        background: white;
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .subsection-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }

    .subsection-card .card-header {
        background: linear-gradient(135deg, #fafafa 0%, #f5f5f5 100%);
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .subsection-card .card-header h3 {
        color: #334155;
        font-weight: 600;
        margin: 0;
    }

    .indicator-box {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .indicator-box:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--secondary-color);
    }

    .indicator-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
    }

    .indicator-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .indicator-subtitle {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .badge-score {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
        padding: 0.375rem 0.875rem;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.8125rem;
        box-shadow: var(--shadow-sm);
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    .form-control, .form-select {
        border: 2px solid var(--border-color);
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
        transition: all 0.3s ease;
        font-size: 0.9375rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .btn-evidence-toggle {
        background: white;
        border: 2px solid var(--border-color);
        color: var(--primary-color);
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .btn-evidence-toggle:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .evidence-section {
        background: var(--soft-bg);
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-top: 1.5rem;
        border: 1px dashed var(--border-color);
    }

    .entry-item {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 0.75rem;
        transition: all 0.3s ease;
    }

    .entry-item:hover {
        border-color: var(--primary-color);
        box-shadow: var(--shadow-sm);
    }

    .btn-add {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 0.5rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }

    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .btn-remove {
        background: white;
        border: 2px solid var(--danger-color);
        color: var(--danger-color);
        padding: 0.375rem 0.875rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .btn-remove:hover {
        background: var(--danger-color);
        color: white;
    }

    .btn-primary-submit {
        background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        color: white;
        border: none;
        padding: 0.875rem 2.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 1rem;
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
    }

    .btn-primary-submit:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .status-radio-group {
        background: var(--soft-bg);
        padding: 1rem;
        border-radius: 0.5rem;
        display: inline-flex;
        gap: 1rem;
    }

    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .living-lab-list {
        background: var(--soft-bg);
        padding: 1rem;
        border-radius: 0.5rem;
        border-left: 4px solid var(--secondary-color);
    }

    .living-lab-list ol {
        margin: 0;
        padding-left: 1.25rem;
    }

    .living-lab-list li {
        padding: 0.25rem 0;
        color: #334155;
    }

    .bg-soft {
        background-color: var(--light-bg) !important;
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .indicator-box {
        animation: fadeIn 0.3s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .form-card-body {
            padding: 1.25rem;
        }

        .nav-tabs {
            padding: 0.75rem;
        }

        .nav-tabs .nav-link {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>{{ $mode === 'edit' ? '✏️ Edit Submission' : '📝 New Submission' }}</h1>
        <p>Lengkapkan setiap seksyen dengan komen, tag SDG, dan lampiran bukti PDF.</p>
    </div>
</div>

<form method="POST" action="{{ $mode === 'edit' ? route('submissions.update', $submission) : route('submissions.store') }}" enctype="multipart/form-data">
    @csrf
    @if($mode === 'edit')
        @method('PUT')
    @endif

    <div class="form-card">
        <div class="form-card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">📍 Nama PTJ</label>
                    <input type="text" name="ptj_name" value="{{ old('ptj_name', $submission->ptj_name) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">👤 Nama Dekan/Pengarah</label>
                    <input type="text" name="dean_name" value="{{ old('dean_name', $submission->dean_name) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">🔢 No. VOT</label>
                    <input type="text" name="vot_number" value="{{ old('vot_number', $submission->vot_number) }}" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label">📋 Butiran Fakulti/PTJ</label>
                    <textarea name="faculty_details" rows="2" class="form-control">{{ old('faculty_details', $submission->faculty_details) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label">📝 Catatan</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes', $submission->notes) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label d-block">📊 Status</label>
                    <div class="status-radio-group">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" value="draft" id="statusDraft" {{ old('status', $submission->status ?? 'draft') === 'draft' ? 'checked' : '' }}>
                            <label class="form-check-label" for="statusDraft">Draft</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" value="submitted" id="statusSubmitted" {{ old('status', $submission->status) === 'submitted' ? 'checked' : '' }}>
                            <label class="form-check-label" for="statusSubmitted">Submitted</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs" role="tablist">
        @foreach($sectionDefinitions as $index => $section)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $index === 0 ? 'active' : '' }}" id="{{ $section['slug'] }}-tab" data-bs-toggle="tab" data-bs-target="#tab-{{ $section['slug'] }}" type="button" role="tab">
                    {{ $section['name'] }}
                </button>
            </li>
        @endforeach
    </ul>

    <div class="tab-content">
        @foreach($sectionDefinitions as $index => $section)
            @php
                $sectionSlug = $section['slug'];
            @endphp
            <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="tab-{{ $sectionSlug }}" role="tabpanel">
                <div class="section-card card shadow-sm">
                    <div class="card-header">
                        <div>
                            <h2 class="h5 mb-1">{{ $section['name'] }}</h2>
                            <small class="text-muted">{{ $section['description'] ?? '' }}</small>
                        </div>
                        @if(!empty($section['max_score']))
                            <span class="badge-score">Max Score: {{ $section['max_score'] }}</span>
                        @endif
                    </div>
                    <div class="card-body bg-soft">
                        @php
                            $openSubsectionCard = false;
                            $openSubsubsectionCard = false;
                        @endphp
                        @foreach($section['indicators'] as $indicator)
                            @php
                                $startSubsection = null;
                                $startSubsubsection = null;
                                $endSubsubsection = false;
                                $endSubsection = false;

                                if ($sectionSlug === 'pengurusan') {
                                    if ($indicator['key'] === 'pengurusan_2_1_1') {
                                        $startSubsection = '2.1 Polisi dan Organisasi Kelestarian';
                                    } elseif ($indicator['key'] === 'pengurusan_2_2_1') {
                                        $startSubsection = '2.2 Perlaksanaan Aktiviti Kelestarian';
                                    } elseif ($indicator['key'] === 'pengurusan_2_3_1') {
                                        $startSubsection = '2.3 Pengurusan Fasiliti';
                                    } elseif ($indicator['key'] === 'pengurusan_2_4_1') {
                                        $startSubsection = '2.4 Pengurusan Risiko';
                                    }

                                    if (in_array($indicator['key'], ['pengurusan_2_1_2', 'pengurusan_2_2_4', 'pengurusan_2_3_2', 'pengurusan_2_4_5'])) {
                                        $endSubsection = true;
                                    }
                                }

                                if ($sectionSlug === 'pendidikan') {
                                    if ($indicator['key'] === 'pendidikan_3_1_1_1') {
                                        $startSubsection = '3.1 Pendidikan';
                                        $startSubsubsection = '3.1.1 Kurikulum dan Latihan';
                                    } elseif ($indicator['key'] === 'pendidikan_3_1_2_1') {
                                        $startSubsubsection = '3.1.2 Keterlihatan dan Kesedaran/Visibility and Awareness';
                                    } elseif ($indicator['key'] === 'pendidikan_3_2_1_1') {
                                        $startSubsection = '3.2 Inovasi';
                                        $startSubsubsection = '3.2.1 Makmal hidup (Living Lab) / Synergi';
                                    } elseif ($indicator['key'] === 'pendidikan_3_2_2_1') {
                                        $startSubsubsection = '3.2.2 Libatsama Sumbangan Penyelidikan dan Inovasi';
                                    }

                                    if ($indicator['key'] === 'pendidikan_3_1_1_2') {
                                        $endSubsubsection = true;
                                    } elseif ($indicator['key'] === 'pendidikan_3_1_2_3') {
                                        $endSubsubsection = true;
                                        $endSubsection = true;
                                    } elseif ($indicator['key'] === 'pendidikan_3_2_1_2') {
                                        $endSubsubsection = true;
                                    } elseif ($indicator['key'] === 'pendidikan_3_2_2_5') {
                                        $endSubsubsection = true;
                                        $endSubsection = true;
                                    }
                                }

                                if ($sectionSlug === 'komuniti') {
                                    if ($indicator['key'] === 'komuniti_4_1_1') {
                                        $startSubsection = '4.1 Kerjasama dan perkhidmatan kesihatan';
                                    }
                                    if ($indicator['key'] === 'komuniti_4_1_2') {
                                        $endSubsection = true;
                                    }
                                    if ($indicator['key'] === 'komuniti_4_2_1') {
                                        $startSubsection = '4.2 Pembelajaran sepanjang hayat';
                                    }
                                    if ($indicator['key'] === 'komuniti_4_2_3') {
                                        $endSubsection = true;
                                    }
                                    if ($indicator['key'] === 'komuniti_4_3_1') {
                                        $startSubsection = '4.3 Pendidikan Air dan Tenaga';
                                    }
                                    if ($indicator['key'] === 'komuniti_4_3_3') {
                                        $endSubsection = true;
                                    }
                                    if ($indicator['key'] === 'komuniti_4_4_1') {
                                        $startSubsection = '4.4 Mengekalkan ekosistem tempatan';
                                    }
                                    if ($indicator['key'] === 'komuniti_4_4_2') {
                                        $endSubsection = true;
                                    }
                                }

                                if ($sectionSlug === 'alam-sekitar') {
                                    if ($indicator['key'] === 'alam_5_1_1_1') {
                                        $startSubsection = '5.1 Infrastruktur';
                                        $startSubsubsection = '5.1.1 Ekosistem';
                                    }
                                    if ($indicator['key'] === 'alam_5_1_1_3') {
                                        $endSubsubsection = true;
                                    }
                                    if ($indicator['key'] === 'alam_5_1_2_1') {
                                        $startSubsubsection = '5.1.2 Budaya & Warisan Seni';
                                    }
                                    if ($indicator['key'] === 'alam_5_1_2_4') {
                                        $endSubsubsection = true;
                                    }
                                    if ($indicator['key'] === 'alam_5_2_1') {
                                        $startSubsection = '5.2 Pengurusan Tenaga';
                                    }
                                    if ($indicator['key'] === 'alam_5_2_10') {
                                        $endSubsection = true;
                                    }
                                    if ($indicator['key'] === 'alam_5_3_1') {
                                        $startSubsection = '5.3 Pengurusan Sisa';
                                    }
                                    if ($indicator['key'] === 'alam_5_3_5') {
                                        $endSubsection = true;
                                    }
                                    if ($indicator['key'] === 'alam_5_4_1') {
                                        $startSubsection = '5.4 Pengurusan Air';
                                    }
                                    if ($indicator['key'] === 'alam_5_4_3') {
                                        $endSubsection = true;
                                    }
                                    if ($indicator['key'] === 'alam_5_5_1_1') {
                                        $startSubsection = '5.5 Pengangkutan';
                                        $startSubsubsection = '5.5.1 Pengurusan';
                                    }
                                    if ($indicator['key'] === 'alam_5_5_1_4') {
                                        $endSubsubsection = true;
                                    }
                                    if ($indicator['key'] === 'alam_5_5_2_1') {
                                        $startSubsubsection = '5.5.2 Inisiatif Menggalakkan Pejalan Kaki';
                                    }
                                    if ($indicator['key'] === 'alam_5_5_2_2') {
                                        $endSubsubsection = true;
                                        $endSubsection = true;
                                    }
                                }

                                if ($sectionSlug === 'kesejahteraan') {
                                    if ($indicator['key'] === 'kesejahteraan_6_1_1') {
                                        $startSubsection = '6.1 Inisiatif Bagi Golongan Kelainan Upaya / special need';
                                    }
                                    if ($indicator['key'] === 'kesejahteraan_6_1_2') {
                                        $endSubsection = true;
                                    }
                                    if ($indicator['key'] === 'kesejahteraan_6_2_1') {
                                        $startSubsection = '6.2 Kesejahteraan';
                                    }
                                    if ($indicator['key'] === 'kesejahteraan_6_2_9') {
                                        $endSubsection = true;
                                    }
                                }
                            @endphp
                            @if($startSubsection && $openSubsectionCard)
                                @if($openSubsubsectionCard)
                                        </div>
                                    </div>
                                    @php $openSubsubsectionCard = false; @endphp
                                @endif
                                    </div>
                                </div>
                                @php $openSubsectionCard = false; @endphp
                            @endif
                            @if($startSubsubsection && $openSubsubsectionCard)
                                    </div>
                                </div>
                                @php $openSubsubsectionCard = false; @endphp
                            @endif
                            @if($startSubsection)
                                <div class="subsection-card">
                                    <div class="card-header">
                                        <h3 class="h6 mb-0">{{ $startSubsection }}</h3>
                                    </div>
                                    <div class="card-body bg-soft">
                                @php $openSubsectionCard = true; @endphp
                            @endif
                            @if($startSubsubsection)
                                <div class="subsection-card">
                                    <div class="card-header">
                                        <h3 class="h6 mb-0">{{ $startSubsubsection }}</h3>
                                    </div>
                                    <div class="card-body bg-soft">
                                @php $openSubsubsectionCard = true; @endphp
                            @endif
                            @if($indicator['response_type'] === 'note')
                                @if(in_array($indicator['key'], ['profil_1_4_pegawai', 'profil_2_8_laman_sesawang']))
                                    @continue
                                @endif
                                <div class="mb-3 text-muted fst-italic">{{ $indicator['title'] }}</div>
                                @continue
                            @endif
                            @if(in_array($indicator['key'], ['profil_1_4_jawatan', 'profil_1_4_telefon', 'profil_1_4_emel', 'profil_2_8_tarikh_kemaskini']))
                                @continue
                            @endif
                            @php
                                $existing = $indicatorMap[$indicator['key']] ?? null;
                                $response = old("sections.$sectionSlug.indicators.{$indicator['key']}.response", $existing->response ?? '');
                                $items = old("sections.$sectionSlug.indicators.{$indicator['key']}.items", $existing->items ?? []);
                                if (!is_array($items)) { $items = []; }
                                $sdgTag = old("sections.$sectionSlug.indicators.{$indicator['key']}.sdg_tag", $existing->sdg_tag ?? '');
                                $comment = old("sections.$sectionSlug.indicators.{$indicator['key']}.comment", $existing->comment ?? '');
                                $evidenceItems = old("sections.$sectionSlug.indicators.{$indicator['key']}.evidence_items", []);
                                if (!is_array($evidenceItems) || empty($evidenceItems)) {
                                    $existingItems = $existing?->evidence?->where('evidence_type', 'url')->map(function ($evidence) {
                                        return [
                                            'url' => $evidence->url,
                                            'description' => $evidence->description ?? '',
                                        ];
                                    })->values()->all() ?? [];
                                    $evidenceItems = $existingItems;
                                }
                                $groupEvidenceItems = old("sections.$sectionSlug.indicators.{$indicator['key']}.group_evidence", []);
                                if (!is_array($groupEvidenceItems) || empty($groupEvidenceItems)) {
                                    $groupEvidenceItems = [];
                                    if (!empty($existing?->evidence)) {
                                        foreach ($existing->evidence as $evidence) {
                                            if ($evidence->evidence_type !== 'url') {
                                                continue;
                                            }
                                            $description = $evidence->description ?? '';
                                            if (preg_match('/^\[group:([^\]]+)\]\s*(.*)$/', $description, $matches)) {
                                                $groupKey = $matches[1];
                                                $cleanDescription = $matches[2] ?? '';
                                                $groupEvidenceItems[$groupKey][] = [
                                                    'url' => $evidence->url,
                                                    'description' => $cleanDescription,
                                                ];
                                            }
                                        }
                                    }
                                }
                                $evidenceUrls = old("sections.$sectionSlug.indicators.{$indicator['key']}.evidence_url");
                                if (!is_array($evidenceUrls)) {
                                    $existingUrls = $existing?->evidence?->where('evidence_type', 'url')->pluck('url')->values()->all() ?? [];
                                    $evidenceUrls = !empty($evidenceUrls) ? [$evidenceUrls] : $existingUrls;
                                }
                                $hasExistingEvidence = !empty($existing?->evidence);
                                $hasEvidenceData = !empty($sdgTag) || !empty($comment) || !empty($evidenceUrls) || !empty($evidenceItems) || !empty($groupEvidenceItems) || $hasExistingEvidence;
                                $collapseId = 'evidence-' . $sectionSlug . '-' . $indicator['key'];
                            @endphp
                            <div class="indicator-box">
                                @if($indicator['key'] === 'profil_1_4_nama')
                                    @php
                                        $jawatan = old("sections.$sectionSlug.indicators.profil_1_4_jawatan.response", ($indicatorMap['profil_1_4_jawatan']->response ?? ''));
                                        $telefon = old("sections.$sectionSlug.indicators.profil_1_4_telefon.response", ($indicatorMap['profil_1_4_telefon']->response ?? ''));
                                        $emel = old("sections.$sectionSlug.indicators.profil_1_4_emel.response", ($indicatorMap['profil_1_4_emel']->response ?? ''));
                                    @endphp
                                    <div class="indicator-header">
                                        <div>
                                            <h3 class="indicator-title">👨‍💼 Pegawai yang bertanggungjawab untuk Penilaian Kelestarian 2024</h3>
                                        </div>
                                        <div>
                                            <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $hasEvidenceData ? 'true' : 'false' }}">
                                                📎 Bukti & Catatan
                                            </button>
                                        </div>
                                    </div>

                                    <div class="row g-3 mt-2">
                                        <div class="col-md-6">
                                            <label class="form-label">Nama:</label>
                                            <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][profil_1_4_nama][response]" value="{{ $response }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Jawatan:</label>
                                            <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][profil_1_4_jawatan][response]" value="{{ $jawatan }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">No. Telefon:</label>
                                            <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][profil_1_4_telefon][response]" value="{{ $telefon }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Emel:</label>
                                            <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][profil_1_4_emel][response]" value="{{ $emel }}">
                                        </div>
                                    </div>
                                @elseif($indicator['key'] === 'profil_2_8_link_pembuktian')
                                    @php
                                        $tarikhKemaskini = old("sections.$sectionSlug.indicators.profil_2_8_tarikh_kemaskini.response", ($indicatorMap['profil_2_8_tarikh_kemaskini']->response ?? ''));
                                    @endphp
                                    <div class="indicator-header">
                                        <div>
                                            <h3 class="indicator-title">🌐 Laman Sesawang Kelestarian PTJ</h3>
                                        </div>
                                        <div>
                                            <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $hasEvidenceData ? 'true' : 'false' }}">
                                                📎 Bukti & Catatan
                                            </button>
                                        </div>
                                    </div>

                                    <div class="row g-3 mt-2">
                                        <div class="col-md-6">
                                            <label class="form-label">Link Pembuktian:</label>
                                            <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][profil_2_8_link_pembuktian][response]" value="{{ $response }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Nyatakan tarikh kemaskini:</label>
                                            <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][profil_2_8_tarikh_kemaskini][response]" value="{{ $tarikhKemaskini }}">
                                        </div>
                                    </div>
                                @else
                                    <div class="indicator-header">
                                        <div>
                                            @if($indicator['key'] === 'pendidikan_3_2_1_1')
                                                <h3 class="indicator-title">3.2.1.1 Senaraikan inisiatif / program / aktiviti kelestarian di peringkat PTJ yang menggunakan konsep makmal hidup?</h3>
                                                <div class="living-lab-list mt-3">
                                                    <div class="small text-muted mb-2 fw-semibold">📚 Senarai Living Lab:</div>
                                                    <ol>
                                                        <li>Arked Lestari / Sustainable Arcade</li>
                                                        <li>Pejabat Hijau / Green Office</li>
                                                        <li>Pengurusan Tenaga Lestari / Sustainable Energy Management</li>
                                                        <li>Pusat Bio Recycle / Bio Recycle Centre</li>
                                                        <li>Sekolah Hijau / Green School</li>
                                                        <li>Komuniti Hijau / Green Community</li>
                                                        <li>Pengangkutan Lestari / Sustainable Transport</li>
                                                        <li>Biodiversiti Kampus / Campus Biodiversity</li>
                                                    </ol>
                                                </div>
                                            @else
                                                <h3 class="indicator-title">{{ $indicator['title'] }}</h3>
                                            @endif
                                        </div>
                                        <div class="text-end">
                                            @if(!empty($indicator['max_score']))
                                                <span class="badge-score">Max {{ $indicator['max_score'] }}</span>
                                            @endif
                                        @if(empty($indicator['group_evidence']) && !in_array($indicator['response_type'], ['entry_evidence', 'list', 'list_group', 'year_kwh_list', 'energy_saving_calc']))
                                            <div class="mt-2">
                                                <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $hasEvidenceData ? 'true' : 'false' }}">
                                                    📎 Bukti & Catatan
                                                </button>
                                            </div>
                                        @endif
                                        </div>
                                    </div>

                                @if(in_array($indicator['response_type'], ['yes_no', 'dropdown_yes_no']))
                                    <label class="form-label mt-3">Jawapan</label>
                                    <select class="form-select" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][response]">
                                        <option value="">Pilih</option>
                                        <option value="yes" {{ $response === 'yes' ? 'selected' : '' }}>✅ Yes</option>
                                        <option value="no" {{ $response === 'no' ? 'selected' : '' }}>❌ No</option>
                                    </select>
                                @elseif($indicator['response_type'] === 'dropdown')
                                    <label class="form-label mt-3">SDG Utama</label>
                                    <select class="form-select" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][response]">
                                        <option value="">Pilih SDG</option>
                                        @foreach($sdgTags as $tag)
                                            <option value="{{ $tag }}" {{ $response === $tag ? 'selected' : '' }}>{{ $tag }}</option>
                                        @endforeach
                                    </select>
                                @elseif($indicator['response_type'] === 'dropdown_options')
                                    <label class="form-label mt-3">Jawapan</label>
                                    <select class="form-select" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][response]">
                                        <option value="">Pilih</option>
                                        @foreach(($indicator['options'] ?? []) as $option)
                                            <option value="{{ $option }}" {{ $response === $option ? 'selected' : '' }}>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                @elseif($indicator['response_type'] === 'energy_saving_calc')
                                    @php
                                        $calcItems = is_array($items) ? $items : [];
                                        $currentYearValue = old("sections.$sectionSlug.indicators.{$indicator['key']}.items.current_year", $calcItems['current_year'] ?? '');
                                        $currentKwhValue = old("sections.$sectionSlug.indicators.{$indicator['key']}.items.current_kwh", $calcItems['current_kwh'] ?? '');
                                        $previousYearValue = old("sections.$sectionSlug.indicators.{$indicator['key']}.items.previous_year", $calcItems['previous_year'] ?? '');
                                        $previousKwhValue = old("sections.$sectionSlug.indicators.{$indicator['key']}.items.previous_kwh", $calcItems['previous_kwh'] ?? '');
                                        $savingKwhValue = old("sections.$sectionSlug.indicators.{$indicator['key']}.items.saving_kwh", $calcItems['saving_kwh'] ?? '');
                                        $calcYearOptions = [];
                                        $calcCurrentYear = (int) now()->format('Y');
                                        for ($y = $calcCurrentYear - 1; $y >= $calcCurrentYear - 5; $y--) {
                                            $calcYearOptions[] = (string) $y;
                                        }
                                    @endphp
                                    <label class="form-label mt-3">{{ $indicator['title'] }}</label>
                                    <div class="row g-3" data-energy-saving-calc>
                                        <div class="col-md-3">
                                            <label class="form-label">Tahun semasa</label>
                                            <select class="form-select" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][current_year]">
                                                <option value="">Pilih tahun</option>
                                                @foreach($calcYearOptions as $calcYear)
                                                    <option value="{{ $calcYear }}" {{ $currentYearValue === $calcYear ? 'selected' : '' }}>{{ $calcYear }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Penggunaan semasa (kWh)</label>
                                            <input type="number" step="0.01" class="form-control" data-current-kwh name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][current_kwh]" value="{{ $currentKwhValue }}" placeholder="Contoh: 10000">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Tahun sebelumnya</label>
                                            <select class="form-select" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][previous_year]">
                                                <option value="">Pilih tahun</option>
                                                @foreach($calcYearOptions as $calcYear)
                                                    <option value="{{ $calcYear }}" {{ $previousYearValue === $calcYear ? 'selected' : '' }}>{{ $calcYear }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Penggunaan sebelumnya (kWh)</label>
                                            <input type="number" step="0.01" class="form-control" data-previous-kwh name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][previous_kwh]" value="{{ $previousKwhValue }}" placeholder="Contoh: 12000">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">💡 Penjimatan (kWh)</label>
                                            <input type="number" step="0.01" class="form-control" data-saving-kwh name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][saving_kwh]" value="{{ $savingKwhValue }}" readonly style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); font-weight: 600;">
                                        </div>
                                    </div>
                                @elseif($indicator['response_type'] === 'short_text')
                                    <label class="form-label mt-3">{{ $indicator['title'] }}</label>
                                    <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][response]" value="{{ $response }}" placeholder="{{ $indicator['placeholder'] ?? '' }}">
                                @elseif($indicator['response_type'] === 'entry_evidence')
                                    @php
                                        $entryItems = is_array($items) && !empty($items) ? $items : [['text' => '', 'url' => '', 'description' => '']];
                                        $entryLabel = $indicator['evidence_labels'][0] ?? 'Pautan bukti (URL)';
                                        $entryCommentLabel = $indicator['comment_label'] ?? 'Penerangan pembuktian';
                                        $entryNamePrefix = "sections[{$sectionSlug}][indicators][{$indicator['key']}][items]";
                                    @endphp
                                    <div data-entry-evidence-wrapper>
                                        <label class="form-label mt-3">📋 Senarai item</label>
                                        <div data-entry-evidence-container data-entry-name-prefix="{{ $entryNamePrefix }}" data-entry-link-label="{{ $entryLabel }}" data-entry-comment-label="{{ $entryCommentLabel }}">
                                            @foreach($entryItems as $index => $entry)
                                                <div class="entry-item" data-entry-evidence-row>
                                                    <div class="mb-2">
                                                        <label class="form-label">Entri</label>
                                                        <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $index }}][text]" value="{{ $entry['text'] ?? '' }}">
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label">{{ $entryLabel }}</label>
                                                        <input type="url" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $index }}][url]" value="{{ $entry['url'] ?? '' }}">
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label">{{ $entryCommentLabel }}</label>
                                                        <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $index }}][description]" value="{{ $entry['description'] ?? '' }}">
                                                    </div>
                                                    <div class="text-end">
                                                        <button type="button" class="btn-remove" data-entry-evidence-remove>🗑️ Buang entri</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn-add" data-entry-evidence-add>➕ Tambah entri</button>
                                    </div>
                                @elseif($indicator['response_type'] === 'year_kwh_list')
                                    @php
                                        $yearRows = is_array($items) && !empty($items) ? $items : [['year' => '', 'value' => '']];
                                        $currentYear = (int) now()->format('Y');
                                        $yearOptions = [];
                                        for ($year = $currentYear - 1; $year >= $currentYear - 5; $year--) {
                                            $yearOptions[] = (string) $year;
                                        }
                                        $yearEvidenceLabel = $indicator['evidence_labels'][0] ?? 'Sila lampirkan link pembuktian';
                                        $yearCommentLabel = $indicator['comment_label'] ?? 'Penerangan pembuktian';
                                    @endphp
                                    <div data-year-kwh-wrapper>
                                        <label class="form-label mt-3">📊 Penggunaan Mengikut Tahun</label>
                                        <div data-year-kwh-container>
                                            @foreach($yearRows as $idx => $yearRow)
                                                @php
                                                    $yearEntryCollapseId = $collapseId . '-year-entry-' . $idx;
                                                    $yearEvidence = is_array($yearRow) ? ($yearRow['evidence'] ?? ($yearRow['url'] ?? [])) : [];
                                                    if (!is_array($yearEvidence)) { $yearEvidence = [$yearEvidence]; }
                                                    $yearDescription = is_array($yearRow) ? ($yearRow['description'] ?? '') : '';
                                                @endphp
                                                <div class="row g-2 align-items-end mb-2" data-year-kwh-row>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Tahun</label>
                                                        <select class="form-select" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $idx }}][year]">
                                                            <option value="">Pilih tahun</option>
                                                            @foreach($yearOptions as $yearOption)
                                                                <option value="{{ $yearOption }}" {{ (($yearRow['year'] ?? '') === $yearOption) ? 'selected' : '' }}>{{ $yearOption }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Penggunaan (kWh)</label>
                                                        <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $idx }}][value]" value="{{ $yearRow['value'] ?? '' }}" placeholder="Contoh: 10000">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn-remove w-100" data-year-kwh-remove>🗑️</button>
                                                    </div>
                                                    <div class="col-12">
                                                        <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $yearEntryCollapseId }}" aria-expanded="false">
                                                            📎 Bukti & Catatan
                                                        </button>
                                                        <div class="collapse mt-2 evidence-section" id="{{ $yearEntryCollapseId }}">
                                                            <div class="mb-2">
                                                                <label class="form-label">{{ $yearEvidenceLabel }}</label>
                                                                <input type="url" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $idx }}][evidence][0]" value="{{ $yearEvidence[0] ?? '' }}">
                                                            </div>
                                                            <div>
                                                                <label class="form-label">{{ $yearCommentLabel }}</label>
                                                                <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $idx }}][description]" value="{{ $yearDescription }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button
                                            type="button"
                                            class="btn-add"
                                            data-year-kwh-add
                                            data-year-options="{{ implode('|', $yearOptions) }}"
                                            data-name-prefix="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items]"
                                            data-entry-link-label="{{ $yearEvidenceLabel }}"
                                            data-entry-comment-label="{{ $yearCommentLabel }}"
                                        >➕ Tambah entri</button>
                                    </div>
                                @elseif($indicator['response_type'] === 'list_group')
                                    @php
                                        $groups = $indicator['list_groups'] ?? [];
                                        $itemsByGroup = $items;
                                    @endphp
                                    <div data-list-wrapper>
                                        <label class="form-label mt-3">📋 Senarai item</label>
                                        @foreach($groups as $group)
                                            @php
                                                $groupKey = is_array($group) ? ($group['key'] ?? '') : $group;
                                                $groupLabel = is_array($group) ? ($group['label'] ?? $groupKey) : $group;
                                                $groupItems = $itemsByGroup[$groupKey] ?? [['text' => '', 'url' => '', 'description' => '']];
                                                if (empty($groupItems)) { $groupItems = [['text' => '', 'url' => '', 'description' => '']]; }
                                                $listName = "sections[{$sectionSlug}][indicators][{$indicator['key']}][items][{$groupKey}]";
                                                $groupEvidence = $groupEvidenceItems[$groupKey] ?? [];
                                                if (empty($groupEvidence)) {
                                                    $groupEvidence = [['url' => '', 'description' => '']];
                                                }
                                                $groupCollapseId = $collapseId . '-' . $groupKey;
                                                $entryLabels = $indicator['evidence_labels'] ?? ['Pautan bukti (URL)'];
                                                $entryLabelString = implode('|', $entryLabels);
                                                $entryCommentLabel = $indicator['comment_label'] ?? 'Penerangan pembuktian';
                                            @endphp
                                            <div class="subsection-card">
                                                <div class="card-header">
                                                    <div class="fw-semibold">{{ $groupLabel }}</div>
                                                </div>
                                                <div class="card-body bg-soft">
                                                    <div data-list-container data-list-name="{{ $listName }}" data-list-entry-evidence="true" data-entry-link-labels="{{ $entryLabelString }}" data-entry-comment-label="{{ $entryCommentLabel }}" data-entry-prefix="{{ $listName }}">
                                                        @foreach($groupItems as $idx => $groupItem)
                                                            @php
                                                                $itemText = is_array($groupItem) ? ($groupItem['text'] ?? '') : $groupItem;
                                                                $itemUrls = is_array($groupItem) ? ($groupItem['evidence'] ?? ($groupItem['url'] ?? [])) : [];
                                                                if (!is_array($itemUrls)) { $itemUrls = [$itemUrls]; }
                                                                $itemDescription = is_array($groupItem) ? ($groupItem['description'] ?? '') : '';
                                                                $entryCollapseId = $collapseId . '-entry-' . $groupKey . '-' . $idx;
                                                            @endphp
                                                            <div class="entry-item" data-list-row>
                                                                <div class="mb-2">
                                                                    <label class="form-label">Entri</label>
                                                                    <input type="text" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $groupKey }}][{{ $idx }}][text]" value="{{ $itemText }}" class="form-control" placeholder="Tambah entri">
                                                                </div>
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $entryCollapseId }}" aria-expanded="false">
                                                                        📎 Bukti & Catatan
                                                                    </button>
                                                                    <button type="button" class="btn-remove" data-list-remove>🗑️ Buang entri</button>
                                                                </div>
                                                                <div class="collapse mt-2 evidence-section" id="{{ $entryCollapseId }}">
                                                                    @foreach($entryLabels as $labelIndex => $label)
                                                                        <div class="mb-2">
                                                                            <label class="form-label">{{ $label }}</label>
                                                                            <input type="url" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $groupKey }}][{{ $idx }}][evidence][{{ $labelIndex }}]" value="{{ $itemUrls[$labelIndex] ?? '' }}">
                                                                        </div>
                                                                    @endforeach
                                                                    <div>
                                                                        <label class="form-label">{{ $entryCommentLabel }}</label>
                                                                        <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $groupKey }}][{{ $idx }}][description]" value="{{ $itemDescription }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <button type="button" class="btn-add" data-list-add>➕ Tambah entri</button>
                                                    @if(!empty($indicator['group_evidence']))
                                                        <div class="mt-3">
                                                            <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $groupCollapseId }}" aria-expanded="false">
                                                                📎 Bukti & Catatan
                                                            </button>
                                                            <div class="collapse mt-3 evidence-section" id="{{ $groupCollapseId }}">
                                                                <div data-evidence-wrapper>
                                                                    <div data-evidence-container data-evidence-name-prefix="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][group_evidence][{{ $groupKey }}]">
                                                                        @foreach($groupEvidence as $index => $item)
                                                                            <div class="entry-item" data-evidence-row>
                                                                                <div class="mb-2">
                                                                                    <label class="form-label">{{ $indicator['evidence_labels'][0] ?? 'Pautan bukti (URL)' }}</label>
                                                                                    <input type="url" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][group_evidence][{{ $groupKey }}][{{ $index }}][url]" value="{{ $item['url'] ?? '' }}">
                                                                                </div>
                                                                                <div>
                                                                                    <label class="form-label">{{ $indicator['comment_label'] ?? 'Penerangan pembuktian' }}</label>
                                                                                    <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][group_evidence][{{ $groupKey }}][{{ $index }}][description]" value="{{ $item['description'] ?? '' }}">
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                    <button type="button" class="btn-add" data-evidence-add>➕ Tambah pembuktian</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif($indicator['response_type'] === 'list')
                                    @php
                                        $listItems = !empty($items) ? $items : [['text' => '', 'url' => '', 'description' => '']];
                                        $listName = "sections[{$sectionSlug}][indicators][{$indicator['key']}][items]";
                                        $entryLabels = $indicator['evidence_labels'] ?? ['Pautan bukti (URL)'];
                                        $entryLabelString = implode('|', $entryLabels);
                                        $entryCommentLabel = $indicator['comment_label'] ?? 'Penerangan pembuktian';
                                    @endphp
                                    <div data-list-wrapper>
                                        <label class="form-label mt-3">📋 Senarai item</label>
                                        <div data-list-container data-list-name="{{ $listName }}" data-list-entry-evidence="true" data-entry-link-labels="{{ $entryLabelString }}" data-entry-comment-label="{{ $entryCommentLabel }}" data-entry-prefix="{{ $listName }}">
                                            @foreach($listItems as $idx => $item)
                                                @php
                                                    $itemText = is_array($item) ? ($item['text'] ?? '') : $item;
                                                    $itemUrls = is_array($item) ? ($item['evidence'] ?? ($item['url'] ?? [])) : [];
                                                    if (!is_array($itemUrls)) { $itemUrls = [$itemUrls]; }
                                                    $itemDescription = is_array($item) ? ($item['description'] ?? '') : '';
                                                    $entryCollapseId = $collapseId . '-entry-' . $idx;
                                                @endphp
                                                <div class="entry-item" data-list-row>
                                                    <div class="mb-2">
                                                        <label class="form-label">Entri</label>
                                                        <input type="text" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $idx }}][text]" value="{{ $itemText }}" class="form-control" placeholder="Tambah entri">
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $entryCollapseId }}" aria-expanded="false">
                                                            📎 Bukti & Catatan
                                                        </button>
                                                        <button type="button" class="btn-remove" data-list-remove>🗑️ Buang entri</button>
                                                    </div>
                                                    <div class="collapse mt-2 evidence-section" id="{{ $entryCollapseId }}">
                                                        @foreach($entryLabels as $labelIndex => $label)
                                                            <div class="mb-2">
                                                                <label class="form-label">{{ $label }}</label>
                                                                <input type="url" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $idx }}][evidence][{{ $labelIndex }}]" value="{{ $itemUrls[$labelIndex] ?? '' }}">
                                                            </div>
                                                        @endforeach
                                                        <div>
                                                            <label class="form-label">{{ $entryCommentLabel }}</label>
                                                            <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][items][{{ $idx }}][description]" value="{{ $itemDescription }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn-add" data-list-add>➕ Tambah entri</button>
                                    </div>
                                @elseif($indicator['response_type'] === 'file')
                                    <label class="form-label mt-3">📄 Muat naik PDF</label>
                                    <input type="file" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][evidence][]" class="form-control" accept="application/pdf" multiple>
                                @else
                                    <label class="form-label mt-3">Maklum balas</label>
                                    <textarea class="form-control" rows="3" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][response]">{{ $response }}</textarea>
                                @endif
                                @endif

                                @if(empty($indicator['group_evidence']) && !in_array($indicator['response_type'], ['entry_evidence', 'list', 'list_group', 'year_kwh_list', 'energy_saving_calc']))
                                <div class="collapse {{ $hasEvidenceData ? 'show' : '' }}" id="{{ $collapseId }}">
                                    <div class="evidence-section">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">🎯 SDG Tag</label>
                                                <select class="form-select" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][sdg_tag]">
                                                    <option value="">Select SDG</option>
                                                    @foreach($sdgTags as $tag)
                                                        <option value="{{ $tag }}" {{ $sdgTag === $tag ? 'selected' : '' }}>{{ $tag }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if(empty($indicator['evidence_pair_repeater']))
                                                <div class="col-md-8">
                                                    <label class="form-label">💬 {{ $indicator['comment_label'] ?? 'Komen' }}</label>
                                                    <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][comment]" value="{{ $comment }}">
                                                </div>
                                            @endif
                                        </div>

                                        @if(!empty($indicator['evidence_pair_repeater']))
                                            @php
                                                $evidenceLabel = ($indicator['evidence_labels'][0] ?? 'Pautan bukti (URL)');
                                                $commentLabel = $indicator['comment_label'] ?? 'Penerangan pembuktian';
                                                if (empty($evidenceItems)) {
                                                    $evidenceItems = [['url' => '', 'description' => '']];
                                                }
                                            @endphp
                                            <div data-evidence-wrapper class="mt-3">
                                                <div data-evidence-container data-evidence-name-prefix="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][evidence_items]">
                                                    @foreach($evidenceItems as $index => $item)
                                                        <div class="entry-item" data-evidence-row>
                                                            <div class="mb-2">
                                                                <label class="form-label">{{ $evidenceLabel }}</label>
                                                                <input type="url" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][evidence_items][{{ $index }}][url]" value="{{ $item['url'] ?? '' }}">
                                                            </div>
                                                            <div>
                                                                <label class="form-label">{{ $commentLabel }}</label>
                                                                <input type="text" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][evidence_items][{{ $index }}][description]" value="{{ $item['description'] ?? '' }}">
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn-add" data-evidence-add>➕ Tambah pembuktian</button>
                                            </div>
                                        @else
                                            @php
                                                $evidenceLabels = $indicator['evidence_labels'] ?? ['Pautan bukti (URL)'];
                                            @endphp
                                            @foreach($evidenceLabels as $index => $label)
                                                <div class="mt-3">
                                                    <label class="form-label">🔗 {{ $label }}</label>
                                                    <input type="url" class="form-control" name="sections[{{ $sectionSlug }}][indicators][{{ $indicator['key'] }}][evidence_url][]" value="{{ $evidenceUrls[$index] ?? '' }}">
                                                </div>
                                            @endforeach
                                        @endif

                                        @if(!empty($existing?->evidence))
                                            <div class="mt-3">
                                                <div class="fw-semibold small text-muted mb-2">📎 Bukti dimuat naik</div>
                                                <ul class="mb-0 ps-3">
                                                    @foreach($existing->evidence as $evidence)
                                                        <li>
                                                            @if($evidence->evidence_type === 'url')
                                                                <a href="{{ $evidence->url }}" target="_blank" class="text-decoration-none">{{ $evidence->url }}</a>
                                                                @if(!empty($evidence->description))
                                                                    <span class="text-muted">- {{ $evidence->description }}</span>
                                                                @endif
                                                            @else
                                                                <a href="{{ asset('storage/'.$evidence->path) }}" target="_blank" class="text-decoration-none">{{ $evidence->filename }}</a>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                            @if($endSubsubsection && $openSubsubsectionCard)
                                    </div>
                                </div>
                                @php $openSubsubsectionCard = false; @endphp
                            @endif
                            @if($endSubsection && $openSubsectionCard)
                                @if($openSubsubsectionCard)
                                        </div>
                                    </div>
                                    @php $openSubsubsectionCard = false; @endphp
                                @endif
                                    </div>
                                </div>
                                @php $openSubsectionCard = false; @endphp
                            @endif
                        @endforeach
                        @if($openSubsubsectionCard)
                                </div>
                            </div>
                        @endif
                        @if($openSubsectionCard)
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-end mt-4">
        <button type="submit" class="btn-primary-submit">💾 Save Submission</button>
    </div>
</form>

<script>
    // All existing JavaScript functionality preserved
    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-list-add]');
        if (!button) return;

        var wrapper = button.closest('[data-list-wrapper]');
        if (!wrapper) return;

        var container = wrapper.querySelector('[data-list-container]');
        if (!container) return;

        var name = container.getAttribute('data-list-name');
        var isEntryEvidence = container.getAttribute('data-list-entry-evidence') === 'true';
        var entryPrefix = container.getAttribute('data-entry-prefix');
        var labelString = container.getAttribute('data-entry-link-labels');
        var linkLabels = labelString ? labelString.split('|').map(l => l.trim()).filter(Boolean) : ['Pautan bukti (URL)'];
        var commentLabel = container.getAttribute('data-entry-comment-label') || 'Penerangan pembuktian';
        if (!name) return;

        var row = document.createElement('div');
        row.setAttribute('data-list-row', '');
        
        if (isEntryEvidence && entryPrefix) {
            var index = container.querySelectorAll('[data-list-row]').length;
            var collapseId = 'entry-collapse-' + Date.now() + '-' + Math.floor(Math.random() * 10000);
            row.className = 'entry-item';
            
            var evidenceInputs = linkLabels.map((label, labelIndex) => 
                `<div class="mb-2">
                    <label class="form-label">${label}</label>
                    <input type="url" class="form-control" name="${entryPrefix}[${index}][evidence][${labelIndex}]" value="">
                </div>`
            ).join('');

            row.innerHTML = `
                <div class="mb-2">
                    <label class="form-label">Entri</label>
                    <input type="text" class="form-control" name="${entryPrefix}[${index}][text]" placeholder="Tambah entri">
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="false">📎 Bukti & Catatan</button>
                    <button type="button" class="btn-remove" data-list-remove>🗑️ Buang entri</button>
                </div>
                <div class="collapse mt-2 evidence-section" id="${collapseId}">
                    ${evidenceInputs}
                    <div>
                        <label class="form-label">${commentLabel}</label>
                        <input type="text" class="form-control" name="${entryPrefix}[${index}][description]" value="">
                    </div>
                </div>`;
        } else {
            row.className = 'd-flex gap-2 align-items-start mb-2';
            row.innerHTML = `
                <input type="text" class="form-control" name="${name}" placeholder="Tambah entri">
                <button type="button" class="btn-remove" data-list-remove>🗑️</button>`;
        }
        
        container.appendChild(row);
        row.querySelector('input')?.focus();
    });

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-list-remove]');
        if (!button) return;
        var row = button.closest('[data-list-row]');
        if (row) row.remove();
    });

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-evidence-add]');
        if (!button) return;

        var wrapper = button.closest('[data-evidence-wrapper]');
        if (!wrapper) return;

        var container = wrapper.querySelector('[data-evidence-container]');
        if (!container) return;

        var namePrefix = container.getAttribute('data-evidence-name-prefix');
        if (!namePrefix) return;

        var index = container.querySelectorAll('[data-evidence-row]').length;
        var row = document.createElement('div');
        row.className = 'entry-item';
        row.setAttribute('data-evidence-row', '');

        var linkLabel = container.querySelector('label')?.textContent || 'Pautan bukti (URL)';
        var commentLabel = container.querySelectorAll('label')[1]?.textContent || 'Penerangan pembuktian';

        row.innerHTML = `
            <div class="mb-2">
                <label class="form-label">${linkLabel}</label>
                <input type="url" class="form-control" name="${namePrefix}[${index}][url]" value="">
            </div>
            <div>
                <label class="form-label">${commentLabel}</label>
                <input type="text" class="form-control" name="${namePrefix}[${index}][description]" value="">
            </div>`;

        container.appendChild(row);
        row.querySelector('input')?.focus();
    });

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-entry-evidence-add]');
        if (!button) return;

        var wrapper = button.closest('[data-entry-evidence-wrapper]');
        if (!wrapper) return;

        var container = wrapper.querySelector('[data-entry-evidence-container]');
        if (!container) return;

        var namePrefix = container.getAttribute('data-entry-name-prefix');
        if (!namePrefix) return;

        var linkLabel = container.getAttribute('data-entry-link-label') || 'Pautan bukti (URL)';
        var commentLabel = container.getAttribute('data-entry-comment-label') || 'Penerangan pembuktian';
        var index = container.querySelectorAll('[data-entry-evidence-row]').length;
        
        var row = document.createElement('div');
        row.className = 'entry-item';
        row.setAttribute('data-entry-evidence-row', '');
        
        row.innerHTML = `
            <div class="mb-2">
                <label class="form-label">Entri</label>
                <input type="text" class="form-control" name="${namePrefix}[${index}][text]" value="">
            </div>
            <div class="mb-2">
                <label class="form-label">${linkLabel}</label>
                <input type="url" class="form-control" name="${namePrefix}[${index}][url]" value="">
            </div>
            <div class="mb-2">
                <label class="form-label">${commentLabel}</label>
                <input type="text" class="form-control" name="${namePrefix}[${index}][description]" value="">
            </div>
            <div class="text-end">
                <button type="button" class="btn-remove" data-entry-evidence-remove>🗑️ Buang entri</button>
            </div>`;
        
        container.appendChild(row);
        row.querySelector('input')?.focus();
    });

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-entry-evidence-remove]');
        if (!button) return;
        var row = button.closest('[data-entry-evidence-row]');
        if (row) row.remove();
    });

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-year-kwh-add]');
        if (!button) return;

        var wrapper = button.closest('[data-year-kwh-wrapper]');
        if (!wrapper) return;

        var container = wrapper.querySelector('[data-year-kwh-container]');
        if (!container) return;

        var namePrefix = button.getAttribute('data-name-prefix');
        if (!namePrefix) return;
        
        var linkLabel = button.getAttribute('data-entry-link-label') || 'Sila lampirkan link pembuktian';
        var commentLabel = button.getAttribute('data-entry-comment-label') || 'Penerangan pembuktian';
        var years = (button.getAttribute('data-year-options') || '').split('|').filter(Boolean);
        var index = container.querySelectorAll('[data-year-kwh-row]').length;
        var collapseId = 'year-kwh-entry-' + Date.now() + '-' + Math.floor(Math.random() * 10000);
        var yearOptions = '<option value="">Pilih tahun</option>' + years.map(year => 
            `<option value="${year}">${year}</option>`
        ).join('');

        var row = document.createElement('div');
        row.className = 'row g-2 align-items-end mb-2';
        row.setAttribute('data-year-kwh-row', '');
        
        row.innerHTML = `
            <div class="col-md-4">
                <label class="form-label">Tahun</label>
                <select class="form-select" name="${namePrefix}[${index}][year]">${yearOptions}</select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Penggunaan (kWh)</label>
                <input type="text" class="form-control" name="${namePrefix}[${index}][value]" placeholder="Contoh: 10000">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn-remove w-100" data-year-kwh-remove>🗑️</button>
            </div>
            <div class="col-12">
                <button class="btn-evidence-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="false">📎 Bukti & Catatan</button>
                <div class="collapse mt-2 evidence-section" id="${collapseId}">
                    <div class="mb-2">
                        <label class="form-label">${linkLabel}</label>
                        <input type="url" class="form-control" name="${namePrefix}[${index}][evidence][0]" value="">
                    </div>
                    <div>
                        <label class="form-label">${commentLabel}</label>
                        <input type="text" class="form-control" name="${namePrefix}[${index}][description]" value="">
                    </div>
                </div>
            </div>`;

        container.appendChild(row);
        row.querySelector('select')?.focus();
    });

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-year-kwh-remove]');
        if (!button) return;
        var row = button.closest('[data-year-kwh-row]');
        if (row) row.remove();
    });


    document.querySelectorAll('[data-energy-saving-calc]').forEach(function (wrapper) {
        var currentInput = wrapper.querySelector('[data-current-kwh]');
        var previousInput = wrapper.querySelector('[data-previous-kwh]');
        var savingInput = wrapper.querySelector('[data-saving-kwh]');
        if (!currentInput || !previousInput || !savingInput) return;

        var updateSaving = function () {
            var current = parseFloat(currentInput.value || '');
            var previous = parseFloat(previousInput.value || '');
            if (Number.isNaN(current) || Number.isNaN(previous)) {
                savingInput.value = '';
                return;
            }
            var saving = current - previous;
            savingInput.value = Number.isFinite(saving) ? saving.toFixed(2) : '';
        };

        currentInput.addEventListener('input', updateSaving);
        previousInput.addEventListener('input', updateSaving);
        updateSaving();
    });
</script>
@endsection