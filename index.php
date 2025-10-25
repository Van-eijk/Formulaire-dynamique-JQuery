<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Apprendre le JQuery</title>
    </head>
    <body>
        <div class="content">
            <h1>Apprendre le JQuery</h1>
            <button id="send">Send</button>
            <a href="page.html">Page suivante</a>
            <a href="tp-formulaire.html"> TP-Formulaire</a>
        </div>


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script>

           jQuery(function($){

            /*$('#send').on('click', function(){
                alert('Button clicked bbb!') ;
            });*/

           /* $('a').click(function(e){
                e.preventDefault() ;
            });*/

            $('h1').css('color', 'yellow') ;
            alert($('h1').css('color')) ;
           });

          
        </script>
    </body>

</html>