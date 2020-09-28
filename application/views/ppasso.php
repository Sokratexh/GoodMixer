<div class="espaco"></div>
<div class="container ">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="lead"><strong>Comprar</strong><hr></div>
            <form method="post" action="<?php base_url();?>ppasso/gravarVar">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <div class="texto5 mb-2 lead"><label><strong>Digite o endereço do destinatário</strong></label></div>
                        <input class="form-control mb-3" type="text" value=""  placeholder="Bitcoin addres" id="address" name="address" required="">
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-7 mb-3">
                        <hr> 
                        <input class="range-slider__range " type="range" value="10" min="300" max="10000" step="10"  id="Bitcoin" name="fees" 
                        oninput="calcB()"  onChange="calcB(), printValue('fees')">
                        <hr>
                    </div>
                    <div class="col-md-3"> 
                        <hr>
                        <div class="impr lead"> <a id="fees" name="fees"></a> Mzn</div>
                        <hr>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="texto5 mb-2 lead"><strong>Valor em bitcoins</strong></div>
                        <input class="form-control" type="text"  oninput="calcM()" onchange="calcM()" value=""  id="Mzn"
                        name="valor" step="1e-8" min="0.0001" onkeypress="return false;" required>                                              
                    </div>                                       
                    <div class="col-md-4">
                        <hr>
                        <button type="submit" class="btn btn-primary  btn-block btn-group-sm btn-info" >Continuar</button>
                        <hr>
                    </div>    
                </div>
            </form>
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

<script>
    var slider = document.getElementById("Bitcoin");
    var output = document.getElementById("fees");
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
        btc = document.getElementById("Bitcoin").value;
        mzn="<?php echo $pricebtc ?>";
        document.getElementById("Mzn").value= y=((btc/69)/mzn).toFixed(8);
    }
    function calcM() {
       mzn = document.getElementById("Mzn").value;
       btc="<?php echo $pricebtc ?>";
       document.getElementById("Bitcoin").value =x=(0).toFixed(8);
   }
</script>
</body>
</html>