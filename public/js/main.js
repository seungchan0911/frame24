window.addEventListener("DOMContentLoaded", () => {
    controlMovieData()
    focusToMovieEffect()
})

function controlMovieData() {
    const movies = [
        {
            title: "Superman",
            price: 14000,
            img: "img/movie/Superman.png"
        },
        {
            title: "Jurassic World: Rebirth",
            price: 14000,
            img: "img/movie/Jurassic World- Rebirth.png"
        },
        {
            title: "F1 The Movie",
            price: 14000,
            img: "img/movie/F1 The Movie.png"
        },
        {
            title: "Noise",
            price: 14000,
            img: "img/movie/Noise.png"
        },
        {
            title: "Omniscient Reader",
            price: 14000,
            img: "img/movie/Omniscient Reader.png"
        },
        {
            title: "Detective Conan the Movie: One-Eyed Flashback",
            price: 14000,
            img: "img/movie/Detective Conan the Movie- One-Eyed Flashback.png"
        },
    ]

    const movieList = document.querySelectorAll(".movie-list")

    movies.forEach((movie, index) => {
        const li = document.createElement("li")
        li.innerHTML = `
            <div class="movie-top">
                <div class="movie-index">${index + 1}</div>
                <div class="movie-title">${movie.title}</div>
            </div>
            <div class="movie-center">
                <img src="${movie.img}" alt="">
            </div>
            <div class="movie-bottom">
                <div class="movie-price">₩${movie.price.toLocaleString()}</div>
                <div class="flex-group">
                    <div class="movie-add"><img src="img/icon/plus.svg" alt=""></div>
                    <div class="movie-detail"><img src="img/icon/detail.svg" alt=""></div>
                </div>
            </div>
        `
        movieList[0].append(li)
    })

    movies.forEach((movie, index) => {
        const li = document.createElement("li")
        li.innerHTML = `
            <div class="movie-top">
                <div class="movie-index">${index + 1}</div>
                <div class="movie-title">${movie.title}</div>
            </div>
            <div class="movie-center">
                <img src="${movie.img}" alt="">
            </div>
            <div class="movie-bottom">
                <div class="movie-price">₩${movie.price.toLocaleString()}</div>
                <div class="flex-group">
                    <div class="movie-add"><img src="img/icon/plus.svg" alt=""></div>
                    <div class="movie-detail"><img src="img/icon/detail.svg" alt=""></div>
                </div>
            </div>
        `
        movieList[1].append(li)
    })
}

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