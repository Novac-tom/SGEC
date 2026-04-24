<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
        color: #1f2937;
        margin: 40px;
    }
    .header {
        text-align: center;
        margin-bottom: 30px;
        border-bottom: 3px solid #1a3a6b;
        padding-bottom: 20px;
    }
    .header h1 {
        font-size: 16px;
        color: #1a3a6b;
        margin: 0 0 4px;
        text-transform: uppercase;
    }
    .header h2 {
        font-size: 13px;
        color: #6b7280;
        margin: 0;
        font-weight: normal;
    }
    .title {
        text-align: center;
        font-size: 15px;
        font-weight: bold;
        color: #1a3a6b;
        text-transform: uppercase;
        margin: 30px 0;
        padding: 12px;
        border: 2px solid #1a3a6b;
        border-radius: 6px;
    }
    .numero {
        text-align: center;
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 30px;
    }
    .section {
        margin-bottom: 20px;
    }
    .section-title {
        font-size: 12px;
        font-weight: bold;
        color: #fff;
        background: #1a3a6b;
        padding: 6px 12px;
        margin-bottom: 10px;
        border-radius: 4px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    table td {
        padding: 8px 12px;
        border: 1px solid #e5e7eb;
        font-size: 12px;
    }
    table td:first-child {
        background: #f8fafc;
        font-weight: bold;
        color: #374151;
        width: 35%;
    }
    .statut {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: bold;
        background: #dcfce7;
        color: #166534;
    }
    .footer {
        margin-top: 50px;
        display: flex;
        justify-content: space-between;
    }
    .signature-box {
        text-align: center;
        width: 45%;
    }
    .signature-box .label {
        font-size: 11px;
        color: #6b7280;
        margin-bottom: 60px;
    }
    .signature-box .name {
        font-size: 12px;
        font-weight: bold;
        border-top: 1px solid #374151;
        padding-top: 6px;
    }
    .watermark {
        text-align: center;
        margin-top: 40px;
        font-size: 10px;
        color: #9ca3af;
        border-top: 1px solid #e5e7eb;
        padding-top: 10px;
    }
</style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('img/telechargement.png') }}" style="width: 100px; margin-bottom: 10px;" alt="Logo">
    <h1>République du Bénin</h1>
    <h2>Préfecture du Département du Zou — Préfecture d'Abomey</h2>
    <h2>Système de Gestion des Courriers</h2>
</div>

<div class="title">Accusé de Réception</div>
<div class="numero">Référence : {{ $courrier->numero_auto }}</div>

<div class="section">
    <div class="section-title">Informations du courrier</div>
    <table>
        <tr>
            <td>Numéro d'enregistrement</td>
            <td><strong>{{ $courrier->numero_auto }}</strong></td>
        </tr>
        <tr>
            <td>Date de réception</td>
            <td>{{ $courrier->date_reception->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td>Expéditeur</td>
            <td>{{ $courrier->expediteur }}</td>
        </tr>
        <tr>
            <td>Provenance</td>
            <td>{{ $courrier->provenance ?? '—' }}</td>
        </tr>
        <tr>
            <td>Objet</td>
            <td>{{ $courrier->objet }}</td>
        </tr>
        <tr>
            <td>Type</td>
            <td>{{ ucfirst($courrier->type) }}</td>
        </tr>
        <tr>
            <td>Statut actuel</td>
            <td><span class="statut">{{ $courrier->statut_label }}</span></td>
        </tr>
        <tr>
            <td>Enregistré par</td>
            <td>{{ $courrier->createdBy->nom_complet }}</td>
        </tr>
        <tr>
            <td>Date d'enregistrement</td>
            <td>{{ $courrier->created_at->format('d/m/Y à H:i') }}</td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Attestation</div>
    <p style="line-height:1.8;padding:10px;">
        La Préfecture d'Abomey atteste avoir bien reçu le courrier référencé
        <strong>{{ $courrier->numero_auto }}</strong>, en provenance de
        <strong>{{ $courrier->expediteur }}</strong>, portant sur :
        <em>{{ $courrier->objet }}</em>.
        Ce courrier a été enregistré dans notre système le
        <strong>{{ $courrier->created_at->format('d/m/Y à H:i') }}</strong>.
    </p>
</div>

<div class="footer">
    <div class="signature-box">
        <div class="label">L'Expéditeur</div>
        <div class="name">{{ $courrier->expediteur }}</div>
    </div>
    <div class="signature-box">
        <div class="label">Le Préfet d'Abomey</div>
        <div class="name">Signature et cachet</div>
    </div>
</div>

<div class="watermark">
    Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }}
    — Préfecture d'Abomey — Système de Gestion des Courriers
</div>

</body>
</html>