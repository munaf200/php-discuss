

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    include "./Client/common.php";
    ?>
</head>
<body>
    <div class="container">
<?php
include "./Client/header.php";
include "./Server/db.php";


if(isset($_GET['signup'])){
    include "./Client/signup.php";
}else if(isset($_GET['login'])){
    include "./Client/login.php";

}
else if(isset($_GET['logout'])){
   session_unset();
   header("location:./");

}
else if(isset($_GET['q-detail'])){
    include "./Client/question-details.php";
  
}else if(isset($_GET['ask-q'])){
    include "./Client/add-question.php";
  
}else if(isset($_GET['cat'])){
    // include "./Client/add-question.php";
    include "./Client/questions.php";

  
}else if(isset($_GET['my-q'])){
    // include "./Client/add-question.php";
    include "./Client/questions.php";
  
}else if(isset($_GET['d-my-q'])){
    // include "./Client/add-question.php";
    include "./Client/questions.php";
  
}else if(isset($_GET['latest'])){
    // include "./Client/add-question.php";
    include "./Client/questions.php";
  
}else if(isset($_GET['search'])){
    // include "./Client/add-question.php";
    include "./Client/questions.php";
  
}else{
    include "./Client/questions.php";
}
?>
</div>
</body>
</html>