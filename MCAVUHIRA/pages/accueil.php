<section class="hero-carousel">
  <div class="carousel">
    <div class="slide active" style="background-image: url('images/chapelle.jpg');"></div>
    <div class="slide" style="background-image: url('images/sanctuaire.jpg');"></div>
    <div class="slide" style="background-image: url('images/Batiment-bukoba-tanzania.jpg');"></div>
  </div>
  <div class="overlay">
    <h1>Un refuge pour l’âme</h1>
    <p>Marie Consolatrice des Affligés vous accueille dans la paix, la prière et la lumière du Christ.</p>
    <button onclick="scrollToSection('presentation')">Découvrir le sanctuaire</button>
  </div>
</section>



<section id="presentation" class="presentation">
  <h2>Le cœur du sanctuaire</h2>
  <div class="presentation-grid">
    <div class="presentation-card">
      <img src="images/autel.jpg" alt="Autel du sanctuaire" />
      <p>« L’autel, lieu du sacrifice et de la rencontre » – inspiré de la liturgie eucharistique.</p>
    </div>
    <div class="presentation-card">
      <img src="images/batiment.jpg" alt="Chapelle de prière" />
      <p>« Silence et adoration » – la chapelle invite à la contemplation et à l’écoute intérieure.</p>
    </div>
    <div class="presentation-card">
      <img src="images/Assemblee.jpg" alt="Procession mariale" />
      <p>« Sous ton manteau, nous trouvons refuge » – procession mariale et chants de supplication.</p>
    </div>
  </div>
</section>



<section id="enseignements" class="enseignements">
  <h2>Echos du sanctuaire</h2>
  <div class="videos-grid">
    <div class="video-card">
      <iframe src="https://www.youtube.com/embed/dpYGlGhUUH4" frameborder="0" allowfullscreen></iframe>
      <p>Visite pastorale de Mgr Sikuli – 3 octobre 2025</p>
    </div>
    <div class="video-card">
      <iframe src="https://www.youtube.com/embed/AE_bhRDbCag" frameborder="0" allowfullscreen></iframe>
      <p>Historique du sanctuaire – Abbé Emmanuel Kangitsi</p>
    </div>
  </div>
</section>


<script>
  let current = 0;
  const slides = document.querySelectorAll('.slide');

  setInterval(() => {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
  }, 5000); // Change toutes les 5 secondes
</script>

