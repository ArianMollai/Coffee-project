<?php

namespace App\Services\Users;

use App\Repositories\Users\Contracts\UserRepository;
use App\Services\Users\Contracts\UserServiceInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Events\UserRegistered;
use Illuminate\Support\Facades\Hash;

class UserServices implements UserServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(private UserRepository $user)
    {}

    public function list(): Collection
    {
        return $this->user->all();
    }

    public function get(int $id): User
    {
        return $this->user->find($id) ?? throw new ModelNotFoundException("User not found");
    }

    public function Create(array $data): User
    {
        $data['password'] = bcrypt($data['password']);

        $user=$this->user->Create($data);

        event(new UserRegistered($user));

        return $user;
    }

    public function update(int $id, array $data): ?User
    {
        $user=$this->get($id) ?? throw new ModelNotFoundException('User not found');

        $level=$data['level'] ?? $user->level;

        $roleIds=$data['role_ids'] ?? $this->user->GetRoles($user);

        if($level==="user" && count($roleIds) > 0){
            throw new Exception("A user cant have roles");
        }
        
        return DB::transaction(function () use($user, $data){
            $updatedUser=$this->user->update($user, $data);

            if(array_key_exists('role_ids', $data)){
                $this->user->SyncRoles($user, $data['role_ids']);
            }

            return $updatedUser->load('Roles');
        });
    }

    public function delete(int $id): void
    {
        $this->user->delete($this->get($id));
    }

    public function CreateNewUser(array $data): User
    {
        $level=$data['level'];

        $roleIds= $data['role_ids'] ?? [];

        if($level=== "user" && count($roleIds) > 0){
            throw new Exception("user cant have roles");
        }

        return DB::transaction(function () use($data){
            $user=$this->Create($data);

            if(array_key_exists('role_ids', $data)){
                $this->user->SyncRoles($user, $data['role_ids']);
            }

            return $user->load('Roles');
        });
    }

    public function UpdateUserLevel(int $userId){
        $user=$this->get($userId) ?? throw new ModelNotFoundException('User not found');

        $level=$user->Roles()->exists() ? 'admin' : 'user';

        return $this->user->update($user, ['level' => $level]);
    }

    public function updatePassword(int $id, array $data): ?User
    {
        $user=$this->get($id) ?? throw new ModelNotFoundException('User not found');

        if(!Hash::check($data['old_password'], $user->password)){
            throw new Exception("Current password is incorrect");
        }

        return $this->user->update($user, ['password' => Hash::make($data['new_password'])]);
    }

    public function getAdminSession(User $user): User
    {
        return $this->user->getUserAccessDetail($user);
    }
}

