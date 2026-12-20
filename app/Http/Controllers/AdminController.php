<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class AdminController extends Controller
{
    // Display all employee accounts
    public function index(): View
    {
        $employees = User::where('role', 'staff')
            ->with('branches')
            ->latest()
            ->paginate(10);

        return view('admin.employees.index', compact('employees'));
    }

    // Show create employee form
    public function create(): View
    {
        $branches = Branch::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.employees.create', compact('branches'));
    }

    // Store new employee account
    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {

            $employee = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'contact_number' => $validated['contact_number'],
                'role' => 'staff',
            ]);

            // Assign selected branches
            $employee->branches()->sync($validated['branch_ids']);
        });

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee account created successfully!');
    }


    public function edit(User $employee)
    {
        // Get all available branches
        $branches = Branch::orderBy('name')->get();

        // Get the employee's currently assigned branch IDs
        $assignedBranches = $employee->branches->pluck('id')->toArray();

        return view('admin.employees.edit', compact(
            'employee',
            'branches',
            'assignedBranches'
        ));
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($employee->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'contact_number' => [
                'nullable',
                'string',
                'max:20',
            ],

            'branch_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'branch_ids.*' => [
                'required',
                'exists:branches,id',
                'distinct',
            ],
        ]);

        DB::transaction(function () use ($validated, $employee) {

            $employee->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            // Only update password if a new password was provided
            if (!empty($validated['password'])) {
                $employee->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            // Update assigned branches
            $employee->branches()->sync($validated['branch_ids']);
        });

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee account updated successfully!');
    }


    // View individual employee
    public function show(User $employee): View
    {
        abort_unless($employee->role === 'staff', 404);

        $employee->load('branches');

        return view('admin.employees.show', compact('employee'));
    }
}
