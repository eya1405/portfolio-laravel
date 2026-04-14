<!-- Contact Section -->
<section id="contact" class="contact section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Contact Me</h2>
    <p>You can reach me anytime for collaborations or opportunities.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <!-- Contact Info -->
      <div class="col-lg-5">

        <div class="info-wrap">

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
            <i class="bi bi-geo-alt flex-shrink-0"></i>
            <div>
              <h3>Address</h3>
              <p>Tozeur, Tunisia</p>
            </div>
          </div>

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
            <i class="bi bi-telephone flex-shrink-0"></i>
            <div>
              <h3>Phone</h3>
              <p>+216 XX XXX XXX</p>
            </div>
          </div>

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
            <i class="bi bi-envelope flex-shrink-0"></i>
            <div>
              <h3>Email</h3>
              <p>najaheya2002@gmail.com</p>
            </div>
          </div>

          <!-- Map -->
          <iframe 
            src="https://maps.google.com/maps?q=Tozeur&t=&z=10&ie=UTF8&iwloc=&output=embed"
            style="border:0; width: 100%; height: 270px;" 
            allowfullscreen 
            loading="lazy">
          </iframe>

        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-7">

        <form action="{{ route('contact.send') }}" method="POST" data-aos="fade-up" data-aos-delay="200">
          @csrf

          <div class="row gy-4">

            <div class="col-md-6">
              <label class="pb-2">Your Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="pb-2">Your Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="col-md-12">
              <label class="pb-2">Subject</label>
              <input type="text" name="subject" class="form-control" required>
            </div>

            <div class="col-md-12">
              <label class="pb-2">Message</label>
              <textarea name="message" rows="6" class="form-control" required></textarea>
            </div>

            <div class="col-md-12 text-center">
              <button type="submit" class="btn btn-primary">Send Message</button>
            </div>

          </div>

        </form>

      </div>

    </div>

  </div>

</section>