<div class="espaco"></div>
<div class="container">
  <div class="josefin">
    <h1>GoodMixer</h1>
  </div>
  <div class="espaco"></div>
  <div class="row">
    <div class="col-lg-6  d-none d-sm-block">
      <div class="josefin"> 
        <h2>Compre CriptoMoedas</h2>
      </div>
      <p class="lead d-none d-sm-block">Simple, Safe and Secure. Align terms and descriptions horizontally by using our grid system’s predefined classes (or semantic mixins). 
      For longer terms, you can optionally add a .text-truncate class to truncate the text with an ellipsis.</p>
    </div>
    <div class="espaco" ></div>
    <div class="col-lg-6">
      <div class="esquerda">
        <div class="form">
          <div class="row">
            <div class="col-md-12 lead"><label>Bitcoin</label>
              <input class="form-control form-control-lg" type="number" oninput="calcB()" onchange="calcB()" placeholder="Bitcoin" id="Bitcoin">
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
                <button type="submit" class="btn btn-info btn-block" onclick="location.href = 'ppasso';">Continuar</button>
                <hr>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

    <!--  <div class="espaco d-block d-lg-none">
          <div class="row">
              <div class="col-md-12">
                  <div class="d-flex justify-content-between">
                      <div class="p-2">Btc <p>?php echo $pricebtc; ?></p></div>
                      <div class="p-2">Ltc <p>php echo $priceltc; ?></p></div>
                      <div class="p-2">Eth <p>?php echo $pricethc; ?></p></div>
                      <div class="p-2">Bch <p>?php echo $pricebch; ?></p></div>
                  </div>
              </div>
          </div>
      </div>
    -->

    <?php 
    $urlbtc = "https://www.bitstamp.net/api/ticker/";
    $fgcbtc = file_get_contents($urlbtc);
    $jsonbtc = json_decode($fgcbtc, true);
    $pricebtc = $jsonbtc["last"];
    ?>
    <?php 
    $urlltc = "https://www.bitstamp.net/api/v2/ticker/ltcusd/";
    $fgcltc = file_get_contents($urlltc);
    $jsonltc = json_decode($fgcltc, true);
    $priceltc = $jsonltc["last"]; 
    ?>
    <?php
    $urlthc = "https://www.bitstamp.net/api/v2/ticker/ethusd/";
    $fgcthc = file_get_contents($urlthc);
    $jsonthc = json_decode($fgcthc, true);
    $pricethc = $jsonthc["last"];
    ?>
    <?php
    $urlbch = "https://www.bitstamp.net/api/v2/ticker/bchusd/";
    $fgcbch = file_get_contents($urlbch);
    $jsonbch = json_decode($fgcbch, true);
    $pricebch = $jsonbch["last"]; 
    ?>

    <div class="row">
      <div class="col-md-3 mt-2">
        <img src="<?php base_url(); ?>img/icons/btc.svg" width="35px" height="35px" class="rounded" alt="Bitcoin">
        <a class="lead"> Bitcoin:  <?php echo $pricebtc?>$ </a>
      </div>
      <div class="col-md-3 mt-2">
        <img src="<?php base_url(); ?>img/icons/eth.svg"  width="35px" height="35px" class="rounded" alt="Ethereum">
        <a class="lead"> Ethereum: <?php echo $priceltc?>$</a>
      </div>
      <div class="col-md-3 mt-2">
        <img src="<?php base_url(); ?>img/icons/ltc.svg"  width="35px" height="35px" class="rounded" alt="Litecoin">
        <a class="lead"> Litecoin: <?php echo $pricethc?>$</a>
      </div>
      <div class="col-md-3 mt-2">
        <img src="<?php base_url(); ?>img/icons/btc.svg"  width="35px" height="35px" class="rounded" alt="Bitcoin Cash">
        <a class="lead"> Bitcoin Cash: <?php echo $pricebch?>$</a>
      </div>
    </div>

    <div class="row">
      <div>
        <div class="col-md-4 mt-5">
          <img src="<?php base_url(); ?>img/s-o-c-i-a-l-c-u-t-OjnmCKmzr3A-unsplash.jpg"  width="500px" height="700px" class="rounded" alt="SocialCut">
        </div>
      </div>
      <div class=" mt-5 col-md-6">
        <div class="card-body">
          <h3 class="card-title">Bitcoin para principiantes</h3>
          <p class="lead">Bitcoin, uma rede descentralizada, permite aos utilizadores 
            transacionar diretamente, entre pares (peer-to-peer), sem um intermediário para gerir a troca de fundos. Sendo um ativo digital, o bitcoin, é usado como outros ativos em troca de bens e serviços.
            Ao contrário das moedas e ativos tradicionais, o bitcoin é facilmente transportável, divisível e irreversível.
            <br>O Bitcoin aumenta a eficiência do sistema e permite a prestação de serviços financeiros a um custo drasticamente menor, dando aos utilizadores mais poder e liberdade.</p>
            <footer class="blockquote-footer">Blockchain.info</footer>
            <div class="mt-3">
              <img src="<?php base_url(); ?>img/steve-johnson-uKDKLM4Vhh0-unsplash.jpg"  width="500px" height="285px" class="rounded" alt="SocialCut">
            </div>
          </div>
        </div>

      </div>

      <div class="mt-5">
        <div class="jumbotron jumbotron-fluid text-black" style="background-color: #FFFFFF">
          <div class="container">
            <h1 class="display-5 text-center "> GoodMixer.</h1>
            <p class="lead">É uma troca instantânea de criptomoedas sem custódia. Agimos como um intermediário entre as trocas de criptografia e os usuários. De momento Estamos em fase de teste. Actualizações serão feitas de forma contínua!
            </p>
            </p>
           </div>
        </div>
      </div>



      <footer class="text-grey"  style="background-color: #fcfcfc">
        <div class="  espaco mt-5 mx-auto">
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
                      <a class="grey" href="#!">Sobre GoodMixer</a>
                      <br>
                      <a class="grey" href="#!">Carteiras</a>
                      <br>
                      <a class="grey" href="#!">Reporte Erros</a>
                      <br>
                      <a class="" href="#!"></a>
                      <br>
                    </div>
                    <div class="p-2">
                      <h6 class="text-uppercase font-weight-bold ">Social</h6>
                      <hr class="teal accent-3 mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;">
                      <p>
                        <a class="grey" href="#!">Facebook</a>
                        <br>
                        <a class="grey" href="#!">Instagram</a>
                        <br>
                        <a class="grey" href="#!">Telegram</a>
                        <br>
                        <a class="grey" href="#!">Reddit</a>
                        <br>
                      </div>
                      <div class="p-2 d-none d-sm-block">
                        <h6 class="text-uppercase font-weight-bold ">Contacto</h6>
                        <hr class="teal accent-3 mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;">
                        <p>
                          <a class="grey"></i>info@example.com</a></p>
                          <p>
                            <a class="grey"></i>Maputo, Mocambique</a></p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </footer>


                <script>

                  function calcB() {
                    btc = document.getElementById("Bitcoin").value;
                            //mzn = document.getElementById("Mzn").value;
                            mzn="<?php echo $pricebtc ?>";
                            document.getElementById("Mzn").value= y=(btc*mzn*69).toFixed(8);
                          }
                          function calcM() {
                           // btc = document.getElementById("Bitcoin").value;
                           mzn = document.getElementById("Mzn").value;
                           btc="<?php echo $pricebtc ?>";
                           document.getElementById("Bitcoin").value = x=((mzn/69)/btc).toFixed(8);
                         }
                       </script>
                     </body>

                     </html>