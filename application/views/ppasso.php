 <div class="espaco"></div>
 <div class="container ">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="lead">Comprar (Mzn-Btc)<hr></div>
            <form method="post" action="<?php base_url();?>ppasso/armazenar">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <div class="texto5 mb-2 lead"><label><strong>Digite o endereço do destinatário</strong></label></div>
                        <input class="form-control mb-3" type="text" value=""  placeholder="Endereço bitcoin" id="address" name="address" required="">
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-7 mb-3">
                        <hr> 
                        <input class="range-slider__range" type="range" value="10" min="500" max="4000" step="10"  id="idMetical" name="metical" 
                        oninput="calcB()"  onChange="calcB(), printValue('metical')">
                        <hr>
                    </div>
                    <div class="col-md-3"> 
                        <hr>
                        <div class="impr lead"> <a id="metical" name="metical"></a> Mzn</div>
                        <hr>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="texto5 mb-2 lead"><strong>Valor em bitcoins</strong></div>
                        <input class="form-control" type="text"  oninput="calcM()" onchange="calcM()" value=""  id="valorbtc"
                        name="valor" step="1e-8" min="0.0001" onkeydown="return false;" required>                                           
                    </div>                                       
                    <div class="col-md-4">
                        <hr>
                        <button type="submit" class="btn btn-primary  btn-block btn-group-sm btn-info" >Continuar</button>
                        <hr>
                    </div>    
                </div>
            </form>
            <div class="lead mt-3  mx-auto justify-content-center">
                <?php 
                error_reporting(0);
                ini_set('display_errors', 0);
                $EnderecoInvalido = $_SESSION['msnEnd'];
                strval($EnderecoInvalido);
                echo $EnderecoInvalido;
                ?>
            </div>
        </div>
    </div>
</div>

<footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
    <!-- Footer Links -->
    <div class="container mt-2">
        <div class="col-md-12">
            <div class="text-center mb-1">
                <a>GoodMixer 2022</a>
            </div>
        </div>
    </div>
    <!-- Footer Links -->
</footer>

<script>
    var slider = document.getElementById("idMetical");
    var output = document.getElementById("metical");
    output.innerHTML = slider.value;

    slider.oninput = function () {
        output.innerHTML = this.value;
    }
</script>
<?php 
error_reporting(0);
ini_set('display_errors', 0);
$urlbtc = "https://www.bitstamp.net/api/ticker/";
$fgcbtc = file_get_contents($urlbtc);
$jsonbtc = json_decode($fgcbtc, true);
$pricebtc = $jsonbtc["last"];
?>
<script>

    function calcB() {
        valormetical = document.getElementById("idMetical").value;
        btcdolar="<?php echo $pricebtc ?>";

        /*------------------------Calculo da taxa da GoodMixer------------------------*/

        valorMeticalResultante = (valormetical - (valormetical * 0.20)) - 35;
        taxa = valormetical - valorMeticalResultante;
        valorbtc1 = ((valorMeticalResultante / 65) / btcdolar).toFixed(8);
        //valorbtc1 = valorbtc1 - (valorbtc1 * 0.01).toFixed(8);
        if (valormetical >= 500 && valormetical <= 900) {
            var taxaRede = 0.00006;
            valorbtc1 = valorbtc1 - taxaRede;

            valorbtc = valorbtc1.toFixed(8);
            document.getElementById("valorbtc").value = valorbtc;
        }else{

            valorbtc1 = valorbtc1 - 0.0001;

            /*------------------------Calculo da taxa de envio de Btc------------------------*/

            valorbtc = valorbtc1.toFixed(8);


            /*------------------------Resultado final------------------------------------*/
            document.getElementById("valorbtc").value = valorbtc;
        }
    }

</script>
</body>
</html>