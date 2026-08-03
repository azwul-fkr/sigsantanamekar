<x-layouts.dashboard>
    <x-slot:title>Data Kapasitas Destinasi - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Master Data — Desa Wisata</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Kapasitas Batas Pengunjung</h1>
            </div>
        </div>
    </x-slot:header>

    <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden" x-data="{ 
        destToEdit: null
    }"
    @open-edit-modal.window="destToEdit = $event.detail"
    >
        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-400 font-bold uppercase text-[10px]">
                        <th class="py-4 px-6">Nama Destinasi</th>
                        <th class="py-4 px-6">Batas Kapasitas Maksimal harian</th>
                        <th class="py-4 px-6">Status Operasional</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold text-text-app">
                    @forelse($destinations as $d)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-bold text-primary">{{ $d->destination_name }}</td>
                            <td class="py-4 px-6 text-gray-700 text-xs font-bold">{{ number_format($d->capacity_limit ?? 0) }} orang / hari</td>
                            <td class="py-4 px-6">
                                @if($d->operational_status->value === 'open')
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-250 rounded-lg">Buka</span>
                                @else
                                    <span class="px-2.5 py-1 text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-250 rounded-lg">Tutup</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <button @click="$dispatch('open-edit-modal', {{ json_encode($d) }})" class="px-3 py-1.5 bg-green-50 text-primary border border-green-200 hover:bg-green-100/50 rounded-xl text-[10px] font-bold transition flex items-center gap-1.5 ml-auto">
                                    <span class="material-symbols-rounded text-xs">tune</span> Ubah Kapasitas
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-400 font-medium">Belum ada destinasi terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($destinations->hasPages())
            <div class="px-6 py-4 border-t border-gray-150 bg-gray-50/50">
                {{ $destinations->links() }}
            </div>
        @endif

        {{-- ── EDIT CAPACITY MODAL ── --}}
        <div x-show="destToEdit !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" style="display: none;">
            <div @click.outside="destToEdit = null" class="bg-white rounded-3xl w-full max-w-sm p-6 border border-gray-150 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-heading font-extrabold text-sm text-text-app">Ubah Batas Kapasitas</h3>
                    <button @click="destToEdit = null" class="text-gray-400 hover:text-gray-600"><span class="material-symbols-rounded">close</span></button>
                </div>
                <div class="text-xs font-semibold text-text-app" x-show="destToEdit">
                    <span class="text-[10px] font-bold text-gray-400 block uppercase">Destinasi</span>
                    <p class="text-gray-700 text-sm mt-0.5" x-text="destToEdit ? destToEdit.destination_name : ''"></p>
                </div>
                <form method="POST" :action="destToEdit ? `/admin/master/capacity/${destToEdit.id}` : '#'" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Batas Kapasitas Maksimal (Orang/Hari)</label>
                        <input type="number" name="capacity_limit" required min="1" :value="destToEdit ? destToEdit.capacity_limit : 100" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 text-text-app" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="destToEdit = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-xs font-bold text-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
