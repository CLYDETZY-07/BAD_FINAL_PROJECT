<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $items = Account::orderBy('Account_ID', 'desc')->paginate(15);
        return view('accounts.index', ['accounts' => $items]);
    }

    public function create()
    {
        return view('accounts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'User_ID' => 'nullable|integer',
            'User_Type' => 'required|string|max:50',
            'UserName' => 'required|string|max:255',
            'password' => 'required|string|min:6|max:255',
        ]);

        $data['password'] = Hash::make($data['password']);

        Account::create($data);

        return redirect()->route('accounts.index')->with('success', 'Account created.');
    }

    public function show(Account $account)
    {
        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        $data = $request->validate([
            'User_ID' => 'nullable|integer',
            'User_Type' => 'required|string|max:50',
            'UserName' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|max:255',
        ]);

        // If password provided, hash it; otherwise remove it from data so it isn't updated
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $account->update($data);

        return redirect()->route('accounts.index')->with('success', 'Account updated.');
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Account deleted.');
    }
}
