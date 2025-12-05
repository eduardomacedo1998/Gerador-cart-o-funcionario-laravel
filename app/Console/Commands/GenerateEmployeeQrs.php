<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;

class GenerateEmployeeQrs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employees:generate-qrs {--force : Regenerate QRs even if already present}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate QR PNG files for employees (uses simplesoftwareio/simple-qrcode if installed)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting QR generation for employees...');

        // Ensure we have at least one supported QR generator available
        if (! class_exists('\\SimpleSoftwareIO\\QrCode\\Facades\\QrCode') && ! class_exists('\\BaconQrCode\\Writer')) {
            $this->warn('No supported QR library available. Install one of:');
            $this->line('  composer require simplesoftwareio/simple-qrcode');
            $this->line('  or composer require bacon/bacon-qr-code');
            return 1;
        }

        $employees = Employee::orderBy('id')->get();
        if ($employees->isEmpty()) {
            $this->info('No employees found.');
            return 0;
        }

        $count = 0;
        foreach ($employees as $employee) {
            if ($employee->qr_code && ! $this->option('force')) {
                $this->line("[skip] #{$employee->id} {$employee->name} — already has QR (use --force to regenerate)");
                continue;
            }

            $vcard = "BEGIN:VCARD\nVERSION:3.0\nFN:{$employee->name}\nEMAIL:{$employee->email}\n";
            if ($employee->position) {
                $vcard .= "TITLE:{$employee->position}\n";
            }
            $vcard .= "END:VCARD";

            try {
                if (class_exists('\\SimpleSoftwareIO\\QrCode\\Facades\\QrCode')) {
                    // simple-qrcode (PNG)
                    $qrClass = '\\SimpleSoftwareIO\\QrCode\\Facades\\QrCode';
                    $pngBuilder = forward_static_call([$qrClass, 'format'], 'png');
                    $png = $pngBuilder->size(240)->generate($vcard);
                    $filename = 'qrcodes/employee_' . $employee->id . '.png';
                    Storage::disk('public')->put($filename, $png);
                    $employee->qr_code = $filename;
                    $employee->save();
                    $this->line("[ok]   #{$employee->id} {$employee->name} -> {$filename}");
                    $count++;
                } elseif (class_exists('\\BaconQrCode\\Writer')) {
                    // BaconQrCode fallback -> generate SVG
                    $rendererClass = '\\BaconQrCode\\Renderer\\ImageRenderer';
                    $styleClass = '\\BaconQrCode\\Renderer\\RendererStyle\\RendererStyle';
                    $svgBackendClass = '\\BaconQrCode\\Renderer\\Image\\SvgImageBackEnd';
                    $writerClass = '\\BaconQrCode\\Writer';

                    $renderer = new $rendererClass(new $styleClass(240), new $svgBackendClass());
                    $writer = new $writerClass($renderer);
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
                        $this->line("[ok]   #{$employee->id} {$employee->name} -> {$filename}");
                        $count++;
                    } else {
                        $this->error("[error] #{$employee->id} {$employee->name} : empty svg result");
                    }
                } else {
                    $this->line("[skip] #{$employee->id} {$employee->name} — no QR package installed");
                    continue;
                }
            } catch (\Throwable $e) {
                $this->error("[error] #{$employee->id} {$employee->name} : " . $e->getMessage());
            }
        }

        $this->info("Finished — generated {$count} QR(s).");
        return 0;
    }
}
