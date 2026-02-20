<div class="container mt-4">
<div class="row">

<div class="col-8 mt-2" >
<h3 class="offset-sm-3 col-3" style="margin-bottom: 40px;">Questions</h3>

<?php 
if(isset($_GET['cat'])){
   $c_id= $_GET['cat'];
 $query = $conn->prepare("select * from questions where cat_id = $c_id");

}else if(isset($_GET['my-q'])){
    $uid=$_SESSION['user']['id'];
 $query = $conn->prepare("select * from questions where user_id = $uid");

}else if(isset($_GET['d-my-q']) ){
  $uid=$_SESSION['user']['id'];
 $query1 = $conn->prepare("select * from questions where user_id = $uid");
  $query1->execute();
  $res =$query1->fetchAll();
    $dqid=$_GET['d-my-q'];

foreach($res as $row){
    if($row['id'] == $dqid ){
 $query = $conn->prepare("delete from questions where id = $dqid");
 if($query->execute()){
    header("location:./?my-q=true");
 }
    }
}

}
else if(isset($_GET['latest'])){
    // $uid=$_SESSION['user']['id'];
 $query = $conn->prepare("select * from questions order by id desc");

}
else if(isset($_GET['search'])){
    $search = $_GET['search'];
   $query = $conn->prepare("select * from questions where `title` like  '%$search%'");
//    $query->execute();
}
else{
$query = $conn->prepare("select * from questions");
}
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
<div class="col-4 mt-2" >

<h3 class="col-3" style="margin-bottom: 40px;">Categories</h3>
<?php 
$question = $conn->prepare("select * from categories");
$question->execute();
$res = $question->fetchAll();
foreach($res as $r){
echo '
<div class=" mt-2"  style="border: 1px solid skyblue; padding: 20px;"> <a href="?cat='.$r['id'].'">'.$r['name'].'</a></div>';

}
?>
</div>
</div></div>