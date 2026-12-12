
@php
    $service = $service ?? null;
    $action = $action ?? route('admin.services.store');
    $method = $method ?? 'POST';
@endphp

<form action="{{ $action }}" method="POST">

    @csrf

    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-5">

        {{-- Service Name --}}
        <div>
            <label for="service_name" class="block text-sm font-medium text-gray-700 mb-1">
                Service Name <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                name="service_name"
                id="service_name"
                value="{{ old('service_name', $service?->service_name) }}"
                placeholder="e.g. Wash-Dry-Fold"
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                required
            >

            @error('service_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                Description
            </label>

            <textarea
                name="description"
                id="description"
                rows="3"
                placeholder="Enter service description"
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
            >{{ old('description', $service?->description) }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Pricing Information --}}
        <div class="border-t border-gray-100 pt-5">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Pricing Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Pricing Type --}}
                <div>
                    <label for="pricing_type" class="block text-sm font-medium text-gray-700 mb-1">
                        Pricing Type <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="pricing_type"
                        id="pricing_type"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        required
                    >
                        <option value="">Select Pricing Type</option>

                        <option value="per_kg"
                            {{ old('pricing_type', $service?->pricing_type) === 'per_kg' ? 'selected' : '' }}>
                            Per Kilogram
                        </option>

                        <option value="per_piece"
                            {{ old('pricing_type', $service?->pricing_type) === 'per_piece' ? 'selected' : '' }}>
                            Per Piece
                        </option>

                        <option value="fixed"
                            {{ old('pricing_type', $service?->pricing_type) === 'fixed' ? 'selected' : '' }}>
                            Fixed Price
                        </option>
                    </select>

                    @error('pricing_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Unit --}}
                <div>
                    <label for="unit" class="block text-sm font-medium text-gray-700 mb-1">
                        Unit <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="unit"
                        id="unit"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        required
                    >
                        <option value="">Select Unit</option>

                        @foreach(['kg' => 'Kilogram (kg)', 'piece' => 'Piece', 'load' => 'Load', 'pair' => 'Pair'] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('unit', $service?->unit) === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    @error('unit')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Price --}}
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">
                        Price (₱) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="price"
                        id="price"
                        value="{{ old('price', $service?->price) }}"
                        placeholder="0.00"
                        min="0"
                        step="0.01"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        required
                    >

                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Status --}}
        <div class="border-t border-gray-100 pt-5">

            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                Service Status <span class="text-red-500">*</span>
            </label>

            <select
                name="status"
                id="status"
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                required
            >
                <option value="active"
                    {{ old('status', $service?->status ?? 'active') === 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive"
                    {{ old('status', $service?->status) === 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>

            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

        </div>

        {{-- Form Actions --}}
        <div class="flex justify-end gap-3 border-t border-gray-100 pt-5">

            <a href="{{ route('admin.services.index') }}"
               class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                Cancel
            </a>

            <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                {{ $method === 'PUT' ? 'Update Service' : 'Create Service' }}
            </button>

        </div>

    </div>

</form>
