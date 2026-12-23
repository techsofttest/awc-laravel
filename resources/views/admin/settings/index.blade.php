@extends('admin.layouts.app')

@section('title', 'Contact & Site Settings | AWC Admin')
@section('heading', 'Contact Details & Site Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 max-w-4xl">
    @csrf
    @method('PUT')

    @foreach($grouped as $group => $items)
        <div class="bg-white rounded-md border border-gray-200 p-6">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-[#E46A2A] mb-4">{{ ucfirst($group) }} Settings</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach($items as $setting)
                    <div class="{{ $setting->type === 'textarea' ? 'sm:col-span-2' : '' }}">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">{{ $setting->label ?? $setting->key }}</label>
                        @if($setting->type === 'textarea')
                            <textarea name="settings[{{ $setting->key }}]" rows="2" class="w-full rounded border border-gray-300 px-3 py-2 text-sm">{{ $setting->value }}</textarea>
                        @elseif($setting->type === 'number')
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   name="settings[{{ $setting->key }}]"
                                   value="{{ $setting->value }}"
                                   class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        @else
                            <input type="{{ $setting->type === 'email' ? 'email' : 'text' }}"
                                   name="settings[{{ $setting->key }}]"
                                   value="{{ $setting->value }}"
                                   class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div>
        <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-6 py-2.5 rounded text-sm font-medium">
            Save All Settings
        </button>
    </div>
</form>
@endsection

