 $('form').on('submit', function(e){
                e.preventDefault() ;

                const pseudo = $('input[type="text"]').val() ;
                const email = $('input[type="email"]').val() ;
                const password = $('input[type="password"]').eq(0).val() ;
                const confirmPassword = $('input[type="password"]').eq(1).val() ;

                if(pseudo === '' || email === '' || password === '' || confirmPassword === ''){
                    $('.message p').text('Tous les champs doivent être remplis !').css('color', 'red') ;
                    return ;
                }

                if(password !== confirmPassword){
                    $('.message p').text('Les mots de passe ne correspondent pas !').css('color', 'red') ;
                    return ;
                }

                $('.message p').text('Inscription réussie !').css('color', 'green') ;
            });