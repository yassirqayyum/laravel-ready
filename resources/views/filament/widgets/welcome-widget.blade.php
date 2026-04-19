<x-filament::widget>
    <x-filament::card>
        <h2 class="text-2xl font-bold">
            Welcome, {{ Auth::user()->name }}!
        </h2>
        <p class="mt-4 text-gray-600 dark:text-gray-400">
            Instructions:
        </p>
        <ul class="list-disc list-inside mt-2 text-gray-600 dark:text-gray-400">
            <li>This panel is used for managing the overall <strong>parent table CRUD</strong> operations.</li>
            <li>It is also used for configuring <strong>system settings</strong>.</li>
            <li>Navigate using the sidebar for specific functionalities.</li>
        </ul>
        <p class="mt-4 text-gray-600 dark:text-gray-400">
            For assistance, please contact the administrator.
        </p>
    </x-filament::card>
</x-filament::widget>
