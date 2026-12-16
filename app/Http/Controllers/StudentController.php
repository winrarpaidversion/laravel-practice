<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SaveAccountRequest;
use App\Models\Student;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudentController extends Controller
{
    private const RESOURCE = 'students';

    public function __construct(private readonly UserService $users)
    {
    }

    public function index(): View
    {
        return view('accounts.index', [
            'resource' => self::RESOURCE,
            'accounts' => $this->users->getStudentsList(),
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
        $account = $this->users->store($request->validated(), student: true);

        return to_route(self::RESOURCE.'.show', $account)->with('status', 'Запись создана.');
    }

    public function show(Student $student): View
    {
        return view('accounts.show', [
            'resource' => self::RESOURCE,
            'account' => $student,
        ]);
    }

    public function edit(Student $student): View
    {
        return view('accounts.form', [
            'resource' => self::RESOURCE,
            'account' => $student,
        ]);
    }

    public function update(SaveAccountRequest $request, Student $student): RedirectResponse
    {
        if (! $this->users->update($student, $request->validated())) {
            return back()->withErrors(['save' => 'Не удалось сохранить запись.']);
        }

        return to_route(self::RESOURCE.'.show', $student)->with('status', 'Изменения сохранены.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if (! $this->users->delete($student)) {
            return to_route(self::RESOURCE.'.show', $student)
                ->withErrors(['delete' => 'Не удалось удалить запись.']);
        }

        return to_route(self::RESOURCE.'.index')->with('status', 'Запись удалена.');
    }
}
