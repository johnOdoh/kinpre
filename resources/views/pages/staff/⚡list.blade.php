<?php

use Livewire\Component;

new class extends Component
{
    use \Livewire\WithPagination;
    public $users;

    public function mount()
    {
        $this->users = \App\Models\User::whereNot('id', auth()->id())->get();
    }
};
?>

<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">Staff List</flux:heading>
        <flux:subheading size="lg" class="mb-6">A list of all the staff members</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <flux:table>
        <flux:table.columns sticky class="bg-white dark:bg-zinc-900">
            <flux:table.column>S/N</flux:table.column>
            <flux:table.column>Staff</flux:table.column>
            <flux:table.column>Email</flux:table.column>
            <flux:table.column>Department</flux:table.column>
            <flux:table.column>Position</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->users as $user)
                <flux:table.row :key="$user->id">
                    <flux:table.cell>{{ $loop->iteration }}</flux:table.cell>
                    <flux:table.cell class="flex items-center gap-3">
                        {{-- <flux:avatar size="xs" src="{{ $user->initials() }}" /> --}}

                        {{ $user->fullname() }}
                    </flux:table.cell>

                    <flux:table.cell class="whitespace-nowrap">{{ $user->email }}</flux:table.cell>

                    <flux:table.cell>
                        <flux:badge size="sm" color="success" inset="top bottom">{{ $user->department }}</flux:badge>
                    </flux:table.cell>

                    <flux:table.cell variant="strong">{{ $user->position }}</flux:table.cell>

                    <flux:table.cell>
                        <flux:dropdown position="bottom" align="end">
                            <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom"></flux:button>
                            <flux:navmenu>
                                <flux:navmenu.item href="{{ route('staff-view', $user->id) }}" icon="eye" wire:navigate>View</flux:navmenu.item>
                                <flux:navmenu.item href="{{ route('edit-staff', $user->id) }}" icon="pencil" wire:navigate>Edit</flux:navmenu.item>
                                <flux:navmenu.item href="#" icon="trash">Delete</flux:navmenu.item>
                            </flux:navmenu>
                        </flux:dropdown>
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

</div>
