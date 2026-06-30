<flux:modal wire:close="closeModal" name="create-item">
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <flux:heading size="lg">{{ trans('items.create') }}</flux:heading>
            <flux:button variant="ghost" size="sm" wire:click="$dispatch('closeModal')">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </flux:button>
        </div>

        @auth
            @if(! auth()->user()->needsToVerifyEmail())
                <div @class(['hidden' => !$similarItems->count()])>
                    <flux:subheading>{{ trans('items.similar-results') }}</flux:subheading>
                    <ul class="max-h-20 overflow-y-auto list-disc list-inside mt-2">
                        @foreach($similarItems as $similarItem)
                            <li>
                                <a href="{{ route('items.show', $similarItem->slug ?? '') }}"
                                class="border-b border-brand-500 border-dotted text-brand-500 hover:text-brand-700">
                                    <span class="truncate"> {{ $similarItem->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{ $this->form }}
            @else
                <flux:callout variant="warning" icon="exclamation-triangle">
                    {{ trans('auth.verify-notice') }}
                    {{ trans('auth.verify-if-not-received') }},
                    <form method="POST" action="{{ route('verification.resend') }}" class="inline">
                        @csrf
                        <flux:button type="submit" variant="ghost" size="sm" class="border-b border-dotted border-blue-500 font-semibold">
                            {{ trans('auth.verify-request-new') }}
                        </flux:button>.
                    </form>
                </flux:callout>
            @endif
        @endauth
        @guest
            <p>{{ trans('items.login_to_submit_item') }}</p>
        @endguest

        <div class="flex justify-end gap-3">
            @auth
                @if(!auth()->user()->needsToVerifyEmail())
                    <flux:button wire:click="submit">
                        {{ trans('items.create') }}
                    </flux:button>
                @endif()
            @endauth

            <flux:button variant="outline" wire:click="$dispatch('closeModal')">
                {{ trans('general.close') }}
            </flux:button>
        </div>
    </div>
</flux:modal>
