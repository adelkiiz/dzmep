const isMobile = /Mobi|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i
    .test(navigator.userAgent);

const isPortrait = window.matchMedia("(orientation: portrait)").matches;
window.matchMedia("(orientation: portrait)").addEventListener("change", e => {
    if (e.matches && isMobile) {
        isPortrait = true;
    } else if (isMobile) {
        isPortrait = false;
    }
});

let initialTouchDistance = 0;
let touchStartY = 0;
let touchMoved = false;
let isZooming = false;
let isScrolling = false;

window.addEventListener('touchstart', (e) => {
  if (e.touches.length === 1) {
    // Single finger touch start, track Y position for scroll
    touchStartY = e.touches[0].clientY;
    touchMoved = false;
    isZooming = false;
    isScrolling = false;
  }

  if (e.touches.length === 2) {
    // Two-finger pinch start, calculate initial pinch distance
    const touch1 = e.touches[0];
    const touch2 = e.touches[1];
    initialTouchDistance = Math.sqrt(
      Math.pow(touch2.clientX - touch1.clientX, 2) + Math.pow(touch2.clientY - touch1.clientY, 2)
    );
    isZooming = false;
    isScrolling = false;
  }
});

// Handle touch move events (both 1-finger and 2-finger)
window.addEventListener('touchmove', (e) => {
  if (e.touches.length === 1) {
    // One-finger scroll
    const currentY = e.touches[0].clientY;
    if (Math.abs(currentY - touchStartY) > 10) {
      touchMoved = true;
      isScrolling = true; // Treat as scroll
      isZooming = false;
    }
  }

  if (e.touches.length === 2) {
    // Two-finger zoom (pinch)
    const touch1 = e.touches[0];
    const touch2 = e.touches[1];
    const currentTouchDistance = Math.sqrt(
      Math.pow(touch2.clientX - touch1.clientX, 2) + Math.pow(touch2.clientY - touch1.clientY, 2)
    );

    if (Math.abs(currentTouchDistance - initialTouchDistance) > 10) {
      isZooming = true; // Pinch zoom detected
      isScrolling = false;
    } else {
      isZooming = false;
      isScrolling = false;
    }
  }
}, { passive: false });

// Handle touch end (when the user stops touching the screen)
window.addEventListener('touchend', (e) => {
  if (e.touches.length === 0) { // All touches ended
    if (isZooming) {
      console.log('Pinch Zoom detected!');
    } else if (isScrolling) {
      console.log('Scroll detected!');
    } else {
      console.log('Tapped or gesture finished without scroll or zoom');
    }

    // Reset flags after touch ends
    isZooming = false;
    isScrolling = false;
  }
});



document.addEventListener("DOMContentLoaded", function() {
    document.addEventListener('gesturestart', e => e.preventDefault());
    document.addEventListener('gesturechange', e => e.preventDefault());
    document.addEventListener('gestureend', e => e.preventDefault());
    const svgs = document.querySelectorAll(".svg-algeria-map");

    svgs.forEach((svg, i) => {
        const wilayaGroups = svg.querySelectorAll("g > .svg-algeria-wilaya");

        wilayaGroups.forEach((g, index) => {
            const wilayaId = g.getAttribute('data-id-wilaya');

            // Skip if already has text
            if (g.querySelector("text")) return;

            // Get bounding box of the group
            const bbox = g.getBBox();
            const centerX = bbox.x + bbox.width / 2;
            const centerY = bbox.y + bbox.height / 2;

            // Calculate a good font size and clamp it
            const size = Math.min(bbox.width, bbox.height);
            const fontSize = Math.max(8, Math.min(20, size / 2.5));

            const text = document.createElementNS(
                "http://www.w3.org/2000/svg",
                "text"
            );

            text.setAttribute("font-size", fontSize);
            text.textContent = wilayaId;
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY);
                
            if (wilayaId == 50) {
                text.setAttribute("x", centerX - 10);
                text.setAttribute("y", centerY - 45);
            } else if (wilayaId == 1) {
                text.setAttribute("x", centerX + 40);
                text.setAttribute("y", centerY);
            } else if (wilayaId == 24) {
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY - 3);
                text.setAttribute("font-size", fontSize - 2);
            } else if (wilayaId == 38) {
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY + 5);
            } else if (wilayaId == 48) {
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY + 3);
            } else if (wilayaId == 29) {
                text.setAttribute("x", centerX - 4);
                text.setAttribute("y", centerY);
            } else if (wilayaId == 3) {
                text.setAttribute("x", centerX - 15);
                text.setAttribute("y", centerY + 5);
            } else if (wilayaId == 52) {
                //text.setAttribute("x", centerX - 15);
                text.setAttribute("y", centerY - 35);
            } else if (wilayaId == 55) {
                text.setAttribute("x", centerX - 10);
                text.setAttribute("y", centerY);
            } else if (wilayaId == 5) {
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY - 5);
            } else if (wilayaId == 16) {
                text.setAttribute("x", centerX - 5);
                text.setAttribute("y", centerY + 1);
                text.setAttribute("font-size", fontSize - 1);
            } else if (wilayaId == 11) {
                text.setAttribute("x", centerX - 40);
                text.setAttribute("y", centerY + 10);
            } else if (wilayaId == 19) {
                text.setAttribute("x", centerX + 5);
                text.setAttribute("y", centerY);
            } else if (wilayaId == 6) {
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY - 5);
            } else if (wilayaId == 54) {
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY + 20);
            } else if (wilayaId == 7) {
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY + 7);
            } else if (wilayaId == 49) {
                text.setAttribute("x", centerX + 0);
                text.setAttribute("y", centerY + 0);
            } else if (wilayaId == 39) {
                text.setAttribute("x", centerX - 10);
                text.setAttribute("y", centerY);
            } else if (wilayaId == 58) {
                text.setAttribute("y", centerY + 20);
            } else if (wilayaId == 22) {
                text.setAttribute("font-size", fontSize - 5);
            } else {
                text.setAttribute("x", centerX);
                text.setAttribute("y", centerY);
            }
            text.setAttribute("text-anchor", "middle");
            text.setAttribute("alignment-baseline", "middle");
            text.setAttribute("font-weight", "bold");
            text.setAttribute("fill", "#353535");
            text.setAttribute("pointer-events", "none");

            g.parentElement.appendChild(text);
        });
    });
});


const wilayas = {
    1: {
        name: "Adrar"
    },
    2: {
        name: "Chlef"
    },
    3: {
        name: "Laghouat"
    },
    4: {
        name: "Oum El Bouaghi"
    },
    5: {
        name: "Batna"
    },
    6: {
        name: "Béjaïa"
    },
    7: {
        name: "Biskra"
    },
    8: {
        name: "Béchar"
    },
    9: {
        name: "Blida"
    },
    10: {
        name: "Bouira"
    },
    11: {
        name: "Tamanrasset"
    },
    12: {
        name: "Tébessa"
    },
    13: {
        name: "Tlemcen"
    },
    14: {
        name: "Tiaret"
    },
    15: {
        name: "Tizi Ouzou"
    },
    16: {
        name: "Alger"
    },
    17: {
        name: "Djelfa"
    },
    18: {
        name: "Jijel"
    },
    19: {
        name: "Sétif"
    },
    20: {
        name: "Saïda"
    },
    21: {
        name: "Skikda"
    },
    22: {
        name: "Sidi Bel Abbès"
    },
    23: {
        name: "Annaba"
    },
    24: {
        name: "Guelma"
    },
    25: {
        name: "Constantine"
    },
    26: {
        name: "Médéa"
    },
    27: {
        name: "Mostaganem"
    },
    28: {
        name: "M'Sila"
    },
    29: {
        name: "Mascara"
    },
    30: {
        name: "Ouargla"
    },
    31: {
        name: "Oran"
    },
    32: {
        name: "El Bayadh"
    },
    33: {
        name: "Illizi"
    },
    34: {
        name: "Bordj Bou Arréridj"
    },
    35: {
        name: "Boumerdès"
    },
    36: {
        name: "El Tarf"
    },
    37: {
        name: "Tindouf"
    },
    38: {
        name: "Tissemsilt"
    },
    39: {
        name: "El Oued"
    },
    40: {
        name: "Khenchela"
    },
    41: {
        name: "Souk Ahras"
    },
    42: {
        name: "Tipaza"
    },
    43: {
        name: "Mila"
    },
    44: {
        name: "Aïn Defla"
    },
    45: {
        name: "Naâma"
    },
    46: {
        name: "Aïn Témouchent"
    },
    47: {
        name: "Ghardaïa"
    },
    48: {
        name: "Relizane"
    },
    49: {
        name: "Timimoun"
    },
    50: {
        name: "Bordj Badji Mokhtar"
    },
    51: {
        name: "Ouled Djellal"
    },
    52: {
        name: "Béni Abbès"
    },
    53: {
        name: "In Salah"
    },
    54: {
        name: "In Guezzam"
    },
    55: {
        name: "Touggourt"
    },
    56: {
        name: "Djanet"
    },
    57: {
        name: "El M'Ghair"
    },
    58: {
        name: "El Menia"
    },
};

// MAP 1 PORT #svg-algeria-1
document.addEventListener("DOMContentLoaded", function() {

    const svg = document.querySelector("#svg-algeria-1");
    if (!svg) return;
    if (!algeria_map_data_1) return;
    

    let all_nord_wilaya = [16, 31, 23, 21, 2, 13, 27, 6, 18];
    let nord_wilaya = Object.keys(algeria_map_data_1).map(key => parseInt(key, 10));



    const assignColor = (wilaya, value) => {
        if (nord_wilaya.includes(parseInt(wilaya))) {
            return "#57cc76";
            return "#ccc";
        } else if (all_nord_wilaya.includes(parseInt(wilaya))) {
            return "orange";
        } else {
            return "#ccc";
        }
    };

    const multipleColor = Object.entries(wilayas).reduce(
        (acc, [wilaya, data]) => {
            acc[wilaya] = {
                ...data,
                color: assignColor(wilaya, data.value)
            };
            return acc;
        }, {}
    );

    let data = multipleColor;

    for (const [key, element] of Object.entries(data)) {
        const g = document.querySelector("#svg-algeria-1 #svg-wilaya-" + key + "-1");
        if (g) {
            g.setAttribute("fill", element.color);
        }
    }

    const wilayaElements = document.querySelectorAll(
        "#svg-algeria-1 .svg-algeria-wilaya"
    );

    wilayaElements.forEach((el, i) => {

        ['click', 'touchend'].forEach(eventName => {
            el.addEventListener(eventName, function(e) {
                if (eventName === 'touchend' && touchMoved && e.touches.length === 0) return;
                const drawer = document.querySelector("#algeria-map-drawer-1");

                const id_wilaya = this.getAttribute("data-id-wilaya");
                if (!data[id_wilaya]) return;
                if (!algeria_map_data_1[id_wilaya]) return;


                const div = document.createElement('div');
                div.classList.add('svg-algeria-map-overlay');

                div.addEventListener('click', function() {
                    div.remove();
                    drawer.classList.remove('visible');
                });


                drawer.querySelector('.algeria-map-drawer-close').addEventListener('click', function() {
                    div.remove();
                    drawer.classList.remove('visible');
                });

                drawer.querySelector('.algeria-map-drawer-title').innerText = `Port - ${data[id_wilaya].name} - ${id_wilaya}`;

                let arrivage_html = '';

                Object.entries(algeria_map_data_1[id_wilaya]).forEach(([key, contrat]) => {
                    arrivage_html += `<div class='sub-item'>`;

                    arrivage_html += `<span class='sub-item-name'>• Arrivage ${contrat.nom}`;
                    if (contrat.Etat == 1) arrivage_html += `<span class='sub-item-status danger'>Non Chargé</span>`;
                    else if (contrat.Etat == 2) arrivage_html += `<span class='sub-item-status warning'>En Mer</span>`;
                    else if (contrat.Etat == 3) arrivage_html += `<span class='sub-item-status success'>Arrivé</span>`;
                    else if (contrat.Etat == 4) arrivage_html += `<span class='sub-item-status info'>Accostage Imminent</span>`;
                    else arrivage_html += `<span class='sub-item-status primary'>En Charegement</span>`;
                    arrivage_html += `</span>`;

                    arrivage_html += `<span class='sub-item-details'>`;
                    if (contrat?.libelle) arrivage_html += `<span class='sub-item-detail'><b>Client : </b> ${contrat.libelle}</span>`;
                    if (contrat?.nbrChepPre) arrivage_html += `<span class='sub-item-detail'><b>Nbr Cheptel : </b> ${contrat.nbrChepPre}</span>`;
                    arrivage_html += `<span class='sub-item-detail'><b>Date Depart : </b> ${contrat.dateDep}</span>`;
                    arrivage_html += `<span class='sub-item-detail'><b>Date d’Arrivage Prévue  : </b> ${contrat.datePreArriv}</span>`;
                    arrivage_html += `<span class='sub-item-detail'><b>Date d'Arrivage : </b> ${contrat.dateArriv || '---'}</span>`;
                    arrivage_html += `</span>`;

                    arrivage_html += `</div>`;
                });


                drawer.querySelector('.algeria-map-drawer-wrapper').scrollIntoView({
                  behavior: 'smooth',
                  block: 'start',
                });
                drawer.querySelector('.algeria-map-drawer-content').innerHTML = arrivage_html;
                
                drawer.classList.add('visible');
                setTimeout(() => {
                    document.body.appendChild(div);
                }, 200);

            });
        });

    });

    // Hide if tapped outside
    document.addEventListener("touchstart", function(e) {
        if (!e.target.closest("#svg-algeria-1")) {
            tooltip.style.display = "none";
        }
    });
    

    const elem_ctr = document.getElementById('algeria-map-container-1')
    const elem = document.querySelector('#svg-algeria-1 .pan-target')
    const panzoom = Panzoom(elem, {
        maxScale: 5,
        minScale: 1,
        step: 0.5,
          disablePan: false 
    })

    setTimeout(() => {
        if (isMobile && isPortrait) {
            panzoom.zoom(2.1, {
                animate: true
            });
            panzoom.pan(-320, 100, {
                relative: true,
                animate: true
            });
        } else {
            panzoom.zoom(4, {
                animate: true
            });
            panzoom.pan(-400, 50, {
                relative: true,
                animate: true
            });
        }
    }, 1);

    elem.parentElement.addEventListener('wheel', panzoom.zoomWithWheel);
    
    document
        .getElementById("svg-algeria-zoom-in-1")
        .addEventListener("click", function(ev) {
            ev.preventDefault();

            panzoom.zoomIn();
        });

    document
        .getElementById("svg-algeria-zoom-out-1")
        .addEventListener("click", function(ev) {
            ev.preventDefault();

            panzoom.zoomOut();
        });

    document
        .getElementById("svg-algeria-reset-1")
        .addEventListener("click", function(ev) {

            panzoom.reset();

            if (isMobile && isPortrait) {
                panzoom.zoom(2.1, {
                    animate: true
                });
                panzoom.pan(-320, 100, {
                    relative: true,
                    animate: true
                });
            } else {
                panzoom.zoom(3, {
                    animate: true
                });
                panzoom.pan(-400, 100, {
                    relative: true,
                    animate: true
                });
            }
        });

});



// MAP 2 LAZARETS #svg-algeria-2
document.addEventListener("DOMContentLoaded", function() {

    const svg = document.querySelector("#svg-algeria-2");
    if (!svg) return;
    if (!algeria_map_data_2) return;

    const available_wilaya = Object.keys(algeria_map_data_2).map(key => parseInt(key, 10));

    const assignColor = (wilaya) => {
        if (!available_wilaya.includes(parseInt(wilaya))) {
            return "#ccc";
        } else {
            return "#57cc76";
        }
    };

    const multipleColor = Object.entries(wilayas).reduce(
        (acc, [wilaya, data]) => {
            acc[wilaya] = {
                ...data,
                color: assignColor(wilaya)
            };
            return acc;
        }, {}
    );

    let data = multipleColor;

    for (const [key, element] of Object.entries(data)) {
        const g = document.querySelector("#svg-algeria-2 #svg-wilaya-" + key + "-2");
        if (g) {
            g.setAttribute("fill", element.color);
        }
    }


    const wilayaElements = document.querySelectorAll(
        "#svg-algeria-2 .svg-algeria-wilaya"
    );



    wilayaElements.forEach((el, i) => {

        ['click', 'touchend'].forEach(eventName => {
            el.addEventListener(eventName, function(e) {
                if (eventName === 'touchend' && touchMoved && e.touches.length === 0) return;
                const drawer = document.querySelector("#algeria-map-drawer-2");

                const id_wilaya = this.getAttribute("data-id-wilaya");
                if (!data[id_wilaya]) return;
                if (!algeria_map_data_2[id_wilaya]) return;


                const div = document.createElement('div');
                div.classList.add('svg-algeria-map-overlay');

                div.addEventListener('click', function() {
                    div.remove();
                    drawer.classList.remove('visible');
                });


                drawer.querySelector('.algeria-map-drawer-close').addEventListener('click', function() {
                    div.remove();
                    drawer.classList.remove('visible');
                });

                drawer.querySelector('.algeria-map-drawer-title').innerText = `Lazarets de ${data[id_wilaya].name} - ${id_wilaya}`;

                let lazaret_html = '';

                Object.entries(algeria_map_data_2[id_wilaya]).forEach(([key, lazaret]) => {
                    lazaret_html += `<div class='sub-item'>`;

                    lazaret_html += `<span class='sub-item-name'>• ${lazaret.libelle}</span>`;
                    //lazaret_html += `</span>`;

                    lazaret_html += `<span class='sub-item-details'>`;
                    lazaret_html += `<span class='sub-item-detail'><b>Capacité : </b> ${lazaret.capacite}</span>`;
                    lazaret_html += `<span class='sub-item-detail'><b>Capacité Restante : </b> ${lazaret.capaciteRest}</span>`;
                    lazaret_html += `</span>`;

                    lazaret_html += `</div>`;
                });


                drawer.querySelector('.algeria-map-drawer-content').innerHTML = lazaret_html;

                drawer.classList.add('visible');
                setTimeout(() => {
                    document.body.appendChild(div);
                }, 200);

            });
        });
    });

    // Hide if tapped outside
    document.addEventListener("touchstart", function(e) {
        if (!e.target.closest("#svg-algeria-2")) {
            tooltip.style.display = "none";
        }
    });


    const elem_ctr = document.getElementById('algeria-map-container-2')
    const elem = document.querySelector('#svg-algeria-2  .pan-target')
    const panzoom = Panzoom(elem, {
        maxZoom: 5,
        minZoom: 1,
        smoothScroll: true,
        bounds: true,
        pinchAndPan: true,

        disableZoom: false, // Allow zoom
        disablePan: false, // Allow pan
        zoomSpeed: 0.1,
    })




    elem.parentElement.addEventListener('wheel', panzoom.zoomWithWheel);

    document
        .getElementById("svg-algeria-zoom-in-2")
        .addEventListener("click", function(ev) {
            ev.preventDefault();

            panzoom.zoomIn();
        });

    document
        .getElementById("svg-algeria-zoom-out-2")
        .addEventListener("click", function(ev) {
            ev.preventDefault();

            panzoom.zoomOut();
        });

    document
        .getElementById("svg-algeria-reset-2")
        .addEventListener("click", function(ev) {

            panzoom.reset();
        });

});


// MAP 3 AIR REPOS #svg-algeria-3
document.addEventListener("DOMContentLoaded", function() {

    const svg = document.querySelector("#svg-algeria-3");
    if (!svg) return;
    if (!algeria_map_data_3) return;

    const available_wilaya = Object.keys(algeria_map_data_3).map(key => parseInt(key, 10));
    

    const assignColor = (wilaya) => {
        if (!available_wilaya.includes(parseInt(wilaya))) {
            return "#ccc";
        } else {
            return "#57cc76";
        }
    };

    const multipleColor = Object.entries(wilayas).reduce(
        (acc, [wilaya, data]) => {
            acc[wilaya] = {
                ...data,
                color: assignColor(wilaya)
            };
            return acc;
        }, {}
    );

    let data = multipleColor;

    for (const [key, element] of Object.entries(data)) {
        const g = document.querySelector("#svg-algeria-3 #svg-wilaya-" + key + "-3");
        if (g) {
            g.setAttribute("fill", element.color);
        }
    }


    const wilayaElements = document.querySelectorAll(
        "#svg-algeria-3 .svg-algeria-wilaya"
    );



    wilayaElements.forEach((el, i) => {
        
        el.classList.add('light-blue');
        
        ['click', 'touchend'].forEach(eventName => {
            el.addEventListener(eventName, function(e) {
                if (eventName === 'touchend' && touchMoved && e.touches.length === 0) return;
                const drawer = document.querySelector("#algeria-map-drawer-3");

                const id_wilaya = this.getAttribute("data-id-wilaya");
                if (!data[id_wilaya]) return;
                if (!algeria_map_data_3[id_wilaya]) return;


                const div = document.createElement('div');
                div.classList.add('svg-algeria-map-overlay');

                div.addEventListener('click', function() {
                    div.remove();
                    drawer.classList.remove('visible');
                });


                drawer.querySelector('.algeria-map-drawer-close').addEventListener('click', function() {
                    div.remove();
                    drawer.classList.remove('visible');
                });

                drawer.querySelector('.algeria-map-drawer-title').innerText = `Air de repos de ${data[id_wilaya].name} - ${id_wilaya}`;

                let drawer_html = '';

                Object.entries(algeria_map_data_3[id_wilaya]).forEach(([key, item]) => {
                    drawer_html += `<div class='sub-item'>`;

                    drawer_html += `<span class='sub-item-name'>• ${item.libelle}</span>`;
                    //lazaret_html += `</span>`;

                    drawer_html += `<span class='sub-item-details'>`;
                    drawer_html += `<span class='sub-item-detail'><b>Capacité : </b> ${item.capaciteStockage}</span>`;
                    drawer_html += `<span class='sub-item-detail'><b>Capacité Utilisé : </b> ${item.StockReel}</span>`;
                    drawer_html += `<span class='sub-item-detail'><b>Capacité Restante : </b> ${item.capaciteStockage - item.StockReel}</span>`;
                    drawer_html += `</span>`;

                    drawer_html += `</div>`;
                });


                drawer.querySelector('.algeria-map-drawer-content').innerHTML = drawer_html;

                drawer.classList.add('visible');
                setTimeout(() => {
                    document.body.appendChild(div);
                }, 200);

            });
        });
    });

    // Hide if tapped outside
    document.addEventListener("touchstart", function(e) {
        if (!e.target.closest("#svg-algeria-3")) {
            tooltip.style.display = "none";
        }
    });


    const elem_ctr = document.getElementById('algeria-map-container-3')
    const elem = document.querySelector('#svg-algeria-3  .pan-target')
    const panzoom = Panzoom(elem, {
        maxZoom: 5,
        minZoom: 1,
        smoothScroll: true,
        bounds: true,
        pinchAndPan: true,

        disableZoom: false, // Allow zoom
        disablePan: false, // Allow pan
        zoomSpeed: 0.1,
    })




    elem.parentElement.addEventListener('wheel', panzoom.zoomWithWheel);

    document
        .getElementById("svg-algeria-zoom-in-3")
        .addEventListener("click", function(ev) {
            ev.preventDefault();

            panzoom.zoomIn();
        });

    document
        .getElementById("svg-algeria-zoom-out-3")
        .addEventListener("click", function(ev) {
            ev.preventDefault();

            panzoom.zoomOut();
        });

    document
        .getElementById("svg-algeria-reset-3")
        .addEventListener("click", function(ev) {

            panzoom.reset();
        });

});


// MAP 4 POINT DE VENtES #svg-algeria-4
document.addEventListener("DOMContentLoaded", function() {

    const svg = document.querySelector("#svg-algeria-4");
    if (!svg) return;
    if (!algeria_map_data_4) return;

    const available_wilaya = Object.keys(algeria_map_data_4).map(key => parseInt(key, 10));
    

    const assignColor = (wilaya) => {
        if (!available_wilaya.includes(parseInt(wilaya))) {
            return "#ccc";
        } else {
            return "#57cc76";
        }
    };

    const multipleColor = Object.entries(wilayas).reduce(
        (acc, [wilaya, data]) => {
            acc[wilaya] = {
                ...data,
                color: assignColor(wilaya)
            };
            return acc;
        }, {}
    );

    let data = multipleColor;

    for (const [key, element] of Object.entries(data)) {
        const g = document.querySelector("#svg-algeria-4 #svg-wilaya-" + key + "-4");
        if (g) {
            g.setAttribute("fill", element.color);
        }
    }


    const wilayaElements = document.querySelectorAll(
        "#svg-algeria-4 .svg-algeria-wilaya"
    );



    wilayaElements.forEach((el, i) => {
        
        el.classList.add('primary-blue');

        ['click', 'touchend'].forEach(eventName => {
            el.addEventListener(eventName, function(e) {
                if (eventName === 'touchend' && touchMoved && e.touches.length === 0) return;
                const drawer = document.querySelector("#algeria-map-drawer-4");

                const id_wilaya = this.getAttribute("data-id-wilaya");
                if (!data[id_wilaya]) return;
                if (!algeria_map_data_4[id_wilaya]) return;


                const div = document.createElement('div');
                div.classList.add('svg-algeria-map-overlay');

                div.addEventListener('click', function() {
                    div.remove();
                    drawer.classList.remove('visible');
                });


                drawer.querySelector('.algeria-map-drawer-close').addEventListener('click', function() {
                    div.remove();
                    drawer.classList.remove('visible');
                });

                drawer.querySelector('.algeria-map-drawer-title').innerText = `Air de repos de ${data[id_wilaya].name} - ${id_wilaya}`;

                let drawer_html = '';

                Object.entries(algeria_map_data_4[id_wilaya]).forEach(([key, item]) => {
                    drawer_html += `<div class='sub-item'>`;

                    drawer_html += `<span class='sub-item-name'>• ${item.libelle}</span>`;
                    //lazaret_html += `</span>`;

                    drawer_html += `<span class='sub-item-details'>`;
                    drawer_html += `<span class='sub-item-detail'><b>Capacité : </b> ${item.capaciteStockage}</span>`;
                    drawer_html += `<span class='sub-item-detail'><b>Capacité Utilisé : </b> ${item.StockReel}</span>`;
                    drawer_html += `<span class='sub-item-detail'><b>Capacité Restante : </b> ${item.capaciteStockage - item.StockReel}</span>`;
                    drawer_html += `</span>`;

                    drawer_html += `</div>`;
                });


                drawer.querySelector('.algeria-map-drawer-content').innerHTML = drawer_html;

                drawer.classList.add('visible');
                setTimeout(() => {
                    document.body.appendChild(div);
                }, 200);

            });
        });
    });

    // Hide if tapped outside
    document.addEventListener("touchstart", function(e) {
        if (!e.target.closest("#svg-algeria-4")) {
            tooltip.style.display = "none";
        }
    });


    const elem_ctr = document.getElementById('algeria-map-container-4')
    const elem = document.querySelector('#svg-algeria-4  .pan-target')
    const panzoom = Panzoom(elem, {
        maxZoom: 5,
        minZoom: 1,
        smoothScroll: true,
        bounds: true,
        pinchAndPan: true,

        disableZoom: false, // Allow zoom
        disablePan: false, // Allow pan
        zoomSpeed: 0.1,
    })




    elem.parentElement.addEventListener('wheel', panzoom.zoomWithWheel);

    document
        .getElementById("svg-algeria-zoom-in-4")
        .addEventListener("click", function(ev) {
            ev.preventDefault();

            panzoom.zoomIn();
        });

    document
        .getElementById("svg-algeria-zoom-out-4")
        .addEventListener("click", function(ev) {
            ev.preventDefault();

            panzoom.zoomOut();
        });

    document
        .getElementById("svg-algeria-reset-4")
        .addEventListener("click", function(ev) {

            panzoom.reset();
        });

});