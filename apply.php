<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home-Transport</title>
    <?php include_once('includes/site-master.php') ?>
</head>
<body>
<?php include_once('includes/header.php') ?>
<!-- ================apply now ============= -->
<section class="apply-content">
    <div class="contain">
        <div class="flex">
            <div class="col col2">
                <div class="inside">
                    <form action="">
                        <div class="form-heading">
                            <h1>Apply for getting Job</h1>
                        </div>
                            <h2>Personal Details</h2>
                       <div class="half">
                        <div class="inner">
                            <label for="driver-first-name" class>
                                First Name
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="driver-first-name" id="driver-first-name" placeholder>
                       </div>
                       <div class="inner">
                            <label for="driver-last-name">
                                Last Name
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="driver-first-name" id="driver-first-name" placeholder value>
                       </div>
                       </div>
                      
                       <div class="half ">
                        <div class="inner">
                            <label for="driver-last-name">
                                Your Email
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="email" class="input-text" name="driver-email" id="driver-email" placeholder value>
                        </div>
                        <div class="inner">
                            <label for="driver-last-name">
                                Phone
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="tel" class="input-text" name="driver-phone" id="driver-phone" placeholder value>
                       </div>
                       </div>
                       <p class="lower">
                            <label for="driver-country">
                                Country
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <select name="driver-country" id="driver-country" class="country_to_state country_select">
                                <option value="">Select a country…</option>
                                <option value="AM">America</option>
                                <option value="PK">Pkistan</option>
                                <option value="IN">India</option>
                                <option value="BN">Bangladaish</option>
                                <option value="CH">China</option>
                                <option value="AQ">Antarctica</option>
                                <option value="Al">Algeria</option>
                                <option value="AF">Afghanistan</option>
                                <option value="DZ">Albania</option>
                            </select>
                        </p>
                        <p>
                            <label for="driver-address-1">
                                Address
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="driver-address-1" id="driver-address-1" placeholder="Street Address" value>
                       </p>
                       <div class="half ">
                       <div class="inner">
                            <label for="driver-postcode">
                                Postcode / ZIP
                            </label>
                            <input type="tel" class="input-text" name="driver-postcode" id="driver-postcode" placeholder value>
                        </div>
                        <div class="inner">
                            <label for="driver-city">
                                Town / City
                            </label>
                            <input type="tel" class="input-text" name="driver-city" id="driver-city" placeholder value>
                       </div>
                       </div>
                       <div class="additional">
                            <div class="inner">
                                <h2>
                                    Additional Information
                                </h2>
                                <p>
                                    <label for="driver-comment">
                                        Notes
                                    </label>
                                    <textarea name="order_comments" id="order_comments" class="input-text" cols="10" rows="1"></textarea>
                                 </p>
                            </div>
                       </div>
                       <div class="document">
                            <div class="inner">
                                <button type="button" class="uploadImg">
                                    Upload CV
                                    <i class="fa fa-cloud-upload" aria-hidden="true"></i>
                                </button>
                                <input type="file" class="uploadFile">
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