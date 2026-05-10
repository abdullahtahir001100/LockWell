<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home-Transport</title>
    <?php include_once('includes/site-master.php') ?>
</head>
<body>
<?php include_once('includes/header.php') ?>
<!-- ============mini-banner ==========-->
<section class="mini-banner">
<div class="contain">
    <div class="cntnt">
        <h2>Price Estimation</h2>
        <h5>Home | Price Estimation</h5>
    </div>
</div>
    <div class="banner-shape">
        <img src="images/shape4.png" alt="">
    </div>
</section>
<!-- ============================calculator====================== -->
<section class="apply-content calculator">
    <div class="contain">
        <div class="flex">
            <div class="col col2">
                <div class="inside">
                    <form action="">
                        <div class="form-heading">
                            <h1>Get Online Estimate</h1>
                        </div>
                        <h2>Moving in the UK</h2>
                        <p class="lower">
                            <label for="move-amount">
                                Amount to move
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <select name="move" id="move-amount" class="country_to_state country_select">
                                <option value="">Select No. of rooms</option>
                                <option value="AM">1 Rooms</option>
                                <option value="PK">2 Rooms</option>
                                <option value="IN">3 Rooms</option>
                                <option value="BN">4 Rooms</option>
                                <option value="CH">5 Rooms</option>
                            </select>
                        </p>
                       <div class="half ">
                            <div class="inner">
                            <label for="postcode">
                            Postcode
                            <abbr class="required" title="required">*</abbr>
                        </label>
                                <input type="text" class="input-text" name="p-from" id="p-from" placeholder="From" value>
                            </div>
                            <div class="inner">
                            <label for="postcode">
                            Postcode
                            <abbr class="required" title="required">*</abbr>
                        </label>
                            <input type="text" class="input-text" name="p-to" id="p-to" placeholder="To" value>
                            </div>
                       </div>
                        <div class="box">
                            <label for="move">
                                Move Date
                                <abbr class="required" title="required">*</abbr>
                            </label>
                         <input type="text" class="input-text datepicker" placeholder="DD/MM/YYYYY">
                        </div>
                       <div class="cta">
                        <a href="estimate.php" class="webBtn colorBtn">Get Price Now</a>
                       </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========bottom -->
<section class="about-bottom">
    <div class="contain">
        <div class="flex">
            <div class="col">
                <div class="inner">
                    <div class="image">
                        <img src="images/smartphone.png" alt="">
                    </div>
                    <div class="detail-heading">
                        <h3>Have a question? call us now</h3>
                    </div>
                    <div class="detail-cntnt">
                        <a href="tel:+351 910 972 427">
                            +(03) 0106 387 4456
                        </a><br>
                        <a href="tel:+351 910 972 427">
                            +(03) 0106 387 4456
                        </a>
                    </div>
                    <div class="btn">
                        <a href="contact.php" class="webBtn colorBtn">Contact Us</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="inner">
                    <div class="image">
                        <img src="images/topemail.png" alt="">
                    </div>
                    <div class="detail-heading">
                        <h3>Need support? Drop us an email</h3>
                    </div>
                    <div class="detail-cntnt">
                        <a href="mailto:example@gmail.com">
                            company@domainname.com
                        </a>
                        <a href="mailto:example@gmail.com">
                            support@domainname.com
                        </a>
                    </div>
                    <div class="btn">
                        <a href="quote.php" class="webBtn colorBtn">Get A Quote</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="inner">
                    <div class="image">
                        <img src="images/clock.png" alt="">
                    </div>
                    <div class="detail-heading">
                        <h3>We are open on</h3>
                    </div>
                    <div class="detail-cntnt">
                        <p>
                            Contact Us 24/7 
                        </p>
                        <p>(average email response time < 30 mins) </p>
                        
                    </div>
                    <div class="btn">
                        <a href="about.php" class="webBtn colorBtn">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =======================cta============= -->
<?php include_once('includes/footer.php') ?>
</body>
</html>