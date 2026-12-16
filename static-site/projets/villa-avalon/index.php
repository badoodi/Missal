<?php
$project = [
  "title" => "Villa Avalon",
  "categoryFr" => "Architecture", "categoryEn" => "Architecture",
  "year" => 2025, "location" => "Saly",
  "heroCaption" => "image principale — villa avalon", "heroA" => "#1e2325", "heroB" => "#262c2e",
  "heroImage" => "/uploads/projects/villa-avalon-1.jpg",
  "descFr" => "Une villa balnéaire ouverte sur l'Atlantique. Toitures basses, brise-soleil en bois, une piscine qui prolonge l'horizon.",
  "descEn" => "A seaside villa open to the Atlantic. Low roofs, timber sun-breakers, a pool that extends the horizon.",
  "meta" => [
    ["Client", "Client", "Privé", "Private"],
    ["Site", "Site", "Saly, Petite Côte"],
    ["Surface", "Surface", "410 m²"],
    ["Statut", "Status", "Livré", "Delivered"],
    ["Équipe", "Team", "Missal Studio"],
  ],
  "details" => [
    ["détail — escalier suspendu", "#1e2325", "#262c2e", "/uploads/projects/villa-avalon-2.jpg"],
    ["détail — façade jardin & piscine", "#1c2325", "#242b2d", "/uploads/projects/villa-avalon-3.jpg"],
    ["salon — vue large", "#222624", "#2a2f2c", "/uploads/projects/villa-avalon-4.jpg"],
    ["salon — coin lounge", "#202628", "#282e30", "/uploads/projects/villa-avalon-5.jpg"],
  ],
];
include __DIR__ . '/../../partials/project-template.php';
