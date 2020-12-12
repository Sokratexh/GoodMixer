<div class="espaco"></div>
<div class="container ">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="lead"><strong>Vender</strong><hr></div>
            <form method="post" action="<?php base_url();?>ppassov/gravarVar">
                <div class="row justify-content-center">
                    <div class="col-md-5">
                        <div class="texto5 mt-5 mb-1 lead"><label><strong>Envie fundos para o endereço abaixo</strong></label></div>
                        <input class="form-control mb-3" type="text" value="<?php
                        $email = $_SESSION['loginpasso']['email'];
                        $query = $this->db->get_where('cadusuario', array('email' => $email));
                        foreach ($query->result() as $value) 
                        $endereco = $value->enderecoBlockIo;
                        echo($endereco); 
                        ?>" 
                        placeholder="Bitcoin addres" id="address" name="address" onkeydown="return false;" required="">
                    </div>

              <!--   <div class="input-group mb-3">
                        <input type="text" class="form-control col-md-4" placeholder="Recipient's username" aria-label="Recipient's username" aria-describedby="basic-addon2">
                      <div class="input-group-append col-md-0">
                        <button class="btn btn-outline-secondary" type="button">Copiar</button>
                    </div>
                </div>
            -->
            <div class="col-md-4 mt-5 ml-5">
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
</body>
</html>