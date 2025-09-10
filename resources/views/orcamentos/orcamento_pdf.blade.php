<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orçamento - {{ $orcamento->nome }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            font-size: 12px;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            margin-bottom: 20px;
        }
        .company-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ccc;
        }
        .company-name {
            margin: 0;
            font-size: 28px;
            font-weight: normal;
        }
        .document-title {
            text-align: center;
            font-size: 24px;
            margin: 20px 0;
            font-weight: bold;
        }
        .header-info {
            width: 100%;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }
        .header-info td {
            vertical-align: top;
            padding: 5px 0;
        }
        .header-info .label {
            font-weight: bold;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .items-table th, .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .items-table .text-center {
            text-align: center;
        }
        .items-table .text-right {
            text-align: right;
        }
        .summary {
            width: 45%;
            margin-left: 55%;
            margin-top: 30px;
        }
        .summary-table {
            width: 100%;
        }
        .summary-table td {
            padding: 8px 4px;
        }
        .summary-table .total {
            font-weight: bold;
            font-size: 1.2em;
            border-top: 2px solid #333;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
        .signature-line {
            border-top: 1px solid #333;
            width: 250px;
            margin: 60px auto 0 auto;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-header">
                <h1 class="company-name">{{ $empresa->name }}</h1>
            </div>

            <h2 class="document-title">Orçamento</h2>

            <table class="header-info">
                <tr>
                    <td style="width: 50%;">
                        <p><span class="label">Nº Orçamento:</span> {{ $orcamento->id_orcamento }}</p>
                        <p><span class="label">Nome:</span> {{ $orcamento->nome }}</p>
                    </td>
                    <td style="width: 50%;">
                        <p><span class="label">Data de Emissão:</span> {{ now()->format('d/m/Y') }}</p>
                        <p><span class="label">Data de Validade:</span> {{ $orcamento->data_validade->format('d/m/Y') }}</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p class="label">Cliente:</p>
                        {{ $orcamento->obra->cliente->nome_cliente ?? 'N/A' }}
                    </td>
                    <td>
                        <p class="label">Obra:</p>
                        {{ $orcamento->obra->nome_obra }} <br>
                        {{ $orcamento->obra->endereco_completo }}
                    </td>
                </tr>
            </table>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 45%;">Descrição do Serviço</th>
                    <th class="text-center">Unid.</th>
                    <th class="text-right">Quant.</th>
                    <th class="text-right">Preço Unitário</th>
                    <th class="text-right">Preço Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orcamento->itens as $item)
                <tr>
                    <td>{{ $item->nome }}</td>
                    <td class="text-center">{{ $item->unidade_medida }}</td>
                    <td class="text-right">{{ number_format($item->pivot->quantidade, 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($item->pivot->custo_unitario_congelado, 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($item->custo_total_item, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <table class="summary-table">
                <tr>
                    <td>Custo Direto Total (Subtotal):</td>
                    <td class="text-right">R$ {{ number_format($custoDiretoTotal, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>BDI ({{ number_format($orcamento->percentual_bdi, 2, ',', '.') }}%):</td>
                    <td class="text-right">R$ {{ number_format($valorBDI, 2, ',', '.') }}</td>
                </tr>
                <tr class="total">
                    <td>VALOR TOTAL:</td>
                    <td class="text-right">R$ {{ number_format($precoVendaFinal, 2, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <div class="signature-line">
                {{ $orcamento->obra->cliente->nome_cliente ?? 'Cliente' }}
            </div>
        </div>

    </div>
</body>
</html>

