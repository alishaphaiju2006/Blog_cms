let offset = 3;

// AUTO SEARCH
document.getElementById("search").addEventListener("keyup", function () {
    let query = this.value;

    if (query === "") {
        offset = 3;
        return; // ⛔ do NOT reload posts
    }

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "search.php?query=" + encodeURIComponent(query), true);
    xhr.onload = function () {
        document.getElementById("posts").innerHTML = this.responseText;
    };
    xhr.send();
});

// LOAD MORE
document.getElementById("loadMore").addEventListener("click", function () {
    let searchValue = document.getElementById("search").value;

    if (searchValue !== "") {
        alert("Clear search to load more posts");
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "ajax/load_more.php?offset=" + offset, true);
    xhr.onload = function () {
        document.getElementById("posts").innerHTML += this.responseText;
        offset += 3;
    };
    xhr.send();
});
