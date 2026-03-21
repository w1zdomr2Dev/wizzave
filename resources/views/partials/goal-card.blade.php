@php
$categoryImages = [
    'Travel'    => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=400&q=80',
    'Gadget'    => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&q=80',
    'Emergency' => 'https://images.unsplash.com/photo-1565106430482-8f6e74349ca1?w=400&q=80',
    'Education' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&q=80',
    'Health'    => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=400&q=80',
    'Other'     => 'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?w=400&q=80',
];

$imageUrl = $goal->image
    ? Storage::url($goal->image)
    : ($categoryImages[$goal->category] ?? $categoryImages['Other']);
@endphp

<div style="background:#111827;border:1px solid #1e293b;border-radius:12px;overflow:hidden">

    {{-- Card image + category badge --}}
    <div style="height:110px;position:relative;overflow:hidden">
        <img src="{{ $imageUrl }}" alt="{{ $goal->category }}"
             style="width:100%;height:100%;object-fit:cover">
        <div style="position:absolute;inset:0;background:linear-gradient(to bottom,transparent 40%,rgba(17,24,39,0.85))"></div>
        <div style="position:absolute;top:10px;left:10px">
            <span class="badge badge-{{ strtolower($goal->category) }}">
                {{ $goal->category }}
            </span>
        </div>
    </div>

    {{-- Card body --}}
    <div style="padding:14px">

        <div style="font-size:14px;font-weight:600;color:#f1f5f9;margin-bottom:4px">
            {{ $goal->title }}
        </div>
        <div style="font-size:12px;color:#475569;margin-bottom:12px;line-height:1.5">
            {{ $goal->description ?? 'No description' }}
        </div>

        <div style="display:flex;align-items:baseline;gap:4px;margin-bottom:10px">
            <span style="font-size:16px;font-weight:700;color:#3b82f6">
                ₱{{ number_format($goal->saved_amount, 0) }}
            </span>
            <span style="font-size:12px;color:#475569">
                of ₱{{ number_format($goal->target_amount, 0) }}
            </span>
        </div>

        <div class="progress-track" style="margin-bottom:10px">
            <div class="progress-fill" style="width:{{ $goal->progress_percentage }}%"></div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
            <span style="font-size:11px;color:#475569">
                {{ $goal->target_date->format('M d, Y') }}
            </span>
            <span style="font-size:11px;font-weight:600;color:#3b82f6">
                {{ $goal->progress_percentage }}%
            </span>
        </div>

        <button
            onclick="openAddSavings(
                {{ $goal->id }},
                '{{ addslashes($goal->title) }}',
                '{{ route('goals.savings.store', $goal) }}'
            )"
            style="width:100%;background:#161d2d;color:#3b82f6;border:1px solid #1e293b;padding:8px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;transition:background 0.15s"
            onmouseover="this.style.background='#1e293b'"
            onmouseout="this.style.background='#161d2d'">
            + Add Savings
        </button>

    </div>
</div>