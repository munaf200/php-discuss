<h2 class="offset-sm-5 pb-4 pt-2 ">Sign Up</h2>
<form class="row g-3 col-8 offset-sm-2" action="./Server/request.php" method="post">
      <div class="col-12">
    <label for="inputAddress2" class="form-label">Username</label>
    <input type="text" class="form-control" name="username"  placeholder="Enter Username">
  </div>
  <div class="col-md-12">
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" class="form-control" name="email" placeholder="Enter Email">
  </div>
  <div class="col-md-12">
    <label for="inputPassword4" class="form-label">Password</label>
    <input type="password" class="form-control" name="pass" placeholder="Enter Password">
  </div>
  <div class="col-12">
    <label for="inputAddress" class="form-label">Address</label>
    <input type="text" class="form-control" name="address" id="inputAddress" placeholder="1234 Main St">
  </div>

  
  <div class="col-12">
    <button type="submit" name="signup" class="btn btn-primary form-control mt-3">Sign Up</button>
  </div>
</form>