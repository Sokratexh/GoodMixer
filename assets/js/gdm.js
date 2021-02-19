             function startLiveUpdate(){

              const textViewCont = document.getElementById('btcpreco');

              setInterval(function(){

                fetch("<?php echo base_url('../../application/views/includes/apibtc.php');?>").then(function(response){
                  const exemplo = response.json();
                  return exemplo;

                }).then(function(data){
                  btcpreco.textContent = data.btcpreco;
                }).catch(function(error){
                  console.log(error);
                });


              },5000);

              setInterval(function(){

                fetch("<?php echo base_url('application/views/includes/apiltc.php');?>").then(function(response){
                  return response.json();
                }).then(function(dataltc){
                  ltcpreco.textContent = dataltc.ltcpreco;
                }).catch(function(error){
                  console.log(error);
                });
              },5000);

              setInterval(function(){

                fetch("<?php echo base_url('application/views/includes/apieth.php');?>").then(function(response){
                  return response.json();
                }).then(function(dataeth){
                  ethpreco.textContent = dataeth.ethpreco;
                }).catch(function(error){
                  console.log(error);
                });
              },5000);

              setInterval(function(){

                fetch("<?php echo base_url('application/views/includes/apibch.php');?>").then(function(response){
                  return response.json();
                }).then(function(databch){
                  bchpreco.textContent = databch.bchpreco;
                }).catch(function(error){
                  console.log(error);
                });
              },5000);

            }


            document.addEventListener('DOMContentLoaded', function(){
              startLiveUpdate();
            });

          
          function calcB() {

              btc = document.getElementById("Bitcoin").value;
              mzn = exemplo;
              document.getElementById("Mzn").value = y = (btc*mzn*74.4).toFixed(2);
            }

            function calcM(exemplo) {
              mzn = document.getElementById("Mzn").value;
              btc = exemplo;
              document.getElementById("Bitcoin").value = x = ((mzn/74.4)/btc).toFixed(8);
            }