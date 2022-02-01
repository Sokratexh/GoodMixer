<div class="espaco"></div>
<?php header('Access-Control-Allow-Origin: *'); ?>
<div class="container">
  <div class="josefin  d-none d-lg-block">
    <h1>GoodMixer</h1>
  </div>
  <div class="espaco"></div>
  <div class="row">
    <div class="col-lg-6  d-none d-lg-block">
      <div class="josefin mt-2 "> 
        <h2>Descubra o Mundo das <p class="mt-2"> CriptoMoedas</h2>
        </div>
        <p class="lead d-none d-lg-block mt-3" >Faça parte desta crescente comunidade cripto, proporcionando inclusão financeira de forma simples e segura.
        </p>
      </div>
      <div class="espaco" ></div>
      <div class="col-lg-6">
        <div class="esquerda">
          <div class="form">
            <div class="row">
              <div class="col-md-12 lead"><label>Bitcoin</label>
                <input class="form-control form-control-lg" type="number" oninput="calcB()" onchange="calcB()" placeholder="Bitcoin" id="Bitcoin" min="0">
              </div>
            </div>
            <div class="espaco">
              <div class="row">
                <div class="col-md-7 lead">
                  <label>Metical</label>
                  <input class="form-control" type="number"  oninput="calcM()" onchange="calcM()" placeholder="Metical" id="Mzn" step="0.00000001"> 
                </div>                                       
                <div class="col-md-5">
                  <hr>
                  <button type="submit" class="btn btn-info btn-block mt-1" onclick="location.href = 'ppasso';">Continuar</button>
                  <hr>
                </div> 
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php 
    error_reporting(0);
    ini_set('display_errors', 0);
    $urlbtc = "https://www.bitstamp.net/api/ticker/";
    $fgcbtc = file_get_contents($urlbtc);
    $jsonbtc = json_decode($fgcbtc, true);
    $pricebtc = $jsonbtc["last"];
    ?>
    <div class="row">
      <div class="col-md-3 mt-2  d-none d-lg-block">
        <img src="<?php base_url(); ?>img/icons/btc.svg" width="35px" height="35px" class="rounded" alt="Bitcoin">
        <a class="lead"> Bitcoin: <strong id="btcpreco" class="lead">0</strong>$</a>
      </div>
      <div class="col-md-3 mt-2  d-none d-lg-block">
        <img src="<?php base_url(); ?>img/icons/eth.svg"  width="35px" height="35px" class="rounded" alt="Ethereum">
        <a class="lead"> Ethereum: <strong id="ethpreco" class="lead">0</strong>$</a>
      </div>
      <div class="col-md-3 mt-2  d-none d-lg-block">
        <img src="<?php base_url(); ?>img/icons/ltc.svg"  width="35px" height="35px" class="rounded" alt="Litecoin">
        <a class="lead"> Litecoin: <strong id="ltcpreco" class="lead">0</strong>$</a>
      </div>
      <div class="col-md-3 mt-2  d-none d-lg-block">
        <img src="<?php base_url(); ?>img/icons/btc.svg"  width="35px" height="35px" class="rounded" alt="Bitcoin Cash">
        <a class="lead"> Bitcoin Cash: <strong id="bchpreco" class="lead">0</strong>$</a>
      </div>
    </div>

    <div class="row">
      <div>
        <div class="col-md-4 mt-5  d-none d-lg-block">
          <img src="<?php base_url(); ?>img/s-o-c-i-a-l-c-u-t-OjnmCKmzr3A-unsplash.jpg"  width="500px" height="700px" class="rounded" alt="SocialCut">
        </div>
      </div>
      <div class=" mt-5 col-md-6  d-none d-lg-block">
        <div class="card-body">
          <h3 class="card-title">Bitcoin para principiantes</h3>
          <p class="lead">Bitcoin, uma rede descentralizada, permite aos utilizadores 
            transacionar diretamente, entre pares (peer-to-peer), sem um intermediário para gerir a troca de fundos. Sendo um ativo digital, o bitcoin, é usado como outros ativos em troca de bens e serviços.
            Ao contrário das moedas e ativos tradicionais, o bitcoin é facilmente transportável, divisível e irreversível.
            <br>O Bitcoin aumenta a eficiência do sistema e permite a prestação de serviços financeiros a um custo drasticamente menor, dando aos utilizadores mais poder e liberdade.</p>
            <footer class="blockquote-footer">Blockchain.com</footer>
            <div class="mt-3  d-none d-lg-block">
              <img src="<?php base_url(); ?>img/steve-johnson-uKDKLM4Vhh0-unsplash.jpg"  width="500px" height="285px" class="rounded" alt="SocialCut">
            </div>
          </div>
        </div>

      </div>

      <div class="mt-5">
        <div class="jumbotron jumbotron-fluid text-black" style="background-color: #FFF">
          <div class="container">
            <h1 class="display-5 text-center "> GoodMixer</h1>
            <p class="lead mt-3">É um serviço de troca instantânea de criptomoedas sem custódia. Agimos como um intermediário entre as trocas de criptografia e os usuários. De momento operamos somente com Btc mas actualizações para operar com outros criptoativos como Ltc, Bch e Eth serão feitas de forma contínua.
            </p>
          </p>
        </div>
      </div>
    </div>
  </div>
  <hr>
  <footer class=" container text-grey">
    <div class="espaco mt-5 mx-auto">
      <div class="row">
        <div class="col-md-12">
          <div class="d-flex justify-content-between">

            <div class="p-2">             

              <h6 class=" font-weight-bold josefin">GoodMixer</h6>
              <hr class=" mb-4 mt-0 ">
              <p class="grey">O mercado é volátil. Invista 
                com<br> precauções.</p>
              </div>
              <div class="p-2">

                <h6 class="text-uppercase font-weight-bold">Sobre</h6>
                <hr class="teal accent-3 mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;">
                <p>
                  <a class="grey" href="taxas">Taxas</a>
                  <br>
                  <a class="grey" href="#!">MJ93</a>
                  <br>
                  <a class="grey" href="privacidade">Política de Cookies e<br>Política de Privacidade</a>
                  <br>
                   <!--
                  <a class="" href="#!"></a>
                  <br>
                -->
              </div>
              <div class="p-2">
                <h6 class="text-uppercase font-weight-bold ">Social</h6>
                <hr class="teal accent-3 mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;">
                <p>
                  <a class="grey" href="https://twitter.com/GoodMixer_" target="_blank">Twitter</a>
                  <br>
                  <a class="grey" href="https://www.reddit.com/user/GoodMixer_" target="_blank">Reddit</a>
                  <br>
                  <a class="grey" href="https://discord.gg/dYVZxR8Afu" target="_blank">Discord</a>
                  <br>
                  <a class="grey" href="https://web.facebook.com/GoodMixer-101956342278667" target="_blank">Facebook</a>
                  <br>
                </div>
                <div class="p-2 d-none d-lg-block">
                  <h6 class="text-uppercase font-weight-bold ">Contacto</h6>
                  <hr class="teal accent-3 mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;">
                  <p>
                    <a class="grey"></i>Goodmixer@mail.com</a>
                    <br>
                    <a class="grey"></i>Maputo, Moçambique</a></p>
                    <hr>
                    <img src="<?php base_url(); ?>img/unnamed.png" class="rounded">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </footer>

        <script>
         function startLiveUpdate(){
          const textViewCont = document.getElementById('btcpreco');
          setInterval(function(){
            fetch("<?php echo base_url('application/views/includes/apibtc.php');?>").then(function(response){
              const exemplo = response.json();
              return exemplo;
            }).then(function(data){
              btcpreco.textContent = data.btcpreco;
            }).catch(function(error){
              console.log(error);
            });
          },7000);

          setInterval(function(){
            fetch("<?php echo base_url('application/views/includes/apiltc.php');?>").then(function(response){
              return response.json();
            }).then(function(dataltc){
              ltcpreco.textContent = dataltc.ltcpreco;
            }).catch(function(error){
              console.log(error);
            });
          },7000);

          setInterval(function(){
            fetch("<?php echo base_url('application/views/includes/apieth.php');?>").then(function(response){
              return response.json();
            }).then(function(dataeth){
              ethpreco.textContent = dataeth.ethpreco;
            }).catch(function(error){
              console.log(error);
            });
          },7000);

          setInterval(function(){
            fetch("<?php echo base_url('application/views/includes/apibch.php');?>").then(function(response){
              return response.json();
            }).then(function(databch){
              bchpreco.textContent = databch.bchpreco;
            }).catch(function(error){
              console.log(error);
            });
          },7000);
        }

        document.addEventListener('DOMContentLoaded', function(){
          startLiveUpdate();
        });

      </script>
      <script>
       function calcB(btcprice) {
        btc = document.getElementById("Bitcoin").value;
        mzn = "<?php echo $pricebtc ?>";
        document.getElementById("Mzn").value = y = (btc*mzn*65).toFixed(2);
      }

      function calcM(exemplo) {
        mzn = document.getElementById("Mzn").value;
        btc = "<?php echo $pricebtc ?>";
        document.getElementById("Bitcoin").value = x = ((mzn/65)/btc).toFixed(8);
      }
    </script>
  </body>
  </html>