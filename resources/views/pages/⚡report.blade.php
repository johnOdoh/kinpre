<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

new class extends Component {
    use WithFileUploads;

    #[Validate('file|mimetypes:application/pdf|max:5120')] // 5MB Max
    public $report;

    public function submit()
    {
        $this->validate();
        // $this->report->store(path: 'reports');
        request()->user()->increment('no_of_reports'); // Increment user's report count
        $this->reset('report');
        $this->dispatch('completed');
    }
}
?>

<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">Submit Report</flux:heading>
        <flux:subheading size="lg" class="mb-6">Submit your report file</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <form wire:submit="submit">
        <flux:input type="file" wire:model="report" label="Report"/>

        <div class="flex items-center gap-4 mt-6">
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" wire:loading.attr="disabled">Submit Report</flux:button>
            </div>

            <x-action-message class="me-3" on="completed">Report submitted successfully!</x-action-message>
        </div>
    </form>
</div>
