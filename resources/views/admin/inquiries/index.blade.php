<x-layouts.admin title="Leads & Inquiries" header="Leads & Inquiries">

    <div class="space-y-6">
        <!-- Status Filter Tabs & Counts -->
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-stone-200/90 shadow-sm">
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('admin.inquiries.index') }}"
                    class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-colors {{ !request('status') ? 'bg-stone-900 text-stone-100' : 'bg-stone-100 hover:bg-stone-200 text-stone-700' }}"
                >
                    {{ __('All') ?? 'All' }} ({{ $counts['all'] }})
                </a>
                <a
                    href="{{ route('admin.inquiries.index', ['status' => 'new']) }}"
                    class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-colors {{ request('status') === 'new' ? 'bg-amber-700 text-white' : 'bg-amber-100 hover:bg-amber-200 text-amber-900' }}"
                >
                    {{ __('New') }} ({{ $counts['new'] }})
                </a>
                <a
                    href="{{ route('admin.inquiries.index', ['status' => 'contacted']) }}"
                    class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-colors {{ request('status') === 'contacted' ? 'bg-stone-800 text-white' : 'bg-stone-200 hover:bg-stone-300 text-stone-800' }}"
                >
                    {{ __('Contacted') }} ({{ $counts['contacted'] }})
                </a>
                <a
                    href="{{ route('admin.inquiries.index', ['status' => 'closed']) }}"
                    class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-colors {{ request('status') === 'closed' ? 'bg-stone-800 text-white' : 'bg-stone-100 hover:bg-stone-200 text-stone-600' }}"
                >
                    {{ __('Closed') }} ({{ $counts['closed'] }})
                </a>
            </div>

            <form action="{{ route('admin.inquiries.index') }}" method="GET" class="relative min-w-[240px]">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ __('Search client, phone...') ?? 'Search client, phone...' }}"
                    class="w-full ltr:pl-9 ltr:pr-4 rtl:pr-9 rtl:pl-4 py-2 text-xs rounded-xl border-stone-200 bg-stone-50/50 focus:border-stone-500 focus:ring-stone-500"
                />
                <svg class="w-4 h-4 text-stone-400 absolute ltr:left-3 rtl:right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </form>
        </div>

        <!-- Inquiries Table -->
        <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full ltr:text-left rtl:text-right text-xs">
                    <thead class="bg-stone-50 border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-semibold">
                        <tr>
                            <th class="py-4 px-6">{{ __('Full Name') }} & {{ __('Phone / WhatsApp') }}</th>
                            <th class="py-4 px-4">{{ __('Space Type') }}</th>
                            <th class="py-4 px-4">{{ __('Approx. Area (m²)') }} / {{ __('Estimated Budget') }}</th>
                            <th class="py-4 px-6">{{ __('Space Vision & Location Requirements') }}</th>
                            <th class="py-4 px-4">{{ __('Status') }}</th>
                            <th class="py-4 px-6 ltr:text-right rtl:text-left">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-stone-700">
                        @forelse($inquiries as $inquiry)
                            <tr class="hover:bg-stone-50/60 transition-colors">
                                <!-- Client & Contact -->
                                <td class="py-4 px-6">
                                    <p class="font-serif text-sm font-semibold text-stone-900">{{ $inquiry->name }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <a
                                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->phone) }}?text={{ urlencode('Hello ' . $inquiry->name . ', thank you for contacting our architectural studio regarding your ' . $inquiry->space_type . ' project.') }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-1 font-mono text-[11px] text-emerald-700 hover:text-emerald-900 font-medium"
                                        >
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.585 1.961.942 2.802.942 3.181 0 5.767-2.586 5.767-5.766.001-3.18-2.585-5.767-5.767-5.767zm7.531 5.766c-.002 4.148-3.376 7.521-7.525 7.521-1.309 0-2.589-.351-3.719-1.015l-4.318 1.133 1.155-4.21c-.729-1.189-1.116-2.56-1.117-3.967.002-4.148 3.376-7.521 7.525-7.521 4.149 0 7.523 3.373 7.525 7.521z"/></svg>
                                            <span dir="ltr">{{ $inquiry->phone }}</span>
                                        </a>
                                    </div>
                                    @if($inquiry->email)
                                        <p class="text-[11px] text-stone-400 mt-0.5">{{ $inquiry->email }}</p>
                                    @endif
                                </td>

                                <!-- Space Type -->
                                <td class="py-4 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-medium bg-stone-100 text-stone-800 border border-stone-200">
                                        {{ __($inquiry->space_type) }}
                                    </span>
                                    <p class="text-[10px] text-stone-400 mt-1 font-mono">{{ $inquiry->created_at->format('M d, Y') }}</p>
                                </td>

                                <!-- Area / Budget -->
                                <td class="py-4 px-4 font-mono text-[11px]">
                                    <p class="text-stone-900 font-medium">{{ $inquiry->approx_area ?: '-' }}</p>
                                    <p class="text-stone-500 mt-0.5">{{ $inquiry->budget_range ?: '-' }}</p>
                                </td>

                                <!-- Message -->
                                <td class="py-4 px-6 max-w-xs">
                                    @if($inquiry->message)
                                        <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed">
                                            {{ $inquiry->message }}
                                        </p>
                                    @else
                                        <span class="text-stone-400 italic">{{ __('No message provided') ?? 'No message provided' }}</span>
                                    @endif

                                    @if($inquiry->internal_notes)
                                        <p class="text-[10px] text-amber-800 font-medium mt-1 bg-amber-50 px-2 py-0.5 rounded border border-amber-200/50 inline-block">
                                            Note: {{ $inquiry->internal_notes }}
                                        </p>
                                    @endif
                                </td>

                                <!-- Status Pill & Inline Update -->
                                <td class="py-4 px-4">
                                    <form action="{{ route('admin.inquiries.update-status', $inquiry) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="status"
                                            onchange="this.form.submit()"
                                            class="text-[11px] font-semibold rounded-lg py-1 px-2.5 border border-stone-200 {{ $inquiry->status_badge_class }}"
                                        >
                                            <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>{{ __('New') }}</option>
                                            <option value="contacted" {{ $inquiry->status === 'contacted' ? 'selected' : '' }}>{{ __('Contacted') }}</option>
                                            <option value="closed" {{ $inquiry->status === 'closed' ? 'selected' : '' }}>{{ __('Closed') }}</option>
                                        </select>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td class="py-4 px-6 ltr:text-right rtl:text-left space-x-2">
                                    <!-- Direct WhatsApp -->
                                    <a
                                        href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->phone) }}?text={{ urlencode('Hello ' . $inquiry->name . ', this is the architectural studio of Arch. Layla Al-Mansour regarding your project inquiry.') }}"
                                        target="_blank"
                                        class="inline-flex p-1.5 rounded-lg text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 transition-colors"
                                        title="{{ __('Direct Consultation') }}"
                                    >
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.585 1.961.942 2.802.942 3.181 0 5.767-2.586 5.767-5.766.001-3.18-2.585-5.767-5.767-5.767zm7.531 5.766c-.002 4.148-3.376 7.521-7.525 7.521-1.309 0-2.589-.351-3.719-1.015l-4.318 1.133 1.155-4.21c-.729-1.189-1.116-2.56-1.117-3.967.002-4.148 3.376-7.521 7.525-7.521 4.149 0 7.523 3.373 7.525 7.521z"/></svg>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this inquiry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex p-1.5 rounded-lg text-red-500 hover:text-red-700 hover:bg-red-50 transition-colors"
                                            title="Delete Inquiry"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-stone-400">
                                    No consultation inquiries in this view.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($inquiries->hasPages())
                <div class="p-4 border-t border-stone-200">
                    {{ $inquiries->links() }}
                </div>
            @endif
        </div>
    </div>

</x-layouts.admin>
