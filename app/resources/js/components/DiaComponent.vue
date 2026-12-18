<template>
  <div>

    <div class="titulet" data-uk-tooltip="animation: true; offset: 2;" :title="data">{{ nom_dia }} {{ dia_mes }}  <span v-html="mati_icon"></span></div>
    <div class="dia" tabindex="0" :aria-label="'Targeta ' + nom_dia + ' ' + dia_mes">
      <!-- COLUMNA LATERAL DESPLEGABLE -->
      <div class="lateral_esquerre flex-container">
        <button
          :disabled="vac_oficials == 1"
          data-uk-tooltip="pos: bottom; animation: true; offset: 4"
          title="CEFIRE"
          aria-label="Afegir fitxatge CEFIRE"
          @click="afegix_cefire()"
          class="cf-toolbtn"
        >
          <i class="fa-solid fa-user-check"></i>
        </button>
        <button
          :disabled="vac_oficials == 1"
          :class="{ 'cf-toolbtn--disabled': vac_oficials == 1 }"
          data-uk-tooltip="pos: bottom; animation: true; offset: 4"
          title="CURS"
          aria-label="Afegir curs"
          @click="obreCursModal"
          class="cf-toolbtn"
        >
          <i class="fa-solid fa-chalkboard-teacher"></i>
        </button>
        <button
          :disabled="vac_oficials == 1"
          data-uk-tooltip="pos: bottom; animation: true; offset: 4"
          title="GUARDIA"
          aria-label="Afegir guardia"
          @click="afegix('guardia')"
          class="cf-toolbtn"
        >
          <i class="fas fa-dog"></i>
        </button>
        <button
          :disabled="vac_oficials == 1"
          data-uk-tooltip="pos: bottom; animation: true; offset: 4"
          title="COMPENSA"
          aria-label="Afegir compensació"
          class="cf-toolbtn"
          :uk-toggle="'target: #compensa-modal'+this._uid"
        >
          <i class="fas fa-umbrella-beach"></i>
        </button>
        <button
          :disabled="vac_oficials == 1"
          data-uk-tooltip="pos: bottom; animation: true; offset: 4"
          title="VISITA"
          aria-label="Afegir visita"
          class="cf-toolbtn"
          :uk-toggle="'target: #visita-modal'+this._uid"
        >
          <i class="fas fa-school"></i>
        </button>
        <button
          :disabled="vac_oficials == 1"
          data-uk-tooltip="pos: bottom; animation: true; offset: 4"
          title="PERMIS"
          aria-label="Afegir permís"
          class="cf-toolbtn"
          @click="obre_permis()"
        >
          <i class="fa-solid fa-user-clock"></i>
        </button>
      </div>
      <!-- COLUMNA LATERAL DESPLEGABLE -->
      <!-- ESPAI ON ES POSEN LES ETIQUETES -->
      <div id="principal" class="principal" :style="vac_oficials == 1? 'background: #ededf4;' : ''">
        <transition-group name="list-complete" tag="div">
          <div
            v-for="cef in (cefire || [])"
            class="s-cefire list-complete-item"
            :key="'c'+ act + cef.id"
            data-uk-tooltip="pos: right; animation: true; offset: 12;"
            :title="'CEFIRE · '+cef.inici+'-'+cef.fi"
            :aria-label="'CEFIRE de '+cef.inici+' a '+cef.fi"
          >
            <span @click="borra_par('cefire', cef.id)" class="cerrar" />
            <span :class="(cef.fi=='00:00:00') ? 'falta_fitxar' : ''"></span>
          </div>

          <div
            v-for="com in (compensa || [])"
            class="s-compensa list-complete-item"
            :key="'com' + com.id"
            data-uk-tooltip="pos: right; animation: true; offset: 12;"
            :title="'COMPENSA · '+com.inici+'-'+com.fi+': '+com.motiu"
            :aria-label="'Compensació de '+com.inici+' a '+com.fi+': '+com.motiu"
          >
            <span @click="borra_par('compensa', com.id)" class="cerrar" />
            <span :class="(com.confirmat!=1) ? 'falta_validar' : ''"></span>

          </div>

          <div
            v-for="cur in (curs || [])"
            class="s-curs list-complete-item"
            :key="'cur' + cur.id"
            data-uk-tooltip="pos: right; animation: true; offset: 12;"
            :title="'CURS · '+cur.inici+'-'+cur.fi+': '+cur.curs"
            :aria-label="'Curs de '+cur.inici+' a '+cur.fi+': '+cur.curs"
          >
            <span @click="borra_par('curs', cur.id)" class="cerrar" />
          </div>
          <div
            v-for="vis in (visita || [])"
            class="s-visita list-complete-item"
            :key="'vis' + vis.id"
            data-uk-tooltip="pos: right; animation: true; offset: 12;"
            :title="'VISITA · '+vis.inici+'-'+vis.fi+': '+vis.centre"
            :aria-label="'Visita de '+vis.inici+' a '+vis.fi+': '+vis.centre"
          >
            <span @click="borra_par('visita', vis.id)" class="cerrar" />
          </div>
          <div
            v-for="gua in (guardia || [])"
            class="s-guardia list-complete-item"
            :key="'gua' + gua.id"
            data-uk-tooltip="pos: right; animation: true; offset: 12;"
            :title="'GUARDIA · '+gua.inici+'-'+gua.fi"
            :aria-label="'Guàrdia de '+gua.inici+' a '+gua.fi"
          >
            <span @click="borra_par('guardia', gua.id)" class="cerrar" />
          </div>
          <div
            v-for="inc in (incidencies || [])"
            class="s-incidencia list-complete-item"
            :key="'inc' + inc.id"
            data-uk-tooltip="pos: right; animation: true; offset: 12;"
            :title="'INCIDÈNCIA · '+inc.incidencia"
            :aria-label="'Incidència: '+inc.incidencia"
          >
            <span @click="borra_par('incidencies', inc.id)" class="cerrar" />
          </div>
          <div
            v-for="perm in (permis || [])"
            class="s-permis list-complete-item"
            :key="'perm' + perm.id"
            data-uk-tooltip="pos: right; animation: true; offset: 12;"
            :title="'PERMÍS · '+perm.motiu + (perm.arxiu ? '' : ' (Sense justificant, fes clic per adjuntar)')"
            :aria-label="'Permís: '+perm.motiu"
            @click="obre_permis(perm)"
            style="cursor: pointer;"
          >
            <span @click.stop="borra_par('permis', perm.id)" class="cerrar" />
            <span v-if="perm.arxiu" @click.stop="mira_arxiu('/'+perm.arxiu)" class="arxiu" />
          </div>
        </transition-group>
      </div>
      <!-- ESPAI ON ES POSEN LES ETIQUETES -->
    </div>

    <!-- MODALS DE LES FINESTRES -->
    <!-- Curs modal -->
    <div ref="cursModal" :id="'curs-modal'+this._uid" uk-modal>
      <div class="uk-modal-dialog uk-modal-body">
        <h3 class="uk-modal-title">Afegir curs</h3>
        <fieldset class="uk-fieldset">
          <div class="uk-margin">
            <label class="uk-form-label" for="curs-input">Curs</label>
            <div class="uk-form-controls">
              <input
                v-model="curs_i"
                id="curs-input"
                class="uk-input uk-form-large"
                type="text"
                placeholder="Nom del curs"
                required
              />
            </div>
          </div>
          <div class="uk-margin">
            <label class="uk-form-label">Horari</label>
            <div class="uk-form-controls">
              <div class="uk-child-width-auto uk-grid-small" uk-grid>
                <div>
                  <label>Inici</label>
                  <vue-timepicker :minute-interval="5" v-model="inici" :hour-range="[[8, 23]]" hide-disabled-hours class="uk-width-expand"></vue-timepicker>
                </div>
                <div><span class="uk-text-middle">a</span></div>
                <div>
                  <label>Fi</label>
                  <vue-timepicker :minute-interval="5" v-model="fi" :hour-range="[[8, 23]]" hide-disabled-hours class="uk-width-expand"></vue-timepicker>
                </div>
              </div>
            </div>
          </div>
        </fieldset>
        <div class="uk-modal-footer uk-text-right">
          <button class="uk-button uk-button-default uk-modal-close" type="button">Cancel·la</button>
          <button @click="salva('curs')" class="uk-button uk-button-primary uk-modal-close" type="button">Salva</button>
        </div>
      </div>
    </div>

    <!-- Compensa modal -->
    <div :id="'compensa-modal'+this._uid" uk-modal>
      <div class="uk-modal-dialog uk-modal-body">
        <h3 class="uk-modal-title">Afegir compensació</h3>
        <fieldset class="uk-fieldset">
          <div class="uk-margin">
            <label class="uk-form-label" for="compensa-input">Motiu</label>
            <div class="uk-form-controls">
              <input
                v-model="compensa_i"
                id="compensa-input"
                class="uk-input uk-form-large"
                type="text"
                placeholder="Motiu de la compensació"
              />
            </div>
          </div>
          <div class="uk-margin">
            <label class="uk-form-label">Horari</label>
            <div class="uk-form-controls">
              <div class="uk-child-width-auto uk-grid-small" uk-grid>
                <div>
                  <label>Inici</label>
                  <vue-timepicker :minute-interval="5" v-model="inici" :hour-range="[[8, 23]]" hide-disabled-hours class="uk-width-expand"></vue-timepicker>
                </div>
                <div><span class="uk-text-middle">a</span></div>
                <div>
                  <label>Fi</label>
                  <vue-timepicker :minute-interval="5" v-model="fi" :hour-range="[[8, 23]]" hide-disabled-hours class="uk-width-expand"></vue-timepicker>
                </div>
              </div>
            </div>
          </div>
        </fieldset>
        <div class="uk-modal-footer uk-text-right">
          <button class="uk-button uk-button-default uk-modal-close" type="button">Cancel·la</button>
          <button @click="salva('compensa')" class="uk-button uk-button-primary uk-modal-close" type="button">Salva</button>
        </div>
      </div>
    </div>

    <!-- Visita modal -->
    <div :id="'visita-modal'+this._uid" uk-modal>
      <div class="uk-modal-dialog uk-modal-body">
        <h3 class="uk-modal-title">Afegir visita</h3>
        <fieldset class="uk-fieldset">
          <div class="uk-margin">
            <label class="uk-form-label" for="visita-input">Visita</label>
            <div class="uk-form-controls">
              <input
                v-model="visita_i"
                id="visita-input"
                class="uk-input uk-form-large"
                type="text"
                placeholder="Centre o motiu de la visita"
                required
              />
            </div>
          </div>
          <div class="uk-margin">
            <label class="uk-form-label">Horari</label>
            <div class="uk-form-controls">
              <div class="uk-child-width-auto uk-grid-small" uk-grid>
                <div>
                  <label>Inici</label>
                  <vue-timepicker :minute-interval="5" v-model="inici" :hour-range="[[8, 23]]" hide-disabled-hours class="uk-width-expand"></vue-timepicker>
                </div>
                <div><span class="uk-text-middle">a</span></div>
                <div>
                  <label>Fi</label>
                  <vue-timepicker :minute-interval="5" v-model="fi" :hour-range="[[8, 23]]" hide-disabled-hours class="uk-width-expand"></vue-timepicker>
                </div>
              </div>
            </div>
          </div>
        </fieldset>
        <div class="uk-modal-footer uk-text-right">
          <button class="uk-button uk-button-default uk-modal-close" type="button">Cancel·la</button>
          <button @click="salva('visita')" class="uk-button uk-button-primary uk-modal-close" type="button">Salva</button>
        </div>
      </div>
    </div>
    <!-- Permis modal -->
    <div :id="'permis-modal'+this._uid" uk-modal>
      <div class="uk-modal-dialog uk-modal-body">
        <h3 class="uk-modal-title">{{ editing_permis_id ? 'Editar permís / Adjuntar justificant' : 'Afegir permís' }}</h3>
        <fieldset class="uk-fieldset">
          <div class="uk-margin">
            <label class="uk-form-label" for="permis-input">Motiu</label>
            <div class="uk-form-controls">
              <input
                v-model="permis_i"
                id="permis-input"
                class="uk-input uk-form-large"
                type="text"
                placeholder="Motiu del permís"
              />
            </div>
          </div>
          <div class="uk-margin">
            <label class="uk-form-label">Horari</label>
            <div class="uk-form-controls">
              <div class="uk-child-width-auto uk-grid-small" uk-grid>
                <div>
                  <label>Inici</label>
                  <vue-timepicker :minute-interval="1" v-model="inici" :hour-range="[[8, 14],[15, 20]]" hide-disabled-hours class="uk-width-expand"></vue-timepicker>
                </div>
                <div><span class="uk-text-middle">a</span></div>
                <div>
                  <label>Fi</label>
                  <vue-timepicker :minute-interval="1" v-model="fi" :hour-range="[[8, 14],[15, 20]]" class="uk-width-expand"></vue-timepicker>
                </div>
              </div>
            </div>
          </div>
          <div class="uk-margin">
            <label class="uk-form-label">Justificant</label>
            <div class="uk-form-controls">
              <div :id="'upload'+this._uid" class="js-upload uk-placeholder uk-text-center">
                <div>{{avis_pujada}}</div>
                <span uk-icon="icon: cloud-upload"></span>
                <span class="uk-text-middle">Puja o arrastra l'arxiu justificant en <b>PDF</b></span>
                <div uk-form-custom>
                  <input type="file">
                  <span class="uk-link">Selecciona un arxiu</span>
                </div>
              </div>
              <progress id="js-progressbar" class="uk-progress" value="0" max="100" hidden></progress>
            </div>
          </div>
        </fieldset>
        <div class="uk-modal-footer uk-text-right">
          <button class="uk-button uk-button-default uk-modal-close" type="button">Cancel·la</button>
          <button @click="salva('permis')" class="uk-button uk-button-primary uk-modal-close" type="button">Salva</button>
        </div>
      </div>
    </div>
    <!-- MODALS DE LES FINESTRES -->
  </div>
</template>

<script>
/**
 * Component d'un únic dia que controla totes les accions que es realitzen sobre el mateix dia
 */
import VueTimepicker from 'vue2-timepicker'
import 'vue2-timepicker/dist/VueTimepicker.css'
import horariStore from '../store/horari'
export default {
  data() {
    return {
      id_user: null,
      id: null,
      compensa: [],
      cefire: [],
      curs: [],
      visita: [],
      guardia: [],
      incidencies: [],
      permis: [],
      curs_i: "",
      compensa_i: "",
      visita_i: "",
      permis_i: "",
      dies: [
            'Diumenge',
            'Dilluns',
            'Dimarts',
            'Dimecres',
            'Dijous',
            'Divendres',
            'Dissabte',
            'Diumenge',
      ],
      nom_dia: "",
      vac_oficials: 0,
      dia_mes: 0,
      arxiu_pujat: '',
      avis_pujada: "",
      editing_permis_id: null,
      permis_upload_init: false,
      act: 1,
      inici: "",
      fi: "",
      dades_carregades: false
    };
  },
  props: ['mati','data'],
    components: {
        VueTimepicker
  },
  methods: {
    // Mètode per a descarregar el arxiu, es reb com un objecte binari de grans dimensions (blob) per a reconstruir i permet descarregar-se.
    mira_arxiu(d){
        if (!d) {
            this.$toast.error("No hay archivo para descargar");
            return;
        }
        // Extraer path limpio de cualquier formato
        let arxiu_path = "";
        if (typeof d === "object" && d !== null) {
            arxiu_path = d.path || d.file || String(d);
        } else if (typeof d === "string") {
            try {
                const parsed = JSON.parse(d);
                arxiu_path = parsed.path || parsed.file || d;
            } catch (e) {
                arxiu_path = d;
            }
        } else {
            arxiu_path = String(d || "");
        }
        // Normalizar barras (Windows -> Linux, eliminar dobles)
        arxiu_path = String(arxiu_path).replace(/\\/g, "/").replace(/\/\/+/g, "/");
        let url = "download_permis?arxiu=" + encodeURIComponent(arxiu_path);
        axios(
            {
                url: url,
                method: 'GET',
                responseType: 'blob',
            }
        ).then(response => {
            console.log("Descarga exitosa", response);
            // Verificar que la respuesta sea un blob válido
            if (!(response.data instanceof Blob) || response.data.size === 0) {
                this.$toast.error("El archivo descargado está vacío o no es válido");
                return;
            }
            var blob = new Blob([response.data], { type: 'application/pdf' });
            var downloadUrl = window.URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.href = downloadUrl;
            link.download = 'permis.pdf';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(downloadUrl);
        })
        .catch(err => {
            console.error("Error descargando archivo", err);
            // Si el servidor devolvió un error JSON en lugar de un archivo
            if (err.response && err.response.data && err.response.data.message) {
                this.$toast.error("Error: " + err.response.data.message);
            } else if (err.response && err.response.status === 404) {
                this.$toast.error("Error: El archivo no se encuentra en el servidor");
            } else {
                this.$toast.error("Error al descargar el archivo");
            }
        })
    },
    /**
     * Pujada de l'arxiu del permís (alta o edició d'un permís existent)
     */
    obre_permis(perm = null){
            const self = this;
            this.id = this._uid;
            if (perm && perm.id) {
                this.editing_permis_id = perm.id;
                this.permis_i = perm.motiu || "";
                this.inici = perm.inici ? String(perm.inici).slice(0, 5) : "";
                this.fi = perm.fi ? String(perm.fi).slice(0, 5) : "";
                this.arxiu_pujat = perm.arxiu || "";
                this.avis_pujada = perm.arxiu ? "Ja hi ha un arxiu adjuntat (pots pujar-ne un altre per substituir-lo)" : "";
            } else {
                this.editing_permis_id = null;
                this.permis_i = "";
                this.arxiu_pujat = "";
                this.avis_pujada = "";
            }
            if (!this.permis_upload_init) {
                this.permis_upload_init = true;
                var bar = document.getElementById('js-progressbar');
                UIkit.upload('#upload'+this.id, {
                    url: 'upload_permis',
                    multiple: false,
                    name: 'arxiu',
                    beforeSend: function (e) {
                        console.log('beforeSend', arguments);
                        e.headers = { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                    },
                    loadStart: function (e) {
                        bar.removeAttribute('hidden');
                        bar.max = e.total;
                        bar.value = e.loaded;
                    },

                    progress: function (e) {
                        bar.max = e.total;
                        bar.value = e.loaded;
                    },

                    loadEnd: function (e) {
                        bar.max = e.total;
                        bar.value = e.loaded;
                    },
                    completeAll: function () {
                        var response = arguments[0].response;
                        var path = "";
                        // Extraer path limpio de cualquier formato de respuesta
                        if (typeof response === "string") {
                            try {
                                var parsed = JSON.parse(response);
                                if (parsed && parsed.path) {
                                    path = parsed.path;
                                } else {
                                    path = response.trim();
                                }
                            } catch (e) {
                                path = response.trim();
                            }
                        } else if (typeof response === "object" && response !== null) {
                            // Si es objeto, extraer la propiedad path o file
                            path = response.path || response.file || response.url || String(response);
                        } else {
                            path = String(response || "");
                        }
                        // Normalizar barras invertidas de Windows y eliminar dobles barras
                        path = String(path).replace(/\\/g, "/").replace(/\/\/+/g, "/");
                        // Asegurar que no haya JSON residual
                        if (path.startsWith("{")) {
                            try {
                                var parsed = JSON.parse(path);
                                path = parsed.path || parsed.file || path;
                            } catch (e) {}
                        }
                        self.arxiu_pujat = path;
                        console.log('completeAll path=', path);
                        console.log(self.id);
                        setTimeout(function () {
                            bar.setAttribute('hidden', 'hidden');
                        }, 1000);
                        self.avis_pujada="Pujada realitzada correctament";
                    }

                });
            }
        UIkit.modal('#permis-modal'+this._uid).show();
    },
    guarda_arxiu_pujat(a){
        this.arxiu_pujat = a || '';
    },
    get_nom_dia() {
        this.nom_dia = this.dies[this.data.getDay()]
    },
    get_dia_mes() {
        this.dia_mes = this.data.getDate()
    },
    // Esborra element
    borra_par(bd, id) {
      let url = bd + "/" + id;
      axios
        .delete(url)
        .then((res) => {
          console.log(res);
          for (let index = 0; index < this[bd].length; index++) {
            if (this[bd][index].id == id) {
              this[bd].splice(index, 1);
            }
          }
        })
        .catch((err) => {
          console.error(err);
        });
    },
    // Agafa elements de la base de dades
    get_de_bd(bd) {
      axios
        .get("dia_"+bd+"/"+data_db(this.data)+"/"+this.mati) ///dia_cefire/{dia}/{mati}
        .then((res) => {
          console.log(res.data);
          this[bd] = res.data;
        })
        .catch((err) => {
          console.error(err);
        });
    },
    /**
     * Aplica les dades d'un dia.
     *
     * Les dades tenen la mateixa estructura que retorna dia_tot, de manera que
     * es poden reutilitzar sense cap canvi en la plantilla.
     */
    aplica_dades(dades) {
      this["cefire"] = dades["cefire"] || [];
      this["compensa"] = dades["compensa"] || [];
      this["curs"] = dades["curs"] || [];
      this["visita"] = dades["visita"] || [];
      this["guardia"] = dades["guardia"] || [];
      this["incidencies"] = dades["incidencies"] || [];
      this["permis"] = dades["permis"] || [];
      this["vac_oficials"] = dades["vac_oficials"] || 0;
      this.dades_carregades = true;
    },

    /**
     * Recull les dades del mes que ha carregat el calendari (una sola petició
     * per mes en lloc d'una per targeta).
     *
     * Si el mes no está a la cache encara s'espera; només es recorre a la
     * petició individual (dia_tot) si el mes no s'ha pogut carregar.
     */
    aplica_dades_del_mes() {
      const dades = horariStore.dadesDelDia(this.data, this.mati);
      if (dades) {
        this.aplica_dades(dades);
        return;
      }
      if (this.dades_carregades) {
        return;
      }
      const clau = horariStore.clauMesDeData(this.data);
      if (horariStore.state.errors[clau]) {
        // Reserva: si el mes no s'ha pogut carregar, es demana el dia sol.
        this.dades_carregades = true;
        this.get_de_bd_tot();
      }
    },

    get_de_bd_tot() {
      axios
        .get("dia_tot/"+data_db(this.data)+"/"+this.mati) ///dia_cefire/{dia}/{mati}
        .then((res) => {
          console.log(res.data);
          this["cefire"] = res.data["cefire"] || [];
          this["compensa"] = res.data["compensa"] || [];
          this["curs"] = res.data["curs"] || [];
          this["visita"] = res.data["visita"] || [];
          this["guardia"] = res.data["guardia"] || [];
          this["incidencies"] = res.data["incidencies"] || [];
          this["permis"] = res.data["permis"] || [];
          this["vac_oficials"] = res.data["vac_oficials"];
           // this.get_de_bd("cefire");
     // this.get_de_bd();
     // this.get_de_bd();
     // this.get_de_bd();
     // this.get_de_bd();
     // this.get_de_bd();
     // this.get_de_bd();

        })
        .catch((err) => {
          console.error(err);
        });
    },

    // Afegix element cefire al dia
    afegix_cefire(){
      //alert(this.data);
      let inici,fi;
      var desti='cefire';

      if (this.mati=='m'){
        inici="8:30:00";
        if (this.data.getMonth() == 6) {
            fi="14:30:00"; //Si es juliol es pot canviar la data
        } else {
            fi="14:30:00";
        }

      } else {
        inici="16:00:00";
        fi="20:00:00";
      }


      var id=0;
      if (this.cefire.length === undefined || this.cefire.length == 0){
          id=0;
      } else if (this.cefire[this.cefire.length-1]['fi'] != "00:00:00") {
          id=0;
      } else {
          id = this.cefire[this.cefire.length-1]['id'];
        //   alert(id);
      }
      var params = {
        id: id,
        data: data_db(this.data),
        inici: inici,
        fi: fi,
      };
      axios
        .post("cefire", params)
        .then((res) => {
             var aux = res.data;
            if (Object.keys(this.cefire).length == 0 || aux['fi']=="00:00:00") {
                this.cefire.push(aux);
            } else if (aux['fi'] != "00:00:00") {
                for (let index = 0; index < this.cefire.length; index++) {
                    if (this.cefire[index]['id']==aux['id']){
                        this.cefire[index]['fi']=aux['fi'];
                        this.act++;
                    }
                }
            }
        })
        .catch((err) => {
          this.$toast.error(err.response.data);
        });
    },
    // Afegix qualsevol altre element que necessite hora a la base de dades
    afegix(desti) {
      //alert(this.data);
      let inici,fi;

      if (this.mati=='m'){
        inici="8:30:00";
        fi="14:30:00";
      } else {
        inici="16:00:00";
        fi="20:00:00";
      }
      var params = {
        data: data_db(this.data),
        inici: inici,
        fi: fi,
      };
      axios
        .post(desti, params)
        .then((res) => {
          console.log(res);
          if (Object.keys(this[desti]).length !== 0) {
                this[desti].push(res.data);
          } else {
            this[desti] = [res.data];
          }
        })
        .catch((err) => {
          console.error(err);
          this.$toast.error("err.response.data.message");
        });
    },
    // Afegix element que requerixca el nom d'un motiu
    salva(desti) {
      let varNom = desti + "_i";
      let inici,fi;
      if (this.mati=='m'){
        inici="8:30:00";
        fi="14:30:00";
      } else {
        inici="16:00:00";
        fi="20:00:00";
      }
      if (desti=="compensa"){
        var params = {
            data: data_db(this.data),
            inici: this.inici,
            fi: this.fi,
            motiu: this[varNom],
        };
      } else if (desti=="permis"){
        var params = {
            data: data_db(this.data),
            inici: this.inici,
            fi: this.fi,
            motiu: this[varNom],
            arxiu: this.arxiu_pujat ? this.arxiu_pujat : null
        };
      } else {
        var params = {
            data: data_db(this.data),
            inici: this.inici,
            fi: this.fi,
            motiu: this[varNom]
        };
      }
      if (desti === "permis" && this.editing_permis_id) {
        const editId = this.editing_permis_id;
        axios
          .put("permis/" + editId, params)
          .then((res) => {
            if (res && res.data) {
              const idx = (this.permis || []).findIndex((p) => p.id === editId);
              if (idx !== -1) {
                this.$set(this.permis, idx, res.data);
              }
            }
          })
          .catch((err) => {
            console.error(err);
            this.$toast.error(err.response?.data?.message || err.message);
          });
      } else {
        axios
          .post(desti, params)
          .then((res) => {
            console.log(res);
            if (res && res.data) {
              if (Object.keys(this[desti] || []).length !== 0) {
                this[desti].push(res.data);
              } else {
                this[desti] = [res.data];
              }
              if (res.data.msg !== null && res.data.msg !== undefined){
                  this.$toast.error(res.data.msg);
              }
            }
          })
          .catch((err) => {
            console.error(err);
            this.$toast.error(err.response?.data?.message || err.message);
          });
      }
      this.editing_permis_id = null;
      this[varNom] = "";
      this.arxiu_pujat="";
      this.avis_pujada="";
      UIkit.modal("#"+desti+"-modal"+this._uid).hide();
    },
    get_incidencia(){
        this.get_de_bd("incidencies")
    },
    // Afegix guardia al array de guàrdies
    afg_guardia(dat){
        this.guardia.push(dat);
    },
    // Canal per a veure les actualitzacions de les guàrdies
    channel_create(){
        var aux;
        var self=this;
         let chan='GuardiaAfegida'+data_db(this.data)+this.mati;
         channel.bind(chan,
             function(data) {
                 aux=data.guardia;
                 // self.afg_guardia(data.guardia);
                 console.log(aux);
                 if(aux.user_id == Vue.prototype.$user_id){
                     self.guardia.push(aux);
                 }
             }
         );
    },
    // Esborra canal
    channel_borra(){
        var aux;
        var self=this;
         let chan='GuardiaBorrada'+data_db(this.data)+this.mati;
         channel.bind(chan,
             function(data) {
                 aux=data.guardia;
                 console.log(aux);
                 if(aux.user_id == Vue.prototype.$user_id){
                     for (let index = 0; index < self.guardia.length; index++) {
                         if(aux.id == self.guardia[index].id){
                             self.guardia.splice(index,1);
                         }
                     }
                 }
             }
         );
    },
    permisllarg(){
      this.get_de_bd("permis")
    },
    // Obrir modal CURS (només si no és dia de vacances)
    obreCursModal() {
      if (this.vac_oficials != 1 && this.$refs.cursModal) {
        UIkit.modal(this.$refs.cursModal).show();
      }
    },

  },
  mounted() {

    // this.get_de_bd("cefire");
    // this.get_de_bd("compensa");
    // this.get_de_bd("curs");
    // this.get_de_bd("visita");
    // this.get_de_bd("guardia");
    // this.get_de_bd("incidencies");
    // this.get_de_bd("permis");
    // Les dades del mes les porta el calendari en una sola petició.
    this.dades_carregades = false;
    this.$watch(() => horariStore.state.mesos, this.aplica_dades_del_mes);
    this.$watch(() => horariStore.state.errors, this.aplica_dades_del_mes);
    this.aplica_dades_del_mes();
    this.get_nom_dia();
    this.get_dia_mes();
    this.channel_create();
    this.channel_borra();
    this.$eventBus.$on('incidencia-enviada', this.get_incidencia);
    this.$eventBus.$on('permisllarg-enviat', this.permisllarg);

  },
  beforeDestroy() {
      this.$eventBus.$off('incidencia-enviada');
      this.$eventBus.$off('permisllarg-enviat');
  },
  computed: {
      // Mostra dia o nit en funció de l'hora
      mati_icon() {
          let m = ((this.mati=='m') ? "<i class='fas fa-sun'></i>" : "<i class='fas fa-moon'></i>");
          return m;
      }
  }
};
</script>

<style lang="sass" scoped>
$fondo:  var(--cf-paper)

$color_cefire:  var(--cf-cefire)
$color_compensa:  var(--cf-compensa)
$color_guardia:  var(--cf-guardia)
$color_visita:  var(--cf-visita)
$color_curs:  var(--cf-curs)
$color_permis:  var(--cf-permis)
$color_incidencia:  var(--cf-incidencia)
$textos: var(--cf-text)

// Element damunt del dia
.titulet
    margin-left: 10px
    color: var(--cf-text-muted)
    overflow: hidden
    transition: color 0.2s ease
    @media (min-width: 1480px)
        font-size: 1.2em
    @media (max-width: 1480px)
        font-size: 0.7em
// Especificacions de dins del recuadre
.dia
    width: 100%
    display: grid
    grid-template-columns: min-content repeat(3, 1em)
    grid-template-rows: repeat(5, 1fr)
    grid-column-gap: 2px
    grid-row-gap: 2px
    border: 1px solid var(--cf-line)
    border-radius: 7px
    background-color: var(--cf-surface)
    box-shadow: 0 1px 3px rgba(34, 48, 60, 0.12)
    transition: box-shadow 0.4s ease, transform 0.2s ease, background-color 0.4s ease, border-color 0.4s ease
    &:hover
        background-color: var(--cf-surface-hover)
        border-color: var(--cf-accent)
        box-shadow: 0 12px 32px rgba(34, 48, 60, 0.16)
        transform: translateY(-3px)
    &:focus-visible
        outline: 2px solid var(--cf-accent)
        outline-offset: 2px
    &:hover > .lateral_esquerre
        visibility: visible
        opacity: 1
        transform: translate(-105%)
        overflow-x: hidden
        white-space: nowrap
        -webkit-overflow-scrolling: touch
    &:focus-within > .lateral_esquerre
        visibility: visible
        opacity: 1
        transform: translate(-105%)
    // Botonera que es desplaça des del costat
    .lateral_esquerre
        grid-area: 1 / 1 / 6 / 2
        overflow-x: hidden
        white-space: nowrap
        visibility: hidden
        opacity: 0
        transform: translate(0px)
        transition: transform 0.3s, visibility 1s, opacity 0.5s linear
        -webkit-overflow-scrolling: touch
        z-index: 0
    //Llistat d'elelments
    .principal
        grid-area: 1 / 1 / 6 / 6
        display: inline-flex
        // flex-wrap: wrap
        flex-direction: column
        justify-content: flex-start
        align-items: auto
        align-content: flex-start
        padding: 5px
        z-index: 1
        background-color: $fondo
        border-radius: 10px
        min-height: 160px
        width: 100%
        max-width: 150px
        // Cadascun dels elements s'adapta al tamany de la pantalla per a que no es desajuste
        .s-
            flex: 0 1 auto
            margin: 1px
            border: 1px solid
            border-radius: 5px
            padding: 3px
            font-weight: bold
            color: var(--cf-text)
            width: 100%
            &cefire
                @extend .s-
                background-color: var(--cf-cefire)
                color: #ffffff
                &:before
                    @media (min-width: 1280px)
                        content: "CEFIRE"
                    @media (max-width: 1280px)
                        content: "CEF"
            &compensa
                @extend .s-
                background-color: var(--cf-compensa)
                color: #ffffff
                &:before
                    @media (min-width: 1380px)
                        content: "COMPENSA"
                    @media (max-width: 1380px)
                        content: "COM"

            &guardia
                @extend .s-
                background-color: var(--cf-guardia)
                color: #ffffff
                &:before
                    @media (min-width: 1220px)
                        content: "GUARDIA"
                    @media (max-width: 1220px)
                        content: "GUA"


            &visita
                @extend .s-
                background-color: var(--cf-visita)
                color: #ffffff
                &:before
                    @media (min-width: 1024px)
                        content: "VISITA"
                    @media (max-width: 1024px)
                        content: "VIS"

            &curs
                @extend .s-
                background-color: var(--cf-curs)
                color: var(--cf-text)
                &:before
                    content: "CURS"
            &permis
                @extend .s-
                background-color: var(--cf-permis)
                color: #ffffff
                &:before
                    @media (min-width: 1280px)
                        content: "PERMÍS"
                    @media (max-width: 1280px)
                        content: "PER"
            &incidencia
                @extend .s-
                background-color: var(--cf-incidencia)
                color: #ffffff
                &:before
                    @media (min-width: 1280px)
                        content: "INCIDÈNCIA"
                    @media (max-width: 1280px)
                        content: "INC"


    // Icones dels diferents elements a utilitzar
    .cerrar
        font-family: "Font Awesome 6 Free"
        text-align: right
        float: right
        margin-right: 3px
        color: currentColor
        font-weight: bold
        cursor: pointer
        &:before
            content: "\f2ed"

    .falta_fitxar
        font-family: "Font Awesome 6 Free"
        text-align: right
        float: right
        margin-right: 3px
        color: var(--cf-guardia)
        font-weight: bold
        &:before
            content: "\f4fd"

    .falta_validar
        font-family: "Font Awesome 6 Free"
        text-align: right
        float: right
        margin-right: 1px
        color: var(--cf-guardia)
        font-weight: bold
        &:before
            content: "\f556"

    .arxiu
        font-family: "Font Awesome 6 Free"
        text-align: right
        float: right
        margin-right: 3px
        color: currentColor
        font-weight: bold
        cursor: pointer
        pointers: all
        &:before
            content: "\f15b"

    .flex-container
        display: flex
        flex-wrap: nowrap
        flex-direction: column
        justify-content: flex-start
        align-items: auto
        align-content: flex-start
        button
            flex: 1 0 auto
            margin: 1px
            padding-left: 8px
            padding-right: 8px

// En pantalles estretes o tàctils no hi ha espai per desplaçar la botonera
// cap fora de la targeta: es mostra sempre com a fila a dalt.
@media (max-width: 959px), (hover: none)
    .dia
        max-width: 100%
        grid-template-columns: 1fr
        grid-template-rows: auto repeat(5, 1fr)
        .lateral_esquerre
            grid-area: 1 / 1 / 2 / 2
            visibility: visible
            opacity: 1
            transform: none
            flex-direction: row
            flex-wrap: wrap
            justify-content: flex-start
            z-index: 2
            margin-bottom: 3px
            button
                flex: 0 0 auto
                width: 30px
                padding-left: 0
                padding-right: 0
        .principal
            grid-area: 2 / 1 / 6 / 2

</style>


