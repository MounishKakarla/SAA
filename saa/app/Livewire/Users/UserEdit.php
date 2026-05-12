<?php

namespace App\Livewire\Users;

use App\Models\Company;
use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit User')]
class UserEdit extends Component
{
    public ?User $user = null;
    public bool  $isNew = false;

    // Form fields
    public string $name            = '';
    public string $email           = '';
    public string $phone           = '';
    public string $password        = '';
    public string $role            = 'accountant';
    public bool   $is_active       = true;
    public array  $assignedCompanyIds = [];

    public array $companies = [];

    public function mount(?User $user = null): void
    {
        $this->companies = Company::orderBy('name')->get(['id', 'name'])->toArray();

        if ($user && $user->exists) {
            $this->user              = $user;
            $this->isNew             = false;
            $this->name              = $user->name;
            $this->email             = $user->email;
            $this->phone             = $user->phone;
            $this->role              = $user->role;
            $this->is_active         = $user->is_active;
            $this->assignedCompanyIds= $user->companies()->pluck('companies.id')->toArray();
        } else {
            $this->isNew = true;
        }
    }

    protected function rules(): array
    {
        $uniqueEmail = $this->isNew
            ? 'required|email|unique:users,email'
            : "required|email|unique:users,email,{$this->user?->id}";

        return [
            'name'               => 'required|string|max:255',
            'email'              => $uniqueEmail,
            'phone'              => 'nullable|string|max:20',
            'password'           => $this->isNew ? 'required|min:8' : 'nullable|min:8',
            'role'               => 'required|in:admin,accountant,jr_accountant',
            'is_active'          => 'boolean',
            'assignedCompanyIds' => 'array',
            'assignedCompanyIds.*'=> 'exists:companies,id',
        ];
    }

    public function save(): void
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $this->validate();

        $data = [
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'role'       => $validated['role'],
            'is_active'  => $validated['is_active'],
            'tenant_id'  => auth()->user()->tenant_id,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = bcrypt($validated['password']);
        }

        if ($this->isNew) {
            $user       = User::create($data);
            $this->user = $user;
        } else {
            $this->user->update($data);
        }

        // Sync company assignments
        $this->user->companies()->sync($validated['assignedCompanyIds']);

        $this->dispatch('notify', type: 'success', message: 'User saved successfully.');

        if ($this->isNew) {
            $this->redirect(route('users.edit', $this->user));
        }
    }

    public function render()
    {
        return view('livewire.users.user-edit');
    }
}
