@props([
    'items' => [],
    'pageTitle' => null,
])

@php
    $dashboardUrl = route('dashboard');
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            $dashboardUrl = route('admin.dashboard');
        } elseif (auth()->user()->isMahasiswa()) {
            $dashboardUrl = route('student.dashboard');
        } elseif (auth()->user()->isDosen()) {
            $dashboardUrl = route('dosen.dashboard');
        }
    }

    $breadcrumbItems = [];
    
    // Always start with Dashboard as home
    $breadcrumbItems[] = [
        'label' => 'Dashboard',
        'url' => $dashboardUrl,
    ];

    if (!empty($items)) {
        foreach ($items as $item) {
            if (is_array($item)) {
                $breadcrumbItems[] = $item;
            } else {
                $breadcrumbItems[] = ['label' => (string) $item, 'url' => null];
            }
        }
    } elseif (!empty($pageTitle) && strtolower($pageTitle) !== 'dashboard') {
        $breadcrumbItems[] = [
            'label' => $pageTitle,
            'url' => null,
        ];
    }
@endphp

<nav aria-label="Breadcrumb" class="mb-5">
    <ol class="flex items-center flex-wrap gap-y-1">
        @foreach($breadcrumbItems as $index => $item)
            @php
                $isLast = $index === count($breadcrumbItems) - 1;
            @endphp

            {{-- Separator --}}
            @if($index > 0)
                <li aria-hidden="true" class="mx-3 select-none">
                    <svg class="w-3.5 h-3.5" style="color: #d21f1c; opacity: 0.45;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </li>
            @endif

            <li class="inline-flex items-center">
                @if(!$isLast && !empty($item['url']))
                    <a href="{{ $item['url'] }}" style="color: #d21f1c;" class="text-sm font-semibold hover:underline underline-offset-4 decoration-2 transition-all duration-200 hover:opacity-80">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="text-sm font-bold" style="color: #d21f1c;{{ $isLast ? ' opacity: 1;' : '' }}">
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
