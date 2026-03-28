const screeningForm = document.getElementById("screening-form");
const screeningContainer = document.getElementById("screening-container");
const screeningModal = document.getElementById("screening-modal");
const openModalBtn = document.getElementById("open-modal-btn");
const closeModalBtn = document.getElementById("close-modal-btn");

const movieSelect = document.getElementById("movie-select");
const roomSelect = document.getElementById("room-select");

// --- modale---

openModalBtn.onclick = async () => {
  await loadFormData();
  screeningForm.reset();
  screeningModal.style.display = "flex";
};

closeModalBtn.onclick = () => (screeningModal.style.display = "none");

async function loadFormData() {
  try {
    const response = await fetch(
      "../backend/index.php?action=get_screening_data"
    );
    const data = await response.json();

    movieSelect.innerHTML =
      '<option value="">-- Sélectionner un film --</option>' +
      data.movies
        .map(
          (m) =>
            `<option value="${m.id}">${m.title} (${m.duration} min)</option>`
        )
        .join("");

    roomSelect.innerHTML =
      '<option value="">-- Sélectionner une salle --</option>' +
      data.rooms
        .map((r) => `<option value="${r.id}">${r.name} - ${r.type}</option>`)
        .join("");
  } catch (e) {
    console.error("Erreur data form:", e);
  }
}

// --- onboarding affiage ---

async function loadScreenings() {
  try {
    const response = await fetch("../backend/index.php?action=list_screenings");
    const screenings = await response.json();

    const listContainer = document.querySelector(".boarding-list");
    listContainer.innerHTML = screenings
      .map((s) => {
        const dateObj = new Date(s.start_time);

        // --- update---
        const day = dateObj.toLocaleDateString("fr-FR", {
          day: "2-digit",
          month: "2-digit",
        });
        const hours = dateObj.getHours().toString().padStart(2, "0");
        const minutes = dateObj.getMinutes().toString().padStart(2, "0");

        return `
                <div class="screening-row">
                    <span class="screening-time">
                        <small style="font-size: 0.6em; color: #888; display: block;">${day}</small>
                        ${hours}:${minutes}
                    </span>
                    <span class="screening-movie">${s.movie_title}</span>
                    <span class="screening-room">${s.room_name}</span>
                    <span><span class="type-badge">${s.room_type}</span></span>
                    <div class="card-actions" style="position:static; background:transparent;">
                        <button class="btn-delete" onclick="deleteScreening(${s.id})">ANNULER</button>
                    </div>
                </div>
            `;
      })
      .join("");
  } catch (e) {
    console.error("Erreur list:", e);
  }
}

// --- créate ---

screeningForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const submitBtn = screeningForm.querySelector('button[type="submit"]');
  submitBtn.disabled = true;

  const data = {
    movie_id: movieSelect.value,
    room_id: roomSelect.value,
    start_time: document.getElementById("screening-start").value,
  };

  console.log("Envoi de la séance :", data);

  try {
    const response = await fetch(
      "../backend/index.php?action=create_screening",
      {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data),
      }
    );

    const result = await response.json();

    if (response.ok) {
      alert("SÉANCE CONFIRMÉE");
      screeningModal.style.display = "none";
      loadScreenings();
    } else {
      alert("ALERTE : " + (result.message || "Conflit détecté"));
    }
  } catch (e) {
    console.error("Erreur technique :", e);
    alert("Erreur de connexion au serveur");
  } finally {
    submitBtn.disabled = false;
  }
});

window.deleteScreening = async (id) => {
  if (!confirm("ANNULER CETTE SÉANCE ?")) return;
  const response = await fetch(
    `../backend/index.php?action=delete_screening&id=${id}`
  );
  if (response.ok) {
    loadScreenings();
  }
};

loadScreenings();
