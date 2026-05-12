<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Import / Export — Companies')]
class BulkImport extends Component
{
    use WithFileUploads;

    public $companiesFile;
    public $preview = [];

    public function updatedCompaniesFile()
    {
        // Simulating preview logic
        $this->preview = [
            ['account_id' => '901', 'name' => 'NewCo BV', 'type' => 'Retail', 'status' => 'Active', 'result' => 'New', 'color' => '#060'],
            ['account_id' => '512', 'name' => 'Zeta Inc', 'type' => 'Consulting', 'status' => 'Active', 'result' => 'Update', 'color' => '#888'],
            ['account_id' => '', 'name' => 'Bad Row', 'type' => '', 'status' => '', 'result' => 'Missing Account ID', 'color' => '#b00'],
        ];
    }

    public function exportCompanies()
    {
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="companies.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $columns = ['Company ID', 'Account ID', 'Name', 'Business Type', 'Address', 'Contact Name', 'Phone', 'Status'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importCompanies()
    {
        $this->dispatch('notify', type: 'success', message: 'Companies imported successfully (simulated/CSV parsing to be integrated).');
        $this->preview = [];
        $this->companiesFile = null;
    }

    public function render()
    {
        return view('livewire.companies.bulk-import');
    }
}
