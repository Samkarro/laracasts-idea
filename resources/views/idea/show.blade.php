<x-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="flex justify-between">
            <div class="btn btn-outlined">
                <a href="{{ route('idea.index') }}">Go back to ideas</a>
            </div>

            <div class="flex gap-4 items-center">
                <button class="btn btn-outlined">Edit idea</button>
                <form action="{{ route('idea.destroy', $idea) }}">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-outlined text-red-500">Delete</button>
                </form>
            </div>
        </div>
        <div class="mt-8 space-y-6">
            <h1 class="font-bold text-4xl">{{ $idea->title }}</h1>

            <div class="mt-2 flex gap-x-3 items-center">
                <x-idea.status-label
                    status="{{ $idea->status->value }}">{{ $idea->status->label() }}</x-idea.status-label>
                <div class="text-muted-foreground text-sm">{{ $idea->created_at->diffForHumans() }}</div>
            </div>

            <x-idea.card class="mt-6">
                <div class="text-foreground max-w-none cursor-pointer">
                    {{ $idea->description }}
                </div>
            </x-idea.card>

            @if ($idea->links->count())
                <div>
                    <h3 class="font-bold text-xl mt-6 mb-3">Links</h3>

                    <div class="space-y-1.5">
                        @foreach ($idea->links as $link)
                            <x-idea.card :href="$link" class="text-primary font-medium flex gap-x-3 items-center">
                                {{ $link }}
                            </x-idea.card>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>
</x-layout>
