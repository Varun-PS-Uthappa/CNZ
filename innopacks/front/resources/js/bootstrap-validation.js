$(function () {
  const forms = document.querySelectorAll(".needs-validation");

  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener(
      "submit",
      function (event) {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }

        form.classList.add("was-validated");
        $('.nav-link, .nav-item').removeClass('error-invalid');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').removeClass('d-block');

        // Get elements with an empty value and a required attribute.
        const requiredInputs = document.querySelectorAll('input[required], textarea[required], select[required]');
// Check if there is an error message behind these elements. If not, display the .invalid-feedback attribute of the parent element.
        requiredInputs.forEach((el) => {
          if (!$(el).val()) {
            if (!$(el).next('.invalid-feedback').length) {
              $(el).parent().next('.invalid-feedback').addClass('d-block');
            }
          }
        });

        // If the error input box is on the tab page, highlight the corresponding tab
        $('.invalid-feedback').each(function (index, el) {
          if ($(el).css('display') == 'block') {
            if (index == 0) {
              inno.alert({msg: 'Please check if the form is filled out correctly', type: 'danger'});
            }

            // Compatible with element ui input and autocomplete components, and displayed in traditional submission error ui
            if ($(el).siblings('div[class^="el-"]')) {
              $(el).siblings('div[class^="el-"]').find('.el-input__inner').addClass('error-invalid-input')
            }

            if ($(el).parents('.tab-pane')) {
              //Highlight the corresponding tab
              $(el).parents('.tab-pane').each(function (index, el) {
                const id = $(el).prop('id');
                $(`a[href="#${id}"], button[data-bs-target="#${id}"]`).addClass('error-invalid')[0].click();
              })
            }

            // The page scrolls to the wrong input box position only once
            if ($('#content').data('scroll') != 1) {
              $('#content').data('scroll', 1);
              setTimeout(() => {
                $('#content').animate({
                  scrollTop: $(el).offset().top - 70
                }, 200, () => {
                  $('#content').data('scroll', 0);
                });
              }, 200);
            }
          }
        });
      },
      false
    );
  });
});
