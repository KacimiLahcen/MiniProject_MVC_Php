    <?php
    
$title = "Modify Stagiaire";
ob_start();
// var_dump($stagiaire);
    ?>


<section class="vh-100" style="background-color: #eee;">
  <div class="container h-60">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                <form action="update.php" class="mx-1 mx-md-4" method="post">

                 <div class="d-flex flex-row align-items-center mb-4">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input name="id" type="hidden" id="form3Example1c" class="form-control" value="<?php echo $stagiaire->id ?>"/>
                      <!-- <label class="form-label" for="form3Example1c">ID</label> -->
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input name="nom" type="text" id="form3Example1c" class="form-control" value="<?php echo $stagiaire->nom?>"/>
                      <label class="form-label" for="form3Example1c">NOM</label>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input name="prenom" type="text" id="form3Example3c" class="form-control" value="<?php echo $stagiaire->prenom?>" />
                      <label class="form-label" for="form3Example3c">Prenom</label>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input name="age" type="number" id="form3Example3c" class="form-control" value="<?php echo $stagiaire->age?>" />
                      <label class="form-label" for="form3Example3c">AGE</label>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input name="login" type="text" id="form3Example3c" class="form-control" value="<?php echo $stagiaire->login?>" />
                      <label class="form-label" for="form3Example3c">LOGIN</label>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input name="password" type="password" id="form3Example4c" class="form-control" value="<?php echo $stagiaire->password?>" />
                      <label class="form-label" for="form3Example4c" >Password</label>
                    </div>
                  </div>

         


                  <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                    <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg" value="modify" name="modify">Modify</button>
                  </div>

                </form>

              </div>
              <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">

            
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>





 <?php $content = ob_get_clean(); ?>

<?php include_once 'views/laout.php'; ?>
 