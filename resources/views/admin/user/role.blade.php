<x-layouts.dashboard>
    <x-slot:title>Role & Hak Akses - ExploreSantanaMekar</x-slot:title>
    
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Manajemen Pengguna — Spatie Permission</p>
                <h1 class="font-heading text-2xl font-extrabold text-text-app mt-1">Role & Hak Akses Sistem</h1>
            </div>
        </div>
    </x-slot:header>

    <div class="space-y-6" x-data="{ activeRoleTab: '{{ $roles->first()?->id }}' }">
        {{-- Role Tabs --}}
        <div class="flex gap-2 border-b border-gray-200 pb-3 overflow-x-auto">
            @foreach($roles as $role)
                <button @click="activeRoleTab = '{{ $role->id }}'" 
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer"
                    :class="activeRoleTab === '{{ $role->id }}' ? 'bg-primary text-white shadow-xs' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">
                    <span class="material-symbols-rounded text-sm">security</span>
                    <span>Role: {{ ucfirst($role->name) }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[9px] bg-white/20 text-white font-mono">{{ $role->permissions->count() }} Perms</span>
                </button>
            @endforeach
        </div>

        {{-- Role Content Cards --}}
        @foreach($roles as $role)
            <div x-show="activeRoleTab === '{{ $role->id }}'" class="bg-white rounded-3xl border border-gray-150 p-6 shadow-3xs space-y-6">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="font-heading font-extrabold text-base text-text-app">Hak Akses Role: <span class="text-primary">{{ ucfirst($role->name) }}</span></h3>
                        <p class="text-xs text-gray-500 mt-0.5">Kelola izin navigasi menu dan hak operasi CRUD untuk role ini.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.user.role.permissions', $role->id) }}" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($permissions as $group => $perms)
                            <div class="bg-gray-50/70 p-4 rounded-2xl border border-gray-150 space-y-3">
                                <div class="flex items-center justify-between border-b border-gray-200 pb-2">
                                    <h4 class="font-heading font-bold text-xs text-primary uppercase tracking-wider">{{ ucfirst($group) }}</h4>
                                    <span class="text-[10px] text-gray-400 font-mono">{{ count($perms) }} Modul</span>
                                </div>
                                <div class="space-y-2">
                                    @foreach($perms as $perm)
                                        <label class="flex items-start gap-2.5 cursor-pointer text-xs group">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" 
                                                {{ $role->hasPermissionTo($perm->name) ? 'checked' : '' }}
                                                class="mt-0.5 rounded border-gray-300 text-primary focus:ring-primary/20 cursor-pointer" />
                                            <div>
                                                <span class="font-semibold text-text-app group-hover:text-primary transition">{{ $perm->name }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-150">
                        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                            <span class="material-symbols-rounded text-sm">save</span> Simpan Hak Akses
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</x-layouts.dashboard>
