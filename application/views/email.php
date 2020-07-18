    <form method="post" action="<?php base_url(); ?>email/enviar">
    <div class="text-center text-info josefin">
                <h3>GoodMixer</h3>
            </div>
            <div class="row justify-content-center mt-3">
                <div class="col-sm-3">
                    <!--   <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>-->

                    <input type="email" class="form-control mb-2" id="para" name="to" placeholder="Email_Destino" required>
                    <!--<label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>-->
                    <input type="text" class="form-control mb-3" id="password" name="subject" placeholder="Subject" required>

                    <input type="text" class="form-control mb-2" id="email" name="message" placeholder="Mensagem" required>

                    <button type="submit" class="btn btn-info btn-block mb-3">Sign in</button>
                    <div class="justify-content-center">Nao tens uma conta?<a class="pacifico text-info"> Regista-te</a></div>
                </div>
            </div>
            <div class="d-flex justify-content-center">
                <div class="col-6 shadow-sm p-3 mb-5 bg-white rounded mt-5">Small shadow</div>
            </div>
        </form>