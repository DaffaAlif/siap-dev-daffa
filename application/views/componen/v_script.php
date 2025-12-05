
  <!-- JAVASCRIPT -->
	  <script src="<?= base_url() ?>assets/sweetalertt.js"></script>
    <script src="<?=base_url()?>assets/libs/jquery/jquery.min.js"></script>
    <script src="<?=base_url()?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?=base_url()?>assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="<?=base_url()?>assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?=base_url()?>assets/libs/node-waves/waves.min.js"></script>


    <!-- apexcharts -->
	<!-- <script>
		$("a").click(function(){
			  var urel  = $(this).attr("href");
			  var urel 	= urel.replace("<?php //echo base_url();?>","../");
			  $.ajax({
				 type: "POST",
				 url: "<?php //echo site_url('utama/audit_trail')?>",
				 data: "urel="+urel,
				 success: function(data){  
				 }
			  }); 
		});
	</script>	 -->
	      <script>
	      		function loadmenu(count) {
	      			var tot = count;
	      			var perc = tot +"%";
	      			var e1 = document.getElementById("progress");
	      			e1.style.width = perc;
	      			$('#progstat').html("Loading "+ perc);
	      			if(tot==='100') doneLoading();
	      		}
	      		function post(path, params, method) {
	      			method = method || "post";



	      			var form = document.createElement("form");
	      			form.setAttribute("method", method);
	      			form.setAttribute("action", path);

	      			for(var key in params) {
	      				if(params.hasOwnProperty(key)) {
	      					var hiddenField = document.createElement("input");
	      					hiddenField.setAttribute("type", "hidden");
	      					hiddenField.setAttribute("name", key);
	      					hiddenField.setAttribute("value", params[key]);

	      					form.appendChild(hiddenField);
	      				}
	      			}

	      			document.body.appendChild(form);
	      			form.submit();
	      		}
            function menu(idmenu) {
            	var loading = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>';
            	$.ajax({
            		type: "POST",
            		async: true,
              	dataType: 'json',
            		url: "<?php echo site_url('Url')?>",
            		data: "id="+idmenu,
            		 beforeSend: function(data) {
            		 	Swal.fire({
	            				html: loading,
	            				dangerMode: true,
	            				closeOnClickOutside: false,
	            				buttons: false,
	            				timer: 2000,
	            				showCancelButton: false,
	            				showConfirmButton: false
	            			});
            		 },success: function(data){
            			if(data.result == '200'){
            				$.ajax({
            					type: "POST",
            					url: "<?=base_url()?>Url/Audit_trail",
            					data: "urel="+data.url,
            					success: function(output){
            						if(data.url == './Login'){
            							window.location.href = '<?=base_url()?>'+data.url+'.html';
            						}else{
            							var location = '<?=base_url()?>'+data.url+'?token='+data.token+'&id='+data.id;
            							window.location.href = location;

            						}  
            							
            					}
            				});
            			}else{
            				alert('Anda Tidak Memiliki Akses');
            			}
            		}
            	}); 
            }
        </script>
    <!-- Plugins js-->
    <script src="<?=base_url()?>assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="<?=base_url()?>assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js"></script>

    <script src="<?=base_url()?>assets/js/app.js"></script>
	
