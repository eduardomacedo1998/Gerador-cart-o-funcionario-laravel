<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// optional QR facade -- will be used only if package installed

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // show a list of employees for the dashboard
        $employees = Employee::orderBy('name')->get();
        return view('dashboard', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email',
            'position' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:5120', // max 5MB
        ]);

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('employees', 'public');
        }

        $employee = Employee::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'position' => $data['position'] ?? null,
            'photo_path' => $photoPath,
        ]);

        // generate QR code (vCard) and save to storage/public/qrcodes
        try {
            // 1) Preferred: SimpleSoftwareIO wrapper (PNG) if available
            if (class_exists('\\SimpleSoftwareIO\\QrCode\\Facades\\QrCode')) {
                $vcard = "BEGIN:VCARD\nVERSION:3.0\nFN:{$employee->name}\nEMAIL:{$employee->email}\n";
                if ($employee->position) {
                    $vcard .= "TITLE:{$employee->position}\n";
                }
                $vcard .= "END:VCARD";

                // call facade dynamically to avoid static analysis error when package is not installed
                $qrClass = '\\SimpleSoftwareIO\\QrCode\\Facades\\QrCode';
                $pngBuilder = forward_static_call([$qrClass, 'format'], 'png');
                $png = $pngBuilder->size(240)->generate($vcard);
                $filename = 'qrcodes/employee_' . $employee->id . '.png';
                Storage::disk('public')->put($filename, $png);
                $employee->qr_code = $filename;
                $employee->save();
            } elseif (class_exists('\\BaconQrCode\\Writer')) {
                // 2) Fallback: use BaconQrCode to generate an SVG (doesn't require ext-gd)
                $vcard = "BEGIN:VCARD\nVERSION:3.0\nFN:{$employee->name}\nEMAIL:{$employee->email}\n";
                if ($employee->position) {
                    $vcard .= "TITLE:{$employee->position}\n";
                }
                $vcard .= "END:VCARD";

                $rendererClass = '\\BaconQrCode\\Renderer\\ImageRenderer';
                $styleClass = '\\BaconQrCode\\Renderer\\RendererStyle\\RendererStyle';
                $svgBackendClass = '\\BaconQrCode\\Renderer\\Image\\SvgImageBackEnd';
                $writerClass = '\\BaconQrCode\\Writer';

                // Dynamic instantiation to keep static analyzers happy when package is absent
                $renderer = new $rendererClass(new $styleClass(240), new $svgBackendClass());
                $writer = new $writerClass($renderer);

                // prefer writeString; if not present, write to tmp file then read
                if (method_exists($writer, 'writeString')) {
                    $svg = $writer->writeString($vcard);
                } else {
                    $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'employee_qr_' . $employee->id . '.svg';
                    $writer->writeFile($vcard, $tmp);
                    $svg = @file_get_contents($tmp) ?: '';
                    @unlink($tmp);
                }

                if (! empty($svg)) {
                    $filename = 'qrcodes/employee_' . $employee->id . '.svg';
                    Storage::disk('public')->put($filename, $svg);
                    $employee->qr_code = $filename;
                    $employee->save();
                }

            } else {
                // no supported QR library present — skip generation for now
            }
        } catch (\Throwable $e) {
            // do not block employee registration if QR generation fails
            logger()->error('QR generation failed: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('success', 'Funcionário cadastrado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        // show a preview for the employee badge
        return view('employees.preview', compact('employee'));
    }

    /**
     * Render a print-ready layout for the employee badge.
     */
    public function printable(Employee $employee)
    {
        return view('employees.printable', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        //
    }
}
