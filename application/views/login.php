<div class="espaco1 mt-5">
    <div class="container">
        <form method="post" action="<?php base_url(); ?>login/logar">
            <div class="text-center text-info josefin">
                <h3>GoodMixer</h3>
            </div>
            <div class="row justify-content-center mt-3">
                <div class="col-sm-3">
                    <!--   <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>-->

                    <input type="email" class="form-control mb-2" id="email" name="email" placeholder="Numero de telefone ou Email" required>
                    <!--<label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>-->
                    <input type="password" class="form-control mb-3" id="password" name="password" placeholder="Palavra-Passe" required> 

                    <button type="submit" class="btn btn-info btn-block mb-3" id="btx">Sign in</button>
                    <div class="justify-content-center">Não tens uma conta?<a class="pacifico text-info" href="singup"> Regista-te</a></div>
                </div>
            </div>
            <!--<div class="d-flex justify-content-center">
                <div class="col-6 shadow-sm p-3 mb-5 bg-white rounded mt-5">Small shadow</div>
            </div>-->
        </form>
        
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
</footer>
<script>
    $('#btx').on('click', function(){


        const Toast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          onOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

        Toast.fire({
          icon: 'success',
          title: 'lendo...'
      })

    })

</script>
</body>
</html>