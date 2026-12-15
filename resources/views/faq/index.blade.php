<x-app-layout>
    <x-ui.page-header
        title="Frequently asked questions"
        subtitle="Find answers to common questions about Unish."
        icon="fa-circle-question"
        eyebrow="Help center"
    />

    <x-ui.card class="mb-6" title="Search FAQs" icon="fa-magnifying-glass">
        <input type="text" id="faq-search" class="field-input" placeholder="Search questions...">
        <div class="mt-4 flex flex-wrap gap-2">
            <button class="faq-category btn btn-primary btn-sm" data-category="all">All</button>
            <button class="faq-category btn btn-secondary btn-sm" data-category="account">Account</button>
            <button class="faq-category btn btn-secondary btn-sm" data-category="assignments">Assignments</button>
            <button class="faq-category btn btn-secondary btn-sm" data-category="exams">Exams</button>
            <button class="faq-category btn btn-secondary btn-sm" data-category="payments">Payments</button>
            <button class="faq-category btn btn-secondary btn-sm" data-category="technical">Technical</button>
        </div>
    </x-ui.card>

    <div class="space-y-4" id="faq-list">
        @php
            $faqs = [
                ['cat' => 'account', 'q' => 'How do I reset my password?', 'a' => 'Click "Forgot Password" on the login page, enter your email, and follow the reset link sent to you.'],
                ['cat' => 'account', 'q' => 'How do I update my profile information?', 'a' => 'Go to your profile from the user menu. You can update your personal information, contact details and profile picture.'],
                ['cat' => 'assignments', 'q' => 'How do I submit an assignment?', 'a' => 'Navigate to Assignments, open the assignment, upload your file and submit.'],
                ['cat' => 'assignments', 'q' => 'What file formats are accepted for assignments?', 'a' => 'Common formats like PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX and TXT are accepted, subject to size limits set by your school.'],
                ['cat' => 'exams', 'q' => 'How do I take an online exam?', 'a' => 'Go to Exams, open the exam at the scheduled time, and follow the instructions. Ensure a stable internet connection.'],
                ['cat' => 'exams', 'q' => 'What happens if I lose internet connection during an exam?', 'a' => 'Your progress may be saved depending on exam setup. Reconnect quickly and contact your teacher if the issue persists.'],
                ['cat' => 'payments', 'q' => 'How do I pay my fees?', 'a' => 'Go to Fees, open the invoice, choose a payment method and submit the payment.'],
                ['cat' => 'payments', 'q' => 'What payment methods are accepted?', 'a' => 'Accepted methods depend on your school configuration; common options include card, bank transfer and cash recording.'],
                ['cat' => 'technical', 'q' => 'What are the system requirements?', 'a' => 'A modern browser (Chrome, Firefox, Safari, Edge), stable internet, and JavaScript enabled.'],
                ['cat' => 'technical', 'q' => 'Why can\'t I upload my file?', 'a' => 'Check file size/format, ensure a stable connection, and try refreshing. Contact support if it continues.'],
                ['cat' => 'technical', 'q' => 'How do I clear my browser cache?', 'a' => 'Use a hard refresh (Ctrl+F5 / Cmd+Shift+R) or clear browsing data from your browser settings.'],
            ];
        @endphp

        @foreach ($faqs as $faq)
            <div class="faq-item surface overflow-hidden" data-category="{{ $faq['cat'] }}">
                <button type="button" class="faq-question flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                    <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $faq['q'] }}</span>
                    <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform"></i>
                </button>
                <div class="faq-answer hidden border-t border-slate-100 px-5 py-4 text-sm leading-relaxed text-slate-600 dark:border-neutral-800 dark:text-neutral-300">
                    {{ $faq['a'] }}
                </div>
            </div>
        @endforeach
    </div>

    <x-ui.card class="mt-6" title="Still need help?" icon="fa-headset">
        <p class="text-sm text-slate-600 dark:text-neutral-300">Can't find what you're looking for? Contact support or view documentation.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            @if (Route::has('support.index'))
                <x-ui.button :href="route('support.index')" variant="primary" size="sm" icon="fa-message">Contact support</x-ui.button>
            @endif
            @if (Route::has('help.index'))
                <x-ui.button :href="route('help.index')" variant="secondary" size="sm" icon="fa-book">View documentation</x-ui.button>
            @endif
        </div>
    </x-ui.card>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.faq-question').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var answer = btn.nextElementSibling;
                    var icon = btn.querySelector('i');
                    answer.classList.toggle('hidden');
                    icon.classList.toggle('rotate-180');
                });
            });

            var search = document.getElementById('faq-search');
            var items = document.querySelectorAll('.faq-item');
            search.addEventListener('input', function () {
                var term = this.value.toLowerCase();
                items.forEach(function (item) {
                    var text = item.textContent.toLowerCase();
                    item.style.display = text.includes(term) ? '' : 'none';
                });
            });

            document.querySelectorAll('.faq-category').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var cat = btn.dataset.category;
                    document.querySelectorAll('.faq-category').forEach(function (b) {
                        b.classList.remove('btn-primary');
                        b.classList.add('btn-secondary');
                    });
                    btn.classList.remove('btn-secondary');
                    btn.classList.add('btn-primary');
                    items.forEach(function (item) {
                        item.style.display = (cat === 'all' || item.dataset.category === cat) ? '' : 'none';
                    });
                });
            });
        });
    </script>
</x-app-layout>
