<ul class="ml-3 text-aru-text">
    @foreach ($items as $key => $item)
        <li class="relative pl-4 before:absolute before:inset-y-0 before:left-0 before:border-l before:border-aru-border last:before:h-[22px] after:absolute after:top-[22px] after:left-0 after:w-4 after:border-t after:border-aru-border">
            @if (!empty($item['children']))
                <div x-data="{ expanded: false }" @keydown.escape="if (expanded) { $event.stopPropagation(); expanded = false; $refs.groupToggle.focus() }">
                    <button type="button" x-ref="groupToggle" @click="expanded = !expanded"
                        :aria-expanded="expanded.toString()" aria-controls="{{ $branch }}-{{ $key }}"
                        class="flex min-h-11 w-full items-center gap-2 rounded-lg px-2 text-left font-medium text-aru-primary hover:bg-aru-primary/5 focus-visible:outline-aru-primary">
                        <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"
                            class="size-4 shrink-0 transition-transform motion-reduce:transition-none" :class="{ 'rotate-90': expanded }">
                            <path d="m6 3 5 5-5 5" />
                        </svg>
                        {{ $item['label'] }}
                    </button>
                    <div id="{{ $branch }}-{{ $key }}" x-show="expanded" x-transition.opacity.duration.150ms>
                        @include('webaru_2026.partials.navigation_tree', ['items' => $item['children'], 'branch' => "$branch-$key"])
                    </div>
                </div>
            @else
                <a href="{{ isset($item['route']) ? route($item['route']) : $item['url'] }}" @if ($item['new_tab'] ?? false) target="_blank" rel="noopener noreferrer" @endif
                    @if (isset($item['route']) && request()->routeIs($item['route'])) aria-current="page" @endif
                    class="aria-[current=page]:bg-aru-primary/5 aria-[current=page]:text-aru-primary aria-[current=page]:font-semibold flex min-h-11 items-center rounded-lg px-2 py-2 transition-colors hover:bg-aru-primary/5 hover:text-aru-primary focus-visible:outline-aru-primary">
                    {{ $item['label'] }}
                </a>
            @endif
        </li>
    @endforeach
</ul>
