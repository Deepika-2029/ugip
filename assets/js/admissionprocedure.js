
  // Initialize AOS
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true
  });

  

  // FAQ Toggle Functionality
  document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
      const answer = question.nextElementSibling;
      const isActive = answer.classList.contains('active');
      
      // Close all FAQ answers
      document.querySelectorAll('.faq-answer').forEach(ans => {
        ans.classList.remove('active');
      });
      document.querySelectorAll('.faq-question').forEach(q => {
        q.classList.remove('active');
      });
      
      // Open clicked FAQ if it wasn't active
      if (!isActive) {
        answer.classList.add('active');
        question.classList.add('active');
      }
    });
  });

  // Dark Mode Toggle
  document.querySelectorAll('.theme-toggle').forEach(toggle => {
    toggle.addEventListener('click', function() {
      document.body.classList.toggle('dark-mode');
      
      // Update icons
      document.querySelectorAll('#mobileLightIcon, #desktopLightIcon').forEach(icon => {
        icon.classList.toggle('d-none');
      });
      document.querySelectorAll('#mobileDarkIcon, #desktopDarkIcon').forEach(icon => {
        icon.classList.toggle('d-none');
      });
    });
  });
