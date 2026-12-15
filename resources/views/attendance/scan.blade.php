<x-app-layout>
    <x-ui.page-header
        title="Attendance scan"
        subtitle="Scan student or teacher QR codes for school check-in and check-out."
        icon="fa-qrcode"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('attendance.index')" variant="secondary" icon="fa-arrow-left" size="sm">Attendance records</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 space-y-6">
            <x-ui.card title="QR scanner" subtitle="Point a QR code at the camera. First scan checks in, second checks out." icon="fa-camera">
                <div id="qr-reader" class="overflow-hidden rounded-xl border border-slate-200 dark:border-neutral-700"></div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <button type="button" id="startScanBtn" class="btn btn-primary btn-sm"><i class="fas fa-camera"></i> Start camera</button>
                    <button type="button" id="stopScanBtn" class="btn btn-secondary btn-sm"><i class="fas fa-stop"></i> Stop</button>
                </div>
                <p class="mt-3 text-xs text-slate-500">Camera permission is required. Use manual entry below if camera is unavailable.</p>
            </x-ui.card>

            <x-ui.card title="Manual entry" subtitle="Enter student/staff number for manual check-in/check-out." icon="fa-keyboard">
                <form id="manualScanForm" class="flex flex-col gap-3 sm:flex-row">
                    <input id="manualToken" type="text" class="field-input" placeholder="Enter student/staff number" autocomplete="off">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check"></i> Submit</button>
                </form>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Scan result" icon="fa-circle-check">
                <div id="scanResult" class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-neutral-700 dark:bg-neutral-800/50 dark:text-neutral-300">
                    Ready to scan.
                </div>
            </x-ui.card>

            <x-ui.card title="Recent scans" icon="fa-clock-rotate-left">
                <div id="recentScans" class="space-y-2 text-sm">
                    <p class="text-slate-400 text-xs">No scans yet.</p>
                </div>
            </x-ui.card>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
    (function(){
        const resultEl = document.getElementById('scanResult');
        const recentEl = document.getElementById('recentScans');
        const manualForm = document.getElementById('manualScanForm');
        const manualToken = document.getElementById('manualToken');
        const startBtn = document.getElementById('startScanBtn');
        const stopBtn = document.getElementById('stopScanBtn');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const url = @json(route('attendance.scan.process'));
        let html5QrCode = null;
        let lastToken = '';
        let lastAt = 0;
        let recent = [];

        function showResult(data, ok){
            const status = data.status || (ok ? 'success' : 'error');
            const color = status === 'checked_in' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' :
                          status === 'checked_out' ? 'border-sky-200 bg-sky-50 text-sky-800' :
                          status === 'complete' ? 'border-amber-200 bg-amber-50 text-amber-800' :
                          'border-rose-200 bg-rose-50 text-rose-800';
            resultEl.className = 'rounded-xl border p-4 text-sm ' + color;
            const name = data.person?.name ? '<div class="font-bold text-base">' + escapeHtml(data.person.name) + ' <span class="text-xs font-normal">(' + escapeHtml(data.person.role||'') + ')</span></div>' : '';
            resultEl.innerHTML = name + '<div class="mt-1">' + escapeHtml(data.message || 'Done') + '</div>';
            recent.unshift({msg: data.message || status, status, at: new Date().toLocaleTimeString()});
            recent = recent.slice(0,6);
            recentEl.innerHTML = recent.map(r => '<div class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 px-3 py-2 dark:border-neutral-700"><span class="text-xs text-slate-700 dark:text-neutral-200">' + escapeHtml(r.msg) + '</span><span class="text-[11px] text-slate-400">' + r.at + '</span></div>').join('');
        }
        function escapeHtml(s){ return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

        async function submitToken(token){
            token = (token || '').trim();
            if(!token) return;
            const now = Date.now();
            if(token === lastToken && now - lastAt < 4000) return;
            lastToken = token; lastAt = now;
            await postScan({ token });
        }
        async function submitManual(student_number){
            student_number = (student_number || '').trim();
            if(!student_number) return;
            const now = Date.now();
            if(student_number === lastToken && now - lastAt < 4000) return;
            lastToken = student_number; lastAt = now;
            await postScan({ student_number });
        }
        async function postScan(payload){
            resultEl.className = 'rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-neutral-700 dark:bg-neutral-800/50 dark:text-neutral-300';
            resultEl.textContent = 'Processing...';
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json().catch(()=>({ok:false,message:'Invalid server response'}));
                showResult(data, res.ok && data.ok);
            } catch(e){
                showResult({ok:false,status:'error',message:'Network error. Please try again.'}, false);
            }
        }

        manualForm.addEventListener('submit', function(e){ e.preventDefault(); submitManual(manualToken.value); manualToken.value=''; manualToken.focus(); });

        startBtn.addEventListener('click', async function(){
            if (html5QrCode) return;
            html5QrCode = new Html5Qrcode("qr-reader");
            try {
                await html5QrCode.start(
                    { facingMode: "environment" },
                    { fps: 8, qrbox: { width: 250, height: 250 } },
                    (decodedText) => { submitToken(decodedText); },
                    () => {}
                );
            } catch(err){
                showResult({ok:false,status:'error',message:'Could not start camera: ' + (err?.message || err)}, false);
                try { await html5QrCode.stop(); } catch(e) {}
                html5QrCode = null;
            }
        });
        stopBtn.addEventListener('click', async function(){
            if(!html5QrCode) return;
            try { await html5QrCode.stop(); } catch(e) {}
            html5QrCode.clear();
            html5QrCode = null;
            resultEl.className = 'rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-neutral-700 dark:bg-neutral-800/50 dark:text-neutral-300';
            resultEl.textContent = 'Camera stopped.';
        });
    })();
    </script>
</x-app-layout>
