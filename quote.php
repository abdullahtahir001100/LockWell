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
            <h2>Get A Quote</h2>
            <h5>Home | Quote</h5>
        </div>
    </div>
    <div class="banner-shape">
            <img src="images/shape4.png" alt="">
        </div>
</section>
<!-- ---------------get-quote -->
<section class="apply-content">
    <div class="contain">
        <div class="flex">
            <div class="col col2">
                <div class="inside">
                    <form action="">
                        <div class="form-heading">
                            <h1>Free Online Quote</h1>
                        </div>
                            <h2>Get Started</h2>
                       <div class="half">
                            <div class="inner">
                                <label for="first-name" class>
                                    First Name
                                    <abbr class="required" title="required">*</abbr>
                                </label>
                                <input type="text" class="input-text" name="first-name" id="driver-first-name" placeholder>
                            </div>
                            <div class="inner">
                                <label for="last-name">
                                    Last Name
                                    <abbr class="required" title="required">*</abbr>
                                </label>
                                <input type="text" class="input-text" name="last-name" id="last-name" placeholder value>
                            </div>
                       </div>
                       <div class="half ">
                            <div class="inner">
                                <label for="your-email">
                                    Your Email
                                    <abbr class="required" title="required">*</abbr>
                                </label>
                                <input type="email" class="input-text" name="your-email" id="your-email" placeholder value>
                            </div>
                            <div class="inner">
                                <label for="your-phone">
                                    Phone
                                    <abbr class="required" title="required">*</abbr>
                                </label>
                                <input type="tel" class="input-text" name="your-phone" id="your-phone" placeholder value>
                            </div>
                       </div>
                       <p class="lower">
                            <label for="freight-Type">
                                Freight Type
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <select name="freight-Type" id="freight-Type" class="country_to_state country_select">
                                <option value="">Select type…</option>
                                <option value="AM">Road Transportation</option>
                                <option value="PK">Air Transportation</option>
                                <option value="IN">see Transportation</option>
                                <option value="BN">Bangladaish</option>
                                <option value="CH">Warehousing</option>
                            </select>
                        </p>
                        <p>
                            <label for="">
                                Gross Weight (KG)
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="driver-address-1" id="driver-address-1" placeholder="Street Address" value>
                       </p>
                       <div class="half ">
                            <div class="inner">
                                <label for="departure">
                                    Departure
                                    <abbr class="required" title="required">*</abbr>
                                </label>
                                <input type="tel" class="input-text" name="departure" id="departure" placeholder value>
                            </div>
                            <div class="inner">
                                <label for="destination">
                                    Destination
                                    <abbr class="required" title="required">*</abbr>
                                </label>
                                <input type="tel" class="input-text" name="destination" id="destination" placeholder value>
                            </div>
                       </div>
                       <div class="additional">
                            <div class="inner">
                                <h2>
                                    Special Instruction
                                </h2>
                                <p>
                                    <label for="driver-comment">
                                        Note
                                    </label>
                                    <textarea name="order_comments" id="order_comments" class="input-text" cols="10" rows="4"></textarea>
                                 </p>
                            </div>
                       </div>
                       <div class="cta">
                        <a href="" class="webBtn colorBtn">Submit</a>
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