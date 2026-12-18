<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:60', 'unique:users,email,'.$request->user()->id],
        ]);

        $request->user()->update($data);

        return back()->with(['success' => true, 'message' => 'Profil berhasil diperbarui.']);
    }
}
