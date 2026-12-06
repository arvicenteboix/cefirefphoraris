import Vue from 'vue';
import axios from 'axios';

/**
 * Cache de les dades d'horari per mes.
 *
 * La vista d'horari (FitxarComponent) mostra 7 dies amb dos torns cadascun,
 * és a dir 14 targetes. Cada targeta feia la seua petició a dia_tot, de manera
 * que obrir el calendari disparava 14 consultes al servidor.
 *
 * Ara el calendari demana el mes sencer d'una sola vegada (/dia_mes) i les
 * targetes consumeixen la resposta d'aquesta cache. El servidor continua
 * exposant els endpoints individuals per compatibilitat.
 */
const state = Vue.observable({
    // { '2026-12': { '2026-12-01': { m: {...}, v: {...} }, ... } }
    mesos: {},
    // Mesos que ja s'han demanat i han fallat (per poder tirar de la reserva)
    errors: {},
    // Mesos en curs de càrrega
    carregant: {},
});

// Peticions en marxa: evita demanar dos vegades el mateix mes.
const enCurs = {};

/**
 * Data en format YYYY-MM-DD (equivalent a la funció global data_db).
 */
export function dataDb(data) {
    const any = data.getFullYear();
    const mes = String(data.getMonth() + 1).padStart(2, '0');
    const dia = String(data.getDate()).padStart(2, '0');
    return `${any}-${mes}-${dia}`;
}

/**
 * Clau del mes: YYYY-MM
 */
export function clauMes(any, mes) {
    return `${any}-${String(mes).padStart(2, '0')}`;
}

/**
 * Clau del mes d'una data concreta.
 */
export function clauMesDeData(data) {
    return clauMes(data.getFullYear(), data.getMonth() + 1);
}

/**
 * Carrega (o torna a servir) les dades d'un mes.
 */
export function carregaMes(any, mes) {
    const clau = clauMes(any, mes);
    if (state.mesos[clau]) {
        return Promise.resolve(state.mesos[clau]);
    }
    if (state.errors[clau]) {
        return Promise.reject(new Error('El mes ja s\'ha intentat carregar sense èxit'));
    }
    if (enCurs[clau]) {
        return enCurs[clau];
    }

    state.carregant = Object.assign({}, state.carregant, { [clau]: true });
    state.errors = Object.assign({}, state.errors, { [clau]: false });

    const peticio = axios
        .get(`dia_mes/${any}/${mes}`)
        .then((res) => {
            state.mesos = Object.assign({}, state.mesos, { [clau]: res.data });
            state.carregant = Object.assign({}, state.carregant, { [clau]: false });
            delete enCurs[clau];
            return res.data;
        })
        .catch((err) => {
            state.carregant = Object.assign({}, state.carregant, { [clau]: false });
            state.errors = Object.assign({}, state.errors, { [clau]: true });
            delete enCurs[clau];
            console.error(err);
            throw err;
        });

    enCurs[clau] = peticio;
    return peticio;
}

/**
 * Carrega tots els mesos que necessita un determinat grup de dies.
 */
export function carregaDies(dies) {
    const mesos = new Set();
    (dies || []).forEach((dia) => {
        if (dia instanceof Date && !isNaN(dia.getTime())) {
            mesos.add(clauMesDeData(dia));
        }
    });

    return Promise.all(
        Array.from(mesos).map((clau) => {
            const [any, mes] = clau.split('-');
            return carregaMes(any, mes).catch(() => null);
        })
    );
}

/**
 * Dades d'un dia concret (matí o vesprada) dins de la cache.
 * Retorna null si el mes encara no s'ha carregat.
 */
export function dadesDelDia(data, mati) {
    const clau = clauMesDeData(data);
    const mes = state.mesos[clau];
    if (!mes) {
        return null;
    }
    const dia = mes[dataDb(data)];
    if (!dia) {
        return null;
    }
    return mati === 'm' ? dia.m : dia.v;
}

/**
 * Indica si el mes d'una data s'ha carregat correctament.
 */
export function mesCarregat(data) {
    return !!state.mesos[clauMesDeData(data)];
}

/**
 * Indica si el mes d'una data s'està carregant.
 */
export function mesCarregant(data) {
    return !!state.carregant[clauMesDeData(data)];
}

export default {
    state,
    dataDb,
    clauMes,
    clauMesDeData,
    carregaMes,
    carregaDies,
    dadesDelDia,
    mesCarregat,
    mesCarregant,
};
