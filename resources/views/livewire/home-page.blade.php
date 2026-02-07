<?php

use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {
    #[Validate('required|min:2|max:50')]
    public string $name = '';

    public function enter(): void
    {
        $this->validate();

        $this->redirect(route('room', ['name' => $this->name]));
    }
};

?>

<div class="w-full max-w-md mx-auto p-8 bg-white rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-center">Join the room</h1>

    <form wire:submit="enter" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Your name</label>
            <input
                type="text"
                id="name"
                wire:model="name"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter your name..."
                autofocus
            />
            @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        <button
            type="submit"
            class="w-full py-2 px-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium cursor-pointer"
        >
            Enter
        </button>
    </form>
</div>
