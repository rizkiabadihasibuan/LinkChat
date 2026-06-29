<?php

use Illuminate\Support\Facades\Broadcast;

/**
 * Channel authorization untuk private chat.
 * User hanya bisa listen ke channel mereka sendiri.
 */
Broadcast::channel('chat.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
