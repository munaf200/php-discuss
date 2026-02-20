<div class="container">

<div class="row">
  <div class="col-7">
<?php 
$cat_id = null;
if(isset($_GET['q-detail']) && isset($_SESSION['user'])){
    $id = $_GET['q-detail'];
    $res =$conn->prepare("select * from questions where `id` = $id");
    $res->execute();
    // ;
    $row = $res->fetchAll();
    foreach($row as $res){
$cat_id = $res['cat_id'];
echo '
<h2 class=" pb-4 pt-4 ">Questions Details</h2>

<h4>'.$res['title'] .'</h4>



<p>'.$res['desc'].'</p>
';
    }
    
?>

<form class="row g-3 col-8 " action="./Server/request.php" method="post">
  <div class="col-md-12">
    <input type="hidden" name="q-id" value="<?php echo $_GET['q-detail'] ?>">
    <label for="inputEmail4" class="form-label">Reply : </label>
    <!-- <input type="email" class="form-control" name="email" placeholder="Enter Email"> -->
     <textarea class="form-control" name="reply" id="" placeholder="Type Your Answer"></textarea>
  </div>


  
  <div class="col-12">
    <button type="submit" class="btn btn-primary form-control mt-3">Reply</button>
  </div>
</form>

<div class="mt-3 offset-sm-1">

<h4>Replies :</h4>

<!-- <div class="" style="border-bottom: 1px solid black;"> -->
<?php
$q_id =$_GET['q-detail'];
$fetch = $conn->prepare("select * from answers where `q_id` = '$q_id'");
$fetch->execute();
$res = $fetch->fetchAll();
foreach($res as $row){
    echo '<div class="col-11 pb-2" style="border-bottom: 1px solid black;">' .$row['answer'].'</div>';
    echo "<br>";
}
// echo 



}
else{
    header("location:./");
    }?>
    <!-- </div> -->
</div>






    </div>
    <div class="col-5">
<h2 class=" pb-4 pt-4 ">Related Questions</h2>
<?php 
// echo $cat_id;
$query =$conn->prepare("select * from questions where cat_id = $cat_id and id!=$q_id");
$query->execute();
$res = $query->fetchAll();
foreach($res as $r){
echo '
<div class=" mt-2"  style="border: 1px solid skyblue; padding: 20px; display:flex; justify-content:space-between"> <a href="?q-detail='.$r['id'].'">'.$r['title'].'</a>';
echo isset($_GET['my-q']) ? '<a style="color:red" href="./?d-my-q='.$r['id'].'"> Delete</a>' : Null;
 echo '</div>';

}
?>

</div>
</div>
    </div>