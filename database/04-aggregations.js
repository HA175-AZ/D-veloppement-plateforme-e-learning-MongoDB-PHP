use("elearning");

// ======================================
// PARTIE 4 : AGREGATION MONGODB
// ======================================

// 1. Nombre total d'étudiants
print("1. Nombre total d'étudiants");
db.etudiants.aggregate([
  { $count: "nombre_total_etudiants" }
]).forEach(printjson);

// 2. Prix moyen des formations
print("2. Prix moyen des formations");
db.formations.aggregate([
  {
    $group: {
      _id: null,
      prix_moyen: { $avg: "$prix" }
    }
  },
  { $project: { _id: 0, prix_moyen: 1 } }
]).forEach(printjson);

// 3. Formation la plus chère
print("3. Formation la plus chère");
db.formations.aggregate([
  { $sort: { prix: -1 } },
  { $limit: 1 },
  {
    $project: {
      _id: 0,
      titre: 1,
      prix: 1
    }
  }
]).forEach(printjson);

// 4. Nombre d'inscriptions par formation
print("4. Nombre d'inscriptions par formation");
db.formations.aggregate([
  {
    $lookup: {
      from: "inscriptions",
      localField: "_id",
      foreignField: "formation_id",
      as: "inscriptions"
    }
  },
  {
    $project: {
      _id: 0,
      titre: 1,
      nombre_inscriptions: { $size: "$inscriptions" }
    }
  },
  { $sort: { titre: 1 } }
]).forEach(printjson);

// 5. Moyenne des notes par formation
print("5. Moyenne des notes par formation");
db.inscriptions.aggregate([
  {
    $lookup: {
      from: "formations",
      localField: "formation_id",
      foreignField: "_id",
      as: "formation"
    }
  },
  { $unwind: "$formation" },
  {
    $group: {
      _id: "$formation.titre",
      moyenne_notes: { $avg: "$note" }
    }
  },
  {
    $project: {
      _id: 0,
      formation: "$_id",
      moyenne_notes: 1
    }
  },
  { $sort: { formation: 1 } }
]).forEach(printjson);

// 6. Trier les formations par nombre d'inscriptions
print("6. Formations triées par nombre d'inscriptions");
db.formations.aggregate([
  {
    $lookup: {
      from: "inscriptions",
      localField: "_id",
      foreignField: "formation_id",
      as: "inscriptions"
    }
  },
  {
    $project: {
      _id: 0,
      titre: 1,
      nombre_inscriptions: { $size: "$inscriptions" }
    }
  },
  { $sort: { nombre_inscriptions: -1, titre: 1 } }
]).forEach(printjson);
