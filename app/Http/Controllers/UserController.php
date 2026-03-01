<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserCollection;
use App\Mail\NewUserNotification;
use App\Mail\UserCreated;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function index(IndexUserRequest $request)
    {
        $query = User::where('active', true);

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        $sortBy = $request->input('sortBy', 'created_at');
        $query->orderBy($sortBy);

        $users = $query->withCount('orders')->paginate(10);

        return new UserCollection($users);
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'user',
            'active' => true,
        ]);

        Mail::to($user->email)->queue(new UserCreated($user));

        $administrators = User::administrators()->pluck('email')->toArray();

        Mail::to($administrators)->queue(new NewUserNotification($user));

        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'created_at' => $user->created_at->toISOString(),
        ]);
    }
}
