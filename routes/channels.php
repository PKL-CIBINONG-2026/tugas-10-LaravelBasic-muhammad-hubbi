<?php

use App\Models\Import;
use Illuminate\Support\Facades\Broadcast;

// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (string) $user->id === (string) $id;
// });

Broadcast::channel('imports.{importId}', function ($user, $importId) {
    return Import::where('id', $importId)
        ->where('user_id', $user->id)
        ->exists();
});
