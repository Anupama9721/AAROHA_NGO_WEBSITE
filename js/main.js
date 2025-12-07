// js/main.js

document.addEventListener('DOMContentLoaded', function () {
  // Grab the volunteer form and message paragraph
  const form = document.getElementById('volunteer-form');
  const msgEl = document.getElementById('form-message');

  // If form not found, just stop
  if (!form || !msgEl) return;

  form.addEventListener('submit', async function (e) {
    e.preventDefault(); // stop normal form submit / page reload

    msgEl.textContent = 'Submitting your details...';

    const formData = new FormData(form);

    try {
      const response = await fetch('php/save_volunteer.php', {
        method: 'POST',
        body: formData
      });

      const text = await response.text();
      msgEl.textContent = text;

      if (response.ok) {
        form.reset(); // clear inputs on success
      }
    } catch (error) {
      console.error(error);
      msgEl.textContent = 'Something went wrong. Please try again later.';
    }
  });
});

// alert('main.js loaded!');

// document.addEventListener('DOMContentLoaded', function () {
//   alert('DOM is ready!');
// });
