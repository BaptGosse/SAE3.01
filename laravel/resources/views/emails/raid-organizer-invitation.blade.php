<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation à organiser un raid</title>
    <style>
        /* Internal CSS is used here because many email clients strip out external stylesheets.
           This ensures the email looks the same for all recipients.
        */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 3px solid #44843C;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #44843C;
            margin: 0;
            font-size: 24px;
        }
        .content {
            margin-bottom: 30px;
        }
        .info-box {
            background-color: #44843C;
            border-left: 4px solid #44843C; /* Visual emphasis */
            padding: 15px;
            margin: 20px 0;
        }
        .info-box strong {
            color: #44843C; /* Warning: Text on same background color might be invisible. 
                              The background seems to be #44843C (Green). 
                              If text is also #44843C, it won't be readable. 
                              Check if info-box background-color should be lighter (e.g., #E8F5E9). */
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #44843C;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #44843C;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏃 Invitation à organiser un raid</h1>
        </div>
        
        <div class="content">
            <p>Bonjour <strong>{{ $invitedFirstname }} {{ $invitedLastname }}</strong>,</p>
            
            <p>Vous avez été invité(e) par <strong>{{ $inviterName }}</strong> à devenir responsable du raid suivant :</p>
            
            <div class="info-box">
                <p><strong>📋 Nom du raid :</strong> {{ $raidName }}</p>
                <p><strong>🏢 Club organisateur :</strong> {{ $clubName }}</p>
                <p><strong>📅 Date du raid :</strong> {{ $raidDate }}</p>
            </div>
            
            <p>Pour accepter cette responsabilité et gérer ce raid, vous devez créer un compte sur notre plateforme.</p>
            
            <div style="text-align: center;">
                <a href="{{ $registerUrl }}" class="button">Créer mon compte</a>
            </div>
            
            <p>Une fois votre compte créé, vous pourrez :</p>
            <ul>
                <li>Gérer les informations du raid</li>
                <li>Créer et organiser les courses</li>
                <li>Suivre les inscriptions</li>
                <li>Communiquer avec les participants</li>
            </ul>
        </div>
        
        <div class="footer">
            <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
            <p>Si vous n'êtes pas concerné(e) par cette invitation, vous pouvez ignorer ce message.</p>
        </div>
    </div>
</body>
</html>