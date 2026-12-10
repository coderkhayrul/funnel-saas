@props([
    'blocks' => [],
    'themeColors' => [],
    'bundles' => [],
    'funnel' => null,
    'product' => null,
    'isDigital' => false,
    'preview' => false,
])

@php
    $primary = $themeColors['primary'] ?? '#4f46e5';
    $accent = $themeColors['accent'] ?? '#f59e0b';
    $bg = $themeColors['bg'] ?? '#ffffff';
    $surface = $themeColors['surface'] ?? '#ffffff';
    $text = $themeColors['text'] ?? '#0f172a';

    $typeAliases = [
        'hero' => 'hero_split',
        'benefits' => 'benefits_grid',
    ];
@endphp

<div class="funnel-theme-scope"
     style="--tpl-primary: {{ $primary }}; --tpl-accent: {{ $accent }}; --tpl-bg: {{ $bg }}; --tpl-surface: {{ $surface }}; --tpl-text: {{ $text }}; color: var(--tpl-text);">
    @foreach(($blocks ?? []) as $block)
        @php
            $rawType = (string) ($block['type'] ?? '');
            $resolvedType = $typeAliases[$rawType] ?? $rawType;
            $componentName = 'funnel-blocks.' . $resolvedType;
        @endphp

        @if($resolvedType !== '' && \Illuminate\Support\Facades\View::exists('components.' . $componentName))
            @php
                $skipFadeWrap = in_array($resolvedType, ['announcement_strip', 'hero_split', 'hero_video', 'sticky_mobile_cta'], true);
            @endphp

            @if($skipFadeWrap)
                <x-dynamic-component
                    :component="$componentName"
                    :block="$block"
                    :funnel="$funnel"
                    :product="$product"
                    :bundles="$bundles"
                    :is-digital="$isDigital"
                    :preview="$preview"
                />
            @else
                <div data-animate="fade-up">
                    <x-dynamic-component
                        :component="$componentName"
                        :block="$block"
                        :funnel="$funnel"
                        :product="$product"
                        :bundles="$bundles"
                        :is-digital="$isDigital"
                        :preview="$preview"
                    />
                </div>
            @endif
        @endif
    @endforeach
</div>
