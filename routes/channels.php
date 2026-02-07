<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('presence-room', function (User $user) {
    return ['id' => $user->id, 'name' => $user->name];
});
