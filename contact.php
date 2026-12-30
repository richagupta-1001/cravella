<?php require "header.php"?>
<section class="da-breadcrumb margin-b-50">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="da-breadcrumb-inner">
                    <h2 class="da-breadcrumb-title">Contact Us</h2>

                    <ul class="da-breadcrumb-list">
                        <li class="da-breadcrumb-item"><a href="index-2.html">Home</a></li>
                        <li><i class="ri-arrow-right-double-fill"></i></li>
                        <li class="da-breadcrumb-item active">Contact Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact us section -->
<section class="da-contact padding-tb-40">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="section-detail">
                        <h2 class="da-title">Get in <span>Touch</span></h2>
                        <p>Have questions about our delicious cakes, pastries, or desserts? Need assistance with your
                            order or want to make a special request? Our team is always happy to help.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 col-md-6">
                <?php if (isset($_GET['success'])): ?>
                <h4 class="text-success mb-4">Thank you! Your response has been saved.</h4>
                <?php elseif (isset($_GET['error'])): ?>
                <h4 class="error text-danger">Something went wrong. Please try again.</h4>
                <?php endif; ?>
                <form action="form.php" method="POST">
                    <div class="form-group">
                        <input type="text" class="form-control" name="name" placeholder="Full Name">
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-control" name="email" placeholder="Email">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" name="phone" placeholder="Phone">
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" name="message" rows="3" placeholder="Message"></textarea>
                    </div>
                    <button type="submit" class="da-btn-2">Submit</button>
                </form>
            </div>
            <div class="col-lg-4 col-md-6 da-contact-detail">
                <div class="da-box">
                    <div class="detail">
                        <div class="info">
                            <h3 class="title"><i class="ri-mail-line"></i> &nbsp;Mail & Website</h3>
                            <p>
                                <i class="ri-mail-send-line"></i> &nbsp; support@cravellabakery.com
                            </p>
                        </div>
                    </div>
                </div>
                <div class="da-box">
                    <div class="detail">
                        <div class="info">
                            <h3 class="title"><i class="ri-customer-service-line"></i> &nbsp;Contact</h3>
                            <p>
                                <i class="ri-phone-line"></i> &nbsp; 91 9935672797
                            </p>

                        </div>
                    </div>
                </div>
                <div class="da-box">
                    <div class="detail">
                        <div class="info">
                            <h3 class="title"><i class="ri-map-pin-line"></i> &nbsp;Address</h3>
                            <p>
                                <i class="ri-crosshair-2-line"></i> &nbsp; New Delhi, India
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row m-t-30">
            <div class="col-md-12">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224345.89796633532!2d77.04416939024958!3d28.527554410910344!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347eb62d%3A0x52c2b7494e204dce!2sNew%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1795969294910!5m2!1sen!2sin"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>
    </div>
</section>
<?php require "footer.php"?>