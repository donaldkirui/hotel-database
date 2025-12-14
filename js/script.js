// Confirm deletion - this will trigger whenever user clicks delete link
document.addEventListener("DOMContentLoaded", function() {
    const deleteLinks = document.querySelectorAll("a[href*='delete']");
    deleteLinks.forEach(function(link) {
        link.addEventListener("click", function(e) {
            if(!confirm("Are you sure you want to delete this record?")) {
                e.preventDefault();
            }
        });
    });
});
