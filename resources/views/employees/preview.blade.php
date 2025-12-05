<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Preview - {{ $employee->name }}</title>
        <style>
            :root{--card-w:440px;--card-h:260px;--accent:#0f1724;--muted:#6b7280}
            body{font-family:Inter, system-ui, Arial, Helvetica, sans-serif;padding:20px;background:#f7f9fb}
            .badge{width:var(--card-w);height:var(--card-h);border-radius:10px;background:#fff;box-shadow:0 12px 36px rgba(2,6,23,0.12);display:flex;overflow:hidden;border:1px solid rgba(2,6,23,0.06);align-items:stretch}

            /* Left section (photo + details) */
            .left-section{flex:1.4;padding:18px 18px 16px 18px;display:flex;flex-direction:row;gap:14px;align-items:flex-start}
            .company{font-size:11px;color:var(--muted);letter-spacing:0.08em}
            .photo-wrap{width:84px;height:84px;background:#f4f4f4;border-radius:8px;display:flex;align-items:center;justify-content:center;overflow:hidden;border:1px solid #eee}
            .photo-wrap img{width:100%;height:100%;object-fit:cover}
            .no-photo{color:#bbb;font-size:12px}
            .info{display:flex;flex-direction:column;gap:4px;min-width:0}
            .name{font-weight:800;font-size:20px;color:#0b1220;line-height:1.04;display:-webkit-box;-webkit-line-clamp:2;line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
            .position{font-size:13px;color:var(--muted);font-weight:600}
            .meta{font-size:11px;color:#6b7280;margin-top:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
            .footer-note{font-size:11px;color:#9aa3b2;margin-top:auto}

            /* Right section (QR and labels) */
            .right-section{width:150px;background:linear-gradient(180deg,var(--accent),#0b1220);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:12px;color:white}
            .qr-box{width:104px;height:104px;background:white;padding:6px;border-radius:8px;display:flex;align-items:center;justify-content:center}
            .qr-box img{width:100%;height:100%;object-fit:contain}
            .qr-missing{font-size:11px;color:#ffffffb0}
            .side-info{margin-top:10px;text-align:center}
            .company-large{font-size:18px;font-weight:800;letter-spacing:0.06em}
            .role{font-size:12px;opacity:0.95}

            /* print sizing */
            @media print{
                body{padding:0}
                .badge{box-shadow:none;border:0;border-radius:0}
            }

            /* small screen fallback */
            @media (max-width:480px){
                :root{--card-w:95%;--card-h:auto}
                .badge{flex-direction:column;height:auto;padding:12px}
                .right-section{width:100%;flex-direction:row;justify-content:space-between;padding:10px}
            }
        </style>
    </head>
    <body>
        <a href="{{ route('dashboard') }}">← Voltar</a>
        <h2>Preview do crachá</h2>

        <!-- CR80 size: 85.6mm × 53.98mm (approx in px for screen) -->
        <div class="badge" role="region" aria-label="Crachá do funcionário">
            <div class="left-section">
                <div style="display:flex;flex-direction:column;gap:6px;align-items:center">
                    <div class="company">{{ config('app.name', 'Empresa') }}</div>
                    <div class="photo-wrap">
                        @if($employee->photo_path)
                            <img src="{{ asset('storage/'.$employee->photo_path) }}" alt="Foto de {{ $employee->name }}" />
                        @else
                            <div class="no-photo">Sem foto</div>
                        @endif
                    </div>
                </div>

                <div class="info">
                    <div class="name">{{ $employee->name }}</div>
                    <div class="position">{{ $employee->position ?? '-' }}</div>
                    <div class="meta">{{ $employee->email }}</div>
                    <div style="margin-top:auto; font-size:11px;color:#9aa3b2">ID: {{ $employee->id }}</div>
                </div>
            </div>

            <div class="right-section">
                <div class="qr-box">
                    @if($employee->qr_code)
                        <img src="{{ asset('storage/'.$employee->qr_code) }}" alt="QR code" />
                    @else
                        <div class="qr-missing">QR não gerado</div>
                    @endif
                </div>

                <div class="side-info">
                    <div class="company-large">{{ config('app.name', 'Empresa') }}</div>
                    <div class="role">ID Card</div>
                </div>
            </div>
        </div>

        <div style="margin-top:12px;">
            <a href="{{ route('dashboard') }}">← Voltar</a>
            <button onclick="window.print();" style="margin-left:12px;padding:6px 10px;border-radius:6px;border:0;background:#1b1b18;color:#fff;">Imprimir</button>
        </div>

    </body>
</html>
