<?php

use Livewire\Component;

new class extends Component
{
    public $departments;
    public $user;
    public $firstname;
    public $lastname;
    public $email;
    public $phone;
    public $address;
    public $state;
    public $position;
    public $department;
    public $dob;
    public $isEditing = false;

    public function mount($id = null)
    {
        $this->departments = \App\Enums\Departments::toArray();
        if ($id) {
            $this->user = \App\Models\User::findOrFail($id);
            $dob = $this->user->dob->format('Y-m-d');
            $this->fill($this->user);
            $this->dob = $dob;
            $this->isEditing = true;
        }
    }

    public function createOrUpdate()
    {
        // Validate input
        $this->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'required|string|in:' . implode(',', $this->departments),
            'dob' => 'required|date',
        ]);

        if ($this->isEditing) {
            // Update existing staff member
            $this->user->update([
                'firstname' => $this->firstname,
                'lastname' => $this->lastname,
                'email' => $this->email,
                'password' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'state' => $this->state,
                'position' => $this->position,
                'department' => $this->department,
                'dob' => $this->dob,
            ]);
            // $this->resetExcept('departments');
        } else {
            $this->validate([
                'email' => 'unique:users,email',
            ]);
            // Create new staff member
            \App\Models\User::create([
                'firstname' => $this->firstname,
                'lastname' => $this->lastname,
                'email' => $this->email,
                'password' => bcrypt($this->email),
                'phone' => $this->phone,
                'address' => $this->address,
                'state' => $this->state,
                'position' => $this->position,
                'department' => $this->department,
                'dob' => $this->dob,
            ]);
            $this->resetExcept('departments');
        }
        // Emit success message
        $this->dispatch('completed');
    }
};
?>

<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ $isEditing ? __('Edit Staff Member') : __('Create Staff Member') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ $isEditing ? __('Update staff member details') : __('Create a new staff member') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <form wire:submit="createOrUpdate" class="my-6 w-full space-y-6">
        <!-- Two-column grid on large screens -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <flux:input wire:model="firstname" :label="__('First Name')" type="text" required/>
            <flux:input wire:model="lastname" :label="__('Last Name')" type="text" required/>

            <flux:input wire:model="email" :label="__('Email')" type="email" required/>
            <flux:input wire:model="phone" :label="__('Phone')" type="tel" required/>

            <flux:input wire:model="address" :label="__('Address')" type="text" required/>
            <flux:input wire:model="state" :label="__('State')" type="text" required/>

            <flux:input wire:model="position" :label="__('Position')" type="text" required/>
            <flux:select wire:model="department" :label="__('Department')" required>
                <flux:select.option>Select Department</flux:select.option>
                @foreach ($departments as $dept)
                    <flux:select.option value="{{ $dept }}">{{ $dept }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="dob" :label="__('Date of Birth')" type="date" required/>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-4 mt-6">
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">{{ $isEditing ? 'Update' : 'Create' }} Staff</flux:button>
            </div>

            <x-action-message class="me-3" on="completed">
            {{ $isEditing ? 'Staff member updated successfully!' : 'Staff member created successfully!' }}
            </x-action-message>
        </div>
    </form>
</div>
