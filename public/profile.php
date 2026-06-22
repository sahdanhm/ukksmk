<?php $data = $otool->showSingleData('member', $_SESSION['user']['id']);
$data = $data[0];
?>
<section class="vh-100" style="background-color: #f4f5f7;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col col-lg-6 mb-4 mb-lg-0">
                <div class="card mb-3" style="border-radius: .5rem;">
                    <div class="card-body p-4">
                        <h6>Your Profile Information</h6>
                        <hr class="mt-0 mb-4">
                        <div class="row pt-1">
                            <div class="col-6 mb-3">
                                <h6>Name</h6>
                                <p class="text-muted"><?= $data['name'] ?></p>
                            </div>
                            <div class="col-6 mb-3">
                                <h6>Contact</h6>
                                <p class="text-muted"><?= $data['contact'] ?></p>
                            </div>
                            <div class="col-6 mb-3">
                                <h6>Username</h6>
                                <p class="text-muted"><?= $data['username'] ?></p>
                            </div>
                            <div class="col-6 mb-3">
                                <h6>Password</h6>
                                <p class="text-muted"><?= $data['password'] ?></p>
                            </div>
                            <div class="col-6 mb-3">
                                <h6>Sex</h6>
                                <p class="text-muted"><?= $data['sex'] ?></p>
                            </div>
                            <div class="col-6 mb-3">
                                <h6>Address</h6>
                                <p class="text-muted"><?= $data['address'] ?></p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="public/log/logout.php" class="btn btn-danger ms-0">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>