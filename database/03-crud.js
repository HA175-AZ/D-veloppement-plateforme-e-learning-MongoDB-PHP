use("elearning");

// ======================================
// PARTIE 3 : REQUETES CRUD
// ======================================

// 1. Afficher tous les étudiants
print("1. Tous les étudiants");
db.etudiants.find().pretty();

// 2. Afficher les formations dont le prix est supérieur à 300
print("2. Formations dont le prix est supérieur à 300");
db.formations.find({ prix: { $gt: 300 } }).pretty();

// 3. Rechercher les formations d'une catégorie
print("3. Formations de la catégorie Informatique");
db.formations.find({ categorie: "Informatique" }).pretty();

// 4. Modifier le prix d'une formation
print("4. Modification du prix de la formation Développement Web");
const resultatModification = db.formations.updateOne(
  { titre: "Développement Web" },
  { $set: { prix: 500 } }
);
printjson(resultatModification);

// Vérification de la modification
db.formations.find({ titre: "Développement Web" }).pretty();

// 5. Supprimer une inscription
print("5. Suppression d'une inscription en cours");
const inscriptionASupprimer = db.inscriptions.findOne({ statut: "en cours" });

if (inscriptionASupprimer) {
  const resultatSuppression = db.inscriptions.deleteOne({
    _id: inscriptionASupprimer._id
  });
  printjson(resultatSuppression);
} else {
  print("Aucune inscription avec le statut \"en cours\".");
}