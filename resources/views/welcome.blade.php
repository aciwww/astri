<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio - Astri Dwi Lestari</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Inter', sans-serif;
    background: #ffffff;
    min-height: 100vh;
    color: #222;
  }

  /* NAVBAR */
  nav {
    background: #a8d8d8;
    padding: 0 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 56px;
    gap: 48px;
    position: sticky;
    top: 0;
    z-index: 100;
  }

  nav button {
    background: none;
    border: none;
    color: #222;
    font-family: 'Inter', sans-serif;
    font-size: 15px;
    font-weight: 400;
    cursor: pointer;
    padding: 4px 0;
    transition: font-weight 0.2s;
  }

  nav button:hover, nav button.active {
    font-weight: 700;
  }

  /* PAGES */
  .page { display: none; }
  .page.active { display: block; animation: fadeIn 0.3s ease; }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* ===================== HOME ===================== */
  #home {
    display: none;
    min-height: calc(100vh - 56px);
    padding: 80px 100px;
    align-items: center;
    justify-content: space-between;
    gap: 60px;
  }
  #home.active { display: flex; }

  .home-text h1 {
    font-size: 28px;
    font-weight: 700;
    color: #222;
    margin-bottom: 20px;
  }

  .home-text p {
    font-size: 15px;
    color: #444;
    line-height: 1.8;
    max-width: 480px;
  }

  .home-photo {
    width: 260px;
    height: 260px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    background: #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
    font-weight: 700;
    color: #888;
  }

  .home-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  /* ===================== ABOUT ===================== */
  #about { display: none; min-height: calc(100vh - 56px); }
  #about.active { display: block; }

  .section-title {
    text-align: center;
    font-size: 20px;
    font-weight: 700;
    color: #222;
    padding: 36px 0 28px;
  }

  .about-content {
    padding: 0 80px 60px;
  }

  .about-top-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 40px;
  }

  .about-col h3 {
    font-size: 15px;
    font-weight: 700;
    color: #222;
    margin-bottom: 12px;
    text-align: center;
  }

  .about-box {
    background: #d9d9d9;
    border-radius: 4px;
    padding: 16px 20px;
    font-size: 14px;
    color: #333;
    line-height: 1.7;
    min-height: 90px;
    text-align: center;
    display: flex;
    align-items: center; 
    justify-content: center;
  }

  .about-bottom-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 40px;
  }

  .about-bottom-col h3 {
    font-size: 15px;
    font-weight: 700;
    color: #222;
    margin-bottom: 12px;
    text-align: center;
  }

  .about-bottom-col .about-box {
    text-align: center;
  }

  /* ===================== SKILLS ===================== */
  #skills { display: none; min-height: calc(100vh - 56px); }
  #skills.active { display: block; }

  .skills-content {
    padding: 0 80px 60px;
  }

  .skills-table {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 80px;
    max-width: 700px;
    margin: 0 auto;
  }

  .skills-col-title {
    font-size: 15px;
    font-weight: 700;
    color: #222;
    margin-bottom: 16px;
    text-align: center;
  }

  .skill-item-box {
    background: #d9d9d9;
    border-radius: 4px;
    padding: 12px 20px;
    font-size: 14px;
    color: #333;
    text-align: center;
    margin-bottom: 16px;
  }

  /* ===================== EXPERIENCE ===================== */
  #experience { display: none; min-height: calc(100vh - 56px); }
  #experience.active { display: block; }

  .exp-content {
    padding: 0 60px 60px;
  }

  .exp-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 24px;
  }

  .exp-card {
    background: #d9d9d9;
    border-radius: 4px;
    padding: 24px 20px;
    min-height: 200px;
  }

  .exp-card h4 {
    font-size: 14px;
    font-weight: 700;
    color: #222;
    text-align: center;
    margin-bottom: 4px;
  }

  .exp-date {
    font-size: 12px;
    color: #555;
    text-align: center;
    margin-bottom: 16px;
  }

  .exp-card p {
    font-size: 13px;
    color: #333;
    line-height: 1.7;
  }

  /* ===================== PROJECTS ===================== */
  #projects { display: none; min-height: calc(100vh - 56px); }
  #projects.active { display: block; }

  .proj-content {
  padding: 0 15px 60px;
  text-align: center;
  }

  .proj-desc {
    font-size: 14px;
    color: #333;
    line-height: 1.8;
    text-align: center;
    margin-bottom: 20px;
  }

  .proj-screenshot {
    width: 100%;
    max-width: 350px;
    margin: 0 auto 24px;
    display: block;
    border: 1px solid #ddd;
    border-radius: 4px;
  }

  .proj-screenshot-placeholder {
    width: 100%;
    max-width: 350px;
    height: 220px;
    background: #f0f0f0;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin: 0 auto 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
  }

  .proj-label {
    font-size: 13px;
    font-weight: 700;
    color: #222;
    margin-bottom: 8px;
  }

  /* ===================== CONTACT ===================== */
  #contact { display: none; min-height: calc(100vh - 56px); }
  #contact.active { display: block; }

  .contact-content {
    padding: 0 120px 60px;
    max-width: 600px;
  }

  .contact-item {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
  }

  .contact-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .contact-icon img {
    width: 48px;
    height: 48px;
    object-fit: contain;
  }

  .contact-item span {
    font-size: 15px;
    font-weight: 700;
    color: #222;
  }
</style>
</head>
<body>

<nav>
  <button onclick="showPage('home')" class="active">Home</button>
  <button onclick="showPage('about')">About</button>
  <button onclick="showPage('skills')">Skils</button>
  <button onclick="showPage('experience')">Experience</button>
  <button onclick="showPage('projects')">Projects</button>
  <button onclick="showPage('contact')">Contact</button>
</nav>

<!-- HOME -->
<div id="home" class="page active">
  <div class="home-text">
    <h1>Saya Astri Dwi Lestari</h1>
    <p>saat ini saya sedang menempuh pendidikan di jurusan PPLG dan terus mengembangkan kemampuan dan pengalaman melalui pembelajaran serta mengerjakan berbagai project</p>
  </div>
  <div class="home-photo">
    <img src="{{ asset('images/ciww.jpg') }}" alt="Foto Profil">
</div>
      
</div>

<!-- ABOUT -->
<div id="about" class="page">
  <h2 class="section-title">About</h2>
  <div class="about-content">
    <div class="about-top-row">
      <div class="about-col">
        <h3>Description</h3>
        <div class="about-box">Saya percaya bahwa proses belajar yang konsisten dapat membawa perubahan yang lebih baik di masa depan</div>
      </div>
      <div class="about-col">
        <h3>Professional Vision</h3>
        <div class="about-box">Menjadi pribadi yang kompeten, inovatif, dan dapat memberikan manfaat melalui teknologi</div>
      </div>
    </div>
    <div class="about-bottom-row">
      <div class="about-bottom-col">
        <h3>Mission</h3>
        <div class="about-box">Belajar dengan sungguh-sungguh, Mengembangkan keterampilan, Menghasilkan karya dan solusi yang bermanfaat</div>
      </div>
      <div class="about-bottom-col">
        <h3>Location</h3>
        <div class="about-box">Cikanyere, Tasikmalaya</div>
      </div>
      <div class="about-bottom-col">
        <h3>Date of Birth</h3>
        <div class="about-box">11 April 2009</div>
      </div>
    </div>
  </div>
</div>

<!-- SKILLS -->
<div id="skills" class="page">
  <h2 class="section-title">Skils</h2>
  <div class="skills-content">
    <div class="skills-table">
      <div>
        <div class="skills-col-title">Skil Name</div>
        <div class="skill-item-box">Canva</div>
        <div class="skill-item-box">Memasak</div>
        <div class="skill-item-box">Main badminton</div>
      </div>
      <div>
        <div class="skills-col-title">Categori</div>
        <div class="skill-item-box">Advanced</div>
        <div class="skill-item-box">Expert</div>
        <div class="skill-item-box">Intermediate</div>
      </div>
    </div>
  </div>
</div>

<!-- EXPERIENCE -->
<div id="experience" class="page">
  <h2 class="section-title">Experience</h2>
  <div class="exp-content">
    <div class="exp-grid">
      <div class="exp-card">
        <h4>Ketua irema</h4>
        <div class="exp-date">29 juli - 23 agustus</div>
        <p>Memimpin dan mengoordinasikan anggota Irema dalam menjalankan kegiatan keagamaan, serta menjaga kerja sama antar anggota organisasi</p>
      </div>
      <div class="exp-card">
        <h4>Lomba fashion show</h4>
        <div class="exp-date">30 januari 2025</div>
        <p>Berpartisipasi dalam lomba fashion show, menampilkan kreativitas, kepercayaan diri, serta kemampuan tampil di depan umum</p>
      </div>
      <div class="exp-card">
        <h4>Bendahara kelas</h4>
        <div class="exp-date">31 agustus - sekarang</div>
        <p>Bertangggung jawab mengelola keuangan kelas, mencatat pemasukan dan pengeluaran, serta membantu kebutuhan dan kegiatan kelas</p>
      </div>
    </div>
  </div>
</div>

<!-- PROJECTS -->
<div id="projects" class="page">
  <h3 class="section-title">Projects</h3>
  <div class="proj-content">
    <p class="proj-desc">dashboard sistem perpustakaan yang dibuat menggunakan Laravel + Filament Admin Panel. Dashboard berfungsi sebagai halaman utama untuk melihat ringkasan data dan mengakses menu-menu penting.</p>
    <img src="images/dashboard.png" alt="Project" alt="screenshot" style="max-width: 1100px; width 100%";>
    <p class="proj-desc">Jadi secara sederhana, halaman itu dibuat sebagai form transaksi penjualan/kasir (POS) agar proses penjualan menjadi lebih cepat, akurat, dan terdokumentasi dalam sistem</p>
    <div class="proj-label">Tambah dan Edit</div>
    <img src="images/kasir.png" alt="Project" style="max-width: 1200px; width 100%";>
  </div>
</div>

<!-- CONTACT -->
<div id="contact" class="page">
  <h2 class="section-title">Contact</h2>
  <div class="contact-content">
    <div class="contact-item">
      <div class="contact-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
      </div>
      <span>087849334598</span>
    </div>
    <div class="contact-item">
      <div class="contact-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="Instagram">
      </div>
      <span>astri.011</span>
    </div>
    <div class="contact-item">
      <div class="contact-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/8/82/Telegram_logo.svg" alt="Telegram">
      </div>
      <span>aciww11</span>
    </div>
    <div class="contact-item">
      <div class="contact-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/7/7e/Gmail_icon_%282020%29.svg" alt="Gmail">
      </div>
      <span>astridwilestari0@gmail.com</span>
    </div>
  </div>
</div>

<script>
  function showPage(id) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('nav button').forEach(b => b.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    const map = {home:0, about:1, skills:2, experience:3, projects:4, contact:5};
    document.querySelectorAll('nav button')[map[id]].classList.add('active');
    window.scrollTo(0, 0);
  }
</script>
</body>
</html>