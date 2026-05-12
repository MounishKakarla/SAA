<?php

namespace App\Livewire\AccountingIntegration;

use App\Jobs\ProvisionCompanyDatabaseJob;
use App\Models\Company;
use App\Models\User;
use App\Services\ExactService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Map Businesses to Companies')]
class CompanyMapper extends Component
{
    public array  $exactDivisions  = [];
    public array  $saaDivisions    = [];
    public string $error           = '';
    public string $successMessage  = '';

    public array $selectedDivisions = [];
    public array $divisionMappings = [];

    // Simulate active connection display from current user
    public ?User $activeUser = null;

    public function mount(ExactService $exactService): void
    {
        $this->activeUser = auth()->user();

        if (! $this->activeUser->hasExactToken()) {
            return;
        }

        try {
            $this->exactDivisions = $exactService->getDivisions($this->activeUser);
            // Default select all and set default mapping action
            foreach ($this->exactDivisions as $div) {
                $code = (string)($div['Code'] ?? $div['HID']);
                $this->selectedDivisions[$code] = true;
                $this->divisionMappings[$code] = 'create'; // Default action: Create new
            }
        } catch (\Throwable $e) {
            $this->error = 'Failed to fetch companies from Exact: ' . $e->getMessage();
            
            // Dummy data for wireframe demonstration if API fails/expired
            $this->exactDivisions = [
                ['Code' => '123', 'Description' => 'ABC Trading BV'],
                ['Code' => '456', 'Description' => 'XYZ Retail BV'],
                ['Code' => '789', 'Description' => 'Kumar & Co'],
            ];
            foreach ($this->exactDivisions as $div) {
                $code = (string)$div['Code'];
                $this->selectedDivisions[$code] = true;
                $this->divisionMappings[$code] = 'create';
            }
        }

        // Load SAA companies for mapping options
        $this->saaDivisions = Company::query()
            ->when(! $this->activeUser->isAdmin(), fn($q) => $q->whereHas('users', fn($q) => $q->where('user_id', $this->activeUser->id)))
            ->orderBy('name')
            ->get(['id', 'name', 'division_id'])
            ->toArray();
            
        // If already mapped, set mapping explicitly
        foreach ($this->exactDivisions as $div) {
            $code = (string)($div['Code'] ?? $div['HID']);
            $mapped = collect($this->saaDivisions)->firstWhere('division_id', $code);
            if ($mapped) {
                $this->divisionMappings[$code] = $mapped['id'];
            }
        }
    }

    public function confirmAndSync(): void
    {
        $count = 0;
        foreach ($this->selectedDivisions as $code => $isSelected) {
            if (!$isSelected) continue;
            
            $action = $this->divisionMappings[$code] ?? 'create';
            $divIndex = array_search($code, array_column($this->exactDivisions, 'Code'));
            if ($divIndex === false) continue;
            $name = $this->exactDivisions[$divIndex]['Description'];

            if ($action === 'create') {
                $company = Company::create([
                    'tenant_id'          => $this->activeUser->tenant_id,
                    'name'               => $name,
                    'division_id'        => $code,
                    'accounting_standard'=> 'GBR',
                    'variance_threshold' => 1000.00,
                    'db_provisioned'     => false,
                ]);
                ProvisionCompanyDatabaseJob::dispatch($company->id, $this->activeUser->id);
                $company->users()->syncWithoutDetaching([$this->activeUser->id]);
                $count++;
            } elseif (is_numeric($action)) {
                $company = Company::find($action);
                if ($company) {
                    $company->update(['division_id' => $code]);
                    $company->users()->syncWithoutDetaching([$this->activeUser->id]);
                    $count++;
                }
            }
        }
        
        $this->successMessage = "$count companies successfully mapped and syncing started.";
        $this->dispatch('notify', type: 'success', message: $this->successMessage);
        
        // Reload
        $this->mount(app(ExactService::class));
    }

    public function render()
    {
        return view('livewire.accounting-integration.company-mapper');
    }
}
