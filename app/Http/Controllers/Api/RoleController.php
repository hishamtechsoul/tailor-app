<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected array $roles = [
        ['id' => 'admin', 'name' => 'Admin'],
        ['id' => 'tailor', 'name' => 'Tailor'],
        ['id' => 'customer', 'name' => 'Customer'],
    ];

    public function index()
    {
        return response()->json($this->roles);
    }

    public function show(string $id)
    {
        $role = collect($this->roles)->firstWhere('id', $id);

        if (!$role) {
            return response()->json(['message' => 'Role not found'], 404);
        }

        return response()->json($role);
    }
}
