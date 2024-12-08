import './bootstrap';
import '../css/app.css';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

$(document).ready(function() {
    // Handle the form submission with AJAX for adding new comments
    // Handle the form submission with AJAX for adding new comments
    $('#add-comment-form').on('submit', function (event) {
        event.preventDefault();

        var commentBody = $('#body').val();
        var postId = $('input[name="post_id"]').val(); // Get the post_id from the hidden field

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                body: commentBody,
                post_id: postId,
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest', // Ensure it's recognized as an AJAX request
            },
            success: function (response) {
                const date = new Date(response.comment.created_at);

                // Format the date as dd MMM, yyyy hh:mm
                const day = String(date.getDate()).padStart(2, '0');
                const month = date.toLocaleString('default', { month: 'short' });
                const year = date.getFullYear();
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');

                const formattedDate = `${day} ${month}, ${year} ${hours}:${minutes}`;

                // Comment body HTML
                const commentBodyHTML = `
                    <p id="comment-body-${response.comment.id}" class="text-gray-700 comment-body">${response.comment.body}</p>
                `;

                // User and timestamp HTML
                const userInfoHTML = `
                    <p class="text-sm text-gray-500">
                        By: <a href="/profile/${response.comment.user.id}" class="text-blue-600 hover:underline">${response.comment.user.name}</a>
                    </p>
                    <p class="text-xs text-gray-400"><small>Posted on: ${formattedDate}</small></p>
                `;

                // Edit button HTML (only if user is owner)
                const editButtonHTML = response.is_owner ? `
                    <button class="edit-comment-btn text-blue-600 hover:underline" data-id="${response.comment.id}">Edit</button>
                ` : '';

                // Like button and count HTML
                const likeSectionHTML = `
                    <div class="mb-4 mt-2">
                        <p class="text-lg font-semibold" id="like-count-${response.comment.id}">0 Likes</p>
                        <button class="like-btn bg-blue-600 text-white py-2 px-4 rounded-lg w-half" data-comment-id="${response.comment.id}">
                            Like
                        </button>
                    </div>
                `;

                // Delete button HTML (only if user is owner)
                const deleteButtonHTML = response.is_owner ? `
                    <button class="delete-comment-btn text-red-600 hover:underline ml-2" data-id="${response.comment.id}">Delete</button>
                ` : '';

                // Modal HTML
                const modalHTML = `
                    <div id="edit-comment-modal-${response.comment.id}" class="fixed inset-0 flex items-center justify-center z-50 hidden bg-gray-900 bg-opacity-50">
                        <div class="bg-white rounded-lg p-6 w-96">
                            <h4 class="text-lg font-semibold mb-4">Edit Comment</h4>
                            <form class="update-comment-form" data-comment-id="${response.comment.id}" method="POST">
                                <textarea name="body" id="comment-text-${response.comment.id}" class="form-control mt-2 p-2 w-full border border-gray-300 rounded-lg" rows="4">${response.comment.body}</textarea>
                                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg mt-4 hover:bg-blue-700">Update Comment</button>
                            </form>
                            <button class="mt-4 text-gray-500 hover:text-gray-700" onclick="closeModal(${response.comment.id})">Close</button>
                        </div>
                    </div>
                `;

                // Combine all parts into a new comment HTML structure
                const newCommentHTML = `
                    <div id="comment-${response.comment.id}" class="comment bg-white p-4 border rounded-lg shadow-sm my-4">
                        ${userInfoHTML}
                        ${commentBodyHTML}
                        ${editButtonHTML}
                        ${deleteButtonHTML}
                        ${likeSectionHTML}
                    </div>
                    ${modalHTML}
                `;

                // Append the new comment to the comments section
                $('.comments-section').append(newCommentHTML);

                // Reinitialize like button for the new comment
                $(`.like-btn[data-comment-id="${response.comment.id}"]`);

                // Reinitialize delete button for the new comment
                $(`.delete-comment-btn[data-id="${response.comment.id}"]`);

                // Reset the form after success
                $('#add-comment-form')[0].reset();
            },
            error: function (xhr) {
                if (xhr.status === 401) {
                    alert('You need to log in to post a comment.');
                } else if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    alert('Validation error: ' + (errors.body ? errors.body[0] : 'Unknown issue.'));
                } else {
                    alert('An error occurred. Please try again.');
                }
            },
        });
    });
    

    // Event delegation for Edit Button and Modal Show
    $(document).on('click', '.edit-comment-btn', function() {
        var commentId = $(this).data('id');
        $('#edit-comment-modal-' + commentId).removeClass('hidden');
    });

    // Close modal function
    window.closeModal = function(commentId) {
        $('#edit-comment-modal-' + commentId).addClass('hidden');
    };

    // Handle the form submission with AJAX for updating a comment
    $(document).on('submit', '.update-comment-form', function(event) {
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
                closeModal(commentId);  // Close the modal
            },
            error: function(xhr) {
                alert('An error occurred while updating the comment.');
            }
        });
    });

    // Global handler for the delete button
    $(document).on('click', '.delete-comment-btn', function () {
        const commentId = $(this).data('id'); // Get the comment ID from the data attribute

        // Confirm if the user really wants to delete the comment
        if (confirm('Are you sure you want to delete this comment?')) {
            $.ajax({
                url: `/comments/${commentId}`, // Route to delete the comment
                type: 'DELETE', // Make sure the method is DELETE
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                },
                success: function () {
                    // Remove the comment from the DOM
                    $(`#comment-${commentId}`).remove();
                },
                error: function () {
                    alert('An error occurred while deleting the comment.');
                }
            });
        }
    });



    // Global handler for the like button
    $(document).on('click', '.like-btn', function () {
        const button = $(this); // Current button
        const commentId = button.data('comment-id'); // Get the comment ID

        // Prevent multiple clicks on the same button
        if (button.prop('disabled')) return;

        $.ajax({
            url: `/comments/${commentId}/like`, // Backend route for liking
            type: 'POST', // HTTP POST method
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
            },
            success: function (response) {
                // Update the like count
                $(`#like-count-${commentId}`).text(`${response.likes_count} Likes`);

                // Toggle button state
                button.text('Liked')
                    .removeClass('bg-blue-600 text-white hover:bg-blue-700')
                    .addClass('bg-gray-300 text-gray-700')
                    .prop('disabled', true); // Disable the button
            },
            error: function () {
                alert('An error occurred while liking the comment.');
            },
        });
    });

});

