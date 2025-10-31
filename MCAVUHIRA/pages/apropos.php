<section class="apropos">
  <h2>À propos du sanctuaire</h2>
  <div class="apropos-hero">
    <div class="apropos-hero__overlay">
      <div class="apropos-hero__title">« Venez à moi, vous tous qui peinez »</div>
      <div class="apropos-hero__subtitle">Un lieu de prière, de paix et de réconciliation</div>
    </div>
  </div>

  <div class="apropos-tabs">
    <button class="tab-link active" data-target="#tab-presentation">Mission pastorale</button>
    <button class="tab-link" data-target="#tab-cursus">Liturgie & formations</button>
    <button class="tab-link" data-target="#tab-admission">Pèlerinages & inscriptions</button>
    <button class="tab-link" data-target="#tab-contact">Contact & accès</button>
  </div>

  <div id="tab-presentation" class="tab-panel active">
    <div class="apropos-section reveal">
      <p>Lieu de prière et de consolation, le sanctuaire MCA VUHIRA accueille fidèles et pèlerins pour rencontrer le Christ par la Parole, les sacrements et l’adoration. Notre mission : prier, servir, réconcilier.</p>
    </div>

    <div class="apropos-media reveal">
      <img src="images/sanctuaire.jpg" alt="Sanctuaire MCA VUHIRA" />
      <img src="images/autel.jpg" alt="Autel et liturgie" />
      <img src="images/chapelle.jpg" alt="Chapelle d’adoration" />
      <img src="images/Assemblee.jpg" alt="Assemblée en prière" />
    </div>

    <h3>Notre mission</h3>
    <div class="apropos-grid reveal">
      <div class="apropos-card"><strong>Prière</strong> – Liturgie, adoration et chapelet au cœur de la vie du sanctuaire.</div>
      <div class="apropos-card"><strong>Miséricorde</strong> – Écoute, confession et guérison intérieure.</div>
      <div class="apropos-card"><strong>Communion</strong> – Fraternité, charité et témoignage missionnaire.</div>
    </div>

    <h3>Nos valeurs</h3>
    <div class="apropos-grid reveal">
      <div class="apropos-card"><strong>Foi</strong> – Tout par le Christ et pour sa gloire.</div>
      <div class="apropos-card"><strong>Service</strong> – Accueil simple, écoute vraie, disponibilité.</div>
      <div class="apropos-card"><strong>Excellence</strong> – Soin de la liturgie et de la formation.</div>
    </div>

    <h3>Services essentiels</h3>
    <div class="apropos-grid reveal">
      <div class="apropos-card">Messe dominicale et en semaine</div>
      <div class="apropos-card">Adoration eucharistique</div>
      <div class="apropos-card">Parcours de formation et retraites</div>
      <div class="apropos-card">Accompagnement spirituel</div>
    </div>

    <div class="apropos-strip reveal">
      <img src="images/batiment.jpg" alt="Bâtiments du sanctuaire" />
      <img src="images/Batiment-bukoba-tanzania.jpg" alt="Lieu de pèlerinage" />
    </div>

    <h3>Pèlerinages et accueil</h3>
    <div class="apropos-section reveal">
      <ul>
        <li>Groupes et individuels bienvenus (réservation conseillée).</li>
        <li>Programme communiqué à l’avance selon le calendrier.</li>
        <li>Contactez l’équipe pour préparer votre venue.</li>
      </ul>
    </div>
  </div>

  <div id="tab-cursus" class="tab-panel">
    <div class="apropos-section reveal">
      <p>Le sanctuaire propose des parcours de croissance spirituelle, adaptés aux différentes étapes de la vie chrétienne : initiation à la prière, approfondissement biblique, vie sacramentelle, mission et engagement.</p>
      <ul>
        <li>Parcours « Découvrir et vivre la prière »</li>
        <li>Parcours « Parole de Dieu et vie quotidienne »</li>
        <li>Parcours « Guérison intérieure et réconciliation »</li>
        <li>Parcours « Mission et charité »</li>
      </ul>
    </div>
  </div>

  <div id="tab-admission" class="tab-panel">
    <div class="apropos-section reveal">
      <p>Pour participer à nos retraites et parcours, il est conseillé de s’inscrire à l’avance. Les inscriptions se font selon un calendrier communiqué par l’équipe pastorale. Les groupes peuvent réserver des créneaux dédiés.</p>
      <ul>
        <li>Inscription préalable recommandée pour retraites et veillées prolongées</li>
        <li>Formulaire d’intérêt disponible auprès de l’équipe d’accueil</li>
        <li>Confirmation après validation des dates et disponibilités</li>
      </ul>
    </div>
  </div>

  <div id="tab-contact" class="tab-panel">
    <div class="contact-wrap">
      <div class="contact-left">
        <div class="contact-head">Contacter le sanctuaire</div>
        <div class="contact-identity">
          <div class="contact-name">Sanctuaire Marie Consolatrice des Affligés (MCA VUHIRA)</div>
          <div>Adresse (exemple) — compléter selon vos coordonnées</div>
          <div>☎ +243 XX XXX XX XX</div>
          <div>✉ contact@mcavuhira.org</div>
        </div>
        <form class="contact-form" onsubmit="event.preventDefault(); alert('Merci, votre message a été envoyé.');">
          <label>Nom</label>
          <input type="text" placeholder="Saisissez votre nom" required />
          <label>Email</label>
          <input type="email" placeholder="Saisissez votre adresse email" required />
          <label>Message</label>
          <textarea rows="6" placeholder="Saisissez votre message" required></textarea>
          <button type="submit">Envoyer</button>
        </form>
      </div>
      <div class="contact-right">
        <div class="map-box">
          <iframe title="Localisation" src="https://www.google.com/maps?q=MCA%20VUHIRA&hl=fr&z=15&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="map-link"><a href="https://maps.app.goo.gl/5cotq2fJXAU9L9tg9" target="_blank" rel="noopener">Voir MCA VUHIRA sur Google Maps</a></div>
      </div>
    </div>
  </div>
</section>
<style>
  /* Présentation inspirée d'ESIS, couleurs du projet (#b30000, fonds clairs, textes sobres) */
  .apropos {
    background-color: #fdfdfb;
    padding: 4rem 2rem;
    margin: 0;
    border: none;
  }
  .apropos h2 {
    font-size: 2rem;
    margin: 0 0 1rem 0;
    color: #b30000;
    text-align: center;
  }
  /* Hero */
  .apropos-hero { position: relative; max-width: 1000px; margin: 0 auto 1rem auto; height: 220px; border-radius: 16px; overflow: hidden; background: url('images/sanctuaire.jpg') center/cover no-repeat; box-shadow: 0 12px 28px rgba(0,0,0,0.06); }
  .apropos-hero__overlay { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,0.25), rgba(0,0,0,0.5)); display: flex; flex-direction: column; align-items: center; justify-content: center; color: #fff; text-align: center; padding: 1rem; }
  .apropos-hero__title { font-size: 1.4rem; font-weight: 700; }
  .apropos-hero__subtitle { opacity: 0.95; margin-top: 0.25rem; }
  /* Tabs */
  .apropos-tabs {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 0.5rem;
    max-width: 1000px;
    margin: 0.5rem auto 1.5rem auto;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
  }
  .tab-link {
    background: #f7f7f7;
    border: 1px solid #ddd;
    color: #222;
    padding: 0.6rem 1rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .tab-link:hover { background: #fff; }
  .tab-link.active {
    border-color: #b30000;
    color: #b30000;
    box-shadow: 0 0 0 2px rgba(179,0,0,0.08) inset;
    background: #fff;
  }
  .tab-panel { display: none; }
  .tab-panel.active { display: block; }
  .apropos p {
    color: #333;
    line-height: 1.7;
    max-width: 980px;
    margin: 0 auto 1rem auto;
  }
  .apropos h3 {
    color: #b30000;
    margin: 2.5rem auto 0.75rem auto;
    max-width: 980px;
  }
  .apropos ul, .apropos ol {
    max-width: 980px;
    margin: 0 auto 1.5rem auto;
    padding-left: 1.25rem;
    color: #222;
  }
  .apropos li { margin: 0.4rem 0; }

  /* Blocs sectionnés façon cartes */
  .apropos-section {
    background-color: #fff;
    border: 1px solid #e8e8e8;
    border-left: 4px solid #b30000;
    border-radius: 8px;
    padding: 1.25rem 1.25rem 1rem 1.25rem;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    max-width: 1000px;
    margin: 1rem auto;
  }
  .apropos-section + .apropos-section { margin-top: 1.25rem; }

  /* Grille pour valeurs et missions */
  .apropos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1rem;
    max-width: 1000px;
    margin: 1rem auto;
  }
  .apropos-card {
    background-color: #fff;
    border: 1px solid #ddd;
    border-top: 3px solid #b30000;
    border-radius: 8px;
    padding: 1rem;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  }
  .apropos-card strong { color: #b30000; }

  /* Media blocks */
  .apropos-media { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem; max-width: 1000px; margin: 0.5rem auto 1rem auto; }
  .apropos-media img { width: 100%; height: 160px; object-fit: cover; border-radius: 8px; }
  .apropos-strip { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 0.75rem; max-width: 1000px; margin: 0.5rem auto 1rem auto; }
  .apropos-strip img { width: 100%; height: 140px; object-fit: cover; border-radius: 8px; }

  /* Accent de titre */
  .apropos-title-accent {
    display: inline-block;
    padding-bottom: 0.4rem;
    border-bottom: 3px solid #b30000;
  }

  /* Apparition douce au scroll */
  .reveal { opacity: 0; transform: translateY(16px); transition: opacity 600ms ease, transform 600ms ease; }
  .reveal.in-view { opacity: 1; transform: translateY(0); }

  /* Contact bloc */
  .contact-wrap {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    max-width: 1000px;
    margin: 1rem auto;
  }
  .contact-left, .contact-right {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    padding: 1rem;
  }
  .contact-head {
    background: #e9f4ea;
    border: 1px solid #d9eadb;
    color: #222;
    border-left: 4px solid #b30000;
    padding: 0.8rem 1rem;
    border-radius: 6px;
    font-weight: 600;
    margin-bottom: 1rem;
  }
  .contact-identity { margin-bottom: 1rem; }
  .contact-name { font-weight: 600; color: #222; margin-bottom: 0.25rem; }
  .contact-form label { display: block; margin: 0.6rem 0 0.25rem 0; color: #333; }
  .contact-form input,
  .contact-form textarea {
    width: 100%;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 0.7rem 0.8rem;
    background: #fff;
    color: #222;
    outline: none;
  }
  .contact-form input:focus,
  .contact-form textarea:focus { border-color: #b30000; box-shadow: 0 0 0 3px rgba(179,0,0,0.08); }
  .contact-form button {
    margin-top: 0.8rem;
    background: #b30000;
    color: #fff;
    border: 1px solid #b30000;
    border-radius: 6px;
    padding: 0.7rem 1rem;
    cursor: pointer;
  }
  .map-box iframe { width: 100%; height: 260px; border: 0; border-radius: 6px; }
  .map-link { text-align: center; margin-top: 0.5rem; color: #b30000; font-weight: 500; }

  @media (max-width: 768px) {
    .apropos { padding: 3rem 1rem; }
    .contact-wrap { grid-template-columns: 1fr; }
  }
</style>

<script>
  // Ajoute des conteneurs style ESIS sans modifier le contenu sémantique
  (function enhanceAproposPresentation() {
    const root = document.querySelector('.apropos');
    if (!root) return;

    // Tabs behavior
    const links = root.querySelectorAll('.tab-link');
    const panels = root.querySelectorAll('.tab-panel');
    links.forEach((btn) => {
      btn.addEventListener('click', () => {
        links.forEach((b) => b.classList.remove('active'));
        panels.forEach((p) => p.classList.remove('active'));
        btn.classList.add('active');
        const target = root.querySelector(btn.getAttribute('data-target'));
        if (target) target.classList.add('active');
      });
    });

    // Marquer toutes les sections logiques comme blocs stylés
    const headings = root.querySelectorAll('h3');
    headings.forEach((h3) => {
      if (!h3.classList.contains('apropos-title-accent')) {
        h3.classList.add('apropos-title-accent');
      }
      const wrapper = document.createElement('div');
      wrapper.className = 'apropos-section reveal';
      // Regrouper le contenu jusqu'au prochain h3 ou fin
      let node = h3.nextSibling;
      const toMove = [];
      while (node) {
        if (node.nodeType === 1 && node.tagName === 'H3') break;
        toMove.push(node);
        node = node.nextSibling;
      }
      h3.after(wrapper);
      toMove.forEach((n) => wrapper.appendChild(n));
      // Déplacer le titre dans le bloc pour l’uniformité visuelle
      wrapper.prepend(h3);
    });

    // Transformer certaines listes en cartes
    root.querySelectorAll('h3 + ul, h3 + ol').forEach((list) => {
      const grid = document.createElement('div');
      grid.className = 'apropos-grid';
      const items = Array.from(list.children);
      items.forEach((li) => {
        const card = document.createElement('div');
        card.className = 'apropos-card';
        card.innerHTML = li.innerHTML;
        grid.appendChild(card);
      });
      list.replaceWith(grid);
    });

    // Effet apparition au scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) entry.target.classList.add('in-view');
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
  })();
</script>
