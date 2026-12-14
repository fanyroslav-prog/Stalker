function setDarkTheme() {
    document.body.classList.remove('light-theme');
}
function setLightTheme() {
    document.body.classList.add('light-theme');
}
function escapeHtml(text) {
    return $('<div>').text(text).html();
}
function addComment() {
    $.ajax({
        type: "POST",
        url: "php/com.php",
        data: $("#comment-form").serialize(),
        dataType: "json",
        success: function (response) {
            updateComments(response);
            $("#comment-form")[0].reset();
        }
    });
}
function updateComments(comments) {
    var commentsContainer = $("#comments-container");
    commentsContainer.empty();
    $.each(comments, function (index, comment) {
        var html = '<div class="comment-item"><strong>' + escapeHtml(comment.name) + ':</strong> ' + escapeHtml(comment.comment) + '</div>';
        commentsContainer.append(html);
    });
}
function loadComments() {
    $.ajax({
        type: "GET",
        url: "php/get_comments.php",
        dataType: "json",
        success: function (comments) {
            updateComments(comments);
        }
    });
}
function updateClock() {
    $.ajax({
        url: "php/update_clock.php",
        method: "GET",
        success: function (response) {
            $("#clock").text(response);
        }
    });
}
$(document).ready(function () {
    updateClock();
    loadComments();
    setInterval(updateClock, 1000);
    setInterval(loadComments, 5000);
});
