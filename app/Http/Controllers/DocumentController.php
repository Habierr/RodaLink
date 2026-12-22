<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * IC and licence files are private. They are only shown through this controller,
 * to the customer who owns them or to an admin.
 */
class DocumentController extends Controller
{
    public function show(Request $request, User $user, string $type)
    {
        abort_unless($request->user()->isAdmin() || $request->user()->id === $user->id, 403);

        $field = match ($type) {
            'ic' => 'ic_image',
            'license' => 'license_image',
            default => abort(404),
        };

        abort_unless($user->{$field} && Storage::disk('local')->exists($user->{$field}), 404);

        return Storage::disk('local')->response($user->{$field});
    }
}