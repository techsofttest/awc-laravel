@extends('admin.layouts.app')

@section('title', ($product->exists ? 'Edit' : 'Add') . ' Product | AWC Admin')
@section('heading', $product->exists ? 'Edit Product' : 'Add New Product')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Top Bar -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
                <span>&larr;</span>
                <span>Back to Products</span>
            </a>
            @if($product->exists)
                <span class="text-gray-300">|</span>
                <span class="font-mono text-xs bg-white border border-gray-200 px-2.5 py-1 rounded text-gray-600">SKU: {{ $product->code }}</span>
            @endif
        </div>
        @if($product->exists)
            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                {{ $product->is_active ? 'Active in Catalogue' : 'Inactive' }}
            </span>
        @endif
    </div>

    <form method="POST"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Basic Information</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Core product identity, SKU, and catalogue classification.</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Product Name *</label>
                                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">SKU / Code *</label>
                                <input type="text" name="code" value="{{ old('code', $product->code) }}" required
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Full Display Title</label>
                                <input type="text" name="full_name" value="{{ old('full_name', $product->full_name) }}" placeholder="Extended product headline shown on detail page"
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Unit Price</label>
                                <input type="text" name="price" value="{{ old('price', $product->price) }}" placeholder="e.g. $1,250"
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Category</label>
                                <select name="category_id" class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm bg-white focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                                    <option value="">-- Select Category --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Brand</label>
                                <select name="brand_id" class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm bg-white focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                                    <option value="">-- Select Brand --</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Short Description</label>
                            <textarea name="description" rows="3"
                                      placeholder="Key features, safety standards, and operational highlights..."
                                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Detailed Description (Overview Tab)</label>
                            <textarea name="overview" rows="4"
                                      placeholder="Extended engineering overview, compliance standards, and lifecycle benefits..."
                                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">{{ old('overview', $product->overview) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Technical Specs -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Technical Specifications</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Core specs used on product cards, filters, and default attributes.</p>
                    </div>
                    <div class="p-6 grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Capacity</label>
                            <input type="text" name="capacity" value="{{ old('capacity', $product->capacity) }}" placeholder="e.g. 250–5,000 kg"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Lift</label>
                            <input type="text" name="lift" value="{{ old('lift', $product->lift) }}" placeholder="e.g. 3–12 m"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Application</label>
                            <input type="text" name="application" value="{{ old('application', $product->application) }}" placeholder="e.g. Production & assembly"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                    </div>
                </div>

                <!-- Key Attributes (6-card Highlight Grid) -->
                @php
                    $keyAttrRows = old('key_attributes', $product->key_attributes ?? []);
                @endphp
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-semibold text-[#25282A]">Key Attributes</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Highlight grid shown above tabs. Leave empty to auto-display Capacity, Lift, Application, Brand, Model Code &amp; Availability.</p>
                        </div>
                        <button type="button" data-add-pair="key_attributes" class="text-xs bg-[#25282A] hover:bg-black text-white px-3 py-1.5 rounded-md font-medium shrink-0 transition">+ Add Key Attribute</button>
                    </div>
                    <div id="key_attributes_container" class="p-6 space-y-3">
                        @forelse($keyAttrRows as $idx => $row)
                            <div class="pair-row grid sm:grid-cols-[1fr_1fr_auto] gap-3 items-center">
                                <input type="text" name="key_attributes[{{ $idx }}][label]" value="{{ $row['label'] ?? '' }}" placeholder="Label (e.g. Capacity)"
                                       class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                                <input type="text" name="key_attributes[{{ $idx }}][value]" value="{{ $row['value'] ?? '' }}" placeholder="Value (e.g. 250–5,000 kg)"
                                       class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                                <button type="button" class="remove-pair-btn text-xs text-red-600 hover:underline px-2">Remove</button>
                            </div>
                        @empty
                            <p class="empty-pair-msg text-xs text-gray-400">Using default Key Attributes from product specs. Click "+ Add Key Attribute" to customize.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Attributes (Specifications Table) -->
                @php
                    $attrRows = old('attributes', $product->attributes ?? []);
                @endphp
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-semibold text-[#25282A]">Attributes (Specifications Table)</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Detailed rows in the Attributes tab. Leave empty to auto-display standard product attributes.</p>
                        </div>
                        <button type="button" data-add-pair="attributes" class="text-xs bg-[#25282A] hover:bg-black text-white px-3 py-1.5 rounded-md font-medium shrink-0 transition">+ Add Attribute</button>
                    </div>
                    <div id="attributes_container" class="p-6 space-y-3">
                        @forelse($attrRows as $idx => $row)
                            <div class="pair-row grid sm:grid-cols-[1fr_1fr_auto] gap-3 items-center">
                                <input type="text" name="attributes[{{ $idx }}][label]" value="{{ $row['label'] ?? '' }}" placeholder="Attribute (e.g. Duty Cycle)"
                                       class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                                <input type="text" name="attributes[{{ $idx }}][value]" value="{{ $row['value'] ?? '' }}" placeholder="Value (e.g. FEM 2m / ISO M5)"
                                       class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                                <button type="button" class="remove-pair-btn text-xs text-red-600 hover:underline px-2">Remove</button>
                            </div>
                        @empty
                            <p class="empty-pair-msg text-xs text-gray-400">Using default Attributes table. Click "+ Add Attribute" to customize.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Service & Docs -->
                @php
                    $serviceDocs = $product->service_docs ?? [];
                    $docItems = $serviceDocs['documents'] ?? [];
                @endphp
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-semibold text-[#25282A]">Service &amp; Docs</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Datasheets, CAD files, and support CTA shown in the Service &amp; Docs tab.</p>
                        </div>
                        <button type="button" id="add-doc-btn" class="text-xs bg-[#25282A] hover:bg-black text-white px-3 py-1.5 rounded-md font-medium shrink-0 transition">+ Add Document</button>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Summary Text</label>
                            <textarea name="service_docs_summary" rows="2"
                                      placeholder="Technical datasheets, dimensional CAD drawings, and load test certificates are available..."
                                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">{{ old('service_docs_summary', $serviceDocs['summary'] ?? '') }}</textarea>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">CTA Link Text</label>
                                <input type="text" name="service_docs_cta_text" value="{{ old('service_docs_cta_text', $serviceDocs['cta_text'] ?? '') }}" placeholder="Request CAD & Datasheet Package →"
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">CTA Link URL</label>
                                <input type="text" name="service_docs_cta_link" value="{{ old('service_docs_cta_link', $serviceDocs['cta_link'] ?? '') }}" placeholder="#contact"
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono focus:border-[#E46A2A] focus:outline-none">
                            </div>
                        </div>

                        <div id="service_docs_container" class="space-y-3 pt-2 border-t border-gray-100">
                            @foreach($docItems as $dIdx => $doc)
                                <div class="doc-row grid sm:grid-cols-[1fr_1fr_auto] gap-3 items-center bg-gray-50 p-3 rounded-md border border-gray-200">
                                    <input type="text" name="service_docs_files[{{ $dIdx }}][title]" value="{{ $doc['title'] ?? '' }}" placeholder="Document Title (e.g. Technical Datasheet PDF)"
                                           class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm focus:border-[#E46A2A] focus:outline-none">
                                    <div>
                                        <input type="hidden" name="service_docs_files[{{ $dIdx }}][existing_path]" value="{{ $doc['file_path'] ?? '' }}">
                                        <input type="file" name="service_docs_files[{{ $dIdx }}][file]" accept=".pdf,.dwg,.dxf,.zip,.doc,.docx,image/*"
                                               class="w-full text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border file:border-gray-300 file:bg-white file:text-xs">
                                        @if(!empty($doc['file_path']))
                                            <p class="text-[11px] text-gray-500 mt-1 truncate">Current: {{ basename($doc['file_path']) }}</p>
                                        @endif
                                    </div>
                                    <button type="button" class="remove-doc-btn text-xs text-red-600 hover:underline px-2">Remove</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                @include('admin.partials.seo-fields', ['seoModel' => $product])
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Product Image -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Product Image</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[160px]">
                            @php $previewSrc = $product->image ?: $product->image_url; @endphp
                            <img id="product_image_preview"
                                 src="{{ $previewSrc ?? '' }}"
                                 alt="{{ $product->name }}"
                                 class="{{ $previewSrc ? '' : 'hidden' }} max-h-36 object-contain rounded mb-2">
                            <div id="product_image_preview_empty" class="{{ $previewSrc ? 'hidden' : '' }} text-xs text-gray-400">
                                No image uploaded yet
                            </div>
                            <p id="product_image_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                {{ $product->image ? basename($product->image) : ($product->image_url ? 'Using fallback link' : 'PNG, JPG or WEBP up to 4MB') }}
                            </p>
                        </div>
                        <label class="block">
                            <span class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1">Upload Primary Image</span>
                            <input type="file" name="image_file" accept="image/*" data-preview-target="product_image_preview"
                                   class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                        </label>
                        <div class="pt-2 border-t border-gray-100">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1">Image Link (Fallback)</label>
                            <input type="text" name="image_url" value="{{ old('image_url', $product->image_url) }}" placeholder="https://... or /banner/..."
                                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-xs focus:border-[#E46A2A] focus:outline-none">
                            <p class="text-[11px] text-gray-400 mt-1">Used automatically if no image file is present.</p>
                        </div>
                    </div>
                </div>

                <!-- Availability & Visibility -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Status &amp; Ordering</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Availability</label>
                            <select name="availability" class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm bg-white focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                                <option value="In stock" @selected(old('availability', $product->availability) === 'In stock')>In stock</option>
                                <option value="Out of stock" @selected(old('availability', $product->availability) === 'Out of stock')>Out of stock</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Sort Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>

                        <div class="pt-2 space-y-3 border-t border-gray-100">
                            <label class="flex items-center justify-between text-sm cursor-pointer">
                                <span class="text-gray-700">Featured Product</span>
                                <input type="checkbox" name="featured" value="1" @checked(old('featured', $product->featured)) class="h-4 w-4 accent-[#E46A2A] rounded">
                            </label>
                            <label class="flex items-center justify-between text-sm cursor-pointer">
                                <span class="text-gray-700">Active on Storefront</span>
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true)) class="h-4 w-4 accent-[#E46A2A] rounded">
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="flex-1 bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                        {{ $product->exists ? 'Save Changes' : 'Create Product' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
(function () {
    document.querySelectorAll('[data-add-pair]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const group = btn.getAttribute('data-add-pair');
            const container = document.getElementById(group + '_container');
            const emptyMsg = container.querySelector('.empty-pair-msg');
            if (emptyMsg) emptyMsg.remove();

            const idx = container.querySelectorAll('.pair-row').length;
            const row = document.createElement('div');
            row.className = 'pair-row grid sm:grid-cols-[1fr_1fr_auto] gap-3 items-center';
            row.innerHTML = `
                <input type="text" name="${group}[${idx}][label]" placeholder="Label" class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                <input type="text" name="${group}[${idx}][value]" placeholder="Value" class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                <button type="button" class="remove-pair-btn text-xs text-red-600 hover:underline px-2">Remove</button>
            `;
            container.appendChild(row);
        });
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-pair-btn')) {
            const row = e.target.closest('.pair-row');
            const container = row.parentElement;
            row.remove();
            const group = container.id.replace('_container', '');
            container.querySelectorAll('.pair-row').forEach((r, idx) => {
                const inputs = r.querySelectorAll('input');
                inputs[0].name = `${group}[${idx}][label]`;
                inputs[1].name = `${group}[${idx}][value]`;
            });
        }
        if (e.target.classList.contains('remove-doc-btn')) {
            e.target.closest('.doc-row').remove();
        }
    });

    const addDocBtn = document.getElementById('add-doc-btn');
    const docsContainer = document.getElementById('service_docs_container');
    if (addDocBtn && docsContainer) {
        addDocBtn.addEventListener('click', function () {
            const idx = docsContainer.querySelectorAll('.doc-row').length;
            const row = document.createElement('div');
            row.className = 'doc-row grid sm:grid-cols-[1fr_1fr_auto] gap-3 items-center bg-gray-50 p-3 rounded-md border border-gray-200';
            row.innerHTML = `
                <input type="text" name="service_docs_files[${idx}][title]" placeholder="Document Title (e.g. Technical Datasheet PDF)" class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm focus:border-[#E46A2A] focus:outline-none">
                <div>
                    <input type="hidden" name="service_docs_files[${idx}][existing_path]" value="">
                    <input type="file" name="service_docs_files[${idx}][file]" accept=".pdf,.dwg,.dxf,.zip,.doc,.docx,image/*" class="w-full text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border file:border-gray-300 file:bg-white file:text-xs">
                </div>
                <button type="button" class="remove-doc-btn text-xs text-red-600 hover:underline px-2">Remove</button>
            `;
            docsContainer.appendChild(row);
        });
    }
})();
</script>
@endsection
