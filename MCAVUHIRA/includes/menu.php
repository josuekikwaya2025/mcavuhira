<?php $current = isset($_GET['page']) ? $_GET['page'] : 'accueil'; ?>
<nav class="main-menu">
  <button class="menu-toggle" onclick="toggleMenu()">☰</button>
  <ul id="menu-list">
    <li><a class="menu-link <?php echo $current==='accueil'?'active':''; ?>" href="?page=accueil">Accueil</a></li>
    <li><a class="menu-link <?php echo $current==='apropos'?'active':''; ?>" href="?page=apropos">À propos</a></li>
    <li><a class="menu-link <?php echo $current==='activites'?'active':''; ?>" href="?page=activites">Activités</a></li>
    <li><a class="menu-link <?php echo $current==='contact'?'active':''; ?>" href="?page=contact">Contact</a></li>
  </ul>
  <!--<div class="menu-socials">
    <a href="https://wa.me/243827512519" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp" class="ms-btn ms-whatsapp">W</a>
    <a href="https://www.facebook.com/vuhira.mca/" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook" class="ms-btn ms-facebook">f</a>
    <a href="http://www.youtube.com/@m.c.a.vuhira2121" target="_blank" rel="noopener" aria-label="YouTube" title="YouTube" class="ms-btn ms-youtube">▶</a>
  </div>-->
</nav>
