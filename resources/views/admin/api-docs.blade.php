@extends('admin.layouts.app')

@section('title', 'REST API Endpoints | AWC Admin')
@section('heading', 'REST API Endpoints for Next.js Frontend')

@section('content')
<div class="bg-white rounded-md border border-gray-200 p-6 mb-6">
    <h2 class="text-base font-semibold mb-2">Base URL</h2>
    <code class="block bg-[#25282A] text-white px-4 py-3 rounded text-sm">{{ url('/api/v1') }}</code>
    <p class="text-xs text-gray-500 mt-2">Configure <code class="bg-gray-100 px-1 py-0.5 rounded">NEXT_PUBLIC_API_URL={{ url('/api/v1') }}</code> in your Next.js <code class="bg-gray-100 px-1 py-0.5 rounded">.env.local</code>.</p>
</div>

<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
            <tr>
                <th class="px-6 py-3">Method</th>
                <th class="px-6 py-3">Endpoint</th>
                <th class="px-6 py-3">Description</th>
                <th class="px-6 py-3">Test</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @php
                $endpoints = [
                    ['GET', '/api/v1/home', 'Aggregated payload (settings, CMS sections, categories, products, brands, services, industries, news, videos)'],
                    ['GET', '/api/v1/settings', 'Contact details, office hours, social links, footer & SEO settings'],
                    ['GET', '/api/v1/cms', 'All active CMS page sections keyed by slug'],
                    ['GET', '/api/v1/cms/{slug}', 'Single CMS section (hero, product_finder, product_story, trust_capability, contact_banner)'],
                    ['GET', '/api/v1/products', 'Products list (supports ?category=, ?brand=, ?search=, ?availability=, ?featured=1, ?sort=name|capacity|newest)'],
                    ['GET', '/api/v1/products/{idOrSlug}', 'Single product detail by ID, slug, or SKU code'],
                    ['GET', '/api/v1/categories', 'Equipment categories with active product counts'],
                    ['GET', '/api/v1/brands', 'Partner & OEM brands'],
                    ['GET', '/api/v1/services', 'Lifecycle services list'],
                    ['GET', '/api/v1/industries', 'Industries served'],
                    ['GET', '/api/v1/news', 'Published news & updates articles'],
                    ['GET', '/api/v1/videos', 'Instructional YouTube videos'],
                    ['POST', '/api/v1/inquiries', 'Submit RFQ / contact form (name, email, company, phone, product_code, subject, message)'],
                ];
            @endphp
            @foreach($endpoints as [$method, $path, $desc])
                <tr>
                    <td class="px-6 py-3">
                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $method === 'GET' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $method }}
                        </span>
                    </td>
                    <td class="px-6 py-3 font-mono text-xs">{{ $path }}</td>
                    <td class="px-6 py-3 text-gray-600 text-xs">{{ $desc }}</td>
                    <td class="px-6 py-3">
                        @if($method === 'GET' && !str_contains($path, '{'))
                            <a href="{{ url($path) }}" target="_blank" class="text-xs text-[#E46A2A] hover:underline">Open &rarr;</a>
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

