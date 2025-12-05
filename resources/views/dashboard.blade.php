<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard</title>
    </head>
    <body style="font-family: Inter, Arial, Helvetica, sans-serif; padding: 2rem; background:#f7f8fa; color:#111;">
        <h1>Dashboard — Funcionários</h1>
        <p>Bem-vindo, {{ Auth::user()?->name ?? 'Usuário' }}!</p>

        @if(session('success'))
            <div style="background:#e6ffed;border:1px solid #b5f0c6;padding:8px;margin:8px 0;">{{ session('success') }}</div>
        @endif

        <div style="display:flex;gap:12px;align-items:center;margin-bottom:1rem;">
            <a href="{{ route('employees.create') }}" style="background:#0f1724;color:white;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:600;">+ Cadastrar funcionário</a>

            <form method="POST" action="{{ route('logout') }}" style="margin-left:auto;">
                @csrf
                <button type="submit" style="background:transparent;border:0;color:#555;cursor:pointer;padding:8px;">Sair</button>
            </form>
        </div>

            <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                <div style="flex:1;max-width:540px;display:flex;align-items:center;gap:8px;background:white;padding:8px;border-radius:8px;border:1px solid #e7e7e7;">
                    <input id="employeeSearch" type="text" placeholder="Pesquisar por nome, email ou cargo..." style="border:0;outline:none;flex:1;font-size:14px;padding:6px;">
                    <div style="font-size:13px;color:#999">{{ $employees->count() }} total</div>
                </div>
            </div>

            @if(isset($employees) && $employees->count())
                <div id="employeeGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px;">
                    @foreach($employees as $employee)
                        <article class="employee-card" style="background:white;border-radius:10px;padding:14px;border:1px solid #ececec;display:flex;flex-direction:column;gap:10px;min-height:120px;">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:64px;height:64px;border-radius:8px;overflow:hidden;background:#f4f4f4;border:1px solid #eee;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                                    @if($employee->photo_path)
                                        <img src="{{ asset('storage/'.$employee->photo_path) }}" alt="Foto {{ $employee->name }}" style="width:64px;height:64px;object-fit:cover;display:block;">
                                    @else
                                        <div style="color:#bbb;font-size:18px;font-weight:700">—</div>
                                    @endif
                                </div>

                                <div style="flex:1;min-width:0;">
                                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                                        <div style="min-width:0;">
                                            <div style="font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $employee->name }}</div>
                                            <div style="font-size:13px;color:#666;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $employee->position ?? '-' }}</div>
                                            <div style="font-size:12px;color:#999;overflow:hidden;text-overflow:ellipsis">{{ $employee->email }}</div>
                                        </div>
                                        <div style="text-align:right;color:#bbb;font-size:12px">ID #{{ $employee->id }}</div>
                                    </div>
                                </div>
                            </div>

                                <div style="display:flex;gap:8px;align-items:center;justify-content:space-between;margin-top:auto">
                                <div style="display:flex;gap:8px;">
                                    <a href="{{ route('employees.preview', $employee->id) }}" style="padding:8px 11px;border-radius:8px;border:1px solid #e6e6e6;color:#333;text-decoration:none;font-size:13px;">Preview</a>
                                    <a href="{{ route('employees.printable', $employee->id) }}" target="_blank" style="padding:8px 11px;border-radius:8px;background:#0f1724;color:white;text-decoration:none;font-size:13px;">Print</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <script>
                    (function(){
                        const input = document.getElementById('employeeSearch');
                        const grid = document.getElementById('employeeGrid');
                        const totalEl = input?.nextElementSibling;

                        function refreshCount(visible){
                            if(!totalEl) return;
                            totalEl.textContent = visible + ' / ' + (grid ? grid.querySelectorAll('.employee-card').length : 0) + ' mostrados';
                        }

                        function filterCards(q){
                            if (!grid) return;
                            const cards = grid.querySelectorAll('.employee-card');
                            q = (q||'').toLowerCase().trim();
                            let visible = 0;
                            cards.forEach(card => {
                                const txt = (card.innerText || '').toLowerCase();
                                const show = q === '' || txt.indexOf(q) !== -1;
                                card.style.display = show ? '' : 'none';
                                if(show) visible++;
                            });
                            refreshCount(visible);
                        }

                        input?.addEventListener('input', function(e){ filterCards(e.target.value); });
                        // set initial count
                        document.addEventListener('DOMContentLoaded', function(){ filterCards(input?.value || ''); });
                    })();
                </script>
        @else
            <p>Nenhum funcionário cadastrado ainda. Use o botão "Cadastrar funcionário" para começar.</p>
        @endif
    </body>
</html>
