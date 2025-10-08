<?php
session_start(); // Start session to track cart
include "koneksi.php";
ini_set('display_errors', 1);
error_reporting(E_ALL);

$sql = "SELECT * FROM tb_produk ORDER BY id_produk ASC";
$result = mysqli_query($koneksi,$sql);

if (!$result) {
   die("Query error: " . mysqli_error($koneksi));
}

$counter = 1;

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Count cart items
$cart_count = count($_SESSION['cart']);
?>
<!DOCTYPE html>
   <html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <!--=============== FAVICON ===============-->
      <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">

      <!--=============== REMIXICONS ===============-->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">

      <!--=============== SWIPER CSS ===============-->
      <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">

      <!--=============== CSS ===============-->
      <link rel="stylesheet" href="assets/css/styles.css">

      <title>Responsive coffee website - Bedimcode</title>

      <style>
         .cart-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
         }
         .cart-link {
            position: relative;
         }
      </style>
   </head>
   <body>
      <!--==================== HEADER ====================-->
      <header class="header" id="header">
         <nav class="nav container">
            <a href="#" class="nav__logo">STARCOFFEE</a>

            <div class="nav__menu" id="nav-menu">
               <ul class="nav__list">
                  <li>
                     <a href="#home" class="nav__link active-link">HOME</a>
                  </li>

                  <li>
                     <a href="#popular" class="nav__link">POPULAR</a>
                  </li>

                  <li>
                     <a href="#about" class="nav__link">ABOUT US</a>
                  </li>

                  <li>
                     <a href="#products" class="nav__link">PRODUCTS</a>
                  </li>

                  <li>
                     <a href="#contact" class="nav__link">CONTACT</a>
                  </li>

                  <li>
                     <a href="cart.php" class="nav__link cart-link">
                        <i class="ri-shopping-cart-line"></i> CART
                        <?php if ($cart_count > 0): ?>
                           <span class="cart-badge"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                     </a>
                  </li>
               </ul>

               <!-- Close button -->
               <div class="nav__close" id="nav-close">
                  <i class="ri-close-large-line"></i>
               </div>
            </div>

            <!-- Toggle button -->
            <div class="nav__toggle" id="nav-toggle">
               <i class="ri-apps-2-fill"></i>
            </div>
         </nav>
      </header>

      <!--==================== MAIN ====================-->
      <main class="main">
         <!--==================== HOME ====================-->
         <section class="home section" id="home">
            <div class="home__container container grid">
               <h1 class="home__title">COLD COFFEE</h1>

               <div class="home__images">
                  <div class="home__shape"></div>
                  <img src="assets/img/home-splash.png" alt="image" class="home__splash">
                  <img src="assets/img/bean-img.png" alt="image" class="home__bean-2">
                  <img src="assets/img/home-coffee.png" alt="image" class="home__coffee">
                  <img src="assets/img/bean-img.png" alt="image" class="home__bean-1">
                  <img src="assets/img/ice-img.png" alt="image" class="home__ice-1">
                  <img src="assets/img/ice-img.png" alt="image" class="home__ice-2">
                  <img src="assets/img/leaf-img.png" alt="image" class="home__leaf">
               </div>

               <img src="assets/img/home-sticker.svg" alt="image" class="home__sticker">

               <div class="home__data">
                  <p class="home__description">
                     Find delicious hot and cold coffees with the
                     best varieties, calm the pleasure and enjoy 
                     a good coffee, order now.
                  </p>

                  <a href="#about" class="button">Learn More</a>
               </div>
            </div>
         </section>

         <!--==================== POPULAR ====================-->
         <section class="popular section" id="popular">
            <div class="popular__container container">
               <h2 class="section__title">POPULAR <br> CREATIONS</h2>

               <div class="popular__swiper swiper">
                  <div class="swiper-wrapper">
                     <article class="popular__card swiper-slide">
                        <div class="popular__images">
                           <div class="popular__shape"></div>
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-1">
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-2">
                           <img src="assets/img/popular-coffee-1.png" alt="image" class="popular__coffee">
                        </div>

                        <div class="popular__data">
                           <h2 class="popular__name">VANILLA LATTE</h2>

                           <p class="popular__description">
                              Indulge in the simplicity of our delicious cold brew coffee.
                           </p>

                           <a href="#contact" class="button button-dark">Order now: Rp25.000</a>
                        </div>
                     </article>

                     <article class="popular__card swiper-slide">
                        <div class="popular__images">
                           <div class="popular__shape"></div>
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-1">
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-2">
                           <img src="assets/img/popular-coffee-2.png" alt="image" class="popular__coffee">
                        </div>

                        <div class="popular__data">
                           <h2 class="popular__name">CLASSIC COFFEE</h2>

                           <p class="popular__description">
                              Indulge in the simplicity of our delicious cold brew coffee.
                           </p>

                           <a href="#contact" class="button button-dark">Order now: Rp25.000</a>
                        </div>
                     </article>

                     <article class="popular__card swiper-slide">
                        <div class="popular__images">
                           <div class="popular__shape"></div>
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-1">
                           <img src="assets/img/bean-img.png" alt="image" class="popular__bean-2">
                           <img src="assets/img/popular-coffee-3.png" alt="image" class="popular__coffee">
                        </div>

                        <div class="popular__data">
                           <h2 class="popular__name">MOCHA COFFEE</h2>

                           <p class="popular__description">
                              Indulge in the simplicity of our delicious cold brew coffee.
                           </p>

                           <a href="#contact" class="button button-dark">Order now: Rp25.000</a>
                        </div>
                     </article>
                  </div>
               </div>
            </div>
         </section>

         <!--==================== ABOUT ====================-->
         <section class="about section" id="about">
            <div class="about__container container grid">
               <div class="about__data">
                  <h2 class="section__title">LEARN MORE <br> ABOUT US</h2>

                  <p class="about__description">
                     Welcome to StarCoffee, where coffee is pure passion. 
                     From bean to cup, we are dedicated to delivering 
                     excellence in every sip. Join us on a journey of 
                     flavor and quality, crafted with love to create the 
                     ultimate coffee experience.
                  </p>

                  <a href="#popular" class="button">The Best Coffees</a>
               </div>

               <div class="about__images">
                  <div class="about__shape"></div>
                  <img src="assets/img/leaf-img.png" alt="image" class="about__leaf-1">
                  <img src="assets/img/leaf-img.png" alt="image" class="about__leaf-2">
                  <img src="assets/img/about-coffee.png" alt="image" class="about__coffee">
               </div>
            </div>
         </section>

         <!--==================== PRODUCTS ====================-->
         <section class="products section" id="products">
            <h2 class="section__title">THE MOST <br> REQUESTED</h2>

    <div class="products__container container grid">
        <?php
        // Loop through the products and display them
        while ($product = mysqli_fetch_assoc($result)) {
            // Determine the image source based on the counter
            if ($counter >= 7 && $counter <= 12) {
                $ice_image_1 = "assets/img/ice-img.png";
                $ice_image_2 = "assets/img/ice-img.png";
            } else {
                $ice_image_1 = "assets/img/ice-img.png";
                $ice_image_2 = "assets/img/ice-img.png";
            }
        ?>
            <article class="products__card">
                <div class="products__images">
                    <div class="products__shape"></div>
                    <img src="<?php echo $ice_image_1; ?>" alt="image" class="products__ice-1">
                    <img src="<?php echo $ice_image_2; ?>" alt="image" class="products__ice-2">
                    <img src="assets/img/products-coffee-<?php echo $counter; ?>.png" alt="image" class="products__coffee">
                </div>

                <div class="products__data">
                    <h3 class="products__name"><?php echo htmlspecialchars($product['nama_produk']); ?></h3>
                    <span class="products__price"><?php echo format_rupiah($product['harga']); ?></span>

                    <a href="cart.php?action=add&id=<?php echo $product['id_produk']; ?>" class="products__button" title="Add to Cart">
                      <i class="ri-shopping-bag-3-fill"></i>
                    </a>
                </div>
            </article>
        <?php
            $counter++;
            if ($counter > 12) $counter = 1; // Reset counter after 12
        }
        ?>
    </div>

    <div class="container" style="text-align: center; margin-top: 3rem;">
        <a href="cart.php" class="button">
            <i class="ri-shopping-cart-line"></i> View Cart (<?php echo $cart_count; ?> items)
        </a>
    </div>
</section>

         <!--==================== CONTACT ====================-->
         <section class="contact section" id="contact">
            <h2 class="section__title">CONTACT US</h2>

            <div class="contact__container container grid">
               <div class="contact__info grid">
                  <div>
                     <h3 class="contact__title">Write Us</h3>

                     <div class="contact__social">
                        <a href="https://api.whatsapp.com/send?phone=51123456789&text=Hello, more information!" target="_blank" class="contact__social-link">
                           <i class="ri-whatsapp-fill"></i>
                        </a>

                        <a href="https://m.me/bedimcode" target="_blank" class="contact__social-link">
                           <i class="ri-messenger-fill"></i>
                        </a>

                        <a href="https://t.me/telegram" target="_blank" class="contact__social-link">
                           <i class="ri-telegram-2-fill"></i>
                        </a>
                     </div>
                  </div>

                  <div>
                     <h3 class="contact__title">Location</h3>

                     <address class="contact__address">
                        Lima - Sun City - Peru <br>
                        Av. Moon #4321
                     </address>

                     <a href="https://maps.app.goo.gl/MAmMDxUBFXBSUzLH7" class="contact__map">
                        <i class="ri-map-pin-fill"></i>
                        <span>View On Map</span>
                     </a>
                  </div>
               </div>

               <div class="contact__info grid">
                  <div>
                     <h3 class="contact__title">Delivery</h3>

                     <address class="contact__address">
                        +00-987-7654-321 <br>
                        +11-012345
                     </address>
                  </div>

                  <div>
                     <h3 class="contact__title">Attention</h3>

                     <address class="contact__address">
                        Monday - Saturday <br>
                        9AM - 10PM
                     </address>
                  </div>
               </div>

               <div class="contact__images">
                  <div class="contact__shape"></div>
                  <img src="assets/img/contact-delivery.png" alt="image" class="contact__delivery">
               </div>
            </div>
         </section>
      </main>

      <!--========== SCROLL UP ==========-->
      <a href="#" class="scrollup" id="scroll-up">
         <i class="ri-arrow-up-line"></i>
      </a>

      <!--=============== SCROLLREVEAL ===============-->
      <script src="assets/js/scrollreveal.min.js"></script>

      <!--=============== SWIPER JS ===============-->
      <script src="assets/js/swiper-bundle.min.js"></script>

      <!--=============== MAIN JS ===============-->
      <script src="assets/js/main.js"></script>

      <script>
         // Add to cart animation
         document.querySelectorAll('.products__button').forEach(button => {
            button.addEventListener('click', function(e) {
               e.preventDefault();
               
               // Show loading
               const icon = this.querySelector('i');
               const originalClass = icon.className;
               icon.className = 'ri-loader-4-line';
               icon.style.animation = 'spin 1s linear infinite';
               
               // Add spin keyframe
               if (!document.querySelector('#spin-keyframe')) {
                  const style = document.createElement('style');
                  style.id = 'spin-keyframe';
                  style.textContent = `
                     @keyframes spin {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                     }
                  `;
                  document.head.appendChild(style);
               }
               
               // Simulate adding to cart
               setTimeout(() => {
                  icon.className = 'ri-check-line';
                  icon.style.animation = '';
                  icon.style.color = '#28a745';
                  
                  // Show success message
                  const toast = document.createElement('div');
                  toast.innerHTML = '<i class="ri-check-line"></i> Added to cart!';
                  toast.style.cssText = `
                     position: fixed;
                     top: 20px;
                     right: 20px;
                     background: #28a745;
                     color: white;
                     padding: 1rem 1.5rem;
                     border-radius: 5px;
                     z-index: 9999;
                     font-weight: bold;
                     box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                  `;
                  document.body.appendChild(toast);
                  
                  // Remove toast after 3 seconds
                  setTimeout(() => {
                     toast.remove();
                     icon.className = originalClass;
                     icon.style.color = '';
                     
                     // Navigate to cart.php
                     window.location.href = this.href;
                  }, 1500);
               }, 1000);
            });
         });

         // Update cart badge in real-time
         function updateCartBadge() {
            fetch('get_cart_count.php')
               .then(response => response.json())
               .then(data => {
                  const badge = document.querySelector('.cart-badge');
                  const cartLink = document.querySelector('.cart-link');
                  
                  if (data.count > 0) {
                     if (badge) {
                        badge.textContent = data.count;
                     } else {
                        const newBadge = document.createElement('span');
                        newBadge.className = 'cart-badge';
                        newBadge.textContent = data.count;
                        cartLink.appendChild(newBadge);
                     }
                  } else {
                     if (badge) badge.remove();
                  }
               });
         }

         // Update cart count every 5 seconds
         setInterval(updateCartBadge, 5000);
      </script>
   </body>
</html>

      <!--==================== FOOTER ====================-->
      <footer class="footer">
         <div class="footer__container container grid">
            <div>
               <h3 class="footer__title">Social</h3>

               <div class="footer__social">
                  <a href="https://www.facebook.com/" target="_blank" class="footer__social-link">
                     <i class="ri-facebook-circle-fill"></i>
                  </a>

                  <a href="https://www.instagram.com/" target="_blank" class="footer__social-link">
                     <i class="ri-instagram-fill"></i>
                  </a>

                  <a href="https://twitter.com/" target="_blank" class="footer__social-link">
                     <i class="ri-twitter-x-line"></i>
                  </a>
               </div>
            </div>

            <div>
               <h3 class="footer__title">Payment Methods</h3>

               <div class="footer__pay">
                  <img src="assets/img/footer-card-1.png" alt="image" class="footer__pay-card">
                  <img src="assets/img/footer-card-2.png" alt="image" class="footer__pay-card">
                  <img src="assets/img/footer-card-3.png" alt="image" class="footer__pay-card">
                  <img src="assets/img/footer-card-4.png" alt="image" class="footer__pay-card">
               </div>
            </div>

            <div>
               <h3 class="footer__title">Subscribe For Discounts</h3>

               <form action="" class="footer__form">
                  <input type="email" placeholder="Email" class="footer__input">
                  <button type="submit" class="footer__button button">Subscribe</button>
               </form>
            </div>
         </div>

         <span class="footer__copy">
            &#169; All Rights Reserved By Bedimcode
         </span>
      </footer>
