<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Inertia\Inertia;

class UserController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return Inertia::render('Admin/User/Index', [
            'users' => User::paginate(20)
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/User/Create', [
            'roles' => Role::get()
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $this->service->store($data);

        return redirect()->route('admin.user.list');
    }

    public function show() {}

    public function edit(User $user)
    {
        return Inertia::render('Admin/User/Edit', [
            'user' => $user,
            'roles' => Role::select(['id', 'name'])->get()
        ]);
    }

    public function update(UpdateRequest $request, User $user)
    {
        $data = $request->validated();

        $this->service->update($user, $data);

        return redirect()->route('admin.user.list');
    }
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.user.list');
    }
}
