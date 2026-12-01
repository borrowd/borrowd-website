<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/partials/i18n.php'; ?>
<!DOCTYPE html>
<html lang="<?= i18n_lang_tag() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= t('Team — Borrow\'d') ?></title>
  <meta name="description" content="<?= t('Borrow\'d is a nonprofit, volunteer-powered project. Meet the people bringing it to life.') ?>">
  <link rel="icon" href="../assets/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/css/styles.css'); ?>">
  <!-- link rel="stylesheet" href="../css/styles.css" -->
  <!-- Plausible Analytics (privacy-friendly, cookieless). -->
  <script defer data-domain="borrowd.org" src="https://plausible.io/js/script.js"></script>
  <?php i18n_hreflang_links(); ?>
</head>
<body>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/header.php'; ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <div class="about">
        <h2><?= t('About') ?></h2>  
        <p class="lead"><?= t('Borrow\'d is a nonprofit, volunteer-powered project on a mission to make borrowing as easy as buying.') ?></p>
        <p><?= t_html('It began as a project in the <a href="https://climatebase.org/">Climatebase accelerator</a> and has been supported by a generous grant from the <a href="https://weedenfoundation.org/">Weeden Foundation</a>.') ?></p>
        <p><?= t_html('Borrow\'d is registered 501(c)(3), built by a diverse team who share a vision for reducing waste, strengthening community ties, and creating more sustainable ways of living. <a href="/roadmap/">Check out our roadmap</a> if you\'d like to see how you can help out! If you\'d prefer to help out financially, you <a href="https://www.every.org/borrowd?code=5d4801ab#/donate">can donate to the project here</a>.') ?></p>
        <div class="team-group">
          <h2><?= t('Team') ?></h2>
          <p><?= t('Borrow\'d was built the same way it\'s meant to be used — by sharing what we have. From around the world, our volunteer contributors have brought their time, skills, and creativity together to make this platform possible. Every contribution matters, and we\'re grateful for them all.') ?> 
        </div>
        <div class="team-group">
        <h3><?= t('Leadership (Board)') ?></h3>
          <div class="team-grid">
          <a class="member" href="https://www.linkedin.com/in/ikhurgel/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/ik.jpg" alt=""></span>
            <span class="name">Ike Khurgel</span>
            <span class="role"><?= t('Founder, Executive Director') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/silvanabacigalupo/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/sb.jpg" alt=""></span>
            <span class="name">Silvana Bacigalupo</span>
            <span class="role"><?= t('Head of Operations') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/adam-kaufman-1a501119/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/ak.jpg" alt=""></span>
            <span class="name">Adam Kaufman</span>
            <span class="role"><?= t('Head of Technology') ?></span>
          </a>
          </div>
        </div>
        </div>

        <div class="team-group">
          <h3><?= t('Contributors') ?></h3>
          <div class="team-grid">
          <a class="member" href="https://www.linkedin.com/in/sbeachdev/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/sb.png" alt=""></span>
            <span class="name">Sean Beach</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/chernyberbesi/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/cp.jpg" alt=""></span>
            <span class="name">Cherny Berbesí</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/ben-debutts/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/bd.jpg" alt=""></span>
            <span class="name">Ben deButts</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/vincent-guzman/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/vg.jpg" alt=""></span>
            <span class="name">Vincent Guzman</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/irenajurisic92/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/ij.jpg" alt=""></span>
            <span class="name">Irena Jurisic</span>
            <span class="role"><?= t('Illustrator') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/leilaloezer/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/ll.jpg" alt=""></span>
            <span class="name">Leila Loezer</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/jeff-pendy-910b502b2/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/jp.jpg" alt=""></span>
            <span class="name">Jeff Pendy</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/anupamsanidhya/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/as.jpg" alt=""></span>
            <span class="name">Anupam Sanidhya</span>
            <span class="role"><?= t('Product Manager') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/brian-seba/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/bs.jpg" alt=""></span>
            <span class="name">Brian Seba</span>
            <span class="role"><?= t('UX Designer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/jennscheer/" target="_blank" rel="noopener">
            <span class="avatar"><img src="../assets/team/js.jpg" alt=""></span>
            <span class="name">Jenn Scheer</span>
            <span class="role"><?= t('UX Designer') ?></span>
          </a>
          </div>
        </div>

        <div class="team-group">
          <h3><?= t('Project Alumni') ?></h3>
          <p><?= t('Borrow\'d has been shaped by many people who shared their time, skills, and care during earlier chapters of the project. Their contributions helped lay the groundwork for what exists today, and we\'re deeply grateful for the role they played in bringing Borrow\'d to life.') ?></p>
          <div class="team-grid alumni-grid">
          <a class="member" href="https://www.linkedin.com/in/joshuacbook/" target="_blank" rel="noopener">
            <span class="name">Joshua Book</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/nicole-cuenca-73575760/" target="_blank" rel="noopener">
            <span class="name">Nicole Cuenca</span>
            <span class="role"><?= t('Non-profit consultant') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/hannah-dick/" target="_blank" rel="noopener">
            <span class="name">Hannah Dick</span>
            <span class="role"><?= t('Design Support') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/anna-greenstein-0041a71b6/" target="_blank" rel="noopener">
            <span class="name">Anna Greenstein</span>
            <span class="role"><?= t('Partnerships') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/moureenhamutenya/" target="_blank" rel="noopener">
            <span class="name">Moureen Hamutenya</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/kevin-h-1346281bb/" target="_blank" rel="noopener">
            <span class="name">Kevin Hines</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/ryanjendoubi/" target="_blank" rel="noopener">
            <span class="name">Ryan Jendoubi</span>
            <span class="role"><?= t('Lead Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/tom-jones-4375a3159/" target="_blank" rel="noopener">
            <span class="name">Tom Jones</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/hollikearns/" target="_blank" rel="noopener">
            <span class="name">Holli Kearns</span>
            <span class="role"><?= t('Marketing') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/bhumikalathia/" target="_blank" rel="noopener">
            <span class="name">Bhumika Lathia</span>
            <span class="role"><?= t('Product Marketing') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/elena-lisovskaia-66807b243/" target="_blank" rel="noopener">
            <span class="name">Elena Lisovskaia</span>
            <span class="role"><?= t('QA Engineer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/clement-liu/" target="_blank" rel="noopener">
            <span class="name">Clement Liu</span>
            <span class="role"><?= t('Design') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/caitlint/" target="_blank" rel="noopener">
            <span class="name">Caitlin McMahon</span>
            <span class="role"><?= t('Product Director') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/kmacedo/" target="_blank" rel="noopener">
            <span class="name">Karla Seaton-Macedo</span>
            <span class="role"><?= t('Illustrator') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/sallynorthmore/" target="_blank" rel="noopener">
            <span class="name">Sally Northmore</span>
            <span class="role"><?= t('Product Manager') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/pushpitasaha/" target="_blank" rel="noopener">
            <span class="name">Pushpita Saha</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/khoa-tran-43b202336/" target="_blank" rel="noopener">
            <span class="name">Khoa Tran</span>
            <span class="role"><?= t('Developer') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/ritatroyer/" target="_blank" rel="noopener">
            <span class="name">Rita Troyer</span>
            <span class="role"><?= t('Brand Director') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/di-xu-a30151182/" target="_blank" rel="noopener">
            <span class="name">Di Xu</span>
            <span class="role"><?= t('Project Manager') ?></span>
          </a>
          <a class="member" href="https://www.linkedin.com/in/abigail-zhuk/" target="_blank" rel="noopener">
            <span class="name">Abigail Zhuk</span>
            <span class="role"><?= t('UX Designer') ?></span>
          </a>
          </div>
        </div>

        <div class="team-group">
          <h3><?= t('Legal') ?></h3>
          <p><?= t('We are deeply grateful for the generous legal support provided by:') ?></p>
          <div class="legal-block">
            <h4>New Business Community Law Clinic</h4>
            <ul class="legal-list">
              <li><strong>Bill Kell</strong>, <?= t('Supervising Attorney') ?></li>
              <li><strong>Hajun Jeon</strong>, <?= t('Clinic Associate') ?></li>
              <li><strong>Jacob Rivera</strong>, <?= t('Clinic Associate') ?></li>
            </ul>
          </div>
          <div class="legal-block">
            <h4>Cardozo Law Clinic</h4>
            <ul class="legal-list">
              <li><strong>Mariana Acevedo Nuevo</strong>, <?= t('Supervising Attorney') ?></li>
              <li><strong>Nick Cipriani</strong>, <?= t('Clinic Associate') ?></li>
              <li><strong>Helena Daubourg</strong>, <?= t('Clinic Associate') ?></li>
              <li><strong>Alyssa Knecht</strong>, <?= t('Clinic Associate') ?></li>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include $_SERVER['DOCUMENT_ROOT'] . '/partials/footer.php'; ?>
</body>
</html>
