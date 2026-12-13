@props(['site', 'footer'])

<footer id="footer" class="mt-16">
    {{-- Tier 1: Dark newsletter & help bar --}}
    <div class="bg-dark-footer py-14 text-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            {{-- Newsletter --}}
            <div>
                <h3 class="font-display text-xl font-medium text-white sm:text-2xl">
                    {{ $footer['newsletter']['title'] }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    {{ $footer['newsletter']['subtitle'] }}
                </p>

                @if (session('newsletter_success'))
                    <div class="mt-4 border border-emerald-500/40 bg-emerald-500/10 px-4 py-2.5 text-xs text-emerald-300">
                        {{ session('newsletter_success') }}
                    </div>
                @endif

                <form action="{{ route('landing.newsletter') }}" method="POST" class="mt-5 flex max-w-md">
                    @csrf
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="{{ $footer['newsletter']['placeholder'] }}"
                        class="w-full bg-white px-4 py-3 text-xs text-ink placeholder:text-ink-subtle focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="shrink-0 border border-white/20 bg-dark-footer px-5 py-3 text-xs font-semibold text-white transition hover:bg-white hover:text-ink cursor-pointer"
                    >
                        {{ $footer['newsletter']['button'] }}
                    </button>
                </form>

                <p class="mt-2.5 text-[14px] text-gray-500">
                    {{ $footer['newsletter']['disclaimer'] }}
                </p>
            </div>

            {{-- Need help & App download --}}
            <div class="lg:pl-12">
                <h3 class="font-display text-xl font-medium text-white sm:text-2xl">
                    {{ $footer['help']['title'] }}<br>
                    {{ $footer['help']['phone'] }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    {{ $footer['help']['hours'] }}
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <a href="#footer" class="inline-flex items-center gap-2 border border-white/20 bg-black px-3.5 py-2 text-left transition hover:border-white">
                        <span class="text-[13px] leading-tight text-gray-300">
                            Download on the<br>
                            <strong class="text-xs font-semibold text-white">App Store</strong>
                        </span>
                    </a>
                    <a href="#footer" class="inline-flex items-center gap-2 border border-white/20 bg-black px-3.5 py-2 text-left transition hover:border-white">
                        <span class="text-[13px] leading-tight text-gray-300">
                            GET IT ON<br>
                            <strong class="text-xs font-semibold text-white">Google Play</strong>
                        </span>
                    </a>
                </div>
                <p class="mt-2.5 text-[14px] text-gray-500">
                    {{ $footer['help']['app_note'] }}
                </p>
            </div>
        </div>
    </div>

    {{-- Tier 2: Light links & copyright --}}
    <div class="border-t border-border bg-canvas pt-12 pb-24 lg:pb-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-6">
                <div class="lg:col-span-2">
                    <a href="{{ route('landing.index') }}" class="inline-flex items-center gap-2.5">
                        <x-picture :src="$site['icon_logo']" alt="" width="32" height="32" class="h-8 w-8 object-contain" />
                        <x-picture :src="$site['word_logo']" :alt="$site['name']" width="150" height="24" class="h-6 w-auto object-contain" />
                    </a>
                    <p class="mt-3 max-w-xs text-xs leading-relaxed text-ink-muted">
                        {{ $footer['about'] }}
                    </p>
                    <p class="mt-3 text-xs text-ink">
                        {{ $site['phone'] }} – {{ $site['email'] }}
                    </p>
                </div>

                @foreach ($footer['columns'] as $col)
                    <div>
                        <h4 class="text-xs font-semibold text-ink">{{ $col['heading'] }}</h4>
                        <ul class="mt-3 space-y-2 text-xs text-ink-muted">
                            @foreach ($col['links'] as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" class="transition-colors hover:text-ink">
                                        {{ $link['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-border pt-6 text-[14px] text-ink-muted sm:flex-row">
                <div class="flex flex-wrap items-center gap-4">
                    <span>{{ $footer['copyright'] }}</span>
                    <div class="flex items-center gap-1.5">
                        @foreach ($footer['payments'] as $pm)
                            <span class="border border-border px-1.5 py-0.5 text-[13px] font-semibold text-ink">{{ $pm }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    @foreach ($footer['legal_links'] as $ll)
                        <a href="{{ $ll['url'] }}" class="hover:text-ink">{{ $ll['label'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</footer>
