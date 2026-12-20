<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($role = $request->string('role')->trim()->toString()) {
            $query->where('role', $role);
        }
        if ($q = $request->string('q')->trim()->toString()) {
            $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }

        $users = $query->orderBy('id')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($user->id === $request->user()->id && ! $validated['is_active']) {
            return back()->with('error', 'Không thể tự khóa tài khoản đang đăng nhập.');
        }

        $user->update($validated);

        return back()->with('success', "Đã cập nhật tài khoản {$user->email}.");
    }
}