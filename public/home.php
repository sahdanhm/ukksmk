<section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
    <div class="container">
        <div class="row">

            <div class="col-lg-8 col-12 mx-auto">
                <h1 class="text-white text-center">Read. Learn. Enjoy.</h1>

                <h6 class="text-center">"Today a reader, tomorrow a leader." – Margaret Fuller</h6>

                <form method="get" action="index.php" class="custom-form mt-4 pt-2 mb-lg-0 mb-5" role="search">
                    <div class="input-group input-group-lg">
                        <input type="text" name="page" value="books" hidden>
                        <span class="input-group-text bi-search" id="basic-addon1">

                        </span>

                        <input name="search" type="search" class="form-control" id="search"
                            placeholder="Bumi Manusia, One Piece, Sun Tzu ..." aria-label="Search" autofocus>

                        <button type="submit" class="form-control">Search</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>


<section class="featured-section">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-4 col-12 mb-4 mb-lg-0">
                <div class="custom-block bg-white shadow-lg">

                    <div class="d-flex">
                        <div>
                            <h5 class="mb-2">Best Books</h5>

                            <p class="mb-0">You can borrow the best book which've ever exist. Once you read
                                it, it will make your thought & knowledge different.</p>
                        </div>

                    </div>

                    <img src="assets/img/bookheader2.png" class="custom-block-image img-fluid" alt="">

                </div>
            </div>

            <div class="col-lg-6 col-12">
                <div class="custom-block custom-block-overlay">
                    <div class="d-flex flex-column h-100">
                        <img src="assets/img/library2.jpg" class="custom-block-image img-fluid" alt="">

                        <div class="custom-block-overlay-text d-flex">
                            <div>
                                <h5 class="text-white mb-2">About Us</h5>

                                <p class="text-white">We have a lot collection of books. Which you can borrow it
                                    freely and absorb the greatest idea from them.</p>

                                <a href="index.php?page=company-profile" class="btn custom-btn mt-2 mt-lg-3">Read More</a>
                            </div>

                        </div>

                        <div class="social-share d-flex">
                            <p class="text-white me-4">Social Media:</p>

                            <ul class="social-icon">
                                <li class="social-icon-item">
                                    <a target="_blank" href="https://api.whatsapp.com/send?phone=6285183138321&text=Hi%20sir!"
                                        class="social-icon-link bi-whatsapp"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a target="_blank" href="https://www.facebook.com/Syahdan0887/"
                                        class="social-icon-link bi-facebook"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a target="_blank" href="https://www.instagram.com/sahdanhm/"
                                        class="social-icon-link bi-instagram"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a target="_blank" href="https://x.com/sahdanhm" class="social-icon-link bi-twitter-x"></a>
                                </li>
                            </ul>
                        </div>

                        <div class="section-overlay"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="explore-section section-padding" id="section_2">
    <div class="container">

        <div class="col-12 text-center">
            <h2 class="mb-4">Browse Books</h1>
        </div>

    </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="design-tab" data-bs-toggle="tab"
                        data-bs-target="#design-tab-pane" type="button" role="tab"
                        aria-controls="design-tab-pane" aria-selected="true">Top Borrowed</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="finance-tab" data-bs-toggle="tab"
                        data-bs-target="#finance-tab-pane" type="button" role="tab"
                        aria-controls="finance-tab-pane" aria-selected="false">Browse By Category</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="marketing-tab" data-bs-toggle="tab"
                        data-bs-target="#marketing-tab-pane" type="button" role="tab"
                        aria-controls="marketing-tab-pane" aria-selected="false">Browse By Author</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="education-tab" data-bs-toggle="tab"
                        data-bs-target="#education-tab-pane" type="button" role="tab"
                        aria-controls="education-tab-pane" aria-selected="false">Borwse By Publisher</button>
                </li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="row">

            <div class="col-12">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="design-tab-pane" role="tabpanel"
                        aria-labelledby="design-tab" tabindex="0">
                        <div class="row">
                            <?php
                            foreach ($obook->showTopBooks() as $showbook) {
                            ?>
                                <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0 position-relative">
                                    <div class="custom-block bg-white shadow-lg ">

                                        <div class="d-flex">
                                            <div>
                                                <h5 class="mb-2"><?= $showbook['title'] ?></h5>

                                                <p class="mb-0"><?= $showbook['author'] ?></p>
                                            </div>

                                            <span class="badge bg-design rounded-pill ms-auto"><?= $showbook['borrow_sum'] ?></span>
                                        </div>

                                        <img src="assets/img/books/<?= $showbook['coverimg'] ?>"
                                            class="custom-block-image img-fluid" alt="">

                                    </div>
                                    <a href="index.php?page=book-detail&id=<?= $showbook['id'] ?>" class="stretched-link"></a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="finance-tab-pane" role="tabpanel"
                        aria-labelledby="finance-tab" tabindex="0">
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <?php
                            foreach ($otool->showAllData('category') as $showcategory) {
                            ?>
                                <a href="index.php?page=books&sbcategory=<?= $showcategory['name'] ?>" class="btn btn-outline-dark rounded-pill"><?= $showcategory['name'] ?></a>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="marketing-tab-pane" role="tabpanel"
                        aria-labelledby="marketing-tab" tabindex="0">
                        <div class="d-flex justify-content-center w-100 pt-5">
                            <form action="index.php" method="get" class="w-50 d-flex">
                                <input type="text" name="page" value="books" hidden>
                                <input type="text" class="form-control form-control-lg shadow-none w-100 rounded-end-0 rounded-start-pill ps-4" placeholder="Search author..." name="sbauthor">
                                <button type="submit" class="btn btn-lg btn-outline-secondary rounded-start-0 rounded-end-pill">
                                    <li class="fa fa-search"></li>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="education-tab-pane" role="tabpanel"
                        aria-labelledby="education-tab" tabindex="0">
                        <div class="d-flex justify-content-center w-100 pt-5">
                            <form action="index.php" method="get" class="w-50 d-flex">
                                <input type="text" name="page" value="books" hidden>
                                <input type="text" class="form-control form-control-lg shadow-none w-100 rounded-end-0 rounded-start-pill ps-4" placeholder="Search publisher..." name="sbpublisher">
                                <button type="submit" class="btn btn-lg btn-outline-secondary rounded-start-0 rounded-end-pill">
                                    <li class="fa fa-search"></li>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
</section>


<section class="timeline-section section-padding" id="section_3">
    <div class="section-overlay"></div>

    <div class="container">
        <div class="row">

            <div class="col-12 text-center">
                <h2 class="text-white mb-4">How to Borrow a Book</h1>
            </div>

            <div class="col-lg-10 col-12 mx-auto">
                <div class="timeline-container">
                    <ul class="vertical-scrollable-timeline" id="vertical-scrollable-timeline">
                        <div class="list-progress">
                            <div class="inner"></div>
                        </div>

                        <li>
                            <h4 class="text-white mb-3">Search & Choose a book</h4>

                            <p class="text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                Reiciendis, cumque magnam? Sequi, cupiditate quibusdam alias illum sed esse ad
                                dignissimos libero sunt, quisquam numquam aliquam? Voluptas, accusamus omnis?
                            </p>

                            <div class="icon-holder">
                                <i class="bi-search"></i>
                            </div>
                        </li>

                        <li>
                            <h4 class="text-white mb-3">Borrow it</h4>

                            <p class="text-white">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sint
                                animi necessitatibus aperiam repudiandae nam omnis est vel quo, nihil repellat
                                quia velit error modi earum similique odit labore. Doloremque, repudiandae?</p>

                            <div class="icon-holder">
                                <i class="bi-bookmark"></i>
                            </div>
                        </li>

                        <li>
                            <h4 class="text-white mb-3">Read &amp; Enjoy</h4>

                            <p class="text-white">Lorem, ipsum dolor sit amet consectetur adipisicing elit.
                                Animi vero quisquam, rem assumenda similique voluptas distinctio, iste est hic
                                eveniet debitis ut ducimus beatae id? Quam culpa deleniti officiis autem?</p>

                            <div class="icon-holder">
                                <i class="bi-book"></i>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-12 text-center mt-5">
                <p class="text-white">
                    Want to learn more?
                    <a href="https://youtu.be/YyBfMY3_dKg?si=qqs0ks7niyM0kZ0Z" target="_blank" class="btn custom-btn custom-border-btn ms-3">Check out Youtube</a>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="contact-section section-padding section-bg" id="section_4">
    <div class="container">
        <div class="row">

            <div class="col-lg-12 col-12 text-center">
                <h2 class="mb-5">Get in touch</h2>
            </div>

            <div class="col-lg-5 col-12 mb-4 mb-lg-0">
                <iframe class="google-map"
                    src="https://www.google.com/maps/embed/v1/place?q=smk+managga+pratama&key=AIzaSyBFw0Qbyq9zTFTd-tUY6dZWTgaQzuU17R8"
                    width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg- mb-md-0 ms-auto">
                <h4 class="mb-3">Location</h4>

                <p>Jl. Bojong Tengah No.2D Desa/Kelurahan Cipedes Kecamatan Cipedes Kota Tasikmalaya</p>
            </div>

            <div class="col-lg-2 col-md-6 col-12 mx-auto">
                <h4 class="mb-3">Contact</h4>

                <a target="_blank" href="https://www.instagram.com/sahdanhm/">
                    <p class="d-flex align-items-center mb-1">
                        <span class="me-2"><i class="bi-instagram"></i></span>
                        <small>sahdanhm</small>
                    </p>
                </a>

                <a target="_blank" href="https://www.facebook.com/Syahdan0887/">
                    <p class="d-flex align-items-center mb-1">
                        <span class="me-2"><i class="bi-facebook"></i></span>
                        <small>Syahdan</small>
                    </p>
                </a>

                <a target="_blank" href="https://x.com/sahdanhm">
                    <p class="d-flex align-items-center mb-1">
                        <span class="me-2"><i class="bi-twitter-x"></i></span>
                        <small>sahdanhm</small>
                    </p>
                </a>

                <a target="_blank" href="https://api.whatsapp.com/send?phone=6285183138321&text=Hi%20sir!">
                    <p class="d-flex align-items-center mb-1">
                        <span class="me-2"><i class="bi-whatsapp"></i></span>
                        <small>0812-2406-6288</small>
                    </p>
                </a>

                <a target="_blank" href="mailto:sahdanhusna057@gmail.com">
                    <p class="d-flex align-items-center">
                        <span class="me-2"><i class="bi-envelope"></i></span>
                        <small>sahdanhusna057@gmail.com</small>
                    </p>
                </a>


            </div>

        </div>
    </div>
</section>
</main>