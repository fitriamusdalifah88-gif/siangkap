<!DOCTYPE html>
<html>
<head>
    <title>Port Clearance Out - {{ $arrival->ship_name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid black; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 22px; text-transform: uppercase; }
        .header p { margin: 5px 0; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        .no-border, .no-border td { border: none !important; }
        
        .section-title { background-color: #eee; font-weight: bold; }
        .signature { margin-top: 50px; width: 100%; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Port Clearance Certificate</h1>
        <p>Republic of Indonesia - Ministry of Transportation</p>
        <p>No: OUT/{{ date('Y') }}/{{ $arrival->id }}/{{ rand(1000,9999) }}</p>
    </div>

    <p>This is to certify that the undermentioned ship has entered, cleared, and is now granted permission to depart.</p>

    <table>
        <tr class="section-title"><td colspan="2">I. SHIP PARTICULARS</td></tr>
        <tr>
            <td width="40%">Name of Ship</td>
            <td>{{ $arrival->ship_name }}</td>
        </tr>
        <tr>
            <td>Call Sign / Flag</td>
            <td>{{ $arrival->call_sign }} / {{ $arrival->flag }}</td>
        </tr>
        <tr>
            <td>Gross Tonnage</td>
            <td>{{ number_format($arrival->grt) }} GT</td>
        </tr>
        <tr>
            <td>Master / Captain</td>
            <td>_______________________</td>
        </tr>
        <tr>
            <td>Next Port of Call</td>
            <td>_______________________</td>
        </tr>
    </table>

    <table>
        <tr class="section-title"><td colspan="2">II. PORT ACTIVITY SUMMARY</td></tr>
        <tr>
            <td width="40%">Arrival Time (ATA)</td>
            <td>
                {{-- Ambil waktu aktivitas pertama atau ETA --}}
                @php 
                    $firstActivity = $arrival->activities->sortBy('start_time')->first();
                @endphp
                {{ $firstActivity ? \Carbon\Carbon::parse($firstActivity->start_time)->format('d F Y, H:i') : 'No Record' }}
            </td>
        </tr>
        <tr>
            <td>Departure Time (ATD)</td>
            <td>{{ now()->format('d F Y, H:i') }} (Time of Issuance)</td>
        </tr>
        <tr>
            <td>Total Activities Recorded</td>
            <td>{{ $arrival->activities->count() }} activities</td>
        </tr>
    </table>

    <p>The Master of the ship has complied with all regulations and paid all necessary dues.</p>

    <table class="no-border signature">
        <tr>
            <td width="50%">
            </td>
            <td width="50%">
                <p>Issued at: {{ $arrival->destination_port }}</p>
                <p>Date: {{ now()->format('d F Y') }}</p>
                <br><br><br><br>
                <p><strong><u>Harbour Master</u></strong></p>
                <p>Port Authority Officer</p>
            </td>
        </tr>
    </table>

</body>
</html>