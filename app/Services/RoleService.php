<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Support\Facades\Gate;
use ReflectionClass;

class RoleService
{
    public function getRules()
    {
        $data = [];
        $allPolicies = Gate::policies();

        foreach ($allPolicies as $model => $policy) {
            $reflPolicy = new ReflectionClass($policy);
            $reflModel = new ReflectionClass($model);

            $data[] = [
                'model'     => basename($reflModel->getName()),
                'methods'   => array_column(array_values($reflPolicy->getMethods()), 'name')
            ];
        }

        return $data;
    }

    public function store($data)
    {
        $rules = [];
        foreach ($data['rules'] as $key => $value) {
            $rules = array_merge($rules, array_map(fn($str) => "$key.$str", $value));
        }

        $data['rules'] = implode(',', $rules);

        Role::create($data);
    }

    public function update($role, $data)
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $role->update($data);
    }
}
