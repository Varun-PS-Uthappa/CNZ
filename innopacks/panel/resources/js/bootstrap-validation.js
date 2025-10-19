$(function () {
  const forms = document.querySelectorAll(".needs-validation");

  // Triggering form submission
  $(document).on('click', '.submit-form', function(event) {
    const form = $(this).attr('form');

    if ($(`form#${form}`).find('button[type="submit"]').length > 0) {
      $(`form#${form}`).find('button[type="submit"]')[0].click();
    } else {
      $(`form#${form}`).submit();
    }
  });

  // Add loading animation to form save
  $(document).on('submit', 'form', function(event) {
    if (!$(this).hasClass('no-load')) {
      layer.load(2, { shade: [0.2, '#fff'] });
    }
  });


  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener(
      "submit",
      function (event) {
        const invalidInputs = form.querySelectorAll('.is-invalid');
        if (invalidInputs.length > 0 || !form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }

        form.classList.add("was-validated");
        $('.nav-link, .nav-item').removeClass('error-invalid');
        //  .is-invalid Remove all elements except those with the other-error class. Other-error indicates a custom error message, which is not a required error.
        $('.is-invalid').each(function (index, el) {
          if (!$(el).hasClass('other-error')) {
            $(el).removeClass('is-invalid');
          }
        });
        $('.invalid-feedback').removeClass('d-block');

        // Gets the required input element with an empty value.
        const requiredInputs = document.querySelectorAll('input[required], textarea[required], select[required]');
        // Determine whether there is an error message behind these elements. If not, take the .invalid-feedback behind the parent element to display
        requiredInputs.forEach((el) => {
          if (!$(el).val()) {
            if (!$(el).next('.invalid-feedback').length) {
              $(el).parent().next('.invalid-feedback').addClass('d-block');
            }
          }
        });

        let isErrorMsg = false;
        // If the error input box is on a tab page, the corresponding tab is highlighted
        $('.invalid-feedback').each(function (index, el) {
          if ($(el).css('display') == 'block') {
            isErrorMsg = true;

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

            // The page scrolls to the error input box position only once
            if ($('#content').data('scroll') != 1) {
              $('#content').data('scroll', 1);
              setTimeout(() => {
                $('#content').animate({
                  scrollTop: $(el).offset().top - 140
                }, 200, () => {
                  $('#content').data('scroll', 0);
                });
              }, 200);
            }
          }
        });

        if (isErrorMsg) {
          inno.msg('Please check if the form is filled out correctly');        }
      },
      false
    );
  });
});
