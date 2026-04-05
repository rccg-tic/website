<!-- templates/subscribe.php -->
<section class="subscribe">
  <div class="container">
      <div class="row align-items-center">
          <div class="col-lg-5 col-md-12 col-sm-12">
              <h3 class="text-white">Let’s Keep in Touch!</h3>
              <p class="text-white">
                  Subscribe to keep up with fresh news and exciting updates.
              </p>
          </div>

          <div class="col-lg-7 col-md-12 col-sm-12">
              <form id="subscribe-form" action="includes/subscribe.php" method="POST">
                  <input
                      type="email"
                      name="email"
                      id="subscribe-email"
                      placeholder="Enter Your Email Address..."
                      required
                  />
                  <button type="submit">Subscribe</button>
              </form>
              <p id="subscribe-message" class="text-white" style="display: none;"></p>
          </div>
      </div>
  </div>
</section>

<script>
  document.getElementById('subscribe-form').addEventListener('submit', function(event) {
      event.preventDefault();
  
      var email = document.getElementById('subscribe-email').value;
      var messageElement = document.getElementById('subscribe-message');
  
      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'includes/subscribe.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function() {
          if (xhr.status === 200) {
              messageElement.textContent = xhr.responseText;
              messageElement.style.display = 'block';
          } else {
              messageElement.textContent = 'An error occurred. Please try again.';
              messageElement.style.display = 'block';
          }
      };
      xhr.send('email=' + encodeURIComponent(email));
  });
  </script>