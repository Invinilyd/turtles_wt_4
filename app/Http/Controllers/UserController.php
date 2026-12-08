<?php

namespace App\Http\Controllers;

use App\Models\Turtle;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Отображение списка пользователей
    public function index(Request $request)
    {
        $users = User::all();

        $friendIds = $request->user()->friends()->pluck('users.id')->flip();

        return view('users.index', compact('users', 'friendIds'));
    }

    public function befriend(Request $request, User $user)
    {
        abort_if($request->user()->is($user), 422, 'Нельзя добавить себя в друзья.');
        $request->user()->addFriend($user);

        return to_route('users.index')->with('success', 'Пользователь добавлен в друзья.');
    }

    public function unfriend(Request $request, User $user)
    {
        $request->user()->removeFriend($user);

        return to_route('users.index')->with('success', 'Пользователь удалён из друзей.');
    }

    public function feed(Request $request, User $user)
    {
        abort_unless($request->user()->is($user), 403);

        $turtles = Turtle::with('user')
            ->whereIn('user_id', $user->friends()->select('users.id')->toBase())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('turtles.index', ['turtles' => $turtles, 'isFeed' => true]);
    }
}