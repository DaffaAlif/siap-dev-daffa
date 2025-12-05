$(document).ready(function() {

        $("#btn-login").click( function() {
           $(this).attr("disabled", "disabled");
            $(this).text("PLEASE WAIT ..");
          let text = $("#email").val();
          let search = text.search('@');
          if(search > 0){
            var result = text.substring(0, search);
          }else{
            var result = text;
          }

          var email = result;
          var password = $("#txtPassword").val();
          if(email.length == "" || password.length == "") {
            Swal.fire({
              icon: "warning",
              title: 'Oops...',
              text: 'Email Atau Password Harap Di isi',
              showCancelButton: false,
              showConfirmButton: false
            });
            $(this).removeAttr('disabled');
            $(this).text("SIGN IN");
          } else {
            $.ajax({
              // processData: false,
              async: true,
              dataType: 'json',
              url: "login/Chek",
              type: "POST",
              data: {
                  "email": email,
                  "password": password
              },before:function(){
                  Swal.fire({
                    title: 'Mohon Menunggu ...'
                  });
                  // $(this).attr("disabled", "disabled");
                  // $(this).text("TUNGGU");
              },
              success:function(response){
                // window.location.href = './Utama';
                notif(response.output,response.icon,response.title,response.text)
               // console.log(response.output);
                 // $(this).text("TUNGGU");
              },

              error:function(response){
                $.ajax({
                  type: "POST",
                  url: "Utama/Logout2",
                  // data: "urel="+data.url,
                  success: function(output){
                   alert('error'); 
                  }
                });
                
            //   Swal.fire({
            //   icon: "error",
            //   title: 'Opps!',
            //   text: 'server error!',
            //   dangerMode: true,
            //   closeOnClickOutside: false,
            //   buttons: false,
            //   timer: 900,
            //   showCancelButton: false,
            //   showConfirmButton: false
            // })
            // .then (function() { 
            //   window.location.href = './Utama/Logout';
            // });
                $('#btn-login').removeAttr('disabled');
                $("#btn-login").text("Sign in");

              }});
          }});
        function notif(output,icon,title,text) {
          if(output == '200'){
                window.location.href = './Utama';
          }else if(output == '203'){
              window.location.href = './Migrasi';
          }
          else{
              Swal.fire({
                icon: icon,
                title: title,
                text: text,
                showCancelButton: false,
                showConfirmButton: false
              });
              $('#btn-login').removeAttr('disabled');
              $("#btn-login").text("Sign in");
          }
        }
      });

        