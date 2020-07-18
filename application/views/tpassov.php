<div class="espaco">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="lead">Detalhes da transação<hr></div>
                <div class="text-center josefin">
                    <label><h5>Detalhes da transação</h5></label>

                </div>
               <!-- <div class="text-center mt-5">
                    <strong>QR code  
                    </strong>
                </div>
            -->
          <?php
            $endereco = $_SESSION['formulario']['address'];
            $valormzn = $_SESSION['formulario']['fees'];
            $valorbtc = $_SESSION['formulario']['valor'];
            $telefone = $_SESSION['ultimopasso']['telefone'];
            $email = $_SESSION['loginpasso']['email'];
            ?>
            <div class="detalhes mt-4">
                <p> <strong>Valor:</strong> <?php echo $valormzn; ?></p>
                <p> <strong>Btc:</strong> <?php echo $valorbtc; ?></p>
                <p> <strong>Taxa:</strong> <?php echo "1$+3%"; ?></p>
                <p> <strong>Email:</strong> <?php echo $email; ?></p>
                <p> <strong>Telefone:</strong> <?php echo $telefone; ?></p>
                <p> <strong>Endereco:</strong> <?php echo $endereco; ?></p>
            </div>
            <div class="d-flex justify-content-center mt-5">
                <div class="col-md-4">
                    <button type="button" class="btn btn-primary btn-block   btn-group-sm btn-info"  onclick="location.href = '<?php base_url();?>tpassov/enviarVenda';">Efectuar pedido!</button>
                </div>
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
<body>
    </html>