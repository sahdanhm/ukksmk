   <link rel="stylesheet" href="../../assets/css/register-form.css">
<body>
            <div class="d-flex justify-content-center align-items-center mt-5">
                <div class="col-lg-8 col-xl-6">
                    <div class="card rounded-5">
                        <div class="card-body p-4 px-md-5 pt-3">
                            <img src="../../assets/img/logo-white.png" alt="" width="150px">
                            <h3 class="text-center fw-bold mb-5">Sign Up</h3>
                            <form class="row g-3" action="" method="post">

                                <input type="text" name="id" value="<?= $otool->autoId('member','M'); ?>" hidden>

                                <div class="col-md-6">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control form-control-sm" id="name" name="name" placeholder="Justin Kurnia" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="contact" class="form-label">Contact</label>
                                    <input type="number" class="form-control form-control-sm" id="contact" name="contact" placeholder="08123456789" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control form-control-sm" id="username" name="username" title="don't use any symbol ,whitespace, or uppercase letter" placeholder="justink45" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="inputPassword4" class="form-label">Password</label>
                                    <input type="password" class="form-control form-control-sm" id="inputPassword4" name="password" placeholder="Kho23#4y56" required>
                                </div>
                                <div class="col-12">
                                    <label for="inputAddress" class="form-label">Address</label>
                                    <input type="text" class="form-control form-control-sm" id="inputAddress" placeholder="St Justin No.23" name="address" required>
                                </div>
                                <div class="d-flex ">
                                    <div class="form-check me-5">
                                        <input class="form-check-input" type="radio" name="sex" id="male" value="male" required>
                                        <label class="form-check-label" for="male">
                                            Male
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="sex" id="female" value="female" required>
                                        <label class="form-check-label" for="female">
                                            Female
                                        </label>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button type="submit" class="btn btn-primary" name="submit">Sign Up</button>
                                    <span><a href="index.php?page=login" >&laquo;Login</a></span>
                                </div>
                            </form>
                            <?php
                            if (isset($_POST['submit'])) {
                                $id = $_POST['id'];
                                $name = $_POST['name'];
                                $username = $_POST['username'];
                                $password = $_POST['password'];
                                $sex = $_POST['sex'];
                                $address = $_POST['address'];
                                $contact = $_POST['contact'];
                                $status = 'active';
                                
                                $omember->inputMember($id, $name, $username, $password, $sex, $address, $contact, $status);
                                $_SESSION['user'] = [
                                    'id' => $id,
                                    'name' => $name,
                                    'username' => $username
                                ];
                                echo '<meta http-equiv="refresh" content="0; url=./">';
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
</body>

</html>