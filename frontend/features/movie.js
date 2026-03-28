const movieForm = document.getElementById("movie-form");
const movieContainer = document.getElementById("movie-container");
const movieModal = document.getElementById("movie-modal");
const openModalBtn = document.getElementById("open-modal-btn");
const closeModalBtn = document.getElementById("close-modal-btn");
const imagePreview = document.getElementById("image-preview");
const movieImageInput = document.getElementById("movie-image");

// --- GESTION DE LA MODALE --- //

// ouvrir
if (openModalBtn) {
  openModalBtn.onclick = () => {
    movieForm.reset();
    delete movieForm.dataset.mode;
    delete movieForm.dataset.id;
    if (imagePreview) imagePreview.style.display = "none";
    movieForm.querySelector(".btn-ajout").textContent = "Ajouter au catalogue";
    movieModal.style.display = "flex";
  };
}

// Fermer
if (closeModalBtn) {
  closeModalBtn.onclick = () => (movieModal.style.display = "none");
}

// Fermer au clic extérieur
window.onclick = (event) => {
  if (event.target == movieModal) movieModal.style.display = "none";
};

// --- FONCTIONNALITE POUR MODIFIER) --- //

window.editMovie = async function (id) {
  try {
    const response = await fetch(
      `../backend/index.php?action=get_movie&id=${id}`
    );
    if (!response.ok) throw new Error("Erreur serveur");

    const movie = await response.json();

    if (document.getElementById("title"))
      document.getElementById("title").value = movie.title;
    if (document.getElementById("director"))
      document.getElementById("director").value = movie.director;
    if (document.getElementById("description"))
      document.getElementById("description").value = movie.description;
    if (document.getElementById("duration"))
      document.getElementById("duration").value = movie.duration;
    if (document.getElementById("release_year"))
      document.getElementById("release_year").value = movie.release_year;
    if (document.getElementById("genre-select"))
      document.getElementById("genre-select").value = movie.genre;

    // Image preview
    if (movie.image && imagePreview) {
      imagePreview.src = movie.image;
      imagePreview.style.display = "block";
    }

    movieForm.dataset.mode = "update";
    movieForm.dataset.id = id;
    movieForm.querySelector(".btn-ajout").textContent =
      "Confirmer la modification";

    // Affichage de la MODEAL
    movieModal.style.display = "flex";
  } catch (error) {
    console.error("Erreur Edit:", error);
    alert("Impossible de charger les données du film.");
  }
};

// --- DELETE --- //

window.deleteMovie = async function (id) {
  if (!confirm("Voulez-vous vraiment supprimer ce film ?")) return;

  try {
    const response = await fetch(
      `../backend/index.php?action=delete_movie&id=${id}`
    );

    const text = await response.text();
    let data;

    try {
      data = JSON.parse(text);
    } catch (e) {
      console.error("Le serveur a renvoyé autre chose que du JSON :", text);
      alert(
        "Erreur serveur : Le film ne peut pas être supprimé car il a des séances."
      );
      return;
    }

    if (response.ok) {
      alert("Film supprimé !");
      loadAndDisplayMovies();
    } else {
      alert(data.message || "Erreur lors de la suppression.");
    }
  } catch (error) {
    console.error("Erreur technique :", error);
  }
};

// --- AJOUT ET MODIF D'UN FILM ---

movieForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const isUpdate = movieForm.dataset.mode === "update";
  const action = isUpdate ? "update_movie" : "create_movie";

  const movieData = {
    title: document.getElementById("title").value,
    genre: document.getElementById("genre-select").value,
    director: document.getElementById("director").value,
    description: document.getElementById("description").value,
    duration: document.getElementById("duration").value,
    release_year: document.getElementById("release_year").value,
    image: imagePreview ? imagePreview.src : "",
  };

  if (isUpdate) movieData.id = movieForm.dataset.id;

  try {
    const response = await fetch(`../backend/index.php?action=${action}`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(movieData),
    });

    if (response.ok) {
      alert(isUpdate ? "Film modifié !" : "Film ajouté !");
      movieModal.style.display = "none";
      movieForm.reset();
      loadAndDisplayMovies();
    }
  } catch (error) {
    console.error("Erreur Submit:", error);
  }
});

// --- AFFICHAGE ---

async function loadAndDisplayMovies() {
  try {
    const response = await fetch("../backend/index.php?action=list_movies");
    const movies = await response.json();
    console.log(movies);

    movieContainer.innerHTML = movies
      .map((movie) => {
        const hasImage = movie.image && movie.image.startsWith("data:image");
        const imageSrc = hasImage
          ? movie.image
          : "https://placehold.co/200x300";

        return `
        <div class="movie-card">
            <div class="card-image">
                <img src="${imageSrc}" alt="${movie.title}">
            </div>
                    <div class="card-info">
            <h3>${movie.title}</h3>
            <p class="director-tag">${movie.director}</p>
            <p class="genre-tag">${movie.genre}</p>
            <p class="releaseyear-tag">Date : ${movie.release_year}</p>
            <p class="duration-tag">Durée : ${movie.duration} min</p>
            <p class="movie-description">${
              movie.description || "Aucune description disponible."
            }</p>
            <div class="card-actions">
                <button class="btn-edit" onclick="editMovie(${
                  movie.id
                })">Modifier</button>
                <button class="btn-delete" onclick="deleteMovie(${
                  movie.id
                })">Supprimer</button>
            </div>
        </div>
        </div>
    `;
      })
      .join("");
  } catch (error) {
    console.error("Erreur Load:", error);
  }
}

// IMAGE

if (movieImageInput) {
  movieImageInput.addEventListener("change", function () {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = (e) => {
        imagePreview.src = e.target.result;
        imagePreview.style.display = "block";
      };
      reader.readAsDataURL(file);
    }
  });
}

loadAndDisplayMovies();
