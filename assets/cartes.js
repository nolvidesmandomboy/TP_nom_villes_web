let map
let markers
let dernieresVilles = [];  

Vue.createApp({
    data() {
      return {
        texteUtilisateur: "",
        filtre: "0"
      };
    },
    mounted(){
        map = L.map('map').setView([46.23, 2.2], 6);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        markers = L.geoJSON().addTo(map)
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

                    markers.clearLayers()

                    dernieresVilles = villes

                    if (villes.length === 0) {
                        alert('Aucune ville trouvée !');
                        return;
                    }
                    
                    for (let i = 0; i < villes.length; i++) {
                        let ville = villes[i];
                        L.marker([ville.lat, ville.lon]).bindPopup(ville.nom + '<br>' + ville.insee).addTo(markers);
                    }
                    let bound = markers.getBounds()
                    map.fitBounds(bound)
                });
        },
        rechercheRapide(texte, filtre) {
            this.texteUtilisateur = texte;
            this.filtre = filtre;
            
            let params = 'recherche=' + texte + '&filtre=' + filtre;

            fetch('/villes?' + params)
                .then(function(reponse) {
                    return reponse.json();
                })
                .then(function(villes) {
                    markers.clearLayers();

                    dernieresVilles = villes;

                    if (villes.length === 0) {
                        alert('Aucune ville trouvée !');
                        return;
                    }
                    for (let i = 0; i < villes.length; i++) {
                        let ville = villes[i];
                        L.marker([ville.lat, ville.lon]).bindPopup(ville.nom + '<br>' + ville.insee).addTo(markers);
                    }
                    let bound = markers.getBounds();
                    map.fitBounds(bound);
                });
            },
            afficherBarycentre() {
                if (dernieresVilles.length === 0) {
                    alert('Aucune ville trouvée, lancez dabord une recherche !');
                    return;
                }
            
                let totalLat = 0;
                let totalLon = 0;
            
                for (let i = 0; i < dernieresVilles.length; i++) {
                    totalLat = totalLat + (dernieresVilles[i].lat * 1);
                    totalLon = totalLon + (dernieresVilles[i].lon * 1);
                }
            
                let moyLat = totalLat / dernieresVilles.length;
                let moyLon = totalLon / dernieresVilles.length;
            
                L.marker([moyLat, moyLon])
                    .bindPopup('Barycentre des ' + dernieresVilles.length + ' villes')
                    .addTo(markers);
            
                map.setView([moyLat, moyLon], 8);
            }
    }
  }).mount('#app');
  