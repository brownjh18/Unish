@props(['questions' => collect(), 'name' => 'questions', 'locked' => false])
@php
    $qs = collect($questions)->map(function($q){
        return [
            'text' => $q->question ?? $q['text'] ?? '',
            'type' => $q->type ?? $q['type'] ?? 'objective',
            'points' => $q->points ?? $q['points'] ?? 1,
            'options' => collect($q->options ?? $q['options'] ?? [])->map(fn($o)=>['text'=>$o->option_text ?? $o['text'] ?? ''])->values()->all(),
            'correct' => (function($q){
                $opts = collect($q->options ?? []);
                foreach($opts as $i=>$o){ if(($o->is_correct ?? false) || ($o['is_correct'] ?? false)) return (string)$i; }
                return (string)($q['correct'] ?? '0');
            })($q),
        ];
    })->values()->all();
@endphp
<div class="space-y-4" x-data="assessmentBuilder(@js($qs))">
    <div>
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Assessment questions</h3>
        <p class="text-xs text-slate-500">Add objective (A-D) or typed-answer questions. Objective questions are auto-graded.</p>
        @if($locked)
            <div class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
                <i class="fas fa-lock mr-1"></i>Questions are locked because students have already attempted this assessment.
            </div>
        @endif
    </div>
    <fieldset @if($locked) disabled @endif class="space-y-4">
    <template x-for="(q, qi) in questions" :key="qi">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/40">
            <div class="mb-3 flex items-center justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Question <span x-text="qi+1"></span></p>
                @unless($locked)<button type="button" class="text-xs font-semibold text-rose-600 hover:underline" @click="removeQuestion(qi)">Remove</button>@endunless
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-4">
                <div class="sm:col-span-2">
                    <label class="field-label">Question</label>
                    <input class="field-input" :name="`{{ $name }}[${qi}][text]`" x-model="q.text" placeholder="Enter question">
                </div>
                <div>
                    <label class="field-label">Type</label>
                    <select class="field-select" :name="`{{ $name }}[${qi}][type]`" x-model="q.type">
                        <option value="objective">Objective (A-D)</option>
                        <option value="text">Typed answer</option>
                    </select>
                </div>
                <div>
                    <label class="field-label">Points</label>
                    <input type="number" min="1" class="field-input" :name="`{{ $name }}[${qi}][points]`" x-model="q.points">
                </div>
            </div>
            <div class="mt-3 space-y-2" x-show="q.type !== 'text'">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Options (select correct answer)</p>
                <template x-for="(opt, oi) in q.options" :key="oi">
                    <div class="flex items-center gap-2">
                        <input type="radio" :name="`{{ $name }}[${qi}][correct]`" :value="oi" x-model="q.correct" class="text-indigo-600">
                        <span class="w-6 text-xs font-bold text-slate-500" x-text="String.fromCharCode(65+oi)"></span>
                        <input class="field-input !py-2 text-sm" :name="`{{ $name }}[${qi}][options][${oi}][text]`" x-model="opt.text" :placeholder="'Option '+String.fromCharCode(65+oi)">
                    </div>
                </template>
            </div>
            <div class="mt-3 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-500 dark:border-neutral-700 dark:bg-neutral-900" x-show="q.type === 'text'">
                Student will type their answer. Typed answers require teacher review/grading.
            </div>
        </div>
    </template>

    <template x-if="questions.length === 0">
        <div class="rounded-xl border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500 dark:border-neutral-700">No questions added.</div>
    </template>
    </fieldset>
    @unless($locked)
    <div class="flex justify-start">
        <button type="button" class="btn btn-secondary btn-sm" @click="addQuestion()"><i class="fas fa-plus mr-1"></i>Add question</button>
    </div>
    @endunless
</div>

<script>
function assessmentBuilder(initial){
    return {
        questions: (initial && initial.length ? initial : []),
        addQuestion(){
            this.questions.push({text:'',type:'objective',points:1,correct:'0',options:[{text:''},{text:''},{text:''},{text:''}]});
        },
        removeQuestion(i){ this.questions.splice(i,1); }
    }
}
</script>
