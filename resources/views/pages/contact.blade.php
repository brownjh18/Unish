<x-app-layout>
    <x-ui.page-header
        title="Contact us"
        subtitle="Have a question or need support? Send us a message."
        icon="fa-envelope"
        eyebrow="Support"
    />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Send a message" icon="fa-paper-plane">
                <form class="space-y-5" action="#" method="POST" onsubmit="event.preventDefault(); alert('Thanks! Your message has been noted.');">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.input name="first_name" label="First name" placeholder="John" />
                        <x-ui.input name="last_name" label="Last name" placeholder="Doe" />
                    </div>
                    <x-ui.input name="email" type="email" label="Email address" placeholder="you@example.com" />
                    <div>
                        <label class="field-label">Subject</label>
                        <select class="field-select" name="subject">
                            <option>General Inquiry</option>
                            <option>Technical Support</option>
                            <option>Sales Question</option>
                            <option>Partnership Opportunity</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <x-ui.textarea name="message" label="Message" :rows="5" placeholder="How can we help?" />
                    <div class="flex justify-end">
                        <x-ui.button type="submit" variant="primary" icon="fa-paper-plane">Send message</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Contact details" icon="fa-address-book">
                <dl class="space-y-3 text-sm">
                    <div><dt class="text-slate-500 dark:text-neutral-400">Email</dt><dd class="font-semibold text-slate-900 dark:text-white">hello@unish.com</dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Phone</dt><dd class="font-semibold text-slate-900 dark:text-white">+1 (555) 123-4567</dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Hours</dt><dd class="font-semibold text-slate-900 dark:text-white">Mon–Fri, 9:00 AM – 6:00 PM EST</dd></div>
                </dl>
            </x-ui.card>
            <x-ui.card title="Need quick answers?" icon="fa-circle-question">
                <p class="text-sm text-slate-600 dark:text-neutral-300">Check the FAQ for common questions.</p>
                @if (Route::has('faq.index'))
                    <div class="mt-4"><x-ui.button :href="route('faq.index')" variant="secondary" size="sm" icon="fa-arrow-right">View FAQ</x-ui.button></div>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
