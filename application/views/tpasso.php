<div class="espaco">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="lead">Comprar (Mzn-Btc)<hr></div>
                <div class="lead text-center mt-2 mb-2">
                    <label><h5>Detalhes da transação</h5></label>
                </div>    
                <div class="card  card-columns mx-auto d-flex justify-content-center col-12" style="width: 33rem;">
                  <div class="card-body">
                    <?php
                    $endereco = $_SESSION['formularioVenda']['address'];
                    $valormzn = $_SESSION['formularioVenda']['metical'];
                    $valorbtc = $_SESSION['formularioVenda']['valor'];
                    $email = $_SESSION['loginpasso']['email'];
                    ?>
                        <div class="detalhes text-left">
                        <p> <strong>Valor:</strong> <?php echo $valormzn.".00"; ?></p>
                        <p> <strong>Btc:</strong> <?php echo $valorbtc; ?></p>
                        <p> <strong>Taxa:</strong> <?php echo "1$+3%"; ?></p>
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
                <a>GoodMixer 2020</a>
            </div>
        </div>
    </div>
    <!-- Footer Links -->
</footer>
<body>
    </html>