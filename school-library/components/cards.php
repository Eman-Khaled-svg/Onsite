<!-- cards -->
<div class="container my-5">
  <div class="row g-4 justify-content-evenly">
    <?php
    include './inc/data.php';   

    foreach($data as $id=> $carddata){
    ?>
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex text-center">
        <div class="card shadow-lg rounded-3 w-100">
          <img src="./img/<?php echo $carddata['img'] ?>" 
               class="card-img-top" 
               alt="<?php echo $carddata['title'] ?>" 
               style="object-fit: cover; height: 250px;">
          <div class="card-body bg-dark text-white d-flex flex-column">
            <h5 class="card-title mb-3"><?php echo $carddata['title'] ?></h5>
            <p class="card-text flex-grow-1"><?php echo $carddata['desc']?></p>
           <a href="components/details.php?id=<?php echo $carddata['id']?>" class="btn btn-outline-info mt-auto">Learn more</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>
