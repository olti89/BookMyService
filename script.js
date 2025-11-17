document.addEventListener('DOMContentLoaded', () => {
  let slideIndex = 0;
  const slides = document.querySelectorAll('.slide');

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active');
      if (i === index) {
        slide.classList.add('active');
      }
    });
  }

  function nextSlide() {
    slideIndex = (slideIndex + 1) % slides.length;
    showSlide(slideIndex);
  }

  function prevSlide() {
    slideIndex = (slideIndex - 1 + slides.length) % slides.length;
    showSlide(slideIndex);
  }

  document.querySelector('.next').addEventListener('click', nextSlide);
  document.querySelector('.prev').addEventListener('click', prevSlide);

  // Start with first slide
  showSlide(slideIndex);

  // Auto slide every 5 seconds
  setInterval(nextSlide, 4000);




  const hamburger = document.getElementById("hamburger");
  const menu = document.getElementById("mainMenu");

  hamburger.addEventListener("click", () => {
    menu.classList.toggle("active");
  });

  // Optional: close menu when clicking a link
  document.querySelectorAll("#mainMenu a").forEach(link => {
    link.addEventListener("click", () => {
      menu.classList.remove("active");
    });
  });


});
