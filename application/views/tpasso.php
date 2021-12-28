<div class="espaco">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="lead"><strong>Comprar (Mzn-Btc)</strong><hr></div>
                <div class="lead text-center mt-2 mb-2">
                    <strong>Detalhes da transação</strong>
                </div>    
                <div class="card  card-columns mx-auto d-flex justify-content-center col-12" style="width: 33rem;">
                  <div class="card-body">
                    <?php
                    $endereco = $_SESSION['formularioVenda']['address'];
                    $valormzn = $_SESSION['formularioVenda']['metical'];
                    $valorbtc = $_SESSION['formularioVenda']['valor'];
                    $email = $_SESSION['loginpasso']['email'];
                    ?>
                        <div class="detalhes text-left lead">
                        <p> <strong>Valor:</strong> <?php echo $valormzn.".00"; ?></p>
                        <p> <strong>Btc:</strong> <?php echo $valorbtc; ?></p>
                        <p> <strong>Taxa:</strong> <?php echo "0.20$+3%"; ?></p>
                        <p> <strong>Email:</strong> <?php echo $email; ?></p>
                        <p> <strong>Endereço:</strong> <?php echo $endereco; ?></p>
                    </div>
                </div>
            </div>  
            <div class="d-flex justify-content-center mt-5">
                <div class="col-md-6">
                    <button type="button" class="btn btn-primary btn-block   btn-group-sm btn-info"  onclick="location.href = 'spasso';">Próximo passo!</button>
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
                <a>GoodMixer 2021</a>
            </div>
        </div>
    </div>
    <!-- Footer Links -->
</footer>
<body>
    </html>