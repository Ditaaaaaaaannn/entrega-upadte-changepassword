<?php
$this->layout('Layout', ['mainContent' => $this->fetch('Layout')]);
$this->start('mainContent');
$this->insert('Errors/Toasts');
$this->insert('Layout/Header');
?>

<div class="osahan-home-page">
    <div class="p-3 d-none">
        <div class="text-white">
            <div class="title d-flex align-items-center">
                <a class="toggle" href="#">
                    <span></span>
                </a>
                <div class="col-3">
                    <img alt="#" class="img-fluid" src="<?= assets('img/logo.png') ?>">
                </div>
            </div>
        </div>
        <div class="input-group bg-white rounded shadow-sm mt-3">
            <span class="input-group-text bg-transparent border-0 rounded-0"><i class="feather-search"></i></span>
            <input type="text" class="form-control bg-transparent border-0 rounded-0 px-0 shadow-none" placeholder="What are you looking for?" aria-label="What are you looking for?">
        </div>
    </div>
    <div class="bg-custom-primary">
        <div class="container">
            <div class="cat-slider">
                <div class="cat-item px-1 py-3">
                    <a class="bg-white rounded d-block p-2 text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/icons/delivery.png') ?>" class="img-fluid">
                        <p class="m-0 small">Delivery</p>
                    </a>
                </div>
                <div class="cat-item px-1 py-3">
                    <a class="bg-white rounded d-block p-2 text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/icons/pick-up.png') ?>" class="img-fluid">
                        <p class="m-0 small">Pick-up</p>
                    </a>
                </div>
                <div class="cat-item px-1 py-3">
                    <a class="bg-white rounded d-block p-2 text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/icons/mart.png') ?>" class="img-fluid">
                        <p class="m-0 small">Mart</p>
                    </a>
                </div>
                <div class="cat-item px-1 py-3">
                    <a class="bg-white rounded d-block p-2 text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/icons/shops.png') ?>" class="img-fluid">
                        <p class="m-0 small">Shops</p>
                    </a>
                </div>
                <!-- <div class="cat-item px-1 py-3">
                    <a class="bg-white rounded d-block p-2 text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/icons/cash-in.png') ?>" class="img-fluid">
                        <p class="m-0 small">Cash In</p>
                    </a>
                </div>
                <div class="cat-item px-1 py-3">
                    <a class="bg-white rounded d-block p-2 text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/icons/cash-out.png') ?>" class="img-fluid">
                        <p class="m-0 small">Cash Out</p>
                    </a>
                </div> -->
            </div>
        </div>
    </div>
    <div class="bg-white">
        <div class="container">
            <div class="offer-slider">
                <div class="cat-item px-1 py-3">
                    <a class="d-block text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/ads.png') ?>" class="img-fluid rounded">
                    </a>
                </div>
                <div class="cat-item px-1 py-3">
                    <a class="d-block text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/ads.png') ?>" class="img-fluid rounded">
                    </a>
                </div>
                <div class="cat-item px-1 py-3">
                    <a class="d-block text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/ads.png') ?>" class="img-fluid rounded">
                    </a>
                </div>
                <div class="cat-item px-1 py-3">
                    <a class="d-block text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/ads.png') ?>" class="img-fluid rounded">
                    </a>
                </div>
                <div class="cat-item px-1 py-3">
                    <a class="d-block text-center shadow-sm" href="trending.html">
                        <img alt="#" src="<?= assets('img/ads.png') ?>" class="img-fluid rounded">
                    </a>
                </div>
            </div>
        </div>
    </div>


    <div class="container mb-5 pb-2">
        <ul class="nav nav-tabs mt-2" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="gingoog-city-tab" data-bs-toggle="tab" data-bs-target="#gingoog-city-tab-pane" type="button" role="tab" aria-controls="gingoog-city-tab-pane" aria-selected="true">Gingoog City</button>
            </li>
        </ul>
        <div class="tab-content bg-white px-3" id="myTabContent">
            <div class="tab-pane fade show active" id="gingoog-city-tab-pane" role="tabpanel" aria-labelledby="gingoog-city-tab" tabindex="0">
                <div class="pt-4 pb-2 title d-flex align-items-center">
                    <h5 class="m-0">Popular</h5>
                    <a class="fw-bold ms-auto" href="trending.html">View all <i class="feather-chevrons-right"></i></a>
                </div>
                <div class="trending-slider">
                    <div class="osahan-slider-item">
                        <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                            <div class="list-card-image">
                                <a href="restaurant.html">
                                    <img alt="#" src="<?= assets('img/products/e18d5788_251114163236.png') ?>" class="img-fluid item-img w-100">
                                </a>
                            </div>
                            <div class="p-3 position-relative">
                                <div class="list-card-body">
                                    <h6 class="mb-1">
                                        <a href="restaurant.html" class="text-black">1 - pc. Chickenjoy Solo</a>
                                    </h6>
                                </div>
                                <div class="list-card-badge">
                                    <small>&#8369;96.00</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="py-3 title d-flex align-items-center">
                    <h5 class="m-0">Shops</h5>
                    <a class="fw-bold ms-auto" href="most_popular.html">26 places <i class="feather-chevrons-right"></i></a>
                </div>
                <div class="most_popular">
                    <div class="row">
                        <div class="col-md-3 pb-3">
                            <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                                <div class="list-card-image">
                                    <div class="star position-absolute">
                                        <span class="badge text-bg-success">Open</span>
                                    </div>
                                    <div class="favourite-heart text-danger position-absolute rounded-circle">
                                        <a href="#"><i class="feather-heart"></i></a>
                                    </div>
                                    <a href="restaurant.html">
                                        <img alt="#" src="<?= assets('img/merchants/jollibee.png') ?>" class="img-fluid item-img w-100">
                                    </a>
                                </div>
                                <div class="p-3 position-relative">
                                    <div class="list-card-body">
                                        <h6 class="mb-1"><a href="restaurant.html" class="text-black">Jollibee</a>
                                        </h6>
                                        <p class="text-gray mb-1 rating">
                                        </p>
                                        <ul class="rating-stars list-unstyled">
                                            <li>
                                                <i class="feather-star star_active"></i>
                                                <i class="feather-star star_active"></i>
                                                <i class="feather-star star_active"></i>
                                                <i class="feather-star star_active"></i>
                                                <i class="feather-star"></i>
                                            </li>
                                        </ul>
                                        <p></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm">
                                <div class="list-card-image">
                                    <div class="star position-absolute"><span class="badge text-bg-success"><i
                                                class="feather-star"></i> 3.1 (300+)</span></div>
                                    <div class="favourite-heart text-danger position-absolute rounded-circle"><a href="#"><i
                                                class="feather-heart"></i></a></div>
                                    <div class="member-plan position-absolute"><span
                                            class="badge text-bg-dark">Promoted</span></div>
                                    <a href="restaurant.html">
                                        <img alt="#" src="img/popular1.png" class="img-fluid item-img w-100">
                                    </a>
                                </div>
                                <div class="p-3 position-relative">
                                    <div class="list-card-body">
                                        <h6 class="mb-1"><a href="restaurant.html" class="text-black">The osahan Restaurant
                                            </a>
                                        </h6>
                                        <p class="text-gray mb-1 small">• North • Hamburgers</p>
                                        <p class="text-gray mb-1 rating">
                                        </p>
                                        <ul class="rating-stars list-unstyled">
                                            <li>
                                                <i class="feather-star star_active"></i>
                                                <i class="feather-star star_active"></i>
                                                <i class="feather-star star_active"></i>
                                                <i class="feather-star star_active"></i>
                                                <i class="feather-star"></i>
                                            </li>
                                        </ul>
                                        <p></p>
                                    </div>
                                    <div class="list-card-badge">
                                        <span class="badge text-bg-danger">OFFER</span> <small>65% OSAHAN50</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->insert('Layout/Footer');
$this->insert('Layout/Navigation');
$this->stop();
?>