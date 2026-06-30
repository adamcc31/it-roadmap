<section class="h-full">
    <flux:card class="min-w-[18rem] lg:w-92 flex flex-col max-h-full !p-0 overflow-hidden">
        <div
            class="p-2 font-semibold border-b border-gray-200 bg-gray-100/80 backdrop-blur-xl backdrop-saturate-150 dark:bg-gray-900 dark:text-white dark:border-b-gray-800">
            <div class="flex items-center justify-between">
                <a
                    href="{{ route('projects.boards.show', [$project, $board]) }}"
                    class="border-b border-dotted border-black text-gray-800 dark:text-white">
                    {{ $board->title }}
                </a>

                <flux:dropdown>
                    <flux:button variant="ghost" size="sm" class="!p-1">
                        <x-heroicon-o-adjustments-vertical class="w-4 h-4" />
                    </flux:button>

                    <flux:menu>
                        <div class="p-2">
                            <flux:input
                                type="text"
                                wire:model.live.debounce.300ms="search"
                                placeholder="{{ trans('general.search-items') }}"
                                size="sm"
                            />
                        </div>

                        <flux:menu.separator />

                        <flux:menu.item
                            wire:click="setSortBy('created_at')"
                            :class="$sortBy === 'created_at' ? 'font-medium' : ''"
                        >
                            {{ trans('general.sort-newest') }}
                        </flux:menu.item>
                        <flux:menu.item
                            wire:click="setSortBy('total_votes')"
                            :class="$sortBy === 'total_votes' ? 'font-medium' : ''"
                        >
                            {{ trans('general.sort-most-voted') }}
                        </flux:menu.item>
                        <flux:menu.item
                            wire:click="setSortBy('last_commented')"
                            :class="$sortBy === 'last_commented' ? 'font-medium' : ''"
                        >
                            {{ trans('general.sort-last-commented') }}
                        </flux:menu.item>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </div>
        <ul class="p-2 space-y-2 overflow-y-auto flex-1 min-h-0">
            @forelse($items as $item)
                <li>
                    <flux:card as="a" href="{{ route('projects.items.show', [$project, $item]) }}" class="block space-y-4 hover:bg-gray-50 dark:hover:bg-gray-950">
                        <div class="flex justify-between">
                            <p>
                                {{ $item->title }}
                            </p>

                            <div class="flex items-center">
                                @if($item->isPrivate())
                                    <span x-data x-tooltip.raw="{{ trans('items.item-private') }}">
                                        <x-heroicon-s-lock-closed class="text-gray-500 fill-gray-500 w-5 h-5" />
                                    </span>
                                @endif
                                @if($item->isPinned())
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                         x-data
                                         x-tooltip.raw="{{ trans('items.item-pinned') }}"
                                         class="text-gray-500 fill-gray-500">
                                        <path
                                            d="M15 11.586V6h2V4a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2h2v5.586l-2.707 1.707A.996.996 0 0 0 6 14v2a1 1 0 0 0 1 1h4v3l1 2 1-2v-3h4a1 1 0 0 0 1-1v-2a.996.996 0 0 0-.293-.707L15 11.586z"></path>
                                    </svg>
                                @endif
                            </div>
                        </div>

                        <footer class="flex items-end justify-between">
                            <flux:badge size="sm" variant="outline">
                                {{ $item->created_at->isoFormat('ll') }}
                            </flux:badge>

                            <div class="text-gray-500 text-sm">
                                {{ $item->total_votes }} {{ trans_choice('messages.votes', $item->total_votes) }}
                            </div>
                        </footer>
                    </flux:card>
                </li>
            @empty
                <li>
                    <flux:card class="text-center opacity-70 border-dashed">
                        <flux:text>{{ trans('items.no-items') }}</flux:text>
                    </flux:card>
                </li>
            @endforelse
        </ul>
    </flux:card>
</section>
