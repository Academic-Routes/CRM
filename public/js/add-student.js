$(document).ready(function() {
    // Safe Select2 initialization
    if ($.fn.select2) {
        $('.select2').select2();
    }
    
    // Show/hide other country field
    $('#country').change(function() {
        if ($(this).val() === 'Others') {
            $('#other-country-row').show();
        } else {
            $('#other-country-row').hide();
        }
    });

    // Show/hide other lead source field
    $('#lead-source').change(function() {
        if ($(this).val() === 'Others') {
            $('#other-lead-source-row').show();
        } else {
            $('#other-lead-source-row').hide();
        }
    });

    // Show/hide other qualification field
    $('#last-qualification').change(function() {
        if ($(this).val() === 'Others') {
            $('#other-qualification-row').show();
        } else {
            $('#other-qualification-row').hide();
        }
    });

    // Show/hide English test type fields
    $('#english-test').change(function() {
        if ($(this).val() === 'Yes') {
            $('#english-test-details-row').show();
        } else {
            $('#english-test-details-row').hide();
            $('#other-english-test-row').hide();
        }
    });
    
    $('#english-test-type').change(function() {
        if ($(this).val() === 'Others') {
            $('#other-english-test-row').show();
        } else {
            $('#other-english-test-row').hide();
        }
    });

    // Form submission with AJAX
    $('#student-form').on('submit', function(e) {
        e.preventDefault();
        console.log('Form submitted'); // Debug log
        
        // Clear previous validation errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        var formData = new FormData(this);

        // Debug: log all form fields
        for (var pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        $.ajax({
            url: $('#student-store-url').val() || '/students', // Use hidden input for dynamic URL
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            },
            beforeSend: function() {
                console.log('AJAX request starting...');
            },
            success: function(response) {
                console.log('Success response:', response);
                if (response.success) {
                    alert('Student added successfully!');
                    $('#student-form')[0].reset();
                    if ($.fn.select2) {
                        $('.select2').val('').trigger('change');
                    }
                    // Hide conditional fields
                    $('#other-country-row, #other-lead-source-row, #other-qualification-row, #english-test-details-row, #other-english-test-row').hide();
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                if (xhr.status === 422 && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        var input = $('[name="' + field + '"]');
                        input.addClass('is-invalid');
                        input.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                    });
                } else if (xhr.status === 404) {
                    alert('Error 404: URL not found. Please check your routes.');
                } else {
                    alert('An error occurred. Please try again.');
                }
            }
        });
    });
});
