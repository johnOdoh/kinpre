<x-layouts::app :title="__('Dashboard')">
    <div class="p-6 space-y-6">
        <!-- Greeting Card -->
        <flux:card class="p-6">
            <flux:heading size="lg" class="font-bold">
                {{ __('Good Morning, Johnny!') }}
            </flux:heading>
            <flux:text class="mt-2">
                {{ __('Here’s a quick overview of your dashboard today.') }}
            </flux:text>
        </flux:card>

        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <flux:card class="p-6 text-center">
                <flux:heading size="md" class="font-bold">{{ __('Total Staff') }}</flux:heading>
                <flux:text class="text-3xl font-semibold mt-2">{{ 20 }}</flux:text>
            </flux:card>

            <!-- Widget: Active Users -->
            <flux:card class="p-6 text-center">
                <flux:heading size="md" class="font-bold">{{ __('Reports Submitted') }}</flux:heading>
                <flux:text class="text-3xl font-semibold mt-2">{{ 15 }}</flux:text>
            </flux:card>

            <flux:card class="p-6 text-center">
                <flux:heading size="md" class="font-bold">{{ __('Reports Submitted') }}</flux:heading>
                <flux:text class="text-3xl font-semibold mt-2">{{ 15 }}</flux:text>
            </flux:card>
        </div>
    </div>
</x-layouts::app>
