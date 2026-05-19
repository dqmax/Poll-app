<?php

use App\Models\Option;
use App\Models\Poll;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Attributes\Computed;

new class extends Component {
    #[Computed]
    #[On('poll-created')]
    public function polls()
    {
        return Poll::with('options.votes')->latest()->get();
    }

    public function vote(Option $option)
    {
        $option->votes()->create();
    }
}
?>

<div>
    @forelse($this->polls as $poll)
        <div class="mb-4">
            <h3 class="mb-4 text-xl">
                {{$poll->title}}
            </h3>
            @foreach($poll->options as $option)
                <div class="flex gap-2 mb-2">
                    <button class="btn" wire:click.prevent="vote({{$option->id}})">Vote</button>
                    <p>{{ $option->name }} ({{ $option->votes->count()  }})</p>
                </div>
            @endforeach
        </div>
    @empty
        <div class="text-gray-500">
            No polls available
        </div>
    @endforelse
</div>


