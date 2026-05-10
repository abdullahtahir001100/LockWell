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
            <h2>Pay Invoice</h2>
            <h5>Home | Pay Invoice</h5>
        </div>
        <div class="banner-shape">
            <img src="images/shape4.png" alt="">
        </div>
    </div>
</section>
<!-- ---------------get-quote -->
<section class="pay-sec">
    <div class="contain">
        <div class="flexRow flex">
        <form action="" id="payment-form">
            <div class="col col2">
                <div class="sec-heading">
                    <h2>Make a <strong>Payment</strong> Online</h2>
                </div>
                <div class="cntnt">
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perferendis illo beatae delectus molestias sunt voluptate deserunt, 
                        vero possimus, quibusdam obcaecati fugit, modi excepturi quam. Ullam esse laudantium sint enim eius.</p>
                </div>
                <div class="inside">
                   
                        <div class="form-heading">
                            <h4>Start your Payment Procedure</h4>
                        </div>
                       <div class="half">
                        <div class="inner">
                            <label for="biling-first-name" class>
                                Billing First Name
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="billing-first-name" id="billing-first-name" placeholder>
                       </div>
                       <div class="inner">
                            <label for="driver-last-name">
                                Billing Last Name
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="billing-last-name" id="billing-last-name" placeholder value>
                       </div>
                       </div>
                       <div class="half">
                        <div class="inner">
                            <label for="billin-address" class>
                                Billing Address Line 1
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="billing-address" id="billing-address" placeholder>
                       </div>
                       <div class="inner">
                            <label for="-billing-address-2">
                                Billing Address Line 2
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="billing-address-2" id="billing-address-2" placeholder value>
                       </div>
                       </div>
                       <div class="half">
                        <div class="inner">
                            <label for="billing-town" class>
                                Billing Town/City
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="billing-town" id="billing-town" placeholder>
                       </div>
                       <div class="inner">
                            <label for="-billing-state">
                                Billing Country/State
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="billing-state" id="billing-state" placeholder value>
                       </div>
                       </div>
                       <div class="half ">
                        <div class="inner">
                            <label for="billing-email">
                                Your Email
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="email" class="input-text" name="billing-email" id="billing-email" placeholder value>
                        </div>
                        <div class="inner">
                            <label for="billing-phone">
                                Phone
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="tel" class="input-text" name="billing-phone" id="billing-phone" placeholder value>
                       </div>
                       </div>
                       <p class="lower">
                            <label for="">
                                Billing Country
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <select name="billing-country" id="billing-country" class="country_to_state country_select">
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
                            <label for="">
                                Invoice Reference Number
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="invoice" id="invoice" placeholder value>
                       </p>
                       <p>
                            <label for="">
                                Enter Payment Amount
                                <abbr class="required" title="required">*</abbr>
                            </label>
                            <input type="text" class="input-text" name="amount" id="amount" placeholder="$" value>
                       </p>
                       <div class="cta">
                        <a href="" class="webBtn colorBtn">Make Payment</a>
                       </div>
                </div>
            </div>
            <div class="col col1">
                    <div class="blk">
                        <div class="_header">
                            <h3>Payment Method</h3>
                        </div>
                        <div class="creditCard">
                            <div class="flex flex-2 headCredit cardSecBar">
                                <div class="inner">
                                    <div class="lblBtn text-left">
                                        <input type="radio" id="card1" name="card" checked></input>
                                        <label for="card1">Credit Card</label>
                                    </div>
                                </div>
                                <div class="inner">
                                    <ul class="text-right">
                                        <li>
                                            <img src="images/card1.svg" alt="">
                                        </li>
                                        <li>
                                            <img src="images/card2.svg" alt="">
                                        </li>
                                        <li>
                                            <img src="images/card3.svg" alt="">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="flex flex-2 cardSec">
                                <div class="inner">
                                    <input type="text" name="" placeholder="Card Number" value="" class="input-text">
                                </div>
                                <div class="inner">
                                    <input type="text" name="" placeholder="Card Holder" value="" class="input-text">
                                </div>
                                <div class="inner">
                                    <input type="text" id="dp1606474773409" name="" class="input-text datepicker hasDatepicker" placeholder="Expiry (mm/dd/yy)">
                                </div>
                                <div class="inner">
                                    <input type="text" id="" name="" class="input-text" placeholder="CVC ?">
                                        <div class="info">
                                                <i class="fa fa-question" ></i>
                                                <div class="infoTip">3-digit security code usually found on the back of your card. American Express cards have a 4-digit code located on the front.</div>
                                        </div>
                                </div>
                            </div>
                            <div class="flex flex-2 headCredit paypalSecBar">
                                            <div class="inner">
                                                <div class="lblBtn text-left">
                                                    <input type="radio" id="card2" tabindex="1" name="card">
                                                    <label for="card2">Pay Pal</label>
                                                </div>
                                            </div>
                                            <div class="inner">
                                            </div>
                                        </div>
                                        <div class="paypalSec text-center" style="display: block;">
                                        <div class="ico"><img src="images/card-out.svg" alt=""></div>
                                        <p>After clicking "Complete order", you will be redirected to PayPal to complete your payment securely.</p>
                                    </div>
                                        <div class="sq-field text-center">
                                        <button type="submit" class="webBtn colorBtn" id="sq-creditcard">Make Payment</button>
                                    </div>
                        </div>
                    </div>
                </form>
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