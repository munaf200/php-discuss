
<h2 class=" pb-4 pt-4 ">Ask a Question</h2>

<form class="row g-3 col-6 " action="./Server/request.php" method="post">
  <div class="col-md-12">
     <div class="col-md-12">
    <input type="text" class="form-control mb-2" name="title" placeholder="Enter Your Title">
  </div>
     <textarea class="form-control" name="desc" id="" placeholder="Type Your Description"></textarea>
  </div>
<div>
    
  <select class="form-select" name="category" aria-label="Default select example">
  <option selected>Select Category</option>

    <?php 
    $cat =$conn->prepare("select * from categories");
    $cat->execute();
    $res = $cat->fetchAll();
    
    foreach($res as $row){
        echo '<option value='.$row['id'].'>'.$row['name'].'</option>';
    }
    ?>
  
  <!-- <option value="3">Three</option> -->
</select>
</div>

  
  <div class="col-12">
    <button type="submit" name="ask" class="btn btn-primary form-control mt-2">Ask Question</button>
  </div>
</form>

<div class="mt-3 offset-sm-1">


 </div>