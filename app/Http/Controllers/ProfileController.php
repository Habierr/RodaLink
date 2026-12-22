<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerProfileRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            // Admin: simple profile
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
                'phone' => ['nullable', 'regex:/^01\d-?\d{7,8}$/'],
            ], ['phone.regex' => 'Contact number must be a Malaysian mobile number, e.g. 012-3456789.']);
        } else {
            // Customer: full identity details. New documents are optional when editing.
            $data = $request->validate(
                CustomerProfileRules::rules($user->id, documentsRequired: false),
                CustomerProfileRules::messages()
            );

            foreach (['ic_image' => 'documents/ic', 'license_image' => 'documents/license'] as $field => $folder) {
                if ($request->hasFile($field)) {
                    if ($user->{$field}) {
                        Storage::disk('local')->delete($user->{$field});
                    }
                    $data[$field] = $request->file($field)->store($folder, 'local');
                } else {
                    unset($data[$field]);
                }
            }
        }

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.different' => 'The new password must be different from the current password.',
        ]);

        $request->user()->update(['password' => Hash::make($request->password)]);

        return redirect()->route('profile.edit')->with('success', 'Password changed successfully.');
    }
}