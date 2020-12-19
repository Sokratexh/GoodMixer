<div class="container mt-5">
  <div class="col-md-12">
    <a class="font-weight-bold josefin"><h1>Pedidos </h1></a>
  </div>
</div>

<div class="container">
 <table class="table table-bordered mt-5">
  <thead>
    <tr>
      <th scope="col">Data</th>
      <th scope="col">Quantia</th>
      <th scope="col">Confirmações</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $i=0;
     $email = $_SESSION['loginpasso']['email'];
     $query = $this->db->get_where('venda', array('email' => $email));
      foreach ($query->result() as $value): 
        if ($i==10)break; 
        $i++;
        ?>
    <tr> 
    <th><?php echo $value->data; ?></th>
    <td><?php echo $value->valorbtc; ?></td>
    <td><?php echo $value->confirmacoes; ?></td>
  </tr>
<?php endforeach; ?>
</tbody>
</table>

</div>


<footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
  <div class="container mt-2">
    <div class="col-md-12">
      <div class="text-center mb-1">
        <a>GoodMixer 2020</a>
      </div>
    </div>
  </div>
</footer>
</body>
</html>