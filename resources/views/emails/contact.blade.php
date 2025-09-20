<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            background-color: #f6f8f9;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.07);
        }
        .email-header {
            background-color: #4caf50;
            padding: 20px;
            text-align: center;
        }
        .email-header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
        }
        .email-body {
            padding: 30px;
        }
        .email-body h2 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #4caf50;
        }
        .field {
            margin-bottom: 15px;
        }
        .field label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }
        .field p {
            margin: 0;
            padding: 10px;
            background-color: #f1f1f1;
            border-radius: 5px;
        }
        .email-footer {
            background-color: #f0f4f0;
            padding: 15px 30px;
            text-align: center;
            font-size: 13px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-header">
            <h1>🌿 PlantGuard - Message de contact</h1>
        </div>
        <div class="email-body">
            <h2>📩 Nouveau message reçu</h2>

            <div class="field">
                <label>Nom</label>
                <p>{{ $data['name'] }}</p>
            </div>

            <div class="field">
                <label>Email</label>
                <p>{{ $data['email'] }}</p>
            </div>

            <div class="field">
                <label>Message</label>
                <p>{{ $data['message'] }}</p>
            </div>
        </div>
        <div class="email-footer">
            Cet email vous a été envoyé automatiquement par votre assistant PlantGuard. <br>
            Merci de ne pas répondre directement à ce message.
        </div>
    </div>
</body>
</html>
