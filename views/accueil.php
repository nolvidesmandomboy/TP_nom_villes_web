<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets\styles_.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

     <script src="https://cdn.jsdelivr.net/npm/vue"></script>

</head>
<body>
    <div id="app">
        <div id="entete">
                <form class="d-flex" action="" @submit.prevent="rechercher">
                    <input class="form-control form-control-lg" 
                    type="text" 
                    placeholder="Ecrivez un truc..." 
                    v-model="texteUtilisateur"
                    aria-label=".form-control-lg example" >
                    <button class="btn btn-primary">Go</button>
                </form>

                <div class="input-group mb-3">
                    <label class="input-group-text" for="inputGroupSelect01">Flitres</label>
                    <select class="form-select" id="inputGroupSelect01" v-model="filtre" @change="rechercher">
                        <option selected>Pas de filtre</option>
                        <option value="1">Commence par ...</option>
                        <option value="2">Se termine par ...</option>
                        <option value="3">Contient...</option>
                    </select>
                </div>

                <div class="mt-2">
                    <button class="btn btn-secondary" @click="rechercheRapide('K', '1')" >Noms
                    commençants par K</button>
                    <button id = "choix3" class="btn btn-secondary" @click="rechercheRapide('ac', '2')" >Noms finissants par ac</button>
                    <button id = "choix3" class="btn btn-secondary" @click="rechercheRapide('saint', '3')" >Noms contenant saint</button>
                    <button id = "choix3" @click="afficherBarycentre()" class="btn btn-warning">Barycentre</button>
                </div>

            </div>

            <div id="map"></div>

    </div>
    

<script src="assets/cartes.js"></script>
</body>
</html>