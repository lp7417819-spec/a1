/**
 * Pearl Purse Ivy - Haute Maroquinerie & Luxury Accessories
 * Interactive Scripts & Micro-interactions
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Navigation Scroll Effect
  const header = document.querySelector('.site-header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 40) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });

  // 2. Mobile Menu Toggle
  const mobileToggle = document.querySelector('.mobile-toggle');
  const mainNav = document.querySelector('.main-nav');
  if (mobileToggle && mainNav) {
    mobileToggle.addEventListener('click', () => {
      mainNav.classList.toggle('active');
      mobileToggle.classList.toggle('open');
    });
  }

  // 3. Luxury Collection Filter Tabs
  const filterBtns = document.querySelectorAll('.filter-btn');
  const luxuryCards = document.querySelectorAll('.collection-item');
  if (filterBtns.length > 0) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.getAttribute('data-filter');
        
        luxuryCards.forEach(card => {
          if (filter === 'all' || card.getAttribute('data-category') === filter) {
            card.style.display = 'flex';
            setTimeout(() => {
              card.style.opacity = '1';
              card.style.transform = 'translateY(0)';
            }, 50);
          } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
              card.style.display = 'none';
            }, 300);
          }
        });
      });
    });
  }

  // 4. Interactive Bag Match Advisor
  const advisorForm = document.getElementById('bagAdvisorForm');
  const advisorResult = document.getElementById('advisorResult');
  if (advisorForm && advisorResult) {
    advisorForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const occasion = document.getElementById('occasionSelect').value;
      const silhouette = document.getElementById('silhouetteSelect').value;
      const finish = document.getElementById('finishSelect').value;

      let bagName = "The Royal Ivy Freshwater Pearl Minaudière";
      let bagDesc = "A sculptural evening silhouette finished in handcrafted Italian calfskin and studded with cultured freshwater pearls.";

      if (occasion === 'gala') {
        bagName = "The Grand Gala Pearl Box Clutch";
        bagDesc = "Lustrous mother-of-pearl tessellation with 24k gold-plated brass lock mechanism.";
      } else if (occasion === 'business') {
        bagName = "The Executive Ivy Monogram Satchel";
        bagDesc = "Full-grain emerald leather with structured architecture and subtle baroque pearl charm.";
      } else if (occasion === 'weekend') {
        bagName = "The Hamptons Ivy Quilted Crossbody";
        bagDesc = "Supple cream lambskin with detachable pearl-embellished strap for effortless daytime charm.";
      }

      advisorResult.innerHTML = `
        <h4>Recommended: ${bagName}</h4>
        <p>${bagDesc}</p>
        <div style="margin-top: 15px;">
          <a href="contact.html" class="btn-luxury btn-gold">Reserve Atelier Consultation</a>
        </div>
      `;
      advisorResult.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
  }

  // 5. FAQ Accordion
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const header = item.querySelector('.faq-header');
    if (header) {
      header.addEventListener('click', () => {
        const isActive = item.classList.contains('active');
        faqItems.forEach(i => i.classList.remove('active'));
        if (!isActive) {
          item.classList.add('active');
        }
      });
    }
  });
});
