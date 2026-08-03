<x-layouts.dashboard>
    <x-slot:title>Data Pengunjung - ExploreSantanaMekar</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Operational Portal</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Data Pengunjung</h1>
            </div>
            <div class="flex items-center gap-2 text-xs font-bold text-gray-500">
                <span class="material-symbols-rounded text-base">group</span>
                <span>Total: <span class="text-text-app">{{ $registrations->total() }}</span> registrasi</span>
            </div>
        </div>
    </x-slot:header>

    {{-- Global Toast Container --}}
    <div x-data="{ toasts: [] }"
         @toast.window="toasts.push({ id: Date.now(), message: $event.detail.message, type: $event.detail.type }); setTimeout(() => toasts = toasts.filter(t => t.id !== toasts[0]?.id), 4000)"
         class="fixed bottom-5 right-5 z-[3000] space-y-2 max-w-sm pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="p-4 rounded-xl shadow-lg border text-xs font-semibold flex items-center gap-3 bg-white pointer-events-auto"
                 :class="toast.type === 'success' ? 'border-emerald-100 text-emerald-800' : 'border-rose-100 text-rose-800'">
                <span class="material-symbols-rounded" :class="toast.type === 'success' ? 'text-emerald-500' : 'text-rose-500'"
                      x-text="toast.type === 'success' ? 'check_circle' : 'error'"></span>
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    <div
        x-data="{
            openModal: false,
            selectedReg: null,
            openReg(reg) {
                this.selectedReg = reg;
                this.openModal = true;
            }
        }"
        class="space-y-6"
    >

        {{-- ── Filter Bar ── --}}
        <div class="bg-white p-5 rounded-3xl border border-gray-150 shadow-3xs">
            <form method="GET" action="{{ route('officer.visitors') }}"
                  class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">

                {{-- Search --}}
                <div class="lg:col-span-4 space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Pencarian</label>
                    <div class="relative">
                        <span class="material-symbols-rounded absolute left-3 top-2.5 text-gray-400 text-[18px]">search</span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Nama, no. registrasi, telepon..."
                               class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                    </div>
                </div>

                {{-- Destination Filter --}}
                <div class="lg:col-span-3 space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Destinasi</label>
                    <select name="destination_id"
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                        <option value="">Semua Destinasi</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ request('destination_id') == $dest->id ? 'selected' : '' }}>
                                {{ $dest->destination_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div class="lg:col-span-2 space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Status</label>
                    <select name="status"
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold">
                        <option value="">Semua Status</option>
                        <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved"  {{ request('status') === 'approved'  ? 'selected' : '' }}>Check-in</option>
                        <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>Dibatalkan</option>
                        <option value="expired"   {{ request('status') === 'expired'   ? 'selected' : '' }}>Kedaluwarsa</option>
                    </select>
                </div>

                {{-- Date Filter --}}
                <div class="lg:col-span-2 space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Kunjungan</label>
                    <input type="date" name="date" value="{{ request('date') }}"
                           class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-text-app font-semibold" />
                </div>

                {{-- Actions --}}
                <div class="lg:col-span-1 flex gap-2">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center p-2 bg-[#2E7D32] hover:bg-green-700 text-white rounded-xl shadow-3xs transition cursor-pointer">
                        <span class="material-symbols-rounded text-lg">filter_alt</span>
                    </button>
                    @if(request()->anyFilled(['search', 'destination_id', 'status', 'date']))
                        <a href="{{ route('officer.visitors') }}"
                           class="flex-1 inline-flex items-center justify-center p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl shadow-3xs transition">
                            <span class="material-symbols-rounded text-lg">close</span>
                        </a>
                    @endif
                </div>

                {{-- Hidden Sort Params --}}
                <input type="hidden" name="sort" value="{{ request('sort', 'created_at') }}">
                <input type="hidden" name="direction" value="{{ request('direction', 'desc') }}">
            </form>
        </div>

        {{-- ── Data Table Card ── --}}
        <div class="bg-white rounded-3xl border border-gray-150 shadow-3xs overflow-hidden">

            {{-- Table Header with Sorting --}}
            @php
                $sortDir = request('direction', 'desc') === 'asc' ? 'desc' : 'asc';
                $sortRoute = fn(string $col) => route('officer.visitors', array_merge(request()->query(), ['sort' => $col, 'direction' => request('sort') === $col ? $sortDir : 'desc']));
                $sortIcon = fn(string $col) => request('sort') === $col ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more';
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-gray-400 font-bold uppercase tracking-wider text-[10px] bg-gray-50/50">
                            <th class="py-3.5 pl-5">
                                <a href="{{ $sortRoute('registration_no') }}" class="inline-flex items-center gap-1 hover:text-primary transition">
                                    No. Registrasi
                                    <span class="material-symbols-rounded text-xs">{{ $sortIcon('registration_no') }}</span>
                                </a>
                            </th>
                            <th class="py-3.5">
                                <a href="{{ $sortRoute('visitor_name') }}" class="inline-flex items-center gap-1 hover:text-primary transition">
                                    Nama Pengunjung
                                    <span class="material-symbols-rounded text-xs">{{ $sortIcon('visitor_name') }}</span>
                                </a>
                            </th>
                            <th class="py-3.5 hidden md:table-cell">No. WhatsApp</th>
                            <th class="py-3.5 hidden lg:table-cell">Destinasi</th>
                            <th class="py-3.5">
                                <a href="{{ $sortRoute('visit_date') }}" class="inline-flex items-center gap-1 hover:text-primary transition">
                                    Tgl. Kunjungan
                                    <span class="material-symbols-rounded text-xs">{{ $sortIcon('visit_date') }}</span>
                                </a>
                            </th>
                            <th class="py-3.5 text-center hidden sm:table-cell">
                                <a href="{{ $sortRoute('number_of_people') }}" class="inline-flex items-center justify-center gap-1 hover:text-primary transition">
                                    Tiket
                                    <span class="material-symbols-rounded text-xs">{{ $sortIcon('number_of_people') }}</span>
                                </a>
                            </th>
                            <th class="py-3.5">Status</th>
                            <th class="py-3.5 hidden xl:table-cell">
                                <a href="{{ $sortRoute('created_at') }}" class="inline-flex items-center gap-1 hover:text-primary transition">
                                    Waktu Daftar
                                    <span class="material-symbols-rounded text-xs">{{ $sortIcon('created_at') }}</span>
                                </a>
                            </th>
                            <th class="py-3.5 pr-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 font-medium text-gray-600">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-gray-50/50 transition-colors group">

                                {{-- Registration No --}}
                                <td class="py-3.5 pl-5 font-mono font-bold text-gray-700 text-[11px]">
                                    {{ $reg->registration_no }}
                                </td>

                                {{-- Visitor Name --}}
                                <td class="py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg flex-shrink-0 flex items-center justify-center text-[10px] font-extrabold
                                            {{ $reg->status->value === 'approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' :
                                               ($reg->status->value === 'pending'  ? 'bg-amber-50 text-amber-700 border border-amber-100' :
                                               ($reg->status->value === 'rejected' ? 'bg-rose-50 text-rose-700 border border-rose-100' : 'bg-gray-100 text-gray-500 border border-gray-200')) }}">
                                            {{ strtoupper(substr($reg->visitor_name, 0, 2)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-bold text-text-app truncate max-w-[120px]">{{ $reg->visitor_name }}</p>
                                            <p class="text-[10px] text-gray-400 hidden sm:block">{{ $reg->gender ?? '-' }} &bull; {{ $reg->origin ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Phone --}}
                                <td class="py-3.5 hidden md:table-cell text-gray-600">{{ $reg->visitor_phone }}</td>

                                {{-- Destination --}}
                                <td class="py-3.5 hidden lg:table-cell text-gray-600 max-w-[140px]">
                                    <p class="truncate">{{ $reg->tourismDestination?->destination_name ?? '-' }}</p>
                                </td>

                                {{-- Visit Date --}}
                                <td class="py-3.5 font-semibold text-gray-700">
                                    {{ $reg->visit_date->format('d M Y') }}
                                </td>

                                {{-- Number of People --}}
                                <td class="py-3.5 text-center hidden sm:table-cell">
                                    <span class="inline-flex items-center gap-1 font-bold text-text-app">
                                        <span class="material-symbols-rounded text-[14px] text-gray-400">group</span>
                                        {{ $reg->number_of_people }}
                                    </span>
                                </td>

                                {{-- Status Badge --}}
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

                                {{-- Created At --}}
                                <td class="py-3.5 hidden xl:table-cell text-gray-400 text-[10px]">
                                    {{ $reg->created_at->format('d M Y, H:i') }}
                                </td>

                                {{-- Action Button --}}
                                <td class="py-3.5 pr-5 text-right">
                                    <button
                                        @click="openReg({{ json_encode([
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
                                            'tourism_destination'   => ['destination_name' => $reg->tourismDestination?->destination_name],
                                            'visitor_validation'    => $reg->visitorValidation ? [
                                                'validation_notes'  => $reg->visitorValidation->validation_notes,
                                                'created_at'        => $reg->visitorValidation->created_at?->toDateTimeString(),
                                                'validated_by'      => ['name' => $reg->visitorValidation->validatedBy?->name],
                                            ] : null,
                                        ]) }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[10px] font-bold text-gray-500 hover:text-primary hover:bg-gray-50 border border-gray-100 rounded-xl shadow-3xs transition cursor-pointer">
                                        <span class="material-symbols-rounded text-base">visibility</span>
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-16 text-center">
                                    <div class="flex flex-col items-center justify-center gap-3 text-gray-400">
                                        <span class="material-symbols-rounded text-5xl text-gray-200">group_off</span>
                                        <p class="font-bold text-sm text-gray-400">Belum ada data pengunjung</p>
                                        <p class="text-xs text-gray-400 max-w-xs">
                                            @if(request()->anyFilled(['search','destination_id','status','date']))
                                                Tidak ada data yang sesuai dengan filter yang dipilih.
                                            @else
                                                Data pengunjung akan muncul setelah ada registrasi dari halaman wisata.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-5 py-4 border-t border-gray-100">
                <x-ui.pagination :paginator="$registrations" />
            </div>
        </div>

        {{-- ── Detail Modal ── --}}
        <div x-show="openModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
             style="display: none;">

            <div @click.away="openModal = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white rounded-3xl max-w-lg w-full shadow-xl border border-gray-100 flex flex-col max-h-[92vh] overflow-y-auto">

                {{-- Modal Header --}}
                <div class="flex items-center justify-between p-6 pb-4 border-b border-gray-100 sticky top-0 bg-white rounded-t-3xl z-10">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-green-50 border border-green-100 flex items-center justify-center">
                            <span class="material-symbols-rounded text-base text-primary">person_pin</span>
                        </div>
                        <div>
                            <h3 class="font-heading font-extrabold text-base text-text-app">Detail Pengunjung</h3>
                            <p class="text-[10px] text-gray-400 font-semibold mt-0.5" x-text="selectedReg?.registration_no"></p>
                        </div>
                    </div>
                    <button @click="openModal = false"
                            class="text-gray-400 hover:text-gray-600 transition focus:outline-none cursor-pointer w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="p-6 space-y-5">

                    {{-- Status Banner --}}
                    <template x-if="selectedReg">
                        <div class="p-3 rounded-2xl border text-[11px] font-semibold leading-normal flex items-center gap-2"
                             :class="{
                                'bg-emerald-50 border-emerald-100 text-emerald-800': selectedReg.status === 'approved',
                                'bg-amber-50 border-amber-100 text-amber-700': selectedReg.status === 'pending',
                                'bg-rose-50 border-rose-100 text-rose-800': selectedReg.status === 'rejected',
                                'bg-gray-50 border-gray-200 text-gray-600': selectedReg.status === 'expired',
                             }">
                            <span class="material-symbols-rounded text-base"
                                  x-text="selectedReg.status === 'approved' ? 'check_circle' : (selectedReg.status === 'pending' ? 'schedule' : (selectedReg.status === 'rejected' ? 'cancel' : 'timer_off'))"></span>
                            <span x-text="selectedReg.status === 'approved' ? 'Pengunjung sudah melakukan Check-in.' : (selectedReg.status === 'pending' ? 'Menunggu validasi petugas.' : (selectedReg.status === 'rejected' ? 'Registrasi dibatalkan oleh petugas.' : 'Masa berlaku registrasi sudah kedaluwarsa.'))"></span>
                        </div>
                    </template>

                    {{-- QR Code + Registration Info --}}
                    <div class="flex flex-col sm:flex-row items-center gap-5 p-4 bg-gray-50 rounded-2xl border border-gray-150/60">
                        <div class="flex-shrink-0 bg-white p-2.5 rounded-2xl border border-gray-200 shadow-3xs flex items-center justify-center">
                            <template x-if="selectedReg?.qr_code">
                                <img :src="'/storage/' + selectedReg.qr_code" class="w-28 h-28 object-contain" alt="QR Code" />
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
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Status</span>
                                    <span class="inline-block px-2.5 py-1 text-[9px] font-extrabold rounded-lg uppercase tracking-wider mt-0.5 border"
                                          :class="{
                                              'bg-emerald-50 text-emerald-700 border-emerald-200': selectedReg?.status === 'approved',
                                              'bg-amber-50 text-amber-700 border-amber-200': selectedReg?.status === 'pending',
                                              'bg-rose-50 text-rose-700 border-rose-200': selectedReg?.status === 'rejected',
                                              'bg-gray-100 text-gray-600 border-gray-200': selectedReg?.status === 'expired',
                                          }"
                                          x-text="selectedReg?.status === 'approved' ? 'Check-in' : (selectedReg?.status === 'pending' ? 'Menunggu' : (selectedReg?.status === 'rejected' ? 'Dibatalkan' : 'Kedaluwarsa'))">
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Waktu Daftar</span>
                                    <p class="font-bold text-gray-600 text-[11px] mt-1"
                                       x-text="selectedReg ? new Date(selectedReg.created_at).toLocaleString('id-ID', {day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute:'2-digit'}) : '-'">
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Personal Info --}}
                    <div class="space-y-3">
                        <h4 class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100 pb-2">Data Pengunjung</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Nama Lengkap</span>
                                <p class="font-bold text-text-app mt-0.5" x-text="selectedReg?.visitor_name || '-'"></p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">No. WhatsApp</span>
                                <p class="font-bold text-gray-700 mt-0.5" x-text="selectedReg?.visitor_phone || '-'"></p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Email</span>
                                <p class="font-semibold text-gray-600 mt-0.5 truncate" x-text="selectedReg?.visitor_email || '-'"></p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Jenis Kelamin / Asal</span>
                                <p class="font-semibold text-gray-600 mt-0.5" x-text="(selectedReg?.gender || '-') + ' · ' + (selectedReg?.origin || '-')"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Visit Info --}}
                    <div class="space-y-3">
                        <h4 class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100 pb-2">Informasi Kunjungan</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Destinasi Wisata</span>
                                <p class="font-bold text-primary mt-0.5" x-text="selectedReg?.tourism_destination?.destination_name || '-'"></p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Kunjungan</span>
                                <p class="font-bold text-text-app mt-0.5"
                                   x-text="selectedReg?.visit_date ? new Date(selectedReg.visit_date + 'T00:00:00').toLocaleDateString('id-ID', {weekday: 'long', day: '2-digit', month: 'long', year: 'numeric'}) : '-'">
                                </p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Jumlah Tiket</span>
                                <p class="font-bold text-text-app mt-0.5" x-text="(selectedReg?.number_of_people || 1) + ' orang'"></p>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Catatan Pengunjung</span>
                                <p class="font-semibold text-gray-600 mt-0.5" x-text="selectedReg?.notes || '-'"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Validation Log (if available) --}}
                    <template x-if="selectedReg?.visitor_validation">
                        <div class="space-y-2">
                            <h4 class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider border-b border-gray-100 pb-2">Log Validasi Petugas</h4>
                            <div class="p-3.5 bg-emerald-50/60 border border-emerald-100 rounded-2xl space-y-3 text-xs">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Divalidasi Oleh</span>
                                        <p class="font-bold text-emerald-800 mt-0.5" x-text="selectedReg?.visitor_validation?.validated_by?.name || 'Sistem'"></p>
                                    </div>
                                    <div>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Validasi</span>
                                        <p class="font-bold text-gray-700 mt-0.5"
                                           x-text="new Date(selectedReg?.visitor_validation?.created_at).toLocaleString('id-ID', {day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute:'2-digit'})">
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider block">Catatan Validasi</span>
                                    <p class="font-semibold text-gray-700 mt-0.5 text-[11px]" x-text="selectedReg?.visitor_validation?.validation_notes || '-'"></p>
                                </div>
                            </div>
                        </div>
                    </template>

                </div>

                {{-- Modal Footer --}}
                <div class="px-6 py-4 border-t border-gray-100 flex flex-wrap gap-2 justify-between items-center sticky bottom-0 bg-white rounded-b-3xl">
                    <div class="flex gap-2">
                        {{-- Go to Validation (only Pending) --}}
                        <template x-if="selectedReg?.status === 'pending'">
                            <a :href="'{{ route('officer.validation') }}?search=' + encodeURIComponent(selectedReg?.registration_no)"
                               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#2E7D32] hover:bg-green-700 rounded-xl shadow-3xs transition">
                                <span class="material-symbols-rounded text-sm">badge_check</span>
                                Validasi
                            </a>
                        </template>
                        {{-- Print --}}
                        <template x-if="selectedReg?.qr_code">
                            <a :href="'/storage/' + selectedReg?.qr_code" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-primary bg-green-50 hover:bg-green-100 border border-green-200 rounded-xl transition">
                                <span class="material-symbols-rounded text-sm">qr_code</span>
                                QR Code
                            </a>
                        </template>
                    </div>
                    <button @click="openModal = false"
                            class="px-4 py-2 text-xs font-bold text-gray-500 hover:bg-gray-50 rounded-xl transition cursor-pointer">
                        Tutup
                    </button>
                </div>

            </div>
        </div>

    </div>
</x-layouts.dashboard>
