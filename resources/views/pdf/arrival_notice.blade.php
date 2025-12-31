<!DOCTYPE html>
<html>
<head>
    <title>Arrival Notice - {{ $arrival->ship_name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; text-transform: uppercase; }
        .header p { margin: 5px 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        .no-border { border: none !important; }
        .signature { margin-top: 50px; width: 100%; }
        .signature td { border: none; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Notice of Arrival</h1>
        <p>Sistem Informasi Pelabuhan (Skripsi MVP)</p>
        <p>Dokumen ini diterbitkan secara otomatis oleh sistem.</p>
    </div>

    <p><strong>To: Port Authority / Harbor Master</strong></p>
    <p>We hereby submit the Notice of Arrival with the following details:</p>

    <table>
        <tr>
            <th width="30%">Ship Name</th>
            <td>{{ $arrival->ship_name }}</td>
        </tr>
        <tr>
            <th>Call Sign</th>
            <td>{{ $arrival->call_sign }}</td>
        </tr>
        <tr>
            <th>Flag / Nationality</th>
            <td>{{ $arrival->flag }}</td>
        </tr>
        <tr>
            <th>Gross Tonnage (GT)</th>
            <td>{{ $arrival->grt }} GT</td>
        </tr>
        <tr>
            <th>Last Port of Call</th>
            <td>{{ $arrival->origin_port }}</td>
        </tr>
        <tr>
            <th>Destination Port</th>
            <td>{{ $arrival->destination_port }}</td>
        </tr>
        <tr>
            <th>Estimated Time of Arrival (ETA)</th>
            <td>{{ \Carbon\Carbon::parse($arrival->eta)->format('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Status Verification</th>
            <td style="font-weight: bold; color: green; text-transform: uppercase;">
                {{ $arrival->status }}
            </td>
        </tr>
    </table>

    <table class="signature no-border">
        <tr class="no-border">
            <td width="50%">
                <p>Submitted by (Agent):</p>
                <br><br><br>
                <p><u>{{ $arrival->user->name }}</u></p>
            </td>
            <td width="50%">
                <p>Approved by (Port Authority):</p>
                <br><br><br>
                <p><u>Administrator</u></p>
                <p>Date: {{ now()->format('d M Y') }}</p>
            </td>
        </tr>
    </table>

</body>
</html>