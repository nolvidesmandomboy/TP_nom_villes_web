var map = L.map('map').setView([46.23, 2.2], 6);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

let geojson = {
    "type": "FeatureCollection",
    "features": [
      {
        "type": "Feature",
        "properties": {},
        "geometry": {
          "coordinates": NewPolygons,
          "type": "MultiPolygon"
        }
      }
    ]
  };
  
L.geoJSON(geojson).addTo(map);
let markers = L.geoJSON().addTo(map)

Vue.createApp({
    data() {
      return {
        texteUtilisateur: "",
        filtre: "0"
      };
    },
    methods:{
        rechercher() {
            if (this.texteUtilisateur === '') return;
    
            let params = 'recherche=' + this.texteUtilisateur + '&filtre=' + this.filtre;
    
            fetch('/villes?' + params)
                .then(function(reponse) {
                    return reponse.json();
                })
                .then(function(villes) {
                    console.log(villes);
                    // TODO : afficher les villes
                });
        }
    }
  }).mount('#app');
  