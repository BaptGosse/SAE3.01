<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation à rejoindre une équipe</title>
    
    {{-- 
        Email Styling Note:
        CSS is defined internally within the <style> tag (or inline) because many email clients 
        (like Gmail or Outlook) strip out external stylesheets (<link rel="stylesheet">).
    --}}
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #1976D2; /* Distinct blue color for Invitations */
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
            background-color: #44843C;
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
            border-left: 4px solid #1976D2;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Invitation à une course d'orientation</h1>
    </div>

    <div class="content">
        <p>Bonjour {{ $invitedFirstname }} {{ $invitedName }},</p>

        <p><strong>{{ $captainName }}</strong> vous invite à rejoindre son équipe pour participer à une course d'orientation !</p>

        <div class="info-box">
            <p style="margin: 5px 0;"><strong>Équipe :</strong> {{ $teamName }}</p>
            <p style="margin: 5px 0;"><strong>Raid :</strong> {{ $raidName }}</p>
            <p style="margin: 5px 0;"><strong>Course :</strong> {{ $raceName }}</p>
        </div>

        <p>Pour accepter cette invitation et participer à l'équipe, vous devez d'abord créer un compte sur notre plateforme :</p>

        <div style="text-align: center;">
            <a href="{{ $registerUrl }}" class="button">S'inscrire maintenant</a>
        </div>

        <p>Une fois inscrit, vous pourrez :</p>
        <ul>
            <li>Voir les détails de votre équipe</li>
            <li>Consulter les informations de la course</li>
            <li>Gérer votre profil de coureur</li>
        </ul>

        <p>Si vous avez des questions, n'hésitez pas à contacter {{ $captainName }}, le capitaine de l'équipe.</p>

        <p>À bientôt sur les pistes !</p>
    </div>

    <div class="footer">
        <p>Cet email a été envoyé automatiquement. Merci de ne pas y répondre.</p>
    </div>
</body>
</html>