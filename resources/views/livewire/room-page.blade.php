<?php

use Livewire\Component;

new class extends Component {
    public string $name = '';

    public function mount(string $name): void
    {
        $this->name = $name;
    }
};

?>

<div class="w-full max-w-md mx-auto p-8 bg-white rounded-lg shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Room</h1>
        <span class="text-sm text-gray-500">Connected as: {{ $name }}</span>
    </div>

    <div class="mb-4">
        <livewire:presence-list :name="$name" />
    </div>

    <div>
        <a href="{{ route('home') }}" class="text-sm text-blue-500 hover:underline" wire:navigate>&larr; Leave the room
            (wire:navigate)</a>
    </div>
    <div>
        <a href="{{ route('home') }}" class="text-sm text-blue-500 hover:underline">&larr; Leave the room (full
            page refresh)</a>
    </div>
</div>
