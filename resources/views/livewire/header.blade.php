<header class="sticky top-0 z-10 w-full bg-brand-500 shadow text-white dark:bg-gray-900 dark:border-b dark:border-white/10"
        x-data="{ open: false }"
        @keydown.window.cmd.k.prevent="$dispatch('open-spotlight')"
        @keydown.window.ctrl.k.prevent="$dispatch('open-spotlight')">
    <div class="w-full px-4 mx-auto sm:px-6 md:px-8 max-w-[1500px]">
        <nav class="flex items-center justify-between h-20">
            <a class="text-2xl font-semibold tracking-tight"
               href="{{ route('home') }}">
                @if(!is_null($logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($logo))
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logo) }}?v={{ \Illuminate\Support\Facades\Storage::disk('public')->lastModified($logo) }}" alt="{{ config('app.name') }}"
                         class="h-8"/>
                @else
                    {{ config('app.name') }}
                @endif
            </a>

            <ul class="items-center hidden space-x-2 text-sm font-medium lg:flex">
                @if(app(\App\Settings\ColorSettings::class)->darkmode)
                    <li x-data="themeToggle">
                        <div class="relative" x-data="{ open: false }">
                            <flux:button
                                type="button"
                                @click="open = !open"
                                @click.away="open = false"
                                variant="ghost"
                                size="sm"
                                class="!text-white hover:!bg-white/10"
                            >
                                <x-heroicon-o-sun x-show="theme === 'light'" class="w-5 h-5"/>
                                <x-heroicon-o-moon x-show="theme === 'dark'" class="w-5 h-5"/>
                                <x-heroicon-o-computer-desktop x-show="theme === 'auto'" class="w-5 h-5"/>
                            </flux:button>

                            <div
                                x-show="open"
                                x-cloak
                                @click="open = false"
                                class="absolute right-0 z-50 mt-2 w-48 origin-top-right rounded-lg bg-white dark:bg-gray-800 shadow-lg ring-1 ring-black/5 dark:ring-white/10"
                            >
                                <div class="py-1">
                                    <button type="button" @click="setTheme('light')"
                                        class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <x-heroicon-o-sun class="w-5 h-5"/>
                                        <span>Light</span>
                                    </button>
                                    <button type="button" @click="setTheme('dark')"
                                        class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <x-heroicon-o-moon class="w-5 h-5"/>
                                        <span>Dark</span>
                                    </button>
                                    <button type="button" @click="setTheme('auto')"
                                        class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <x-heroicon-o-computer-desktop class="w-5 h-5"/>
                                        <span>Auto</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </li>
                @endif

                <li>
                    <flux:button
                        type="button"
                        @click="$dispatch('open-spotlight')"
                        variant="ghost"
                        size="sm"
                        class="!text-white hover:!bg-white/10"
                    >
                        <x-heroicon-o-magnifying-glass class="w-5 h-5" />
                        <span>{{ trans('spotlight.search_button') }}</span>
                        <kbd class="hidden sm:inline-block ml-1 rounded border border-white/20 px-2 py-0.5 text-xs font-semibold">
                            ⌘K
                        </kbd>
                    </flux:button>
                </li>

                @guest
                    <li>
                        <flux:button as="a" href="{{ route('login') }}" variant="ghost" class="!text-white hover:!bg-white/10">
                            {{ trans('auth.login') }}
                        </flux:button>
                    </li>
                    @if(! app(App\Settings\GeneralSettings::class)->disable_user_registration)
                        <li>
                            <flux:button as="a" href="{{ route('register') }}" variant="ghost" class="!text-white hover:!bg-white/10">
                                {{ trans('auth.register') }}
                            </flux:button>
                        </li>
                    @endif
                @endguest

                @auth
                    @if(auth()->user()->hasAdminAccess())
                        <li>
                            <flux:button as="a" href="{{ \Filament\Pages\Dashboard::getUrl() }}" variant="ghost" class="!text-white hover:!bg-white/10 !p-2">
                                <x-heroicon-o-cog class="w-5 h-5"/>
                            </flux:button>
                        </li>
                    @endif
                    <li>
                        <flux:button as="a" href="{{ route('profile') }}" variant="ghost" class="!text-white hover:!bg-white/10 !p-1">
                            <flux:avatar size="sm" src="{{ auth()->user()->getGravatar() }}" alt="{{ auth()->user()->name }}" />
                        </flux:button>
                    </li>
                @endauth

                <li class="pl-1">
                    {{ $this->submitItemAction }}
                </li>
            </ul>

            <!-- Mobile hamburger -->
            <div class="lg:hidden">
                <flux:button
                    variant="ghost"
                    class="!text-white"
                    @click="open = !open"
                >
                    <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.75 5.75H19.25"/>
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.75 18.25H19.25"/>
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.75 12H19.25"/>
                    </svg>
                </flux:button>
            </div>
        </nav>

        <!-- Mobile menu -->
        <div class="-mx-2 lg:hidden" x-show="open" x-cloak>
            <div class="border-t border-brand-400 dark:border-white/10"></div>

            <nav class="flex flex-col py-2 space-y-1 text-sm font-medium text-white">
                <flux:navlist>
                    <flux:navlist.item href="{{ route('home') }}">{{ trans('general.dashboard') }}</flux:navlist.item>
                    <flux:navlist.item href="{{ route('my') }}">{{ trans('items.my-items') }}</flux:navlist.item>
                    <flux:navlist.item href="{{ route('profile') }}">{{ trans('auth.profile') }}</flux:navlist.item>
                    <flux:navlist.item href="{{ route('activity') }}">{{ trans('general.activity') }}</flux:navlist.item>
                    @if(app(App\Settings\GeneralSettings::class)->enable_changelog)
                        <flux:navlist.item href="{{ route('changelog') }}">{{ trans('changelog.changelog') }}</flux:navlist.item>
                    @endif
                </flux:navlist>

                <flux:button
                    type="button"
                    @click="$dispatch('open-spotlight')"
                    variant="ghost"
                    class="!text-white justify-start"
                >
                    <x-heroicon-o-magnifying-glass class="w-5 h-5" />
                    <span>{{ trans('spotlight.search_button') }}</span>
                    <kbd class="ml-auto rounded border border-white/20 px-2 py-0.5 text-xs font-semibold">⌘K</kbd>
                </flux:button>

                <div class="px-2 pt-2">
                    {{ $this->submitItemAction }}
                </div>
            </nav>

            <nav class="flex flex-col py-2 space-y-1 text-sm font-medium text-white">
                @foreach($projects as $project)
                    <flux:navlist.item href="{{ route('projects.show', $project) }}">{{ $project->title }}</flux:navlist.item>
                @endforeach
            </nav>
        </div>
    </div>
    <x-filament-actions::modals />
</header>
