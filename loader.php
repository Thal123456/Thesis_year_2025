<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        #preloader {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            background-color: black;
            z-index: 100000;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }



        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .circular-loader {
            border: 8px solid rgba(255, 255, 255, 0.3);
            border-top: 8px solid #ffc000;
            border-radius: 50%;
            width: 180px;
            height: 180px;
            animation: spin 5s linear infinite;
            position: absolute;
            top: 39%;
            left: 44.1%;
            transform: translate(-50%, -50%);
            z-index: 99999;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <div id="preloader">
        <div class="circular-loader"></div>
        <div class="preloader-logo">
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="300" height="100"
                viewBox="0 0 300 100">
                <defs>
                    <style>
                        .cls-1 {
                            fill: #fff;
                        }

                        .cls-1,
                        .cls-2 {
                            fill-rule: evenodd;
                        }

                        .cls-2 {
                            fill: #ffc000;
                        }
                    </style>
                </defs>
                <path id="roof" class="cls-1"
                    d="M85.477,53.159h16.081l34.459-35.034,35.034,34.46h15.507L136.592,2.044Z" />
                <image id="roof_copy_2" data-name="roof copy 2" x="163" y="13" width="51" height="41"
                    xlink:href="data:img/png;base64,iVBORw0KGgoAAAANSUhEUgAAADMAAAApCAYAAACY7BHXAAADEklEQVRogc2ZW4hOURTHf26ZMOTWRJOYzzQuZaJxnVBuKS8eCGNyC83LRHnzIuVFkUIj94jB5MGDSxRJUeNByoMaDyihSOQBuYzWtEbHzHfOt9f37XP5v33fOWvv/Wuttc/aa/fpvI+L5gP7gGvAISeLFNTfYco64DwwHpgLfAeOZRGmb4Hn84A2BRENUM/sSGBtZkXB1ANXgAk9/h8IHACaMsTRpTAYCa0LQGXIcwnPg8CmGNdmVj6Y2cDlQGiFaZDmztaswohHLgE5R/sy4AiwPoa1mRWEEZDWPDlSSGXqoXVZganX0Koucpxy4FTaOSQwc9QjrqEVJsmho8Ca+JYbLYHpBL55Gm8wcCKtkBOYdmA10OFpzKFpAXXnzDNgC/Au5D0pYd4bxh2im8JKD2t0VnA3ewhsAz71MP4D7AIWAU8MYw8DzgCr0oAR3QCaga/6W/JpN9ACPNfQeWoYfzhwOikP5asAZGfbA3wB9gL7A886igCSHDoJLPew3kiFnWf66Zb9GPiZ53lOv0t1hrk+ApuB694pVK6Hs3yq1qp6usFG8rEBuF30rBEqdJ6J0gv9QLYbbEYA54ClvkEoEQYFWgs8MthUaDG7osS5e6lUGNEroNHooZHAWWCJh/n/yQeM6KWG3AODzWgNucWe1uANRvRat+27BpuxwEVgmY8F+IQRvdVjwD2DTYWG3IJSJ/cNI3qjJ89bBptuDy0sZeI4YNCidCNwx2BTqbucNByLUlwwog8KZPlAjtFNYWYxE8YJg3qo0VjCSA+iVcspk+KGIVCTWXJoouaQyUNJwKBAG7Tx7qoqDblaV4OkYAh46KrBZrIWs07VeZIwos96mm0z2NQoUEEPJQ2DAm3XaxJXVWkOTYt6Pw0Y9BTbpEdqV01Vj4aen9KCQXt1zdoJdVWN3k5Myvd+mjAEgFoMNlM05HoBpQ2D9uR2GoFmaA/iP6AswKBNE+nNHTfY1Op3aFz3H1mBQT0kIXfYYDNLi9Oua5gswRDwkAVILpFvSpPE5eo8af3SxuMPYBTw22EB5UDuL1kjhSJyXi6GAAAAAElFTkSuQmCC" />
                <path id="left" class="cls-1" d="M110.17,54.387V97.955h9.774V46.847Z" />
                <path id="left_copy" data-name="left copy" class="cls-1" d="M162.439,53.813V97.38h-9.773V46.273Z" />
                <path id="left_copy_2" data-name="left copy 2" class="cls-2" d="M177.375,63.678V81.3h-6.328V60.627Z" />
                <image id="left_copy_3" data-name="left copy 3" x="195" y="47" width="6" height="32"
                    xlink:href="data:img/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAYAAAAgCAYAAAAxOQljAAAAaUlEQVQoke3SsQ2CYBCA0YdQMIGJYQ5GYAN71pCN6EwsrRzBkhEYwcZoLsGEyE9Bz1feu+Sayz4PdzzR4W2qwAkNjrhgDDrgNS21uKH+wbwYXnH+h6hCn4IoX4PFjR122AhlCuLbh8UUX4E+C/OiuuW/AAAAAElFTkSuQmCC" />
                <path id="center" class="cls-1" d="M115.342,88.771h44.793V80.727H115.342v8.045Z" />
                <path id="center_copy" data-name="center copy" class="cls-2"
                    d="M170.855,81.3h30.462V75.1H170.855v6.2Z" />
            </svg>
        </div>

    </div>
    <script>
        // Hide the preloader after 5 seconds
        setTimeout(function () {
            document.getElementById('preloader').style.display = 'none';
        }, 5000);
    </script>
</body>

</html>