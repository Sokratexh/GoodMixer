<div class="espaco">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="lead">Finalização<hr></div>
                <div class="text-center lead">
                    <h2>Envie a quantia para o seguinte numero</h2>
                    <div class="josefin mt-5">
                        <p>
                            <h3>
                             <strong> 8412345678 </strong>
                         </h3>
                     </p>
                 </div>
             </div>
             <!--  
             <div class="col-md-10">
                <div class="texto5 mb-2 lead"><label><strong>Endereco no qual deseja receber os bitcoins</strong></label></div>
                <input class="form-control mb-3" type="text" value=""  placeholder="Bitcoin addres" id="endereco" required="">
            </div>
            <button type="button" class="btn btn-primary btn-block   btn-group-sm btn-info" data-toggle="modal" data-target="#myModal"  onclick="endereco()">Copiar</button>

            <script> 
                function endereco() {

                  var copiar = document.getElementById("endereco");
                  copiar.select();
                  copiar.setSelectionRange(0, 99999); /*For mobile devices*/
                  /* Copy the text inside the text field */
                  document.execCommand("copy");
                  /* Alert the copied text */
                  alert("Texto copiado" + copiar.value);
              } 
          </script>
        -->
               <!-- <div class="text-center mt-5">
                    <strong>QR code  
                    </strong>
                </div>
                <div class="text-center"> 
                    <img src="<?= base_url(); ?>im/qr.JPG" alt="..." class="img-thumbnail">
                </div>
            -->
            <div class="d-flex justify-content-center mt-5">
                <div class="col-4">
                    <button type="button" class="btn btn-primary btn-block   btn-group-sm btn-info"  onclick="location.href = '<?php base_url();?>tpassov/enviarCompra';">Efectuar pedido!</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
    <!-- Footer Links -->
    <div class="container mt-2">
        <div class="col-md-12">
            <div class="text-center mb-1">
                <a>GoodMixer 2019</a>
            </div>
        </div>
    </div>
    <!-- Footer Links -->
</footer>
<script>
    $('#myModal').on('shown.bs.modal', function () {
      $('#myInput').trigger('focus')
  })
</script>
<body>
    </html>