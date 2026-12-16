<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SaveAccountRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    private const RESOURCE = 'users';

    public function __construct(private readonly UserService $users)
    {
    }

    public function index(): View
    {
        return view('accounts.index', [
            'resource' => self::RESOURCE,
            'accounts' => $this->users->getAllPaginated(),
        ]);
    }

    public function create(): View
    {
        return view('accounts.form', [
            'resource' => self::RESOURCE,
            'account' => null,
        ]);
    }

    public function store(SaveAccountRequest $request): RedirectResponse
    {
        $account = $this->users->store($request->validated());

        return to_route(self::RESOURCE.'.show', $account)->with('status', 'Запись создана.');
    }

    public function show(User $user): View
    {
        return view('accounts.show', [
            'resource' => self::RESOURCE,
            'account' => $user,
        ]);
    }

    public function edit(User $user): View
    {
        return view('accounts.form', [
            'resource' => self::RESOURCE,
            'account' => $user,
        ]);
    }

    public function update(SaveAccountRequest $request, User $user): RedirectResponse
    {
        if (! $this->users->update($user, $request->validated())) {
            return back()->withErrors(['save' => 'Не удалось сохранить запись.']);
        }

        return to_route(self::RESOURCE.'.show', $user)->with('status', 'Изменения сохранены.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (! $this->users->delete($user)) {
            return to_route(self::RESOURCE.'.show', $user)
                ->withErrors(['delete' => 'Не удалось удалить запись.']);
        }

        return to_route(self::RESOURCE.'.index')->with('status', 'Запись удалена.');
    }
}
