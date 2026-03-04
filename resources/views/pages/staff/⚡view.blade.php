<?php

use Livewire\Component;

new class extends Component
{
    public \App\Models\User $user;
};
?>

{{-- <div>
    <flux:card class="space-y-6">
        <div>
            <flux:heading size="lg">{{ $user->fullname() }}</flux:heading>
            <flux:text class="mt-2">The full details of this staff member are listed below.</flux:text>
        </div>

        <div class="space-y-6">
            <flux:heading class="flex items-center gap-2">Name</flux:heading>
            <flux:text>{{ $user->fullname() }}</flux:text>
        </div>

        <div class="space-y-6">
            <flux:heading class="flex items-center gap-2">Email</flux:heading>
            <flux:text>{{ $user->email }}</flux:text>
        </div>
    </flux:card>
</div> --}}
<div class="p-6">
    <!-- Page Header -->
    <div class="mb-3">
        <flux:heading size="xl" level="1">{{ __('Staff Details') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('View and manage the details of this staff member') }}
        </flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <!-- Single Card with Responsive Grid -->
    <flux:card>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
                <div>
                    <flux:heading size="md" class="font-bold">{{ __('Full Name') }}</flux:heading>
                    <flux:text>{{ $user->fullname() }}</flux:text>
                </div>

                <div>
                    <flux:heading size="md" class="font-bold">{{ __('Email') }}</flux:heading>
                    <flux:text>{{ $user->email }}</flux:text>
                </div>

                <div>
                    <flux:heading size="md" class="font-bold">{{ __('Phone') }}</flux:heading>
                    <flux:text>{{ $user->phone }}</flux:text>
                </div>

                <div>
                    <flux:heading size="md" class="font-bold">{{ __('Date of Birth') }}</flux:heading>
                    <flux:text>{{ $user->dob->format('M d, Y') }}</flux:text>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <div>
                    <flux:heading size="md" class="font-bold">{{ __('Address') }}</flux:heading>
                    <flux:text>{{ $user->address }}</flux:text>
                </div>

                <div>
                    <flux:heading size="md" class="font-bold">{{ __('State') }}</flux:heading>
                    <flux:text>{{ $user->state }}</flux:text>
                </div>

                <div>
                    <flux:heading size="md" class="font-bold">{{ __('Department') }}</flux:heading>
                    <flux:text>{{ $user->department }}</flux:text>
                </div>

                <div>
                    <flux:heading size="md" class="font-bold">{{ __('Position') }}</flux:heading>
                    <flux:text>{{ $user->position }}</flux:text>
                </div>
            </div>
        </div>
    </flux:card>

    <!-- Actions -->
    <div class="flex items-center gap-4 mt-3">
        <flux:button variant="primary" href="{{ route('edit-staff', $user->id) }}" wire:navigate>{{ __('Edit Details') }}</flux:button>
    </div>
</div>
