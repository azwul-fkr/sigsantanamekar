@props([
    'headers' => [], // array of column headers e.g. ['Nama', 'Role', 'Status', 'Aksi']
])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xs']) }}>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-left text-sm text-text-app">
            <thead class="bg-gray-50 font-heading font-semibold text-gray-500 uppercase tracking-wider text-[11px] border-b border-gray-150">
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="px-6 py-4">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-150 bg-white">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
