const header = document.getElementById("header");

window.addEventListener("scroll", function () {

    if (window.scrollY > 50) {
        header.classList.add("scrolled");
    } else {
        header.classList.remove("scrolled");
    }

});


/*----------------------------------------------------les portes-------------------------------------- */
document.addEventListener("DOMContentLoaded", () => {
    const track = document.querySelector('.slider-track');
    const cards = document.querySelectorAll('.porte-card');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');

    if (!track || cards.length === 0) return;

    let currentIndex = 0;

    function getVisibleCards() {
        if (window.innerWidth <= 768) return 1;
        if (window.innerWidth <= 992) return 2;
        return 3;
    }

    function updateSlider() {
        const visibleCards = getVisibleCards();
        const maxIndex = cards.length - visibleCards;

        if (currentIndex > maxIndex) currentIndex = maxIndex;
        if (currentIndex < 0) currentIndex = 0;

        const cardWidth = cards[0].offsetWidth + 30;
        
        track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
    }

    nextBtn.addEventListener("click", () => {
        const visibleCards = getVisibleCards();
        if (currentIndex < cards.length - visibleCards) {
            currentIndex++;
            updateSlider();
        }
    });

    prevBtn.addEventListener("click", () => {
        if (currentIndex > 0) {
            currentIndex--;
            updateSlider();
        }
    });

    window.addEventListener('resize', updateSlider);

    document.addEventListener("boujloud:langchange", () => {
        currentIndex = 0;
        updateSlider();
    });
});
/*


const track = document.querySelector(".slider-track");
const cards = document.querySelectorAll(".porte-card");
const nextBtn = document.querySelector(".next");
const prevBtn = document.querySelector(".prev");
let currentIndex = 0;

// Nombre de cartes visibles
const visibleCards = 3;

// Gap li drna f CSS
const gap = 30;

function updateSlider() {

    const cardWidth = cards[0].offsetWidth + 30;

    const lang = localStorage.getItem("boujloud_lang") || "fr";

    if (lang === "ar") {

        track.style.transform = `translateX(${currentIndex * cardWidth}px)`;

    } else {

        track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;

    }


// ---------- Flèche droite ----------

nextBtn.addEventListener("click", () => {

    if (currentIndex < cards.length - visibleCards) {

        currentIndex++;

        updateSlider();

    }

});

// ---------- Flèche gauche ----------

prevBtn.addEventListener("click", () => {

    if (currentIndex > 0) {

        currentIndex--;

        updateSlider();

    }

});*/

/*-------------------------------------services-------------------------------------------------------------------- */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sélectionner les boutons et les conteneurs de cartes
    const tabButtons = document.querySelectorAll('.tab-btn');
    const cardsContainers = document.querySelectorAll('.cards-container');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            // A. Remove 'active' class mn gami3 l-boutonat
            tabButtons.forEach(btn => btn.classList.remove('active'));
            
            // B. Zid 'active' class l l-bouton li clikiti 3lih
            button.classList.add('active');

            // C. Jib l-ID dyal l-category mn data-tab (ex: 'hotels', 'restaurants'...)
            const targetId = button.getAttribute('data-tab');

            // D. Remove 'active' mn gami3 les containers, w zidha ghir f l-container li 3ando nafs l-ID
            cardsContainers.forEach(container => {
                if (container.id === targetId) {
                    container.classList.add('active');
                } else {
                    container.classList.remove('active');
                }
            });
        });
    });
});
/*-----------------------------------------------------------evenements ------------------------------------------ */
// Ila tbdel 7ajm l'écran
document.querySelectorAll('.cat-btn').forEach(button => {
    button.addEventListener('click', function() {
        const selectedCategory = this.getAttribute('data-category');
        const track = document.getElementById('marqueeTrack');
        const cards = track.querySelectorAll('.event-card');

        document.querySelectorAll('.cat-btn').forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');

        if (selectedCategory === 'all') {
            track.style.animationPlayState = 'running';
            
            cards.forEach(card => card.style.display = 'block');
        } else {
            track.style.animationPlayState = 'paused';

            cards.forEach(card => {
                if (card.getAttribute('data-category') === selectedCategory) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    });
});

/* ========================  transport------=================================*/

document.addEventListener('DOMContentLoaded', function() {
  const trpsTabBtns = document.querySelectorAll('.trps-tab-btn');
  const trpsTabContents = document.querySelectorAll('.trps-tab-content');

  trpsTabBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      const targetTab = this.getAttribute('data-tab');

      trpsTabBtns.forEach(b => b.classList.remove('trps-active'));
      trpsTabContents.forEach(c => c.classList.remove('trps-active'));

      this.classList.add('trps-active');
      const targetContent = document.getElementById('trps-tab-' + targetTab);
      if (targetContent) {
        targetContent.classList.add('trps-active');
      }
    });
  });
});

/* ------------------------------------------events----------------------------------------------------*/
document.addEventListener('DOMContentLoaded', () => {
  const catButtons = document.querySelectorAll('.cat-btn');
  const eventCards = document.querySelectorAll('#eventsGrid .event-card');

  if (!catButtons.length || !eventCards.length) return;

  catButtons.forEach(button => {
    button.addEventListener('click', function() {
      // 1. Update active button
      catButtons.forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');

      const selectedCategory = this.getAttribute('data-category');

      // 2. Filter Cards 3adi
      eventCards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');

        if (selectedCategory === 'all' || cardCategory === selectedCategory) {
          card.style.display = 'block';
          card.style.animation = 'fadeInCard 0.4s ease forwards';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });
});

/* -----------------------------------------les artistes --------------------------------*/
/* ==========================================
   SECTION ARTISTES : FILTRAGE & FLIP MOBILE
   ========================================== */
document.addEventListener('DOMContentLoaded', () => {
  const filterBtns = document.querySelectorAll('.artist-filters .filter-btn');
  const artistCards = document.querySelectorAll('.artist-card');

  if (!filterBtns.length || !artistCards.length) return;

  // 1. Filtrage Dynamique b-les Catégories
  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      // Bddel le bouton active
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const selectedCategory = btn.getAttribute('data-category');

      artistCards.forEach(card => {
        // Rjje3 la carte l-wjhha mli i-koun filtrage
        card.classList.remove('manual-flip');

        if (selectedCategory === 'all' || card.getAttribute('data-category') === selectedCategory) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });

  // 2. Support du Clic / Tap sur Mobile et Écrans Tactiles
  artistCards.forEach(card => {
    card.addEventListener('click', (e) => {
      // Bach ma-i-t'flipsch ila clika 3la chi lien interne
      if (e.target.tagName === 'A') return;
      
      card.classList.toggle('manual-flip');
    });
  });
});

/*-------------------------------calendrier------------------------------*/
const monthNames = {
    ar: ["يناير", "فبراير", "مارس", "أبريل", "ماي", "يونيو", "يوليوز", "غشت", "شتنبر", "أكتوبر", "نونبر", "دجنبر"],
    fr: ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"],
    en: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"]
};

let currentDate = new Date();

const monthTitle = document.getElementById("currentMonth");
const calendarGrid = document.getElementById("calendarGrid");

document.getElementById("prevMonth").onclick = function() {
  currentDate.setMonth(currentDate.getMonth() - 1);
  renderCalendar();
};

document.getElementById("nextMonth").onclick = function() {
  currentDate.setMonth(currentDate.getMonth() + 1);
  renderCalendar();
};

async function renderCalendar() {
  const calendarGrid = document.getElementById("calendarGrid");
  const monthTitle = document.getElementById("currentMonth");

  if (!calendarGrid) return;
  
  calendarGrid.innerHTML = "";

  const year = currentDate.getFullYear();
  const month = currentDate.getMonth(); 

  const lang = (typeof getCurrentLang === "function") 
               ? getCurrentLang() 
               : (localStorage.getItem("boujloud_lang") || "fr");

  let monthName = "";
  if (typeof translations !== "undefined" && translations[lang] && translations[lang].months) {
    monthName = translations[lang].months[month];
  } else {
    const monthFormatter = new Intl.DateTimeFormat(lang, { month: 'long' });
    monthName = monthFormatter.format(currentDate);
  }

  if (monthTitle) {
    monthTitle.textContent = `${monthName.charAt(0).toUpperCase() + monthName.slice(1)} ${year}`;
  }

  const firstDayIndex = new Date(year, month, 1).getDay(); // 0 (الأحد) حتى 6 (السبت)
  const startingIndex = (firstDayIndex === 0) ? 6 : firstDayIndex - 1; // التعديل للبدء من الاثنين
  const daysInMonth = new Date(year, month + 1, 0).getDate();

  let events = [];
  try {
    const response = await fetch("calendar.php");
    if (response.ok) {
      events = await response.json();
    }
  } catch (err) {
    console.error("Erreur Fetch calendar.php:", err);
  }

  for (let i = 0; i < startingIndex; i++) {
    const empty = document.createElement("div");
    empty.className = "day empty";
    calendarGrid.appendChild(empty);
  }

  for (let dayNumber = 1; dayNumber <= daysInMonth; dayNumber++) {
    const fullDate = `${year}-${String(month + 1).padStart(2, "0")}-${String(dayNumber).padStart(2, "0")}`;

    const day = document.createElement("div");
    day.className = "day";

    const event = events.find(e => {
      const eDate = e.date_event ? e.date_event.split(' ')[0] : '';
      return eDate === fullDate;
    });

    if (event) {
      day.classList.add("event");

      let catName = event.categorie || "";
      if (lang === "ar" && event.categorie_ar) catName = event.categorie_ar;
      if (lang === "en" && event.categorie_en) catName = event.categorie_en;

      day.innerHTML = `
        <span class="day-number">${dayNumber}</span>
        <div class="badge badge-${event.categorie_id}">${catName}</div>
      `;
    } else {
      day.innerHTML = `<span class="day-number">${dayNumber}</span>`;
    }

    calendarGrid.appendChild(day);
  }
}

async function searchEvents(keyword = "") {
  const response = await fetch("calendar.php");
  const events = await response.json();

  const list = document.getElementById("eventsList");
  if (!list) return;
  list.innerHTML = "";

  if (keyword === "") return;

  const lang = (typeof getCurrentLang === "function") 
               ? getCurrentLang() 
               : (localStorage.getItem("boujloud_lang") || "fr");

  const result = events.filter(event => {
    const titleFr = (event.titre || "").toLowerCase();
    const titleEn = (event.titre_en || "").toLowerCase();
    const titleAr = (event.titre_ar || "").toLowerCase();
    const searchKey = keyword.toLowerCase();

    return titleFr.includes(searchKey) || titleEn.includes(searchKey) || titleAr.includes(searchKey);
  });

  result.forEach(event => {
    let eventTitle = event.titre; 
    if (lang === "ar" && event.titre_ar) eventTitle = event.titre_ar;
    if (lang === "en" && event.titre_en) eventTitle = event.titre_en;

    let imageSrc = (event.image || "").replace(/\\/g, '/');

    list.innerHTML += `
       <div class="search-item" data-event="${event.evenement_id}" data-category="${event.categorie_id}">
          <img src="${imageSrc}" alt="${eventTitle}">
          <div>
              <h4>${eventTitle}</h4>
              <p>${event.date_event}</p>
          </div>
      </div>
    `;
  });

  document.querySelectorAll(".search-item").forEach(item => {
    item.addEventListener("click", function() {
      const categorie = this.dataset.category;
      const evenement = this.dataset.event;

      const btn = document.querySelector(`.cat-btn[data-category="cat-${categorie}"]`);
      if (btn) btn.click();

      const eventsSection = document.querySelector(".events-section");
      if (eventsSection) {
        eventsSection.scrollIntoView({ behavior: "smooth" });
      }

      setTimeout(() => {
        const card = document.querySelector(`.event-card[data-id="${evenement}"]`);
        if (card) {
          card.classList.add("active");
          card.scrollIntoView({ behavior: "smooth", block: "center" });
          setTimeout(() => card.classList.remove("active"), 2500);
        }
      }, 300);
    });
  });
}

renderCalendar();

const searchInput = document.getElementById("searchEvent");
if (searchInput) {
  searchInput.addEventListener("keyup", function () {
    searchEvents(this.value);
  });
}

/* FOOTER NEWSLETTER */
document.addEventListener("DOMContentLoaded", () => {
  const newsletterForm = document.getElementById("newsletterForm");

  if (newsletterForm) {
    newsletterForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const emailInput = newsletterForm.querySelector("input[type='email']");
      
      if (emailInput && emailInput.value) {
        alert(`Merci pour votre inscription ! (${emailInput.value})`);
        emailInput.value = "";
      }
    });
  }
});
document.addEventListener("boujloud:langchange", (e) => {
  renderCalendar();
});
/*--------------------------------------traduction---------------------------------------- */
