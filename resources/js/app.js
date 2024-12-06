import './bootstrap';
import '../css/app.css';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


$(document).ready(function() {
    // Open the modal when Edit button is clicked
    $('.edit-comment-btn').on('click', function() {
        var commentId = $(this).data('id');
        $('#edit-comment-modal-' + commentId).removeClass('hidden');  // Show the modal
    });

    // Close modal function
    window.closeModal = function(commentId) {
        $('#edit-comment-modal-' + commentId).addClass('hidden');  // Hide the modal
    };

    // Handle the form submission with AJAX
    $('.update-comment-form').on('submit', function(event) {
        event.preventDefault();
        var commentId = $(this).data('comment-id');
        var updatedBody = $('#comment-text-' + commentId).val();
    
        $.ajax({
            url: '/comments/' + commentId,
            type: 'PUT',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                body: updatedBody
            },
            success: function(response) {
                // Update the comment's body on the page
                $('#comment-' + commentId + ' .comment-body').text(response.body);
    
                // Close the modal
                closeModal(commentId);
            },
            error: function(xhr) {
                alert('An error occurred while updating the comment.');
            }
        });
    });    
});
