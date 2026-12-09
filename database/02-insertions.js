
use("elearning");
// Nettoyage avant chaque insertion
db.etudiants.deleteMany({});
db.formations.deleteMany({});
db.inscriptions.deleteMany({});

// ======================================
// PARTIE 2 : INSERTION DES DONNEES
// ======================================

// 1. Insertion de 10 étudiants
db.etudiants.insertMany([
  { nom: "RADJI", prenom: "Halil", email: "halil@example.com", age: 21, niveau: "Master 1" },
  { nom: "DUPONT", prenom: "Jean", email: "jean@example.com", age: 23, niveau: "Master 1" },
  { nom: "MARTIN", prenom: "Sophie", email: "sophie@example.com", age: 22, niveau: "Licence 3" },
  { nom: "DURAND", prenom: "Paul", email: "paul@example.com", age: 24, niveau: "Master 2" },
  { nom: "BERNARD", prenom: "Emma", email: "emma@example.com", age: 20, niveau: "Licence 2" },
  { nom: "PETIT", prenom: "Lucas", email: "lucas@example.com", age: 25, niveau: "Master 1" },
  { nom: "ROBERT", prenom: "Sarah", email: "sarah@example.com", age: 21, niveau: "Licence 3" },
  { nom: "RICHARD", prenom: "Thomas", email: "thomas@example.com", age: 26, niveau: "Master 2" },
  { nom: "MOREAU", prenom: "Léa", email: "lea@example.com", age: 22, niveau: "Licence 2" },
  { nom: "SIMON", prenom: "Nicolas", email: "nicolas@example.com", age: 23, niveau: "Master 1" }
]);

// 2. Insertion de 8 formations
db.formations.insertMany([
  { titre: "Développement Web", categorie: "Informatique", prix: 450, duree: 6, formateur: "Jean Dupont" },
  { titre: "Python et Data Science", categorie: "Informatique", prix: 550, duree: 8, formateur: "Marie Martin" },
  { titre: "Marketing Digital", categorie: "Marketing", prix: 300, duree: 4, formateur: "Paul Bernard" },
  { titre: "Gestion de Projet", categorie: "Management", prix: 400, duree: 5, formateur: "Sophie Durand" },
  { titre: "Cybersécurité", categorie: "Informatique", prix: 650, duree: 7, formateur: "Lucas Petit" },
  { titre: "Comptabilité", categorie: "Gestion", prix: 250, duree: 3, formateur: "Emma Robert" },
  { titre: "Intelligence Artificielle", categorie: "Informatique", prix: 700, duree: 9, formateur: "Thomas Richard" },
  { titre: "Communication", categorie: "Marketing", prix: 350, duree: 4, formateur: "Léa Moreau" }
]);

// 3. Récupération des identifiants des étudiants et formations
const etudiants = db.etudiants.find().toArray();
const formations = db.formations.find().toArray();

// 4. Insertion de 15 inscriptions
db.inscriptions.insertMany([
  { etudiant_id: etudiants[0]._id, formation_id: formations[0]._id, date_inscription: new Date(), statut: "en cours", note: 15 },
  { etudiant_id: etudiants[1]._id, formation_id: formations[1]._id, date_inscription: new Date(), statut: "terminée", note: 17 },
  { etudiant_id: etudiants[2]._id, formation_id: formations[2]._id, date_inscription: new Date(), statut: "en cours", note: 13 },
  { etudiant_id: etudiants[3]._id, formation_id: formations[3]._id, date_inscription: new Date(), statut: "terminée", note: 16 },
  { etudiant_id: etudiants[4]._id, formation_id: formations[4]._id, date_inscription: new Date(), statut: "en cours", note: 14 },
  { etudiant_id: etudiants[5]._id, formation_id: formations[5]._id, date_inscription: new Date(), statut: "terminée", note: 18 },
  { etudiant_id: etudiants[6]._id, formation_id: formations[6]._id, date_inscription: new Date(), statut: "en cours", note: 12 },
  { etudiant_id: etudiants[7]._id, formation_id: formations[7]._id, date_inscription: new Date(), statut: "terminée", note: 16 },
  { etudiant_id: etudiants[8]._id, formation_id: formations[0]._id, date_inscription: new Date(), statut: "en cours", note: 14 },
  { etudiant_id: etudiants[9]._id, formation_id: formations[1]._id, date_inscription: new Date(), statut: "terminée", note: 19 },
  { etudiant_id: etudiants[0]._id, formation_id: formations[2]._id, date_inscription: new Date(), statut: "en cours", note: 15 },
  { etudiant_id: etudiants[1]._id, formation_id: formations[3]._id, date_inscription: new Date(), statut: "terminée", note: 13 },
  { etudiant_id: etudiants[2]._id, formation_id: formations[4]._id, date_inscription: new Date(), statut: "en cours", note: 17 },
  { etudiant_id: etudiants[3]._id, formation_id: formations[5]._id, date_inscription: new Date(), statut: "terminée", note: 16 },
  { etudiant_id: etudiants[4]._id, formation_id: formations[6]._id, date_inscription: new Date(), statut: "en cours", note: 18 }
]);

// 5. Vérification des insertions
print("Nombre d'étudiants : " + db.etudiants.countDocuments());
print("Nombre de formations : " + db.formations.countDocuments());
print("Nombre d'inscriptions : " + db.inscriptions.countDocuments());
