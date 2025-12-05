<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Printable badge - {{ $employee->name }}</title>
        <style>
            /* Printable CR80 card — 85.6 × 53.98 mm */
            @page { size: 85.6mm 53.98mm; margin: 0; }
            html, body { margin: 0; height: 100%; }
            body { font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale; background:#f0f2f5; display:flex; align-items:center; justify-content:center; padding:4px; }

            .card-wrap { width:85.6mm; height:53.98mm; box-sizing:border-box; }

            .badge {
                width:100%; height:100%; display:flex; box-sizing:border-box; padding:4mm; border-radius:3mm; background:#ffffff; border:1px solid rgba(0,0,0,0.08); box-shadow:0 4px 12px rgba(0,0,0,0.06); overflow:hidden; position:relative; flex-direction:row; gap:4mm;
            }

            /* Left section: photo + name + info (takes ~60% of width) */
            .left-section { display:flex; flex-direction:column; gap:2mm; flex:1.2; min-width:0; }

            .photo { width:20mm; height:20mm; border-radius:2.2mm; overflow:hidden; background:#f0f0f0; border:0.5mm solid #e0e0e0; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
            .photo img { width:100%; height:100%; object-fit:cover; display:block; }
            .photo-fallback { font-weight:700; color:#bbb; font-size:10px; }

            .info { display:flex; flex-direction:column; gap:0.8mm; min-width:0; }

            .name { font-size:5.5mm; font-weight:900; color:#0b1220; line-height:1.1; display:-webkit-box; -webkit-line-clamp:2; line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }

            .position { font-size:3.2mm; color:#475569; font-weight:600; }

            .meta-row { display:flex; gap:3mm; align-items:center; margin-top:0.5mm; font-size:2.5mm; }
            .idline { color:#0b1220; font-weight:700; background:#f0f3ff; padding:2px 6px; border-radius:3px; }
            .email { color:#6b7280; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

            /* Right section: QR code (takes ~40% of width) */
            .right-section { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:2mm; flex:1; }

            .qr { width:19mm; height:19mm; background:#fff; display:flex; align-items:center; justify-content:center; border-radius:1.5mm; border:1px solid #e0e0e0; padding:0.8mm; }
            .qr img { width:100%; height:100%; object-fit:contain; display:block; }
            .qr-label { font-size:2.2mm; color:#6b7280; text-align:center; font-weight:500; }

            /* Print-specific rules */
            @media print {
                body { background: transparent; padding: 0; }
                .badge { box-shadow:none; border:none; border-radius:0; }
                img { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            }
        </style>
    </head>
    <body>
        <div class="card-wrap">
            <div class="badge">
                <!-- Left section: Photo + Name + Info -->
                <div class="left-section">
                    <div class="photo">
                        @if($employee->photo_path)
                            <img src="{{ asset('storage/'.$employee->photo_path) }}" alt="Foto" />
                        @else
                            <div class="photo-fallback">{{ strtoupper(substr($employee->name,0,1)) }}</div>
                        @endif
                    </div>

                    <div class="info">
                        <div class="name">{{ $employee->name }}</div>
                        <div class="position">{{ $employee->position ?? '-' }}</div>
                        <div class="meta-row">
                            <div class="idline">ID #{{ $employee->id }}</div>
                            <div class="email">{{ $employee->email }}</div>
                        </div>
                    </div>
                </div>

                <!-- Right section: QR Code -->
                <div class="right-section">
                    <div class="qr">
                        @if($employee->qr_code)
                            <img src="{{ asset('storage/'.$employee->qr_code) }}" alt="QR Code" />
                        @else
                            <div style="color:#ccc;font-size:2mm;text-align:center;">QR<br/>Code</div>
                        @endif
                    </div>
                    <div class="qr-label">{{ date('Y-m-d') }}</div>
                </div>
            </div>
        </div>

    </body>
</html>
