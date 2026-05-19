<?php

use App\Models\Poll;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {
    #[Validate('required|min:3|max:50')]
    public string $title = '';

    #[Validate([
        'options' => ['required', 'array', 'min:1', 'max:10'],
        'options.*' => ['required', 'min:1', 'max:15', ],
    ],
        message: [
            'options.*.min' => 'The title is empty'
        ]
    )]
    public array $options = [];

    public function createPoll()
    {
        $data = $this->validate();

        Poll::create($data)
            ->options()
            ->createMany(collect($this->options)
                ->map(fn($option) => ['name' => $option])
                ->all()
            );

        $this->reset('title', 'options');

        $this->dispatch('poll-created');
    }

    public function addOption()
    {
        $this->options[] = '';
    }

    public function deleteOption($index)
    {
        unset($this->options[$index]);
        $this->options = array_values($this->options);
    }
};
?>

<form wire:submit.prevent="createPoll">
    <label>
        Title: {{ $title }}
        <input type="text" wire:model.live="title">
        @error('title') <span style="color: red;">{{ $message }}</span> @enderror
    </label>

    <button type="submit" class="btn mt-4 mb-4" wire:click.prevent="addOption">Add option</button>
    <button class="btn mt-4" type="submit">Create Poll</button>


    @foreach($options as $index => $option)
        <label>
            <div>OPTION - {{ $index + 1}}</div>
            <div class="flex gap-2">
                <input type="text" wire:model.live="options.{{ $index }}">
                <button class="btn" wire:click.prevent="deleteOption({{$index}})">Remove</button>
            </div>
            @error("options.{$index}")<div class="error">{{ $message }}</div> @enderror
        </label>
    @endforeach

</form>
