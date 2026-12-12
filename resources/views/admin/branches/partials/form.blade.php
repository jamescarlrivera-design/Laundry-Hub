
<form action="{{ isset($branch)
        ? route('admin.branches.update', $branch->id)
        : route('admin.branches.store') }}"
      method="POST"
      class="space-y-6">

    @csrf

    @if(isset($branch))
        @method('PUT')
    @endif

    {{-- Branch Information --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-1">
            Branch Information
        </h3>

        <p class="text-sm text-gray-500 mb-6">
            Enter the basic information about this branch.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Branch Name --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Branch Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $branch->name ?? '') }}"
                    placeholder="Enter branch name"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >

                @error('name')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Branch Code --}}
            <div>
                <label for="branch_code" class="block text-sm font-medium text-gray-700 mb-2">
                    Branch Code <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="branch_code"
                    id="branch_code"
                    value="{{ old('branch_code', $branch->branch_code ?? '') }}"
                    placeholder="Example: BR-001"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >

                @error('branch_code')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Address --}}
            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                    Branch Address <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="address"
                    id="address"
                    rows="3"
                    placeholder="Enter complete branch address"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >{{ old('address', $branch->address ?? '') }}</textarea>

                @error('address')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    Phone Number
                </label>

                <input
                    type="text"
                    name="phone"
                    id="phone"
                    value="{{ old('phone', $branch->phone ?? '') }}"
                    placeholder="Enter phone number"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >

                @error('phone')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $branch->email ?? '') }}"
                    placeholder="Enter branch email"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >

                @error('email')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div class="md:col-span-2">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Branch Status <span class="text-red-500">*</span>
                </label>

                <select
                    name="status"
                    id="status"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                    <option value="active"
                        {{ old('status', $branch->status ?? 'active') == 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="inactive"
                        {{ old('status', $branch->status ?? 'active') == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                @error('status')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

    {{-- Form Actions --}}
    <div class="flex justify-end gap-3">

        <a href="{{ route('admin.branches.index') }}"
           class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
            Cancel
        </a>

        <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">

            {{ isset($branch) ? 'Update Branch' : 'Save Branch' }}

        </button>

    </div>

</form>
