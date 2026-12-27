// Web Lab Assignment - jQuery + JavaScript
$(document).ready(function () {
  // Highlight current page in navigation
  var page = window.location.pathname.split('/').pop() || 'index.html';
  $('nav a').each(function () {
    if ($(this).attr('href') === page) $(this).addClass('active');
  });

  // Smooth fade-in of cards
  $('.card').hide().fadeIn(600);

  // ---- Registration form validation (Assignment 2) ----
  $('#registrationForm').on('submit', function (event) {
    var valid = true;
    $('.error').text('');

    var name = $('#fullName').val().trim();
    var email = $('#email').val().trim();
    var phone = $('#phone').val().trim();
    var dob = $('#dob').val();
    var gender = $('input[name="gender"]:checked').val();
    var course = $('#course').val();
    var address = $('#address').val().trim();

    if (name.length < 3) { $('#nameError').text('Enter full name (minimum 3 characters).'); valid = false; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { $('#emailError').text('Enter a valid email address.'); valid = false; }
    if (!/^[6-9]\d{9}$/.test(phone)) { $('#phoneError').text('Enter a valid 10-digit Indian mobile number.'); valid = false; }
    if (!dob) { $('#dobError').text('Select date of birth.'); valid = false; }
    if (!gender) { $('#genderError').text('Select gender.'); valid = false; }
    if (!course) { $('#courseError').text('Select a course.'); valid = false; }
    if (address.length < 10) { $('#addressError').text('Enter complete address (minimum 10 characters).'); valid = false; }

    if (!valid) { event.preventDefault(); return; }

    // Static-hosting fallback: if page is opened as a file or PHP is not
    // available, prevent submit and display formatted details with JS.
    // On a PHP server, remove the data-static attribute from the form
    // so it posts to process.php instead.
    if ($(this).attr('data-static') === 'true') {
      event.preventDefault();
      function esc(s) { return $('<div>').text(s).html(); }
      var rows = [
        ['Full Name', name], ['Email', email], ['Phone', phone],
        ['Date of Birth', dob], ['Gender', gender],
        ['Course', course], ['Address', address]
      ];
      var html = '<p class="success">Registration successful! Submitted details:</p><table>';
      rows.forEach(function (r) { html += '<tr><th>' + r[0] + '</th><td>' + esc(r[1]) + '</td></tr>'; });
      html += '</table>';
      $('#result').html(html).slideDown();
      $('html, body').animate({ scrollTop: $('#result').offset().top - 80 }, 500);
    }
  });

  $('#resetBtn').on('click', function () {
    $('.error').text('');
    $('#result').slideUp().empty();
  });
});
