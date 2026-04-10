@php
    $iconPaths = preg_split('/(?<=[^M]) M(?=[^M])/', trim($icon));
    if (count($iconPaths) === 1) $iconPaths = [$icon];
@endphp
<a href="{{ $href }}" wire:navigate
   :title="!$store.nav.expanded ? '{{ addslashes($label) }}' : ''"
   class="group relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 whitespace-nowrap overflow-hidden
       {{ $active ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-gray-100 hover:bg-white/5' }}"
   :class="$store.nav.expanded ? '' : 'justify-center'">

    @if($active)
        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 rounded-r-full {{ $accentBar ?? 'bg-indigo-400' }}"></span>
    @endif

    <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'opacity-100' : 'opacity-50 group-hover:opacity-80' }}"
         fill="none" stroke="currentColor" viewBox="0 0 24 24">
        @foreach($iconPaths as $p)
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ trim($p) }}"/>
        @endforeach
    </svg>

    <span class="overflow-hidden transition-all duration-150"
          :class="$store.nav.expanded ? 'opacity-100 max-w-xs' : 'opacity-0 max-w-0 pointer-events-none'">
        {{ $label }}
    </span>
</a>
