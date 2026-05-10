<!-- header -->
 <header class="ease">
    <div class="topNav">
        <div class="contain">
            <div class="flex">
                <div class="colL">
                    <a href="">
                        <div class="img">
                            <img src="images/home.png" alt="">
                        </div>
                        <strong>
                            9170 Millbrook Rd, Newark, IL 60541
                        </strong>
                    </a>
                    <a href="tel:+351 910 972 427">
                        <div class="img">
                            <img src="images/phone-call-1.png" alt="">
                        </div>
                        <strong>+351 910 972 427</strong>
                    </a>
                    <a href="mailto:example@gmail.com">
                        <div class="img">
                            <img src="images/topemail.png" alt="">
                        </div>
                        <strong>example@info.com</strong>
                    </a>
                </div>
                <div class="colR flex">
                    <ul class="social flex">
                        <li>
                            <a href="">
                                <img src="images\social-facebook.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <img src="images\social-instagram.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <img src="images\social-twitter.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <img src="images\social-youtube.svg" alt="">
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="contain">
        <div class="logo">
            <a href="index.php" style="display:block;">
                <img src="images/logo.png" alt="">
            </a>
        </div>
        <div class="toggle">
            <span></span>
        </div>
        <nav class="ease">
            <div nav>
                <ul id="nav">
                    <li >
                        <a class="<?=($page == 'index' || $page == '') ? 'active' : '' ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="" class="<?=($page == 'about') ? 'active' : '' ?>">About Us
                        <i class="fa fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="">
                                <a href="about.php">About Us</a>
                            </li>
                            <li class="">
                                <a href="career.php">Career</a>
                            </li>
                            <li class="">
                                <a href="pay.php">Pay Invoice</a>
                            </li>
                            <li class="">
                                <a href="visit.php">Request Visit</a>
                            </li>
                            <li class="">
                                <a href="blogs.php"> News/Blog</a>
                            </li>
                            <li class="">
                                <a href="quote.php">Get A Quote</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="" class="<?=($page == 'service') ? 'active' : '' ?>">Services
                        <i class="fa fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="">
                                <a href="services.php">International Moving</a>
                            </li>
                            <li class="">
                                <a href="services.php">Moving in UK</a>
                            </li>
                            <li class="">
                                <a href="services.php">Office Relocation</a>
                            </li>
                            <li class="">
                                <a href="serve.php">Storage</a>
                            </li>
                        </ul>
                    </li>
                    <li class="" >
                        <a href="faq.php" class="<?=($page == 'fleet') ? 'active' : '' ?>">FAQ
                        </a>
                    </li>
                    <li class="" >
                        <a href="branches.php" class="<?=($page == 'training') ? 'active' : '' ?>">Branches</a>
                    </li>
                    <li class="">
                        <a href="contact.php" class="<?=($page == 'contact') ? 'active' : '' ?>">Contact</a>
                    </li>
                </ul>
                <div id="cta">
                        <a href="quote.php" class="webBtn colorBtn" class="<?=($page == 'contact') ? 'active' : '' ?>">
                            Free Online Quote
                        </a>
                </div>
            </div>
        </nav>
    </div>
</header>