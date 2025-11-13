<?php include './header.php'; ?>
<section class="shop spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3">
                <div class="shop__sidebar">
                    <div class="sidebar__categories">
                        <div class="section-title">
                            <h4>Categories</h4>
                        </div>
                        <div class="categories__accordion">
                            <div class="accordion" id="accordionExample">
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" data-target="#collapseTwo">Jewellery</a>
                                    </div>
                                    <div id="collapseTwo" class="collapse" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <ul>
                                                <li><a href="ring.php">Ring</a></li>
                                                <li><a href="Earring.php">Ear Rings</a></li>
                                                <li><a href="Necklace.php">Necklace</a></li>
                                                <li><a href="Bracelet.php">Bracelet</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" data-target="#collapseFive">Cosmetic</a>
                                    </div>
                                    <div id="collapseFive" class="collapse" data-parent="#accordionExample">
                                        <div class="card-body">
                                        <ul>
                                                <li><a href="Haircare.php">Haircare</a></li>
                                                <li><a href="Skincare.php">Skincare</a></li>
                                                <li><a href="MakeupTools.php">MakeupTools</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

        <div class="sidebar__sizes">
                    </div>
                </div>
            </div>
            <div class="col-lg-9 col-md-9">
                <div class="row" id="olddata">
                    <?php
                    $querry = "SELECT * FROM `product`";
                    $results = mysqli_query($con, $querry);
                    while ($row = mysqli_fetch_assoc($results)) { ?>
                        <div class="col-md-4 col-sm-6 mix women shadow mb-5">
                            <div class="product__item">
                                <div class="product__item__pic set-bg" data-setbg="./admin/upload/<?php echo $row['product_img'] ?>">
                                    <div class="label new">New</div>
                                    <ul class="product__hover">
                                        <li><a href="./addtocart.php?pid=<?php echo $row['idd'] ?>"><span class="arrow_expand"></span></a></li>
                                        <li><a href="./shop.php?pid=<?php echo $row['idd'] ?>&pprice=<?php echo $row['product_price'] ?>"><span class="icon_bag_alt"></span></a></li>
                                    </ul>
                                </div>
                                <div class="product__item__text">
                                    <h6><a href="#"><?php echo $row['product_name'] ?></a></h6>
                                    <div class="rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div class="product__price"><?php echo $row['product_price'] ?></div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                </div>
                    </section>
        <?php include './footer.php'; ?>