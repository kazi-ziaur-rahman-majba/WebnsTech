<?php

namespace App\Http\Controllers\Admin\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware(function (Request $request, $next) {
            $actor = json_decode($request->user()->permission ?? '{}', true);
            abort_unless(data_get($actor, 'users_all.employ_all.employ_permission') === 'employ_permission', 403);

            return $next($request);
        });
    }

    public function edit(string $id)
    {
        try {
            $user = User::findOrFail(Crypt::decryptString($id));
        } catch (DecryptException) {
            abort(404);
        }

        return view('admin.users.user.permission', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate(['permission' => ['sometimes', 'array']]);

        $user = User::findOrFail($id);
        $user->permission = json_encode($request->input('permission', []), JSON_THROW_ON_ERROR);
        $user->save();

        return back()->with('message', 'Permissions saved.');
    }
}
