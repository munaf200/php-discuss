<?php session_start(); ?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="./">
            <img style="height: 70px; width: 90px;" src="./common/download (2).png" alt="">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./">Home</a>
                </li>
                <?php
                // echo $_SESSION['user']['id'];
                if (!isset($_SESSION['user'])) {
                    echo '
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="./?signup=true">Sign Up</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="./?login=true">Login</a>
        </li>
       
        ';
                } else {
                    echo ' <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="./?logout=true">Logout</a>
        </li>
          <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./?ask-q='.$_SESSION['user']['id'].'">Ask a Question</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./?my-q=true">My Question</a>
                </li>';
                }
                ?>
                
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./?latest=true">Latest Question</a>
                </li>

            </ul>
            <form class="d-flex" role="search" action="" method="get">
                <input class="form-control me-2" name="search" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>

<?php 
// if(isset($_GET['search'])){
//     $search = $_GET['search'];
//    $query = $conn->prepare("select * from questions where like `title` = '%$search%");
//    $query->execute();
// }