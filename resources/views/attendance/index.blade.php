<x-app-layout>
    <x-ui.page-header
        title="Attendance"
        subtitle="Daily check-in and check-out records."
        icon="fa-clipboard-check"
        eyebrow="{{ auth()->user()->role === 'teacher' ? 'Teaching workspace' : 'School workspace' }}"
    >
        @if (in_array(auth()->user()->role, ['admin', 'superadmin']))
            <x-ui.button :href="route('attendance.scan')" variant="primary" icon="fa-qrcode" size="sm">Scan QR</x-ui.button>
            <x-ui.button :href="route('attendance.export', request()->query())" variant="secondary" icon="fa-download" size="sm">Export</x-ui.button>
        @endif
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-4">
        <x-ui.stat label="Records" :value="$summary['total'] ?? 0" icon="fa-list" tone="accent" />
        <x-ui.stat label="Checked in" :value="$summary['present'] ?? 0" icon="fa-right-to-bracket" tone="emerald" />
        <x-ui.stat label="On site" :value="$summary['on_site'] ?? 0" icon="fa-user-clock" tone="amber" />
        <x-ui.stat label="Checked out" :value="$summary['checked_out'] ?? 0" icon="fa-right-from-bracket" tone="violet" />
    </div>

    @if (in_array(auth()->user()->role, ['admin', 'superadmin']))
    <div class="mb-6" x-data="{ scanOpen: false }">
        <x-ui.card icon="fa-qrcode" :padded="false">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-neutral-800">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">QR check-in / check-out</h3>
                    <p class="text-xs text-slate-500">Scan QR codes or enter student/staff number.</p>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" @click="scanOpen = !scanOpen"><i class="fas" :class="scanOpen ? 'fa-chevron-up' : 'fa-chevron-down'"></i><span x-text="scanOpen ? 'Minimize' : 'Open scanner'"></span></button>
            </div>
            <div x-show="scanOpen" x-cloak class="p-5">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    <div class="lg:col-span-2 space-y-4">
                        <div id="qr-reader-index" class="overflow-hidden rounded-xl border border-slate-200 dark:border-neutral-700"></div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" id="startScanBtnIdx" class="btn btn-primary btn-sm"><i class="fas fa-camera"></i> Start camera</button>
                            <button type="button" id="stopScanBtnIdx" class="btn btn-secondary btn-sm"><i class="fas fa-stop"></i> Stop</button>
                        </div>
                        <form id="manualScanFormIdx" class="flex flex-col gap-3 sm:flex-row">
                            <input id="manualTokenIdx" type="text" class="field-input" placeholder="Enter student/staff number" autocomplete="off">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check"></i> Submit</button>
                        </form>
                    </div>
                    <div>
                        <div id="scanResultIdx" class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-neutral-700 dark:bg-neutral-800/50 dark:text-neutral-300">Ready to scan.</div>
                    </div>
                </div>
            </div>
        </x-ui.card>
    </div>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
    (function(){
        const resultEl = document.getElementById('scanResultIdx');
        if(!resultEl) return;
        const manualForm = document.getElementById('manualScanFormIdx');
        const manualToken = document.getElementById('manualTokenIdx');
        const startBtn = document.getElementById('startScanBtnIdx');
        const stopBtn = document.getElementById('stopScanBtnIdx');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const url = @json(route('attendance.scan.process'));
        let html5QrCode = null, lastToken = '', lastAt = 0;
        function esc(s){ return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
        function showResult(data, ok){
            const status = data.status || (ok ? 'success' : 'error');
            const color = status === 'checked_in' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' :
                          status === 'checked_out' ? 'border-sky-200 bg-sky-50 text-sky-800' :
                          status === 'complete' ? 'border-amber-200 bg-amber-50 text-amber-800' :
                          'border-rose-200 bg-rose-50 text-rose-800';
            resultEl.className = 'rounded-xl border p-4 text-sm ' + color;
            const name = data.person?.name ? '<div class="font-bold text-base">' + esc(data.person.name) + ' <span class="text-xs font-normal">(' + esc(data.person.role||'') + ')</span></div>' : '';
            resultEl.innerHTML = name + '<div class="mt-1">' + esc(data.message || 'Done') + '</div>';
        }
        async function postScan(payload){
            resultEl.className = 'rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-neutral-700 dark:bg-neutral-800/50 dark:text-neutral-300';
            resultEl.textContent = 'Processing...';
            try {
                const res = await fetch(url, { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf,'Accept':'application/json'}, body: JSON.stringify(payload) });
                const data = await res.json().catch(()=>({ok:false,message:'Invalid server response'}));
                showResult(data, res.ok && data.ok);
            } catch(e){ showResult({ok:false,status:'error',message:'Network error. Please try again.'}, false); }
        }
        async function submitToken(token){
            token = (token||'').trim(); if(!token) return;
            const now = Date.now(); if(token===lastToken && now-lastAt<4000) return; lastToken=token; lastAt=now;
            await postScan({ token });
        }
        async function submitManual(student_number){
            student_number = (student_number||'').trim(); if(!student_number) return;
            const now = Date.now(); if(student_number===lastToken && now-lastAt<4000) return; lastToken=student_number; lastAt=now;
            await postScan({ student_number });
        }
        manualForm.addEventListener('submit', function(e){ e.preventDefault(); submitManual(manualToken.value); manualToken.value=''; manualToken.focus(); });
        startBtn.addEventListener('click', async function(){
            if(html5QrCode) return;
            html5QrCode = new Html5Qrcode("qr-reader-index");
            try { await html5QrCode.start({ facingMode: "environment" }, { fps: 8, qrbox: { width: 250, height: 250 } }, (decodedText)=>{ submitToken(decodedText); }, ()=>{}); }
            catch(err){ showResult({ok:false,status:'error',message:'Could not start camera: '+(err?.message||err)}, false); try{await html5QrCode.stop();}catch(e){} html5QrCode=null; }
        });
        stopBtn.addEventListener('click', async function(){ if(!html5QrCode) return; try{await html5QrCode.stop();}catch(e){} html5QrCode.clear(); html5QrCode=null; resultEl.className='rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-neutral-700 dark:bg-neutral-800/50 dark:text-neutral-300'; resultEl.textContent='Camera stopped.'; });
    })();
    </script>
    @endif

    <x-ui.card class="mb-6" title="Filter" icon="fa-filter">
        <form method="GET" data-auto-filter class="flex flex-wrap items-end gap-3">
            <div>
                <label class="field-label">Date</label>
                <input type="date" name="date" value="{{ $date }}" class="field-input">
            </div>
            <noscript><x-ui.button type="submit" variant="primary" size="sm" icon="fa-rotate">Load</x-ui.button></noscript>
        </form>
    </x-ui.card>

    <x-ui.card title="Attendance records" :subtitle="($records->total() ?? 0).' records'" icon="fa-clipboard-check" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Class</th>
                        <th>Check in</th>
                        <th>Check out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $r)
                        @php
                            $person = $r->user ?: $r->student;
                            $status = $r->check_in_at ? ($r->check_out_at ? 'Checked out' : 'On site') : ucfirst($r->status ?? 'Absent');
                            $tone = $r->check_out_at ? 'info' : ($r->check_in_at ? 'success' : 'danger');
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <x-ui.avatar :name="$person->name ?? 'U'" size="sm" />
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $person->name ?? 'Unknown' }}</span>
                                </div>
                            </td>
                            <td class="text-xs text-slate-500">{{ ucfirst($person->role ?? '-') }}</td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $r->schoolClass->name ?? '-' }}</td>
                            <td class="text-sm text-slate-700 dark:text-neutral-200">{{ $r->check_in_at ? $r->check_in_at->format('H:i') : '?' }}</td>
                            <td class="text-sm text-slate-700 dark:text-neutral-200">{{ $r->check_out_at ? $r->check_out_at->format('H:i') : '?' }}</td>
                            <td><x-ui.badge :tone="$tone" dot>{{ $status }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-clipboard-check" title="No attendance records" message="Attendance records will appear here after QR check-ins." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($records->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-neutral-800">{{ $records->links() }}</div>
        @endif
    </x-ui.card>
</x-app-layout>
