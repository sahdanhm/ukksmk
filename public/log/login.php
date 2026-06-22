<section class="j my-5">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center h-100">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <h1 class="text-center mb-4">Hello</h1>
                <p>
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Beatae voluptatem deserunt at tenetur aliquid, tempore ea culpa modi? Iure, delectus aperiam. Accusamus atque odit iusto saepe vel et sequi alias.
                </p>

            </div>
            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1 align-self-center">
                <form action="public/log/login-check.php" method="post">
                    <div class="form-floating mb-3">
                        <input name="username" type="text" class="form-control" id="floatingInput" placeholder="" required>
                        <label for="floatingInput">Username</label>
                    </div>
                    <div class="form-floating">
                        <input name="password" type="password" class="form-control" id="floatingPassword" placeholder="" required>
                        <label for="floatingPassword">Password</label>
                    </div>

                    <!-- <div class="d-flex justify-content-between align-items-center mt-4">
                        Checkbox
                        <div class="form-check mb-0">
                            <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3" />
                            <label class="form-check-label" for="form2Example3">
                                Remember me
                            </label>
                        </div>
                        <a href="#!" class="text-body">Forgot password?</a>
                    </div> -->

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" class="btn btn-primary btn-lg"
                            name="submit">Login</button>
                        <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account? <a href="index.php?page=register"
                                class="link-danger">Register</a></p>
                    </div>

                </form>
                <?php if (isset($_SESSION["loginfailed"])) { ?>
                    <div class="alert alert-danger text-center d-block">
                        <?= $_SESSION['loginfailed'] ?>
                    </div>
                <?php unset($_SESSION['loginfailed']);
                } ?>
            </div>
        </div>
    </div>

</section>
</body>

</html>