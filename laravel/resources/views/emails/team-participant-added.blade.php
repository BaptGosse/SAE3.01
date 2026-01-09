<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouté à une équipe</title>
    <style>
        /* Email clients (Gmail, Outlook) often strip external CSS.
           Styles are defined internally to ensure consistent rendering.
        */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #44843c;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
        }
        .button {
            display: inline-block;
            background-color: #44843c;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #6b7280;
            font-size: 14px;
        }
        .info-box {
            background-color: white;
            border-left: 4px solid #44843c;
            padding: 15px;
            margin: 20px 0;
        }
        .warning-box {
            background-color: #FBC02D;
            border-left: 4px solid #FBC02D;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Vous avez rejoint une équipe !</h1>
    </div>

    <div class="content">
        <p>Bonjour {{ $participantName }},</p>

        <p>Bonne nouvelle ! <strong>{{ $captainName }}</strong> vous a ajouté à son équipe pour participer à une course d'orientation.</p>

        <div class="info-box">
            <p style="margin: 5px 0;"><strong>Équipe :</strong> {{ $teamName }}</p>
            <p style="margin: 5px 0;"><strong>Raid :</strong> {{ $raidName }}</p>
            <p style="margin: 5px 0;"><strong>Course :</strong> {{ $raceName }}</p>
            <p style="margin: 5px 0;"><strong>Date :</strong> {{ $raceDate }}</p>
        </div>

        @if($needsPps)
            <div class="warning-box">
                <p style="margin: 5px 0; font-weight: bold; color: #FBC02D;">⚠️ Action requise : Certificat médical manquant</p>
                <p style="margin: 10px 0; color: #FBC02D;">
                    Vous n'avez pas de licence et votre numéro PPS (certificat médical) n'est pas enregistré.
                    Vous devez l'ajouter avant de pouvoir participer à la course.
                </p>
                <p style="margin: 5px 0; color: #FBC02D;">
                    Format du PPS : <strong>PABC123EFG4</strong> (P + 3 lettres + 3 chiffres + 3 lettres + 1 chiffre)
                </p>
            </div>
        @endif

        <p>Vous pouvez maintenant consulter les détails de votre équipe et gérer votre profil :</p>

        <div style="text-align: center;">
            <a href="{{ $teamsUrl }}" class="button">Voir mes équipes</a>
        </div>

        @if($needsPps)
            <p><strong>N'oubliez pas d'ajouter votre numéro PPS dans la section "Mon certificat médical (PPS)" sur la page "Mes équipes".</strong></p>
        @endif

        <p>Si vous avez des questions, n'hésitez pas à contacter {{ $captainName }}, le capitaine de l'équipe.</p>

        <p>À bientôt sur les pistes !</p>
    </div>

    <div class="footer">
        <p>Cet email a été envoyé automatiquement. Merci de ne pas y répondre.</p>
    </div>
</body>
</html>