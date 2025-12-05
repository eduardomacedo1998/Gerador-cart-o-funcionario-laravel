<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Cadastrar Funcionário</title>
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif; padding: 2rem;">
        <h1>Cadastrar Funcionário</h1>

        @if ($errors->any())
            <div style="background:#fff0f0;border:1px solid #f2c6c6;padding:8px;margin-bottom:8px;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" style="max-width:560px;">
            @csrf

            <div style="margin-bottom:0.75rem;">
                <label>Nome</label>
                <input name="name" value="{{ old('name') }}" required style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;" />
            </div>

            <div style="margin-bottom:0.75rem;">
                <label>Email</label>
                <input name="email" value="{{ old('email') }}" type="email" required style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;" />
            </div>

            <div style="margin-bottom:0.75rem;">
                <label>Cargo</label>
                <input name="position" value="{{ old('position') }}" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;" />
            </div>

            <div style="margin-bottom:0.75rem;">
                <label>Foto (opcional)</label>
                <input name="photo" type="file" accept="image/*" style="display:block;margin-top:6px;" />
            </div>

            <div style="display:flex;gap:8px;">
                <button type="submit" style="background:#1b1b18;color:#fff;padding:8px 12px;border-radius:4px;border:0;">Salvar</button>
                <a href="{{ route('dashboard') }}" style="padding:8px 12px;border-radius:4px;border:1px solid #ddd;text-decoration:none;">Voltar</a>
            </div>
        </form>
    </body>
</html>
