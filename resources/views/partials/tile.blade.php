@php
    $photo = $p['photo'] ?? null;
    $name  = $p['name'] ?? $p['nama'] ?? '-';
    $isUrl = $photo && \Illuminate\Support\Str::startsWith($photo, ['http://', 'https://']);
    $src   = $photo ? ($isUrl ? $photo : asset($photo)) : null;
@endphp

<div class="pm-thumb" style="aspect-ratio:1/1;border-radius:.9rem;min-height:280px">
    @if($src)
        <img src="{{ $src }}" alt="{{ $name }}"
             style="padding:.75rem"
             onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='grid';">
        <div style="display:none;font-size:5rem">📦</div>
    @else
        <div style="font-size:5rem">📦</div>
    @endif
</div>