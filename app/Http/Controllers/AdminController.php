<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $items = Admin::orderBy('Admin_ID', 'desc')->paginate(15);
        return view('admins.index', ['admins' => $items]);
    }

    public function create()
    {
        return view('admins.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'UserName' => 'required|string|max:255',
            'Password' => 'required|string|min:6|max:255',
        ]);

        $data['Password'] = Hash::make($data['Password']);

        Admin::create($data);

        return redirect()->route('admins.index')->with('success', 'Admin created.');
    }

    public function show(Admin $admin)
    {
        return view('admins.show', compact('admin'));
    }

    public function edit(Admin $admin)
    {
        return view('admins.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        $data = $request->validate([
            'UserName' => 'required|string|max:255',
            'Password' => 'nullable|string|min:6|max:255',
        ]);

        if (!empty($data['Password'])) {
            $data['Password'] = Hash::make($data['Password']);
        } else {
            unset($data['Password']);
        }

        $admin->update($data);

        return redirect()->route('admins.index')->with('success', 'Admin updated.');
    }

    public function destroy(Admin $admin)
    {
        $admin->delete();
        return redirect()->route('admins.index')->with('success', 'Admin deleted.');
    }
}
