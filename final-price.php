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
<!-- ============================final estimate====================== -->
<section class="final-price">
    <div class="contain">
        <div class="inside">
            <div class="cta">
                <a href="main-cal.php" class="webBtn colorBtn">Go Back</a>
                <a href="quote.php" class="webBtn colorBtn">New Quote</a>
            </div>
            <div class="db-qoute-pricing p-4">
                <div class="flex">
                    <div class="col-7">
                        <div class="row1">
                            <div class="col">
                                <h4 class="db-qoute-pricing-title">Door to Door Price 
                                    <span>(Including VAT)</span>
                                </h4> 
                                <ul class="list-unstyled">
                                    <li>Moving To: PO167GZ</li>
                                    <li>Moving From: SW1W0NY</li>
                                    <li>Moving Amount: 2 Bedrooms - Up to 700 (ft3)</li>
                                </ul>
                            </div> <!----> <!---->
                        </div>
                    </div>
                    <div class="col-5">
                        <h3 class="db-qoute-pricing-ammount text-end">
                            <span>£</span>
                                1068.00
                        </h3>
                    </div>
                </div>
            </div>
            <div class="db-qoute-additional-pricing p-4 mb-4">
                <h5 class="db-qoute-additional-pricing-title mb-3">Extras</h5>
                 <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>Options</th> 
                            <th class="text-center">Selected</th> 
                            <th class="text-end">Cost (£)</th>
                        </tr>
                    </thead>
                     <tbody>
                        <tr>
                            <td>
                                 Waiting Time Exemption
                                <!----> <span>
                                            <span>
                                                <span class="sub-info">
                                                    <span>VAT</span>
                
                                                </span>
                                            </span> <!---->
                                         </span>
                            </td>
                             <td class="text-center">
                                <input id="extras_id_waitingtimeexemption" type="checkbox" class="form-check-input" value="8565">
                            </td> 
                            <td class="text-end">
                                80.00
                                <span class="sub-info">16.00</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Full Pack
                                    <!----> <span>
                                        <span>
                                            <!----></span> <!---->
                                        </span>
                                    </td> 
                                    <td class="text-center">
                                        <input id="extras_id_fullpack" type="checkbox" class="form-check-input" value="8566">
                                    </td> 
                                    <td class="text-end">
                                        210.00
                                         <!---->
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                             China &amp; Glass Packing Only
              
                                             <!---->
                                              <span>
                                                <span>
                                                    <!---->
                                                </span>
                                                 <!---->
                                                </span>
                                            </td> 
                                            <td class="text-center">
                                                <input id="extras_id_china&amp;glasspackingonly" type="checkbox" class="form-check-input" value="8567">
                                            </td> 
                                            <td class="text-end">
              
                                            120.00
              
                                            <!---->
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
              
                                        Express Carton Collection
              
                                        <!----> 
                                        <span>
                                            <span>
                                                <span class="sub-info">
                                                    <span>VAT</span>
                                                </span>
                                            </span> 
                                            <!---->
                                        </span>
                                    </td> 
                                    <td class="text-center">
                                        <input id="extras_id_expresscartoncollection" type="checkbox" class="form-check-input" value="8568">
                                    </td>
                                     <td class="text-end">
              
                                        35.00
              
                                        <span class="sub-info">7.00</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
              
                                    Cancellation Protection
              
                                    <!----> 
                                    <span>
                                        <span>
                                            <span class="sub-info">
                                                <span>VAT</span>
                                            </span>
                                        </span>
                                         <!---->
                                        </span>
                                    </td> 
                                    <td class="text-center">
                                        <input id="extras_id_cancellationprotection" type="checkbox" class="form-check-input" value="8569">
                                    </td> 
                                    <td class="text-end">
              
                                    90.00
              
                                    <span class="sub-info">18.00</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
              
                                    Address 2nd Floor &amp; above
              
                                    <!----> 
                                    <span>
                                        <span>
                                            <!---->
                                        </span> <!---->
                                    </span>
                                </td> 
                                <td class="text-center">
                                    <input id="extras_id_address2ndfloor&amp;above" type="checkbox" class="form-check-input" value="8570">
                                </td> 
                                <td class="text-end">
              
                                    250.00
              
                                    <!---->
                                </td>
                            </tr>
                            <tr>
                                <td>
              
                                    Insurance Premium
              
                                    <!---->
                                     <span>
                                        <span>
                                            <span class="sub-info">
                                                <span>Tax</span>
                                            </span>
                                        </span> 
                                        <!---->
                                    </span>
                                </td> 
                                <td class="text-center">
                                    <input id="extras_id_insurancepremium" type="checkbox" class="form-check-input" value="8571">
                                </td>
                                 <td class="text-end">
              
                                    137.70
              
                                    <span class="sub-info">16.52</span>
                                </td>
                            </tr>
                    </tbody>
                </table>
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