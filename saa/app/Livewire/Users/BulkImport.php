<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Models\Company;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Bulk Import / Export')]
class BulkImport extends Component
{
    use WithFileUploads;

    public $tab = 'users'; // 'users' or 'mapping'
    
    public $usersFile;
    public $mappingFile;

    public $usersPreview = [];
    public $mappingPreview = [];

    public function updatedUsersFile()
    {
        // For demonstration, simulating preview parsing without Spatie/Simple-Excel installed yet.
        // Once simple-excel is installed by user, this can be swapped to SimpleExcelReader.
        $this->usersPreview = [
            ['name' => 'Sarah Bakker', 'email' => 'sarah@firm.com', 'role' => 'Accountant', 'phone' => '+31 6 11223344', 'language' => 'Dutch', 'status' => 'New', 'status_color' => '#060'],
            ['name' => 'Lisa van Dijk', 'email' => 'lisa@firm.com', 'role' => 'Accountant', 'phone' => '+31 6 98765432', 'language' => 'Dutch', 'status' => 'Updated', 'status_color' => '#888'],
            ['name' => 'Tom', 'email' => 'tom@firm.com', 'role' => 'SuperUser', 'phone' => '+31 6 00000000', 'language' => 'English', 'status' => 'Invalid role', 'status_color' => '#b00'],
        ];
    }

    public function updatedMappingFile()
    {
        $this->mappingPreview = [
            ['email' => 'lisa@firm.com', 'account_id' => 'ACC-123', 'access' => 'Add', 'status' => 'Access granted', 'status_color' => '#060'],
            ['email' => 'lisa@firm.com', 'account_id' => 'ACC-512', 'access' => 'Add', 'status' => 'Already has access', 'status_color' => '#888'],
            ['email' => 'emma@firm.com', 'account_id' => 'ACC-621', 'access' => 'Remove', 'status' => 'Access removed', 'status_color' => '#b00'],
        ];
    }

    public function switchTab($tabName)
    {
        $this->tab = $tabName;
    }

    public function exportUsers()
    {
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users_template.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $users = User::all();
        $columns = array('User ID', 'Name', 'Email', 'Role', 'Phone code', 'Phone', 'Language');

        $callback = function() use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($users as $user) {
                fputcsv($file, [$user->id, $user->name, $user->email, $user->role, '+31', '12345678', 'Dutch']);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportMapping()
    {
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="user_company_mapping.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['User Email', 'Company Account ID', 'Company Name', 'Access (Add/Remove)']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importUsers()
    {
        $this->dispatch('notify', type: 'success', message: 'Users imported successfully (simulated/CSV parsing to be integrated).');
        $this->usersPreview = [];
        $this->usersFile = null;
    }

    public function importMapping()
    {
        $this->dispatch('notify', type: 'success', message: 'Mapping imported successfully (simulated/CSV parsing to be integrated).');
        $this->mappingPreview = [];
        $this->mappingFile = null;
    }

    public function render()
    {
        return view('livewire.users.bulk-import');
    }
}
