@props(['kicker', 'heading', 'description' => null])

<div class="page-header">
    <div>
        <p class="kicker">{{ $kicker }}</p>
        <h1>{{ $heading }}</h1>
        @if ($description)
            <p class="lede">{{ $description }}</p>
        @endif
    </div>
    @if (trim($slot) !== '')
        <div class="page-actions">{{ $slot }}</div>
    @endif
</div>
