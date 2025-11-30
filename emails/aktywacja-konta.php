<?php
    $url = "https://osp-pozarnik.pl/_/activate/" . ($activate_id ?? 'no-id');
?>

<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="Content-Type" content="text/html; charset=UTF-8" />
        <title>Rejestracja Użytkownika</title>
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
        <div class="h1" >Witaj!</div> 
        <div>Właśnie utworzyłeś konto w aplikacji <span class="app-title" >OSP&nbsp;Pożarnik</span>. </div>
        <div>Konto musi zostać aktywowane, aby kontynuować. Kliknij zatem przycisk poniżej :-) </div>

        <div>Uwaga! Program do darmowej obsługi przez pierwsze 7 dni. Potem skontaktuj się z usługodawcą by przedłużyć darmowe korzystanie z programu :-)  </div>
        <div>Kontakt: </div>
        <div>tel: 508 061 220 </div> 
        <div>e-mail: osppozarnik@gmail.com </div>
        <div class="link-container" >
            <div class="link" >
                <a style="font-weight: bold; color: white !important;" href="<?= $url; ?>">Aktywuj konto</a> 
            </div>
        </div>

        <div class="footer" >
            &#169; OSP Pożarnik
        </div>
    </body>
</html>