
use("elearning");

// COLLECTION 1 : ETUDIANTS
// Informations sur les apprenants
db.createCollection("etudiants", {
  validator: {
    $jsonSchema: {
      bsonType: "object",
      required: ["nom", "prenom", "email", "age"],
      properties: {
        nom: { bsonType: "string" },
        prenom: { bsonType: "string" },
        email: { bsonType: "string" },
        age: { bsonType: "int" },
        niveau: { bsonType: "string" }
      }
    }
  }
});

// COLLECTION 2 : FORMATIONS
// Informations sur les cours proposés
db.createCollection("formations", {
  validator: {
    $jsonSchema: {
      bsonType: "object",
      required: ["titre", "categorie", "prix"],
      properties: {
        titre: { bsonType: "string" },
        categorie: { bsonType: "string" },
        description: { bsonType: "string" },
        prix: { bsonType: ["double", "int", "decimal"] },
        duree: { bsonType: "int" },
        formateur: { bsonType: "string" }
      }
    }
  }
});

// COLLECTION 3 : INSCRIPTIONS
// Liaison entre étudiants et formations
db.createCollection("inscriptions", {
  validator: {
    $jsonSchema: {
      bsonType: "object",
      required: ["etudiant_id", "formation_id", "statut"],
      properties: {
        etudiant_id: { bsonType: "objectId" },
        formation_id: { bsonType: "objectId" },
        date_inscription: { bsonType: "date" },
        statut: { bsonType: "string" },
        note: { bsonType: ["int", "double"] }
      }
    }
  }
});

print("Modélisation terminée !");
