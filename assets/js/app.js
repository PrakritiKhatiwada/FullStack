document.addEventListener("DOMContentLoaded", function() {
    const input = document.querySelector("#searchInput");
    input.addEventListener("keyup", function() {
        fetch("search.php?q=" + this.value)
            .then(res => res.text())
            .then(html => {
                document.querySelector("#results").innerHTML = html;
            });
    });
});
