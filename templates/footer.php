<footer aria-label="Footer PT SITOERAH" class="w-full mt-auto">
  <style>
    footer {
      background: linear-gradient(180deg, #15202B 0%, #0F1A28 100%);
      padding: 40px 5vw 20px 5vw;
      box-sizing: border-box;
      color: #B0B7C3;
    }
    .footer-container {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      justify-content: space-between;
      max-width: 1200px;
      margin: 0 auto;
    }
    .footer-column {
      flex: 1 1 220px;
      min-width: 200px;
    }
    .footer-column h3 {
      margin-bottom: 16px;
      font-weight: 700;
      font-size: 1.1rem;
      color: #E1E8F7;
    }
    .footer-column p, .footer-column a {
      font-size: 0.9rem;
      line-height: 1.6;
      color: #B0B7C3;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .footer-column a:hover {
      color: #55A6FF;
    }
    .footer-bottom {
      text-align: center;
      border-top: 1px solid #2C394B;
      margin-top: 30px;
      padding-top: 15px;
      font-size: 0.85rem;
      color: #455A75;
    }
    @media (max-width: 600px) {
      .footer-container {
        flex-direction: column;
        gap: 30px;
      }
      .footer-column {
        min-width: 100%;
      }
    }
  </style>
  <div class="footer-container">
    <div class="footer-column">
      <h3>Tentang PT SITOERAH</h3>
      <p>PT SITOERAH adalah penyedia jasa sewa bus pariwisata terpercaya dengan armada terbaik dan pelayanan profesional.</p>
    </div>
    <div class="footer-column" aria-labelledby="services-header">
      <h3 id="services-header">Layanan Kami</h3>
      <a href="#" tabindex="0">Sewa Bus Pariwisata</a><br />
      <a href="#" tabindex="0">Wisata Edukasi</a>
    </div>
    <div class="footer-column" aria-labelledby="contact-header">
      <h3 id="contact-header">Hubungi Kami</h3>
      <p>Jl. Sutan Alam Bagagarsyah, Pagaruyuang</p>
      <p>Kab. Tanah Datar, Sumatra Barat</p>
      <p>Telp: 0822-8000-0752</p>
    </div>
  </div>
  <div class="footer-bottom">
    &copy; 2025 PT SITOERAH. All rights reserved.
  </div>
</footer>
      

