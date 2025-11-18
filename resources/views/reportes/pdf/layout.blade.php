<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 10px;
        }
        .title {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 12pt;
            color: #4a5568;
            margin-bottom: 15px;
        }
        .filters {
            margin-bottom: 15px;
            font-size: 9pt;
            color: #4a5568;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th {
            background-color: #f7fafc;
            border: 1px solid #cbd5e0;
            padding: 8px 12px;
            text-align: left;
            font-weight: bold;
            font-size: 9pt;
        }
        td {
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            font-size: 9pt;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 8pt;
            color: #718096;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ config('app.name') }}</div>
        <div class="subtitle">@yield('title')</div>
        <div class="filters">
            @if(isset($fecha_inicio) && isset($fecha_fin))
                <div>Período: {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}</div>
            @endif
            @if(isset($filtros))
                @foreach($filtros as $label => $value)
                    @if($value)
                        <div>{{ $label }}: {{ $value }}</div>
                    @endif
                @endforeach
            @endif
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }} por {{ auth()->user()->name ?? 'Sistema' }}
    </div>
</body>
</html>
