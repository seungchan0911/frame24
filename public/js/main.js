window.addEventListener("DOMContentLoaded", () => {
    focusToMovieEffect()
})

function focusToMovieEffect() {
    const movies = Array.from(document.querySelectorAll(".movie-list li"))

    movies.forEach(movie => {
        movie.onmouseover = () => {
            movies.forEach(m => m.querySelector("img").style.opacity = 0.25)
            movie.querySelector("img").style.opacity = 1
        }
        movie.onmouseout = () => {
            movies.forEach(m => m.querySelector("img").style.opacity = 1)
        }
    })
}