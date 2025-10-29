<?php

namespace App\Http\Controllers;

use App\Models\Payslip;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayslipController extends Controller
{
    public function index()
    {
        $payslips = Payslip::with('staff')->orderByDesc('created_at')->paginate(20);
        return view('payslips.index', compact('payslips'));
    }

    public function create(Request $request)
    {
        $staff = null;
        if ($request->filled('staff_id')) {
            $staff = Staff::find($request->input('staff_id'));
        }
        $staffList = Staff::orderBy('name')->get();
        return view('payslips.create', compact('staff', 'staffList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'base_salary' => 'nullable|numeric|min:0',
            'hours_worked' => 'nullable|numeric|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'commission_amount' => 'nullable|numeric|min:0',
            'bonuses' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $baseSalary = (float)($validated['base_salary'] ?? 0);
        $hoursWorked = (float)($validated['hours_worked'] ?? 0);
        $hourlyRate = (float)($validated['hourly_rate'] ?? 0);
        $commission = (float)($validated['commission_amount'] ?? 0);
        $bonuses = (float)($validated['bonuses'] ?? 0);
        $deductions = (float)($validated['deductions'] ?? 0);

        $calculatedHourlyPay = $hoursWorked * $hourlyRate;
        $netPay = $baseSalary + $calculatedHourlyPay + $commission + $bonuses - $deductions;

        $payslip = Payslip::create([
            ...$validated,
            'net_pay' => $netPay,
            'generated_by' => Auth::id(),
        ]);

        return redirect()->route('payslips.show', $payslip)->with('success', 'Payslip generated successfully');
    }

    public function show(Payslip $payslip)
    {
        $payslip->load('staff');
        return view('payslips.show', compact('payslip'));
    }
}


