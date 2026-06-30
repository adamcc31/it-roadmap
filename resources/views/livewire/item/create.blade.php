<div>
    <h3 class="mb-3">{{ trans('items.create') }}</h3>

    <form wire:submit="submit" class="space-y-5">
        {{ $this->form }}

        <flux:button wire:click="submit">
            {{ trans('items.create') }}
        </flux:button>
    </form>
</div>
