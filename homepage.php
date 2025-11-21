<?php
include 'config/connection.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] === 'admin') {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home | PharmaSee</title>

  <!-- Styles -->
  <link rel="stylesheet" href="plugins/sidebar.css?v=3">
  <link rel="stylesheet" href="plugins/homepage.css?v=3">
  <link rel="stylesheet" href="plugins/branches.css?v=3">
  <link rel="stylesheet" href="plugins/footer.css?v=3">
  <link rel="stylesheet" href="plugins/carousel.css?v=3">
  <link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">

  <!-- Icons + Bootstrap -->
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<style>
  .home-section .home-content {
    overflow: visible !important;
  }

  .home-section .home-content .search-container {
    position: relative;
    width: 280px;
    flex-shrink: 0;
  }

  .home-section .home-content .search-container input {
    border-radius: 30px;
    padding: 8px 42px 8px 15px;
    background-color: #E8ECF1;
    border: 1px solid #7393A7;
  }

  .home-section .home-content .search-container button {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #7393A7;
    font-size: 1.2rem;
    cursor: pointer;
  }
</style>
</head>
<body>

  <!-- Sidebar -->
  <?php include 'sidebar.php'; ?>

  <!-- Main Content -->
  <section class="home-section">
      <div class="home-content d-flex align-items-center justify-content-between px-4">
  <div class="d-flex align-items-center gap-2">
    <i class='bx bx-menu' style="font-size: 1.8rem;"></i>
    <span><a href ="homepage.php" style="text-decoration: none; color: white; font-size: 1.5rem;" class="text fw-semibold">PharmaSee</span></a>
  </div>

  <div class="search-container">
    <input type="text" class="form-control" placeholder="Search medicines..." aria-label="Search">
    <button type="submit"><i class="bi bi-search"></i></button>
  </div>
</div>
  <!--Search Bar Functionality-->
  <script>
  // Homepage search redirect to medicines page
const searchContainer = document.querySelector('.search-container');
const searchInput = searchContainer.querySelector('input');
const searchButton = searchContainer.querySelector('button');

function performSearch() {
  const query = searchInput.value.trim();
  if (query) {
    // Redirect to medicines page with search query
    window.location.href = 'medicines.php?search=' + encodeURIComponent(query);
  }
}

searchButton.addEventListener('click', performSearch);
searchInput.addEventListener('keypress', function (e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    performSearch();
  }
});
</script>
    <div class="page-wrapper">
      <div class="container-fluid p-0 w-100">
        <div class="parallax d-flex flex-lg-row flex-column justify-content-center align-items-center px-5 py-5 gap-5" style="background-color: #E8ECF1;">
          
          <div class="pe-lg-1 text-center text-lg-start">
            <h1 class="m-0 text-uppercase display-3 fw-bold" style="color: #7393A7;">
              Reserve it now. Pick it up later.
            </h1>
            <p class="fs-5" style="color: #6C737E;">
              Browse available medicines from any branch, reserve them online, and simply show your ticket when you arrive — no more waiting in line.
            </p>
            <div class="button d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start align-items-center gap-2 mt-3">
              <a class="btn btn-lg w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#aboutModal" style="background-color: #B5CFD8; color: #FFFFFF;">About Us</a>
              <a class="btn btn-lg w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#contactModal" style="background-color: #7393A7; color: #FFFFFF;">Contact Us</a>
            </div>
          </div>

          <img class="img-fluid rounded front-image" src="img/front1.png" alt="Pharmasee" style="box-shadow: 0 8px 16px 0 rgba(0,0,0,0.3);"> 
        </div>
      </div>

      <!-- About Us Modal -->
      <div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="exampleModalLabel">About Us</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <section id="about-us">
                <div style="max-width: 900px; margin: 0 auto;">
                  <p>
                    At <strong>PharmaSee</strong>, we believe that access to essential medicine should be simple, 
                    reliable, and stress-free. With the growing demand in physical pharmacies and the challenges of limited 
                    stock availability, our platform was built to make healthcare more accessible for everyone.
                  </p>
                  
                  <p>We provide a seamless online reservation system that allows customers to:</p>
                  <ul style="margin-left: 20px; line-height: 1.6;">
                    <li><strong>Track availability in real time</strong> across multiple pharmacy branches, so you'll always know where your prescribed medicine can be found.</li>
                    <li><strong>Reserve your medicines instantly</strong>, securing your spot without the hassle of long queues.</li>
                    <li><strong>Receive timely updates and support</strong>, with real-time communication before and after purchase.</li>
                  </ul>

                  <p>
                    By combining technology with trusted pharmacy care, we're not just simplifying the way you get your medicine—
                    we're also addressing wider issues of medicine accessibility in communities, both locally and globally. 
                    Our mission is to create smarter distribution models that bring medicines closer to the people who need them most.
                  </p>

                  <p>
                    At <strong>PharmaSee</strong>, we're more than just a platform. We're your partner in health—helping you 
                    save time, reduce stress, and focus on what matters most: getting better.
                  </p>
                </div>
              </section>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Us Modal -->
      <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="exampleModalLabel">Contact Us</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <p>E-mail: pharmasee@gmail.com</p> 
              <p>Phone Number: (+63) 961 492 9303</p>
              <p>Facebook Page: PharmaSee</p>
              <p>Instagram: @pharmasee</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

<!-- Branches Section -->
<section class="branches-section" style="background-color: #E8ECF1 !important">
  <div class="container">
    <div class="section-header">
      <h2>Our Branches</h2>
      <p>Visit any of our conveniently located branches. Reserve online and pick up at your preferred location.</p>
    </div>

    <div class="row g-3">
      <?php
      // Fetch all branches from database
      $branches_query = $conn->query("SELECT * FROM branches ORDER BY branch_id ASC");
      
      if ($branches_query->num_rows > 0):
        $branch_index = 0;
        
        // Define specific info for each branch including unique map URLs
        $branch_info = [
          0 => [
            'phone' => '(049) 123-4567', 
            'hours' => 'Mon-Sun: 8:00 AM - 9:00 PM',
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30894.25135322409!2d121.00381880626182!3d14.554488599265037!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c90264a0ed01%3A0x2b066ed57830cace!2sMakati%20City%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1761583120613!5m2!1sen!2sph'
          ],
          1 => [
            'phone' => '(049) 234-5678', 
            'hours' => 'Mon-Sun: 8:00 AM - 9:00 PM',
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d123598.91217838907!2d120.91538211990806!3d14.515316533287068!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397cf4a54fe3001%3A0x2fae7af0a998d2ad!2sTaguig%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1761583896388!5m2!1sen!2sph'
          ],
          2 => [
            'phone' => '(049) 345-6789', 
            'hours' => 'Mon-Sun: 8:00 AM - 9:00 PM',
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15444.039029302437!2d120.96749732998464!3d14.598519825136101!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397ca1d3e597eff%3A0x6c6652573d60b773!2sQuiapo%2C%20Manila%2C%201001%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1761583975558!5m2!1sen!2sph'
          ],
          3 => [
            'phone' => '(049) 345-6789', 
            'hours' => 'Mon-Sun: 8:00 AM - 9:00 PM',
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15439.166684769903!2d120.922789880134!3d14.667760972003059!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b457d84f43fd%3A0x551612f98b99dd5a!2sDaanghari%2C%20Navotas%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1761584124313!5m2!1sen!2sph'
          ]
        ];
        
        while($branch = $branches_query->fetch_assoc()):
          $is_main = ($branch_index === 0); // First branch is main
          $badge_text = $is_main ? 'Main Branch' : 'Branch';
          
          $phone = isset($branch_info[$branch_index]) ? $branch_info[$branch_index]['phone'] : '(049) 000-0000';
          $hours = isset($branch_info[$branch_index]) ? $branch_info[$branch_index]['hours'] : 'Mon-Sat: 8:00 AM - 8:00 PM<br>Sun: 9:00 AM - 6:00 PM';
          $map_url = isset($branch_info[$branch_index]) ? $branch_info[$branch_index]['map'] : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30894.25135322409!2d121.00381880626182!3d14.554488599265037!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c90264a0ed01%3A0x2b066ed57830cace!2sMakati%20City%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1761583120613!5m2!1sen!2sph';
          
          $count_stmt = $conn->prepare("SELECT COUNT(*) as count FROM medicine WHERE branch = ?");
          $count_stmt->bind_param("s", $branch['branch_name']);
          $count_stmt->execute();
          $medicine_count = $count_stmt->get_result()->fetch_assoc()['count'];
          $count_stmt->close();
      ?>
        <div class="col-12">
          <div class="branch-card">
            <div class="map-container">
              <iframe 
                src="<?php echo $map_url; ?>" 
                width="600" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>
            <div class="branch-content">
              <span class="branch-badge"><?php echo $badge_text; ?></span>
              <h3 class="branch-name">PharmaSee <?php echo htmlspecialchars($branch['branch_name']); ?></h3>
              <div class="branch-info">
                <div class="info-item">
                  <i class="bi bi-geo-alt-fill"></i>
                  <span><?php echo htmlspecialchars($branch['branch_address']); ?></span>
                </div>
                <div class="info-item">
                  <i class="bi bi-clock-fill"></i>
                  <span><?php echo $hours; ?></span>
                </div>
                <div class="info-item">
                  <i class="bi bi-telephone-fill"></i>
                  <span><?php echo $phone; ?></span>
                </div>
              </div>
              <div class="branch-actions">
                <a href="medicines.php?branch=<?php echo urlencode($branch['branch_name']); ?>">
                  <button class="btn btn-view">View Medicines (<?php echo $medicine_count; ?>)</button>
                </a>
                <button class="btn btn-directions" onclick="window.open('<?php echo $map_url; ?>', '_blank')">Get Directions</button>
              </div>
            </div>
          </div>
        </div>
      <?php
          $branch_index++;
        endwhile;
      else:
      ?>
        <div class="col-12">
          <p class="text-center text-muted">No branches available yet.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

      <!--Carousel-->
      <div class="carousel-container">
        <div class="carousel-wrapper" id="carouselWrapper">
          <!-- Slide 1 -->
          <div class="carousel-slide">
            <div class="card" data-url="https://www.medscape.com/viewarticle/obesity-treatment-study-backs-dual-drug-strategy-2025a1000pu3?form=fpf" data-target="_blank">
              <img src="https://images.ctfassets.net/yixw23k2v6vo/6UcVlTNvtUSvHXU1x6HPQZ/7795e0da749cf7b4e2cc2a140c33e159/iStock-513070138.jpg" alt="Obesity Treatment" class="card-image">
              <div class="card-overlay">
                <div class="card-category">OBESITY • MEDICAL RESEARCH</div>
                <div class="card-title">Obesity Treatment: Study Backs Dual-Drug Strategy</div>
                <div class="card-description">Study on dual-drug strategy for obesity treatment effectiveness.</div>
              </div>
            </div>

            <div class="card" data-url="https://onehealthtrust.org/publications/peer-reviewed-articles/the-lancet-series-on-antimicrobial-resistance-the-need-for-sustainable-access-to-effective-antibiotics/?gad_source=1&gad_campaignid=21377001781&gclid=CjwKCAjwuePGBhBZEiwAIGCVSx-ulkjSStFRfCZ_j9AkuPvlKuUcPI81Xbn_IurMVO037JXhD6htgBoCHWMQAvD_BwE" data-target="_blank">
              <img src="https://medshadow.org/wp-content/uploads/2019/04/antibiotics-949x626.jpeg" alt="Antibiotics" class="card-image">
              <div class="card-overlay">
                <div class="card-category">PUBLIC HEALTH • ANTIMICROBIAL RESISTANCE • GLOBAL HEALTH</div>
                <div class="card-title">The Lancet Series on Antimicrobial Resistance: The need for sustainable access to effective antibiotics</div>
                <div class="card-description">Research on sustainable antibiotic access amid resistance challenges</div>
              </div>
            </div>

            <div class="card" data-url="https://shs.touro.edu/news/stories/25-fascinating-facts-about-the-health-sciences.php" data-target="_blank">
              <img src="https://shs.touro.edu/media/schools-and-colleges/shs/images/stories/2020/SHS_July_Blog_3_InterestingFacts.jpg" alt="Health Sciences" class="card-image">
              <div class="card-overlay">
                <div class="card-category">HEALTH SCIENCES • EDUCATION • MEDICAL FACTS</div>
                <div class="card-title">Fascinating Facts About The Health Sciences</div>
                <div class="card-description">Educational content with fascinating health science facts.</div>
              </div>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="carousel-slide">
            <div class="card" data-url="https://www.abs-cbn.com/news/health-science/2025/9/26/is-the-birth-control-pill-destroying-women-s-sex-drive-1612" data-target="_blank">
              <img src="https://od2-image-api.abs-cbn.com/prod/editorImage/1758874179237reproductive-health-supplies-coalition-fgqLiOKNjU8-unsplash.jpg" alt="Birth pill" class="card-image">
              <div class="card-overlay">
                <div class="card-category">WOMEN'S HEALTH • REPRODUCTIVE HEALTH • HORMONES</div>
                <div class="card-title">Is the birth control pill destroying women's sex drive?</div>
                <div class="card-description">Investigation of birth control pills' impact on women's libido.</div>
              </div>
            </div>

            <div class="card" data-url="https://www.bbc.com/news/articles/czx0dypkpvko" data-target="_blank">
              <img src="https://ichef.bbci.co.uk/news/800/cpsprodpb/68ad/live/1cfab9a0-8a6c-11f0-8ba8-9d1af6a803b3.jpg.webp" alt="Prescriptions" class="card-image">
              <div class="card-overlay">
                <div class="card-category">MEDICAL NEWS • HEALTH RESEARCH • CURRENT EVENTS</div>
                <div class="card-title">Cost of prescriptions rises year-on-year</div>
                <div class="card-description">Recent health-related news coverage and developments.</div>
              </div>
            </div>

            <div class="card" data-url="https://www.hopkinsmedicine.org/health/wellness-and-prevention/is-there-really-any-benefit-to-multivitamins" data-target="_blank">
              <img src="https://media.istockphoto.com/id/1414489487/photo/supplements-and-vitamins-on-a-white-background-selective-focus.jpg?s=612x612&w=0&k=20&c=FgfT2r6_yRH8Rlx5R5MGu-rX3fgAMefkl2QSkd_JkSk=" alt="Multivitamins" class="card-image">
              <div class="card-overlay">
                <div class="card-category">NUTRITION • SUPPLEMENTS • PREVENTIVE HEALTH</div>
                <div class="card-title">Is There Really Any Benefit to Multivitamins?</div>
                <div class="card-description">Evidence-based analysis of multivitamin health benefits</div>
              </div>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="carousel-slide">
            <div class="card" data-url="https://www.heart.org/en/health-topics/cardiac-rehab/managing-your-medicines/taking-control-of-your-medicines" data-target="_blank">
              <img src="https://www.heart.org/-/media/Images/Health-Topics/High-Blood-Pressure/man-holding-pills-and-glass-of-water.jpg?h=667&w=1000&sc_lang=en" alt="Medications" class="card-image">
              <div class="card-overlay">
                <div class="card-category">MEDICATION MANAGEMENT • HEALTHCARE EDUCATION</div>
                <div class="card-title">Taking Control of Your Medications</div>
                <div class="card-description">Guide to safely organizing and tracking prescription medications.</div>
              </div>
            </div>

            <div class="card" data-url="https://www.news-medical.net/news/20241008/Can-multivitamins-improve-mood-and-reduce-stress-in-older-adults.aspx" data-target="_blank">
              <img src="https://www.news-medical.net/image-handler/ts/20241008072446/ri/750/src/images/news/ImageForNews_792479_17283866854238540.jpg" alt="Multivitamins" class="card-image">
              <div class="card-overlay">
                <div class="card-category">AGING • MENTAL HEALTH • NUTRITIONAL SUPPLEMENTS</div>
                <div class="card-title">Can multivitamins improve mood and reduce stress in older adults?</div>
                <div class="card-description">Study on multivitamins improving mood in older adults.</div>
              </div>
            </div>

            <div class="card" data-url="https://www.todaysparent.com/toddler/taking-medicine" data-target="_blank">
              <img src="https://burtsrx.com/wp-content/uploads/2021/01/Getting-Your-Child-to-Take-Medication.jpg.webp" alt="Child takes medicine" class="card-image">
              <div class="card-overlay">
                <div class="card-category">PEDIATRIC HEALTH • PARENTING • MEDICATION SAFETY</div>
                <div class="card-title">How to get your child to take medicine</div>
                <div class="card-description">Parent resource for safely giving medicine to toddlers</div>
              </div>
            </div>
          </div>
        </div>

        <button class="carousel-nav prev" id="prevBtn">‹</button>
        <button class="carousel-nav next" id="nextBtn">›</button>

        <div class="carousel-indicators" id="indicators">
          <div class="indicator active" data-slide="0"></div>
          <div class="indicator" data-slide="1"></div>
          <div class="indicator" data-slide="2"></div>
        </div>
      </div>
    </div>
  </section>

  <?php
if (isset($_GET['search']) && !empty($_GET['search'])) {
    include 'config/connection.php';
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM medicine WHERE medicine_name LIKE '%$search%'";
    $result = mysqli_query($conn, $query);
?>
<section class="search-results py-5" style="background-color:#E8ECF1;">
  <div class="container">
    <h2 class="mb-4 text-center">
      Search results for "<span style="color:#7393A7;"><?php echo htmlspecialchars($search); ?></span>"
    </h2>
    <div class="row justify-content-center g-4">
      <?php
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo '
              <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                  <img src="uploads/'.htmlspecialchars($row['image']).'" class="card-img-top" alt="'.htmlspecialchars($row['medicine_name']).'">
                  <div class="card-body text-center">
                    <h5 class="card-title">'.htmlspecialchars($row['medicine_name']).'</h5>
                    <p class="text-muted">'.htmlspecialchars($row['category']).'</p>
                    <p class="fw-bold" style="color:#7393A7;">₱'.number_format($row['price'], 2).'</p>
                    <button class="btn btn-sm" style="background-color:#7393A7; color:white;">Reserve</button>
                  </div>
                </div>
              </div>';
          }
      } else {
          echo '<p class="text-muted text-center">No medicines found matching your search.</p>';
      }
      ?>
    </div>
  </div>
</section>
<?php } ?>

  <?php include 'footer.php'; ?>

  <script src="source/sidebar.js"></script>
  <script src="source/homepage.js"></script>
  <script>
    let currentSlide = 0;
    const totalSlides = 3;
    const carouselWrapper = document.getElementById('carouselWrapper');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const indicators = document.querySelectorAll('.indicator');

    function updateCarousel() {
      const translateX = -currentSlide * 100;
      carouselWrapper.style.transform = `translateX(${translateX}%)`;
      
      indicators.forEach((indicator, index) => {
        indicator.classList.toggle('active', index === currentSlide);
      });
    }

    function nextSlide() {
      currentSlide = (currentSlide + 1) % totalSlides;
      updateCarousel();
    }

    function prevSlide() {
      currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
      updateCarousel();
    }

    function goToSlide(slideIndex) {
      currentSlide = slideIndex;
      updateCarousel();
    }

    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);

    indicators.forEach((indicator, index) => {
      indicator.addEventListener('click', () => goToSlide(index));
    });

    let autoPlayInterval = setInterval(nextSlide, 5000);

    const carouselContainer = document.querySelector('.carousel-container');
    carouselContainer.addEventListener('mouseenter', () => {
      clearInterval(autoPlayInterval);
    });

    carouselContainer.addEventListener('mouseleave', () => {
      autoPlayInterval = setInterval(nextSlide, 5000);
    });

    let startX = 0;
    let endX = 0;

    carouselContainer.addEventListener('touchstart', (e) => {
      startX = e.touches[0].clientX;
    });

    carouselContainer.addEventListener('touchend', (e) => {
      endX = e.changedTouches[0].clientX;
      const diff = startX - endX;
      
      if (Math.abs(diff) > 50) {
        if (diff > 0) {
          nextSlide();
        } else {
          prevSlide();
        }
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') {
        prevSlide();
      } else if (e.key === 'ArrowRight') {
        nextSlide();
      }
    });

    document.querySelectorAll('.card').forEach(card => {
      card.addEventListener('click', function() {
        const url = this.dataset.url;
        const target = this.dataset.target;
        
        if (url) {
          if (target === '_blank') {
            window.open(url, '_blank');
          } else {
            window.location.href = url;
          }
        }
      });
    });
  </script>
</body>
</html>