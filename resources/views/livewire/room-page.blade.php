<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component {
    public string $name = '';

    /** @var array<int, array{id: int, name: string}> */
    public array $users = [];

    public function mount(string $name): void
    {
        $this->name = $name;

        $user = User::firstOrCreate(
            ['name' => $name],
            [
                'email' => Str::slug($name).'-'.Str::random(4).'@presence.local',
                'password' => Str::random(32),
            ]
        );

        Auth::login($user);
    }

    /** @return array<string, string> */
    public function getListeners(): array
    {
        return [
            'echo-presence:presence-room,here' => 'handleHere',
            'echo-presence:presence-room,joining' => 'handleJoining',
            'echo-presence:presence-room,leaving' => 'handleLeaving',
        ];
    }

    public function handleHere(array $users): void
    {
        $this->users = $users;
    }

    public function handleJoining(array $user): void
    {
        $this->users[] = $user;
    }

    public function handleLeaving(array $user): void
    {
        $this->users = array_values(
            array_filter($this->users, fn (array $u) => $u['id'] !== $user['id'])
        );
    }
};

?>

<div class="w-full max-w-md mx-auto p-8 bg-white rounded-lg shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Room</h1>
        <span class="text-sm text-gray-500">Connected as: {{ $name }}</span>
    </div>

    <div class="mb-4">
        <h2 class="text-sm font-medium text-gray-500 mb-2">
            People here ({{ count($users) }})
        </h2>

        <ul class="space-y-2">
            @forelse ($users as $user)
                <li wire:key="user-{{ $user['id'] }}" class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <span class="w-2 h-2 bg-green-500 rounded-full shrink-0"></span>
                    <span class="font-medium">{{ $user['name'] }}</span>
                </li>
            @empty
                <li class="text-gray-400 text-sm italic">No one else is here yet...</li>
            @endforelse
        </ul>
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
