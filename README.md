# Localisation des villes de France par nom

## Description

Ce projet est un site permettant de localiser les villes de France par des caractères dans leurs noms. Il permet de rechercher des communes françaises à partir de leur nom, en appliquant différents filtres, et d'afficher les résultats sous forme de marqueurs sur une carte OpenStreetMap.

L'application utilise :

- PHP avec le framework Flight pour le backend et les requêtes SQL
- MySQL avec une base de données géographique des communes françaises
- Leaflet.js pour l'affichage de la carte
- Vue.js pour la gestion de l'interface
- Bootstrap pour le style

## Fonctionnalités 

Le projet est composé de 3 filtres : 

- Pas de Filtres
- Commence par...
- Se termine par ...
- Contient ...

Lorsqu'on ne choisis pas de filtres, le filtre par défaut est tout de même "commence par...". Après  avoir écrit dans le champs texte de la barre de recherche, et appuyé sur "GO" ou sur la touche "Entrée", les 10 premières villes correspondant aux caractères du champs texte s'affichent sur la carte avec des markers, quand on clique sur ceux-ci, une pop-up avec des informations sur les villes avec leur nom et leur code INSEE apparait.Le choix de 10 villes a été fait pour ne pas surcharger la carte de Markers. En plus de ces filtres, des options prédéfinies sont présentes et permettent d'accéder directement aux villes correspondantes, à savoir : 

- Noms commençants par K
- Noms finissants par ac
- Noms contenant Saint

## Barycentre 
Une fonctionnalité supplémentaire est également présente à gauche de ces options, le "Barycentre", elle permet de mesurer le barycentre des villes choisis. 

Comment ça fonctionne :

- On additionne toutes les latitudes des communes affichées, puis on divise par le nombre de communes — on obtient la latitude moyenne
- On fait la même chose avec les longitudes
- Un marqueur est placé à ce point central avec une popup indiquant le nombre de communes utilisées pour le calcul

Si aucune recherche n'a été effectuée au préalable, une alerte informe l'utilisateur qu'il faut d'abord lancer une recherche.

Auteur : Nolvides Mandomboy