// Make showAlert a global function
window.showAlert = function(alertHtml) {
    const alertContainer = $('#alertContainer');
    if (!alertContainer.length) {
        console.error('Alert container #alertContainer not found!');
        return;
    }

    const alertElement = $(alertHtml);
    alertContainer.append(alertElement);
    
    const closeAlert = (el) => {
        $(el).fadeOut(300, function() { $(this).remove(); });
    };

    // Add close button handler
    alertElement.find('[data-alert-close]').on('click', function() {
        closeAlert($(this).closest('[data-alert]'));
    });

    // Set timeout for auto-dismiss
    setTimeout(() => {
        closeAlert(alertElement);
    }, 5000);
}

// Handle server-side rendered alerts on page load
$(document).ready(function() {
    const closeAlert = (el) => {
        $(el).fadeOut(300, function() { $(this).remove(); });
    };

    $('#alertContainer [data-alert]').each(function() {
        const alert = $(this);
        
        setTimeout(() => {
            closeAlert(alert);
        }, 5000);

        alert.find('[data-alert-close]').on('click', function() {
            closeAlert(alert);
        });
    });
});
