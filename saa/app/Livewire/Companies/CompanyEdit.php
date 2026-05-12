<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit Company')]
class CompanyEdit extends Component
{
    public ?Company $company = null;
    public bool     $isNew = false;

    // Form fields
    public string $name               = '';
    public string $division_id        = '';
    public string $business_type      = 'Manufacturing';
    public string $address            = '';
    public string $contact_name       = '';
    public string $contact_phone      = '';
    public string $status_label       = 'New';
    public string $accounting_standard= 'GBR';
    public string $variance_threshold = '1000.00';
    public array  $assignedUserIds    = [];

    // Available accountants to assign
    public array $accountants = [];

    public function mount(?Company $company = null): void
    {
        if ($company && $company->exists) {
            $this->company              = $company;
            $this->isNew                = false;
            $this->name                 = $company->name;
            $this->division_id          = $company->division_id ?? '';
            $this->business_type        = $company->business_type ?? 'Manufacturing';
            $this->address              = $company->address ?? '';
            $this->contact_name         = $company->contact_name ?? '';
            $this->contact_phone        = $company->contact_phone ?? '';
            $this->status_label         = $company->status_label ?? 'New';
            $this->accounting_standard  = $company->accounting_standard;
            $this->variance_threshold   = (string) $company->variance_threshold;
            $this->assignedUserIds      = $company->users()->pluck('users.id')->toArray();
        } else {
            $this->isNew = true;
        }

        $this->accountants = User::whereIn('role', ['accountant', 'jr_accountant'])
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role'])
            ->toArray();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name'               => 'required|string|max:255',
            'division_id'        => 'nullable|string|max:20',
            'business_type'      => 'nullable|string|max:100',
            'address'            => 'nullable|string|max:255',
            'contact_name'       => 'nullable|string|max:100',
            'contact_phone'      => 'nullable|string|max:50',
            'status_label'       => 'required|string',
            'accounting_standard'=> 'required|in:GBR,RGS',
            'variance_threshold' => 'required|numeric|min:0',
            'assignedUserIds'    => 'array',
            'assignedUserIds.*'  => 'exists:users,id',
        ]);

        $data = [
            'tenant_id'           => auth()->user()->tenant_id,
            'name'                => $validated['name'],
            'division_id'         => $validated['division_id'],
            'business_type'       => $validated['business_type'],
            'address'             => $validated['address'],
            'contact_name'        => $validated['contact_name'],
            'contact_phone'       => $validated['contact_phone'],
            'status_label'        => $validated['status_label'],
            'accounting_standard' => $validated['accounting_standard'],
            'variance_threshold'  => $validated['variance_threshold'],
        ];

        if ($this->isNew) {
            $this->company = Company::create($data);
            $this->isNew   = false;
        } else {
            $this->company->update($data);
        }

        // Sync assigned users (preserve admins)
        $adminIds = User::where('role', 'admin')->pluck('id')->toArray();
        $this->company->users()->sync(array_unique(array_merge($this->assignedUserIds, $adminIds)));

        $this->dispatch('notify', type: 'success', message: 'Company saved successfully.');
    }

    public function render()
    {
        $requests = [];
        if ($this->company && $this->company->exists) {
            $requests = \App\Models\FetchRequest::where('company_id', $this->company->id)
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
        }

        return view('livewire.companies.company-edit', [
            'fetchRequests' => $requests,
        ]);
    }
}
