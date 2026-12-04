<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function destroy(Request $request)
    {
        $request->validate([
            'key' => ['required', 'string', 'size:64'],
        ]);

        $user = auth()->user();

        $dismissed = $user->dismissed_notifications ?? [];

        if (!in_array($request->key, $dismissed)) {
            $dismissed[] = $request->key;
        }

        $user->dismissed_notifications = $dismissed;
        $user->save();

        return back();
    }
}