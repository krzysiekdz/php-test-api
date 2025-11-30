<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="Content-Type" content="text/html; charset=UTF-8" />
        <title>Reset Hasła</title>
        <style>
            body {
                margin: 0px;
                color: rgba(0,0,0,0.7);
                font-family: 'Lato', sans-serif;
                background-color: #F5F8FA;
                padding: 24px;
            }
            .main {
                height: 100vh;
                box-sizing: border-box;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
            }

            .main-card {
                padding: 48px;
                padding-bottom: 12px;
                border-radius: 12px;
                background-color: white;
                box-shadow: 0px 0px 2px 0px grey;
            }

            .header {
                font-weight: bold;
                font-size: 3rem;
            }

            .logo {
                display: flex;;
                justify-content: center;
            }

            .body {
                margin-top: 24px;
                display: flex;
                flex-direction: column;
                width: 400px;
                line-height: 1.5rem;
            }

            

            .link {
                background-color: cornflowerblue;
                color: white;
                width: 100px;
                padding: 24px;
                margin-top: 12px;
                border-radius: 8px;
            }

            a {
                text-decoration: none;
                color: inherit;
            }

            .footer {
                margin-top: 72px;
               
            }

            .h1 {
                font-weight: bold;
                font-size: 1.5rem;
                margin-bottom: 12px;
            }

            .app-title {
                color: darkorange;
                font-weight: bold;;
            }
        </style>
    </head>
    <body>
        <div style="font-weight: bold;font-size: 3rem;" >OSP Pożarnik</div>
        <div class="h1" >Reset hasła</div> 
        <div>Otrzymaliśmy prośbę o reset hasła do Twojego konta w aplikacji <span class="app-title" >OSP&nbsp;Pożarnik</span>. </div>
        <div>Jeśli to Ty złożyłeś tę prośbę, użyj poniższego kodu w aplikacji, aby ustawić nowe hasło. </div>
        <div style="margin-top: 12px;">Jeśli nie prosiłeś o reset hasła, zignoruj tę wiadomość - Twoje hasło pozostanie bez zmian.</div>

        <div style="margin-top: 24px; text-align: center;">
            <div style="font-weight: bold; font-size: 1.2rem; margin-bottom: 8px;">Twój kod resetowania hasła:</div>
            <div style="background-color: #f0f0f0; border: 2px solid #ddd; padding: 16px; font-size: 2rem; font-weight: bold; font-family: monospace; letter-spacing: 4px; border-radius: 8px; color: #333;">
                <?= $reset_hash ?? 'NO-CODE'; ?>
            </div>
            <div style="font-size: 0.9rem; color: #666; margin-top: 8px;">Wpisz ten kod w aplikacji</div>
        </div>

        <div style="margin-top: 12px;">Kontakt: </div>
        <div>tel: 508 061 220 </div> 
        <div>e-mail: osppozarnik@gmail.com </div>

        <div class="footer" >
            &#169; OSP Pożarnik
        </div>
    </body>
</html>