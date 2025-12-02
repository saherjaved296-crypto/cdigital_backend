<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $users = $this->userRepository->all($itemsPerPage, $search);

        return ResponseHelper::success($users);
    }

    public function show($id)
    {
        $user = $this->userRepository->find($id);

        return ResponseHelper::success($user);
    }

    public function store(Request $request)
    {
        $user = $this->userRepository->create($request->all());

        return ResponseHelper::success($user, 201);
    }

    public function update(Request $request, $id)
    {
        $user = $this->userRepository->update($id, $request->all());

        return ResponseHelper::success($user);
    }

    public function destroy($id)
    {
        $this->userRepository->delete($id);

        return ResponseHelper::success(null);
    }

    public function getCompanies()
    {
        $companies = Company::select('id', 'name')->get();

        return response()->json($companies);
    }

    public function getRoles()
    {
        $roles = Role::where('name', '!=', 'Super Admin')
            ->select('id', 'name', 'company_id')->get();

        return response()->json($roles);
    }

    public function updateAccount(User $user, Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'max:255'],
            'last_name' => ['required', 'max:255'],
            'phone' => ['nullable', 'max:35'],
        ]);
        $result = $this->userRepository->updateAccount($user, $request->all());

        return ResponseHelper::success($result);
    }

    public function updatePassword(User $user, Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (Hash::check($request->current_password, $user->password)) {
            $result = $this->userRepository->updatePassword($user, $request->all());

            return ResponseHelper::success($result);
        } else {
            return ResponseHelper::error('Current Password does not match', 500);
        }
    }

    public function updateAvatar(User $user, Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:255'],
            'phone' => ['nullable', 'max:35'],
        ]);
        $result = $this->userRepository->updateAvatar($user, $request->validated());

        return ResponseHelper::success($result);
    }
}
