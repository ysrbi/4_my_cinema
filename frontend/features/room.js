const roomForm = document.getElementById("room-form");
const roomContainer = document.getElementById("room-container");
const roomModal = document.getElementById("room-modal");
const openModalBtn = document.getElementById("open-modal-btn");
const closeModalBtn = document.getElementById("close-modal-btn");

let isUpdateMode = false;
let currentRoomId = null;

// Ouvrir la modale
openModalBtn.onclick = () => {
  isUpdateMode = false;
  currentRoomId = null;
  roomForm.reset();
  roomForm.querySelector(".btn-ajout").textContent = "Ajouter la salle";
  roomModal.style.display = "flex";
};

// Fermer la modale
closeModalBtn.onclick = () => {
  roomModal.style.display = "none";
};

// Fermer clic sur le fond sombre
window.onclick = (event) => {
  if (event.target == roomModal) {
    roomModal.style.display = "none";
  }
};

async function loadRooms() {
  try {
    const response = await fetch("../backend/index.php?action=list_rooms");
    const rooms = await response.json();

    console.log("Salles reçues :", rooms);

    roomContainer.innerHTML = rooms
      .map(
        (room) => `
            <div class="room-card" style="height: auto; padding: 20px;"> 
                <div class="card-info">
                    <h3 style="color: #e50914; margin-bottom: 10px;">${
                      room.name || "Sans nom"
                    }</h3>
                    <p style="margin-bottom: 5px;"><strong>Capacité :</strong> ${
                      room.capacity || 0
                    } places</p>
                    <p class="genre">Type : ${room.type || "Standard"}</p>
                </div>
                <div class="card-actions" style="position: relative; margin-top: 15px; left: 0; right: 0; justify-content: center; background: transparent;">
                    <button class="btn-edit" onclick="editRoom(${
                      room.id
                    })">Modifier</button>
                    <button class="btn-delete" onclick="deleteRoom(${
                      room.id
                    })">Supprimer</button>
                </div>
            </div>
        `
      )
      .join("");
  } catch (error) {
    console.error("Erreur chargement salles:", error);
  }
}

roomForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  console.log("Tentative d'envoi...");

  try {
    const roomData = {
      name: document.getElementById("room-name")?.value || "",
      capacity: document.getElementById("room-capacity")?.value || 0,
      type: document.getElementById("room-type")?.value || "Standard",
      active: 1,
    };

    if (isUpdateMode) roomData.id = currentRoomId;

    console.log("Données finales prêtes :", roomData);

    const action = isUpdateMode ? "update_room" : "create_room";
    const response = await fetch(`../backend/index.php?action=${action}`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(roomData),
    });

    const result = await response.json();
    console.log("Réponse du serveur :", result);

    if (response.ok) {
      alert(isUpdateMode ? "Salle modifiée !" : "Salle ajoutée !");
      roomModal.style.display = "none";
      loadRooms();
    }
  } catch (err) {
    console.error("Le script a planté ici :", err);
  }
});

window.editRoom = async function (id) {
  try {
    const response = await fetch(
      `../backend/index.php?action=get_room&id=${id}`
    );
    const room = await response.json();

    document.getElementById("room-name").value = room.name;
    document.getElementById("room-capacity").value = room.capacity;
    document.getElementById("room-type").value = room.type;

    isUpdateMode = true;
    currentRoomId = id;

    roomForm.querySelector(".btn-ajout").textContent =
      "Confirmer la modification";
    roomModal.style.display = "flex";
  } catch (error) {
    console.error("Erreur récupération salle:", error);
  }
};

window.deleteRoom = async function (id) {
  const confirmation = confirm(
    "ATTENTION : Si vous désactivez cette salle, TOUTES les séances liées à celle-ci seront définitivement supprimées. Voulez-vous continuer ?"
  );

  if (!confirmation) return;

  try {
    const response = await fetch(
      `../backend/index.php?action=delete_room&id=${id}`
    );
    const result = await response.json();

    if (response.ok && result.success) {
      alert("La salle a été désactivée et ses séances supprimées.");
      loadRooms();
    } else {
      alert("Erreur lors de la désactivation.");
    }
  } catch (error) {
    console.error("Erreur technique :", error);
  }
};

loadRooms();
