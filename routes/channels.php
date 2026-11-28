<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;

//private channel for each user
Broadcast::channel('users.{id}', fn (User $user, int $id) => $user->id === $id);
