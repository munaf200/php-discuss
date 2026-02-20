<h2 class="offset-sm-5 pb-4 pt-2 ">Login</h2>
<form class="row g-3 col-8 offset-sm-2" action="./Server/request.php" method="post">
  <div class="col-md-12">
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" class="form-control" name="email" placeholder="Enter Email">
  </div>
  <div class="col-md-12">
    <label for="inputPassword4" class="form-label">Password</label>
    <input type="password" class="form-control" name="pass" placeholder="Enter Password">
  </div>

  
  <div class="col-12">
    <button type="submit" name="login" class="btn btn-primary form-control mt-3">Login In</button>
  </div>
</form>