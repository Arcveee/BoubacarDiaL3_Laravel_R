<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Repositories\UserRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private UserRepository $repo)
    {
    }

    public function index(): View
    {
        return view('users.index', [
            'users' => $this->repo->all(),
        ]);
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        if ($this->repo->findByLogin($request->login)) {
            return back()->withInput()->withErrors(['login' => 'Ce login est déjà utilisé.']);
        }

        $this->repo->create($request->validated());

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(string $id): View
    {
        $user = $this->repo->find($id);

        abort_if($user === null, 404);

        unset($user['password']);

        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, string $id): RedirectResponse
    {
        $existing = $this->repo->findByLogin($request->login);

        if ($existing !== null && $existing['id'] !== $id) {
            return back()->withInput()->withErrors(['login' => 'Ce login est déjà utilisé.']);
        }

        $updated = $this->repo->update($id, $request->validated());

        abort_if($updated === null, 404);

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }
}
