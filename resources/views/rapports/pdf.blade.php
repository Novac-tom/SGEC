<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Registre d'Arrivée des Courriers</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #000;
        }
        .header-container {
            width: 100%;
            margin-bottom: 20px;
        }
        .header-left {
            width: 50%;
            float: left;
            text-align: center;
        }
        .header-right {
            width: 50%;
            float: right;
            text-align: center;
        }
        .clear {
            clear: both;
        }
        .motto {
            font-size: 9px;
            font-style: italic;
            font-weight: bold;
            margin-top: 5px;
        }
        .logo {
            width: 100px;
            margin: 5px auto;
        }
        .title-block {
            text-align: center;
            margin: 30px 0 20px;
            border: 2px solid #000;
            padding: 10px;
            background-color: #f3f4f6;
        }
        .title-block h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .title-block p {
            margin: 5px 0 0;
            font-size: 12px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }
        th {
            background-color: #e5e7eb;
            font-weight: bold;
            text-align: center;
            font-size: 9px;
            text-transform: uppercase;
        }
        .col-num { width: 8%; }
        .col-date { width: 10%; }
        .col-exp { width: 15%; }
        .col-ref { width: 12%; }
        .col-obj { width: 30%; }
        .col-dest { width: 15%; }
        .col-obs { width: 10%; }

        .footer {
            margin-top: 20px;
            font-size: 8px;
            text-align: right;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
        .page-number:before {
            content: "Page " counter(page);
        }
    </style>
</head>
<body>

    <div class="header-container">
        <div class="header-left">
            <div style="font-weight: bold; text-transform: uppercase;">
                République du Bénin<br>
                -----------<br>
                Ministère de la Décentralisation et de la<br>
                Gouvernance Locale<br>
                -----------<br>
                Préfecture d'Abomey
            </div>
        </div>
        <div class="header-right">
            <img src="{{ public_path('img/telechargement.png') }}" class="logo" alt="Logo Préfecture">
            <div class="motto">Fraternité - Justice - Travail</div>
        </div>
        <div class="clear"></div>
    </div>

    <div class="title-block">
        <h1>Registre d'Arrivée des Courriers</h1>
        <p>
            Période : 
            @if($dateDebut && $dateFin)
                du {{ \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}
            @elseif($dateDebut)
                depuis le {{ \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') }}
            @elseif($dateFin)
                jusqu'au {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}
            @else
                Toutes périodes
            @endif
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-num">N° d'Ordre</th>
                <th class="col-date">Date Arrivée</th>
                <th class="col-exp">Origine / Expéditeur</th>
                <th class="col-ref">Réf. Correspondance (N° & Date)</th>
                <th class="col-obj">Objet du Courrier</th>
                <th class="col-dest">Destination / Annotation</th>
                <th class="col-obs">Observations / Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courriers as $c)
            <tr>
                <td style="text-align: center; font-weight: bold;">{{ $c->numero_auto }}</td>
                <td style="text-align: center;">{{ $c->date_reception->format('d/m/Y') }}</td>
                <td>{{ $c->expediteur }}</td>
                <td>
                    {{ $c->num_correspondance ?? $c->num_document ?? '—' }}
                    @if($c->date_correspondance || $c->date_document)
                        <br>du {{ ($c->date_correspondance ?? $c->date_document)->format('d/m/Y') }}
                    @endif
                </td>
                <td>{{ $c->objet }}</td>
                <td>
                    <strong>Service:</strong> {{ $c->service_destinataire ?? '—' }}
                    @if($c->instruction)
                        <br><br><em>{{ $c->instruction }}</em>
                    @endif
                </td>
                <td>
                    <strong>{{ $c->statut_label }}</strong>
                    @if($c->commentaire)
                        <br><small>{{ Str::limit($c->commentaire, 50) }}</small>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 20px;">Aucun courrier enregistré pour cette période.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Document généré le {{ $generatedAt }} par le Système de Gestion de la Préfecture d'Abomey — <span class="page-number"></span>
    </div>

</body>
</html>