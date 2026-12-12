@props([
    'eyebrow' => 'Visi & Misi',
    'title',
    'description' => null,
    'vision' => null,
    'missions' => [],
    'muted' => true,
    'sectionClass' => '',
])

@php
    $visionParagraphs = filled($vision)
        ? (preg_split('/\R{2,}/', trim((string) $vision)) ?: [])
        : [];
    $missionList = array_values(array_filter(
        is_array($missions) ? $missions : [],
        fn ($item) => filled($item),
    ));
    $hasVision = $visionParagraphs !== [];
    $hasMissions = $missionList !== [];
    $hasBoth = $hasVision && $hasMissions;
@endphp

@if ($hasVision || $hasMissions)
    <section @class(['section', 'section-muted' => $muted, $sectionClass])>
        <div class="site-container">
            <div data-reveal>
                <x-section-heading :eyebrow="$eyebrow" :title="$title" :description="$description" />
            </div>

            <div @class(['vision-mission-grid', 'vision-mission-grid-single' => ! $hasBoth]) data-reveal-group>
                @if ($hasVision)
                    <article data-reveal class="vision-card">
                        <div class="vision-card-head">
                            <span class="vision-badge" aria-hidden="true">
                                <i class="fa-solid fa-bullseye" aria-hidden="true"></i>
                            </span>
                            <p class="eyebrow eyebrow-light">Visi</p>
                        </div>
                        <div class="vision-card-body">
                            @foreach ($visionParagraphs as $paragraph)
                                <p>{!! nl2br(e($paragraph)) !!}</p>
                            @endforeach
                        </div>
                    </article>
                @endif

                @if ($hasMissions)
                    <article data-reveal class="mission-card">
                        <div class="mission-card-head">
                            <span class="card-icon" aria-hidden="true">
                                <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                            </span>
                            <h3>Misi</h3>
                        </div>
                        <ol class="mission-list">
                            @foreach ($missionList as $index => $item)
                                <li>
                                    <span class="mission-number tabular-nums" aria-hidden="true">{{ $index + 1 }}</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </article>
                @endif
            </div>
        </div>
    </section>
@endif
