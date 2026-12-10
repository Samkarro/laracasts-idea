<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2">Capture your thoughs. Make a plan.</p>
        </header>

        <x-idea.card x-data @click="$dispatch('open-modal', { show: true })" is="button"
            class="mb-5 cursor-pointer h-32 text-align-left w-max" data-test="create-idea-button">
            hej
        </x-idea.card>


        <div class="flex gap-2.5">
            <a href="/ideas" class="btn {{ request('status') === null ? '' : 'btn-outlined' }}">All <span
                    class="text-xs pl-3">{{ $statusCounts->get('all') }}</span></a>
            @foreach (App\IdeaStatus::cases() as $status)
                <a href="/ideas?status={{ $status->value }}"
                    class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }}">
                    {{ $status->label() }} <span class="text-xs pl-3">{{ $statusCounts->get($status->value) }}</span>
                </a>
            @endforeach
        </div>

        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($ideas as $idea)
                    <x-idea.card href="{{ route('idea.show', $idea) }}">
                        <h3 class="text-foreground text-lg">{{ $idea->title }}</h3>
                        <div class="mt-2 ">
                            <x-idea.status-label status="{{ $idea->status }}">
                                {{ $idea->status->label() }}
                            </x-idea.status-label>
                        </div>
                        <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
                        <div class="mt-4" class>{{ $idea->created_at->diffForHumans() }}</div>
                    </x-idea.card>
                @empty
                    <p>No ideas at this time</p>
                @endforelse
            </div>
        </div>

        <div x-data="{ show: false, name: 'create-idea' }" x-show="show" @open-modal.window="show = true"
            @keydown.escape.window="show = false" @close-modal="show = false"
            class="fixed inset-0 z-50 flex items-center
            justify-center bg-black/50 backfrop-blur-xs">
            <x-idea.card @click.away="show = false" is="div"
                class="shadow-xl max-w-2xl w-full max-h-[80dvh] overflow-auto">
                <div class="flex align-center justify-between">
                    <h2 class="font-bold text-2xl mb-4">New Idea</h2>
                    <button class="flex align center justify center" @click="show = false"
                        aria-label="Close modals">X</button>
                </div>

                <form x-data="{ status: 'pending' }" action="{{ route('idea.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <x-form.field label="Title" name="title" placeholder="Enter a title for your idea" autofocus
                            required />


                        <div>
                            <label for="status" class="label">Status</label>

                            <div class="flex gap-x-3">
                                @foreach (App\IdeaStatus::cases() as $status)
                                    <button type="button" class="btn flex-1 h-10"
                                        data-test="button-status-{{ $status->value }}"
                                        @click="status = @js($status->value)"
                                        :class="status === @js($status->value) ? '' : 'btn-outlined'">{{ $status->label() }}</button>
                                @endforeach
                            </div>

                            <input type="hidden" name="status" :value="status">
                        </div>

                        <x-form.error name="status"></x-form.error>

                        <x-form.field label="Description" name="description"
                            placeholder="Enter a description for your idea" type="textarea" />
                    </div>
                    <div class="flex justify-end gap-x-5 mt-4">
                        <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                        <button type="submit" class="btn">Create</button>
                    </div>
                </form>
            </x-idea.card>
        </div>
    </div>
</x-layout>
