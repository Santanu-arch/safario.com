<section id="contact" class="contact-section">
    <div class="container">

        <!-- Section Heading -->
        <div class="section-heading text-center">
            <span class="section-subtitle">LET'S PLAN YOUR JOURNEY</span>
            <h2>Start Your Next <span>Adventure</span></h2>
            <p>Have a destination in mind? Tell us about your travel plans and let's make them happen.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            
            <!-- Travel Image -->
            <div class="col-lg-5">
                <div class="contact-image-box">

                    <img src="assets/img/contact/travel-contact.jpg"
                        alt="Beautiful travel destination"
                        class="contact-image">

                    <div class="contact-image-overlay"></div>

                    <div class="contact-image-content">
                        <span>YOUR JOURNEY BEGINS HERE</span>
                        <h3>Explore More.<br>Worry Less.<br><strong>Travel Better.</strong></h3>
                        <p>Let us help you create unforgettable travel memories.</p>
                    </div>

                </div>
            </div>

            <!-- Enquiry Form -->
            <div class="col-lg-7">
                <div class="contact-form-wrapper">

                    <div class="form-heading">
                        <h3>Plan Your Trip</h3>
                        <p>Fill in the details below and we'll get back to you.</p>
                    </div>

                    <form action="submit-enquiry.php" method="POST">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="contactName">Full Name</label>
                                <input type="text" class="form-control" id="contactName"
                                    name="name" placeholder="Enter your name" required>
                            </div>

                            <div class="col-md-6">
                                <label for="contactEmail">Email Address</label>
                                <input type="email" class="form-control" id="contactEmail"
                                    name="email" placeholder="Enter your email" required>
                            </div>

                            <div class="col-md-6">
                                <label for="contactPhone">Phone Number</label>
                                <input type="tel" class="form-control" id="contactPhone"
                                    name="phone" placeholder="Enter your phone number" required>
                            </div>

                            <div class="col-md-6">
                                <label for="contactDestination">Preferred Destination</label>
                                <select class="form-select" id="contactDestination"
                                    name="destination" required>
                                    <option value="" selected disabled>Select destination</option>
                                    <option value="Kashmir">Kashmir</option>
                                    <option value="Bali">Bali</option>
                                    <option value="Switzerland">Switzerland</option>
                                    <option value="Darjeeling">Darjeeling</option>
                                    <option value="Dubai">Dubai</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="travelDate">Travel Date</label>
                                <input type="date" class="form-control" id="travelDate"
                                    name="travel_date">
                            </div>

                            <div class="col-md-6">
                                <label for="travellers">Number of Travellers</label>
                                <select class="form-select" id="travellers" name="travellers">
                                    <option value="" selected disabled>Select travellers</option>
                                    <option value="1">1 Person</option>
                                    <option value="2">2 People</option>
                                    <option value="3-5">3–5 People</option>
                                    <option value="6-10">6–10 People</option>
                                    <option value="10+">More than 10</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="contactMessage">Your Message</label>
                                <textarea class="form-control" id="contactMessage"
                                    name="message" rows="4"
                                    placeholder="Tell us about your travel plans..."></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn contact-submit-btn">
                                    Send Enquiry <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</section>