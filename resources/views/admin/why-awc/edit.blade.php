@extends('admin.layouts.app')

@section('title', 'Why AWC | AWC Admin')
@section('heading', 'Why AWC Section')

@section('content')
<div class="max-w-6xl mx-auto">
    <form method="POST" action="{{ route('admin.why-awc.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Heading Card -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Section Header</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Eyebrow label and main headline shown on the homepage.</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Eyebrow Label *</label>
                            <input type="text" name="label" value="{{ old('label', $section->label ?? 'Why AWC') }}" required
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Main Heading *</label>
                            <input type="text" name="title" value="{{ old('title', $section->title ?? 'Specify. Supply. Maintain. Modernize.') }}" required
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                    </div>
                </div>

                <!-- Capability Pillars -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-semibold text-[#25282A]">Capability Cards</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Cards displayed in the 2&times;2 grid beside the banner image.</p>
                        </div>
                        <button type="button" id="add-pillar-btn" class="text-xs bg-[#25282A] hover:bg-black text-white px-3 py-1.5 rounded-md font-medium transition">
                            + Add Card
                        </button>
                    </div>
                    <div id="pillars-container" class="p-6 space-y-4">
                        @foreach($pillars as $index => $pillar)
                            <div class="pillar-item rounded-lg border border-gray-200 bg-gray-50/50 p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-[#E46A2A]">Card #<span class="pillar-num">{{ $index + 1 }}</span></span>
                                    <button type="button" class="remove-pillar-btn text-xs text-red-600 hover:underline">Remove</button>
                                </div>
                                <div class="grid sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Title *</label>
                                        <input type="text" name="pillars[{{ $index }}][title]" value="{{ old("pillars.$index.title", $pillar['title'] ?? '') }}" required
                                               class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Icon *</label>
                                        <select name="pillars[{{ $index }}][icon]" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                                            @foreach($iconOptions as $iconKey => $iconLabel)
                                                <option value="{{ $iconKey }}" @selected(old("pillars.$index.icon", $pillar['icon'] ?? 'Factory') === $iconKey)>{{ $iconLabel }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Description *</label>
                                    <textarea name="pillars[{{ $index }}][description]" rows="2" required
                                              class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">{{ old("pillars.$index.description", $pillar['description'] ?? '') }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Side Banner Image -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Section Image</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[160px]">
                            <img id="why_awc_image_preview"
                                 src="{{ $section->media_url ?? '' }}"
                                 alt="Why AWC"
                                 class="{{ $section->media_url ? '' : 'hidden' }} max-h-40 object-cover rounded mb-2">
                            <div id="why_awc_image_preview_empty" class="{{ $section->media_url ? 'hidden' : '' }} text-xs text-gray-400">
                                No image uploaded
                            </div>
                            <p id="why_awc_image_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                {{ $section->media_url ? basename($section->media_url) : 'PNG, JPG or WEBP up to 4MB' }}
                            </p>
                        </div>
                        <input type="file" name="image_file" accept="image/*" data-preview-target="why_awc_image_preview"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
                    <button type="submit" class="w-full bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2.5 rounded-md text-sm font-medium shadow-sm transition">
                        Save Why AWC Section
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
(function () {
    const container = document.getElementById('pillars-container');
    const addBtn = document.getElementById('add-pillar-btn');
    const iconOptions = @json($iconOptions);

    function reindexPillars() {
        const items = container.querySelectorAll('.pillar-item');
        items.forEach((item, idx) => {
            item.querySelector('.pillar-num').textContent = idx + 1;
            item.querySelector('input[type="text"]').name = `pillars[${idx}][title]`;
            item.querySelector('select').name = `pillars[${idx}][icon]`;
            item.querySelector('textarea').name = `pillars[${idx}][description]`;
        });
    }

    container.addEventListener('click', function (e) {
        if (!e.target.classList.contains('remove-pillar-btn')) return;
        if (container.querySelectorAll('.pillar-item').length <= 1) {
            alert('At least one card is required.');
            return;
        }
        e.target.closest('.pillar-item').remove();
        reindexPillars();
    });

    addBtn.addEventListener('click', function () {
        const idx = container.querySelectorAll('.pillar-item').length;
        const optionsHtml = Object.entries(iconOptions)
            .map(([k, v]) => `<option value="${k}">${v}</option>`)
            .join('');

        const div = document.createElement('div');
        div.className = 'pillar-item rounded-lg border border-gray-200 bg-gray-50/50 p-4 space-y-3';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#E46A2A]">Card #<span class="pillar-num">${idx + 1}</span></span>
                <button type="button" class="remove-pillar-btn text-xs text-red-600 hover:underline">Remove</button>
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Title *</label>
                    <input type="text" name="pillars[${idx}][title]" required class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Icon *</label>
                    <select name="pillars[${idx}][icon]" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">${optionsHtml}</select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Description *</label>
                <textarea name="pillars[${idx}][description]" rows="2" required class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none"></textarea>
            </div>
        `;
        container.appendChild(div);
    });
})();
</script>
@endsection

