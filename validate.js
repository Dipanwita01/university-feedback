document.getElementById('feedbackForm').addEventListener('submit', async function(event) {
    event.preventDefault();
    let isValid = true;
    const errorMessages = [];

    // Name validation
    const name = document.getElementById('name').value.trim();
    if (name === '') {
        errorMessages.push('Please enter your name!');
        isValid = false;
    } else if (name.length > 100) {
        errorMessages.push('Name must be less than 100 characters!');
        isValid = false;
    }

    // Email validation
    const email = document.getElementById('email').value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        errorMessages.push('Please enter a valid email address!');
        isValid = false;
    } else if (email.length > 100) {
        errorMessages.push('Email must be less than 100 characters!');
        isValid = false;
    }

    // Student ID validation
    const studentId = document.getElementById('student_id').value.trim();
    if (studentId.length > 20) {
        errorMessages.push('Student ID must be less than 20 characters!');
        isValid = false;
    }

    // Course validation
    const course = document.getElementById('course').value;
    if (course === '') {
        errorMessages.push('Please select your course!');
        isValid = false;
    }

    // Teaching quality validation
    const teachingQuality = document.getElementById('teaching_quality').value;
    const qualityLabels = {
        1: 'Worst',
        2: 'Poor',
        3: 'Average',
        4: 'Good',
        5: 'Excellent'
    };
    
    if (teachingQuality < 1 || teachingQuality > 5) {
        errorMessages.push('Please rate the teaching quality!');
        isValid = false;
    } else {
        // Set the quality label for submission
        document.getElementById('quality_label').value = qualityLabels[teachingQuality];
    }

    // Comments validation
    const comments = document.getElementById('comments').value.trim();
    if (comments.length > 1000) {
        errorMessages.push('Comments must be less than 1000 characters!');
        isValid = false;
    }

    if (!isValid) {
        alert(errorMessages.join('\n'));
        return false;
    }

    // Add loading state
    const submitBtn = document.querySelector('.submit-btn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Submitting...';

    try {
        // Prepare form data
        const formData = new FormData(document.getElementById('feedbackForm'));

        // Submit to server
        const response = await fetch('submit_feedback.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            // Redirect to success page with parameters
            window.location.href = result.redirect;
        } else {
            // Show error message
            alert(result.message || 'Error submitting feedback. Please try again.');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit Feedback';
        }
    } catch (error) {
        alert('Network error. Please check your connection and try again.');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Submit Feedback';
    }
});

// Update quality label when slider changes
document.getElementById('teaching_quality').addEventListener('input', function() {
    const qualityLabels = {
        1: 'Worst',
        2: 'Poor',
        3: 'Average',
        4: 'Good',
        5: 'Excellent'
    };
    const value = this.value;
    document.getElementById('quality_label').value = qualityLabels[value];
});