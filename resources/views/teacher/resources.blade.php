@php $categories = $resources->pluck('category')->filter()->unique(); @endphp
<x-app-layout>
    <x-ui.page-header title="Library resources" subtitle="Browse global and school resources, and manage your uploads." icon="fa-book-bookmark" eyebrow="Teaching workspace">
        <x-ui.button :href="route('teacher.resources.create')" variant="primary" icon="fa-upload" size="sm">Upload resource</x-ui.button>
    </x-ui.page-header>
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Resources" :value="$resources->count()" icon="fa-book-bookmark" tone="accent" />
        <x-ui.stat label="Categories" :value="$categories->count()" icon="fa-tags" tone="violet" />
        <x-ui.stat label="Global" :value="$resources->where('is_global', true)->count()" icon="fa-globe" tone="emerald" />
    </div>
    @if($resources->count())
        <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5">
            @foreach($resources as $resource)
                <x-library.card :resource="$resource" :href="route('library.file.view', $resource)" :showActions="auth()->user()->can('update',$resource) || auth()->user()->can('delete',$resource)">
                    @can('update', $resource)
                        <a href="{{ route('teacher.resources.edit', $resource) }}" class="btn btn-ghost btn-sm"><i class="fas fa-pen"></i></a>
                    @endcan
                    @can('delete', $resource)
                        <form method="POST" action="{{ route('teacher.resources.destroy', $resource) }}" onsubmit="return confirm('Delete this resource?')">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm text-rose-600"><i class="fas fa-trash"></i></button></form>
                    @endcan
                </x-library.card>
            @endforeach
        </div>
    @else
        <x-ui.card><x-ui.empty-state icon="fa-book-bookmark" title="No resources" message="Resources will appear here." /></x-ui.card>
    @endif

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.8.0/mammoth.browser.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
    (function(){
        if (window.pdfjsLib) pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        function hideFallback(el){ el.querySelectorAll('.cover-fallback').forEach(n=>n.style.display='none'); }
        function drawToCanvas(canvas, sourceCanvas){
            const ctx = canvas.getContext('2d');
            canvas.width = sourceCanvas.width; canvas.height = sourceCanvas.height;
            ctx.fillStyle = '#ffffff'; ctx.fillRect(0,0,canvas.width,canvas.height);
            ctx.drawImage(sourceCanvas,0,0);
        }
        async function renderPdf(el){
            const url=el.dataset.src, canvas=el.querySelector('.doc-cover-canvas'); if(!url||!canvas||!window.pdfjsLib) return;
            const pdf = await pdfjsLib.getDocument({url}).promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({scale:1.5});
            const tmp = document.createElement('canvas'); tmp.width=viewport.width; tmp.height=viewport.height;
            await page.render({canvasContext: tmp.getContext('2d'), viewport}).promise;
            drawToCanvas(canvas, tmp); hideFallback(el);
        }
        async function renderDocx(el){
            const url=el.dataset.src, canvas=el.querySelector('.doc-cover-canvas'); if(!url||!canvas||!window.mammoth||!window.html2canvas) return;
            const buf = await (await fetch(url)).arrayBuffer();
            const result = await mammoth.convertToHtml({arrayBuffer: buf});
            const wrap = document.createElement('div');
            wrap.style.cssText='position:fixed;left:-9999px;top:0;width:794px;min-height:1123px;background:#fff;color:#111;padding:48px;font:16px/1.5 Arial,sans-serif;overflow:hidden';
            wrap.innerHTML = '<div style="font-size:28px;font-weight:700;margin-bottom:16px">'+(el.dataset.title||'')+'</div>' + (result.value || '<p>No preview</p>');
            document.body.appendChild(wrap);
            const shot = await html2canvas(wrap, {scale:1, backgroundColor:'#ffffff', width:794, height:1123, windowWidth:794});
            wrap.remove();
            drawToCanvas(canvas, shot); hideFallback(el);
        }
        async function renderXlsx(el){
            const url=el.dataset.src, canvas=el.querySelector('.doc-cover-canvas'); if(!url||!canvas||!window.XLSX||!window.html2canvas) return;
            const buf = await (await fetch(url)).arrayBuffer();
            const wb = XLSX.read(buf, {type:'array'});
            const sheet = wb.Sheets[wb.SheetNames[0]];
            const html = XLSX.utils.sheet_to_html(sheet);
            const wrap = document.createElement('div');
            wrap.style.cssText='position:fixed;left:-9999px;top:0;width:794px;min-height:1123px;background:#fff;color:#111;padding:24px;font:12px Arial,sans-serif;overflow:hidden';
            wrap.innerHTML = '<div style="font-size:22px;font-weight:700;margin-bottom:12px">'+(el.dataset.title||'')+'</div>' + html;
            wrap.querySelectorAll('table').forEach(t=>{t.style.borderCollapse='collapse';t.style.width='100%';t.querySelectorAll('td,th').forEach(c=>{c.style.border='1px solid #cbd5e1';c.style.padding='4px';c.style.fontSize='11px';});});
            document.body.appendChild(wrap);
            const shot = await html2canvas(wrap, {scale:1, backgroundColor:'#ffffff', width:794, height:1123, windowWidth:794});
            wrap.remove();
            drawToCanvas(canvas, shot); hideFallback(el);
        }
        async function renderText(el){
            const url=el.dataset.src, canvas=el.querySelector('.doc-cover-canvas'); if(!url||!canvas||!window.html2canvas) return;
            const text = await (await fetch(url)).text();
            const wrap = document.createElement('div');
            wrap.style.cssText='position:fixed;left:-9999px;top:0;width:794px;min-height:1123px;background:#fff;color:#111;padding:48px;font:14px/1.6 monospace;white-space:pre-wrap;overflow:hidden';
            wrap.textContent = (el.dataset.title||'') + '

' + text.slice(0, 5000);
            document.body.appendChild(wrap);
            const shot = await html2canvas(wrap, {scale:1, backgroundColor:'#ffffff', width:794, height:1123, windowWidth:794});
            wrap.remove();
            drawToCanvas(canvas, shot); hideFallback(el);
        }
        document.querySelectorAll('[data-cover-root]').forEach(async function(el){
            try {
                const type = el.dataset.type, src=(el.dataset.src||'').toLowerCase();
                if (type === 'pdf') return await renderPdf(el);
                if (type === 'office' || src.match(/\.(txt|csv)(\?|$)/)) {
                    if (src.match(/\.(docx?|)(\?|$)/) && src.match(/\.docx?(\?|$)/)) return await renderDocx(el);
                    if (src.match(/\.xlsx?(\?|$)/)) return await renderXlsx(el);
                    if (src.match(/\.(txt|csv)(\?|$)/)) return await renderText(el);
                }
            } catch(e) { /* keep fallback */ }
        });
    })();
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
    (function(){
        if (window.pdfjsLib) pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        function hideFallback(el){ el.querySelectorAll('.cover-fallback').forEach(n=>n.style.display='none'); }
        function drawToCanvas(canvas, sourceCanvas){
            const ctx = canvas.getContext('2d');
            canvas.width = sourceCanvas.width; canvas.height = sourceCanvas.height;
            ctx.fillStyle = '#ffffff'; ctx.fillRect(0,0,canvas.width,canvas.height);
            ctx.drawImage(sourceCanvas,0,0);
        }
        async function renderPdf(el){
            const url=el.dataset.src, canvas=el.querySelector('.doc-cover-canvas'); if(!url||!canvas||!window.pdfjsLib) return;
            const pdf = await pdfjsLib.getDocument({url}).promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({scale:1.5});
            const tmp = document.createElement('canvas'); tmp.width=viewport.width; tmp.height=viewport.height;
            await page.render({canvasContext: tmp.getContext('2d'), viewport}).promise;
            drawToCanvas(canvas, tmp); hideFallback(el);
        }
        async function renderDocx(el){
            const url=el.dataset.src, canvas=el.querySelector('.doc-cover-canvas'); if(!url||!canvas||!window.mammoth||!window.html2canvas) return;
            const buf = await (await fetch(url)).arrayBuffer();
            const result = await mammoth.convertToHtml({arrayBuffer: buf});
            const wrap = document.createElement('div');
            wrap.style.cssText='position:fixed;left:-9999px;top:0;width:794px;min-height:1123px;background:#fff;color:#111;padding:48px;font:16px/1.5 Arial,sans-serif;overflow:hidden';
            wrap.innerHTML = '<div style="font-size:28px;font-weight:700;margin-bottom:16px">'+(el.dataset.title||'')+'</div>' + (result.value || '<p>No preview</p>');
            document.body.appendChild(wrap);
            const shot = await html2canvas(wrap, {scale:1, backgroundColor:'#ffffff', width:794, height:1123, windowWidth:794});
            wrap.remove();
            drawToCanvas(canvas, shot); hideFallback(el);
        }
        async function renderXlsx(el){
            const url=el.dataset.src, canvas=el.querySelector('.doc-cover-canvas'); if(!url||!canvas||!window.XLSX||!window.html2canvas) return;
            const buf = await (await fetch(url)).arrayBuffer();
            const wb = XLSX.read(buf, {type:'array'});
            const sheet = wb.Sheets[wb.SheetNames[0]];
            const html = XLSX.utils.sheet_to_html(sheet);
            const wrap = document.createElement('div');
            wrap.style.cssText='position:fixed;left:-9999px;top:0;width:794px;min-height:1123px;background:#fff;color:#111;padding:24px;font:12px Arial,sans-serif;overflow:hidden';
            wrap.innerHTML = '<div style="font-size:22px;font-weight:700;margin-bottom:12px">'+(el.dataset.title||'')+'</div>' + html;
            wrap.querySelectorAll('table').forEach(t=>{t.style.borderCollapse='collapse';t.style.width='100%';t.querySelectorAll('td,th').forEach(c=>{c.style.border='1px solid #cbd5e1';c.style.padding='4px';c.style.fontSize='11px';});});
            document.body.appendChild(wrap);
            const shot = await html2canvas(wrap, {scale:1, backgroundColor:'#ffffff', width:794, height:1123, windowWidth:794});
            wrap.remove();
            drawToCanvas(canvas, shot); hideFallback(el);
        }
        document.querySelectorAll('[data-cover-root]').forEach(async function(el){
            try {
                const type = el.dataset.type, url=(el.dataset.src||'').toLowerCase();
                if (type === 'pdf') return await renderPdf(el);
                if (type === 'office') {
                    if (url.match(/\.docx?(\?|$)/)) return await renderDocx(el);
                    if (url.match(/\.xlsx?(\?|$)/)) return await renderXlsx(el);
                    // ppt/pptx: keep styled fallback
                }
            } catch(e) { /* keep fallback */ }
        });
    })();
    </script>

</x-app-layout>
