<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Role\StoreRequest;
use App\Http\Requests\Role\UpdateRequest;
use App\Models\Role;
use App\Services\RoleService;
use Inertia\Inertia;

class RoleController extends Controller
{
    protected $service;

    public function __construct(RoleService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return Inertia::render('Admin/Role/Index', [
            'roles' => Role::paginate(20)
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Role/Create', [
            'policies' => $this->service->getRules()
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $this->service->store($data);

        return redirect()->route('admin.role.list');
    }

    public function show() {}

    public function edit(Role $role)
    {
        return Inertia::render('Admin/Role/Edit', [
            'role' => $role,
            'policies' => $this->service->getRules()
        ]);
    }

    public function update(UpdateRequest $request, Role $role)
    {
        $data = $request->validated();

        $this->service->update($role, $data);

        return redirect()->route('admin.role.list');
    }
    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('admin.role.list');
    }
}
