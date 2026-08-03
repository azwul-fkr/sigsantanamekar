<x-layouts.dashboard>
    <x-slot:title>Validasi Pengunjung - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Operational Portal</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Validasi Pengunjung</h1>
            </div>
        </div>
    </x-slot:header>

    <!-- Global Alpine Toast Container -->
    <div x-data="{ toasts: [] }" 
         @toast.window="toasts.push({ id: Date.now(), message: $event.detail.message, type: $event.detail.type }); setTimeout(() => toasts = toasts.filter(t => t.id !== toasts[0]?.id), 4000)"
         class="fixed bottom-5 right-5 z-[3000] space-y-2 max-w-sm">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="p-4 rounded-xl shadow-lg border text-xs font-semibold flex items-center gap-3 bg-white text-text-app"
                 :class="toast.type === 'success' ? 'border-emerald-100 text-emerald-800' : 'border-rose-100 text-rose-800'">
                 <span class="material-symbols-rounded" :class="toast.type === 'success' ? 'text-emerald-500' : 'text-rose-500'" x-text="toast.type === 'success' ? 'check_circle' : 'error'"></span>
                 <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    <!-- Inject Session Messages to Toast System -->
    @if(session('success'))
        <div x-init="$nextTick(() => { $dispatch('toast', { message: '{{ session('success') }}', type: 'success' }) })"></div>
    @endif
    @if(session('error'))
        <div x-init="$nextTick(() => { $dispatch('toast', { message: '{{ session('error') }}', type: 'error' }) })"></div>
    @endif

    <div x-data="{ 
        openModal: {{ request('auto_open') && $registrations->count() === 1 ? 'true' : 'false' }}, 
        selectedReg: {{ request('auto_open') && $registrations->count() === 1 ? json_encode($registrations->first()) : 'null' }},
        notes: '',
        confirmAction: null, // 'check-in' or 'cancel'
        submitForm() {
            if (this.confirmAction === 'check-in') {
                $refs.checkInForm.action = '/officer/validation/' + this.selectedReg.id + '/check-in';
                $refs.checkInNotes.value = this.notes;
                $refs.checkInForm.submit();
            } else if (this.confirmAction === 'cancel') {
                $refs.cancelForm.action = '/officer/validation/' + this.selectedReg.id + '/cancel';
                $refs.cancelNotes.value = this.notes;
                $refs.cancelForm.submit();
            }
        }
    }" class="space-y-6">

        <!-- Search & Filter Controls Card -->
        <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs">
            <form method="GET" action="{{ route('officer.validation') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                
                <!-- Search Box -->
                <div class="lg:col-span-4 space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Pencarian</label>
                    <div class="relative">
                        <span class="material-symbols-rounded absolute left-3 top-2.5 text-gray-450 text-[18px]">search</span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, no. registrasi, telepon..." class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                    </div>
                </div>

                <!-- Destination Filter -->
                <div class="lg:col-span-3 space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Destinasi</label>
                    <select name="destination_id" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                        <option value="">Semua Destinasi</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ request('destination_id') == $dest->id ? 'selected' : '' }}>
                                {{ $dest->destination_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="lg:col-span-2 space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Status</label>
                    <select name="status" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Check-in</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Dibatalkan</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
                    </select>
                </div>

                <!-- Date Filter -->
                <div class="lg:col-span-2 space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal</label>
                    <input type="date" name="date" value="{{ request('date') }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                </div>

                <!-- Submit / Reset Action Buttons -->
                <div class="lg:col-span-1 flex gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center p-2 bg-[#2E7D32] hover:bg-green-700 text-white rounded-xl shadow-3xs transition cursor-pointer">
                        <span class="material-symbols-rounded text-lg">filter_alt</span>
                    </button>
                    @if(request()->anyFilled(['search', 'destination_id', 'status', 'date']))
                        <a href="{{ route('officer.validation') }}" class="flex-1 inline-flex items-center justify-center p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl shadow-3xs transition">
                            <span class="material-symbols-rounded text-lg">close</span>
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <!-- Visitor Registrations Datatable Card -->
        <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-gray-400 font-bold uppercase tracking-wider text-[10px] bg-gray-50/50">
                            <th class="py-3.5 pl-5">No. Registrasi</th>
                            <th class="py-3.5">Nama Pengunjung</th>
                            <th class="py-3.5">No. WhatsApp</th>
                            <th class="py-3.5">Destinasi</th>
                            <th class="py-3.5">Tanggal Kunjungan</th>
                            <th class="py-3.5 text-center">Rombongan</th>
                            <th class="py-3.5">Status</th>
                            <th class="py-3.5">Waktu Registrasi</th>
                            <th class="py-3.5 pr-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 font-medium text-gray-600">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="py-3.5 pl-5 font-mono font-bold text-gray-700 text-[11px]">
                                    {{ $reg->registration_no }}
                                </td>
                                <td class="py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg flex-shrink-0 flex items-center justify-center text-[10px] font-extrabold
                                            {{ $reg->status->value === 'approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' :
                                                ($reg->status->value === 'pending'  ? 'bg-amber-50 text-amber-700 border border-amber-100' :
                                                ($reg->status->value === 'rejected' ? 'bg-rose-50 text-rose-700 border border-rose-100' : 'bg-gray-100 text-gray-500 border border-gray-200')) }}">
                                            {{ strtoupper(substr($reg->visitor_name, 0, 2)) }}
                                        </span>
                                        <span class="font-bold text-text-app">{{ $reg->visitor_name }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 text-gray-600">{{ $reg->visitor_phone }}</td>
                                <td class="py-3.5 text-gray-600">{{ $reg->tourismDestination->destination_name }}</td>
                                <td class="py-3.5 text-gray-600 font-semibold">{{ $reg->visit_date->toDateString() }}</td>
                                <td class="py-3.5 text-center">
                                    <span class="inline-flex items-center gap-1 font-bold text-text-app">
                                        <span class="material-symbols-rounded text-[14px] text-gray-400">group</span>
                                        {{ $reg->number_of_people }}
                                    </span>
                                </td>
                                <td class="py-3.5">
                                    @php
                                        $statusConfig = match($reg->status->value) {
                                            'approved' => ['label' => 'Check-in',   'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                            'pending'  => ['label' => 'Menunggu',   'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                            'rejected' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                                            default    => ['label' => 'Kedaluwarsa','class' => 'bg-gray-100 text-gray-600 border-gray-200'],
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 text-[9px] font-extrabold rounded-lg uppercase tracking-wider border {{ $statusConfig['class'] }}">
                                        {{ $statusConfig['label'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 text-gray-400 text-[10px]">{{ $reg->created_at->format('d M Y, H:i') }}</td>
                                <td class="py-3.5 pr-5 text-right">
                                    <button x-on:click="selectedReg = {{ json_encode([
                                        'id'                    => $reg->id,
                                        'registration_no'       => $reg->registration_no,
                                        'visitor_name'          => $reg->visitor_name,
                                        'visitor_phone'         => $reg->visitor_phone,
                                        'visitor_email'         => $reg->visitor_email,
                                        'gender'                => $reg->gender,
                                        'origin'                => $reg->origin,
                                        'notes'                 => $reg->notes,
                                        'number_of_people'      => $reg->number_of_people,
                                        'visit_date'            => $reg->visit_date->toDateString(),
                                        'status'                => $reg->status->value,
                                        'qr_code'               => $reg->qr_code,
                                        'created_at'            => $reg->created_at->toDateTimeString(),
                                        'tourism_destination'   => ['destination_name' => $reg->tourismDestination->destination_name],
                                        'visitor_validation'    => $reg->visitorValidation ? [
                                            'validation_notes'  => $reg->visitorValidation->validation_notes,
                                            'created_at'        => $reg->visitorValidation->created_at?->toDateTimeString(),
                                            'validated_by'      => ['name' => $reg->visitorValidation->validatedBy?->name],
                                        ] : null,
                                    ]) }}; openModal = true; notes = ''; confirmAction = null"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[10px] font-bold text-gray-500 hover:text-primary hover:bg-gray-50 border border-gray-100 rounded-xl shadow-3xs transition cursor-pointer">
                                        <span class="material-symbols-rounded text-base">visibility</span>
                                        Validasi
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-16 text-center">
                                    <div class="flex flex-col items-center justify-center gap-3 text-gray-400">
                                        <span class="material-symbols-rounded text-5xl text-gray-250">badge_check</span>
                                        <p class="font-bold text-sm text-gray-400">Tidak ada antrean validasi</p>
                                        <p class="text-xs text-gray-400 max-w-xs">Seluruh registrasi kunjungan telah diproses atau tidak ada data yang cocok.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="px-5 py-4 border-t border-gray-100">
                <x-ui.pagination :paginator="$registrations" />
            </div>
        </div>

        <!-- Alpine.js Detail & Confirmation Modal -->
        <div x-show="openModal" 
             class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs" 
             style="display: none;"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
             
            <div @click.away="if (!confirmAction) openModal = false" 
                 class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-xl border border-gray-100 flex flex-col space-y-4 max-h-[90vh] overflow-y-auto">
                
                <!-- Modal Header -->
                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                    <h3 class="font-heading font-extrabold text-base text-text-app">Rincian Registrasi</h3>
                    <button @click="openModal = false; confirmAction = null" class="text-gray-400 hover:text-gray-600 focus:outline-none flex items-center justify-center cursor-pointer">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>
                
                <!-- Modal Body: Normal View -->
                <div x-show="!confirmAction" class="space-y-4 text-xs">
                    
                    <!-- Already Used Ticket Alert -->
                    <template x-if="selectedReg && selectedReg.status !== 'pending'">
                        <div class="p-3.5 rounded-2xl border text-xs font-bold leading-relaxed space-y-1"
                             :class="selectedReg.status === 'approved' ? 'bg-emerald-50 border-emerald-100 text-emerald-800' : 
                                      (selectedReg.status === 'rejected' ? 'bg-rose-50 border-rose-100 text-rose-800' : 'bg-gray-50 border-gray-150 text-gray-800')">
                            <div class="flex items-center gap-1.5 uppercase tracking-wider text-[10px]">
                                <span class="material-symbols-rounded text-base" x-text="selectedReg.status === 'approved' ? 'check_circle' : (selectedReg.status === 'rejected' ? 'cancel' : 'info')"></span>
                                <span x-text="selectedReg.status === 'approved' ? 'Peringatan: Tiket Sudah Digunakan' : (selectedReg.status === 'rejected' ? 'Peringatan: Tiket Dibatalkan' : 'Peringatan: Tiket Kedaluwarsa')"></span>
                            </div>
                            <p class="text-[11px] font-medium leading-normal mt-1"
                               x-text="selectedReg.status === 'approved' 
                               ? 'Registrasi ini sudah pernah divalidasi (Sudah Check-in) dan tiket tidak dapat digunakan kembali.'
                               : (selectedReg.status === 'rejected' 
                               ? 'Registrasi kunjungan ini telah dibatalkan dan tidak dapat divalidasi.' 
                               : 'Masa berlaku registrasi ini telah habis (Kedaluwarsa) dan tidak dapat divalidasi.')"></p>
                        </div>
                    </template>
                    
                    <!-- QR Code / Registration Info -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 p-4 bg-gray-50 rounded-2xl border border-gray-150/60">
                        <div class="flex-shrink-0 bg-white p-2.5 rounded-2xl border border-gray-200/80 shadow-3xs flex items-center justify-center">
                            <template x-if="selectedReg?.qr_code">
                                <img :src="'/storage/' + selectedReg.qr_code" class="w-28 h-28 object-contain" alt="QR Code">
                            </template>
                            <template x-if="!selectedReg?.qr_code">
                                <div class="w-28 h-28 bg-gray-50 flex flex-col items-center justify-center text-center p-2 rounded-xl text-[10px] text-gray-400">
                                    <span class="material-symbols-rounded text-2xl text-gray-300 mb-1">qr_code</span>
                                    Belum Digenerasi
                                </div>
                            </template>
                        </div>
                        <div class="flex-grow space-y-2 text-center sm:text-left min-w-0 w-full">
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">No. Registrasi</span>
                                <p class="font-mono text-sm font-bold text-gray-700 mt-0.5" x-text="selectedReg?.registration_no"></p>
                            </div>
                            <div class="grid grid-cols-2 gap-4 pt-1">
                                <div>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Status</span>
                                    <span class="inline-block px-2.5 py-1 text-[9px] font-extrabold rounded-md uppercase tracking-wider mt-1"
                                          :class="selectedReg?.status === 'approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 
                                                   (selectedReg?.status === 'pending' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 
                                                   (selectedReg?.status === 'rejected' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-gray-100 text-gray-700 border border-gray-200'))"
                                          x-text="selectedReg?.status === 'approved' ? 'Check-in' : (selectedReg?.status === 'pending' ? 'Menunggu' : (selectedReg?.status === 'rejected' ? 'Dibatalkan' : 'Kedaluwarsa'))">
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Waktu Daftar</span>
                                    <p class="font-bold text-gray-600 mt-1" x-text="selectedReg ? new Date(selectedReg.created_at).toLocaleString('id-ID', {day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute:'2-digit'}) : '-'"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Information Grid -->
                    <div class="space-y-3">
                        <h4 class="font-heading font-extrabold text-[10px] text-gray-400 uppercase tracking-wider border-b border-gray-50 pb-1">Data Pengunjung</h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Nama Lengkap</span>
                                <p class="font-bold text-text-app mt-0.5 text-xs" x-text="selectedReg?.visitor_name"></p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">No. WhatsApp</span>
                                <p class="font-bold text-gray-700 mt-0.5 text-xs" x-text="selectedReg?.visitor_phone"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Jenis Kelamin / Asal Daerah</span>
                                <p class="font-semibold text-gray-600 mt-0.5" x-text="(selectedReg?.gender || '-') + ' &bull; ' + (selectedReg?.origin || '-')"></p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Email</span>
                                <p class="font-semibold text-gray-600 mt-0.5 truncate" x-text="selectedReg?.visitor_email || '-'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Visit Information Grid -->
                    <div class="space-y-3 pt-2">
                        <h4 class="font-heading font-extrabold text-[10px] text-gray-400 uppercase tracking-wider border-b border-gray-50 pb-1">Informasi Kunjungan</h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Destinasi</span>
                                <p class="font-bold text-primary mt-0.5 text-xs" x-text="selectedReg?.tourism_destination?.destination_name || selectedReg?.tourism_destination_id"></p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Kunjungan / Jumlah Tiket</span>
                                <p class="font-bold text-text-app mt-0.5 text-xs" x-text="(selectedReg?.visit_date ? new Date(selectedReg.visit_date).toLocaleDateString('id-ID', {day: '2-digit', month: 'long', year: 'numeric'}) : '-') + ' &bull; ' + (selectedReg?.number_of_people || 1) + ' orang'"></p>
                            </div>
                        </div>

                        <div class="pt-1">
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Catatan Tambahan Pengunjung</span>
                            <p class="font-semibold text-gray-600 mt-0.5" x-text="selectedReg?.notes || '-'"></p>
                        </div>
                    </div>

                    <!-- Validation Info (if validated) -->
                    <template x-if="selectedReg?.visitor_validation">
                        <div class="space-y-3 pt-2 border-t border-gray-100">
                            <h4 class="font-heading font-extrabold text-[10px] text-gray-400 uppercase tracking-wider">Log Validasi Petugas</h4>
                            <div class="p-3 bg-green-50/50 border border-green-100/50 rounded-xl space-y-2">
                                <div class="grid grid-cols-2 gap-4 text-[10px]">
                                    <div>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Validator</span>
                                        <p class="font-bold text-emerald-850" x-text="selectedReg?.visitor_validation?.validated_by?.name || 'Sistem'"></p>
                                    </div>
                                    <div>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Validasi</span>
                                        <p class="font-bold text-gray-600" x-text="new Date(selectedReg?.visitor_validation?.created_at).toLocaleString('id-ID', {day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute:'2-digit'})"></p>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Catatan Validasi</span>
                                    <p class="font-semibold text-gray-700 text-[11px]" x-text="selectedReg?.visitor_validation?.validation_notes || '-'"></p>
                                </div>
                            </div>
                        </div>
                    </template>

                </div>

                <!-- Modal Body: Confirmation View -->
                <div x-show="confirmAction" class="space-y-4 text-xs" style="display: none;">
                    <div class="p-4 rounded-2xl border flex items-start gap-3"
                         :class="confirmAction === 'check-in' ? 'bg-emerald-50 border-emerald-100 text-emerald-800' : 'bg-rose-50 border-rose-100 text-rose-800'">
                        <span class="material-symbols-rounded text-xl" x-text="confirmAction === 'check-in' ? 'check_circle' : 'warning'"></span>
                        <div>
                            <h4 class="font-bold text-xs" x-text="confirmAction === 'check-in' ? 'Konfirmasi Check-in Pengunjung' : 'Batalkan Registrasi Pengunjung'"></h4>
                            <p class="text-[11px] mt-1 leading-relaxed" 
                               x-text="confirmAction === 'check-in' 
                               ? 'Apakah Anda yakin ingin memproses check-in untuk nomor registrasi ini? Status akan diubah menjadi Sudah Check-in.' 
                               : 'Apakah Anda yakin ingin membatalkan registrasi kunjungan ini? Status akan diubah menjadi Dibatalkan.'"></p>
                        </div>
                    </div>

                    <!-- Input Notes -->
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Catatan Petugas (Opsional)</label>
                        <textarea x-model="notes" rows="3" placeholder="Masukkan catatan atau alasan jika ada..." 
                                  class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold"></textarea>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="pt-3 border-t border-gray-100 flex flex-wrap gap-2 justify-end">
                    <!-- Normal Footer Buttons -->
                    <template x-if="!confirmAction">
                        <div class="flex gap-2 w-full sm:w-auto">
                            <button @click="openModal = false" class="flex-1 sm:flex-none px-4 py-2 text-xs font-bold text-gray-500 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                                Tutup
                            </button>
                            <!-- Show Action buttons only if status is Pending -->
                            <template x-if="selectedReg?.status === 'pending'">
                                <div class="flex gap-2 flex-grow sm:flex-none">
                                    <button @click="confirmAction = 'cancel'; notes = ''" 
                                            class="flex-1 sm:flex-none px-4 py-2 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl shadow-3xs transition cursor-pointer">
                                        Batalkan
                                    </button>
                                    <button @click="confirmAction = 'check-in'; notes = ''" 
                                            class="flex-1 sm:flex-none px-4 py-2 text-xs font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-xl shadow-3xs transition cursor-pointer">
                                        Check-in
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Confirmation Footer Buttons -->
                    <template x-if="confirmAction">
                        <div class="flex gap-2 w-full sm:w-auto">
                            <button @click="confirmAction = null" class="flex-1 sm:flex-none px-4 py-2 text-xs font-bold text-gray-500 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                                Kembali
                            </button>
                            <button @click="submitForm()" 
                                    class="flex-1 sm:flex-none px-4 py-2 text-xs font-bold text-white rounded-xl shadow-3xs transition cursor-pointer"
                                    :class="confirmAction === 'check-in' ? 'bg-[#2E7D32] hover:bg-green-700' : 'bg-rose-600 hover:bg-rose-700'"
                                    x-text="confirmAction === 'check-in' ? 'Ya, Check-in' : 'Ya, Batalkan'">
                            </button>
                        </div>
                    </template>
                </div>

            </div>
        </div>

        <!-- Hidden Action Forms -->
        <form x-ref="checkInForm" method="POST" action="" class="hidden">
            @csrf
            <input type="hidden" x-ref="checkInNotes" name="notes" value="">
        </form>

        <form x-ref="cancelForm" method="POST" action="" class="hidden">
            @csrf
            <input type="hidden" x-ref="cancelNotes" name="notes" value="">
        </form>

    </div>
</x-layouts.dashboard>
