<!-- MIRACLE MIND SPECIAL SCHOOL POPUP MODAL (AFTER 5 SECONDS) -->
<style>
  .miracle-popup-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.75);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 999999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    transition: opacity 0.3s ease;
  }
  .miracle-popup-backdrop.show {
    display: flex;
    opacity: 1;
  }
  .miracle-popup-dialog {
    position: relative;
    width: 100%;
    max-width: 580px;
    max-height: 94vh;
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.2);
    transform: scale(0.92) translateY(20px);
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    display: flex;
    flex-direction: column;
  }
  .miracle-popup-backdrop.show .miracle-popup-dialog {
    transform: scale(1) translateY(0);
  }
  .miracle-popup-close {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid rgba(0, 0, 0, 0.1);
    color: #1e293b;
    font-size: 24px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: all 0.2s ease;
  }
  .miracle-popup-close:hover {
    background: #e11d48;
    color: #ffffff;
    transform: rotate(90deg) scale(1.08);
  }
  .miracle-popup-img-wrap {
    display: block;
    width: 100%;
    overflow-y: auto;
    max-height: 75vh;
    background: #f8fafc;
  }
  .miracle-popup-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: contain;
  }
  .miracle-popup-footer {
    display: flex;
    gap: 10px;
    padding: 12px 16px;
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    flex-wrap: wrap;
    justify-content: center;
  }
  .miracle-popup-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 9999px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s ease;
    flex: 1 1 auto;
    min-width: 140px;
    text-align: center;
  }
  .miracle-popup-btn.btn-call {
    background: #0284c7;
    color: #ffffff;
  }
  .miracle-popup-btn.btn-call:hover {
    background: #0369a1;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
  }
  .miracle-popup-btn.btn-wa {
    background: #22c55e;
    color: #ffffff;
  }
  .miracle-popup-btn.btn-wa:hover {
    background: #16a34a;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.35);
  }
  .miracle-popup-btn.btn-more {
    background: #0f172a;
    color: #ffffff;
  }
  .miracle-popup-btn.btn-more:hover {
    background: #334155;
    color: #ffffff;
    transform: translateY(-2px);
  }
  @media (max-width: 576px) {
    .miracle-popup-dialog {
      max-width: 95vw;
    }
    .miracle-popup-img-wrap {
      max-height: 68vh;
    }
    .miracle-popup-footer {
      padding: 10px 12px;
      gap: 8px;
    }
    .miracle-popup-btn {
      font-size: 13px;
      padding: 8px 14px;
      min-width: 100%;
    }
  }
</style>

<div id="miracleMindPopup" class="miracle-popup-backdrop" role="dialog" aria-modal="true" aria-labelledby="miraclePopupTitle">
  <div class="miracle-popup-dialog">
    <button type="button" class="miracle-popup-close" id="miraclePopupClose" aria-label="Close dialog">&times;</button>
    <a href="/speech-therapy-in-ambikapur" class="miracle-popup-img-wrap" id="miraclePopupTitle" title="Miracle Mind Special School - Sankalp Hospital Ambikapur">
      <img src="/images/miracle-mind-popup.jpg" alt="Miracle Mind Special School Child Development & Special Education Centre Sankalp Hospital Ambikapur" class="miracle-popup-img" width="1080" height="864">
    </a>
    <div class="miracle-popup-footer">
      <a href="tel:+919584889068" class="miracle-popup-btn btn-call"><i class="fas fa-phone-alt"></i> Call: +91 9584 889068</a>
      <a href="https://wa.me/919584889068?text=Hello%20Sankalp%20Hospital%2C%20I%20want%20to%20know%20more%20about%20Miracle%20Mind%20Special%20School%20Admissions" target="_blank" rel="noopener" class="miracle-popup-btn btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      <a href="/speech-therapy-in-ambikapur" class="miracle-popup-btn btn-more"><i class="fas fa-arrow-right"></i> Details</a>
    </div>
  </div>
</div>
