<div x-data="{ 
        toasts: [],
        add(message, type = 'success') {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, message, type });
            setTimeout(() => {
                this.remove(id);
            }, 4000);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
     }" 
     @toast.window="add($event.detail.message, $event.detail.type)"
     class="fixed bottom-5 right-5 z-[3000] space-y-3 max-w-sm w-full pointer-events-none px-4 sm:px-0">
    
    <template x-for="t in toasts" :key="t.id">
        <div x-show="true" 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-y-3 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-3 scale-95"
             class="p-4 rounded-2xl shadow-xl border text-xs font-semibold flex items-center justify-between gap-3 bg-white/95 backdrop-blur-md pointer-events-auto text-text-app"
             :class="{
                'border-emerald-200 text-emerald-900 bg-emerald-50/90': t.type === 'success',
                'border-rose-200 text-rose-900 bg-rose-50/90': t.type === 'error',
                'border-amber-200 text-amber-900 bg-amber-50/90': t.type === 'warning',
                'border-blue-200 text-blue-900 bg-blue-50/90': t.type === 'info'
             }">
             
             <div class="flex items-center gap-2.5 min-w-0">
                 <span class="material-symbols-rounded text-lg shrink-0" 
                       :class="{
                          'text-emerald-600': t.type === 'success',
                          'text-rose-600': t.type === 'error',
                          'text-amber-600': t.type === 'warning',
                          'text-blue-600': t.type === 'info'
                       }" 
                       x-text="t.type === 'success' ? 'check_circle' : (t.type === 'error' ? 'error' : (t.type === 'warning' ? 'warning' : 'info'))">
                 </span>
                 <span class="leading-relaxed font-semibold" x-text="t.message"></span>
             </div>

             <button @click="remove(t.id)" class="text-gray-400 hover:text-gray-600 transition shrink-0 cursor-pointer">
                 <span class="material-symbols-rounded text-sm">close</span>
             </button>
        </div>
    </template>

    {{-- Session Flash Auto Injections --}}
    @if(session('toast'))
        <div x-init="$nextTick(() => { add(@js(session('toast')['message']), @js(session('toast')['type'] ?? 'success')) })"></div>
    @endif

    @if(session('success'))
        <div x-init="$nextTick(() => { add(@js(session('success')), 'success') })"></div>
    @endif

    @if(session('error'))
        <div x-init="$nextTick(() => { add(@js(session('error')), 'error') })"></div>
    @endif

    @if(session('warning'))
        <div x-init="$nextTick(() => { add(@js(session('warning')), 'warning') })"></div>
    @endif

    @if(session('info'))
        <div x-init="$nextTick(() => { add(@js(session('info')), 'info') })"></div>
    @endif

    @if(session('status') && !session('toast'))
        <div x-init="$nextTick(() => { add(@js(session('status')), 'info') })"></div>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $err)
            <div x-init="$nextTick(() => { add(@js($err), 'error') })"></div>
        @endforeach
    @endif
</div>
